# Pengaturan Sistem Tahap 1 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Halaman Pengaturan Sistem khusus Super Admin dengan kerangka lengkap (riwayat, jadwal, pencarian, tinjau simpan, ekspor/impor), seluruh kelompok Dokumen (B1-B18 kecuali yang dicatat), dan pengaman kelulusan C1 (DPL global) serta C4 (nilai tanpa DPL), tanpa mengubah tampilan atau perilaku apa pun selama pengaturan belum diubah.

**Architecture:** Butir pengaturan didefinisikan sekali di `SettingRegistry` (kode), nilainya disimpan kunci-nilai di `system_settings` dengan riwayat di `system_setting_revisions`, dibaca lewat layanan `SystemSettings` bercache yang gagal aman ke nilai bawaan. Data berbentuk daftar (pejabat, logo kop) punya tabel sendiri. Dokumen merender dari objek `DocumentSettings` yang diambil dari salinan saat terbit (`document_snapshots`) atau, bila belum terbit, dari pengaturan terkini; salinan `legacy` = perilaku lama persis.

**Tech Stack:** Laravel 13, PHP 8.3, PostgreSQL + SQLite (tes), Blade, Tailwind, Alpine.js, PHPUnit 12, simple-qrcode.

**Spec:** `docs/superpowers/specs/2026-11-30-pengaturan-sistem-design.md` (baca bagian 5, 6, 7, 10, 10a) dan inventaris `docs/superpowers/specs/2026-11-30-pengaturan-sistem-inventaris.md` (kode butir A1-J5).

## Global Constraints

- Nilai bawaan setiap butir = perilaku sekarang; keluaran dokumen dengan pengaturan bawaan identik dengan sebelum perubahan (Task 1).
- Migrasi hanya menambah tabel/kolom; tidak ada kolom lama yang dihapus, diganti nama, atau diubah tipenya. Migrasi jalan di PostgreSQL dan SQLite.
- Gagal aman: tabel belum ada, kunci belum diisi, nilai rusak, atau DB bermasalah → nilai bawaan (pola `CertificateTheme::getActive()`).
- Hanya Super Admin (`User::isSuperAdmin()`: `super_admin`/`superadmin`, atau `admin` dengan `agency_profile_id = null`) yang membuka halaman ini; selain itu 403.
- Label UI bahasa Indonesia, singkat, tanpa tanda "&". Target sentuh 44px di HP, tanpa geser horizontal di 375px.
- Tidak ada CDN atau layanan luar; QR tetap lokal (simple-qrcode).
- Unggahan: ekstensi dari isi berkas lewat `App\Support\SafeUpload::extension()`. Gambar tanda tangan dan stempel di disk privat `local`, hanya PNG/JPG, maksimal 1 MB.
- Repo publik: data contoh di tes/fixture memakai nama fiktif, tanpa NIP/NIK asli.
- Controller tipis (logika di `app/Services/` atau `app/Settings/`), validasi lewat FormRequest, tulis multi-tabel di `DB::transaction`, setiap perubahan pengaturan menulis `AuditLog::record(...)`.
- Pint lulus (`vendor/bin/pint --test`), `php -l` lulus, `php artisan test` lulus di SQLite dan `php artisan test -c phpunit.pgsql.xml` lulus di PostgreSQL.
- Commit: tulis pesan ke berkas lalu `git commit -F <berkas>`; **tanpa** baris `Co-Authored-By` atau atribusi Claude (aturan `CLAUDE.md`).
- Kerja di branch `pengaturan-sistem-tahap-1` dari `main`; satu PR di akhir.

## Review Focus

1. **Beberapa proses PHP sekaligus (demo `scripts/demo_serve.bat` menjalankan N server `php -S`)**: setelah Super Admin menyimpan, proses lain harus membaca nilai baru pada permintaan berikutnya. Tes di Task 3 memakai instans layanan baru setelah `save()`.
2. **Dua tab menyimpan butir yang sama**: simpan kedua harus ditolak dengan pesan "sudah diubah orang lain", bukan diam-diam menimpa. Tes di Task 4.
3. **Tanggal berlaku di masa lalu atau hari ini** (zona `Asia/Jakarta`): masa lalu ditolak, hari ini = mulai 00.00 WIB hari itu dan langsung berlaku. Tes di Task 4.
4. **Unggahan tanda tangan berupa SVG, PDF, atau berkas besar**: ditolak dengan pesan yang jelas; berkas tidak pernah bisa diakses lewat URL publik. Tes di Task 10.
5. **Basis data demo lama tanpa tabel baru** (zip demo dibuka sebelum `migrate`): semua halaman lama tetap terbuka dengan perilaku lama; halaman Pengaturan Sistem menampilkan pesan "Jalankan pembaruan basis data" alih-alih galat 500. Tes di Task 3 dan Task 5.

---

## Struktur berkas

```
app/Settings/
  SettingDefinition.php        definisi satu butir (value object)
  SettingRegistry.php          semua kategori, bagian, butir Tahap 1
  SettingGuards.php            aturan kombinasi (mode basah butuh gambar, dst.)
  Impact/DplImpact.php         ringkasan dampak sakelar DPL
  ReadinessChecker.php         daftar "Perlu dicek" untuk Ringkasan
app/Services/Settings/
  SystemSettings.php           baca/simpan/jadwal/kembalikan + cache
  SettingsTransfer.php         ekspor/impor JSON
app/Support/Setting.php        Setting::get('kunci') gagal aman
app/Support/EvaluationPolicy.php  kebijakan nilai efektif (C1, C4)
app/Services/Documents/
  DocumentSettings.php         objek nilai untuk render dokumen
  DocumentSettingsResolver.php ambil dari salinan/terkini, buat salinan
  TemplateRenderer.php         isi templat {isian} + **tebal**
  LetterNumberAllocator.php    nomor surat otomatis (B8)
  SignatureImageStore.php      simpan/baca gambar tanda tangan dan stempel
app/Services/AdvisorWaiver.php  nilai tanpa DPL (C4)
app/Models/{SystemSetting,SystemSettingRevision,Signatory,DocumentLogo,DocumentSnapshot}.php
app/Observers/{CertificateSnapshotObserver,ApplicationLetterSnapshotObserver}.php
app/Http/Middleware/EnsureSuperAdmin.php
app/Http/Controllers/Admin/Settings/
  SystemSettingsController.php  halaman, tinjau, simpan, riwayat, kembalikan, batal
  SettingsTransferController.php ekspor, impor
  SignatoryController.php       pejabat
  DocumentLogoController.php    logo kop
  DocumentPreviewController.php pratinjau
app/Http/Controllers/Admin/AdvisorWaiverController.php
app/Http/Requests/Admin/Settings/{ReviewSettingsRequest,StoreSettingsRequest,SignatoryRequest,DocumentLogoRequest,ImportSettingsRequest}.php
app/Console/Commands/ApplyScheduledSettings.php
resources/views/admin/system-settings/
  layout.blade.php  ringkasan.blade.php  category.blade.php  review.blade.php  history.blade.php
  partials/{nav,field,savebar,search,empty,signatories,logos,impact}.blade.php
resources/views/certificates/partials/signature.blade.php
resources/views/letters/partials/signature.blade.php
database/migrations/2026_12_01_000000_create_system_settings_tables.php
database/migrations/2026_12_01_000100_create_document_settings_tables.php
database/migrations/2026_12_01_000200_add_advisor_waiver_to_placements.php
tests/Support/DocumentFixtures.php
tests/Fixtures/golden/*.html
tests/Feature/Settings/*.php
```

---

## Bagian 1A: Pengaman dan kerangka

### Task 1: Tes pembanding dokumen (rekam sebelum apa pun disentuh)

**Files:**
- Create: `tests/Support/DocumentFixtures.php`
- Create: `tests/Feature/Settings/DocumentGoldenOutputTest.php`
- Create: `tests/Fixtures/golden/` (7 berkas `.html`, hasil rekam)

**Interfaces:**
- Produces: trait `Tests\Support\DocumentFixtures` dengan `makeCompletedPlacement(string $scheme = 'mentor_only'): Placement` (pengajuan `completed`, penilaian lengkap, laporan `approved`, satu logbook, rekaman `certificates` `approved` dengan `issued_at` 2026-11-20, `certificate_hash` tetap `golden-hash-0000000000000000001`, nomor `400.14.5.4/0001/436.7.17/2026`), `makeAcceptedApplication(bool $group = false): Application` (status `accepted`, `letter_token` tetap `golden-letter-token-000000000001`, `letter_date` 2026-11-20, `letter_number` tetap `500.12.2/001/436.7.14/2026` karena cadangan nomor di view memakai `date('Y')` asli yang tidak ikut `setTestNow`), `normalizeHtml(string $html): string`. Semua nama fiktif ("Peserta Contoh Satu", "Universitas Contoh", NIM `0000000001`).
- `normalizeHtml`: hapus atribut `onerror="..."`, hapus `?v=<angka>`, hapus nilai token CSRF/`nonce`, ganti semua deret spasi/baris baru dengan satu spasi. Tambahan aturan normalisasi hanya boleh dengan alasan tertulis di komentar.

- [ ] **Step 1: Tulis tes yang membandingkan 7 keluaran dengan berkas golden**

```php
// Carbon::setTestNow('2026-11-30 10:00:00', 'Asia/Jakarta') di setUp; Super Admin login.
public function test_sertifikat_skema_mentor_saja_sama_dengan_golden(): void  // route admin.certificates.show
public function test_sertifikat_skema_dpl_sama_dengan_golden(): void          // scheme 'dual_evaluation', bobot 40/60, require_dpl true
public function test_surat_penerimaan_perorangan_sama_dengan_golden(): void   // route admin.applications.letter
public function test_surat_penerimaan_kelompok_sama_dengan_golden(): void
public function test_halaman_cek_sertifikat_sama_dengan_golden(): void        // route verify.certificate
public function test_halaman_cek_surat_sama_dengan_golden(): void             // route verify.letter
public function test_cetak_kolektif_sama_dengan_golden(): void                // route admin.certificates.batchPrint
// masing-masing: $this->assertGolden('sertifikat_mentor_only', $response->getContent());
// assertGolden: bila env GOLDEN_RECORD=1 tulis berkas lalu markTestIncomplete('direkam'); selain itu
// assertSame(normalizeHtml(file), normalizeHtml($html)).
```

- [ ] **Step 2: Rekam golden dari kode `main` yang belum diubah**

Run: `GOLDEN_RECORD=1 php artisan test --filter=DocumentGoldenOutputTest` (PowerShell: `$env:GOLDEN_RECORD=1; php artisan test --filter=DocumentGoldenOutputTest; Remove-Item Env:GOLDEN_RECORD`)
Expected: 7 incomplete, 7 berkas muncul di `tests/Fixtures/golden/`. Buka satu berkas dan pastikan berisi "Ditandatangani secara elektronik oleh:".

- [ ] **Step 3: Jalankan tanpa mode rekam**

Run: `php artisan test --filter=DocumentGoldenOutputTest`
Expected: 7 PASS. Jalankan dua kali untuk memastikan keluaran stabil (tidak bergantung waktu/acak).

- [ ] **Step 4: Commit** — `test(pengaturan): rekam keluaran dokumen sebagai tes pembanding`

### Task 2: Tabel, model, dan daftar definisi pengaturan

**Files:**
- Create: `database/migrations/2026_12_01_000000_create_system_settings_tables.php`
- Create: `app/Models/SystemSetting.php`, `app/Models/SystemSettingRevision.php`
- Create: `app/Settings/SettingDefinition.php`, `app/Settings/SettingRegistry.php`
- Test: `tests/Feature/Settings/SettingRegistryTest.php`

**Interfaces:**
- Tabel `system_settings`: `id`, `key` string(150) unik, `value` json, `updated_by` foreignId nullable → users nullOnDelete, timestamps.
- Tabel `system_setting_revisions`: `id`, `key` string(150) index, `old_value` json nullable, `new_value` json nullable (null = kembali ke bawaan), `user_id` nullable → users nullOnDelete, `note` string(500) nullable, `effective_at` timestamp, `applied_at` timestamp nullable index, `cancelled_at` timestamp nullable, `restored_from_id` nullable → system_setting_revisions, timestamps.
- Model: `SystemSetting` (`$casts = ['value' => 'json']`), `SystemSettingRevision` (cast json + datetime, `scopePending()` = applied_at null dan cancelled_at null, relasi `user()`).
- `final class SettingDefinition` (readonly): `string $key, string $category, string $section, string $label, string $help, string $type, mixed $default, array $rules, array $options = [], string $usedIn = '', array $keywords = [], bool $risky = false, ?string $impact = null`. `$type` salah satu: `bool`, `int`, `text`, `template`, `select`.
- `final class SettingRegistry`: `categories(): array` (urut sesuai menu; tiap item `['slug','label','group','sections' => [slug => label]]`), `definitions(): array<string,SettingDefinition>`, `get(string $key): SettingDefinition` (lempar `InvalidArgumentException` bila tak dikenal), `has(string $key): bool`, `forSection(string $category, string $section): array`, `defaults(): array<string,mixed>`, `searchIndex(): array` (label, help, keywords, url per butir).
- Kategori (slug → label → grup): `identitas` Identitas (Tampilan), `dokumen` Dokumen (Tampilan), `galeri-proyek` Galeri Proyek (Tampilan), `alur-peran` Alur Peran (Alur), `pendaftaran` Pendaftaran (Alur), `penilaian` Penilaian (Alur), `laporan` Laporan (Alur), `data-institusi` Data Institusi (Sistem), `komunikasi` Komunikasi (Sistem), `keamanan` Keamanan (Sistem). Ringkasan dan Riwayat adalah halaman khusus, bukan kategori registry.
- Bagian Dokumen: `pengesahan` Pengesahan, `pejabat` Pejabat, `logo-kop` Logo kop, `redaksi` Redaksi, `nomor-tema` Nomor dan tema, `isi-kertas` Isi dan kertas, `cek-keaslian` Cek keaslian. Bagian Alur Peran: `peran` Peran, `tenggat` Tenggat.
- Butir Tahap 1 (kunci → jenis → bawaan → aturan/pilihan):

| Kunci | Jenis | Bawaan | Catatan |
|---|---|---|---|
| `dokumen.pengesahan.sertifikat` | select | `tte_qr` | pilihan `tte_qr` TTE ber-QR, `basah` Tanda tangan basah, `gabungan` Gabungan; dipakai di "Sertifikat dan transkrip" |
| `dokumen.pengesahan.surat` | select | `tte_qr` | sama; dipakai di "Surat penerimaan" |
| `dokumen.redaksi.sertifikat_judul` | text | `SERTIFIKAT` | max 40 |
| `dokumen.redaksi.sertifikat_subjudul` | text | `MAGANG` | max 40 |
| `dokumen.redaksi.sertifikat_narasi` | template | `"Atas partisipasinya dalam mengikuti kerja magang\ndi Dinas Perpustakaan dan Kearsipan Kota Surabaya"` | tiap baris = satu paragraf; isian: `{instansi}` |
| `dokumen.redaksi.surat_pembuka` | template | teks paragraf pembuka sekarang dengan isian `{jenis_kegiatan}`, `{jenis_lembaga}`, `{instansi}`, `{sasaran}` | lihat Task 13 |
| `dokumen.redaksi.surat_pelaksanaan` | template | `"Untuk melaksanakan Praktik Kerja Magang pada **{instansi}** dengan jadwal pelaksanaan mulai tanggal **{tanggal_mulai}** s.d. **{tanggal_selesai}** pada Unit Kerja **{unit}**. Untuk informasi lebih lanjut, silakan hubungi **{narahubung}** selaku narahubung magang."` | |
| `dokumen.redaksi.surat_penutup` | template | `"Demikian surat pemberitahuan ini disampaikan untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerja samanya, diucapkan terima kasih."` | |
| `dokumen.surat.narahubung` | text | `Pak Nanang` | max 100 |
| `dokumen.nomor_surat.mode` | select | `manual` | `manual` Diketik saat ACC, `otomatis` Otomatis berurutan |
| `dokumen.nomor_surat.pola` | text | `500.12.2/{NUMBER}/436.7.14/{YEAR}` | wajib memuat `{NUMBER}` |
| `dokumen.sertifikat.tampil_transkrip` | bool | `true` | |
| `dokumen.sertifikat.tampil_nilai_angka` | bool | `true` | kolom Skor dan Skor Tertimbang transkrip |
| `dokumen.kertas` | select | `A4` | `A4`, `F4` |
| `dokumen.cek_keaslian.rincian` | select | `lengkap` | `lengkap` Lengkap, `ringkas` Ringkas (tanpa NIM dan nilai) |
| `alur.dpl_menilai` | bool | `true` | risky, impact `DplImpact` |
| `alur.tanpa_dpl.aktif` | bool | `false` | risky |
| `alur.tanpa_dpl.tenggat_hari` | int | `14` | min 1, max 180 |

- [ ] **Step 1: Tes registry**

```php
public function test_semua_kunci_unik_dan_bawaan_lolos_aturannya_sendiri(): void
// foreach definitions: Validator::make(['v' => $def->default], ['v' => $def->rules])->passes() === true
public function test_setiap_butir_menunjuk_kategori_dan_bagian_yang_ada(): void
public function test_label_kategori_dan_bagian_tidak_memakai_ampersand(): void  // assertStringNotContainsString('&', ...)
public function test_kunci_tak_dikenal_melempar_pengecualian(): void
public function test_migrasi_membuat_dua_tabel(): void  // Schema::hasTable(...) keduanya true
```

- [ ] **Step 2: Jalankan, pastikan gagal** — `php artisan test --filter=SettingRegistryTest` → FAIL (kelas belum ada)
- [ ] **Step 3: Buat migrasi, model, `SettingDefinition`, `SettingRegistry` dengan tabel butir di atas** (teks `help` satu kalimat per butir, bahasa Indonesia, tanpa "&")
- [ ] **Step 4: Jalankan** — `php artisan test --filter=SettingRegistryTest` → PASS
- [ ] **Step 5: Commit** — `feat(pengaturan): tabel dan daftar definisi pengaturan sistem`

### Task 3: Layanan baca pengaturan, cache, gagal aman

**Files:**
- Create: `app/Services/Settings/SystemSettings.php`, `app/Support/Setting.php`
- Modify: `app/Providers/AppServiceProvider.php` (daftarkan `SystemSettings` sebagai singleton)
- Test: `tests/Feature/Settings/SystemSettingsReadTest.php`

**Interfaces:**
- Consumes: `SettingRegistry`, model Task 2.
- Produces:
  - `SystemSettings::get(string $key): mixed` — nilai tersimpan bila ada dan lolos aturan butir, selain itu bawaan. Kunci tak dikenal → `InvalidArgumentException`.
  - `SystemSettings::all(): array<string,mixed>`, `stored(): array<string,mixed>`, `isDefault(string $key): bool`, `available(): bool` (tabel ada), `flush(): void`.
  - `App\Support\Setting::get(string $key): mixed` — memanggil layanan; menangkap `Throwable` apa pun (termasuk tabel belum ada) dan mengembalikan bawaan dari registry.
- Cache: kunci `system_settings:v1` berisi `['values' => [...], 'next_due' => ?string ISO]`, `Cache::rememberForever`. `flush()` menghapusnya. Tidak ada cache statis antar permintaan.

- [ ] **Step 1: Tes**

```php
public function test_tanpa_baris_tersimpan_semua_nilai_sama_dengan_bawaan(): void
public function test_nilai_tersimpan_dipakai(): void
public function test_nilai_tersimpan_rusak_jatuh_ke_bawaan(): void  // value 'xyz' untuk butir bool → true
public function test_tabel_belum_ada_tetap_mengembalikan_bawaan(): void  // Schema::drop('system_settings'); Setting::get('dokumen.kertas') === 'A4'
public function test_instans_baru_membaca_nilai_terbaru_setelah_flush(): void  // simulasi proses lain: new SystemSettings(app(SettingRegistry::class))
```

- [ ] **Step 2: Jalankan → FAIL**
- [ ] **Step 3: Implementasi** (bungkus akses DB dalam `try/catch (\Throwable)`; `available()` memakai `Schema::hasTable` yang juga dibungkus)
- [ ] **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(pengaturan): layanan baca pengaturan bercache yang gagal aman`

### Task 4: Simpan, riwayat, kembalikan, jadwal

**Files:**
- Modify: `app/Services/Settings/SystemSettings.php`
- Create: `app/Settings/SettingGuards.php`, `app/Console/Commands/ApplyScheduledSettings.php`
- Modify: `routes/console.php` (jadwalkan `settings:apply-scheduled` tiap 5 menit, `withoutOverlapping()`)
- Test: `tests/Feature/Settings/SystemSettingsWriteTest.php`

**Interfaces:**
- `SystemSettings::save(array $changes, User $by, ?CarbonInterface $effectiveAt = null, ?string $note = null, array $expected = []): Collection<SystemSettingRevision>`
  - `$changes` kunci → nilai baru; `$expected` kunci → nilai lama yang dilihat formulir.
  - Validasi tiap nilai dengan aturan butir; galat → `ValidationException` dengan kunci `settings.<kunci>`.
  - Bila nilai sekarang ≠ `$expected[$key]` → galat `Pengaturan "<label>" sudah diubah orang lain. Muat ulang halaman lalu ulangi.`
  - `$effectiveAt` tanggal (tanpa jam) ditafsirkan 00.00 `Asia/Jakarta`; sebelum awal hari ini → galat `Tanggal berlaku tidak boleh di masa lalu.`; hari ini atau null → berlaku sekarang.
  - `SettingGuards::check(array $changes, CarbonInterface $at): array<string,string>` dijalankan sebelum simpan; galat → `ValidationException`. Di task ini `SettingGuards` dibuat kosong (mengembalikan `[]`); guard mode basah diisi di Task 10.
  - Berlaku sekarang: tulis/hapus baris `system_settings` (nilai = bawaan → hapus baris), revisi dengan `applied_at = now()`, `flush()`, `AuditLog::record('SYSTEM_SETTING_UPDATE', 'SystemSetting', null, ['key' => ..., 'old' => ..., 'new' => ..., 'effective_at' => ...])`. Semua dalam `DB::transaction`.
  - Terjadwal: hanya revisi dengan `applied_at = null`; `next_due` di cache diperbarui.
- `SystemSettings::applyDue(): int` — terapkan revisi pending yang `effective_at <= now()` berurutan; kembalikan jumlahnya. Dipanggil juga dari `get()/all()` bila `next_due` sudah lewat.
- `SystemSettings::revert(SystemSettingRevision $rev, User $by): SystemSettingRevision` — simpan `old_value` revisi itu sebagai nilai baru (revisi baru dengan `restored_from_id`); revisi lama tidak diubah.
- `SystemSettings::cancel(SystemSettingRevision $rev, User $by): void` — hanya untuk pending; isi `cancelled_at`.

- [ ] **Step 1: Tes**

```php
public function test_simpan_langsung_mengubah_nilai_dan_mencatat_revisi_serta_audit(): void
public function test_simpan_nilai_sama_dengan_bawaan_menghapus_baris(): void
public function test_nilai_tidak_lolos_aturan_ditolak(): void  // dokumen.kertas = 'A5'
public function test_simpan_ditolak_bila_sudah_diubah_orang_lain(): void  // expected 'A4' padahal tersimpan 'F4'
public function test_tanggal_berlaku_masa_lalu_ditolak(): void
public function test_tanggal_berlaku_hari_ini_langsung_berlaku(): void
public function test_perubahan_terjadwal_belum_berlaku_lalu_berlaku_setelah_waktunya(): void  // travelTo; get() memicu applyDue
public function test_perintah_terjadwal_menerapkan_revisi_jatuh_tempo(): void  // artisan settings:apply-scheduled
public function test_batal_jadwal_mencegah_penerapan(): void
public function test_kembalikan_membuat_revisi_baru_dengan_nilai_lama(): void
```

- [ ] **Step 2: Jalankan → FAIL**
- [ ] **Step 3: Implementasi**
- [ ] **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(pengaturan): simpan, riwayat, jadwal, dan kembalikan pengaturan`

### Task 5: Halaman Pengaturan Sistem (kerangka, Ringkasan, Riwayat, pencarian, tinjau simpan)

**Files:**
- Create: `app/Http/Middleware/EnsureSuperAdmin.php` (alias `super_admin` di `bootstrap/app.php`)
- Create: `app/Http/Controllers/Admin/Settings/SystemSettingsController.php`
- Create: `app/Http/Requests/Admin/Settings/ReviewSettingsRequest.php`, `StoreSettingsRequest.php`
- Create: `app/Settings/ReadinessChecker.php`
- Create: views `resources/views/admin/system-settings/{layout,ringkasan,category,review,history}.blade.php`, `partials/{nav,field,savebar,search,empty,impact}.blade.php`
- Modify: `routes/admin.php` (grup baru), `resources/views/layouts/navigation.blade.php` (menu desktop dan HP, hanya `$isSuperAdmin`, label "Pengaturan Sistem", gaya mengikuti tautan di sekitarnya masing-masing)
- Test: `tests/Feature/Settings/SystemSettingsPageTest.php`

**Interfaces:**
- Rute (grup `['auth', 'super_admin']`, prefix `/admin/pengaturan-sistem`, nama `admin.system_settings.`), urutan rute khusus sebelum wildcard:
  - `GET /` → `index` (Ringkasan)
  - `GET /riwayat` → `history` (filter `?kategori=`)
  - `POST /riwayat/{revision}/kembalikan` → `revert`
  - `POST /riwayat/{revision}/batal` → `cancel`
  - `POST /tinjau` → `review` (menampilkan daftar lama → baru + pilihan berlaku; tidak menyimpan)
  - `POST /simpan` → `store`
  - `GET /{category}/{section?}` → `show`, `category` dibatasi `whereIn` slug registry
- `EnsureSuperAdmin`: `abort_unless($request->user()?->isSuperAdmin(), 403)`.
- `ReadinessChecker::warnings(): array<int,array{message:string,detail:string,url:string}>` — Tahap 1: (a) mode basah/gabungan terpilih tetapi pejabat aktif tidak lengkap gambarnya, (b) pejabat untuk sertifikat/surat berakhir dalam 30 hari tanpa pengganti yang mulai sesudahnya, (c) pejabat sudah lewat masa tugas dan tidak ada pejabat aktif lain untuk dokumen itu. (a)-(c) diaktifkan setelah Task 8; sampai saat itu mengembalikan `[]`.
- Tampilan mengikuti gambar yang disetujui (https://claude.ai/artifact/Qxh3BZmAHcu7dCTU9bFbKX): menu kiri berkelompok Tampilan/Alur/Sistem/Catatan + Ringkasan; tab bagian; tiap butir menampilkan label, help, isian, chip "Bawaan"/"Diubah", "Dipakai di", tombol "Kembalikan ke bawaan" (mengisi nilai bawaan ke formulir); bilah bawah Alpine menghitung isian yang berubah ("N perubahan belum disimpan", tombol "Batal" dan "Tinjau dan simpan"); halaman tinjau menampilkan "Berlaku sekarang" / "Berlaku mulai [tanggal]" dan, untuk butir `risky`, partial `impact` (hasil kelas `impact`). Formulir mengirim `settings[kunci]` dan `expected[kunci]`.
- Ringkasan berisi empat kartu: "Perlu dicek" (`ReadinessChecker`), "Terjadwal" (revisi pending + tombol Batalkan), "Perubahan terbaru" (5 revisi terakhir + tombol Kembalikan), "Persiapan tahun baru" (daftar tautan tetap: Pejabat, Logo kop, Tema Sertifikat; tanpa status centang di Tahap 1). Menu kiri menampilkan "N diubah" per kategori (jumlah butir non-bawaan) dan titik peringatan pada Ringkasan bila ada peringatan.
- Kategori tanpa butir di Tahap 1 menampilkan `partials/empty`: "Pengaturan untuk kategori ini menyusul di tahap berikutnya."
- Pencarian: indeks `SettingRegistry::searchIndex()` dicetak sebagai JSON (map ke array, bukan model) dan dicari di peramban oleh Alpine.
- HP (< 1024px): menu kiri menjadi daftar kategori di halaman `index`; baris 44px; bilah simpan `position: sticky; bottom: 0`.
- Bila `SystemSettings::available()` false: semua rute halaman ini menampilkan pesan "Jalankan pembaruan basis data (php artisan migrate) sebelum memakai Pengaturan Sistem." dengan status 200, tanpa formulir.

- [ ] **Step 1: Tes**

```php
public function test_super_admin_membuka_ringkasan(): void  // assertSee('Pengaturan Sistem'), assertSee('Perlu dicek')
public function test_admin_dinas_supervisor_mahasiswa_ditolak(): void  // 403 untuk tiap peran
public function test_halaman_kategori_menampilkan_butir_dan_chip_bawaan(): void  // /dokumen/pengesahan → 'TTE ber-QR', 'Bawaan'
public function test_kategori_tanpa_butir_menampilkan_pesan_menyusul(): void
public function test_tinjau_tidak_menyimpan_dan_menampilkan_lama_baru(): void
public function test_simpan_mengubah_nilai_lalu_kembali_ke_kategori_dengan_pesan(): void
public function test_simpan_bentrok_menampilkan_galat_sudah_diubah_orang_lain(): void
public function test_riwayat_menampilkan_revisi_dan_kembalikan_berfungsi(): void
public function test_menu_navigasi_hanya_untuk_super_admin(): void
public function test_tanpa_tabel_menampilkan_pesan_pembaruan_basis_data(): void
```

- [ ] **Step 2: Jalankan → FAIL**
- [ ] **Step 3: Implementasi** (controller hanya memanggil layanan; data ke view berupa array, bukan model, untuk JSON)
- [ ] **Step 4: Jalankan → PASS**
- [ ] **Step 5: Periksa di peramban** — `composer dev`, masuk sebagai `admin@surabaya.go.id`, buka `/admin/pengaturan-sistem` di lebar 1280px dan 375px: tidak ada geser horizontal, tombol ≥ 44px, menu Pengaturan Sistem muncul di desktop dan HP.
- [ ] **Step 6: Commit** — `feat(pengaturan): halaman pengaturan sistem super admin`

### Task 6: Ekspor dan impor pengaturan

**Files:**
- Create: `app/Services/Settings/SettingsTransfer.php`, `app/Http/Controllers/Admin/Settings/SettingsTransferController.php`, `app/Http/Requests/Admin/Settings/ImportSettingsRequest.php`
- Modify: `routes/admin.php` (`GET /ekspor` → `export`, `POST /impor` → `import`, sebelum wildcard), tombol di Ringkasan
- Test: `tests/Feature/Settings/SettingsTransferTest.php`

**Interfaces:**
- `SettingsTransfer::export(): array` → `['format' => 'sip-magang-pengaturan', 'versi' => 1, 'dibuat' => ISO, 'pengaturan' => stored(), 'pejabat' => [...tanpa jalur gambar...]]`. Unduhan nama `pengaturan-sip-magang-YYYYMMDD.json`.
- `SettingsTransfer::parse(UploadedFile $file): array` → `['changes' => [...], 'ignored' => [kunci tak dikenal], 'pejabat' => [...]]`; format/versi salah → `ValidationException` "Berkas bukan ekspor Pengaturan Sistem SIP-MAGANG."
- Impor tidak langsung menyimpan: hasil `parse` ditampilkan di halaman tinjau yang sama dengan Task 5 (pejabat hasil impor dibuat sebagai pejabat baru tanpa gambar setelah tinjau disimpan). Logo kop dan gambar tidak ikut.

- [ ] **Step 1: Tes**

```php
public function test_ekspor_hanya_berisi_butir_yang_diubah_dan_tanpa_jalur_gambar(): void
public function test_impor_menampilkan_tinjau_lalu_menyimpan(): void
public function test_impor_mengabaikan_kunci_tak_dikenal_dan_memberitahukannya(): void
public function test_impor_menolak_nilai_tidak_valid(): void
public function test_impor_menolak_berkas_bukan_ekspor(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(pengaturan): ekspor dan impor pengaturan`

---

## Bagian 1B: Dokumen

### Task 7: Tabel dokumen, data awal, salinan lama

**Files:**
- Create: `database/migrations/2026_12_01_000100_create_document_settings_tables.php`
- Create: `app/Models/Signatory.php`, `app/Models/DocumentLogo.php`, `app/Models/DocumentSnapshot.php`
- Test: `tests/Feature/Settings/DocumentTablesTest.php`

**Interfaces:**
- `signatories`: `id`, `name`, `position`, `rank` nullable, `nip` nullable, `mandate_text` nullable, `is_acting` bool default false, `documents` json (subset `['sertifikat','surat']`), `starts_on` date, `ends_on` date nullable, `signature_path` nullable, `stamp_path` nullable, `created_by` nullable, timestamps, softDeletes.
- `document_logos`: `id`, `document` string(20) (`sertifikat`|`transkrip`), `source` string(10) (`bawaan`|`unggahan`), `path`, `alt`, `height_px` smallint, `separator_before` bool default false, `sort` smallint, `visible` bool default true, `starts_on` date nullable, `ends_on` date nullable, timestamps.
- `document_snapshots`: `id`, `documentable_type`, `documentable_id`, `kind` string(20) (`sertifikat`|`surat`), `data` json, timestamps; unik (`documentable_type`, `documentable_id`, `kind`).
- `document_counters`: `id`, `key` string(50), `year` smallint, `last_number` unsignedInteger default 0, timestamps; unik (`key`, `year`).
- Data awal `document_logos` (`source = bawaan`, jalur relatif `public/`), sama persis dengan `sheets.blade.php` sekarang:
  - sertifikat: `images/certificates/logo_surabaya.png` "Pemerintah Kota Surabaya" 40, `logo_dispusip.png` "Dispusip Kota Surabaya" 40, `logo_berakhlak.png` "BerAKHLAK" 30, `logo_bangga_melayani.png` "Bangga Melayani Bangsa" 34, `logo_zona_integritas.png` "Zona Integritas" 30, `logo_surabaya_wordmark.png` "Surabaya City of Heroes" 27 dengan `separator_before = true`.
  - transkrip: `logo_surabaya.png` "Pemerintah Kota Surabaya", `logo_dispusip.png` "Dinas Perpustakaan dan Kearsipan" (tinggi dikendalikan kelas `tr-logo`, simpan 44).
- Konstanta `DocumentLogo::DEFAULTS` berisi daftar yang sama (dipakai salinan `legacy`, tidak membaca DB).
- Salinan lama (dalam migrasi yang sama, setelah tabel dibuat): untuk setiap `certificates.approval_status = 'approved'` buat salinan `kind = sertifikat` pada `Placement` terkait dengan `data = {"versi":1,"legacy":true}`; untuk setiap `applications.status IN ('accepted','active','completed')` buat salinan `kind = surat` dengan data yang sama. Pakai `insertOrIgnore` per potongan 500.
- Model: `Signatory::activeFor(string $document, CarbonInterface $date): ?Signatory` (memuat `documents`, `starts_on <= date`, `ends_on` null atau `>= date`, mengutamakan `is_acting = true`, lalu `starts_on` terbaru), `Signatory::hasImages(): bool`; `DocumentLogo::forDocument(string $document, CarbonInterface $date): Collection` (visible, dalam rentang, urut `sort`), `DocumentLogo::url(): string` (`bawaan` → `asset($path)`, `unggahan` → `asset('storage/'.$path)`); `DocumentSnapshot` morphTo `documentable`, cast `data` json.

- [ ] **Step 1: Tes**

```php
public function test_migrasi_mengisi_enam_logo_sertifikat_dan_dua_logo_transkrip_sesuai_urutan(): void
public function test_sertifikat_dan_surat_yang_sudah_terbit_mendapat_salinan_legacy(): void  // buat data, jalankan ulang bagian backfill (ekstrak ke method statis migrasi agar bisa dipanggil tes)
public function test_pejabat_aktif_mengutamakan_plt_dalam_masa_tugas(): void
public function test_pejabat_yang_sudah_lewat_masa_tugas_tidak_aktif(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS** (golden Task 1 tetap PASS)
- [ ] **Step 5: Commit** — `feat(dokumen): tabel pejabat, logo kop, salinan dokumen, dan penghitung nomor`

### Task 8: `DocumentSettings`, resolver, salinan saat terbit

**Files:**
- Create: `app/Services/Documents/DocumentSettings.php`, `DocumentSettingsResolver.php`, `TemplateRenderer.php`
- Create: `app/Observers/CertificateSnapshotObserver.php`, `app/Observers/ApplicationLetterSnapshotObserver.php` (daftarkan dengan atribut `#[ObservedBy]` pada model atau di `AppServiceProvider`, ikuti pola yang sudah dipakai `PlacementChatObserver`)
- Modify: `app/Settings/ReadinessChecker.php` (aktifkan cek a-c dari Task 5)
- Test: `tests/Feature/Settings/DocumentSnapshotTest.php`, `tests/Unit/TemplateRendererTest.php`

**Interfaces:**
- `final class DocumentSettings` (readonly): `string $mode`, `?array $signatory` (`name, position, rank, nip, mandate_text, is_acting, signature_path, stamp_path`), `array $logos` (`['sertifikat' => list<array{url,alt,height_px,separator_before}>, 'transkrip' => ...]`), `array $texts` (kunci redaksi → teks), `string $contact`, `bool $showTranscript`, `bool $showScores`, `string $paper`, `string $verifyDetail`, `bool $legacy`. Konstruktor statis: `legacy(string $kind): self` (semua dari bawaan registry + `DocumentLogo::DEFAULTS`, `signatory = null`), `fromArray(array $data): self`, `toArray(): array`.
- `DocumentSettingsResolver`:
  - `forCertificate(Placement $placement): DocumentSettings` — salinan `sertifikat` ada → `legacy` bila `data.legacy`, selain itu `fromArray`; tidak ada → `current('sertifikat', today)`.
  - `forLetter(Application $application): DocumentSettings` — sama untuk `surat`.
  - `current(string $kind, CarbonInterface $date, array $overrides = []): DocumentSettings` — dari `Setting::get`, `Signatory::activeFor`, `DocumentLogo::forDocument`; `$overrides` (kunci → nilai) untuk pratinjau.
  - `capture(Model $documentable, string $kind, CarbonInterface $date): DocumentSnapshot` — idempoten (`firstOrCreate`).
- Salinan saat terbit: `CertificateSnapshotObserver::saved` saat `approval_status` berubah menjadi `approved` → `capture($certificate->placement, 'sertifikat', issued_at ?? today)`. `ApplicationLetterSnapshotObserver::saved` saat `status` berubah ke `accepted` atau `active` dan belum ada salinan → `capture($application, 'surat', today)`. Jaring pengaman: `forCertificate` saat sertifikat `approved` tanpa salinan, dan `forLetter` saat status `accepted|active|completed` tanpa salinan, membuat salinan saat itu juga (untuk jalur yang memakai `update()` query builder).
- `TemplateRenderer::render(string $template, array $vars): HtmlString` — escape seluruh teks, ganti `{nama}` dari `$vars`, ubah `**teks**` → `<strong>teks</strong>`; `TemplateRenderer::lines(string $template, array $vars): list<HtmlString>` per baris; `TemplateRenderer::unknownPlaceholders(string $template, array $allowed): list<string>`. Daftar isian sah per kunci templat ditaruh di `SettingRegistry` (properti `options` untuk jenis `template` berisi daftar isian).

- [ ] **Step 1: Tes**

```php
// TemplateRendererTest
public function test_isian_diganti_dan_teks_di_escape(): void   // '<b>{nama}</b>' dengan nama '<x>' → '&lt;b&gt;&lt;x&gt;&lt;/b&gt;'
public function test_tanda_bintang_ganda_menjadi_strong(): void
public function test_isian_tak_dikenal_dilaporkan(): void
// DocumentSnapshotTest
public function test_acc_atasan_membuat_salinan_dengan_pengaturan_saat_itu(): void
public function test_mengubah_pengaturan_setelah_terbit_tidak_mengubah_salinan(): void
public function test_salinan_legacy_mengabaikan_pengaturan_terbaru(): void  // simpan dokumen.redaksi.sertifikat_judul='PIAGAM', legacy tetap 'SERTIFIKAT'
public function test_pengajuan_diterima_membuat_salinan_surat(): void
public function test_jaring_pengaman_membuat_salinan_saat_render_pertama(): void  // DB::table update tanpa observer
public function test_ringkasan_memperingatkan_pejabat_hampir_berakhir(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): pengaturan dokumen dari salinan saat terbit`

### Task 9: Sertifikat dan surat membaca `DocumentSettings` (tanpa mengubah keluaran)

**Files:**
- Modify: `app/Http/Controllers/Student/CertificateController.php` (`getCertificateData` menambah `'doc' => app(DocumentSettingsResolver::class)->forCertificate($placement)`; dipakai juga oleh Admin dan Supervisor yang memanggil fungsi ini), `app/Http/Controllers/Admin/CertificateController.php` (`batchPrint` dan `previewTheme` mengisi `doc`), controller yang merender `letters.acceptance` (`Admin/ApplicationController::downloadLetter`, `Student/ApplicationController::downloadLetter`) mengisi `doc` lewat `forLetter`
- Modify: `resources/views/certificates/partials/sheets.blade.php` — deret logo dari `$doc->logos['sertifikat']` (pertahankan kelas, tinggi, garis pemisah `separator_before`), logo kop transkrip dari `$doc->logos['transkrip']`, judul/subjudul/narasi dari `$doc->texts`
- Modify: `resources/views/letters/acceptance.blade.php` — paragraf pembuka, pelaksanaan (narahubung), penutup dari `$doc->texts` lewat `TemplateRenderer`
- Bila `$doc` tidak dikirim (pemanggil lain), view memakai `DocumentSettings::legacy(...)`.
- Test: golden Task 1 + `tests/Feature/Settings/DocumentTextSettingsTest.php`

- [ ] **Step 1: Tes perilaku baru**

```php
public function test_judul_dan_narasi_sertifikat_mengikuti_pengaturan_untuk_dokumen_belum_terbit(): void  // pratinjau admin sertifikat waiting_approval
public function test_narahubung_surat_mengikuti_pengaturan(): void  // 'Ibu Contoh' muncul, 'Pak Nanang' tidak
public function test_logo_tersembunyi_tidak_tampil_dan_urutan_mengikuti_sort(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi**
- [ ] **Step 4: Jalankan golden dan tes baru** — `php artisan test --filter="DocumentGoldenOutputTest|DocumentTextSettingsTest"` → semua PASS (golden tidak boleh direkam ulang)
- [ ] **Step 5: Commit** — `refactor(dokumen): sertifikat dan surat membaca pengaturan dokumen`

### Task 10: Pejabat penandatangan (B4, B5, B13, B14)

**Files:**
- Create: `app/Http/Controllers/Admin/Settings/SignatoryController.php`, `app/Http/Requests/Admin/Settings/SignatoryRequest.php`, `app/Services/Documents/SignatureImageStore.php`, `resources/views/admin/system-settings/partials/signatories.blade.php`
- Modify: `routes/admin.php` (`POST /pejabat` store, `PUT /pejabat/{signatory}` update, `DELETE /pejabat/{signatory}` destroy, `GET /pejabat/{signatory}/gambar/{jenis}` image dengan `jenis` ∈ `tanda-tangan|stempel`; sebelum wildcard), `app/Settings/SettingGuards.php` (guard: `dokumen.pengesahan.{sertifikat,surat}` bernilai `basah`/`gabungan` butuh `Signatory::activeFor($dokumen, $at)` yang `hasImages()`; pesan `Mode tanda tangan basah butuh pejabat aktif dengan gambar tanda tangan dan stempel. Lengkapi di Dokumen › Pejabat.`)
- Test: `tests/Feature/Settings/SignatoryTest.php`

**Interfaces:**
- `SignatoryRequest`: `name` required max 150, `position` required max 150, `rank` nullable max 100, `nip` nullable max 50, `mandate_text` nullable max 200, `is_acting` boolean, `documents` required array min 1 isi `sertifikat|surat`, `starts_on` required date, `ends_on` nullable date after_or_equal starts_on, `signature` nullable `file|mimes:png,jpg,jpeg|max:1024`, `stamp` sama.
- `SignatureImageStore::store(UploadedFile $file, string $kind): string` → jalur di disk `local` `signatures/<uuid>.<ext dari SafeUpload>`; tidak pernah menimpa/menghapus berkas lama. `dataUri(?string $path): ?string`.
- Bagian "Pejabat" menampilkan daftar pejabat (aktif/terjadwal/berakhir, chip Plt), formulir tambah/ubah, dan keterangan: "Selama belum ada pejabat untuk dokumen ini, sertifikat memakai penandatangan dari Tema Sertifikat dan surat memakai Profil Instansi." dengan tautan ke dua halaman itu.
- Setiap tambah/ubah/hapus menulis revisi berkunci `daftar.pejabat` (old/new = data baris tanpa jalur gambar) dan `AuditLog`; revisi ini tampil di Riwayat tanpa tombol kembalikan.
- Render (dilakukan di Task 11): bila `$doc->signatory` ada, nama/jabatan/pangkat/NIP/teks a.n. di kotak TTE sertifikat dan surat memakai pejabat; bila null, perilaku lama (Tema Sertifikat untuk sertifikat, Profil Instansi untuk surat, termasuk pangkat surat "Pembina Utama Muda / IV/c").

- [ ] **Step 1: Tes**

```php
public function test_super_admin_menambah_pejabat_dengan_gambar_tersimpan_privat(): void  // Storage::fake('local'); file tidak ada di disk public
public function test_unggahan_svg_pdf_atau_lebih_dari_1mb_ditolak(): void
public function test_gambar_hanya_bisa_dibuka_super_admin(): void  // admin dinas 403, tamu redirect login
public function test_mode_basah_ditolak_bila_pejabat_aktif_tanpa_stempel(): void
public function test_mode_basah_diterima_bila_pejabat_aktif_lengkap(): void
public function test_perubahan_pejabat_tercatat_di_riwayat(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): kelola pejabat penandatangan dengan gambar tanda tangan dan stempel`

### Task 11: Mode pengesahan (B10) pada sertifikat, transkrip, dan surat

**Files:**
- Create: `resources/views/certificates/partials/signature.blade.php`, `resources/views/letters/partials/signature.blade.php`
- Modify: `resources/views/certificates/partials/sheets.blade.php` (bagian 5 "KOTA TANGGAL & KOTAK TTE" dan kaki transkrip), `resources/views/letters/acceptance.blade.php` (bagian 6 kotak TTE dan bagian 7 kaki BSrE)
- Test: `tests/Feature/Settings/SignatureModeTest.php`

**Interfaces:**
- Partial menerima `$doc`, `$qrSvg`, `$verifyUrl`, dan data penandatangan lama. `tte_qr`: markup kotak TTE yang sekarang dipindah apa adanya (golden harus tetap sama). `basah`: kota dan tanggal, teks a.n., gambar tanda tangan (`SignatureImageStore::dataUri`) ditimpa gambar stempel (stempel sebelah kiri tanda tangan, tumpang tindih ±40%), nama bergaris bawah, pangkat, NIP; tanpa QR. `gabungan`: seperti `basah` ditambah QR kecil (±48px) dan alamat cek keaslian.
- Kaki transkrip: `tte_qr` = kalimat sekarang ("Telah disahkan dan terverifikasi secara elektronik melalui Tanda Tangan Elektronik (TTE) pada lembar utama."); `basah`/`gabungan` = "Telah disahkan dengan tanda tangan dan stempel pejabat pada lembar utama."
- Surat: kaki BSrE (bagian 7) hanya tampil untuk `tte_qr`.

- [ ] **Step 1: Tes**

```php
public function test_mode_bawaan_tetap_kotak_tte(): void  // golden juga
public function test_mode_basah_menampilkan_gambar_tanda_tangan_dan_stempel_tanpa_qr(): void  // assertSee('data:image/png;base64'), assertDontSee('Ditandatangani secara elektronik')
public function test_mode_gabungan_menampilkan_qr_kecil_dan_stempel(): void
public function test_surat_mode_basah_tanpa_kaki_bsre(): void  // assertDontSee('diterbitkan BSrE')
public function test_kaki_transkrip_menyesuaikan_mode(): void
public function test_sertifikat_terbit_sebelum_mode_diubah_tetap_tte(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan golden + tes ini → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): mode pengesahan TTE QR, tanda tangan basah, dan gabungan`

### Task 12: Logo kop (B1, B2, B3)

**Files:**
- Create: `app/Http/Controllers/Admin/Settings/DocumentLogoController.php`, `app/Http/Requests/Admin/Settings/DocumentLogoRequest.php`, `resources/views/admin/system-settings/partials/logos.blade.php`
- Modify: `routes/admin.php` (`POST /logo-kop`, `PUT /logo-kop/{logo}`, `DELETE /logo-kop/{logo}`, `POST /logo-kop/urutan`)
- Test: `tests/Feature/Settings/DocumentLogoTest.php`

**Interfaces:**
- `DocumentLogoRequest`: `document` in `sertifikat,transkrip`; `image` required saat tambah `file|mimes:png,jpg,jpeg,webp|max:2048`; `alt` required max 100; `height_px` integer 16-80; `separator_before` boolean; `visible` boolean; `starts_on`, `ends_on` nullable date.
- Unggahan disimpan di disk `public` `document-logos/<uuid>.<ext>` (`source = unggahan`); logo `bawaan` tidak bisa dihapus berkasnya, hanya disembunyikan atau diberi `ends_on`.
- `POST /logo-kop/urutan` menerima `ids[]` berurutan per dokumen.
- Bagian "Logo kop" menampilkan dua daftar (Sertifikat, Transkrip) dengan pratinjau gambar, tombol naik/turun (≥ 44px, tanpa seret), tampil/sembunyi, rentang tanggal; keterangan bahwa logo surat penerimaan diatur di Profil Instansi (B3) dengan tautan.
- Perubahan menulis revisi `daftar.logo` dan `AuditLog`.

- [ ] **Step 1: Tes**

```php
public function test_tambah_logo_baru_tampil_di_sertifikat_belum_terbit(): void
public function test_logo_dengan_tanggal_mulai_nanti_belum_tampil(): void
public function test_ubah_urutan_mengubah_urutan_di_sertifikat(): void
public function test_logo_bawaan_tidak_bisa_dihapus_hanya_disembunyikan(): void
public function test_sertifikat_terbit_tetap_memakai_logo_saat_terbit(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): kelola deret logo kop sertifikat dan transkrip`

### Task 13: Redaksi (B6, B9, B16) di halaman pengaturan

**Files:**
- Modify: `app/Settings/SettingRegistry.php` (isi `options` daftar isian per templat), `app/Settings/SettingGuards.php` (tolak isian tak dikenal), `resources/views/admin/system-settings/partials/field.blade.php` (jenis `template`: textarea, daftar isian yang bisa diklik untuk disisipkan, catatan "**teks** untuk huruf tebal")
- Test: `tests/Feature/Settings/TemplateSettingsTest.php`

**Interfaces:**
- Isian sah: `sertifikat_narasi`: `{instansi}`. `surat_pembuka`: `{jenis_kegiatan}`, `{jenis_lembaga}`, `{instansi}`, `{sasaran}`. `surat_pelaksanaan`: `{instansi}`, `{tanggal_mulai}`, `{tanggal_selesai}`, `{unit}`, `{narahubung}`. `surat_penutup`: tanpa isian.
- Bawaan `surat_pembuka` = `"Menindaklanjuti surat permohonan izin {jenis_kegiatan} dari {jenis_lembaga} Saudara, bersama ini disampaikan bahwa Pemerintah Kota Surabaya melalui {instansi} menyetujui / menerima {sasaran} berikut:"`; nilai isian di view: `jenis_kegiatan` = "Praktik Kerja Lapangan (PKL)" (sekolah) / "Praktik Kerja Magang"; `jenis_lembaga` = "Sekolah"/"Universitas"; `sasaran` = "kelompok peserta magang"/"peserta magang".
- Galat isian tak dikenal: `Isian {x} tidak dikenal. Isian yang bisa dipakai: {a}, {b}.`

- [ ] **Step 1: Tes**

```php
public function test_templat_dengan_isian_tak_dikenal_ditolak(): void
public function test_redaksi_baru_tampil_di_surat_belum_terbit_dan_tebal_berfungsi(): void
public function test_redaksi_bawaan_menghasilkan_surat_identik(): void  // golden surat
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): redaksi sertifikat dan surat bisa diubah`

### Task 14: Nomor surat otomatis (B8) dan bagian Nomor dan tema (B7, B11, B12)

**Files:**
- Create: `app/Services/Documents/LetterNumberAllocator.php`
- Modify: titik ACC yang mengisi `letter_number` di `app/Http/Controllers/Admin/ApplicationController.php` dan `app/Http/Controllers/Supervisor/ApplicationApprovalController.php` (hanya bila mode `otomatis` dan `letter_number` kosong), `resources/views/admin/system-settings/category.blade.php` (bagian `nomor-tema`: butir B8 + kartu tautan ke halaman Tema Sertifikat untuk format nomor sertifikat, warna, kota)
- Test: `tests/Feature/Settings/LetterNumberTest.php`

**Interfaces:**
- `LetterNumberAllocator::next(CarbonInterface $date): string` — dalam `DB::transaction` dengan `lockForUpdate` pada baris `document_counters` (`key = surat_penerimaan`, `year`), naikkan `last_number`, kembalikan pola dengan `{NUMBER}` = nomor 3 digit (`str_pad`) dan `{YEAR}` = tahun.
- Mode `manual` (bawaan): perilaku sekarang tidak berubah sama sekali. Surat kelompok: satu nomor untuk seluruh anggota (ikuti cara nomor kelompok diisi sekarang).

- [ ] **Step 1: Tes**

```php
public function test_mode_manual_tidak_mengisi_nomor(): void
public function test_mode_otomatis_mengisi_nomor_berurutan_per_tahun(): void  // 001, 002; tahun baru → 001
public function test_nomor_yang_diketik_admin_tidak_ditimpa(): void
public function test_pola_tanpa_number_ditolak(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): nomor surat penerimaan otomatis berurutan`

### Task 15: Isi dan kertas (B15, B18) serta Cek keaslian (B17)

**Files:**
- Modify: `resources/views/certificates/partials/sheets.blade.php` (halaman 2 hanya bila `$doc->showTranscript`; kolom "Skor (0-100)" dan "Skor Tertimbang" beserta isinya hanya bila `$doc->showScores`), `resources/views/certificates/internship_certificate.blade.php` dan `batch_print.blade.php` (ukuran `@page`: A4 landscape bawaan; F4 landscape 330mm × 215mm), `resources/views/letters/acceptance.blade.php` (A4 portrait bawaan; F4 portrait 215mm × 330mm), `resources/views/verify_certificate.blade.php` dan `verify_letter.blade.php` (`ringkas`: sembunyikan NIM/NIS dan seluruh nilai; tampilkan nama, asal lembaga, periode, status keaslian)
- Modify: `routes/web.php` closure verifikasi mengisi `doc` lewat resolver
- Test: `tests/Feature/Settings/DocumentContentSettingsTest.php`

- [ ] **Step 1: Tes**

```php
public function test_transkrip_bisa_disembunyikan(): void  // assertDontSee('Lampiran Transkrip Nilai Magang')
public function test_kolom_nilai_angka_bisa_disembunyikan(): void
public function test_kertas_f4_mengubah_ukuran_halaman(): void  // assertSee('330mm')
public function test_cek_keaslian_ringkas_tanpa_nim_dan_nilai(): void
public function test_dokumen_terbit_mengikuti_isi_saat_terbit(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan golden + tes ini → PASS**
- [ ] **Step 5: Commit** — `feat(dokumen): pilihan isi sertifikat, ukuran kertas, dan rincian cek keaslian`

### Task 16: Pratinjau dokumen di halaman pengaturan

**Files:**
- Create: `app/Http/Controllers/Admin/Settings/DocumentPreviewController.php`
- Modify: `app/Http/Controllers/Admin/CertificateController.php` (ekstrak pemilihan contoh penempatan di `previewTheme` menjadi method publik `samplePlacement(?int $id): ?Placement` yang dipakai keduanya), `routes/admin.php` (`POST /pratinjau/{document}` dengan `document` ∈ `sertifikat|surat`, sebelum wildcard), `resources/views/admin/system-settings/category.blade.php` (kategori Dokumen: panel pratinjau di kanan pada ≥ 1024px berupa `<iframe name="pratinjau">`; formulir kategori punya tombol "Perbarui pratinjau" yang mengirim isian ke rute ini dengan `target="pratinjau"`; di HP tombol "Lihat pratinjau" membuka tab baru)
- Test: `tests/Feature/Settings/DocumentPreviewTest.php`

**Interfaces:**
- `DocumentPreviewController::__invoke(Request, string $document)` → validasi isian dengan aturan registry, `DocumentSettingsResolver::current($kind, today(), $overrides)`, render view sertifikat dengan `samplePlacement` atau surat dengan pengajuan `accepted` terbaru (atau contoh fiktif tak tersimpan bila tidak ada). Tidak menyimpan apa pun, tidak membuat salinan.

- [ ] **Step 1: Tes**

```php
public function test_pratinjau_menampilkan_nilai_belum_disimpan_tanpa_menyimpan(): void  // judul 'PIAGAM' tampil, Setting::get tetap 'SERTIFIKAT', DocumentSnapshot::count() tidak berubah
public function test_pratinjau_menolak_nilai_tidak_valid(): void
public function test_pratinjau_hanya_super_admin(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS** (tes `CertificateThemeWorkflowTest` tetap PASS)
- [ ] **Step 5: Commit** — `feat(dokumen): pratinjau dokumen langsung di pengaturan sistem`

---

## Bagian 1C: Alur Peran

### Task 17: Kebijakan nilai efektif dan sakelar DPL global (C1)

**Files:**
- Create: `app/Support/EvaluationPolicy.php`, `app/Settings/Impact/DplImpact.php`
- Modify (ganti pembacaan langsung `evaluation_scheme`, `weight_mentor`, `weight_lecturer`, `require_dpl`, `requiresAdvisor()` dengan `EvaluationPolicy`): `app/Models/Application.php`, `app/Models/Evaluation.php`, `resources/views/certificates/partials/sheets.blade.php`, `app/Http/Controllers/Lecturer/EvaluationController.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `app/Http/Controllers/Mentor/EvaluationController.php`, `app/Http/Controllers/Admin/CertificateController.php`, `app/Services/NotificationService.php`, `app/Http/Controllers/Student/LogbookController.php`, `app/Services/UniversityHubService.php`, `resources/views/lecturer/monitoring/index.blade.php`, `resources/views/lecturer/dashboard.blade.php`, `resources/views/lecturer/student-detail.blade.php`, `resources/views/components/supervision/score-form.blade.php`, `resources/views/admin/certificates/revision.blade.php`, `resources/views/student/final_report.blade.php`
- **Jangan** ubah formulir dan penyimpan kebijakan kampus (`admin/universities/*`, `university/profile/*`, `UniversityController`, `University/ProfileController`, `MasterUniversityService`, `ProcessUniversityBatch*`, `SchoolSnapshotService`): itu tetap membaca/menulis nilai mentah kampus.
- Modify: `resources/views/layouts/navigation.blade.php` (bila `alur.dpl_menilai` mati, sembunyikan tautan penilaian milik peran dosen), `resources/views/admin/universities/partials/tab-policy.blade.php` (bila mati, tampilkan pemberitahuan "Penilaian DPL sedang dimatikan di Pengaturan Sistem; kebijakan di bawah berlaku lagi saat dinyalakan.")
- Test: `tests/Feature/Settings/DplSwitchTest.php`

**Interfaces:**
- `final class EvaluationPolicy` (readonly): `string $scheme`, `int $weightMentor`, `int $weightLecturer`, `bool $requiresAdvisor`, `string $source` (`kampus`|`global`|`tanpa_dpl`).
  - `static for(?University $university, ?Placement $placement = null): self` — `Setting::get('alur.dpl_menilai') === false` → `('mentor_only', 100, 0, false, 'global')`; placement dengan `advisor_waived_at` terisi (Task 18) → `('mentor_only', 100, 0, false, 'tanpa_dpl')`; selain itu nilai kampus persis seperti kode sekarang: `scheme = $university->evaluation_scheme ?? 'mentor_only'`, `weightMentor = $university ? (int) weight_mentor : 100`, `weightLecturer = $university ? (int) weight_lecturer : 0`, `requiresAdvisor = $university ? $university->requiresAdvisor() : true`.
  - `isMentorOnly(): bool` = `scheme === 'mentor_only' || weightLecturer === 0`; `isLecturerOnly(): bool` = `weightMentor === 0 && weightLecturer > 0`.
- Pertahankan perlakuan `null` tiap titik pemakaian (mis. `Application::requiresAdvisor()` tanpa kampus = true) — ini sebabnya `for()` meniru nilai sekarang.
- Nilai yang sudah final (`evaluations.final_score > 0`) tidak dihitung ulang (perilaku `getNilaiAkhirAttribute` yang ada tetap).
- `Lecturer/EvaluationController` simpan saat mati → kembali dengan galat "Penilaian Pembimbing sedang tidak dipakai. Hubungi Super Admin."
- `DplImpact::summarize(bool $newValue): list<string>` (dipakai bila nilai baru `false`): jumlah akun peran `dosen/academic_advisor` aktif ("N akun DPL tidak lagi muncul di menu dan alur; akunnya tidak dihapus."), jumlah penempatan aktif/selesai yang menunggu nilai DPL ("N peserta yang menunggu nilai DPL dinilai mentor saja."), kalimat tetap "Nilai yang sudah final tidak dihitung ulang."

- [ ] **Step 1: Tes**

```php
public function test_bawaan_mengikuti_kebijakan_kampus_persis(): void  // kampus 40/60 require_dpl → policy sama
public function test_dpl_dimatikan_peserta_kampus_wajib_dpl_bisa_lulus_dengan_nilai_mentor(): void  // certificateBlockers() tanpa butir DPL; syncCompletionStatus() true
public function test_dpl_dimatikan_nilai_final_lama_tidak_berubah(): void
public function test_dpl_dimatikan_dosen_tidak_bisa_menyimpan_penilaian(): void
public function test_formulir_kebijakan_kampus_tetap_menampilkan_nilai_mentah(): void
public function test_tinjau_simpan_menampilkan_dampak_dpl(): void
public function test_dinyalakan_lagi_kebijakan_kampus_berlaku_kembali(): void
```

- [ ] **Step 2: Jalankan → FAIL**
- [ ] **Step 3: Implementasi** (cari semua pembacaan dengan `grep -rnE "evaluation_scheme|weight_lecturer|weight_mentor|require_dpl|requiresAdvisor\(" app resources/views` dan pastikan hanya daftar "Jangan ubah" yang masih membaca langsung)
- [ ] **Step 4: Jalankan seluruh tes** — `php artisan test` → PASS (termasuk golden; skema DPL golden harus identik dengan sakelar nyala)
- [ ] **Step 5: Commit** — `feat(alur): sakelar penilaian DPL global lewat kebijakan nilai efektif`

### Task 18: Nilai tanpa DPL setelah tenggat (C4)

**Files:**
- Create: `database/migrations/2026_12_01_000200_add_advisor_waiver_to_placements.php`, `app/Services/AdvisorWaiver.php`, `app/Http/Controllers/Admin/AdvisorWaiverController.php`
- Modify: `routes/admin.php` (`POST /admin/placements/{placement}/tanpa-dpl` nama `admin.placements.advisor_waiver`, di grup `role:admin,super_admin`), `resources/views/admin/applications/show.blade.php` (kartu "Nilai DPL belum masuk" dengan formulir alasan bila `eligible`)
- Test: `tests/Feature/Settings/AdvisorWaiverTest.php`

**Interfaces:**
- Kolom `placements`: `advisor_waived_at` timestamp nullable, `advisor_waived_by` foreignId nullable → users nullOnDelete, `advisor_waived_reason` string(500) nullable.
- `AdvisorWaiver::eligible(Placement $placement, CarbonInterface $today): bool` — `alur.tanpa_dpl.aktif` true; belum diwaive; `EvaluationPolicy::for($univ)` (tanpa placement) `requiresAdvisor` dan bukan `isMentorOnly()`; penilaian DPL belum lengkap; `today` ≥ `application.end_date + alur.tanpa_dpl.tenggat_hari` hari.
- `AdvisorWaiver::canAct(User $user, Placement $placement): bool` — `isSuperAdmin()` atau (`role === 'admin'` dan `agency_profile_id === $placement->application->unit->agency_profile_id`).
- `AdvisorWaiver::apply(Placement $placement, User $by, string $reason): void` — `DB::transaction`: isi tiga kolom, `AuditLog::record('ADVISOR_WAIVED', 'Placement', $placement->id, ['reason' => ...])`, lalu `$placement->syncCompletionStatus()`.
- Controller: validasi `reason` required min 10 max 500; `abort_unless(canAct)` 403; tidak `eligible` → kembali dengan galat "Penempatan ini belum memenuhi syarat dinilai tanpa DPL."
- `EvaluationPolicy::for($univ, $placement)` mengembalikan `tanpa_dpl` bila `advisor_waived_at` terisi (sudah ditentukan di Task 17; aktifkan di sini).

- [ ] **Step 1: Tes**

```php
public function test_bawaan_mati_tombol_tidak_muncul(): void
public function test_sebelum_tenggat_tidak_memenuhi_syarat(): void
public function test_super_admin_menandai_tanpa_dpl_lalu_peserta_lulus_dengan_nilai_mentor(): void
public function test_admin_dinas_instansi_sendiri_bisa_admin_dinas_lain_tidak(): void
public function test_alasan_wajib_minimal_10_huruf(): void
public function test_tercatat_di_audit(): void
```

- [ ] **Step 2: Jalankan → FAIL** · **Step 3: Implementasi** · **Step 4: Jalankan → PASS**
- [ ] **Step 5: Commit** — `feat(alur): nilai tanpa DPL setelah tenggat dengan alasan wajib`

### Task 19: Pemeriksaan akhir dan PR

**Files:**
- Modify: `.antigravity/memory/learnings.md` (entri `LRN-169` tentang pola salinan saat terbit + `legacy`, dan `LRN-170` tentang `EvaluationPolicy` sebagai satu-satunya pembaca kebijakan nilai di jalur runtime), `CLAUDE.md` (bagian Architecture: satu paragraf Pengaturan Sistem: registry, `Setting::get`, salinan dokumen, `EvaluationPolicy`)

- [ ] **Step 1: Gaya kode** — `vendor/bin/pint --test` → tanpa pelanggaran (perbaiki dengan `vendor/bin/pint <berkas>` untuk berkas yang diubah saja)
- [ ] **Step 2: Tes SQLite** — `php artisan test` → semua PASS
- [ ] **Step 3: Tes PostgreSQL** — `php artisan test -c phpunit.pgsql.xml` → semua PASS
- [ ] **Step 4: Golden tidak direkam ulang** — `git diff main --stat -- tests/Fixtures/golden` → kosong
- [ ] **Step 5: Migrasi pada salinan DB demo** — salin DB demo ke DB sementara, jalankan `php artisan migrate`, buka satu sertifikat dan satu surat lama: tampil sama dengan sebelum migrasi; DB demo `magang` tidak disentuh tanpa cadangan
- [ ] **Step 6: Uji peramban** — Super Admin: Ringkasan, Dokumen (ganti mode ke gabungan dengan pejabat contoh, pratinjau berubah, tinjau, simpan terjadwal, batal), Riwayat (kembalikan), Alur Peran (matikan DPL, lihat dampak, batal) di 1280px dan 375px; Admin Dinas: `/admin/pengaturan-sistem` 403 dan menu tidak muncul
- [ ] **Step 7: Commit** — `docs(pengaturan): catatan pembelajaran dan panduan arsitektur`
- [ ] **Step 8: Push dan PR** — `git push -u origin pengaturan-sistem-tahap-1`; `gh pr create --base main --title "Pengaturan Sistem Tahap 1: kerangka, dokumen, dan sakelar DPL" --body-file <berkas>` (isi: ringkasan, cara uji, daftar butir inventaris yang selesai, catatan yang ditunda ke Tahap 2/3; tanpa atribusi Claude)
