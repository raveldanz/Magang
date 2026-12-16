# Skrip pendukung (`scripts/`)

Skrip ini dipakai untuk pemasangan, demo di jaringan kantor, dan pemeriksaan tampilan. Aplikasi
tidak bergantung pada folder ini saat berjalan di server.

## Pemasangan dan database

| Berkas | Dipakai oleh | Fungsi |
| --- | --- | --- |
| `setup_database.php` | `windows\PASANG.bat`, `windows\PERBARUI.bat` | Menyiapkan atau memperbarui database tanpa menghapus data |
| `pgsql_connect.php` | `windows\SAMBUNGKAN_POSTGRESQL.bat` | Menyambungkan aplikasi ke PostgreSQL |
| `pgsql_common.bat` | `windows\pgsql_ekspor.bat`, `windows\pgsql_impor.bat`, `windows\3_RESET_DATA_DEMO.bat` | Fungsi bersama ekspor dan impor PostgreSQL |
| `find_php.bat` | berkas `.bat` di folder utama | Mencari `php.exe` (portabel atau terpasang) |
| `fetch_master_schools.php` | pembaruan direktori sekolah | Mengambil ulang data sekolah nasional |
| `pre-commit-check.ps1` | hook git `pre-commit` | Membersihkan cache dan memeriksa sintaks PHP sebelum commit |

## Demo di jaringan kantor

| Berkas | Fungsi |
| --- | --- |
| `demo_preflight.php` | Memeriksa `.env`, migrasi, tautan storage, port, alamat IP, dan firewall sebelum demo |
| `demo_serve.bat` | Menjalankan beberapa server PHP sekaligus untuk 15-20 pengguna |
| `demo_gateway.php` | Membagi pengunjung ke server-server tersebut |
| `demo_warmup.php` | Memanaskan cache halaman sebelum demo |
| `demo_address_page.php` | Membuat halaman alamat demo untuk dibuka di ponsel |
| `demo_loadtest.php` | Uji beban (`php scripts/demo_loadtest.php --url=... --users=20`) |
| `keep_awake.ps1` | Mencegah laptop tidur selama demo |
| `qc_smoke.php` | Pemeriksaan cepat halaman utama setiap peran |
| `make_demo_zip.ps1` | Membuat zip demo siap pakai (tanpa `.git`, `node_modules`, log, dan token) |
| `build_demo_guide.php`, `build_it_guide.php` | Membuat PDF panduan demo dan panduan IT di `docs/` |

## Pemeriksaan tampilan (opsional)

Membutuhkan Google Chrome dan aplikasi yang sedang berjalan di `http://127.0.0.1:8000`.

| Berkas | Perintah | Fungsi |
| --- | --- | --- |
| `visual-guard.mjs` | dipanggil oleh `npm run test:visual` | Memastikan aset Vite sudah dibangun |
| `tier3_playwright_audit.mjs` | `npm run test:playwright` | Membuka rute utama setiap peran dan memeriksa tampilannya |
| `tier1_puppeteer_audit.mjs` | `npm run test:tier1` | Pemeriksaan cepat alur masuk |
| `stage_scenarios/*.json` | pengujian dan pemeriksaan tampilan | Daftar halaman per tahap |
