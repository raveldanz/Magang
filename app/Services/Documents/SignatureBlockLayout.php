<?php

namespace App\Services\Documents;

/**
 * Menghitung ukuran dan letak stempel serta tanda tangan basah dari ukuran gambar yang sudah
 * dirapikan: stempel di kiri dengan tinggi tetap, tanda tangan di kanan menumpuk sebagian
 * stempel, keduanya rata tengah vertikal. Tidak ada yang terpotong karena setiap gambar
 * diberi kotak seukuran rasio aslinya. Koordinat dalam px untuk position:absolute, yang
 * didukung baik oleh peramban maupun dompdf.
 */
final class SignatureBlockLayout
{
    /** Bagian lebar stempel yang ditumpuki tanda tangan. */
    private const OVERLAP = 0.38;

    /**
     * @param  array{uri:string,width:int,height:int}|null  $signature
     * @param  array{uri:string,width:int,height:int}|null  $stamp
     * @return array{width:int,height:int,signature:?array{uri:string,left:int,top:int,width:int,height:int},stamp:?array{uri:string,left:int,top:int,width:int,height:int}}
     */
    public static function compute(?array $signature, ?array $stamp, int $stampHeight, int $signatureHeight, int $maxSignatureWidth): array
    {
        $stampBox = null;
        if ($stamp !== null) {
            $height = $stampHeight;
            $width = (int) round($height * $stamp['width'] / max(1, $stamp['height']));
            // Stempel yang sangat melebar (mis. cap persegi panjang) dibatasi selebar dua kali tingginya.
            if ($width > $stampHeight * 2) {
                $width = $stampHeight * 2;
                $height = (int) round($width * $stamp['height'] / max(1, $stamp['width']));
            }
            $stampBox = ['uri' => $stamp['uri'], 'width' => max(1, $width), 'height' => max(1, $height)];
        }

        $signatureBox = null;
        if ($signature !== null) {
            $height = $signatureHeight;
            $width = (int) round($height * $signature['width'] / max(1, $signature['height']));
            if ($width > $maxSignatureWidth) {
                $width = $maxSignatureWidth;
                $height = (int) round($width * $signature['height'] / max(1, $signature['width']));
            }
            $signatureBox = ['uri' => $signature['uri'], 'width' => max(1, $width), 'height' => max(1, $height)];
        }

        $signatureLeft = $stampBox === null ? 0 : (int) round($stampBox['width'] * (1 - self::OVERLAP));
        $totalWidth = max(
            $stampBox['width'] ?? 0,
            $signatureBox === null ? 0 : $signatureLeft + $signatureBox['width'],
        );
        $totalHeight = max($stampBox['height'] ?? 0, $signatureBox['height'] ?? 0);

        if ($stampBox !== null) {
            $stampBox += ['left' => 0, 'top' => intdiv($totalHeight - $stampBox['height'], 2)];
        }
        if ($signatureBox !== null) {
            $signatureBox += ['left' => $signatureLeft, 'top' => intdiv($totalHeight - $signatureBox['height'], 2)];
        }

        return [
            'width' => max(1, $totalWidth),
            'height' => max(1, $totalHeight),
            'signature' => $signatureBox,
            'stamp' => $stampBox,
        ];
    }
}
