# Panduan Pengembang SIP-MAGANG

Catatan teknis untuk pengembang yang melanjutkan atau merawat aplikasi. Teks antarmuka, label, dan
komentar ditulis dalam Bahasa Indonesia; pertahankan kebiasaan ini untuk teks baru.

## Teknologi

- Laravel 13, PHP 8.3, Breeze (autentikasi), Sanctum (token API)
- PostgreSQL untuk server; pengujian memakai SQLite `:memory:` (lihat `phpunit.xml`)
- Blade, Tailwind CSS 3, dan Alpine.js, dibundel oleh Vite
- `barryvdh/laravel-dompdf` untuk surat dan sertifikat, `simplesoftwareio/simple-qrcode` untuk QR verifikasi
- PHPUnit 12

## Perintah penting

```bash
composer dev                       # server, queue, scheduler, log, dan vite sekaligus
php artisan app:health             # cek heartbeat scheduler dan queue worker
php artisan test                   # seluruh pengujian
php artisan test --filter=nama_tes # satu pengujian
vendor/bin/pint --test             # cek gaya kode
php artisan migrate:fresh --seed   # data demo lengkap (hanya local/testing)
php artisan db:seed --class=DataBesarDemoSeeder  # tambahan ratusan mahasiswa fiktif untuk uji data besar
php artisan optimize:clear         # bersihkan cache setelah mengubah view, rute, atau config
```

Demo di jaringan kantor (LAN) dan pembuatan zip distribusi dijelaskan di `PANDUAN_DEMO.md`.
Skrip pendukungnya ada di `scripts/` (lihat `scripts/README.md`).

## Peran dan hak akses

- `users.role` berupa teks: `super_admin`, `admin` (Admin Dinas), `supervisor` (Atasan),
  `mentor`/`pembimbing` (mentor lapangan), `dosen`/`academic_advisor` (pembimbing kampus atau
  sekolah), `universitas` (admin kampus atau sekolah), `mahasiswa` (peserta magang). Nama
  `dosen`/`mahasiswa` hanya kode internal; antarmuka memakai istilah Pembimbing dan Peserta Magang.
- Middleware `CheckRole` (alias `role`) menangani alias peran dan memberi Super Admin akses ke
  semua gerbang admin. Admin `admin` tanpa `agency_profile_id` diperlakukan sebagai Super Admin.
- Admin dinas dibatasi `agency_profile_id`; pengguna kampus atau sekolah dibatasi `university_id`.
- Rute dikelompokkan per peran di `routes/web.php` (`student.*`, `admin.*`, `mentor.*`,
  `lecturer.*`, `university.*`, `supervisor.*`), dengan controller di namespace yang sama.

## Alur data utama

- `Application` (pengajuan peserta ke `Unit` milik `AgencyProfile`) mendapat satu `Placement`
  saat diterima. `Placement` menghubungkan mentor dan pembimbing serta memiliki `logbooks`,
  `finalreport`, `evaluation`, dan `certificate`.
- Status pengajuan memakai enum `App\Enums\ApplicationStatus`:
  `pending → verified → accepted → active → completed`, ditambah `rejected` dan `resigned`.
  Enum ini satu-satunya sumber label, warna lencana, dan izin.
- `accepted → active` terjadi otomatis lewat perintah terjadwal `app:sync-internship-status`.
  `active → completed` terjadi lewat `Placement::syncCompletionStatus()` setelah laporan akhir
  disetujui dan nilai lengkap.
- Syarat sertifikat ada di `Application::certificateBlockers()`; alasan dan langkah perbaikan
  untuk peserta ada di `Application::certificateHoldGuide()`.
- Verifikasi publik tanpa login: `/verify-letter/{token}` dan `/verify-certificate/{token}`.

## Pengaturan Sistem

- Halaman Super Admin `/admin/pengaturan-sistem`. Butir pengaturan didefinisikan di
  `App\Settings\SettingRegistry` (kunci, label, aturan validasi, nilai bawaan). Nilai yang diubah
  disimpan di `system_settings`, riwayat dan jadwalnya di `system_setting_revisions`.
- Baca nilai selalu lewat `App\Support\Setting::get()`. Ekspor dan impor JSON lewat `SettingsTransfer`.
- Dokumen resmi membaca pejabat, logo, mode pengesahan, redaksi, kertas, dan nomor surat lewat
  `DocumentSettingsResolver`. Saat surat atau sertifikat terbit, isinya dibekukan di
  `document_snapshots`, sehingga dokumen lama tidak berubah.
- `tests/Fixtures/golden` mengunci keluaran HTML dokumen bawaan. Jangan merekam ulang berkas ini;
  bila pengujian golden gagal, berarti keluaran dokumen berubah dan perlu diperiksa.
- Kebijakan nilai dibaca lewat `App\Support\EvaluationPolicy::for($university, $placement)`.

## Hal yang perlu diperhatikan

- Status bisa berupa enum atau teks mentah. Bandingkan dengan
  `$status instanceof \BackedEnum ? $status->value : $status`.
- Migrasi harus berjalan di PostgreSQL dan SQLite. Perintah khusus PostgreSQL dibungkus pengecekan driver.
- Jangan mengirim model Eloquent utuh ke `@json`/`json_encode` di Blade; petakan ke array dulu.
- Berkas pribadi (dokumen pengajuan, lampiran logbook, foto peserta, lampiran tiket) disimpan di
  disk privat `local` dan hanya disajikan lewat rute yang memeriksa izin. Jangan menautkannya
  dengan `asset('storage/...')`.
- Ekstensi berkas unggahan ditentukan dari isinya dengan `App\Support\SafeUpload::extension()`.
- Kampus atau sekolah pengguna ditentukan lewat `App\Services\UniversityResolver`, bukan pencarian nama.
- Pengalihan dari masukan pengguna lewat `Controller::safeReturnTo()`; sel CSV lewat `App\Support\CsvSafe::row()`.
- Akun yang dibuat atau direset staf memakai kata sandi sementara acak
  (`issueTemporaryPasswordFor`). Jangan menulis kata sandi tetap di kode aplikasi.
- Server produksi butuh cron `php artisan schedule:run` tiap menit dan `php artisan queue:work`
  permanen. Status keduanya tampil di dasbor Super Admin.
- Kode QR dibuat lokal. Jangan memakai layanan QR eksternal.
- `DatabaseSeeder` hanya berjalan di `local`, `testing`, atau `development`. Di produksi, Super
  Admin pertama dibuat dengan `php artisan app:create-super-admin {email}`.
- Halaman Blade besar dipecah menjadi partial `@include`. Variabel yang dibuat di dalam satu
  partial tidak terlihat oleh partial berikutnya.

## Kebiasaan kerja

- Cek nama kolom di `database/migrations/` sebelum menulis query. Gunakan `DB::transaction`
  untuk penulisan ke beberapa tabel dan binding parameter untuk SQL mentah.
- Controller dibuat tipis; logika yang panjang dipindah ke `app/Services/`.
- Selesai berarti `php -l` pada berkas yang diubah dan `php artisan test` sama-sama lolos.
- Repo bersifat publik. Berkas contoh harus dibuat oleh kode (seeder), jangan pernah memakai
  unggahan asli atau data pribadi.
