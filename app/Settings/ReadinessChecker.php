<?php

namespace App\Settings;

final class ReadinessChecker
{
    /**
     * Peringatan kesiapan pengaturan. Pemeriksaan pejabat diaktifkan setelah modul pejabat tersedia.
     *
     * @return array<int, array{message: string, detail: string, url: string}>
     */
    public function warnings(): array
    {
        return [];
    }
}
