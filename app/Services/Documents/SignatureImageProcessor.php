<?php

namespace App\Services\Documents;

/**
 * Merapikan gambar tanda tangan/stempel untuk blok pengesahan: latar kertas (putih atau warna
 * tepi gambar) dibuat transparan dan tepi kosong dipangkas, sehingga ukuran tampil mengikuti
 * coretan/cap yang sebenarnya dan stempel tidak menutupi tanda tangan dengan kotak putih.
 *
 * Hanya memakai GD. Bila GD tidak tersedia, gambar tidak terbaca, atau seluruh gambar
 * dianggap latar, hasilnya null dan pemanggil memakai gambar asli apa adanya.
 */
class SignatureImageProcessor
{
    /** Sisi terpanjang hasil olahan (px): cukup tajam untuk dicetak pada ukuran blok pengesahan. */
    private const MAX_SIDE = 600;

    /** Jarak warna ke latar: di bawah ini transparan penuh, di atas OPAQUE_FROM tetap utuh. */
    private const TRANSPARENT_BELOW = 36;

    private const OPAQUE_FROM = 110;

    /** Ruang kosong yang disisakan di sekeliling isi setelah dipangkas (px). */
    private const PADDING = 3;

    /**
     * @return array{png:string,width:int,height:int}|null
     */
    public function normalize(string $binary): ?array
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring($binary);
        if ($source === false) {
            return null;
        }

        try {
            $image = $this->scaledTrueColor($source);
            [$bgR, $bgG, $bgB] = $this->backgroundColor($image);

            $width = imagesx($image);
            $height = imagesy($image);
            $minX = $width;
            $minY = $height;
            $maxX = -1;
            $maxY = -1;

            for ($y = 0; $y < $height; $y++) {
                for ($x = 0; $x < $width; $x++) {
                    $rgba = imagecolorat($image, $x, $y);
                    $alpha = ($rgba >> 24) & 0x7F;
                    if ($alpha >= 120) {
                        imagesetpixel($image, $x, $y, 0x7F000000);

                        continue;
                    }

                    $r = ($rgba >> 16) & 0xFF;
                    $g = ($rgba >> 8) & 0xFF;
                    $b = $rgba & 0xFF;
                    $distance = sqrt(($r - $bgR) ** 2 + ($g - $bgG) ** 2 + ($b - $bgB) ** 2);

                    if ($distance < self::TRANSPARENT_BELOW) {
                        imagesetpixel($image, $x, $y, 0x7F000000);

                        continue;
                    }

                    if ($distance < self::OPAQUE_FROM) {
                        // Tepi halus (anti-alias): makin mirip latar makin transparan.
                        $keep = ($distance - self::TRANSPARENT_BELOW) / (self::OPAQUE_FROM - self::TRANSPARENT_BELOW);
                        $alpha = max($alpha, (int) round(127 * (1 - $keep)));
                        imagesetpixel($image, $x, $y, ($alpha << 24) | ($r << 16) | ($g << 8) | $b);
                    }

                    if ($alpha < 100) {
                        $minX = min($minX, $x);
                        $minY = min($minY, $y);
                        $maxX = max($maxX, $x);
                        $maxY = max($maxY, $y);
                    }
                }
            }

            if ($maxX < 0) {
                return null;
            }

            $minX = max(0, $minX - self::PADDING);
            $minY = max(0, $minY - self::PADDING);
            $cropWidth = min($width - 1, $maxX + self::PADDING) - $minX + 1;
            $cropHeight = min($height - 1, $maxY + self::PADDING) - $minY + 1;

            $cropped = imagecreatetruecolor($cropWidth, $cropHeight);
            imagealphablending($cropped, false);
            imagesavealpha($cropped, true);
            imagefill($cropped, 0, 0, 0x7F000000);
            imagecopy($cropped, $image, 0, 0, $minX, $minY, $cropWidth, $cropHeight);
            imagedestroy($image);

            ob_start();
            imagepng($cropped, null, 9);
            $png = (string) ob_get_clean();
            imagedestroy($cropped);

            return ['png' => $png, 'width' => $cropWidth, 'height' => $cropHeight];
        } finally {
            if ($source instanceof \GdImage) {
                imagedestroy($source);
            }
        }
    }

    /** Salinan truecolor beralfa, diperkecil bila sisi terpanjang melebihi MAX_SIDE. */
    private function scaledTrueColor(\GdImage $source): \GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, self::MAX_SIDE / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $image = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, 0x7F000000);
        imagecopyresampled($image, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $image;
    }

    /**
     * Warna latar = median warna piksel tepi yang tidak transparan (kertas pindaian bisa
     * keabu-abuan). Tanpa piksel tepi yang buram, latar dianggap putih.
     *
     * @return array{int,int,int}
     */
    private function backgroundColor(\GdImage $image): array
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $step = max(1, (int) floor(max($width, $height) / 200));
        $reds = $greens = $blues = [];

        $sample = function (int $x, int $y) use ($image, &$reds, &$greens, &$blues): void {
            $rgba = imagecolorat($image, $x, $y);
            if ((($rgba >> 24) & 0x7F) >= 120) {
                return;
            }
            $reds[] = ($rgba >> 16) & 0xFF;
            $greens[] = ($rgba >> 8) & 0xFF;
            $blues[] = $rgba & 0xFF;
        };

        for ($x = 0; $x < $width; $x += $step) {
            $sample($x, 0);
            $sample($x, $height - 1);
        }
        for ($y = 0; $y < $height; $y += $step) {
            $sample(0, $y);
            $sample($width - 1, $y);
        }

        if ($reds === []) {
            return [255, 255, 255];
        }

        $median = function (array $values): int {
            sort($values);

            return $values[intdiv(count($values), 2)];
        };

        return [$median($reds), $median($greens), $median($blues)];
    }
}
