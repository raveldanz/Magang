# Panduan Serah Terima SIP-MAGANG

Panduan ini untuk pengelola di Dinas Perpustakaan dan Kearsipan Kota Surabaya setelah sistem diserahkan. Semua langkah bisa dikerjakan lewat menu aplikasi, kecuali bagian yang ditandai **(perlu IT)**.

## 1. Sebelum sistem dipakai sungguhan

1. **Ganti semua password bawaan.** Akun yang masih memakai password bawaan menampilkan peringatan kuning di setiap halaman sampai passwordnya diganti (menu profil > Ganti Password).
2. **Buat Super Admin kedua.** Pengaturan Sistem > Keamanan > Akun dan sesi > Tambah akun baru > Super Admin. Dengan dua Super Admin, sistem tetap bisa dikelola bila satu orang lupa password atau pindah tugas.
3. **Tandai akun penting sebagai Dilindungi.** Menu Pengguna > tombol **Lindungi** di baris akun (atau di halaman ubah akun). Akun Dilindungi tidak bisa dihapus, diubah perannya, dipindah instansi, atau dinonaktifkan sampai tandanya dilepas. Cocok untuk akun Kepala Dinas, Admin Dinas utama, dan Super Admin.
4. **Bersihkan data contoh.** Pengaturan Sistem > Keamanan > Akun dan sesi > Bersihkan data contoh. Lihat bagian 4.
5. **(perlu IT)** Saat pemasangan baru untuk pemakaian resmi, buat `.env` produksi dengan `APP_ENV=production` dan `APP_DEBUG=false`. Sebelum menerima data nyata, buat kunci aplikasi produksi dengan `php artisan key:generate --force`, simpan kuncinya di tempat aman, lalu jalankan `php artisan optimize`. Gunakan kunci produksi yang sama ketika memperbarui instalasi tersebut.

## 2. Panel Perawatan sistem di dasbor

Dasbor Super Admin menampilkan panel **Perawatan sistem**. Panel ini terbuka sendiri bila ada yang perlu ditindaklanjuti, dan setiap butir punya tombol menuju halaman perbaikannya:

- **Segera:** belum ada pejabat penandatangan yang berlaku, atau ruang disk server tinggal sedikit.
- **Perhatian:** masa berlaku pejabat habis dalam 60 hari, hanya ada satu Super Admin, cadangan otomatis mati atau terlambat, berkas log terlalu besar.
- **Info:** email belum diaktifkan, akun dinas yang masih memakai password bawaan, tema sertifikat tahun berjalan belum dibuat.

Butir hilang sendiri setelah masalahnya diselesaikan. Cukup buka dasbor sesekali, misalnya sepekan sekali.

## 3. Pengaman akun yang bekerja otomatis

Pengaman ini selalu aktif dan tidak bisa dimatikan dari menu:

- Super Admin terakhir tidak bisa dihapus atau diturunkan perannya.
- Admin Dinas aktif terakhir dan Atasan aktif terakhir di setiap instansi tidak bisa dihapus, dinonaktifkan, dipindah instansi, atau diubah perannya. Buat dulu penggantinya, baru akun lama boleh diubah.
- Tidak ada pengguna yang bisa menghapus, menonaktifkan, atau mengubah peran akunnya sendiri.
- Akun penting (Atasan atau Admin Dinas terakhir) tidak bisa menghapus akunnya sendiri dari halaman profil.
- Instansi atau kampus yang punya akun Dilindungi tidak bisa dihapus.
- Hapus massal di menu Pengguna otomatis melewati akun yang dilindungi pengaman di atas.

Pesan penolakan selalu menyebut alasannya dan langkah yang perlu diambil.

## 4. Membersihkan data contoh

Menu: Pengaturan Sistem > Keamanan > Akun dan sesi > **Bersihkan data contoh** (hanya Super Admin).

- Yang bisa dihapus hanya akun peserta, pembimbing kampus/sekolah, dan admin kampus/sekolah. Akun dinas (Super Admin, Admin Dinas, Atasan, Mentor) dan akun Dilindungi tidak pernah muncul di daftar.
- Saring berdasarkan peran, kampus/sekolah, atau nama/email, lalu centang akun yang akan dihapus.
- Halaman **Periksa sebelum menghapus** menunjukkan jumlah pengajuan, logbook, dan sertifikat yang ikut terhapus, serta peringatan bila ada peserta lain yang terdampak.
- Ketik `HAPUS DATA CONTOH` untuk melanjutkan. Sistem membuat **cadangan database lebih dulu**. Bila cadangan gagal dibuat, tidak ada data yang dihapus.
- Penghapusan dicatat di Log Audit (dasbor Super Admin).

Bila peserta sungguhan sudah mendaftar, tandai dulu akun mereka sebagai Dilindungi atau saring dengan teliti sebelum menghapus.

## 5. Lupa password

- **Pengguna biasa:** Super Admin atau Admin Dinas membuka menu Pengguna lalu menekan tombol **Reset** di baris akun tersebut. Password sementara tampil sekali dan wajib diganti saat masuk.
- **Semua Super Admin lupa password, di laptop paket demo:** klik dua kali `windows\BUAT_SUPER_ADMIN_DARURAT.bat` di folder aplikasi, isi email baru, lalu catat password sementara yang tampil.
- **Semua Super Admin lupa password, di server (perlu IT):** di folder aplikasi jalankan

  ```
  php artisan app:create-super-admin email.baru@surabaya.go.id --name="Nama Pengelola"
  ```

  Perintah ini membuat Super Admin baru dan menampilkan password sementaranya sekali. Masuk dengan akun itu, lalu atur ulang password akun lama.

- **Lupa password lewat email** hanya berjalan bila server sudah diatur untuk mengirim email. Selama `MAIL_MAILER=log`, halaman Lupa Password memberi tahu pengguna untuk menghubungi admin. **(perlu IT)** Untuk mengaktifkannya, isi `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` di `.env` dengan akun email dinas, lalu jalankan `php artisan config:clear`.

## 6. Cadangan dan pemulihan database

- Atur cadangan otomatis di Pengaturan Sistem > Keamanan > Cadangan database. Di halaman yang sama ada tombol buat cadangan sekarang dan unduh.
- Berkas cadangan tersimpan di `storage/app/backups` di server. Simpan salinan cadangan penting di tempat lain (misalnya penyimpanan dinas).
- Cadangan PostgreSQL memerlukan `pg_dump` dan mencakup struktur tabel serta data. Aplikasi mencari versi mayor yang sama dengan server di PATH dan di folder instalasi PostgreSQL. Jika alat terpasang di tempat lain, isi `PG_DUMP_PATH=` di `.env` dengan jalur lengkap ke programnya. Aplikasi melaporkan kegagalan bila cadangan tidak dapat dibuat.
- **Pemulihan PostgreSQL (perlu IT).** Buat database terpisah yang kosong dan pulihkan cadangan lengkap. Periksa kode keluar `psql`, tabel, dan data yang dipulihkan sebelum mengarahkan aplikasi ke database hasil pemulihan.

    ```
    createdb -h 127.0.0.1 -U nama_user_db sip_magang_pulih
    psql -X -v ON_ERROR_STOP=1 --single-transaction -h 127.0.0.1 -U nama_user_db -d sip_magang_pulih -f storage/app/backups/nama_berkas.sql
    ```

- Setelah pemulihan berhasil, sesuaikan `DB_DATABASE` di `.env` (atau nama database di `DB_URL` jika dipakai). Jalankan `php artisan optimize:clear`, lalu periksa koneksi dengan `php artisan app:health`.
- **Paket demo (SQLite).** Seluruh data ada di satu berkas `database/database.sqlite`. Cara paling mudah: hentikan aplikasi, lalu salin berkas itu ke tempat aman. Untuk memulihkan, hentikan aplikasi dan kembalikan salinannya.

## 6a. PostgreSQL untuk pemakaian sungguhan

- PostgreSQL disarankan untuk pemakaian sehari-hari: lebih tahan banyak pengguna sekaligus dan cadangannya lengkap. Di laptop paket demo, sambungkan lewat `windows\SAMBUNGKAN_POSTGRESQL.bat` (sekali saja).
- Indeks untuk tabel yang terus bertambah (notifikasi, log audit, chat, dokumen) dan indeks pencarian kampus atau sekolah (`pg_trgm`) dipasang otomatis oleh migrasi. Bila pengguna database tidak boleh memasang ekstensi, migrasi tetap berhasil; hanya pencarian kampus yang tidak dipercepat.
- PostgreSQL merawat statistiknya sendiri (autovacuum). Tidak ada perawatan rutin yang perlu dijadwalkan.

## 7. Tugas server yang wajib berjalan (perlu IT)

- Cron setiap menit: `php artisan schedule:run` (status penempatan harian, cadangan, pembersihan).
- Proses antrean permanen: `php artisan queue:work` (email dan notifikasi).
- Status keduanya terlihat di dasbor Super Admin. Cek juga dengan `php artisan app:health`.
- Penjadwal juga membersihkan sendiri tiap malam: job gagal yang lebih tua dari 30 hari, token API kedaluwarsa, dan token atur ulang password yang sudah lewat.
- Pakai `LOG_STACK=daily` di `.env` supaya log dibuat per hari dan dibuang otomatis setelah 14 hari (`LOG_DAILY_DAYS`). Dengan `LOG_STACK=single`, berkas `storage/logs/laravel.log` terus membesar.
- Jangan mengganti `APP_KEY` di `.env`. Bila terganti, semua pengguna hanya perlu masuk ulang, tetapi tidak ada data yang hilang.

Detail pemasangan server ada di `docs/DEPLOYMENT.md`.

## 8. Dokumen resmi tiap tahun

- **Pejabat penandatangan** punya tanggal mulai dan akhir berlaku (Pengaturan Sistem > Dokumen). Bila masa berlaku pejabat habis, surat dan sertifikat baru memakai pejabat cadangan dari tema sertifikat. Perbarui data pejabat setiap ada pergantian atau masa berlaku hampir habis.
- **Tema sertifikat** diatur per tahun di menu Sertifikat > Desain Sertifikat Tahunan. Siapkan tema tahun baru sebelum sertifikat pertama tahun itu diterbitkan.
- Dokumen yang sudah terbit tidak berubah walaupun pengaturan diganti, karena isinya dibekukan saat terbit.

## 9. Kejadian sehari-hari dan cara menanganinya

- **Mentor pindah tugas, pensiun, atau cuti panjang.** Menu Mentor > ubah mentor > **Pindahkan peserta ke mentor lain**. Semua peserta yang belum selesai pindah sekaligus, termasuk grup bimbingan di chat. Setelah itu akun mentor lama boleh dinonaktifkan. Bila akun mentor terlanjur dinonaktifkan, panel Perawatan sistem memberi tanda **Segera** sampai pesertanya dipindahkan.
- **Pembimbing kampus/sekolah berhenti.** Buka pengajuan peserta, ganti pembimbingnya, atau pakai tombol tanpa pembimbing kampus bila kampus tidak menunjuk pengganti.
- **Kepala Dinas atau Atasan berganti.** Buat akun Atasan baru dulu, baru nonaktifkan akun lama. Perbarui juga pejabat penandatangan di Pengaturan Sistem > Dokumen > Pejabat.
- **Admin salah menolak pengajuan.** Pengajuan yang ditolak tidak bisa dibuka lagi. Peserta mengajukan ulang dari dasbornya, dan sebagian data terisi otomatis.
- **Salah mentor, salah tanggal, atau masa magang diperpanjang.** Ubah lewat halaman detail pengajuan peserta.
- **Pimpinan meminta rekap peserta.** Menu Pengajuan, atur saringan status, bidang, atau instansi, lalu tekan **Unduh rekap**. Berkas CSV bisa dibuka di Excel.
- **Pergantian tahun.** Isi kalender libur tahun baru (Pengaturan Sistem > Laporan > Kalender libur) bila syarat kelulusan memakai jumlah hari logbook, siapkan tema sertifikat tahun baru bila desainnya diganti, dan periksa masa berlaku pejabat. Nomor surat otomatis mulai dari 1 lagi setiap tahun.

### Khusus laptop paket demo

- `1_MULAI_DEMO.bat` menyalakan aplikasi. Jalankan `windows\4_NYALA_OTOMATIS.bat` sekali supaya aplikasi menyala sendiri setiap kali akun Windows dibuka. Jalankan lagi untuk mematikannya.
- `windows\3_RESET_DATA_DEMO.bat` mengganti SEMUA data dengan data demo awal. Jangan dipakai setelah sistem dipakai sungguhan. Berkas ini meminta mengetik `RESET` dan menyimpan salinan data lama di `database\cadangan`.
- `windows\BUAT_SUPER_ADMIN_DARURAT.bat` membuat Super Admin baru bila tidak ada yang bisa masuk.
- Pakai alamat IP tetap untuk laptop ini (atur di router), karena tautan QR pada sertifikat yang sudah dicetak memakai alamat laptop saat dicetak.

## 10. Bila ada masalah

1. Baca pesan di layar: pesan penolakan selalu menyebut penyebabnya.
2. Lihat Log Audit (dasbor Super Admin > Log Audit) untuk mengetahui siapa mengubah apa.
3. Untuk perubahan pengaturan yang keliru, buka Pengaturan Sistem > Riwayat lalu kembalikan ke versi sebelumnya.
4. Untuk data yang terhapus, pulihkan dari cadangan (bagian 6) bersama tim IT.
