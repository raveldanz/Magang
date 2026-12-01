<?php

namespace App\Services\Documents;

use Illuminate\Support\HtmlString;

/**
 * Merender templat redaksi dokumen (judul, narasi, paragraf surat): seluruh teks di-escape,
 * isian {kunci} diganti dari $vars, lalu **teks** menjadi <strong>teks</strong>. Urutan ini
 * membuat isian maupun markup bintang tidak bisa dipakai untuk menyuntik HTML.
 */
class TemplateRenderer
{
    public static function render(string $template, array $vars): HtmlString
    {
        $replacements = [];
        foreach ($vars as $key => $value) {
            $replacements['{'.$key.'}'] = e((string) $value);
        }

        // Tanda ** diproses lebih dulu pada templat (bukan pada nilai isian), lalu semua isian
        // diganti sekali jalan dengan strtr sehingga isian yang memuat "{x}" atau "**" tidak diproses ulang.
        $escaped = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', e($template));
        $escaped = $replacements ? strtr($escaped, $replacements) : $escaped;

        return new HtmlString($escaped);
    }

    /**
     * @param  array<string, mixed>  $vars
     * @return list<HtmlString>
     */
    public static function lines(string $template, array $vars): array
    {
        return array_map(
            fn (string $line) => static::render($line, $vars),
            preg_split('/\r\n|\r|\n/', $template)
        );
    }

    /**
     * @param  array<int, string>  $allowed
     * @return list<string>
     */
    public static function unknownPlaceholders(string $template, array $allowed): array
    {
        preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $template, $matches);

        return array_values(array_unique(array_diff($matches[1] ?? [], $allowed)));
    }
}
