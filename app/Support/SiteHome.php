<?php

namespace App\Support;

use App\Settings\SettingDefinition;

final class SiteHome
{
    private const HOME_PREFIX = 'identitas.beranda.';

    private const FOOTER_PREFIX = 'identitas.kaki_halaman.';

    private const REQUIREMENTS = 'Terbuka bagi mahasiswa D3/D4/S1 semua jurusan dan siswa SMK yang bermitra dengan Dinas Perpustakaan dan Kearsipan Kota Surabaya.';

    private const TITLE = 'Wujudkan Pengalaman Kerja Nyata di';

    private const EMPHASIS = 'Dispusip Surabaya';

    private const DESCRIPTION = 'Sistem Informasi Resmi Pelaksanaan Magang dan Praktik Kerja Lapangan (PKL) di lingkungan Dinas Perpustakaan dan Kearsipan Kota Surabaya. Bergabunglah dalam transformasi layanan otomasi perpustakaan modern, preservasi arsip digital, dan pembudayaan literasi masyarakat.';

    /** @return list<SettingDefinition> */
    public static function definitions(): array
    {
        return [
            self::text(self::HOME_PREFIX.'judul', 'beranda', 'Judul beranda', 'Bagian awal judul utama.', self::TITLE, 120),
            self::text(self::HOME_PREFIX.'penekanan', 'beranda', 'Teks penekanan judul', 'Teks berwarna di akhir judul utama.', self::EMPHASIS, 80, required: false),
            self::text(self::HOME_PREFIX.'deskripsi', 'beranda', 'Deskripsi beranda', 'Teks pengantar di bawah judul utama.', self::DESCRIPTION, 1200, multiline: true),
            self::text(self::HOME_PREFIX.'alur', 'beranda', 'Alur magang', 'Tulis satu langkah per baris. Kosongkan untuk menyembunyikan bagian ini.', '', 2500, multiline: true, required: false),
            self::text(self::HOME_PREFIX.'persyaratan', 'beranda', 'Persyaratan magang', 'Ganti keterangan bawaan untuk menampilkan persyaratan sebagai bagian tersendiri. Gunakan satu syarat per baris.', self::REQUIREMENTS, 2500, multiline: true, required: false),
            new SettingDefinition(
                key: self::HOME_PREFIX.'faq', category: 'identitas', section: 'beranda',
                label: 'Pertanyaan umum', help: 'Tulis satu pertanyaan dan jawaban per baris, dipisahkan tanda |.',
                type: 'textarea', default: '', rules: ['nullable', 'string', 'max:4000',
                    static function (string $attribute, mixed $value, \Closure $fail): void {
                        if (is_string($value) && count(self::questions($value)) !== count(self::lines($value))) {
                            $fail('Setiap baris perlu berisi pertanyaan dan jawaban yang dipisahkan tanda |.');
                        }
                    },
                ],
            ),
            self::text(self::HOME_PREFIX.'kontak', 'beranda', 'Petunjuk kontak', 'Tambahkan jam layanan atau cara menghubungi petugas. Alamat dan nomor telepon diatur di Kontak.', '', 1500, multiline: true, required: false),
            self::text(self::FOOTER_PREFIX.'hak_cipta', 'kaki-halaman', 'Teks hak cipta', 'Teks setelah simbol hak cipta dan tahun.', 'Dinas Perpustakaan dan Kearsipan Kota Surabaya. Hak Cipta Dilindungi.', 180),
            new SettingDefinition(
                key: self::FOOTER_PREFIX.'tahun', category: 'identitas', section: 'kaki-halaman',
                label: 'Tahun hak cipta', help: 'Isi 0 untuk memakai tahun berjalan secara otomatis.',
                type: 'int', default: 0, rules: ['required', 'integer', 'between:0,9999'],
            ),
            self::text(self::FOOTER_PREFIX.'deskripsi', 'kaki-halaman', 'Keterangan kaki halaman', 'Teks pendamping hak cipta.', 'Sistem Informasi Penerimaan, Logbook, Evaluasi dan Monitoring Magang Dispusip', 180, required: false),
            self::text(self::FOOTER_PREFIX.'tautan_label', 'kaki-halaman', 'Nama tautan', 'Teks tombol atau tautan di kaki beranda.', 'Informasi lebih lanjut', 80),
            new SettingDefinition(
                key: self::FOOTER_PREFIX.'tautan_url', category: 'identitas', section: 'kaki-halaman',
                label: 'URL tautan', help: 'Gunakan alamat https:// atau http://. Kosongkan untuk menyembunyikan tautan.',
                type: 'text', default: '', rules: ['nullable', 'string', 'url:http,https', 'max:500'],
            ),
        ];
    }

    private static function text(
        string $key,
        string $section,
        string $label,
        string $help,
        string $default,
        int $max,
        bool $multiline = false,
        bool $required = true,
    ): SettingDefinition {
        return new SettingDefinition(
            key: $key, category: 'identitas', section: $section, label: $label, help: $help,
            type: $multiline ? 'textarea' : 'text', default: $default,
            rules: [$required ? 'required' : 'nullable', 'string', 'max:'.$max],
        );
    }

    /** @return array{title:string, emphasis:string, description:string, legacy_requirements:?string, steps:list<string>, requirements:list<string>, questions:list<array{0:string,1:string}>, contact:string, has_details:bool, has_custom_copy:bool} */
    public static function home(): array
    {
        $read = static fn (string $key): string => (string) Setting::get(self::HOME_PREFIX.$key);
        $title = $read('judul');
        $emphasis = $read('penekanan');
        $description = $read('deskripsi');
        $requirements = $read('persyaratan');
        $steps = self::lines($read('alur'));
        $questions = self::questions($read('faq'));
        $contact = $read('kontak');
        $customRequirements = $requirements !== self::REQUIREMENTS ? self::lines($requirements) : [];

        return [
            'title' => $title, 'emphasis' => $emphasis, 'description' => $description,
            'legacy_requirements' => $requirements === self::REQUIREMENTS ? self::REQUIREMENTS : null, 'steps' => $steps,
            'requirements' => $customRequirements, 'questions' => $questions, 'contact' => $contact,
            'has_details' => $steps !== [] || $customRequirements !== [] || $questions !== [] || filled($contact),
            'has_custom_copy' => $title !== self::TITLE || $emphasis !== self::EMPHASIS || $description !== self::DESCRIPTION,
        ];
    }

    /** @return array{year:int|string, copyright:string, description:string, link_label:string, url:?string} */
    public static function footer(): array
    {
        $read = static fn (string $key): string => (string) Setting::get(self::FOOTER_PREFIX.$key);
        $url = $read('tautan_url');
        $validUrl = filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);

        return [
            'year' => (int) $read('tahun') ?: date('Y'), 'copyright' => $read('hak_cipta'),
            'description' => $read('deskripsi'), 'link_label' => $read('tautan_label'),
            'url' => $validUrl ? $url : null,
        ];
    }

    /** @return list<string> */
    private static function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", $value)), static fn (string $line): bool => $line !== ''));
    }

    /** @return list<array{0:string,1:string}> */
    private static function questions(string $value): array
    {
        $questions = [];
        foreach (self::lines($value) as $line) {
            [$question, $answer] = array_map('trim', array_pad(explode('|', $line, 2), 2, ''));
            if ($question !== '' && $answer !== '') {
                $questions[] = [$question, $answer];
            }
        }

        return $questions;
    }
}
