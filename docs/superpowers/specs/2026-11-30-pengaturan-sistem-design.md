# Rancangan Pengaturan Sistem (Super Admin) SIP-MAGANG

Tanggal: 30/11/2026. Status: menunggu persetujuan pemilik proyek.
Pendamping: `2026-11-30-pengaturan-sistem-inventaris.md` (81 butir, kode A1-J5, studi kasus, prioritas).
Gambar tata letak (disetujui 30/11/2026): https://claude.ai/artifact/Qxh3BZmAHcu7dCTU9bFbKX (privat).

## 1. Tujuan dan alasan

SIP-MAGANG dipakai Dinas Perpustakaan dan Kearsipan Kota Surabaya. Setiap tahun ada yang berganti: pejabat
penandatangan, logo kop, syarat pendaftaran, instrumen penilaian, kebijakan peran. Sekarang sebagian besar
hal itu tertanam di kode, sehingga developer harus datang ke dinas untuk setiap perubahan.

Tujuan pemilik proyek: **Super Admin memegang kendali penuh lewat satu halaman Pengaturan Sistem, sehingga
developer tidak perlu kembali ke dinas untuk perubahan nilai, pilihan, teks, atau berkas.** Fitur atau alur
yang benar-benar baru tetap pekerjaan developer.

## 2. Sasaran, bukan sasaran, anti-sasaran

Sasaran:
- Ke-81 butir inventaris bisa diubah dari halaman Pengaturan Sistem, dibangun bertahap (bagian 9).
- Halaman mudah dipakai orang non-teknis: dikelompokkan, bisa dicari, ada pratinjau, ada dampak, ada riwayat.
- Perubahan bisa dijadwalkan dan bisa dikembalikan.

Bukan sasaran:
- Menambah peran baru atau alur baru. Peran yang ada hanya bisa dinyalakan/dimatikan sesuai butir C.
- Penyunting tata letak bebas (seret-taruh halaman). Teks dan berkas bisa diubah, tata letak tetap.
- Mengubah halaman yang dipakai Admin Dinas, Supervisor, atau peran lain.

Anti-sasaran (gagal walau secara teknis jalan):
- Sertifikat, transkrip, atau surat yang sudah disetujui atasan berubah tampilan tanpa Super Admin mengubah
  apa pun.
- Dokumen yang sudah terbit berubah karena pengaturan diubah belakangan.
- Fitur lama rusak atau tes lama gagal karena pengaturan.
- Super Admin bisa menyimpan kombinasi yang membuat peserta tertahan tanpa peringatan.

## 3. Batasan

- Laravel 13, PHP 8.3, Blade, Tailwind, Alpine; PostgreSQL di produksi dan demo, SQLite `:memory:` untuk tes.
  Migrasi wajib jalan di keduanya.
- Demo LAN bisa tanpa internet: tanpa CDN, tanpa layanan luar.
- Hanya Super Admin (termasuk `admin` dengan `agency_profile_id = null`, sesuai `CheckRole`).
- Label UI bahasa Indonesia, singkat, **tanpa "&"**. Target sentuh 44px di HP, tanpa geser horizontal.
- Pint lulus, `php -l` lulus, seluruh tes lulus di SQLite dan PostgreSQL (`phpunit.pgsql.xml`).
- Repo GitHub publik: tidak ada data rahasia di seeder, fixture, atau berkas contoh.
- Unggahan memakai `SafeUpload::extension()`; berkas pribadi tidak lewat `asset('storage/...')`.

## 4. Pendekatan

| Cara | Ringkas | Keputusan |
|---|---|---|
| A | Satu tabel kunci-nilai + daftar definisi di kode, tabel khusus untuk data berbentuk daftar, cache, riwayat, berlaku mulai tanggal | **Dipilih** (30/11/2026) |
| B | Paket `spatie/laravel-settings`, kelas per kelompok | Tidak: pustaka baru, tiap pengaturan butuh migrasi khusus, riwayat dan jadwal tetap dibuat sendiri |
| C | Satu paket pengaturan per tahun | Tidak: banyak pengaturan tidak terikat tahun, ubah satu hal di tengah tahun jadi berat |
| — | Tabel berkolom per kelompok (rancangan Codex `codex/pengaturan-sistem`) | Dibuang: tiap pengaturan baru butuh developer; rancangan itu tidak dipakai/ditambal |

## 5. Aturan keamanan sistem lama (wajib, diputuskan pemilik proyek)

1. **Nilai bawaan setiap butir = perilaku sekarang.** Selama Super Admin tidak mengubah apa pun, semua halaman,
   surat, sertifikat, transkrip, dan halaman cek keaslian tampil dan bekerja persis seperti sekarang.
   Desain yang sudah disetujui atasan (kotak TTE ber-QR dengan data penandatangan dari Tema Sertifikat)
   adalah pilihan bawaan.
2. **Migrasi hanya menambah** tabel atau kolom. Tidak ada kolom lama yang dihapus, diganti nama, atau diubah
   tipenya.
3. **Gagal aman.** Bila tabel pengaturan belum ada, kunci belum diisi, nilai rusak, atau basis data
   bermasalah, pembaca pengaturan mengembalikan nilai bawaan (pola yang sama dengan
   `CertificateTheme::getActive()`).
4. **Tes pembanding.** Sebelum tahap pertama menyentuh dokumen, rekam keluaran HTML sertifikat, transkrip,
   surat penerimaan, dan halaman cek keaslian untuk data contoh tetap. Setelah perubahan, keluaran dengan
   pengaturan bawaan harus identik (abaikan hanya bagian yang memang berubah tiap render, seperti waktu).
5. Kode lama boleh diubah (izin pemilik proyek) asal empat aturan di atas tetap terpenuhi dan seluruh tes lama
   lulus tanpa diubah maknanya.
6. Setiap tahap masuk lewat branch dan PR sendiri.

## 6. Rancangan teknis

### 6.1 Penyimpanan

- `system_settings`: `key` (unik, mis. `dokumen.pengesahan.sertifikat`), `value` (JSON), `updated_by`,
  timestamps. Satu baris per butir yang pernah diubah; butir yang belum pernah diubah tidak punya baris.
- `system_setting_revisions`: `key`, `old_value`, `new_value`, `user_id`, `note` (opsional), `effective_at`,
  `applied_at` (null = terjadwal belum berlaku), `cancelled_at`, `restored_from_id`, timestamps. Setiap simpan,
  jadwal, batal, dan kembalikan menambah baris; baris lama tidak pernah dihapus. Setiap perubahan juga
  menulis `AuditLog` seperti halaman admin lain.
- Perubahan terjadwal diterapkan oleh perintah terjadwal (ikut jadwal 5 menitan yang sudah ada di
  `routes/console.php`) dan juga diperiksa saat cache dibangun ulang, supaya laptop demo yang penjadwalnya mati
  tetap menerapkan perubahan begitu halaman dibuka.

### 6.2 Daftar definisi (sumber kebenaran)

Satu kelas daftar di `app/Settings/` mendefinisikan setiap butir: kunci, kategori, bagian, label, penjelasan,
jenis isian (sakelar, angka, desimal, teks, teks panjang, templat, pilihan, pilihan ganda, tanggal, rentang
tanggal, warna, berkas, daftar), nilai bawaan, aturan validasi, pilihan, "dipakai di", kata kunci pencarian,
penanda berisiko (perlu pratinjau dampak), kelas penghitung dampak (opsional), dan pemeriksa kesiapan
(opsional). Halaman, validasi, pencarian, ekspor/impor, dan riwayat semuanya dibangun dari daftar ini, sehingga
menambah butir baru = menambah satu definisi dan memakai nilainya di kode.

### 6.3 Membaca pengaturan

- Layanan `Settings` dengan pembantu `setting('kunci')`. Semua nilai dimuat sekali dan disimpan di cache
  aplikasi; cache dihapus setiap simpan/terapkan jadwal.
- Pengaturan yang sekarang dari `.env` (`APP_NAME`, `SESSION_LIFETIME`, `AUTH_FORCE_PASSWORD_CHANGE`,
  `SANCTUM_EXPIRATION`, batas waktu sinkron) ditimpa saat aplikasi mulai lewat service provider **hanya bila
  Super Admin sudah mengisi butirnya**; bila belum, `.env` tetap berlaku.
- Konstanta lama (`Unit::MAX_GROUP_MEMBERS`, huruf mutu di `Evaluation`, syarat logbook di
  `Placement::syncCompletionStatus`, aturan email di `RegisterRequest`, batas login di `LoginRequest`, jarak
  pengingat di `SyncInternshipStatus`, `PublicProjectController::PER_YEAR_LIMIT`,
  `InternshipProject::CATEGORIES`, kategori di `FeedbackController`, daftar kata `ProfanityFilterService`)
  tetap ada sebagai nilai bawaan; titik pemakaiannya diganti membaca pengaturan.
- Rumus huruf mutu dijadikan satu sumber. Halaman `verify_certificate.blade.php` sekarang punya rumus cadangan
  sendiri (A ≥ 85, B ≥ 70, C) yang berbeda dari `Evaluation`; diganti memakai sumber yang sama. Ini mengubah
  tampilan hanya pada kasus langka (nilai ada tetapi huruf mutu kosong); tes pembanding mencatat kasus ini
  sebagai pengecualian yang disengaja.

### 6.4 Tabel khusus untuk data berbentuk daftar

| Tabel | Isi | Butir |
|---|---|---|
| `signatories` | nama, jabatan, pangkat, NIP, teks a.n., Plt ya/tidak, mulai, selesai, gambar tanda tangan, gambar stempel | B4, B5, B13, B14 |
| `document_logos` | jenis dokumen (sertifikat, transkrip, surat), berkas, urutan, tampil, berlaku mulai/sampai | B1, B2, B3 |
| `document_templates` | kunci templat, isi dengan isian otomatis (`{nama}`, `{nim}`, `{instansi}`, `{tanggal_mulai}`, …), versi | B6, B9, B16, H5 |
| `holidays` | tanggal, nama | F5 |
| `content_blocks` | bagian beranda, judul, isi, urutan, tampil | A5 |
| `announcements` | isi, sasaran peran, tampil dari/sampai | A6 |

Seeder/migrasi data mengisi tabel ini dengan isi sekarang (enam logo di `public/images/certificates/`,
`logos_official_strip.png`, redaksi surat dan sertifikat yang tertanam, narahubung surat) supaya keluaran
identik. Selama Super Admin belum memilih pejabat dari `signatories`, sertifikat tetap memakai data
penandatangan dari Tema Sertifikat dan surat tetap memakai data Profil Instansi, persis seperti sekarang.

### 6.5 Salinan saat terbit

- Tabel `document_snapshots`: dokumen (morph: sertifikat/transkrip per `placements`, surat per `applications`
  atau kelompok), `data` JSON (mode pengesahan, pejabat beserta jalur gambar, daftar logo, isi templat,
  butir lain yang memengaruhi tampilan), dibuat sekali saat dokumen terbit.
- "Terbit" untuk sertifikat = saat nomor/hash sertifikat pertama kali diberikan; untuk surat = saat token surat
  pertama kali dibuat. Pembangun memastikan titik ini di semua jalur yang sekarang mengisi `certificate_hash`,
  `certificate_number`, dan `letter_token` (`Admin/ApplicationController`, `Admin/CertificateController`,
  `Student/CertificateController`, persetujuan Supervisor).
- Render: bila salinan ada, pakai salinan. **Bila tidak ada (dokumen terbit sebelum fitur ini), render dengan
  perilaku lama persis**, bukan dengan pengaturan terbaru. Halaman cek QR mengikuti aturan yang sama.
- Berkas gambar yang pernah dirujuk salinan tidak pernah ditimpa atau dihapus; unggahan baru selalu nama baru.

### 6.6 Mode pengesahan

- Tiga mode per jenis dokumen (sertifikat, transkrip, surat penerimaan): `tte_qr` (bawaan, desain sekarang),
  `basah` (gambar tanda tangan + stempel menimpa), `gabungan` (tanda tangan + stempel + QR kecil).
- `basah` dan `gabungan` hanya bisa disimpan bila pejabat yang berlaku punya gambar tanda tangan dan stempel.
- Gambar tanda tangan dan stempel disimpan di disk privat `local` (rawan dipalsukan), hanya dibaca saat merender
  dokumen (disisipkan sebagai data URI) dan saat Super Admin melihat pratinjau.

### 6.7 Halaman

- Rute `admin/pengaturan-sistem/{kategori?}/{bagian?}`, middleware Super Admin, controller tipis, logika di
  layanan. Validasi dibangun dari daftar definisi.
- Tata letak mengikuti gambar yang disetujui: menu kiri berkelompok (Tampilan: Identitas, Dokumen, Galeri
  Proyek; Alur: Alur Peran, Pendaftaran, Penilaian, Laporan; Sistem: Data Institusi, Komunikasi, Keamanan;
  Catatan: Riwayat) ditambah Ringkasan di atas; bagian sebagai tab; butir dengan tanda Bawaan/Diubah, "dipakai
  di", dan kembalikan ke bawaan. Pembagian 81 butir ke bagian sesuai "Peta menu" di gambar.
- Perubahan dikumpulkan di bilah bawah, lalu "Tinjau dan simpan": daftar lama → baru, berlaku sekarang atau
  mulai tanggal. Butir berisiko (Alur Peran, Penilaian, Laporan) menampilkan hasil penghitung dampak.
- Pratinjau dokumen memakai ulang mekanisme pratinjau tema yang sudah ada (`sample_placement_id` di
  `Admin/CertificateController`) dengan nilai yang belum disimpan.
- Ringkasan: hasil pemeriksa kesiapan, perubahan terjadwal, perubahan terbaru, daftar persiapan tahun baru.
- Pencarian: indeks dari label, penjelasan, dan kata kunci daftar definisi, dicari di peramban.
- Ekspor/impor: berkas JSON berisi butir kunci-nilai dan tabel daftar (tanpa berkas gambar); impor divalidasi
  dengan aturan yang sama dan ditinjau dulu seperti simpan biasa.
- HP: daftar kategori → isi kategori, baris 44px, bilah simpan menempel di bawah.
- Menu "Pengaturan Sistem" muncul di navigasi Super Admin saja (desktop dan HP memakai gaya menu masing-masing).

### 6.8 Halaman lama yang tetap

Halaman Tema Sertifikat, Profil Instansi, kebijakan per kampus, kuota unit, dan panel sinkron institusi tetap
berjalan untuk siapa pun yang sekarang memakainya (termasuk admin utama Dispusip untuk Tema Sertifikat).
Pengaturan Sistem menautkan ke halaman itu atau memakai layanan yang sama; tidak ada data ganda.

## 7. Aturan per kelompok

- **Alur Peran (C):** peran yang dimatikan hanya disembunyikan dari menu dan alur; akun dan data tetap.
  Urutan berlaku DPL: bila sakelar global "DPL ikut menilai" **mati**, semua kampus memakai skema mentor saja
  (tidak ada yang tertahan menunggu DPL); bila **nyala** (bawaan), kebijakan per kampus (`require_dpl`,
  `evaluation_scheme`, bobot) berlaku persis seperti sekarang. C4 (nilai tanpa DPL setelah tenggat) bawaannya
  mati; bila dinyalakan dengan tenggat N hari setelah tanggal selesai magang, Super Admin atau Admin Dinas
  instansi peserta dapat menandai "dinilai tanpa DPL" dengan alasan wajib, lalu nilai akhir memakai nilai
  mentor saja dan tercatat di riwayat.
- **Penilaian (E):** rentang huruf mutu harus urut dan menutup 0-100; bobot berjumlah 100. Aturan nilai
  berlaku untuk penilaian yang belum final; nilai final tidak dihitung ulang.
- **Laporan (F):** syarat logbook baru berlaku untuk peserta yang belum lulus; peserta yang sudah lulus tetap.
- **Pendaftaran (D):** menutup pendaftaran tidak memengaruhi pengajuan yang sudah masuk.
- **Keamanan (I8):** penghapusan berkas pribadi otomatis bawaannya mati; bila dinyalakan, berkas yang akan
  dihapus ditampilkan dulu dan butuh konfirmasi, serta tercatat di riwayat.
- **Mode pemeliharaan (I3):** dibuat sebagai middleware sendiri dengan pesan dari pengaturan; Super Admin tetap
  bisa masuk untuk mematikannya.

## 8. Pengujian

- Tes pembanding dokumen (bagian 5 butir 4), dibuat sebelum dokumen disentuh.
- Untuk setiap butir: nilai bawaan = perilaku lama, nilai diubah = perilaku baru, tabel belum ada = bawaan.
- Riwayat, kembalikan, jadwal (berlaku dan dibatalkan), cache dibersihkan setelah simpan.
- Salinan saat terbit: dokumen terbit sebelum perubahan tidak berubah; dokumen tanpa salinan = perilaku lama.
- Hak akses: hanya Super Admin; Admin Dinas dan peran lain mendapat 403.
- Seluruh tes lama lulus di SQLite dan PostgreSQL; uji tampilan halaman di lebar HP 375px.

## 9. Tahapan

1. **Tahap 1:** kerangka (tabel, daftar definisi, layanan dan cache, riwayat, jadwal, halaman, Ringkasan,
   pencarian, tinjau simpan, ekspor/impor), tes pembanding, salinan saat terbit, seluruh kelompok Dokumen (B),
   dan penyelamat kelulusan C1 dan C4.
2. **Tahap 2:** Pendaftaran (D), Penilaian (E), Laporan (F), sisa Alur Peran (C).
3. **Tahap 3:** Identitas (A), Komunikasi (H), Data Institusi (G), Keamanan (I), Galeri Proyek (J).

Setiap tahap: branch sendiri, PR sendiri, seluruh tes lulus, entri LRN bila ada temuan penting.

## 10. Keputusan pembangun (dibuat oleh perancang, boleh dikoreksi pemilik proyek)

- Beranda (A5) diedit per bagian tetap (judul, alur, persyaratan, FAQ, kontak), bukan blok bebas, supaya
  desain beranda tetap rapi.
- Gambar tanda tangan dan stempel disimpan privat (6.6).
- Halaman lama tetap berjalan dan tidak dipindahkan (6.8).
- Ekspor/impor tidak membawa berkas gambar.
- Kalender libur diisi manual (satu per satu atau tempel daftar tanggal).
- Mode pemeliharaan memakai middleware sendiri, bukan `artisan down`.
- "Terbit" didefinisikan seperti di 6.5. Logo dan pejabat yang "berlaku mulai/sampai" dipilih berdasarkan
  tanggal terbit dokumen, lalu dikunci di salinan.
- Sakelar DPL global yang mati mengalahkan kebijakan per kampus; yang nyala menyerahkan ke kebijakan kampus (7).
- C4 dijalankan oleh Super Admin atau Admin Dinas instansi peserta dengan alasan wajib (7).
- Sertifikat dan transkrip satu penempatan berbagi satu salinan; surat kelompok memakai satu salinan per
  kelompok.
- Templat yang memakai isian otomatis tak dikenal ditolak saat simpan dengan pesan isian mana yang salah.

## 10a. Penyesuaian saat menyusun rencana Tahap 1 (30/11/2026)

Ditemukan saat menelusuri kode; tidak mengubah apa yang dibangun bagi pengguna.
- Templat redaksi (B6, B9, B16) disimpan sebagai butir pengaturan berjenis templat di `system_settings`,
  bukan tabel `document_templates`, supaya otomatis ikut riwayat, jadwal, dan ekspor/impor.
- Transkrip adalah halaman 2 sertifikat dan tidak punya tanda tangan sendiri; mode pengesahan transkrip
  mengikuti sertifikat (kalimat pernyataan di kaki transkrip menyesuaikan mode). Pilihan mode jadi dua:
  sertifikat dan surat penerimaan.
- B15: yang bisa disembunyikan di Tahap 1 hanya bagian yang sudah ada (halaman transkrip, kolom nilai angka).
  Foto peserta dan judul proyek belum ada di sertifikat; menambahkannya fitur baru dan dicatat untuk Tahap 3.
- Surat kelompok: salinan dibuat per pengajuan anggota pada saat yang sama (hasilnya setara satu salinan per
  kelompok).
- "Terbit" sertifikat = rekaman `certificates` berstatus `approved` (setelah ACC Atasan). "Terbit" surat =
  pengajuan pertama kali berstatus `accepted` atau `active` (surat baru bisa dibuka pada status itu).
  Dokumen yang sudah terbit saat fitur dipasang diberi salinan bertanda `legacy` oleh migrasi.
- Satu sumber rumus huruf mutu dipindah ke Tahap 2 bersama Penilaian (E3). Kaki transkrip juga memuat skala
  sendiri (A 85-100, B 70-84, C 55-69) yang ikut disatukan di sana.

## 11. Yang diserahkan ke pembangun

Nama kelas dan berkas, bentuk persis JSON salinan, cara menyusun tes pembanding, rincian komponen Blade/Alpine,
urutan butir di dalam tiap bagian, teks penjelasan tiap butir, dan pemecahan tugas di rencana kerja.
