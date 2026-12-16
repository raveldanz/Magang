# SIP-MAGANG

Sistem Informasi Magang Dinas Perpustakaan dan Kearsipan (Dispusip) Kota Surabaya.

Aplikasi web untuk mengelola seluruh alur magang: pendaftaran peserta dari kampus dan sekolah,
verifikasi berkas, penempatan di unit bidang, logbook harian, laporan akhir, penilaian, sampai
sertifikat dengan kode QR yang bisa diperiksa keasliannya secara publik.

## Peran pengguna

| Peran | Tugas utama |
| --- | --- |
| Super Admin | Mengatur seluruh sistem lewat menu Pengaturan Sistem, data instansi, kampus dan sekolah, serta akun |
| Admin Dinas | Memverifikasi pengajuan, menempatkan peserta, menerbitkan surat dan sertifikat |
| Atasan | Mengesahkan pengajuan dan sertifikat |
| Mentor Lapangan | Membimbing peserta di dinas, memeriksa logbook, mengisi nilai lapangan |
| Admin Kampus atau Sekolah | Memantau peserta dari institusinya dan mengelola pembimbing |
| Pembimbing | Membimbing dari kampus atau sekolah, memeriksa laporan akhir, mengisi nilai akademik |
| Peserta Magang | Mendaftar, mengisi logbook, mengunggah laporan akhir dan proyek, mengunduh sertifikat |

## Fitur utama

- **Pengaturan Sistem** untuk Super Admin: periode pendaftaran, syarat berkas, kuota dan durasi,
  alur persetujuan, logbook dan laporan akhir, aspek dan bobot penilaian, nilai minimum, pejabat
  penanda tangan, logo, redaksi dan nomor surat, keamanan, galeri proyek, dan isi halaman depan.
  Perubahan bisa dijadwalkan, dibatalkan, dan dikembalikan tanpa mengubah kode.
- **Dokumen resmi** (surat balasan dan sertifikat) dengan tanda tangan elektronik atau basah.
  Isi dokumen dibekukan saat terbit, sehingga perubahan pengaturan tidak mengubah dokumen lama.
- **Logbook, laporan akhir, dan penilaian** dengan bobot mentor dan pembimbing yang bisa diatur.
- **Galeri proyek** peserta, chat antarpengguna, notifikasi, dan audit log.
- **Direktori kampus dan sekolah** yang tersinkron dengan PDDikti dan data sekolah nasional.

## Kebutuhan

- PHP 8.3 dengan ekstensi `pdo_pgsql`, `gd`, `zip`, `mbstring`, `openssl`, `xml`, `bcmath`, `curl`
- Composer 2
- Node.js 22.12 atau lebih baru dan npm (CI menggunakan Node.js 24)
- PostgreSQL 14 atau lebih baru (SQLite cukup untuk demo dan pengujian)

## Memasang di Windows (cara cepat)

1. `git clone https://github.com/raveldanz/Magang.git`
2. Klik dua kali `windows\PASANG.bat` (sekali saja, perlu internet). Tanpa pengaturan tambahan aplikasi
   memakai SQLite. Untuk PostgreSQL, salin `.env.example` menjadi `.env` dan isi bagian `DB_*`
   sebelum menjalankan `windows\PASANG.bat`.
3. Klik dua kali `windows\start_demo.bat`.

Sesudah `git pull`, jalankan `windows\PERBARUI.bat` untuk memasang paket baru dan memperbarui database
tanpa menghapus data. Panduan demo lengkap ada di [PANDUAN_DEMO.md](PANDUAN_DEMO.md).

## Memasang manual

```bash
git clone https://github.com/raveldanz/Magang.git
cd Magang
composer install
npm install
cp .env.example .env        # isi koneksi database
php artisan key:generate
php artisan storage:link
php artisan migrate --seed  # data demo hanya untuk lingkungan local/testing
npm run build
php artisan serve
```

Jalankan `npm install` lagi setiap kali `package.json` berubah.

## Server produksi

Lihat [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md). Langkah instalasi dari nol untuk petugas IT juga tersedia dalam bentuk PDF: [docs/Panduan_IT_Instalasi_Produksi_SIP-MAGANG.pdf](docs/Panduan_IT_Instalasi_Produksi_SIP-MAGANG.pdf). Ringkasnya:

- `php artisan migrate --force` setiap kali memperbarui kode
- cron `php artisan schedule:run` setiap menit
- `php artisan queue:work` berjalan terus (ulang dengan `php artisan queue:restart` setelah memperbarui kode)
- akun Super Admin pertama dibuat dengan `php artisan app:create-super-admin {email}`

Catatan arsitektur untuk pengembang ada di [docs/PANDUAN-PENGEMBANG.md](docs/PANDUAN-PENGEMBANG.md).

## Pengujian

```bash
php artisan test            # SQLite di memori
vendor/bin/pint --test      # gaya kode
```

## Struktur utama

```text
app/
  Http/Controllers/   Admin, Supervisor, Mentor, Lecturer (pembimbing), University, Student (peserta)
  Models/             Application, Placement, Logbook, FinalReport, Evaluation, Certificate, ...
  Services/           logika bisnis (dokumen, notifikasi, chat, sinkron institusi, pengaturan)
  Settings/           daftar butir Pengaturan Sistem
database/
  migrations/         skema tabel (PostgreSQL dan SQLite)
  seeders/            data master dan data demo
resources/views/      tampilan Blade per peran
routes/web.php        rute per peran
docs/                 panduan deploy, pengembang, dan demo
```
