# Inventaris Kustomisasi — Pengaturan Sistem SIP-MAGANG (draf diskusi)

Tanggal: 30/11/2026. Status: **draf untuk didiskusikan, belum rancangan final, belum ada kode.**

Tujuan: Super Admin dapat menyesuaikan sistem saat terjadi pergantian tahun, pejabat, logo, atau kebijakan
tanpa bantuan programmer, tanpa mengubah dokumen yang sudah terbit, dan tanpa mengubah alur yang sekarang
sampai Super Admin sendiri yang mengubahnya.

Keterangan kolom:
- **Sekarang**: `Kode` = tertanam di kode (butuh programmer), `Env` = diatur di berkas `.env`/config server,
  `Ada` = sudah bisa diubah di aplikasi (lokasinya disebut), `Sebagian` = ada tapi terbatas/tersebar.
- **Prioritas**: P1 = hampir pasti berubah tiap tahun/ganti pejabat atau bisa membuat peserta tertahan;
  P2 = sesekali berubah; P3 = jarang, teknis.
- Semua nilai bawaan = perilaku sekarang.

## A. Identitas dan tampilan situs

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| A1 | Nama aplikasi (judul tab, header, email) | Env `APP_NAME` | P2 | Nama portal diganti sesuai program baru |
| A2 | Logo header situs dan favicon | Kode (berkas + data-uri) | P1 | Logo Dispusip/Pemkot diperbarui |
| A3 | Nama pemerintah, instansi, singkatan | Ada (Profil Instansi) | P2 | Perubahan nomenklatur dinas |
| A4 | Alamat, telepon, email, situs instansi | Sebagian (Profil Instansi; alamat Siola juga tertanam di 3 tampilan) | P1 | Kantor pindah gedung |
| A5 | Isi halaman beranda: judul, alur, persyaratan, FAQ, kontak | Kode (`welcome.blade.php` ±430 baris) | P1 | Syarat magang atau alur berubah tiap tahun |
| A6 | Pengumuman/banner untuk semua atau per peran | Belum ada | P2 | "Pendaftaran gelombang 2 dibuka", "libur lebaran" |
| A7 | Warna utama situs | Kode | P3 | Penyesuaian identitas visual |
| A8 | Teks kaki halaman (hak cipta, tahun, tautan) | Kode | P3 | Tahun di kaki halaman masih tahun lalu |
| A9 | Buku panduan per peran (unggah PDF, tampil di menu Bantuan) | Belum ada | P3 | Mentor baru tiap tahun bertanya cara menilai |

## B. Dokumen resmi (surat dan sertifikat)

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| B1 | Deretan logo kop sertifikat (Surabaya, Dispusip, BerAKHLAK, Bangga Melayani, Zona Integritas, wordmark): unggah, urutan, tampil/sembunyi | Kode (6 berkas `public/images/certificates/`) | P1 | Logo kota/lembaga baru, program nasional berganti |
| B2 | Logo kop transkrip nilai | Kode (`logos_official_strip.png`) | P1 | Sama dengan B1 |
| B3 | Logo kop surat penerimaan | Ada (logo Profil Instansi) | P2 | — |
| B4 | Penandatangan sertifikat (nama, jabatan, pangkat, NIP, teks a.n.) | Ada (Tema Sertifikat per tahun) | P1 | Pejabat diganti, Plt |
| B5 | Penandatangan surat penerimaan | Ada (Profil Instansi), terpisah dari B4 | P1 | Admin lupa mengganti salah satunya |
| B6 | Narahubung surat balasan | Kode ("Pak Nanang") | P1 | Narahubung pindah tugas |
| B7 | Format nomor sertifikat | Ada (Tema) | P2 | Kode klasifikasi arsip berubah |
| B8 | Format/penomoran surat balasan | Sebagian (nomor diketik manual saat ACC) | P2 | Penomoran otomatis berurutan |
| B9 | Paragraf isi surat penerimaan (kalimat pembuka/penutup, tembusan) | Kode | P2 | Redaksi surat diminta diubah atasan |
| B10 | Mode pengesahan per jenis dokumen (sertifikat, transkrip, surat penerimaan): **TTE ber-QR** (sekarang) / **tanda tangan basah** (gambar tanda tangan + stempel) / **gabungan** (tanda tangan + stempel + QR kecil untuk cek keaslian) | Kode (hanya kotak TTE ber-QR; koreksi: sebelumnya ditulis "Ada") | P1 | TTE belum tersedia atau kampus meminta tanda tangan basah; tahun berikutnya kembali ke TTE |
| B11 | Warna dan nama tema sertifikat per tahun | Ada (Tema) | P2 | — |
| B12 | Kota tempat terbit | Ada (Tema, Profil) | P3 | — |
| B13 | Gambar tanda tangan dan stempel per penandatangan (unggah PNG transparan, atur ukuran dan posisi stempel) | Belum ada | P1 | Dibutuhkan mode tanda tangan basah di B10 |
| B14 | Satu daftar pejabat penandatangan (nama, jabatan, NIP, masa jabatan, Plt), lalu sertifikat dan surat cukup memilih dari daftar itu | Belum ada (B4 dan B5 diisi terpisah) | P1 | Pejabat diganti cukup sekali; Plt otomatis berlaku selama tanggal tugasnya |
| B15 | Bagian sertifikat yang tampil: halaman transkrip, nilai angka, predikat, foto peserta, judul proyek | Kode | P2 | Kampus SMK tidak memakai nilai angka |
| B16 | Redaksi sertifikat (judul, kalimat "telah melaksanakan magang…") | Kode | P2 | Redaksi diminta diubah atasan |
| B17 | Data yang tampil di halaman cek keaslian publik (NIM, kampus, nilai): lengkap atau ringkas | Kode | P2 | Pelindungan data pribadi: orang lain cukup tahu sertifikat asli |
| B18 | Ukuran kertas cetak (A4/F4) | Kode | P3 | Percetakan memakai F4 |

Pengaman wajib B: dokumen yang sudah terbit memakai salinan pengaturan saat terbit (logo, penandatangan,
narahubung, mode pengesahan). Halaman cek QR menampilkan versi saat terbit, bukan versi terbaru. Mode tanda
tangan basah hanya bisa dipilih bila gambar tanda tangan dan stempel penandatangan sudah diunggah.

Catatan temuan: halaman cek keaslian (`verify_certificate.blade.php`) punya rumus huruf mutu cadangan sendiri
(A ≥ 85, B ≥ 70, C) yang berbeda dari `Evaluation` (A ≥ 85, AB ≥ 75, …). Bila E3 dibuat bisa diubah, rumus
huruf mutu harus satu sumber.

## C. Alur dan peran

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| C1 | Peran Dosen/DPL dipakai atau tidak (global) | Sebagian (per kampus: `require_dpl`, `evaluation_scheme`, bobot DPL) | P1 | Tidak ada dosen yang mau menilai |
| C2 | Peran Admin Universitas dipakai atau tidak | Kode | P2 | Kampus tidak aktif memantau |
| C3 | Persetujuan ganda (Double ACC) Kepala Dinas/Supervisor nyala/mati, atau delegasi ke Plt | Kode | P1 | Kepala dinas cuti, pengajuan menumpuk |
| C4 | Tenggat penilaian DPL lalu "nilai tanpa DPL" oleh admin dengan alasan | Belum ada | P1 | Peserta tidak bisa cetak sertifikat |
| C5 | Tenggat pemeriksaan logbook oleh mentor lalu dianggap disetujui | Belum ada | P2 | Mentor sibuk |
| C6 | Persetujuan akun Pembimbing (DPL) oleh Super Admin/Admin Universitas | Kode | P2 | Volume akun dosen tinggi |
| C7 | Penerbitan sertifikat otomatis saat syarat lengkap vs manual | Sebagian | P2 | — |
| C8 | Sertifikat perlu persetujuan Supervisor sebelum terbit: nyala/mati | Kode (selalu lewat persetujuan Supervisor) | P2 | Supervisor kosong, sertifikat menumpuk |

Pengaman wajib C: peran yang dimatikan hanya disembunyikan dari menu dan alur; akun dan data tetap ada.
Sebelum disimpan tampil pratinjau dampak (jumlah akun, penilaian tertunda, pengajuan menunggu).

## D. Pendaftaran dan pengajuan

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| D1 | Buka/tutup pendaftaran, periode atau gelombang | Belum ada | P1 | Kuota tahun ini penuh |
| D2 | Jalur peserta aktif: mahasiswa, siswa SMK/SMA | Kode | P2 | Tahun ini hanya menerima mahasiswa |
| D3 | Berkas wajib per jalur (surat pengantar, proposal, CV, KTM/KTP): wajib/opsional, format, ukuran | Kode | P1 | Syarat berkas berubah |
| D4 | Batas anggota kelompok | Kode (`Unit::MAX_GROUP_MEMBERS`, rancangan Codex) | P2 | Kelompok terlalu besar |
| D5 | Kuota per unit/bidang | Ada (Instansi dan unit) | P2 | — |
| D6 | Unit/bidang tujuan dibuka/ditutup | Sebagian | P2 | Bidang sedang tidak menerima |
| D7 | Durasi magang minimal/maksimal; tanggal mulai boleh lewat atau tidak | Kode (sekarang boleh lewat, keputusan 22/11) | P2 | Kebijakan durasi minimal 1 bulan |
| D8 | Aturan email resmi untuk Pembimbing (.ac.id, .sch.id, .go.id) | Kode | P2 | Guru memakai email pribadi |
| D9 | Teks syarat/petunjuk di formulir pengajuan | Kode | P2 | — |
| D10 | Data profil peserta yang wajib (foto, nomor HP, jurusan, semester) | Kode | P2 | Dinas butuh nomor HP untuk dihubungi |
| D11 | Daftar akun peserta secara mandiri: dibuka/ditutup | Kode (selalu terbuka) | P2 | Di luar periode, akun baru tidak perlu dibuat |

## E. Penilaian

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| E1 | Komponen nilai mentor dan DPL bawaan: nama, jumlah | Sebagian (koreksi: per kampus sudah bisa di tab Kebijakan; bawaan global tertanam di `University::DEFAULT_*_COMPONENTS`) | P1 | Instrumen penilaian diganti untuk semua kampus |
| E2 | Bobot bawaan mentor vs DPL | Sebagian (per kampus) | P1 | Kebijakan 40/60 berubah |
| E3 | Rentang huruf mutu (A ≥ 85, AB ≥ 75, B ≥ 65, BC ≥ 55, C ≥ 40) | Kode (`Evaluation`) | P1 | Kampus/dinas memakai skala lain |
| E4 | Teks predikat ("Dengan Pujian", "Sangat Baik", …) | Kode | P2 | — |
| E5 | Pengecualian per institusi | Ada (tab Kebijakan kampus) | P2 | — |
| E6 | Nilai minimum lulus (di bawahnya tidak mendapat sertifikat, hanya surat keterangan) | Belum ada | P3 | Peserta bermasalah tetap tercetak sertifikat |

Pengaman wajib E: aturan nilai punya periode berlaku; nilai yang sudah final tidak dihitung ulang.

## F. Logbook dan laporan akhir

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| F1 | Syarat logbook untuk lulus (sekarang cukup 1 entri) | Kode | P1 | Minimal sekian hari hadir |
| F2 | Batas isi logbook mundur, lampiran wajib/opsional | Kode | P2 | — |
| F3 | Format dan ukuran laporan akhir (PDF/DOCX) | Kode | P2 | — |
| F4 | Laporan akhir wajib atau tidak untuk lulus (mis. siswa SMK) | Kode | P2 | — |
| F5 | Hari kerja logbook (Sabtu/Minggu) dan kalender libur nasional/cuti bersama | Belum ada | P2 | Dasar hitung kehadiran bila F1 diubah ke "minimal sekian persen hari kerja" |

## G. Data sekolah dan kampus

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| G1 | Sinkron sekolah/kampus nyala/mati, jadwal, batas waktu | Env | P2 | Internet kantor dibatasi |
| G2 | Uji koneksi sumber dan waktu sinkron terakhir | Sebagian (panel sinkron) | P3 | — |

## H. Komunikasi

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| H1 | Notifikasi email nyala/mati per jenis | Kode | P2 | Server email kantor belum siap |
| H2 | Chat: ukuran/jenis lampiran, anggota grup, pesan suara | Config (`config/chat.php`) | P3 | — |
| H3 | Peserta boleh memulai chat dengan siapa | Kode (`ChatContactDirectory`) | P3 | — |
| H4 | Pengingat otomatis: jarak pengingat masa magang lewat (sekarang tiap 7 hari), pengingat logbook kosong, pengingat tenggat penilaian | Kode (`SyncInternshipStatus`) | P2 | Pengingat terlalu jarang atau terlalu sering |
| H5 | Templat isi email/notifikasi (salam, penutup, tanda tangan email) | Kode | P3 | — |
| H6 | Kategori tiket bantuan (galat, saran fitur, pertanyaan, koordinasi, lainnya) | Kode (`FeedbackController`) | P3 | Perlu kategori "permintaan data" |
| H7 | Daftar kata terlarang dan pengecualian pada saringan konten | Kode (`ProfanityFilterService`) | P3 | Kata wajar ikut tersaring |
| H8 | Notifikasi push browser nyala/mati | Kode | P3 | — |

## I. Keamanan dan sistem

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| I1 | Wajib ganti kata sandi bawaan | Env | P3 | — |
| I2 | Masa berlaku token API | Env | P3 | — |
| I3 | Mode pemeliharaan dengan pesan | Artisan | P3 | Migrasi data |
| I4 | Riwayat perubahan pengaturan dan tombol kembalikan | Belum ada | Wajib | Salah ubah pengaturan |
| I5 | Lama sesi login sebelum keluar otomatis | Env (`SESSION_LIFETIME` 120 menit) | P3 | Komputer bersama di kantor |
| I6 | Fitur Login As: nyala/mati | Kode | P3 | Audit meminta fitur ini dimatikan |
| I7 | Batas percobaan login salah | Kode (5 kali) | P3 | — |
| I8 | Masa simpan data pribadi: berkas KTP/CV/surat dihapus atau diarsipkan N tahun setelah magang selesai | Belum ada | P2 | Kepatuhan UU Pelindungan Data Pribadi |
| I9 | Cadangan database terjadwal dan tombol unduh cadangan | Artisan (`ExportDatabaseSql`) | P3 | Sebelum pergantian tahun |

## J. Galeri proyek

| # | Yang bisa diubah | Sekarang | Prioritas | Studi kasus |
|---|---|---|---|---|
| J1 | Galeri proyek publik nyala/mati | Kode (selalu tampil) | P2 | Atasan belum mengizinkan karya tampil publik |
| J2 | Proyek perlu disetujui sebelum tampil publik, atau langsung tampil | Sebagian (moderasi ada, bawaan `is_public` = tampil) | P2 | Ada karya yang memuat data internal dinas |
| J3 | Daftar kategori proyek | Kode (`InternshipProject::CATEGORIES`) | P3 | Bidang baru |
| J4 | Jumlah proyek per tahun di galeri | Kode (3) | P3 | — |
| J5 | Komentar dan suka nyala/mati | Kode | P3 | Komentar tidak pantas |

## Pola sakelar mode

Usul user (tanda tangan: mode QR ↔ mode tanda tangan basah) bisa dijadikan pola yang sama untuk hal lain.
Satu sakelar berisi beberapa pilihan yang saling menggantikan. Pilihan bawaan selalu perilaku sekarang.

| Sakelar | Pilihan | Butir |
|---|---|---|
| Mode pengesahan | TTE ber-QR / tanda tangan basah / gabungan | B10, B13 |
| Mode penandatangan | Pejabat definitif / Plt (berlaku dari tanggal sampai tanggal) | B14 |
| Mode nomor surat | Diketik manual / otomatis berurutan | B8 |
| Mode persetujuan pengajuan | Ganda (Admin + Kepala Dinas) / tunggal / delegasi | C3 |
| Mode penilaian bawaan | Mentor dan DPL / mentor saja | C1, E2 |
| Mode terbit sertifikat | Lewat Supervisor / otomatis saat syarat lengkap | C7, C8 |
| Mode akun pembimbing | Perlu persetujuan / langsung aktif | C6 |
| Mode pendaftaran | Buka / tutup / terjadwal (tanggal buka dan tutup) | D1, D11 |
| Mode syarat logbook | Minimal 1 entri / minimal N hari / minimal N% hari kerja | F1, F5 |
| Mode cek keaslian | Lengkap / ringkas | B17 |
| Mode galeri | Mati / tampil setelah disetujui / langsung tampil | J1, J2 |

## Kemudahan halaman pengaturan

1. **Pratinjau langsung**: saat mengubah logo, tanda tangan, stempel, atau mode pengesahan, contoh sertifikat
   dan surat langsung berubah di samping formulir.
2. **Salin dari tahun lalu**: awal tahun cukup menyalin pengaturan tahun sebelumnya lalu mengubah yang perlu.
3. **Berlaku mulai tanggal**: perubahan bisa dijadwalkan (mis. pejabat baru berlaku 1 Januari).
4. **Tanda "diubah dari bawaan"** dan tombol "kembalikan ke bawaan" per butir.
5. **Pencarian** pengaturan dari atas halaman.
6. **Ekspor/impor pengaturan** (berkas JSON) untuk memindahkan pengaturan dari laptop demo ke server.
7. **Pemeriksa kesiapan**: daftar peringatan seperti "mode tanda tangan basah dipilih tapi stempel belum
   diunggah" atau "Plt sudah lewat masa tugas".

## Pengaman yang berlaku untuk semua kelompok

1. Nilai bawaan = perilaku sekarang (alur yang disetujui atasan tidak berubah sendiri).
2. Setiap pengaturan menampilkan "dipakai di" dan siapa yang terdampak.
3. Pratinjau dampak sebelum simpan untuk pengaturan alur/peran/penilaian.
4. Riwayat perubahan (siapa, kapan, nilai lama → baru) dan kembalikan.
5. Tidak berlaku mundur untuk dokumen terbit dan nilai final.
6. Hanya Super Admin; Admin Dinas tetap memakai halaman yang sudah ada sesuai cakupannya.

## Keputusan yang sudah diambil

- 30/11/2026: halaman Pengaturan Sistem **hanya untuk Super Admin**. Admin Dinas, Supervisor, dan peran lain
  tidak melihatnya; mereka tetap memakai halaman yang sudah ada sesuai cakupannya.
- Alur dan peran yang sekarang sudah disetujui atasan; semua nilai bawaan pengaturan = perilaku sekarang.
- Rancangan awal Codex (branch `codex/pengaturan-sistem`, tabel satu baris berkolom) tidak ditambal; dibangun
  ulang setelah rancangan ini disetujui.

- 30/11/2026: nama kategori di halaman **tanpa tanda "&"**, cukup singkat. Daftar menu kategori:
  Identitas (A), Dokumen (B), Alur Peran (C), Pendaftaran (D), Penilaian (E), Laporan (F: logbook dan
  laporan akhir), Data Institusi (G), Komunikasi (H), Keamanan (I), Riwayat (riwayat perubahan).

- 30/11/2026: cara membangun **A** dipilih: satu tabel pengaturan kunci-nilai (daftar definisi di kode: label,
  kelompok, jenis isian, bawaan, aturan, "dipakai di") + tabel khusus untuk data berbentuk daftar (pejabat,
  logo kop, kalender libur, blok beranda, templat surat) + cache + riwayat/kembalikan + berlaku mulai tanggal.
  Cara B (`spatie/laravel-settings`) dan C (paket per tahun) tidak dipakai; tabel berkolom ala Codex dibuang.
- 30/11/2026: **sistem yang ada wajib tetap aman.** Desain sertifikat dan surat yang sudah disetujui atasan
  (kotak TTE ber-QR beserta data penandatangan) menjadi pilihan bawaan dan tampil persis sama selama Super
  Admin tidak mengubahnya. Pengaturan boleh menambah pilihan dan boleh mengubah kode yang ada, asal:
  migrasi hanya menambah (tidak menghapus/mengubah kolom lama), pengaturan yang belum diisi/tabel belum ada
  jatuh ke perilaku sekarang, tampilan dokumen dengan pengaturan bawaan dibandingkan sebelum vs sesudah
  (tes pembanding), dan seluruh tes lama tetap lulus.

## Usul tata letak halaman (belum disetujui)

Gambar rancangan: https://claude.ai/artifact/Qxh3BZmAHcu7dCTU9bFbKX (privat).
- Tiga lapis: kategori di menu kiri (dikelompokkan Tampilan / Alur / Sistem / Catatan) → bagian sebagai tab
  di atas → butir pengaturan. Pembagian 81 butir ke bagian ada di tampilan "Peta menu".
- Halaman awal "Ringkasan": perlu dicek (pemeriksa kesiapan), terjadwal, perubahan terbaru, persiapan
  tahun baru.
- Pencarian pengaturan di kepala halaman; menu menandai kategori yang punya butir "diubah".
- Setiap butir: nama, penjelasan, isian, tanda Bawaan/Diubah, "dipakai di", kembalikan ke bawaan.
- Perubahan dikumpulkan di bilah bawah, lalu "Tinjau dan simpan": daftar lama → baru, berlaku sekarang atau
  mulai tanggal. Alur Peran, Penilaian, dan Laporan menampilkan dampak sebelum simpan.
- Dokumen menampilkan pratinjau langsung di samping formulir.
- HP: daftar kategori → isi kategori, baris 44px, bilah simpan menempel di bawah.

## Usul urutan (belum disetujui)

1. Kerangka halaman + riwayat/kembalikan + dokumen resmi (B) + penyelamat kelulusan (C1, C4).
2. Pendaftaran (D), penilaian (E), logbook dan laporan (F).
3. Beranda (A5), komunikasi (H), data institusi (G), teknis (I).

## Pertanyaan terbuka

- Urutan pengerjaan kelompok (lihat usul di atas).
- Apakah daftar sudah lengkap / prioritas sudah tepat.
- Isi halaman beranda (A5): diedit bebas per blok teks, atau hanya bagian tertentu.
- Tambahan 30/11 (putaran kedua, di luar hal yang menghambat kelulusan): A8-A9, B13-B18, C8, D10-D11, E6, F5,
  H4-H8, I5-I9, kelompok J (Galeri Proyek), pola sakelar mode, dan kemudahan halaman. Total 81 butir.
  Kategori menu bertambah "Galeri Proyek" (usul, belum disetujui).
- Mode pengesahan (B10) dan daftar pejabat (B14) diusulkan naik ke urutan 1 bersama kelompok B.
