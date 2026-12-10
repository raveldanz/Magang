<?php

namespace App\Settings;

use App\Models\SystemFeedback;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\ContentModeration\ProfanityFilterService;
use App\Support\ApplicationApprovalPolicy;
use App\Support\EvaluationAspects;
use App\Support\EvaluationPolicy;
use App\Support\FinalReportPolicy;
use App\Support\Grade;
use App\Support\LogbookCompletionPolicy;
use App\Support\ParticipantDocumentPolicy;
use App\Support\RoleWorkflow;
use App\Support\SiteHome;
use App\Support\SiteIdentity;
use Illuminate\Validation\Rule;

final class SettingRegistry
{
    /** @var array<string, SettingDefinition>|null */
    private ?array $definitions = null;

    /**
     * @return array<int, array{slug: string, label: string, group: string, sections: array<string, string>}>
     */
    public function categories(): array
    {
        return [
            ['slug' => 'identitas', 'label' => 'Identitas', 'group' => 'Tampilan', 'sections' => [
                'aplikasi' => 'Nama dan warna',
                'media' => 'Logo dan favicon',
                'instansi' => 'Kontak dan profil instansi',
                'beranda' => 'Beranda',
                'pengumuman' => 'Pengumuman',
                'kaki-halaman' => 'Kaki halaman',
                'panduan' => 'Panduan',
            ]],
            ['slug' => 'dokumen', 'label' => 'Dokumen', 'group' => 'Tampilan', 'sections' => [
                'pengesahan' => 'Pengesahan',
                'pejabat' => 'Pejabat',
                'logo-kop' => 'Logo kop',
                'redaksi' => 'Redaksi',
                'nomor-tema' => 'Nomor dan tema',
                'isi-kertas' => 'Isi dan kertas',
                'cek-keaslian' => 'Cek keaslian',
            ]],
            ['slug' => 'galeri-proyek', 'label' => 'Galeri Proyek', 'group' => 'Tampilan', 'sections' => ['tampil' => 'Tampilan publik', 'kategori' => 'Kategori']],
            ['slug' => 'alur-peran', 'label' => 'Alur Peran', 'group' => 'Alur', 'sections' => [
                'peran' => 'Peran',
                'tenggat' => 'Tenggat',
                'persetujuan' => 'Persetujuan pengajuan',
                'sertifikat' => 'Sertifikat',
            ]],
            ['slug' => 'pendaftaran', 'label' => 'Pendaftaran', 'group' => 'Alur', 'sections' => [
                'email' => 'Email pendidikan',
                'periode' => 'Periode pendaftaran',
                'jalur-kelompok' => 'Jalur dan kelompok',
                'bidang-durasi' => 'Bidang dan durasi',
                'profil' => 'Profil peserta',
                'petunjuk' => 'Petunjuk pengajuan',
                'berkas-mahasiswa' => 'Berkas perguruan tinggi',
                'berkas-siswa' => 'Berkas sekolah',
            ]],
            ['slug' => 'penilaian', 'label' => 'Penilaian', 'group' => 'Alur', 'sections' => [
                'aspek' => 'Aspek penilaian',
                'bobot' => 'Bobot bawaan',
                'huruf-mutu' => 'Huruf mutu',
                'predikat' => 'Predikat',
                'kelulusan' => 'Nilai minimum',
            ]],
            ['slug' => 'laporan', 'label' => 'Laporan', 'group' => 'Alur', 'sections' => [
                'kelulusan' => 'Syarat kelulusan',
                'logbook' => 'Pengisian logbook',
                'akhir' => 'Laporan akhir',
                'kalender' => 'Kalender hari kerja',
            ]],
            ['slug' => 'data-institusi', 'label' => 'Data Institusi', 'group' => 'Sistem', 'sections' => ['sekolah' => 'Sekolah', 'kampus' => 'Kampus']],
            ['slug' => 'komunikasi', 'label' => 'Komunikasi', 'group' => 'Sistem', 'sections' => ['email' => 'Email', 'chat' => 'Chat', 'pengingat' => 'Pengingat', 'tiket' => 'Tiket bantuan', 'saringan' => 'Saringan konten', 'push' => 'Push browser']],
            ['slug' => 'keamanan', 'label' => 'Keamanan', 'group' => 'Sistem', 'sections' => ['akun' => 'Akun dan sesi', 'pemeliharaan' => 'Pemeliharaan', 'data-pribadi' => 'Data pribadi', 'cadangan' => 'Cadangan database']],
        ];
    }

    /**
     * @return array<string, SettingDefinition>
     */
    public function definitions(): array
    {
        return $this->definitions ??= $this->buildDefinitions();
    }

    /**
     * @return array<string, SettingDefinition>
     */
    private function buildDefinitions(): array
    {
        $sertifikatSuratOptions = [
            'tte_qr' => 'TTE ber-QR',
            'basah' => 'Tanda tangan basah',
            'gabungan' => 'Gabungan',
        ];

        $list = [
            new SettingDefinition(
                key: 'dokumen.pengesahan.sertifikat',
                category: 'dokumen',
                section: 'pengesahan',
                label: 'Pengesahan sertifikat dan transkrip',
                help: 'Cara pengesahan yang dipakai pada sertifikat dan transkrip.',
                type: 'select',
                default: 'tte_qr',
                rules: ['required', 'string', Rule::in(array_keys($sertifikatSuratOptions))],
                options: $sertifikatSuratOptions,
                usedIn: 'Sertifikat dan transkrip',
                keywords: ['sertifikat', 'transkrip', 'tte', 'tanda tangan', 'pengesahan'],
            ),
            new SettingDefinition(
                key: 'dokumen.pengesahan.surat',
                category: 'dokumen',
                section: 'pengesahan',
                label: 'Pengesahan surat penerimaan',
                help: 'Cara pengesahan yang dipakai pada surat penerimaan.',
                type: 'select',
                default: 'tte_qr',
                rules: ['required', 'string', Rule::in(array_keys($sertifikatSuratOptions))],
                options: $sertifikatSuratOptions,
                usedIn: 'Surat penerimaan',
                keywords: ['surat', 'penerimaan', 'tte', 'tanda tangan', 'pengesahan'],
            ),
            new SettingDefinition(
                key: 'dokumen.redaksi.sertifikat_judul',
                category: 'dokumen',
                section: 'redaksi',
                label: 'Judul sertifikat',
                help: 'Judul utama yang tercetak di sertifikat.',
                type: 'text',
                default: 'SERTIFIKAT',
                rules: ['required', 'string', 'max:40'],
                usedIn: 'Sertifikat',
                keywords: ['sertifikat', 'judul', 'redaksi'],
            ),
            new SettingDefinition(
                key: 'dokumen.redaksi.sertifikat_subjudul',
                category: 'dokumen',
                section: 'redaksi',
                label: 'Subjudul sertifikat',
                help: 'Subjudul yang tercetak di bawah judul sertifikat.',
                type: 'text',
                default: 'MAGANG',
                rules: ['required', 'string', 'max:40'],
                usedIn: 'Sertifikat',
                keywords: ['sertifikat', 'subjudul', 'redaksi'],
            ),
        ];

        $list[] = new SettingDefinition(
            key: 'dokumen.redaksi.sertifikat_narasi',
            category: 'dokumen',
            section: 'redaksi',
            label: 'Narasi sertifikat',
            help: 'Narasi penghargaan pada sertifikat, tiap baris menjadi satu paragraf.',
            type: 'template',
            default: "Atas partisipasinya dalam mengikuti kerja magang\ndi Dinas Perpustakaan dan Kearsipan Kota Surabaya",
            rules: ['required', 'string', 'max:2000'],
            options: ['placeholders' => ['instansi']],
            usedIn: 'Sertifikat',
            keywords: ['sertifikat', 'narasi', 'redaksi'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.redaksi.surat_pembuka',
            category: 'dokumen',
            section: 'redaksi',
            label: 'Paragraf pembuka surat',
            help: 'Paragraf pembuka pada surat penerimaan.',
            type: 'template',
            default: 'Menindaklanjuti surat permohonan izin {jenis_kegiatan} dari {jenis_lembaga} Saudara, bersama ini disampaikan bahwa Pemerintah Kota Surabaya melalui {instansi} menyetujui / menerima {sasaran} berikut:',
            rules: ['required', 'string', 'max:2000'],
            options: ['placeholders' => ['jenis_kegiatan', 'jenis_lembaga', 'instansi', 'sasaran']],
            usedIn: 'Surat penerimaan',
            keywords: ['surat', 'pembuka', 'redaksi'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.redaksi.surat_pelaksanaan',
            category: 'dokumen',
            section: 'redaksi',
            label: 'Paragraf pelaksanaan surat',
            help: 'Paragraf pelaksanaan pada surat penerimaan.',
            type: 'template',
            default: 'Untuk melaksanakan Praktik Kerja Magang pada **{instansi}** dengan jadwal pelaksanaan mulai tanggal **{tanggal_mulai}** s.d. **{tanggal_selesai}** pada Unit Kerja **{unit}**. Untuk informasi lebih lanjut, silakan hubungi **{narahubung}** selaku narahubung magang.',
            rules: ['required', 'string', 'max:2000'],
            options: ['placeholders' => ['instansi', 'tanggal_mulai', 'tanggal_selesai', 'unit', 'narahubung']],
            usedIn: 'Surat penerimaan',
            keywords: ['surat', 'pelaksanaan', 'redaksi'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.redaksi.surat_penutup',
            category: 'dokumen',
            section: 'redaksi',
            label: 'Paragraf penutup surat',
            help: 'Paragraf penutup pada surat penerimaan.',
            type: 'template',
            default: 'Demikian surat pemberitahuan ini disampaikan untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerja samanya, diucapkan terima kasih.',
            rules: ['required', 'string', 'max:2000'],
            options: ['placeholders' => []],
            usedIn: 'Surat penerimaan',
            keywords: ['surat', 'penutup', 'redaksi'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.surat.narahubung',
            category: 'dokumen',
            section: 'pejabat',
            label: 'Narahubung magang',
            help: 'Nama narahubung yang disebut pada surat penerimaan.',
            type: 'text',
            default: 'Pak Nanang',
            rules: ['required', 'string', 'max:100'],
            usedIn: 'Surat penerimaan',
            keywords: ['narahubung', 'kontak', 'pejabat'],
        );

        $nomorSuratModeOptions = [
            'manual_dispusip' => 'Urutan manual Dispusip',
            'otomatis_dispusip' => 'Urutan otomatis Dispusip',
            'manual' => 'Nomor lengkap manual (format lama)',
            'otomatis' => 'Otomatis dengan pola khusus',
        ];

        $list[] = new SettingDefinition(
            key: 'dokumen.nomor_surat.mode',
            category: 'dokumen',
            section: 'nomor-tema',
            label: 'Mode nomor surat',
            help: 'Cara penentuan nomor surat saat ACC.',
            type: 'select',
            default: 'manual_dispusip',
            rules: ['required', 'string', Rule::in(array_keys($nomorSuratModeOptions))],
            options: $nomorSuratModeOptions,
            usedIn: 'Surat penerimaan',
            keywords: ['nomor surat', 'mode', 'otomatis', 'manual'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.nomor_surat.pola',
            category: 'dokumen',
            section: 'nomor-tema',
            label: 'Pola nomor surat',
            help: 'Pola penomoran surat, wajib memuat {NUMBER}.',
            type: 'text',
            default: '500.12.2/{NUMBER}/436.7.14/{YEAR}',
            rules: ['required', 'string', 'max:255', 'regex:/\{NUMBER\}/'],
            usedIn: 'Surat penerimaan',
            keywords: ['nomor surat', 'pola', 'format'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.sertifikat.tampil_transkrip',
            category: 'dokumen',
            section: 'isi-kertas',
            label: 'Tampilkan transkrip',
            help: 'Menampilkan transkrip nilai pada sertifikat.',
            type: 'bool',
            default: true,
            rules: ['required', 'boolean'],
            usedIn: 'Sertifikat',
            keywords: ['transkrip', 'sertifikat', 'nilai'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.sertifikat.tampil_nilai_angka',
            category: 'dokumen',
            section: 'isi-kertas',
            label: 'Tampilkan nilai angka',
            help: 'Menampilkan kolom Skor dan Skor Tertimbang pada transkrip.',
            type: 'bool',
            default: true,
            rules: ['required', 'boolean'],
            usedIn: 'Transkrip',
            keywords: ['nilai', 'angka', 'skor', 'transkrip'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.sertifikat.tampil_foto',
            category: 'dokumen',
            section: 'isi-kertas',
            label: 'Tampilkan foto peserta',
            help: 'Menampilkan foto profil peserta di samping biodata transkrip. Peserta tanpa foto tetap dicetak tanpa foto.',
            type: 'bool',
            default: false,
            rules: ['required', 'boolean'],
            usedIn: 'Transkrip',
            keywords: ['foto', 'peserta', 'transkrip', 'sertifikat'],
        );

        $list[] = new SettingDefinition(
            key: 'dokumen.sertifikat.tampil_proyek',
            category: 'dokumen',
            section: 'isi-kertas',
            label: 'Tampilkan judul proyek',
            help: 'Menambahkan baris Judul Proyek pada biodata transkrip (paling banyak tiga proyek, termasuk proyek kelompok).',
            type: 'bool',
            default: false,
            rules: ['required', 'boolean'],
            usedIn: 'Transkrip',
            keywords: ['proyek', 'inovasi', 'judul', 'transkrip', 'sertifikat'],
        );

        $kertasOptions = ['A4' => 'A4', 'F4' => 'F4'];

        $list[] = new SettingDefinition(
            key: 'dokumen.kertas',
            category: 'dokumen',
            section: 'isi-kertas',
            label: 'Ukuran kertas dokumen',
            help: 'Ukuran kertas yang dipakai saat dokumen dicetak.',
            type: 'select',
            default: 'A4',
            rules: ['required', 'string', Rule::in(array_keys($kertasOptions))],
            options: $kertasOptions,
            usedIn: 'Semua dokumen',
            keywords: ['kertas', 'ukuran', 'cetak'],
        );

        $cekKeaslianOptions = [
            'lengkap' => 'Lengkap',
            'ringkas' => 'Ringkas (tanpa NIM dan nilai)',
        ];

        $list[] = new SettingDefinition(
            key: 'dokumen.cek_keaslian.rincian',
            category: 'dokumen',
            section: 'cek-keaslian',
            label: 'Rincian cek keaslian',
            help: 'Tingkat rincian data yang ditampilkan pada halaman cek keaslian. Hanya berlaku untuk dokumen yang terbit setelah perubahan.',
            type: 'select',
            default: 'lengkap',
            rules: ['required', 'string', Rule::in(array_keys($cekKeaslianOptions))],
            options: $cekKeaslianOptions,
            usedIn: 'Cek keaslian',
            keywords: ['cek keaslian', 'verifikasi', 'rincian'],
        );

        $windowModes = ['buka' => 'Selalu dibuka', 'tutup' => 'Ditutup', 'terjadwal' => 'Sesuai tanggal'];
        foreach (['pengajuan' => 'pengajuan magang', 'akun' => 'pendaftaran akun'] as $scope => $label) {
            $list[] = new SettingDefinition(
                key: "pendaftaran.{$scope}.mode",
                category: 'pendaftaran',
                section: 'periode',
                label: 'Periode '.$label,
                help: 'Pilih kapan '.$label.' dibuka. Untuk jadwal, isi tanggal mulai dan selesai dalam WIB.',
                type: 'select',
                default: 'buka',
                rules: ['required', 'string', Rule::in(array_keys($windowModes))],
                options: $windowModes,
                usedIn: ucfirst($label),
            );

            foreach (['mulai', 'selesai'] as $bound) {
                $list[] = new SettingDefinition(
                    key: "pendaftaran.{$scope}.{$bound}",
                    category: 'pendaftaran',
                    section: 'periode',
                    label: 'Tanggal '.$bound.' '.$label,
                    help: 'Tanggal ini termasuk dalam periode yang dibuka.',
                    type: 'date',
                    default: '',
                    rules: ['nullable', 'string', 'date_format:Y-m-d'],
                    usedIn: ucfirst($label),
                );
            }
        }

        foreach (['mahasiswa' => false, 'dosen' => true] as $role => $default) {
            $list[] = new SettingDefinition(
                key: 'pendaftaran.email_pendidikan.'.$role,
                category: 'pendaftaran',
                section: 'email',
                label: 'Wajib email pendidikan untuk '.$role,
                help: 'Saat aktif, alamat dari penyedia email pribadi umum ditolak ketika akun dibuat.',
                type: 'bool',
                default: $default,
                rules: ['required', 'boolean'],
                usedIn: 'Pendaftaran dan pembuatan akun',
                keywords: ['email', 'pendidikan', $role],
            );
        }

        $list[] = new SettingDefinition(
            key: 'alur.dpl_menilai',
            category: 'alur-peran',
            section: 'peran',
            label: 'Pembimbing Kampus/Sekolah ikut menilai',
            help: 'Pembimbing Kampus/Sekolah ikut memberi nilai akhir Peserta Magang.',
            type: 'bool',
            default: true,
            rules: ['required', 'boolean'],
            usedIn: 'Penilaian akhir',
            keywords: ['dpl', 'dosen pembimbing lapangan', 'nilai', 'penilaian'],
            risky: true,
            impact: 'dpl',
        );

        $list[] = new SettingDefinition(
            key: 'alur.tanpa_dpl.aktif',
            category: 'alur-peran',
            section: 'peran',
            label: 'Aktifkan alur tanpa Pembimbing Kampus/Sekolah',
            help: 'Mengizinkan penempatan magang berjalan tanpa Pembimbing Kampus/Sekolah.',
            type: 'bool',
            default: false,
            rules: ['required', 'boolean'],
            usedIn: 'Penempatan magang',
            keywords: ['dpl', 'tanpa dpl', 'peran'],
            risky: true,
        );

        $list[] = new SettingDefinition(
            key: 'alur.tanpa_dpl.tenggat_hari',
            category: 'alur-peran',
            section: 'tenggat',
            label: 'Tenggat nilai Pembimbing Kampus/Sekolah (hari)',
            help: 'Jumlah hari setelah tanggal selesai magang sebelum admin boleh menilai peserta tanpa nilai Pembimbing Kampus/Sekolah.',
            type: 'int',
            default: 14,
            rules: ['required', 'integer', 'min:1', 'max:180'],
            usedIn: 'Penempatan magang',
            keywords: ['tenggat', 'dpl', 'hari'],
        );

        foreach ([
            RoleWorkflow::INSTITUTION_ADMIN => ['peran', 'Portal Admin Kampus/Sekolah aktif', 'Saat dimatikan, Super Admin menangani persetujuan akun Pembimbing yang masih menunggu.', true],
            RoleWorkflow::ADVISOR_APPROVAL => ['peran', 'Akun Pembimbing baru perlu persetujuan', 'Jika dimatikan, akun baru dari kampus atau sekolah aktif yang sudah terverifikasi langsung aktif.', true],
            RoleWorkflow::LOGBOOK_AUTO_APPROVE => ['tenggat', 'Setujui logbook otomatis setelah tenggat', 'Hanya pemeriksaan lapangan yang masih tertunda dan tidak sedang memerlukan perbaikan.', false],
            RoleWorkflow::CERTIFICATE_AUTO_ISSUE => ['sertifikat', 'Terbitkan sertifikat otomatis', 'Proses terjadwal membuat sertifikat untuk peserta lulus yang memenuhi semua syarat.', false],
            RoleWorkflow::CERTIFICATE_APPROVAL => ['sertifikat', 'Sertifikat baru perlu pengesahan Atasan', 'Jika dimatikan, sertifikat baru langsung terbit. Sertifikat yang sedang diproses tetap mengikuti alur asalnya.', true],
        ] as $key => [$section, $label, $help, $default]) {
            $list[] = new SettingDefinition(
                key: $key, category: 'alur-peran', section: $section,
                label: $label, help: $help, type: 'bool', default: $default, rules: ['required', 'boolean'],
                risky: true, impact: 'role-workflow',
            );
        }
        $list[] = new SettingDefinition(
            key: RoleWorkflow::LOGBOOK_REVIEW_DAYS, category: 'alur-peran', section: 'tenggat',
            label: 'Tenggat pemeriksaan lapangan (hari)', help: 'Dihitung sejak logbook terakhir diperbarui.',
            type: 'int', default: 7, rules: ['required', 'integer', 'between:1,180'],
            risky: true, impact: 'role-workflow',
        );

        $approvalModes = ['ganda' => 'Ganda (Admin Dinas dan Atasan)', 'tunggal' => 'Tunggal (Admin Dinas)', 'delegasi' => 'Ganda dengan delegasi kepada Plt'];
        $list[] = new SettingDefinition(
            key: ApplicationApprovalPolicy::MODE, category: 'alur-peran', section: 'persetujuan',
            label: 'Cara menyetujui pengajuan', help: 'Persetujuan tunggal berlaku pada tahap verifikasi awal. Permohonan yang sudah menunggu Atasan tetap memerlukan persetujuan akhir.',
            type: 'select', default: 'ganda', rules: ['required', Rule::in(array_keys($approvalModes))], options: $approvalModes,
            risky: true, impact: 'role-workflow',
        );
        $list[] = new SettingDefinition(
            key: ApplicationApprovalPolicy::DELEGATE, category: 'alur-peran', section: 'persetujuan',
            label: 'ID akun Plt', help: 'Pilih Admin Dinas aktif sesuai instansi dan bidang. Plt hanya dapat mengesahkan pengajuan yang diteruskan oleh akun lain. Isi 0 untuk menghapus delegasi.',
            type: 'int', default: 0, rules: ['bail', 'required', 'integer', 'min:0',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if ((int) $value === 0) {
                        return;
                    }
                    $candidate = User::find((int) $value);
                    if (! $candidate || ! ApplicationApprovalPolicy::isEligibleDelegate($candidate)) {
                        $fail('Pilih ID akun Admin Dinas aktif yang terhubung dengan instansi.');
                    }
                },
            ],
            risky: true, impact: 'role-workflow',
        );

        foreach (['mahasiswa' => 'mahasiswa', 'siswa' => 'siswa sekolah'] as $track => $label) {
            $list[] = new SettingDefinition(
                key: 'pendaftaran.jalur.'.$track, category: 'pendaftaran', section: 'jalur-kelompok',
                label: 'Terima pengajuan '.$label,
                help: 'Buka jalur ini untuk pengajuan magang baru, baik sendiri maupun bersama kelompok.',
                type: 'bool', default: true, rules: ['required', 'boolean'], usedIn: 'Pengajuan magang',
            );
        }
        $list[] = new SettingDefinition(
            key: 'pendaftaran.kelompok.maks_anggota', category: 'pendaftaran', section: 'jalur-kelompok',
            label: 'Jumlah maksimum anggota kelompok',
            help: 'Hitung ketua sebagai satu anggota. Kelompok juga harus memenuhi sisa kuota bidang saat mengirim pengajuan.',
            type: 'int', default: Unit::MAX_GROUP_MEMBERS, rules: ['required', 'integer', 'min:2', 'max:2147483647'],
            usedIn: 'Pengajuan kelompok',
        );

        foreach (['min_bulan' => ['minimal', 1], 'maks_bulan' => ['maksimal', 12]] as $key => [$label, $default]) {
            $list[] = new SettingDefinition(
                key: 'pendaftaran.durasi.'.$key, category: 'pendaftaran', section: 'bidang-durasi',
                label: 'Durasi magang '.$label.' (bulan)', help: 'Dihitung dari tanggal mulai magang dalam bulan kalender.',
                type: 'int', default: $default, rules: ['required', 'integer', 'between:1,120'], usedIn: 'Pengajuan magang',
            );
        }
        $list[] = new SettingDefinition(
            key: 'pendaftaran.durasi.boleh_mulai_lampau', category: 'pendaftaran', section: 'bidang-durasi',
            label: 'Izinkan tanggal mulai yang sudah lewat', help: 'Jika dimatikan, tanggal mulai paling awal adalah hari ini (WIB).',
            type: 'bool', default: true, rules: ['required', 'boolean'], usedIn: 'Pengajuan magang',
        );

        foreach (['foto' => 'Foto profil', 'telepon' => 'Nomor HP', 'jurusan' => 'Jurusan', 'semester' => 'Semester atau kelas'] as $field => $label) {
            $list[] = new SettingDefinition(
                key: 'pendaftaran.profil.'.$field, category: 'pendaftaran', section: 'profil',
                label: $label.' wajib diisi', help: 'Berlaku saat peserta menyimpan profil.',
                type: 'bool', default: in_array($field, ['telepon', 'jurusan'], true),
                rules: ['required', 'boolean'], usedIn: 'Profil peserta',
            );
        }

        $list[] = new SettingDefinition(
            key: 'pendaftaran.petunjuk.teks', category: 'pendaftaran', section: 'petunjuk',
            label: 'Petunjuk pengajuan magang', help: 'Ditampilkan saat peserta memilih jalur pengajuan.',
            type: 'textarea', default: 'Tentukan metode pendaftaran magang yang akan diajukan. Silakan pelajari ketentuan masing-masing jalur di bawah ini sebelum melanjutkan ke pengisian formulir.',
            rules: ['required', 'string', 'max:3000'], usedIn: 'Formulir pengajuan',
        );

        $maxMb = max(1, intdiv(ParticipantDocumentPolicy::serverLimitKb(), 1024));
        foreach (['mahasiswa', 'siswa'] as $track) {
            foreach (ParticipantDocumentPolicy::DOCUMENTS as $field => $label) {
                $prefix = "pendaftaran.berkas.{$track}.{$field}";
                $section = 'berkas-'.$track;
                $usage = in_array($field, ['cv', 'id_card'], true) ? 'Profil dan pengajuan '.$track : 'Pengajuan '.$track;
                $list[] = new SettingDefinition(
                    key: $prefix.'.wajib', category: 'pendaftaran', section: $section,
                    label: $label.' wajib untuk '.$track,
                    help: 'Aktifkan untuk mewajibkan berkas ini saat pengajuan.',
                    type: 'bool', default: true, rules: ['required', 'boolean'], usedIn: $usage,
                );
                $list[] = new SettingDefinition(
                    key: $prefix.'.format', category: 'pendaftaran', section: $section,
                    label: 'Format '.$label.' untuk '.$track, help: 'Jenis berkas yang dapat diunggah.',
                    type: 'select', default: ParticipantDocumentPolicy::defaultFormat($field),
                    rules: ['required', 'string', Rule::in(array_keys(ParticipantDocumentPolicy::FORMATS))],
                    options: ParticipantDocumentPolicy::FORMATS, usedIn: $usage,
                );
                $list[] = new SettingDefinition(
                    key: $prefix.'.maks_mb', category: 'pendaftaran', section: $section,
                    label: 'Ukuran maksimum '.$label.' untuk '.$track.' (MB)',
                    help: 'Isi ukuran maksimum per berkas dalam MB. Batas unggah PHP juga berlaku.',
                    type: 'int', default: 2, rules: ['required', 'integer', 'min:1', 'max:'.$maxMb], usedIn: $usage,
                );
            }

            foreach (ParticipantDocumentPolicy::OPTIONAL_DOCUMENTS as $field => $label) {
                $prefix = "pendaftaran.berkas.{$track}.{$field}";
                $section = 'berkas-'.$track;
                $usage = 'Profil dan pengajuan '.$track;
                $list[] = new SettingDefinition(
                    key: $prefix.'.tampil', category: 'pendaftaran', section: $section,
                    label: 'Tampilkan '.$label.' untuk '.$track,
                    help: 'Bawaan tidak ditampilkan. Jika dicentang, kolom unggah '.mb_strtolower($label).' muncul di profil peserta dan ikut terlampir pada pengajuan.',
                    type: 'bool', default: false, rules: ['required', 'boolean'], usedIn: $usage,
                    keywords: ['transkrip', 'rapor', 'nilai', 'berkas'],
                );
                $list[] = new SettingDefinition(
                    key: $prefix.'.wajib', category: 'pendaftaran', section: $section,
                    label: $label.' wajib untuk '.$track,
                    help: 'Hanya berlaku bila '.mb_strtolower($label).' ditampilkan.',
                    type: 'bool', default: true, rules: ['required', 'boolean'], usedIn: $usage,
                );
                $list[] = new SettingDefinition(
                    key: $prefix.'.format', category: 'pendaftaran', section: $section,
                    label: 'Format '.$label.' untuk '.$track, help: 'Jenis berkas yang dapat diunggah.',
                    type: 'select', default: ParticipantDocumentPolicy::defaultFormat($field),
                    rules: ['required', 'string', Rule::in(array_keys(ParticipantDocumentPolicy::FORMATS))],
                    options: ParticipantDocumentPolicy::FORMATS, usedIn: $usage,
                );
                $list[] = new SettingDefinition(
                    key: $prefix.'.maks_mb', category: 'pendaftaran', section: $section,
                    label: 'Ukuran maksimum '.$label.' untuk '.$track.' (MB)',
                    help: 'Isi ukuran maksimum per berkas dalam MB. Batas unggah PHP juga berlaku.',
                    type: 'int', default: 2, rules: ['required', 'integer', 'min:1', 'max:'.$maxMb], usedIn: $usage,
                );
            }
        }

        foreach ([
            EvaluationAspects::MENTOR_KEY => ['Mentor Lapangan', University::DEFAULT_DINAS_COMPONENTS],
            EvaluationAspects::LECTURER_KEY => ['Pembimbing', University::DEFAULT_DPL_COMPONENTS],
        ] as $key => [$assessor, $defaults]) {
            $list[] = new SettingDefinition(
                key: $key,
                category: 'penilaian',
                section: 'aspek',
                label: 'Aspek bawaan '.$assessor,
                help: 'Tulis satu nama aspek per baris, maksimal 150 karakter per nama. Berlaku pada formulir yang belum dinilai dan memakai aspek bawaan.',
                type: 'textarea',
                default: implode("\n", $defaults),
                rules: ['bail', 'required', 'string', 'max:3000',
                    static function (string $attribute, mixed $value, \Closure $fail): void {
                        if (EvaluationAspects::parse($value) === null) {
                            $fail('Isi setidaknya satu nama aspek dengan maksimal 150 karakter per baris.');
                        }
                    },
                ],
                usedIn: 'Formulir penilaian '.$assessor,
                keywords: ['kriteria', 'komponen', 'rubrik'],
            );
        }

        $list[] = new SettingDefinition(
            key: EvaluationPolicy::DEFAULT_MENTOR_WEIGHT_KEY,
            category: 'penilaian',
            section: 'bobot',
            label: 'Bobot bawaan Mentor Lapangan (%)',
            help: 'Bobot Pembimbing otomatis melengkapi total hingga 100%. Bawaan ini dipakai saat perguruan tinggi baru ditambahkan dari direktori atau dipilih di kebijakan institusi.',
            type: 'int',
            default: EvaluationPolicy::DEFAULT_MENTOR_WEIGHT,
            rules: ['required', 'integer', 'between:0,100'],
            usedIn: 'Kebijakan penilaian institusi',
            keywords: ['persentase', 'pembimbing', 'skema gabungan'],
        );

        $list[] = new SettingDefinition(
            key: 'penilaian.nilai_minimum',
            category: 'penilaian',
            section: 'kelulusan',
            label: 'Nilai minimum untuk mendapat sertifikat',
            help: 'Isi 0 untuk menonaktifkan. Sertifikat peserta dengan nilai akhir di bawah angka ini ditahan, dan peserta mendapat pemberitahuan berisi alasan serta langkah perbaikannya. Peserta dengan nilai cukup dan sertifikat yang sudah terbit tidak terpengaruh.',
            type: 'int',
            default: 0,
            rules: ['required', 'integer', 'between:0,100'],
            usedIn: 'Syarat terbit sertifikat dan dasbor peserta',
            keywords: ['nilai minimum', 'lulus', 'kelulusan', 'sertifikat', 'tahan sertifikat'],
        );

        $list[] = new SettingDefinition(
            key: Grade::SETTING_KEY,
            category: 'penilaian',
            section: 'huruf-mutu',
            label: 'Batas minimum huruf mutu',
            help: 'Isi lima bilangan bulat berurutan untuk A, AB, B, BC, dan C, dipisahkan koma. Nilai di bawah batas C mendapat E.',
            type: 'text',
            default: Grade::formatThresholds(Grade::DEFAULT_THRESHOLDS),
            rules: ['bail', 'required', 'string', 'max:32',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (Grade::parseThresholds($value) === null) {
                        $fail('Isi lima batas nilai dari 1 sampai 100 dengan urutan menurun. Contoh 85, 75, 65, 55, 40.');
                    }
                },
            ],
            usedIn: 'Formulir dan perhitungan penilaian, transkrip, serta cek sertifikat',
            keywords: ['predikat', 'rentang', 'skala', 'nilai'],
            risky: true,
            impact: 'grade-scale',
        );

        foreach (Grade::DEFAULT_PREDICATES as $letter => $default) {
            $list[] = new SettingDefinition(
                key: 'penilaian.predikat.'.strtolower($letter),
                category: 'penilaian',
                section: 'predikat',
                label: 'Predikat '.$letter,
                help: 'Teks pada lembar penilaian akademik. Teks dibekukan ketika nilai akhir disimpan.',
                type: 'text',
                default: $default,
                rules: ['required', 'string', 'max:120'],
                usedIn: 'Lembar nilai pembimbing',
            );
        }

        $logbookModes = [
            'entry' => 'Minimal satu entri',
            'days' => 'Minimal jumlah hari',
            'percent' => 'Minimal persentase hari kerja',
        ];
        $list[] = new SettingDefinition(
            key: LogbookCompletionPolicy::MODE, category: 'laporan', section: 'kelulusan',
            label: 'Syarat logbook untuk lulus', help: 'Pada mode jumlah hari atau persentase, entri dengan tanggal sama dihitung satu kali dalam periode magang.',
            type: 'select', default: 'entry', rules: ['required', Rule::in(array_keys($logbookModes))], options: $logbookModes,
            risky: true, impact: 'completion-policy',
        );

        foreach ([
            LogbookCompletionPolicy::DAYS => ['Minimal hari tercatat', 'Dipakai pada mode jumlah hari.', 1, 3650],
            LogbookCompletionPolicy::PERCENT => ['Minimal hari kerja (%)', 'Dipakai pada mode persentase. Target dibulatkan ke atas.', 100, 100],
        ] as $key => [$label, $help, $default, $max]) {
            $list[] = new SettingDefinition(
                key: $key, category: 'laporan', section: 'kelulusan', label: $label, help: $help,
                type: 'int', default: $default, rules: ['required', 'integer', 'between:1,'.$max],
                risky: true, impact: 'completion-policy',
            );
        }

        foreach ([
            FinalReportPolicy::REQUIRED_COLLEGE_KEY => 'mahasiswa',
            FinalReportPolicy::REQUIRED_SCHOOL_KEY => 'siswa',
        ] as $key => $track) {
            $list[] = new SettingDefinition(
                key: $key, category: 'laporan', section: 'kelulusan', label: 'Laporan akhir wajib untuk '.$track,
                help: 'Jika aktif, laporan harus disetujui sebelum peserta dapat lulus.',
                type: 'bool', default: true, rules: ['required', 'boolean'],
                risky: true, impact: 'completion-policy',
            );
        }

        $list[] = new SettingDefinition(
            key: 'laporan.logbook.maks_mundur_hari', category: 'laporan', section: 'logbook',
            label: 'Batas pengisian mundur (hari)', help: 'Isi -1 untuk mengikuti batas periode yang berlaku, atau 0 untuk mengizinkan hanya hari ini. Berlaku pada entri baru dan perubahan tanggal.',
            type: 'int', default: -1, rules: ['required', 'integer', 'between:-1,3650'],
        );
        $list[] = new SettingDefinition(
            key: 'laporan.logbook.lampiran_wajib', category: 'laporan', section: 'logbook',
            label: 'Lampiran logbook wajib', help: 'Berlaku pada entri baru dan entri tanpa lampiran yang diperbaiki.',
            type: 'bool', default: false, rules: ['required', 'boolean'],
        );

        $list[] = new SettingDefinition(
            key: FinalReportPolicy::FORMAT_KEY, category: 'laporan', section: 'akhir',
            label: 'Format laporan akhir', help: 'Format yang dapat diunggah untuk laporan baru atau pengganti.',
            type: 'select', default: 'pdf', rules: ['required', Rule::in(array_keys(FinalReportPolicy::FORMATS))], options: FinalReportPolicy::FORMATS,
        );
        $list[] = new SettingDefinition(
            key: FinalReportPolicy::MAX_MB_KEY, category: 'laporan', section: 'akhir',
            label: 'Ukuran maksimum laporan akhir (MB)', help: 'Batas unggah server tetap berlaku.',
            type: 'int', default: FinalReportPolicy::DEFAULT_MAX_MB, rules: ['required', 'integer', 'between:1,'.FinalReportPolicy::MAX_CONFIGURABLE_MB],
        );

        foreach ([LogbookCompletionPolicy::SATURDAY => 'Sabtu', LogbookCompletionPolicy::SUNDAY => 'Minggu'] as $key => $day) {
            $list[] = new SettingDefinition(
                key: $key, category: 'laporan', section: 'kalender', label: $day.' termasuk hari kerja',
                help: 'Dipakai untuk menghitung target persentase hari kerja.',
                type: 'bool', default: false, rules: ['required', 'boolean'],
                risky: true, impact: 'completion-policy',
            );
        }
        $list[] = new SettingDefinition(
            key: LogbookCompletionPolicy::HOLIDAYS, category: 'laporan', section: 'kalender',
            label: 'Kalender libur', help: 'Isi satu libur per baris, misalnya 2026-12-25 | Hari Natal. Kosongkan untuk menghapus semua tanggal libur.',
            type: 'textarea', default: '', rules: ['nullable', 'string', 'max:12000',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || LogbookCompletionPolicy::parseHolidays($value) === null) {
                        $fail('Gunakan tanggal yang valid dan unik serta nama libur maksimal 100 karakter per baris.');
                    }
                },
            ],
            risky: true, impact: 'completion-policy',
        );

        $list[] = new SettingDefinition(
            key: SiteIdentity::NAME, category: 'identitas', section: 'aplikasi',
            label: 'Nama aplikasi', help: 'Dipakai pada judul tab, header dan email portal. Kosongkan untuk memakai nama bawaan.',
            type: 'text', default: '', rules: ['nullable', 'string', 'max:100'],
        );
        $list[] = new SettingDefinition(
            key: SiteIdentity::COLOR, category: 'identitas', section: 'aplikasi',
            label: 'Palet warna utama', help: 'Mengubah warna aksen di portal.',
            type: 'select', default: 'bawaan', rules: ['required', Rule::in(array_keys(SiteIdentity::PALETTES))],
            options: SiteIdentity::PALETTES,
        );
        foreach ([
            'alamat' => ['Alamat layanan magang', ['required', 'string', 'max:250']],
            'telepon' => ['Telepon layanan magang', ['required', 'string', 'max:45']],
            'email' => ['Email layanan magang', ['nullable', 'email', 'max:255']],
            'situs' => ['Situs layanan magang', ['nullable', 'url:http,https', 'max:255']],
        ] as $field => [$label, $rules]) {
            $list[] = new SettingDefinition(
                key: 'identitas.kontak.'.$field, category: 'identitas', section: 'instansi',
                label: $label, help: 'Ditampilkan di beranda publik.',
                type: 'text', default: SiteIdentity::CONTACT[$field], rules: $rules,
            );
        }

        array_push($list, ...SiteHome::definitions());

        $categories = SystemFeedback::DEFAULT_CATEGORIES;
        $list[] = new SettingDefinition(
            key: 'komunikasi.tiket.kategori', category: 'komunikasi', section: 'tiket', label: 'Kategori tiket bantuan',
            help: 'Satu kategori per baris dengan format kode|Nama kategori. Pertahankan kode untuk mengganti nama.',
            type: 'textarea', default: implode("\n", array_map(fn ($key, $label) => $key.'|'.$label, array_keys($categories), $categories)),
            rules: ['required', 'string', 'max:4000', function ($attribute, $value, $fail) {
                $seen = [];
                foreach (preg_split('/\R/', (string) $value) as $line) {
                    if (! preg_match('/^([a-z][a-z0-9_]{0,49})\|([^|\r\n]{1,100})$/u', trim($line), $match)
                        || trim($match[2]) === '' || $match[1] === 'laporan_chat' || isset($seen[$match[1]])) {
                        $fail('Periksa kode dan nama setiap kategori. Kode harus unik dan laporan_chat khusus untuk laporan pesan.');

                        return;
                    }
                    $seen[$match[1]] = true;
                }
            }],
        );
        foreach (['terlarang' => ProfanityFilterService::BAD_WORDS, 'pengecualian' => ProfanityFilterService::EXCEPTIONS] as $key => $words) {
            $list[] = new SettingDefinition(
                key: 'komunikasi.saringan.'.$key, category: 'komunikasi', section: 'saringan',
                label: $key === 'terlarang' ? 'Kata terlarang' : 'Pengecualian kata',
                help: 'Pisahkan kata dengan spasi, koma, atau baris baru.', type: 'textarea', default: implode("\n", $words),
                rules: ['nullable', 'string', 'max:12000', 'regex:/^[a-zA-Z0-9,\s-]*$/D'],
            );
        }

        array_push($list, ...InstitutionSyncDefinitions::all(), ...SecurityDefinitions::all(), ...GalleryDefinitions::all(), ...CommunicationDeliveryDefinitions::all(), ...CommunicationChatDefinitions::all(), ...CommunicationReminderDefinitions::all());

        $definitions = [];
        foreach ($list as $definition) {
            $definitions[$definition->key] = $definition;
        }

        return $definitions;
    }

    public function get(string $key): SettingDefinition
    {
        $definitions = $this->definitions();

        if (! isset($definitions[$key])) {
            throw new \InvalidArgumentException(sprintf('Kunci pengaturan "%s" tidak dikenal.', $key));
        }

        return $definitions[$key];
    }

    public function has(string $key): bool
    {
        return isset($this->definitions()[$key]);
    }

    /**
     * @return array<string, SettingDefinition>
     */
    public function forSection(string $category, string $section): array
    {
        return array_filter(
            $this->definitions(),
            fn (SettingDefinition $definition) => $definition->category === $category && $definition->section === $section
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return array_map(fn (SettingDefinition $definition) => $definition->default, $this->definitions());
    }

    /**
     * @return array<int, array{key: string, label: string, help: string, keywords: array<int, string>, url: string}>
     */
    public function searchIndex(): array
    {
        $index = [];

        foreach ($this->definitions() as $definition) {
            $index[] = [
                'key' => $definition->key,
                'label' => $definition->label,
                'help' => $definition->help,
                'keywords' => $definition->keywords,
                'url' => sprintf('/admin/pengaturan-sistem/%s#%s', $definition->category, $definition->section),
            ];
        }

        return $index;
    }
}
