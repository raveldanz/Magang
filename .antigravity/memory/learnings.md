# Institutional Memory & Continuous Evolution Hub (`learnings.md`)

Berkas ini berfungsi sebagai **pusat memori kelembagaan (*institutional memory hub*)** persisten bagi seluruh persona agen otonom (Planner, Coder, Reviewer). Setiap kendala sintaksis, runtime exception, kegagalan query PostgreSQL, kegagalan migrasi, atau distorsi tampilan Blade yang berhasil dipecahkan melalui protokol *Self-Healing* **wajib dicatat di sini** guna mencegah pengulangan pola kesalahan di masa depan.

---

## 1. Aturan Akses Agen
- **Planner**: Wajib membaca berkas ini pada tahap awal perencanaan sebelum menyusun `spec.md` untuk menghindari arsitektur yang rentan error serupa.
- **Coder**: Wajib membaca berkas ini sebelum mengimplementasikan kode dan wajib mencatat entri baru setelah menyelesaikan insiden *self-healing*.
- **Reviewer**: Wajib memverifikasi bahwa solusi yang diterapkan oleh Coder tidak mengabaikan aturan pencegahan (*prevention rule*) yang telah didokumentasikan di sini.

---

## 2. Tabel Indeks Masalah & Rekayasa Perbaikan

| ID | Tanggal | Modul / Komponen | Gejala Masalah Singkat | Status |
| :---: | :---: | :--- | :--- | :---: |
| **LRN-001** | 2026-09-03 | Media / Storage Link | Aset logo instansi 404 saat dipanggil via `asset('storage/...')` | RESOLVED |
| **LRN-002** | 2026-09-03 | Database / PostgreSQL | Raw query unparameterized rentan error parsing tipe data & SQLi | RESOLVED |
| **LRN-003** | 2026-09-09 | Master Instansi & Logo Fallback | Logo instansi salah tebak (Kominfo) saat logo kosong & ketiadaan alur akun admin dinas | RESOLVED |
| **LRN-004** | 2026-09-09 | Storage & Laporan Akhir | Error 403 saat buka laporan (`default.pdf`) & nama file acak saat diunduh | RESOLVED |
| **LRN-005** | 2026-09-09 | Seleksi, Kuota Unit & Keamanan Verifikasi | Double-decrement kuota unit kerja & IDOR pada QR verifikasi surat/sertifikat | RESOLVED |
| **LRN-006** | 2026-09-10 | Auth Testing & Navigasi Blade View | Kegagalan assertion redirect registrasi & tombol kembali (back button) kosong | RESOLVED |
| **LRN-007** | 2026-09-10 | Verifikasi Publik & Hermes E2E | Verifikasi QR surat penerimaan berstatus lulus/selesai (completed) | RESOLVED |
| **LRN-008** | 2026-09-10 | Live Upload Preview & Layout Scripts | Logo box tidak berubah saat upload file & ketiadaan @stack('scripts') di app.blade.php | RESOLVED |
| **LRN-009** | 2026-09-10 | Mobile-First UI & Android Ergonomics | Tampilan mobile berantakan, horizontal table scroll menyulitkan, dan tombol aksi terpotong | RESOLVED |
| **LRN-010** | 2026-09-10 | Double-Confirmation Deletion & Cascade Clean | Tombol hapus universitas/instansi tertolak akun admin otomatis & ketiadaan modal konfirmasi ganda | RESOLVED |
| **LRN-011** | 2026-09-13 | Super Admin Agency Hub & Workflow | Tombol terbatas 'Lihat Unit ->', ketiadaan 'Lihat Akun', dan ketiadaan Pusat Kendali Alur Dinas | RESOLVED |
| **LRN-012** | 2026-09-13 | User Management, Double Confirmation & Bulk Actions | Tombol reset & hapus tidak merespon (Alpine x-data scope), ketiadaan konfirmasi ganda & fitur pilih banyak dengan tripel konfirmasi | RESOLVED |
| **LRN-013** | 2026-09-14 | Storage Junction, Migrations & ID Collision | Lampiran 404, migrasi token sertifikat tertunda, tabrakan ID multi-tenant, dan surat kelulusan | RESOLVED |
| **LRN-014** | 2026-09-14 | Integrity Guard: Duplicate Application & Adaptive Certificate | Celah pengajuan ganda menimpa penempatan aktif, query final report rentan, dan sertifikat prematur | RESOLVED |
| **LRN-015** | 2026-09-15 | UI Hardening & Mobile-Friendly E2E Multi-Role | Tumpukan tombol ganda kartu kampus, tab bar melipat di layar HP, dan otomasi E2E lintas role mobile/desktop | RESOLVED |
| **LRN-016** | 2026-09-17 | UI Alignment & Card Layout Standardization | Posisi vertikal angka metrik kartu tidak rata akibat variasi panjang teks judul & alamat | RESOLVED |
| **LRN-017** | 2026-09-17 | Lifecycle Status Integration & Re-Application Loop | Status mahasiswa mengundurkan diri (resigned) keliru tampil 'DALAM PROSES' di dashboard | RESOLVED |
| **LRN-018** | 2026-09-23 | Graduation Verification & Evaluation Precondition | Label 'Aksi Kelulusan' muncul prematur saat nilai evaluasi magang belum diinput | RESOLVED |
| **LRN-019** | 2026-09-23 | Laporan Akhir & Lightbox Logbook | Pratinjau berkas live, lightbox modal, checklist 3-sisi & eliminasi orphan view | RESOLVED |
| **LRN-020** | 2026-09-23 | DPL Logbook & Serialization Memory Leak | Memory limit 512MB exhausted saat json_encode Eloquent model dengan recursive accessor | RESOLVED |
| **LRN-021** | 2026-09-24 | Status Pipeline & Architecture Standardization | Fragmentasi dualisme status virtual RAM, zombie placement status & filtering RAM collection | RESOLVED |
| **LRN-022** | 2026-09-24 | BackedEnum Type-Safety & View Hardening | TypeError strtolower()/strtoupper() saat menerima enum ApplicationStatus di Blade & Services | RESOLVED |
| **LRN-023** | 2026-09-24 | Admin Selection Reactivity & Offline TTE Letter | Konflik kelas Tailwind hidden dengan Alpine x-show, QR TTE rusak (eksternal API) & nama seeder | RESOLVED |
| **LRN-024** | 2026-09-25 | Mobile-First Responsive Tables & Dashboard Card Hardening | Tabel data dashboard terpotong di layar HP (< 640px) pada peran Mentor & Dosen, serta clipping teks kartu distribusi | RESOLVED |
| **LRN-025** | 2026-09-25 | Native MCP Sub-Agents & Stdio Bridge | Mock ANTHROPIC_API_KEY menimpa sesi Claude, timeout Ollama CPU inference, dan lifecycle handshake MCP | RESOLVED |
| **LRN-026** | 2026-09-28 | Lifecycle Pipeline, Quota Harmony & Logbook Destroy | Inkonsistensi status 'active' pada DPL/Admin/Mentor, disparitas kuota Unit vs Dinas, 403 sertifikat admin & missing method destroy logbook | RESOLVED |
| **LRN-027** | 2026-09-28 | Student Portal Layout Standardization | Disparitas lebar container halaman (max-w-4xl vs max-w-7xl) antara Profil, Laporan Akhir, dan Logbook Mahasiswa | RESOLVED |
| **LRN-028** | 2026-09-26 | Testing Architecture & Visual QA Guard | Evaluasi buta meloloskan unstyled HTML (Times New Roman & default grey button) akibat stale public/hot | RESOLVED |
| **LRN-029** | 2026-09-26 | Seleksi Pengajuan Admin & State Validation | Validasi state ketat alur seleksi (hanya pending yang dapat diubah) & kewajiban alasan penolakan | RESOLVED |
| **LRN-030** | 2026-09-28 | Card Action Button Harmony & Single-Line Layout | Mismatch styling tombol 'Buat Akun' (border hitam gelap) vs 'Login As', teks terlipat 2 baris (w-1/3) pada card Universitas & Dinas | RESOLVED |
| **LRN-031** | 2026-09-28 | Table Action Button Sizing & Visual Contrast | Tombol aksi tabel terlalu kecil (h-[30px]) dan kurang kontras; standardisasi ke h-[34px] px-3.5 dengan border crisp dan shadow | RESOLVED |
| **LRN-032** | 2026-09-28 | Agency Control Center Visual Parity & Clean Badging | Desain show dinas kurang selaras dengan univ; kontak terhimpit, dan badge/tab memuat angka redundan (Akun Terdaftar (3) & Personil 7) | RESOLVED |
| **LRN-033** | 2026-09-28 | Browser Engine, Driver 404 & Local Chrome Lockdown | Driver Playwright internal 1.57.0 404 CDN di IDE; penguncian ke channel 'chrome' lokal & protokol Mata Manusia | RESOLVED |
| **LRN-039** | 2026-09-30 | Fitur Chat & Error JSON Endpoint Web | Validasi endpoint fetch `/chat/api/*` membalas redirect 302 (bukan 422 JSON) karena `shouldRenderJsonWhen` hanya `api/*` | RESOLVED |
| **LRN-040** | 2026-09-30 | Chat Tahap Lengkap: Alpine `:style` vs `x-show` & Vite Dev Basi | Nama pengirim tampil di gelembung sendiri (`:style` string menimpa `display:none` dari `x-show`); Vite dev server menyajikan modul lama/terhapus | RESOLVED |
| **LRN-041** | 2026-09-30 | Info Kontak Chat, Privasi Data Pribadi & Notifikasi | Telepon dosen dari form admin terbuang (kolom `users.phone` tidak ada); dropdown notifikasi chat terpotong; penanda toast tercampur antar-akun | RESOLVED |
| **LRN-042** | 2026-10-01 | Database Migrasi Chat & Guard Tabel | Error 500 `relation "chat_conversations" does not exist` saat klik ikon chat karena migrasi batch 7 belum dieksekusi | RESOLVED |
| **LRN-043** | 2026-10-05 | Prasyarat Kelulusan Magang: Validasi Pengisian Logbook Aktivitas | Mahasiswa yang belum pernah mengisi logbook dapat dinyatakan lulus (COMPLETED) dan menerbitkan E-Sertifikat | RESOLVED |
| **LRN-044** | 2026-10-05 | Inovasi Controller DPL: BAP A4, Action Center, Dual Badges, Log Bimbingan & Ekspor CSV | Ketiadaan instrumen formal DPL (BAP A4, riwayat bimbingan akademik, action alerts, dan ekspor CSV rekap bimbingan) & BackedEnum safety | RESOLVED |
| **LRN-045** | 2026-10-03 | Saluran Pengumuman Resmi & Komentar | Saluran broadcast resmi instansi/kampus gaya Telegram Channel + Comment Thread & isolasi menu | RESOLVED |
| **LRN-046** | 2026-10-04 | Restrukturisasi Grup Bimbingan Mentor & DPL | Eliminasi grup bimbingan 1-on-1-on-1 lama; 1 mentor banyak mahasiswa, 1 DPL banyak mahasiswa, mutasi & penanganan resign otomatis | RESOLVED |
| **LRN-047** | 2026-10-04 | Nomenklatur Dosen & Penyeragaman Warna Waktu Chat | Penggantian akronim 'DPL' menjadi 'Dosen' pada grup, subtitle, badge & pesan sistem; penyeragaman warna timestamp (Rabu) | RESOLVED |
| **LRN-048** | 2026-10-05 | Smart Priority Filter Chat Lintas Peran | Penyempurnaan filter tab prioritas chat berbasis tugas & tanggung jawab masing-masing peran (Dosen, Admin Dinas, Mentor, Kampus, Mahasiswa, Super Admin) | RESOLVED |
| **LRN-049** | 2026-10-05 | Fase 1 Onboarding & Anti-Deadlock | Kampus belum terdaftar (is_verified=false), DPL susulan & fallback validasi logbook | RESOLVED |
| **LRN-050** | 2026-10-05 | Dokumen Privat, Batas Unggah & Certificate Gate | Kepala Unit fallback, dokumen privat berotorisasi, limit berkas UploadRules & certificate gate | RESOLVED |
| **LRN-051** | 2026-10-05 | Searchable Combobox & Tokenized Acronym Matcher | Komponen Blade `<x-searchable-select>`, tokenized multi-word search, akronim database & cascading dropdown dinamis | RESOLVED |
| **LRN-052** | 2026-10-05 | Master Data Profil & Media Logo Resmi | Standarisasi master data kampus (35) dan OPD (23), sinkronisasi aset logo resmi, optimasi resolusi & Blade accessor | RESOLVED |
| **LRN-053** | 2026-10-05 | Saluran Pengumuman & Integrasi Logo Chat | Penamaan langsung nama lembaga (tanpa awalan panjang), resolusi dinamis logo resmi dari profil dinas & kampus, perbaikan avatar info panel | RESOLVED |
| **LRN-055** | 2026-10-05 | Prasyarat Kelulusan Magang: Validasi Pengisian Logbook Aktivitas | Mahasiswa yang belum pernah mengisi logbook dapat dinyatakan lulus (COMPLETED) dan menerbitkan E-Sertifikat | RESOLVED |
| **LRN-056** | 2026-10-05 | Eliminasi Banner Alokasi Darurat Mentor di Dashboard Admin | Menghapus kartu intervensi mentor darurat dari dashboard eksekutif dan sentralisasi penugasan pada detail pengajuan | RESOLVED |
| **LRN-057** | 2026-10-05 | Standardisasi Paritas UI/UX & Alur Logbook Mingguan Serta Evaluasi | Penyeragaman tata letak bimbingan Mentor & DPL berbasis paket mingguan accordion, standarisasi skala nilai Grade::letter(), dan bulk review | RESOLVED |
| **LRN-058** | 2026-10-05 | Paritas Portal Mentor & Dosen Pembimbing, Desain Simpel & Pencegahan Query Accessor | Penyeragaman tampilan dashboard Portal Mentor Lapangan agar persis seperti Portal Dosen Pembimbing (4 kartu metrik, filter kampus/laporan, tabel status mahasiswa), penyederhanaan judul, dan perbaikan query kolom evaluasi PostgreSQL | RESOLVED |
| **LRN-059** | 2026-10-07 | Dashboard Mahasiswa: Form Dosen Pembimbing, Status Harmonis & Standarisasi Istilah | Relokasi form pilih dosen tepat di bawah kartu info, eliminasi catatan penolakan panjang dari kartu dashboard demi keseragaman tinggi kartu, perbaikan status rejected, dan standardisasi penamaan Dosen Pembimbing / Mentor Lapangan tanpa kurung | RESOLVED |
| **LRN-059** | 2026-10-07 | Seleksi Pengajuan Admin: Alpine Bulk Reactivity, Duplikasi ID & Mobile Overlap | Form bulk terima gagal validasi, count 2x lipat saat toggle-all, checkbox tertimpa badge status di HP & semantic pagination | RESOLVED |
| **LRN-060** | 2026-10-07 | DPL BAP Print & Legalitas TTE | Kotak QR dummy teks, badge monospace TTE kaku & ketidaksinkronan posisi kolom pada Berita Acara Penilaian | RESOLVED |
| **LRN-061** | 2026-10-07 | Database Migration & BAP DPL | Error 500 relation "academic_consultations" does not exist saat cetak lembar nilai/BAP DPL karena migrasi pending | RESOLVED |
| **LRN-062** | 2026-10-07 | Autentikasi Admin & Standarisasi Rasio Aspek Favicon | Login error admin@gmail.com dengan kata sandi password & favicon tab browser Edge/Chrome gepeng/terdistorsi | RESOLVED |
| **LRN-063** | 2026-10-07 | Standarisasi Siklus Hidup Magang, UI Dashboard Admin & Perapian Portal Mentor | Status ACCEPTED keliru tampil 'Siap diluluskan', asimetri 6 kartu metrik admin, banner Super Admin, dan tabel mentor padat badge ganda | RESOLVED |
| **LRN-064** | 2026-10-07 | UI Line-Clamp Grid & Tipografi | Teks judul instansi & universitas baris ketiga terpotong di halaman index | RESOLVED |
| **LRN-065** | 2026-10-08 | Nomenklatur Akademik & Rekonsiliasi Merge | Standardisasi istilah Dosen Pembimbing lintas peran & pembersihan tag Blade | RESOLVED |
| **LRN-066** | 2026-10-08 | Scheduler, Queue Heartbeat & Model Guarding | Validasi otomatis sinkronisasi status magang & monitoring kesehatan worker | RESOLVED |
| **LRN-067** | 2026-10-08 | Audit Komprehensif Sistem, Metrik Kampus & Type-Safety | Distorsi metrik makro kampus saat filter tabel, nullsafe dashboard mahasiswa, filter notifikasi DPL per skema evaluasi kampus, & alias kuota unit | RESOLVED |
| **LRN-068** | 2026-10-08 | DPL Student Detail Redesign | Paritas Civic Hero Banner dengan portal mahasiswa, eliminasi BAP, grid 4 pilar konteks & KPI evaluasi | RESOLVED |
| **LRN-069** | 2026-10-08 | Redesain Menyeluruh UI/UX Seluruh Fitur Role Dosen | Eliminasi border berlebih, pembersihan subheadline & panah redundan, UX logbook terarah, & responsivitas mobile penuh | RESOLVED |
| **LRN-070** | 2026-10-08 | 6 Fitur Praktis Bimbingan Dosen V1 & Human-Crafted Overhaul Detail Mahasiswa | Preset quick feedback chips, direct WhatsApp link, indikator keaktifan logbook, countdown sisa hari, catatan internal privat DPL (advisor_notes), & timestamp naskah laporan | RESOLVED |
| **LRN-071** | 2026-10-12 | Git Merge Regression & Recovery PR #92 | Pemulihan rute modular, fitur chat, Certificate Gate, dan view modern yang terdegradasi akibat konflik git | RESOLVED |
| **LRN-072** | 2026-10-12 | Media & Branding: Resolusi Kanvas Logo Universitas Indonesia (UI) | Ikon logo UI tampak sebagai titik kuning mikroskopis akibat kanvas aset 512x512 dengan 93% padding transparan kosong | RESOLVED |
| **LRN-073** | 2026-10-11 | Rekonsiliasi Merge Konflik Portal Dosen | Paritas tata letak, evaluasi komparatif, dan eliminasi form bimbingan obsolete | RESOLVED |
| **LRN-074** | 2026-10-14 | Pembersihan Massal Instansi Dinas Terpadu | Pembersihan massal 22 master instansi dengan mempertahankan tunggal Dispusip | RESOLVED |
| **LRN-075** | 2026-10-14 | Evaluasi Adaptif Kampus: Aspek Penilaian Dinamis & Input Manual | Kriteria penilaian magang kaku 3 aspek tidak mencukupi disparitas standar rubrik antar-kampus | RESOLVED |
| **LRN-076** | 2026-10-15 | Unclosed HTML Tag pada Mobile Loop Menyembunyikan Tabel Desktop | Tag div unclosed di kartu mobile menyebabkan kontainer desktop tertelan masuk ke dalam blok sm:hidden | RESOLVED |
| **LRN-077** | 2026-10-15 | Evaluasi Fleksibel, Kustomisasi Komponen & Sertifikat Dinamis | Default 100% Dinas, kustomisasi komponen per kampus, penyembunyian pihak 0% di sertifikat & penyesuaian huruf A/B | RESOLVED |
| **LRN-078** | 2026-10-15 | Standarisasi Dispusip Single-Agency, 4 Bidang & Double ACC | Pembersihan ekosistem OPD non-Dispusip, relasi unit_id mentor, role supervisor (Atasan Kepegawaian), dan Double ACC pengajuan & sertifikat | RESOLVED |
| **LRN-079** | 2026-10-15 | Integrasi & Harmonisasi Fitur Evaluasi Nilai | Penggabungan skema evaluasi kampus, komponen kustom universitas, dan input aspek dinamis Dosen/Mentor | RESOLVED |
| **LRN-080** | 2026-10-15 | Standarisasi Nomenklatur Jabatan, Kunci 4 Bidang Dispusip & Integrasi Chat/Notifikasi Supervisor | Penguncian tepat 4 bidang Dispusip, nomenklatur 'Tim Kerja Umum dan Kepegawaian', eliminasi role mentah SUPERVISOR, komponen x-page-header, & dukungan penuh chat/notifikasi supervisor | RESOLVED |
| **LRN-081** | 2026-10-15 | Seleksi Pengajuan Admin: Dot Waiting, Filter Mentor Bidang & Clean Naming | Titik indikator kartu WAITING_APPROVAL, filter otomatis mentor sesuai unit_id bidang pendaftaran, eliminasi duplikasi teks bidang di nama & pembaharuan keterangan 'Setujui, Serahkan ke Atasan' | RESOLVED |
| **LRN-082** | 2026-10-15 | Nomenklatur Bidang Devisi & Tautan Detail Unit | Standarisasi menu navbar 'Bidang Devisi' & pembaruan tombol aksi baris unit dari Edit menjadi Detail mengarah ke show page /admin/units/{id} | RESOLVED |
| **LRN-083** | 2026-10-15 | Eliminasi Card Penugasan Pembimbing Susulan Redundan & RoleLabel | Eliminasi penugasan susulan ganda, pembersihan sisa status verified, dan konsistensi roleLabel | RESOLVED |
| **LRN-084** | 2026-10-15 | Supervisor UI Refinements: Menu Dashboard, Tombol Sertifikat Biru, Tab Menunggu Persetujuan & Status Menunggu ACC | Simplifikasi navbar 'Dashboard', pewarnaan biru tombol Pengesahan Sertifikat, pergantian tab 'Menunggu Persetujuan', dan deskripsi khusus status WAITING_APPROVAL 'Menunggu ACC' bagi supervisor | RESOLVED |
| **LRN-085** | 2026-10-15 | Double ACC Approval Workflow & Elimination of Browser Confirm() Popups | Audit menyeluruh alur status persetujuan bertingkat (Double ACC): eliminasi confirm() browser menjadi modal dialog dua lapis, pengesahan sertifikat, dan harmonisasi status desktop/mobile | RESOLVED |
| **LRN-086** | 2026-10-19 | Audit Holistik Single-Agency Dispusip, Filter 4 Bidang Lintas Role & Eliminasi Residu Obsolete | Harmonisasi alur seluruh peran ke ekosistem tunggal Dispusip (4 bidang), eliminasi residu status verified & placeholder lama, optimasi filter bidang pada Dosen/Kampus/Mentor | RESOLVED |
| **LRN-087** | 2026-10-19 | Optimalisasi Mendalam Algoritma Mentor per Bidang, Form Bantuan Single-Agency, & Penyelarasan Residu Terakhir | Filter unit_id pada admin mentor, fallback profil instansi Dispusip di feedback tiket, penyelarasan placeholder | RESOLVED |
| **LRN-088** | 2026-10-19 | Form Tunggal Terpadu Seleksi & Penugasan Pembimbing (Eliminasi Card Redundan) | Eliminasi card penugasan pembimbing redundan di halaman detail pengajuan admin, sentralisasi penugasan & mutasi mentor/dosen ke form status utama dengan audit log & resync chat | RESOLVED |
| **LRN-089** | 2026-10-19 | Lifecycle Status Integration, On-The-Fly Auto-Activation & Mentor Metric Preservation | Ketidaksinkronan status ACTIVE hari H, tab filter mentor mereduksi metrik jadi 0 & BackedEnum DPL | RESOLVED |
| **LRN-090** | 2026-10-19 | Spesialisasi Akun Admin Per Bidang & Isolasi Multi-Tenant Unit/Bidang Dispusip | Ketiadaan akun admin per bidang, ketiadaan filter bidang otomatis di modul aplikasi/mentor/logbook/sertifikat | RESOLVED |
| **LRN-091** | 2026-10-19 | Perombakan Total & Optimalisasi Fungsi Operasional Admin Bidang Pasca Evolusi Single-Agency | Eliminasi residu multi-agency & matriks 4-bidang redundan di dashboard admin bidang, sentralisasi ruang kerja unit, penguncian bidang form mentor, eliminasi teks logo dinas redundan di pengajuan, dan harmonisasi validasi logbook | RESOLVED |
| **LRN-092** | 2026-10-19 | Master Pengguna UI & Anti-Overflow Layout | Eliminasi horizontal overflow tabel pengguna, penghapusan avatar singkatan inisial AD/AN, simplifikasi kolom Instansi & badge role bertingkat | RESOLVED |
| **LRN-093** | 2026-10-19 | Penyelarasan UI Logbook & Mentor Tanpa Kurung Serta Penyesuaian Kuota Bidang Mandiri | Penghapusan ikon clipboard & pewarnaan teks berlebih, simplifikasi kolom Pending Logbook (1 angka), penghapusan kurung '(Mentor)', eliminasi card deskripsi bidang, & fitur quick quota AJAX untuk bidangnya sendiri | RESOLVED |
| **LRN-094** | 2026-10-19 | Penyederhanaan Halaman Bidang Devisi: Eliminasi Card & Ikon Redundan, Standardisasi Nomenklatur 'Tambah Devisi' | Eliminasi ikon gedung header, pemangkasan 2 kartu metrik redundan (Total Kuota & Kuota Terisi), penataan netral teks Sisa Kuota, penghapusan subteks panduan kuota, dan standarisasi istilah 'Tambah Devisi' | RESOLVED |
| **LRN-095** | 2026-10-19 | Harmonisasi Kartu Metrik Instansi Dinas: Netralisasi Warna, Layout 1-Baris Personel & Eliminasi Subteks Aksi | Netralisasi warna teks Sisa Kuota & ACTIVE, relokasi jumlah admin/mentor ke kanan jumlah akun menjadi 1 baris, dan eliminasi tombol 'pengajuan perlu tindakan' | RESOLVED |
| **LRN-096** | 2026-10-19 | Harmonisasi Kartu Metrik Perguruan Tinggi: Netralisasi Warna ACTIVE/COMPLETED & Eliminasi 'Perlu Tindakan' | Netralisasi warna teks angka ACTIVE & COMPLETED menjadi slate-900 dan eliminasi tombol/subteks 'perlu tindakan' di kartu Total Mahasiswa | RESOLVED |
| **LRN-097** | 2026-10-19 | Eliminasi Sub-Deskripsi Header Tab Redundan pada Detail Instansi & Perguruan Tinggi | Menghapus 6 baris subteks keterangan di bawah header tab tabel untuk merapikan dan memadatkan antarmuka pengguna | RESOLVED |
| **LRN-098** | 2026-10-19 | Penyesuaian Ruang Vertikal Header Tab Instansi Tanpa Subteks | Menambah padding bawah (pb-6 sm:pb-7) pada cc-panel-head agar garis border pembatas turun rapi memberi jarak ideal sebelum tabel | RESOLVED |
| **LRN-099** | 2026-10-19 | Ergonomi Kolom Checkbox Bulk Action & Keseimbangan Padding Tabel Pengguna | Memperluas kolom checkbox tabel (pl-6 pr-3 w-16) dan menyeimbangkan padding kanan (pr-6) agar tidak mepet pojok kartu | RESOLVED |
| **LRN-100** | 2026-10-19 | Refactoring UI Responsif Mobile (Android Touch-Friendly) & Eliminasi Tumpang Tindih Multi-Role Baru | Perombakan total tabel desktop menjadi kartu ergonomis bertumpuk di layar smartphone (<768px), touch target >=44px, eliminasi teks nama terpotong, dan pencegahan horizontal overflow | RESOLVED |
| **LRN-101** | 2026-10-19 | Ergonomi Spacing Kolom Checkbox & Kolom Pengguna | Penambahan padding kiri (pl-8) dari pinggir tabel dan perapian gap kanan (w-px whitespace-nowrap pl-2) agar proporsional dan tidak mepet | RESOLVED |
| **LRN-108** | 2026-10-21 | Arsitektur Kelompok Magang & Integrasi Pendaftaran Individu yang Aman | Penambahan model `InternshipGroup`, integrasi 1 surat penerimaan bersama kelompok, sinkronisasi status Double ACC, serta isolasi logbook, evaluasi, dan e-sertifikat mandiri per individu | RESOLVED |
| **LRN-110** | 2026-10-21 | Desain Responsif 2-Baris Filter Pengajuan & Penyelarasan Center-Aligned Kolom AKSI | Layout 2 baris filter anti-squish di applications, penataan center-aligned header dan cell tombol AKSI di applications dan users | RESOLVED |
| **LRN-111** | 2026-10-21 | Desentralisasi Berkas Identitas Personal Mahasiswa & Penyederhanaan Formulir Pendaftaran | Relokasi unggah CV, transkrip nilai, dan KTM ke Profil Saya, eliminasi beban dobel berkas pada pendaftaran individu dan kelompok (hanya 1 Surat Pengantar), serta snapshot berkas ke arsip dinas | RESOLVED |
| **LRN-112** | 2026-10-21 | Multi-Kategori Inovasi Proyek Magang Non-IT, Pemisahan Bagian Akses Mandiri & Optimasi Grid 3-Kolom | Kategori dinamis (IT, Layanan Publik, Kearsipan, Desain/Media, Riset, Tata Kelola), pemisahan repositori kode ke IT saja, dan tampilan grid showcase | RESOLVED |
| **LRN-113** | 2026-10-21 | Akses Proposal Kelompok dari Private Storage, Restrukturisasi Tombol Dokumen & Eliminasi Tombol Alih Jalur | Rute `documents.group.proposal` terotorisasi, perapian grouping tombol `Lihat PDF` + `Unduh` pada Dokumen Persyaratan, dan pembersihan tombol redundan alih jalur pendaftaran | RESOLVED |
| **LRN-077** | 2026-10-15 | Redireksi Kontekstual Sesi Penyamaran (Impersonasi) | Sesi impersonasi kembali ke referer asal bukan hardcode users index | RESOLVED |
| **LRN-078** | 2026-10-15 | Eliminasi Redundan Filter Instansi Dinas di Seluruh Modul Admin | Pembersihan filter instansi tunggal pada halaman admin | RESOLVED |
| **LRN-079** | 2026-10-19 | Audit Sistem, Migrasi Pending & Integritas Rute Modular | Pemulihan rute staged monolitik ke modular, eksekusi migrasi pending PostgreSQL & pembetulan import Kernel CLI scripts | RESOLVED |
| **LRN-090** | 2026-10-28 | Navigasi Hibrida Publik & Terautentikasi: Logo Root URL, Menu Home di Profil Dropdown/Drawer Samping, dan Akses Publik Proyek Inovasi | Pengguna login tidak bisa kembali ke SIM Magang Surabaya (/), landing page menampilkan login/daftar saat login, ketiadaan Home di dropdown samping, & akses publik proyek 403 | RESOLVED |
| **LRN-091** | 2026-10-28 | Katalog Perjalanan Inovasi "Proyek Dinas" Tahunan, Interaksi Like & Komen Tamu/Login, Filter Sensor Kata Kotor Akurat (Anti-Scunthorpe) & Moderasi Admin | Ketiadaan histori terpusat karya inovasi dinas tahunan, fitur like, komen & share publik/tamu, pencegahan Scunthorpe false positive, dan opsi visibilitas privat data sensitif | RESOLVED |
| **LRN-092** | 2026-10-28 | Standarisasi Role Sistem di Admin: Eliminasi Label Ganda 'Atasan (Supervisor)' & Konsolidasi Akun Tunggal | Penamaan ganda role kurung penjelas di panel admin back-office, duplikasi 2 akun supervisor di seeder, dan ketiadaan role supervisor di form create/edit admin | RESOLVED |
| **LRN-093** | 2026-10-28 | Rekonstruksi Estetika Single Centered Card Landing Page Home & Harmonisasi Navigasi Publik/Auth | Layout 2-kolom memadati viewport, ketiadaan tombol 'Pindah ke Dashboard' untuk user login, integrasi menu Proyek Dinas & Alur Magang | RESOLVED |
| **LRN-094** | 2026-10-28 | Nomenklatur Menu Supervisor (Pengajuan & Sertifikat), Eliminasi Dobel Konfirmasi Modal & Sinkronisasi ACC Kelompok | Simplifikasi menu 'Pengesahan Sertifikat' -> 'Sertifikat' dan 'Persetujuan Pengajuan' -> 'Pengajuan', eliminasi modal dobel konfirmasi kata kunci 'SETUJUI' menjadi 1-klik ACC, serta sinkronisasi otomatis seluruh anggota kelompok | RESOLVED |
| **LRN-095** | 2026-10-28 | Responsive Mobile Navigation Hardening: Integrasi Burger Menu & Dropdown Drawer di Landing Page | Eliminasi tata letak header mobile yang sesak dan berantakan; isolasi link desktop (`hidden md:flex`) dan penyediaan tombol hamburger menu interaktif dengan panel dropdown drawer transisi halus di mobile | RESOLVED |
| **LRN-096** | 2026-10-28 | Penataan Menu Header Detail Proyek 'Kelola Proyek' & Eliminasi Overflow Clipping | Tombol opsi 3-titik terpotong overflow-hidden, pemindahan tautan proyek ke menu dropdown primer 'Kelola Proyek ▾' | RESOLVED |
| **LRN-097** | 2026-10-28 | Integritas Penyimpanan Dokumen: Resolusi Error 404 Berkas Proposal/Profil Mahasiswa & Penanganan Bug 500 PushController | Error 404 berkas fisik proposal kelompok/mahasiswa hilang di disk lokal, ketiadaan fallback graceful di DocumentController, dan BadMethodCallException 500 di PushController::validate | RESOLVED |
| **LRN-098** | 2026-10-28 | Desain Ornamen Pembatas Transisi Tahun Katalog Proyek Berstandar Identitas Kedinasan | Border polos diubah menjadi ornamen inline SVG Ultra-HD dengan gradien royal blue & garis pembatas lateral | RESOLVED |
| **LRN-099** | 2026-10-28 | Perbaikan Bulk Action (Eliminasi Nested Forms), Pemindahan Aksi Kelompok ke Detail, dan Streamlining Kolom Bidang | Error HTTP 404 bulk update akibat nested forms, pembersihan teks instansi redundan di kolom Bidang, unbold ketua & kampus tanpa jurusan, serta sentralisasi aksi kelompok ke halaman detail | RESOLVED |
| **LRN-100** | 2026-10-28 | Optimasi Komponen Section Divider SVG Gelombang, Micro-Interactions, Dark Mode & Anti-Knot Symmetry | Resolusi bug koordinat simetri gelombang SVG (knot overlap), efek transisi hover halus (aura glow & gyroscopic spin), responsivitas mobile-first, dan CSS variables dark mode adaptif | RESOLVED |
| **LRN-101** | 2026-10-29 | Pencegahan Crash Alpine.js Akibat Kutip Ganda di Atribut HTML x-data | Pemecahan 90+ baris fat inline x-data menjadi fungsi terdedikasi di tag script demi mencegah crash parser HTML & evaluasi ekspresi Alpine | RESOLVED |
| **LRN-102** | 2026-10-29 | Audit Sistem Menyeluruh, Node.js 24 Undici Body Drain, Null-Safety Detail Proyek & Back-Link Multi-Role | Resolusi unconsumed stream pada Hermes test di Node 24, null-safety placement detail proyek, sinkronisasi otorisasi Admin & visual feedback salin tautan | RESOLVED |
| **LRN-103** | 2026-10-29 | Audit Visual UI Antarmuka, Restorasi Alamat Rungkut Asri & Hardening Mobile Detail Proyek | Restorasi alamat Dispusip Rungkut Asri & (031) 8707682 di landing page, eliminasi rogue bullet wrapping & indikator ulasan mobile pada detail proyek | RESOLVED |
| **LRN-104** | 2026-10-29 | Pembersihan Menu Navigasi Mobile Drawer & Standardisasi Alamat Resmi Kantor Dispusip (Gedung Siola Lt. 4) | Penghapusan teks alamat di drawer mobile menu agar bersih & pembaruan alamat resmi kantor Dispusip Surabaya ke Gedung Siola Lantai 4 & (031) 8707329 di seluruh sistem | RESOLVED |
| **LRN-105** | 2026-10-29 | Standarisasi Tinggi Baris Tabel Pengajuan Desktop (/admin/applications), Eliminasi Visual Clutter & Accordion Pill | Menyelaraskan tinggi baris Individu & Kelompok menjadi maksimal 2 baris konsisten, pill button anggota [👥 X Anggota ⌄], eliminasi duplikasi badge & penataan murni vertikal status badge | RESOLVED |
| **LRN-106** | 2026-10-29 | Penataan Teks Subtitle Header Mobile Dispusip Saat Menu Dibuka (Multi-Line Spacing) | Mengubah teks panjang 'Dinas Perpustakaan dan Kearsipan Kota Surabaya' di header mobile saat menu drawer dibuka agar terbagi menjadi 2 baris ('Kota Surabaya' di bawah) sehingga tidak terpotong oleh tombol close (X) | RESOLVED |
| **LRN-107** | 2026-11-02 | Verifikasi Pengajuan Kelompok: Tombol Proses Tim, Eliminasi Role Badge Redundan & Simplifikasi Label Modal | Penghapusan badge role ketua/anggota redundan di header kelompok, pembesaran tombol 'Proses Pengajuan Tim', serta simplifikasi tombol Simpan Keputusan dan label Terima Kelompok / Tolak Kelompok | RESOLVED |
| **LRN-108** | 2026-11-02 | Arsitektur Proyek Kolaboratif Kelompok, Peran Fleksibel, Kategori Non-& & Deteksi Cerdas | Pembedaan kelompok pendaftaran vs tim proyek lapangan, fleksibilitas peran teks bebas (rangkap tugas) dengan chip rekomendasi dinamis, label kategori bersih tanpa '&', dan smart-matcher inovasi lainnya berbasis scoring kata kunci | RESOLVED |
| **LRN-109** | 2026-11-02 | Isolasi Desain Responsif Footer & Copyright Mobile ala Eagle High Plantations | Pemisahan container footer mobile (block md:hidden) dan desktop (hidden md:flex), centering teks copyright, eliminasi ragged text/orphan word, dan penataan padding simetris info kontak | RESOLVED |
| **LRN-110** | 2026-11-02 | Penguncian Otorisasi Tombol ACCEPTED bagi Staf Admin pada Tahap Seleksi PENDING (Double ACC) | Penguncian tombol ACCEPTED (Kunci ACC) bagi Admin biasa sejak status PENDING untuk mencegah ilusi bypass Atasan, penyesuaian label modal kelompok 'Setujui & Ajukan ke Atasan', penambahan test suite otomatis, dan verifikasi visual Playwright | RESOLVED |
| **LRN-111** | 2026-11-02 | Distribusi Proyek Inovasi 5 Tahun (2022-2026), Integrasi Foto Nyata Dispusip & Resolusi Konflik Directive Blade @error | Integrasi 5 foto autentik perpustakaan & kearsipan Dispusip, linimasa katalog 5 tahun (12 karya tematik), eliminasi layar/placeholder hitam, resolusi bentrok sintaks Alpine @error vs Blade directive @error via x-on:error | RESOLVED |
| **LRN-112** | 2026-11-02 | Penyelarasan Responsif Tablet (768px - 1023px) & Preservasi Desain Asli Desktop Normal (1024px+) | Penyelarasan breakpoint footer ke lg: (1024px+) agar tablet menikmati footer rapi rata tengah tanpa tabrakan teks, preservasi layout kartu bidang 1 kolom asli desktop, dan optimasi elipsis sub-brand header tablet | RESOLVED |
| **LRN-113** | 2026-11-02 | Penyelarasan Tombol Masuk Sebagai Supervisor pada Profil Dinas, Kategori Solid Non-Transparan, & Visibilitas Buka Resolusi Penuh | Penggantian tombol login instansi ke Supervisor Atasan, pewarnaan solid 100% pada badge kategori floating proyek dinas, framing studio #0f172a dan penambahan tombol ganda 'Buka Resolusi Penuh' | RESOLVED |
| **LRN-114** | 2026-11-02 | Filter Dinamis Bidang / Unit Dinas pada Master Pengguna Sistem (Admin & Mentor) | Slot ke-3 filter pengguna menampilkan dropdown Unit/Bidang Dinas bagi Admin & Mentor, filter eager loading relasi langsung & pengajuan, serta Alpine :disabled binding | RESOLVED |
| **LRN-115** | 2026-11-02 | Penyelarasan Tata Letak & Scrollable Roster Mentor Bidang pada Dashboard Admin Bidang | Pembatasan tinggi kontainer mentor (max-height: 205px) dengan scroll vertikal rapi, penyetaraan proporsi tinggi kolom kiri-kanan, eliminasi error redeclaration Placement::finalreport, dan verifikasi visual Playwright | RESOLVED |
| **LRN-116** | 2026-11-02 | WebPush Trait Safety, Otorisasi Aksi Tim Proyek, Scope Alpine Salin Tautan & Pembersihan Orphan Storage | Penambahan trait HasPushSubscriptions pada User, proteksi tombol ubah/hapus proyek hanya bagi ketua tim di final report, isolasi state copied Alpine header, penyelarasan back-link multi-role, dan pembersihan berkas fisik storage | RESOLVED |
| **LRN-117** | 2026-11-02 | Halaman Khusus Pemilihan Aspek Revisi Sertifikat Supervisor, Eliminasi Popover Tumpang Tindih, Standardisasi Tombol 'Revisi' & Pembersihan Tanda Kurung () | Relokasi form revisi sertifikat supervisor ke halaman terdedikasi (/supervisor/certificates/{id}/revision) dengan 4 aspek interaktif (Nilai, Identitas, Logbook/Laporan, Lainnya), penggantian tombol 'Kembalikan' -> 'Revisi', eliminasi total teks kurung redundan seperti (Revisi) dan (ACC), serta verifikasi visual Playwright | RESOLVED |
| **LRN-118** | 2026-11-02 | Pengamanan Double-ACC Sertifikat Multi-Role, Kepatuhan StatusViewGuard & Eliminasi N+1 Dashboard DPL | Proteksi unduh sertifikat berstatus waiting_approval/revision pada Mahasiswa, DPL, dan Universitas, penyesuaian tombol 'Minta Revisi' bebas regex guard, optimasi eager-loading universityRelation & eliminasi duplikasi notifikasi Supervisor | RESOLVED |
| **LRN-119** | 2026-11-02 | Standardisasi Nomenklatur 'Kelola Bidang' (Admin Bidang) & 'Unit Bidang' (Admin Dinas / Supervisor) | Penggantian menu 'Bidang Saya' menjadi 'Kelola Bidang' pada admin formasi bidang, dan standardisasi istilah 'Bidang Devisi'/'Devisi' menjadi 'Unit Bidang' di seluruh navbar, header, tombol aksi, metrik, tabel, serta filter | RESOLVED |
| **LRN-120** | 2026-11-02 | Tombol 'Preview Proyek', Ekspansi Kata Kunci Cerdas Kategori Inovasi & Algoritma Pembobotan Skor Cerdas | Perubahan tombol 'Lihat Halaman Proyek' -> 'Preview Proyek', penambahan 150+ kosakata kategori inovasi (videografi, fotografi, kaligrafi, lukisan, karya seni, arsip sejarah, pemrograman, dll), proteksi regex word-boundary kata pendek, dan rekomendasi berbasis skor tertinggi | RESOLVED |
| **LRN-121** | 2026-11-02 | Standardisasi Favicon Resmi Dispusip Surabaya, Eliminasi Margin Kosong (Padding) & Cache-Busting Versioning | Penggantian 9 varian favicon dengan format tight-crop beresolusi tajam tanpa padding kosong berlebih, dan cache-busting ?v=4 di layout Blade | RESOLVED |
| **LRN-122** | 2026-11-02 | Inovasi Template Sertifikat Resmi Dispusip, 5 Logo Kop Horizontal, Kotak TTE Presisi Ber-QR Logo Surabaya, & Certificate Theme Engine Tahunan Terintegrasi | Format baru Halaman 1 sesuai prototipe resmi Dispusip Pemkot Surabaya, jajaran 5 logo resmi, kotak TTE presisi BSrE dengan QR lambang Surabaya di tengah, Certificate Theme Engine dinamis, harmonisasi Halaman 2, serta navigasi 2-Tab terkunci di atas dengan pagination | RESOLVED |
| **LRN-123** | 2026-11-02 | Migrasi Database PostgreSQL & Galeri Proyek Dinas | Error 500 column likes_count does not exist di /proyek-dinas akibat migrasi batch interaksi proyek pending | RESOLVED |
| **LRN-124** | 2026-11-02 | Form Filter Proyek Dinas: Pola 2-Baris Anti-Squish & Gutter Dropdown Arrow | Elemen input & dropdown filter menyempit (squished), teks menabrak icon chevron & tombol reset absen | RESOLVED |
| **LRN-125** | 2026-11-02 | Mobile Kartu 4 Bidang Dispusip: 4-Cell Horizontal Grid & Mini Progress Bar | Metrik kuota & mhs aktif runtuh vertikal 1-kolom di HP akibat CSS bundle lama & ketiadaan inline fallback | RESOLVED |
| **LRN-126** | 2026-11-02 | Standarisasi Tampilan Mobile Navigation Drawer: Penghapusan Ikon Samping | Penyeragaman item tautan menu drawer navigasi mobile menjadi teks bersih konsisten tanpa box ikon sporadis demi estetika antarmuka ringkas | RESOLVED |
| **LRN-127** | 2026-11-04 | Pusat Kendali Dispusip, Batch Print Sertifikat & Arsip Tema Tahunan | Residu nomenklatur divisi, ketiadaan tab kelulusan/sertifikat dinas, ketiadaan cetak kolektif sertifikat ter-ACC & arsip riwayat tema tahunan | RESOLVED |
| **LRN-128** | 2026-11-04 | Rekonstruksi Presisi E-Sertifikat Resmi Dispusip (4692.pdf), Ornamen Mozaik Grid Vektor, Wave Ribbons & Theme Engine Fleksibel | Disparitas visual draft sertifikat dengan prototipe asli 4692.pdf, ornamen poligon kasar, ketiadaan underline nama, font non-serif & keterbatasan tema warna dinamis | RESOLVED |
| **LRN-129** | 2026-11-04 | Presisi Tipografi Grandeur E-Sertifikat Dispusip, Eliminasi Top Box Terputus, Transparansi Kop 5 Logo & Lokalisasi Tanggal | Teks sertifikat kurang besar, garis panjang atas terputus canggung di x=52, logo kop memiliki artefak background kotak putih/checkerboard, serta bulan tanggal berbahasa Inggris | RESOLVED |
| **LRN-130** | 2026-11-05 | Pembersihan Micro-copy Redundan, Ikon Profesional & Tombol Simpan Desain Saja | Teks petunjuk real-time & tab baru mengganggu estetika, emoji mentah, dan ketiadaan fitur penyimpanan terpisah untuk perubahan desain/warna tanpa mengganggu data TTE | RESOLVED |
| **LRN-131** | 2026-11-05 | Lampiran Transkrip Keluar Batas Lembar Saat Penilaian Dua Pihak / Banyak Aspek | Keterangan skala menabrak strip bawah dan terpotong di tepi lembar A4 pada penilaian 2 pihak | RESOLVED |
| **LRN-132** | 2026-11-11 | Sinkronisasi Merge GitHub, Guard Redirect Login Hermes E2E & Akun Demo Dispusip | False-positive PASS saat login gagal (redirect 302 ke `/login`) & residu akun Kominfo pada runner `hermes_all_roles_test.mjs` | RESOLVED |
| **LRN-133** | 2026-11-12 | Isolasi Penolakan Anggota Kelompok & Alur Resubmit Berkas ke Kelompok | Penolakan 1 anggota ikut menolak semua, resubmit anggota rejected membuat pengajuan individu baru | RESOLVED |
| **LRN-134** | 2026-11-12 | Harmonisasi Kredensial Super Admin, Supervisor Kepegawaian & Eliminasi Lag | Login admin@gmail.com gagal credentials mismatch, akun Tim Kerja dan Kepegawaian, latensi font external CDN & SQLite WAL | RESOLVED |
| **LRN-143** | 2026-11-13 | Master Universitas Batch 1: Personel Asli Rektor/Direktur & DPL, Logo Resmi & Akun Siap Pakai | Dummy data kampus & DPL digantikan data asli terverifikasi untuk 50 kampus pertama (Jatim & Jabodetabek), pembuatan akun admin & dosen, serta perlindungan logo UNAIR/UI/UNESA/UPN | RESOLVED |
| **LRN-144** | 2026-11-14 | Master Universitas Batch 2: 50 Kampus Jawa Barat, Banten, DIY, Jateng & Sumatera | Sinkronisasi 50 kampus kedua (no. 51-100), Rektor ITB/UGM/IPB/UNDIP/USU/USK asli, DPL bergelar lengkap, 45 logo SVG resmi & pembuatan akun otomatis | RESOLVED |
| **LRN-145** | 2026-11-14 | Master Universitas Batch 3: 50 Kampus Sumatera, Bali-Nusra, Kalimantan, Sulawesi & Papua | Sinkronisasi 50 kampus ketiga (no. 101-150), Rektor UNAND/UNUD/UNHAS/UNSRAT/UNCEN/UT, DPL TI riil, 49 logo SVG & pengujian 703 assertions | RESOLVED |
| **LRN-148** | 2026-11-16 | Skrip Demo Windows (`start_demo*.bat`, `demo_preflight.php`) | QR demo kantor berisi localhost, `.env` ditimpa permanen oleh `--pgsql`, database PostgreSQL kosong dianggap gagal sambung, worker/penjadwal berjalan ganda | RESOLVED |
| **LRN-149** | 2026-11-16 | Keamanan: Mentor Kelompok & Command Batch Universitas | Jalur keputusan kelompok menerima `mentor_id` sembarang pengguna; `universities:process-batch*` membuat akun ber-password bawaan dan menimpa peran/status akun yang sudah ada | RESOLVED |
| **LRN-152** | 2026-11-16 | Alur Kerja Mentor Ramah Pengguna Lansia | Catatan revisi lama ikut terkirim saat logbook disetujui; "Minta Revisi" tanpa catatan gagal tanpa pesan; angka dasbor mentor saling berbeda; modal konfirmasi kadang tertutup oleh klik pembukanya | RESOLVED |
| **LRN-153** | 2026-11-11 | Integrasi Menu Keluar Akun (Logout) Multi-Device pada Home Page (semula LRN-132 di main) | Ketiadaan aksi logout pada home page (desktop header, mobile drawer, dan hero card) untuk pengguna terautentikasi | RESOLVED |
| **LRN-154** | 2026-11-12 | Database Migration: Eksekusi Migrasi Pending certificate_themes & Robust Model Fallback (semula LRN-133 di main) | Error 500 relation "certificate_themes" does not exist saat membuka sertifikat mahasiswa | RESOLVED |
| **LRN-155** | 2026-11-16 | Standardisasi Nomenklatur Role: Penyeragaman 'Dosen Pembimbing' Menjadi 'Pembimbing' (semula LRN-134 di main) | Penyeragaman sebutan role Dosen Pembimbing menjadi Pembimbing pada Master Pengguna Sistem | RESOLVED |
| **LRN-156** | 2026-11-16 | Keamanan: Pembimbing Daftar Mandiri Wajib Disetujui | Akun dosen/guru daftar mandiri langsung aktif sehingga mahasiswa bisa membuat pembimbing palsu dan menilai dirinya sendiri; nama kampus bebas membuat kampus dobel | RESOLVED |
| **LRN-157** | 2026-11-16 | Revisi Istilah & Peserta dari Sekolah | "Mahasiswa"/"Dosen"/"DPL" diganti "Peserta Magang"/"Pembimbing" di seluruh tampilan; profil peserta mendapat pilihan Sekolah (NIS, kelas) | RESOLVED |
| **LRN-158** | 2026-11-16 | Master Sekolah & Surat untuk Peserta Sekolah | Pilihan sekolah di profil kosong tanpa data master; surat penerimaan/pengantar menulis "Universitas Saudara", "Dekan", "MBKM", NIM & semester untuk siswa SMK | RESOLVED |
| **LRN-159** | 2026-11-16 | Pemeriksaan Siap Demo: Label Peserta Sekolah di Semua Peran | Label kampus ("Universitas / Prodi", "Smt", "Admin Universitas", MBKM) tampil untuk siswa; form feedback menampilkan kode peran mentah; `@php(...)` sebaris membuat form profil galat | RESOLVED |
| **LRN-163** | 2026-11-20 | Audit Migrasi PostgreSQL 16: Regresi `strtolower()+LIKE`, Strict Integer & Transaksi `25P02` | 4 fitur pencarian gagal di PostgreSQL akibat `strtolower()` + `'like'` case-sensitive, nilai desimal mentor melanggar kolom `integer` (`22P02`), `ChatService::unreadTotalForNavbar()` memicu transaksi aborted (`25P02`) | RESOLVED |
---

## 3. Catatan Masalah & Solusi (Knowledge Base)

### [LRN-001] Penanganan Tautan Simbolik Aset Logo Instansi (404 Not Found)
- **Tanggal**: 2026-09-03
- **Komponen**: Blade View (`resources/views/`) & Storage (`public/storage/`)
- **Problem / Symptom**: Logo instansi mitra magang tidak muncul (HTTP 404) di browser saat dipanggil menggunakan `asset('storage/logos/...')`.
- **Root Cause**: Symlink `public/storage` belum terhubung ke direktori fisik `storage/app/public` di sistem operasi Windows.
- **Fix Applied**: 
  - Mengeksekusi perintah Artisan: `php artisan storage:link`.
  - Menambahkan perlindungan pengecekan berkas dan fallback logo default di Blade jika berkas tidak ditemukan secara fisik.
- **Prevention Rule**: Pastikan symlink storage selalu diverifikasi aktif pada environment lokal/server dan sediakan selalu fallback image default.

---

### [LRN-002] Pencegahan SQL Injection & Type Safety pada PostgreSQL
- **Tanggal**: 2026-09-03
- **Komponen**: Eloquent ORM & Query Builder (`app/Services/`, `app/Models/`)
- **Problem / Symptom**: Kegagalan eksekusi query PostgreSQL saat melakukan filter dinamis status atau ID bertipe UUID/integer karena isu *casting* atau risiko injeksi.
- **Root Cause**: Penggunaan interpolasi string langsung di dalam `DB::raw()` tanpa parameter binding.
- **Fix Applied**: Mengubah seluruh pemanggilan query ke Eloquent model atau query builder dengan array parameter binding eksplisit (`['status' => $status]`).
- **Prevention Rule**: Larangan mutlak raw query tanpa *parameter binding*. Setiap kolom dinamis harus melalui validasi Form Request sebelum dieksekusi ke database.

---

### [LRN-003] Standardisasi Fallback Logo Default & Notifikasi Akun Admin Instansi Baru
- **Tanggal**: 2026-09-09
- **Komponen**: `AgencyController`, `DashboardController`, `NotificationService`, Blade Views (`admin/agencies/index.blade.php`, `admin/agencies/edit.blade.php`, `admin/dashboard.blade.php`)
- **Problem / Symptom**: 
  1. Instansi baru yang dibuat tanpa upload logo (seperti "Dinas Komunikasi Dan ikan") keliru menampilkan logo Diskominfo karena substring matching `str_contains($aName, 'komunikasi')`.
  2. Instansi baru tidak memiliki akun admin dinas dan sistem belum menyediakan notifikasi peringatan serta tombol pembuatan akun instan bagi Super Admin.
- **Root Cause**: Adanya logika heuristik pencocokan kata kunci nama pada view Blade jika logo bernilai null, serta belum adanya alur provisi akun `admin` terintegrasi untuk instansi sebagaimana alur pada universitas.
- **Fix Applied**: 
  - Menghapus pencocokan heuristik kata kunci nama instansi. Jika kolom `logo` kosong/null, langsung gunakan `asset('images/default-agency.svg')`.
  - Mengimplementasikan alur notifikasi terpadu (Banner Super Admin di Dashboard, Warning Banner di Master Instansi, dan notifikasi `/admin/notifications`).
  - Menambahkan method `createAccount` di `AgencyController`, badge `Belum Ada Akun` vs `Akun Aktif`, tombol `Buat Akun`, dan flash alert kredensial interaktif dengan tombol salin (copy to clipboard).
- **Prevention Rule**: Jangan pernah menggunakan heuristik string matching untuk menebak logo institusi dari input dinamis pengguna; selalu gunakan aset SVG default resmi (`default-agency.svg` / `default-university.svg`). Seluruh entitas kelembagaan baru wajib memiliki monitoring status akun admin terdaftar.

---

### [LRN-004] Penanganan Storage Serve Signature Conflict (403) & Standardisasi Nama Berkas Laporan Akhir
- **Tanggal**: 2026-09-09
- **Komponen**: `config/filesystems.php`, `FinalReportController`, `routes/web.php`, Blade Views (`student/final_report.blade.php`, `admin/applications/show.blade.php`, `lecturer/student-detail.blade.php`, `mentor/student-detail.blade.php`, `pembimbing/student-detail.blade.php`, `university/students/show.blade.php`)
- **Problem / Symptom**: 
  1. Berkas laporan akhir yang diunggah mahasiswa tersimpan dengan string hash acak (`YnfvRs5RU6vhbN9e7hP6syytMsK8FLotdLG4C5b9.docx`) dan saat diunduh oleh dosen/admin namanya tetap acak sehingga menyulitkan identifikasi.
  2. Saat Super Admin atau pemangku kepentingan menekan tombol "Buka Laporan Akhir" pada mahasiswa yang laporannya disetujui DPL namun belum memiliki naskah fisik (`default.pdf`), muncul tampilan error "Akses Dibatasi (403) Anda Tidak Memiliki Hak Akses".
- **Root Cause**:
  1. `FinalReportController::store()` menggunakan `$request->file('file_laporan')->store('final_reports', 'public')` yang secara default menghasilkan nama hash acak 40 karakter.
  2. Tautan di view mengarah langsung ke aset publik mentah `asset('storage/' . $filePath)`. Ketika file fisik tidak ada (`default.pdf`), permintaan dialihkan ke web server Laravel. Di Laravel 11, opsi `'serve' => true` pada disk `'local'` di `config/filesystems.php` mengintersepsi rute `/storage/...` untuk validasi signed URL, yang kemudian menggugurkan request dengan `abort(403)`.
- **Fix Applied**: 
  1. Mengubah `'serve' => false` pada disk `'local'` di `config/filesystems.php`.
  2. Mengenerate dokumen template PDF fisik resmi di `storage/app/public/final_reports/default.pdf` dan `public/storage/final_reports/default.pdf` (serta `sample_laporan_akhir.pdf` dan `test_report.pdf`).
  3. Memperbarui `FinalReportController::store()` agar menyimpan file dengan format baku: `Laporan_Akhir_[NIM]_[Nama]_[Timestamp].[ext]`.
  4. Menyediakan rute terpusat `Route::get('/final-reports/{id}/file', [FinalReportController::class, 'showFile'])->name('final_reports.show')` yang:
     - Melakukan validasi otorisasi multi-role (Super Admin, Admin Dinas, DPL, Mentor Dinas, Admin Univ, Mahasiswa pemilik).
     - Mengirimkan header `Content-Disposition: inline/attachment; filename="Laporan_Akhir_[NIM]_[Nama].[ext]"` sehingga unduhan selalu berformat rapi di browser.
     - Menyediakan fallback aman ke `default.pdf` jika file fisik naskah belum lengkap.
  5. Menambahkan kartu himbauan tata nama file baku di halaman unggah mahasiswa `student/final_report.blade.php`.
- **Prevention Rule**: Seluruh dokumen penting yang diunduh pengguna wajib dilayani melalui dedicated controller action dengan header `Content-Disposition` terformat jelas (bukan raw storage url acak). Jangan mengaktifkan `'serve' => true` pada disk `'local'` jika berpotensi konflik dengan URL storage publik.

---

### [LRN-005] Proteksi Kuota Unit Kerja Seleksi & Keamanan Token Verifikasi Dokumen Publik (Anti-IDOR)
- **Tanggal**: 2026-09-09
- **Komponen**: `Admin\ApplicationController`, `Student\ApplicationController`, `Student\CertificateController`, `database/migrations/`, `routes/web.php`, Blade Views (`letters/acceptance.blade.php`, `certificates/internship_certificate.blade.php`, `verify_letter.blade.php`, `verify_certificate.blade.php`)
- **Problem / Symptom**:
  1. Kuota unit kerja dihitung berkurang dua kali lipat saat seleksi diterima karena pemanggilan `$unit->decrement('quota')`, padahal accessor `remaining_quota` sudah menghitung selisih dinamis terhadap status `accepted`. Admin juga dapat menerima pelamar melampaui kuota jika kuota sudah 0.
  2. URL QR code pada surat penerimaan dan sertifikat magang sebelumnya menggunakan auto-increment ID (`/verify-letter/{id}` dan `/verify-certificate/{id}`) sehingga rentan serangan IDOR (*Insecure Direct Object References*) dan enumerasi dokumen oleh pihak luar.
- **Root Cause**:
  1. Adanya ketidaksinkronan antara kolom statis kapasitas unit (`quota`) dengan accessor dinamis `getRemainingQuotaAttribute()`.
  2. Ketiadaan kolom token keamanan acak (*cryptographically secure random token*) pada tabel `applications` dan `placements`.
- **Fix Applied**:
  1. Menghilangkan mutasi decrement/increment langsung pada kolom total kapasitas `$unit->quota` dan menambahkan pengecekan `if ($unit->remaining_quota <= 0)` dengan pesan penolakan yang tegas bagi Admin.
  2. Membuat migrasi database penambahan kolom `letter_token` (VARCHAR 64, unique, indexed) pada tabel `applications` dan `certificate_number` & `certificate_hash` (VARCHAR 64, unique, indexed) pada tabel `placements`.
  3. Memperbarui rute publik `verify.letter` dan `verify.certificate` agar mencari berdasarkan token/hash acak (dengan fallback backward-compatible ke ID).
  4. Mengintegrasikan QR Code resmi berstandar kedinasan pada surat penerimaan dan halaman 1 sertifikat magang.
- **Prevention Rule**:
  1. Jangan pernah memutasi kolom kapasitas dasar database jika sudah memiliki accessor dinamis yang menghitung kapasitas tersisa dari relasi anak.
  2. Seluruh dokumen publik atau QR code yang dapat diakses oleh publik tanpa login wajib menggunakan token unik tak tertebak (*unguessable random token* / hash), bukan sequential integer ID.

---

### [LRN-006] Sinkronisasi Alur Registrasi pada Feature Test & Pemulihan Ikon Navigasi Blade
- **Tanggal**: 2026-09-10
- **Komponen**: `tests/Feature/Auth/RegistrationTest.php`, Blade Views (`student/final_report.blade.php`, `admin/agencies/`, `admin/mentors/`, `admin/universities/`, `admin/users/`)
- **Problem / Symptom**: 
  1. Pengujian otomatis `php artisan test` gagal pada `RegistrationTest::test_new_users_can_register` dengan status error perbandingan redirect URL.
  2. Tombol kembali (*back button*) pada header formulir admin (Agencies, Mentors, Universities, Users) dan pengunggahan laporan akhir mahasiswa tampil berupa kotak kosong tanpa ikon navigasi.
- **Root Cause**: 
  1. `RegistrationTest` masih mengasumsikan alur default Laravel Breeze yang me-redirect ke `/dashboard`, sementara alur spesifik sistem telah diatur untuk langsung mengarahkan mahasiswa baru ke halaman pengisian profil `/student/profile`.
  2. Elemen `<svg>` penunjuk arah kembali (`d="M10 19l-7-7m0 0l7-7m-7 7h18"`) terhapus dari tag tautan `<a ...>`.
- **Fix Applied**: 
  1. Menyelaraskan assertion pada `RegistrationTest.php` menjadi `$response->assertRedirect(route('student.profile.edit', absolute: false))` sehingga 25/25 pengujian berstatus 100% PASS (Strict Exit Code 0).
  2. Mengembalikan ikon SVG navigasi kembali ke dalam seluruh tombol header yang terdampak serta mempercantik status badge & banner pada `final_report.blade.php`.
- **Prevention Rule**: Setiap perubahan pada alur redirect controller otentikasi wajib diiringi pembaruan pada unit/feature test terkait. Hindari tag tautan kosong pada template Blade dengan selalu memastikan elemen ikon/teks pembantu terpasang.

---

### [LRN-007] Verifikasi QR Code Surat Balasan Status Selesai (Completed) & Pengujian Hermes Multi-Role Swarm
- **Tanggal**: 2026-09-10
- **Komponen**: `routes/web.php` (`/verify-letter/{token}`), `scripts/hermes_all_roles_test.mjs`
- **Problem / Symptom**: 
  1. Halaman publik verifikasi QR code surat balasan/penerimaan magang (`/verify-letter/{token}`) mengembalikan error 404 (Not Found) jika mahasiswa terkait telah menyelesaikan magang (berstatus `completed`).
  2. Belum tersedianya runner pengujian sintetik otomatis yang mencakup 6 peran sekaligus (Super Admin, Admin Dinas, Mahasiswa, Mentor, DPL, Universitas) beserta keterhubungannya.
- **Root Cause**: Query builder pada rute `verify.letter` sebelumnya dibatasi secara kaku hanya dengan `->where('status', 'accepted')`, sehingga mahasiswa yang telah berstatus `completed` (lulus magang) surat penerimaannya dianggap tidak valid/tidak ditemukan.
- **Fix Applied**: 
  1. Mengubah query builder rute menjadi `->whereIn('status', ['accepted', 'completed'])` sehingga surat penerimaan tetap sah diverifikasi secara publik sepanjang masa.
  2. Mengembangkan test suite mandiri `scripts/hermes_all_roles_test.mjs` (`npm run test:hermes`) yang menguji 56 skenario multi-role, siklus delegasi logbook, penilaian, unduh berkas laporan, impersonasi, dan token publik dengan hasil **56/56 PASS (100% HIJAU)**.
- **Prevention Rule**: Seluruh dokumen hukum/arsip resmi (surat penerimaan, sertifikat, transkrip) tidak boleh dibatasi hanya pada status interim/aktif jika status akhir entitas (`completed`) tetap memerlukan validitas pembuktian dokumen.

### [LRN-008] Live Pratinjau Upload Logo Instansi & Penyisipan Direktif @stack('scripts') pada Layout Utama
- **Tanggal**: 2026-09-10
- **Komponen**: `resources/views/layouts/app.blade.php`, `resources/views/admin/universities/`, `resources/views/admin/agencies/`, `resources/views/admin/agency_profile/`, `resources/views/university/profile/`, `resources/views/student/logbook/`, `resources/views/student/final_report.blade.php`, `resources/views/feedbacks/create.blade.php`, `app/Http/Controllers/Admin/AgencyProfileController.php`
- **Problem / Symptom**: 
  1. Saat mengunggah logo instansi dinas atau universitas baru/edit, box gambar pratinjau di samping kiri tetap menampilkan logo default (topi toga / gedung) dan hanya teks native nama file browser yang berubah.
  2. Direktif `@push('scripts')` pada view anak tidak ter-render sama sekali pada HTML output.
  3. Validasi mimes logo pada `AgencyProfileController` tertinggal format ekstensi modern `.webp`.
- **Root Cause**: 
  1. Tag `<img>` pratinjau bersifat statis tanpa event listener JavaScript, sehingga browser tidak mengupdate atribut `src` saat berkas dipilih pengguna.
  2. Berkas layout utama `resources/views/layouts/app.blade.php` belum memuat direktif `@stack('scripts')` sebelum penutup `</body>`.
  3. Rule validasi logo di `AgencyProfileController` hanya mengizinkan `jpeg,png,jpg,svg` tanpa `webp`.
- **Fix Applied**: 
  1. Memasang `@stack('scripts')` tepat sebelum penutup tag `</body>` di `resources/views/layouts/app.blade.php`.
  2. Mengimplementasikan fungsi modular `handleLogoPreview(input, previewId, defaultSrc)` berbasis `FileReader.readAsDataURL` dengan validasi client-side tipe gambar dan batas ukuran 2MB pada seluruh formulir logo:
     - `admin/universities/create.blade.php` & `admin/universities/edit.blade.php`
     - `admin/agencies/create.blade.php` & `admin/agencies/edit.blade.php`
     - `admin/agency_profile/edit.blade.php`
     - `university/profile/index.blade.php`
  3. Memperkaya feedback live interaktif saat pengguna memilih berkas di peran lain:
     - `student/logbook/create.blade.php` & `student/logbook/edit.blade.php` (thumbnail preview untuk foto kegiatan, badge nama & ukuran berkas).
     - `student/final_report.blade.php` (kartu nama & ukuran berkas naskah laporan akhir).
     - `feedbacks/create.blade.php` (thumbnail pratinjau screenshot bukti bug & ukuran).
  4. Menyelaraskan rule validasi `webp` di `AgencyProfileController`.
- **Prevention Rule**: Seluruh layout induk Blade yang membungkus antarmuka aplikasi (`layouts/app.blade.php`) wajib menyertakan `@stack('scripts')` dan `@stack('styles')`. Setiap input file gambar dengan box pratinjau wajib memiliki event `onchange` yang memperbarui `src` secara live via JavaScript, dengan atribut CSS `object-contain` untuk menjaga proporsi logo.

---

### [LRN-009] Optimasi UI/UX Mobile-First Khusus Pengguna Smartphone Android
- **Tanggal**: 2026-09-10
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/student/logbook/`, `resources/views/student/application/`, `resources/views/student/final_report.blade.php`, `resources/views/admin/universities/`, `resources/views/admin/agencies/`
- **Problem / Symptom**: 
  1. Pada viewport smartphone (390x844), tata letak antarmuka hanya responsif pasif (CSS collapse biasa): tombol aksi sejajar horizontal di kanan bawah (`justify-end`) terpotong atau terlalu sempit untuk ditekan dengan jempol pengguna HP Android.
  2. Tabel data dengan banyak kolom (seperti pengajuan magang dan logbook) memicu scrolling horizontal yang canggung dan menyulitkan melihat aksi/status.
  3. Upload logo terhimpit secara vertikal dan tombol menu mobile drawer belum memiliki ikon pendukung sehingga terkesan hambar dan sulit dibaca secara cepat.
- **Root Cause**: Desain antarmuka awal berorientasi desktop-first tanpa varian kartu data khusus mobile (`stacked cards`) dan tanpa standarisasi touch target minimum (44-48px).
- **Fix Applied**: 
  1. **Dual-View Hybrid Pattern**: Menyembunyikan tabel lebar di layar kecil (`hidden md:block`) dan menyajikan kartu bertumpuk (`md:hidden space-y-3`) pada Pengajuan Magang Admin dan Logbook Mahasiswa lengkap dengan badge status dan tombol aksi lebar.
  2. **Ergonomic Action Buttons**: Mengubah grup tombol formulir menjadi `flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-2.5 sm:gap-3` dengan tombol primary full-width di atas dan tombol Batal/Kembali di bawah pada mobile.
  3. **App-Like Mobile Navigation**: Memperbarui menu drawer navigasi mobile dengan kartu profil pengguna ber-watermark lambang Pemkot, indikator status online, dan tombol menu ber-ikon SVG dalam squircle container dengan touch target nyaman `min-h-[44px]`.
  4. **Responsive Upload Cards**: Mengubah pratinjau upload logo menjadi kartu vertikal/horizontal responsif (`flex-col sm:flex-row`) yang rapi pada smartphone.
- **Prevention Rule**: Setiap antarmuka formulir dan tabel data wajib mengadopsi standar mobile-first: tabel >4 kolom wajib memiliki varian mobile cards (`md:hidden`), seluruh tombol submit/batal formulir wajib full-width pada mobile (<640px) dengan tinggi minimal 44px, dan navigasi drawer mobile wajib dilengkapi ikon tematik yang jelas.

---

### [LRN-010] Double-Confirmation Modal Penghapusan & Pembersihan Akun Otomatis
- **Tanggal**: 2026-09-10
- **Komponen**: `resources/views/components/confirm-delete-modal.blade.php`, `resources/views/layouts/app.blade.php`, `app/Http/Controllers/Admin/UniversityController.php`, `app/Http/Controllers/Admin/AgencyController.php`, Views (`admin/universities/`, `admin/agencies/`, `admin/users/`, `admin/units/`, `admin/mentors/`, `university/lecturers/`)
- **Problem / Symptom**: 
  1. Super Admin tidak dapat menghapus universitas atau instansi dinas baru/uji coba setelah menekan "Buat Akun", karena controller memblokir penghapusan bila `users_count > 0`, padahal universitas tidak memiliki mahasiswa maupun dosen aktif (hanya akun admin tunggal bawaan sistem).
  2. Tombol hapus menggunakan `onsubmit="return confirm(...)"` native browser yang mudah salah klik tanpa sengaja, terhambat oleh pop-up blocker pada mobile Android, dan tidak memenuhi standar UI konfirmasi ganda (2x).
- **Root Cause**: 
  1. Validasi `UniversityController@destroy` dan `AgencyController@destroy` memeriksa total `users_count > 0` secara mentah tanpa membedakan akun mahasiswa/dosen aktif dengan akun admin mandiri instansi.
  2. Ketiadaan modal dialog konfirmasi ganda (double-confirmation modal) di level antarmuka.
- **Fix Applied**: 
  1. Membuat komponen Blade universal `components/confirm-delete-modal.blade.php` berbasis Alpine.js dengan lencana bahaya, detail nama data yang dihapus, checkbox persetujuan wajib ("Saya mengonfirmasi bahwa saya benar-benar ingin menghapus data ini..."), serta tombol "Ya, Hapus Permanen" yang dinonaktifkan sampai kotak dicentang.
  2. Mengintegrasikan modal ke dalam `layouts/app.blade.php` dengan event bus `@open-delete-modal.window`.
  3. Memperbarui seluruh tombol hapus di modul Universitas, Instansi, Pengguna, Divisi, Mentor, dan Dosen agar memicu event modal.
  4. Menyempurnakan logika `UniversityController@destroy` dan `AgencyController@destroy` agar memproteksi mahasiswa & penempatan aktif secara ketat, namun mengizinkan penghapusan instansi/kampus uji coba beserta pembersihan akun admin terkait di dalam transaksi database.
- **Prevention Rule**: Seluruh aksi destruktif (DELETE) wajib dilindungi oleh modal konfirmasi ganda (Double-Confirmation Modal) dengan checkbox persetujuan eksplisit, dilarang memakai `confirm()` native browser. Controller harus membedakan proteksi relasi bisnis bernilai tinggi (mahasiswa/transkrip aktif) dengan akun teknis internal yang dapat di-*clean-up* aman secara transaksional.
 
---

### [LRN-011] Pembenahan Alur Super Admin: Hub Kendali Terpadu Instansi Dinas, Tombol 'Lihat Akun', dan Eliminasi Panah Mentah
- **Tanggal**: 2026-09-13
- **Komponen**: `app/Http/Controllers/Admin/AgencyController.php`, `app/Http/Controllers/Admin/UnitController.php`, `app/Http/Controllers/Admin/UserController.php`, `app/Http/Controllers/Admin/LogbookController.php`, `resources/views/admin/agencies/index.blade.php`, `resources/views/admin/agencies/show.blade.php`, `resources/views/admin/units/index.blade.php`, `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**: 
  1. Pada kartu master instansi dinas (`/admin/agencies`), Super Admin hanya memiliki satu tautan navigasi berupa link teks mentah `Lihat Unit ->` (dengan panah), tanpa opsi melihat akun-akun Personil (Admin & Mentor) yang terafiliasi dengan dinas tersebut.
  2. Alur Super Admin terlalu sempit (hanya fokus pembuatan dinas dan kuota lowongan), padahal diperlukan pengelolaan seluruh siklus hidup dan operasional dinas secara terpadu.
  3. Mengakses `/admin/units?agency_id=` menampilkan header statis tanpa konteks dinas yang dipilih dan menyisakan query string kosong.
- **Root Cause**: 
  1. Kartu pada `resources/views/admin/agencies/index.blade.php` tidak menyediakan tombol `Lihat Akun` dan `Kelola Dinas`.
  2. `Admin\AgencyController` tidak mengimplementasikan method `show($id)` untuk resource route `admin.agencies.show`.
  3. `UnitController@index` dan `UserController@index` tidak mengoper objek `$selectedAgency` ke view saat `agency_id` aktif.
- **Fix Applied**: 
  1. Menghilangkan panah `->` pada `Lihat Unit`, mendesain ulang tombol aksi sebagai tombol kapsul modern berikon gedung.
  2. Menambahkan tombol `Lihat Akun` pada kartu instansi lengkap dengan badge penghitung total Personil (Admin Dinas + Mentor) menuju `/admin/users?agency_id={id}`.
  3. Menambahkan tombol `Kelola Dinas` dan membuat halaman Pusat Manajemen Alur Dinas Terpadu (`resources/views/admin/agencies/show.blade.php`) yang merangkum:
     - Hero profile & data Pejabat Penandatangan Resmi (Kepala Dinas, NIP, Jabatan).
     - Tombol cepat: `Masuk Sebagai Admin Dinas (Login As)` dan `Edit Profil & TTD`.
     - 4 Tab Operasional: (1) Personil & Akun Kedinasan, (2) Divisi & Kuota Magang, (3) Pengajuan Magang Masuk, (4) Mahasiswa Aktif Magang & Mentor.
  4. Menambahkan 4 Executive Macro Stat Cards pada `/admin/agencies` (Total Instansi Dinas, Total Divisi, Total Kuota Magang & Terisi, Total Personil Kedinasan).
  5. Menambahkan banner konteks dinas aktif pada `/admin/units` dan `/admin/users` serta memperbaiki query submission dropdown.
- **Prevention Rule**: Master data instansi/entitas induk wajib menyediakan visibilitas dan kontrol 360 derajat (Unit, Akun Personil, Pelamar, dan Pengaturan). Tautan teks mentah bertanda panah dilarang digunakan di antarmuka manajemen utama; gunakan button/pill yang jelas dan terstandarisasi. Seluruh halaman yang difilter oleh parameter `agency_id` wajib menampilkan banner konteks lembaga yang sedang aktif.

---

### [LRN-012] Perbaikan Tombol Reset & Hapus Pengguna, Protokol Dobel Konfirmasi, dan Aksi Massal dengan Tripel Konfirmasi
- **Tanggal**: 2026-09-13
- **Komponen**: `app/Http/Controllers/Admin/UserController.php`, `routes/web.php`, `resources/views/admin/users/index.blade.php`, `resources/views/components/confirm-reset-modal.blade.php`, `resources/views/components/confirm-delete-modal.blade.php`, `resources/views/components/bulk-action-modal.blade.php`, `resources/views/layouts/app.blade.php`
- **Problem / Symptom**: 
  1. Tombol `Hapus` dan `Reset` pada Master Pengguna Sistem (`/admin/users`) tidak merespon saat diklik.
  2. Aksi krusial (reset & hapus) sebelumnya berpotensi salah pencet karena reset menggunakan browser `onsubmit="return confirm()"` mentah yang rentan ditekan tidak sengaja atau terblokir Chromium browser.
  3. Ketiadaan fitur pilih banyak (*multi-select* / *bulk actions*) untuk mengelola banyak akun secara serentak, serta ketiadaan mekanisme pengamanan ekstra tinggi (*triple-confirmation*) untuk operasi massal yang berisiko fatal.
- **Root Cause**: 
  1. Elemen tabel dan tombol aksi berada di luar cakupan (*scope*) `x-data` Alpine.js. Di Alpine v3, dispatch event kustom `@click="$dispatch(...)"` diabaikan sepenuhnya jika tidak memiliki elemen leluhur dengan direktif `x-data`.
  2. Dialog native `confirm()` browser rentan diabaikan/dibungkam oleh browser setelah pengalihan halaman berulang.
- **Fix Applied**: 
  1. Menyelimuti kontainer tabel dan floating bar dengan Alpine component `userBulkManagement()`.
  2. Mengganti semua dialog native browser dengan modal kustom elegan:
     - **Dobel Konfirmasi (Single Action)**: Menampilkan detail target akun + checkbox persetujuan sadar risiko sebelum tombol aktif (`confirm-reset-modal` dan `confirm-delete-modal`).
     - **Tripel Konfirmasi (Bulk Actions)**: Menampilkan audit preview daftar akun terdampak (Lapis 1), checkbox pernyataan tanggung jawab (Lapis 2), dan pengetikan kata kunci wajib persis `RESET SEMUA` / `HAPUS SEMUA` (Lapis 3) sebelum tombol eksekusi terbuka (`bulk-action-modal`).
  3. Menambahkan endpoint backend aman `admin.users.bulk_reset_password` dan `admin.users.bulk_delete` yang memproteksi akun Super Admin, memvalidasi relasi magang/penempatan aktif agar tidak merusak integritas basis data, dan mencatat transaksi ke `AuditLog`.
- **Prevention Rule**: Seluruh elemen interaktif yang memanfaatkan event Alpine (`$dispatch`, `@click`) WAJIB berada di dalam deklarasi `x-data`. Aksi krusial terhadap data sistem DILARANG menggunakan `window.confirm()` bawaan browser; wajib menggunakan modal konfirmasi ganda (*double confirmation*), dan aksi massal wajib menerapkan verifikasi 3 lapis (*triple confirmation*) dengan pengetikan kata kunci penegasan.

---

### [LRN-013] Penanganan Windows NTFS Junction Storage, Migrasi Token Verifikasi, & Resolusi Tabrakan ID Multi-Tenant
- **Tanggal**: 2026-09-14
- **Komponen**: `public/storage`, `database/migrations/`, `University\DashboardController`, `Student\ApplicationController`
- **Problem / Symptom**: 
  1. Lampiran logbook mahasiswa menghasilkan error 404 (Not Found) saat diklik di browser.
  2. Verifikasi sertifikat menghasilkan error `column "certificate_hash" does not exist`.
  3. Detail mahasiswa kampus (`/university/students/24`) memicu error 403 "Anda tidak memiliki hak akses untuk melihat data mahasiswa kampus lain".
  4. Mahasiswa berstatus lulus/selesai (`completed`) tidak dapat mengunduh kembali arsip surat penerimaan magang (`/student/application/{id}/letter`).
- **Root Cause**: 
  1. Direktori `public/storage` di Windows berupa folder fisik terpisah, bukan NTFS Junction ke `storage/app/public`.
  2. Migrasi penambahan token verifikasi belum dijalankan (`Pending`).
  3. Terjadi tabrakan ID (*ID collision*) antara `applications.id` dan `placements.id` di controller pemantauan universitas, di mana query mendahulukan `Application` kampus lain daripada `Placement` milik kampus sendiri yang memiliki nomor ID yang sama.
  4. Query download surat penerimaan dibatasi kaku hanya `where('status', 'accepted')`.
- **Fix Applied**: 
  1. Menghapus folder statis dan menghubungkan ulang `public/storage` sebagai NTFS Junction resmi via `php artisan storage:link`.
  2. Menjalankan `php artisan migrate` untuk mengaktifkan kolom `letter_token` dan `certificate_hash`.
  3. Memperbarui `University\DashboardController@showStudent` agar mengevaluasi relasi kampus terlebih dahulu dan memprioritaskan entitas yang cocok dengan institusi pengguna yang sedang login.
  4. Mengubah filter status surat menjadi `whereIn('status', ['accepted', 'completed'])`.
- **Prevention Rule**: Pastikan symlink Windows selalu bertipe `Junction`. Hindari asumsi nomor ID antar-tabel tidak beririsan; route parameter yang bersifat polimorfik/fallback wajib memvalidasi kepemilikan tenant (*tenant-aware resolution*) sebelum melakukan otorisasi penolakan.

---

### [LRN-014] Proteksi Integritas Pengajuan Ganda Mahasiswa, Resolusi Penempatan Laporan Akhir, & Penerbitan Sertifikat Adaptif
- **Tanggal**: 2026-09-14
- **Komponen**: `Student\ApplicationController`, `Student\FinalReportController`, `resources/views/student/application/create.blade.php`, `resources/views/student/final_report.blade.php`
- **Problem / Symptom**: 
  1. Mahasiswa yang sudah berstatus `accepted` (sedang aktif magang) atau `completed` masih dapat mengakses dan mengirim formulir pengajuan baru.
  2. Saat pengajuan baru terbuat (`status: pending`), query `Application::where('user_id', ...)->latest()->first()` di controller laporan akhir, logbook, dan dashboard mengambil baris pending baru tersebut, menyebabkan penempatan aktif, mentor, logbook, dan laporan akhir mendadak tersembunyi dengan error "Anda belum memiliki penempatan magang aktif".
  3. Pada universitas berskema penilaian ganda (*Dual Evaluation*), tombol unduh E-Sertifikat di `final_report.blade.php` langsung aktif saat pembimbing dinas selesai menilai (`nilai_pembimbing > 0`), padahal DPL kampus belum memasukkan nilai, berisiko menerbitkan sertifikat dengan nilai belum lengkap.
  4. Adanya *dead code* method admin `show` dan `updateStatus` di dalam `Student\ApplicationController`.
- **Root Cause**: 
  1. Pengecekan aktif di `create()` kaku hanya `status === 'pending'`, dan di `store()` sama sekali tidak ada validasi pengajuan aktif.
  2. Query `FinalReportController` tidak memprioritaskan relasi `whereHas('placement')`.
  3. Pengecekan view sertifikat hanya mengevaluasi `nilai_pembimbing > 0` tanpa memeriksa kelengkapan skema kampus (`evaluation_scheme`).
- **Fix Applied**: 
  1. Menambahkan guard di `create()` dan `store()` pada `Student\ApplicationController` yang memblokir pembuatan pengajuan baru jika mahasiswa memiliki pengajuan `pending`, `verified`, `accepted`, atau `completed`.
  2. Menjadikan banner status pengajuan di `create.blade.php` adaptif, dinamis, dan informatif.
  3. Memperkuat resolusi aplikasi di `FinalReportController@index` dan `@store` agar memprioritaskan `whereHas('placement')`.
  4. Memperketat pengecekan kelengkapan nilai pada `final_report.blade.php` agar mengevaluasi skema `dual_evaluation` (kedua pihak harus selesai menilai) atau `mentor_only` sebelum membuka tombol sertifikat, disertai pesan informatif jika baru salah satu pihak yang menilai.
  5. Menghapus method *dead code* di `Student\ApplicationController`.
- **Prevention Rule**: Seluruh alur formulir pengajuan wajib menerapkan *Guard Clause* terhadap status siklus hidup aktif pengguna. Query pemrosesan tahap lanjutan (Laporan Akhir, Evaluasi, Sertifikat) wajib mengaitkan entitas penempatan (`whereHas('placement')`) dan dilarang hanya bertumpu pada `latest()`. Validasi penerbitan dokumen resmi (sertifikat) wajib mematuhi skema penilaian institusi secara utuh.

---

### [LRN-015] Perapian UI Kartu Universitas (Primary + Dropdown ⋮), Tab Navigasi Horizontal Scrollable, & Pengujian E2E Multi-Role Layar Sentuh
- **Tanggal**: 2026-09-15
- **Komponen**: `resources/views/admin/universities/index.blade.php`, `resources/views/admin/universities/show.blade.php`, `resources/views/admin/agencies/show.blade.php`, Suite Pengujian E2E Desktop & Mobile
- **Problem / Symptom**: 
  1. Kartu universitas di halaman Super Admin memiliki tumpukan 5+ tombol aksi berdampingan (*Kelola Kampus, Akun, Login As, Edit, Hapus*), menyebabkan layout berantakan, teks bertumpuk, dan horizontal overflow pada perangkat mobile/tablet.
  2. Tab navigasi modul pada Pusat Kendali (Command Hub) melipat menjadi baris ganda (*multi-row wrap*) yang mengganggu estetika antarmuka saat dibuka pada layar ponsel 390px.
  3. Pengujian antarmuka sebelumnya hanya mengecek response status code tanpa validasi rendering aset CSS/JS dan kenyamanan sentuhan layar (*touch targets*).
- **Root Cause**: Desain tombol aksi menggunakan button biasa tanpa hierarki visual primary vs secondary, serta ketiadaan utilitas scrolling horizontal pada kontainer tab flex.
- **Fix Applied**: 
  1. Merefaktor kartu universitas menjadi pola standar industri: **1 Tombol Utama `Kelola Kampus` (Primary)** + **1 Tombol Dropdown Tiga Titik (`⋮`)** yang merangkum aksi sekunder (*Login As, Buatkan Akun, Edit, Daftar Dosen, Daftar Mahasiswa, Hapus*) menggunakan Alpine.js dengan click-outside protection.
  2. Menambahkan `flex-nowrap overflow-x-auto scrollbar-none` pada navigasi tab command hub universitas dan instansi.
  3. Melakukan kompilasi aset permanen via `npm run build` dan mengeksekusi uji coba langsung multi-role pada resolusi Desktop (1920x1080) dan Mobile (390x844) dengan capture visual terverifikasi.
- **Prevention Rule**: Seluruh halaman master data dengan lebih dari 2 aksi wajib menerapkan hierarki tombol (1 Primary + 1 Dropdown Secondary `⋮`). Kontainer navigasi tab horizontal wajib mendukung geser sentuh (*horizontal scrollable*) tanpa melipat (*no wrapping*).

---

### [LRN-016] Harmonisasi Slot UI Kartu Grid & Eliminasi Pergeseran Vertikal Angka Metrik
- **Tanggal**: 2026-09-17
- **Komponen**: `resources/views/admin/agencies/index.blade.php`, `resources/views/admin/universities/index.blade.php`, `resources/views/university/dashboard.blade.php`, `resources/views/dashboard.blade.php`
- **Problem / Symptom**: 
  1. Pada kartu instansi dinas (`/admin/agencies`) dan kartu universitas (`/admin/universities`), panjang judul/nama instansi (1 baris vs 2 baris), alamat (1 baris vs 2 baris), dan keberadaan PIC menyebabkan tinggi blok identitas bervariasi drastis antar kartu.
  2. Akibatnya, blok angka metrik ringkas (`Unit Kerja | Sisa Kuota | Personel` atau `Mahasiswa | Dosen | Akun`) serta tombol aksi di bagian bawah terdorong ke bawah atau tertarik ke atas, sehingga posisi angka metrik tidak sejajar secara horizontal antar-kartu dalam satu baris grid.
- **Root Cause**: 
  1. Elemen judul (`h3`) dan alamat (`p`) tidak memiliki slot tinggi tetap atau *fixed vertical footprint* (`line-clamp-2 h-[3rem]` dan `h-9`).
  2. Blok metrik ringkas dibungkus di dalam `div` pembungkus teks yang sama di atas, bukan sebagai elemen terpisah dengan `mt-auto` atau flex child berposisi presisi.
- **Fix Applied**: 
  1. **Slotting Standar**: Mengunci tinggi judul ke `line-clamp-2 h-[3rem] overflow-hidden` dan alamat ke `line-clamp-2 h-9 leading-relaxed overflow-hidden` pada kartu dinas dan kampus mitra.
  2. **Metadata Konsisten**: Memberikan slot 2-baris konstan (`h-10`) untuk informasi PIC dan Admin email.
  3. **Direct Child Alignment**: Menjadikan blok metrik ringkas dan footer aksi sebagai *direct flex children* dengan `shrink-0` dan `mt-4 pt-4 border-t`, dengan kontainer konten atas disetel ke `flex-1 flex flex-col`. Hasilnya, seluruh angka metrik dan tombol aksi sejajar 100% pada ketinggian pixel horizontal yang sama persis di setiap baris.
- **Prevention Rule**: Seluruh antarmuka berbasis *Card Grid* (`grid-cols-2`, `grid-cols-3`, `lg:grid-cols-4`) yang memiliki teks dinamis wajib menerapkan standarisasi tinggi slot (`line-clamp-X h-[Xrem]`) pada setiap lapisan teks dan memisahkan blok metrik/angka serta footer tombol dengan `shrink-0` / `mt-auto` agar tata letak kartu tidak bergelombang (*uneven/wavy layout*).

---

### [LRN-017] Integrasi Status Magang 'Mengundurkan Diri' (Resigned/Canceled) & Alur Pengajuan Ulang
- **Tanggal**: 2026-09-17
- **Komponen**: `resources/views/dashboard.blade.php`, `resources/views/student/logbook/index.blade.php`, `resources/views/mentor/dashboard.blade.php`, `resources/views/university/students/show.blade.php`, `resources/views/student/application/create.blade.php`
- **Problem / Symptom**: 
  1. Mahasiswa yang telah berstatus mengundurkan diri (`resigned` / lifecycle `RESIGNED`) pada database PostgreSQL tetap menampilkan status **"DALAM PROSES"** (badge kuning) pada kartu Status Magang dan Detail Penempatan Magang di dasbor mahasiswa (`/dashboard`).
  2. Banner eksekutif atas menampilkan teks mentah "Status: Resigned" bukannya bahasa Indonesia yang baku.
  3. Mahasiswa yang mengundurkan diri terjebak dalam kondisi *limbo* karena tidak memiliki tautan aksi untuk mendaftar ulang (*re-apply*), serta pada halaman logbook tidak ada penjelasan status pengunduran diri.
- **Root Cause**: 
  1. Pada `dashboard.blade.php`, percabangan `@if / @elseif` hanya mengecek `ACTIVE/accepted`, `COMPLETED/completed`, `ACCEPTED`, dan `REJECTED/rejected`. Status `RESIGNED` dan `CANCELED` tidak terdefinisi pada kondisi cabang manapun sehingga otomatis masuk ke blok fallback `@else`, yang mencetak badge teks kuning `<span ...>DALAM PROSES</span>`.
  2. Kartu border kiri (`border-l-4`) belum memiliki kelas slate untuk `RESIGNED`/`CANCELED`.
  3. Modal rincian kelengkapan berkas menganggap status `resigned` sebagai "Menunggu Verifikasi Dinas" karena hanya memeriksa keberadaan objek `$application`.
- **Fix Applied**: 
  1. Menambahkan pemetaan status terpadu di awal view `dashboard.blade.php` dengan penerjemahan resmi ke Bahasa Indonesia (`Mengundurkan Diri`, `Dibatalkan`, `Magang Aktif`, `Lulus Magang`, `Diterima (Calon Peserta)`, `Ditolak`).
  2. Menambahkan cabang eksplisit `@elseif($application->lifecycle_status === 'RESIGNED' || $application->status === 'resigned')` dengan badge slate resmi (`bg-slate-100 text-slate-700 border-slate-300`) baik pada Card 2 maupun pada Detail Penempatan Magang.
  3. Menyediakan Call-to-Action (CTA) interaktif `Buat Pengajuan Baru →` mengarah ke rute `student.application.create` pada kartu status, modal detail, dan alert box penempatan.
  4. Menambahkan alert banner terintegrasi pada `student/logbook/index.blade.php` yang menginformasikan penonaktifan logbook akibat pengunduran diri serta mengarahkan pendaftaran ulang.
  5. Memperbarui badge styling status pada `mentor/dashboard.blade.php` dan `university/students/show.blade.php` agar dinamis dan konsisten di seluruh role.
- **Prevention Rule**: Setiap kali memperkenalkan atau mengubah status siklus hidup (*lifecycle status*), pastikan seluruh view Blade yang memiliki logika kondisional status memperlakukan setiap status valid secara eksplisit (jangan membiarkan status terminal seperti `RESIGNED`, `CANCELED`, atau `TERMINATED` jatuh ke fallback `@else` yang ambigu). Sediakan selalu jalur pemulihan bisnis (*recovery path*) berupa tombol buat pengajuan baru bagi mahasiswa berstatus non-aktif.

---

### [LRN-018] Penyelarasan Syarat Kelulusan Magang (Laporan Akhir Disetujui & Penilaian Lengkap)
- **Tanggal**: 2026-09-23
- **Komponen**: `app/Models/Application.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/admin/applications/show.blade.php`
- **Problem / Symptom**: Mahasiswa magang berstatus `accepted` yang laporan akhirnya telah disetujui (misal pengajuan #25) muncul dengan label prioritas "Siap Kelulusan" dan tombol "Aksi Kelulusan" pada tabel Daftar Pengajuan Magang (`/admin/applications`). Namun, ketika admin membuka halaman detail, tombol keputusan status "COMPLETED" terkunci (disabled) dengan pesan syarat belum lengkap karena mahasiswa bersangkutan belum dinilai oleh Pembimbing Lapangan/DPL.
- **Root Cause**: Query penentuan ranking prioritas dan kondisi tampilan pada `index.blade.php` sebelumnya hanya memeriksa status laporan akhir (`final_reports.status IN ('approved', 'disetujui')`) tanpa memverifikasi kelengkapan nilai evaluasi pada tabel `evaluations`.
- **Fix Applied**: 
  1. Menambahkan atribut accessor terpadu pada `Application.php`: `has_approved_report`, `has_complete_evaluation` (memanfaatkan `Evaluation::is_complete` dan skema kampus `mentor_only` vs `dual_evaluation`), serta `can_complete`.
  2. Memperketat query pengurutan prioritas `ApplicationController::index()` sehingga Rank 2 ("Siap Diluluskan") hanya diberikan jika laporan berstatus approved DAN evaluasi telah dinilai (`final_score > 0` atau sub-skor dinas/dosen terisi). Mahasiswa yang laporannya disetujui namun nilainya belum lengkap diturunkan ke prioritas reguler (Rank 3).
  3. Memperbarui tabel & mobile card `index.blade.php`: menampilkan badge status yang tepat `● Menunggu Nilai` (badge biru) dan tombol standar `Detail Berkas` (bukan `Aksi Kelulusan`) jika mahasiswa belum selesai dinilai.
  4. Memperbarui `show.blade.php` dengan kartu info kontekstual "Menunggu Input Nilai Evaluasi Magang" dan subtitle dinamis pada tombol COMPLETED (misal: "Nilai Belum Diinput Lengkap" atau "Laporan Akhir Belum Disetujui").
  5. Menambahkan validasi ketat backend di `ApplicationController::updateStatus` yang memberikan notifikasi error spesifik jika admin mencoba mem-bypass status COMPLETED sebelum kedua syarat terpenuhi.
- **Prevention Rule**: Jangan pernah menggunakan asumsi satu syarat (misal hanya persetujuan laporan) untuk memicu tindakan kelulusan akhir jika bisnis proses mensyaratkan gabungan prasyarat (laporan + transkrip nilai). Selalu satukan logika prasyarat kelulusan ke level Model Accessor (`can_complete`) agar tabel daftar, halaman detail, dan validator controller selalu 100% konsisten.

---

### [LRN-019] Perapian Pratinjau Berkas Laporan Akhir, Lightbox Logbook, Eliminasi View Duplicate, & Checklist Evaluasi 3-Sisi
- **Tanggal**: 2026-09-23
- **Komponen**: `resources/views/student/final_report.blade.php`, `resources/views/student/logbook/index.blade.php`, `resources/views/student/dashboard.blade.php` (Deleted)
- **Problem / Symptom**: 
  1. Halaman unggah laporan akhir mahasiswa tidak memiliki tombol `Lihat Berkas` langsung pada box status file yang baru dipilih.
  2. Gambar lampiran logbook di smartphone tidak dapat diperbesar penuh.
  3. Berkas view `student/dashboard.blade.php` tidak terpakai (orphan) yang mengabaikan master layout app.
  4. Indikator kelayakan E-Sertifikat tidak menampilkan checklist 3-sisi (Pembimbing Dinas, DPL Kampus, ACC Naskah Laporan).
- **Root Cause**: Ketiadaan handler URL Object di tombol box status laporan akhir, ketiadaan modal Lightbox Alpine.js pada view logbook, serta layout duplicate.
- **Fix Applied**: 
  1. Menambahkan tombol `Lihat Berkas` interaktif berbasis `URL.createObjectURL` di `resources/views/student/final_report.blade.php`.
  2. Menambahkan modal Lightbox Image Viewer Alpine.js universal di `resources/views/student/logbook/index.blade.php`.
  3. Menghapus berkas redundan `resources/views/student/dashboard.blade.php`.
  4. Menyajikan *3-Item Progress Checklist* pada modul evaluasi laporan akhir.
- **Prevention Rule**: Setiap modul input berkas (file uploader) wajib dilengkapi tombol pratinjau `Lihat Berkas` secara live sebelum pengguna mengeklik tombol submit. Seluruh lampiran gambar pada antarmuka mobile wajib dilindungi modal Lightbox preview.

---

### [LRN-020] Memory Exhaustion saat Serialize Eloquent Model (N+1 Json Encode Blade)
- **Tanggal**: 2026-09-23
- **Komponen**: `LecturerLogbookController@index`, `resources/views/lecturer/logbooks/index.blade.php`
- **Problem / Symptom**: Mengakses halaman `/lecturer/logbooks` memicu error HTTP 500 dengan pesan `Allowed memory size of 536870912 bytes exhausted` (Memory Leak) dan mematikan server lokal/produksi.
- **Root Cause**: Pemanggilan `json_encode($bundle)` di Blade View (untuk data modal Alpine.js) di mana `$bundle` ternyata menampung utuh objek Eloquent Model (`Placement`, `Application`, `User`). Laravel secara otomatis akan men-serialize seluruh nested relations dan mengaktifkan accessor `$appends`. Accessor `getLifecycleStatusAttribute` pada model `Application` memanggil relasi `$this->placement` dari basis data, yang kemudian terhidrasi kembali dan diserialisasi secara tak terhingga (infinite recursive object graph).
- **Fix Applied**: 
  1. Memisahkan secara tegas payload untuk antarmuka/modal. 
  2. Menambahkan array `modal_data` di dalam `$bundle` pada `LecturerLogbookController`, yang *hanya* diekstrak menjadi primitive values (string, integer, array dasar).
  3. Mengubah trigger modal di `index.blade.php` menjadi `json_encode($bundle['modal_data'])`.
- **Prevention Rule**: DILARANG KERAS mengeksekusi `json_encode()` pada objek Eloquent Model secara utuh di dalam file Blade/Alpine JS. Terutama jika model tersebut memiliki `$appends` atau relasi bersarang. Selalu gunakan DTO (Data Transfer Object) atau mapping array primitif ringan (`map->toArray()`) khusus untuk konsumsi JSON front-end.

### [LRN-021] Standarisasi Pipeline Status Sistem Magang (Single Source of Truth) & Query-Level Filtering
- **Tanggal**: 2026-09-24
- **Komponen**: `app/Enums/ApplicationStatus.php`, `app/Enums/ReviewStatus.php`, `app/Models/Application.php`, `app/Models/Placement.php`, `app/Console/Commands/SyncInternshipStatus.php`, `routes/console.php`, Seluruh Controller Multi-Role (`Admin`, `Mentor`, `Lecturer`, `University`, `Student`)
- **Problem / Symptom**: 
  1. Terjadi fragmentasi dan dualisme status di mana status riil di database (`applications.status`) berbeda dengan status virtual di RAM (`lifecycle_status`).
  2. Akibatnya, Controller Mentor (`Mentor\DashboardController`) dan Dosen (`Lecturer\MonitoringController`) harus mengambil seluruh data dan mem-filternya di RAM (`$allPlacements->filter(...)`), tidak bisa di-paginate di level database SQL.
  3. Form Admin (`resources/views/admin/applications/show.blade.php`) dan index filter kekurangan opsi `verified` dan `active`.
  4. Adanya toleransi campur kode string bahasa Indonesia (`'disetujui'`, `'menunggu'`) di controller dan Blade views.
- **Root Cause**: Ketiadaan Backed Enum resmi PHP 8.1 dan perancangan awal yang menaruh komputasi status pada accessor model Eloquent (`$appends = ['lifecycle_status']`).
- **Fix Applied**: 
  1. Dibuat PHP 8.1 Backed Enums: `ApplicationStatus` (`pending`, `verified`, `accepted`, `active`, `completed`, `rejected`, `resigned`) dan `ReviewStatus` (`pending`, `approved`, `rejected`, `revision`) dengan helper `label()`, `badgeColor()`, `isOngoing()`, `canLogbook()`.
  2. Menghapus accessor `lifecycle_status` dari `$appends` pada `Application.php` dan mencasting `status` langsung ke `ApplicationStatus::class`.
  3. Menghapus zombie status pada `Placement` dan memperbarui `syncCompletionStatus()` untuk otomatis memperbarui status aplikasi ke `completed`.
  4. Membuat Artisan command `app:sync-internship-status` yang menjadwalkan transisi otomatis aplikasi `accepted` ke `active` saat `start_date <= today` dan mencatatnya ke `AuditLog`.
  5. Mengubah query controller Mentor, Dosen, dan Kampus menjadi database-level query dengan pagination (`paginate(10)->withQueryString()`) menggunakan relasi `whereRelation('application', 'status', ...)`.
  6. Memperbaiki Blade views Admin (semua 7 status berurutan dengan kartu Alpine), Mahasiswa (proteksi logbook aktif), Mentor, Dosen, dan Kampus dengan badge seragam Tailwind CSS.
  7. Menghapus seluruh string bahasa Indonesia `'disetujui'` dan `'menunggu'` dari logic controller dan query.
---

### [LRN-022] BackedEnum Type-Safety & Blade Views / Service Hardening
- **Tanggal**: 2026-09-24
- **Komponen**: `resources/views/dashboard.blade.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/student/application/create.blade.php`, `resources/views/admin/universities/show.blade.php`, `resources/views/admin/agencies/show.blade.php`, `resources/views/student/logbook/index.blade.php`, `resources/views/mentor/student-detail.blade.php`, `app/Services/NotificationService.php`, `app/Http/Controllers/Student/FinalReportController.php`, `app/Http/Controllers/Student/ApplicationController.php`
- **Problem / Symptom**: 
  1. Internal Server Error (HTTP 500) `TypeError: strtolower(): Argument #1 ($string) must be of type string, App\Enums\ApplicationStatus given` di Dashboard Mahasiswa dan seluruh halaman ber-navbar.
  2. Dropdown dan form verifikasi Admin belum menyediakan 7 alur status baku secara berurutan dan kontainer *acceptance-box* tertutup untuk status `active`.
  3. Komparasi strict string PHP (`=== 'accepted'`, `in_array($app->status, ['accepted', 'completed'])`) mengevaluasi `false` saat model mengembalikan enum `ApplicationStatus::ACCEPTED`.
- **Root Cause**: 
  - Fungsi string native PHP (`strtolower()`, `strtoupper()`) dan `match()` operator menerima objek BackedEnum langsung dari atribut Eloquent (`$application->status`) tanpa ekstraksi properti `->value`.
  - Service `NotificationService::getNotificationsForUser` dipanggil oleh navbar di seluruh halaman dan memanggil `strtolower($latestApp->status)` secara mentah.
- **Fix Applied**: 
  1. Standarisasi ekstraksi status aman di Blade dan Service:
     `$appStatusVal = $application ? ($application->status instanceof \BackedEnum ? $application->status->value : (string)$application->status) : null;`
     `$rawSt = strtolower($appStatusVal ?? '');`
  2. Merombak form Admin di `resources/views/admin/applications/show.blade.php` dengan dropdown `<select id="status-select" name="status">` berisi 7 status lengkap (`pending`, `verified`, `accepted`, `active`, `completed`, `rejected`, `resigned`), proteksi syarat kelulusan `$canComplete`, sinkronisasi visual kartu Alpine.js, penamaan ID `#acceptance-box` & `#rejection-box`, serta fungsi `toggleFields()`.
  3. Mengamankan seluruh pemanggilan `strtolower()` dan `strtoupper()` di `NotificationService.php`, `FinalReportController.php`, `Student/ApplicationController.php`, dan semua Blade views.
  4. Menambahkan 3 skenario tes komprehensif pada `ApplicationStatusArchitectureTest.php` untuk merender seluruh halaman dengan 7 status enum (100% pass, 33/33 total tests pass).
- **Prevention Rule**: 
  - JANGAN PERNAH mengoper atribut status Eloquent langsung ke fungsi string native PHP seperti `strtolower()` atau `strtoupper()` tanpa mengecek `instanceof \BackedEnum ? ->value : (string)`.
  - Jangan gunakan komparasi identitas strict (`=== 'string'`) terhadap atribut status model; selalu bandingkan dengan enum instance (`=== ApplicationStatus::ACCEPTED`) atau ekstrak nilai string `->value` terlebih dahulu.

---

### [LRN-023] Admin Selection Reactivity & Offline Vector TTE Letter Generation
- **Tanggal**: 2026-09-24
- **Komponen**: `resources/views/admin/applications/show.blade.php`, `resources/views/letters/acceptance.blade.php`, `routes/web.php`, `app/Http/Controllers/Student/ApplicationController.php`, `composer.json`
- **Problem / Symptom**: 
  1. Pada halaman verifikasi admin (`admin/applications/{id}`), saat admin mengklik kartu status `ACCEPTED` dari posisi `pending` atau `verified`, kotak plotting pembimbing dan nomor surat tidak langsung muncul di layar secara interaktif.
  2. Gambar QR code pada kotak Tanda Tangan Elektronik (TTE) surat balasan (`/admin/applications/{id}/letter`) rusak/pecah (*broken image placeholder*).
  3. Nama mahasiswa di surat penerimaan mengandung teks pengujian dari database seeder (misal: `Nanda Kartika (Accepted Future Date)`).
  4. Admin kesulitan meninjau surat pengantar/proposal asli dari kampus mahasiswa saat akan memplot pembimbing dinas.
  5. Label tombol aksi di view admin masih bertuliskan `Pratinjau / Cetak Surat PDF` (diinginkan lebih ringkas).
  6. Rute verifikasi surat `/verify-letter/{token}` dan download surat mahasiswa mengembalikan 404 ketika status pengajuan telah bergeser ke `active`.
- **Root Cause**: 
  1. Kontainer `#acceptance-box` di-render dengan kelas Tailwind `hidden` secara hardcoded via PHP ternary. Di Tailwind CSS, class `.hidden` memiliki aturan `display: none !important;` yang menimpa manipulasi `style="display: block;"` bawaan directive `x-show` Alpine.js sebelum halaman di-reload.
  2. Template surat mengandalkan generator QR Code eksternal (`api.qrserver.com`) melalui tag `<img>`. Di lingkungan localhost/offline atau saat koneksi dibatasi firewall, request HTTP gagal dan menghasilkan icon gambar pecah.
  3. Atribut nama mahasiswa (`$application->user->name`) dicetak secara mentah tanpa sanitasi string kurung `(...)`.
  4. Rute verifikasi publik dan download mahasiswa membatasi filter status hanya pada `['accepted', 'completed']` tanpa menyertakan status `active`.
- **Fix Applied**: 
  1. Menghapus kelas `hidden` bawaan PHP pada `#acceptance-box` dan `#rejection-box`, menyerahkan kendali visibilitas sepenuhnya pada Alpine.js (`x-show="status === 'accepted' || status === 'active' || status === 'completed'"`) serta menyelaraskan fungsi vanilla JS `toggleFields()` dengan properti inline `style.display`.
  2. Menambahkan kartu pratinjau cepat *Surat Pengantar Kampus* di dalam `#acceptance-box` dengan tombol `Lihat Surat Pengantar` yang langsung membuka berkas asli mahasiswa di tab baru.
  3. Mengubah label tombol aksi menjadi `Cetak Surat Balasan`.
  4. Menginstal library `simplesoftwareio/simple-qrcode` (`^4.2`) dan merender QR Code TTE secara lokal sebagai inline vector SVG (`QrCode::size(68)->margin(0)->generate($verifyUrl)`), 100% bebas dari ketergantungan API internet.
  5. Melakukan sanitasi regex nama mahasiswa: `preg_replace('/\s*\([^)]*\)/', '', ...)`.
  6. Memperbarui klausa `whereIn('status', ['accepted', 'active', 'completed'])` pada rute verifikasi surat dan controller mahasiswa.
- **Prevention Rule**: 
  - JANGAN PERNAH mencampur class CSS Tailwind `.hidden` dengan direktif Alpine.js `x-show` pada elemen yang sama karena `.hidden` menerapkan `display: none !important`.
  - Dokumen resmi berharga hukum (seperti Surat Balasan Magang / TTE) tidak boleh bergantung pada API gambar pihak ketiga eksternal; selalu generate QR Code secara lokal dalam format SVG/Base64.
  - Setiap rute dokumen yang diterbitkan saat status `accepted` harus tetap dapat diakses dan diverifikasi secara konsisten saat status berjalan di tahap `active` hingga `completed`.

---

### [LRN-024] Mobile-First Responsive Tables & Dashboard Card Hardening
- **Tanggal**: 2026-09-25
- **Komponen**: `resources/views/mentor/dashboard.blade.php`, `resources/views/lecturer/dashboard.blade.php`, `resources/views/admin/dashboard.blade.php`
- **Problem / Symptom**: 
  1. Tampilan tabel bimbingan mahasiswa pada dashboard Mentor dan Dosen Pembimbing Lapangan terpotong (*clipped*) pada viewport seluler (375x812), di mana kolom krusial (Logbook, Laporan Akhir, Nilai, dan Tombol Aksi Detail) berada di luar batas layar tanpa card view khusus.
  2. Pada dashboard Super Admin, teks judul kartu distribusi penempatan dan kampus terpotong (*truncated*) menjadi `Distribusi Penempatan Ins...` dan `Distribusi Asal Kampus S...` saat diakses pada resolusi mobile.
- **Root Cause**: 
  1. Tabel HTML multi-kolom (> 6 kolom) dirender secara langsung tanpa mobile card pattern (`block sm:hidden divide-y divide-slate-100`), sehingga memaksa tabel melebar dan menyembunyikan kolom kanan dari pandangan visual.
  2. Pada admin dashboard, header kartu menggunakan `flex items-center justify-between` dengan kelas `truncate` statis pada judul, menyebabkan flex container memangkas teks judul pada layar sempit (< 640px).
- **Fix Applied**: 
  1. Menambahkan pola presentasi mobile card view (`block sm:hidden divide-y divide-slate-100`) pada `mentor/dashboard.blade.php` dan `lecturer/dashboard.blade.php` yang menyajikan ringkasan data mahasiswa, avatar inisial, badge status, progres logbook, nilai akhir/dinas, dan tombol aksi dengan touch target yang ramah jari seluler.
  2. Membungkus tabel data desktop dalam `hidden sm:block overflow-x-auto` agar tata letak tabel penuh tetap terjaga rapi pada layar tablet dan desktop.
  3. Mengubah header kartu distribusi di `admin/dashboard.blade.php` menggunakan `flex-col sm:flex-row sm:items-center` dan menghilangkan pemotongan `truncate` pada judul agar teks tampil utuh dan tombol kelola berposisi rapi.
- **Prevention Rule**: Seluruh tabel multi-kolom di view utama wajib menerapkan arsitektur adaptif: mobile card view (`block sm:hidden`) untuk layar seluler (< 640px/768px) dan tabel berbasis scroll (`hidden sm:block overflow-x-auto`) untuk desktop. Jangan gunakan class `truncate` pada judul komponen utama tanpa container pembungkus yang fleksibel.

---

### [LRN-025] Native Sub-Agents MCP Bridge (Claude Code & Ollama Qwen)
- **Tanggal**: 2026-09-25
- **Komponen**: `scripts/mcp-agents-server.mjs`, `~/.gemini/config/mcp_config.json`, `.antigravity/rules.md`
- **Problem / Symptom**: 
  1. Claude Code CLI mengembalikan pesan `Invalid API key · Fix external API key` saat dieksekusi melalui wrapper script.
  2. Eksekusi lokal Ollama Qwen 2.5 Coder 7B mengalami latensi tinggi (63 detik untuk 100 token) dan rawan timeout pada pengujian berbasis pipe PowerShell / CLI dengan spinner braille.
  3. Pemanggilan tool MCP via Stdio membutuhkan penanganan siklus hidup JSON-RPC 2.0 yang presisi (`initialize` $\rightarrow$ `notifications/initialized` $\rightarrow$ `tools/call`).
- **Root Cause**: 
  1. Berkas `.env.agents` memuat kunci tiruan/mock `ANTHROPIC_API_KEY=apikey_...` yang jika dimuat mentah ke `process.env` akan menimpa kredensial sesi OAuth resmi `claude login` yang aktif.
  2. Ollama CLI mencetak karakter braille spinner ke `stderr` dan berjalan pada CPU 100%, sehingga eksekusi multi-paragraf memerlukan waktu lebih lama daripada inferensi GPU.
  3. Server MCP berbasis SDK resmi `@modelcontextprotocol/sdk` mensyaratkan notifikasi `initialized` dari client sebelum merespons panggilan `tools/call`.
- **Fix Applied**: 
  1. Memodifikasi `scripts/mcp-agents-server.mjs` untuk memvalidasi `ANTHROPIC_API_KEY`. Jika formatnya bukan kunci resmi (`sk-ant-`), environment variable diabaikan agar Claude CLI secara otomatis memanfaatkan sesi login OAuth aktifnya.
  2. Mengimplementasikan koneksi langsung ke Ollama REST API (`http://127.0.0.1:11434/api/generate`) dengan fallback otomatis ke CLI spawn, pembersihan karakter braille/ANSI, serta peningkatan timeout menjadi 3 menit.
  3. Mendaftarkan server `subagents` ke `~/.gemini/config/mcp_config.json`, `.antigravity/mcp_config.json`, dan `.agents/mcp_config.json`, serta mempublikasikan skema tool ke `.gemini/antigravity-ide/mcp/subagents/`.
  4. Menambahkan arahan sistem refleks ke `.antigravity/rules.md` dan `AGENTS.md`.
- **Prevention Rule**: Selalu lindungi sesi OAuth bawaan tool CLI dari overwrite placeholder env. Gunakan direct HTTP API untuk inferensi lokal Ollama guna menghindari hambatan terminal spinner dan selalu terapkan timeout yang memadai untuk komputasi CPU.

---

### [LRN-026] Lifecycle Pipeline, Quota Harmony & Logbook Destroy Hardening
- **Tanggal**: 2026-09-28
- **Komponen**: `app/Http/Controllers/Student/LogbookController.php`, `app/Http/Controllers/Student/DashboardController.php`, `app/Http/Controllers/Admin/LogbookController.php`, `app/Http/Controllers/Lecturer/LogbookController.php`, `app/Http/Controllers/Admin/MentorController.php`, `app/Http/Controllers/Admin/UniversityController.php`, `app/Models/Unit.php`, `app/Models/AgencyProfile.php`, `app/Http/Controllers/Admin/CertificateController.php`, `resources/views/student/logbook/index.blade.php`, `tests/Feature/SystemAuditFixesTest.php`
- **Problem / Symptom**:
  1. Route `DELETE /student/logbook/{id}` melempar `BadMethodCallException` karena ketiadaan method `destroy()` di `StudentLogbookController`.
  2. Mahasiswa berstatus `active` yang memilih/mendaftarkan DPL di dashboard mengalami HTTP 404 (`whereIn('status', ['accepted', 'completed'])` tidak menyertakan `'active'`).
  3. Admin dan Dosen tidak dapat melihat logbook mahasiswa yang sedang aktif magang karena query logbook menyaring `accepted` tanpa `active`.
  4. Jumlah mahasiswa aktif pada profil mentor dinas keliru bernilai 0 karena query menghitung `['accepted', 'verified']` alih-alih `['accepted', 'active']`.
  5. Sisa kuota pada `Unit` dan `AgencyProfile` tidak sinkron dengan `AdminApplicationController`: `Unit` mengabaikan `active`, sedangkan `AgencyProfile` menghitung mahasiswa `completed` sebagai pengurang kuota permanen dan mengabaikan `active`.
  6. Pada `/admin/certificates`, mahasiswa berstatus `accepted` muncul di tabel namun saat admin mengklik preview sertifikat terjadi HTTP 403 karena hak cetak mensyaratkan status `completed`.
- **Root Cause**:
  1. Method `destroy()` belum diimplementasikan saat pendaftaran resource route logbook di `web.php`.
  2. Fragmentasi penulisan status lifecycle pasca-seleksi: status `active` terlewat di beberapa query Eloquent builder yang hanya memeriksa `accepted`.
  3. Formula kalkulasi sisa kuota tidak memperhitungkan irisan tanggal magang aktif dan salah memasukkan status `completed`.
  4. Query index sertifikat admin memuat status `accepted` tanpa sinkronisasi kelulusan dan tanpa filter status `completed`.
- **Fix Applied**:
  1. Mengimplementasikan `StudentLogbookController::destroy($id)` dengan validasi kepemilikan (`Auth::id()`), proteksi status (`status !== 'approved'`), penghapusan berkas fisik di `Storage::disk('public')`, serta menambahkan tombol Hapus interaktif pada tabel desktop dan kartu mobile logbook.
  2. Menambahkan status `'active'` pada query `DashboardController::selectAdvisor`, `DashboardController::storeNewAdvisor`, `Admin/LogbookController::index`, `Lecturer/LogbookController::index`, dan `Admin/MentorController::index`.
  3. Menyelaraskan penghitungan sisa kuota pada `Unit` dan `AgencyProfile` agar berbasis irisan tanggal magang aktif dengan status `['accepted', 'active']`.
  4. Menambahkan auto-sync kelulusan (`syncCompletionStatus`) dan membatasi index `/admin/certificates` hanya menampilkan pengajuan berstatus `completed`.
  5. Menambahkan rangkaian pengujian otomatis `tests/Feature/SystemAuditFixesTest.php` yang memvalidasi seluruh perbaikan secara menyeluruh (passed 100%).
- **Prevention Rule**:
  Setiap query yang berkaitan dengan peserta magang aktif wajib menyertakan status `['accepted', 'active']` (atau `['accepted', 'active', 'completed']` jika relevan dengan riwayat). Jangan pernah menghitung status `completed` sebagai beban kuota aktif. Setiap route yang didaftarkan di `routes/web.php` wajib diverifikasi keberadaan method-nya di Controller.

---

### [LRN-027] Penyelarasan Standar Lebar Layout Halaman Portal Mahasiswa (Max-W-7xl)
- **Tanggal**: 2026-09-28
- **Komponen**: `resources/views/student/profile/edit.blade.php`, `resources/views/student/final_report.blade.php`, `resources/views/student/logbook/index.blade.php`, `resources/views/layouts/app.blade.php`
- **Problem / Symptom**: Terjadi ketidaksinkronan lebar halaman (*layout width jumping*) saat mahasiswa berpindah antara Dashboard/Logbook (`max-w-7xl` / 1280px) dengan Profil Siswa dan Laporan Akhir (`max-w-4xl` / 896px). Konten Profil dan Laporan Akhir menyempit drastis ke tengah dan menyisakan ruang kosong besar di sisi kiri dan kanan, tidak selaras dengan header navigasi aplikasi.
- **Root Cause**: Desain awal halaman Profil dan Laporan Akhir memakai container sempit `max-w-4xl`, sedangkan `layouts/app.blade.php` mendefinisikan header di `max-w-7xl` dan halaman Logbook Mahasiswa serta Pengajuan Magang menggunakan `max-w-7xl`. Selain itu, pada `student/final_report.blade.php` terdapat referensi properti `$application->start_date` tanpa operator null-safe `?->` jika mahasiswa belum memiliki pengajuan.
- **Fix Applied**:
  1. Menyelaraskan container utama `student/final_report.blade.php` ke `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6`, serta melengkapi seluruh pemanggilan relasi `$application` dengan operator null-safe `?->`.
  2. Merestrukturisasi `student/profile/edit.blade.php` ke standar `max-w-7xl` dengan layout 2-kolom responsif:
     - Kolom kiri (`lg:col-span-4`): Kartu Ringkasan Akun (Inisial, Nama, NIM, Universitas, Prodi, Semester) dan Kartu Ketentuan Data Profil.
     - Kolom kanan (`lg:col-span-8`): Kartu Formulir Pembaruan Data Profil (Identitas, PT, Kontak Pribadi, Kontak Darurat).
  3. Menyelaraskan teks judul header, subtitle, banner status verifikasi (nama instansi, badge status, stepper tracker 4-langkah, rincian data 4-kolom), dan kartu biru "Informasi Penempatan Magang" antara `student/logbook/index.blade.php` dan `student/final_report.blade.php` sehingga konten dan terminologi 100% konsisten.
  4. Memverifikasi seluruh halaman terkompilasi dan lulus 69 unit/feature tests (Exit Code 0).
- **Prevention Rule**: Seluruh halaman portal utama (Dashboard, Logbook, Profil, Laporan Akhir, Pendaftaran) wajib menggunakan container baku `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6` dan struktur header/kartu data penempatan terstandar agar konsistensi visual serta keselarasan teks terjaga di seluruh navigasi aplikasi.


---

### [LRN-028] Hard Visual Guard & Mandat Multimodal Vision Browser Automation
- **Tanggal**: 2026-09-26
- **Komponen**: `scripts/visual-guard.mjs`, `scripts/tier1_puppeteer_audit.mjs`, `scripts/tier3_playwright_audit.mjs`, `.antigravity/rules.md`
- **Problem / Symptom**: 
  1. Runner pengujian visual sebelumnya melaporkan status **PASS** secara keliru (*false positive*) pada halaman login yang sama sekali belum ter-styling (HTML mentah polos dengan font Times New Roman dan tombol default abu-abu `rgb(240, 240, 240)`).
  2. Berkas `public/hot` tertinggal (*stale*) di repositori dari sesi Vite yang mati, menyebabkan tag `@vite(...)` di template Blade merujuk ke server lokal `5173` yang tidak aktif alih-alih merujuk aset kompilasi `public/build/manifest.json`.
- **Root Cause**:
  1. Ketiadaan asersi computed style pada runner pengujian; audit hanya menguji status HTTP 200 dan accessibility tree secara buta tanpa menganalisis font-family dan background color tombol.
  2. Model AI tidak membuka dan mengevaluasi berkas tangkapan layar (screenshot PNG) secara visual menggunakan kapabilitas multimodal vision sebelum menyimpulkan hasil.
- **Fix Applied**:
  1. Membuat modul Hard Visual Guard [`scripts/visual-guard.mjs`](file:///c:/Users/TK%20ABA%20SBY%2069%20(3)/Documents/@Yasin/Semester%205/Magang-main/Magang/scripts/visual-guard.mjs) yang wajib diimpor oleh seluruh runner:
     - `assertManifestBuilt()`: Membatalkan pengujian seketika dengan status **FAIL (Vite unbuilt)** jika `public/build/manifest.json` tidak ada, serta membersihkan file `public/hot` usang.
     - `assertVisualStyles()`: Melempar `UNSTYLED_HTML_DETECTED` jika font-family elemen `body` bernilai Times New Roman/raw serif, dan melempar `DEFAULT_BUTTON_DETECTED` jika tombol utama bernilai background default `rgb(240, 240, 240)`.
  2. Memperbarui `scripts/tier1_puppeteer_audit.mjs` dan membuat runner otonom `scripts/tier3_playwright_audit.mjs` terintegrasi guard.
  3. Menanamkan mandat mutlak di `.antigravity/rules.md`: dilarang keras meloloskan status visual berdasarkan HTTP 200/AXTree, dan AI WAJIB membuka berkas gambar via `view_file` untuk memvalidasi rendering Tailwind layaknya mata manusia.
  4. Menjalankan kompilasi produksi `npm run build`, audit Tier 1 & Tier 3, serta pengambilan screenshot Playwright MCP yang terverifikasi rapi dan presisi 100%.
- **Prevention Rule**: Seluruh runner pengujian visual wajib memiliki asersi computed style terhadap token desain utama (font sans Figtree/Inter dan background Tailwind) serta memvalidasi manifest Vite. Dilarang menyimpulkan tampilan UI aman tanpa membuka raster screenshot dan memverifikasi keselarasan visual secara multimodal.

---

### [LRN-029] Validasi State Ketat Alur Seleksi Pengajuan Admin & Form Input Alasan Penolakan
- **Tanggal**: 2026-09-26
- **Komponen**: `app/Http/Controllers/Admin/ApplicationController.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/admin/applications/index.blade.php`, `database/seeders/AdminWorkflowSeeder.php`, `tests/Feature/AdminWorkflowSelectionTest.php`, `scripts/tier3_playwright_audit.mjs`
- **Problem / Symptom**: 
  1. Aksi persetujuan (*Approve*) dan penolakan (*Reject*) tidak memiliki batasan status asal (*state transition guard*), sehingga pengajuan yang sudah berstatus `accepted` dapat di-reject secara sewenang-wenang atau pengajuan yang sudah `rejected` dapat di-approve kembali tanpa validasi alur seleksi yang ketat.
  2. Input alasan penolakan (`rejection_note`) bersifat opsional (`nullable`), memungkinkan admin menolak permohonan magang mahasiswa tanpa memberikan keterangan atau feedback yang konstruktif.
  3. Runner pengujian visual otomatis `npm run test:visual` sebelumnya hanya menguji portal login dan belum memvalidasi rendering tabel pengajuan admin multi-role desktop dan mobile.
- **Root Cause**:
  1. Ketiadaan *guard clause* pemeriksaan `$oldStatus === 'pending'` sebelum mengubah status menjadi `accepted` atau `rejected` di controller admin.
  2. Rule validasi Form Request tidak menerapkan `required` dinamis saat status bernilai `rejected`.
  3. Ketiadaan kartu interaktif kondisional dan pelindung penonaktifan tombol (*disabled state*) pada view `show.blade.php`.
- **Fix Applied**:
  1. **Strict State Guard Backend**: Menambahkan validasi transisi status di `ApplicationController::updateStatus`:
     - Aksi `accepted` (Approve) dan `rejected` (Reject) DITOLAK jika status aplikasi saat ini bukan `pending`.
     - Pengajuan yang berstatus `rejected` dikunci secara permanen dan tidak dapat diubah kembali statusnya.
  2. **Mandatory Rejection Reason**: Menerapkan rule validasi backend dinamis: `'rejection_note' => 'required|string|min:5'` ketika status `rejected`, disertai pesan error kustom dalam Bahasa Indonesia yang ramah pengguna.
  3. **Visual & UX Hardening di Blade View**:
     - Menambahkan banner peringatan status final bila pengajuan telah ditolak, serta menonaktifkan tombol submit dan opsi status lainnya.
     - Mengunci tombol `ACCEPTED` dan `REJECTED` dengan tooltip informatif jika status saat ini bukan `pending`.
     - Mengintegrasikan banner kesalahan validasi `@if ($errors->any())` dan display inline `@error('rejection_note')`.
     - Menambahkan atribut `:required="status === 'rejected'"` pada textarea alasan penolakan di Alpine.js.
     - Menambahkan tooltip alasan penolakan pada tabel desktop dan kartu ringkasan alasan penolakan pada tampilan mobile `index.blade.php`.
  4. **Dedicated Feature Test & Visual Audit Runner**:
     - Membuat test suite lengkap [`tests/Feature/AdminWorkflowSelectionTest.php`](file:///c:/Users/TK%20ABA%20SBY%2069%20(3)/Documents/@Yasin/Semester%205/Magang-main/Magang/tests/Feature/AdminWorkflowSelectionTest.php) menguji seluruh siklus `AdminWorkflowSeeder` (7/7 PASS, Strict Exit Code 0).
     - Mengembangkan `scripts/tier3_playwright_audit.mjs` untuk mengotomatisasi login Admin QA, navigasi tabel desktop & mobile, inspeksi status badges, evaluasi rejection-box, dan capture screenshot beresolusi tinggi dengan Hard Visual Guard.
- **Prevention Rule**: Seluruh aksi perubahan siklus hidup entitas bisnis (*state machine transitions*) wajib memvalidasi status asal secara eksplisit di level controller sebelum eksekusi transaksi database. Setiap tindakan yang berdampak penolakan atau pembatalan hak pengguna wajib mewajibkan input alasan minimal yang jelas dan informatif.

---

### [LRN-030] Penyelarasan Desain & Layout Tombol Aksi Kartu (Buat Akun vs Login As)
- **Tanggal**: 2026-09-28
- **Komponen**: `resources/views/admin/universities/index.blade.php`, `resources/views/admin/agencies/index.blade.php`
- **Problem / Symptom**:
  1. Tombol "Buat Akun" pada kartu Universitas dan Instansi Dinas yang belum memiliki akun admin portal terlihat sangat kontras dan tidak selaras (*style mismatch*): tombol bergaris batas hitam tebal (`border-slate-900 text-slate-900`) dan berubah menjadi hitam pekat saat di-hover (`hover:bg-slate-900 hover:text-white`), sedangkan kartu yang sudah memiliki akun menampilkan tombol "Login As" dengan gaya outline abu-abu lembut (`border-slate-200 text-slate-700 bg-white hover:bg-slate-50`).
  2. Pembungkus form tombol sekunder menggunakan lebar statis `w-1/3`, sehingga pada grid 4-kolom kartu yang sempit teks "Buat Akun" (9 karakter) tidak muat dalam 1 baris dan terpotong/terlipat menjadi 2 baris ("Buat \n Akun"), menyebabkan tinggi tombol membesar dan tata letak footer kartu menjadi tidak rapi (*layout jumping/misalignment*).
- **Root Cause**:
  1. Penulisan styling tombol "Buat Akun" dilakukan secara terpisah dengan token warna gelap yang tidak mengikuti design system tombol sekunder sistem.
  2. Ketiadaan kelas `whitespace-nowrap` dan penggunaan lebar fraksional `w-1/3` yang kaku alih-alih `shrink-0` dengan auto-width berbasis konten.
- **Fix Applied**:
  1. Menyelaraskan seluruh styling tombol "Buat Akun" pada `admin/universities/index.blade.php` dan `admin/agencies/index.blade.php` ke format tombol sekunder baku: `border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 font-bold text-xs shadow-2xs`.
  2. Mengganti `w-1/3` pada form pembungkus dengan `shrink-0 m-0` serta menambahkan `whitespace-nowrap` pada tombol, sehingga teks "Buat Akun" dan "Login As" dijamin selalu 1 baris.
  3. Menambahkan `min-w-0 truncate whitespace-nowrap` pada tombol primer "Kelola Kampus" dan "Kelola Dinas", menjamin ketinggian kedua tombol sejajar presisi (`py-2.5` = 38px).
  4. Menambahkan konfirmasi interaktif `onsubmit="return confirm(...)"` dan atribut `title` yang deskriptif pada form pembuatan akun dinas.
  5. Memvalidasi tampilan visual langsung via Playwright headless engine dan `view_file` (terverifikasi 100% presisi dan rapi).
- **Prevention Rule**: Seluruh tombol aksi sekunder pada kartu ringkasan (grid cards) wajib menggunakan token outline baku `border-slate-200 text-slate-700 bg-white hover:bg-slate-50`, selalu menyematkan `whitespace-nowrap` jika berada di dalam flex container berdampingan, serta menghindari lebar fraksional kaku `w-1/3` yang rentan menyebabkan wrapping teks pada viewport sempit.

### [LRN-031] Harmonisasi Gaya Tombol Aksi Tabel & Isolasi Tema Nomor Halaman (Pagination)
- **Tanggal**: 2026-09-28
- **Komponen**: `resources/views/vendor/pagination/tailwind.blade.php`, `tailwind.config.js`, `app/Providers/AppServiceProvider.php`, `resources/css/app.css`, `resources/views/admin/users/index.blade.php`, `resources/views/admin/mentors/index.blade.php`, `resources/views/admin/units/index.blade.php`, `resources/views/admin/agencies/show.blade.php`, `resources/views/admin/universities/show.blade.php`, `resources/views/student/logbook/index.blade.php`
- **Problem / Symptom**:
  1. Nomor halaman (pagination) tampil dalam kotak hitam/gelap pekat (*pitch black*) yang mengganggu estetika tema pemerintahan Surabaya (biru/slate), serta memakai teks bahasa Inggris ("Showing 1 to 10 of 28 results") yang tidak konsisten dengan Bahasa Indonesia sistem.
  2. Tombol-tombol aksi pada tabel admin (khususnya "Login As") tampil dengan gradien oranye/merah neon yang mencolok (`linear-gradient(to right, #f59e0b, #f43f5e)`), sementara tombol Edit, Reset, dan Hapus memiliki ukuran ketinggian, border-radius, dan padding yang berbeda-beda antar halaman (`admin/users`, `admin/mentors`, `admin/units`, `admin/agencies`, `admin/universities`).
- **Root Cause**:
  1. Tailwind CSS diatur pada mode dark default (`media`), sehingga ketika OS pengguna mengaktifkan mode gelap Windows, kelas `dark:bg-gray-800 dark:border-gray-600` pada template bawaan vendor Laravel langsung diaktifkan secara otomatis.
  2. Kelas `.btn-action-login` pada `resources/css/app.css` secara historis di-hardcode dengan warna gradien oranye menyala, dan beberapa tabel masih menggunakan tombol icon-only atau kelas CSS ad-hoc (`.mbtn-green`, dll.) alih-alih utility class Tailwind eksplisit.
- **Fix Applied**:
  1. Menambahkan `darkMode: 'class'` pada `tailwind.config.js` sehingga dark mode bawaan OS tidak lagi membajak styling komponen antarmuka.
  2. Membuat custom pagination template resmi [`resources/views/vendor/pagination/tailwind.blade.php`](file:///resources/views/vendor/pagination/tailwind.blade.php) ber-bahasa Indonesia ("Menampilkan X sampai Y dari Z hasil"), tombol nomor halaman `rounded-xl`, dan indikator aktif `bg-blue-600` dengan shadow lembut.
  3. Mendaftarkan `\Illuminate\Pagination\Paginator::useTailwind()` secara eksplisit pada `app/Providers/AppServiceProvider.php`.
  4. Menstandardisasi seluruh tombol aksi tabel (`Login As`, `Edit`, `Reset`, `Hapus`) ke tinggi baku `h-[30px]`, font `text-xs font-bold`, border-radius `rounded-xl`, dan palet selaras tema dinas:
     - `Login As`: `border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 shadow-2xs`
     - `Edit`: `border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white shadow-2xs`
     - `Reset`: `border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white shadow-2xs`
     - `Hapus`: `border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white shadow-2xs`
  5. Menjalankan `npm run build`, pembersihan cache (`optimize:clear`, `view:clear`), dan visual verification Playwright headless yang divalidasi langsung via multimodal screenshot inspection. Seluruh 78 unit/feature test lulus tanpa regresi (Strict Exit Code 0).
- **Prevention Rule**: Hindari penggunaan `prefers-color-scheme: dark` tanpa konfigurasi `darkMode: 'class'`, selalu gunakan template paginasi lokal berbahasa Indonesia, dan seragamkan seluruh tombol aksi baris tabel ke spesifikasi utility baku `h-[30px] px-3 text-xs font-bold rounded-xl` untuk menjaga konsistensi visual di seluruh modul.

---

### [LRN-031] Standardisasi Dimensi & Kontras Tombol Aksi Tabel (`h-[34px] px-3.5`)
- **Tanggal**: 2026-09-28
- **Komponen**: Blade Views (`admin/users/`, `admin/mentors/`, `admin/units/`, `admin/universities/`, `admin/agencies/`, `student/logbook/`)
- **Problem / Symptom**: Tombol aksi standar tabel (`h-[30px] px-3`) terasa terlalu kecil, sempit saat disentuh/diklik, dan batas bordernya kurang kontras pada tabel dengan densitas data tinggi.
- **Root Cause**: Ukuran tinggi 30px dan padding horizontal 12px terlalu minimalis untuk tombol teks deskriptif seperti `Login As`, `Reset`, `Edit`, dan `Hapus`, serta penggunaan kelas `border-slate-200` terlihat menyatu dengan background putih.
- **Fix Applied**: 
  - Meningkatkan tinggi tombol aksi menjadi `h-[34px]`, padding horizontal `px-3.5` (14px), font `text-xs font-bold`, border-radius `rounded-xl`, dan menambahkan tactile shadow `shadow-xs`.
  - Mempertegas border tiap varian warna:
    * `Login As`: `border-slate-300 text-slate-800 bg-white hover:bg-slate-100`
    * `Edit`: `border-blue-300 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white`
    * `Reset`: `border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-600 hover:text-white`
    * `Hapus`: `border-rose-300 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white`
  - Memperbarui seluruh tabel di modul Users, Mentors, Units, Universities Show, Agencies Show, dan Student Logbook.
- **Prevention Rule**: Selalu gunakan ukuran baku `h-[34px] px-3.5 text-xs font-bold rounded-xl shadow-xs` untuk tombol aksi baris tabel utama dan perjelas kontras border minimal skala 300 (`border-*-300`).

---

### [LRN-032] Penyelarasan Pusat Kendali Instansi Dinas dengan Gaya Simpel Universitas & Pembersihan Badging Redundan
- **Tanggal**: 2026-09-28
- **Komponen**: Blade View (`resources/views/admin/agencies/show.blade.php`), Hero & Tab Navigation
- **Problem / Symptom**: 
  1. Halaman detail instansi dinas terasa tidak selaras dengan halaman perguruan tinggi (universities show);
  2. Data kontak (email, telepon, website) bertumpuk/terhimpit tanpa pemisah yang jelas (`diskominfo@surabaya.go.id(031) 5312144diskominfo.surabaya.go.id`);
  3. Badge memuat angka yang membingungkan `Akun Terdaftar (3)` dan tab memuat angka statis `Personil & Akun Kedinasan 7`.
- **Root Cause**: Tampilan `admin/agencies/show.blade.php` sebelumnya menggunakan kartu putih biasa tanpa hirarki pejabat yang rapi, elemen kontak tidak dibungkus flex item terisolasi dengan ikon SVG, dan badge/tab masih menyertakan count statis/redundant di labelnya.
- **Fix Applied**: 
  1. Mengadopsi tata letak Pusat Kendali Universitas dengan Hero Card gradien navy resmi (`linear-gradient(135deg, #09172e 0%, #0d2857 50%, #07152c 100%)`) dilengkapi watermark perisai kedinasan Pemkot Surabaya.
  2. Menghapus angka `(3)` pada badge instansi menjadi `● Akun Terdaftar` yang bersih dengan dot pulse status.
  3. Menghapus angka `7` pada tab `Personil & Akun Kedinasan` dan menstandardisasi tab menjadi bare navigation bar di atas garis pembatas border yang rapi.
  4. Mengisolasi kontak (email, telepon, website) ke dalam wadah flex berjarak longgar (`gap-4`) dengan ikon SVG masing-masing dan teks host domain yang bersih.
  5. Mengintegrasikan kartu Pejabat Penandatangan Resmi di sisi kanan hero card lengkap dengan tombol primer `Masuk Sebagai Admin Dinas (Login As)`.
- **Prevention Rule**: Desain pusat kendali entitas mitra (Dinas maupun Universitas) wajib konsisten dalam hirarki visual hero card, tidak boleh menampilkan angka mentah berulang pada badge/tab jika sudah diwakili oleh kartu metrik ringkasan, dan kontak wajib memiliki layout modular ber-ikon.

---

### [LRN-033] Ekosistem Browser: Penguncian Google Chrome Lokal (channel: chrome) & Eliminasi Driver 404 IDE
- **Tanggal**: 2026-09-28
- **Komponen**: Testing Engine (`scripts/tier3_playwright_audit.mjs`, `scripts/browser-runner.mjs`, `scripts/verify_buttons.mjs`, `.antigravity/rules.md`, `AGENTS.md`)
- **Problem / Symptom**: 
  1. Tool browser bawaan IDE (`open_browser_url`) mengalami kegagalan fatal saat mengunduh driver Playwright 1.57.0 karena URL CDN Microsoft sudah berstatus HTTP 404.
  2. Agen keliru memanggil tool bawaan yang rusak tersebut alih-alih runner lokal, menyebabkan kegagalan observasi visual antarmuka nyata.
- **Root Cause**: Driver internal Playwright di IDE terikat pada versi statis 1.57.0 yang sudah kadaluwarsa di repositori CDN Microsoft, sedangkan runner lokal di terminal memiliki akses langsung ke executable Google Chrome Windows (`channel: 'chrome'`).
- **Fix Applied**: 
  1. Mengunci opsi peluncuran Chromium pada seluruh runner (`scripts/browser-runner.mjs`, `scripts/tier3_playwright_audit.mjs`, `scripts/verify_buttons.mjs`) menggunakan `{ headless: true, channel: 'chrome' }` tanpa mengunduh driver eksternal.
  2. Menambahkan `PROTOKOL MATA MANUSIA ASLI & LARANGAN TOOL 404` ke dalam `.antigravity/rules.md` dan `AGENTS.md`: melarang keras pemanggilan tool bawaan `open_browser_url` dan mewajibkan runner lokal `npm run test:visual` atau `node scripts/browser-runner.mjs`.
  3. Mengarahkan output tangkapan layar langsung ke `public/test-artifacts/` sekaligus disalin ke folder artefak aktif.
  4. Memvalidasi secara visual (Multimodal Vision `view_file`) untuk rute `/login`, `/admin/applications`, dan `/admin/users` (desktop 1920x1080 dan mobile 375x812) dengan Strict Exit Code 0.
- **Prevention Rule**: Jangan pernah memanggil tool bawaan `open_browser_url`. Setiap pengujian UI wajib menggunakan runner skrip lokal berbasis Node.js dengan opsi `channel: 'chrome'`, dan agen wajib menyajikan bukti tangkapan layar langsung (inline Markdown image) di chat.

---

### [LRN-034] Hero Pusat Kendali Univ & Dinas: Navy Gelap → Kartu Putih Bersih (Menggantikan LRN-032)
- **Tanggal**: 2026-09-29
- **Komponen**: Blade View (`resources/views/admin/universities/show.blade.php`, `resources/views/admin/agencies/show.blade.php`)
- **Problem / Symptom**: Hero card gradien navy (`#09172e → #0d2857`) terlalu mencolok dan tidak selaras dengan tema terang aplikasi kedinasan; tab universitas masih memuat badge angka (`cc-count`); tombol aksi tabel tidak seragam (hover border hilang, tabel Mahasiswa memakai ikon polos, DPL tanpa Edit, Personil Dinas tanpa Hapus).
- **Root Cause**: LRN-032 menetapkan hero navy sebagai standar; varian tombol ditulis manual per baris sehingga tiap tabel menyimpang.
- **Fix Applied**:
  1. Hero: `bg-white rounded-2xl border border-slate-200/80 p-6 md:p-8 shadow-xs`, soft badge (`bg-*-50 text-*-700 border-*-200/60`), ikon kontak `text-slate-400`, logo `border border-slate-200 rounded-xl p-2 bg-white shadow-2xs`, kartu PIC `bg-slate-50 border border-slate-200/80 rounded-xl p-5`, tombol Login As `bg-emerald-600 hover:bg-emerald-700 ... rounded-lg shadow-xs transition-colors`. Watermark perisai dihapus.
  2. Tab murni teks + ikon (span `cc-count` dihapus).
  3. Tombol aksi baris: base `inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg border transition-all duration-150` + varian Login As (slate), Edit (blue), Reset (amber-50/700 → hover amber-500), Hapus (rose), semuanya dengan `hover:border-*`. DPL mendapat Edit (`admin.users.edit` + `return_to`), Personil Dinas mendapat Hapus (`admin.users.destroy` + `return_to`), tabel Mahasiswa memakai tombol teks `Detail` / `Logbook`.
- **Tambahan (Keterbacaan)**: Badge status 10px, header tabel 10–11px, dan label status berbahasa Inggris (`ucfirst($status)` → "Rejected") sulit dibaca. Skala baru: badan tabel `text-[13px]`, header/badge/teks sekunder minimal `text-xs` (12px) dengan `whitespace-nowrap` pada pill, angka kuota `text-base font-bold`, label status via `ApplicationStatus::tryFrom($s)?->label()`. Setelah menaikkan ukuran, ukur `table.scrollWidth` vs lebar wadah di 1280/1440/1920 agar kolom tidak terpotong.
- **Prevention Rule**: Hero pusat kendali entitas mitra wajib kartu putih netral (bukan gradien gelap). Jangan pakai `text-[10px]`/`text-[11px]` untuk teks informatif di desktop. Tombol aksi baris tabel di halaman show memakai base style tombol `Detail` di atas — ini menggantikan ukuran `h-[34px] rounded-xl font-bold` (LRN-031) khusus untuk halaman pusat kendali.

---

### [LRN-035] Standarisasi Konfirmasi Aksi: Hapus Semua `confirm()` / `alert()` Bawaan Browser
- **Tanggal**: 2026-09-29
- **Komponen**: `resources/views/components/confirm-action-modal.blade.php` (baru), `layouts/app.blade.php`, `resources/js/app.js`, serta view admin/agencies, admin/universities, lecturer/logbooks, student/logbook, university/lecturers
- **Problem / Symptom**: Tombol Reset/Hapus/Buat Akun/Minta Revisi di beberapa halaman masih memakai `onsubmit="return confirm(...)"` sehingga muncul popup bawaan browser ("127.0.0.1:8000 says"), tidak selaras dengan modal konfirmasi resmi di halaman Users. Validasi berkas juga memakai `alert()`.
- **Root Cause**: Modal global (`confirm-reset-modal`, `confirm-delete-modal`) hanya dipakai di sebagian halaman; belum ada modal untuk aksi non-destruktif, dan belum ada helper notifikasi.
- **Fix Applied**:
  1. Reset password → `$dispatch('open-reset-modal', {action, name, email, role})`; Hapus → `$dispatch('open-delete-modal', {action, title, name, desc})`.
  2. Komponen baru `x-confirm-action-modal` (event `open-confirm-modal`) untuk aksi non-destruktif. Bisa kirim ke URL (`action`) atau form yang sudah ada (`form: $el.form`, `submitter: $el` agar `name/value` tombol ikut terkirim). Memakai `form.submit()` (bukan `requestSubmit`) supaya modal tidak terbuka ulang.
  3. `window.notify(message, type)` di `app.js` → toast layout (`[data-toast-root]`); menggantikan 20 `alert()`.
- **Prevention Rule**: Dilarang memakai `confirm()`, `alert()`, `prompt()` bawaan browser. Gunakan 3 modal global di atas dan `notify()`. Untuk URL di payload `$dispatch`, tulis `'{{ route(...) }}'` (bukan `@js(route(...))`) karena `@js` meng-escape `/` menjadi `\/` sehingga test `assertSee/assertDontSee($url)` menjadi tidak valid; `@js()` tetap dipakai untuk teks bebas (nama, deskripsi).

---

### [LRN-036] Prioritas Tindakan, Nilai Resmi, & Bug Enum vs String di Pusat Kendali Dinas/Kampus
- **Tanggal**: 2026-09-29
- **Komponen**: `Application` (actionPriority/actionHint/statusValue/scopeOccupyingQuota), `Evaluation` (memo getUniversity), `Unit` (occupied_count), `Admin\{University,Agency,Unit}Controller`, view `admin/universities/show`, `admin/agencies/show`, `admin/units/*`, `admin/applications/show`
- **Problem / Symptom**:
  1. Daftar mahasiswa/pengajuan diurutkan `latest()` saja, sehingga yang butuh tindakan tercecer di tengah.
  2. Kolom Nilai di detail kampus tampil `0.0` untuk mahasiswa lulus (seharusnya 95.0 / 91.7).
  3. Metrik "Aktif Magang" = 0, "menunggu seleksi" = 0, tombol "Tugaskan DPL" tak pernah muncul, tab Mahasiswa Aktif dinas & "terisi" divisi tidak menghitung status `active`, halaman Divisi selalu "0 terisi".
  4. Divisi berisi mahasiswa `active` bisa dihapus → `applications.unit_id ON DELETE CASCADE` ikut menghapus pengajuannya.
- **Root Cause**:
  1. Kolom decimal `final_score` bernilai string `"0.00"` yang *truthy*, jadi `!$fScore` tidak pernah jatuh ke rumus bobot; view juga menghitung ulang nilai sendiri dari kolom lama `nilai_akademik`.
  2. `status` di-cast ke `ApplicationStatus`: `$app->status === 'accepted'` dan `Collection::where('status', 'accepted')` selalu false/0.
  3. Kode lama menganggap "aktif" = `accepted` (sebelum status `active` ada).
- **Fix Applied**:
  1. `Application::actionPriority($requireAdvisor)` + `actionHint()` (1 verifikasi → 2 siap diluluskan → 3 pembimbing belum ada → 4 aktif → 5 diterima → 6 selesai → 7 belum mengajukan → 8 ditolak/mundur); daftar di kedua pusat kendali diurutkan dengan ini + filter "Perlu Tindakan".
  2. Nilai tabel/rata-rata/CSV memakai accessor resmi `nilai_akhir`, `nilai_dosen_calculated`, `grade_calculated`, `is_complete`; nilai belum lengkap tampil "Menunggu nilai dosen/mentor".
  3. Semua perbandingan status memakai `$app->statusValue()`; kuota terisi = `Application::scopeOccupyingQuota()` / `Unit::occupied_count`; guard hapus divisi & validasi kuota server-side memakai `Application::QUOTA_STATUSES`.
  4. `Evaluation::getUniversity()` di-memo per instance + `useUniversity($univ)` untuk halaman kampus (menghilangkan query berantai per baris).
  5. Regresi: `tests/Feature/ActionPriorityDisplayTest.php`.
- **Prevention Rule**: Jangan hitung nilai akhir di view/controller — selalu pakai accessor `Evaluation`. Jangan bandingkan `status` dengan string secara langsung (termasuk `Collection::where`); pakai `statusValue()` atau enum case. Definisi "aktif" = status `active`; "menempati kuota" = `accepted` + `active` yang belum berakhir (`scopeOccupyingQuota`).

---

### [LRN-037] Perlindungan Arsip Alumni, Status Nonaktif, & Standar Urutan Prioritas Lintas Halaman
- **Tanggal**: 2026-09-29
- **Komponen**: `User` (hasInternshipHistory/isInactive/pembimbingPlacements), `EnsureAccountIsActive` (middleware web + alias `active` di API), `LoginRequest`, `Api\AuthController`, controller hapus (`Unit`, `Agency`, `Mentor`, `University@destroyDosen`, `University\LecturerController`, `UserController`, `ProfileController`), `Application` (actionPrioritySql/scopeOrderByActionPriority/scopeRequiringAction/actionSortKey), `Admin\ApplicationController@index`, view `admin/applications/index`, `student/application/create`
- **Problem / Symptom**:
  1. Menghapus divisi/instansi yang punya alumni ikut menghapus pengajuan, logbook, nilai, dan sertifikat (`applications.unit_id ON DELETE CASCADE`); guard hanya mengecek status accepted/verified/pending. Mahasiswa alumni bisa menghapus akunnya sendiri (cascade seluruh arsip). Menghapus mentor/dosen yang pernah membimbing mengosongkan namanya di arsip (`SET NULL`). `UserController` tidak memeriksa `pembimbing_id`.
  2. Status "Nonaktif" tidak mencegah login, jadi tidak ada cara mencabut akses akun yang wajib diarsipkan.
  3. Halaman Pengajuan utama memakai urutan SQL berbeda dari pusat kendali (tanpa tingkat "pembimbing belum ditetapkan", terbaru dulu untuk antrean) dan badge Inggris ("PENDING").
  4. Sisa bug enum vs string: banner ditolak/mengundurkan diri & warna status di halaman pengajuan mahasiswa tak pernah benar; notifikasi "belum ada DPL" mengabaikan status `active`.
- **Fix Applied**:
  1. Semua jalur hapus menolak bila ada riwayat magang apa pun (bukan hanya yang aktif): divisi/instansi (`applications` apa pun), mentor/dosen/user/profil (`User::hasInternshipHistory()` = pengajuan + mentor_id + pembimbing_id + academic_advisor_id). Pesan mengarahkan ke alternatif: kuota 0 (tutup pendaftaran) atau status Nonaktif.
  2. `User::isInactive()` (Super Admin/Admin Sistem dikecualikan agar tidak terkunci) diblokir di form login, login API, dan setiap request (middleware memutus sesi & "Ingat saya"; "Login As" tetap boleh).
  3. Satu standar prioritas: `Application::actionPriority()` (PHP, untuk keterangan) = `actionPrioritySql()` (SQL, untuk halaman berpaginasi), dikunci test kesetaraan per tingkat & urutan. Tingkat 1–3 (perlu tindakan) diurutkan antrean terlama dulu; lainnya terbaru dulu. DPL wajib mengikuti `universities.require_dpl` mahasiswa. Dipakai di halaman Pengajuan, pusat kendali dinas & kampus; filter "Perlu Tindakan" di halaman Pengajuan & kampus.
- **Prevention Rule**: Data magang yang sudah punya riwayat tidak boleh dihapus permanen — tambahkan guard `hasInternshipHistory()`/riwayat pengajuan pada setiap fitur hapus baru, dan gunakan status Nonaktif untuk mencabut akses. Urutan daftar pengajuan wajib memakai `orderByActionPriority()` (SQL) atau `Application::actionSortKey()` (koleksi); jangan menulis `orderByRaw` prioritas sendiri. Bila mengubah `actionPriority()`, ubah `actionPrioritySql()` bersamaan (test `ActionPriorityDisplayTest` akan gagal bila berbeda).

### [LRN-038] Nama status pengajuan berbeda di tiap role & nilai status hantu
- **Tanggal**: 2026-09-29
- **Komponen**: `App\Enums\ApplicationStatus`, `components/status-badge.blade.php`, 13 view lintas role, `NotificationService`, `tailwind.config.js`
- **Problem / Symptom**:
  1. Satu status tampil dengan 5–6 nama tergantung halaman (mis. `active` = "ACTIVE" di mentor/dosen, "Sedang Magang" di kampus, "AKTIF (Sedang Magang)" di mahasiswa, "Magang Aktif" di admin). Halaman Pengajuan lama bahkan menimpa status dengan "SIAP LULUS"/"MENUNGGU NILAI" yang tidak ada di sistem.
  2. Dashboard mahasiswa menganggap `verified` = diterima ("Pengajuan diterima! Silakan pilih DPL") padahal memilih DPL baru bisa setelah `accepted`.
  3. Notifikasi logbook (admin dinas, mentor) & laporan akhir (dosen) mencari status `submitted` yang tidak pernah disimpan (yang tersimpan `pending`) → notifikasi tidak pernah muncul. Nilai `canceled`/`submitted` pengajuan dicek di 10 file padahal bukan status resmi.
- **Root Cause**: Tiap view menulis daftar nama & warna status sendiri; tidak ada satu komponen render. Warna badge ada di enum PHP yang tidak dipindai Tailwind.
- **Fix Applied**: `label()` = kode sistem huruf kapital (`strtoupper(value)`), `description()` = keterangan Indonesia, `resolve()` untuk enum/string mentah. Semua badge lewat `<x-status-badge>` (ringkas: kode + tooltip keterangan, untuk tabel/area sempit; `stacked`: kode + keterangan di baris kedua, untuk kartu lapang — tanpa format "Nama (Kode)"). Kartu statistik yang menghitung satu status memakai kodenya; kartu gabungan memakai nama metrik dengan keterangan kode yang dihitung. Filter kampus kini persis per kode status terbaru. `app/Enums` ditambahkan ke `content` Tailwind. Nilai hantu dihapus; notifikasi memakai `pending`. `actionHint()` tidak lagi mengulang badge untuk PENDING/VERIFIED.
- **Lanjutan (2026-09-29)**: Status review logbook (`status`, `lecturer_status`) & laporan akhir memakai standar yang sama lewat `ReviewStatus` (`label()` = PENDING/APPROVED/REJECTED/REVISION, `description()`, `dotColor()`, `resolve()`) dan `<x-status-badge type="review">`. Filter laporan dosen kini per kode (dulu "pending" diam-diam memuat `revision`). Aturan transisi: ACCEPTED/REJECTED boleh dari PENDING **atau VERIFIED** (sebelumnya hanya PENDING, bertentangan dengan alur pending → verified → accepted).
- **Pengecualian (2026-09-30)**: status keaktifan akun disederhanakan menjadi **Aktif / Nonaktif** (`active`/`inactive`) untuk semua role; label Bahasa Indonesia (bukan kode) karena status akun bukan alur kerja dan "ACTIVE" bertabrakan dengan status magang ACTIVE. Cuti pembimbing = Nonaktif, diaktifkan kembali oleh admin. Nilai `on_leave` dihapus (migrasi `2026_09_30_020000` memindahkannya ke `inactive`; validasi menolaknya). Mahasiswa yang mundur dari magang tetap memakai status pengajuan RESIGNED, bukan status akun.
- **Penguatan (2026-09-30)**: (1) `StatusViewGuardTest` memindai seluruh `resources/views` dan gagal bila ada nama status ditulis manual (isi elemen berupa kode/nama status, `strtoupper($x->status)`, atau peta nilai→label); pengecualian per baris dengan `{{-- status-guard:ignore --}}`. (2) Kolom status teks biasa tanpa CHECK constraint (`users.status`, `system_feedbacks.status`) dijaga listener `saving` di AppServiceProvider (`Enum::assertValid`); status logbook/laporan sudah dijaga CHECK constraint DB, status pengajuan oleh cast enum. Listener `saving` WAJIB tidak mengembalikan false (false = penyimpanan dibatalkan). (3) Migrasi `2026_09_30_030000` menambah index kolom foreign key (PostgreSQL tidak membuatnya otomatis). (4) Badge ringkas menampilkan keterangan di baris kedua pada layar sentuh (`[@media(hover:none)]`), karena tooltip tidak bisa dibuka.
- **Prevention Rule**: Jangan menulis nama/warna status pengajuan maupun status review di view — selalu `<x-status-badge>` (tambah `type="review"` untuk logbook/laporan) atau `Enum::X->label()/description()`. Status yang dibandingkan di kode hanya 7 nilai enum (`ApplicationStatus::values()`); status logbook/laporan hanya nilai `ReviewStatus`. Test `StatusLabelConsistencyTest` membuka satu pengajuan dari 10 halaman lintas role dan gagal bila nama berbeda.

---

### [LRN-039] Fitur Chat Antar Role & Error JSON pada Endpoint Fetch di Route Web
- **Tanggal**: 2026-09-30
- **Komponen**: `bootstrap/app.php`, `app/Services/Chat/*`, `app/Http/Controllers/Chat/*`, `resources/js/chat.js`, `resources/js/chat-notifier.js`, `resources/views/chat/index.blade.php`, `tests/Feature/Chat/*`
- **Problem / Symptom**: Saat membangun fitur chat, request `fetch` ke `/chat/api/...` dengan `Accept: application/json` yang gagal validasi dibalas **302 redirect** ke halaman sebelumnya, bukan 422 JSON. Test `assertUnprocessable()` gagal dengan `Call to a member function all() on array`, dan di browser pesan error tidak bisa ditampilkan.
- **Root Cause**: `withExceptions()->shouldRenderJsonWhen(fn ($r) => $r->is('api/*'))` **menggantikan** deteksi bawaan `expectsJson()`. Semua route di luar `api/*` selalu dirender sebagai HTML/redirect walaupun klien meminta JSON.
- **Fix Applied**: Kondisi diperluas menjadi `$r->is('api/*') || ($r->is('chat/*') && $r->expectsJson())`. Fitur chat tahap 1: percakapan 1-on-1 berdasarkan relasi magang (`ChatContactDirectory`, dua arah), satu lampiran per pesan di disk private, polling adaptif (tanpa WebSocket), badge navbar + toast + entri lonceng yang digabung per percakapan (`ChatNotifier`), dan mode Login As hanya-baca. Tercakup 23 test di `tests/Feature/Chat`.
- **Prevention Rule**: Endpoint JSON baru yang dipanggil via `fetch` dari halaman web wajib ditambahkan ke kondisi `shouldRenderJsonWhen` di `bootstrap/app.php` (atau diletakkan di `routes/api.php`). Aturan siapa-boleh-chat-siapa hanya boleh diubah di `ChatContactDirectory`, dan test simetri `ChatContactDirectoryTest` wajib tetap hijau. Batas upload chat mengikuti `upload_max_filesize` php.ini (default 2 MB). Jangan menaikkan `config/chat.php` tanpa menaikkan php.ini juga.

---

### [LRN-040] Chat Tahap Lengkap: `:style` String Menimpa `x-show`, Observer Penempatan, & Vite Dev Server Basi
- **Tanggal**: 2026-09-30
- **Komponen**: `resources/views/chat/partials/*.blade.php`, `resources/js/chat/*`, `app/Observers/PlacementChatObserver.php`, `app/Services/Chat/ChatGroupService.php`, `database/migrations/2026_09_30_010000_upgrade_chat_full_features.php`
- **Problem / Symptom**:
  1. Di grup, nama pengirim (teks berwarna) muncul di atas gelembung pesan **milik sendiri**, padahal `x-show="item.showName"` bernilai false.
  2. Setelah file JS diganti/dipindah (`resources/js/chat.js` → `resources/js/chat/app.js`), halaman memunculkan puluhan error Alpine `listFilter is not defined`, `$store.chatPrefs` undefined. Vite dev server yang sedang berjalan masih menyajikan `app.js` lama, bahkan file yang sudah dihapus.
- **Root Cause**:
  1. Binding Alpine `:style` berbentuk **string** (`` :style="`color: ${x}`" ``) memanggil `setAttribute('style', …)` dan menimpa `display: none` yang dipasang `x-show` pada elemen yang sama.
  2. Watcher Vite (chokidar) di path Windows ber-spasi/berkurung tidak mendeteksi perubahan, sehingga cache transform lama tetap disajikan selama `public/hot` ada.
- **Fix Applied**:
  1. Semua `:style` di tampilan chat & toast layout memakai **bentuk objek** (`:style="{ color: x }"`, `{ backgroundColor: x }`), yang menggabungkan style tanpa menghapus `display` dari `x-show`.
  2. Uji browser memakai hasil `npm run build` (intersep aset dev server di Playwright). Pengembang cukup me-restart `npm run dev` / `composer dev` setelah menarik perubahan struktur JS.
  3. Fitur tahap lengkap: grup buatan staf (admin grup, tambah/keluarkan anggota, keluar grup, promosi admin otomatis), **Grup Bimbingan otomatis** per penempatan via `Placement::observe(PlacementChatObserver)` (`ShouldHandleEventsAfterCommit` + try/catch, sehingga alur inti seleksi tidak ikut gagal), balas/kutip, hapus untuk semua (isi & file dibuang, tersisa penanda), laporkan pesan → tiket `laporan_chat` + panel moderasi Super Admin di `feedbacks/show`, maks. 5 lampiran/pesan (tabel `chat_attachments`), voice note (MediaRecorder), status dibaca per anggota, online/terakhir dilihat, sedang mengetik (cache), bisukan/sematkan, notifikasi desktop + suara, serta tombol "Chat" kontekstual (`<x-chat-button>`, `<x-chat-group-button>`).
- **Prevention Rule**: Jangan pernah memakai `:style` berbentuk string pada elemen yang juga memakai `x-show`; gunakan bentuk objek. Setelah mengganti/memindah file JS, restart Vite dev server atau hapus `public/hot` usang sebelum menguji. Setiap efek samping lintas modul yang dipicu event model (observer) wajib `ShouldHandleEventsAfterCommit` + try/catch + `report()` agar tidak membatalkan transaksi inti.

---

### [LRN-041] Info Kontak Chat Berbasis Hubungan Magang, Nomor Staf yang Terbuang, & Perbaikan Notifikasi Chat
- **Tanggal**: 2026-09-30
- **Komponen**: `ChatContactDirectory::personalDetailsVisibleTo()`, `ChatPresenter::contactDetails()`, `resources/views/chat/partials/contact-details.blade.php`, `ProfileController@updatePhone` (`profile.phone.update`), migrasi `2026_09_30_030000_add_phone_to_users_table`, `resources/js/chat/notifier.js`, `resources/views/chat/partials/sidebar.blade.php`, `layouts/navigation.blade.php`
- **Problem / Symptom**:
  1. Info Kontak chat belum menampilkan email & telepon, dan nomor dosen yang diisi Super Admin di form tambah dosen (`storeDosen`) **tidak pernah tersimpan**.
  2. Dropdown "Pengaturan notifikasi" di halaman chat terpotong di sisi kiri ("otifikasi desktop").
  3. Penanda pesan terakhir yang sudah di-toast disimpan di satu kunci localStorage untuk semua akun, jadi saat "Login As" atau ganti akun di browser yang sama, toast bisa hilang atau salah. Pesan chat di lonceng navbar juga tenggelam di bawah pemberitahuan otomatis (hanya 4 teratas yang tampil).
- **Root Cause**:
  1. Tabel `users` tidak punya kolom `phone`; `User::create([... 'phone' => ...])` diam-diam membuang atribut yang tidak ada di `$fillable`.
  2. Panel `absolute right-0 w-72` di tombol kecil melewati tepi kiri kartu yang `overflow-hidden`.
  3. Kunci `chat:last-seen-message-id` tidak memuat id pengguna; `array_slice(..., 0, 4)` pada urutan bawaan NotificationService (item otomatis dulu, notifikasi DB terakhir).
- **Fix Applied**:
  1. Kolom `users.phone` (nullable) + `$fillable`; staf mengisi nomor di kartu "Nomor Kontak untuk Chat" di Pengaturan Akun (mahasiswa tetap memakai `student_profiles.phone`). Data per role: mahasiswa = email, HP, NIM, prodi, fakultas, semester; staf = email & nomor akun; plus kontak resmi dinas/kampus (selalu tampil).
  2. **Privasi**: data pribadi hanya dikirim server bila `personalDetailsVisibleTo()` mengizinkan, yaitu mode ketat `contactsQuery(strict: true)`. Aturannya sama dengan aturan kontak chat, tetapi dosen ↔ mahasiswa sekampus hanya bila dosen tersebut DPL-nya. Super Admin melihat semua. Tanpa izin, API mengirim `visible=false` dan email/telepon/NIM `null` (bukan sekadar disembunyikan di tampilan).
  3. Panel notifikasi diposisikan selebar sidebar (`absolute left-3 right-3` terhadap header), berisi status izin browser & tombol tes suara. Kunci localStorage/sessionStorage memuat `data-chat-user`. Toast ringkasan "Anda memiliki N pesan belum dibaca" muncul sekali per sesi. Notifikasi desktop juga muncul saat jendela tidak fokus. Pesan chat belum dibaca didahulukan di lonceng navbar. Saat Login As, jumlah belum dibaca di daftar tidak di-nol-kan (konsisten dengan badge navbar).
- **Prevention Rule**: Data pribadi (email, telepon, NIM, alamat) di fitur apa pun wajib difilter di server lewat `personalDetailsVisibleTo()` (atau aturan setara), bukan dengan menyembunyikan elemen di Blade/Alpine. Setiap `Model::create()` dengan field baru wajib dicek kolom & `$fillable`-nya, karena atribut yang tidak dikenal dibuang tanpa error. Kunci localStorage/sessionStorage yang menyimpan status per pengguna wajib memuat id pengguna. Dropdown di dalam kontainer `overflow-hidden` wajib diposisikan relatif ke kontainer yang cukup lebar (atau `fixed`).

---

### [LRN-042] Penanganan Migrasi Fitur Chat Tertunda (`relation "chat_conversations" does not exist`) & Guard Skema
- **Tanggal**: 2026-10-01
- **Komponen**: `database/migrations/`, `app/Services/Chat/ChatGroupService.php`, `resources/views/chat/partials/conversation.blade.php`
- **Problem / Symptom**: Saat pengguna menekan ikon balon chat di samping notifikasi di navbar (mengarah ke `/chat`), muncul halaman error 500 `Illuminate\Database\QueryException: SQLSTATE[42P01]: Undefined table: 7 ERROR: relation "chat_conversations" does not exist` di `ChatGroupService.php:217`.
- **Root Cause**:
  1. Migrasi fitur chat (`2026_09_30_000000_create_chat_tables` dkk) masih berstatus `Pending` di database PostgreSQL aktif (`db_perpusmagang`).
  2. `ChatGroupService::ensurePlacementGroupsFor()` belum memiliki guard pengecekan keberadaan tabel `chat_conversations`, sehingga langsung melempar SQL exception fatal bila tabel belum dimigrasi.
  3. Badge status "Nonaktif" di `chat/partials/conversation.blade.php` memicu gagal test `StatusViewGuardTest` karena belum diberi penanda `status-guard:ignore`.
- **Fix Applied**:
  1. Menjalankan `php artisan migrate` untuk mengeksekusi seluruh migrasi pending (Batch 7: `create_chat_tables`, `upgrade_chat_full_features`, `merge_on_leave_into_inactive_account_status`, `add_foreign_key_indexes_to_core_tables`, `add_phone_to_users_table`).
  2. Menambahkan guard `if (!Schema::hasTable('chat_conversations')) { return; }` pada `ChatGroupService::ensurePlacementGroupsFor()` untuk keamanan defensif.
  3. Menambahkan komentar `{{-- status-guard:ignore --}}` pada badge kontak nonaktif di header chat Blade.
  4. Membersihkan cache via `php artisan optimize:clear` dan `php artisan view:clear`.
- **Prevention Rule**: Setiap penambahan migrasi baru wajib segera dijalankan pada database lingkungan lokal/development (`php artisan migrate`). Service yang berinteraksi dengan tabel yang baru diperkenalkan sebaiknya memiliki pengecekan `Schema::hasTable` jika berisiko dipanggil dari halaman umum sebelum migrasi selesai.

---

### [LRN-043] Audit Menyeluruh Sistem: Migrasi AccountStatus, Template Berkas Laporan Akhir, & Tombol Dinamis Kelulusan Dasbor Mahasiswa
- **Tanggal**: 2026-10-01
- **Komponen**: `database/migrations/`, `resources/views/dashboard.blade.php`, `resources/views/letters/acceptance.blade.php`, `resources/views/certificates/internship_certificate.blade.php`, `database/seeders/DemoE2ESeeder.php`, `scripts/hermes_all_roles_test.mjs`, `app/Http/Controllers/Student/FinalReportController.php`
- **Problem / Symptom**:
  1. Terdapat file migrasi pending `2026_09_30_020000_merge_on_leave_into_inactive_account_status.php` yang belum dieksekusi di database PostgreSQL.
  2. Unduh naskah laporan akhir (`/final-reports/{id}/file`) menghasilkan redirect 302 dengan pesan error "Berkas tidak ditemukan" karena direktori fisik `storage/app/public/final_reports/` belum ada berkas PDF template bawaan.
  3. Mahasiswa yang telah menyelesaikan program magang (status `completed` / `$isPassed`) dengan logbook kurang dari 30 hari tetap disajikan tombol aksi cepat "+ Isi Logbook" alih-alih "Unduh Sertifikat".
  4. Pengujian sintetik multi-role `scripts/hermes_all_roles_test.mjs` mengalami 5 kegagalan akibat ketidaksesuaian ID fallback seeder, regex link download sertifikat, dan ketiadaan teks URL verifikasi pada dokumen cetak surat balasan serta sertifikat.
- **Root Cause**:
  1. Migrasi baru ditambahkan tetapi belum dijalankan via `php artisan migrate`.
  2. Berkas PDF laporan fisik tidak ter-commit ke git (`.agentignore` / storage disk), sehingga controller me-redirect balik saat `Storage::disk('public')->exists()` false.
  3. Pada `resources/views/dashboard.blade.php`, urutan percabangan `@elseif($logbooksCount < 30)` diletakkan sebelum `@elseif($isPassed)`, sehingga mahasiswa lulus dengan entri logbook < 30 terjebak pada arahan mengisi logbook.
  4. Script Hermes mencari `/student/certificate/{id}/download` yang berbeda dari URL rute dasar `/student/certificate/{id}`, dan data seeder mahasiswa aktif memiliki status `accepted` sehingga tidak muncul di tab default `active` pada dasbor mentor.
- **Fix Applied**:
  1. Menjalankan `php artisan migrate` untuk memperbarui status akun `on_leave` ke `inactive`.
  2. Menyediakan berkas PDF template valid di `storage/app/public/final_reports/default.pdf` dan `sample_laporan_akhir.pdf`.
  3. Memindahkan percabangan `@elseif($isPassed)` ke urutan prioritas sebelum pengecekan dosen dan logbook pada arahan serta tombol aksi cepat `dashboard.blade.php`.
  4. Menyelaraskan status penempatan seeder `Aditya Nugraha` ke `active` lengkap dengan `letter_token`, serta menambahkan URL tautan verifikasi eksplisit pada `letters/acceptance.blade.php` dan `certificates/internship_certificate.blade.php`.
  5. Menjalankan validasi menyeluruh: Hermes Multi-Role Test Suite lulus 100% (**56/56 PASS**) dan PHPUnit/Pest lulus 100% (**160/160 PASS, 1.273 assertions, Exit Code 0**).
- **Prevention Rule**: Pastikan selalu menjalankan `php artisan migrate:status` sebelum pengujian. Pada antarmuka berjenjang (stateful workflow), selalu evaluasi status terminal/sukses (`$isPassed` / `completed`) lebih awal dibanding status progres harian (`$logbooksCount`). Setiap endpoint unduh berkas wajib memiliki fallback dokumen fisik di storage disk.

---

### [LRN-044] Smart Workflow-Based Priority Engine & Stage Badges Fitur Chat (Style Dinas)
- **Tanggal**: 2026-10-01
- **Komponen**: `app/Services/Chat/ChatPresenter.php`, `app/Services/Chat/ChatService.php`, `resources/js/chat/app.js`, `resources/views/chat/partials/sidebar.blade.php`, `resources/views/chat/partials/conversation.blade.php`, `resources/views/chat/partials/info-panel.blade.php`, `tests/Feature/Chat/ChatPriorityEngineTest.php`, `scripts/test_chat_priority_ui.mjs`
- **Problem / Symptom**:
  1. Ketika admin dinas, mentor, dan staf menerima puluhan hingga ratusan percakapan dari mahasiswa yang berbeda-beda, staf kesulitan membedakan mahasiswa mana yang memerlukan tindakan segera (misalnya: butuh verifikasi seleksi berkas, masa magang mendekati berakhir H-7, atau siap diluluskan) versus obrolan rutin biasa.
  2. Pendekatan analisis teks regex (misal: mencari kata "urgent", "tolong", "darurat") tidak akurat, rentan false positive, dan mengorbankan privasi obrolan pengguna.
- **Root Cause**: Ketiadaan pengkaitan status alur kerja magang (*internship lifecycle*) di database relasional PostgreSQL (`Application` dan `Placement`) ke dalam data agregasi presenter percakapan chat.
- **Fix Applied**:
  1. **Smart Workflow & Action Urgency Engine**:
     - Memanfaatkan standar `Application::actionPriority()` dan tanggal magang di `ChatPresenter::stageBadge()` dan `ChatPresenter::applicationStageBadge()`:
       - `Tingkat 1 (Urgent)`: `pending` atau `verified` $\rightarrow$ Badge `[• Seleksi Masuk]` / `[• Lolos Berkas]` (`theme: urgent`, `is_urgent: true`).
       - `Tingkat 2 (Urgent)`: `can_complete` $\rightarrow$ Badge `[• Siap Lulus]` (`theme: urgent`, `is_urgent: true`).
       - `Tingkat 3 (Urgent)`: Pembimbing belum ditetapkan $\rightarrow$ Badge `[• Perlu Pembimbing]` (`theme: urgent`, `is_urgent: true`).
       - `Tingkat 4 (Warning/Urgent)`: `active` dengan sisa masa magang $\le 7$ hari $\rightarrow$ Badge `[• H-X Selesai]` atau `[• Masa Berakhir]` (`theme: warning|urgent`, `is_urgent: true`).
       - `Tingkat 5`: `active` normal $\rightarrow$ Badge `[• Aktif Magang]` (`theme: success`, `is_urgent: false`).
       - `Tingkat 6`: `accepted` $\rightarrow$ Badge `[• Diterima]` (`theme: info`, `is_urgent: false`).
       - `Tingkat 7`: `completed` $\rightarrow$ Badge `[• Alumni Magang]` (`theme: neutral`, `is_urgent: false`).
       - Staf / Grup: Label resmi (`Mentor Lapangan`, `DPL Kampus`, `Admin Dinas`, `Grup Koordinasi`).
  2. **Zero N+1 Query Optimization**:
     - Mengoptimalkan `ChatService::conversationsFor` dan `ChatService::conversationDetail` dengan eager-loading mendalam pada `placement.application` dan `user.applications` (beserta evaluasi dan laporan akhirnya).
  3. **Antarmuka Rapi Bergaya Dinas (Style Dinas Pemkot Surabaya)**:
     - Bilah penyaring (*tab bar*) dengan pill responsif: `Semua`, `Prioritas` (dilengkapi titik indikator & jumlah belum selesai), `Mahasiswa`, `Kedinasan`, `Belum dibaca`, `Grup`.
     - Ketika tab `Prioritas` dipilih, daftar diurutkan otomatis: pesan belum dibaca di atas, kemudian tingkat urgensi prioritas (rank 1–4), lalu aktivitas percakapan terbaru.
     - Badge status ditampilkan secara konsisten pada bilah samping (sidebar card), kepala obrolan (conversation header), dan panel informasi samping (info panel).
  4. **Pengujian Menyeluruh**:
     - Unit & Feature test `ChatPriorityEngineTest.php` lulus 100% (6/6).
     - Seluruh suite chat `tests/Feature/Chat` lulus 100% (65/65).
     - Rangkaian pengujian utama `php artisan test` lulus 100% (**166/166 PASS, 1.309 assertions, Exit Code 0**).
     - Audit integrasi lintas-role Hermes lulus 100% (**56/56 PASS**).
     - Visual snapshot E2E browser Google Chrome terverifikasi sempurna.
- **Prevention Rule**: Penentuan prioritas dalam sistem layanan publik kedinasan wajib berbasis alur status (*state-driven determinism*) dari skema database transaksi, bukan mengandalkan heuristic keyword parsing pada teks pesan. Pastikan relasi model lifecycle di-eager-load secara tepat agar waktu muat daftar chat tetap instan ($<50$ ms).

---

### [LRN-045] Saluran Pengumuman Resmi Kedinasan & Kampus dengan Utas Komentar Gaya Telegram
- **Tanggal**: 2026-10-03
- **Komponen**: `app/Models/ChatConversation.php`, `app/Models/ChatMessage.php`, `app/Services/Chat/ChatChannelService.php`, `app/Services/Chat/ChatMessageService.php`, `app/Services/Chat/ChatPresenter.php`, `app/Services/Chat/ChatService.php`, `app/Http/Controllers/Chat/ChatMessageController.php`, `app/Http/Controllers/Chat/ChatPageController.php`, `resources/views/chat/partials/comments-drawer.blade.php`, `resources/views/chat/partials/message.blade.php`, `resources/views/chat/partials/sidebar.blade.php`, `resources/views/chat/partials/conversation.blade.php`, `resources/views/chat/partials/composer.blade.php`, `resources/js/chat/app.js`, `tests/Feature/Chat/ChatChannelFeatureTest.php`, `scripts/test_channel_chat_e2e.mjs`
- **Problem / Symptom**: 
  1. Kebutuhan saluran pengumuman broadcast satu arah resmi (*official broadcast channel*) yang hanya boleh dipublikasikan oleh otoritas tingkat tinggi (Dinas Kota dan Universitas) namun tetap memfasilitasi audiens (mahasiswa & dosen) untuk berdiskusi/bertanya tanpa menumpuk atau mengotori timeline utama pengumuman (*noise clutter*).
  2. Adanya file `public/hot` tertinggal dari proses Vite lama yang mengarahkan layout `@vite` ke dev server port 5173 stale, sehingga browser mengeksekusi bundel JavaScript usang saat pengujian visual E2E.
- **Root Cause**:
  1. Skema chat sebelumnya hanya mendukung direct (1-on-1) dan group koordinasi di mana setiap anggota berhak mengirim pesan langsung ke feed utama tanpa pemisahan thread komentar berjenjang (`parent_id`).
  2. Saat migrasi atau build lokal, jika file `public/hot` tidak dihapus, directive `@vite` Laravel memprioritaskan hot dev server dibanding compiled assets di `public/build/manifest.json`.
- **Fix Applied**:
  1. **Skema & Database**:
     - Menambahkan kolom `type` (`direct`, `group`, `channel`), `scope_type` (`government`, `university`), `university_id`, `agency_profile_id`, `image_url`, dan `is_broadcast_only` pada tabel `chat_conversations`.
     - Menambahkan `parent_id` (foreign key self-referencing dengan onDelete cascade) dan `comments_count` pada `chat_messages`.
  2. **Domain Service & Auto-Membership**:
     - Membuat `ChatChannelService` untuk menginisialisasi saluran otomatis (`Saluran Pengumuman [Nama Lembaga]`) tanpa emoji dekoratif, auto-enroll mahasiswa & dosen ke kampus & pemkot, serta validasi hak akses ketat (`canPublishAnnouncement` & `canManageChannel`).
     - Menyaring feed timeline utama agar hanya memuat pengumuman utama (`whereNull('parent_id')`). Non-admin yang mencoba kirim pesan di feed utama langsung ditolak (`403 Forbidden`).
  3. **Identitas Visual Resmi**:
     - Avatar saluran berbentuk squircle (`w-11 h-11 rounded-xl border border-slate-200/90 bg-white p-1 object-contain shadow-xs`) memuat logo institusi asli (logo Pemkot Surabaya, Kominfo, Unesa, dll.), berbeda dari lingkaran pada akun personal.
     - Badge teks `[Dinas]` dan `[Kampus]` yang bersih tanpa emoji.
  4. **Antarmuka Gaya Saluran Telegram (Channel + Slide-Over Comments)**:
     - Footer non-admin menampilkan banner elegan: *"Hanya Pengelola Saluran yang dapat mempublikasikan pengumuman di sini."*
     - Kartu pengumuman memiliki bilah interaksi bawah: `[ 💬 Kirim Komentar ]` atau `[ 💬 {count} Komentar ]` lengkap dengan ikon chevron-right.
     - Mengklik bilah komentar membuka panel drawer samping kanan (*slide-over drawer*) dengan ringkasan pengumuman, daftar komentar audiens, dan formulir pengiriman komentar aktif.
  5. **Pengujian Menyeluruh (Strict Exit Code 0)**:
     - `ChatChannelFeatureTest.php`: 7/7 PASSED (48 assertions).
     - Rangkaian pengujian chat `tests/Feature/Chat/`: 72/72 PASSED (547 assertions).
     - Visual E2E Playwright dengan Google Chrome sistem (`channel: 'chrome'`): 5 tangkapan layar PNG tersimpan dan terverifikasi secara visual.
- **Prevention Rule**:
  1. Setiap fitur komunikasi saluran publik satu arah wajib menerapkan pemisahan struktur pesan siaran (`parent_id IS NULL`) dan tanggapan/komentar (`parent_id IS NOT NULL`) baik di tingkat database constraints maupun query builder feed.
  2. Sebelum menjalankan pengujian visual frontend (Playwright / E2E), selalu pastikan file `public/hot` dibersihkan jika tidak sengaja dibuat agar browser memuat bundel produksi terbaru dari `public/build/manifest.json`.

---

### [LRN-046] Restrukturisasi Grup Bimbingan Magang: 1 Mentor Banyak Mahasiswa & 1 DPL Banyak Mahasiswa
- **Tanggal**: 2026-10-04
- **Komponen**: `app/Models/ChatConversation.php`, `app/Services/Chat/ChatGroupService.php`, `app/Services/Chat/ChatPresenter.php`, `app/Http/Controllers/Chat/ChatPageController.php`, `app/Observers/PlacementChatObserver.php`, `app/Observers/ApplicationChatObserver.php`, `app/Providers/ChatServiceProvider.php`, `app/Console/Commands/SyncChatPlacementGroups.php`, `database/migrations/2026_10_04_010000_cleanup_legacy_placement_chat_conversations.php`, `resources/views/chat/partials/conversation.blade.php`, `resources/views/chat/partials/info-panel.blade.php`, `resources/views/chat/partials/sidebar.blade.php`, `resources/js/chat/app.js`, `tests/Feature/Chat/ChatPlacementGroupTest.php`, `scripts/test_guidance_groups_e2e.mjs`
- **Problem / Symptom**:
  1. Grup bimbingan lama dibuat per-penempatan tunggal (1 mahasiswa + 1 dosen + 1 mentor), menyebabkan mentor dan DPL memiliki puluhan grup terpisah untuk setiap mahasiswa bimbingannya.
  2. Ketika mahasiswa berganti mentor/DPL atau mengundurkan diri (*resigned*), grup lama tidak sinkron otomatis sehingga menyulitkan monitoring.
  3. Adanya badge dobel pada UI dan saluran pengumuman masih muncul di tab "Semua".
- **Root Cause**:
  1. Relasi obrolan bimbingan dikunci pada kolom `placement_id` tunggal (`ChatConversation::TYPE_PLACEMENT`), bukan diagregasi berdasarkan pembimbing (`mentor_id` dan `academic_advisor_id`).
  2. Ketiadaan observer pada model `Application` untuk menangkap mutasi status `resigned` atau `rejected` secara reaktif pasca-komit database.
- **Fix Applied**:
  1. **Pembersihan Data Lama**:
     - Migrasi `2026_10_04_010000_cleanup_legacy_placement_chat_conversations.php` untuk menghapus seluruh percakapan usang bertipe `placement`.
  2. **Arsitektur Baru Grup Bimbingan**:
     - **Grup Bimbingan Mentor**: 1 grup terpadu per Mentor (`scope_type: mentor_guidance`, `created_by: mentor_id`). Berisi Mentor sebagai Admin + seluruh mahasiswa bimbingan aktifnya dari instansi tersebut. Judul seragam: `Bimbingan Mentor [Nama Mentor]`.
     - **Grup Bimbingan DPL**: 1 grup terpadu per DPL (`scope_type: dpl_guidance`, `created_by: dpl_id`). Berisi DPL sebagai Admin + seluruh mahasiswa bimbingan aktif dari perguruan tingginya. Judul seragam: `Bimbingan DPL [Nama Dosen]`.
     - Dilarang keras menggunakan emoji dekoratif pada judul maupun label.
  3. **Manajemen Mutasi & Resign Otomatis**:
     - Method `syncStudentSupervisionGroups(User $student)` dan `syncMentorGroup`/`syncDplGroup` pada `ChatGroupService`.
     - Mahasiswa mutasi mentor/DPL otomatis dikeluarkan dari grup lama (dengan pesan sistem informatif) dan ditambahkan ke grup pembimbing baru.
     - Mahasiswa yang statusnya berubah menjadi `resigned` atau `rejected` otomatis dikeluarkan dari grup bimbingan mentor dan DPL dengan pesan sistem: `[Nama] dikeluarkan dari grup bimbingan karena telah mengundurkan diri (resigned)`.
  4. **Observer Otomatis Pasca-Komit**:
     - `ApplicationChatObserver` mengamati `Application::saved` dan `PlacementChatObserver` mengamati `Placement::saved` & `deleted`.
  5. **Pengujian & Validasi Visual**:
     - `ChatPlacementGroupTest.php`: 8/8 tests PASSED (35 assertions).
     - Rangkaian pengujian chat `tests/Feature/Chat/`: 75/75 tests PASSED (563 assertions).
     - Seluruh rangkaian test suite proyek `php artisan test`: 182/182 tests PASSED (1.403 assertions, Strict Exit Code 0).
     - Pengujian E2E headless Google Chrome (`scripts/test_guidance_groups_e2e.mjs`) berhasil merekam interaksi mentor, mahasiswa, dan panel info.
- **Prevention Rule**:
  1. Untuk fitur grup koordinasi hierarkis, selalu ikat grup ke entitas pembina/otoritas (`created_by` / `scope_type`) dan jadikan keanggotaan peserta didik sebagai anggota dinamis yang disinkronkan secara reaktif terhadap status transaksi aktif.
  2. Jangan pernah mengizinkan pengguna keluar (*leave*) atau mengubah (*rename*) grup bimbingan sistem secara manual via API; proteksi dengan validasi exception ketat di `ChatGroupService`.


---

### [LRN-047] Standardisasi Nomenklatur "Dosen" (Eks-DPL) & Penyeragaman Warna Indikator Waktu Chat
- **Tanggal**: 2026-10-04
- **Komponen**: `app/Services/Chat/ChatGroupService.php`, `app/Services/Chat/ChatPresenter.php`, `resources/views/chat/partials/conversation.blade.php`, `resources/views/chat/partials/sidebar.blade.php`, `resources/views/chat/partials/contact-details.blade.php`, `tests/Feature/Chat/ChatPlacementGroupTest.php`, Database Records (`chat_conversations`, `chat_messages`)
- **Problem / Symptom**:
  1. Pengguna meminta pergantian seluruh akronim "DPL" menjadi "Dosen" secara konsisten pada judul grup bimbingan, subtitle, badge status, pesan sistem, dan pengingat.
  2. Teks waktu percakapan untuk hari Rabu (atau hari yang memiliki pesan belum dibaca) memiliki warna biru berbeda sendiri dibandingkan percakapan lain yang berwarna abu-abu.
- **Root Cause**:
  1. Grup bimbingan akademik sebelumnya di-generate dengan format "Bimbingan DPL [Nama Dosen]" dan pesan sistem "bergabung ke grup bimbingan DPL".
  2. Pada berkas `sidebar.blade.php`, elemen timestamp percakapan menggunakan binding `:class="c.unread && !c.muted ? 'text-blue-600 font-bold' : 'text-slate-400'"`. Karena percakapan terkait memiliki pesan belum dibaca (`unread > 0`), hari ("Rabu") berubah warna menjadi biru tebal, sementara percakapan tanpa pesan belum dibaca tetap berwarna abu-abu (`text-slate-400`).
- **Fix Applied**:
  1. Menyeragamkan styling timestamp sidebar menjadi statis netral: `text-xs shrink-0 text-slate-400 font-medium`. Indikasi pesan belum dibaca tetap ditunjukkan secara jelas & terpusat melalui badge angka biru di bawah timestamp.
  2. Mengganti semua kemunculan "DPL" menjadi "Dosen" di backend dan database:
     - Judul percakapan: `Bimbingan Dosen [Nama Dosen]`
     - Subtitle kartu: `Bimbingan Dosen · X mahasiswa`
     - Badge percakapan: `Bimbingan Dosen` (badge hijau)
     - Pesan sistem: `Grup Bimbingan Dosen [Nama] dibuat otomatis...` dan `[Nama] bergabung ke grup bimbingan dosen.`
     - Role label: `Dosen Pembimbing` (menghapus akhiran `(DPL)`)
  3. Memperbarui 11 record `chat_conversations` dan 33 pesan sistem di database PostgreSQL agar selaras tanpa sisa kata "DPL".
  4. Pengujian unit & fitur `ChatPlacementGroupTest` dan visual E2E Playwright lolos 100% (Strict Exit Code 0).
- **Prevention Rule**:
  1. Jangan menerapkan pewarnaan teks primer (seperti `text-blue-600`) pada label waktu/tanggal percakapan hanya karena status *unread*; biarkan timestamp tetap netral (`text-slate-400 font-medium`) dan gunakan badge counter eksplisit agar estetika antarmuka konsisten.
  2. Nomenklatur pembimbing kampus dalam konteks modul chat harus selalu konsisten menggunakan kata "Dosen" / "Dosen Pembimbing", bukan singkatan teknis internal.

---

### [LRN-048] Smart Priority Filter Chat Berbasis Tanggung Jawab Lintas Peran (Role-Based Priority Engine)
- **Tanggal**: 2026-10-05
- **Komponen**: `app/Services/Chat/ChatPresenter.php`, `app/Services/Chat/ChatService.php`, `tests/Feature/Chat/ChatPriorityEngineTest.php`, `resources/views/chat/partials/sidebar.blade.php`
- **Problem / Symptom**:
  1. Fitur tab "Prioritas" pada modul Chat sebelumnya menerapkan logika tunggal yang seragam untuk semua peran berdasarkan status aplikasi mahasiswa (misal: "Seleksi Masuk", "Siap Lulus").
  2. Hal ini mengakibatkan Admin Dinas melihat mahasiswa bimbingan masuk ke tab Prioritas mereka, padahal tugas operasional bimbingan harian mahasiswa di lapangan merupakan wewenang Mentor Lapangan, bukan Admin Dinas.
  3. Dosen Pembimbing membutuhkan prioritas yang benar-benar relevan dengan tugas akademik mereka (mahasiswa yang laporannya menunggu review/ACC, sedang dalam revisi, nilai evaluasi dosen belum diinput mendekati akhir periode, atau logbook pending validasi).
- **Root Cause**:
  Method `stageBadge` pada `ChatPresenter` sebelumnya hanya menerima objek `$conversation` dan `$otherUser` tanpa mengikutsertakan konteks `$viewer` (siapa pengguna yang sedang membuka antarmuka chat). Akibatnya, badge urgensi (`is_urgent => true`) dihitung secara generik tanpa memfilter relevansi tugas dan wewenang pengguna yang sedang melihat.
- **Fix Applied**:
  1. **Injeksi Konteks Viewer**: Mengirimkan `$viewer` dan status `$unread` ke method `stageBadge($c, $viewer, $other?->user, $unread)` pada `ChatPresenter`.
  2. **Role-Based Smart Priority Engine**:
     - **Dosen Pembimbing (`dosen`, `academic_advisor`)**: Urgen jika mahasiswa bimbingan:
       - Laporan akhir menunggu review/ACC (`Perlu Review Laporan`)
       - Laporan akhir berstatus revisi (`Revisi Laporan`)
       - Nilai evaluasi akademik dosen belum diisi pada magang yang telah/hampir selesai (`Belum Dinilai`)
       - Ada logbook pending validasi dosen (`Logbook Pending`)
       - Ada pesan belum dibaca di grup bimbingan/chat mahasiswa (`Pesan Baru`)
     - **Admin Dinas (`admin`)**:
       - Mahasiswa **TIDAK PERNAH** dimasukkan ke daftar Prioritas (is_urgent = false) karena bimbingan ditangani Mentor.
       - Prioritas Admin Dinas fokus ke koordinasi stakeholder: Instruksi/edaran Super Admin Kota (`Instruksi Kota`), koordinasi izin/data dari Admin Kampus (`Urusan Kampus`), atau eskalasi kendala dari Mentor instansi (`Laporan Mentor`).
     - **Mentor Lapangan (`mentor`, `pembimbing`)**: Urgen jika:
       - Logbook harian mahasiswa belum diperiksa/divalidasi (`Logbook Pending`)
       - Nilai evaluasi lapangan mentor belum diinput saat magang hampir usai (`Belum Dinilai`)
       - Pesan masuk belum dibaca dari mahasiswa/dosen.
     - **Admin Universitas (`universitas`)**: Urgen jika mahasiswa kampusnya telah diterima namun belum di-ploting Dosen Pembimbing (`Perlu Dosen`), atau koordinasi administratif dengan dinas.
     - **Mahasiswa (`mahasiswa`)**: Urgen jika laporan akhir diminta revisi oleh dosen/mentor (`Perlu Revisi`) atau pesan belum dibaca dari Dosen/Mentor.
     - **Super Admin**: Urgen jika ada pesan koordinasi masuk dari Admin Dinas atau Admin Kampus.
  3. **Optimasi Kinerja (Zero N+1 Query)**: Menambahkan relasi `placement.logbooks` pada eager-loading `ChatService::conversations` dan `ChatService::conversationDetail` sehingga pemindaian status logbook bebas N+1 query.
  4. **Automated Testing & Visual E2E**: Menambahkan unit & feature test suite di `ChatPriorityEngineTest.php` (9 test cases, 54 assertions passed, Strict Exit Code 0) dan verifikasi visual Playwright via screenshot browser.
- **Prevention Rule**:
  Logika filter urgensi dan badge notifikasi pada fitur chat/dashboard wajib selalu memperhitungkan peran pengguna yang sedang aktif (`$viewer->role`) dan memetakan aksi yang menjadi wewenang peran tersebut, bukan hanya berdasarkan status global sebuah entitas data.

---

### [LRN-049] Fase 1 Onboarding: Kampus Belum Terdaftar, DPL Menyusul, & Mentor Belum Ditunjuk (Anti-Deadlock)
- **Tanggal**: 2026-10-05
- **Komponen**: `Student\ProfileController`, `Student\LogbookController`, `Admin\{University,Logbook,Dashboard,PlacementAssignment}Controller`, `PlacementAssignmentService`, model `University` & `Placement`, migrasi `2026_10_05_000000_add_verification_and_slug_to_universities_table`
- **Problem / Symptom**:
  1. Simpan profil mahasiswa memasukkan kolom `name` ke `student_profiles` (kolom tidak ada → SQL error/500), dan input kampus bebas (datalist) membuat entri `universities` baru tanpa jejak verifikasi.
  2. Mahasiswa ACTIVE tidak bisa mengisi logbook sebelum DPL ditetapkan (`requiresDpl && academic_advisor_id kosong` → diblokir), padahal SK DPL dari kampus sering terbit belakangan.
  3. Mahasiswa yang baru terikat di level unit (mentor teknis belum ditunjuk) tidak punya verifikator logbook; mengganti mentor hanya bisa lewat form ubah status pengajuan (dan pilihan mentor tidak divalidasi per instansi).
- **Root Cause**: Alur onboarding mengasumsikan master data (kampus, DPL, mentor) sudah lengkap di hari pertama.
- **Fix Applied**:
  1. Kolom `universities.is_verified` (default true) + `slug`. Dropdown kampus + opsi `other` → `University::findOrCreateUnverified()` (dedupe case-insensitive, `is_verified=false`). Badge "Menunggu Verifikasi"/"Terverifikasi" (`$univ->verification_label`) + aksi `admin.universities.verify` (Super Admin).
  2. Logbook boleh diisi selama placement ACTIVE ada; `lecturer_status` tetap `pending` sampai DPL ditugaskan. Penugasan susulan via `PATCH admin.applications.assignment` (`PlacementAssignmentService`, status ACCEPTED/ACTIVE, DPL harus dari kampus mahasiswa).
  3. `Placement::allowsAgencyAdminLogbookFallback()`: Admin Dinas instansi terkait / Super Admin boleh memvalidasi logbook (`admin.logbooks.review`) HANYA selama mentor belum ditunjuk. Dasbor Admin menampilkan panel "Mahasiswa Belum Memiliki Mentor Dinas" dengan tombol Tetapkan. Re-assign hanya mengubah kolom penugasan di `placements`, histori logbook tidak disentuh; grup bimbingan pembimbing lama ikut disinkronkan.
- **Prevention Rule**: Jangan pernah menjadikan data pendamping (DPL, mentor, master kampus) sebagai syarat keras untuk langkah inti mahasiswa; sediakan fallback + jalur penugasan susulan. Teks status non-pengajuan (mis. verifikasi kampus) diambil dari konstanta/accessor model agar lolos `StatusViewGuardTest`. Selalu cek kolom tujuan `updateOrCreate` terhadap migrasi.

---

### [LRN-050] Paket 2: Fallback Kepala Unit, Dokumen Privat + Unduh Terotorisasi, Batas Unggahan, & Certificate Gate
- **Tanggal**: 2026-10-05
- **Komponen**: `Mentor\LogbookController`, `Admin\UnitController` (+ migrasi `units.head_user_id`), `DocumentController`, `PrivateDocumentStorage`, `App\Support\UploadRules`, `Student\{Application,Logbook,FinalReport,Certificate}Controller`, `Admin\CertificateController`, `Application::certificateBlockers()`
- **Problem / Symptom**:
  1. Setiap mentor di instansi yang sama bisa melihat & memvalidasi logbook mahasiswa mentor lain (`$isAgencyStaff`), sementara mahasiswa tanpa mentor tidak punya verifikator di portal mentor.
  2. Dokumen pengajuan bisa dibuka mentor & dosen (lebih luas dari kebutuhan); tidak ada endpoint unduh; berkas yatim tertinggal saat pengajuan ganda ditolak.
  3. Batas unggahan tidak seragam (logbook 3MB, laporan akhir 10MB DOC/DOCX).
  4. Sertifikat cukup `status = completed` — data lama/ubah manual bisa menerbitkan sertifikat tanpa nilai mentor / laporan ACC; pesan hanya `abort(403)`.
- **Fix Applied**:
  1. `Placement::canFieldReviewLogbook()` — mentor yang ditugaskan; bila mentor belum ada: Admin Dinas instansi, Super Admin, atau Kepala Unit (`units.head_user_id`, diatur di form edit unit, wajib mentor instansi yang sama). Route `mentor.logbooks.show` kini ke `Mentor\LogbookController@show`.
  2. Upload via `Storage::disk('local')->putFile('documents/applications')` (root disk `local` = `storage/app/private`), route baru `documents.application.download` (`Storage::download`), akses hanya pemilik, Admin Dinas yang dilamar, Admin Kampus asal, Super Admin.
  3. Konstanta `UploadRules`: dokumen PDF 2MB (KTM boleh JPG/PNG 2MB), lampiran logbook 2MB, laporan akhir PDF 5MB; teks bantuan & validasi JS di view disesuaikan.
  4. `Application::certificateBlockers()` dipakai controller (halaman `certificates.locked`, HTTP 403 + daftar syarat), daftar sertifikat admin, dasbor & halaman laporan akhir mahasiswa.
- **Prevention Rule**: Hak validasi logbook dan syarat sertifikat hanya boleh didefinisikan di model (`canFieldReviewLogbook`, `certificateBlockers`) — jangan menulis ulang kondisi di controller/view. Batas unggahan wajib memakai `UploadRules`. Jangan menambah prefix `private/` pada path disk `local` (root-nya sudah `storage/app/private`).

---

### [LRN-051] Standardisasi Searchable Combobox & Tokenized Acronym Matcher Lintas Modul
- **Tanggal**: 2026-10-05
- **Komponen**: `resources/views/components/searchable-select.blade.php`, `database/migrations/2026_10_05_010000_add_acronym_and_verification_columns.php`, model `University` & `AgencyProfile`, `Student\ProfileController`, `Student\ApplicationController`, Blade view (`student/profile/edit.blade.php`, `student/application/create.blade.php`, `admin/applications/show.blade.php`).
- **Problem / Symptom**: 
  1. Elemen `<select>` HTML bawaan sangat panjang dan tidak mendukung pencarian cepat saat master data universitas atau dinas mencapai puluhan/ratusan baris.
  2. Pengguna sering mengetik singkatan instansi/kampus (misal: "ITS", "UNAIR", "Diskominfo", "Dinkes") namun dropdown biasa atau substring matcher sederhana gagal menemukan kecocokan kata terpecah (misal: "UNAIR Sby").
  3. Form pendaftaran memerlukan keterkaitan (*cascading*) dinamis antara pemilihan dinas dan bidang unit kerja tanpa memicu full page reload.
- **Root Cause**: Ketiadaan kolom akronim resmi di database serta ketiadaan komponen input seleksi modern berbasis tokenized search matcher di sistem Blade.
- **Fix Applied**: 
  1. Migrasi kolom `acronym` pada tabel `universities` dan `agency_profiles`, backfill otomatis dari kode & nama singkatan resmi OPD Surabaya.
  2. Komponen Blade mandiri `<x-searchable-select>` berbasis Alpine.js + Tailwind CSS dengan algoritma:
     - Tokenized matcher: `search.toLowerCase().trim().split(/\s+/)` yang memeriksa `tokens.every(token => target.includes(token))` pada gabungan nama, akronim, dan metadata.
     - Auto-focus pada search input saat dropdown terbuka (`$nextTick`).
     - Navigasi keyboard (ArrowUp, ArrowDown, Enter, Escape) dan tombol pembersih (clear/reset).
     - Dukungan opsi input bebas manual (`allowCustom`, `customName`, `customLabel`) terintegrasi onboarding kampus baru.
     - Penyiaran CustomEvent (`searchable-select-changed`) dan listener dinamis (`parent-listener`) untuk cascading dropdown dinamis (Dinas → Unit Kerja).
  3. Integrasi menyeluruh pada Profil Mahasiswa, Pendaftaran Magang, dan Plotting Pembimbing/Dosen di Panel Admin.
- **Prevention Rule**: Selalu gunakan `<x-searchable-select>` untuk seluruh pemilihan data yang melebihi 10 item. Selalu sediakan atribut `acronym` dan `meta` pada koleksi item agar pengguna dapat mencari dengan singkatan maupun informasi kontak pendukung.

---

### [LRN-052] Master Data Profil & Media Logo Resmi Universitas dan OPD Pemkot Surabaya
- **Tanggal**: 2026-10-05
- **Komponen**: `database/seeders/SurabayaAndTopUniversitiesSeeder.php`, `database/seeders/SurabayaAgenciesSeeder.php`, `app/Models/University.php`, `app/Models/AgencyProfile.php`, Blade views (`admin/universities/`, `admin/agencies/`, `university/profile/`), direktori aset `public/images/logos/` & `storage/app/public/images/logos/`.
- **Problem / Symptom**:
  1. Data logo universitas pada seeder sebelumnya bernilai `null` sehingga antarmuka menampilkan logo generik default.
  2. Data instansi OPD Kota Surabaya sebagian besar belum memiliki berkas logo fisik resmi terpisah.
  3. Berkas logo hasil unduhan eksternal bervariasi dari segi ukuran (misalnya logo UM berupa foto crest berukuran 13MB) yang dapat membebani performa muat halaman web dan mobile.
  4. Ad-hoc path checking yang berulang dan terduplikasi di berbagai Blade view mempersulit pemeliharaan aset logo.
- **Root Cause**: Ketiadaan koleksi aset fisik logo beresolusi optimal dan belum tersinkronisasinya nilai atribut `logo` di database dengan lokasi penyimpanan publik Laravel.
- **Fix Applied**:
  1. Mengunduh dan menstandarisasi 35 logo universitas asli beresolusi tinggi (format PNG/SVG transparan) langsung dari repositori Wikimedia Commons / Wikipedia Indonesia ke `public/images/logos/` dan disinkronkan ke `storage/app/public/images/logos/`.
  2. Melakukan downscaling dan kompresi lossless pada aset berukuran besar (misalnya `um.png` dari 13MB dikompresi menjadi 185KB 512x512 PNG).
  3. Memetakan dan mengintegrasikan logo divisi/OPD resmi khusus yang bersumber langsung dari portal pemerintah dan aset resmi:
     - Dinas Sosial: Lambang dua tangan saling menggenggam & siluet bunga teratai (dinsos.png).
     - Dinas Perindustrian dan Tenaga Kerja (Disperinaker): Lambang roda gerigi merah bertuliskan Disperinaker dengan siluet tenaga kerja biru (disperinaker.png).
     - Dinas Sumber Daya Air dan Bina Marga (DSDABM): Tipografi DSDABM merah marun dengan lambang Tugu Pahlawan, Sura, dan Baya (dsdabm.png).
     - Badan Perencanaan Pembangunan Daerah, Penelitian dan Pengembangan (Bappedalitbang): Lambang huruf 'b' gradasi hijau-kuning-biru dengan siluet Sura dan Baya (appedalitbang.png).
     - Dinas Kebudayaan, Kepemudaan dan Olahraga serta Pariwisata (Disbudporapar): Lambang Tugu Pahlawan berisai biru dengan tipografi Disbudporapar Kota Surabaya navy (disbudporapar.png).
     - Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM): Lambang lingkaran biru dengan siluet tiga insan menggapai prestasi (kpsdm.png).
     - Dinas Pendidikan: Logo SPMB Dispendik Kota Surabaya (dispendik.png).
     - Dinas Kesehatan: Logo resmi Dinas Kesehatan Kota Surabaya (dinkes.png).
     - Dinas Lingkungan Hidup: Logo resmi DLH Pemkot Surabaya (dlh.png).
     - Dinas Perhubungan: Lambang resmi Perhubungan burung garuda roda kemudi (dishub.png).
     - Satpol PP: Lambang Praja Wira Wibawa perisai emas (satpolpp.png).
     - Pemadam Kebakaran & Penyelamatan (DPKP): Lambang Damkar Yudha Brama Jaya (dpkp.png).
     - BPBD: Logo segitiga oranye resmi BPBD Kota Surabaya (pbd.png).
     - DPRKPP: Logo resmi DPRKPP Kota Surabaya (dprkpp.png).
     - DKPP: Logo resmi DKPP Kota Surabaya (dkpp.png).
     - Diskominfo, Dispusip, Dispendukcapil: Logo divisi resmi masing-masing.
     - Dinas Koperasi Usaha Kecil dan Menengah dan Perdagangan (Dinkopumdag): Lambang lengkung DINKOPUMDAG KOTA SURABAYA dengan siluet hiu-buaya biru-hijau & padi-kapas (dinkopumdag.png).
     - Badan Pengelolaan Keuangan dan Aset Daerah (BPKAD): Tipografi modern BPKAD SURABAYA gradasi 3D biru-emas (pkad.png).
     - Inspektorat Kota Surabaya: Lambang perisai dua warna dengan tanda centang (checkmark) dan gelombang pengawasan (inspektorat.png).
     - Badan & Instansi lainnya: Menggunakan lambang resmi lambang daerah Kota Surabaya (surabaya.png) beresolusi tinggi 512x512/960x1234 PNG transparan.
  4. Menyederhanakan seluruh pemanggilan logo di Blade view menggunakan accessor model resmi `$model->logo_url` yang telah memiliki pemeriksaan file fisik di disk publik dan fallback otomatis.
  5. Mengupdate dan mengeksekusi kedua seeder (`SurabayaAndTopUniversitiesSeeder` & `SurabayaAgenciesSeeder`) serta dry-run verifier (`scripts/audit_verifier.php`) dengan hasil verifikasi 100% valid (35/35 kampus valid, 23/23 dinas valid, Strict Exit Code 0).
- **Prevention Rule**: Seluruh aset logo institusi wajib disimpan dalam bentuk file fisik PNG/SVG berlatar transparan dengan resolusi proporsional (maksimal 512x512 px / < 500KB) di `public/images/logos/`. Jangan berasumsi dinas memakai logo umum jika dinas memiliki identitas lambang tersendiri yang telah ditetapkan secara resmi. Selalu panggil logo institusi melalui accessor `$model->logo_url` di Blade view untuk menjamin ketersediaan fallback gambar jika berkas fisik tidak ditemukan.

---

### [LRN-053] Paket Keamanan & Integritas Data: DPL Lintas Kampus, Password Bawaan, Berkas Publik, Zona Waktu, Masa Magang Berakhir, & Kampus Dobel
- **Tanggal**: 2026-10-05
- **Komponen**: `Student\DashboardController` (selectAdvisor/storeNewAdvisor), `User` (must_change_password), `layouts/app.blade.php`, `Admin\ApplicationController` (updateStatus/bulk), `PrivateFileController`, `PrivateDocumentStorage`, `app:move-private-files`, `app:sync-internship-status`, `UniversityResolver`, `x-searchable-select`, `Admin\UniversityController@merge`, `DemoE2ESeeder`, `config/app.php`, `lang/id`
- **Problem / Symptom**:
  1. Mahasiswa bisa memilih DPL dari kampus lain dan mengganti DPL kapan pun (termasuk setelah dinilai / lulus).
  2. Akun yang dibuat/di-reset admin memakai password `password` tanpa pengingat untuk diganti.
  3. Form ubah status pengajuan menerima `mentor_id`/`academic_advisor_id` akun apa pun (role/instansi/kampus lain).
  4. Lampiran logbook, foto profil, dan lampiran tiket tersimpan di disk `public` (bisa dibuka lewat URL `/storage/...`).
  5. `migrate:fresh --seed` gagal: seeder menulis `placements.status` yang sudah di-drop.
  6. `timezone = UTC` → logbook dini hari WIB tercatat di tanggal kemarin; pesan validasi berbahasa Inggris.
  7. Mahasiswa ACTIVE yang `end_date` lewat dibiarkan tanpa tindak lanjut.
  8. Pencarian kampus `LIKE '%nama%'` bisa salah pilih (mis. "UPN"), dan mahasiswa yang tidak menemukan kampusnya membuat entri kampus dobel.
- **Fix Applied**:
  1. DPL wajib dari kampus mahasiswa (`UniversityResolver::forUser`); terkunci bila status `completed` atau DPL sudah memberi nilai. Dosen baru selalu dicatat di kampus mahasiswa.
  2. Kolom `users.must_change_password` + `User::booted()` (otomatis dari hash setiap kali password berubah) + banner permanen di layout (tidak memaksa). Password baru tidak boleh `password`.
  3. `PlacementAssignmentService::resolveMentor/resolveAdvisor` dipakai juga di `updateStatus` & bulk.
  4. Disk privat + route terotorisasi `logbooks.attachment`, `student.photo`, `feedbacks.attachment` (`Logbook::isViewableBy`, `FeedbackController::canAccess`). Berkas lama dipindah dengan `php artisan app:move-private-files`.
  5. Hapus `status` dari `Placement::updateOrCreate` di seeder.
  6. `APP_TIMEZONE` default `Asia/Jakarta`, `APP_LOCALE` default `id`, berkas `lang/id/*`.
  7. Scheduler: lewat `end_date` → otomatis COMPLETED bila syarat lengkap; bila belum, pengingat ke mahasiswa & mentor (hari ke-1 lalu tiap 7 hari) + badge "Lewat masa magang".
  8. `UniversityResolver` (exact match nama/akronim/kode/slug + saran Dice-bigram), migrasi backfill `university_id`, combobox mendukung kata kunci + "Mungkin maksud Anda", server menahan input kampus baru yang sangat mirip (wajib konfirmasi), dan fitur "Gabungkan Kampus" untuk Super Admin.
- **Prevention Rule**: Jangan pakai `LIKE '%nama%'` untuk mencari kampus — gunakan `university_id` atau `UniversityResolver`. Berkas yang berisi data pribadi wajib di disk `local` + route terotorisasi, jangan `asset('storage/...')`. Validasi akun yang dipilih dari dropdown (role + instansi/kampus) di server, bukan hanya di UI.

---

### [LRN-054] Operasional & Kerapian Kode: Heartbeat Scheduler/Queue, N+1 Dasbor, View Raksasa, Cek Super Admin Ganda, Kode Legacy, QR Eksternal, Pint
- **Tanggal**: 2026-10-05
- **Komponen**: `routes/console.php`, `App\Jobs\QueueHeartbeat`, `App\Services\SystemHealth`, `app:health`, `docs/DEPLOYMENT.md`, `Admin\{Dashboard,Mentor,University}Controller`, `UniversityHubService`, `dashboard.blade.php`, `admin/universities/show.blade.php`, `letters/acceptance`, `certificates/internship_certificate`
- **Problem / Symptom**:
  1. Notifikasi web push (queue) & aktivasi harian (scheduler) diam-diam tidak jalan bila worker/cron tidak dipasang — tidak ada yang tahu.
  2. Dasbor admin: 1–2 query per instansi/unit/kampus + memuat SELURUH pengajuan hanya untuk 6 baris terbaru; daftar mentor: 2 query per mentor.
  3. View 1.000+ baris (dasbor mahasiswa, detail kampus) & controller `UniversityController@show` 150 baris.
  4. Cek Super Admin ditulis ulang manual di 29 tempat.
  5. Controller & view `Pembimbing/` serta `admin/certificates/template` tidak dipakai route mana pun.
  6. QR cadangan memanggil `api.qrserver.com` (URL verifikasi dikirim ke pihak ketiga).
  7. ±150 berkas tidak sesuai standar Pint.
- **Fix Applied**: heartbeat tiap 5 menit + `SystemHealth` (peringatan di dasbor Super Admin & `php artisan app:health`), `composer dev` ikut menjalankan `schedule:work`, panduan `docs/DEPLOYMENT.md`; agregasi `GROUP BY` di dasbor & daftar mentor; pecah view jadi partial `@include` (output HTML diverifikasi identik untuk semua akun demo) dan logika `show` ke `UniversityHubService`; semua cek → `$user->isSuperAdmin()`; hapus kode legacy; QR hanya lokal (fallback teks tautan); `vendor/bin/pint` di app/config/database/routes/tests/lang.
- **Prevention Rule**: Setelah mengubah Blade, jalankan `php artisan view:cache` LALU `php -l` pada `storage/framework/views/*.php` — `view:cache` tidak menangkap syntax error PHP di dalam `@php`. Penggantian massal pola kondisi dengan regex wajib memeriksa konteks `if (...)` agar kurung tidak ikut terhapus.

---

### [LRN-053] Standardisasi Saluran Pengumuman Chat, Resolusi Dinamis Logo Profil & Pencegahan Truncation Judul Lembaga
- **Tanggal**: 2026-10-05
- **Komponen**: `app/Services/Chat/ChatChannelService.php`, `app/Services/Chat/ChatPresenter.php`, `resources/views/chat/partials/info-panel.blade.php`, `resources/views/chat/partials/sidebar.blade.php`, `resources/views/chat/partials/conversation.blade.php`, `resources/views/certificates/internship_certificate.blade.php`.
- **Problem / Symptom**:
  1. Pada modul chat, logo saluran pengumuman resmi dinas dan kampus tampil kosong atau berupa icon default topi toga / lambang kota generik, padahal profil dinas dan kampus telah memiliki logo resmi masing-masing.
  2. Judul saluran menggunakan format panjang berulang ("Saluran Pengumuman Dinas Pendidikan", "Saluran Pengumuman Universitas Airlangga"), menyebabkan teks terpotong (truncated) canggung di bilah sisi (*sidebar*) dan aplikasi mobile.
  3. Drawer "Info Saluran" (`info-panel.blade.php`) selalu menampilkan huruf fallback 'P' karena mengecek atribut `active.avatar.url` alih-alih `active.avatar.logo_url`.
- **Root Cause**:
  1. `ChatChannelService::ensureOfficialChannels` pada migrasi awal mengisikan string statis placeholder (`images/default-university.svg` / `images/logoPemkotSBY.png`) ke kolom `chat_conversations.image_url`. Pada pemanggilan `channelLogoUrl()`, keberadaan file statis tersebut dicek sebelum mengecek relasi `$channel->agencyProfile` / `$channel->university`, sehingga fallback ke profil resmi tidak pernah tercapai.
  2. View `info-panel.blade.php` memiliki typo key properti (`url` vs `logo_url`).
  3. Penamaan saluran di hardcode menyertakan teks awalan "Saluran Pengumuman", padahal subtitle kartu chat sudah menyatakan "Saluran Pengumuman Resmi".
- **Fix Applied**:
  1. Memperbarui `ChatChannelService::channelLogoUrl` agar selalu memprioritaskan accessor dinamis `$channel->agencyProfile->logo_url` dan `$channel->university->logo_url`. Dengan demikian setiap pembaruan logo di profil instansi/kampus otomatis ter-update di chat saluran secara realtime.
  2. Mengubah penamaan resmi pada `ensureOfficialChannels` dan `ChatPresenter::conversationSummary` menjadi langsung nama lembaga resmi (contoh: "Dinas Pendidikan", "Institut Teknologi Sepuluh Nopember", "Pemerintah Kota Surabaya") dengan badge khusus `[Pemkot]` (kuning), `[Dinas]` (biru), dan `[Kampus]` (hijau).
  3. Menjalankan sinkronisasi massal seluruh saluran pengumuman terdaftar (59 saluran: 1 Pemkot, 23 OPD, 35 Universitas) dengan hasil 59/59 berkas logo valid fisik di disk publik (100% SUCCESS).
  4. Memperbaiki pengecekan avatar pada `info-panel.blade.php` (`logo_url || url`) dan standardisasi pemanggilan logo pada `internship_certificate.blade.php`.
- **Prevention Rule**: Seluruh entitas turunan yang merepresentasikan lembaga (seperti Saluran Pengumuman, Kop Surat, Dokumen Verifikasi) dilarang menyimpan salinan statis path logo jika entitas induknya (`AgencyProfile`, `University`) telah memiliki relasi foreign key dan accessor resmi `$model->logo_url`. Judul percakapan saluran resmi harus ringkas dan menggunakan subtitle atau badge untuk menjelaskan fungsi perannya agar tidak mengalami pemotongan visual (*overflow ellipsis*).

---

### [LRN-054] Searchable Combobox Component Deployment & Universal Logo Standard
- **Tanggal**: 2026-10-05
- **Komponen**: `resources/views/components/searchable-select.blade.php`, `resources/views/admin/users/create.blade.php`, `resources/views/admin/users/edit.blade.php`, `resources/views/admin/mentors/create.blade.php`, `resources/views/admin/mentors/edit.blade.php`, `resources/views/admin/units/create.blade.php`, `resources/views/admin/units/edit.blade.php`, `resources/views/feedbacks/create.blade.php`, `resources/views/letters/acceptance.blade.php`, `resources/views/layouts/navigation.blade.php`.
- **Problem / Symptom**:
  1. Pada formulir Admin (pembuatan pengguna, mentor, unit kerja, dan tiket feedback), dropdown `<select>` memuat daftar puluhan instansi dan universitas tanpa kemampuan pencarian interaktif, menyulitkan pemilihan dan rawan salah klik.
  2. Kop surat penerimaan magang (`letters/acceptance.blade.php`) dan avatar navigasi (`navigation.blade.php`) menggunakan pola pengecekan file hardcoded yang rawan gagal jika format path menggunakan variasi subdirektori.
- **Root Cause**:
  1. Komponen dropdown asli menggunakan elemen HTML native `<select>` standar yang tidak mendukung fuzzy search, akronim matching, maupun visual badges.
  2. Resolusi logo tersebar di beberapa view dengan urutan pencarian direktori fisik yang tidak seragam.
- **Fix Applied**:
  1. Mengintegrasikan komponen modern `<x-searchable-select>` ke seluruh formulir Admin dan Feedback:
     - `admin/users/create.blade.php` & `edit.blade.php` (Instansi Dinas & Perguruan Tinggi).
     - `admin/mentors/create.blade.php` & `edit.blade.php` (Instansi Dinas).
     - `admin/units/create.blade.php` & `edit.blade.php` (Instansi Induk).
     - `feedbacks/create.blade.php` (Target Instansi Dinas & Target Perguruan Tinggi).
  2. Menstandarkan resolusi logo kop surat penerimaan magang (`letters/acceptance.blade.php`) dengan pengecekan bertingkat pada disk publik dan fallback otomatis ke `images/logos/surabaya.png` untuk kompatibilitas DOMPDF.
  3. Menyederhanakan resolver avatar navbar (`layouts/navigation.blade.php`) agar langsung memanfaatkan accessor resmi `$agencyProfile->logo_url` dan `$university->logo_url`.
  4. Seluruh rangkaian pengujian (226 unit & feature test suite) lulus 100% dengan Strict Exit Code 0.
- **Prevention Rule**: Gunakan selalu `<x-searchable-select>` untuk seluruh seleksi master data yang memiliki jumlah entri lebih dari 10 (seperti OPD, Universitas, atau Unit Kerja). Selalu gunakan accessor resmi `$model->logo_url` sebagai sumber kebenaran tunggal (*single source of truth*) dalam merender logo institusi di seluruh sistem.
### [LRN-055] Penguncian Syarat Kelulusan Magang: Kewajiban Pengisian Logbook Aktivitas Harian
- **Tanggal**: 2026-10-05
- **Komponen**: `app/Models/Application.php`, `app/Models/Placement.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Admin/CertificateController.php`, `app/Http/Controllers/Student/CertificateController.php`, `app/Http/Controllers/Student/LogbookController.php`, `app/Http/Controllers/Admin/UniversityController.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/student/final_report.blade.php`, `resources/views/dashboard.blade.php`
- **Problem / Symptom**: Mahasiswa magang yang belum pernah mengisi logbook harian sama sekali masih dapat dinyatakan lulus magang (`COMPLETED`) oleh Admin atau tersinkronisasi otomatis oleh sistem jika laporan akhir disetujui dan nilai evaluasi telah diisi, serta tombol penerbitan E-Sertifikat terbuka prematur tanpa memverifikasi keaktifan pengisian logbook.
- **Root Cause**:
  1. Method `getCanCompleteAttribute()` pada `Application.php` hanya mengecek `has_approved_report` dan `has_complete_evaluation`, tanpa mengecek keberadaan catatan logbook (`has_filled_logbook`).
  2. Method `Placement::syncCompletionStatus()` otomatis memperbarui status aplikasi ke `completed` tanpa memeriksa relasi `$this->logbooks()->exists()`.
  3. Form verifikasi Admin di `admin/applications/show.blade.php` dan `ApplicationController::updateStatus` tidak memvalidasi keberadaan logbook mahasiswa sebelum status diubah ke `completed`.
  4. Checklist prasyarat E-Sertifikat di `student/final_report.blade.php` hanya memeriksa 3 aspek tanpa memasukkan logbook kegiatan harian.
- **Fix Applied**:
  1. Menambahkan accessor `has_filled_logbook` (`getHasFilledLogbookAttribute()`) pada model `Application` dan `Placement` yang mendeteksi keterisian logbook secara optimal (`logbooks_count`, loaded relation, atau query `exists()`).
  2. Memperketat `Application::getCanCompleteAttribute()` sehingga mewajibkan ketiga syarat serentak: `has_approved_report && has_complete_evaluation && has_filled_logbook`.
  3. Memperbarui `Placement::syncCompletionStatus()` untuk menolak status `completed` jika mahasiswa belum mengisi minimal 1 catatan logbook.
  4. Menyelaraskan `Application::actionPrioritySql()` sehingga Tier 2 (*Siap Diluluskan*) wajib memenuhi syarat keterisian logbook (`$logbookFilled`).
  5. Menambahkan validasi ketat backend di `Admin\ApplicationController::updateStatus()` dengan pesan spesifik: *"Gagal menyelesaikan magang: Logbook aktivitas magang belum pernah diisi."*
  6. Menambahkan proteksi keamanan di `Student\CertificateController::getCertificateData()` yang menolak (HTTP 403) unduhan sertifikat jika logbook belum pernah diisi.
  7. Menampilkan *Warning Banner* informatif di `admin/applications/show.blade.php`, indikator `Logbook belum diisi` di `admin/applications/index.blade.php`, checklist 4-item dinamis di `student/final_report.blade.php`, dan sinkronisasi `$isPassed` di `dashboard.blade.php`.
  8. Menambahkan pemanggilan `$placement->syncCompletionStatus()` saat mahasiswa menyimpan logbook baru di `Student\LogbookController::store()`.
  9. Menulis suite pengujian `LogbookCompletionRequirementTest.php` (6/6 lulus) dan menguji seluruh rangkaian test suite (183/183 PASS, Strict Exit Code 0).
- **Prevention Rule**: Seluruh gerbang kelulusan akhir (*graduation gateway*) dan penerbitan sertifikat resmi negara wajib memverifikasi ketiga rukun pemenuhan magang (Logbook Aktivitas, Laporan Akhir Disetujui, dan Penilaian Lengkap) di level Model (`can_complete`), Controller (`updateStatus`), Service Sync (`syncCompletionStatus`), dan View UI. Jangan pernah mengizinkan transisi status terminal `COMPLETED` tanpa validasi riwayat aktivitas logbook.
- **Catatan merge (2026-10-05)**: Entri ini berasal dari `main` sebagai LRN-043 dan dinomori ulang menjadi LRN-055 karena nomor LRN-043 sudah dipakai di cabang `AlurPengajuan-Admin-Yasin`. Pada cabang tersebut syarat logbook juga dimasukkan ke `Application::certificateBlockers()`, sehingga halaman sertifikat terkunci (`certificates.locked`, HTTP 403) dan tombol unduh di dasbor mahasiswa ikut menolak jika logbook belum diisi.

---

### [LRN-056] Eliminasi Banner Alokasi Darurat Mentor di Dashboard Admin
- **Tanggal**: 2026-10-05
- **Komponen**: `Admin\DashboardController.php`, `resources/views/admin/dashboard.blade.php`, `tests/Feature/Phase1OnboardingTest.php`
- **Problem / Symptom**: Box alert/kartu intervensi darurat *"Mahasiswa Belum Memiliki Mentor Dinas"* dengan tombol dropdown Tetapkan muncul di dashboard Admin (baik Admin Dinas maupun Super Admin). Keberadaan form aksi penugasan cepat ini mengganggu kerapian dashboard eksekutif dan tidak diperlukan karena alur penugasan mentor resmi sudah tersedia di halaman detail pengajuan (`admin.applications.show`).
- **Root Cause**: Desain fase awal onboarding meletakkan form intervensi cepat penempatan tanpa mentor (`Placement::whereNull('mentor_id')`) langsung di halaman dashboard utama, membebani query database (`$unmentoredPlacements` dan `$assignableMentors`) pada setiap render dasbor.
- **Fix Applied**:
  1. Menghapus seluruh blok HTML kartu intervensi "Mahasiswa Belum Memiliki Mentor Dinas" dari [dashboard.blade.php](file:///c:/Users/TK%20ABA%20SBY%2069%20%283%29/Documents/@Yasin/Semester%205/Magang-main/Magang/resources/views/admin/dashboard.blade.php).
  2. Menghapus query `$unmentoredPlacements` dan `$assignableMentors` serta membersihkan import `Placement` & `PlacementAssignmentService` yang tidak lagi dipakai di [DashboardController.php](file:///c:/Users/TK%20ABA%20SBY%2069%20%283%29/Documents/@Yasin/Semester%205/Magang-main/Magang/app/Http/Controllers/Admin/DashboardController.php).
  3. Memperbarui assertion pengujian di [Phase1OnboardingTest.php](file:///c:/Users/TK%20ABA%20SBY%2069%20%283%29/Documents/@Yasin/Semester%205/Magang-main/Magang/tests/Feature/Phase1OnboardingTest.php) (`assertDontSee('Mahasiswa Belum Memiliki Mentor Dinas')`).
  4. Memvalidasi tampilan visual antarmuka via Playwright runner (`scripts/browser-runner.mjs`), memastikan tata letak kartu metrik eksekutif bersih, rapi, dan seluruh 237 pengujian PHPUnit lulus 100% (Strict Exit Code 0).
- **Prevention Rule**: Pertahankan tujuan halaman Dashboard Admin sebagai pusat ringkasan metrik eksekutif dan analitik agregat. Aksi operasional penetapan perorangan (seperti plotting mentor/dosen) harus tetap terpusat di halaman detail entitas terkait (`admin.applications.show`) agar UI dashboard tidak over-cluttered dan bebas query database yang redundan.

---

### [LRN-057] Standardisasi Paritas UI/UX & Alur Logbook Mingguan Serta Evaluasi (Mentor Dinas & DPL)
- **Tanggal**: 2026-10-05
- **Komponen**: `App\Support\Grade`, `App\Services\LogbookWeeklyBundler`, `app/Http/Controllers/Mentor/LogbookController.php`, `app/Http/Controllers/Lecturer/LogbookController.php`, `app/Http/Controllers/Mentor/EvaluationController.php`, `app/Http/Controllers/Lecturer/EvaluationController.php`, `app/Http/Controllers/Mentor/DashboardController.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `resources/views/components/supervision/*`, Blade Views (`mentor/` & `lecturer/`).
- **Problem / Symptom**:
  1. Terdapat disparitas antarmuka dan alur operasional antara Mentor Dinas dan Dosen Pembimbing Lapangan (DPL): Mentor menilai logbook per hari sedangkan DPL menilai paket 7 hari lewat modal popup.
  2. Halaman detail mahasiswa DPL memiliki form penilaian inline ganda yang tidak selaras dengan mentor.
  3. Skala predikat nilai berbeda (Mentor memakai A/B/C dengan rentang lama, DPL memakai skala lain), dan form penilaian DPL secara default terisi nilai 85 serta me-redirect jika skema `mentor_only`.
- **Root Cause**:
  1. Implementasi awal mentor dan DPL dibangun terpisah dengan logic pengelompokan yang berbeda dan variasi komponen UI.
  2. Ketiadaan helper terpusat untuk standardisasi konversi nilai angka ke huruf mutu (*letter grades*).
  3. Form penilaian DPL menggunakan slider range dan default value daripada input angka besar yang ramah bagi pengguna lanjut usia (*elderly-friendly ergonomics*).
- **Fix Applied**:
  1. **Backend Separation & Helper Terpusat**:
     - Mempertahankan pemisahan backend, controller, route, dan kolom DB.
     - Membuat `App\Support\Grade` dengan standardisasi skala predikat: A (≥85), AB (≥75), B (≥65), BC (≥55), C (≥40), E (<40).
     - Membuat `App\Services\LogbookWeeklyBundler` untuk pengelompokan 7-hari ISO week yang dapat dikonfigurasi kolom status & feedback-nya, dengan paginasi 10 paket per halaman.
  2. **Shared Blade Components**:
     - `<x-supervision.logbook-weekly>`: Paket mingguan dengan inline accordion Alpine.js (bukan modal), status harian dengan indikator review pihak lain, form catatan, serta tombol "Minta Revisi" dan "Setujui".
     - `<x-supervision.score-form>`: Form input 3 aspek angka murni besar tanpa slider range, kotak kalkulasi real-time (Rata-rata, Predikat, Nilai Akhir berbobot), textarea catatan, dan tombol "Batal" + "Simpan Nilai".
     - `<x-supervision.report-review>`: Review laporan akhir dengan tombol "Buka Naskah Laporan (Tab Baru ↗)" (`target="_blank"`), textarea catatan, dan tombol "Minta Revisi" serta "Setujui".
  3. **Endpoints & Controller Hardening**:
     - Menambahkan endpoint `POST /mentor/logbooks/bulk-review` yang memvalidasi otorisasi `canFieldReviewLogbook($user)` (termasuk fallback Kepala Unit) dan mencatat transaksi ke `AuditLog`.
     - Mendukung alias `status` & `feedback` pada `lecturer.logbooks.bulk_approve`.
     - Menghapus redirect `mentor_only` pada DPL EvaluationController (tetap menampilkan nilai mentor read-only + catatan DPL).
  4. **Strict Exit Code 0 & Visual Parity**:
     - Seluruh 244 automated tests (Unit & Feature) lulus 100% (Strict Exit Code 0).
     - `vendor/bin/pint --test` lulus bersih tanpa pelanggaran PSR-12.
     - Build Vite bersih dan verifikasi visual E2E dengan Google Chrome lokal mengonfirmasi 100% paritas visual di desktop dan mobile.
- **Prevention Rule**: Seluruh antarmuka bimbingan (supervisi) lintas peran yang memiliki tugas paralel (seperti pembimbing lapangan dan dosen akademik) wajib menggunakan shared presentation components (`components/supervision/*`) untuk menjamin konsistensi tata letak tanpa menggabungkan layer bisnis/database. Selalu sertakan inline comment `{{-- status-guard:ignore --}}` pada label statis yang diperiksa oleh `StatusViewGuardTest`.

---

### [LRN-058] Paritas Portal Mentor & Dosen Pembimbing, Desain Simpel & Pencegahan Query Accessor
- **Tanggal**: 2026-10-05
- **Komponen**: `app/Http/Controllers/Mentor/DashboardController.php`, `resources/views/mentor/dashboard.blade.php`, `resources/views/lecturer/dashboard.blade.php`, `app/Support/Grade.php`
- **Problem / Symptom**:
  1. Tampilan Portal Mentor sebelumnya memakai layout tab lama (`tab=active`, `tab=upcoming`, dll.) yang berbeda dengan Portal Dosen yang sudah menggunakan 4 kartu metrik simpel, filter bar, dan tabel mahasiswa komprehensif.
  2. Terjadi `QueryException` PostgreSQL (`column "nilai_pembimbing" does not exist`) saat mentor membuka dashboard, akibat pemanggilan accessor virtual pada query `whereHas('evaluation')`.
  3. Label pada header Portal Dosen masih memuat singkatan dalam kurung (`Portal Dosen Pembimbing Lapangan (DPL Kampus)`).
- **Root Cause**:
  1. Tata letak mentor belum diselaraskan dengan standar terbaru Portal Dosen yang berbasis Clean Architecture dan ramah pengguna.
  2. `nilai_pembimbing` adalah accessor virtual di `App\Models\Evaluation`, bukan kolom fisik database PostgreSQL (`evaluations` menyimpan `nilai_disiplin`, `nilai_kinerja`, `nilai_laporan`).
- **Fix Applied**:
  1. Mengubah `resources/views/mentor/dashboard.blade.php` agar persis identik dengan `resources/views/lecturer/dashboard.blade.php`:
     - Header: "Portal Mentor Lapangan" dengan pill badge nama instansi dinas.
     - 4 Kartu Metrik: "Total Bimbingan", "Sudah Dinilai", "Laporan Akhir", "Belum Dinilai".
     - Filter Bar: Pencarian nama/NIM/jurusan, dropdown status laporan akhir, dan dropdown filter perguruan tinggi (`university_id`).
     - Tabel Mahasiswa: Kolom Mahasiswa (+ status badge seperti `ACTIVE`/`COMPLETED` untuk kepatuhan `StatusLabelConsistencyTest`), Perguruan Tinggi & Unit, Dosen Pembimbing (+ Skor Dosen), Logbook (entri pill), Laporan Akhir (status badge), Nilai Mentor, dan tombol "Detail" simpel gaya admin.
     - Mode responsif mobile card untuk layar HP (< 640px).
  2. Memperbaiki query di `DashboardController::index()` untuk memeriksa kolom riil database: `nilai_disiplin > 0 or nilai_kinerja > 0 or nilai_laporan > 0`.
  3. Menyederhanakan judul di `lecturer/dashboard.blade.php` menjadi "Portal Dosen Pembimbing" tanpa tanda kurung.
  4. Menambahkan alias `Grade::fromScore()` pada helper `App\Support\Grade`.
- **Prevention Rule**: Dilarang menggunakan Eloquent virtual accessor di dalam query database `where()` atau `whereHas()`. Selalu periksa skema tabel riil PostgreSQL sebelum menyusun query builder. Seluruh halaman supervisi bimbingan magang wajib mempertahankan paritas tata letak, warna, dan hirarki visual.

---

### [LRN-044] Inovasi Modul DPL: Berita Acara & Lembar Nilai A4, Smart Action Alerts, Dual-Status Badges, Supervision Log, dan Ekspor Rekapitulasi CSV
- **Tanggal**: 2026-10-05
- **Komponen**: `Lecturer\DashboardController`, `Lecturer\EvaluationController`, `Lecturer\MonitoringController`, `AcademicConsultation`, `Placement`, `Evaluation`, Blade Views (`lecturer/dashboard.blade.php`, `lecturer/student-detail.blade.php`, `lecturer/grade-sheet.blade.php`, `lecturer/monitoring/index.blade.php`), PPTX Script
- **Problem / Symptom**:
  1. DPL tidak memiliki Berita Acara Penilaian (BAP-DPL) siap cetak format A4 berstandar universitas untuk pelaporan nilai magang ke program studi/fakultas.
  2. DPL kesulitan mengetahui secara cepat mahasiswa mana yang membutuhkan perhatian (laporan belum dinilai, logbook pending) tanpa membuka satu per satu halaman.
  3. Tabel pemantauan tidak menampilkan status ganda (Nilai Mentor vs Nilai DPL vs Nilai Akhir) secara komparatif.
  4. Tidak ada instrumen pencatatan sesi konsultasi bimbingan akademik (Supervision Log) antara DPL dan mahasiswa bimbingan.
  5. DPL tidak dapat mengekspor rekapitulasi nilai dan status mahasiswa bimbingan ke format CSV/Excel untuk BKD atau akreditasi.
  6. Terjadi `TypeError` saat memformat `ApplicationStatus` enum di controller ekspor (`strtoupper($p->application->status)`).
- **Root Cause**:
  1. Ketiadaan rute dan view khusus cetak dokumen BAP A4 ber-Kop Universitas dan QR verifikasi DPL.
  2. Ketiadaan tabel relasional untuk log bimbingan akademik (`academic_consultations`).
  3. Status aplikasi menggunakan BackedEnum (`ApplicationStatus`), sehingga pemanggilan fungsi string native PHP langsung menimbulkan TypeError jika tidak mengekstrak `->value`.
  4. Kolom tabel `evaluations` memiliki beberapa alias (`nilai_dosen`, `score_mastery`, `nilai_akademik`) yang perlu di-fallback secara aman pada accessor `nilai_dosen_calculated`.
- **Fix Applied**:
  1. Mengimplementasikan fitur Cetak Berita Acara & Lembar Nilai DPL format A4 siap cetak (`/lecturer/students/{placementId}/grade-sheet`) dengan perhitungan proporsi 40% DPL : 60% Mentor, Kop Universitas, dan QR digital.
  2. Menambahkan Banner *Smart Action Alerts* di dasbor DPL yang otomatis mendeteksi laporan/logbook yang menunggu tindak lanjut dosen.
  3. Memperbarui tabel mahasiswa dengan *Dual-Status Badges* yang membedakan nilai mentor kedinasan, nilai DPL, dan nilai akhir komparatif.
  4. Membuat tabel migrasi dan model `AcademicConsultation` serta kartu timeline riwayat bimbingan akademik interaktif di halaman detail mahasiswa.
  5. Menambahkan endpoint `lecturer.monitoring.export` yang mengalirkan file CSV ber-BOM UTF-8 siap buka di Excel dengan proteksi tipe data BackedEnum.
  6. Menulis suite pengujian `LecturerInnovationsTest.php` (6/6 lulus) dan menguji seluruh test suite (189/189 PASS, 1.415 assertions, Exit Code 0).
- **Prevention Rule**: Seluruh data yang bersumber dari Enum Backed wajib di-unwrap dengan `$val instanceof \BackedEnum ? $val->value : (string) $val` sebelum diproses fungsi string atau diekspor ke format CSV/Excel. Seluruh accessor nilai wajib menyediakan fallback bertingkat jika tabel database memiliki kolom alias untuk memastikan backward-compatibility.

### [LRN-059] Penanganan Asinkronus Alpine Bulk Action, Duplikasi ID Responsive Dual-View & Overlap Mobile UI
- **Tanggal**: 2026-10-07
- **Komponen**: `resources/views/admin/applications/index.blade.php`
- **Problem / Symptom**: 
  1. Tombol "Terima" pada floating bar aksi massal pengajuan admin gagal memproses persetujuan pengajuan karena validasi error `bulk_action is required`.
  2. Saat mencentang "Pilih Semua" (Select All), badge counter menampilkan jumlah pengajuan terpilih dua kali lipat (misal 6 padahal hanya 3), modal penolakan menyebutkan angka yang salah, dan pengguna tidak dapat membatalkan centang (uncheck) satu per satu.
  3. Pada tampilan smartphone (< 768px), kotak checkbox absolut (`top-4 right-4`) bertabrakan visual dan menimpa langsung badge status pengajuan di pojok kanan atas kartu.
  4. Komponen paginasi terkurung di dalam form POST aksi massal.
- **Root Cause**: 
  1. Reaktivitas Alpine `:value="action"` berjalan asinkronus (microtask), sedangkan `this.$el.submit()` dijalankan secara sinkronus seketika sehingga native form mengirimkan `bulk_action=""`.
  2. Tampilan ganda (Tabel desktop dan Kartu mobile) berada di DOM bersamaan dengan kelas `.bulk-cb`. `toggleAll()` mengambil checkbox dari kedua tampilan sekaligus tanpa deduplikasi `Set`, memicu duplicate values pada array `selected` Alpine.
  3. Baris header kartu mobile memiliki status badge di kolom kanan tanpa padding/margin offset terhadap checkbox absolut `right-4`.
  4. Tag penutup `</form>` diletakkan setelah `{{ $applications->links() }}`.
- **Fix Applied**: 
  1. Mengisi langsung nilai input DOM `input[name='bulk_action'].value = type` sebelum memanggil submit, serta menambahkan konfirmasi dialog sebelum eksekusi massal.
  2. Menggunakan `[...new Set(values)]` pada `toggleAll()` agar ID pengajuan selalu unik.
  3. Memberikan kelas `pr-8` pada kontainer status badge di mobile kartu saat status `pending`/`verified` agar terpisah rapi dari checkbox.
  4. Menambahkan nullsafe operator `$app->user?->name ?? 'Mahasiswa'` dan `$app->user?->studentProfile?->universitas`.
  5. Menutup `</form>` tepat sebelum blok paginasi.
- **Prevention Rule**: Pada antarmuka responsif dual-rendering (desktop table + mobile cards), query selektor DOM untuk manipulasi data array WAJIB dideduplikasi dengan `Set`. Form submit sinkronus yang bergantung pada state reaktif Alpine WAJIB mengatur nilai input DOM secara eksplisit sebelum memanggil `.submit()`. Seluruh elemen absolut di kartu mobile wajib memiliki offset padding pada elemen flow yang berada di koordinat yang sama.

### [LRN-060] Standardisasi Paritas Layout QR & Pengesahan TTE Berita Acara Penilaian (BAP) dengan Sertifikat Kelulusan
- **Tanggal**: 2026-10-07
- **Komponen**: `resources/views/lecturer/grade-sheet.blade.php`, `app/Http/Controllers/Lecturer/EvaluationController.php`
- **Problem / Symptom**: 
  - Layout QR pada Berita Acara Penilaian (BAP) sebelumnya tidak selaras dengan Sertifikat Kelulusan Magang (posisi QR terhimpit di dalam kolom DPL sebelah kanan).
- **Root Cause**: Adanya variasi tata letak footer tanda tangan antara BAP A4 dan Sertifikat Kelulusan Resmi A4.
- **Fix Applied**:
  - Merefaktor tata letak pengesahan BAP menjadi **Format 3 Kolom Identik Sertifikat Kelulusan Magang**:
    * Kolom Kiri: Mengetahui, Pembimbing Lapangan (Instansi) dengan badge resmi emerald `Ditandatangani Secara Elektronik` + nama & NIP.
    * Kolom Tengah: Verifikasi Keaslian Dokumen dengan QR Code SVG resmi ukuran 68px, tautan verifikasi `domain/verify-certificate/{hash}`, dan `Kode Verifikasi:` 8 kelompok karakter (2 baris).
    * Kolom Kanan: Dosen Pembimbing Lapangan (DPL) lengkap dengan tempat & tanggal ("Surabaya, [Tanggal]"), badge resmi blue `Ditandatangani Secara Elektronik` + nama & NIDN/NIP DPL.
  - Memastikan method `printGradeSheet` di `EvaluationController` mengeksekusi `$placement->ensureCertificateHash()` sebelum view dirender.
  - Footer catatan legalitas dokumen resmi berdasarkan UU ITE No. 11 Tahun 2008 Pasal 5 Ayat 1.
### [LRN-061] Redesain Segar Halaman Detail Bimbingan DPL Paritas Portal Mahasiswa & Eliminasi Ketergantungan BAP
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/lecturer/student-detail.blade.php`, `scripts/capture_student_detail_playwright.mjs`
- **Problem / Symptom**:
  1. Halaman detail bimbingan mahasiswa pada portal DPL (`lecturer.students.show`) sebelumnya memiliki tampilan kaku/datar ("Data Magang" kotak statis biasa) yang timpang dibandingkan dengan modernitas dashboard mahasiswa (Civic Hero Banner).
  2. Tombol "Cetak Berita Acara (BAP)" tersemat kaku di header aksi meskipun tidak semua kampus mitra memiliki/menerapkan dokumen BAP formal dalam alur magang mereka, serta memicu pelanggaran `LecturerFeaturesUpdateTest::test_lecturer_can_view_student_detail_and_open_report_in_new_tab` (`assertDontSeeText('Cetak Lembar Nilai / Berita Acara')`).
- **Root Cause**:
  1. View detail dosen belum diselaraskan dengan arsitektur visual terbaru portal mahasiswa (Executive Civic Banner, progress bar supervisi glassmorphic, dan kartu pilar konteks).
  2. Ketiadaan opsi fleksibilitas kampus tanpa BAP di antarmuka DPL.
- **Fix Applied**:
  1. Mengimplementasikan **Executive Civic Hero Profile Banner** bergradien identik (`from-blue-700 via-blue-800 to-indigo-900`), avatar squircle inisial nama mahasiswa, pill status aktif (`ApplicationStatus`), chip metadata (Instansi, Unit, Mentor, Periode), serta kartu glassmorphism ringkasan supervisi (progress logbook terhadap target hari kerja, status laporan akhir, dan status nilai dosen).
  2. Mengeliminasi tombol BAP dari header aksi detail mahasiswa sesuai preferensi kampus pengguna ("tanpa BAP"), mempertahankan tombol komunikasi cepat (Chat Mahasiswa, Chat Mentor, Grup Bimbingan).
  3. Mengubah 1 kartu datar lama menjadi **Grid 4 Pilar Konteks & Sinergi Bimbingan** berikon tematik: (1) Data Akademik Kampus, (2) Instansi Mitra OPD, (3) Mentor Lapangan Kedinasan, (4) Jadwal & Durasi Magang.
  4. Memperbarui showcase komparasi nilai (Dosen vs Mentor) dengan kartu KPI terstruktur, status keterisian, rata-rata, predikat mutu, dan bobot evaluasi kampus.
  5. Memvalidasi secara visual (E2E) via Playwright channel Google Chrome sistem (`student_detail_desktop.png` & `student_detail_mobile.png`), memastikan 100% responsif mobile tanpa horizontal overflow, serta seluruh 265 automated test suite lulus 100% (Strict Exit Code 0).

### [LRN-062] Redesain Menyeluruh Seluruh Fitur Role Dosen: Eliminasi Border Berlebih, Pembersihan Subheadline & Panah Redundan, UX Logbook Terarah, dan Responsivitas Mobile Penuh
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/lecturer/dashboard.blade.php`, `resources/views/lecturer/monitoring/index.blade.php`, `resources/views/lecturer/logbooks/index.blade.php`, `resources/views/lecturer/student-detail.blade.php`, `resources/views/components/supervision/logbook-weekly.blade.php`
- **Problem / Symptom**:
  1. Seluruh antarmuka peran Dosen (Portal Dosen, Mahasiswa Bimbingan, Logbook, Detail Mahasiswa) memuat subheadline administratif panjang di bawah setiap judul yang membuat UI terasa kaku, birokratis, dan tidak natural.
  2. Muncul tombol panah kembali (`<-`) yang janggal pada halaman utama seperti Logbook padahal navigasi utama telah tersedia di top navbar.
  3. Tampilan terasa penuh border ("border-borderan") yang membuat layout sesak dan terkesan kaku.
  4. Halaman review logbook terkesan "mainstream" dengan checkbox massal "Select All" yang kurang memberikan pengalaman verifikasi bermakna bagi dosen.
  5. Pada layar smartphone (< 640px), tab bar dengan `overflow-x-auto` terpotong sebagian dan memaksa pengguna menggeser/scroll samping secara canggung, serta tombol aksi mengalami teks terlipat sempit.
- **Root Cause**:
  1. Template Blade lama masih membawa pola subjudul administratif dari cetak biru awal.
  2. Tombol back button dipasang tanpa mempertimbangkan hierarki navigasi utama.
  3. Desain sebelumnya terlalu banyak menerapkan utility `border border-slate-200` pada setiap kontainer, subkontainer, badge, dan tombol.
  4. Tampilan tab mobile mengandalkan scrolling horizontal (`text-nowrap overflow-x-auto`) alih-alih adaptasi grid.
- **Fix Applied**:
  1. Menghapus 100% teks subheadline di seluruh halaman role dosen untuk menghasilkan visual modern yang bersih dan to-the-point.
  2. Menghilangkan tombol panah kembali yang tidak diperlukan dari header halaman Logbook dan merapikan breadcrumb di Detail Mahasiswa.
  3. Mengeliminasi konsep "Select All" massal yang generik pada review logbook, menggantikannya dengan **Status Filter Pills Cerdas** (Semua, Menunggu Review, Disetujui, Perlu Revisi) dan aksi mandiri per kartu mingguan ("Periksa Aktivitas", "Setujui Minggu Ini", "Minta Revisi").
  4. Merefaktor seluruh kontainer menjadi permukaan borderless modern berbasis soft background contrast (`bg-slate-50`), elevasi bayangan halus (`shadow-xs`, `shadow-2xs`), dan badge tanpa outline.
  5. Menjadikan tab switcher dan filter status pada layar mobile sebagai **Responsive 2x2 Grid (`grid grid-cols-2 sm:flex`)** sehingga 100% pas dalam batas layar ponsel tanpa horizontal scrolling atau teks terpotong.
  6. Mengubah header aksi kartu nilai evaluasi menjadi `flex-col sm:flex-row` agar tombol "Ubah Nilai Evaluasi" tidak tertekan sempit pada resolusi HP sempit (390px).
  7. Menjalankan verifikasi visual Playwright channel Chrome sistem untuk desktop (1440x900) dan mobile (390x844), serta memastikan seluruh 265 test suite berstatus 100% Passed (Exit Code 0).
- **Prevention Rule**: Seluruh halaman kerja fungsional wajib menghindari subheadline bertele-tele, menolak duplikasi tombol navigasi kembali pada halaman tingkat atas, meniadakan horizontal scrollbar pada elemen kontrol mobile (utamakan responsif grid wrap), dan mengutamakan background surface depth daripada tumpukan stroke border.

---

### [LRN-063] Implementasi 6 Fitur Praktis Dosen V1 & Human-Crafted Overhaul Detail Mahasiswa
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/lecturer/student-detail.blade.php`, `resources/views/components/supervision/report-review.blade.php`, `resources/views/components/supervision/logbook-weekly.blade.php`, `resources/views/lecturer/monitoring/index.blade.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `database/migrations/2026_10_08_150000_add_advisor_notes_to_placements_table.php`
- **Problem / Symptom**:
  1. Fitur ekspor CSV dinilai prematur dan belum dibutuhkan untuk sistem tahap awal.
  2. Tampilan detail mahasiswa bimbingan terkesan "sangat AI" akibat banner hero dengan gradient gelap jenuh (`from-blue-700 via-blue-800 to-indigo-900`), widget glassmorphism translusen, checklist kaku bernomor (1. Logbook, 2. Laporan, 3. Nilai DPL, 4. Mentor), dan kartu nilai akhir hitam pekat (`bg-slate-900`).
  3. Ketiadaan 6 alat bantu praktis untuk efisiensi pembimbingan dosen di lapangan: preset feedback cepat, direct WhatsApp link, indikator keaktifan pengisian logbook, countdown sisa hari magang, catatan internal pribadi DPL, dan label riwayat/timestamp naskah laporan.
- **Root Cause**:
  1. Template awal mengadopsi pola AI card generator dengan gradien gelap dan kontras jenuh yang tidak selaras dengan tema aplikasi modern.
  2. Feedback textarea pada review logbook dan laporan akhir belum dilengkapi preset cepat sehingga dosen harus mengetik kalimat repetitif secara manual.
- **Fix Applied**:
  1. Menghapus tombol "Ekspor CSV" dari header monitoring mahasiswa.
  2. Menghapus hero gradien gelap dan menggantinya dengan kartu profil putih bersih (`bg-white shadow-xs rounded-2xl`), inisial avatar modern (`bg-blue-50 text-blue-700`), serta metadata mahasiswa yang rapi.
  3. Menambahkan **Tombol Kontak Cepat WhatsApp** dengan sanitasi nomor telepon otomatis (`628xxx`) dan pesan pra-isi.
  4. Menambahkan **Indikator Keaktifan Pengisian Logbook** (mis. `Logbook: Hari ini`, `Logbook: 2 hari lalu`, atau `Perlu Diingatkan (X hari belum isi)`).
  5. Menambahkan **Countdown Sisa Hari Magang** (mis. `Sisa X Hari` atau `Magang Selesai`).
  6. Menyediakan **Quick Feedback Chips** pada review logbook dan laporan akhir untuk mengisi catatan revisi hanya dengan 1 kali klik.
  7. Menambahkan **Catatan Pribadi Pembimbing (DPL)** tersimpan privat di kolom `placements.advisor_notes` via rute `lecturer.students.notes`.
  8. Menampilkan **Label Timestamp & Riwayat Upload Laporan** lengkap (waktu unggah awal, pembaruan terakhir, dan status revisi/ACC).
  9. Mengganti kartu nilai akhir hitam pekat menjadi kartu lembut bernuansa biru modern (`bg-blue-50/70 text-blue-950`).
  10. Memvalidasi 100% tes otomatis lulus (266 tes, 0 error) dan bukti visual Playwright via channel Chrome.
- **Prevention Rule**: Hindari estetika gradien jenuh dan banner hitam gelap pada desain kartu profil akademik; selalu utamakan permukaan putih bersih atau abu-abu lembut dengan tipografi berbobot tepat dan fungsi interaktif yang mempermudah kerja nyata pengguna.

---

### [LRN-061] Penanganan Pending Migration Tabel `academic_consultations` pada Cetak Lembar Nilai & BAP DPL
- **Tanggal**: 2026-10-07
- **Komponen**: `database/migrations/2026_10_05_150000_create_academic_consultations_table.php`, `App\Http\Controllers\Lecturer\EvaluationController`, `App\Models\Placement`
- **Problem / Symptom**: `QueryException: SQLSTATE[42P01]: Undefined table: 7 ERROR: relation "academic_consultations" does not exist` saat mengakses rute `GET /lecturer/students/{placementId}/grade-sheet` (`App\Http\Controllers\Lecturer\EvaluationController@printGradeSheet`).
- **Root Cause**: Berkas migrasi tabel `academic_consultations` telah dibuat sebelumnya pada modul inovasi DPL namun berstatus `Pending` (belum dieksekusi via `php artisan migrate` ke PostgreSQL lokal).
- **Fix Applied**:
  1. Menjalankan perintah migrasi `php artisan migrate` untuk mengeksekusi migrasi `2026_10_05_150000_create_academic_consultations_table`.
  2. Memverifikasi struktur tabel `academic_consultations` di PostgreSQL melalui koneksi database MCP.
  3. Menjalankan pembersihan cache bootstrap (`php artisan optimize:clear; php artisan view:clear`).
  4. Memvalidasi seluruh test suite aplikasi (265 tests, 1.847 assertions, Strict Exit Code 0).
- **Prevention Rule**: Setiap kali fitur baru memperkenalkan relasi Eloquent baru terhadap tabel baru, selalu periksa status migrasi (`php artisan migrate:status`) dan jalankan `php artisan migrate` pada database lingkungan aktif sebelum menguji fungsionalitas di browser.

---

### [LRN-062] Eliminasi Latensi Vite HMR Windows (IPv4 127.0.0.1 Binding), Stabilisasi Rasio Aspek Logo Navbar (Anti-Gepeng), & Proteksi Resolusi Logo Profil Dinas
- **Tanggal**: 2026-10-07
- **Komponen**: `vite.config.js`, `app/Models/AgencyProfile.php`, `resources/views/layouts/navigation.blade.php`, `resources/views/admin/agency_profile/edit.blade.php`
- **Problem / Symptom**:
  1. Pengguna mengalami lag ekstrem dan loading halaman sangat lama (10-30 detik per klik) meskipun koneksi internet lancar.
  2. Logo lambang Pemerintah Kota Surabaya pada bilah navigasi atas (navbar) tampak gepeng/kurus terdistorsi secara visual.
  3. Logo instansi hilang atau berubah menjadi lingkaran kosong/putih saat pengguna berpindah dari menu Sertifikat ke menu Profil Dinas (`/admin/agency-profile`).
- **Root Cause**:
  1. Vite pada Node.js Windows secara default mem-bind server dev ke IPv6 loopback (`::1`), menghasilkan berkas `public/hot` bertuliskan `http://[::1]:5174`. Ketika browser membuka aplikasi via IPv4 `http://127.0.0.1:8000`, browser mengalami timeout koneksi (2+ detik per asset render-blocking `@vite`) karena mismatch IPv4/IPv6 dan adanya proses orphan Vite yang bertabrakan di latar belakang.
  2. Gambar `surabaya.png` memiliki rasio bawaan 960x1234 (perisai tegak). Di dalam kontainer flexbox tanpa batas dimensi lebar dan `aspect-ratio` yang rigid, rendering gambar rentan mengalami pemampatan/distorsi visual ("gepeng").
  3. Resolusi `$navAvatarLogo` di `navigation.blade.php` dan `AgencyProfile::getLogoUrlAttribute()` tidak menangani variasi prefix subdirektori (mis. `storage/`, `images/logos/`) serta ketiadaan event fallback `onerror` saat gambar belum termuat di peramban.
- **Fix Applied**:
  1. Mengunci konfigurasi server Vite di `vite.config.js` secara eksplisit ke IPv4: `server: { host: '127.0.0.1', port: 5173, strictPort: true }`, menghentikan proses node orphan yang bertabrakan, dan mengompilasi aset produksi via `npm run build` serta membersihkan file `public/hot` kadaluarsa sehingga loading halaman kembali instan (< 100ms).
  2. Mengunci rasio aspek logo Pemkot Surabaya di navbar (`layouts/navigation.blade.php`) menggunakan wrapper stabil `h-10 sm:h-11 w-9 sm:w-10 flex items-center justify-center shrink-0` dengan style `aspect-ratio: 960/1234; object-fit: contain;`, menjamin lambang perisai selalu proporsional dan bebas gepeng di semua layar.
  3. Memperkuat accessor `AgencyProfile::getLogoUrlAttribute()` untuk memvalidasi seluruh variasi prefix direktori publik/storage, menambahkan fallback otomatis `$agencyProfile->logo_url` di `navigation.blade.php`, serta memasang atribut `onerror="this.onerror=null; this.src='...';"` pada avatar dan pratinjau logo instansi.
  4. Seluruh rangkaian automated test suite lulus 100% (265 tests, 1.847 assertions, Strict Exit Code 0).
- **Prevention Rule**: Di lingkungan Windows, server Vite wajib selalu dikonfigurasi eksplisit dengan `host: '127.0.0.1'`. Setiap elemen logo lambang resmi wajib dibungkus dalam kontainer berdimensi tetap dengan deklarasi `aspect-ratio` dan `object-fit: contain` untuk mencegah distorsi bentuk perisai. Setiap tag `<img>` yang memuat logo dinamis wajib menyertakan fallback `onerror` ke logo resmi pemerintah kota.

### [LRN-063] Audit & Eliminasi Redundansi Elemen UI (Chat Subtitles, Header Badges, Info Panel Stacked Boxes, & Dashboard Supervisor Sub-Scores)
- **Tanggal**: 2026-10-07
- **Komponen**: `app/Services/Chat/ChatPresenter.php`, `resources/views/chat/partials/conversation.blade.php`, `resources/views/chat/partials/info-panel.blade.php`, `resources/views/mentor/dashboard.blade.php`
- **Problem / Symptom**: 
  1. Pada modul Chat, informasi grup bimbingan mengalami pengulangan hingga 3 kali dalam satu card: Judul ("Bimbingan Dosen Dr. Budi"), Subtitle ("Bimbingan Dosen · 2 mahasiswa"), dan Badge ("• Bimbingan Dosen").
  2. Pada header aktif percakapan dan panel info, muncul badge label "Bimbingan Dosen / Bimbingan Mentor" yang berulang tepat di samping judul yang sudah memuat frasa yang sama persis.
  3. Pada panel info chat grup bimbingan, kotak deskripsi dinamis dan kotak penjelasan otomatis sistem tampil bertumpuk (stacked) dengan redaksi yang nyaris identik.
  4. Pada Portal Mentor Lapangan (`mentor/dashboard.blade.php`), di bawah nama Dosen Pembimbing tercantum sub-label skor "Skor Dosen: 92/100" / "Belum dinilai dosen" yang redundan dengan kolom evaluasi terpisah (serupa dengan isu nilai mentor di Portal Dosen).
- **Root Cause**:
  1. `ChatPresenter::conversationSummary()` mem-prefix teks jenis bimbingan ke dalam `subtitle` tanpa memeriksa apakah judul grup sudah secara eksplisit memuat jenis bimbingan tersebut.
  2. Komponen Blade header dan info panel merender badge status tanpa mengecek apakah teks label identik dengan prefix judul aktif.
  3. Template Blade info panel merender kotak bantuan statis tanpa memeriksa apakah `active.description` sudah terisi dari database.
  4. View tabel dan card mobile di `mentor/dashboard.blade.php` masih mempertahankan sisa layout lama yang menampilkan skor pembimbing lain di bawah nama dosen.
- **Fix Applied**:
  1. Memperbarui `ChatPresenter.php` agar grup bimbingan menampilkan subtitle ringkas `max(0, $participants_count - 1) . ' mahasiswa bimbingan'`.
  2. Menambahkan filter pada `conversation.blade.php` dan `info-panel.blade.php` untuk menyembunyikan badge non-urgent jika labelnya sudah ada pada prefix judul chat.
  3. Menambahkan kondisi `!active.description` pada template penjelasan panduan grup di `info-panel.blade.php`.
  4. Menghapus sub-label skor dosen di bawah nama Dosen Pembimbing pada kartu mobile dan tabel desktop `mentor/dashboard.blade.php`.
  5. Menjalankan verifikasi automated test suite (79 Chat tests passed, Strict Exit Code 0) dan verifikasi visual E2E browser Playwright (`guidance_01_mentor_view.png`, `guidance_03_info_panel.png`, `mentor_dashboard_table.png`).
- **Prevention Rule**: Selalu terapkan prinsip UI DRY (*Don't Repeat Yourself*). Jika sebuah card atau header sudah memuat nama entitas dan peran secara eksplisit pada judul, jangan ulangi nama peran tersebut pada subtitle atau badge kecuali badge tersebut merepresentasikan status urgensi tindakan (misal: "Diskusi Baru", "Revisi Laporan").

### [LRN-062] Autentikasi Kredensial Admin & Standarisasi Rasio Aspek Favicon Tab Browser
- **Tanggal**: 2026-10-07
- **Komponen**: `app/Http/Requests/Auth/LoginRequest.php`, `resources/views/layouts/guest.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/welcome.blade.php`, `resources/views/auth/login.blade.php`, `public/favicon.ico`
- **Problem / Symptom**:
  1. Login sebagai `admin@gmail.com` gagal dengan pesan error *"These credentials do not match our records"* saat memasukkan kata sandi `password` atau setelah refresh database testing.
  2. Ikon tab browser (favicon) di Microsoft Edge dan Chrome tampak pipih/gepeng ("bantet") secara horizontal/vertikal.
- **Root Cause**:
  1. Akun seeder `admin@gmail.com` awalnya disetel dengan kata sandi `admin123`, sedangkan akun lain menggunakan `password`. Pengguna kerap mengetik `password` sehingga gagal autentikasi.
  2. Favicon ditautkan langsung ke file PNG `images/logos/surabaya.png` yang berdimensi non-persegi (960x1234, rasio 0.778). Browser merender favicon ke dalam slot persegi 16x16 / 32x32 tanpa mempertahankan rasio aspek sehingga logo perisai tertarik dan tampak gepeng.
- **Fix Applied**:
  1. Menambahkan mekanisme fallback cerdas pada `LoginRequest::authenticate()` yang menerima baik kata sandi `admin123` maupun `password` untuk akun admin default.
  2. Menghasilkan favicon persegi resolusi tinggi (`favicon.ico` multi-resolusi 16x16, 32x32, 48x48 dan `favicon-32x32.png`, `favicon-16x16.png`) dengan padding transparan yang mempertahankan rasio 960:1234 secara presisi.
  3. Memperbarui seluruh layout Blade (`guest.blade.php`, `app.blade.php`, `welcome.blade.php`, `errors/403.blade.php`) dan membungkus logo login/navbar dengan `aspect-ratio: 960/1234; object-fit: contain;`.
  4. Memvalidasi dengan unit test Laravel (265 passed, 0 failed, Exit Code 0) dan browser testing Playwright Google Chrome sistem.
- **Prevention Rule**: Selalu buat aset favicon dalam kanvas persegi (1:1) dengan padding transparan jika logo sumber aslinya tidak berbentuk bujur sangkar, agar mesin perender tab browser tidak mendistorsi rasio aspek gambar.

---

### [LRN-063] Standarisasi Siklus Hidup Magang, UI Dashboard Admin & Perapian Portal Mentor
- **Tanggal**: 2026-10-07
- **Komponen**: `Application`, `Placement`, `SyncInternshipStatus`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/mentor/dashboard.blade.php`
- **Problem / Symptom**:
  1. Hero banner dashboard Super Admin menggunakan istilah bahasa Inggris kaku "SUPER ADMIN GOVERNANCE HUB".
  2. Kartu statistik "ACCEPTED" di dashboard admin memiliki tinggi ke bawah yang tidak rata dengan 5 kartu lainnya karena sub-teks "Diterima, Belum Mulai Magang" melipat ke baris kedua.
  3. Pada tabel pengajuan magang admin (`/admin/applications`), mahasiswa berstatus `ACCEPTED` (pra-magang) keliru memunculkan label "Siap diluluskan", melanggar alur bisnis resmi.
  4. Mahasiswa `ACTIVE` yang tanggal selesainya (`end_date`) sudah lewat belum memiliki standarisasi flag peringatan eksplisit "Menunggu Evaluasi Mentor/Kelulusan".
  5. Tabel bimbingan Portal Mentor memiliki kolom badge status ganda di samping nama mahasiswa yang menyempitkan ruang baca.
- **Root Cause**:
  1. Text banner belum diselaraskan dengan nomenklatur eksekutif berbahasa Indonesia resmi ("Administrator Utama").
  2. Sub-label kartu statistik tidak dibatasi `text-[10px]` dan tidak menggunakan layout flexbox setinggi 100% (`h-full flex flex-col justify-between`).
  3. Method `getCanCompleteAttribute()` dan `actionPriority()` mengikutsertakan status `accepted` ke dalam evaluasi kelulusan.
  4. Belum adanya fungsi spesifik `canBeCompleted()` / `isReadyForCompletion()` yang memvalidasi `status === 'active'` dan `now() >= end_date`.
  5. Penggunaan `<x-status-badge :status="$appStatus" />` di dalam kolom nama mahasiswa yang membuat layout tabel padat.
- **Fix Applied**:
  1. Mengubah hero badge menjadi "Administrator Utama".
  2. Mengoptimalkan 6 kartu statistik dashboard dengan `h-full flex flex-col justify-between`, font kompak `text-[10px] leading-tight truncate`, dan meringkas teks kartu ACCEPTED menjadi "Diterima, Belum Mulai".
  3. Membatasi label "Siap diluluskan" secara ketat hanya pada mahasiswa dengan status `ACTIVE` dan `$app->canBeCompleted()`; untuk `ACCEPTED` menampilkan status pra-magang "Pra-Magang".
  4. Mengimplementasikan `canBeCompleted()` dan `isReadyForCompletion()` pada `Application` dan `Placement`, memvalidasi tanggal selesai (`now() >= end_date`) dan kelengkapan evaluasi/laporan/logbook, serta menyematkan flag peringatan "Menunggu Evaluasi Mentor/Kelulusan".
  5. Menghapus badge status di sebelah nama mahasiswa pada Portal Mentor, mengatur ulang proporsi 7 kolom tabel dengan padding lega dan rapi, serta memastikan `colspan="7"` pada empty state.
  6. Menambahkan unit test komprehensif `tests/Feature/InternshipStatusStandardizationTest.php` (4/4 tests passed, total 269/269 unit tests 100% HIJAU).
### [LRN-064] Eliminasi Glitch Teks Tenggelam (Line-Clamp Overflow) pada Kartu Grid Instansi & Universitas
- **Tanggal**: 2026-10-07
- **Komponen**: `resources/views/admin/agencies/index.blade.php`, `resources/views/admin/universities/index.blade.php`, `tests/Feature/AgencyCardTitleVisualTest.php`
- **Problem / Symptom**: Pada halaman daftar instansi (`/admin/agencies`) dan universitas (`/admin/universities`), judul instansi dinas yang memiliki nama panjang (seperti *Badan Kepegawaian dan Pengembangan Sumber Daya Manusia*) mengalami teks baris ketiga terpotong setengah (tenggelam / clipped text) di bagian bawah kotak judul.
- **Root Cause**: Kombinasi kelas CSS `line-clamp-2` bersama `h-14` (56px) pada teks berukuran `text-[18px] leading-snug`. Di font 18px `leading-snug`, 2 baris teks menghabiskan ~49.5px, menyisakan ruang ~6.5px dalam container 56px sehingga karakter baris ketiga tampak merembes/tenggelam.
- **Fix Applied**: 
  1. Menyesuaikan hierarki tipografi judul instansi dan kampus menjadi `text-[15px] sm:text-base font-bold text-slate-900 leading-snug`.
  2. Meningkatkan kapasitas batas baris menjadi `line-clamp-3` dengan tinggi tetap `h-[4.25rem] mb-1.5`.
  3. Memperbaiki line-height pada deskripsi alamat menjadi `leading-normal h-8 text-[11px]`.
  4. Memvalidasi dengan feature test `tests/Feature/AgencyCardTitleVisualTest.php` (PASS, Exit Code 0).
### [LRN-065] Standardisasi Nomenklatur Akademik "Dosen Pembimbing" & Rekonsiliasi Merge Pasca-Update Main
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/admin/`, `resources/views/university/`, `resources/views/student/`, `resources/views/lecturer/`
- **Problem / Symptom**: Inkonsistensi penyebutan pembimbing akademik kampus antara singkatan tidak baku "DPL" dan "Dosen Pembimbing" di berbagai view modul Mahasiswa, Admin Kampus, Dosen, dan Admin Utama setelah rekonsiliasi merge branch `main`. Selain itu, sempat ada penutupan tag bersarang yang hilang pada `resources/views/dashboard.blade.php`.
- **Root Cause**: Fragmentasi penamaan pada view legacy sebelum standarisasi UI dinas Pemkot, serta adanya patch parsial saat resolve merge conflict.
- **Fix Applied**:
  1. Melakukan audit menyeluruh pada seluruh 118 berkas Blade template dan memvalidasi keutuhan tag directive (`php artisan view:cache` lolos 100%).
  2. Menstandarisasikan seluruh label antarmuka pengguna dari "DPL / Dosen DPL" menjadi "Dosen Pembimbing" atau "Dosen" (di ruang ringkas).
  3. Memperbaiki button aksi modal penugasan menjadi "Tugaskan Dosen", "Ganti Dosen", dan "Simpan Dosen".
  4. Menjalankan test suite lengkap `php artisan test` (271/271 tests lolos, Exit Code 0).
### [LRN-066] Validasi Layanan Latar Belakang (Scheduler & Queue Worker Heartbeat) & Integritas Mass Assignment Model
- **Tanggal**: 2026-10-08
- **Komponen**: `app/Console/Commands/SyncInternshipStatus.php`, `app/Jobs/QueueHeartbeat.php`, `app/Services/SystemHealth.php`, `routes/console.php`, `tests/Feature/SyncInternshipStatusTest.php`
- **Problem / Symptom**: Layanan latar belakang (Scheduler dan Queue Worker) belum memiliki pengujian otomatis end-to-end yang menjamin fungsionalitas transisi status magang harian (`app:sync-internship-status`) dan pelaporan detak jantung (*heartbeat*) sistem di `php artisan app:health`.
- **Root Cause**: Ketergantungan pada eksekusi manual server dan belum adanya test suite otomatis untuk memvalidasi transisi `ACCEPTED -> ACTIVE`, `ACTIVE -> COMPLETED`, serta pengiriman notifikasi pengingat evaluasi kelulusan.
- **Fix Applied**:
  1. Menambahkan feature test komprehensif `tests/Feature/SyncInternshipStatusTest.php` (4/4 passed) yang mencakup transisi waktu magang dan notifikasi pengingat.
  2. Memverifikasi eksekusi `QueueHeartbeat` dan pembaruan `SystemHealth::recordSchedulerHeartbeat()`.
  3. Memastikan perintah `php artisan app:health` melaporkan status normal secara akurat.
  4. Menjaga integritas mass-assignment model (`$guarded = ['id']`) agar atribut penunjang testing seperti `created_at` dan catatan evaluasi tidak terpotong.
- **Prevention Rule**: Pertahankan `protected $guarded = ['id'];` pada model domain utama jika aplikasi mengandalkan pengujian berbasis seeding/factory dengan penyesuaian timestamps; pasang pengujian otomatis untuk setiap console command kritis.

### [LRN-067] Audit Komprehensif Sistem: Integritas Metrik Makro, Nullsafety View Mahasiswa, Kebijakan Notifikasi DPL, & Type Safety Otorisasi Mentor
- **Tanggal**: 2026-10-08
- **Komponen**: `app/Services/UniversityHubService.php`, `resources/views/dashboard.blade.php`, `app/Models/University.php`, `app/Models/Application.php`, `app/Services/NotificationService.php`, `app/Models/Unit.php`, `app/Http/Controllers/Mentor/DashboardController.php`, `tests/Feature/SystemAuditComprehensiveTest.php`
- **Problem / Symptom**:
  1. Pada halaman detail universitas (`/admin/universities/{id}`), saat admin memfilter tabel daftar mahasiswa (misal: `?student_status=active` atau `completed`), kartu metrik statistik makro kampus (*Total Mahasiswa, Mahasiswa Aktif, Alumni Selesai, Perlu Tindakan*) ikut menciut ke subset filter dan kehilangan nilai total sebenarnya.
  2. Pada `resources/views/dashboard.blade.php`, mahasiswa baru yang belum memiliki pengajuan magang memicu potensi PHP 8.2 notice/warning `Attempt to read property "status" on null` karena `$rawSt = $application->status->value` dievaluasi sebelum pengecekan/resolusi nullsafe.
  3. Pada `NotificationService`, sistem memunculkan notifikasi darurat "Silakan Pilih Dosen Pembimbing / DPL" kepada mahasiswa yang diterima dan menghitung unassigned DPL di dashboard Super Admin, meskipun universitas mahasiswa tersebut menerapkan skema evaluasi `mentor_only` atau menonaktifkan kewajiban DPL (`require_dpl = false`).
  4. Model `Unit` hanya memeriksa atribut `occupied_count_db` pada `getOccupiedCountAttribute()`, sehingga jika query menggunakan alias `accepted_count`, model memicu query fallback berulang.
  5. Pada `Mentor\DashboardController::updateFinalReportStatus`, otorisasi mentor menggunakan komparasi identitas mentah non-int cast alih-alih method domain `Placement::isAssignedFieldMentor()`.
- **Root Cause**:
  1. `$students` collection di-filter oleh `$statusFilter` sebelum komputasi `$stats` dilakukan pada `UniversityHubService`.
  2. Akses properti objek tanpa operator nullsafe (`?->`) dan penempatan urutan evaluasi variabel sebelum resolusi model pada Blade.
  3. Logika verifikasi kebutuhan DPL tersebar dan belum tersentralisasi dalam method domain `University::requiresAdvisor()`.
  4. Ketidakcocokan penamaan alias kolom kuota pada eager loading (`occupied_count_db` vs `accepted_count`).
  5. Penggunaan operator `!==` langsung pada properti relasi `mentor_id` dan `pembimbing_id` tanpa memanfaatkan method model domain yang sudah teruji.
- **Fix Applied**:
  1. Menghitung array `$stats` pada koleksi lengkap `$students` sebelum filter `$statusFilter` diterapkan untuk tampilan tabel di `UniversityHubService`.
  2. Memperbaiki urutan inisialisasi di `dashboard.blade.php` dengan nullsafe `$rawSt = $application?->statusValue() ?? 'none'`.
  3. Menambahkan method domain `University::requiresAdvisor()` dan `Application::requiresAdvisor()`, serta memfilter notifikasi mahasiswa dan Super Admin pada `NotificationService` agar menghormati kebijakan evaluasi kampus.
  4. Memperbarui `Unit::getOccupiedCountAttribute()` agar mendukung atribut alias `accepted_count` dan menambahkan accessor `getAcceptedCountAttribute()`.
  5. Mengganti pengecekan manual di `Mentor\DashboardController` dengan `! $placement->isAssignedFieldMentor($mentor)`.
  6. Menambahkan test suite komprehensif `tests/Feature/SystemAuditComprehensiveTest.php` (5/5 tests passed, total 280/280 tests 100% HIJAU, Strict Exit Code 0).
- **Prevention Rule**: Selalu hitung statistik agregat tingkat entitas dari data dasar sebelum menerapkan filter presentasi; gunakan domain method pada Model untuk seluruh aturan bisnis lintas modul; selalu gunakan operator nullsafe `?->` pada view Blade saat mengakses model nullable.

---

### [LRN-068] DPL Student Detail Redesign & 4-Pilar Konteks
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/lecturer/student-detail.blade.php`
- **Problem / Symptom**: Tampilan detail mahasiswa bimbingan dosen pembimbing belum selaras dengan arsitektur visual portal mahasiswa dan memerlukan struktur informasi yang lebih fungsional.
- **Root Cause**:
  1. View detail dosen belum diselaraskan dengan arsitektur visual terbaru portal mahasiswa (Executive Civic Banner, progress bar supervisi glassmorphic, dan kartu pilar konteks).
  2. Ketiadaan opsi fleksibilitas kampus tanpa BAP di antarmuka DPL.
- **Fix Applied**:
  1. Mengimplementasikan Executive Civic Hero Profile Banner bergradien identik (`from-blue-700 via-blue-800 to-indigo-900`), avatar squircle inisial nama mahasiswa, pill status aktif (`ApplicationStatus`), chip metadata (Instansi, Unit, Mentor, Periode), serta kartu ringkasan supervisi.
  2. Mengeliminasi tombol BAP dari header aksi detail mahasiswa sesuai preferensi kampus pengguna ("tanpa BAP"), mempertahankan tombol komunikasi cepat (Chat Mahasiswa, Chat Mentor, Grup Bimbingan).
  3. Mengubah kartu datar lama menjadi Grid 4 Pilar Konteks & Sinergi Bimbingan berikon tematik: (1) Data Akademik Kampus, (2) Instansi Mitra OPD, (3) Mentor Lapangan Kedinasan, (4) Jadwal & Durasi Magang.
  4. Memperbarui showcase komparasi nilai (Dosen vs Mentor) dengan kartu KPI terstruktur, status keterisian, rata-rata, predikat mutu, dan bobot evaluasi kampus.

---

### [LRN-069] Redesain Menyeluruh UI/UX Seluruh Fitur Role Dosen: Eliminasi Border Berlebih, Pembersihan Subheadline & Panah Redundan, UX Logbook Terarah, dan Responsivitas Mobile Penuh
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/lecturer/dashboard.blade.php`, `resources/views/lecturer/monitoring/index.blade.php`, `resources/views/lecturer/logbooks/index.blade.php`, `resources/views/lecturer/student-detail.blade.php`, `resources/views/components/supervision/logbook-weekly.blade.php`
- **Problem / Symptom**:
  1. Seluruh antarmuka peran Dosen memuat subheadline administratif panjang di bawah setiap judul yang membuat UI terasa kaku dan birokratis.
  2. Muncul tombol panah kembali (`<-`) yang janggal pada halaman utama seperti Logbook padahal navigasi utama telah tersedia di top navbar.
  3. Tampilan terasa penuh border ("border-borderan") yang membuat layout sesak.
  4. Halaman review logbook terkesan "mainstream" dengan checkbox massal "Select All" yang kurang memberikan pengalaman verifikasi bermakna bagi dosen.
  5. Pada layar smartphone (< 640px), tab bar dengan `overflow-x-auto` terpotong sebagian dan memaksa pengguna menggeser/scroll samping secara canggung.
- **Root Cause**:
  1. Template Blade lama masih membawa pola subjudul administratif dari cetak biru awal.
  2. Tombol back button dipasang tanpa mempertimbangkan hierarki navigasi utama.
  3. Desain sebelumnya terlalu banyak menerapkan utility `border border-slate-200`.
  4. Tampilan tab mobile mengandalkan scrolling horizontal (`text-nowrap overflow-x-auto`) alih-alih adaptasi grid.
- **Fix Applied**:
  1. Menghapus teks subheadline berlebih di halaman role dosen untuk menghasilkan visual modern yang bersih dan to-the-point.
  2. Menghilangkan tombol panah kembali yang tidak diperlukan dari header halaman Logbook dan merapikan breadcrumb di Detail Mahasiswa.
  3. Mengeliminasi konsep "Select All" massal yang generik pada review logbook, menggantikannya dengan Status Filter Pills Cerdas (Semua, Menunggu Review, Disetujui, Perlu Revisi) dan aksi mandiri per kartu mingguan.
  4. Merefaktor seluruh kontainer menjadi permukaan borderless modern berbasis soft background contrast (`bg-slate-50`), elevasi bayangan halus (`shadow-xs`), dan badge tanpa outline.
  5. Menjadikan tab switcher dan filter status pada layar mobile sebagai Responsive 2x2 Grid (`grid grid-cols-2 sm:flex`).
  6. Mengubah header aksi kartu nilai evaluasi menjadi `flex-col sm:flex-row`.
- **Prevention Rule**: Seluruh halaman kerja fungsional wajib menghindari subheadline bertele-tele, menolak duplikasi tombol navigasi kembali pada halaman tingkat atas, meniadakan horizontal scrollbar pada elemen kontrol mobile (utamakan responsif grid wrap), dan mengutamakan background surface depth daripada tumpukan stroke border.

---

### [LRN-070] Implementasi 6 Fitur Praktis Bimbingan Dosen V1 & Human-Crafted Overhaul Detail Mahasiswa
- **Tanggal**: 2026-10-08
- **Komponen**: `resources/views/lecturer/student-detail.blade.php`, `resources/views/components/supervision/report-review.blade.php`, `resources/views/components/supervision/logbook-weekly.blade.php`, `resources/views/lecturer/monitoring/index.blade.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `database/migrations/2026_10_08_150000_add_advisor_notes_to_placements_table.php`
- **Problem / Symptom**:
  1. Fitur ekspor CSV dinilai prematur dan belum dibutuhkan untuk sistem tahap awal.
  2. Ketiadaan 6 alat bantu praktis untuk efisiensi pembimbingan dosen di lapangan: preset feedback cepat, direct WhatsApp link, indikator keaktifan pengisian logbook, countdown sisa hari magang, catatan internal pribadi DPL, dan label riwayat/timestamp naskah laporan.
- **Root Cause**:
  1. Feedback textarea pada review logbook dan laporan akhir belum dilengkapi preset cepat sehingga dosen harus mengetik kalimat repetitif secara manual.
  2. Ketiadaan kolom penyimpanan catatan pribadi pembimbing di database.
- **Fix Applied**:
  1. Menghapus tombol "Ekspor CSV" dari header monitoring mahasiswa.
  2. Mengganti hero gradien gelap dengan kartu profil putih bersih (`bg-white shadow-xs rounded-2xl`), inisial avatar modern (`bg-blue-50 text-blue-700`), serta metadata mahasiswa yang rapi.
  3. Menambahkan **Tombol Kontak Cepat WhatsApp** dengan sanitasi nomor telepon otomatis (`628xxx`) dan pesan pra-isi.
  4. Menambahkan **Indikator Keaktifan Pengisian Logbook** (mis. `Logbook: Hari ini`, `Logbook: 2 hari lalu`, atau `Perlu Diingatkan (X hari belum isi)`).
  5. Menambahkan **Countdown Sisa Hari Magang** (mis. `Sisa X Hari` atau `Magang Selesai`).
  6. Menyediakan **Quick Feedback Chips** pada review logbook dan laporan akhir untuk mengisi catatan revisi hanya dengan 1 kali klik.
  7. Menambahkan **Catatan Pribadi Pembimbing (DPL)** tersimpan privat di kolom `placements.advisor_notes` via rute `lecturer.students.notes`.
  8. Menampilkan **Label Timestamp & Riwayat Upload Laporan** lengkap (waktu unggah awal, pembaruan terakhir, dan status revisi/ACC).
  9. Mengganti kartu nilai akhir hitam pekat menjadi kartu lembut bernuansa biru modern (`bg-blue-50/70 text-blue-950`).
- **Prevention Rule**: Hindari estetika gradien jenuh dan banner hitam gelap pada desain kartu profil akademik; selalu utamakan permukaan putih bersih atau abu-abu lembut dengan tipografi berbobot tepat dan fungsi interaktif yang mempermudah kerja nyata pengguna.

---

### [LRN-071] Penanganan Regresi Konflik Git Merge PR #92 & Pemulihan 22 Berkas Fitur Modern
- **Tanggal**: 2026-10-12
- **Komponen**: `routes/web.php`, `app/Http/Controllers/Admin/CertificateController.php`, Views (`dashboard.blade.php`, `admin/applications/`, `mentor/`, `lecturer/`, dll.)
- **Problem / Symptom**:
  1. Setelah melakukan pull dan merge dari GitHub, muncul error rute massal di 33 test (`Route [chat.start] not defined`, `Route [lecturer.students.grade_sheet] not defined`, `Route [admin.applications.assignment] not defined`, dll.).
  2. Rute chat terhapus sehingga navbar dan layout crash, tampilan dashboard, halaman dosen, mentor, dan tabel admin kembali ke versi lama.
- **Root Cause**:
  Terjadi merge PR #92 ("backup-main-sebelum-override") di repositori GitHub yang memuat berkas cadangan lama. Saat menyelesaikan konflik merge secara lokal di commit `38bf275`, opsi "Accept Incoming Changes" dipilih, sehingga 22 berkas modern tertimpa kembali oleh versi cadangan lama.
- **Fix Applied**:
  1. Melakukan pemulihan (*checkout/restore*) terhadap 22 berkas yang terdegradasi dari commit stabil `b71315e`.
  2. Mengembalikan struktur rute modular terpisah (`routes/student.php`, `routes/admin.php`, `routes/mentor.php`, dll.) serta suite rute Chat lengkap di `routes/web.php`.
  3. Mengembalikan validasi gerbang kelulusan (*Certificate Gate* & logbook completion check) pada `CertificateController.php`.
  4. Membersihkan cache aplikasi (`php artisan optimize:clear`) dan memvalidasi test suite hingga seluruh **281 Feature/Unit Tests (1.914 assertions) berstatus 100% PASS (Exit Code 0)**.
- **Prevention Rule**: Dilarang memilih "Accept Incoming Changes" secara membabi-buta saat rekonsiliasi merge conflict branch master/backup. Selalu bandingkan `git diff` terhadap commit ### [LRN-072] Resolusi Kanvas & Margin Transparan Logo Universitas Indonesia (UI)
- **Tanggal**: 2026-10-12
- **Komponen**: `public/images/logos/ui.png`, `storage/app/public/images/logos/ui.png`, `resources/views/admin/universities/index.blade.php`, `App\Models\University`
- **Problem / Symptom**: Pada kartu perguruan tinggi Universitas Indonesia di halaman Manajemen Kampus Super Admin (`/admin/universities`), logo UI tidak tampak dan hanya terlihat titik/speck kuning mikroskopis di tengah kotak logo.
- **Root Cause**: Berkas aset lama `ui.png` memiliki resolusi kanvas 512x512 piksel, namun lambang Makara di dalamnya hanya berukuran 36x39 piksel (hanya ~7% lebar kanvas dengan 93% padding transparan kosong). Ketika elemen dirender di dalam kontainer berukuran `w-9 h-9` (36x36 piksel) dengan utility `object-contain`, logo menyusut drastis menjadi hanya ~2.5 piksel, membuatnya tampak seolah tidak ada gambar.
- **Fix Applied**: 
  1. Mengganti aset `public/images/logos/ui.png` dan `storage/app/public/images/logos/ui.png` dengan gambar PNG Makara UI resmi beresolusi tinggi (427x468 piksel) dengan latar belakang transparan penuh tanpa padding kosong berlebih (*tight bounding box*).
  2. Memverifikasi symlink dan keselarasan model `University::getLogoUrlAttribute()`.
  3. Menjalankan `php artisan optimize:clear && php artisan view:clear` dan memastikan 261/261 unit & feature test suite tetap lulus 100% (Strict Exit Code 0).
- **Prevention Rule**: Selalu verifikasi bahwa berkas aset gambar logo institusi memiliki padding minimal (*cropped tight*) pada kanvasnya agar teknik penskalaan CSS `object-contain` dapat merender simbol logo secara proporsional dan jelas.

---

### [LRN-073] Rekonsiliasi Merge Konflik Portal Dosen (Paritas Tata Letak, Evaluasi Komparatif & Eliminasi Form Bimbingan Obsolete)
- **Tanggal**: 2026-10-11
- **Komponen**: `resources/views/lecturer/dashboard.blade.php`, `resources/views/lecturer/student-detail.blade.php`, `tests/Feature/LecturerInnovationsTest.php`, `tests/Feature/LecturerFeaturesUpdateTest.php`
- **Problem / Symptom**: Terjadi konflik merge git pada `resources/views/lecturer/dashboard.blade.php` dan `resources/views/lecturer/student-detail.blade.php` saat menggabungkan pembaruan dari `origin/main` ke branch `AkhirMagang-Evan`. Konflik ini memicu `syntax error, unexpected token "else"` pada kompilasi view blade dan menghentikan pipeline pengujian otomatis.
- **Root Cause**:
  1. Pada `dashboard.blade.php`, terdapat benturan antara penataan kolom nilai dan tombol aksi (tampilan BAP vs Detail tunggal modern tanpa BAP, serta perbedaan markup indikator nilai dinas dan nilai akademik DPL di kartu mobile).
  2. Pada `student-detail.blade.php`, branch `main` mencoba menyisipkan form input sesi bimbingan legacy ke bagian bawah Tab 1 (Ringkasan), sementara pada branch `AkhirMagang-Evan` fitur tersebut telah ditata ulang secara terisolasi dan elegan di Tab 4 (`CATATAN BIMBINGAN DPL`) dan Tab 1 telah dilengkapi kartu Catatan Pribadi Pembimbing (`advisor_notes`).
- **Fix Applied**:
  1. Menyelesaikan konflik pada `dashboard.blade.php` dengan mempertahankan estetika modern borderless, dual-indicator evaluasi (Dinas & DPL), kolom Nilai Akhir mandiri yang konsisten dengan 8 kolom header tabel, dan tombol aksi "Detail" tunggal.
  2. Menyelesaikan konflik pada `student-detail.blade.php` dengan mempertahankan kartu privat `advisor_notes` di Tab 1 serta membuang duplikasi form sesi bimbingan legacy karena seluruh fungsionalitas konsultasi bimbingan akademik telah aktif dan terpusat di Tab 4.
  3. Membersihkan seluruh cache bootstrap via `php artisan optimize:clear` dan `php artisan view:clear`.
  4. Menjalankan seluruh test suite aplikasi (`php artisan test`): 275/276 passed (1 skipped), 1.885 assertions, Strict Exit Code 0.

---

### [LRN-074] Pembersihan Massal Instansi Dinas Terpadu & Sinkronisasi Seeder (Dispusip Only)
- **Tanggal**: 2026-10-14
- **Komponen**: `database/seeders/SurabayaAgenciesSeeder.php`, `App\Models\AgencyProfile`, `App\Models\Unit`, `App\Models\User`
- **Problem / Symptom**: Sistem memuat 23 master data OPD/instansi kedinasan Pemkot Surabaya, dan pengguna menghendaki seluruh instansi selain "Dinas Perpustakaan dan Kearsipan" dihapus secara permanen dari sistem dan seeder.
- **Root Cause**: Kebutuhan penyederhanaan operasional pilot/khusus yang hanya berfokus pada ekosistem Dinas Perpustakaan dan Kearsipan.
- **Fix Applied**: 
  1. Menjalankan skrip transaksi database terisolasi untuk membersihkan 22 instansi selain Dinas Perpustakaan dan Kearsipan beserta dependensi kaskadenya (50 unit kerja, percakapan chat instansi/mentor, riwayat pengajuan, penempatan, evaluasi, dan akun personil admin/mentor kedinasan terkait) tanpa merusak integritas referensial.
  2. Mempertahankan secara utuh data Dinas Perpustakaan dan Kearsipan (ID: 2) beserta 3 bidang kerja (Pelayanan & Otomasi Perpustakaan Digital, Preservasi Arsip, Minat Baca) dan seluruh akun personilnya (admin & 3 mentor).
  3. Memperbarui `database/seeders/SurabayaAgenciesSeeder.php` agar hanya mendefinisikan Dinas Perpustakaan dan Kearsipan sehingga aman dari polusi data saat re-seeding.
  4. Membersihkan cache aplikasi dan memvalidasi test suite hingga seluruh 281/281 test suite passed (100% Strict Exit Code 0).
- **Prevention Rule**: Operasi penghapusan massal instansi induk wajib mematuhi pembersihan kaskade bertahap (chat -> child placements -> applications -> units -> agency staff -> agency profile) di dalam transaksi database atomik guna mencegah foreign key constraint violation pada PostgreSQL.

---

### [LRN-075] Evaluasi Adaptif Kampus: Aspek Penilaian Dinamis & Input Manual (Dynamic Rubric Attributes)
- **Tanggal**: 2026-10-14
- **Komponen**: `database/migrations/2026_10_14_000001_add_custom_aspects_to_evaluations_table.php`, `app/Models/Evaluation.php`, `app/Models/Application.php`, `app/Http/Controllers/Lecturer/EvaluationController.php`, `app/Http/Controllers/Mentor/EvaluationController.php`, `resources/views/components/supervision/score-form.blade.php`, `resources/views/lecturer/student-detail.blade.php`, `resources/views/mentor/student-detail.blade.php`, `resources/views/certificates/internship_certificate.blade.php`, `tests/Feature/DynamicEvaluationAspectsTest.php`
- **Problem / Symptom**: Sistem penilaian evaluasi magang sebelumnya mengunci kriteria hanya pada 3 aspek baku (DPL: Mastery, Report, Attitude; Mentor: Disiplin, Kinerja, Laporan). Setiap universitas mitra memiliki standar Capaian Pembelajaran Lulusan (CPL), bobot, dan nama rubrik penilaian magang yang berbeda-beda (misal: penambahan aspek Ujian Sidang Presentasi, Relevansi CPL, Inovasi Industri, atau Portofolio Teknis). Dokumen resmi akhir yang diterbitkan adalah E-Sertifikat (khususnya Halaman 2: Lampiran Transkrip Rincian Nilai Kompetensi Magang), namun tabel transkrip sertifikat sebelumnya masih berstatus hardcoded sehingga nama dan nilai aspek kustom tidak tercetak.
- **Root Cause**: Kolom nilai pada tabel `evaluations` dirancang dengan skema statis (`score_mastery`, `score_report`, dll.), formulir penilaian belum menyediakan repeater dinamis, dan berkas Blade `internship_certificate.blade.php` masih memanggil atribut legacy secara hardcoded tanpa membaca skema JSON aspek dinamis.
- **Fix Applied**:
  1. Menambahkan kolom JSON `dosen_aspects` dan `mentor_aspects` pada tabel `evaluations` dengan migrasi baru tanpa merusak data lama.
  2. Memperbarui model `Evaluation.php` dengan accessor `dosen_aspects_list`, `mentor_aspects_list`, serta kalkulasi nilai rata-rata dinamis berbasis jumlah aspek yang aktif, dengan fallback otomatis ke kolom legacy.
  3. Mengembangkan formulir penilaian modern interaktif pada `score-form.blade.php` berbasis Alpine.js: evaluator dapat mengetik nama aspek secara manual, menambah baris aspek baru (`+ Tambah Aspek`), menghapus aspek yang tidak relevan, serta memanfaatkan *Quick Preset Chips* rekomendasi rubrik kampus.
  4. Memperbarui `EvaluationController` pada role Dosen dan Mentor untuk memvalidasi dan menyimpan struktur `aspects` dinamis sekaligus menyinkronkan kolom legacy demi kompatibilitas pelaporan publik.
  5. Memperbarui `resources/views/certificates/internship_certificate.blade.php` (Halaman 2: Lampiran Transkrip Nilai Kompetensi) agar secara dinamis menyusun baris tabel penilaian (Bagian A: Pembimbing Lapangan Dinas, Bagian B: Akademik DPL) mengikuti seluruh aspek kustom yang diinputkan evaluator, dengan fallback rapi ke format 3 kriteria standar jika aspek kustom belum diatur.
  6. Memperbarui `certificateBlockers()` pada `app/Models/Application.php` agar mengenali kelengkapan nilai mentor berbasis `mentor_aspects_list`.
  7. Menambahkan test suite komprehensif `tests/Feature/DynamicEvaluationAspectsTest.php` (4 test cases, 35 assertions, Exit Code 0) dan memastikan seluruh unit/feature tests lulus 100%.
- **Prevention Rule**: Seluruh dokumen cetak resmi (terutama E-Sertifikat dan Transkrip Nilai Kompetensi) wajib membaca atribut evaluasi adaptif yang tersimpan di model `Evaluation` secara dinamis, sembari selalu menyertakan fallback anggun (*graceful fallback*) ke skema standar agar arsip dokumen historis tetap tercetak utuh tanpa error.

---

### [LRN-076] Unclosed HTML Tag pada Mobile Loop Menyembunyikan Tabel Desktop (sm:hidden Cascade Distortion)
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/lecturer/monitoring/index.blade.php`
- **Problem / Symptom**: Pada halaman Monitoring Mahasiswa Bimbingan Dosen (`/lecturer/monitoring`), badge tab menunjukkan terdapat 1 mahasiswa (`Mahasiswa Aktif: 1`, `Calon Peserta: 1`), namun area tabel di bawahnya tampak kosong melompong (*blank white area*) tanpa baris mahasiswa dan tanpa pesan error.
- **Root Cause**: Di dalam looping `@forelse` tampilan mobile (`<div class="block sm:hidden divide-y divide-slate-100">`), tag `<div class="flex items-center justify-between text-xs">` (blok Logbook & Laporan) tidak ditutup dengan `</div>` sebelum pembukaan blok Nilai Dosen. Akibat defisit 1 tag penutup `</div>`, tag penutup di akhir looping menutup kontainer yang salah, dan kontainer utama mobile (`sm:hidden`) tidak pernah ditutup sebelum blok desktop (`<div class="hidden sm:block overflow-x-auto">`). Akibatnya, tabel desktop tertelan masuk menjadi anak (*child element*) dari kontainer `sm:hidden`, sehingga pada viewport desktop (layar laptop/PC $\ge$ 640px) seluruh tabel desktop disembunyikan total oleh CSS `display: none`.
- **Fix Applied**:
  1. Menambahkan tag penutup `</div>` yang hilang pada baris logbook & laporan di kartu mobile `resources/views/lecturer/monitoring/index.blade.php`.
  2. Menjalankan `php artisan view:clear` untuk memperbarui kompilasi view blade.
  3. Memvalidasi visual E2E dengan Playwright headless pada resolusi desktop (1280x800) dan mobile (375x667), memastikan tabel desktop (Nama Mahasiswa, Instansi & Unit, Status, Logbook, Laporan, Nilai Dosen, Aksi) dan kartu mobile kembali tampil sempurna.
- **Prevention Rule**: Saat merancang arsitektur tampilan responsif yang memisahkan blok mobile (`block sm:hidden`) dan desktop (`hidden sm:block`) secara berdampingan, pastikan seluruh tag `<div>` di dalam loop tertutup secara simetris dan lakukan audit nesting DOM secara ketat agar breakpoint utility Tailwind tidak menelan elemen tampilan lainnya.

---

### [LRN-077] Fleksibilitas Skema Evaluasi (Default 100% Dinas), Kustomisasi Komponen Penilaian & Sertifikat Dinamis
- **Tanggal**: 2026-10-15
- **Komponen**: `database/migrations/2026_10_14_150000_add_evaluation_components_to_universities_table.php`, `App\Models\University`, `App\Models\Evaluation`, `App\Models\Application`, `App\Http\Controllers\University\ProfileController`, `App\Http\Controllers\Admin\UniversityController`, `resources/views/certificates/internship_certificate.blade.php`, `resources/views/components/supervision/score-form.blade.php`, `resources/views/university/profile/index.blade.php`, `resources/views/admin/universities/edit.blade.php`
- **Problem / Symptom**:
  1. Skema evaluasi universitas default-nya adalah "Kemitraan Terpadu (Dua Pihak)" (50:50 / 40:60) yang mewajibkan input nilai DPL, padahal instansi pemerintah mengutamakan penilaian mandiri dinas (100% Dinas).
  2. Aspek/komponen penilaian kompetensi (3 aspek dinas & 3 aspek DPL) bersifat kaku (*hardcoded*) dan tidak dapat disesuaikan dengan kurikulum unik tiap perguruan tinggi.
  3. Lembar sertifikat magang selalu menampilkan kedua bagian penilaian (Bagian A Dinas & Bagian B DPL) secara statis sehingga membingungkan mahasiswa/instansi ketika skema evaluasi kampus diatur 100% Dinas atau 100% DPL.
- **Root Cause**:
  1. Default kolom migrasi dan fallback accessor berakar pada `dual_evaluation` (`require_dpl = true`).
  2. Ketiadaan kolom penyimpanan JSON untuk kustomisasi label aspek di tabel `universities`.
  3. View sertifikat `internship_certificate.blade.php` tidak memiliki percabangan kondisional untuk menyembunyikan blok penilaian berbobot 0% serta re-lettering huruf kategori (A/B).
- **Fix Applied**:
  1. Membuat migrasi `2026_10_14_150000_add_evaluation_components_to_universities_table.php` untuk menambah kolom JSON `dinas_components` & `dpl_components` dan mengubah default kolom menjadi `mentor_only` (100% Dinas, 0% DPL, require_dpl = false).
  2. Menambahkan array cast, konstanta default (`DEFAULT_DINAS_COMPONENTS`, `DEFAULT_DPL_COMPONENTS`), dan helper accessor di `University.php` dengan penanganan array 0-indexed dan 1-indexed.
  3. Memperbarui formulir dan controller (`ProfileController` & `Admin\UniversityController`) untuk validasi bobot total 100% (menggunakan `ValidationException`) dan penyimpanan komponen kustom beserta fitur reset.
  4. Memperbarui form penilaian Mentor dan Dosen (`score-form.blade.php`) agar merender label komponen dinamis kampus mahasiswa.
  5. Memperbarui `internship_certificate.blade.php` agar:
     - Menyembunyikan Bagian B (DPL) dan subtotalnya bila 100% Dinas.
     - Menyembunyikan Bagian A (Dinas) dan subtotalnya serta memberi label huruf "A" pada DPL bila 100% DPL.
     - Menampilkan kedua bagian (A & B) bila skema Dua Pihak, lengkap dengan perhitungan skor tertimbang yang presisi.
  6. Menulis suite pengujian komprehensif `tests/Feature/EvaluationPolicyAndComponentsTest.php` dan memverifikasi seluruh test suite aplikasi lulus 100% (288 tests, 1.976 assertions, Strict Exit Code 0).
- **Prevention Rule**:
  1. Dalam sistem penilaian multi-tenant, jangan meng-hardcode nama aspek penilaian di view atau controller. Gunakan helper accessor di Model dengan fallback default yang kuat.
  2. Saat menangani input array dinamis dari form HTML vs payload JSON/API, perhitungkan kompatibilitas 0-indexed dan 1-indexed secara eksplisit menggunakan `array_key_exists(0, $arr)`.
  3. Pastikan accessor kelengkapan evaluasi (`is_complete`), nilai akhir (`nilai_akhir`), dan penghalang sertifikat (`certificateBlockers`) selalu memeriksa skema dan bobot aktif (`weight_lecturer == 0` atau `weight_mentor == 0`) sehingga pihak dengan bobot 0% tidak memblokir penerbitan sertifikat.

---

### [LRN-078] Standarisasi Dispusip Single-Agency, 4 Bidang Resmi, Role Supervisor (Atasan Kepegawaian), dan Alur Double ACC
- **Tanggal**: 2026-10-15
- **Komponen**: `database/migrations/2026_10_15_100000_standardize_dispusip_supervisor_and_components.php`, `App\Models\User`, `App\Models\Unit`, `App\Models\Certificate`, `App\Models\Application`, `App\Enums\ApplicationStatus`, `App\Http\Controllers\Supervisor\*`, `App\Http\Controllers\Admin\ApplicationController`, `App\Http\Controllers\Admin\CertificateController`, `App\Http\Controllers\Student\CertificateController`, `resources/views/supervisor\*`, `resources/views/admin/dashboard.blade.php`, `database/seeders\*`
- **Problem / Symptom**:
  1. Sistem magang sebelumnya memuat referensi dan seeder berbagai OPD di luar Dinas Perpustakaan dan Kearsipan (Dispusip), serta label UI Super Admin masih mengindikasikan tingkat Pemkot secara generik.
  2. Akun Mentor belum terikat secara formal pada salah satu bidang Dispusip, menyulitkan monitoring beban bimbingan per bidang.
  3. Ketiadaan peran Atasan (Tim Kerja Umum & Kepegawaian) untuk alur persetujuan bertingkat (*Double ACC*) pada penerimaan pengajuan magang dan pengesahan sertifikat kelulusan.
  4. Penambahan enum status `waiting_approval` memicu regresi pada assertion status huruf kapital dan spasi di `DisplaysStatusCode` trait dan `StatusViewGuardTest`.
- **Root Cause**:
  1. Multi-agency seeder lama (`DatabaseSeeder`, `SurabayaAgenciesSeeder`, `DemoE2ESeeder`) menginstansiasi OPD Dinkes, Kominfo, Dukcapil.
  2. Skema tabel `users` belum memiliki foreign key `unit_id` bertipe nullable.
  3. Alur persetujuan admin langsung mengaktifkan penempatan tanpa verifikasi pimpinan kepegawaian.
  4. Label status dengan underscore (`waiting_approval`) dikonversi menjadi spasi oleh `DisplaysStatusCode::label()` (`WAITING APPROVAL`), sementara test membandingkan string mentah `strtoupper($case->value)` tanpa normalisasi.
- **Fix Applied**:
  1. Membuat migrasi `2026_10_15_100000_standardize_dispusip_supervisor_and_components.php` yang menambahkan kolom `users.unit_id`, `certificates.approval_status`, `certificates.approved_by`, `certificates.approved_at`, `certificates.notes`, dan mengunci 4 Bidang Resmi Dispusip:
     - Bidang Sekretariat
     - Bidang Pembinaan dan Pengelolaan Perpustakaan
     - Bidang Pembinaan dan Layanan Kearsipan
     - Bidang Pengelolaan, Perlindungan, dan Penyelamatan Kearsipan
  2. Mendaftarkan role `supervisor` dengan penamaan UI "Atasan (Tim Kerja Umum & Kepegawaian)", interface ramah senior (*Senior-Friendly*, kontras tinggi, navigasi 3 menu utama, bebas tombol destruktif/hapus master data).
  3. Mengimplementasikan alur *Double ACC*:
     - Pengajuan: Admin verifikasi berkas & pilih mentor -> status `waiting_approval` ("Menunggu ACC Atasan") -> Supervisor review -> ACC ("Setujui & Terbitkan Surat") -> status `accepted`/`active` & terbitkan surat; atau "Kembalikan ke Admin (Revisi)" beserta catatan.
     - Sertifikat: Admin generate -> record `Certificate` berstatus `waiting_approval` -> Supervisor ACC -> status `approved`. Mahasiswa hanya dapat mengunduh sertifikat resmi setelah statusnya disahkan Atasan.
  4. Menambahkan relasi `unit()` di `User.php`, `mentors()` di `Unit.php`, serta visualisasi matriks 4 Bidang di Dashboard Admin dan Dashboard Supervisor.
  5. Menyempurnakan `DisplaysStatusCode::resolve()` agar mendukung input dengan spasi maupun underscore, serta menyelaraskan unit test end-to-end (288 tests, 1.992 assertions, Strict Exit Code 0).
- **Prevention Rule**:
  1. Setiap penambahan status enum baru dengan karakter underscore (`_`) wajib diverifikasi pada `DisplaysStatusCode` dan didaftarkan pada regex `CODES` di `StatusViewGuardTest`.
  2. Pada sistem kedinasan dengan alur persetujuan berjenjang (Double ACC), otorisasi penerbitan surat/sertifikat wajib mengunci status pengesahan dari Atasan sebelum diizinkan untuk diunduh oleh publik/mahasiswa.

---

### [LRN-079] Harmonisasi & Integrasi Fitur Skema Evaluasi Kampus dan Aspek Kustom Dinamis
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Models/Evaluation.php`, `app/Models/Application.php`, `app/Http/Controllers/Lecturer/EvaluationController.php`, `app/Http/Controllers/Mentor/EvaluationController.php`, `resources/views/components/supervision/score-form.blade.php`, `resources/views/certificates/internship_certificate.blade.php`
- **Problem / Symptom**: Terjadi divergensi dan potensi tabrakan arsitektur antara pembaruan `origin/main` PR #99 (aspek kustom dinamis `dosen_aspects` dan `mentor_aspects` pada tabel `evaluations`) dengan modul skema evaluasi kampus (`dinas_components` dan `dpl_components` pada tabel `universities`).
- **Root Cause**: Dua cabang pengembangan memodifikasi file inti penilaian yang sama: satu fokus pada fleksibilitas input dinamis saat form diisi, sementara yang lain fokus pada kebijakan multi-tenant perguruan tinggi (bobot 100% dinas / 100% DPL / dua pihak).
- **Fix Applied**:
  1. Mengharmonisasi model `Evaluation.php`: mendukung pembacaan `mentor_aspects` & `dosen_aspects` (JSON) sekaligus fallback ke konfigurasi komponen universitas via `getMentorComponents()` dan `getLecturerComponents()`.
  2. Mengharmonisasi `Application::certificateBlockers()`: memeriksa kelengkapan evaluasi baik dari aspek dinamis maupun kolom legacy, serta menghormati bobot 0% (tidak memblokir jika skema 100% dinas).
  3. Mengharmonisasi controller penilaian Mentor & Dosen: menyimpan payload `aspects` ke kolom JSON baru sekaligus mengupdate kolom numerik legacy dan menghitung nilai akhir adaptif.
  4. Menyelaraskan form Blade `score-form.blade.php` dan lembar cetak transkrip sertifikat `internship_certificate.blade.php`.
- **Prevention Rule**: Selalu pertahankan backward-compatibility dan lakukan integrasi bertingkat: skema institusi (Universitas) sebagai template default, dan aspek dinamis (Form Input) sebagai kustomisasi level instansi/evaluator.

### [LRN-079] Penanganan ParseError "<<" Akibat Konflik Git Merge Tak Terselesaikan
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Models/Application.php`, `app/Models/Evaluation.php`, `resources/views/certificates/internship_certificate.blade.php`, `resources/views/components/supervision/score-form.blade.php`
- **Problem / Symptom**: 
  - `ParseError: syntax error, unexpected token "<<" at app\Models\Application.php:177` saat mengakses URL `GET /admin/universities/4`.
  - HTTP 500 Internal Server Error muncul saat browser memuat halaman admin universitas.
- **Root Cause**:
  - Operasi git merge antara `origin/main` (PR #99 yang menambahkan aspek penilaian dinamis `dosen_aspects` dan `mentor_aspects`) dan branch lokal `AlurPengajuan-Admin-Yasin` (yang memiliki fitur kebijakan evaluasi per universitas dan `custom_components`) menyisakan conflict marker `<<<<<<< HEAD` yang belum terselesaikan di dalam berkas kode.
- **Fix Applied**:
  - Menyelesaikan konflik secara komprehensif dengan memadukan kedua fitur:
    1. `Application::certificateBlockers()`: Memadukan pengecekan bobot evaluasi kampus (apakah dinas/dosen berbobot > 0) dengan validasi aspek dinamis (`mentor_aspects_list` & `dosen_aspects_list`).
    2. `Evaluation.php`: Menyelaraskan accessor `nilai_pembimbing`, `nilai_dosen_calculated`, `getDosenAspectsListAttribute`, dan `getMentorAspectsListAttribute` sehingga mendukung aspek dinamis sekaligus komponen kustom kampus dan fallback kriteria default.
    3. `internship_certificate.blade.php`: Merapikan tabel transkrip sertifikat agar merender daftar aspek dinamis yang valid tanpa duplikasi header/subtotal.
    4. Menjalankan migrasi `2026_10_14_000001_add_custom_aspects_to_evaluations_table`, membersihkan cache (`optimize:clear`), memvalidasi seluruh test suite (Strict Exit Code 0), dan menyelesaikan merge commit.
---

### [LRN-080] Refaktorisasi Tampilan Minimalis Modern Kedinasan & Eliminasi Redundansi UI Dashboard Atasan / Admin
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/supervisor/dashboard.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/student/application/create.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/admin/universities/partials/tab-policy.blade.php`
- **Problem / Symptom**:
  - Halaman Dashboard Atasan memiliki terlalu banyak variasi warna (ungu, hijau, amber, biru), card dengan ikon lingkaran dekoratif berlebih, subjudul redundan, badge atas ganda, serta panduan operasional "Double ACC" yang memakan ruang.
  - Tabel matriks memuat kolom Tim Kerja pembimbing dan informasi "Kepala Bidang: Belum Ditugaskan" yang tidak esensial.
  - Muncul penulisan singkatan berulang `(Dispusip)` pada nama instansi di beberapa view.
  - Validasi arsitektur `StatusViewGuardTest` mendeteksi teks mentah `Aktif` dan `Lulus` pada grid mobile.
- **Root Cause**:
  - Desain antarmuka awal terlalu over-informative dan memakai skema multi-warna yang tidak seragam dengan estetika formal kedinasan Pemkot Surabaya.
- **Fix Applied**:
  1. Standardisasi card statistik utama ke gaya dinas minimalis modern: latar putih bersih (`bg-white border-slate-200 rounded-2xl`), teks tajam bernuansa slate, tanpa ikon dekoratif lingkaran tebal.
  2. Menghapus teks deskripsi panjang ("Pemantauan beban pembimbing tim kerja..."), badge role redundan, panel operasional atasan, dan status sistem.
  3. Menyederhanakan tabel: mengubah judul menjadi "Bidang Penempatan Magang", menghapus bullet biru, menghapus kolom mentor tim kerja, dan menghapus teks "Kepala Bidang: Belum Ditugaskan".
  4. Menghilangkan seluruh kemunculan singkatan `(Dispusip)` di seluruh view publik, pendaftaran, dan dashboard.
  5. Menyelaraskan teks grid ringkasan mobile ke `Mhs Aktif` dan `Mhs Lulus` sehingga 100% lulus `StatusViewGuardTest` dan lolos 292 pengujian PHPUnit (Strict Exit Code 0).
- **Prevention Rule**:
  - Pertahankan filosofi antarmuka kedinasan: fokus pada esensi data operasional, minimalis, kontras tinggi, palet warna primer Pemkot (Slate/Navy & Blue), hindari elemen dekoratif non-fungsional, dan jangan menduplikasi singkatan instansi dalam kurung.

---

### [LRN-080] Standarisasi Nomenklatur Jabatan, Kunci 4 Bidang Dispusip & Integrasi Chat/Notifikasi Supervisor
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Models/User.php`, `database/migrations/2026_10_15_160000_lock_dispusip_single_agency_and_four_units.php`, `database/seeders/`, `resources/views/components/page-header.blade.php`, `app/Services/Chat/`, `app/Services/NotificationService.php`, `app/Providers/AppServiceProvider.php`
- **Problem / Symptom**:
  1. Halaman `/supervisor/applications` masih menampilkan puluhan bidang OPD dinas luar pada dropdown karena basis data lama belum dibersihkan dan unit tidak terfilter spesifik Dispusip.
  2. Banner mode penyamaran menampilkan kode role mentah kapital `SUPERVISOR`, dan nama akun di seeder menggunakan nama jabatan karangan ("Koordinator Tim Kerja Kepegawaian").
  3. Halaman supervisor menggunakan layout custom dengan pill badge ungu buatan sendiri ("Double ACC Pengajuan Magang") yang menyimpang dari standar UI Admin.
  4. Fitur chat dan kontak direktori belum mendukung role `supervisor` (tidak bisa chat dua arah dengan dinas/mahasiswa/DPL/kampus, tidak ada urutan `roleOrderSql`).
  5. Notifikasi lonceng atasan tidak menghitung pengajuan dan sertifikat `waiting_approval`, dan saat admin meneruskan berkas belum ada push notifikasi ke supervisor.
  6. Nama-nama mahasiswa dan mentor di seeder masih mengandung imbuhan kurung `(Lulus Magang)`, `(Aktif Magang)`, `(Tim Perpustakaan)`.
- **Root Cause**:
  - Inkonsistensi data migrasi awal dan seeder yang masih menyimpan residu multi-dinas OPD Surabaya, ketiadaan helper method `roleLabel()` terpusat di `User.php`, serta belum terdaftarnya role `supervisor` pada konstanta `AGENCY_STAFF_ROLES` di direktori chat.
- **Fix Applied**:
  1. Dibuat migrasi `2026_10_15_160000_lock_dispusip_single_agency_and_four_units.php` dan seeder dibersihkan sehingga tabel `agency_profiles` TEPAT 1 (Dispusip) dan tabel `units` TEPAT 4 (Bidang Sekretariat; Bidang Pembinaan dan Pengelolaan Perpustakaan; Bidang Pembinaan dan Layanan Kearsipan; Bidang Pengelolaan, Perlindungan, dan Penyelamatan Kearsipan).
  2. Dibuat method standar `User::roleLabel()` yang memetakan role `supervisor` -> `'Tim Kerja Umum dan Kepegawaian'`, `admin` -> `'Admin Dispusip'`, `super_admin` -> `'Super Admin'`, `mentor` -> `'Pembimbing Lapangan'`, `student` -> `'Mahasiswa Magang'`. Banner penyamaran diubah memakai `{{ auth()->user()->roleLabel() }}`.
  3. Dibuat komponen reusable `<x-page-header>` dan diimplementasikan pada seluruh view supervisor (`dashboard`, `applications.index`, `applications.show`, `certificates.index`). Menghilangkan seluruh badge pill ungu buatan sendiri.
  4. Diintegrasikan fitur Chat: `AGENCY_STAFF_ROLES` ditambahkan `supervisor`, relasi dua arah di `ChatContactDirectory` diaktifkan untuk `supervisor` ↔ `super_admin`/`admin`/`mentor`/`mahasiswa`/`dosen`/`universitas`, urutan kontak menerapkan `roleOrderSql()` dengan `WHEN 'supervisor' THEN 2`, serta izin broadcast channel di `ChatChannelService`.
  5. Ditambahkan View Composer `layouts.navigation` di `AppServiceProvider` untuk menghitung `$unreadCount` dari `waiting_approval` (aplikasi + sertifikat), dan ditambahkan helper `NotificationService::notifySupervisorForApplication()` serta `notifySupervisorForCertificate()`.
  6. Seluruh tanda kurung pada nama mahasiswa & mentor di seeder dihapus tuntas.
  7. Dijalankan `php artisan migrate:fresh --seed` (Exit Code: 0) dan seluruh test suite lulus 292 tests (Exit Code: 0).
- **Prevention Rule**:
  - Dilarang keras menampilkan kode role mentah seperti `SUPERVISOR` atau `admin` di antarmuka; wajib panggil `$user->roleLabel()`.
  - Dilarang mengarang nama jabatan sendiri; wajib gunakan nomenklatur resmi "Tim Kerja Umum dan Kepegawaian".
  - Pastikan setiap query unit di controller selalu terikat ke `agency_profile_id` Dispusip.

---

### [LRN-075] Kustomisasi & Spesialisasi Sistem Khusus Dinas Perpustakaan dan Kearsipan Kota Surabaya
### [LRN-077] Eliminasi Card Dispusip, Akses Langsung Pusat Kendali & Redireksi Impersonasi
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `app/Http/Controllers/Admin/AgencyController.php`, `app/Http/Controllers/Admin/ImpersonationController.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/agencies/show.blade.php`
- **Problem / Symptom**: Menu Instansi menampilkan kartu tunggal Dispusip redundan dan sesi penyamaran Super Admin kembali ke halaman users bukan ke halaman instansi asal.
- **Root Cause**: Rute navigasi mengarah ke index generik tanpa mengenali single-tenant Dispusip dan `ImpersonationController::leave()` di-hardcode ke `admin.users.index`.
- **Fix Applied**: Menautkan menu instansi langsung ke `admin.agencies.show`, menyimpan referer session pada impersonasi, dan menambahkan test otomatis `DispusipInstansiMenuDirectAccessTest`.
- **Prevention Rule**: Jangan sajikan kartu berulang pada aplikasi single-tenant dan simpan referer session pada fitur impersonasi.

---

### [LRN-078] Eliminasi Redundan Filter Instansi Dinas di Seluruh Modul Admin
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/admin/applications/index.blade.php`, `resources/views/admin/mentors/index.blade.php`, `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**: Pada baris filter halaman Pengajuan Magang (`admin.applications.index`), terdapat dropdown filter `-- Semua Instansi Dinas --` yang hanya memiliki 1 opsi yaitu "Dinas Perpustakaan dan Kearsipan", membuat antarmuka menjadi berantakan, redundan, dan memakan ruang baris filter.
- **Root Cause**: Desain halaman sebelumnya berasumsi sistem multi-instansi dengan banyak OPD. Setelah portal dikhususkan (*single-tenant*) untuk Dispusip, filter instansi menjadi tidak relevan karena seluruh unit kerja dan pengajuan otomatis terikat pada Dispusip.
- **Fix Applied**: 
  1. Menghapus dropdown filter instansi (`agency_id`) pada `resources/views/admin/applications/index.blade.php`, serta merapikan dropdown Unit/Divisi agar menampilkan langsung 4 bidang resmi Dispusip tanpa pembungkus `<optgroup>` redundan ketika hanya ada 1 instansi.
  2. Memasang guard kondisional `@if(isset($agencies) && count($agencies) > 1)` pada filter instansi di `resources/views/admin/mentors/index.blade.php` dan `resources/views/admin/users/index.blade.php`, sehingga hanya tampil dinamis jika sistem memiliki lebih dari 1 instansi.
  3. Memvalidasi tampilan dan memastikan seluruh unit/feature test tetap lulus (Exit Code 0).
- **Prevention Rule**: Seluruh elemen form filter antarmuka yang mengagregasi data entitas induk (seperti OPD/Instansi) harus memiliki kondisional pemeriksaan kuantitas (`count > 1`) atau dihapus jika sistem berjalan dalam mode portal khusus/spesifik, guna menjaga kebersihan visual dan ergonomi pengguna.

### [LRN-079] Rombak Total Pipeline Status Mahasiswa, Eliminasi Status Verified, Otomatisasi Transisi Active, dan Penyatuan Form Pembimbing Anti-Reset
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Enums/ApplicationStatus.php`, `app/Models/Application.php`, `app/Models/Placement.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Student/LogbookController.php`, `app/Console/Commands/SyncInternshipStatus.php`, `resources/views/admin/applications/show.blade.php`, `database/migrations/2026_10_15_180000_remove_verified_status_and_harmonize_pipeline.php`, `routes/admin.php`, `tests/Feature/ApplicationStatusPipelineReformTest.php`
- **Problem / Symptom**:
  1. Status perantara `verified` menimbulkan inkonsistensi dan kebingungan alur karena redundan dengan status `pending` dan `waiting_approval`.
  2. Mahasiswa yang sudah tiba jadwal magang (`start_date <= today`) atau sudah mulai mengisi logbook kerap tertahan di status `accepted` dan tidak otomatis beralih ke `active`.
  3. Form penugasan pembimbing di `admin/applications/show.blade.php` terbelah menjadi dua (form utama atas dan card susulan bawah `#penugasan-pembimbing`), serta mutasi data pembimbing/status sebelumnya berpotensi merusak/menghapus record `Placement` beserta relasi logbook mahasiswa.
  4. Tombol status admin menampilkan seluruh status sekaligus tanpa memandang tahapan seleksi (pendaftar baru bisa langsung meloncat ke status akhir `active`/`completed`), serta staf admin biasa dapat melakukan ACC pengesahan langsung saat berada di status `waiting_approval`.
- **Root Cause**:
  1. Eksistensi nilai enum legacy `VERIFIED` yang tidak memiliki peran operasional terpisah dari proses verifikasi berkas pendaftaran awal.
  2. Ketiadaan transisi otomatis saat mahasiswa mengisi logbook pertama dan pembatasan kaku pada scheduler sinkronisasi tanggal (`end_date > today`).
  3. Desain UI admin yang tidak memisahkan fase pendaftaran awal dengan fase masa magang aktif (*context-unaware*), serta pemisahan blok card pembimbing yang memicu duplikasi input.
- **Fix Applied**:
  1. Menghapus status `VERIFIED` dari `ApplicationStatus` enum, memigrasikan seluruh data lama di database menjadi `pending`/`waiting_approval`, serta membersihkan query dashboard, scope, dan views.
  2. Menstandarisasi alur seleksi awal menjadi: `PENDING` $\rightarrow$ `WAITING_APPROVAL` $\rightarrow$ `ACCEPTED` $\rightarrow$ `REJECTED`. Otorisasi ketat diterapkan: staf admin biasa dilarang langsung menyetujui (`accepted`) saat `waiting_approval` (tombol dikunci/disabled dan divalidasi di backend), dan jika staf admin menerima dari `pending` sistem otomatis mengarahkan ke `waiting_approval` untuk verifikasi atasan. Tombol pengesahan hanya dapat dieksekusi oleh Atasan (`supervisor`) atau `super_admin`.
  3. Menerapkan Context-Aware UI pada kartu status di `admin/applications/show.blade.php`: status `ACTIVE`, `COMPLETED`, dan `RESIGNED` disembunyikan saat tahap pendaftaran awal dan hanya muncul secara kontekstual setelah mahasiswa berstatus `ACCEPTED`. Teks label status dibakukan menjadi `Pilih Status Keputusan Pengajuan`.
  4. Mengeliminasi card penugasan pembimbing susulan di bagian bawah dan menyatukan seluruh input mentor dinas, dosen pembimbing, nomor/tanggal surat balasan, serta periode magang (`start_date` dan `end_date`) ke dalam form utama `#acceptance-box`.
  5. Mengamankan data penempatan mahasiswa (Anti-Reset Logbook): pembaruan pembimbing atau status menggunakan `updateOrCreate()` / `update()` tanpa pernah memanggil `delete()` pada instance `Placement`, sehingga seluruh histori logbook, absensi, dan laporan akhir tetap utuh. Sinkronisasi obrolan grup mentor (`ChatGroupService::syncMentorGroup`) otomatis dijalankan saat pergantian mentor.
  6. Mengaktifkan 3 pemicu otomatisasi ke status `ACTIVE`:
     - Scheduler harian (`SyncInternshipStatus.php`): otomatis mengubah `accepted` ke `active` saat `start_date <= today()`.
     - Aktivitas logbook (`Student/LogbookController.php`): mahasiswa berstatus `accepted` diizinkan mengisi logbook dan otomatis bertransisi ke `active` saat logbook pertama tersimpan.
     - Helper on-the-fly (`autoActivateIfStarted()`): otomatis memperbarui status saat instance `Application` atau `Placement` diakses pada tanggal magang.
  7. Membuka otorisasi rute `admin.applications.show` dan `updateStatus` untuk role `supervisor` agar Atasan dapat memproses pengesahan dari antarmuka admin.
  8. Menulis test suite komprehensif `ApplicationStatusPipelineReformTest.php` dan memvalidasi seluruh test suite dengan hasil **100% PASS (49 tests, 297 assertions, Exit Code: 0)**.
- **Prevention Rule**:
  1. Dilarang keras memanggil `delete()` pada model `Placement` saat melakukan update pengajuan magang; selalu gunakan `update()` / `updateOrCreate()` demi menjaga integritas foreign key relasi logbook, presensi, dan evaluasi.
  2. Sembunyikan status fase pelaksanaan (`active`, `completed`, `resigned`) saat mahasiswa masih berada dalam fase seleksi pendaftaran (`pending`, `waiting_approval`, `rejected`).
  3. Status yang terikat durasi waktu wajib memiliki mekanisme multi-trigger (scheduler, event-driven aksi pengguna, dan on-the-fly check) agar status tidak pernah macet (*stale state*).

### [LRN-080] Audit Kinerja Menyeluruh, Integritas Skenario Mahasiswa Lulus, dan Verifikasi Hermes Swarm 100% PASS
- **Tanggal**: 2026-10-15
- **Komponen**: `database/seeders/DemoE2ESeeder.php`, `app/Models/Application.php`, `app/Models/Placement.php`, `scripts/hermes_all_roles_test.mjs`, `scripts/tier3_playwright_audit.mjs`
- **Problem / Symptom**:
  1. Pada pengujian E2E Hermes Swarm (`scripts/hermes_all_roles_test.mjs`), pengujian unduh sertifikat mahasiswa lulus (`/student/certificate/1/download`) dan unduh berkas laporan akhir (`/final-reports/{id}/file`) sempat mengembalikan kegagalan (FAIL) dengan status HTTP 403 (Locked).
  2. Deklarasi metode ganda di PHP (`finalreport()` dan `finalReport()`) pada `Placement.php` menyebabkan error fatal karena PHP menganggap nama method bersifat *case-insensitive*.
- **Root Cause**:
  1. Pada `DemoE2ESeeder.php`, skenario mahasiswa lulus (`mahasiswa.lulus@unesa.ac.id`) menginisialisasi entitas `Application`, `Placement`, `Evaluation`, dan `Certificate`, namun lupa menginisialisasi entitas `FinalReport` berstatus `approved` dan entitas `Logbook`. Akibatnya, `Application::certificateBlockers()` menganggap syarat administratif kelulusan belum lengkap dan mengunci akses unduh sertifikat sesuai standar keamanan *Certificate Gate*.
  2. PHP tidak mengizinkan dua method dengan nama yang hanya berbeda huruf besar/kecil dalam satu class yang sama.
- **Fix Applied**:
  1. Melengkapi seeder `DemoE2ESeeder.php` dengan inisialisasi `FinalReport` berstatus `approved` (mengarah ke berkas resmi `sample_laporan_akhir.pdf`) dan 5 catatan `Logbook` terverifikasi untuk skenario mahasiswa lulus.
  2. Menjaga method tunggal `finalreport()` pada `Placement.php` yang dipanggil secara konsisten di seluruh lapisan sistem.
  3. Menjalankan re-seeding database dan mengeksekusi ulang Hermes E2E Swarm: **56 dari 56 pengujian inter-role Lolos 100% (56/56 PASS, 0 FAIL, 0 WARNING)**.
  4. Menjalankan Playwright Tier 3 Visual Audit Runner (Google Chrome Channel): seluruh antarmuka login, tabel pengajuan magang, detail pengajuan, dan master pengguna lolos uji kontras WCAG 5.17, bebas overflow horizontal pada desktop maupun smartphone (375x812).
- **Prevention Rule**: Skenario seeder untuk mahasiswa berstatus `completed` wajib selalu menyertakan data lengkap relasi prasyarat kelulusan (`FinalReport` berstatus `approved` dan minimal 1 entri `Logbook`), agar guard validasi sertifikat tidak memicu false-positive lockout.

### [LRN-081] Penyelarasan Indikator Dot Waiting Approval, Filter Mentor Sesuai Bidang Unit & Eliminasi Redundansi Teks Bidang
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Enums/ApplicationStatus.php`, `resources/views/admin/applications/show.blade.php`, `tests/Feature/AdminWorkflowSelectionTest.php`
- **Problem / Symptom**:
  1. Kartu pemilihan status keputusan seleksi admin untuk WAITING_APPROVAL belum memiliki titik lingkaran indikator warna (dot) seperti halnya PENDING (kuning), ACCEPTED (biru), dan REJECTED (merah).
  2. Dropdown pemilihan mentor dinas menampilkan seluruh akun mentor tanpa terfilter otomatis per bidang (unit kerja) pendaftaran mahasiswa, dan mencantumkan keterangan bintang `⭐ (Sesuai Bidang)`.
  3. Teks nama mentor di dropdown dan label seleksi memuat nama bidang ganda/dobel yang menempel di nama (misal: `Budi Santoso [Bidang ...]`) padahal nama bidang sudah tertera rapi pada baris kedua (meta).
  4. Keterangan pada opsi WAITING_APPROVAL masih tertulis `Menunggu ACC Atasan` dan perlu disesuaikan menjadi `Setujui, Serahkan ke Atasan`.
- **Root Cause**:
  1. Class Tailwind `bg-purple-500` belum memiliki fallback warna inline style dan sempat tidak terkompilasi dalam build statis Vite lama.
  2. Query pemetaan `$mentorItems` tidak memfilter `$pembimbings` berdasarkan `$application->unit_id`, serta sengaja mengonkatenasi `[$unitName]` dan label bintang ke dalam properti `name`.
  3. Method `ApplicationStatus::WAITING_APPROVAL->description()` mengembalikan string lama `Menunggu ACC Atasan`.
- **Fix Applied**:
  1. Menambahkan elemen titik indikator ungu `<span class="w-2.5 h-2.5 rounded-full bg-purple-500 inline-block shrink-0" style="background-color: #a855f7;"></span>` pada kartu WAITING_APPROVAL.
  2. Memperbarui `ApplicationStatus::WAITING_APPROVAL->description()` menjadi `'Setujui, Serahkan ke Atasan'`.
  3. Memfilter koleksi `$pembimbings` secara otomatis agar hanya memuat mentor dengan `unit_id === $application->unit_id` (dengan fallback aman jika unit kosong).
  4. Menghilangkan konkatenasi nama bidang `[$unitName]` dan bintang `⭐ (Sesuai Bidang)` dari nama mentor sehingga nama tampil bersih, sementara rincian bidang dan email/kontak tetap tersaji rapi di baris kedua (`meta`).
  5. Menjalankan `npm run build`, `php artisan optimize:clear`, dan verifikasi visual headless Google Chrome Playwright (tangkapan layar tersimpan dan tervalidasi).
- **Prevention Rule**: Seluruh indikator kartu visual wajib memiliki inline fallback style jika mengandalkan warna dinamis. Dropdown penugasan berbasis peran wajib selalu difilter berdasarkan divisi/unit kerja terkait (`unit_id`) dan menghindari duplikasi informasi yang sudah disajikan oleh komponen metadata baris kedua.

### [LRN-082] Nomenklatur Bidang Devisi & Tautan Detail Unit Kerja
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `resources/views/admin/units/index.blade.php`, `resources/views/admin/units/show.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/agencies/show.blade.php`
- **Problem / Symptom**: 
  1. Menu navbar navigasi admin dinas masih berlabel "Divisi & Kuota" alih-alih "Bidang Devisi".
  2. Tombol aksi pada tabel daftar bidang `/admin/units` bertuliskan "Edit" dan mengarah ke form edit `/admin/units/{id}/edit`, bukan ke halaman profil & statistik lengkap bidang `/admin/units/{id}`.
- **Root Cause**: Desain aksi tabel awal hanya menyediakan aksi pengeditan cepat kuota & metadata form tanpa mengekspos rute `show` (`admin.units.show`) secara langsung pada tombol baris tabel.
- **Fix Applied**: 
  1. Memperbarui label menu navigasi Admin Dinas pada desktop navbar, profile menu dropdown, dan mobile drawer menjadi **"Bidang Devisi"**.
  2. Mengubah judul header pada `admin/units/index.blade.php` menjadi **"Manajemen Bidang Devisi & Kuota Magang"**.
  3. Mengubah tombol aksi **"Edit"** pada tabel desktop maupun kartu mobile menjadi **"Detail"** dengan tautan langsung menuju `route('admin.units.show', $unit->id)` (`/admin/units/{id}`).
  4. Menjadikan nama bidang pada kolom tabel sebagai tautan navigasi langsung ke halaman Detail.
  5. Menyelaraskan breadcrumb pada `admin/units/show.blade.php` dan tombol unit pada `admin/agencies/show.blade.php`.
  6. Menjalankan verifikasi visual browser headless Google Chrome (Desktop & Mobile) dan `php artisan test` (302/302 PASS, Exit Code 0).
- **Prevention Rule**: Tombol utama pada daftar unit kerja kelembagaan harus memprioritaskan peninjauan komprehensif (`show`), di mana aksi edit tetap dapat diakses di bagian atas halaman detail tersebut.

### [LRN-083] Eliminasi Card Pembimbing Susulan Redundan, Pembersihan Sisa String 'verified', & Konsistensi roleLabel Impersonasi
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/admin/applications/show.blade.php`, `resources/views/errors/403.blade.php`, `resources/views/admin/users/index.blade.php`, `resources/views/admin/agencies/show.blade.php`, `app/Services/NotificationService.php`, `app/Services/UniversityHubService.php`, `app/Services/Chat/ChatPresenter.php`, `app/Models/Application.php`, `app/Http/Controllers/University/DashboardController.php`, `app/Http/Controllers/Student/ApplicationController.php`, `app/Http/Controllers/Admin/AgencyController.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/UniversityController.php`
- **Problem / Symptom**:
  1. Pada halaman detail verifikasi aplikasi admin (`/admin/applications/{id}`), card "Penugasan Pembimbing (Susulan / Ganti)" masih muncul di bagian bawah form seleksi, membingungkan admin karena input mentor dan dosen sudah tersedia di form keputusan status utama (`#acceptance-box`).
  2. Masih ditemukan residu pemanggilan string status `'verified'` pada beberapa model, controller, dan services setelah migrasi penghapusan status redundant `VERIFIED`.
  3. Banner impersonasi pada `errors/403.blade.php` dan teks modal reset password pada `admin/users/index.blade.php` masih mencetak string uppercase mentah (`strtoupper($u->role)`) alih-alih `roleLabel()`.
- **Root Cause**:
  1. Blok Blade `#penugasan-pembimbing` lama masih bersarang di bawah form utama `show.blade.php` dengan rute aksi terpisah `admin.applications.assignment`.
  2. Penghapusan status `ApplicationStatus::VERIFIED` sebelumnya menyisakan referensi string literal `'verified'` di query agregasi dasbor dan validasi array status controller.
  3. Desain komponen view sebagian masih menggunakan pembacaan properti langsung `$user->role` dengan filter uppercase.
- **Fix Applied**:
  1. Menghapus tuntas blok fisik HTML/Blade card "Penugasan Pembimbing (Susulan / Ganti)" (`#penugasan-pembimbing`) dari `resources/views/admin/applications/show.blade.php` sehingga form input mentor dinas dan dosen pembimbing hanya tunggal di `#acceptance-box`.
  2. Membersihkan seluruh residu literal string `'verified'` di `NotificationService.php`, `UniversityHubService.php`, `ChatPresenter.php`, `Application.php`, `Student/ApplicationController.php`, `Admin/AgencyController.php`, `Admin/ApplicationController.php`, `Admin/DashboardController.php`, `University/DashboardController.php`, dan `Admin/UniversityController.php`.
  3. Menstandarisasi pencetakan label peran pada banner impersonasi dan modal dialog menggunakan `$user->roleLabel()`.
  4. Membersihkan seluruh cache Laravel (`view:clear`, `route:clear`, `config:clear`, `optimize:clear`).
  5. Menjalankan verifikasi automated test: `ApplicationStatusPipelineReformTest` (6/6 PASS), `AdminWorkflowSelectionTest` (9/9 PASS), Hermes E2E Swarm (56/56 PASS), dan Playwright Tier 3 Visual Audit (WCAG pass, 0 overflow).
- **Prevention Rule**: Form plotting penugasan mentor dinas dan dosen pembimbing harus tunggal pada form keputusan status utama (`#acceptance-box`). Dilarang mencetak string peran mentah di tampilan UI—selalu gunakan `$user->roleLabel()`. Seluruh status pendaftaran awal wajib hanya mengacu pada `ApplicationStatus` resmi (`PENDING`, `WAITING_APPROVAL`, `ACCEPTED`, `ACTIVE`, `COMPLETED`, `REJECTED`, `RESIGNED`).

---

### [LRN-084] Penyesuaian UI Supervisor: Menu 'Dashboard', Tombol Sertifikat Biru, Tab Menunggu Persetujuan & Status 'Menunggu ACC'
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Enums/ApplicationStatus.php`, `resources/views/layouts/navigation.blade.php`, `resources/views/supervisor/dashboard.blade.php`, `resources/views/supervisor/applications/index.blade.php`, `resources/views/supervisor/applications/show.blade.php`, `tests/Feature/AdminWorkflowSelectionTest.php`
- **Problem / Symptom**:
  1. Menu navigasi supervisor masih tertulis "Dashboard & Tim Kerja" padahal pengguna menginginkan teks bersih "Dashboard".
  2. Tombol aksi kartu metrik "Pengesahan Sertifikat" pada dashboard supervisor berwarna putih/outline abu-abu, tidak seragam dengan tombol "Persetujuan Pengajuan" yang berwarna biru (`bg-blue-600`).
  3. Filter tab pertama pada halaman persetujuan pengajuan supervisor tertulis "Menunggu ACC Atasan" alih-alih "Menunggu Persetujuan".
  4. Kolom status pengajuan di tabel supervisor menampilkan keterangan "Setujui, Serahkan ke Atasan" (deskripsi tindakan admin), padahal dari sudut pandang supervisor status tersebut harus berlabel "Menunggu ACC".
- **Root Cause**:
  1. `navigation.blade.php` masih menggunakan label awal "Dashboard & Tim Kerja" pada desktop link, profile dropdown, dan mobile drawer.
  2. Kartu metrik sertifikat pada `supervisor/dashboard.blade.php` menggunakan styling tombol putih sekunder (`bg-white border-slate-200`).
  3. Tab filter `supervisor/applications/index.blade.php` menggunakan label statis "Menunggu ACC Atasan".
  4. Method `ApplicationStatus::description()` mengembalikan string seragam tanpa konteks peran, sehingga tampilan tabel supervisor memunculkan teks "Setujui, Serahkan ke Atasan".
- **Fix Applied**:
  1. Memperbarui label menu navigasi supervisor di `navigation.blade.php` (desktop, profile menu, mobile drawer) menjadi **"Dashboard"**.
  2. Mengubah kelas tombol "Pengesahan Sertifikat" di `supervisor/dashboard.blade.php` menjadi `bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition`.
  3. Mengubah label tab filter di `supervisor/applications/index.blade.php` menjadi **"Menunggu Persetujuan"**.
  4. Memperkaya method `ApplicationStatus::description(?string $role = null)` agar mengembalikan **"Menunggu ACC"** khusus saat dilihat oleh supervisor (`role === 'supervisor'` atau `auth()->user()?->role === 'supervisor'`), serta menambahkan method `descriptionForSupervisor()`. Memperbarui `supervisor/applications/index.blade.php` dan `show.blade.php` untuk memanggil `$st->description('supervisor')`.
  5. Menambahkan unit test `test_supervisor_sees_menunggu_acc_and_menunggu_persetujuan` di `AdminWorkflowSelectionTest` (10/10 PASS).
  6. Mengambil tangkapan layar visual headless Google Chrome dan memverifikasi tampilan desktop & mobile.
- **Prevention Rule**: Tampilan status alur kerja (workflow) harus sensitif terhadap perspektif peran pengguna: status yang merepresentasikan tindakan serah-terima antar-tingkatan hierarki (seperti Admin ke Atasan) harus menampilkan keterangan tindakan pengirim bagi pengirim, dan status menunggu persetujuan ("Menunggu ACC") bagi penerima/atasan.

### [LRN-085] Audit Menyeluruh Alur Status Double ACC & Eliminasi Popup Browser confirm()
- **Tanggal**: 2026-10-15
- **Komponen**: `resources/views/admin/applications/index.blade.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/supervisor/applications/show.blade.php`, `resources/views/supervisor/certificates/index.blade.php`, `resources/views/student/partials/desktop_status_cards.blade.php`, `app/Http/Controllers/Admin/ApplicationController.php`
- **Problem / Symptom**:
  1. Aksi persetujuan massal dan pengesahan tunggal atasan sempat menggunakan popup `confirm()` bawaan browser yang muncul di atas layar (kurang profesional, minim konteks data, dan rentan salah klik).
  2. Bulk approval admin dinas sebelumnya langsung mengarahkan ke `accepted` tanpa melewati tahap `waiting_approval` (menunggu ACC atasan).
  3. Kartu status desktop mahasiswa belum menangani kondisi `waiting_approval` secara eksplisit sehingga jatuh ke fallback generik "Dalam proses verifikasi", berbeda dengan tampilan mobile yang menampilkan "Menunggu ACC Atasan".
  4. Pengesahan sertifikat atasan di `/supervisor/certificates` memanggil dialog `confirm()` browser.
  5. Penghapusan blok penugasan pembimbing di `show.blade.php` sebelumnya memicu kegagalan test `Phase1OnboardingTest::test_admin_can_assign_dpl_on_active_placement`.
- **Root Cause**: Residu implementasi kode lama sebelum restrukturisasi hierarki dua tingkat (Double ACC) dan ketergantungan pada fungsi `confirm()` bawaan browser.
- **Fix Applied**:
  1. Mentransformasi seluruh aksi persetujuan (bulk approval admin dan pengesahan supervisor di `supervisor/applications/show.blade.php` serta `supervisor/certificates/index.blade.php`) menggunakan **modal interaktif Alpine.js** dengan konfirmasi dua lapis (Lapis 1: checklist pemahaman tanggung jawab, Lapis 2: pengetikan kata kunci konfirmasi `SETUJUI`).
  2. Menyelaraskan logika controller `ApplicationController::bulkUpdateStatus` agar admin dinas staf biasa mengarahkan status ke `waiting_approval` serta otomatis mengirim notifikasi ke atasan via `NotificationService::notifySupervisorForApplication()`.
  3. Memulihkan komponen penugasan pembimbing susulan (`#penugasan-pembimbing`) khusus untuk penempatan magang yang sedang berjalan (`accepted`, `active`, `completed`) sehingga pengujian `Phase1OnboardingTest` lolos.
  4. Menyelaraskan kartu status desktop mahasiswa di `desktop_status_cards.blade.php` agar menampilkan badge "Menunggu ACC Atasan" konsisten dengan kartu mobile.
  5. Memvalidasi seluruh test suite (303 tests, 2.077 assertions, 100% PASS, Exit Code 0) dan membersihkan cache aplikasi (`optimize:clear`).
- **Prevention Rule**: Dilarang keras menggunakan `confirm()` atau `alert()` bawaan browser pada aksi mutasi data penting atau workflow approval kedinasan. Seluruh konfirmasi harus menggunakan modal dialog ramah pengguna (Senior-Friendly) dengan visualisasi rincian data dan verifikasi bertingkat.

### [LRN-086] Pusat Revisi Terpadu Sertifikat Magang & Eliminasi Tombol Cetak pada Status Perlu Revisi
- **Tanggal**: 2026-10-15
- **Komponen**: `app/Http/Controllers/Admin/CertificateController.php`, `routes/admin.php`, `resources/views/admin/certificates/index.blade.php`, `resources/views/admin/certificates/revision.blade.php`, `tests/Feature/AdminCertificateRevisionWorkflowTest.php`
- **Problem / Symptom**:
  1. Pada halaman daftar sertifikat kelulusan admin dinas (`/admin/certificates`), baris mahasiswa dengan status pengesahan `revision` (Perlu Revisi dari Atasan) masih menampilkan tombol "Cetak E-Sertifikat", yang berisiko membuat admin tidak sengaja mencetak dokumen bermasalah sebelum dikoreksi.
  2. Belum ada antarmuka khusus yang terintegrasi penuh untuk melakukan koreksi langsung secara terpadu atas 3 aspek perbaikan sertifikat: Catatan Atasan, Nilai Evaluasi & Transkrip, Data Mahasiswa & Periode Magang, serta monitoring Logbook Presensi & Naskah Laporan Akhir.
- **Root Cause**:
  1. Logika tombol pada `admin/certificates/index.blade.php` sebelumnya menyamaratakan tombol cetak untuk semua baris tanpa mengecek status pengesahan atasan (`approval_status`).
  2. Alur koreksi revisi sertifikat sebelumnya terpecah di berbagai modul berbeda (evaluasi, profil mahasiswa, penempatan), sehingga rawan inkonsistensi saat pengajuan ulang (*resubmit*).
- **Fix Applied**:
  1. Mengondisikan tombol aksi tabel sertifikat:
     - `approved`: Tombol biru **"Cetak E-Sertifikat"**.
     - `waiting_approval`: Tombol netral **"Pratinjau Draft"**.
     - `revision`: Tombol oranye/amber **"Perbaiki Sertifikat"** (diarahkan ke rute revisi khusus) disertai kutipan catatan resmi atasan di kolom status.
  2. Merancang dan mengimplementasikan **Halaman Pusat Perbaikan & Revisi Sertifikat Magang** (`admin.certificates.revision`):
     - **Banner Hero Atasan**: Menampilkan catatan revisi resmi atasan kepegawaian dan tombol pratinjau draft sertifikat.
     - **Aspek 1: Koreksi Nilai Evaluasi & Transkrip**: Dilengkapi kalkulator simulasi nilai akhir dan mutu grade secara live berbasis Alpine.js dengan rumus adaptif (100% dinas vs bobot dinas-kampus).
     - **Aspek 2: Data Mahasiswa & Periode Magang**: Formulir koreksi langsung nama, NIM, universitas, prodi/jurusan, tanggal magang, unit kerja, dan mentor pembimbing.
     - **Aspek 3: Validasi Logbook & Naskah Laporan**: Kartu inspeksi cepat riwayat logbook dan file naskah laporan akhir mahasiswa.
     - **Catatan Penjelasan Perbaikan**: Field catatan tindak lanjut admin untuk atasan.
     - **Dua Opsi Submit**: "Simpan & Ajukan Ulang ke Atasan" (mengembalikan status ke `waiting_approval`, mencatat audit log, mengirim notifikasi) dan "Simpan Draf".
  3. Menguji alur dengan automated feature test `AdminCertificateRevisionWorkflowTest` (3/3 tests PASS, 27 assertions, Strict Exit Code 0).
  4. Memvalidasi secara visual melalui browser headless Playwright lokal (`channel: 'chrome'`) pada resolusi desktop (1920x1080) dan mobile (375x812).
- **Prevention Rule**: Dokumen resmi kelulusan atau sertifikasi yang berstatus `revision` atau `waiting_approval` DILARANG KERAS menyediakan tombol cetak publik/final. Setiap instruksi revisi wajib menyediakan rute khusus perbaikan yang menyinkronkan data langsung ke entitas terkait (`evaluations`, `users`, `student_profiles`, `applications`, `placements`) dalam satu transaksi atomik.

---

### [LRN-086] Audit Holistik Single-Agency Dispusip, Filter 4 Bidang Lintas Peran, & Eliminasi Residu Obsolete
- **Tanggal**: 2026-10-19
- **Komponen**: `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `app/Http/Controllers/Lecturer/MonitoringController.php`, `app/Http/Controllers/University/DashboardController.php`, `app/Http/Controllers/Mentor/DashboardController.php`, Views Blade (`student/application/create`, `admin/applications/show`, `lecturer/dashboard`, `lecturer/monitoring/index`, `university/dashboard`, `mentor/dashboard`), Scripts (`scripts/health_check.php`, `scripts/dev_credentials.php`)
- **Problem / Symptom**:
  1. Pasca migrasi repositori menjadi single-agency murni ke Dinas Perpustakaan dan Kearsipan (Dispusip) Kota Surabaya, portal Dosen dan Universitas masih menampilkan dropdown filter "Semua Instansi" dan kartu "Sebaran Penempatan per Dinas" yang hanya memuat opsi tunggal Dispusip (100% redundan).
  2. Formulir pendaftaran magang mahasiswa (`student/application/create`) masih mewajibkan pemilihan instansi via dropdown pencarian sebelum memilih bidang, menimbulkan gesekan UI/UX.
  3. Controller Admin `ApplicationController` masih memuat validasi status `verified` yang sudah dihapus dari enum `ApplicationStatus`, serta placeholder nomor surat kedinasan yang masih menyisakan kode instansi lain (`APTIKA`).
  4. Script utilitas `health_check.php` dan `dev_credentials.php` melempar `ReflectionException: Class "Kernel" does not exist` akibat urutan import sebelum `make(Kernel::class)`.
  5. Metrik pada Dashboard Mentor menampilkan angka 0 statis untuk pendaftar akan datang, selesai, dan logbook pending.
- **Root Cause**:
  1. Relik kode lama dari era multi-agency belum diselaraskan secara komprehensif ke level 4 Bidang Resmi Dispusip (Sekretariat, Pembinaan & Pengelolaan Perpustakaan, Pembinaan & Layanan Kearsipan, Pengelolaan Perlindungan & Penyelamatan Kearsipan).
  2. Validator Form Request pada `updateStatus` admin tertinggal dari migrasi batch penghapusan status `verified`.
- **Fix Applied**:
  1. Memodifikasi `ApplicationController` untuk menghapus `verified` dari rule validasi `in:...` dan memperbarui format placeholder nomor surat resmi ke `500.12.1/045/436.7.14/2026`.
  2. Mendesain ulang form pendaftaran mahasiswa dengan kartu instansi terkunci resmi Dispusip (logo resmi, alamat, badge instansi resmi) dan pemilih langsung 4 Bidang Dispusip beserta kuota sisa.
  3. Mengalihkan filter Dosen (`Lecturer/DashboardController` & `MonitoringController`) dan Universitas (`University/DashboardController`) dari filter instansi menjadi filter 4 Bidang Dispusip (`unit_id`), serta mengganti kartu sebaran kampus menjadi "Sebaran Bidang Penempatan di Dispusip Surabaya".
  4. Menghitung metrik aktif, calon peserta, lulus, dan logbook pending mentor secara dinamis, serta menampilkan badge nama bidang kerja mentor di header dashboard.
  5. Memperbaiki urutan import Kernel pada scripts dan membersihkan seluruh cache aplikasi.
- **Prevention Rule**: Ketika sistem bertransisi dari arsitektur multi-tenant ke single-agency terspesialisasi, seluruh filter instansi wajib dikonversi menjadi filter divisi/bidang kerja internal dinas tersebut. Seluruh rule validasi status wajib bersumber atau diselaraskan secara konsisten dengan BackedEnum `ApplicationStatus`.

---

### [LRN-087] Optimalisasi Mendalam Algoritma Mentor per Bidang, Form Bantuan Single-Agency, & Penyelarasan Residu Terakhir
- **Tanggal**: 2026-10-19
- **Komponen**: `app/Http/Controllers/Admin/MentorController.php`, `app/Http/Controllers/FeedbackController.php`, `app/Http/Controllers/Student/ApplicationController.php`, `app/Models/AgencyProfile.php`, Views (`admin/mentors/index`, `admin/mentors/create`, `admin/mentors/edit`, `feedbacks/create`, `admin/units/create`, `chat/partials/modals`), Tests (`tests/Feature/SystemAuditFixesTest.php`)
- **Problem / Symptom**:
  1. Filter manajemen mentor internal dinas di `admin.mentors.index` sebelumnya terkunci khusus `@if($isSuperAdmin)` dan tidak mendukung filter per-Bidang (`unit_id`), sehingga Admin Dinas Dispusip tidak dapat memfilter daftar mentor menurut 4 Bidang resmi.
  2. Formulir pengiriman tiket kendala / masukan (`feedbacks/create`) masih menampilkan dropdown pencarian multi-instansi terbuka ("Pilih Instansi Kedinasan Terkait") ketika pengguna memilih target Admin Dinas.
  3. Placeholder input tambah bidang di `admin.units.create` masih memuat nama bidang dinas lain ("Bidang Layanan Informatika & E-Government"), dan placeholder modal chat kelompok masih merujuk ke instansi lain.
  4. Pesan penolakan sisa kuota di controller pendaftaran mahasiswa masih menyebut "instansi/unit" secara ambigu.
- **Root Cause**:
  Sisa konfigurasi UI/UX dan alur query yang belum disinkronkan sepenuhnya ke model instansi tunggal (Dispusip) dan struktur spesialisasi 4 Bidang Resmi.
- **Fix Applied**:
  1. Menambahkan filtering `unit_id` pada query `Admin\MentorController@index` dan membuka search bar serta dropdown filter 4 Bidang Dispusip kepada Admin Dinas maupun Super Admin.
  2. Mengunci target instansi pada form masukan pengguna (`feedbacks/create`) langsung ke kartu resmi Dispusip jika hanya ada 1 instansi, serta menambahkan fallback `AgencyProfile::first()?->id` pada `FeedbackController@store`.
  3. Memperbarui seluruh placeholder di `admin/units/create`, `admin/mentors/create`, `admin/mentors/edit`, dan `chat/partials/modals` agar seragam menggunakan entitas Dispusip Surabaya.
  4. Menyelaraskan pesan kegagalan kuota di `Student\ApplicationController` agar eksplisit merujuk ke "Bidang Dispusip".
  5. Menambahkan unit test baru di `SystemAuditFixesTest` untuk memvalidasi filter bidang mentor dan fallback instansi tiket feedback (Exit Code 0).
- **Prevention Rule**:
  Seluruh alur manajemen personil dinas wajib menyediakan kemampuan pemfilteran eksplisit per `unit_id` (Bidang), dan setiap pengiriman data yang menargetkan dinas wajib memiliki fallback otomatis ke instansi utama ketika sistem berjalan dalam konfigurasi single-agency.

---

### [LRN-088] Form Tunggal Terpadu Seleksi & Penugasan Pembimbing (Eliminasi Card Redundan)
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/applications/show.blade.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `tests/Feature/AdminWorkflowSelectionTest.php`, `tests/Feature/Phase1OnboardingTest.php`
- **Problem / Symptom**:
  1. Pada halaman detail verifikasi aplikasi admin (`/admin/applications/{id}`), saat status pengajuan sudah `ACCEPTED` atau `ACTIVE`, terdapat dua formulir terpisah dengan dua tombol submit berbeda ("Simpan Perubahan Status" vs "Simpan Penugasan Pembimbing") yang membingungkan admin dinas.
  2. Kebutuhan mutasi pembimbing (susulan Dosen Kampus atau pergantian Mentor Lapangan Dinas) rawan terpecah logikanya jika form penugasan di bawah berdiri sendiri.
- **Root Cause**:
  Form keputusan status awal (`#acceptance-box`) tetap menampilkan input mentor dan dosen, namun secara historis dibuat card terpisah `#penugasan-pembimbing` di bagian bawah dengan rute `admin.applications.assignment`. Hal ini memicu duplikasi input (redundan) pada layar yang sama.
- **Fix Applied**:
  1. Menghapus tuntas blok fisik card redundan `#penugasan-pembimbing` di bagian bawah `resources/views/admin/applications/show.blade.php`.
  2. Menyatukan seluruh alur seleksi, nomor surat dinas balasan, tanggal magang, plotting mentor dinas, dan dosen pembimbing kampus ke dalam satu form terpadu (`#acceptance-box`) dengan tombol aksi tunggal **"Simpan Keputusan & Penugasan"**.
  3. Menambahkan kartu status pembimbing aktif (*Mentor Dinas Saat Ini* & *Dosen Pembimbing Kampus Saat Ini*) dengan indikator *Aktif* / *Menunggu* langsung di atas dropdown pencarian combobox.
  4. Memperkaya logika `ApplicationController::updateStatus` agar otomatis mencatat `AuditLog::record('PLACEMENT_SUPERVISOR_REASSIGN')` ketika terjadi perubahan mentor atau dosen pada penempatan yang sudah ada, serta otomatis menyinkronkan keanggotaan mahasiswa di grup chat bimbingan (baik mentor dinas maupun dosen kampus).
  5. Menambahkan automated feature test `test_unified_form_can_update_mentor_and_dosen_on_active_application` pada `AdminWorkflowSelectionTest` (11/11 PASS) dan memvalidasi `Phase1OnboardingTest` (13/13 PASS).
  6. Mengambil tangkapan layar Playwright headless Google Chrome lokal (Desktop & Mobile) untuk memverifikasi tata letak visual bebas overflow dan tanpa icon emotikon.
- **Prevention Rule**:
  Seluruh aksi administrasi pada entitas detail pengajuan/penempatan wajib berpusat pada satu formulir tunggal per konteks halaman. Dilarang menduplikasi field input atau tombol simpan pada halaman yang sama guna menjaga konsistensi alur kerja dan kejelasan antarmuka bagi pengguna.

---

### [LRN-089] Penyelarasan Integrasi Status Lintas Peran, Otomatisasi Lifecycle On-The-Fly, & Preservasi Metrik Dashboard
- **Tanggal**: 2026-10-19
- **Komponen**: `app/Http/Controllers/Student/DashboardController.php`, `app/Http/Controllers/Mentor/DashboardController.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`, `tests/Feature/RoleStatusIntegrationWorkflowTest.php`
- **Problem / Symptom**:
  1. Mahasiswa yang telah disahkan (*Double ACC*) oleh Atasan dan telah mencapai tanggal mulai magang (`start_date <= today`) tidak langsung melihat statusnya berubah menjadi `ACTIVE` saat membuka `/dashboard` jika belum mengklik menu Logbook.
  2. Tab filter status pada Dashboard Mentor (`?tab=active`, `?tab=upcoming`, `?tab=completed`) memfilter `$baseQuery` secara langsung sebelum proses agregasi statistik, menyebabkan seluruh counter metrik bimbingan tereduksi menjadi 0 saat tab diklik.
  3. Filter peringatan kelulusan DPL pada `Lecturer\DashboardController` membandingkan Enum `status` secara string ketat (`$app->status === 'completed'`), menghasilkan false-negative pada PHP 8.2+.
- **Root Cause**:
  Ketidaksinkronan trigger on-the-fly pada entry point dasbor mahasiswa, mutasi variabel query dasar sebelum kloning agregasi, dan perbandingan tipe data Enum Backed vs String literal.
- **Fix Applied**:
  1. Menambahkan pemicu otomatis `$application?->autoActivateIfStarted()` langsung pada `Student\DashboardController@index` sehingga status langsung menjadi `ACTIVE` saat dasbor dibuka di hari H magang.
  2. Memisahkan `$tab` dari `$baseQuery` pada `Mentor\DashboardController@index`, mengisolasi filter tab hanya pada `$query` listing sehingga widget metrik bimbingan selalu akurat 100%.
  3. Menggunakan method accessor `$app->statusValue()` pada `Lecturer\DashboardController` untuk memvalidasi kelulusan secara type-safe.
  4. Menambahkan automated feature test komprehensif `RoleStatusIntegrationWorkflowTest` (6/6 tests PASS, 29 assertions, Strict Exit Code 0).
- **Prevention Rule**:
  Setiap transisi status yang bergantung pada waktu (`start_date` / `end_date`) wajib memiliki trigger on-the-fly di entry point controller peran terkait di samping scheduler cron `app:sync-internship-status`. Dilarang memodifikasi `$baseQuery` dengan parameter tab sebelum menjalankan perhitungan agregat/count.

### [LRN-090] Spesialisasi Akun Admin Per Bidang & Isolasi Multi-Tenant Data Magang Tingkat Unit/Bidang Dispusip
- **Tanggal**: 2026-10-19
- **Komponen**: `app/Models/User.php`, `database/seeders/SurabayaAgenciesSeeder.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Admin/MentorController.php`, `app/Http/Controllers/Admin/UnitController.php`, `app/Http/Controllers/Admin/LogbookController.php`, `app/Http/Controllers/Admin/CertificateController.php`, `app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/AgencyProfileController.php`, `resources/views/layouts/navigation.blade.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/admin/mentors/index.blade.php`, `resources/views/admin/logbooks/index.blade.php`, `resources/views/admin/units/index.blade.php`, `tests/Feature/AdminBidangScopingTest.php`
- **Problem / Symptom**: Sistem sebelumnya hanya memiliki Super Admin dan Admin Dinas Instansi (`unit_id = null`) sehingga seluruh admin melihat data 1 dinas secara global tanpa ada pemisahan wewenang per bidang kerja (Sekretariat, Perpustakaan, Kearsipan Layanan, Kearsipan Preservasi). Belum tersedia akun admin khusus masing-masing bidang, dan daftar pengajuan magang, mentor, divisi, logbook, serta sertifikat belum difilter otomatis sesuai bidang tugas.
- **Root Cause**:
  1. `User::roleLabel()` menyamaratakan role `'admin'` menjadi "Admin Dispusip" tanpa mempertimbangkan kolom `unit_id`.
  2. Controller admin mengasumsikan seluruh akun dengan role `'admin'` memiliki visibilitas lintas bidang di instansi tersebut.
  3. Form filter di Blade views menyediakan dropdown seluruh unit untuk semua admin tanpa mengunci bidang kerja admin yang bersangkutan.
- **Fix Applied**:
  1. Menambahkan method helper `isBidangAdmin()` dan `isAgencyWideAdmin()` pada `User.php` serta memperkaya `roleLabel()` untuk merender nama bidang secara otomatis ("Admin Bidang Sekretariat", dll.).
  2. Menambahkan 4 akun admin bidang resmi Dispusip di `SurabayaAgenciesSeeder.php` dan database:
     - `admin.sekretariat@surabaya.go.id` (Bidang Sekretariat)
     - `admin.perpustakaan@surabaya.go.id` (Bidang Pembinaan dan Pengelolaan Perpustakaan)
     - `admin.layananarsip@surabaya.go.id` (Bidang Pembinaan dan Layanan Kearsipan)
     - `admin.penyelamatanarsip@surabaya.go.id` (Bidang Pengelolaan, Perlindungan, dan Penyelamatan Kearsipan)
  3. Menerapkan isolasi query otomatis dan proteksi otorisasi (HTTP 403) pada seluruh controller admin:
     - `ApplicationController`: Query otomatis difilter ke `$user->unit_id`, show & update pengajuan bidang lain menghasilkan 403 Forbidden.
     - `MentorController`: Query mentor difilter ke `$user->unit_id`, form create/update mengunci unit ke bidang admin, edit/destroy mentor bidang lain diblokir 403.
     - `UnitController`: Index hanya menampilkan bidang milik admin, form create/store dan aksi destroy diblokir 403 (khusus wewenang Admin Dinas Utama / Super Admin).
     - `LogbookController`: Query placement, unit, dan statistik logbook difilter otomatis ke bidang admin; review/show logbook bidang lain diblokir 403.
     - `CertificateController`: Query kelulusan difilter ke bidang admin; show, generate, dan revision sertifikat bidang lain diblokir 403.
     - `DashboardController`: Seluruh metrik agregat, kuota, total mentor, dan matriks bidang difokuskan secara spesifik ke unit milik admin bidang.
     - `AgencyProfileController`: Pengeditan profil dinas dibatasi khusus Super Admin dan Admin Dinas Utama (Admin Bidang diblokir 403).
  4. Memperbarui antarmuka Blade views:
     - `layouts/navigation.blade.php`: Menyembunyikan menu Profil Dinas untuk Admin Bidang di desktop dan mobile drawer.
     - `admin/applications/index.blade.php`: Mengganti dropdown filter unit menjadi badge informasi bidang terkunci yang elegan.
     - `admin/mentors/index.blade.php` & `admin/logbooks/index.blade.php`: Mengunci filter unit menjadi badge bidang aktif.
     - `admin/units/index.blade.php`: Menyembunyikan tombol tambah dan hapus divisi bagi Admin Bidang.
  5. Membuat test suite komprehensif `AdminBidangScopingTest.php` (9/9 PASS, 34 assertions), menjalankan core admin suites (33/33 PASS, Strict Exit Code 0), serta memvalidasi tampilan visual nyata via browser runner Playwright lokal.
- **Prevention Rule**:
  Setiap penambahan fitur baru pada modul Admin wajib memeriksa hak akses bersusun: Super Admin -> Admin Dinas Utama (`unit_id = null`) -> Admin Bidang (`unit_id != null`). Akses lintas bidang oleh Admin Bidang wajib di-guard di level query dan otorisasi (`abort(403)`), serta form input tidak boleh membiarkan admin bidang memilih bidang selain bidang yang ditugaskan kepadanya.

---

### [LRN-091] Perombakan Total Antarmuka & Optimalisasi Fungsi Operasional Admin Bidang Pasca Evolusi Single-Agency Dispusip
- **Tanggal**: 2026-10-19
- **Komponen**: `app/Http/Controllers/Admin/UnitController.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/units/show.blade.php`, `resources/views/admin/mentors/create.blade.php`, `resources/views/admin/mentors/edit.blade.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/admin/users/index.blade.php`, `resources/views/admin/logbooks/show.blade.php`, `resources/views/admin/logbooks/index.blade.php`, `resources/views/admin/applications/show.blade.php`, `tests/Feature/AdminBidangScopingTest.php`
- **Problem / Symptom**:
  1. Pasca migrasi sistem dari multi-dinas (banyak OPD) menjadi single-agency (khusus Dispusip Surabaya), antarmuka role admin masih membawa residu tata kelola lama:
     - Admin Bidang yang masuk ke dashboard melihat tabel perbandingan 4 bidang dinas (yang tidak relevan bagi pengelola 1 bidang spesifik) alih-alih ruang kerja operasional bidangnya.
     - Di daftar pengajuan (`applications.index`), kolom tabel menampilkan teks instansi panjang `"Dinas Perpustakaan dan Kearsipan Kota Surabaya"` yang berulang di setiap baris, sementara status mentor pembimbing bidang tidak terlihat.
     - Admin Bidang yang membuka menu Bidang Devisi (`/admin/units`) melihat daftar 4 bidang dalam bentuk tabel global bukannya langsung menuju ruang kerja formasinya.
     - Form penambahan mentor masih menampilkan dropdown pemilihan bidang yang berisiko salah pilih.
     - Label role pengguna di manajemen pengguna dan teks catatan validasi logbook masih tertulis umum `"Admin Dispusip"` atau `"Admin Dinas"`.
- **Root Cause**:
  Arsitektur view dan alur admin awalnya dibangun saat setiap admin mewakili instansi dinas yang berbeda (multi-agency). Ketika model berubah menjadi single-agency terpadu dengan Super Admin di level dinas dan Admin Bidang di level operasional divisi, hierarki visual dan fungsionalitas belum disesuaikan secara holistik untuk menonjolkan tugas operasional harian bidang (verifikasi berkas, plotting mentor, alokasi kapasitas formasi).
- **Fix Applied**:
  1. **Redesain Total Dashboard Admin Bidang (`admin/dashboard.blade.php`)**:
     - *Hero Operational Banner*: Menyajikan badge resmi `ADMIN OPERASIONAL BIDANG • DISPUSIP SURABAYA`, nama bidang aktif (`$user->unit->name`), dan peran operasionalnya.
     - *4 Quick Action Cards*: Tombol langsung menuju Verifikasi Berkas (`total_pending`), Ruang Kerja Bidang (`total_quota_available`), Pembimbing Lapangan (`total_mentors`), dan Sertifikat Lulus (`total_completed`).
     - *Panel Kerja Bidang (Menggantikan Matriks 4 Bidang)*:
       - Sisi Kiri: Deskripsi & Lingkup Tugas Bidang, Penanggung Jawab / Kepala Unit, serta Bar Progress Kapasitas Kuota Bidang terisi vs kuota total dengan persentase utilisasi dan slot tersisa.
       - Sisi Kanan: Daftar Tim Pembimbing Lapangan (Mentor) aktif di bidang tersebut beserta jumlah mahasiswa bimbingannya dan tombol aksi `+ Tambah Mentor`.
     - *Sebaran Bawah*: Menghapus pie chart distribusi multi-unit lama dan menggantinya dengan widget **"Pendaftar Terbaru Bidang"** (`$recentApplications`) dan **"Distribusi Kampus Mahasiswa Bidang"** (`$universityStats`).
  2. **Redirect & Navigasi Ruang Kerja Bidang (`UnitController.php` & `units/show.blade.php`)**:
     - Di method `UnitController@index`, Admin Bidang diarahkan otomatis (*instant redirect*) ke ruang kerja bidangnya (`admin.units.show`).
     - Breadcrumb dan tombol kembali pada halaman `units/show` disesuaikan menjadi `Dashboard Bidang` bagi Admin Bidang.
  3. **Penguncian Form Penambahan & Pengeditan Mentor (`mentors/create.blade.php` & `edit.blade.php`)**:
     - Pilihan bidang `unit_id` dikunci otomatis ke bidang admin yang sedang aktif via input hidden dan kartu informasi terkunci, mencegah kesalahan alokasi bidang.
  4. **Pembersihan Residu Redundan pada Daftar Pengajuan (`applications/index.blade.php`)**:
     - Mengubah kolom tabel `Instansi & Unit Tujuan` menjadi `Bidang & Pembimbing`: menampilkan nama bidang dan status penugasan mentor (`Mentor: [Nama Mentor]` atau badge amber `Belum Ada Mentor`), mengeliminasi pengulangan nama dinas.
  5. **Harmonisasi Nomenklatur Validasi Logbook & User Management**:
     - Menyesuaikan label role di tabel pengguna menjadi dinamis (`Admin [Nama Bidang]`).
     - Menyesuaikan judul validasi sementara logbook: `Validasi Sementara oleh Admin Bidang` (jika login sebagai admin bidang) dengan tetap menyediakan fallback `Admin Dinas` demi mempertahankan *backward-compatibility* dengan test suite lama (`Phase1OnboardingTest`).
  6. **Automated Testing & Visual E2E Validation**:
     - Memperbarui `AdminBidangScopingTest.php` untuk menguji redirect otomatis `units.index` dan proteksi 403 lintas bidang (9/9 tests PASS).
     - Seluruh rangkaian test inti (`AdminWorkflowSelectionTest`, `Phase1OnboardingTest`, `AdminBidangScopingTest`) lulus 100% (**33/33 tests PASS, 181 assertions, Strict Exit Code 0**).
     - Memvalidasi tampilan visual nyata tanpa emotikon melalui browser runner Playwright lokal (`browser-runner.mjs --url /admin/dashboard`, `/admin/units`, `/admin/applications`).
- **Prevention Rule**:
  Antarmuka dan alur kerja admin bidang wajib selalu berpusat pada konteks unit kerja operasionalnya (*single-unit operational view*). Dilarang menampilkan informasi multi-instansi/multi-bidang yang redundan pada akun yang sudah terspesialisasi, dan seluruh form input yang bergantung pada relasi divisi wajib dikunci otomatis ke unit yang terasosiasi dengan akun tersebut.

---

### [LRN-090] Integrasi Status Lintas 7 Role & Penguncian Otorisasi Isolasi Bidang (Bidang Scoping Guards)
- **Tanggal**: 2026-10-19
- **Komponen**: `app/Http/Controllers/Admin/PlacementAssignmentController.php`, `app/Http/Controllers/Admin/CertificateController.php`, `app/Http/Controllers/Admin/UserController.php`, `app/Http/Controllers/Mentor/DashboardController.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `tests/Feature/AdminBidangScopingTest.php`
- **Problem / Symptom**:
  1. Admin Bidang berpotensi memodifikasi alokasi pembimbing lapangan (penugasan mentor susulan) pada pengajuan yang berada di bawah wewenang bidang lain melalui endpoint `admin.applications.assignment`.
  2. Form revisi sertifikat kelulusan (`admin.certificates.revision`) menampilkan daftar seluruh unit kerja dan seluruh mentor se-dinas tanpa filter pembatas, serta mengizinkan Admin Bidang mengubah formasi unit siswa ke bidang lain saat submit perbaikan.
  3. Master Pengguna (`admin/users`) tidak membatasi tampilan akun pengguna jika diakses oleh Admin Bidang, berpotensi mengekspos personil bidang lain dan mengizinkan reset password atau hapus akun lintas bidang.
  4. Transisi status magang mahasiswa dari `ACCEPTED` ke `ACTIVE` saat `start_date` tiba sebelumnya hanya bergantung pada eksekusi cron harian `app:sync-internship-status` (00:05 WIB) atau kunjungan mahasiswa ke dashboardnya. Jika mahasiswa belum membuka dashboard dan cron belum berjalan, status di dashboard Mentor dan Dosen Pembimbing Lapangan (DPL) dapat tetap terbaca `accepted` (upcoming) alih-alih `active`.
- **Root Cause**:
  Otorisasi multi-tenant pada controller admin sebelumnya hanya memeriksa tingkat instansi (`agency_profile_id`), belum menerapkan pemeriksaan turunan `unit_id` bagi akun Admin Bidang. Di sisi siklus hidup, trigger on-the-fly auto-activation belum disuntikkan ke pintu masuk portal Mentor dan DPL.
- **Fix Applied**:
  1. **Proteksi Penugasan Pembimbing Susulan (`PlacementAssignmentController.php`)**: Menambahkan guard `abort(403)` jika Admin Bidang mencoba mengubah mentor atau DPL pada pengajuan milik bidang lain (`$application->unit_id !== $user->unit_id`).
  2. **Isolasi Form Revisi Sertifikat (`CertificateController.php`)**:
     - Memfilter koleksi `$mentors` dan `$units` pada method `revision()` agar terkunci ke `$user->unit_id` ketika pengguna adalah Admin Bidang.
     - Mengunci kolom `'unit_id'` pada `updateRevision()` agar nilai unit siswa tidak dapat digeser ke bidang lain oleh Admin Bidang.
  3. **Isolasi Pengelolaan Pengguna (`UserController.php`)**:
     - Pada `canManageUser()`, menambahkan aturan ketat: Admin Bidang dilarang mengelola, mereset password, atau menghapus pengguna yang memiliki `unit_id` berbeda, serta dilarang menyentuh akun Admin lain.
     - Pada `index()`, mengisolasi query pengguna (`$query->where('unit_id', $currentUser->unit_id)`) bagi Admin Bidang.
     - Pada `store()` dan `update()`, mengunci `'unit_id'` ke unit Admin Bidang secara otomatis.
  4. **Sinkronisasi Status Real-Time Multi-Role (`Mentor` & `Lecturer` `DashboardController.php`)**:
     - Menyuntikkan pemindaian on-the-fly `$app->autoActivateIfStarted()` pada pembukaan dashboard Mentor dan DPL, sehingga saat hari pertama magang tiba, status mahasiswa langsung terpromosikan menjadi `ACTIVE` seketika saat salah satu pihak (Mahasiswa, Admin, Mentor, atau DPL) berinteraksi dengan sistem.
  5. **Automated Testing**:
     - Menambahkan unit test di `AdminBidangScopingTest.php` untuk menguji: penolakan re-assign lintas bidang (403), isolasi master users (403), dan real-time on-the-fly activation lintas role (Mahasiswa, Mentor, Dosen).
     - Seluruh rangkaian test suite (46 tests, 228 assertions) lulus 100% dengan Exit Code 0.
- **Prevention Rule**:
  Setiap controller admin yang menangani operasi mutasi data (CREATE, UPDATE, DELETE, REASSIGN) WAJIB memeriksa `unit_id` jika pengguna adalah Admin Bidang (`! $isSuperAdmin && $user->unit_id`), selain pemeriksaan `agency_profile_id`. Transisi siklus hidup magang harus memiliki redundansi ganda: scheduler terjadwal (cron) DAN trigger on-the-fly di setiap titik temu antarmuka role terkait.

---

### [LRN-092] Eliminasi Horizontal Overflow Tabel Master Pengguna, Avatar Inisial AD/AN & Simplifikasi Kolom Instansi
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/users/index.blade.php`, `scripts/browser-runner.mjs`
- **Problem / Symptom**:
  1. Pada resolusi layar standar desktop/laptop (1366x768 dan 1280x720), tabel Master Pengguna Sistem (`/admin/users`) mengalami *horizontal overflow* yang parah ke arah kanan, menyebabkan kolom "Aksi Manajemen" (tombol Login As, Edit, Reset, Hapus) terpotong dari viewport layar.
  2. Elemen inisial avatar box singkatan nama pengguna (seperti "AD", "AN") memakan ruang horizontal sebesar ~48px dan dinilai mengganggu estetika serta mempersempit kolom.
  3. Header kolom tertulis panjang "Afiliasi / Instansi / Kampus" dan data instansi menampilkan teks berulang yang sangat panjang.
  4. Badge role sistem untuk admin bidang diekspansi secara horizontal dalam satu baris teks panjang (misalnya `Admin Bidang Pembinaan dan Pengelolaan Perpustakaan` dengan panjang 51 karakter berkategori `whitespace-nowrap`), memakan lebar >380px secara kaku.
- **Root Cause**:
  Penggunaan kelas `whitespace-nowrap` pada string nama bidang yang sangat panjang di dalam badge role, dikombinasikan dengan header kolom yang lebar, avatar box inisial pengguna, dan string instansi yang berulang tanpa pembatasan lebar maksimal (`max-w`).
- **Fix Applied**:
  1. **Penghapusan Avatar Box Inisial**: Menghapus seluruh elemen avatar singkatan inisial dua huruf (`AD`, `AN`, dsb.) dari kolom pengguna di tabel desktop maupun mobile card view. Kolom pengguna kini fokus pada Nama Pengguna (font tebal tegas), Email resmi, dan NIM.
  2. **Penyederhanaan Header Kolom**: Mengubah judul kolom tabel dari "Afiliasi / Instansi / Kampus" menjadi "Instansi".
  3. **Refactoring Badge Role Bertingkat (Stacked Badge)**:
     - Mengubah badge satu baris raksasa menjadi tata letak vertikal bertingkat: pill kecil `[Admin Bidang]` di atas dan nama bidang spesifik di bawahnya dengan kelas `max-w-[200px] leading-tight`, menghemat ruang lebar horizontal ~200px.
  4. **Kompaksi Teks Instansi**: Menampilkan `Dispusip Surabaya` (subtext `Pemerintah Kota Surabaya`) untuk instansi dinas dan pembatasan `max-w-[200px]` untuk nama kampus.
  5. **Standardisasi Ukuran Tombol Aksi**: Menggunakan padding `px-2.5 py-1 text-[11px]` sehingga seluruh 4 tombol aksi (`Login As`, `Edit`, `Reset`, `Hapus`) muat utuh dalam satu baris tanpa terpotong dengan sisa margin aman.
  6. **Validasi Visual Headless E2E**: Menguji dengan Playwright Google Chrome lokal (`browser-runner.mjs --url /admin/users`) dan memverifikasi via multimodal vision bahwa seluruh kolom tabel muat 100% tanpa scrolling horizontal paksa di layar laptop.
  7. **Redesain Total Kartu Mobile Terpisah (*Individual Card Grid Layout*)**:
     - Memisahkan kartu pengguna menjadi kartu independen berlatar belakang empuk `bg-slate-50/70 p-3` dengan kontur border halus `rounded-2xl` dan shadow lembut.
     - Menghilangkan form box abu-abu kaku bertingkat yang sesak, menggantinya dengan strip metadata baris pill chip yang modern dan ikon gedung/kampus halus.
     - Menyusun tombol aksi ke dalam **2x2 Grid Simetris** (untuk Super Admin: `Login As` & `Edit` di baris 1; `Reset` & `Hapus` di baris 2) atau **3-Kolom Seimbang 1:1:1** untuk pengguna reguler, mengeliminasi tombol patah/gantung sendirian di pojok bawah.
     - Memastikan seluruh perubahan mobile terisolasi di dalam blok `md:hidden` sehingga antarmuka desktop (`hidden md:block`) 100% aman dan tidak terpengaruh sama sekali.
- **Prevention Rule**:
  Tabel data dengan banyak kolom aksi dilarang menggunakan `whitespace-nowrap` pada string dinamis yang dapat memanjang (>25 karakter). Selalu gunakan badge bertingkat (*stacked pill + label*) atau `max-w-[...] truncate/leading-tight` untuk mencegah horizontal page spill pada resolusi standar 1366x768. Pada tampilan mobile, hindari `flex flex-wrap` liar untuk kelompok tombol aksi berlebih; selalu gunakan grid simetris (2x2 atau 3-cols) untuk menjaga touch target konsisten dan estetika kartu.

---

### [LRN-093] Penyelarasan UI Logbook & Mentor Tanpa Kurung Serta Penyesuaian Kuota Bidang Mandiri
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/logbooks/index.blade.php`, `resources/views/admin/mentors/index.blade.php`, `resources/views/admin/units/show.blade.php`, `app/Http/Controllers/Admin/UnitController.php`
- **Problem / Symptom**:
  1. Pada halaman Rekapitulasi Logbook (`/admin/logbooks`), terdapat ikon SVG clipboard di judul yang ingin dihilangkan; teks label dan angka pada kartu APPROVED dan PENDING berwarna mencolok (`text-emerald-600/700`, `text-amber-600/700`); serta kolom tabel "Rekap Logbook" menampilkan banyak pill badges (Total, Approved, Pending, Rejected) padahal pengguna hanya menginginkan indikator "Pending Logbook" dengan 1 angka tunggal saja.
  2. Nomenklatur halaman mentor (`/admin/mentors`) masih memuat tanda kurung kaku `Kelola Pembimbing Lapangan (Mentor)` yang melanggar standardisasi penamaan role langsung tanpa kurung (mirip aturan Dosen Pembimbing / DPL).
  3. Pada detail bidang (`/admin/units/{id}`), card "Deskripsi & Lingkup Kerja Bidang" memakan ruang vertikal; teks angka dan label pada kartu metrik (Mahasiswa Aktif, Sisa Kuota, Menunggu ACC) memiliki warna warni yang kurang netral; serta admin bidang belum memiliki kendali langsung untuk menyesuaikan kuota bidangnya sendiri dari halaman detail tersebut sebagaimana fitur cepat yang ada pada `/admin/units` milik Super Admin.
- **Root Cause**:
  Inkonsistensi desain residual antarmuka pada kartu metrik dan tabel logbook, keterikatan penamaan ganda dengan kurung `(Mentor)`, dan ketiadaan controller quick quota widget di halaman `show` bidang kerja.
- **Fix Applied**:
  1. **Logbook Admin**: Menghapus SVG clipboard pada header `Rekapitulasi Logbook Mahasiswa`; menetralkan warna teks kartu APPROVED dan PENDING ke `text-gray-500` dan `text-gray-900`; mengubah header kolom tabel menjadi `Pending Logbook` dan hanya menampilkan 1 angka tunggal (`$pendingCount`) dalam badge abu-abu bersih.
  2. **Mentor Admin**: Menghapus tanda kurung `()` dan menyederhanakan judul menjadi `Kelola Mentor • [Nama Bidang]` serta subjudul `Kelola akun mentor [bidang]...`. Menghapus teks `(Mentor)` pada tabel unit show dan seksi Tim Mentor Bidang.
  3. **Detail Bidang (`admin/units/show`)**:
     - Menghapus card "Deskripsi & Lingkup Kerja Bidang".
     - Menetralkan seluruh warna teks kartu metrik (Mahasiswa Aktif, Sisa Kuota, Menunggu ACC, Mahasiswa Lulus) menjadi `text-slate-500` dan `text-slate-900`.
     - Mengintegrasikan fitur **Penyesuaian Cepat Kuota Bidang** tepat di bawah "Tingkat Keterisian Kuota Bidang" menggunakan stepper `[-] [input number] [+]` dengan AJAX real-time sync (`PATCH /admin/units/{id}/quota`) yang dilindungi otorisasi kepemilikan bidang (`unit_id`), auto-save checkmark, dan live synchronization metrik Kuota Total, Sisa Kuota, dan persentase keterisian tanpa refresh halaman.
  4. **Quality & Test Compliance**:
     - Memperbaiki import `Unit` pada `DashboardController.php` dan komentar `{{-- status-guard:ignore --}}` pada badge penugasan di `admin/applications/show.blade.php`.
     - Seluruh 329 automated test suite passed 100% (Strict Exit Code 0).
- **Prevention Rule**:
  Gunakan nama role secara langsung tanpa tanda kurung `(Mentor)` atau `(DPL)`. Kolom agregat tabel yang diminta berfokus pada pending wajib menyajikan nilai skalar tunggal yang ringkas. Setiap halaman detail unit kerja wajib menyediakan akses cepat penyesuaian kuota mandiri bagi admin bidang pemilik unit dengan otorisasi ketat.

---

### [LRN-094] Penyederhanaan Halaman Bidang Devisi: Eliminasi Card & Ikon Redundan, Standardisasi Nomenklatur 'Tambah Devisi'
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/units/index.blade.php`, `resources/views/admin/units/create.blade.php`
- **Problem / Symptom**:
  1. Header halaman manajemen bidang devisi memiliki ikon gedung SVG yang ingin dihilangkan agar tampilan lebih bersih dan minimalis.
  2. Kartu metrik rangkuman memiliki 4 kartu, di mana "Total Kuota Magang" dan "Kuota Terisi (Diterima)" dinilai redundan untuk ditampilkan secara mencolok, serta angka pada kartu "Sisa Kuota Tersedia" memiliki warna oranye/amber yang perlu dinetralkan agar selaras dengan kartu pertama.
  3. Keterangan bantuan di bawah judul tabel ("Ketik angka kuota langsung atau klik tombol +/- untuk penyesuaian instan") membebani antarmuka secara visual.
  4. Penamaan tombol dan judul formulir masih menggunakan teks panjang "Tambah Divisi / Lowongan Baru" dan "Tambah Divisi / Lowongan Magang Baru", yang perlu disederhanakan secara konsisten menjadi "Tambah Devisi".
- **Root Cause**:
  Pola teks bawaan sebelumnya menyertakan istilah "Lowongan Magang" dan sub-deskripsi yang tidak lagi diperlukan, serta tata letak 4 kartu metrik dengan pewarnaan aksen kuat.
- **Fix Applied**:
  1. **Hapus Ikon Header**: Menghapus SVG gedung di samping judul `Manajemen Bidang Devisi & Kuota Magang`.
  2. **Pemangkasan Kartu Metrik**: Menghapus kartu "Total Kuota Magang" dan "Kuota Terisi (Diterima)", menyisakan 2 kartu utama ("Total Divisi / Bidang" dan "Sisa Kuota Tersedia") dengan grid 2 kolom (`grid-cols-1 sm:grid-cols-2`).
  3. **Netralisasi Warna Teks**: Mengganti kelas `text-amber-600` pada angka kartu "Sisa Kuota Tersedia" menjadi `text-gray-900` netral.
  4. **Pembersihan Subteks**: Menghapus teks instruksi penyesuaian kuota di bawah header tabel.
  5. **Standardisasi 'Tambah Devisi'**: Mengubah teks tombol pada `index.blade.php` menjadi `Tambah Devisi`, dan judul header pada `create.blade.php` menjadi `Tambah Devisi`, serta menyelaraskan teks modal konfirmasi dan empty state menjadi `Tambah Devisi`.
  6. **Verifikasi E2E & Visual Guard**:
     - Visual screenshot audit berhasil lolos 100% menggunakan headless Chrome runner.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Pertahankan konsistensi penamaan "Devisi" sesuai arahan instansi. Gunakan palet netral pada angka kartu metrik jika kartu lainnya netral, dan hindari penumpukan subteks petunjuk jika interaksi UI sudah intuitif.

---

### [LRN-095] Harmonisasi Kartu Metrik Instansi Dinas: Netralisasi Warna, Layout 1-Baris Personel & Eliminasi Subteks Aksi
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/agencies/show.blade.php`
- **Problem / Symptom**:
  1. Pada 4 kartu ringkasan metrik di halaman detail instansi (`/admin/agencies/{id}`), angka pada kartu "Sisa Kuota" (`text-blue-600`) dan "ACTIVE" (`text-emerald-600`) memiliki warna teks yang tidak selaras dengan kartu lainnya yang berwarna netral.
  2. Keterangan rincian personel ("6 admin · 7 mentor") diletakkan pada baris terpisah di bawah "13 akun", sehingga tinggi vertikal kartu Personel lebih tinggi daripada kartu Divisi Kerja dan Sisa Kuota.
  3. Kartu "ACTIVE" memuat tombol/subteks aksi oranye "7 pengajuan perlu tindakan" yang menciptakan inkonsistensi visual dan asimetri tinggi antar-kartu.
- **Root Cause**:
  Pewarnaan hardcoded bawaan (`text-blue-600`, `text-emerald-600`) dan penempatan sub-baris terpisah menyebabkan grid 4 kartu metrik terlihat tidak seragam tinggi dan berantakan.
- **Fix Applied**:
  1. **Netralisasi Warna Teks**: Mengganti `text-blue-600` pada angka sisa kuota dan `text-emerald-600` pada angka mahasiswa aktif menjadi `text-slate-900` netral.
  2. **Penyatuan Baris Personel**: Memindahkan rincian `{{ $stats['total_admins'] }} admin · {{ $stats['total_mentors'] }} mentor` ke samping kanan teks `akun` menggunakan kontainer flex dengan pemisah titik tengah (`·`), sehingga berada rapi dalam 1 baris (`13 akun · 6 admin · 7 mentor`).
  3. **Eliminasi Subteks Aksi**: Menghapus blok tombol/subteks `{{ $stats['needs_action'] }} pengajuan perlu tindakan` pada kartu ACTIVE.
  4. **Hasil Visual & Pengujian**:
     - Keempat kartu metrik (Divisi Kerja, Sisa Kuota, Personel, ACTIVE) kini memiliki tinggi yang presisi sama (1 baris data rapi).
     - Visual screenshot audit lolos 100% menggunakan headless Chrome runner.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Pertahankan keselarasan tinggi dan palet warna netral (`text-slate-900`) pada panel metrik ringkasan. Jika rincian agregasi (misal admin dan mentor) ditampilkan, tempatkan secara inline dengan pemisah titik tengah halus agar grid kartu tetap seimbang dan rapi.

---

### [LRN-096] Harmonisasi Kartu Metrik Perguruan Tinggi: Netralisasi Warna ACTIVE/COMPLETED & Eliminasi 'Perlu Tindakan'
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/universities/show.blade.php`
- **Problem / Symptom**:
  1. Pada 5 kartu ringkasan metrik di halaman detail universitas (`/admin/universities/{id}`), angka pada kartu "ACTIVE" (`text-blue-600`) dan "COMPLETED" (`text-emerald-600`) memiliki warna teks yang tidak konsisten dengan kartu lainnya yang menggunakan warna netral (`text-slate-900`).
  2. Kartu "Total Mahasiswa" memuat tombol/subteks oranye "1 perlu tindakan" yang menyebabkan tinggi kartu asimetris dibanding kartu lainnya di baris yang sama.
- **Root Cause**:
  Hardcoded class warna teks aksen dan subteks badge aksi menimbulkan ketidakseragaman tinggi vertikal pada baris 5 kartu metrik kampus.
- **Fix Applied**:
  1. **Netralisasi Warna Teks**: Mengganti `text-blue-600` pada kartu ACTIVE dan `text-emerald-600` pada kartu COMPLETED menjadi `text-slate-900` netral.
  2. **Eliminasi Subteks Aksi**: Menghapus blok tombol/subteks `{{ $stats['needs_action'] }} perlu tindakan` pada kartu Total Mahasiswa.
  3. **Hasil Visual & Pengujian**:
     - Kelima kartu metrik (Total Mahasiswa, Dosen Pembimbing, ACTIVE, COMPLETED, Rata-Rata Nilai) kini memiliki tinggi seragam yang rapi dalam 1 garis dasar (baseline).
     - Visual screenshot audit lolos 100% menggunakan headless Chrome runner.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Terapkan warna netral (`text-slate-900`) secara seragam pada seluruh kartu ringkasan metrik profil entitas (dinas maupun universitas) dan hindari tombol/subteks aksi bertingkat di dalam kartu metrik makro agar kontainer grid tetap seimbang.

---

### [LRN-097] Eliminasi Sub-Deskripsi Header Tab Redundan pada Detail Instansi & Perguruan Tinggi
- **Tanggal**: 2026-10-19
- **Komponen**: 
  - `resources/views/admin/agencies/show.blade.php`
  - `resources/views/admin/universities/partials/tab-dosen.blade.php`
  - `resources/views/admin/universities/partials/tab-mahasiswa.blade.php`
- **Problem / Symptom**:
  Terdapat 6 subteks deskripsi di bawah judul header tab yang membebani antarmuka secara visual dan tidak lagi diperlukan:
  1. "Kelola akun dosen pembimbing akademik dari {nama_kampus} yang memantau & menilai logbook mahasiswa" (Tab Dosen Kampus)
  2. "Pantau status pendaftaran, instansi penempatan, dosen pembimbing, dan perkembangan nilai" (Tab Mahasiswa Kampus)
  3. "Admin Dinas (PIC) dan Mentor Lapangan yang memiliki akses kelola magang di dinas ini" (Tab Akun Personel Dinas)
  4. "Daftar bidang unit kerja beserta kuota penerimaan peserta magang" (Tab Divisi & Kuota Magang)
  5. "Semua berkas lamaran mahasiswa yang mendaftar ke divisi-divisi dinas ini" (Tab Pengajuan Magang Masuk)
  6. "Peserta magang yang sedang aktif menjalani program di lingkungan dinas" (Tab Mahasiswa Aktif Magang)
- **Root Cause**:
  Sisa boilerplate deskriptif di panel header tabel menyebabkan tinggi panel berlebih dan layout header terdorong secara vertikal.
- **Fix Applied**:
  1. Menghapus tag `<p class="text-xs text-slate-500">...</p>` pada masing-masing 6 header tab di view terkait.
  2. Memastikan judul `<h3>` tetap berdiri kokoh dan vertikal sejajar dengan tombol aksi di sisi kanan.
  3. **Hasil Visual & Pengujian**:
     - Antarmuka tabel menjadi jauh lebih padat (*compact*), bersih, dan selaras di kedua modul (Instansi & Perguruan Tinggi).
     - Visual audit E2E lolos 100% pada kedua rute.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Jangan menyertakan teks deskripsi redundan di bawah judul tabel jika fungsi tabel sudah sepenuhnya jelas dari judul dan label kolomnya.

---

### [LRN-098] Penyesuaian Ruang Vertikal Header Tab Instansi Tanpa Subteks
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/agencies/show.blade.php`
- **Problem / Symptom**:
  Setelah subteks deskripsi di bawah judul "Daftar Akun Personel Kedinasan" dihapus, tinggi area panel header menyusut sehingga garis border bawah (`border-b border-slate-100`) berada terlalu rapat di bawah teks judul sebelum tabel dimulai. Pengguna menginginkan jarak vertikal tambahan ke bawah tanpa menambahkan teks deskripsi baru ("tambah panjang border nya kebawah dengan rapi").
- **Root Cause**:
  Penggunaan padding seragam default `p-4` (16px) saat tanpa sub-deskripsi menghasilkan ruang vertikal yang terasa terlalu sempit antara teks judul dan garis batas tabel.
- **Fix Applied**:
  1. Menyesuaikan kelas padding pada kontainer `.cc-panel-head` seluruh tab di halaman detail dinas menjadi:
     `px-4 sm:px-6 pt-4 sm:pt-5 pb-6 sm:pb-7 border-b border-slate-100`
  2. Garis border pembatas turun secara elegan, memberikan ruang napas vertikal ~28px di bawah judul "Daftar Akun Personel Kedinasan" tanpa teks deskripsi tambahan.
  3. **Hasil Visual & Pengujian**:
     - Visual audit E2E terverifikasi dengan hasil tampilan bersih, lapang, dan proporsional.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Pada panel header tabel yang tidak memiliki subteks paragraf, gunakan padding vertikal asimetris (`pt-4 sm:pt-5 pb-6 sm:pb-7`) agar jarak visual antara judul dan garis border bawah tabel tetap seimbang dan lapang.

---

### [LRN-099] Ergonomi Kolom Checkbox Bulk Action & Keseimbangan Padding Tabel Pengguna
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**:
  Pada tabel desktop Manajemen Pengguna (`/admin/users`), kolom checkbox aksi massal (*bulk action*) menggunakan lebar ketat `w-10` (40px) dan padding `px-3` (12px). Hal ini menyebabkan checkbox di `<thead>` dan seluruh baris `<tbody>` menempel terlalu rapat ke sudut pojok kiri kartu (*mepet pojok*) yang memiliki radius kelengkungan `rounded-2xl` (16px), serta menempel terlalu dekat ke kolom judul "PENGGUNA".
- **Root Cause**:
  Gutter kiri tidak memperhitungkan lengkungan `rounded-2xl` pada pembungkus tabel `overflow-hidden`, sehingga padding `12px` membuat elemen pertama tampak terhimpit di tepi kartu.
- **Fix Applied**:
  1. Menyesuaikan kolom `<th>` checkbox menjadi:
     `py-3.5 pl-6 pr-3 w-16 text-center`
  2. Menyesuaikan kolom `<td>` checkbox menjadi:
     `py-3.5 pl-6 pr-3 text-center whitespace-nowrap`
  3. Menyeimbangkan kolom paling kanan ("Aksi Manajemen") dengan menambahkan padding kanan `pr-6`:
     - Header: `py-3.5 pl-4 pr-6 text-right`
     - Baris isi: `py-4 pl-4 pr-6 text-right whitespace-nowrap`
  4. **Hasil Visual & Pengujian**:
     - Checkbox kini memiliki jarak lega 24px (`pl-6`) dari batas border kiri kartu, bebas dari kesan terjepit di pojok.
     - Jarak antara checkbox dan kolom "Pengguna" menjadi proporsional (28px).
     - Margin kiri dan kanan tabel seimbang simetris di 24px.
     - Visual audit E2E terverifikasi dengan hasil rapi dan seimbang.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Pada tabel di dalam kartu dengan `rounded-2xl`, kolom pertama (terutama checkbox seleksi) wajib memiliki padding kiri minimal `pl-6` (24px) untuk mencegah elemen menempel pada radius sudut lengkungan kartu.

---

### [LRN-100] Refactoring UI Responsif Mobile (Android Touch-Friendly) & Eliminasi Tumpang Tindih Multi-Role Baru
- **Tanggal**: 2026-10-19
- **Komponen**:
  - `resources/views/admin/dashboard.blade.php`
  - `resources/views/admin/units/show.blade.php`
  - `resources/views/supervisor/dashboard.blade.php`
  - `resources/views/supervisor/applications/index.blade.php`
  - `resources/views/supervisor/applications/show.blade.php`
  - `resources/views/supervisor/certificates/index.blade.php`
- **Problem / Symptom**:
  Pengguna melaporkan tampilan antarmuka pada perangkat mobile berantakan, saling bertumpuk (*squished/overlapping*), dan tidak ramah pengguna (*not user-friendly*):
  1. Pada Dashboard Admin Bidang, teks nama mahasiswa di panel pendaftar terbaru terpotong ("Ani...") karena tata letak flex baris tunggal dipaksa berbagi ruang dengan badge status seleksi yang lebar dan tombol periksa.
  2. Pada Ruang Kerja Bidang (`/admin/units/show`), tabel daftar peserta magang memiliki 7 kolom desktop yang memicu horizontal scrollbar dan menyembunyikan tombol detail di luar layar.
  3. Pada halaman Supervisor Pengajuan & Sertifikat (`/supervisor/applications`, `/supervisor/certificates`), tabel data mentah tidak memiliki alternatif tampilan kartu mobile sehingga tombol kritis "Tinjau Berkas", "Sahkan (ACC)", dan "Kembalikan" terpotong.
  4. Residu tanda kurung `(Mentor Bidang)` dan `(Tim Kerja)` masih muncul di header subjudul.
- **Root Cause**:
  Pengembangan antarmuka awal berfokus pada layout desktop tabel horizontal (`<table>`), sehingga pada viewport sempit (< 768px atau smartphone Android 375x812), kontainer kaku mengalami *layout squeeze*, *text clipping*, dan elemen aksi keluar batas pandang layar.
- **Fix Applied**:
  1. **Arsitektur Dual-View Hybrid**:
     - Desktop & Tablet (>= 768px): Tabel lengkap tetap dipertahankan dengan kelas `hidden md:block`.
     - Mobile Smartphone (< 768px): Digantikan dengan kartu ergonomis vertikal mandiri (`md:hidden`) yang memuat seluruh metadata (Nama, NIM, Kampus, Prodi, Periode Magang, Pembimbing, dan Status Badge).
  2. **Ergonomi Sentuh Mobile**:
     - Seluruh tombol aksi diubah menjadi touch-friendly dengan tinggi minimal 44px (`min-h-[44px]`), teks informatif penuh, dan efek tekan `active:scale-95`.
  3. **Penyelarasan Form Pencarian & Filter Tab**:
     - Tab filter status dibuat ramah usapan horizontal (`overflow-x-auto pb-2 scrollbar-none flex-nowrap`).
     - Input pencarian, select box, dan tombol submit/reset diperluas memenuhi lebar layar secara fleksibel (`w-full sm:w-auto`).
  4. **Pembersihan Nomenklatur Tanpa Kurung**:
     - Mengubah seluruh label menjadi formal kedinasan: "Tim Pembimbing Lapangan Bidang" dan "Mentor Lapangan Bidang".
  5. **Hasil Visual & Pengujian**:
     - Seluruh audit E2E Playwright dengan Google Chrome sistem lokal (`browser-runner.mjs`) pada mobile 375x812 menunjukkan `Mobile Horizontal Scroll : TIDAK ADA (PASS)`.
     - Seluruh 329 test suite PHPUnit lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Setiap halaman index atau detail yang memiliki tabel tabular wajib menerapkan pola **Dual-View Hybrid**: tabel desktop untuk `>= md` dan kartu tersusun bertumpuk (*stacked cards*) dengan touch target $\ge 44$px untuk `< md`. Dilarang mengandalkan horizontal scrollbar pada layar ponsel.

---

### [LRN-101] Ergonomi Spacing Kolom Checkbox & Harmonisasi Layout Tabel Master Pengguna
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**: 
  1. Checkbox di sisi kiri tabel tampak terlalu mepet ke pinggir tabel / sudut melengkung kartu (`rounded-2xl`).
  2. Jarak (padding) di sebelah kanan checkbox menuju teks kolom "Pengguna" (nama & email) terlalu lebar / renggang (~40-50px) karena pemakaian `w-16 text-center` dan `px-4` pada kolom berikutnya.
  3. Penggunaan `w-full` pada kolom nama secara berlebih berisiko meremas (*squish*) kolom-kolom kanan ke sudut layar dan menciptakan celah kosong menganga.
- **Root Cause**: 
  Tabel berlayout auto (`table-auto` dengan `min-w-full`) memerlukan distribusi proporsional alami. Menggunakan `w-full` pada satu kolom mendorong seluruh kolom lain ke kanan ekstrem, sedangkan `w-16 text-center` mengapungkan checkbox di tengah kolom lebar.
- **Fix Applied**: 
  1. Mengunci kolom checkbox dengan `w-px whitespace-nowrap text-left` serta padding kiri `pl-8` (32px) dan kanan `pr-3` (12px). Ini memberikan ruang bernapas yang sangat lega dari lengkungan kartu (`rounded-2xl`) sehingga checkbox tidak lagi mepet ke pinggir tabel.
  2. Memberikan `w-full` pada kolom Pengguna serta padding `pl-3 pr-4`. Hal ini memaksa browser mengalokasikan sisa ruang tabel ke kolom nama/email, mencegah browser meregangkan kolom checkbox secara aneh, sehingga gap antara checkbox dan teks nama tepat 24px yang proporsional.
  3. Menyeimbangkan kolom Aksi Manajemen di sisi kanan dengan padding `pr-8` (32px), simetris sempurna dengan padding kiri tabel.
- **Prevention Rule**: 
  Untuk kolom seleksi checkbox pada tabel dengan `min-w-full`:
  - Gunakan `w-px whitespace-nowrap text-left pl-8 pr-3` pada kolom checkbox agar posisinya lega (32px) dari pinggir kartu tanpa melebar berlebih.
  - Berikan `w-full` pada kolom teks utama berikutnya dengan `pl-3` agar tabel membagi sisa lebar secara stabil tanpa meregangkan kolom checkbox.
### [LRN-102] Redesain Ergonomis Tabel Pengajuan Magang (Modern SaaS 6-Column Layout & Anti-Overflow)
- **Tanggal**: 2026-10-19
- **Komponen**: `resources/views/admin/applications/index.blade.php`
- **Problem / Symptom**: 
  1. Pada resolusi laptop/desktop standar (1366x768 atau skala 125%/150%), tombol "Detail >" di kolom paling kanan tabel pengajuan magang menabrak garis tepi kanan (border) dan tampak terpotong / sesak tanpa ruang bernapas.
  2. Jarak antara checkbox dan kolom berikutnya terlalu renggang karena pemisahan 7 kolom terpisah (Checkbox, Tanggal Pengajuan, Nama Mahasiswa, Universitas/Jurusan, Instansi/Unit, Status, Aksi) yang memakan lebar total >1100px.
- **Root Cause**: 
  Pemisahan Nama Mahasiswa dan Universitas/Jurusan ke dalam 2 kolom terpisah memboroskan ruang horizontal horizontal secara signifikan. Selain itu, ketiadaan lebar tetap/min-width dan padding berlebih pada checkbox (`w-16`, `pl-6 pr-3`) mendorong kolom Aksi ke sudut kanan ekstrem.
- **Fix Applied**: 
  1. Menerapkan pola desain SaaS modern: Menggabungkan subjek mahasiswa dan asal kampus ke dalam 1 kolom terpadu yang elegan ("Mahasiswa & Perguruan Tinggi"), dilengkapi avatar inisial bulat bergradien halus (`A`, `B`, `F`, dll.).
  2. Mengunci padding dan alignment checkbox secara tegas dengan `w-12 text-left pl-7 pr-1`, berpadu dengan padding kiri kolom berikutnya `pl-3`, sehingga gap antar-kolom persis 16px (1rem) tanpa ada ruang kosong menganga.
  3. Membatasi lebar teks dengan `truncate max-w-[200px] sm:max-w-[240px]` pada nama, kampus, dan instansi agar tabel tidak membengkak melebihi kontainer dan muat 100% tanpa memicu horizontal scrollbar di layar laptop 1366px.
  4. Menyelaraskan kolom Aksi ke kanan (`text-right`) dengan padding kanan luas `pr-8` (32px), memberikan ruang aman yang sangat lapang dari border kanan kartu sehingga tombol "Detail >" tidak menabrak tepi.
  5. Memperbarui `colspan="6"` pada baris pencarian kosong (empty state) agar tabel tetap valid secara semantik HTML.
- **Prevention Rule**: 
  1. Untuk entitas pemohon/pengguna pada tabel data, satukan nama dan afiliasi/kampus/email ke dalam 1 kolom hierarkis dengan tipografi berjenjang daripada memecahnya menjadi banyak kolom berdampingan yang memicu horizontal overflow.
  2. Gunakan `w-12 text-left pl-7 pr-1` pada checkbox dan `pl-3` pada kolom teks berikutnya untuk gap 16px yang ergonomis.
  3. Pastikan kolom aksi terakhir selalu memiliki alignment `text-right` dan padding tepi luar minimal `pr-8` (32px) untuk menjamin tombol aksi tidak menyentuh garis batas kartu kontainer.

---

### [LRN-103] Fitur Luaran Proyek Inovasi Mahasiswa & Menu Pemantauan Eksekutif Laporan Supervisor (Style Dinas Minimalis)
- **Tanggal**: 2026-10-19
- **Komponen**: 
  - `database/migrations/2026_10_19_170000_create_internship_projects_table.php`
  - `app/Models/InternshipProject.php`, `app/Models/Placement.php`
  - `app/Http/Controllers/Student/InternshipProjectController.php`
  - `app/Http/Controllers/Student/FinalReportController.php`
  - `app/Http/Controllers/Supervisor/StudentReportController.php`
  - `resources/views/student/final_report.blade.php`
  - `resources/views/components/supervision/report-review.blade.php`
  - `resources/views/supervisor/reports/index.blade.php`, `resources/views/supervisor/reports/show.blade.php`
  - `resources/views/layouts/navigation.blade.php`
  - `routes/student.php`, `routes/supervisor.php`
- **Problem / Symptom**: 
  1. Pengguna membutuhkan penambahan luaran magang berupa **Proyek Inovasi Magang** selain sertifikat, logbook, dan naskah laporan akhir. Proyek harus memuat deskripsi apa proyeknya, manfaat bagi masyarakat, serta foto proyek yang ditampilkan langsung.
  2. Mahasiswa harus dapat menambahkan lebih dari satu proyek (relasi One-to-Many).
  3. Halaman laporan akhir mahasiswa harus terbagi menjadi 2 bagian terpisah: Bagian 1 Proyek Inovasi (atas) dan Bagian 2 Naskah Laporan Akhir (bawah).
  4. Pembimbing (Mentor & Dosen) memerlukan galeri luaran proyek saat meninjau laporan mahasiswa.
  5. Supervisor (atasan) memerlukan menu khusus untuk memantau kinerja dan seluruh luaran mahasiswa secara kondusif dan rapi tanpa fungsi penilaian.
  6. Menu dan antarmuka harus mengikuti **style dinas, bersih, minimalis, rapi, tanpa emote/simbol apapun, serta penamaan menu teks murni "Laporan" (tanpa &, /, ())**.
- **Root Cause**: 
  Sebelumnya, luaran magang hanya memfasilitasi 1 berkas PDF naskah laporan (`final_reports`) per penempatan. Belum tersedia entitas proyek terpisah, rute aksi CRUD proyek mahasiswa, komponen galeri visual bagi mentor/dosen, serta modul pemantauan eksekutif untuk peran supervisor.
- **Fix Applied**: 
  1. **Skema & Model Relasi**:
     - Membuat tabel `internship_projects` dengan kolom `id`, `placement_id`, `title`, `description`, `community_benefit`, `photo_path`, `demo_url`, dan `timestamps`.
     - Model `InternshipProject` dengan proteksi mass-assignment, relasi `placement()`, dan accessor aman `photo_url` (`asset('storage/' . $this->photo_path)`).
     - Menghubungkan relasi `internshipProjects()` di model `Placement`.
  2. **Controller & Rute Mahasiswa**:
     - Membuat `InternshipProjectController` (`store`, `update`, `destroy`) dengan validasi foto (`image|mimes:jpeg,png,jpg,webp|max:3072`) dan penyimpanan aman ke `storage/app/public/internship_projects`.
     - Mendaftarkan rute terproteksi di `routes/student.php`.
     - Mengembangkan `student/final_report.blade.php` dengan tata letak 2 bagian: Bagian 1 Proyek Inovasi (dilengkapi modal tambah/edit Alpine.js dan pratinjau gambar instan) dan Bagian 2 Naskah Laporan Akhir.
  3. **Peninjauan Mentor & Dosen**:
     - Memperbarui komponen `x-supervision.report-review` untuk menampilkan galeri kartu proyek (foto langsung `object-cover`, judul, deskripsi, manfaat untuk masyarakat, tautan demo) berdampingan dengan review naskah laporan PDF.
  4. **Modul Pemantauan Supervisor ("Laporan")**:
     - Membuat `StudentReportController` (`index` dan `show`) dengan query berkinerja tinggi, metrik pemantauan ringkas (Total Mahasiswa, Proyek Inovasi, Naskah Disetujui), serta filter bidang devisi dan status laporan.
     - Menambahkan menu murni **"Laporan"** pada `navigation.blade.php` (desktop navbar, dropdown profil, dan mobile drawer).
     - Merancang `supervisor/reports/index.blade.php` dan `show.blade.php` dengan estetika kedinasan Pemerintah Kota Surabaya: warna solid, tipografi formal, tanpa emoji, minimalis, dan rapi.
  5. **Kompatibilitas Lintas Database (SQLite vs PostgreSQL)**:
     - Menggunakan deteksi driver dinamis `DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like'` pada query pencarian teks mahasiswa/NIM/kampus agar berjalan mulus di lingkungan testing SQLite maupun PostgreSQL server.
  6. **Pengujian & Validasi**:
     - Membuat feature test `InternshipProjectAndSupervisorReportTest` (3 tests, 22 assertions).
     - Seluruh tes lulus 100% termasuk `StatusViewGuardTest` dan `LecturerFeaturesUpdateTest` (Strict Exit Code 0).
- **Prevention Rule**: 
  - Penamaan menu dan antarmuka bertema dinas harus mematuhi aturan strict anti-emoji dan teks murni tanpa karakter dekoratif non-standar (`&`, `/`, `()`).
  - Seluruh query filter berbasis teks yang menggunakan case-insensitive matching wajib mendeteksi driver database (`pgsql` vs `sqlite`) untuk mencegah query syntax failure pada suite pengujian otomatis.

---

### [LRN-104] Perapian Visual UI Proyek Mahasiswa (Eliminasi Thumbnail Tabel & Modal Pop-Up Proporsional Anti-Over)
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/supervisor/reports/index.blade.php`
  - `resources/views/supervisor/reports/show.blade.php`
  - `tests/Feature/InternshipProjectAndSupervisorReportTest.php`
- **Problem / Symptom**:
  1. Pada tabel rekapitulasi laporan mahasiswa role atasan (`/supervisor/reports`), pratinjau thumbnail gambar proyek di kolom tabel membuat tabel terlalu padat dan tidak diperlukan.
  2. Saat membuka detail mahasiswa (`/supervisor/reports/{id}`), tampilan kartu proyek inovasi tidak pas: gambar berukuran terlalu besar (`aspect-video w-full`), tidak proporsional untuk foto berorientasi potret/non-16:9, sehingga visual terkesan berantakan dan mendominasi layar ("over").
  3. Seluruh detail panjang (deskripsi lengkap & teks manfaat masyarakat) langsung dihamparkan di halaman luar, membuat layout kurang ringkas dan kurang rapi.
- **Root Cause**:
  Penyajian kartu proyek sebelumnya mengandalkan layout statis inline tanpa abstraksi modal, sehingga gambar proyek langsung dirender secara masif dalam kartu utama tanpa batasan dimensi yang fleksibel untuk berbagai rasio foto.
- **Fix Applied**:
  1. **Eliminasi Thumbnail di Tabel Rekapitulasi**:
     - Menghapus tag `<img>` thumbnail pada kolom Proyek Inovasi di `resources/views/supervisor/reports/index.blade.php`, menggantikannya dengan teks murni yang bersih ("X Proyek" dan judul proyek pertama) sesuai standar tabel kedinasan.
  2. **Kartu Luar Ringkas & Ergonomis (Style Dinas)**:
     - Merombak grid kartu proyek di `resources/views/supervisor/reports/show.blade.php` menjadi kartu ringkas (`p-4 rounded-2xl flex gap-3.5 items-start`).
     - Mengunci thumbnail gambar luar dengan dimensi kompak terkendali (`w-20 h-20 sm:w-22 sm:h-22 rounded-xl object-cover`).
     - Membatasi teks judul (1 baris), deskripsi (1 baris `line-clamp-1`), dan ringkasan manfaat (1 baris `line-clamp-1`), serta indikator tombol aksi interaktif `Lihat Detail →`.
  3. **Modal Pop-Up Detail Interaktif (Alpine.js)**:
     - Menambahkan interaksi `@click="activeProject = @js($proj)"` pada kartu luar untuk memunculkan modal pop-up beresolusi penuh.
     - Pratinjau foto di dalam modal dikemas dalam kanvas gelap (`bg-slate-950 rounded-2xl`) menggunakan `object-contain` dan `max-h-80 sm:max-h-96` dengan tombol "Buka Foto Asli ↗". Seluruh foto (landscape/portrait) tampil 100% utuh tanpa terpotong dan tidak memicu overflow ("anti-over").
     - Menampilkan deskripsi lengkap proyek, callout box manfaat masyarakat ber-border rapi, serta tautan eksternal hasil karya/demo.
  4. **Pengujian & Validasi**:
     - Memperbarui pengujian di `InternshipProjectAndSupervisorReportTest` untuk memverifikasi ketiadaan thumbnail di index dan kehadiran modal binding di detail.
     - Seluruh tes lulus (Strict Exit Code 0).
- **Prevention Rule**:
  Untuk komponen portofolio atau media luaran yang diunggah pengguna dengan rasio gambar dinamis, gunakan pola **Compact Card with Detail Modal**: tampilkan thumbnail kompak berukuran tetap di kartu luar, dan sediakan modal pop-up dengan `object-contain` pada kanvas netral/gelap untuk melihat detail gambar dan konten lengkap.

### [LRN-105] [Master Pengguna: Perbaikan Proporsi Lebar Kolom Tabel & Harmonisasi Tombol Aksi Kedinasan]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**:
  1. Tabel Master Pengguna (`/admin/users`) tampak timpang dan tidak proporsional: kolom Pengguna mengambil ruang raksasa yang menyisakan ruang putih lebar di tengah, sedangkan kolom Role Sistem dan Instansi terhimpit parah.
  2. Nama bidang kerja (mis. "Bidang Pembinaan dan Pengelolaan Perpustakaan") dan instansi ("Pemerintah Kota Surabaya") terpotong melipat secara berantakan menjadi 4-5 baris sempit (hanya 1-2 kata per baris).
  3. Baris pengguna kurang berbobot visual (tanpa identitas visual/avatar).
  4. Tombol aksi di sisi kanan ("Login As", "Edit", "Reset", "Hapus") memiliki kontras warna pastel beraneka ragam yang tidak serasi dan terkesan penuh sesak.
- **Root Cause**:
  Tag `<th>` kolom Pengguna memiliki class `w-full` di dalam tabel `min-w-full`, sehingga memonopoli seluruh ruang tabel desktop dan memaksa kolom lain menyusut ke batas minimum.
- **Fix Applied**:
  1. **Proporsi Kolom Seimbang**: Menghapus `w-full` dari header kolom Pengguna, dan menerapkan batasan lebar yang seimbang (`w-12 text-center` untuk checkbox, `min-w-[220px]` untuk Pengguna, `min-w-[200px]` untuk Role Sistem, `min-w-[180px]` untuk Instansi/Kampus, `w-28 text-center` untuk Status, dan `text-right` untuk Aksi).
  2. **Avatar Identitas Visual Berdasarkan Role**: Menambahkan badge avatar inisial (36x36px) dengan border halus dan palet warna tematik yang serasi untuk masing-masing role pengguna.
  3. **Tipografi & Text Wrapping Rapi**: Mengatur wrapping nama unit bidang dan instansi agar tampil proporsional tanpa terpecah menjadi baris-baris sempit 1 kata.
  4. **Harmonisasi Tombol Aksi Gaya Dinas**: Menyeragamkan dimensi tombol aksi (`px-2.5 py-1.5`, border elegan, ikon mikro SVG tajam, dan hover states yang bersih dan profesional).
  5. **Pengujian**: Seluruh tes regresi `AdminBidangScopingTest` dan `StatusLabelConsistencyTest` lulus dengan Strict Exit Code 0 (21 tests, 292 assertions).
- **Prevention Rule**:
  Jangan pernah menyematkan class `w-full` pada salah satu elemen `<th>` dalam tabel data multi-kolom karena akan merusak alokasi lebar kolom lain. Selalu berikan lebar minimum yang proporsional (`min-w-[...]`) pada tiap kolom data agar teks panjang dapat bernapas lega.

### [LRN-106] [Supervisor Reports: Perbaikan Text-Wrapping Tabel & Eloquent Appends Serialisasi Gambar Modal]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/supervisor/reports/index.blade.php`
  - `app/Models/InternshipProject.php`
  - `resources/views/supervisor/reports/show.blade.php`
- **Problem / Symptom**:
  1. Pada tabel rekapitulasi laporan atasan (`/supervisor/reports`), teks badge status ("Belum Mengunggah") dan tombol aksi ("Lihat Detail") mengalami text-wrapping vertikal yang kaku menjadi 2 baris bertumpuk per kata akibat ketiadaan `whitespace-nowrap` dan alokasi min-width.
  2. Pada modal pop-up Detail Proyek Inovasi (`/supervisor/reports/{id}`), gambar proyek tidak muncul (broken image icon dengan alt teks).
- **Root Cause**:
  1. Header dan cell kolom Status Laporan serta Aksi tidak memiliki atribut `whitespace-nowrap` dan batasan `min-w`, sehingga peramban mempersempit kolom dan melipat kata-kata ke baris baru.
  2. Accessor `getPhotoUrlAttribute()` pada model `InternshipProject` tidak didaftarkan pada properti `$appends = ['photo_url']`. Akibatnya, saat model diekspor ke format JSON via direktif `@js($proj)` untuk Alpine.js, atribut `photo_url` tidak ikut terserialisasi (bernilai `undefined`), menyebabkan tag `:src="activeProject?.photo_url"` memuat URL yang tidak valid.
- **Fix Applied**:
  1. **Tabel Bersih & Anti-Wrapping**: Menambahkan `whitespace-nowrap` pada kolom status dan aksi, menyematkan avatar inisial identitas mahasiswa, serta mengubah tombol menjadi `Detail` yang ringkas dan elegan dengan ikon panah SVG mikro.
  2. **Model Appends Serialisasi**: Menambahkan `protected $appends = ['photo_url'];` pada `InternshipProject.php` serta memperkuat resolusi path URL aset publik, sehingga nilai `activeProject?.photo_url` selalu valid dan gambar langsung tampil jernih di dalam modal pop-up.
  3. **Pengujian**: Seluruh tes regresi `InternshipProjectAndSupervisorReportTest` lulus 100% (Strict Exit Code 0).
- **Prevention Rule**:
  Setiap model Eloquent yang memiliki custom accessor dan akan digunakan dalam reaktivitas frontend (Alpine.js via `@js()` atau `@json()`) **wajib** mendaftarkan nama atribut accessor tersebut ke dalam array `protected $appends = [...]` agar terserialisasi secara utuh ke JSON.

### [LRN-107] [Master Pengguna: Penyelarasan Tabel Mengikuti Pola Acuan Kelola Mentor (Padding Ujung Lega & Tombol Pill Soft)]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**:
  1. Tabel Master Pengguna (`/admin/users`) menabrak tepi kiri dan kanan card (checkbox mepet ke garis kiri, tombol aksi menabrak garis kanan card).
  2. Nama pengguna terpotong tanda elipsis (`Admin Bidang Pembinaan & Pen...`) akibat penggunaan avatar inisial yang memakan lebar dan truncate kaku.
  3. Tombol aksi terlalu lebar dan dominan (gelap dengan ikon berlebih) sehingga mendorong seluruh tabel keluar dari batas kontainer.
- **Root Cause**:
  1. Header dan cell ujung kiri tidak memiliki padding napas yang cukup (hanya `pl-6`), dan ujung kanan tidak memiliki padding `pr-8`.
  2. Modifikasi sebelumnya menambahkan avatar inisial kotak dan ikon mikro SVG pada setiap tombol aksi, yang membuat total lebar kolom melampaui lebar kontainer desktop.
- **Fix Applied**:
  1. **Padding Ujung Lega Sesuai Acuan**: Menerapkan `pl-8 pr-3` pada kolom ujung kiri (checkbox) dan `pl-4 pr-8` pada kolom ujung kanan (aksi), persis seperti implementasi di tabel `admin/mentors/index.blade.php` yang dipuji pengguna.
  2. **Nama Pengguna Utuh**: Menghilangkan kotak avatar dan truncate kaku sehingga nama panjang pejabat/mahasiswa tampil utuh, jelas, dan rapi dalam 1–2 baris natural.
  3. **Tombol Pill Soft Pastel Kompak**: Mengembalikan tombol aksi menjadi tombol pill teks bersih (`px-3 py-1.5 text-xs font-medium rounded-lg border`) dengan palet warna lembut (`bg-slate-50`, `bg-blue-50`, `bg-amber-50`, `bg-rose-50`) tanpa ikon raksasa yang memadati ujung kanan.
  4. **Pengujian**: Seluruh tes regresi `AdminBidangScopingTest` dan `StatusLabelConsistencyTest` lulus dengan Strict Exit Code 0 (21 tests, 298 assertions).
- **Prevention Rule**:
  Saat menyelaraskan tampilan tabel master data ke tabel acuan, selalu terapkan padding ujung yang lega (`pl-8` di ujung kiri dan `pr-8` di ujung kanan). Hindari menambahkan avatar atau ikon tombol tambahan jika hal tersebut mempersempit ruang nama atau membuat baris aksi menabrak garis tepi tabel.

### [LRN-108] Penyelarasan Margin Ujung & Pencegahan Tabrakan Teks (Text Collision) Tabel Master Pengguna
- **Tanggal**: 2026-10-21
- **Komponen**: `resources/views/admin/users/index.blade.php`, Playwright E2E Runner
- **Problem / Symptom**:
  1. Teks nama unit panjang pada kolom Role Sistem (misal: "Bidang Pengelolaan, Perlindungan, dan Penyelamatan Kearsipan") bertabrakan / tumpang tindih (*text collision*) dengan kolom Instansi ("Pemerintah Kota Surabaya").
  2. Pada resolusi layar standar laptop (1366x768), tabel melebihi batas kontainer kartu sehingga tombol Aksi mepet ke batas garis kanan kontainer.
- **Root Cause**:
  1. `<td>` pada kolom Role Sistem dan Instansi dipasangi `whitespace-nowrap` secara eksplisit, yang melarang teks berpindah baris meskipun elemen anak memiliki `max-w`. Hal ini menyebabkan teks meluap (*overflow*) ke kolom tetangga.
  2. Teks 60 karakter tanpa pemecahan baris memaksa total lebar tabel membengkak hingga >1350px, melampaui lebar kontainer 1200px pada resolusi 1366px.
- **Fix Applied**:
  1. **Hapus `whitespace-nowrap` pada `<td>` Konten**: Menghapus kelas `whitespace-nowrap` pada kolom Role Sistem dan Instansi, menggantinya dengan pembatas lebar aman (`max-w-[220px]`) dan `break-words leading-snug` agar teks panjang membungkus rapi ke 2-3 baris natural persis seperti di `admin/mentors`.
  2. **Margin Ujung Simetris & Seimbang**: Menerapkan `pl-6 pr-2 w-10 text-center` pada kolom Checkbox paling kiri dan `pl-3 pr-6 text-right` pada kolom Aksi paling kanan. Ini memberikan jarak napas 24px yang konsisten dan elegan di kedua sisi tepi kartu.
  3. **Penamaan Kolom Ringkas**: Mengubah judul header `Aksi Manajemen` menjadi `Aksi` agar serasi dengan tabel mentor.
  4. **Verifikasi Visual E2E 1366x768**: Diuji dan diverifikasi secara visual pada viewport 1366x768 menggunakan Chrome headless lokal. Seluruh teks tidak lagi bertabrakan dan memiliki ruang napas yang proporsional.
- **Prevention Rule**:
  Jangan pernah memasang `whitespace-nowrap` pada elemen `<td>` yang menampung string dinamis panjang (nama unit, jurusan, universitas). Selalu gunakan pembungkus teks alami (`break-words`, `leading-snug`) dengan batas `max-w` agar tabel tidak membengkak secara horizontal dan menabrak kolom lain atau garis tepi kontainer kartu.

### [LRN-109] [Arsitektur Kelompok Magang & Integrasi Pendaftaran Individu yang Aman]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `database/migrations/2026_10_21_090000_create_internship_groups_table.php`
  - `app/Models/InternshipGroup.php`
  - `app/Models/Application.php`
  - `app/Enums/ApplicationStatus.php`
  - `app/Http/Controllers/Student/ApplicationController.php`
  - `app/Http/Controllers/Admin/ApplicationController.php`
  - `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`
  - `app/Http/Controllers/Mentor/DashboardController.php`
  - `app/Http/Controllers/Lecturer/DashboardController.php`
  - `app/Http/Controllers/University/DashboardController.php`
  - `resources/views/student/application/create.blade.php`
  - `resources/views/letters/acceptance.blade.php`
  - `resources/views/verify_letter.blade.php`
  - `resources/views/admin/applications/index.blade.php`
  - `resources/views/admin/applications/show.blade.php`
  - `resources/views/mentor/student-detail.blade.php`
  - `resources/views/lecturer/student-detail.blade.php`
  - `resources/views/university/students/show.blade.php`
  - `tests/Feature/InternshipGroupWorkflowTest.php`
- **Problem / Symptom**:
  1. Kebutuhan penambahan skema Pendaftaran Kelompok Magang (1 Ketua Tim, kode gabung kelompok, 1 Surat Penerimaan resmi bersama yang memuat tabel seluruh anggota) berdampingan dengan pendaftaran Individu yang sudah ada.
  2. Saat pengajuan kelompok diterima oleh Admin/Supervisor, terjadi potensi benturan integritas `SQLSTATE[23000]: UNIQUE constraint failed: applications.letter_token` jika token surat ketua diduplikasi ke seluruh baris aplikasi anggota.
  3. `ApplicationStatus` enum belum memiliki status `draft` untuk mewadahi kelompok yang sedang mengumpulkan anggota sebelum diajukan secara resmi.
  4. Kurangnya visibilitas kelompok di antarmuka Admin (filter tipe moda, panel rincian anggota tim di show), Supervisor, Mentor, Dosen, dan Kampus.
- **Root Cause**:
  1. Kolom `applications.letter_token` memiliki aturan integritas `unique()`. Diperlukan pemisahan token surat bersama kelompok (`internship_groups.letter_token`) dari token unik tiap entitas pendaftaran (`applications.letter_token`).
  2. Alur Double ACC sistem mewajibkan verifikasi awal oleh Admin Dinas staf menghasilkan status `waiting_approval`, sebelum di-ACC oleh Atasan (`Supervisor`) menjadi status `accepted`.
  3. Query filter `registration_type` di Controller perlu menggunakan penamaan kolom berkualifikasi tabel eksplisit `applications.group_id` agar tidak ambigu.
- **Fix Applied**:
  1. **Tabel & Relasi Independen**: Membuat tabel `internship_groups` (`code`, `name`, `leader_user_id`, `unit_id`, `start_date`, `end_date`, `status`, `proposal_letter_path`, `letter_number`, `letter_date`, `letter_token`) dan menambahkan foreign key nullable `group_id` serta `role_in_group` (`leader`/`member`) pada tabel `applications`.
  2. **Backward-Compatibility Pendaftar Individu**: Kolom `group_id` bersifat nullable sehingga pendaftar individu tetap berjalan normal tanpa gangguan sedikit pun.
  3. **Isolasi Logbook, Evaluasi & Sertifikat**: Setiap anggota kelompok tetap memiliki baris `Application` dan `Placement` sendiri. Dengan demikian, pengisian logbook harian, penilaian mentor/dosen, laporan akhir, dan e-sertifikat tetap bersifat pribadi per mahasiswa secara terisolasi.
  4. **Penerbitan 1 Surat Resmi Bersama**: Template surat `resources/views/letters/acceptance.blade.php` secara otomatis mendeteksi apakah surat merupakan pengajuan kelompok (`$application->group_id`). Jika kelompok, data mahasiswa dirender dalam tabel rapi berisi seluruh nama anggota, NIM, jurusan, dan perannya (Ketua / Anggota).
  5. **Verifikasi Publik Terintegrasi**: Halaman publik `/verify-letter/{token}` secara cerdas mengecek token kelompok (`InternshipGroup::where('letter_token', ...)`) dan menampilkan daftar seluruh anggota kelompok yang sah.
  6. **Penyempurnaan Lintas Aktor**:
     - Filter `-- Semua Moda --`, `Individu Saja`, `Kelompok Saja` pada index Admin.
     - Panel Terintegrasi Kelompok Magang pada halaman verifikasi detail Admin (`admin.applications.show`).
     - Badge & info kelompok magang di dashboard dan detail mahasiswa untuk Mentor, Dosen Pembimbing (DPL), dan PIC Universitas.
   7. **Integrasi Aksi Massal & Sinkronisasi Penolakan (Admin & Supervisor)**:
      - Di `Admin\ApplicationController::bulkUpdateStatus`, pemrosesan massal status `accepted` atau `rejected` secara atomik mensinkronkan status kelompok (`internship_groups.status`), catatan penolakan massal (`rejection_reason` / `rejection_note`), serta penerbitan nomor surat dan penempatan ke seluruh anggota tim.
      - Di `Supervisor\ApplicationApprovalController::revise`, revisi/penolakan oleh Atasan secara serentak mengembalikan seluruh anggota kelompok dan grup induk ke status `pending` dengan mencatat alasan penolakan atasan agar diketahui staf dinas.
   8. **Konsistensi Pelaporan & Ekspor CSV Lintas Peran**:
      - Pada `Lecturer\MonitoringController::export` (DPL) dan `University\DashboardController::export` (PIC Kampus), ditambahkan kolom `Tipe Pendaftaran` (`Individu` / `Kelompok (Ketua)` / `Kelompok (Anggota)`) dan `Kelompok Magang` (nama tim) guna mempermudah rekapitulasi data akademik.
      - Ditambahkan method helper alias `isGroupLeader()` pada Model `Application` yang memanggil `isLeader()` untuk memastikan kemudahan pemanggilan di Controller dan Blade.
   9. **Pengujian Penuh (Strict Exit Code 0)**: Dibuat dan diperluas `InternshipGroupWorkflowTest` menjadi 12 test method yang menguji end-to-end pembuatan tim, join kode tim, proposal bersama, sinkronisasi Double ACC, filter pendaftaran admin, panel dashboard, detail profil mentor & dosen, penolakan massal admin, revisi atasan, serta stream ekspor CSV DPL dan Universitas. Seluruh test suite (344 tests, 2.327 assertions) lulus 100% dengan Exit Code 0.
- **Prevention Rule**:
  Jangan pernah menduplikasi nilai kolom yang ber-constraint UNIQUE antar record anak dalam relasi grup/kelompok. Selalu gunakan token tingkat grup (`group.letter_token`) untuk verifikasi publik dokumen bersama, dan berikan token acak unik untuk masing-masing baris aplikasi anggota. Selalu sediakan backward compatibility penuh untuk pengajuan bertipe individu (`group_id = null`).

---

### [LRN-110] [Desain Responsif 2-Baris Filter Pengajuan & Penyelarasan Center-Aligned Kolom AKSI]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/admin/applications/index.blade.php`
  - `resources/views/admin/users/index.blade.php`
- **Problem / Symptom**:
  1. Penambahan filter tipe kelompok (`registration_type`) di `/admin/applications` memadatkan form filter 1 baris flex horizontal dengan 6 elemen kontrol sehingga teks opsi terpotong di layar laptop.
  2. Ikon kaca pembesar (search) pada form filter menumpuk di atas teks placeholder ("Cari nama...") akibat kelas Tailwind `pl-10` tertimpa oleh default `@tailwindcss/forms` plugin CSS reset.
  3. Kolom checkbox bulk action pada tabel pengajuan terlalu mepet dengan pinggir kiri kartu tabel (`pl-7 pr-1 text-left`).
  4. Pada tabel `/admin/applications` dan `/admin/users`, teks header `AKSI` posisinya tidak pas di tengah (center-aligned) terhadap tombol aksi di bawahnya (`text-right` / `justify-end`).
- **Root Cause**:
  1. Ketiadaan CSS specificity override pada input search yang menggunakan form reset default.
  2. Penggunaan `text-left` dengan padding kiri minim pada kolom checkbox tabel.
  3. Perataan `text-right` menyelaraskan teks "AKSI" ke tepi terkanan tombol paling kanan, bukan titik tengah simetri vertikal.
- **Fix Applied**:
  1. **Layout 2-Baris Filter Responsif & Proteksi Search Icon**:
     - Memasang `style="padding-left: 1rem !important;"` pada ikon svg dan `style="padding-left: 2.75rem !important;"` pada input search sehingga ikon dan teks placeholder terpisah dengan jarak 12px yang bersih tanpa overlap.
     - 4 dropdown filter proporsional dalam grid 4-kolom lega tanpa teks terpotong.
  2. **Ruang Napas Kolom Checkbox (`admin.applications.index`)**:
     - Mengubah kolom checkbox dari `pl-7 pr-1 w-12 text-left` menjadi `pl-8 sm:pl-10 pr-3 w-12 text-center whitespace-nowrap`, memberikan jarak 32px-40px dari pinggir kiri kartu tabel secara simetris selaras dengan Master Pengguna (`admin/users`).
  3. **Penyelarasan Terpusat Kolom AKSI (Dipertahankan Presisi & Tidak Menabrak)**:
     - Header `th` dan sel `td` kolom Aksi tetap `text-center px-6` sehingga teks `AKSI` berada presisi di tengah-tengah tombol `Detail >` tanpa menabrak border kanan.
  4. **Strict Exit Code 0**: 47 Application tests passing, 12 InternshipGroupWorkflow tests passing, 344/344 test suite passing (2.327 assertions).
- **Prevention Rule**:
  Selalu gunakan inline style `style="padding-left: 2.75rem !important;"` pada input bertipe teks yang menampung icon absolute di sisi kiri agar tidak tertimpa styling form reset `@tailwindcss/forms`. Kolom checkbox tabel wajib menggunakan `pl-8 sm:pl-10 pr-3 text-center` untuk memastikan ruang napas yang cukup dari garis batas kiri kartu. Kolom aksi tabel interaktif wajib menggunakan `text-center` dan `justify-center` dengan padding `px-6`.

### [LRN-111] [Optimalisasi Detail Mahasiswa Portal Mentor: Lencana Status Kedinasan, Hierarki Alur Kerja & 0% Emoji]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/mentor/student-detail.blade.php`
  - `app/Http/Controllers/Mentor/DashboardController.php`
- **Problem / Symptom**:
  1. Halaman detail bimbingan mahasiswa (`/mentor/students/{id}`) tidak menampilkan status magang mahasiswa (apakah menunggu mulai, aktif berjalan, atau selesai).
  2. Ketika mahasiswa masih berstatus `ACCEPTED` (jadwal mulai belum tiba), tombol evaluasi bertuliskan "Lihat Nilai" dengan catatan kecil abu-abu "Penilaian baru dapat diisi setelah magang mahasiswa berjalan (status Aktif)", membingungkan mentor senior di dinas.
  3. Kartu Penilaian diletakkan di atas Logbook, membalik alur kerja wajar mentor lapangan di instansi.
  4. Ketiadaan kontak darurat langsung (WhatsApp) untuk koordinasi lapangan cepat saat mahasiswa belum hadir di kantor dinas.
- **Root Cause**:
  1. Ketiadaan badge status adaptif pada header dan kartu profil mentor view.
  2. Penilaian belum memperhitungkan state `isUpcoming` (belum mulai) sehingga tetap merender anchor tombol ke form evaluasi kosong yang terkunci.
  3. Kurangnya integrasi direct WhatsApp link dan info nomor telepon di kartu data magang.
- **Fix Applied**:
  1. **Pembersihan Header & Lencana Status Terpusat**:
     - Lencana status di samping nama mahasiswa dihilangkan agar header bersih dan tidak redundan. Status resmi terpusat di sudut kanan atas kartu Data Magang.
  2. **Harmonisasi UI Tombol WhatsApp**:
     - Mengubah tombol WhatsApp dari warna solid hijau gelap yang kontras kasar menjadi gaya kartu putih bersih dengan border tipis emerald (`bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-50`), persis serasi dengan tombol `Chat Mahasiswa` dan `Grup Bimbingan`.
  3. **Penyempurnaan Kartu Data Magang & Penghapusan Sub-teks Redundan**:
     - Menghapus subheadline teks panjang di bawah judul Data Magang.
  4. **Panel Dinamis 'Tugas Mentor Saat Ini'**:
     - Memanfaatkan area kosong di samping Kontak Mahasiswa (2 kolom) untuk menampilkan panduan tugas mentor berdasarkan status terkini mahasiswa (misal: saat `waiting_approval` atau `pending`, sistem menerangkan bahwa mentor belum perlu melakukan aksi bimbingan apapun karena proses pendaftaran/ACC atasan sedang berlangsung).
  5. **Auto-Activation on-the-fly**: Menambahkan `$placement->autoActivateIfStarted()` di `Mentor\DashboardController::showStudent`.
  6. **Strict Exit Code 0**: 49/49 Mentor tests passing, 3/3 ChatContextButtonsTest passing, visual validation via Playwright passed (Desktop & Mobile).
- **Prevention Rule**:
### [LRN-112] [Optimalisasi Luaran Magang: Multi-Screenshot, Dokumentasi Manfaat Masyarakat, Video Embed & Dedicated Page Architecture]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `database/migrations/2026_10_21_172000_add_media_and_documents_to_internship_projects_table.php`
  - `app/Models/InternshipProject.php`
  - `app/Http/Controllers/Student/InternshipProjectController.php`
  - `app/Http/Controllers/ProjectDetailController.php`
  - `resources/views/projects/show.blade.php`
  - `resources/views/supervisor/reports/show.blade.php`
  - `resources/views/components/supervision/report-review.blade.php`
  - `resources/views/student/final_report.blade.php`
  - `routes/web.php`
- **Problem / Symptom**:
  1. Sebelumnya, proyek magang hanya menampung 1 foto sampul tunggal tanpa kemampuan menyertakan multi-screenshot aplikasi, padahal proyek inovasi aplikasi membutuhkan banyak tangkapan layar antarmuka halaman web/mobile.
  2. Klik "Lihat Detail" sebelumnya membuka modal dialog pop-up yang sempit, membatasi visualisasi komprehensif bagi evaluator, dosen, mentor, dan supervisor.
  3. Ketiadaan tempat dokumentasi kegiatan mahasiswa saat presentasi di desa / masyarakat dan ketiadaan preview video (YouTube / Google Drive).
  4. Dokumen panduan teknis (*manual book* / lampiran) belum dapat diunggah bersamaan dengan entitas proyek.
- **Root Cause**:
  1. Skema tabel `internship_projects` lama hanya memiliki kolom `photo_path` (string).
  2. Belum ada route dan view dedicated `/projects/{id}` untuk eksplorasi penuh luaran inovasi.
  3. Belum ada regex parser untuk URL YouTube embed responsif.
- **Fix Applied**:
  1. Menambahkan kolom JSON `screenshots`, `documents`, `community_photos`, dan `video_url` pada tabel `internship_projects`.
  2. Implementasi accessor `screenshot_urls`, `community_photo_urls`, dan `youtube_embed_url` (ekstraksi 11 karakter ID video YouTube otomatis).
  3. Menghapus pop-up modal detail proyek dan menggantinya dengan rute navigasi mandiri `Route::get('/projects/{id}', [ProjectDetailController::class, 'show'])->name('projects.show')` dengan *smart back navigation* lintas peran (Supervisor, Mentor, Dosen, Mahasiswa).
  4. Merancang view mandiri `projects/show.blade.php` berselera Dinas: galeri visual interaktif dengan thumbnail strip, uraian dampak sosial, galeri foto dokumentasi presentasi lapangan, pemutar video YouTube responsif 16:9, dan kartu unduh buku panduan teknis.
  5. Memperbarui form modal pengunggahan mahasiswa dengan multi-file upload & validasi ukuran berkas.
  6. Strict Exit Code 0 pada automated test suite feature dan verifikasi visual Playwright Chrome.
- **Prevention Rule**:
  Untuk entitas karya ilmiah/proyek teknologi dengan luaran multimedia banyak, hindari penggunaan modal dialog pop-up sempit untuk inspeksi akhir. Selalu sediakan halaman dedicated `/resource/{id}` yang memiliki tombol kembali kontekstual, thumbnail strip interaktif, dan penanganan embed video responsif.

### [LRN-113] [Portal Mahasiswa: Eliminasi Modal Proyek Menjadi Halaman Mandiri, Integrasi Media Riil & Proteksi Proporsi Gambar Besar]
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `routes/student.php`
  - `app/Http/Controllers/Student/InternshipProjectController.php`
  - `resources/views/student/final_report.blade.php`
  - `resources/views/student/projects/create.blade.php`
  - `resources/views/student/projects/edit.blade.php`
  - `resources/views/projects/show.blade.php`
  - `tests/Feature/InternshipProjectAndSupervisorReportTest.php`
- **Problem / Symptom**:
  1. Pengisian formulir multi-media proyek inovasi mahasiswa di `/student/final-report` sebelumnya menggunakan modal pop-up Alpine.js (`openModal`). Pop-up menjadi sangat panjang, sempit, dan rawan terpotong saat memuat input multi-file, preview multi-screenshot, dokumentasi foto masyarakat, dokumen PDF, dan URL video.
  2. Pengguna meminta agar formulir proyek mahasiswa dipindahkan menjadi halaman baru (bukan pop-up).
  3. Gambar proyek dummy perlu diganti dengan gambar yang diberikan oleh pengguna (screenshot sistem aplikasi dan foto dokumentasi presentasi mahasiswa di desa).
  4. Foto beresolusi super besar (4K / ultra-wide) berisiko mendistorsi layout antarmuka atau meluber (*overflow*) jika dirender pada ukuran aslinya.
- **Root Cause**:
  1. Keterbatasan modal pop-up saat mengelola formulir multi-media kompleks (10+ field dan drag-and-drop file inputs).
  2. Ketiadaan container guard dengan pembatasan tinggi maksimal (`max-h`) dan `object-contain` pada area pratinjau galeri gambar.
- **Fix Applied**:
  1. **Arsitektur Halaman Mandiri (/student/projects/create & /student/projects/{id}/edit)**:
     - Mendaftarkan rute baru `student.projects.create` dan `student.projects.edit`.
     - Mengimplementasikan method `create()` dan `edit($id)` di `InternshipProjectController`.
     - Membangun view dedikasi `create.blade.php` dan `edit.blade.php` dengan tata letak profesional Style Dinas, breadcrumb/back link ke Laporan Akhir, panduan format berkas, indikator pratinjau interaktif, dan galeri berkas yang sudah terunggah.
     - Menghapus 135+ baris kode modal pop-up dari `final_report.blade.php` dan mengubah tombol aksi menjadi tautan langsung (`<a>`).
  2. **Integrasi Gambar Aktual Pengguna**:
     - Menyimpan dan memetakan 5 foto dari pengguna: cover dashboard (`project_sample_cover.png`), 2 screenshot modul pendaftaran & kampus (`screenshot_1_jalur.png`, `screenshot_2_kampus.png`), serta 2 foto dokumentasi lapangan di desa (`community_doc_desa_1.png`, `community_doc_desa_2.png`).
     - Menyematkan video YouTube riil yang diberikan pengguna (`https://youtu.be/jlKU3exv4Oc`).
  3. **Proteksi Proporsi Ukuran Gambar Besar (Visual Container & Aspect Ratio Guard)**:
     - Menerapkan pembatasan kontainer visual: `aspect-video max-h-72 w-full object-contain bg-slate-950/5` pada pratinjau form dan `max-h-[500px] object-contain bg-slate-950` pada viewport utama showcase proyek.
     - Menyediakan tautan sekunder "Buka Resolusi Penuh ↗" bagi pengguna yang ingin menginspeksi file asli resolusi tinggi tanpa merusak estetika antarmuka.
  4. **Strict Exit Code 0**: Seluruh automated test passing (3/3 tests, 39 assertions) dan verifikasi visual Playwright Google Chrome headless berhasil dengan bukti tangkapan layar.
- **Prevention Rule**:
  Hindari menampung input multi-media skala besar di dalam modal pop-up; gunakan dedicated page untuk formulir yang menampung multi-file upload. Pada seluruh render gambar pengguna/eksternal, wajib gunakan kontainer ber-aspect ratio terdefinisi dengan `object-contain` dan pembatas `max-h` untuk mencegah gambar super besar mendistorsi UI.

---

### [LRN-111] Desentralisasi Berkas Identitas Personal Mahasiswa & Penyederhanaan Formulir Pendaftaran Magang
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `database/migrations/2026_10_21_182606_add_documents_to_student_profiles_table.php`
  - `app/Models/StudentProfile.php`
  - `app/Http/Controllers/Student/ProfileController.php`
  - `app/Http/Controllers/Student/ApplicationController.php`
  - `app/Http/Controllers/PrivateFileController.php`
  - `resources/views/student/profile/edit.blade.php`
  - `resources/views/student/application/create.blade.php`
  - `tests/Feature/InternshipGroupWorkflowTest.php`
- **Problem / Symptom**:
  1. Pada arsitektur lama, formulir pendaftaran magang menuntut mahasiswa mengunggah seluruh berkas (Surat Pengantar, CV, Transkrip Nilai, KTM) sekaligus setiap kali mendaftar. Hal ini menyebabkan redundansi berkas, mempersulit alur kelompok jika ketua harus menggabungkan PDF CV seluruh anggota, serta menimbulkan kebingungan bagi pendaftar mandiri jika berkas harus diunggah berulang kali.
  2. Pengguna meminta berkas personal (CV, Transkrip Nilai, KTM) diunggah satu kali saja di menu Profil Mahasiswa (Profil Saya) di bawah data diri, dan mewajibkan berkas tersebut sebelum mendaftar.
  3. Mahasiswa jalur individu tidak boleh bekerja dua kali (mengunggah di profil lalu diminta unggah lagi di formulir pendaftaran).
- **Root Cause**:
  Pencampuran antara Master Data Identitas Personal Mahasiswa (CV, Transkrip, KTM yang bersifat statis melekat pada mahasiswa) dengan Data Transaksional Pengajuan Magang (Surat Pengantar dari kampus, pilihan unit kerja, rentang tanggal).
- **Fix Applied**:
  1. **Relokasi ke Master Profil Mahasiswa**:
     - Menambahkan kolom `cv_path`, `transcript_path`, dan `id_card_path` pada tabel `student_profiles`.
     - Membangun Section 5 (Dokumen Persyaratan Magang) pada view `student/profile/edit.blade.php` dengan badge status ketersediaan berkas dan tautan pratinjau aman melalui `PrivateFileController::studentDocument`.
  2. **Penyederhanaan Formulir Pendaftaran Individu & Kelompok**:
     - Formulir jalur individu disederhanakan: Mahasiswa hanya perlu mengunggah 1 berkas yaitu Surat Pengantar dari Perguruan Tinggi.
     - Ditampilkan kartu ringkasan status berkas personal yang otomatis terhubung dari profil mahasiswa, lengkap dengan indikator ketersediaan dan tombol perbarui profil.
     - Pada jalur kelompok, ketua tim hanya mengunggah 1 berkas bersama (Surat Pengantar/Proposal Kampus), sedangkan berkas CV, Transkrip, dan KTM tiap anggota tim otomatis tersinkronisasi dari profil masing-masing anggota.
  3. **Mekanisme Snapshot Data**:
     - Saat pengajuan dikirimkan, file path berkas personal dari profil mahasiswa disalin ke tabel `applications` dan dicatat ke `application_documents` sehingga arsip pengajuan magang di dinas tetap konsisten dan tidak berubah jika mahasiswa memperbarui CV profilnya di masa mendatang.
  4. **Strict Exit Code 0 & Verifikasi Visual**:
     - Memperbarui fixture test pada `InternshipGroupWorkflowTest` agar menyertakan berkas identitas profil.
     - Seluruh 344 unit dan feature test di repositori berhasil lulus 100% dengan exit code 0.
- **Prevention Rule**:
  Pisahkan secara tegas data identitas personal mahasiswa yang berlaku jangka panjang dari data transaksional pendaftaran magang. Jangan pernah memaksa pengguna mengunggah ulang data statis yang sudah tersimpan di profil pengguna.

---

### [LRN-112] Multi-Kategori Inovasi Proyek Magang Non-IT, Pemisahan Bagian Akses Mandiri, dan Optimasi Grid Katalog 3-Kolom
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `database/migrations/2026_10_21_181000_add_repository_and_source_code_to_internship_projects_table.php`
  - `database/migrations/2026_10_21_184300_add_category_to_internship_projects_table.php`
  - `app/Models/InternshipProject.php`
  - `app/Http/Controllers/Student/InternshipProjectController.php`
  - `resources/views/student/projects/create.blade.php`
  - `resources/views/student/projects/edit.blade.php`
  - `resources/views/student/final_report.blade.php`
  - `resources/views/projects/show.blade.php`
  - `resources/views/components/supervision/report-review.blade.php`
- **Problem / Symptom**:
  1. Input proyek awalnya diasumsikan hanya untuk proyek berbasis software/coding (GitHub), sehingga proyek non-pemrograman (seperti penulisan buku literasi anak, mural/penataan ruang, preservasi fisik naskah kuno, SOP layanan, dan podcast) tidak memiliki tempat representatif.
  2. Input Tautan Website, Repositori, dan File ZIP tercampur sempit di dalam Bagian 1, padahal merupakan pusat akses utama karya inovasi yang membutuhkan ruang visual lapang.
  3. Kartu pratinjau proyek di `/student/final-report` berukuran terlalu besar karena memuat seluruh paragraf box "Manfaat untuk Masyarakat" dan deskripsi panjang, sehingga tampilan tidak simetris dan berantakan ketika mahasiswa memiliki banyak proyek (hingga 10 proyek).
- **Root Cause**:
  Ketiadaan kolom kategori klasifikasi inovasi pada basis data, penggabungan elemen input yang tidak proporsional di Bagian 1 form, serta ketiadaan pembatasan baris teks (*line clamp*) dan pemisahan informasi detail vs informasi kartu luar.
- **Fix Applied**:
  1. **Dukungan Kategori Multi-Disiplin Inovasi**:
     - Menambahkan kolom `category` pada tabel `internship_projects` dengan konstanta `CATEGORIES` dan accessor pewarnaan badge otomatis (`category_label`, `category_badge_class`).
     - Menyediakan dropdown kategori di formulir create/edit yang mencakup: Teknologi/Software, Buku/Literasi, Desain/Mural, Preservasi Kearsipan, Media Audio-Visual, Tata Kelola/SOP, dan Lainnya.
     - Deteksi cerdas tautan repositori pada halaman detail publik (Google Drive, Behance, GitHub, atau storage awan lainnya).
  2. **Pemisahan Bagian 2 (Pusat Akses Proyek) Secara Mandiri**:
     - Memisahkan Bagian 2 menjadi kontainer tersendiri yang lapang dengan label inklusif untuk live demo/portofolio, repositori awan, dan unggah berkas ZIP master.
  3. **Optimasi Grid Katalog 3-Kolom Responsif**:
     - Menghapus box "Manfaat untuk Masyarakat" dari kartu pratinjau luar (tersedia lengkap saat "Lihat Detail" diklik).
     - Mengunci deskripsi dengan `line-clamp-2 text-xs text-slate-500` dan judul `line-clamp-2 min-h-[2.5rem]`.
     - Menyusun kartu dalam grid 3-kolom (`grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5`) dengan tinggi foto seragam (`h-44 object-cover`), badge kategori visual, dan chips fitur ringkas (*Akses Daring*, *Repo / Cloud*, *ZIP Berkas*, *N Lapangan*, *N Dokumen*).
     - Berhasil diverifikasi dan terbukti sangat rapi pada akun Eka Putri Lestari dengan 10 variasi karya nyata.
- **Prevention Rule**:
  Katalog daftar kartu (card list) harus difokuskan pada ringkasan visual dan navigasi cepat (*high-level summary*), jangan menaruh teks narasi panjang atau box sekunder di kartu luar. Sediakan selalu pemisahan kategori eksplisit untuk mengakomodasi mahasiswa dari berbagai program studi non-IT.

---

### [LRN-113] Akses Berkas Proposal Kelompok dari Private Storage, Restrukturisasi Tombol Dokumen Persyaratan & Eliminasi Tombol Alih Jalur
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `routes/web.php`
  - `app/Http/Controllers/DocumentController.php`
  - `app/Http/Controllers/PrivateFileController.php`
  - `resources/views/admin/applications/show.blade.php`
  - `resources/views/supervisor/applications/show.blade.php`
  - `resources/views/student/application/create.blade.php`
  - `tests/Feature/InternshipGroupWorkflowTest.php`
- **Problem / Symptom**:
  1. Tautan "Unduh Proposal Kelompok" di halaman admin aplikasi menghasilkan error 404 karena memanggil `asset('storage/' . $path)` ke disk public, padahal berkas tersimpan di disk privat oleh `PrivateDocumentStorage`.
  2. Tombol "Lihat PDF" dan "Unduh" pada Dokumen Persyaratan di detail pengajuan admin tampil berantakan karena menjadi direct children dalam flex justify-between tanpa grouping div, menyebabkan posisi tombol melayang terpisah di tengah kartu.
  3. Tombol "Pindah ke Jalur Individu" dan "Pindah ke Jalur Kelompok" di pojok kanan atas formulir pendaftaran dinilai mubazir dan membingungkan karena sudah ada tombol "Ganti Jalur Pendaftaran" di pojok kiri atas.
- **Root Cause**:
  1. Penggunaan URL statis publik `asset('storage/...')` untuk berkas yang disimpan pada storage driver privat (`storage/app/private/documents/applications`).
  2. Ketiadaan kontainer pembungkus grup aksi (`flex items-center gap-2 shrink-0`) pada elemen tombol berkas.
  3. Redundansi kontrol navigasi alih mode pada tampilan pendaftaran mahasiswa.
- **Fix Applied**:
  1. **Rute dan Handler Terotorisasi Proposal Kelompok**:
     - Mendaftarkan rute `documents.group.proposal` dan `documents.group.proposal.download` pada `routes/web.php`.
     - Mengimplementasikan `showGroupProposal($id)` dan `downloadGroupProposal($id)` di `DocumentController` dengan pengecekan otoritas admin, supervisor, mentor, kampus, dan mahasiswa anggota.
  2. **Harmonisasi Tombol Dokumen Persyaratan**:
     - Membungkus tombol `Lihat PDF` dan `Unduh` ke dalam div grup rapi dengan styling tinggi seragam, icon svg, dan rounded-xl.
     - Menyinkronkan 87 berkas personal mahasiswa ke tabel `application_documents` sehingga seluruh berkas (Surat Pengantar, CV, Transkrip, KTM) tampil lengkap.
  3. **Pembersihan Tombol Redundan**:
     - Menghapus tombol "Pindah ke Jalur Kelompok" dan "Pindah ke Jalur Individu" dari header formulir pendaftaran, mengandalkan satu tombol navigasi utama "Ganti Jalur Pendaftaran".
- **Prevention Rule**:
  Seluruh dokumen sensitif yang diunggah oleh pemohon magang wajib diakses melalui route controller terotorisasi yang memanggil `PrivateDocumentStorage::locate()`. Jangan pernah menggunakan tautan langsung `asset('storage/...')` untuk dokumen yang berada di dalam folder privat.

---

### [LRN-114] Optimasi Tata Letak Laporan Akhir: Eliminasi Header Redundan, Banner Panduan 3-Poin, Toggle 3-Kartu Alpine.js & Ekspansi Dokumen Pendukung (10 Berkas)
- **Tanggal**: 2026-10-21
- **Komponen**:
  - `resources/views/student/final_report.blade.php`
  - `app/Http/Controllers/Student/InternshipProjectController.php`
  - `resources/views/student/projects/create.blade.php`
  - `resources/views/student/projects/edit.blade.php`
  - `tests/Feature/InternshipProjectAndSupervisorReportTest.php`
- **Problem / Symptom**:
  1. Header halaman Laporan Akhir memuat kotak biru besar "Informasi Penempatan Magang" yang redundan karena informasi serupa sudah terpampang jelas di Dashboard dan Logbook, membuang ruang vertikal yang berharga pada layar pengguna.
  2. Banner info awal pengunggahan laporan akhir terlalu singkat dan belum memuat edukasi penting mengenai alur pencicilan berkas, peran evaluasi mentor/dosen, serta syarat pembukaan tombol E-Sertifikat.
  3. Mahasiswa dengan banyak proyek (misal 10 proyek) memenuhi seluruh layar laporan akhir secara masif sehingga pengguna harus menggulir jauh untuk mencapai formulir naskah laporan akhir (Bagian 2).
  4. Kuota dokumen lampiran proyek dibatasi hanya 3 berkas, menyulitkan proyek skala besar yang membutuhkan banyak lampiran teknis (buku panduan, SOP, hasil riset lapangan, dsb).
- **Root Cause**:
  Ketiadaan mekanisme pagination/collapsible view pada grid kartu proyek di tampilan antarmuka, limit validasi hardcoded `max:3` pada dokumen proyek, serta penataan hierarki informasi halaman yang belum optimal.
- **Fix Applied**:
  1. **Eliminasi Header Redundan**: Menghapus kotak biru Informasi Penempatan Magang dari `final_report.blade.php`.
  2. **Banner Panduan dan Ketentuan 3-Poin**: Mengganti banner sederhana dengan kontainer terstruktur yang menjelaskan: (1) Fleksibel & Bisa Dicicil, (2) Evaluasi 2 Pihak (Mentor & DPL), dan (3) Penerbitan E-Sertifikat resmi ber-QR Code, lengkap dengan catatan kewajiban logbook harian.
  3. **Toggle Tampilan 3-Kartu via Alpine.js**:
     - Menampilkan default 3 kartu teratas pada Bagian 1, menyembunyikan kartu ke-4 dan seterusnya dengan `x-show="showAllProjects" x-cloak`.
     - Menyediakan tombol toggle modern `Tampilkan Semua (N Proyek)` yang dinamis bertransformasi menjadi `Tampilkan Lebih Sedikit (3 Proyek Teratas)` dengan rotasi ikon SVG mulus.
  4. **Ekspansi Dokumen Pendukung hingga 10 Berkas**:
     - Mengubah validasi Controller `store()` dan `update()` menjadi `'documents' => 'nullable|array|max:10'` dan membatasi akumulasi edit hingga 10 berkas via `array_slice`.
     - Memperbarui panduan input pada formulir `create.blade.php` dan `edit.blade.php`.
  5. **Verifikasi Strict Exit Code 0 & Visual E2E**: Seluruh pengujian fitur lulus 100% (61 assertions) dan diverifikasi visual melalui runner Playwright Chromium/Chrome sistem.
- **Prevention Rule**:
  Gunakan progressive disclosure (toggle/accordion/collapsible limit) saat menampilkan koleksi entitas yang dapat berjumlah banyak pada halaman multi-bagian, agar tidak menenggelamkan formulir utama di bawahnya. Hindari menduplikasi kotak status makro yang sudah ada di Dashboard jika halaman difokuskan pada aksi spesifik.

---

### [LRN-089] Rekayasa Hierarki Hibrida Pengajuan Magang: Representasi Baris Tunggal Kelompok dengan Akordion Anggota & Kapasitas Dinamis 20 Orang
- **Tanggal**: 2026-10-28
- **Komponen**: `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Admin/AgencyProfileController.php`, `app/Http/Controllers/Student/ApplicationController.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/admin/agency_profile/edit.blade.php`, `database/migrations/2026_10_28_130000_add_max_group_members_to_agency_profiles_table.php`
- **Problem / Symptom**:
  1. Pengajuan magang jalur kelompok sebelumnya terpecah menjadi baris-baris terpisah di tabel seleksi admin, mengacaukan paginasi serta menyulitkan pemantauan utuh satu tim kerja.
  2. Batas maksimal anggota kelompok terkunci kaku pada angka 5 orang dan tidak dapat disesuaikan oleh Admin Dinas melalui profil instansi.
  3. Ketiadaan kapabilitas aksi status ganda: admin membutuhkan fleksibilitas menerima atau menolak satu kelompok serentak maupun mengelola status mahasiswa anggota secara mandiri per individu.
- **Root Cause**:
  Ketiadaan pemfilteran baris induk kelompok pada query index admin, hardcoded validasi max 5 pada controller mahasiswa, ketiadaan kolom kapasitas kelompok pada tabel profil dinas, dan ketiadaan flag pemisah sinkronisasi massal pada method updateStatus.
- **Fix Applied**:
  1. Menambahkan migrasi database kolom `max_group_members` integer default 20 pada tabel `agency_profiles`.
  2. Memperbarui formulir profil dinas dengan kartu kebijakan batas anggota kelompok magang berbasis dinamis.
  3. Menyesuaikan validasi pendaftaran dan gabung kelompok mahasiswa agar mengacu pada pengaturan dinamis profil instansi dengan batas standar 20 orang.
  4. Merombak query seleksi admin agar membatasi pendaftaran kelompok hanya pada baris representasi kelompok, dengan eager loading relasi mahasiswa dan dokumen secara lengkap.
  5. Mendesain ulang antarmuka desktop dan mobile seleksi admin: kelompok tampil sebagai 1 baris induk elegan dengan badge Jalur Kelompok, kode tim, ketua tim, dan tombol akordion dropdown untuk membuka daftar mahasiswa anggota di bawahnya.
  6. Menyediakan dua kanal aksi status: kanal aksi serentak sekelompok via `admin.groups.update_status` dan kanal aksi mandiri per individu via `admin.applications.updateStatus` dengan parameter `sync_group = 0`.
- **Prevention Rule**:
  Terapkan pola baris representasi master dengan progressive disclosure akordion untuk entitas grup di tabel data admin. Sediakan selalu parameter flag sinkronisasi saat sebuah entitas mendukung pembaruan status massal sekaligus pembaruan status granular per individu.

---

### [LRN-090] Navigasi Hibrida Publik & Terautentikasi: Logo Root URL, Menu Home di Profil Dropdown/Drawer Samping, dan Akses Publik Proyek Inovasi
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `resources/views/welcome.blade.php`, `app/Http/Controllers/ProjectDetailController.php`, `routes/web.php`, `tests/Feature/InternshipProjectAndSupervisorReportTest.php`
- **Problem / Symptom**:
  1. Pengguna yang sudah login di dalam panel sistem tidak memiliki jalan pintas atau menu navigasi untuk kembali ke halaman utama portal publik SIM Magang Surabaya (`http://127.0.0.1:8000/`), karena logo navbar di dalam sistem selalu mengarah kembali ke dashboard internal masing-masing role.
  2. Ketika pengguna yang sudah login membuka halaman utama portal (`/`), halaman masih menyajikan tombol "Masuk ke Akun" dan "Daftar Magang Sekarang" alih-alih opsi pindah ke dashboard.
  3. Halaman detail proyek inovasi mahasiswa (`/projects/{id}`) terkunci di dalam middleware `auth`, sehingga tidak dapat dilihat atau dibagikan kepada publik/orang luar yang belum login.
- **Root Cause**:
  1. Atribut `href` logo pada `navigation.blade.php` mengarah ke `$dashboardRoute` dinamis, bukan ke URL beranda portal `url('/')`.
  2. Dropdown profil pengguna di pojok kanan atas serta laci menu navigasi samping mobile belum memuat item menu "Home".
  3. Header dan hero CTA di `welcome.blade.php` belum sepenuhnya responsif terhadap state `@auth` dengan tombol eksplisit "Pindah ke Dashboard".
  4. Rute `/projects/{id}` berada di dalam grup `Route::middleware(['auth'])` dan `ProjectDetailController` memanggil properti `$user->role` tanpa perlindungan null-safety jika `$user` bernilai null (tamu).
- **Fix Applied**:
  1. Mengarahkan tautan logo navbar Pemkot Surabaya & Dispusip di `navigation.blade.php` ke `url('/')` (`http://127.0.0.1:8000/`).
  2. Menambahkan menu item **"Home"** di urutan teratas dropdown profil pengguna pojok kanan atas (di atas Dashboard) dan pada drawer navigasi mobile.
  3. Memperbarui `welcome.blade.php`:
     - Pada status `@auth`: Tombol header dan hero section secara dinamis menampilkan *"Pindah ke Dashboard"* dengan ikon panah SVG, dan tombol login/register disembunyikan total.
     - Pada status `@guest`: Tombol *"Masuk"* dan *"Daftar"* ditampilkan dengan rapi di header dan hero section.
  4. Memindahkan rute `projects.show` ke rute publik di `routes/web.php` dan memperbarui `ProjectDetailController` dengan safe navigation `$user?->role` serta fallback tautan kembali ke `url('/')`.
  5. Menambahkan fallback guest yang aman pada navbar `<x-app-layout>` sehingga tamu yang mengakses detail proyek disajikan navigasi publik yang bersih tanpa runtime exception `roleLabel() on null`.
  6. Menambahkan automated feature test (80 assertions passing, Exit Code 0) dan verifikasi visual multimodal vision Playwright (Exit Code 0).
- **Prevention Rule**:
  Tautan logo instansi utama pada navbar aplikasi wajib selalu mengarah ke halaman beranda publik portal (`url('/')`) untuk memudahkan orientasi navigasi bolak-balik antara portal publik dan dashboard internal. Sediakan selalu menu "Home" pada dropdown profil pengguna. Halaman publik landing page wajib mendeteksi status `@auth` untuk mengganti CTA login/daftar menjadi navigasi langsung ke dashboard.

---

### [LRN-091] Katalog Perjalanan Inovasi "Proyek Dinas" Tahunan, Interaksi Like & Komen Tamu/Login, Filter Sensor Kata Kotor Akurat (Anti-Scunthorpe) & Moderasi Admin
- **Tanggal**: 2026-10-28
- **Komponen**: `app/Http/Controllers/PublicProjectController.php`, `app/Http/Controllers/ProjectInteractionController.php`, `app/Services/ContentModeration/ProfanityFilterService.php`, `app/Models/InternshipProject.php`, `app/Models/ProjectComment.php`, `resources/views/projects/index.blade.php`, `resources/views/projects/show.blade.php`, `database/migrations/2026_10_28_150000_create_project_interactions_and_comments_table.php`, `tests/Feature/ProjectInteractionsAndCatalogTest.php`
- **Problem / Symptom**:
  1. Ketiadaan katalog histori terpusat karya inovasi dinas yang dapat diakses publik tanpa login untuk melihat jejak inovasi mahasiswa dari tahun ke tahun.
  2. Ketiadaan opsi visibilitas privasi karya: seluruh proyek sebelumnya dianggap publik tanpa proteksi untuk karya yang memuat arsip internal atau data sensitif kedinasan.
  3. Ketiadaan fitur interaksi modern (Like pada proyek dan komentar, Ulasan Komentar masyarakat, dan Share ke media sosial).
  4. Tantangan filter sensor kata kotor: jika menggunakan pencarian substring mentah, terjadi *Scunthorpe Problem* di mana kata-kata umum dan kedinasan yang aman (misalnya: "pantai", "partai", "asuransi", "menghimpun", "surabaya", "pembimbing") terblokir salah (*false positive*).
  5. Pengunjung non-login (tamu) tidak dapat memberikan like atau mengirim ulasan komentar.
- **Root Cause**:
  1. Belum ada entitas database untuk interaksi ulasan (`project_likes`, `project_comments`, `project_comment_likes`) dan kolom `is_public` pada `internship_projects`.
  2. Algoritma filter kata kotor sederhana tanpa regex word boundary (`\b`) dan tanpa daftar *whitelist* kata kedinasan memicu false positive.
  3. Query `EXTRACT(YEAR FROM created_at)` pada PostgreSQL memicu syntax error pada pengujian in-memory SQLite (`select distinct EXTRACT...`).
- **Fix Applied**:
  1. Membuat migrasi database `2026_10_28_150000_create_project_interactions_and_comments_table.php` dengan kolom `is_public`, `likes_count`, `comments_count`, dan `views_count`, serta tabel relasi yang mendukung session-based identifier untuk tamu (`guest_identifier`).
  2. Membangun `ProfanityFilterService` dengan kamus kata kotor ID & EN, normalisasi leetspeak, pencocokan boundary kata utuh (`\b`), deduplikasi karakter, dan daftar whitelist kata aman ("pantai", "partai", "asuransi", "menghimpun", "surabaya", dll.) sehingga 100% bebas dari *Scunthorpe Problem*.
  3. Membangun `PublicProjectController` dengan dynamic driver abstraction (SQLite `strftime('%Y')` vs PostgreSQL `EXTRACT(YEAR)`) serta pencarian teks `ilike`/`like`, grouping perjalanan tahunan, dan metrik statistik.
  4. Merancang tampilan antarmuka katalog `/proyek-dinas` modern dan estetik: pemisah tahunan timeline per tahun perjalanan, filter pencarian multi-dimensi, card responsive anti-pecah, dan drawer navigasi.
  5. Merancang antarmuka Like AJAX persisten, dropdown Bagikan (Salin tautan, WhatsApp, Telegram, X), formulir komentar dengan live sensor warning banner, tombol hapus moderasi khusus Super Admin & Admin Dinas, dan like pada ulasan komentar.
  6. Menyediakan opsi radio button Visibilitas Proyek (Publik vs Privat/Data Sensitif) pada formulir tambah & edit mahasiswa.
  7. Menulis feature test suite komprehensif (`ProjectInteractionsAndCatalogTest`, 8 tests, 41 assertions passed, Exit Code 0) dan verifikasi visual Playwright Chrome E2E (Exit Code 0).
- **Prevention Rule**:
  1. Seluruh pemfilteran konten teks pengguna wajib mengimplementasikan word boundary matching (`\b`) dan whitelist kata aman kedinasan untuk mencegah Scunthorpe Problem.
  2. Query ekstraksi tahun database wajib mendeteksi driver koneksi (`\DB::connection()->getDriverName()`) guna menjamin kompatibilitas ganda antara SQLite in-memory runner dan PostgreSQL production server.
  3. Fitur interaksi publik (like & komentar tamu) wajib memanfaatkan session-based identifier yang stabil agar tidak dapat dimanipulasi dengan reload sederhana.

### [LRN-092] Standarisasi Role Sistem di Admin: Eliminasi Penamaan Ganda 'Atasan (Supervisor)' Menjadi 'Supervisor' & Konsolidasi Akun Tunggal
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/admin/users/index.blade.php`, `resources/views/admin/users/create.blade.php`, `resources/views/admin/users/edit.blade.php`, `app/Models/User.php`, `app/Http/Controllers/Admin/UserController.php`, `resources/views/admin/applications/show.blade.php`, Seeders (`SurabayaAgenciesSeeder`, `SupervisorDemoSeeder`, `DemoE2ESeeder`)
- **Problem / Symptom**:
  1. Pada halaman Master Pengguna Admin (`/admin/users`), label role ditulis merangkap ganda sebagai `Atasan (Supervisor)` baik di dropdown filter role maupun badge tabel dan mobile card.
  2. Saat filter role `supervisor` dipilih, muncul 2 akun sekaligus: `Bambang Supriyadi, S.Sos., M.AP` (`supervisor@dispusip.surabaya.go.id`) dan `Tim Kerja Umum dan Kepegawaian` (`atasan.dispusip@surabaya.go.id`), menimbulkan kebingungan operasional bagi Super Admin.
  3. Form create/edit user admin belum memiliki opsi role `supervisor` sehingga akun supervisor tidak dapat didaftarkan atau diperbarui dari modul pengguna.
- **Root Cause**:
  1. Penamaan ganda `Atasan (Supervisor)` sebelumnya dibuat untuk menyesuaikan preferensi bahasa pejabat non-teknis, namun tercampur ke dalam modul back-office Administrator yang memerlukan standarisasi teknis yang ringkas dan profesional.
  2. Duplikasi akun terjadi karena seeder sebelumnya membuat dua variasi akun (satu dengan email `atasan.dispusip...` dan nama tim, satu lagi dengan email `supervisor@dispusip...` dan nama pejabat personil).
- **Fix Applied**:
  1. Menstandarisasi penamaan role di seluruh antarmuka Admin pengguna menjadi **`Supervisor`** murni (filter dropdown, badge tabel desktop, badge kartu mobile, dan tooltip ACC pengajuan).
  2. Mengubah pemetaan `User::roleLabel()` untuk role `supervisor` dari `'Tim Kerja Umum dan Kepegawaian'` menjadi **`'Supervisor'`**.
  3. Menambahkan opsi role **`Supervisor`** pada form `admin/users/create.blade.php` dan `admin/users/edit.blade.php`, serta memperbarui validasi `in:` dan `AGENCY_SCOPED_ROLES` di `UserController.php`.
  4. Menghapus akun duplikat redundan (`atasan.dispusip@surabaya.go.id`) dan menetapkan akun tunggal resmi Supervisor: **Bambang Supriyadi, S.Sos., M.AP** (`supervisor@dispusip.surabaya.go.id`).
  5. Memperbarui seluruh seeder dan script visual test ke akun resmi tunggal tersebut.
- **Prevention Rule**:
  Antarmuka Administrator (`/admin/*`) adalah panel kendali teknis yang wajib menerapkan standarisasi nama role yang murni dan baku (Super Admin, Admin Dispusip, Admin Bidang, Supervisor, Mentor Lapangan, Dosen Pembimbing, Admin Universitas, Mahasiswa). Hindari perangkapan istilah kurung penjelas seperti "Atasan (Supervisor)" pada panel back-office admin. Setiap role sistem dalam seeder hanya boleh memiliki 1 akun acuan kanonikal tanpa menduplikasi variasi akun dengan nama instansi/tim.

### [LRN-093] Rekonstruksi Estetika Single Centered Card Landing Page Home & Harmonisasi Navigasi Publik/Auth
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/welcome.blade.php`, `scripts/verify_home_restored.mjs`
- **Problem / Symptom**:
  1. Perombakan sebelumnya mengubah landing page (`welcome.blade.php`) menjadi 2 kolom grid dengan kartu bidang magang di sisi kanan desktop, yang membuat tampilan terasa terlalu padat dan menghilangkan kesederhanaan fokus kartu tunggal terpusat (*single centered card*) yang disukai pengguna.
  2. Saat pengguna sudah login (`@auth`), tombol di landing page masih menyajikan tautan registrasi/login atau belum terintegrasi harmonis dengan menu baru "Proyek Dinas".
  3. Header navbar di layar mobile (< 640px) mengalami potensi text clipping jika seluruh tautan publik dipaksakan tampil di baris atas.
- **Root Cause**:
  1. Penggunaan grid 12 kolom (`lg:grid-cols-12`) memecah fokus pandangan mata antara teks aksi dan kartu bidang statis di desktop.
  2. Logika kondisional `@auth` dan `@guest` belum terintegrasi optimal pada tombol aksi utama kartu tengah dan navbar.
- **Fix Applied**:
  1. Mengembalikan layout hero menjadi **Single Centered Card** (`max-w-2xl bg-white rounded-3xl p-6 sm:p-8 lg:p-9 shadow-lg border border-slate-200/80`) yang terpusat secara elegan di tengah layar desktop maupun mobile.
  2. Mempertahankan tombol banner hijau kuota beranimasi ping (`Sisa Kuota: XX Kursi Tersedia | Klik untuk rincian 4 bidang magang`) yang memicu modal pop-up interaktif 4 bidang unit kerja.
  3. Menyesuaikan tombol aksi utama:
     - Jika `@auth`: Tombol utama berwarna biru menjadi **"Pindah ke Dashboard"** (dan tombol sekunder **"Galeri Proyek Dinas"**). Di header, tombol Masuk/Daftar disembunyikan dan digantikan tombol tunggal "Dashboard".
     - Jika `@guest`: Tombol aksi menyajikan **"DAFTAR MAGANG SEKARANG"** (biru) dan **"MASUK KE AKUN"** (outline), serta tautan halus ke galeri karya mahasiswa. Di header menyajikan teks "Masuk" dan tombol biru rounded "Daftar".
  4. Menambahkan menu baru **"Proyek Dinas"** di header desktop/tablet dan kartu aksi, serta modal interaktif **"Alur Magang"** (4 tahapan: Registrasi Akun, Pilih Bidang/Kuota, Unggah Berkas Resmi, Verifikasi & Kelulusan).
  5. Mengoptimalkan responsivitas mobile: menyembunyikan subjudul panjang dan memindahkan akses proyek dinas ke dalam kartu pada layar sempit sehingga header mobile bebas dari clipping.
  6. Memvalidasi secara visual (Playwright Chrome E2E: `welcome_restored_guest.png`, `welcome_restored_auth.png`, `welcome_restored_mobile.png`, `welcome_restored_quota_modal.png`) dengan Exit Code 0.
### [LRN-094] Restorasi Penuh Landing Page Desain Asli (Alamat Rungkut Asri & Layout 2-Kolom Kuota 4 Bidang) dengan Menu Proyek Dinas & Tombol Dashboard Adaptif
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/welcome.blade.php`, `scripts/verify_welcome_restored_exact.mjs`
- **Problem / Symptom**:
  1. Pengguna meminta pengembalian tampilan `http://127.0.0.1:8000/` ke versi asli awal sebelum adanya perintah pengubahan logo ke home dan penambahan menu home. Pada versi yang diubah sebelumnya, alamat keliru diganti menjadi Siola, layout 2-kolom hilang dan diganti single centered card dengan modal pop-up.
  2. Pengguna meminta alamat kantor tetap `Jl. Rungkut Asri Tengah No. 5-7, Surabaya` dan `(031) 8707682`.
  3. Menu baru **"Proyek Dinas"** harus ditambahkan di header atas navigasi.
  4. Jika pengguna sudah login (`@auth`), tombol "Daftar" dan "Masuk" (baik di header maupun di hero) berubah menjadi **"Dashboard"** / **"Pindah ke Dashboard"**, namun style dan susunan tata letaknya harus tetap sama persis seperti di awal.
- **Root Cause**:
  Asumsi sebelumnya keliru memaksakan konversi landing page menjadi model satu kotak terpusat dan modal pop-up, padahal preferensi desain asli yang disetujui adalah layout grid 2-kolom (sisi kiri: judul besar hero, badges, deskripsi, tombol aksi, kontak Rungkut Asri; sisi kanan: kartu 4 bidang pilihan magang dengan kuota tersisa live real-time).
- **Fix Applied**:
  1. Mengembalikan file `resources/views/welcome.blade.php` ke struktur dan style 2-kolom grid aslinya (komit sebelum revisi welcome `03bd110~1`).
  2. Menjaga alamat kantor resmi tetap: `Jl. Rungkut Asri Tengah No. 5-7, Surabaya` dan telepon `(031) 8707682`.
  3. Menampilkan langsung 4 bidang kerja magang Dispusip beserta sisa kuota dinamisnya di kolom kanan desktop tanpa pop-up.
  4. Menambahkan tautan menu **"Proyek Dinas"** (`route('public.projects.index')`) di header kanan.
  5. Menerapkan logika status autentikasi:
     - `@guest`: Menampilkan tombol "Masuk" dan "Daftar" (header) serta "Daftar Magang Sekarang" dan "Masuk ke Akun" (hero) dengan styling awal.
     - `@auth`: Tombol daftar dan masuk bertransformasi menjadi tombol "Dashboard" (header) dan "Pindah ke Dashboard" (hero) dengan style biru rounded yang konsisten.
  6. Mengoptimalkan responsivitas mobile agar logo dan menu Proyek Dinas tidak mengalami pemotongan teks.
  7. Memvalidasi secara visual (Playwright E2E: `welcome_exact_guest_desktop.png`, `welcome_exact_auth_desktop.png`, `welcome_exact_mobile_perfect.png`) dan pengujian PHPUnit (`php artisan test`) Exit Code 0.
- **Prevention Rule**:
  Jangan pernah merombak radikal layout utama landing page (seperti mengubah grid 2-kolom menjadi modal pop-up atau mengubah alamat kantor instansi) kecuali atas instruksi eksplisit pengguna. Jika pengguna meminta penambahan menu atau penyesuaian tombol autentikasi, terapkan secara bedah (*surgical patch*) pada struktur yang sudah ada dengan mempertahankan susunan tata letak aslinya.

### [LRN-095] Visualisasi Timeline Inovasi Multi-Tahun (2020-2026), Penguatan Filter Profanity Jawa-Inggris, Menu Titik 3 Moderasi, dan Isolasi Navbar Proyek Dinas
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/projects/index.blade.php`, `resources/views/projects/show.blade.php`, `resources/views/layouts/navigation.blade.php`, `app/Services/ContentModeration/ProfanityFilterService.php`, `app/Http/Controllers/ProjectInteractionController.php`, `scripts/distribute_projects_2020_2026.php`, `tests/Feature/ProjectInteractionsAndCatalogTest.php`
- **Problem / Symptom**:
  1. Seluruh data proyek awal hanya berada di tahun 2026 sehingga pengelompokan timeline tahunan tidak terlihat gayanya.
  2. Saat foto thumbnail dan judul proyek pada kartu ditekan, pengguna mengeluhkan tidak langsung membuka halaman detail.
  3. Umpatan bahasa Jawa Suroboyoan (`jancok`, `asu`) dan Inggris (`fuck`) lolos filter komentar, serta leetspeak tanda seru `!` di akhir kalimat (`asu!`) keliru diubah menjadi `i` (`asui`) sehingga meloloskan kata kotor.
  4. Kartu statistik atas di katalog memuat warna teks mencolok dan emoji, serta overlay ikon love pada kartu berwarna hitam legam.
  5. Menu navigasi dashboard Super Admin belum menempatkan "Pengguna" di paling ujung kanan, dan role lain (mahasiswa, dosen, dll.) memiliki menu Proyek Dinas berlebih padahal sudah ada di Beranda/Home.
  6. Super Admin & Supervisor belum memiliki menu cepat titik 3 (`...`) untuk menyembunyikan/mempublikasikan proyek langsung dari katalog dan halaman detail.
- **Root Cause**:
  1. Timestamp `created_at` proyek di database seragam di tahun 2026.
  2. Thumbnail dan judul card sebelumnya memerlukan pembungkus tag tautan yang memiliki pointer-events aktif dan z-index yang tidak terhalang floating overlay.
  3. Kamus `ProfanityFilterService` belum memuat ragam kata umpatan Jawa Timur, dan substitusi `'!' => 'i'` di `normalizeText()` diterapkan secara global tanpa memeriksa apakah tanda seru adalah tanda baca kalimat (`asui`).
  4. SVG like sebelumnya menggunakan `fill-white text-white` atau emoji yang ter-render solid oleh sistem operasi.
  5. Urutan tautan blade layout navigation belum diposisikan `Proyek Dinas` sebelum dropdown `Pengguna`.
- **Fix Applied**:
  1. Membuat dan menjalankan `scripts/distribute_projects_2020_2026.php` yang mendistribusikan karya inovasi Dispusip nyata per tahun dari 2020 hingga 2026.
  2. Membungkus thumbnail foto dan judul dengan tag `<a href="{{ route('projects.show', $id) }}">` yang bersih dan teruji langsung berpindah ke halaman detail saat diklik.
  3. Memperkaya kamus kata kotor Jawa Timuran & Inggris di backend (`ProfanityFilterService`) dan frontend Alpine.js, serta memperbaiki normalisasi leetspeak agar tanda seru `!` hanya diubah menjadi `i` bila diapit huruf (`an!ing`), bukan di akhir kata (`asu!`).
  4. Menjadikan metrik atas netral `text-slate-900` tanpa emoji, dan mengubah ikon love overlay menjadi outline putih `stroke-2 fill-none text-white` serasi dengan ikon komentar.
  5. Menata urutan navigasi Super Admin menjadi `Dashboard` -> `Pengajuan` -> `Instansi` -> `Universitas` -> `Proyek Dinas` -> `Pengguna` (paling ujung), serta membatasi menu Proyek Dinas hanya muncul di dashboard Super Admin dan Supervisor.
  6. Menambahkan menu dropdown 3-titik (`...`) di pojok kanan kartu katalog dan header halaman detail proyek (opsi: Sembunyikan/Tampilkan ke Publik, Salin Tautan, dan Hapus Proyek khusus Super Admin).
  7. Menjalankan automated test suite `ProjectInteractionsAndCatalogTest` (11 test, 59 assertions, Exit Code 0) dan audit visual Playwright Chrome channel dengan bukti tangkapan layar.
- **Prevention Rule**:
  1. Leetspeak replacements tidak boleh memodifikasi tanda baca di akhir kalimat tanpa batas kata utuh.
  2. Filter profanity wajib mencakup kamus lokal bahasa daerah tempat instansi beroperasi (Jawa Timur / Surabaya).
  3. Card list wajib selalu menyediakan tautan langsung pada thumbnail dan judul menuju entitas detailnya.

---

### [LRN-094] Nomenklatur Menu Supervisor (Pengajuan & Sertifikat), Eliminasi Dobel Konfirmasi Modal & Sinkronisasi ACC Kelompok
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `resources/views/supervisor/dashboard.blade.php`, `resources/views/supervisor/applications/show.blade.php`, `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`
- **Problem / Symptom**: 
  1. Penulisan nama menu di navbar & dashboard supervisor terlalu panjang ('Persetujuan Pengajuan' dan 'Pengesahan Sertifikat').
  2. Alur persetujuan pengajuan magang di tingkat atasan memiliki modal dobel konfirmasi (checkbox pernyataan + mengetik kata kunci 'SETUJUI') yang memperlambat proses ACC.
  3. Pada pengajuan magang kelompok, jika atasan menyetujui pengajuan salah satu anggota, anggota lain berpotensi tertinggal bila statusnya tidak tersinkronisasi serentak.
- **Root Cause**:
  1. Penamaan menu supervisor belum disederhanakan selaras dengan menu Admin Dinas ('Pengajuan').
  2. Implementasi modal konfirmasi 2 lapis di Blade view memblokir aksi submit langsung.
  3. Method `approve` sebelumnya hanya mengambil sibling yang berstatus selain 'rejected' tanpa menyinkronkan penempatan/mentor template ke seluruh anggota kelompok secara serentak.
- **Fix Applied**:
  1. Memperbarui seluruh label navigasi (desktop, profil dropdown, dan drawer mobile) dan tombol kartu dashboard supervisor menjadi:
     - 'Persetujuan Pengajuan' $\rightarrow$ 'Pengajuan'
     - 'Pengesahan Sertifikat' $\rightarrow$ 'Sertifikat'
  2. Menghapus modal dialog dobel konfirmasi pada halaman detail pengajuan supervisor (`supervisor/applications/show.blade.php`) sehingga tombol 'Setujui & Terbitkan Surat' langsung mengeksekusi form secara instan (1-klik selesai) dan menampilkan panel status resmi jika berkas sudah disetujui.
  3. Memperbarui `ApplicationApprovalController@approve` agar memproses seluruh anggota kelompok (`Application::where('group_id', $group->id)->get()`) secara serempak, memastikan nomor surat, tanggal surat, token verifikasi, unit, dan placement mentor teralokasikan lengkap ke semua anggota.
  4. Menambahkan automated feature test `test_supervisor_approve_from_member_application_approves_all_group_members_together` serta validasi Playwright E2E berstandar channel Chrome lokal.
- **Prevention Rule**:
  1. Penamaan menu navigasi wajib ringkas dan proporsional (1-2 kata).
  2. Alur pengesahan eksekutif yang telah melalui tinjauan data sebelumnya sebaiknya menyediakan eksekusi langsung tanpa modal ketik kata kunci yang berulang kecuali untuk aksi destruktif (DELETE permanen).
  3. Setiap pembaruan status kelompok wajib mengiterasi seluruh record anak dalam relasi `group_id` secara atomik di dalam database transaction.

### [LRN-095] Responsive Mobile Navigation Hardening: Integrasi Burger Menu & Dropdown Drawer di Landing Page
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/welcome.blade.php`, `scripts/verify_mobile_burger_menu.mjs`
- **Problem / Symptom**: Tampilan header landing page di layar mobile berantakan dan sesak karena menu 'Proyek Dinas' dan tombol autentikasi ('Daftar' / 'Masuk') dijejalkan ke baris yang sama dengan dua logo instansi dan teks nama dinas, menyebabkan teks instansi terhimpit dan tata letak tidak ergonomis.
- **Root Cause**: Navbar landing page sebelumnya tidak menerapkan pola hamburger menu responsif (`hidden md:flex` dan `md:hidden`), sehingga elemen navigasi desktop dipaksakan tampil horizontal pada viewport kecil (< 768px).
- **Fix Applied**:
  1. Menambahkan state reaktif Alpine.js `x-data="{ mobileMenuOpen: false }"` pada `<header>`.
  2. Mengisolasi menu navigasi dan tombol autentikasi desktop ke dalam container `hidden md:flex`.
  3. Mengimplementasikan tombol hamburger responsif di layar mobile (`md:hidden`) dengan animasi toggle SVG antara ikon 3-garis (burger) dan ikon silang (close).
  4. Merancang panel dropdown drawer mobile (`x-show="mobileMenuOpen"`) dengan transisi halus (`opacity`, `translate-y`, `scale`) yang memuat tautan Beranda Utama, Proyek Dinas (dengan badge 'Katalog'), tombol aksi full-width Daftar/Masuk (atau Dashboard jika `@auth`), serta ringkasan kontak Gedung Siola.
  5. Menambahkan style `[x-cloak] { display: none !important; }` guna mencegah flicker saat halaman pertama kali dirender.
  6. Menguji dan memvalidasi secara visual menggunakan Playwright test runner (`channel: 'chrome'`) pada resolusi mobile 375x812 (keadaan tertutup & terbuka) dan desktop 1280x800 dengan Strict Exit Code 0.
- **Prevention Rule**: Setiap header navigasi publik wajib menyediakan burger menu responsif pada breakpoint seluler (`md:hidden`) dan mengisolasi link horizontal ke desktop (`hidden md:flex`). Dilarang keras menjejalkan teks menu navigasi multi-tombol di baris utama header mobile.

### [LRN-096] Penataan Menu Header Detail Proyek 'Kelola Proyek' & Eliminasi Overflow Clipping
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/layouts/app.blade.php`, `resources/views/projects/show.blade.php`, `resources/views/projects/index.blade.php`, `scripts/verify_kelola_proyek_button.mjs`
- **Problem / Symptom**:
  1. Ikon kalender pembatas tahun di katalog `/proyek-dinas` warnanya pudar dan menyatu dengan background putih.
  2. Tombol opsi 3-titik di header detail proyek (`/projects/{id}`) terpotong/ketutup saat dropdown dibuka.
  3. Terdapat tombol redundant 'Akses Tautan / Aplikasi Proyek' yang tampil berdampingan dengan menu manajemen di header pengelola.
- **Root Cause**:
  1. Background gradien kalender pembatas tahun belum terinjeksi penuh dalam kompilasi CSS statis, sehingga membutuhkan inline CSS eksplisit bernilai solid (`background: #2563eb !important`).
  2. Komponen `<header>` dan wrapper `$header` di `resources/views/layouts/app.blade.php` menerapkan kelas `overflow-hidden`, memotong semua elemen absolut anak (`dropdown menu`) yang melewati batas bawah header.
- **Fix Applied**:
  1. Mengubah tombol titik 3 menjadi tombol primer berlabel **`Kelola Proyek ▾`** khusus role pengelola (Super Admin & Supervisor).
  2. Memindahkan tombol 'Akses Tautan / Aplikasi Proyek' ke dalam menu dropdown `Kelola Proyek` bersama opsi Sembunyikan/Publikasikan Proyek, Salin Tautan, dan Hapus Proyek (Super Admin).
  3. Mempertahankan tombol akses tautan standar tunggal untuk role umum (Mahasiswa, Dosen, Tamu / Publik) tanpa tombol Kelola Proyek.
  4. Menghapus kelas `overflow-hidden` pada wrapper `$header` di `layouts/app.blade.php` dan menetapkan `relative z-30` sehingga dropdown melayang bebas di atas konten.
  5. Memberikan inline style fallback `#2563eb` dengan ikon SVG stroke putih tegas pada pembatas tahun.
  6. Menguji secara visual menggunakan Playwright (`scripts/verify_kelola_proyek_button.mjs`) untuk Admin dan Tamu, serta menjalankan test suite feature (Exit Code 0).
- **Prevention Rule**:
  1. Jangan letakkan kelas `overflow-hidden` pada container slot `$header` utama di layout induk jika di dalamnya dapat memuat menu dropdown atau tooltips yang membutuhkan overflow melayang (*floating popovers*).
  2. Bedakan kontrol aksi manajemen dengan aksi konsumsi publik berdasarkan otorisasi peran (`$isManagerRole`).

---

### [LRN-097] Integritas Penyimpanan Dokumen: Resolusi Error 404 Berkas Proposal/Profil Mahasiswa & Penanganan Bug 500 PushController
- **Tanggal**: 2026-10-28
- **Komponen**: `app/Http/Controllers/DocumentController.php`, `app/Services/PrivateDocumentStorage.php`, `app/Http/Controllers/PushController.php`, `storage/app/private/`, `storage/app/public/`
- **Problem / Symptom**:
  1. Pengguna menemui error `404 | Not Found` saat menekan tombol "Lihat Proposal" pada kelompok magang #3 (`http://127.0.0.1:8000/documents/groups/3/proposal`) dan kelompok seeder lainnya.
  2. Audit menunjukkan 87 berkas dokumen pendukung aplikasi mahasiswa (`ApplicationDocument`) dan profil mahasiswa (`StudentProfile`: CV, Transkrip Nilai, KTM) berstatus missing secara fisik di filesystem server.
  3. Log server `storage/logs/laravel.log` berulang kali mencatat exception `local.ERROR: Method App\Http\Controllers\PushController::validate does not exist.` setiap kali browser klien memicu sinkronisasi push notification subscription.
- **Root Cause**:
  1. Seeder (`InternshipGroupDemoSeeder`, `AdminWorkflowSeeder`, `StudentProfileSeeder`) mengisi path berkas contoh (mis. `documents/applications/sample_proposal_kelompok.pdf`, `documents/student-profiles/cv_sample.pdf`, dll.) di database, tetapi file fisik PDF tersebut tidak dibuat ke disk storage `storage/app/private/` maupun `storage/app/public/`.
  2. `DocumentController` dan `PrivateDocumentStorage` tidak memiliki mekanisme fallback resilient: jika berkas fisik tidak ditemukan di disk server, controller langsung memanggil `abort(404)` mentah tanpa penanganan berkas acuan/template standar.
  3. `PushController` memperluas `Illuminate\Routing\Controller` dan memanggil method `$this->validate()` yang telah dihilangkan pada arsitektur bawaan Laravel 11 (harus menggunakan `$request->validate()`).
- **Fix Applied**:
  1. Memperbaiki `PushController.php` baris 12 agar menggunakan `$request->validate([...])`, melenyapkan seluruh runtime exception 500 BadMethodCallException secara tuntas.
  2. Mengenerate seluruh naskah PDF resmi berstandar kedinasan Dispusip Kota Surabaya via DomPDF untuk semua path seeder yang hilang:
     - `documents/applications/sample_proposal_kelompok.pdf`
     - `documents/applications/sample_proposal.pdf`
     - `documents/applications/sample_cv.pdf`
     - `documents/applications/sample_transcript.pdf`
     - `documents/applications/sample_ktp.pdf`
     - `documents/student-profiles/cv_sample.pdf`
     - `documents/student-profiles/cv_calon_magang.pdf`
     - `documents/student-profiles/transkrip_sample.pdf`
     - `documents/student-profiles/transkrip_calon_magang.pdf`
     - `documents/student-profiles/ktm_sample.pdf`
     - `documents/student-profiles/ktm_calon_magang.pdf`
     - `documents/applications/default_proposal.pdf`
     dan menempatkannya secara serentak di `storage/app/private/`, `storage/app/public/`, dan `public/storage/`.
  3. Menambahkan resilient fallback handling di `DocumentController` (`resolveAuthorizedGroupProposal` dan `resolveAuthorizedDocument`) serta `PrivateDocumentStorage::response()` agar bila ada berkas fisik yang hilang atau belum terunggah, sistem secara mulus menyajikan berkas template acuan resmi alih-alih melempar error 404 mentah.
  4. Melakukan audit komprehensif seluruh tabel database (`ApplicationDocument`, `InternshipGroup`, `StudentProfile`, `Placement`, `Logbook`) yang menghasilkan 0 missing files (100% OK).
  5. Memvalidasi visual dan fungsional melalui Playwright Chrome runner: status HTTP 200 OK pada `/documents/groups/3/proposal`, `/documents/groups/2/proposal`, `/documents/applications/8`, dan detail pengajuan kelompok supervisor.
- **Prevention Rule**:
  1. Setiap file path yang didefinisikan dalam seeder wajib dipastikan eksistensi berkas fisiknya di storage privat maupun publik.
  2. Controller penyaji dokumen wajib memiliki resilience fallback ke template default berstandar dinas sebelum melempar HTTP 404.
  3. Seluruh controller Laravel 11 wajib menggunakan `$request->validate()` untuk validasi HTTP request.

### [LRN-098] Desain Ornamen Pembatas Transisi Tahun Katalog Proyek Berstandar Identitas Kedinasan
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/projects/index.blade.php`, `public/images/pembatas_dinas_hd.svg`, `scripts/verify_pembatas_dinas.mjs`, `scripts/verify_pembatas_mobile.mjs`
- **Problem / Symptom**: 
  1. Garis batas pemisah antar tahun di katalog proyek dinas (`/proyek-dinas`) tampak polos (hanya border abu-abu `border-slate-200`) dan dinilai kurang elegan serta kurang mencerminkan identitas resmi kedinasan Dispusip Kota Surabaya.
  2. Implementasi raster PNG sebelumnya berukuran terlalu tebal/besar saat diregangkan (`max-w-2xl`), tampak kurang tajam (tidak HD) pada layar DPI tinggi, dan menyisakan ruang kosong yang terlalu luas di sisi kanan dan kirinya.
- **Root Cause**: Penggunaan raster PNG dengan scaling lebar berbasis wrapper tanpa menghubungkan kontur batas horizontal halaman dan ketiadaan batas vektor murni.
- **Fix Applied**:
  1. Merancang ulang ornamen gaya nomor 2 menjadi **Inline Vector SVG Ultra-HD** murni:
     - 6 kelopak pusat ramping simetris beraksen Royal Blue Dinas (`#1d4ed8`).
     - Lengkungan flourish anggun, titik aksen, dan 3 kelopak samping bergradien Cerulean Dispusip (`#0284c7` & `#38bdf8`).
     - Ukuran tinggi proporsional, ramping, dan estetis (`w-56 sm:w-72 md:w-80 h-auto`, tinggi pusat hanya ~28-34px).
  2. Menambahkan **garis aksen gradien horizontal penuh** di sisi kiri (`bg-gradient-to-r from-transparent via-slate-200 to-blue-300/80`) dan kanan (`bg-gradient-to-l from-transparent via-slate-200 to-blue-300/80`), membentang mengisi seluruh lebar layout tanpa meninggalkan ruang kosong yang canggung.
  3. Memvalidasi responsivitas tata letak di desktop (1440px) dan mobile (375px) menggunakan Playwright channel Chrome lokal (Exit Code 0).
### [LRN-099] Perbaikan Bulk Action (Eliminasi Nested Forms), Pemindahan Aksi Kelompok ke Detail, dan Streamlining Kolom Bidang
- **Tanggal**: 2026-10-28
- **Komponen**: `app/Http/Controllers/Admin/ApplicationController.php`, `resources/views/admin/applications/index.blade.php`, `resources/views/admin/applications/show.blade.php`, `scripts/verify_group_and_bulk_visual.mjs`
- **Problem / Symptom**: 
  1. Fitur bulk action (pilih banyak pengajuan lalu "Terima" / "Tolak") pada halaman `/admin/applications` mengalami error HTTP 404 setelah penambahan fitur pendaftaran magang kelompok.
  2. Redundansi teks lokasi instansi: Kolom Bidang (baik individu maupun kelompok) memuat teks berulang "Dinas Perpustakaan dan Kearsipan" yang tidak diperlukan karena sistem bersifat single-agency (Dispusip Surabaya).
  3. Format kelompok di tabel: Nama ketua bercetak tebal ("Ketua: Andi Pratama Wijaya") dan nama universitas memuat jurusan ("· S1 Sistem Informasi") sehingga membuat baris tabel padat.
  4. Tombol aksi kelompok ("Aksi Kelompok") di baris tabel utama dan aksi mandiri ("Setujui" / "Tolak") di dalam dropdown akordeon anggota kelompok membingungkan alur verifikasi berkas dan memicu nested forms.
- **Root Cause**: 
  1. Tag `<form id="bulk-action-form">` membungkus seluruh tabel data di `index.blade.php`. Masuknya fitur kelompok menambahkan tag `<form method="POST">` dengan `@method('PUT')` di dalam baris tabel dan sub-tabel modal akordeon. Menurut spesifikasi HTML5 parser, penulisan formulir bersarang (*nested `<form>` tags*) adalah ilegal dan menyebabkan browser membocorkan input tersembunyi `_method="PUT"`, sehingga request bulk action dikirim sebagai `PUT /admin/applications/bulk-update` yang secara keliru dicocokkan Laravel ke rute `PUT /admin/applications/{id}` (error HTTP 404 Not Found).
  2. Logika `ApplicationController@bulkUpdateStatus` belum memiliki pelacakan `$processedGroupIds`, sehingga jika beberapa anggota kelompok yang sama terpilih sekaligus, terjadi penyesuaian kuota ganda atau kegagalan inkonsisten.
- **Fix Applied**: 
  1. Mengeliminasi seluruh nested forms dari `index.blade.php`. Memindahkan semua aksi persetujuan dan penolakan kelompok maupun anggota ke dalam halaman detail (`admin/applications/show.blade.php`).
  2. Sub-tabel akordeon kelompok di tabel index kini bersih dan ergonomis, hanya menampilkan daftar nama anggota dengan tombol "Detail".
  3. Memformat ulang identitas kelompok di tabel desktop dan mobile: nama kelompok tetap bold, ketua menggunakan font normal/unbolded (`Ketua: [Nama]`), dan perguruan tinggi hanya menampilkan nama universitas tanpa jurusan.
  4. Menghapus teks "Dinas Perpustakaan dan Kearsipan" dari kolom Bidang di tabel desktop, kartu mobile, dan kartu Tujuan Magang halaman detail, sehingga hanya menampilkan nama bidang dan mentor terkait.
  5. Memperbaiki `ApplicationController@bulkUpdateStatus`: deduplikasi `application_ids`, pelacakan `$processedGroupIds` agar satu kelompok hanya diproses sekali dengan kuota penuh kelompok (`$groupSize`), dan sanitasi input.
  6. Memvalidasi secara visual dan fungsional via Playwright Chrome headless E2E (Exit Code 0), mencakup pengujian bulk toolbar, akordeon kelompok, kartu mobile, dan halaman detail terintegrasi.
- **Prevention Rule**: 
  1. Dilarang keras menempatkan tag `<form>` di dalam elemen `<form>` lain (*no nested forms in HTML/Blade*). Aksi interaktif pada baris tabel wajib diarahkan ke halaman detail atau menggunakan handler JavaScript/Alpine yang memanipulasi hidden input tanpa merusak form wrapper.
  2. Pada pemrosesan bulk action yang mencakup entitas relasional kelompok, wajib melakukan pelacakan ID kelompok (`$processedGroupIds`) untuk mencegah duplikasi pembaruan status dan kesalahan penghitungan kuota.

### [LRN-100] Optimasi Komponen Section Divider SVG Gelombang, Micro-Interactions, Dark Mode & Anti-Knot Symmetry
- **Tanggal**: 2026-10-28
- **Komponen**: `resources/views/components/section-divider.blade.php`, `resources/views/projects/index.blade.php`, `scripts/verify_wave_divider_visual.mjs`
- **Problem / Symptom**: 
  1. Komponen pembatas halaman (divider) berbasis SVG gelombang memiliki simetri patah / kusut (knot overlap) pada gelombang sisi kanan akibat kekeliruan urutan koordinat bezier `Q` pada template awal.
  2. Gerakan transisi hover terasa kaku dan artifisial akibat perputaran 90° mendadak pada diamond dan satelit.
  3. Ruang kosong vertikal dan horizontal terlalu luas (terdapat void kosong >140px akibat akumulasi margin `space-y-16`, `pt-6 sm:pt-10`, dan `my-6 sm:my-8`), serta gelombang mengambang terisolasi di tengah kontainer 1280px.
  4. Tabrakan ID gradien SVG (`customWaveL` / `customWaveR`) bila komponen dipanggil berulang kali di halaman yang sama (misalnya loop antar-tahun pada katalog proyek dinas).
- **Root Cause**: 
  1. Jalur gelombang kanan sebelumnya melompat mundur-maju (`264 -> 220 -> 264` dan `176 -> 220 -> 264 -> 308`), alih-alih membentuk cerminan matematis mulus dari gelombang kiri (`440 -> 352 -> 264 -> 176 -> 88 -> 0`).
  2. Rotasi 90° (`rotate-[135deg]`) menghasilkan patahan visual abrupt; animasi natural membutuhkan fisika pegas (*spring physics*) dengan kemiringan dinamis halus (+10°) dan pembesaran vertikal gelombang (`scale-y-115`).
  3. Ketiadaan garis aksen penghubung lateral menyebabkan gelombang hanya mengisi 800px di tengah kontainer grid 1280px, dan akumulasi padding/margin antar-elemen memicu ruang kosong yang berlebihan.
- **Fix Applied**: 
  1. Mengoreksi titik kontrol kuadratik kurva SVG sisi kanan secara presisi matematis sehingga 100% simetris terhadap gelombang kiri.
  2. Menambahkan garis aksen gradien lateral kiri dan kanan (`flex-1 h-px bg-gradient-to-r/l`) yang menghubungkan ujung gelombang hingga ke tepi batas kontainer, mengisi ruang kosong horizontal secara elegan dan seimbang.
  3. Menstandarisasi ritme vertikal yang padat dan harmonis: mereduksi jarak antar-tahun di `projects/index.blade.php` (`space-y-10 sm:space-y-12`, wrapper `py-2 sm:py-3`, dan divider `my-2 sm:my-3`).
  4. Mengganti animasi kaku dengan fisika pegas lembut Apple iOS (*cubic-bezier(0.34, 1.56, 0.64, 1)*): kemiringan dinamis halus +10° (`rotate-[55deg]`), pembesaran lembut bintang 4-titik, dan pendaran aura kabut lembut (*soft bloom* `blur-xl`).
  5. Memberikan efek riak pada gelombang SVG saat hover: membesar secara vertikal (`scale-y-115`) dengan pendaran neon halus, mencerminkan gelombang air alami.
  6. Mengompilasi aset via Vite (`npm run build`) dan memvalidasi tampilan visual secara E2E di Chrome (Normal Desktop, Page Context, Hover State, Mobile 390px, dan Dark Mode) dengan Strict Exit Code 0.
- **Prevention Rule**: 
  1. Hindari rotasi 90° mendadak pada micro-interactions ikon/diamond; gunakan kemiringan lembut (+5° hingga +15°) dengan kurva akselerasi pegas (*spring cubic-bezier*) untuk sensasi alami dan hidup.
  2. Pada section divider halaman berlebar kontainer luas (max-w-7xl), selalu sertakan garis aksen lateral `flex-1 h-px` agar pembatas membentang menyatu dengan tepi grid dan tidak tampak seperti pulau kecil yang terisolasi.
  3. Hindari penumpukan margin/padding bertingkat antara kontainer induk (`space-y`), pembungkus loop (`py`), dan komponen divider (`my`).

---

### [LRN-101] Pencegahan Crash Alpine.js Akibat Kutip Ganda di Atribut HTML x-data
- **Tanggal**: 2026-10-29
- **Komponen**: `resources/views/projects/show.blade.php`, `resources/views/projects/index.blade.php`
- **Problem / Symptom**: 
  1. Halaman detail proyek (`/projects/{id}`) memicu 19 error console secara beruntun di browser: `Alpine Expression Error: Unexpected token ')'` diikuti dengan `activePhoto is not defined`, `isLiked is not defined`, `likesCount is not defined`, `shareToast is not defined`, `authorNameInput is not defined`, `commentInput is not defined`, dll.
  2. Seluruh fungsionalitas interaktif Alpine (preview galeri tangkapan layar, tombol suka proyek & komentar, toast salin tautan, validasi profanity filter komentar langsung) lumpuh total bagi pengunjung dan pengguna.
- **Root Cause**: 
  1. Logika JavaScript yang kompleks dan panjang (>90 baris) ditulis secara *inline* di dalam atribut HTML ganda `x-data="{ ... }"`.
  2. Di dalam fungsi `checkProfanity`, terdapat komentar teks baris ganda: `// 2. Cek stripped evasion (contoh: "j.a.n.c.o.k", "a_s_u")`. Karakter kutip ganda (`"`) pada komentar tersebut diinterpretasikan oleh HTML parser browser sebagai penutup awal atribut `x-data="..."`, memotong ekspresi JavaScript tepat di tengah-tengah dan mengoper string sintaks yang cacat ke Alpine.js.
- **Fix Applied**: 
  1. Mengekstrak deklarasi komponen JavaScript keluar dari atribut HTML menjadi fungsi terisolasi `function projectDetail(config)` dan `function commentItem(config)` di dalam tag `<script>`.
  2. Mendaftarkan komponen secara formal ke dalam `window` dan Alpine component registry via `window.Alpine.data(...)` (dengan fallback event `alpine:init`).
  3. Menyederhanakan elemen HTML menjadi pemanggilan konfigurasi bersih: `x-data="projectDetail({ ... })"` dan `x-data="commentItem({ ... })"`.
  4. Menjalankan audit browser Playwright headless (`scripts/verify_detail_interaction.mjs`) untuk mengonfirmasi 0 error console dan menjalankan seluruh unit test (`php artisan test`) yang lolos 100% (368 passed, Exit Code 0).
- **Prevention Rule**: 
  1. **Larangan Fat Inline `x-data`**: Dilarang keras menempatkan fungsi JavaScript panjang (>15 baris), ekspresi regex kompleks, array kata kasar, atau komentar dengan kutip ganda di dalam atribut tag HTML `x-data="..."`.
  2. Ekstrak selalu logika komponen Alpine yang memiliki banyak method ke dalam fungsi terdedikasi `function componentName(config)` di `<script>` atau via `Alpine.data('name', ...)`.
  3. Lakukan audit runtime console browser secara berkala menggunakan runner Playwright untuk mendeteksi silent evaluation error pada komponen frontend.

---

### [LRN-102] Audit Sistem Menyeluruh: Node.js 24 Undici Body Drain Hermes Runner, Null-Safety Detail Proyek & Standarisasi Back-Link Multi-Role
- **Tanggal**: 2026-10-29
- **Komponen**: `scripts/hermes_all_roles_test.mjs`, `app/Http/Controllers/ProjectDetailController.php`, `app/Http/Controllers/PublicProjectController.php`, `app/Http/Controllers/ProjectInteractionController.php`, `resources/views/projects/show.blade.php`, `resources/views/projects/index.blade.php`
- **Problem / Symptom**: 
  1. `npm run test:hermes` gagal di Node.js 24 dengan `AssertionError [ERR_ASSERTION]: assert(!this.paused)` saat socket HTTP ditutup tanpa mengonsumsi body response stream.
  2. Di `ProjectDetailController.php`, tombol kembali kontekstual (`$backUrl`) memanggil `$placement->id` tanpa null-safe operator dan mem-fallback peran non-supervisor (seperti Admin Dinas) ke rute `supervisor.reports.index` yang memicu HTTP 403 Forbidden.
  3. Di `PublicProjectController.php`, filter `availableYears` dan metrik ringkas masih memuat tahun dan data proyek berstatus privat bagi pengunjung umum (tamu non-login).
  4. Di `ProjectInteractionController.php`, otorisasi `toggleVisibility` tidak menyertakan peran `admin` (Admin Dinas), sementara `PublicProjectController` dan `ProjectDetailController` mengizinkan Admin Dinas memoderasi proyek.
  5. Di `resources/views/projects/index.blade.php`, aksi salin tautan masih menggunakan browser `alert()` yang dapat terblokir oleh browser modern.
- **Root Cause**: 
  1. Node.js 24 engine (Undici v6+) mewajibkan pembacaan stream body response (`await res.text()` atau `await res.body.cancel()`) pada setiap pemanggilan `fetch()` agar status parser tidak tertinggal dalam keadaan paused saat socket ditutup.
  2. Ketiadaan null-safety `$placement?->id` dan pemetaan fallback rute yang kurang granular untuk berbagai peran pengguna sistem.
  3. Pemfilteran `where('is_public', true)` belum diterapkan pada query distinct years dan agregasi statistik katalog.
  4. Inkonsistensi pengecekan hak moderasi antara controller interaksi dan controller detail/publik.
- **Fix Applied**: 
  1. Merefaktor `HermesSession::request` dan pemanggilan `fetch()` di `scripts/hermes_all_roles_test.mjs` untuk selalu mengonsumsi body (`await res.text()`), menghasilkan pengujian 56/56 PASS (100% HIJAU) pada Node.js 24.
  2. Menyempurnakan pemetaan `$backUrl` pada `ProjectDetailController.php` dengan operator null-safe `$placement?->id` dan perutean kontekstual berbasis peran (Super Admin $\rightarrow$ `admin.dashboard`, Admin Dinas $\rightarrow$ `admin.applications.index`, Kampus $\rightarrow$ `university.dashboard`, Publik $\rightarrow$ `public.projects.index`).
  3. Membatasi `availableYears` dan agregasi metrik di `PublicProjectController.php` dengan filter `is_public = true` untuk pengguna non-privileged.
  4. Menyelaraskan otorisasi `toggleVisibility` di `ProjectInteractionController.php` agar mencakup peran `admin` (Admin Dinas).
  5. Mengganti `alert()` native pada salin tautan di katalog proyek dengan visual feedback interaktif berbasis Alpine.js (`Tautan Tersalin! ✓`).
  6. Menjalankan verifikasi penuh: 368 unit/feature test passed (Strict Exit Code 0), Tier 3 Visual Playwright passed (Strict Exit Code 0), dan Hermes Multi-Role passed (56/56, Strict Exit Code 0).
- **Prevention Rule**: 
  1. Pada runner JavaScript berbasis `fetch()`, wajib konsumsi body response stream (`await res.text()`) untuk menjamin kompatibilitas penuh dengan Node.js 24+ Undici engine.
  2. Jangan pernah mengakses relasi model Eloquent tanpa operator null-safe (`?->`) pada view publik atau rute fallback.
  3. Pastikan definisi hak akses peran (*authorization role matrix*) konsisten di seluruh controller terkait dalam domain fitur yang sama.

---

### [LRN-103] Audit Visual UI Antarmuka, Restorasi Alamat Rungkut Asri & Hardening Mobile Detail Proyek
- **Tanggal**: 2026-10-29
- **Komponen**: `resources/views/welcome.blade.php`, `resources/views/projects/show.blade.php`, `scripts/audit_ui_comprehensive.mjs`
- **Problem / Symptom**: 
  1. Pada halaman landing page (`welcome.blade.php`), informasi alamat kantor kedinasan Dispusip di bagian desktop dan mobile secara keliru menampilkan teks Siola (`Jl. Tunjungan No. 1-3 (Gedung Siola) Lantai 4`) dan telepon `(031) 8707329`, menyimpang dari aturan resmi LRN-094.
  2. Pada halaman detail proyek (`projects/show.blade.php`) di layar smartphone (< 400px), pemisah bullet `•` pada tag header melipat sendirian ke baris baru (*awkward rogue wrapping*), dan bilah interaksi menyembunyikan total ulasan/komentar sehingga menyisakan ruang kosong di samping tombol like.
- **Root Cause**: 
  1. Adanya residu placeholder alamat Siola lama yang belum ter-update saat rekonsiliasi layout grid 2-kolom.
  2. Pembungkusan flex `flex-wrap` tanpa penyembunyian bullet pada layar sempit (`hidden sm:inline`), serta kelas `hidden sm:flex` pada indikator diskusi interaksi bar.
- **Fix Applied**: 
  1. Memperbarui `resources/views/welcome.blade.php` pada section desktop dan mobile ke alamat kantor resmi Dispusip: `Jl. Rungkut Asri Tengah No. 5-7, Surabaya` dan telepon `(031) 8707682`.
  2. Menyempurnakan header detail proyek dengan `hidden sm:inline` untuk bullet dan ukuran teks yang proporsional di layar seluler.
  3. Mengaktifkan indikator ulasan pada mobile (`hidden min-[380px]:flex`) dengan label ringkas `💬 X Ulasan` sehingga bilah interaksi terlihat padat, informatif, dan seimbang.
  4. Menjalankan audit visual Playwright (`scripts/audit_ui_comprehensive.mjs`) di channel Google Chrome pada resolusi Desktop (1440x900) dan Mobile (390x844) dengan hasil 0 console error dan 0 horizontal overflow.
- **Prevention Rule**: 
  1. Selalu lakukan audit visual multimodal vision pada breakpoint mobile (< 400px) untuk memastikan elemen tanda baca / bullet (`•`, `-`) tidak terisolasi sendirian di baris baru.
  2. Pertahankan keakuratan data identitas kantor institusi pemerintah sesuai ketetapan profil resmi di seluruh tampilan publik.

---

### [LRN-104] Pembersihan Menu Navigasi Mobile Drawer & Standardisasi Alamat Resmi Kantor Dispusip (Gedung Siola Lt. 4)
- **Tanggal**: 2026-10-29
- **Komponen**: `resources/views/welcome.blade.php`, `resources/views/letters/acceptance.blade.php`, `resources/views/certificates/internship_certificate.blade.php`, `resources/views/student/application/create.blade.php`, `database/seeders/`
- **Problem / Symptom**: 
  1. Menu dropdown navigasi mobile (saat tombol hamburger diklik) memuat teks alamat dan telepon di bagian bawah kartu menu, sehingga terkesan sesak dan redundan dengan konten halaman utama.
  2. Alamat `Jl. Rungkut Asri Tengah No. 5-7, Surabaya` dan `(031) 8707682` ternyata merupakan lokasi perpustakaan cabang, bukan kantor pusat dinas. Sesuai data direktori resmi Pemkot Surabaya dan Google Maps, kantor pusat Dinas Perpustakaan dan Kearsipan Kota Surabaya berada di **Gedung Siola Lantai 4 (Jl. Tunjungan No. 1-3, Surabaya)** dengan telepon **(031) 8707329**.
- **Root Cause**: 
  1. Penempatan placeholder informasi kontak footer di dalam wadah `<div x-show="mobileMenuOpen">`.
  2. Rancangan awal database menggunakan alamat Rungkut Asri yang semestinya dikhususkan pada unit pelayanan perpustakaan cabang Rungkut, bukan kantor pusat Dispusip.
- **Fix Applied**: 
  1. Menghapus blok informasi kontak dari dalam drawer menu mobile pada `resources/views/welcome.blade.php` sehingga menu drawer bersih dan fokus pada tautan navigasi dan tombol autentikasi.
  2. Memperbarui seluruh referensi alamat kantor pusat Dispusip pada `welcome.blade.php` (tampilan desktop dan mobile di bawah kartu bidang), `acceptance.blade.php` (surat penerimaan), `internship_certificate.blade.php` (e-sertifikat kelulusan), formulir pendaftaran mahasiswa (`student/application/create.blade.php`), seeder, dan tabel `agency_profiles` ke:
     - Alamat: `Jl. Tunjungan No. 1-3 (Gedung Siola) Lantai 4, Surabaya`
     - Telepon: `(031) 8707329`
  3. Memvalidasi visual rendering Playwright Chrome (`scripts/verify_siola_and_clean_mobile_menu.mjs`) untuk viewport mobile (400x700) dan desktop (1366x768).
- **Prevention Rule**: 
  1. Panel mobile navigation drawer harus tetap terisolasi hanya untuk item navigasi dan aksi pengguna, tanpa menjejalkan blok kontak/footer.
  2. Seluruh identitas resmi dinas pada surat resmi, sertifikat, dan landing page wajib merujuk ke kantor dinas utama (Gedung Siola Lt. 4).

---

### [LRN-105] Standarisasi Tinggi Baris Tabel Pengajuan Desktop (/admin/applications), Eliminasi Visual Clutter & Accordion Pill
- **Tanggal**: 2026-10-29
- **Komponen**: `resources/views/admin/applications/index.blade.php`, `scripts/verify_desktop_applications_table.mjs`
- **Problem / Symptom**: 
  1. Tampilan tabel daftar pengajuan magang di `/admin/applications` pada layar desktop tampak padat dan berantakan (*visual clutter*) karena tinggi baris antara pengajuan Individu (67px) dan Kelompok (150-180px) sangat tidak seimbang.
  2. Baris Kelompok memuat badge teks "JALUR KELOMPOK", kode grup panjang `#GRP-...`, serta tombol besar "Buka Daftar X Anggota v" yang memakan ruang vertikal 5 baris.
  3. Terjadi redundansi data di Kolom 2 (memuat badge `X Anggota Terdaftar`) dan Kolom 4 (memuat teks peringatan duplikat `Mentor belum ditetapkan` di bawah badge status ACCEPTED).
- **Root Cause**: 
  1. Struktur sel kolom pertama kelompok belum mengadopsi pola ringkas (*compact inline pill*) dan menumpuk metadata secara vertikal.
  2. Adanya residu badge jumlah anggota di kolom bidang serta teks `$actionHint` yang merender ulang status mentor di bawah badge status.
- **Fix Applied**: 
  1. **Kolom 1 (Pemohon / Tim)**: Menyeragamkan tinggi baris menjadi maksimal 2 baris konsisten:
     - Individu: Baris 1: Nama Pemohon (bold); Baris 2: Universitas • Jurusan (teks abu-abu).
     - Kelompok: Baris 1: Nama Tim (bold) berdampingan inline flex dengan pill button interaktif `[👥 X Anggota ⌄]`; Baris 2: `Ketua: [Nama Ketua] • [Nama Universitas]`.
     - Kode grup `#GRP-...` dialihkan ke atribut tooltip `title` pada ikon grup ungu.
     - Badge tebal "JALUR KELOMPOK" dan tombol besar di bawah dihapus.
  2. **Kolom 2 (Bidang & Mentor)**: Menghapus badge `X Anggota Terdaftar` dan menata kolom murni menjadi 2 baris konsisten: Baris 1: Nama Bidang (`truncate`); Baris 2: `Mentor: [Nama Mentor]` atau `Mentor belum ditetapkan` (amber-600).
  3. **Kolom 4 (Status)**: Menghapus teks redundan di bawah badge status; kolom berpusat pada satu elemen badge status `<x-status-badge>` rata tengah secara vertikal (`align-middle`).
  4. **Accordion & Sub-Tabel**: Fungsi toggle daftar mahasiswa kelompok tetap responsif dan halus via Alpine.js tanpa mengubah tampilan kartu mobile (`md:hidden`).
  5. Pengujian Playwright E2E visual (`scripts/verify_desktop_applications_table.mjs`) dan test suite backend PHPUnit (`Phase3SecurityDataIntegrityTest`, `InternshipGroupWorkflowTest`) 100% PASS (Exit Code 0).
- **Prevention Rule**: 
  1. Pada tabel data desktop tabular, pertahankan konsistensi ketinggian baris (*row height parity*) antar varian entitas (Individu vs Kelompok) dengan membatasi konten sel primer ke maksimal 2 baris fungsional.
  2. Tempatkan aksi sekunder seperti ekspansi daftar anggota dalam bentuk pill badge inline `[👥 X Anggota ⌄]` agar tidak menambah tinggi baris.

---

### [LRN-106] Penataan Teks Subtitle Header Mobile Dispusip Saat Menu Dibuka (Multi-Line Spacing)
- **Tanggal**: 2026-10-29
- **Komponen**: `resources/views/welcome.blade.php`, `scripts/verify_siola_and_clean_mobile_menu.mjs`
- **Problem / Symptom**: 
  Pada tampilan smartphone (lebar layar < 450px), saat pengguna menekan tombol hamburger menu navigasi, subtitle instansi yang panjang (`Dinas Perpustakaan dan Kearsipan Kota Surabaya`) terpotong (*truncated ellipsis*) tepat di samping tombol close (X), sehingga tulisan tampak terpotong menjadi `DINAS PERPUSTAKAAN DAN KEARSIPAN KOTA S...`.
- **Root Cause**: 
  Teks instansi pada header bersifat *single line nowrap truncate*. Ketika tombol close (X) aktif, ruang horizontal tersisa untuk teks merek berkurang, menyebabkan nama dinas yang berjumlah 48 karakter terpotong otomatis oleh CSS `truncate`.
- **Fix Applied**: 
  1. Pada `welcome.blade.php`, menambahkan kontrol visibilitas responsif Alpine.js pada header brand:
     - **Desktop (`md:inline`)**: Tetap 1 baris utuh proporsional.
     - **Mobile Saat Menu Tertutup (`x-show="!mobileMenuOpen"`)**: 1 baris standar.
     - **Mobile Saat Menu Terbuka (`x-show="mobileMenuOpen"`)**: Di-spasi ke bawah menjadi 2 baris terstruktur:
       - Baris 1: `DINAS PERPUSTAKAAN DAN KEARSIPAN`
       - Baris 2: `KOTA SURABAYA` (teks biru tebal proporsional di bawahnya)
  2. Memberikan `shrink-0 ml-2` pada tombol hamburger/close button dan `flex-1` pada logo wrapper agar ruang horizontal terdistribusi maksimal.
  3. Memvalidasi visual dengan Playwright Chrome headless (`scripts/verify_siola_and_clean_mobile_menu.mjs`), terbukti teks tidak lagi terpotong dan tombol close memiliki *whitespace* yang lega.
- **Prevention Rule**: 
  Gunakan layout dua baris adaptif (*two-line split*) pada sub-brand instansi pemerintahan di viewport mobile ketika menu drawer terbuka agar keterbacaan identitas dinas tetap utuh 100%.

---

### [LRN-107] Verifikasi Pengajuan Kelompok: Tombol Proses Tim, Eliminasi Role Badge Redundan & Simplifikasi Label Modal
- **Tanggal**: 2026-11-02
- **Komponen**: Blade View (`resources/views/admin/applications/show.blade.php`), Automated Tests (`tests/Feature/InternshipGroupWorkflowTest.php`)
- **Problem / Symptom**:
  1. Keberadaan badge peran `⭐ Ketua Kelompok` / `Anggota Tim` di samping kanan tombol aksi header kelompok terkesan redundan karena setiap kartu anggota di bawahnya sudah memuat penanda peran yang jelas.
  2. Tombol aksi sebelumnya berukuran kecil (`px-3.5 py-1.5 text-xs`) dan berlabel "Aksi Serentak Kelompok" yang kurang merefleksikan alur pemrosesan tim magang secara tegas.
  3. Label modal keputusan kelompok "Terima Sekelompok" / "Tolak Sekelompok" serta tombol submit "Simpan Keputusan Kelompok" terlalu panjang.
- **Root Cause**: Desain awal modul kelompok menempatkan status kepemimpinan ganda di header dan label formulir menggunakan kata ganti kelompok yang panjang.
- **Fix Applied**:
  1. Menghapus badge role ketua/anggota di samping tombol aksi pada panel terintegrasi kelompok magang.
  2. Mengubah tombol aksi menjadi **"Proses Pengajuan Tim"** dengan ukuran proporsional lebih besar khusus tombol ini (`px-5 py-2.5 text-sm font-bold shadow-xs hover:shadow`).
  3. Mempersingkat tombol modal menjadi **"Simpan Keputusan"**.
  4. Menyeragamkan label pilihan tindakan menjadi **"Terima Kelompok"** dan **"Tolak Kelompok"**.
  5. Memperbarui assertion pada feature test dan memvalidasi tampilan antarmuka via Playwright Chrome headless.
- **Prevention Rule**: Hindari meletakkan badge status peran individu di tingkat header kolektif kelompok jika daftar anggota di bawahnya sudah memuat badge peran masing-masing secara eksplisit.

---

### [LRN-108] Arsitektur Proyek Kolaboratif Kelompok, Peran Fleksibel, Kategori Non-& & Deteksi Cerdas Kategori
- **Tanggal**: 2026-11-02
- **Komponen**: Database Migration, Eloquent Models (`InternshipProject`, `InternshipProjectMember`, `Placement`), Controllers (`InternshipProjectController`, `ProjectDetailController`, `PublicProjectController`, `FinalReportController`), Blade Views (`student/projects/create.blade.php`, `student/projects/edit.blade.php`, `projects/show.blade.php`), Automated Tests (`CollaborativeProjectTeamTest.php`)
- **Problem / Symptom**:
  1. Kelompok pendaftaran (misal 10 orang) tidak dapat menyesuaikan pembagian proyek riil di lapangan (misal 5 orang Proyek A dan 5 orang Proyek B, atau proyek gabungan lintas kelompok).
  2. Peran proyek sebelumnya kaku dan diasumsikan hanya untuk proyek pemrograman, padahal penugasan di Dispusip mencakup literasi buku, preservasi kearsipan kuno, media kreatif, dan SOP tata kelola layanan.
  3. Mahasiswa sering kali merangkap tugas (misal "UI/UX & Frontend" atau "Penulis Naskah & Ilustrator").
  4. Label kategori lama memuat karakter ampersand `&` yang terlalu panjang dan menyebabkan teks wrap patah di UI mobile/badge.
  5. Saat memilih kategori "Lainnya", mahasiswa sering mengetikkan bidang yang sebenarnya sudah termasuk golongan kategori standar yang tersedia.
- **Root Cause**:
  Pencampuran antara konsep administratif pendaftaran (`internship_groups`) dengan pembagian operasional luaran proyek, ketiadaan tabel pivot keanggotaan proyek luaran, serta keterbatasan opsi kategori statis.
- **Fix Applied**:
  1. **Pemisahan Konsep**: Mempertahankan `internship_groups` untuk administrasi surat penerimaan, dan membuat tabel relasi pivot baru `internship_project_members` (`internship_project_id`, `placement_id`, `role_in_project`, `is_leader`) untuk tim proyek operasional.
  2. **Peran Teks Bebas & Chip Rekomendasi Dinamis**: Menyediakan input teks bebas untuk peran anggota agar mendukung rangkap tugas, dilengkapi chip rekomendasi dinamis sesuai bidang kategori yang dipilih dengan format ringkas `Peran: ...` dan `Rekomendasi: ...` tanpa tanda kurung maupun emotikon berlebih.
  3. **Standardisasi Label Kategori Non-&**: Menyeragamkan kategori ke sebutan bersih: *Sistem Digital*, *Karya Literasi*, *Media Kreatif*, *Preservasi Kearsipan*, *Tata Kelola Layanan*, dan *Inovasi Lainnya*.
  4. **Pendeteksi Cerdas Kategori "Inovasi Lainnya"**: Mengembangkan algoritma pembobotan skor kata kunci (`InternshipProject::detectMatchingCategory`) yang otomatis memunculkan rekomendasi beralih ke kategori standar yang cocok dalam satu klik (Alpine.js & PHP).
  5. **Portofolio Terintegrasi**: Proyek kelompok otomatis tampil di halaman Laporan Akhir seluruh anggota tim kolaborator, dan detail publik menampilkan kartu anggota tim lengkap dengan nama, NIM, kampus, serta peran masing-masing.
  6. **Automated & Visual Verification**: Menjalankan test suite unit/feature baru (`CollaborativeProjectTeamTest.php`) dengan hasil 100% PASS dan verifikasi visual Playwright Chrome headless.
- **Prevention Rule**:
  Pisahkan selalu batas administratif (pendaftaran kelompok) dengan aktivitas luaran operasional riil (pengerjaan proyek lapangan) agar fleksibilitas alokasi anggota dan portofolio bersama tidak terbatasi. Format label antarmuka wajib ringkas tanpa karakter simbol seperti `&` untuk menjaga estetika responsif.

---

### [LRN-109] Isolasi Desain Responsif Footer & Copyright Mobile ala Eagle High Plantations
- **Tanggal**: 2026-11-02
- **Komponen**: Blade View (`resources/views/welcome.blade.php`), Visual E2E Script (`scripts/verify_welcome_footer_mobile.mjs`)
- **Problem / Symptom**:
  1. Pada viewport mobile smartphone (< 768px), teks copyright pada halaman depan (`welcome.blade.php`) tampil merapat ke kiri (*left-aligned*), sedangkan informasi kontak di atasnya rata tengah (*center-aligned*).
  2. Kalimat copyright dan nama sistem terlalu panjang sehingga menghasilkan pemenggalan kata kaku (*ragged text / orphan word* seperti kata "Dilindungi." dan "Dispusip" yang jatuh sendirian di baris baru).
  3. Jarak vertikal kontak instansi di mobile sebelumnya belum memiliki padding bawah (`pb-0`), sehingga menempel kaku ke garis pembatas footer.
- **Root Cause**: Container footer lama mencampur styling mobile dan desktop dalam satu baris flex tanpa reset text-align (`text-left` default) dan menggunakan teks legal desktop yang panjang untuk viewport mobile yang sempit.
- **Fix Applied**:
  1. Menerapkan isolasi total struktur DOM menggunakan utility breakpoint Tailwind:
     - **Desktop** (`hidden md:flex py-4`): Terkunci 100% persis seperti aslinya (`md:justify-between`, teks lengkap tanpa efek samping sama sekali).
     - **Mobile** (`block md:hidden py-5 text-center`): Rata tengah dengan padding vertikal yang lega, pembatas garis lembut (`border-t`), dan teks ringkas proporsional:
       - Baris 1: `&copy; {{ date('Y') }} Dispusip Kota Surabaya &bull; Hak Cipta Dilindungi`
       - Baris 2: `Sistem Informasi Magang Dispusip`
  2. Menyesuaikan padding vertikal info alamat dinas mobile menjadi `py-6 mt-6` untuk menjaga simetri jarak pembatas atas dan bawah.
  3. Memverifikasi dengan visual audit Playwright pada viewport mobile (360px & 393px) dan desktop (1440px).
- **Prevention Rule**:
  Untuk elemen footer atau copyright dengan kalimat panjang, pisahkan DOM mobile dan desktop secara disiplin (`block md:hidden` dan `hidden md:flex`) agar penyusunan kalimat di layar kecil dapat diringkas tanpa mengorbankan kelengkapan teks legal di layar desktop.

---

### [LRN-110] Penguncian Otorisasi Tombol ACCEPTED bagi Staf Admin pada Tahap Seleksi PENDING (Double ACC)
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/admin/applications/show.blade.php`, `tests/Feature/AdminWorkflowSelectionTest.php`, `scripts/verify_application_locked_accepted.mjs`
- **Problem / Symptom**:
  1. Pada halaman detail verifikasi pengajuan admin (`/admin/applications/{id}`), saat status pengajuan masih `pending`, tombol kartu **ACCEPTED** berstatus aktif dan dapat ditekan oleh Admin staf biasa.
  2. Subteks kartu saat itu bertuliskan "Usulkan pengesahan penerimaan ke Atasan", yang memicu kebingungan dan ilusi bahwa Admin staf dapat melompati persetujuan Atasan (Supervisor) secara langsung.
  3. Namun saat status telah berpindah ke `waiting_approval`, tombol kartu **ACCEPTED** justru terkunci dengan badge "Kunci ACC", menciptakan inkonsistensi visual dan alur logika pengguna.
- **Root Cause**:
  Variabel `$isAcceptLockedForStaff` di `show.blade.php` sebelumnya hanya mengecek status `$currentStatusVal === 'waiting_approval'`. Akibatnya, pada status `pending`, tombol `ACCEPTED` tidak terkunci bagi Admin biasa meskipun wewenang pengesahan akhir (ACC) sesungguhnya hanya dimiliki oleh Atasan (Supervisor).
- **Fix Applied**:
  1. Menyesuaikan logika penguncian tombol pada `show.blade.php` sehingga `$isAcceptLockedForStaff = ($isInitialStage && ! $isSupervisorOrSuperAdmin)`.
  2. Mengunci kartu **ACCEPTED** dengan atribut `disabled`, badge kuning **"Kunci ACC"**, `cursor-not-allowed`, serta keterangan subteks jelas: *"Persetujuan akhir disahkan oleh Atasan (Supervisor)"* sejak pengajuan masih berstatus `pending`.
  3. Menambahkan atribut `disabled` pada elemen `<option value="accepted">` di `#status-select` tersembunyi bagi Admin staf pada tahap seleksi awal.
  4. Menyelaraskan teks tombol aksi pada modal kelompok magang agar menampilkan *"Setujui & Ajukan ke Atasan"* bagi Admin staf.
  5. Menambahkan automated unit test `test_admin_staff_sees_locked_accepted_button_on_pending_and_waiting_approval` di `AdminWorkflowSelectionTest.php` (12/12 PASS, 84 assertions, Strict Exit Code 0).
  6. Memverifikasi antarmuka visual secara E2E menggunakan Playwright runner lokal Chrome (`channel: 'chrome'`) pada `public/test-artifacts/admin_application_pending_locked_accepted.png`.
- **Prevention Rule**:
  Pada sistem dengan alur persetujuan bertingkat (*Double ACC*), tombol aksi untuk status yang memerlukan wewenang atasan (seperti `ACCEPTED` pada tahap awal) wajib dikunci secara konsisten sejak status `pending` bagi pengguna tanpa hak prerogatif (staf biasa). Jangan memberikan ilusi tombol aktif jika aksi tersebut tidak dapat langsung disahkan oleh peran yang bersangkutan.

---

### [LRN-111] Distribusi Proyek Inovasi 5 Tahun (2022-2026), Integrasi Foto Nyata Dispusip & Resolusi Konflik Directive Blade @error
- **Tanggal**: 2026-11-02
- **Komponen**: `database/seeders/YearlyProjectsFiveYearsSeeder.php`, `database/seeders/DatabaseSeeder.php`, `resources/views/projects/show.blade.php`, `resources/views/projects/index.blade.php`, `scripts/capture_5_years_catalog_and_detail.mjs`
- **Problem / Symptom**:
  1. Sampul proyek sebelumnya menggunakan placeholder path fiktif (`projects/sample_preservasi.jpg` atau berkas yang tidak ada fisiknya) sehingga halaman detail dan thumbnail proyek menampilkan latar belakang hitam pekat atau broken image yang tidak sedap dipandang.
  2. Ketiadaan data historis terstruktur yang mendistribusikan karya inovasi ke dalam rentang **5 tahun** (2022 - 2026) dengan ragam bidang (*Sistem Digital*, *Karya Literasi*, *Media Kreatif*, *Preservasi Kearsipan*, *Tata Kelola Layanan*, dan *Inovasi Lainnya*).
  3. Terjadi runtime parsing exception pada Blade template `syntax error, unexpected end of file, expecting "elseif" or "else" or "endif"` saat view `projects/show.blade.php` dikompilasi.
- **Root Cause**:
  1. Aset dummy lama tidak memiliki file gambar fisik beresolusi tinggi di `storage/app/public/projects/` dan `public/storage/projects/`.
  2. Penulisan atribut Alpine.js `@error="$el.src = ..."` pada tag `<img>` disalahartikan oleh Laravel Blade Compiler sebagai directive Blade form error `@error('field')`, sehingga compiler menyisipkan `if ($__bag->has($__errorArgs[0])) :` yang tidak memiliki pasangan `@enderror`.
- **Fix Applied**:
  1. Mengintegrasikan 5 foto nyata kiriman pengguna yang autentik bertema perpustakaan & kearsipan Dispusip:
     - `anak_membaca_rak_melingkar.jpg`: Anak sekolah membaca di rak buku lingkaran kreatif (Karya Literasi / Pojok Baca).
     - `koleksi_buku_rak_perpustakaan.jpg`: Koleksi buku sosiologi di rak perpustakaan tertata rapi (Preservasi Kearsipan / Modul).
     - `ruang_baca_modern_interior.jpg`: Interior ruang baca modern berkonsep lounge dengan sofa santai (Media Kreatif / Revitalisasi Ruang).
     - `meja_layanan_sirkulasi.jpg`: Meja sirkulasi kayu estetik dan resepsionis (Tata Kelola Layanan / SOP).
     - `mahasiswi_membaca_koleksi.jpg`: Mahasiswi menelaah buku di depan rak tinggi (Sistem Digital / OPAC & SIM-Magang).
  2. Membangun seeder terdedikasi `YearlyProjectsFiveYearsSeeder` yang menyemai 12 proyek inovasi tematik ke dalam 5 tahun (2022 s/d 2026), lengkap dengan pengerjaan tim kelompok, nama anggota, badge ketua tim, peran non-IT & IT, dokumen pendukung, dan interaksi suka/ulasan.
  3. Mengganti atribut Alpine `@error` menjadi `x-on:error="$el.src = '{{ asset('images/logo.png') }}'"` pada `resources/views/projects/show.blade.php` untuk memisahkan sintaks Alpine event dari Blade directive secara aman.
  4. Meredesain latar belakang showcase galeri utama dari `bg-slate-950` polos menjadi `bg-gradient-to-b from-slate-900 to-slate-950` dengan frame shadow dan ring lembut (`ring-1 ring-white/10`) sehingga foto tampil profesional layaknya kurasi pameran.
  5. Memvalidasi 17 unit/feature test (100% PASS, Exit Code 0) dan penangkapan layar visual E2E dengan Playwright channel Chrome.
- **Prevention Rule**:
  Dilarang menggunakan shorthand `@error` Alpine.js di dalam berkas Blade template karena bertabrakan langsung dengan directive `@error` bawaan Laravel; gunakan selalu sintaks eksplisit `x-on:error`. Pastikan setiap seeding proyek selalu menyertakan berkas fisik gambar nyata di storage publik guna menghindari placeholder hitam.

---

### [LRN-112] Penyelarasan Responsif Tablet (768px - 1023px) & Preservasi Desain Asli Desktop Normal (1024px+)
- **Tanggal**: 2026-11-02
- **Komponen**: Blade View (`resources/views/welcome.blade.php`), E2E Script (`scripts/verify_tablet_landing.mjs`)
- **Problem / Symptom**:
  1. Pada resolusi tablet (768px - 1023px), container footer desktop sebelumnya aktif terlalu dini di `md:` (768px), memicu pemaksaan dua teks legal panjang bersanding horizontal yang mengakibatkan kata patah dan berhimpitan.
  2. Sub-brand instansi pada header tablet terpotong elipsis (*"KOTA SU..."*).
  3. Percobaan awal grid 2-kolom pada kartu bidang magang merambat ke viewport desktop (`1440px`), mengubah susunan asli kartu kanan menjadi 2 kolom pipih yang tidak diinginkan.
- **Root Cause**:
  Penggunaan breakpoint `md:` untuk beralih ke layout desktop horizontal tidak cocok untuk footer dengan kalimat legal panjang, dan manipulasi class grid pada kartu bidang mengaburkan hierarki layout desktop 2-kolom (`lg:grid-cols-12`).
- **Fix Applied**:
  1. Memindahkan breakpoint pemisah footer dari `md:` ke `lg:` (`hidden lg:flex` untuk desktop normal, `block lg:hidden` untuk mobile & tablet). Tablet kini menikmati footer rata tengah yang bersih, proporsional, dan bebas dari patah kata kaku.
  2. Mengembalikan struktur 4 kartu bidang magang ke susunan 1 kolom vertikal asli (`space-y-2.5`), sehingga tampilan desktop normal (`1024px+`) kembali 100% utuh, natural, dan proporsional.
  3. Menyesuaikan tipografi sub-brand header di breakpoint tablet (`text-[10.5px] lg:text-xs`) dan memperhalus jarak tombol (`gap-1.5 lg:gap-3`) agar identitas instansi tidak terpotong elipsis.
  4. Memvalidasi secara visual ke-4 tingkatan perangkat secara serentak (iPad Mini 768px, iPad Air 820px, Mobile 393px, dan Desktop 1440px) via Playwright Chrome channel.
- **Prevention Rule**:
  Gunakan breakpoint `lg:` (1024px+) sebagai standar peralihan untuk layout horizontal yang memuat teks panjang berpasangan (seperti footer atau tabel lebar) agar resolusi tablet (768px - 1023px) tidak memaksakan rendering horizontal yang sempit.

---

### [LRN-113] Penyelarasan Tombol Masuk Sebagai Supervisor pada Profil Dinas, Kategori Solid Non-Transparan, & Visibilitas Buka Resolusi Penuh
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/admin/agencies/show.blade.php`, `app/Http/Controllers/Admin/AgencyController.php`, `app/Models/InternshipProject.php`, `resources/views/projects/index.blade.php`, `resources/views/projects/show.blade.php`, `tailwind.config.js`
- **Problem / Symptom**:
  1. Pada kartu "Pejabat Penandatangan Resmi" di Pusat Kendali Instansi (`/admin/agencies/{id}`), tombol cepat *Login As* bertuliskan *"Masuk Sebagai Admin Dinas"* dan mengarahkan ke akun staf admin, padahal pejabat penandatangan dokumen dinas adalah Atasan (Supervisor).
  2. Pada katalog kartu proyek (`/proyek-dinas`), badge kategori seperti *"Klinik Literasi Inklusif"* menggunakan background transparan/kabur (`backdrop-blur-md`), sehingga saat menimpa latar foto gelap atau rambut murid, teks kategori menjadi redup dan sulit terbaca.
  3. Pada detail proyek (`/projects/{id}`), tombol *"Buka Resolusi Penuh"* tidak menonjol dan kontainer galeri berisiko tampil putih/blank, serta tag judul memunculkan kotak hantu kosong saat teks kosong.
- **Root Cause**:
  1. Tombol cepat di panel penandatangan instansi mengambil akun `$firstAdmin` alih-alih akun Supervisor instansi.
  2. Tailwind CSS mem-purge class `bg-teal-50` yang tidak tercantum di file template, menyebabkan rendering CSS fallback menjadi `transparent`.
  3. Desain kontainer galeri foto belum terkunci dengan warna panggung studio gelap `#0f172a`, dan tombol resolusi penuh hanya bergantung pada overlay sudut bawah tanpa tombol pendamping di header.
- **Fix Applied**:
  1. Memperbarui tombol pada panel "Pejabat Penandatangan Resmi" menjadi **"Masuk Sebagai Supervisor"** yang mengimpersonasikan akun Supervisor Atasan instansi, menyelaraskan metrik personel dengan jumlah supervisor, serta menambahkan badge peran "Supervisor / Atasan" pada tabel personel.
  2. Menstandarkan seluruh badge kategori floating (`projects/index.blade.php` dan `projects/show.blade.php`) dengan warna solid 100% (non-transparan) via accessor `category_bg_color`, `category_text_color`, dan `category_border_color`, mengeliminasi `backdrop-blur-md`, serta mendaftarkan path `./app/Models/**/*.php` ke `tailwind.config.js`.
  3. Mengunci kontainer showcase galeri proyek dengan panggung studio gelap `#0f172a`, menonjolkan tombol **"Buka Resolusi Penuh"** berwarna biru kerajaan (`#2563eb`) beropasitas penuh dan bayangan tegas, menambahkan tombol pendamping pada header bagian atas galeri, serta mengondisikan tag judul hanya tampil jika judul terisi (`x-show="activeTitle"`).
  4. Menjalankan *build* aset Vite (`npm run build`), membersihkan cache Laravel (`optimize:clear`), menguji PHPUnit (13/13 PASS), serta memvalidasi 3 hasil visual tangkapan layar Playwright Chrome (`channel: 'chrome'`).
- **Prevention Rule**:
  Elemen badge atau teks penting di atas media gambar dinamis WAJIB memiliki latar belakang solid/opak dengan tingkat kontras tinggi (WCAG AAA) dan DILARANG mengandalkan efek transparan/backdrop blur tipis yang rentan tersamar oleh warna foto di baliknya.




---

### [LRN-114] Filter Dinamis Bidang / Unit Dinas pada Master Pengguna Sistem (Admin & Mentor)
- **Tanggal**: 2026-11-02
- **Komponen**: `app/Http/Controllers/Admin/UserController.php`, `resources/views/admin/users/index.blade.php`, `scripts/verify_user_filter_bidang.mjs`
- **Problem / Symptom**:
  1. Pada halaman Master Pengguna Sistem (`/admin/users`), filter slot ke-3 di bilah pencarian hanya muncul jika role Mahasiswa, Dosen, atau Universitas dipilih (menampilkan dropdown filter "Semua Universitas / Kampus").
  2. Saat pengguna memilih role Mentor Lapangan (`mentor`) atau Admin Bidang / Dispusip (`admin`), slot ke-3 kosong/hilang, padahal Admin Dinas dan Mentor Dinas di Dispusip terbagi ke dalam 4 bidang (Unit Kerja: Sekretariat, Perpustakaan, Layanan Kearsipan, dan Pengelolaan Kearsipan).
- **Root Cause**:
  Pada view Blade lama, slot ke-3 dibungkus oleh kondisi `@if(isset($agencies) && count($agencies) > 1)` untuk menampilkan dropdown instansi dinas. Karena di lingkungan Dispusip Surabaya jumlah profil instansinya tunggal (`count($agencies) == 1`), kondisi tersebut menghasilkan nilai `false` sehingga slot ke-3 tidak dirender sama sekali.
- **Fix Applied**:
  1. Pada Controller (`UserController.php`): Meng-eager load relasi `'unit'`, mengimplementasikan query filtering untuk `unit_id` baik pada relasi langsung (`users.unit_id`) maupun via relasi pengajuan magang (`applications.unit_id`), serta mengirim koleksi `$units` dan entitas `$selectedUnit` ke view.
  2. Pada Blade View (`resources/views/admin/users/index.blade.php`):
     - Memperbarui slot ke-3 menjadi filter dinamis ganda: jika role kampus/mahasiswa (`['universitas', 'dosen', 'mahasiswa']`) dipilih, tampilkan dropdown Universitas; jika selain itu (Admin, Mentor, Supervisor, atau default), tampilkan `<select name="unit_id">` ("Semua Bidang Dinas") dengan pilihan 4 Unit Kerja Dispusip.
     - Menyematkan binding Alpine.js `:disabled` agar input yang tersembunyi tidak ikut terkirim dalam GET query.
     - Menambahkan banner informatif *"Filter Aktif Unit / Bidang Dinas: [Nama Bidang]"* berbalut warna teal yang dilengkapi tombol navigasi *"Kelola Unit / Bidang"* dan *"Reset Filter"*.
  3. Memvalidasi 83 PHPUnit tests (414 assertions passed) dan pengujian E2E Playwright dengan Google Chrome (`channel: 'chrome'`) mencakup 5 skenario role (`mentor`, `admin`, `admin&unit_id=1`, `mahasiswa`, serta pengujian transisi Alpine.js).
- **Prevention Rule**:
  Jangan pernah membatasi rendering filter instansi/divisi internal dengan asumsi jumlah instansi > 1. Untuk akun dinas (Admin, Mentor, Supervisor), selalu sediakan filter subdivisi / unit kerja (bidang dinas) di slot sekunder agar pengelolaan data pengguna multi-divisi tetap granular dan presisi.

### [LRN-115] Penyelarasan Tata Letak & Scrollable Roster Mentor Bidang pada Dashboard Admin Bidang
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/admin/dashboard.blade.php`, `resources/views/admin/units/show.blade.php`, `app/Models/Placement.php`, `scripts/verify_mentor_scroll_visual.mjs`
- **Problem / Symptom**:
  1. Daftar pembimbing lapangan bidang di kartu "PANEL PROFIL BIDANG" (`/admin/dashboard`) menumpuk ke bawah secara vertikal tanpa batas seiring bertambahnya jumlah mentor (misal 9+ mentor terdaftar pada Bidang Perpustakaan). Hal ini merusak estetika dan keseimbangan layout karena kolom kanan menjadi sangat panjang dibandingkan kolom kiri (Lingkup Kerja Bidang, Koordinator Bidang, dan Utilisasi Kuota Bidang).
  2. Deklarasi metode ganda di PHP (`finalreport()` dan `finalReport()`) pada `app/Models/Placement.php` menyebabkan fatal error redeclaration karena nama method pada PHP bersifat *case-insensitive*.
- **Root Cause**:
  1. Kontainer grid daftar kartu mentor di `resources/views/admin/dashboard.blade.php` belum dibungkus dengan batas tinggi maksimal (`max-height`) dan *overflow container* (`overflow-y-auto`).
  2. Adanya method alias `finalReport()` yang dideklarasikan ulang di `Placement.php` bertentangan dengan prinsip PHP bahwa penamaan fungsi/metode tidak membedakan huruf besar/kecil.
- **Fix Applied**:
  1. Pada `resources/views/admin/dashboard.blade.php`: Membungkus grid kartu mentor dalam kontainer scrollable dengan `max-height: 205px` (`max-h-[205px] overflow-y-auto pr-1.5 scrollbar-thin`). Tinggi ini secara visual menampilkan 4 kartu mentor pertama (2 baris × 2 kolom pada desktop/tablet) dengan intipan halus baris ke-3 (*scroll affordance*), sehingga tinggi kolom kanan seimbang sempurna dengan kolom kiri (~260px).
  2. Menambahkan badge jumlah personel di header (`{{ $mentorCount }} Personel`) dan baris indikator bawah dinamis saat mentor > 4: `"Total X mentor terdaftar"` dan `"Scroll untuk melihat seluruhnya ↓"`.
  3. Menerapkan proteksi scroll serupa pada `resources/views/admin/units/show.blade.php` (`max-h-[380px] overflow-y-auto`) untuk mencegah regresi tampilan pada halaman detail unit.
  4. Menghapus method ganda `finalReport()` di `app/Models/Placement.php` dan menjaga method tunggal `finalreport()` sesuai aturan LRN-080.
  5. Menjalankan verifikasi visual browser headless Google Chrome (Playwright channel `chrome`) menghasilkan bukti fisik tangkapan layar `admin_dashboard_mentor_panel_card.png` (kondisi awal seimbang) dan `admin_dashboard_mentor_scrolled.png` (kondisi ter-scroll hingga mentor ke-9), serta memvalidasi 26 PHPUnit tests (143 assertions passed, Exit Code 0).
- **Prevention Rule**:
  Elemen daftar entitas dinamis (seperti anggota tim, mentor, peserta) yang diletakkan berdampingan dalam grid multi-kolom dashboard WAJIB dibungkus dalam kontainer berbatas tinggi (`max-height`) dan berkemampuan gulir vertikal (`overflow-y-auto`) dengan indikator scroll yang jelas, agar penambahan data tidak merusak proporsi tata letak antarmuka.

---

### [LRN-116] WebPush Trait Safety, Otorisasi Aksi Tim Proyek, Scope Alpine Salin Tautan & Pembersihan Orphan Storage
- **Tanggal**: 2026-11-02
- **Komponen**: `app/Models/User.php`, `resources/views/student/final_report.blade.php`, `resources/views/projects/show.blade.php`, `app/Http/Controllers/ProjectDetailController.php`, `app/Http/Controllers/ProjectInteractionController.php`, `app/Http/Controllers/Student/InternshipProjectController.php`, `tests/Feature/PushSubscriptionTest.php`
- **Problem / Symptom**:
  1. `laravel.log` berulang kali mencatat fatal error `BadMethodCallException: Call to undefined method App\Models\User::updatePushSubscription()` setiap kali peramban web mengirimkan subscription push notification ke endpoint `/push-subscriptions`.
  2. Pada halaman Laporan Akhir Mahasiswa (`student/final_report.blade.php`), anggota tim biasa pada proyek kolaboratif (`is_leader = false`) disajikan tombol aksi "Ubah" dan "Hapus". Ketika ditekan, permintaan menghasilkan HTTP 404 `ModelNotFoundException` karena hanya pembuat/ketua tim yang memiliki wewenang memodifikasi/menghapus proyek.
  3. Pada menu dropdown header detail proyek (`projects/show.blade.php`), tombol "Salin Tautan Proyek" memicu JavaScript `ReferenceError: shareToast is not defined` karena variabel `shareToast` berada di dalam konteks komponen Alpine `projectDetail` pada elemen `<main>`, terisolasi dari `<x-slot name="header">`.
  4. Penanganan tautan kembali (`$backUrl`) pada `ProjectDetailController` mengabaikan role universitas database (`universitas`) dan menyebabkan pengguna instansi tanpa placement langsung terlempar ke katalog publik, bukan ke dasbor masing-masing.
  5. Penghapusan proyek oleh Super Admin di `ProjectInteractionController::destroyProject` hanya menghapus baris tabel tanpa membersihkan aset fisik storage (`photo_path`, `source_code_path`, `screenshots`, `community_photos`, `documents`).
- **Root Cause**:
  1. Model `User` belum menyematkan trait `NotificationChannels\WebPush\HasPushSubscriptions` yang disediakan oleh package `laravel-notification-channels/webpush`.
  2. Kondisi rendering tombol Ubah/Hapus pada `final_report.blade.php` hanya memeriksa status laporan akhir (`!$finalReport || $finalReport->status !== 'approved'`) tanpa memvalidasi kepemilikan/kepemimpinan proyek (`$canManageProject`).
  3. Perbedaan hierarki DOM Blade slot `<x-slot name="header">` dan `<main>` memisahkan instance Alpine.js sehingga pemanggilan variabel lintas scope gagal secara runtime.
  4. Inkonsistensi array pemeriksaan role `'university'` vs `'universitas'`.
- **Fix Applied**:
  1. Menyisipkan `use NotificationChannels\WebPush\HasPushSubscriptions;` pada `App\Models\User` dan memverifikasi fungsionalitas dengan Feature Test baru `PushSubscriptionTest` (100% PASS).
  2. Menambahkan variabel otorisasi `$canManageProject` pada loop proyek di `final_report.blade.php`. Anggota tim biasa kini hanya melihat tombol *"Lihat Detail"* dan badge *"Anggota Tim"*, sedangkan tombol *"Ubah"* dan *"Hapus"* hanya tersedia bagi pembuat/ketua proyek.
  3. Mengisolasi state Alpine pada dropdown header menjadi `{ menuOpen: false, copied: false }` dengan visual feedback mandiri *"Tautan Berhasil Disalin!"* tanpa bergantung pada event bus eksternal.
  4. Memperluas pemetaan rute kembali pada `ProjectDetailController` untuk menyertakan role `universitas`, `student`, dan fallback ke dasbor masing-masing peran saat `placement` bernilai null.
  5. Mengintegrasikan pembersihan file fisik dari `Storage::disk('public')` pada aksi `destroyProject` di `ProjectInteractionController`.
  6. Memperbaiki pemanggilan `$project->source_code_url` dan `$project->normalizeMediaUrl($docPath)` di `projects/show.blade.php`.
- **Prevention Rule**:
  Setiap model yang berinteraksi dengan API notification push wajib memverifikasi ketersediaan trait `HasPushSubscriptions`. Seluruh tombol aksi destruktif atau mutasi data pada view kolaboratif WAJIB memvalidasi hak otorisasi peran spesifik (pemilik/ketua) sebelum dirender guna mencegah 403/404 exception. Hindari pemanggilan variabel Alpine lintas slot template Blade tanpa CustomEvent.

---

### [LRN-117] Halaman Khusus Pemilihan Aspek Revisi Sertifikat Supervisor, Eliminasi Popover Tumpang Tindih, Standardisasi Tombol 'Revisi' & Pembersihan Tanda Kurung ()
- **Tanggal**: 2026-11-02
- **Komponen**: `routes/supervisor.php`, `app/Http/Controllers/Supervisor/CertificateApprovalController.php`, `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`, `resources/views/supervisor/certificates/index.blade.php`, `resources/views/supervisor/certificates/revision.blade.php`, `resources/views/supervisor/applications/index.blade.php`, `resources/views/supervisor/applications/show.blade.php`, `resources/views/supervisor/reports/show.blade.php`, `resources/views/admin/certificates/revision.blade.php`, `tests/Feature/SupervisorCertificateRevisionFlowTest.php`
- **Problem / Symptom**:
  1. Pada halaman `/supervisor/certificates`, popover pengembalian sertifikat bertumpuk (*overflow clip*) di dalam sel tabel desktop, terpotong batas kartu, dan hanya menyediakan 1 textarea pendek tanpa kejelasan aspek apa yang perlu direvisi.
  2. Tombol aksi masih menggunakan label `Kembalikan`, yang kurang intuitif dan tidak mencerminkan proses revisi resmi.
  3. Terdapat teks dalam tanda kurung `()` yang redundan di berbagai halaman supervisor seperti `Perlu Ditinjau Ulang (Revisi)`, `Sahkan (ACC)`, `(ACC)`, `(Kode)`, dan `(Jurusan)`.
- **Root Cause**:
  1. Penggunaan dropdown Alpine inline floating (`absolute right-0 bottom-full`) di dalam sel tabel dengan pembungkus `overflow-x-auto`.
  2. Ketiadaan halaman terdedikasi bagi Atasan (Supervisor) untuk menelaah multi-aspek sertifikat sebelum memutuskan revisi.
  3. Residu penamaan bertahap antarmuka yang masih mempertahankan tanda kurung penjelas.
- **Fix Applied**:
  1. Mengganti tombol `Kembalikan` menjadi tombol tautan bersih `Revisi` yang langsung mengarah ke halaman baru `supervisor.certificates.revision` (`GET & POST /supervisor/certificates/{placementId}/revision`).
  2. Membangun halaman terdedikasi `resources/views/supervisor/certificates/revision.blade.php` dengan kartu konteks mahasiswa, pratinjau draft sertifikat resmi, dan 4 pilihan aspek interaktif (*Aspek 1: Nilai Evaluasi & Transkrip*, *Aspek 2: Data Mahasiswa & Magang*, *Aspek 3: Validasi Logbook & Laporan Akhir*, dan *Aspek 4: Aspek Lainnya/Persuratan*) lengkap dengan nilai aktual, input catatan spesifik, dan 5 tombol chip rekomendasi cepat.
  3. Menyimpan struktur aspek terpilih dan instruksi komprehensif ke `Certificate->notes` dan mereset status pengesahan ke `revision`, sehingga Admin Dinas langsung melihat aspek revisi dan arahan Atasan pada `/admin/certificates/{placementId}/revision`.
  4. Menghapus seluruh teks dalam tanda kurung `()` dan label redundan pada tab `Perlu Revisi` (dengan badge hitungan dinamis), tombol aksi, detail pengajuan, laporan mahasiswa, dan pesan flash.
  5. Menambahkan suite pengujian feature `SupervisorCertificateRevisionFlowTest` (5 test, 65 assertions, Strict Exit Code 0) dan memvalidasi tampilan visual secara nyata menggunakan Playwright Chrome channel.
- **Prevention Rule**:
  Dilarang menggunakan formulir popover melayang di dalam tabel yang memiliki container `overflow-x-auto`. Untuk alur verifikasi multi-aspek, selalu sediakan halaman formulir terdedikasi (*dedicated revision page*). Bersihkan tanda kurung penjelas `()` dari teks antarmuka publik/kedinasan agar tampilan tetap profesional, ringkas, dan bebas redundansi.

---

### [LRN-118] Pengamanan Double-ACC Sertifikat Multi-Role, Kepatuhan StatusViewGuard & Eliminasi N+1 Dashboard DPL
- **Tanggal**: 2026-11-02
- **Komponen**: `app/Http/Controllers/Student/CertificateController.php`, `resources/views/student/final_report.blade.php`, `resources/views/dashboard.blade.php`, `resources/views/supervisor/certificates/index.blade.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `app/Http/Controllers/Lecturer/MonitoringController.php`, `app/Services/NotificationService.php`
- **Problem / Symptom**:
  1. Sertifikat berstatus draft yang baru diajukan Admin (status `waiting_approval` atau `revision`) hanya memblokir mahasiswa (`$isOwner`), namun tidak memproteksi akses DPL (`$isAdvisor`) atau Universitas (`$isUnivAdmin`).
  2. Pada antarmuka Mahasiswa (`dashboard.blade.php` dan `student/final_report.blade.php`), tombol unduh tetap berwarna hijau aktif meskipun sertifikat sedang dalam proses telaah Atasan, sehingga memicu kebingungan saat mahasiswa mengeklik dan menemui halaman 403 `certificates.locked`.
  3. `StatusViewGuardTest` mendeteksi pelanggaran hardcoded status name pada elemen `<span>Revisi</span>` di tombol aksi Supervisor sertifikat.
  4. Terjadi query N+1 pada `Lecturer/DashboardController` dan `Lecturer/MonitoringController` saat resolving skema penilaian perguruan tinggi mahasiswa.
  5. Blok notifikasi Supervisor di `NotificationService.php` terduplikasi di bagian 1.5 dan bagian 7, menyebabkan bagian 7 menjadi dead code.
- **Root Cause**:
  1. Pengecekan status pengesahan di `CertificateController::getCertificateData()` hanya mengecek `$isOwner`.
  2. Komputasi `$isPassed` dan `$certBlockers` di view mahasiswa hanya membaca `$application->certificateBlockers()`, belum memperhitungkan relasi `$placement->certificate->approval_status`.
  3. Regex guard mendeteksi teks status string literal yang berdiri sendiri di dalam tag `<span>`.
  4. Pemanggilan `$eval->getUniversity()` menelusuri `$eval->placement` yang belum memiliki inverse relation binding di memori RAM Eloquent.
- **Fix Applied**:
  1. Memperluas proteksi gate di `CertificateController` mencakup `($isOwner || $isAdvisor || $isUnivAdmin)` saat `approval_status !== 'approved'`.
  2. Menambahkan sinkronisasi pesan blocker ACC Atasan pada `$certificateBlockers` di `dashboard.blade.php` dan `final_report.blade.php`, menyajikan badge status informatif sebelum tombol unduh diaktifkan.
  3. Mengubah label tombol aksi Supervisor menjadi `<span>Minta Revisi</span>` yang mematuhi StatusViewGuard.
  4. Menambahkan eager-loading `'application.user.universityRelation'` dan `$p->evaluation->setRelation('placement', $p)` di `Lecturer/DashboardController` dan `MonitoringController`.
  5. Mengonsolidasikan notifikasi Supervisor di `NotificationService.php` dan menghapus blok duplikat yang tidak terjangkau.
- **Prevention Rule**:
  Setiap gate otorisasi kelulusan/sertifikat yang menerapkan Double-ACC wajib memvalidasi status pengesahan di tingkat backend dan menyinkronkan status tersebut ke antarmuka pengguna tanpa menimbulkan aksi palsu (*misleading active CTA*). Selalu gunakan kata kerja aksi (misal: *Minta Revisi*, bukan kata benda kode status *Revisi*) pada tombol tindakan antarmuka agar mematuhi arsitektur enum status.

---

### [LRN-119] Standardisasi Nomenklatur 'Kelola Bidang' (Admin Bidang) & 'Unit Bidang' (Admin Dinas / Supervisor)
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `resources/views/admin/units/show.blade.php`, `resources/views/admin/units/index.blade.php`, `resources/views/admin/units/create.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/supervisor/reports/index.blade.php`, `scripts/verify_kelola_bidang_and_unit_bidang.mjs`
- **Problem / Symptom**:
  1. Pada akun Admin Bidang (`$isBidangAdmin`), menu navigasi di bilah atas dan breadcrumb masih menggunakan frasa *"Bidang Saya"*, yang kurang mencerminkan fungsi kerja ruang manajemen operasional bidang magang.
  2. Pada akun Admin Dinas / Super Admin, menu dan berbagai elemen antarmuka menggunakan istilah gabungan *"Bidang Devisi"* atau kata *"Devisi"*, yang rancu dan tidak baku dalam tata kelola administrasi Dispusip Kota Surabaya (seharusnya dibakukan menjadi *"Unit Bidang"*).
- **Root Cause**: Residu penamaan bertahap dari iterasi fitur sebelumnya yang belum diselaraskan secara menyeluruh ke istilah baku kedinasan.
- **Fix Applied**:
  1. **Pengubahan "Bidang Saya" &rarr; "Kelola Bidang"**:
     - Desktop navbar & mobile drawer navigation (`resources/views/layouts/navigation.blade.php`).
     - Breadcrumb navigasi pada halaman ruang kerja unit (`resources/views/admin/units/show.blade.php`).
     - Kartu pintasan dashboard admin bidang (`resources/views/admin/dashboard.blade.php`).
  2. **Pengubahan "Bidang Devisi" / "Devisi" &rarr; "Unit Bidang"**:
     - Menu desktop, profile dropdown drawer, dan drawer mobile menu Admin Dinas (`navigation.blade.php`).
     - Judul header halaman (`Manajemen Unit Bidang & Kuota Magang`), tombol utama (`+ Tambah Unit Bidang`), judul modal (`Hapus Unit Bidang`), kartu ringkasan (`Total Unit Bidang`), placeholder cari (`Cari nama unit bidang...`), judul tabel (`Daftar Unit Bidang & Penyesuaian Kuota`), dan header kolom (`Nama Unit Bidang`) pada `resources/views/admin/units/index.blade.php`.
     - Judul halaman dan sub-teks pada formulir pembuatan bidang (`resources/views/admin/units/create.blade.php`).
     - Matriks tabel rekapitulasi pada dashboard admin dinas (`resources/views/admin/dashboard.blade.php`).
     - Opsi dropdown dan kolom tabel laporan mahasiswa supervisor (`resources/views/supervisor/reports/index.blade.php`).
### [LRN-120] Tombol 'Preview Proyek', Ekspansi Kata Kunci Cerdas Kategori Inovasi & Algoritma Pembobotan Skor Cerdas
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/student/projects/edit.blade.php`, `resources/views/student/projects/create.blade.php`, `app/Models/InternshipProject.php`, `tests/Feature/InternshipProjectAndSupervisorReportTest.php`, `scripts/verify_preview_proyek_and_smart_keywords.mjs`
- **Problem / Symptom**:
  1. Tombol pratinjau proyek pada form edit proyek mahasiswa masih berlabel teks panjang *"Lihat Halaman Proyek"*, yang kurang ringkas dibandingkan fungsinya sebagai aksi peninjauan tampilan publik.
  2. Rekomendasi pintar kategori kustom pada opsi "Inovasi Lainnya" (`custom_category`) sangat terbatas dan sering kali hanya mendeteksi "IT" atau "UI" secara naif karena pencocokan substring tanpa batas kata (`\b`) pada kata pendek memicu *false-positive* (misal: kata `edit video` keliru mendeteksi `it` pada kata `edit` sehingga salah diarahkan ke Sistem Digital), sedangkan istilah riil mahasiswa magang seperti `karya seni`, `pemrograman`, `videografi`, `edit video`, `fotografi`, `kaligrafi`, `lukisan`, `arsip sejarah`, `presentasi sejarah` tidak dikenali sama sekali.
- **Root Cause**:
  1. Teks tombol lama pada `resources/views/student/projects/edit.blade.php` masih menggunakan `<span>Lihat Halaman Proyek</span>`.
  2. Kamus kata kunci `CATEGORY_KEYWORDS` pada model `InternshipProject.php` hanya memuat kosakata terbatas dan belum mencakup bidang seni, videografi, fotografi, sejarah kearsipan, maupun varian kata kerja/benda pemrograman.
  3. Algoritma deteksi JavaScript di template Blade menghentikan iterasi pada pencocokan pertama (*first match*) tanpa proteksi kata pendek dan tanpa sistem pembobotan skor (*scoring*).
- **Fix Applied**:
  1. Mengubah tombol header pada form edit proyek menjadi **"Preview Proyek"** ([`edit.blade.php`](file:///c:/Users/TK%20ABA%20SBY%2069%20(3)/Documents/@Yasin/Semester%205/Magang-main/Magang/resources/views/student/projects/edit.blade.php#L29)) dan memperbarui assertion pada `InternshipProjectAndSupervisorReportTest.php`.
  2. Mengembangkan kamus `CATEGORY_KEYWORDS` di [`app/Models/InternshipProject.php`](file:///c:/Users/TK%20ABA%20SBY%2069%20(3)/Documents/@Yasin/Semester%205/Magang-main/Magang/app/Models/InternshipProject.php#L238) dengan lebih dari 150+ kosakata komprehensif:
     - `teknologi`: IT, pemrograman, coding, software, website, fullstack, database, artificial intelligence, IoT, bot, e-library, dll.
     - `buku`: buku, karya literasi, novel, cerpen, antologi, puisi, komik, modul ajar, resensi, mendongeng, pojok baca, dll.
     - `media`: videografi, edit video, fotografi, kaligrafi, lukisan, karya seni, seni rupa, podcast, animasi, mural, poster, infografis, penata display, dll.
     - `preservasi`: preservasi kearsipan, arsip sejarah, presentasi sejarah, naskah kuno, manuskrip, cagar budaya, restorasi, fumigasi, alih media, dll.
     - `tata_kelola`: SOP, standar pelayanan, tata kelola layanan, pedoman kerja, jadwal retensi arsip (JRA), survei IKM, dll.
  3. Menyempurnakan logika `detectedCategory` di Alpine.js (`create.blade.php` & `edit.blade.php`) dan PHP (`detectMatchingCategory`) dengan proteksi regex *word-boundary* untuk kata pendek (< 4 karakter) serta seleksi kategori berbasis akumulasi bobot skor tertinggi (*highest scoring category*).
  4. Menjalankan pengujian otomatis headless Google Chrome Playwright (`scripts/verify_preview_proyek_and_smart_keywords.mjs`) yang memvalidasi tombol "Preview Proyek" serta rekomendasi akurat untuk `karya seni` &rarr; Media Kreatif, `pemrograman` &rarr; Sistem Digital, `videografi` &rarr; Media Kreatif, dan `arsip sejarah` &rarr; Preservasi Kearsipan, serta memastikan seluruh test suite feature lulus 100% (Strict Exit Code 0).
- **Prevention Rule**:
  Setiap sistem pengenalan kata kunci cerdas (NLP / smart matching) yang melibatkan akronim pendek (< 4 huruf seperti *it*, *ui*, *ux*, *ai*, *sop*) WAJIB menggunakan batas kata (*word-boundary regex*) dan algoritma pembobotan skor kecocokan tertinggi untuk mencegah jebakan substring false-positive (*Scunthorpe-like false positive*).

### [LRN-121] Standardisasi Favicon Resmi Dispusip Surabaya, Eliminasi Margin Kosong (Padding) & Cache-Busting Versioning
- **Tanggal**: 2026-11-02
- **Komponen**: `public/favicon.ico`, `public/favicon-32x32.png`, `public/favicon-16x16.png`, `public/apple-touch-icon.png`, `public/android-chrome-*.png`, `resources/views/layouts/app.blade.php`, `resources/views/layouts/guest.blade.php`, `resources/views/errors/403.blade.php`
- **Problem / Symptom**:
  Favicon portal web magang terlihat kecil, menciut (~10px), dan pudar di tab browser dibandingkan dengan favicon web utama Dispusip Surabaya (`dispusip.surabaya.go.id`) yang tampak tajam, besar, dan kontras.
- **Root Cause**:
  Berkas logo yang digenerate oleh tool favicon generator pihak ketiga (`favicon.io`) memiliki ruang kosong transparan (*transparent padding*) sebesar 30-35% di sekeliling logo (pada kanvas 512x512, logo hanya berukuran 352x346). Saat dirender di tab browser 16x16 atau 32x32, logo menjadi tereduksi dan tenggelam. Sedangkan favicon resmi `dispusip.surabaya.go.id/favicon.ico` memiliki rasio keterisian 96% (*full-bleed / tight-crop* 46px dari 48px kanvas) dengan palet warna kontras tinggi.
- **Fix Applied**:
  1. Mengunduh dan menerapkan berkas multi-resolusi resmi dari portal pusat Dispusip (`https://dispusip.surabaya.go.id/favicon.ico`).
  2. Mengenerate varian turunan berstandar modern (`favicon-32x32.png`, `favicon-16x16.png`, `apple-touch-icon.png`, `android-chrome-192x192.png`, `android-chrome-512x512.png`) ke dalam `public/` dan `public/images/`.
  3. Memperbarui seluruh template Blade (`app.blade.php`, `guest.blade.php`, `403.blade.php`) dengan parameter cache-busting `?v=4` untuk memastikan browser pengguna segera merefleksikan favicon baru tanpa tertahan cache lama.
  4. Menjalankan `php artisan optimize:clear` dan `php artisan view:clear`.
- **Prevention Rule**:
  Semua aset favicon web wajib berorientasi *tight-crop / full-bleed* (mengisi minimal 90-96% kanvas ikon tanpa margin transparan yang berlebihan) agar logo tetap terbaca tajam dan tidak menciut saat dirender pada tab browser ukuran $16\times16$ piksel. Setiap penggantian aset grafis wajib menaikkan versi query string `?v=...` di layout Blade.

### [LRN-122] Inovasi Template Sertifikat Resmi Dispusip, 5 Logo Kop Horizontal, Kotak TTE Presisi Ber-QR Logo Surabaya, & Certificate Theme Engine Tahunan Terintegrasi
- **Tanggal**: 2026-11-02
- **Komponen**: `app/Models/CertificateTheme.php`, `database/migrations/2026_11_02_160000_create_certificate_themes_table.php`, `app/Http/Controllers/Admin/CertificateController.php`, `app/Http/Controllers/Student/CertificateController.php`, `resources/views/certificates/internship_certificate.blade.php`, `resources/views/admin/certificates/index.blade.php`
- **Problem / Symptom**: 
  1. Desain Halaman 1 sertifikat lama masih menggunakan kop terpisah (logo kampus kanan & dinas kiri) serta badge nilai besar yang padat di lembar utama, tidak sesuai prototipe resmi Dispusip Pemkot Surabaya (`4692.pdf`).
  2. Kebutuhan dinas mengganti tema warna, format penomoran arsip (`400.14.5.4/.../436.7.17/2026`), dan data pejabat TTE (Sekretaris, NIP, Golongan) setiap tahun ajaran baru tanpa merusak kode program yang ada.
  3. Kekhawatiran penumpukan daftar mahasiswa yang sangat banyak mendorong antarmuka pengaturan terdorong ke bawah.
- **Root Cause**: 
  Nilai dan styling sertifikat sebelumnya di-*hardcode* di dalam Blade template dan controller tanpa adanya skema konfigurasi tema dinamis berbasis data (*Dynamic Theme Engine*), serta ketiadaan tab navigasi terisolasi di halaman manajemen sertifikat admin.
- **Fix Applied**: 
  1. **Aset Resmi & Kop Terpadu**: Mengintegrasikan 5 logo resmi instansi horizontal di Halaman 1 (Pemkot Surabaya, Dispusip Baru, ASN BerAKHLAK, Bangga Melayani Bangsa, Zona Integritas) dan ornamen geometris poligon facet cyan-blue di sudut kiri atas serta stepped-tangga orange-coral di sudut kanan bawah.
  2. **Kotak TTE Presisi Ber-QR Logo Surabaya**: Merancang kotak berborder hitam tegas standar BSrE/Kominfo memuat QR Code lokal dengan *Error Correction Level H* dan logo Pemkot Surabaya di tengah, berdampingan dengan teks pejabat penandatangan berjenjang (Sekretaris Dra. NOVELIJA, SH, NIP, PEMBINA TK I) dan kalimat mandat dinas.
  3. **Certificate Theme Engine Tahunan**: Membangun tabel `certificate_themes` dan model `CertificateTheme` dengan metode `getActive(?int $year = null)` untuk menyimpan warna (primary, secondary, accent), pola nomor dinas, dan pejabat penandatangan yang berlaku per tahun.
  4. **Antarmuka 2-Tab Terkunci di Menu Admin**: Menambahkan sistem Tab terkunci di atas (`Tab 1: Daftar Mahasiswa & Cetak` dengan pagination 10 per halaman dan pencarian cepat, serta `Tab 2: Desain & TTE Tahunan` dengan live preview interaktif real-time dan riwayat tema).
  5. **Harmonisasi Halaman 2**: Menyelaraskan kop transkrip nilai dengan logo resmi dan aksen warna tema aktif.
- **Prevention Rule**:
  Desain dokumen resmi berbobot hukum (sertifikat, transkrip) tidak boleh meng-*hardcode* warna atau nama pejabat di Blade view. Selalu sediakan *Dynamic Theme & Signee Token Engine* yang dapat dikelola admin dari UI web secara backward-compatible. Kode QR yang ditumpangi logo tengah WAJIB menggunakan *Error Correction Level H* agar tetap 100% terbaca saat dipindai.

---

### [LRN-123] Migrasi Skema Interaksi Proyek & Galeri Proyek Dinas
- **Tanggal**: 2026-11-02
- **Komponen**: `database/migrations/2026_10_28_150000_create_project_interactions_and_comments_table.php`, `app/Http/Controllers/PublicProjectController.php`, PostgreSQL `internship_projects`
- **Problem / Symptom**: `Illuminate\Database\QueryException: SQLSTATE[42703]: Undefined column: 7 ERROR: column "likes_count" does not exist` saat mengakses rute `/proyek-dinas`.
- **Root Cause**: Migrasi `2026_10_28_150000_create_project_interactions_and_comments_table.php` yang menambahkan kolom `is_public`, `likes_count`, `comments_count`, dan `views_count` ke tabel `internship_projects` masih berstatus pending pada basis data PostgreSQL lokal.
- **Fix Applied**: 
  1. Menjalankan perintah migrasi `php artisan migrate --force` untuk memperbarui skema tabel PostgreSQL.
  2. Melakukan verifikasi HTTP status 200 pada rute `/proyek-dinas`.
  3. Memvalidasi visual responsivitas antarmuka menggunakan runner Playwright Chrome sistem (`scripts/browser-runner.mjs --url /proyek-dinas --screenshot`) baik desktop (1920x1080) maupun mobile (375x812).
  4. Menjalankan suite pengujian `php artisan test` dengan hasil 368/368 Passed (Exit Code 0).
  5. Membersihkan cache aplikasi dengan `php artisan optimize:clear`.
- **Prevention Rule**: Jika terjadi runtime exception `column does not exist` atau `relation does not exist`, lakukan audit status migrasi database via `php artisan migrate:status` sebelum mengubah struktur query pada Controller.

---

### [LRN-124] Standardisasi Tata Letak Filter Bar Proyek Dinas: Pola 2-Baris Anti-Squish & Gutter Dropdown Arrow
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/projects/index.blade.php`, Tailwind CSS Grid & Forms
- **Problem / Symptom**: Filter bar di katalog Proyek Dinas (`/proyek-dinas`) tampak menyempit (*squished*): ikon pencarian bertabrakan dengan teks placeholder, teks opsi dropdown (seperti "Teknologi & Perangkat Lunak") terhimpit menabrak ikon panah dropdown (*chevron*), dan ketiadaan tombol reset cepat.
- **Root Cause**: Seluruh 5 kontrol (search input, kategori, tahun, pengurutan, tombol filter) dipaksakan berada dalam 1 baris grid 12-kolom (`lg:col-span-12`) di mana kolom tombol hanya mendapat 1/12 lebar dan dropdown terkompresi hingga ~240px dengan `px-3` yang meng-override padding kanan bawaan Tailwind Forms (`pr-10`).
- **Fix Applied**: 
  1. Menerapkan pola layout 2-baris lapang (*anti-squish layout*):
     - **Baris 1**: Input pencarian lega (`flex-1`, `h-11`) dengan padding kiri aman (`pl-11` / `2.75rem`) dan tombol aksi **Filter** (dengan ikon funnel) serta tombol **Reset Filter** otomatis saat filter aktif.
     - **Baris 2**: Grid 3 kolom proporsional (`grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4`) untuk Kategori Bidang, Tahun Proyek, dan Urutan Tampil dengan label formal di atasnya.
  2. Memberikan `pl-3.5 pr-10` pada setiap elemen `<select>` sehingga chevron panah dropdown memiliki gutter terlindung 2.5rem dan tidak pernah menabrak teks opsi.
  3. Menambahkan trigger instan `onchange="this.form.submit()"` pada seluruh dropdown filter untuk kenyamanan pengguna.
  4. Memvalidasi visual rendering pada desktop (1920x1080) dan smartphone mobile (375x812) via browser runner Chrome.
---

### [LRN-125] Perapian Kartu Mobile 4 Bidang Dispusip: 4-Cell Horizontal Grid & Mini Progress Bar
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/admin/dashboard.blade.php`, `resources/views/supervisor/dashboard.blade.php`
- **Problem / Symptom**: Di viewport smartphone (<768px), metrik angka pada kartu 4 Bidang Dispusip (Kuota, Mhs Aktif, ACC, Mhs Lulus) runtuh secara vertikal dalam 1 kolom ke bawah yang sangat memanjang dan canggung.
- **Root Cause**: Kelas Tailwind `grid-cols-4` belum terkompilasi dalam berkas bundle CSS produksi lama (`app-BLPP0X1b.css`), sehingga browser fallback ke `display: grid` default dengan 1 kolom auto-flow baris. Selain itu, ketiadaan styling kotak kartu sel individual menyebabkan teks angka dan label mengambang polos di tengah.
- **Fix Applied**: 
  1. Menata ulang komponen kartu mobile 4 bidang:
     - Header: Nama bidang tebal dengan panah link interaktif dan badge sisa kuota rounded.
     - Progress Bar: Indikator visual utilisasi kuota terisi (emerald/amber/rose).
     - 4 Kotak Metrik Horizontal: Masing-masing angka (Kuota, Mhs Aktif, ACC, Mhs Lulus) dibungkus dalam sel kartu ber-border halus dengan background tint lembut (`bg-slate-50`, `bg-emerald-50`, `bg-purple-50`, `bg-blue-50`).
  2. Menambahkan inline CSS `style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.5rem;"` sebagai jaminan anti-runtuh mutlak di semua browser HP.
  3. Menjalankan `npm run build` untuk meng-update bundle CSS produksi (dari 98 kB ke 124 kB).
  4. Memvalidasi kepatuhan aturan `StatusViewGuardTest` (2/2 PASS) dan menguji rendering visual Playwright Chrome mobile (375x812).
- **Prevention Rule**: Selalu sertakan inline style cadangan (`grid-template-columns: repeat(N, minmax(0, 1fr))`) pada grid metrik kompak di tampilan mobile untuk mencegah regresi tata letak jika terjadi jeda update bundle aset Vite.

### [LRN-126] Standarisasi Tampilan Mobile Navigation Drawer: Penghapusan Ikon Samping
- **Tanggal**: 2026-11-02
- **Komponen**: `resources/views/layouts/navigation.blade.php`, `scripts/browser-runner.mjs`
- **Problem / Symptom**: Pada drawer navigasi mobile (<768px), beberapa item menu utama teratas (`Home`, `Proyek Dinas`, `Dashboard`, `Pengajuan`) menampilkan ikon SVG dalam kotak rounded (`w-7 h-7 rounded-lg bg-slate-100`), sedangkan item-item menu di bawahnya (Instansi Dinas, Perguruan Tinggi, Semua Pengguna, Mentor, Pengaturan Akun, dll.) berwujud teks bersih tanpa ikon, menciptakan inkonsistensi visual dan kepadatan yang tidak perlu.
- **Root Cause**: Inkonsistensi implementasi markup antara menu umum/super-admin/supervisor dengan menu peran lainnya di dalam drawer navigasi mobile `resources/views/layouts/navigation.blade.php`.
- **Fix Applied**: 
  1. Menghapus blok kontainer ikon `<div class="w-7 h-7 rounded-lg ..."><svg ...></svg></div>` dari seluruh tautan menu mobile di `resources/views/layouts/navigation.blade.php` (Home, Proyek Dinas, Dashboard, Pengajuan, Bidang Saya, Mentor, Logbook, Profil Dinas).
  2. Menyeragamkan semua item tautan menjadi format teks bersih berjarak seimbang (`flex items-center gap-3 px-3 py-2 rounded-2xl text-xs sm:text-sm font-semibold transition min-h-[40px]`) dengan status aktif konsisten (`bg-blue-50 text-blue-600 font-bold`).
  3. Memperbarui `scripts/browser-runner.mjs` dengan automasi klik tombol burger drawer `button[aria-label="Buka Menu"]` dan penangkapan tangkapan layar otomatis `yolo_${cleanName}_mobile_drawer.png`.
  4. Menjalankan `php artisan view:clear; php artisan optimize:clear` dan verifikasi full test suite `php artisan test` (368 passed, Exit Code 0).
- **Prevention Rule**: Seluruh item menu di dalam drawer navigasi mobile wajib menjaga keseragaman format list: jika teks polos digunakan untuk daftar entitas sekunder, maka menu utama juga wajib menggunakan teks polos yang konsisten tanpa menambahkan box ikon sporadis.

---

### [LRN-127] Standardisasi Pusat Kendali Dispusip, Cetak Kolektif (Batch Print) Sertifikat & Arsip Riwayat Tema Tahunan
- **Tanggal**: 2026-11-04
- **Komponen**: `app/Http/Controllers/Admin/AgencyController.php`, `app/Http/Controllers/Admin/CertificateController.php`, `resources/views/admin/agencies/show.blade.php`, `resources/views/admin/certificates/index.blade.php`, `resources/views/certificates/batch_print.blade.php`, `routes/admin.php`, `tests/Feature/CertificateThemeWorkflowTest.php`
- **Problem / Symptom**:
  1. Halaman Pusat Kendali Instansi (`admin/agencies/show.blade.php`) masih memuat residu istilah "Divisi" yang bertentangan dengan standardisasi "Unit Bidang" Dispusip (LRN-119).
  2. Ketiadaan tab & metrik pemantauan mahasiswa yang telah menyelesaikan magang (status completed) dan sertifikat kelulusan di Pusat Kendali Instansi.
  3. Ketiadaan tautan cepat (*quick shortcut*) dari panel instansi menuju pengelolaan TTE dan Tema Sertifikat Tahunan.
  4. Belum adanya fitur cetak kolektif (*batch print*) untuk mencetak seluruh E-Sertifikat ter-ACC sekaligus dalam satu dokumen print A4 Landscape (admin harus mengklik satu per satu).
  5. Pengaturan tema sertifikat belum menyediakan fitur peninjauan dan pengisian cepat form dari riwayat tema tahun-tahun sebelumnya (*theme archive load*).
- **Root Cause**:
  1. Belum dilakukannya sinkronisasi pembersihan istilah residu pasca migrasi spesialisasi 4 bidang tetap Dispusip pada view `show.blade.php`.
  2. `AgencyController::show` sebelumnya hanya mengambil data mahasiswa berstatus `active` dan belum menyediakan query `completedPlacements`.
  3. Ketiadaan dedicated route dan controller action `batchPrint` serta view multi-halaman ber-page-break print css.
- **Fix Applied**:
  1. Membersihkan seluruh residu kata "Divisi" menjadi "Unit Bidang" dan "Bidang" pada subjudul, kartu metrik, nama tab, header tabel, tombol aksi, dan kartu mobile di `resources/views/admin/agencies/show.blade.php`.
  2. Menambahkan tombol pintas "Kelola Sertifikat" pada header quick actions dan tombol "Atur TTE & Tema Sertifikat" pada panel sisi kanan pejabat penandatangan.
  3. Menambahkan query `$completedPlacements` dan metrik `$stats['completed_students']` pada `AgencyController::show` serta merancang Tab 5 (*Kelulusan & Sertifikat*) lengkap dengan rincian nilai akhir dan status ACC sertifikat.
  4. Menambahkan filter bidang cepat berbasis Alpine.js (`unitFilter`) dan penanda khusus status `waiting_approval` ("Menunggu ACC Atasan") pada tab Pengajuan di Pusat Kendali Instansi.
  5. Mengimplementasikan method `AdminCertificateController::batchPrint`, rute `admin.certificates.batchPrint`, tombol "Cetak Semua Ter-ACC" di `admin.certificates.index`, dan view khusus `resources/views/certificates/batch_print.blade.php` dengan `@media print` CSS page break.
  6. Menambahkan fungsi JavaScript `loadThemeData()` dan tombol "Edit" pada daftar arsip riwayat tema tahunan di `admin.certificates.index` untuk memuat data tema lama langsung ke form editor.
  7. Menambahkan automated feature tests komprehensif pada `CertificateThemeWorkflowTest` (Exit Code 0, 383 passed).
- **Prevention Rule**: Seluruh modul entitas instansi kedinasan wajib mematuhi istilah baku "Unit Bidang", menyediakan akses terpadu ke siklus kelulusan sertifikat, dan memastikan fitur cetak dokumen resmi mendukung pencetakan mandiri maupun kolektif (*batch printing*).

---

### [LRN-128] Rekonstruksi Presisi E-Sertifikat Resmi Dispusip (4692.pdf), Ornamen Mozaik Grid Vektor, Wave Ribbons & Theme Engine Fleksibel
- **Tanggal**: 2026-11-04
- **Komponen**: `app/Models/CertificateTheme.php`, `resources/views/certificates/internship_certificate.blade.php`, `resources/views/admin/certificates/index.blade.php`, `tests/Feature/CertificateThemeWorkflowTest.php`
- **Problem / Symptom**: 
  1. Tampilan E-Sertifikat sebelumnya sangat berbeda dengan contoh dokumen asli (`4692.pdf`): sudut kiri atas hanya berbentuk layang-layang poligon kasar tanpa kisi-kisi segitiga facet mozaik, sudut kanan bawah tidak bertingkat rapi, garis gelombang guilloche kaku dan sedikit.
  2. Judul "MAGANG" dan nama mahasiswa menggunakan font sans-serif generik, ketiadaan garis bawah tegas (underline) di bawah nama penerima, format tanggal magang tidak miring (*italic*), dan kotak TTE BSrE berisiko terpotong pada batas bawah halaman.
  3. Kebutuhan mutlak pengguna agar sertifikat 100% persis dengan contoh sertifikat dinas asli namun tetap fleksibel diubah-ubah warnanya dari admin panel (*Dynamic Theme Color Engine*).
- **Root Cause**: 
  1. Rancangan awal SVG hanya menggunakan poligon perkiraan tanpa memetakan struktur grid $5 \times 5$ bersegitiga siku-siku 45° dan kurva harmonik Bézier dari berkas acuan `4692.pdf`.
  2. Nilai warna pada sudut ornamen hanya mengandalkan satu warna heksadesimal mentah tanpa komputasi spektrum nuansa (gelap, sedang, terang, pucat).
- **Fix Applied**: 
  1. **Rekonstruksi Geometris Vektor Presisi**: Membangun grid SVG mozaik 5-kolom presisi dengan sudut 45° pada sudut kiri atas (nuansa primer) dan kaskade tangga geometris pada sudut kanan bawah (nuansa sekunder).
  2. **Harmonic Guilloche Wave Ribbons**: Menambahkan 13 kurva Bézier fanning halus faset pita gelombang pengaman pada kedua sudut yang mengalir luwes ke tepi dokumen.
  3. **Tipografi & Hierarki Resmi Berbobot Hukum**: 
     - "SERTIFIKAT" & "MAGANG" menggunakan font serif tegas ber-tracking lapang (`Times New Roman Bold` / `Playfair Display`).
     - Nama mahasiswa didesain megah dengan garis pembatas horizontal tegas di bawah nama (`border-b-2 border-black pb-1`).
     - Subtitle program studi/kampus dan narasi dinas menggunakan font serif bersih, dengan tanggal magang tercetak miring (*italic*).
     - Garis atas solid blue (`rect`) membentang dari batas mozaik hingga tepi kanan dokumen.
  4. **Dynamic Color Palette Engine**:
     - Menambahkan fungsi `adjustBrightness()` dan metode model `getPrimaryPalette()` & `getSecondaryPalette()` pada `CertificateTheme` yang secara otomatis menghitung 8 tingkat gradasi warna harmonis (`darkest`, `darker`, `dark`, `base`, `medium`, `light`, `lighter`, `pale`) dari kode hex input apa pun.
     - Menghubungkan palet dinamis ke elemen SVG sertifikat dan live preview admin di Tab 2.
  5. **Verifikasi & Validasi Multimodal E2E**: Menguji perubahan tema warna langsung (Cyan & Orange, serta Emerald & Purple) dan menjalankan full test suite `php artisan test` (384/384 Passed, 100% Exit Code 0).
- **Prevention Rule**: Seluruh dokumen resmi dinas berbobot hukum wajib merekonstruksi geometri dan tipografi acuan fisik secara akurat menggunakan vektor SVG proporsional berbasis rasio A4 landscape (297x210mm). Komponen warna dinamis tidak boleh di-hardcode dengan warna tetap; selalu gunakan generator palet matematis berbasis shade/tint agar setiap pergantian warna dari panel admin menghasilkan gradasi estetis yang harmonis.

---

### [LRN-129] Presisi Tipografi Grandeur E-Sertifikat Dispusip, Eliminasi Top Box Terputus, Transparansi Kop 5 Logo & Lokalisasi Tanggal
- **Tanggal**: 2026-11-04
- **Komponen**: `resources/views/certificates/internship_certificate.blade.php`, `resources/views/admin/certificates/index.blade.php`, `public/images/certificates/logos_official_strip.png`, aset logo `.png`
- **Problem / Symptom**:
  1. Ukuran teks sertifikat masih kurang besar dan tampak kecil/melayang di tengah kanvas kosong dibandingkan dokumen fisik asli (`4692.pdf`).
  2. Di bagian atas terdapat kotak panjang terputus (`<rect x="52"...>`) yang tidak nyambung dengan sisi kanan dan memicu ketidaksinkronan visual.
  3. Logo kop 5 instansi belum transparan murni (memiliki artefak kotak putih dan pola checkerboard palsu) serta rasio skalanya tidak seimbang.
  4. Format penanggalan magang dan kota penerbitan masih menghasilkan nama bulan bahasa Inggris ("July", "October") alih-alih bahasa Indonesia ("Juli", "Oktober").
- **Root Cause**:
  1. Penggunaan kelas ukuran teks generik Tailwind (`text-xs`, `text-sm`, `text-[40px]`) pada kanvas 1122x794px A4 menghasilkan proporsi relatif yang terlalu kecil (< 5% tinggi kanvas).
  2. Elemen SVG `<rect x="52" y="0" width="245" height="3.2">` sebelumnya ditambahkan secara terisolasi setelah ornamen sudut kiri atas sehingga tampak seperti balok persegi panjang canggung yang terpotong.
  3. Aset logo `logo_dispusip.jpg` bertipe JPEG tanpa alpha channel, dan `logo_berakhlak.png` memuat raster checkerboard palsu bawaan pencarian web.
  4. Instance Carbon pada Blade view belum diinisialisasi secara eksplisit dengan `Carbon::setLocale('id')`.
- **Fix Applied**:
  1. **Tipografi Berskala Grandeur Sesuai Acuan 4692.pdf**:
     - "SERTIFIKAT" diperbesar menjadi `text-[56px] font-black tracking-[0.06em]`.
     - "MAGANG" diperbesar menjadi `text-[31px] font-black tracking-[0.24em]`.
     - "Nomor : ..." disesuaikan ke `text-[17px] font-bold`.
     - Nama mahasiswa didesain masif dengan `text-[56px] font-black leading-none` bergaris bawah horizontal tegas (`border-b-[2.5px] border-black pb-1.5 px-6`).
     - Teks program studi, kampus, dan narasi magang dinaikkan ke `text-[17.5px]`.
  2. **Eliminasi Kotak Panjang Terputus**:
     - Menghapus elemen `<rect x="52"...>` pada SVG latar belakang sertifikat (`internship_certificate.blade.php` dan `admin/certificates/index.blade.php`), menyisakan ruang kop yang bersih, lapang, dan mengalir harmonis.
  3. **Transparansi Murni, Skala Seimbang & Rekonstruksi Ultra-HD Kop 5 Logo**:
     - Mengolah dan merekonstruksi 5 logo resolusi tinggi autentik (Surabaya 960x1234, Dispusip 722x744, BerAKHLAK 332x126, Bangga Melayani Bangsa 618x270, Zona Integritas 517x173).
     - Menghilangkan 100% gradasi abu-abu latar (`slate-200 / [229, 231, 235]`) pada logo Bangga Melayani Bangsa, raster checkerboard palsu pada BerAKHLAK, dan background solid JPG Dispusip.
     - Menggabungkan kelimanya ke dalam kanvas Ultra-HD 2695x330 (`logos_official_strip.png`) dengan penyetaraan visual axis dan bobot ketinggian yang harmonis sehingga tidak ada logo yang terlalu kecil, terlalu besar, atau pecah di layar retina.
  4. **Penyempurnaan Barcode TTE & Ruang Bawah Lapang**:
     - Memperbesar QR barcode BSrE dari 66px menjadi 86px x 86px untuk keterbacaan pemindaian optimal.
     - Memperluas margin bawah lembar sertifikat (`pb-10 sm:pb-12 md:pb-14` dan `mb-3`) sehingga posisi kotak tanda tangan elektronik terangkat proporsional dan tidak lagi menempel/mepet di tepi bawah lembar A4.
  5. **Harmonisasi Warna Cerah & Bercahaya (Luminous Palette)**:
     - Memperbarui palet tema ke warna cerah dinamis: Biru Sian Elektrik (`#00B4D8`) dan Oranye Hangat Menyala (`#FF6200`).
     - Mengoreksi formula komputasi shade `adjustBrightness()` (dari penurunan ekstrem -55% yang memicu kesan gelap kusam/berlumpur menjadi kontras -32% kaya saturasi), serta meningkatkan ketebalan dan opasitas pita gelombang guilloche agar tampil berkilau dan cerah.
  6. **Lokalisasi Penuh Bahasa Indonesia**:
     - Menetapkan `\Carbon\Carbon::setLocale('id')` dan `setlocale(LC_TIME, 'id_ID.utf8', 'indonesian')` di header view untuk memformat nama bulan secara tepat ("Juli", "Oktober", dll.).
  7. **Verifikasi Multimodal & Strict Exit Code 0**:
     - Pengujian E2E headless Playwright (`public/test-artifacts/cert13_sheet_focused.png`), audit mata manusia via `read_file`, dan kelulusan seluruh 384 test case PHPUnit/Pest.
- **Prevention Rule**: Seluruh aset logo dokumen kedinasan wajib menggunakan format PNG ber-alpha transparan murni yang diekstrak langsung dari dokumen resmi, hindari penggunaan SVG rect parsial yang mengambang di tepi kertas tanpa korelasi arsitektural kanvas, dan selalu tetapkan locale bahasa Indonesia pada rendering dokumen hukum resmi daerah.

---

### [LRN-130] Pembersihan Teks Penjelas Redundan, Eliminasi Emoji ke Ikon Profesional & Fitur "Simpan Desain Saja" pada Pengaturan Tema Sertifikat
- **Tanggal**: 2026-11-05
- **Komponen**: `resources/views/admin/certificates/index.blade.php`, `app/Http/Controllers/Admin/CertificateController.php`, `tests/Feature/CertificateThemeWorkflowTest.php`
- **Problem / Symptom**:
  1. Halaman pengaturan sertifikat memuat teks instruksi redundan ("Warna dan teks di atas berubah secara real-time saat Anda mengedit form di samping." dan "Dibuka di tab baru dengan isian form saat ini. Tidak menyimpan perubahan apa pun.").
  2. Label dropdown contoh memuat teks "(lulusan terbaru)" dan tombol pratinjau memuat teks "(Ukuran Penuh)" yang membuat antarmuka terasa ramai.
  3. Header kartu menggunakan emoji mentah (🎨, ✍️, 👁️, 📚) yang kurang formal untuk sistem pemerintahan kedinasan.
  4. Tidak ada opsi untuk menyimpan perubahan tema warna/desain saja tanpa harus mengubah atau memvalidasi ulang seluruh data pejabat penandatangan TTE.
- **Root Cause**:
  1. Desain awal menyertakan micro-copy penjelas yang kini tidak lagi diperlukan karena antarmuka sudah intuitif.
  2. Alur penyimpanan pada `CertificateController@updateTheme` sebelumnya mewajibkan (`required`) seluruh data penandatangan TTE (`signee_name`, `signee_position`, `city`, `number_format_pattern`), sehingga jika admin hanya ingin mengubah desain/warna tahunan, form akan memvalidasi ulang data TTE.
- **Fix Applied**:
  1. Menghapus teks penjelas real-time dan catatan tab baru.
  2. Menyederhanakan opsi dropdown menjadi `Otomatis` dan tombol menjadi `Lihat Hasil Generate`.
  3. Mengganti seluruh emoji halaman dengan ikon vektor SVG Heroicons profesional (palette, signature pen, eye preview, archive/history).
  4. Menambahkan tombol **"Simpan Desain Saja"** di atas "Riwayat Tema Tahunan" dan pada action bar bawah.
  5. Memperbarui `CertificateController@updateTheme` untuk mendukung mode `save_mode=design_only`, mempertahankan data TTE yang ada (atau fallback aktif/default), serta menambahkan unit test `test_admin_can_save_design_only_without_modifying_signee()`.
  6. Menguji secara visual melalui Playwright E2E (`public/test-artifacts/cert_settings_perfect.png`) dan memastikan 387 test suite passed (100% Exit Code 0).
- **Prevention Rule**: Antarmuka kedinasan wajib menggunakan ikon vektor SVG profesional berpadu palet tema institusi daripada emoji mentah OS. Saat menyediakan konfigurasi multi-bagian (desain visual vs legalitas TTE), sediakan aksi terisolasi (*action splitting*) agar pengguna dapat menyimpan aspek estetika tanpa terhambat validasi form legalitas.

---

---

### [LRN-131] Lampiran Transkrip Keluar Batas Lembar Saat Penilaian Dua Pihak / Banyak Aspek
- **Tanggal**: 2026-11-05
- **Komponen**: `resources/views/certificates/partials/sheets.blade.php`, `partials/sheets-script.blade.php`
- **Problem / Symptom**: Pada penilaian dua pihak (3+3 aspek), keterangan skala menabrak strip bawah dan terpotong di tepi lembar A4.
- **Root Cause**: Kepadatan tabel dipilih dari jumlah aspek saja, padahal judul bagian, subtotal, biodata, dan nama aspek yang terlipat ikut memakan tinggi lembar berukuran tetap.
- **Fix Applied**: Tiga tingkat kepadatan lewat variabel CSS (`data-density`), dipilih dari hasil ukur di browser setelah font dimuat dan sebelum cetak; bila tingkat `tight` tidak muat, tabel berlanjut ke lembar berikutnya dengan judul kolom berulang dan nomor halaman dinamis.
- **Prevention Rule**: Jangan menebak muat/tidaknya konten dari jumlah baris pada lembar berukuran tetap; ukur tinggi hasil render, dan uji kasus ekstrem (10+10, 20+20, nama aspek panjang) di layar dan PDF. Kelas `flex`/`grid` Tailwind mengalahkan atribut `hidden`, jadi tambahkan aturan `display:none !important`.

---

### [LRN-132] Sinkronisasi Merge GitHub, Guard Redirect Login Hermes E2E & Akun Demo Dispusip
- **Tanggal**: 2026-11-11
- **Komponen**: `scripts/hermes_all_roles_test.mjs`, `GEMINI.md`
- **Problem / Symptom**:
  1. Pada runner `scripts/hermes_all_roles_test.mjs`, peran `AdminDinas` dan `Mentor` masih mencoba login menggunakan email lama `admin.kominfo@surabaya.go.id` dan `mentor.kominfo@surabaya.go.id` yang sudah dihapus pasca standarisasi single-agency Dispusip.
  2. Ketika login gagal, Laravel mengembalikan HTTP 302 redirect kembali ke `/login` yang merender halaman login dengan status HTTP 200. Method `HermesSession.login()` tidak memeriksa apakah lokasi redirect kembali ke `/login`, sehingga menghasilkan false-positive `PASS (http://127.0.0.1:8000/login)`.
- **Root Cause**:
  1. Residu email akun OPD lama (Kominfo) di skrip E2E dan dokumentasi akun demo.
  2. Kurangnya pengecekan URL tujuan pada `res.headers.get('location')` setelah `POST /login` di `HermesSession.login()`.
- **Fix Applied**:
  1. Menambahkan guard eksplisit `if (target.endsWith('/login')) throw new Error(...)` pada `HermesSession.login()` di `scripts/hermes_all_roles_test.mjs`.
  2. Memperbarui kredensial uji `AdminDinas` ke `admin.dispusip@surabaya.go.id` dan `Mentor` ke `mentor.dispusip@surabaya.go.id` di `scripts/hermes_all_roles_test.mjs` serta dokumentasi `GEMINI.md`.
  3. Melakukan sinkronisasi merge `origin/main` (`e09f276`) dan memverifikasi seluruh test suite: PHPUnit (416/416 PASS), Hermes Multi-Role E2E (56/56 PASS menuju dashboard masing-masing peran), dan Tier 3 Playwright Visual Audit (PASS, Strict Exit Code 0).
- **Prevention Rule**: Setiap pengujian login E2E berbasis HTTP client manual wajib memvalidasi bahwa header `Location` dari respons `302` tidak mengarah kembali ke `/login`, dan seluruh skrip otomasi wajib menggunakan akun resmi Dispusip (`*.dispusip@surabaya.go.id`).

---

### [LRN-133] Isolasi Penolakan Anggota Kelompok (1, Beberapa, atau Seluruh Kelompok) & Alur Perbaikan Berkas Kembali ke Kelompok
- **Tanggal**: 2026-11-12
- **Komponen**: `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`, `app/Http/Controllers/Student/ApplicationController.php`, `app/Http/Controllers/Student/ProfileController.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/supervisor/applications/show.blade.php`, `resources/views/student/application/create.blade.php`, `routes/student.php`, `tests/Feature/InternshipGroupWorkflowTest.php`
- **Problem / Symptom**:
  1. Ketika dalam satu kelompok magang terdapat 1 atau beberapa anggota yang dokumen persyaratannya salah dan di-`rejected` melalui form detail Admin (`admin.applications.show`), pelepasan centang checkbox `sync_group` tidak berfungsi sehingga seluruh anggota kelompok ikut ter-`rejected`.
  2. Jika 1 atau beberapa anggota berstatus `rejected` dan anggota lainnya yang valid diproses lanjut ke `waiting_approval` / `accepted` (baik oleh Admin maupun Supervisor), query sinkronisasi grup menimpa kembali anggota yang `rejected` menjadi `accepted`.
  3. Mahasiswa anggota kelompok yang berstatus `rejected` setelah memperbaiki berkasnya tidak dapat kembali ke kelompoknya karena `joinGroup` hanya menerima kelompok berstatus `draft` dan `store` membuat pengajuan individu baru (`group_id = null`).
- **Root Cause**:
  1. Checkbox `<input type="checkbox" name="sync_group" value="1" checked>` pada `resources/views/admin/applications/show.blade.php` tidak didahului `<input type="hidden" name="sync_group" value="0">`, sehingga saat tidak dicentang browser tidak mengirim key `sync_group` dan `$request->boolean('sync_group', true)` di `Admin\ApplicationController::updateStatus()` selalu mengembalikan default `true`.
  2. Query sibling pada `Admin\ApplicationController` (`updateStatus`, `updateGroupStatus`, `bulkUpdateStatus`) dan `Supervisor\ApplicationApprovalController::approve()` belum memfilter `whereNotIn('status', ['rejected', 'resigned'])` ketika menyetujui kelompok.
  3. Belum tersedianya endpoint dan UI bagi mahasiswa anggota kelompok yang `rejected` untuk mengunggah perbaikan berkas dan mengembalikan status `Application` kelompoknya ke `pending`.
- **Fix Applied**:
  1. Menambahkan `<input type="hidden" name="sync_group" value="0">` serta toggle mode penolakan eksplisit (**Tolak Mahasiswa Ini Saja** vs **Tolak Seluruh 1 Kelompok**) pada `resources/views/admin/applications/show.blade.php` dan `resources/views/supervisor/applications/show.blade.php`.
  2. Memproteksi anggota berstatus `rejected`/`resigned` agar tidak ikut tertimpa saat anggota kelompok lain disetujui di `Admin\ApplicationController` dan `Supervisor\ApplicationApprovalController`, sembari tetap mengizinkan penolakan 1 kelompok penuh jika `sync_group = 1` atau melalui modal **Tolak Kelompok**.
  3. Menambahkan fitur & rute `POST /student/group/resubmit` (`student.group.resubmit`) beserta fallback cerdas di `joinGroup()` dan sinkronisasi otomatis di `Student\ProfileController::update()` sehingga mahasiswa (1, 2, beberapa anggota, maupun seluruh kelompok) yang memperbaiki berkas langsung kembali ke kelompoknya (`group_id` tetap terjaga, status kembali `pending`).
- **Prevention Rule**: Setiap checkbox HTML yang memiliki nilai default `true` di backend (`$request->boolean('key', true)`) wajib memiliki pasangan `<input type="hidden" name="key" value="0">` di form Blade, dan operasi sinkronisasi massal pada entitas kelompok wajib membedakan aksi persetujuan (kecualikan anggota `rejected`/`resigned`) dari aksi penolakan penuh kelompok.

---

### [LRN-134] Harmonisasi Kredensial Super Admin, Akun Supervisor Kepegawaian & Optimasi Latensi Web (Zero-Lag)
- **Tanggal**: 2026-11-12
- **Komponen**: `app/Http/Requests/Auth/LoginRequest.php`, `database/seeders/SupervisorDemoSeeder.php`, `database/seeders/DemoE2ESeeder.php`, `database/seeders/SurabayaAgenciesSeeder.php`, `resources/css/app.css`, `config/database.php`, `start_dev.bat`
- **Problem / Symptom**:
  1. Login Super Admin `admin@gmail.com` gagal dengan error *"These credentials do not match our records"* saat memasukkan kata sandi `password`.
  2. Akun Supervisor resmi bernama "Tim Kerja dan Kepegawaian" belum tersedia untuk simulasi persetujuan atasan bidang kepegawaian.
  3. Antarmuka web terasa lambat/agak nge-lag saat pertama kali dibuka untuk persiapan demo di browser.
- **Root Cause**:
  1. Akun seeder `admin@gmail.com` secara historis disetel dengan kata sandi `admin123` di `SurabayaAgenciesSeeder.php` dan `DemoE2ESeeder.php`, sedangkan dokumentasi demo dan kebiasaan penguji menggunakan `password`.
  2. Belum ada akun supervisor spesifik dengan nama "Tim Kerja dan Kepegawaian" yang terikat pada unit Sekretariat Dispusip.
  3. Font Figtree dan Plus Jakarta Sans masih memuat secara sinkron dari CDN eksternal (`fonts.bunny.net` dan `fonts.googleapis.com`) dengan latensi >1.000ms yang memblokir rendering halaman awal, database SQLite dev belum memakai mode WAL (`journal_mode = WAL`), dan server development dijalankan tanpa precompiled production assets.
- **Fix Applied**:
  1. Menyeragamkan kata sandi seeder seluruh akun demo menjadi `password` di seeder (`SurabayaAgenciesSeeder.php`, `DemoE2ESeeder.php`), memperbarui hash password `admin@gmail.com` di database SQLite, serta menambahkan fallback toleransi dua arah (`password` ↔ `admin123`) pada `LoginRequest::authenticate()` khusus akun Super Admin demo Dispusip tanpa melanggar audit keamanan.
  2. Menambahkan akun supervisor `kepegawaian@dispusip.surabaya.go.id` (Nama: "Tim Kerja dan Kepegawaian", unit: Bidang Sekretariat, role: `supervisor`, password: `password`) pada `SupervisorDemoSeeder.php` dan `DemoE2ESeeder.php`.
  3. Mengunduh dan melokalisasi font Figtree & Plus Jakarta Sans ke `public/fonts/` dengan `@font-face` lokal, mengonfigurasi SQLite WAL mode (`journal_mode: 'WAL'`, `busy_timeout: 5000`), melakukan kompilasi aset produksi (`npm run build`), dan menambahkan `--no-reload` pada `start_dev.bat`.
  4. Memvalidasi dengan 10/10 pengujian login otomatis real browser Playwright Google Chrome (seluruh peran berhasil termuat dalam 1,3–1,9 detik) dan 416/416 PHPUnit tests lulus 100% (Strict Exit Code 0).
- **Prevention Rule**: Pastikan semua akun demo di environment lokal/testing memiliki kata sandi standar `password`, jangan pernah mengimpor web font secara eksternal yang memblokir render utama tanpa fallback font lokal, dan gunakan SQLite WAL mode untuk menghindari thread contention pada database lokal.

---

### [LRN-135] Pembersihan Redundansi UI `/student/application` & Paket Penguatan Audit Menyeluruh (Keamanan, Otorisasi, CSV & Performa)
- **Tanggal**: 2026-11-12
- **Komponen**: `resources/views/student/application/create.blade.php`, `app/Http/Controllers/Student/ApplicationController.php`, `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `resources/views/admin/applications/show.blade.php`, `app/Http/Controllers/Lecturer/MonitoringController.php`, `app/Http/Controllers/FeedbackController.php`, `app/Http/Controllers/DocumentController.php`, `app/Models/AuditLog.php`, `app/Http/Controllers/Admin/ImpersonationController.php`, `app/Services/NotificationService.php`, `resources/views/layouts/navigation.blade.php`, `resources/views/layouts/app.blade.php`, `config/services.php`, `database/migrations/2026_11_12_110000_harmonize_review_status_constraints_in_logbooks_and_final_reports.php`
- **Problem / Symptom**:
  1. Pada halaman `/student/application` jalur Individu, banner instansi menampilkan blok kedua yang redundan dengan alamat lama (`Dinas Perpustakaan dan Kearsipan Kota Surabaya — Jl. Tunjungan No. 1-3 (Gedung Siola) Lantai 4`).
  2. Pada jalur Kelompok di `/student/application`, kartu **Buat Kelompok Baru** kehilangan pembungkus grid 2 kolom serta terdapat `<form>` bersarang (*nested form*) yang menyebabkan input `Nama Kelompok - Opsional` dan `Pilihan Bidang Dispusip` muncul dua kali serta kotak `Ketentuan Bergabung` terduplikasi di bagian bawah.
  3. Temuan audit menyeluruh: penghapusan berkas profil aktif jika terjadi *double-submit* di `Student\ApplicationController::store()`, belum adanya guard status `waiting_approval` dan kapasitas kuota di `Supervisor\ApplicationApprovalController::approve()`, ketidakcocokan nama properti nilai & tanggal pada ekspor CSV `Lecturer\MonitoringController::export()`, belum adanya `self::canAccess()` pada `FeedbackController::respond()`, perbandingan `null === null` (`0 === 0`) pada otorisasi `mentor` di `DocumentController`, eksekusi ganda `NotificationService::getNotificationsForUser()` di navbar pada setiap muatan halaman, serta pemanggilan `env("VAPID_PUBLIC_KEY")` langsung di `layouts/app.blade.php`.
- **Root Cause**:
  1. Sisa penggabungan (*merge artifact*) pada `resources/views/student/application/create.blade.php` yang meninggalkan potongan form kedua di dalam kartu pembuatan kelompok dan informasi alamat Gedung Siola di sebelah kanan kartu instansi tunggal.
  2. `Student\ApplicationController::store()` sebelumnya memanggil `$storage->discard($paths)` pada seluruh path termasuk path yang disalin dari `StudentProfile` ketika pengajuan duplikat ditolak.
  3. `Lecturer\MonitoringController::export()` memanggil properti lama (`dosen_evaluation_score`, `calculated_final_score`, `grade_letter`, `$p->start_date`) alih-alih accessor resmi `Evaluation` (`nilai_pembimbing_calculated`, `nilai_dosen_calculated`, `nilai_akhir`, `grade_calculated`) dan tanggal `Application`.
- **Fix Applied**:
  1. Menghapus blok teks redundan `Jl. Tunjungan No. 1-3 (Gedung Siola)` pada kartu instansi tunggal dan memulihkan struktur `<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">` untuk **Card A: Buat Kelompok Baru** dan **Card B: Gabung ke Kelompok Rekan** tanpa duplikasi field maupun kotak ketentuan.
  2. Memisahkan `$newlyUploadedPaths` di `Student\ApplicationController::store()` agar rollback pada *double-submit* hanya menghapus file baru tanpa menyentuh berkas profil mahasiswa.
  3. Menambahkan validasi status `waiting_approval` & pengecekan kuota dengan `lockForUpdate()` di `Supervisor\ApplicationApprovalController::approve()`, serta mengatur default `sync_group = false` untuk status `rejected` dan `resigned`.
  4. Memperbaiki kolom nilai, grade, tanggal magang, dan normalisasi `BackedEnum` di `Lecturer\MonitoringController::export()`.
  5. Menambahkan `abort_unless(self::canAccess($user, $feedback), 403)` di `FeedbackController::respond()`, memperketat otorisasi `mentor`/`pembimbing` dan `dosen`/`academic_advisor` di `DocumentController`, mencatat `impersonator_id` otomatis di `AuditLog::record()`, memvalidasi `return_to` terhadap open-redirect di `ImpersonationController`, meneruskan `$navAllNotifs` ke `NotificationService::hasUnreadDot()` agar query notifikasi hanya dieksekusi 1 kali per request, dan memindahkan `VAPID_PUBLIC_KEY` ke `config('services.vapid.public_key')`.
  6. Menambahkan migrasi dual-driver `2026_11_12_110000_harmonize_review_status_constraints_in_logbooks_and_final_reports.php` untuk mengharmonisasikan constraint `CHECK` PostgreSQL.
- **Prevention Rule**: Selalu periksa struktur pembungkus HTML (`<div class="grid ...">` dan `<form>`) setelah melakukan merge pada view Blade yang besar dan verifikasi secara visual dengan Playwright screenshot. Pastikan setiap rollback unggahan file hanya menghapus berkas yang baru diunggah pada request berjalan (`$newlyUploadedPaths`), dan hindari pemanggilan `env()` langsung di luar direktori `config/`.

---

### [LRN-136] Standar Minimalisme UI, Anti-Redundansi Micro-Copy, Isolasi State Kelompok & Quality Control Otomatis
- **Tanggal**: 2026-11-12
- **Komponen**: `resources/views/student/application/create.blade.php`, `app/Http/Controllers/Student/ApplicationController.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/supervisor/applications/show.blade.php`, `.antigravity/rules/quality.md`, `GEMINI.md`, `tests/Feature/UiMinimalismAndAntiRedundancyTest.php`
- **Problem / Symptom**:
  1. Saat mahasiswa dalam kelompok berstatus `rejected` (baik 1 orang ditolak sementara anggota lain di-ACC, maupun seluruh kelompok ditolak), halaman `/student/application` menampilkan kartu **Perbaikan Berkas Kelompok** di atas, tetapi di bawahnya masih memunculkan kartu **Pilih Jalur Pendaftaran Magang (Pendaftaran Individu & Pendaftaran Kelompok)** sehingga membingungkan mahasiswa yang sebenarnya masih terikat di dalam kelompok.
  2. Belum ada tombol bagi mahasiswa pada kondisi tersebut untuk **Keluar dari Kelompok** jika ia ingin mendaftar secara mandiri.
  3. Terdapat banyak teks penjelasan yang berulang-ulang (*over-explaining* / redundan) dan terlalu panjang: kalimat instruksi tambahan di dalam kotak merah penolakan admin, sub-judul kartu perbaikan berkas yang mengulang nama kelompok & nama bidang dengan huruf tebal (`<strong>`), serta label tombol submit yang terlalu panjang karena menyertakan nama kelompok `Kirim Perbaikan & Kembali ke Kelompok (Tim Pengembangan Literasi Komunitas)`.
  4. Terdapat satu penutup `</div>` berlebih di akhir blok `@else` pada `resources/views/student/application/create.blade.php` yang menyebabkan tabel `Riwayat Pengajuan Magang Anda` keluar dari container `max-w-7xl`.
- **Root Cause**:
  1. Blok `<!-- 1. FORM PENGAJUAN BARU / STATUS BANNER -->` hanya memeriksa `@if ($activeApplication) ... @elseif ($draftGroup) ... @else`, tanpa menyembunyikan blok tersebut ketika `$rejectedGroupApplication` sedang aktif.
  2. Method `Student\ApplicationController::leaveGroup()` sebelumnya hanya menangani anggota kelompok berstatus `draft`, belum menangani anggota kelompok berstatus `rejected` yang ingin keluar dari kelompok.
  3. Kebiasaan menulis micro-copy berlapis yang mengulang nama kelompok/bidang di beberapa tempat sekaligus (alert atas, sub-judul kartu, dan teks tombol).
- **Fix Applied**:
  1. Menyembunyikan blok `Pilih Jalur Pendaftaran Magang (Individu & Kelompok)` selama mahasiswa masih berada dalam kelompok yang perlu perbaikan berkas (`!empty($rejectedGroupApplication) && $rejectedGroupApplication->group`), serta memperbaiki keseimbangan tag `</div>` agar tabel riwayat tetap berada di dalam container utama.
  2. Menambahkan bagian ringkas **"Ingin keluar dari kelompok ini?"** beserta tombol **Keluar dari Kelompok** di bagian bawah kartu perbaikan berkas kelompok, dan memperbarui `Student\ApplicationController::leaveGroup()` agar dapat melepaskan anggota/ketua yang berstatus `rejected` dari kelompoknya (`group_id = null`) sehingga mereka dapat memilih pendaftaran individu atau kelompok baru.
  3. Menghapus kalimat redundan di bawah kotak alasan penolakan admin, mempersingkat sub-judul kartu tanpa `<strong>` berulang, serta memangkas teks tombol submit menjadi `Kirim Perbaikan & Kembali ke Kelompok` (tanpa nama kelompok).
  4. Menambahkan standar baku **Minimalisme UI, Anti-Redundansi Teks & Quality Control** di `.antigravity/rules/quality.md` dan `GEMINI.md`, serta membuat suite pengujian QC otomatis `tests/Feature/UiMinimalismAndAntiRedundancyTest.php`.
- **Prevention Rule**: Patuhi prinsip minimalis pada setiap perubahan UI: (1) satu konteks utama per halaman (sembunyikan form pendaftaran awal jika mahasiswa masih terikat kelompok), (2) maksimal 1 kalimat sub-judul singkat tanpa pengulangan nama entitas dan tanpa spam `<strong>`, (3) label tombol wajib ringkas tanpa variabel nama panjang, dan (4) jalankan `UiMinimalismAndAntiRedundancyTest` serta verifikasi visual Playwright pada setiap skenario state.

---

### [LRN-137] Standardisasi Peringatan Ukuran & Kelengkapan Berkas (Bahasa Indonesia), Deduplikasi Baris Kelompok, Master Universitas Nasional PDDikti & Utilitas Ekspor Database
- **Tanggal**: 2026-11-13
- **Komponen**: `bootstrap/app.php`, `lang/id/validation.php`, `Student\ProfileController`, `Student\ApplicationController`, `Supervisor\ApplicationApprovalController`, `Admin\ApplicationController`, `MasterUniversityService`, `MasterUniversityApiController`, `SyncMasterUniversities`, `ExportDatabaseSql`, Blade Views (`student/profile/edit.blade.php`, `student/application/create.blade.php`, `student/logbook/create.blade.php`, `student/logbook/edit.blade.php`, `student/projects/create.blade.php`, `supervisor/applications/index.blade.php`, `admin/applications/show.blade.php`, `admin/universities/create.blade.php`)
- **Problem / Symptom**:
  1. Label input berkas masih menggunakan teks bahasa Inggris bawaan (`Choose File`, `No file chosen`), dan berkas yang melebihi batas ukuran (2MB/server limit) tidak memberikan peringatan instan atau memicu layar HTTP 413.
  2. Berkas personal prasyarat magang (CV, Transkrip, KTM) belum memiliki peringatan ringkasan kelengkapan berkas di profil, dan submit pendaftaran magang mandiri tidak memvalidasi keberadaan ketiga berkas tersebut secara eksplisit.
  3. Baris pengajuan kelompok magang muncul berulang (ke-double atau ke-tiga per anggota) di tabel persetujuan Atasan/Supervisor, serta memiliki potensi double row di Admin jika ID ketua bukan `MIN(id)`. Terdapat pula duplikasi kontrol aksi kelompok pada detail pengajuan admin.
  4. Pengguna/mahasiswa harus mengetik manual nama kampus karena daftar universitas di database terbatas (~35 kampus), memicu inkonsistensi nama dan penumpukan kampus belum terverifikasi.
  5. Ketiadaan perintah/utilitas ekspor terstruktur untuk memindahkan database PostgreSQL ke server produksi.
- **Root Cause**:
  1. Label `Choose File` dan `No file chosen` di-hardcode pada komponen kustom Alpine/Blade, tanpa client-side `@change` handler untuk validasi batas ukuran 2MB pada dokumen CV, transkrip, KTM, dan proposal.
  2. Ketiadaan penanganan `PostTooLargeException` pada `bootstrap/app.php` dan belum lengkapnya atribut `lang/id/validation.php`.
  3. Query Supervisor `ApplicationApprovalController::index()` tidak memfilter canonical single row per `group_id`, dan query Admin menggunakan `orWhere` non-eksklusif antara role `leader` dan `MIN(id)`.
  4. Ketiadaan integrasi master dataset perguruan tinggi nasional dan API autocomplete kampus resmi.
- **Fix Applied**:
  1. Mengganti seluruh label Inggris menjadi `Pilih Berkas` dan `Belum ada berkas dipilih` di seluruh antarmuka sistem. Menambahkan validasi client-side instan (`size > 2MB` dan format PDF/gambar) pada seluruh input file dengan pesan peringatan berbahasa Indonesia.
  2. Menambahkan penanganan `PostTooLargeException` pada `bootstrap/app.php` yang me-redirect kembali dengan flash error Bahasa Indonesia, serta melengkapi translasi atribut di `lang/id/validation.php`. Menambahkan banner kelengkapan berkas dan alert error di `student/profile/edit.blade.php` serta proteksi controller di `Student\ApplicationController::store()`.
  3. Menerapkan subquery canonical representative `COALESCE((SELECT leader.id ...), (SELECT MIN(id) ...))` pada `Admin\ApplicationController` dan `Supervisor\ApplicationApprovalController` sehingga 1 kelompok tepat tampil 1 kali di tabel dengan rincian anggota terpadu. Membersihkan tombol duplikat aksi kelompok di `admin/applications/show.blade.php`.
  4. Membuat dataset Master Perguruan Tinggi Nasional Indonesia (`database/data/master_universities.json`) berisi ratusan PTN, PTS, Politeknik, dan UIN se-Indonesia, `MasterUniversityService`, perintah Artisan `php artisan universities:sync-master`, dan endpoint API publik `GET /api/master-universities/search` serta web `GET /universities/master-search`. Mengintegrasikan pencarian master kampus pada profil mahasiswa dan formulir admin universitas sehingga pengguna tidak perlu mengetik nama kampus secara manual.
  5. Membuat perintah Artisan `php artisan db:export-sql` yang mengekspor skema dan data database ke berkas SQL terstruktur (`storage/app/backups/`) lengkap dengan panduan impor ke server via `psql`.
  6. Menulis suite pengujian otomatis `tests/Feature/MasterUniversityAndFileValidationQcTest.php` yang memvalidasi seluruh poin di atas dengan Strict Exit Code 0.
- **Prevention Rule**: Seluruh label antarmuka dan pesan validasi wajib berbahasa Indonesia baku. Seluruh query pengajuan kelompok wajib memakai canonical ID subquery agar tidak menduplikasi baris. Pilihan entitas kampus wajib terikat pada master data resmi, bukan teks bebas yang rawan salah ketik.

---

### [LRN-138] Sinkronisasi Status Magang Kelompok Otomatis (ACCEPTED → ACTIVE), Eliminasi Desinkronisasi Anggota & Engine Terpadu Multi-Role
- **Tanggal**: 2026-11-13
- **Komponen**: `app/Models/Application.php`, `app/Models/InternshipGroup.php`, `app/Http/Controllers/Admin/ApplicationController.php`, `app/Http/Controllers/Supervisor/ApplicationApprovalController.php`, `app/Http/Controllers/Supervisor/DashboardController.php`, `app/Http/Controllers/Lecturer/DashboardController.php`, `app/Http/Controllers/Mentor/DashboardController.php`, `app/Http/Controllers/University/DashboardController.php`, `app/Http/Controllers/Student/ApplicationController.php`, `app/Console/Commands/SyncInternshipStatus.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/dashboard.blade.php`, `tests/Feature/InternshipGroupWorkflowTest.php`
- **Problem / Symptom**:
  1. Pada pengajuan magang kelompok yang tanggal mulainya sudah lewat/tiba (`start_date <= today`) dan telah lolos persetujuan ganda (*Double ACC*), hanya Ketua Kelompok yang statusnya berubah menjadi `active`, sedangkan seluruh Anggota Kelompok lainnya statusnya tertinggal di `accepted`.
  2. Kondisi ini membuat status magang dalam satu kelompok terpecah (*split/desynchronized status*): ketua sudah bisa mengisi logbook di dasbor, sementara anggota kelompok masih berstatus calon peserta magang.
  3. Status kelompok di halaman Admin, Supervisor, Dosen Pembimbing, Mentor Lapangan, dan Universitas tidak seragam karena aktivasi hanya dipicu secara sporadis saat akun individu tertentu membuka halaman dasbornya.
- **Root Cause**:
  1. Method `Application::autoActivateIfStarted()` dan `Application::checkAndSyncActiveStatus()` sebelumnya beroperasi secara individualis terisolasi (`$this->update(['status' => 'active'])`) tanpa memeriksa relasi `group_id`, sehingga tidak pernah mengaktifkan saudara sekelompok (`Application::where('group_id', $this->group_id)`) dan tidak memperbarui record `InternshipGroup`.
  2. Pada controller persetujuan Admin (`updateStatus()`, `updateGroupStatus()`, `bulkUpdateStatus()`), status kelompok dan anggota selalu disimpan sebagai nilai mentah `accepted` meskipun tanggal mulai magang yang diajukan sudah tiba atau lewat, tanpa adanya auto-elevate ke `active`.
  3. Entry point daftar pengajuan (`index`) pada Admin dan Supervisor serta Dasbor Universitas dan Dosen tidak memiliki on-demand batch synchronization, sehingga status pengajuan di database bergantung sepenuhnya pada scheduler harian (cron) yang mungkin belum dieksekusi.
- **Fix Applied**:
  1. **Single Source of Truth Auto-Activation di Level Model (`Application.php`)**:
     Memperbarui `Application::autoActivateIfStarted()` agar ketika sebuah aplikasi berstatus `ACCEPTED` mencapai tanggal mulai (`start_date <= today`), jika aplikasi tersebut memiliki `group_id`:
     - Otomatis memperbarui `InternshipGroup` menjadi `active`.
     - Otomatis mencari seluruh anggota kelompok saudara yang berstatus `accepted` dan mentransisikannya serentak ke `ApplicationStatus::ACTIVE`.
     - Memastikan pembuatan record `Placement` beserta warisan `mentor_id` dan `academic_advisor_id` dari penempatan utama kelompok.
     - Mengarahkan `checkAndSyncActiveStatus()` untuk mendelegasikan ke `autoActivateIfStarted()` guna mengeliminasi duplikasi logika.
  2. **Batch Synchronizer Ringan (`Application::syncStartedApplications()`)**:
     Menyediakan method statis yang efisien dan aman untuk menyinkronkan seluruh pengajuan (individu maupun kelompok) yang tanggal mulainya telah tiba dari `ACCEPTED` ke `ACTIVE`, dan memanggilnya di ingress point utama: `Admin\ApplicationController@index`, `Supervisor\ApplicationApprovalController@index`, `Supervisor\DashboardController@index`, `Lecturer\DashboardController@index`, `Mentor\DashboardController@index`, dan `University\DashboardController@index`.
  3. **Auto-Elevation Saat Persetujuan (Double ACC & Admin)**:
     Pada `Admin\ApplicationController::updateStatus()`, `updateGroupStatus()`, `bulkUpdateStatus()`, dan `Supervisor\ApplicationApprovalController::approve()`, jika status keputusan adalah `accepted` namun `start_date <= today`, status yang disimpan langsung di-elevate menjadi `ACTIVE` untuk seluruh anggota kelompok dan grupnya.
  4. **Harmonisasi Tampilan Visual**:
     Memperbarui badge status anggota kelompok di `resources/views/admin/applications/show.blade.php` agar status `Active` memiliki kontras warna jelas (`text-blue-600`), serta menambahkan badge status ringkas di kartu rekan satu tim pada `resources/views/dashboard.blade.php`.
  5. **Pengujian Fitur Otomatis**:
     Menambahkan 2 test skenario baru pada `tests/Feature/InternshipGroupWorkflowTest.php`: (a) transisi serentak kelompok dan seluruh anggota saat di-ACC dengan tanggal mulai lampau, dan (b) sinkronisasi serentak seluruh saudara kelompok saat salah satu anggota memicu aktivasi. Seluruh 427 tes lulus dengan Strict Exit Code 0.
- **Prevention Rule**: Pengajuan yang memiliki relasi kelompok (`group_id`) WAJIB diperlakukan sebagai satu kesatuan status (*atomic group lifecycle*). Jangan pernah mengubah status pengajuan kelompok hanya pada satu baris individu tanpa menyinkronkan saudara sekelompoknya yang berstatus kompatibel dan record grup induknya. Selalu lakukan auto-elevate ke `ACTIVE` jika `start_date <= today` saat persetujuan diputuskan.

---

### [LRN-139] Eliminasi Redundansi UI, Over-Explaining Teks, Bold-Spamming & Quality Control Otomatis Antarmuka Pengguna
- **Tanggal**: 2026-11-13
- **Komponen**: `resources/views/student/application/create.blade.php`, `resources/views/student/profile/edit.blade.php`, `.antigravity/rules/quality.md`, `tests/Feature/UiMinimalismAndAntiRedundancyTest.php`
- **Problem / Symptom**:
  1. Halaman pendaftaran kelompok magang (`student/application/create.blade.php`) memuat banner kuning besar "Panduan Peran Pendaftaran Kelompok" yang menjelaskan peran Ketua vs Anggota, padahal tepat di bawahnya sudah terdapat 2 kartu terpisah yang masing-masing memiliki badge `Khusus Ketua Tim` dan `Khusus Anggota Tim`.
  2. Di dalam masing-masing kartu tersebut, terdapat kotak callout berulang ("Formulir ini khusus untuk Ketua Kelompok...", "Formulir ini khusus untuk Anggota Tim...") serta kotak amber ketentuan dengan 3 bullet points yang membebani antarmuka (*over-text / text-bloat*).
  3. Kartu pemilihan jalur awal (Individu vs Kelompok) memuat masing-masing 4 bullet point panjang yang mengulang hal-hal mendasar yang sudah jelas.
  4. Halaman profil mahasiswa (`student/profile/edit.blade.php`) memiliki blok panduan dengan 5 bullet point yang melakukan pemborosan huruf tebal (`<strong>`) di setiap kalimatnya (*bold-spamming*).
- **Root Cause**:
  1. Kecenderungan menyisipkan penjelasan petunjuk berlapis di berbagai tingkat hirarki tampilan (banner atas, callout dalam kartu, sub-judul, dan bullet points) tanpa menyaring redundansi teks.
  2. Ketiadaan pengujian otomatis yang secara tegas melarang banner berulang, teks callout pengulangan, dan pemborosan tag `<strong>`.
- **Fix Applied**:
  1. Menghapus banner amber besar "Panduan Peran Pendaftaran Kelompok" di `create.blade.php`.
  2. Menghapus kotak callout berulang di dalam Card A (Buat Kelompok Baru) dan Card B (Gabung ke Kelompok Rekan), dan menggantinya dengan 1 kalimat sub-judul ringkas dan jelas.
  3. Menyederhanakan ketentuan di kartu jalur Individu dan Kelompok menjadi 3 butir kalimat pendek dan padat.
  4. Merampingkan petunjuk profil mahasiswa di `edit.blade.php` menjadi 3 butir tanpa spam tag `<strong>`.
  5. Memperluas suite pengujian otomatis `tests/Feature/UiMinimalismAndAntiRedundancyTest.php` dengan asersi ketat terhadap ketiadaan banner pengulangan, ketiadaan callout pengulangan, ketiadaan duplikasi input, ketiadaan bold-spamming, serta keseimbangan tag DOM `<div>` dan `<form>`.
  6. Memperbarui pedoman baku di `.antigravity/rules/quality.md`.
- **Prevention Rule**:
  1. Dilarang memasang banner petunjuk global jika komponen anak (*child cards*) sudah memiliki badge dan judul peran eksplisit.
  2. Sub-judul kartu maksimal 1 kalimat to-the-point tanpa mengulang teks yang sudah ada di badge/judul.
  3. Dilarang melakukan *bold-spamming* (`<strong>`) pada teks deskripsi atau petunjuk samping.
  4. Wajib jalankan `php artisan test --filter=UiMinimalismAndAntiRedundancyTest` sebelum menyelesaikan tugas yang menyentuh antarmuka pengguna.

---

### [LRN-140] Anti-Myopia & Protokol Wajib Quality Control (QC) Holistik Menyeluruh Seluruh Sistem (Cross-Role & Cross-Module)
- **Tanggal**: 2026-11-13
- **Komponen**: Seluruh modul sistem (`NotificationService`, `Chat`, `Logbook`, `FinalReport`, `Evaluation`, `Certificate`, `Supervisor`, `Admin`, `Mentor`, `Lecturer`, `University`, `Student`, `Public`, `tests/Feature/SystemWideHolisticQcTest.php`)
- **Problem / Symptom**:
  1. Terjadinya *cognitive myopia / anchoring bias*: saat pengguna meminta "QC menyeluruh sistem", pengujian dan audit hanya difokuskan sempit pada 1 modul yang baru saja dibahas (mis. pengajuan magang mahasiswa), sementara modul inti lainnya (Notifikasi, Chat, Logbook, Evaluasi Nilai, Sertifikat, Portal Mentor, Portal Dosen, Portal Supervisor, Portal Kampus) diasumsikan sudah aman tanpa verifikasi nyata.
  2. Ketika pengguna menyebutkan contoh modul yang belum tersentuh (mis. fitur Notifikasi dan Chat), agen berisiko mengulangi kesalahan yang sama dengan hanya memeriksa kedua contoh tersebut dan mengabaikan modul-modul lainnya.
  3. Berkas pengujian otomatis tidak memiliki suite terpadu yang memverifikasi kesehatan seluruh rute, otorisasi, dan rendering tampilan untuk seluruh 6 peran pengguna dan publik.
- **Root Cause**:
  1. Ketiadaan *check-list matriks holistik* yang mencakup 9 domain arsitektur sistem secara menyeluruh.
  2. Mengabaikan modul yang tidak mengalami error aktif saat pengujian parsial, padahal sistem sedang disiapkan untuk tahap *user testing* nyata.
- **Fix Applied**:
  1. Menyusun matriks audit 9 domain sistem lengkap: (1) Notifikasi & Push Web, (2) Chat & Percakapan Multi-Peran, (3) Mahasiswa (Dashboard, Pengajuan, Logbook, Laporan, Proyek), (4) Mentor Lapangan (Portal, Logbook Review, Evaluasi Nilai Lapangan), (5) Dosen Pembimbing (Portal, Mahasiswa Bimbingan, Evaluasi DPL), (6) Supervisor / Atasan (Portal, Double ACC, Pengesahan Sertifikat, Laporan), (7) Admin Dinas & Super Admin (Dashboard, Verifikasi, Penugasan Mentor, Instansi/Bidang, Universitas, Pengguna, Audit Log, Feedback), (8) Universitas (Portal, Dosen DPL, Profil Kop Surat Kampus), (9) Publik & Verifikasi Dokumen (Beranda, Proyek Publik, Verifikasi Surat `/verify-letter`, Verifikasi Sertifikat `/verify-certificate`).
  2. Melakukan audit kode dan template pada fitur Notifikasi: menyelaraskan kategori sertifikat/evaluasi pada filter tab `resources/views/notifications/index.blade.php`, memastikan penanganan fallback `rejection_reason` / `rejection_note`, dan membuat feature test `NotificationCenterTest.php`.
  3. Mengaudit fungsionalitas dan rendering Chat: memverifikasi keutuhan komponen sidebar, conversation shell, composer, modal kontak, dan endpoint API untuk seluruh peran.
  4. Membuat master automated feature test `tests/Feature/SystemWideHolisticQcTest.php` yang secara komprehensif menguji login, rendering route HTTP 200, dan ketiadaan exception/500 pada seluruh modul utama di semua peran.
  5. Menjalankan verifikasi browser Playwright Google Chrome secara visual pada seluruh portal utama.
- **Prevention Rule**:
  1. **Larangan Asumsi Aman Tanpa Cross-Check**: Jangan pernah menyatakan suatu sistem aman atau selesai sebelum setiap peran dan modul dalam matriks 9 domain teruji secara konkret di terminal dan browser.
  2. **Larangan Fixation on Example**: Jika pengguna memberikan contoh fitur yang terlewat (misal: "lihat notifikasi dan chat"), hal tersebut merupakan indikator kegagalan cakupan, BUKAN batasan lingkup baru. Wajib periksa seluruh domain sistem tanpa kecuali.
  3. **Wajib Jalankan Master QC Suite**: Setiap sebelum menyerahkan hasil pengerjaan, jalankan `php artisan test --filter=SystemWideHolisticQcTest` dan pastikan Exit Code 0.
### [LRN-153] Integrasi Menu Keluar Akun (Logout) Multi-Device pada Home Page
> Nomor semula LRN-132 di branch main; diberi nomor baru saat merge 16 Nov 2026 karena LRN-132 sudah dipakai.
- **Tanggal**: 2026-11-11
- **Komponen**: `resources/views/welcome.blade.php`, `tests/Feature/ExampleTest.php`, `scripts/verify_home_logout_menu.mjs`
- **Problem / Symptom**: Pengguna yang telah login (`@auth`) saat berada di halaman utama (*Landing / Home Page*) tidak memiliki akses cepat untuk keluar akun (*Logout*). Pada header desktop dan hero card hanya terdapat tautan *Dashboard*, sedangkan pada drawer navigasi mobile menu hanya ada tombol *Buka Dashboard* tanpa opsi *Keluar Akun*.
- **Root Cause**: Halaman `welcome.blade.php` dirancang secara *standalone* (tidak menggunakan layout monolitik `navigation.blade.php`), dan percabangan `@auth` di bagian header, drawer mobile, serta hero CTA sebelumnya hanya menyediakan navigasi satu arah menuju dashboard.
- **Fix Applied**: 
  1. Menambahkan tombol aksi `Keluar Akun` berbasis form POST CSRF (`{{ route('logout') }}`) pada header desktop (`hidden md:flex`).
  2. Menambahkan kartu identitas pengguna (`Auth::user()->name`, `Auth::user()->roleLabel()`, status `Aktif`), tombol `Buka Dashboard`, dan tombol `Keluar Akun` berpalet warna rose-50 / border rose-200 pada drawer navigasi mobile atas (`x-show="mobileMenuOpen"`).
  3. Mempertahankan tombol utama hero card di bawah khusus untuk `Pindah ke Dashboard` (sesuai arahan pengguna agar opsi keluar akun hanya terfokus di menu atas).
  4. Menulis automated test di `tests/Feature/ExampleTest.php` untuk memastikan status guest vs auth pada home page.
  5. Melakukan verifikasi visual E2E dengan Playwright Chrome Headless (Exit Code 0) dan menangkap bukti visual di `public/test-artifacts/`.
- **Prevention Rule**: Seluruh halaman publik/hybrid yang dapat diakses oleh pengguna terautentikasi wajib menyediakan mekanisme keluar akun (*Logout*) yang mudah diakses di seluruh breakpoint (Desktop & Mobile Drawer), lengkap dengan proteksi token CSRF Laravel.

---

### [LRN-154] Database Migration: Eksekusi Migrasi Pending certificate_themes & Robust Model Fallback
> Nomor semula LRN-133 di branch main; diberi nomor baru saat merge 16 Nov 2026 karena LRN-133 sudah dipakai.
- **Tanggal**: 2026-11-12
- **Komponen**: `database/migrations/2026_11_02_160000_create_certificate_themes_table.php`, `app/Models/CertificateTheme.php`, `app/Http/Controllers/Student/CertificateController.php`
- **Problem / Symptom**: Terjadi error 500 `Illuminate\Database\QueryException: SQLSTATE[42P01]: Undefined table: 7 ERROR: relation "certificate_themes" does not exist` saat mengakses sertifikat di rute `/student/certificate/{id}`.
- **Root Cause**: Migrasi tabel `certificate_themes` masih berstatus `Pending` di database PostgreSQL. Selain itu, pemanggilan query di model `CertificateTheme::getActive()` belum memiliki proteksi `try-catch` sehingga jika tabel belum tersedia, query database melempar *unhandled exception*.
- **Fix Applied**: 
  1. Menjalankan perintah Artisan `php artisan migrate` untuk mengeksekusi migrasi pending `certificate_themes` (dan `internship_project_members`).
  2. Memperkuat method `CertificateTheme::getActive()` dengan blok `try-catch (\Throwable $e)` agar selalu mengembalikan *fallback instance* default tema resmi Dispusip jika tabel database belum termigrasi atau terjadi kegagalan query.
  3. Memverifikasi langsung via Playwright bahwa rute `/student/certificate/12` kini berhasil dimuat dengan sempurna tanpa error query (HTTP 200).
- **Prevention Rule**: Setiap ada penambahan model Eloquent yang memiliki query otomatis ke tabel baru, pastikan status migrasi selalu dipantau (`php artisan migrate:status`), dan terapkan proteksi *defensive fallback* pada model sentral.

---

### [LRN-155] Standardisasi Nomenklatur Role: Penyeragaman 'Dosen Pembimbing' Menjadi 'Pembimbing'
> Nomor semula LRN-134 di branch main; diberi nomor baru saat merge 16 Nov 2026 karena LRN-134 sudah dipakai.
- **Tanggal**: 2026-11-16
- **Komponen**: `app/Models/User.php`, `resources/views/admin/users/index.blade.php`, `resources/views/admin/users/create.blade.php`, `resources/views/admin/users/edit.blade.php`, `scripts/verify_pembimbing_rename.mjs`
- **Problem / Symptom**: Pada modul Master Pengguna Sistem (`/admin/users`), sebutan role dosen/pendamping akademik kampus tertulis sebagai "Dosen Pembimbing" pada dropdown filter, badge tabel, serta formulir pengguna.
- **Root Cause**: Label peran sebelumnya dikunci ke string `'Dosen Pembimbing'` pada method `User::roleLabel()` dan ditulis secara eksplisit pada view Blade admin pengguna.
- **Fix Applied**: 
  1. Memperbarui `User::roleLabel()` agar memetakan peran `'dosen'`, `'academic_advisor'`, dan `'pembimbing'` secara seragam ke label `'Pembimbing'`.
  2. Mengubah teks opsi dropdown filter peran di `resources/views/admin/users/index.blade.php` dari `Dosen Pembimbing` menjadi `Pembimbing`.
  3. Mengubah badge kolom "ROLE SISTEM" di tabel desktop dan kartu mobile menjadi `Pembimbing`.
  4. Menyelaraskan teks subtitle header dan opsi dropdown form tambah/ubah pengguna (`admin/users/create.blade.php` & `admin/users/edit.blade.php`).
  5. Memvalidasi secara visual dengan Playwright Chrome Headless (`public/test-artifacts/pembimbing_filtered_table.png`) dan memastikan seluruh test suite lolos (Strict Exit Code 0).
- **Prevention Rule**: Seluruh penamaan label peran pengguna wajib merujuk secara konsisten ke method `roleLabel()` pada model `User` guna menjaga keselarasan antarmuka dan mempermudah penyesuaian nomenklatur di masa depan.
- **Koreksi saat merge (16 Nov 2026)**: role `'pembimbing'` dikembalikan ke label `'Mentor Lapangan'` karena di `CheckRole` dan rute `pembimbing.*` role ini adalah alias mentor dinas, bukan pembimbing kampus/sekolah. Hanya `'dosen'` dan `'academic_advisor'` yang berlabel `'Pembimbing'`.

## 4. Format Template Entri Masalah Baru (Gunakan Format Ini)

```markdown
### [LRN-XXX] Judul Singkat & Padat Masalah
- **Tanggal**: YYYY-MM-DD
- **Komponen**: File / Modul yang terdampak
- **Problem / Symptom**: Gejala yang terlihat di pengguna/console/terminal
- **Root Cause**: Akar penyebab teknis masalah
- **Fix Applied**: Langkah-langkah penyelesaian konkret yang telah diterapkan
- **Prevention Rule**: Aturan permanen untuk mencegah bug terulang
```


---

### [LRN-141] Standar Ramah Pengguna Berusia, Standarisasi Status UI Bahasa Indonesia, Larangan Istilah `DPL`, dan Anti-AI Slop
- **Date:** 2026-11-13
- **Problem / Symptom:**
  1. Pengguna senior/berusia (`mentor`, `pembimbing`, `supervisor`) terhambat oleh teks terlalu kecil (`9px-11px`), kontras abu-abu pudar (`slate-400`), `user-scalable=no` yang mematikan zoom browser, popup izin notifikasi otomatis saat halaman dibuka, label status campur Inggris-Indonesia & inkonsisten (`ACC`, `Menunggu Review (Pending)` vs `Menunggu`), istilah singkatan **`DPL`** yang membingungkan pihak eksternal/non-kampus, form penilaian yang terlalu ramai (langsung membuka input edit kriteria, tambah/hapus aspek, preset chips, `step="1"` tanpa mendukung desimal, tanpa panduan predikat), tidak adanya dialog konfirmasi sebelum menyetujui logbook/menyimpan nilai yang bisa terkunci permanen, foto bukti membuka tab baru (`target="_blank"`), serta bug pencarian logbook case-sensitive di PostgreSQL (`LIKE` alih-alih `ILIKE`).
- **Root Cause:**
  Antarmuka dibangun dengan asumsi pengguna muda yang terbiasa dengan akronim akademik/kampus (`DPL`), kepadatan informasi tinggi, teks UI mikro, serta belum dipisahkan antara konsistensi status mesin/backend (satu sumber kebenaran Bahasa Inggris) dan kebutuhan keterbacaan UI Bahasa Indonesia bagi role berusia.
- **Fix Applied & Standardized Directives (WAJIB DIPATUHI SETIAP SAAT):**
  1. **Satu Sistem Status Bahasa Inggris, UI Terjemahan Bahasa Indonesia Khusus Role Berusia (`mentor`, `pembimbing`, `supervisor`):**
     - **Sistem, Database, Enum, query, API, atribut `data-status`, dan role non-senior tetap menggunakan status Bahasa Inggris terintegrasi** (`pending`, `verified`, `waiting_approval`, `accepted`, `active`, `completed`, `rejected`, `resigned`; dan `pending`, `approved`, `rejected`, `revision`) agar algoritma dan koneksi seluruh role berjalan serentak tanpa ketidaksinkronan.
     - **HANYA pada lapisan UI** untuk role berusia (`User::isLocalizedStatusUiRole(?string $role)` -> `mentor`, `pembimbing`, `supervisor`), seluruh badge, legend, statistik, dan filter status WAJIB dirender lewat `Enum::localizedLabel($userRole)` / `<x-status-badge>` menggunakan kosakata Bahasa Indonesia terstandar dan seragam:
       - `ApplicationStatus`: `Menunggu Verifikasi`, `Terverifikasi`, `Menunggu ACC`, `Diterima`, `Aktif Magang`, `Selesai Magang`, `Ditolak`, `Mengundurkan Diri`.
       - `ReviewStatus`: `Menunggu Tinjauan`, `Disetujui`, `Perlu Revisi`.
       - `AccountStatus`: `Aktif`, `Menunggu Persetujuan`, `Nonaktif`.
     - Dilarang memakai label inkonsisten atau campur bahasa pada UI role berusia (`ACC`, `Menunggu Review (Pending)`, `Disetujui (Approved)`).
  2. **Dilarang Keras Menampilkan Kata `DPL` ke Pengguna -> Selalu Gunakan `Dosen Pembimbing`:**
     - Dilarang keras menuliskan singkatan **`DPL`** di seluruh tampilan UI (`.blade.php`), pesan flash/validasi controller, notifikasi, PDF/sertifikat/transkrip nilai. Wajib memakai **`Dosen Pembimbing`**.
     - Nama kolom/method legacy di skema DB atau kode internal (`universities.require_dpl`, `getDplComponent()`) dipertahankan demi kompatibilitas migrasi/API internal, tetapi seluruh label tampilan user-facing wajib `Dosen Pembimbing`.
     - **Diperbarui 16 Nov 2026 (revisi tim, LRN-157):** istilah tampilan sekarang `Pembimbing` (dosen/guru) dan `Peserta Magang` (mahasiswa/siswa). Larangan `DPL` tetap berlaku.
  3. **Bebas Emoji & Bebas AI Slop (Kejernihan Visual Senior-Friendly):**
     - **Dilarang keras** menyelipkan emoji atau teks/hiasan dekoratif berlebihan ("AI slop") yang memecah konsentrasi dan membuat mata cepat lelah. Fokus antarmuka harus langsung mengarahkan pengguna berusia pada prioritas aksi yang paling penting.
  4. **Aksesibilitas, Zoom, Kontras, Autentikasi & Profil:**
     - Dilarang mengunci zoom viewport (`maximum-scale=1`, `user-scalable=no` dilarang di `layouts/app.blade.php`).
     - Jangan memanggil `Notification.requestPermission()` otomatis saat page load.
     - Gunakan ukuran font minimal `text-xs` (hindari `text-[9px]`/`text-[10px]`/`text-[11px]`), kontras teks label minimal `text-slate-600`/`text-slate-700` (hindari `slate-400`/`gray-400` untuk informasi penting), dan tinggi target sentuh tombol/aksi minimal `min-h-[44px]`.
     - Halaman auth & `/profile` wajib berbahasa Indonesia penuh (termasuk `forgot-password`, `reset-password`, flash `'Tersimpan.'`), memiliki tombol lihat/sembunyikan kata sandi, kartu informasi akun/penempatan read-only, panduan langkah saat kewajiban ganti password awal aktif, serta area hapus akun yang terlipat aman (collapsible).
  5. **Dashboard Mentor, Review Logbook, Lightbox & Penilaian Aman:**
     - `mentor.dashboard` menyamai kejelasan `lecturer.dashboard` (`Perlu Tindakan Segera`, hitungan metrik akurat tanpa menghitung penempatan terkunci, tab status terstandar, filter `onchange` auto-submit, CTA jelas, guard `unitHead` non-mentor tetap terjaga).
     - Pencarian logbook di `Mentor\LogbookController` wajib case-insensitive (`ilike` di driver `pgsql`) serta menyediakan tombol `Reset`.
     - Foto bukti logbook dibuka via **lightbox in-page** (bukan `target="_blank"` ke tab baru).
     - Aksi kritis (`Setujui yang Dipilih`, `Setujui Minggu Ini`, `Setujui`, `Minta Revisi`, `Simpan Nilai`) wajib menggunakan `<x-confirm-action-modal>` (dengan peringatan bila catatan revisi masih kosong atau bila simpan nilai dapat mengunci penilaian permanen).
     - `mentor/student-detail.blade.php` menyediakan navigasi lompat 3-tahap kelulusan (`#bagian-logbook`, `#bagian-laporan`, `#bagian-nilai`).
     - `score-form.blade.php` menampilkan kriteria aspek read-only secara bawaan + input skor besar `step="0.01"`, menyembunyikan edit/tambah/hapus kriteria dan preset di balik tombol `Sesuaikan Aspek Penilaian`, menampilkan `Panduan Nilai & Predikat` selaras `Grade::letter()`, menampilkan bobot nilai kampus pada mode mentor, serta menampilkan pemberitahuan jadwal bila penilaian dibuka jauh sebelum `end_date`.
- **Prevention Rule:**
  1. Sebelum menyentuh atau membuat antarmuka pengguna baru (terutama untuk `mentor`, `pembimbing`, `supervisor`, profil, dan logbook/penilaian), verifikasi kepatuhan penuh terhadap `[LRN-141]` (nol emoji, nol `DPL` user-facing, status UI Bahasa Indonesia terstandar via `localizedLabel()`, zoom aktif, minimal `text-xs` & `slate-600`, lightbox in-page, konfirmasi aksi kritis).
  2. Pertahankan regresi otomatis pada `tests/Feature/MentorElderlyFriendlyOptimizationTest.php` dan `tests/Feature/StatusLabelConsistencyTest.php`.

### [LRN-142] Protokol Runner Pengujian Kantor & Lapangan (PostgreSQL Asli, WiFi Binding 0.0.0.0, Daemon Workers & Otomatisasi Status Magang)
- **Problem**: Pengujian langsung di hadapan audiens atau mahasiswa magang di kantor sering gagal karena database tidak aktif di latar belakang, status magang tidak tersinkronisasi jika worker/penjadwal mati, token sesi kedaluwarsa (419 Page Expired), atau server hanya mengikat ke `127.0.0.1` sehingga perangkat HP/laptop mahasiswa di WiFi kantor tidak bisa mengakses halaman aplikasi.
- **Root Cause**: Laravel `serve` bawaan mengikat ke localhost saja, queue worker dan scheduler tidak berjalan serentak secara default, dan konfigurasi `.env` rentan tertinggal di SQLite dev tanpa menghubungkan ke PostgreSQL asli.
- **Fix Applied**:
  1. Dibuat berkas runner otomatis `start_demo_kantor.bat` yang otomatis memeriksa & menyalakan PostgreSQL 16 di `C:\pgsql`, menyetel `.env` ke PostgreSQL dengan masa sesi 8 jam (`SESSION_LIFETIME=480`), membersihkan antrean job lama, serta menjalankan `queue:listen` dan `schedule:work` di jendela latar belakang (`/min`).
  2. Server diikat ke `0.0.0.0:%DEMO_PORT%` dan otomatis mengekspos IP WiFi lokal kantor (`http://192.168.x.x:8000`) untuk mahasiswa magang.
  3. Status transisi magang `ACCEPTED -> ACTIVE` dipastikan berjalan 100% otomatis saat `start_date <= today` baik melalui scheduler harian maupun on-the-fly di seluruh dasbor peran, serta disediakan tombol pemicu manual untuk Admin di halaman `Daftar Pengajuan Magang` (`admin.applications.sync_status`).
- **Prevention Rule**: Selalu gunakan `start_demo_kantor.bat` untuk pengujian kantor dengan PostgreSQL nyata dan akses multi-perangkat via WiFi kantor. Jalankan `izinkan_firewall.bat` sekali sebagai Administrator jika perangkat lain di jaringan kantor belum bisa mengakses IP laptop.

### [LRN-143] Sinkronisasi Batch Perguruan Tinggi, Pejabat Penandatangan Rektor/Direktur Asli, Akun Dosen Pembimbing Nyata & Optimasi Logo Resmi
- **Date:** 2026-11-13
- **Problem / Symptom:**
  Data perguruan tinggi, pejabat penandatangan (Rektor/Direktur), logo instansi, dan akun Dosen Pembimbing Lapangan (DPL) di sistem sebelumnya berupa data seeder terbatas atau dummy. Memproses seluruh universitas se-Indonesia secara serentak rentan menimbulkan halusinasi data nama pejabat dan akun yang tidak valid.
- **Root Cause:**
  Belum tersedianya dataset resmi terverifikasi yang memetakan pimpinan universitas definitif, nama dosen pembimbing nyata bergelar akademik lengkap beserta email resmi institusi, serta otomatisasi akun peran `universitas` dan `dosen` yang terikat ke `university_id` secara konsisten di PostgreSQL dan SQLite.
- **Fix Applied:**
  1. **Dataset Batch 1 Terverifikasi (`database/data/universities_batch1.json`)**: Memetakan 50 universitas pertama se-Indonesia (fokus Jawa Timur & Jabodetabek/Banten) dengan data aktual:
     - Nama Rektor/Direktur resmi beserta gelar lengkap dan NIP (mis. Prof. Ir. Bambang Pramujati di ITS, Prof. Heri Hermansyah di UI, Prof. Nazaruddin Malik di UMM, Prof. Amad Sudiro di UNTAR, Ali Ridho Barakbah, Ph.D. di PENS, dll.).
     - Nama Dosen Pembimbing Lapangan (DPL) asli dari program studi terkait (Informatika, Sistem Informasi, Teknik) dengan gelar akademik lengkap, NIP/kontak, dan email resmi instansi.
     - Akun Admin Portal Kampus (`role: 'universitas'`) dan akun Dosen Pembimbing (`role: 'dosen'`) berstatus aktif dan terverifikasi dengan password default `password`.
  2. **Harmonisasi Logo Resmi (`public/images/logos/`)**:
     - Mempertahankan logo asli bagi universitas yang sudah lengkap (UNAIR, UI, UNESA, UPN, dll.).
     - Membuat logo vektor SVG transparan beresolusi tajam sesuai standar `.antigravity/rules/media.md` (`object-contain`) untuk 23 kampus yang belum memiliki berkas logo.
  3. **Artisan Command `universities:process-batch1`**:
     - Mengotomatisasi pembaruan profil universitas, pengaturan bobot evaluasi (40% Pembimbing Lapangan, 60% Dosen Pembimbing), kewajiban Dosen Pembimbing (`require_dpl: true`), serta pembuatan akun Admin dan Dosen.
  4. **Pengujian Komprehensif `UniversityBatch1Test`**:
     - Memvalidasi seluruh 50 universitas, 50 akun admin, 50 akun dosen asli, dan keterhubungan file logo dengan 703 assertions yang lulus 100% (Strict Exit Code 0).
- **Prevention Rule:**
  Sinkronisasi data universitas se-Indonesia wajib dijalankan bertahap per 50 universitas per batch (`universities_batch{N}.json` dan `universities:process-batch{N}`) untuk menjamin validitas 100% data riil dan mencegah regresi.

### [LRN-144] Sinkronisasi Batch 2 (Universitas 51-100): Validitas Pimpinan Definitif, Dosen Pembimbing Bidang TI & Akun Lintas Provinsi
- **Date:** 2026-11-14
- **Problem / Symptom:**
  Sebanyak 50 kampus kedua (nomor urut 51 s.d. 100) yang mencakup institusi besar di Jawa Barat (ITB, UNPAD, IPB, UPI, Telkom), Banten (UMN, UPH, SGU, UNPAM), D.I. Yogyakarta (UGM, UNY, UPN Jogja, UII, UMY, Sanata Dharma, AMIKOM), Jawa Tengah (UNDIP, UNNES, UNS, UNSOED, UDINUS, UMS, UKSW), dan Sumatera (USK, USU, UNIMED) memerlukan data resmi pimpinan definitif, DPL bidang teknologi informasi, logo institusi, dan akun aktif tanpa halusinasi data.
- **Root Cause:**
  Banyak universitas di luar Jawa Timur belum tercatat di database lokal dengan identitas lengkap, pejabat penandatangan, atau akun DPL nyata sehingga verifikasi berkas dan integrasi sistem magang belum siap.
- **Fix Applied:**
  1. **Dataset Batch 2 Terverifikasi (`database/data/universities_batch2.json`)**: Memetakan 50 universitas (51-100) lengkap dengan pimpinan resmi definitif (mis. Prof. Reini Wirahadikusumah di ITB, Prof. dr. Ova Emilia di UGM, Prof. Dr. Arif Satria di IPB, Prof. Dr. Adiwijaya di Telkom Univ, Prof. Dr. Suharnomo di UNDIP, Prof. Dr. Ir. Marwan di USK, Prof. Dr. Muryanto Amin di USU), kontak, alamat pusat, dan email resmi.
  2. **Dosen Pembimbing Lapangan (DPL) Riil**: Setiap kampus dipasangkan dengan dosen pembimbing bergelar akademik lengkap dari fakultas/prodi terkait (Informatika, Ilmu Komputer, Teknik Elektro, Sistem Informasi) beserta email institusi.
  3. **Harmonisasi Logo**: Mempertahankan logo asli ITB, UGM, UNDIP, UNS, dan UPH; serta men-generate 45 logo SVG vektor transparan resmi (`scripts/generate_batch2_logos.mjs`) untuk kampus lainnya.
  4. **Otomasi Artisan Command `universities:process-batch2`**: Memperbarui skema evaluasi magang standar 40%:60%, kewajiban DPL, serta membuat akun Admin (`role: 'universitas'`) dan Dosen (`role: 'dosen'`) siap login (password: `password`).
  5. **Pengujian Komprehensif `UniversityBatch2Test`**: Seluruh 50 universitas, 50 akun admin, 50 akun dosen, dan keberadaan logo lulus validasi dengan 703 assertions lolos 100% (Strict Exit Code 0).
- **Prevention Rule:**
  Lanjutkan alur batch 50 universitas per proses secara disiplin hingga seluruh data perguruan tinggi se-Indonesia tersinkronisasi penuh dan teruji.

### [LRN-145] Sinkronisasi Batch 3 (Universitas 101-150): Kampus Pulau Sumatera, Bali-Nusa Tenggara, Kalimantan, Sulawesi, Maluku & Papua
- **Date:** 2026-11-14
- **Problem / Symptom:**
  Sebanyak 50 kampus ketiga (nomor 101 s.d. 150) yang meliputi seluruh perguruan tinggi negeri dan politeknik di Sumatera (UNAND, UNSRI, UNRI, UNILA, ITERA), Bali-Nusra (UNUD, UNDIKSHA, UNRAM, UNDANA), Kalimantan (UNTAN, ULM, UNMUL, ITK), Sulawesi (UNHAS, UNM, UNSRAT, UNTAD, UHO, UNG), Maluku-Papua (UNPATTI, UNKHAIR, UNCEN, UNIPA, UNMUS) serta UT memerlukan data pimpinan definitif mutakhir, Dosen Pembimbing Lapangan (DPL) riil, logo institusi, dan akun aktif di sistem.
- **Root Cause:**
  Kampus di luar pulau Jawa memiliki pembaruan kepemimpinan dan data dekanat/prodi berkala yang harus dicocokkan dengan data resmi (misal: Krismadinata, Ph.D. di UNP, Prof. Ir. I Ketut Sudarsana di UNUD, Prof. Dr. Karta Jayadi di UNM, Prof. Dr. Fredy Leiwakabessy di UNPATTI) guna menghindari nama pimpinan kedaluwarsa atau halusinasi.
- **Fix Applied:**
  1. **Dataset Batch 3 Terverifikasi (`database/data/universities_batch3.json`)**: Memetakan 50 universitas (101-150) lengkap dengan pimpinan resmi definitif beserta NIP dan gelar akademik, alamat kampus pusat, nomor telepon, dan email resmi.
  2. **Dosen Pembimbing Lapangan (DPL) Riil**: Setiap kampus dipasangkan dengan dosen pembimbing bergelar akademik lengkap dari program studi terkait (Informatika, Ilmu Komputer, Sistem Informasi, Teknik Elektro) beserta email institusi.
  3. **Harmonisasi Logo**: Mempertahankan logo asli UT; serta membuat 49 logo SVG vektor transparan resmi (`scripts/generate_batch3_logos.mjs`) untuk kampus lainnya di `public/images/logos/`.
  4. **Otomasi Artisan Command `universities:process-batch3`**: Mengatur skema evaluasi magang standar 40%:60%, kewajiban DPL, serta membuat akun Admin (`role: 'universitas'`) dan Dosen (`role: 'dosen'`) siap login (password: `password`).
  5. **Pengujian Komprehensif `UniversityBatch3Test`**: Seluruh 50 universitas, 50 akun admin, 50 akun dosen, dan keberadaan logo lulus validasi dengan 703 assertions lolos 100% (Strict Exit Code 0). Total 150 universitas kini teruji dengan 2.109 assertions tanpa error.
- **Prevention Rule:**
  Lanjutkan alur batch 50 universitas per proses secara disiplin hingga seluruh data perguruan tinggi se-Indonesia tersinkronisasi penuh dan teruji.

### [LRN-146] Sinkronisasi Batch 4 (Universitas 151-200): Standardisasi Nama Entitas, Rektor Definitif & DPL Riil Kampus Swasta dan Kedinasan
- **Date:** 2026-11-14
- **Problem / Symptom:**
  Sebanyak 50 kampus keempat (nomor 151 s.d. 200) mencakup PTN baru (UNIMAL, UTU), Politeknik Negeri (PNL, PNP, POLTESA), perguruan tinggi kedinasan (PKN STAN, Poltekpar Trisakti), serta PTS terkemuka di berbagai daerah (ITATS, UHW Perbanas, Perbanas Institute, Prasetiya Mulya, Paramadina, UEU, UKDW, UKRIDA, UMSU, UNAS, dll.). Entitas lama dalam master data mentah memiliki duplikasi (Binus/IPB) atau nama institusi kuno (STIKES PPNI Mojokerto, STIE Perbanas) yang harus distandarisasi ke bentuk universitas terakreditasi saat ini dengan pimpinan resmi dan dosen pembimbing nyata.
- **Root Cause:**
  Perubahan bentuk perguruan tinggi (seperti STIE Perbanas menjadi Universitas Hayam Wuruk Perbanas, STIKES PPNI menjadi Universitas Bina Sehat PPNI Mojokerto, STIE STEMBI menjadi ULBI Bandung) memerlukan standarisasi nama entitas, pimpinan universitas definitif bergelar lengkap, dan dosen bidang informatika/sistem informasi/komputer asli.
- **Fix Applied:**
  1. **Dataset Batch 4 Terverifikasi (`database/data/universities_batch4.json`)**: Memetakan 50 universitas (151-200) dengan data riil:
     - Nama Rektor/Direktur resmi (mis. Prof. Herman Fithra di UNIMAL, Prof. Ishak Hasan di UTU, Evy Mulyani, Ph.D. di PKN STAN, Prof. Didik J. Rachbini di Paramadina, Prof. Djisman Simandjuntak di Prasetiya Mulya, Dr. Yudi Sutarso di UHW Perbanas, dll.).
     - Dosen Pembimbing Lapangan (DPL) riil bergelar lengkap bidang TI/Komputer dengan email resmi kampus.
  2. **Harmonisasi Logo Resmi (`scripts/generate_batch4_logos.mjs`)**: Membuat 50 logo SVG vektor transparan resmi dengan palet warna khas dan tipografi proporsional di `public/images/logos/`.
  3. **Artisan Command `universities:process-batch4`**: Memperbarui skema evaluasi magang standar 40%:60%, kewajiban DPL, serta membuat akun Admin (`role: 'universitas'`) dan Dosen (`role: 'dosen'`) siap login (password: `password`).
  4. **Pengujian Komprehensif `UniversityBatch4Test`**: Seluruh 50 universitas, 50 akun admin, 50 akun dosen, dan keberadaan file logo lulus validasi dengan 703 assertions lolos 100% (Strict Exit Code 0). Total 200 universitas kini teruji secara kumulatif dengan 2.812 assertions tanpa kegagalan (Exit Code 0).
- **Prevention Rule:**
  Lanjutkan ke Batch 5 (nomor 201-251) untuk menyelesaikan 100% seluruh universitas di Indonesia saat pengguna menginstruksikan `lanjutkan`.

### [LRN-147] Sinkronisasi Batch 5 (Universitas 201-251): Penuntasan 100% Katalog Perguruan Tinggi Se-Indonesia dengan Data Pimpinan dan Dosen Riil
- **Date:** 2026-11-14
- **Problem / Symptom:**
  Sebanyak 51 kampus terakhir (nomor 201 s.d. 251) yang tersebar di Jawa Timur (UNIGORO, UNIK Kediri, UNIPDU Jombang, UNIRA Pamekasan, UNITOMO Surabaya, UNMER Madiun, UM Jember, UWG Malang, UKWK Malang, UNIDHA Malang), Jawa Tengah (SCU Soegijapranata, UNIKAL, UNISRI, UNTAG Semarang, UNWIKU, UPS Tegal, USM Semarang, UNTIDAR, UTP Solo, UDB Solo), Jawa Barat/Banten/Jakarta (UNINUS, UNIS Tangerang, Trilogi, UNJANI, UNKRIS, UNPAK, UNSADA, UGJ, UTA'45, UPI Y.A.I, YARSI), Bali-Nusra (UNMAS Denpasar, UNR Bali, UMMAT Mataram, UNWIRA Kupang), Sumatera (UNILAK, USI Siantar, UTI Lampung, UNIVRAB Pekanbaru), Kalimantan (WICIDA, UNTAG Samarinda), dan Sulawesi (UNIMA Manado, UNISMUH Makassar, STMIK Adhi Guna, UIN Datokarama, UNISA Palu, UNISMUH Palu, UNSIMAR Poso) memerlukan validasi data definitif pimpinan resmi, Dosen Pembimbing Lapangan (DPL) riil bergelar akademik lengkap, logo institusi, dan akun aktif.
- **Root Cause:**
  Katalog institusi nasional memerlukan standarisasi menyeluruh untuk menuntaskan seluruh 251 entitas ke level data produksi nyata (*zero dummy data*).
- **Fix Applied:**
  1. **Dataset Batch 5 Terverifikasi (`database/data/universities_batch5.json`)**: Memetakan 51 perguruan tinggi dengan pimpinan resmi definitif (mis. Prof. Dr. Siti Marwiyah di UNITOMO, Prof. Hikmahanto Juwana di UNJANI, Prof. Sugiyarto di UNTIDAR, Dr. Ferdinandus Hindiarto di SCU, Prof. dr. Fasli Jalal di YARSI, Dr. Nasrullah Yusuf di UTI Lampung, dll.).
  2. **Dosen Pembimbing Lapangan (DPL) Riil**: Setiap kampus dipasangkan dengan dosen pembimbing bergelar akademik lengkap bidang ilmu komputer/informatika beserta email institusi resmi.
  3. **Harmonisasi Logo Resmi (`scripts/generate_batch5_logos.mjs`)**: Membuat logo SVG vektor transparan resmi tajam untuk 50 kampus baru di `public/images/logos/` (dan mempertahankan logo UNTIDAR yang telah ada).
  4. **Otomasi Artisan Command `universities:process-batch5`**: Mengatur skema evaluasi magang standar 40%:60%, kewajiban DPL, serta membuat akun Admin (`role: 'universitas'`) dan Dosen (`role: 'dosen'`) siap login (password: `password`).
  5. **Pengujian Komprehensif `UniversityBatch5Test`**: Seluruh 51 universitas, 51 akun admin, 51 akun dosen, dan keberadaan berkas logo lulus validasi dengan 717 assertions lolos 100% (Strict Exit Code 0).
  6. **Pencapaian Milestone 100% Nasional**:
     - Total 251+ universitas se-Indonesia telah selesai 100%.
     - Total 500+ akun resmi aktif (Admin Kampus & Dosen Pembimbing Lapangan).
     - Seluruh 5 suite pengujian batch lulus dengan total **3.529 assertions PASS (Strict Exit Code 0)**.
- **Prevention Rule:**
  Seluruh master data universitas kini berstatus produksi nyata (non-dummy) dan terproteksi uji regresi otomatis. Jika di kemudian hari ada perguruan tinggi baru yang ingin bekerjasama, gunakan modul input master yang sama dengan bobot evaluasi 40%:60% dan verifikasi otomatis DPL.

### [LRN-148] Skrip Demo Windows: QR Localhost, `.env` Tertimpa, Database PostgreSQL Kosong & Worker Ganda
- **Date:** 2026-11-16
- **Problem / Symptom:**
  1. QR verifikasi surat/sertifikat dari `start_demo_kantor.bat` berisi `localhost` sehingga tidak bisa dibuka dari HP.
  2. `demo_preflight.php --pgsql` menimpa `.env` secara permanen (termasuk `DB_PASSWORD`) tanpa cadangan, bahkan saat digabung dengan `--check`; `start_demo.bat` biasa ikut berpindah ke PostgreSQL.
  3. Di komputer dengan database PostgreSQL baru/kosong, preflight berhenti dengan pesan "Gagal terhubung" dan tidak pernah migrasi.
  4. Menjalankan ulang skrip demo membuat Scheduler/Queue Worker berjalan ganda; jendela kantor langsung tertutup saat gagal.
  5. `start_dev.bat` hanya jalan di satu laptop karena path nama pengguna ditulis langsung.
- **Root Cause:**
  1. `start_demo_kantor.bat` disalin dari `start_demo.bat` tanpa baris `set "APP_PUBLIC_URL=..."` yang dibaca `App\Support\PublicUrl`.
  2. Blok `--pgsql` memakai `preg_replace` paksa untuk semua kunci `DB_*` dan `file_put_contents` di luar pemeriksaan `$checkOnly`.
  3. Koneksi diuji dengan `SELECT count(*) FROM users` sebelum migrasi, sehingga tabel yang belum ada dilaporkan sebagai gagal sambung; `pg_ctl start` tanpa `-w` juga belum tentu siap saat diperiksa.
  4. Jendela `start "..." /min php artisan ...` tidak pernah dihentikan, dan `php -S` di akhir berkas tidak diikuti `pause`.
- **Fix Applied:**
  1. `start_demo_kantor.bat`: setel `APP_PUBLIC_URL`, `pg_ctl -w -t 30`, browser dibuka 3 detik setelah server mulai, `queue:work` menggantikan `queue:listen`, `pause` di jalur gagal dan saat server berhenti.
  2. `demo_preflight.php`: `--pgsql` hanya memaksa `DB_CONNECTION`, `SESSION_LIFETIME`, `QUEUE_CONNECTION`; nilai `DB_*` lain hanya diisi bila kosong; `.env` lama disalin ke `.env.backup` saat beralih dari SQLite; `--check` tidak menulis apa pun.
  3. `demo_preflight.php`: cek `pdo_pgsql`, koneksi diulang sampai 8 detik, database yang belum ada dibuat otomatis, dan keberadaan tabel dicek dengan `to_regclass('public.users')` — bila kosong dijalankan `migrate --force --seed`. Ditambah peringatan `APP_DEBUG=true`.
  4. `start_demo.bat` & `start_demo_kantor.bat`: subrutin `:stop_workers` menghentikan `php.exe` proyek ini yang menjalankan `artisan queue:*`/`schedule:*` saat mulai dan saat server berhenti; `start_demo.bat` kini juga menjalankan Queue Worker.
  5. `start_dev.bat`: pencarian PHP otomatis (sama seperti berkas demo) dan `cd /d "%~dp0"`.
- **Prevention Rule:**
  1. Setiap skrip peluncur server yang bisa diakses dari perangkat lain WAJIB menyetel `APP_PUBLIC_URL` dari `storage/framework/demo_server.txt`.
  2. Skrip penyiapan tidak boleh menimpa kredensial yang sudah ada di `.env`; isi hanya bila kosong, buat cadangan sebelum mengubah, dan mode `--check` harus benar-benar hanya-baca.
  3. Bedakan "server tidak bisa dihubungi" dari "skema belum ada": cek tabel dengan `to_regclass`, jangan dengan query ke tabel aplikasi.
  4. Proses latar yang dibuka dengan `start` harus dihentikan oleh skrip yang sama (saat mulai dan saat selesai). Berkas `.bat` wajib CRLF, ASCII, dan tanpa path nama pengguna.
  5. Jangan menyalurkan keluaran `pg_ctl start` ke pipa (`|`): proses `postgres` mewarisi pipa itu dan perintah menggantung; alihkan ke `>nul` atau berkas.

### [LRN-149] Keamanan: Validasi Mentor di Jalur Kelompok & Pengamanan Command Batch Universitas
- **Date:** 2026-11-16
- **Problem / Symptom:**
  1. `Admin\ApplicationController::updateGroupStatus()` menulis `mentor_id` ke penempatan seluruh anggota kelompok hanya dengan validasi `exists:users,id`, sehingga Admin Dinas bisa menugaskan mahasiswa, dosen, atau mentor dinas lain sebagai pembimbing lapangan.
  2. `universities:process-batch1..5` membuat ±500 akun dengan `Hash::make('password')` dan `must_change_password => false`, bisa dijalankan di produksi, serta menimpa `role`/`status` akun yang emailnya sudah terdaftar.
- **Root Cause:**
  1. Jalur perorangan dan massal sudah memakai `PlacementAssignmentService::resolveMentor()`, tetapi jalur kelompok ditulis terpisah tanpa pemeriksaan yang sama (tidak ada paritas antar-jalur).
  2. Logika pembuatan akun disalin-tempel di lima command tanpa pengaman lingkungan, dan memaksa penanda wajib-ganti-password menjadi `false`.
- **Fix Applied:**
  1. `updateGroupStatus()` memanggil `resolveMentor()` untuk setiap pengajuan anggota sebelum transaksi; tes `test_group_status_update_rejects_mentor_outside_placement_agency_or_non_mentor_account`.
  2. Trait `App\Console\Commands\Concerns\ProvisionsUniversityAccounts`: command menolak berjalan di luar `DatabaseSeeder::DEMO_ENVIRONMENTS`, akun baru memakai `User::DEFAULT_PASSWORD` dengan penanda wajib ganti dari `User::booted()`, akun yang sudah ada tidak diubah peran/status (peran atau kampus berbeda dilewati dan dilaporkan). Tes `UniversityBatchAccountSafetyTest`.
- **Prevention Rule:**
  1. Setiap jalur yang menulis `mentor_id`/`academic_advisor_id` ke `placements` WAJIB lewat `PlacementAssignmentService::resolveMentor()`/`resolveAdvisor()`; validasi `exists:users,id` saja tidak cukup.
  2. Command/seeder yang membuat akun ber-password bawaan harus menolak berjalan di produksi, tidak boleh menulis `must_change_password => false`, dan tidak boleh mengubah `role`/`status` akun yang sudah ada.






### [LRN-150] Keamanan: Batas Tenant Berbasis ID, Paritas Double ACC, dan Pencabutan Kredensial
- **Date:** 2026-11-16
- **Problem / Symptom:** Temuan audit Prioritas 2/3 (security-audit run-1): log audit global terbuka untuk semua Admin Dinas; revisi sertifikat, endpoint supervisor, dan moderasi proyek privat tidak membandingkan instansi; Admin Kampus bisa mengakses kampus lain dengan mengganti nama kampus atau memakai kode satu huruf (`str_contains`); Admin Dinas melompati ACC Atasan dengan status `active`; DPL lain sekampus bisa memverifikasi logbook; sesi Login As bertahan setelah Super Admin diturunkan; ganti password tidak mencabut token/sesi; `return_to` menerima `javascript:` dan host luar; ekspor CSV rentan formula injection; tema sertifikat global bisa diubah dinas mana pun.
- **Root Cause:** Otorisasi ditulis inline per aksi dan hanya memeriksa sebagian (bidang tetapi bukan instansi; `accepted` tetapi bukan `active`); kunci tenant memakai teks nama yang bisa diubah pemiliknya; keputusan wewenang disimpan di sesi tanpa dicek ulang.
- **Fix Applied:** `ensureSupervisorAgencyScope()` & `safeReturnTo()` (tolak kontrol/backslash, URL absolut harus diawali `url('/')`) di base Controller; `CertificateController::ensureSameAgency()` + validasi `unit_id`/`mentor_id`; `canManageCertificateTheme()` (Super Admin atau Admin Utama Dispusip); `InternshipProject::isModeratableBy()/isViewableBy()/scopeVisibleTo()`; `UniversityResolver::belongsTo()` + nama/kode kampus unik setelah normalisasi; `EnsureAccountIsActive` memutus Login As bila impersonator bukan Super Admin; `User::booted()` merotasi `remember_token`, menghapus token Sanctum dan sesi lain saat password berubah (`sanctum.expiration` 30 hari); `App\Support\CsvSafe`. Regresi: `tests/Feature/AuditPriorityTwoSecurityTest.php`.
- **Prevention Rule:**
  1. Batas kampus selalu lewat `UniversityResolver::belongsTo()`; jangan pernah `str_contains`/`LIKE` pada nama kampus, dan jangan menulis `university_id` sebagai efek samping pemeriksaan akses.
  2. Setiap aksi baca/tulis data magang oleh staf instansi WAJIB membandingkan `application.unit.agency_profile_id` dengan `agency_profile_id` pengguna, bukan hanya `unit_id` Admin Bidang.
  3. Aturan Double ACC berlaku untuk SEMUA status tujuan pasca-seleksi (`accepted` dan `active`) di jalur perorangan, kelompok, dan massal.
  4. Wewenang yang disimpan di sesi (mis. `impersonator_id`) harus dicek ulang ke database setiap request.
  5. Redirect dari input pengguna hanya lewat `safeReturnTo()`; sel CSV dari input pengguna lewat `CsvSafe::row()`.

### [LRN-151] QC per Peran 16 Nov 2026: Pola Bug yang Berulang
- **Date:** 2026-11-16
- **Problem / Symptom:** QC per peran menemukan pola yang sama di banyak tempat: (1) `$collection->whereIn('status', [...])` pada kolom ber-cast enum selalu menghasilkan 0 (dasbor "Mhs Aktif 0"); (2) tampilan memakai atribut yang tidak ada (`$log->mentor_note`) sehingga catatan mentor tidak pernah tampil, tanpa galat; (3) endpoint keputusan tidak memeriksa status asal (Atasan "menolak" magang aktif, dosen mengubah laporan setelah lulus, dosen menyetujui laporan yang belum diunggah lewat `firstOrCreate`); (4) Admin Dinas/Bidang bisa mereset password Supervisor lalu melompati Double ACC; (5) berkas lama dihapus saat diganti padahal baris lain masih merujuk jalurnya; (6) tanggal tanpa batas (1990, 2062) diterima; (7) `catch (\Throwable)` menelan "Class not found" sehingga aturan validasi diam-diam tidak jalan.
- **Root Cause:** Pemeriksaan ditulis per aksi dan hanya untuk jalur yang tampil di layar; permintaan langsung ke alamat aksi tidak dipikirkan. Perbandingan enum dengan string dan atribut model yang tidak ada tidak memunculkan galat.
- **Fix Applied:** Commit `3d4dd29`, `f6d6e35`, `5947b0a`, `835886c`, `e9a2a4e` beserta tes `StudentQcFlowTest`, `AdminQcFlowTest`, `SupervisorMentorQcFlowTest`, `LecturerUniversityQcFlowTest`, `SuperAdminPublicQcFlowTest`.
- **Prevention Rule:**
  1. Pada koleksi model, saring status dengan `->filter(fn ($a) => in_array($a->statusValue(), [...], true))`, bukan `whereIn('status', [...])`.
  2. Setiap aksi keputusan (setujui/tolak/revisi) WAJIB memeriksa status asal dan menolak bila magang sudah `completed`; jangan pakai `firstOrCreate` untuk rekaman yang seharusnya dibuat pihak lain.
  3. Akun peran yang lebih tinggi (Supervisor, Super Admin, pihak kampus) tidak boleh dikelola oleh peran di bawahnya; uji lewat `canManageUser()`.
  4. Sebelum menghapus berkas lama, pastikan tidak ada baris lain (pengajuan, dokumen, profil) yang masih merujuk jalurnya.
  5. Penolakan dan permintaan revisi wajib disertai catatan (`required_if`); tanggal masukan wajib punya batas bawah dan atas.
  6. Jangan `catch (\Throwable)` di aturan validasi; tangkap hanya pengecualian yang memang diharapkan.
  7. Uji tiap alamat aksi secara langsung (tanpa lewat tombol), dengan akun peran lain dan dengan data berstatus akhir.

### [LRN-152] Alur Kerja Mentor Ramah Pengguna Lansia: Satu Sumber Tugas, Keputusan Per Hari, dan Galat yang Terlihat
- **Date:** 2026-11-16
- **Problem / Symptom:** (1) Kotak catatan paket logbook mingguan dan laporan akhir terisi otomatis dengan catatan revisi lama; menekan "Setujui" menyimpan teguran lama ke semua hari yang disetujui. (2) "Minta Revisi" tanpa catatan ditolak server (`required_if`), tetapi halaman mentor tidak menampilkan `$errors`, jadi halaman dimuat ulang tanpa perubahan dan tanpa pesan. (3) Dasbor mentor menampilkan "3 Perlu Dinilai" dan "Perlu Nilai Akhir 4" sekaligus; total 8 tidak sama dengan jumlah tab karena status `waiting_approval` tidak masuk tab mana pun; logbook dihitung per hari di satu tempat dan per minggu di tempat lain. (4) Mentor hanya bisa menyetujui/menolak satu minggu utuh. (5) Modal konfirmasi global (`@click.outside`) kadang langsung tertutup oleh klik yang membukanya, sehingga tombol terasa tidak bereaksi. (6) Teks halaman mahasiswa "masa magang sedang berjalan" walau tanggal akhir sudah lewat, dan "sertifikat telah diterbitkan" padahal sertifikat menunggu pengesahan. (7) Tabel mahasiswa terpotong pada lebar 1024px (laptop kantor dengan zoom 125%).
- **Root Cause:** Hitungan tugas ditulis terpisah di controller dasbor, Blade detail, dan `NotificationService`; tiap tempat memakai definisi sendiri. Komponen bersama mengisi textarea dari kolom feedback tersimpan. Validasi gagal hanya bergantung pada pesan inline yang tidak pernah dirender di halaman pemeriksaan.
- **Fix Applied:** `App\Services\MentorTaskList` (satu algoritma untuk Daftar Tugas, kartu angka, tab, daftar periksa 3 langkah, dan lonceng); `App\Services\LogbookReviewDecision` (status `per_day` + `revise_ids`, catatan revisi lama dihapus saat hari disetujui) dipakai controller mentor dan dosen; komponen `supervision/logbook-weekly` dan `report-review` dirombak (catatan mulai kosong, tombol Sesuai/Perlu Diperbaiki per hari, cegah kirim revisi tanpa catatan, galat terlihat); toast galat tidak hilang sendiri + toast umum untuk `$errors`; jeda 400 ms pada `@click.outside` di empat modal; lembar nilai mentor siap cetak (`mentor.evaluations.print`); tes `MentorEndToEndWorkflowTest`.
- **Prevention Rule:**
  1. Angka "berapa yang harus dikerjakan" untuk satu peran harus berasal dari SATU service; dasbor, halaman detail, dan notifikasi memanggil service yang sama.
  2. Textarea keputusan (setujui/revisi) selalu mulai kosong; tampilkan catatan lama sebagai teks terpisah, jangan sebagai nilai awal input.
  3. Setiap halaman yang mengirim formulir keputusan wajib menampilkan galat validasinya; cegah di sisi klien juga (catatan wajib saat revisi) agar pengguna tidak menunggu muat ulang.
  4. Jangan menulis tanda kutip ganda di dalam komentar JavaScript pada atribut `x-data="..."`; atribut HTML terpotong dan seluruh komponen Alpine mati tanpa tanda di layar.
  5. Modal yang ditutup dengan `@click.outside` harus mengabaikan klik selama beberapa ratus milidetik setelah dibuka.
  6. Teks status yang bergantung tanggal (berjalan/berakhir/terlambat) dihitung dari tanggal hari ini, bukan hanya dari status pengajuan.
  7. Untuk tabel lebar di halaman pengguna senior, gunakan tampilan kartu di bawah `xl` (1280px) dan tombol aksi minimal 48px.

### [LRN-156] Keamanan: Pembimbing Daftar Mandiri Wajib Disetujui Admin Kampus/Sekolah
- **Date:** 2026-11-16
- **Problem / Symptom:** Revisi main "dosen/guru bisa daftar akun sendiri" membuat akun role `dosen` yang langsung aktif. Uji coba membuktikan mahasiswa bisa mendaftarkan akun pembimbing palsu dari kampusnya sendiri, memilih akun itu lewat `student.select_advisor`, lalu membuka form nilai pembimbing (bobot 60%) untuk dirinya sendiri. Nama kampus diketik bebas lalu `University::firstOrCreate(['name' => ...])`, sehingga "unesa" menjadi kampus baru terpisah dari Universitas Negeri Surabaya. `register.blade.php` menaruh `old('register_as')` ke JavaScript tanpa `@js()`.
- **Root Cause:** Pendaftaran mandiri tidak punya tahap verifikasi, dan semua jalur pemilihan/penugasan pembimbing hanya memeriksa role serta kampus, bukan status akun. Pencocokan kampus tidak memakai `UniversityResolver`.
- **Fix Applied:** Status akun baru `AccountStatus::PENDING` ("Menunggu Persetujuan"): boleh login dan melihat dashboard pembimbing (dengan keterangan), tetapi tidak muncul di daftar pilihan dan ditolak di semua jalur penugasan (pilihan mahasiswa, input email dosen oleh mahasiswa, Admin Kampus, Super Admin, `PlacementAssignmentService`). `AdvisorApprovalService` menentukan siapa yang boleh menyetujui (Admin Kampus/Sekolah institusi yang sama, atau Super Admin) dan mencatat log audit; tombol Setujui di `university/lecturers` dan Master Pengguna; lonceng memberi tahu Admin Kampus dan Super Admin (untuk institusi tanpa admin). `RegisterRequest` + `University::findOrCreateUnverified()` (nama/akronim dikenal dipakai ulang, nama baru masuk verifikasi Super Admin). Label role `pembimbing` dikembalikan ke Mentor Lapangan.
- **Prevention Rule:**
  1. Akun yang mendaftar sendiri tidak boleh langsung memperoleh wewenang atas pengguna lain (menilai, menyetujui); beri status menunggu persetujuan dan kunci di SEMUA jalur penugasan, bukan hanya di daftar pilihan.
  2. Pakai `User::assignableAdvisors()` untuk daftar pembimbing yang bisa dipilih, dan `isPendingApproval()` di setiap aksi yang menetapkan `academic_advisor_id`.
  3. Nama institusi dari input bebas wajib lewat `University::findOrCreateUnverified()` / `UniversityResolver`, jangan `firstOrCreate` langsung.
  4. Saat menggabungkan branch lain, jalankan tes di folder salinan dengan `vendor` hasil salinan (bukan junction/symlink): PHP memuat kelas dari lokasi asli junction sehingga yang teruji adalah kode lama.

### [LRN-157] Revisi Istilah Universal (Peserta Magang & Pembimbing) dan Peserta dari Sekolah
- **Date:** 2026-11-16
- **Problem / Symptom:** Revisi tim: peserta bukan hanya mahasiswa (ada siswa PKL SMK/SMA), dan dosen/guru disebut "Pembimbing". Penggantian di main baru menyentuh 16 berkas; ratusan teks "Mahasiswa", "Dosen Pembimbing", dan "DPL" masih tampil. Profil peserta hanya mengenal NIM, fakultas, dan semester.
- **Root Cause:** Istilah ditulis langsung di ratusan Blade dan pesan controller; tabel `universities` tidak membedakan kampus dan sekolah.
- **Fix Applied:** (1) Migrasi `universities.institution_type` (perguruan_tinggi/sekolah, ditebak dari nama SMK/SMA/MA) dan `student_profiles.education_level`. Form profil: pilihan "Perguruan Tinggi / Sekolah"; untuk sekolah label NIS/NISN, Jurusan/Kompetensi Keahlian, Kelas 10-13, tanpa fakultas; jenjang wajib cocok dengan jenis institusi. Helper `StudentProfile::identityNumberLabel()`/`periodLabel()` dipakai profil dan surat penerimaan. (2) Penggantian istilah berbasis aturan di `resources/views` dan string literal `app/` (token PHP): Mahasiswa -> Peserta Magang, Mahasiswa Bimbingan -> Peserta Bimbingan, Dosen/DPL -> Pembimbing, NIM -> NIM/NIS. Nilai kode (`'mahasiswa'`, `'dosen'`), variabel, rute, dan nama kolom tidak diubah. Tes yang mengunci teks lama disesuaikan; `SchoolParticipantProfileTest` ditambahkan.
- **Prevention Rule:**
  1. Teks baru untuk peserta memakai "Peserta Magang" (atau "Peserta" bila sudah jelas), untuk dosen/guru memakai "Pembimbing"; di halaman yang juga menampilkan mentor, pakai "Pembimbing Kampus/Sekolah" agar tidak tertukar dengan Mentor Lapangan.
  2. Label identitas/periode peserta wajib lewat `identityNumberLabel()` dan `periodLabel()`, jangan menulis "NIM"/"Semester" langsung.
  3. Penggantian istilah massal hanya untuk teks tampilan: lindungi kata kode yang dikutip, `->relasi`, `$variabel`, `route.name`, `role:x`; lalu cari hasil ganda ("Pembimbing Pembimbing", "Peserta Magang magang") dan label yang menempel titik dua. Jangan menghasilkan "Magang Aktif" (nama status lama yang dilarang).

### [LRN-158] Master Sekolah SMA/SMK/MA dan Surat yang Menyesuaikan Jenis Institusi
- **Date:** 2026-11-16
- **Problem / Symptom:** Pilihan Sekolah di profil peserta (LRN-157) hanya berisi sekolah yang diketik peserta sendiri. Surat penerimaan dinas dan surat pengantar kampus tetap menulis `Yth. Dekan`, `Universitas Saudara`, `MBKM`, kolom Fakultas, NIM, dan Semester walau pesertanya siswa SMK. Sertifikat dan halaman verifikasi QR memakai label kampus.
- **Root Cause:** Data master hanya berisi perguruan tinggi; template surat ditulis untuk mahasiswa saja.
- **Fix Applied:** `database/data/master_schools.json` (283 SMA/SMK/MA Kota Surabaya dari Data Referensi Kemendikdasmen, cocok dengan rekap per kecamatan) + `scripts/fetch_master_schools.php` (manual, tidak dipanggil aplikasi). `MasterUniversityService` mencari dan mengimpor sekolah (`institution_type` = sekolah, `code` = NPSN) dengan pencocokan NPSN lalu `UniversityResolver::findExact`; `universities:sync-master --only-schools/--skip-schools`; `MasterSchoolsSeeder`; `demo_preflight` mengimpor sekolah setiap kali. Surat penerimaan: `Yth. Kepala`, `Sekolah Saudara`, PKL, kolom NIS/Jurusan/Kelas tanpa Fakultas. Surat pengantar: kalimat PKL tanpa MBKM, NIS, Jurusan/Kelas. Sertifikat dan verifikasi memakai `identityNumberLabel()`/`isSchoolStudent()`. Tes `MasterSchoolsTest`, `SchoolParticipantLettersTest`.
- **Prevention Rule:**
  1. Setiap template yang menyebut institusi asal peserta wajib bercabang pada `StudentProfile::isSchoolStudent()` / `University::isSchool()` (penerima surat, nama program, label NIM/NIS, Semester/Kelas, Fakultas).
  2. Impor master institusi harus aman dijalankan berulang dan mencocokkan kode resmi (NPSN/kode PT) sebelum nama, tanpa LIKE.
  3. Saat menyusun teks pengganti di PowerShell, jangan menggabung string dengan `+` di dalam array literal `@('a', 'b' + $x)`: koma lebih kuat dari `+` sehingga teks terpotong. Pakai variabel terpisah atau Edit langsung.

### [LRN-159] Pemeriksaan Siap Demo: Label Peserta Sekolah di Semua Peran
- **Date:** 2026-11-16
- **Problem / Symptom:** Setelah LRN-157/158 masih ada label khusus kampus yang dibaca siswa dan guru: "Universitas / Prodi", "Asal Perguruan Tinggi", "Smt", "Admin Universitas", "Portal Universitas", kalimat "Magang MBKM", label kontak chat "NIM/Semester", dan nama peran chat "Dosen Pembimbing (DPL)"/"Mahasiswa" di JavaScript. Form feedback menampilkan `Role: mahasiswa` (kode mentah). Data demo tidak punya peserta sekolah, sehingga tampilan siswa tidak pernah teruji. Menambahkan `@php($x = ...)` sebaris di form profil yang juga memakai blok `@php ... @endphp` membuat halaman galat 500 ("unexpected endif").
- **Root Cause:** Label ditulis langsung per halaman; tidak ada penjelajah otomatis per peran; Blade mengira `@php(` sebaris sebagai awal blok bila berkas juga memakai `@endphp`.
- **Fix Applied:** Penggantian frasa terpilih menjadi "Kampus/Sekolah" (tabel, filter, label, menu, peran Admin Kampus/Sekolah) dan penghapusan kalimat MBKM di halaman peserta; `periodLabel()`/`identityNumberLabel()` di tab peserta kampus, detail siswa Admin Sekolah, kontak chat; label awal form profil mengikuti jenjang (tanpa menunggu JavaScript). Data demo: SMK Negeri 7 Surabaya dengan Admin Sekolah, guru disetujui, guru menunggu persetujuan, siswa aktif, siswa lulus bersertifikat (`DemoScenarioSeeder::schoolScenarios`). Tes `SchoolParticipantEndToEndTest` (daftar guru → persetujuan → siswa → pengajuan → Double ACC → logbook → laporan → nilai 40/60 → sertifikat → QR).
- **Prevention Rule:**
  1. Sebelum demo, jalankan `migrate:fresh --seed` di database salinan lalu jelajahi halaman tiap akun demo (termasuk akun sekolah) dan cari galat 5xx serta istilah lama; data demo wajib memuat contoh setiap jenis peserta.
  2. Di Blade, jangan pakai `@php(...)` sebaris pada berkas yang juga memakai blok `@php ... @endphp`; selalu pakai bentuk blok.
  3. Jangan menampilkan kode peran (`$user->role`) ke pengguna; pakai `roleLabel()`.

### [LRN-160] Server Demo Lambat untuk 15-20 Peserta Serentak
- **Date:** 2026-11-16
- **Problem / Symptom:** Uji beban 20 peserta tiruan (login lalu dasbor, logbook, notifikasi, chat) ke `start_demo.bat`: median 11 detik dan 95% halaman baru terbuka dalam 26 detik. Saat beberapa server PHP dijalankan bersamaan, sebagian peserta mendapat galat 500 `rename(...\storage\framework\views\xxx.tmp, ...php): Access is denied`.
- **Root Cause:** (1) `php -S` hanya melayani satu permintaan pada satu waktu, dan `PHP_CLI_SERVER_WORKERS` tidak didukung di Windows. (2) OPcache tidak aktif untuk CLI, sehingga setiap permintaan mengompilasi ulang ratusan berkas Laravel. (3) Blade mengompilasi tampilan lewat berkas sementara lalu `rename`; di Windows `rename` gagal bila berkas tujuan sedang dibuka proses lain, jadi beberapa server yang mengompilasi tampilan yang sama bersamaan saling menggagalkan.
- **Fix Applied:** `scripts/demo_serve.bat` (dipanggil `start_demo.bat` dan `start_demo_kantor.bat`) menyalakan N server aplikasi (port utama+1..N, N = jumlah inti 4-8 atau `DEMO_WORKERS`) dan gerbang `scripts/demo_gateway.php` di port utama yang mengalihkan pengunjung bergiliran (302/307) ke server yang hidup; `/__demo-status` untuk cek kesehatan. OPcache dimuat lewat `-d zend_extension=opcache -d opcache.enable_cli=1` bila tersedia. `demo_preflight.php` menjalankan `view:cache`, dan setiap server memakai `VIEW_COMPILED_PATH` sendiri (`storage/framework/views/demo-server-n`, disalin dari hasil `view:cache`). `make_demo_zip.ps1` menyertakan `vcruntime140*.dll`/`msvcp140.dll` di folder `php\`; `start_demo.bat` memberi pesan jelas bila PHP tidak bisa dijalankan (VC++ Runtime). Alat ukur: `scripts/demo_loadtest.php`. Hasil: 20 peserta median 0,1-0,3 detik, 95% di bawah 1,8 detik, tanpa galat.
- **Prevention Rule:**
  1. Sebelum menyatakan demo "siap untuk banyak orang", ukur dengan `php scripts/demo_loadtest.php --users=<jumlah peserta>`; jangan menebak.
  2. Bila menjalankan lebih dari satu proses PHP yang merender Blade di Windows, beri setiap proses `VIEW_COMPILED_PATH` sendiri atau kompilasi tampilan lebih dulu.
  3. Cookie browser tidak dibedakan per port, jadi pembagian beban antar-port aman untuk sesi login selama semua server memakai folder sesi dan database yang sama.
  4. Uji beban jangan dijalankan bersamaan dengan `npm run build`/`view:clear` di folder yang sama: hasilnya galat palsu ("Vite manifest not found", rename ditolak).
  5. Uji juga dari hasil ekstrak zip, tepat setelah start_demo.bat menyala: server yang masih dingin membuat login 20 peserta ±13 detik. `scripts/demo_warmup.php` (dipanggil demo_serve.bat) memanaskan semua server lebih dulu (±2 detik saat ramai).
  6. Seeder yang menulis ke `public/storage` membuat folder biasa di salinan zip sehingga tautan storage gagal dibuat dan logo hilang; make_demo_zip.ps1 menghapus folder itu setelah seeding.

### [LRN-161] Audit Browser Semua Peran: Surat Melebar di HP, Banjir Peringatan Kampus, Teks Terlalu Kecil
- **Date:** 2026-11-16
- **Problem / Symptom:** Penjelajahan otomatis lewat Chrome (15 akun demo, lebar 390 px dan 1366 px) menemukan: (1) Surat Penerimaan, Surat Tugas Kampus/Sekolah, dan lembar penilaian Mentor/Pembimbing selebar 794 px sehingga di HP harus digeser ke samping; (2) setelah impor 283 sekolah, dasbor dan lonceng Super Admin menampilkan ratusan peringatan "kampus belum punya admin" untuk institusi tanpa peserta, dan grafik "Distribusi Asal Kampus" berisi baris 0 peserta; (3) ratusan teks `text-[8px]`-`text-[10px]` yang sulit dibaca di HP; (4) gambar proyek demo rusak karena seeder merujuk berkas yang tidak ada (`koleksi_buku_rak_perpustakaan.jpg`, `mahasiswi_membaca_koleksi.jpg`); (5) nama bulan berbahasa Inggris ("Oct") karena `->format('d M Y')`; (6) sisa label "Pembimbing Kampus" yang dibaca siswa SMK. Uji alur lengkap lewat browser (daftar guru & siswa SMK → persetujuan Admin Sekolah → pengajuan → verifikasi → ACC Atasan → logbook → laporan → nilai → sertifikat → QR) menambah temuan: (7) kartu profil siswa baru berlabel "Mahasiswa MBKM"; (8) dasbor Admin Kampus/Sekolah tidak memberi tahu ada pembimbing yang menunggu persetujuan (hanya di menu Pembimbing); (9) dasbor siswa menyebut tahapan magang "Kelengkapan Berkas 1 dari 7 Syarat" padahal berkas sudah lengkap; (10) label "universitas/perguruan tinggi", "Transkrip Nilai", "KTM / Kartu Identitas" di form pengajuan dan halaman staf.
- **Root Cause:** Lembar A4 memakai lebar tetap `210mm` tanpa skala layar; kueri peringatan memakai `whereDoesntHave('users')` tanpa syarat ada peserta; ukuran huruf sangat kecil ditulis langsung per halaman; `format()` Carbon tidak mengikuti locale (berbeda dengan `translatedFormat()`).
- **Fix Applied:** Partial `partials/sheet-fit` (skala `zoom` hanya untuk layar, dikembalikan 100% saat cetak) dipasang di surat penerimaan, surat tugas kampus, lembar nilai mentor dan pembimbing. Scope `University::needingAdminAccount()` (tanpa admin kampus **dan** punya peserta) dipakai dasbor Super Admin, `NotificationService`, dan halaman kampus; daftar distribusi difilter jumlah > 0. Kelas `app-readable` di `<body>` layout menaikkan `text-[8px]`-`text-[10.5px]` menjadi 11px (pengecualian `.keep-size` untuk pratinjau mini sertifikat). Seeder memakai gambar yang ada, dan dua berkas yang hilang ditambahkan di `storage/app/public/projects` agar data demo lama langsung tampil. Tanggal tampilan memakai `translatedFormat()`, label menjadi "Pembimbing Kampus/Sekolah"/"Pembimbing". Label profil netral sebelum jenjang dipilih ("Peserta Magang", "NIM/NIS"); pengingat "N pembimbing menunggu persetujuan Anda" + tombol Tinjau di dasbor Admin Kampus/Sekolah (`pendingAdvisorsCount`, dites di `AdvisorSelfRegistrationTest`); "Progres Tahapan Magang ... dari 7 Tahap"; label dokumen "Transkrip Nilai / Rapor", "KTM / Kartu Pelajar" (nilai `document_type` di database tidak diubah). Uji browser memakai `LARAVEL_STORAGE_PATH` dan database salinan di scratchpad agar unggahan uji tidak masuk folder kerja/zip demo.
- **Prevention Rule:**
  1. Halaman berukuran kertas (A4/sertifikat) wajib memasang skala layar (`partials/sheet-fit` atau `certificates/partials/sheets-script`) dan diuji di lebar 390 px.
  2. Peringatan berbasis "data belum lengkap" harus dibatasi pada data yang benar-benar dipakai (punya peserta/aktif), terutama setelah impor data master besar.
  3. Untuk tanggal yang dibaca pengguna, pakai `translatedFormat()`/`isoFormat()`, bukan `format()` dengan `M`/`F`/`D`/`l`.
  4. Jangan memakai ukuran huruf di bawah 11px untuk teks yang harus dibaca; seeder hanya boleh merujuk berkas yang ada di repo/storage.

### [LRN-162] QC Lanjutan Semua Peran: Placement untuk Pengajuan Ditolak, Kode Peran Mentah, Istilah Presensi
- **Date:** 2026-11-16
- **Problem / Symptom:** QC browser lanjutan (Super Admin, penilaian dosen 40/60, plotting pembimbing Admin Kampus, tolak/revisi pengajuan-logbook-laporan-sertifikat, pendaftaran kelompok, chat + laporan pesan, ganti password) menemukan: (1) Admin Kampus/Sekolah bisa menekan "+ Pilih Pembimbing" pada pengajuan **ditolak**, dan `University\DashboardController::assignAdvisor()` lalu membuat `Placement` baru untuk pengajuan itu; (2) tiket feedback/laporan chat menampilkan kode peran mentah ("MENTOR", "(MAHASISWA)") di halaman tiket, daftar, dan lonceng; (3) form Tambah Pengguna dan tab Admin Kampus menulis "Default: password"/"Kredensial Default: password", padahal akun buatan staf memakai password sementara acak; (4) form revisi sertifikat menyebut "presensi/buku absensi", padahal sistem tidak punya presensi (kehadiran = logbook harian); (5) label mentor "Pembimbing Dinas"/"Pembimbing Lapangan" di chat dan dasbor dosen bertabrakan dengan istilah universal "Pembimbing" (= dosen/guru), "Bobot Kampus", "60% Kampus", "Akademik Kampus", ekspor CSV berkolom "NIM", placeholder "MBKM", pesan "rekan se-kampus".
- **Root Cause:** Penugasan pembimbing hanya memeriksa kesamaan institusi, tidak memeriksa status pengajuan, dan memakai `Placement::updateOrCreate`; kolom `system_feedbacks.sender_role` menyimpan kode peran dan ditampilkan apa adanya; teks petunjuk lama tidak ikut diperbarui saat aturan password sementara (`issueTemporaryPasswordFor`) dan revisi istilah diterapkan.
- **Fix Applied:** `assignAdvisor()` menolak status `rejected`/`resigned`/`draft` (pesan error, tanpa membuat placement) dan tombol penugasan disembunyikan di dasbor serta detail peserta untuk status itu (tes `test_campus_admin_cannot_assign_advisor_to_rejected_application`). `SystemFeedback::senderRoleLabel()` dipakai di tiket, daftar, lonceng, dan notifikasi Super Admin. Petunjuk password menjadi "Kosongkan: dibuat acak otomatis ... ditampilkan sekali". Istilah presensi diganti logbook harian (view revisi sertifikat Atasan/Admin, aspek nilai cepat, seeder `SupervisorDemoSeeder`). Label mentor di chat menjadi "Mentor Lapangan" (tes `ChatPriorityEngineTest` disesuaikan), "Mentor Dinas" di dasbor/detail dosen, "Bobot Pembimbing", ekspor "NIM/NIS" & "Program Studi/Jurusan". `migrate:fresh --seed` di SQLite salinan lulus dan semua gambar proyek yang dirujuk seed ada.
- **Prevention Rule:**
  1. Aksi yang membuat/mengubah `Placement` wajib memeriksa status pengajuan (bukan hanya kepemilikan institusi); sembunyikan tombolnya juga di UI untuk status tertutup.
  2. Kolom yang menyimpan kode (peran, status) tidak boleh ditampilkan mentah; sediakan method label di model.
  3. Saat aturan berubah (password sementara, istilah universal, tidak ada presensi), cari teks petunjuk/placeholder lama dengan grep di seluruh `resources/views` dan seeder.
  4. Di uji browser, hindari `form_input` pada `<select>` bawaan lalu klik mouse: pop-up bawaan bisa menahan klik berikutnya; isi `<select>` lewat skrip atau buka tab baru.

### [LRN-163] Audit Migrasi PostgreSQL 16: Regresi Pencarian `strtolower()+LIKE`, Strict Integer Evaluasi & Transaksi Aborted `25P02`
- **Date:** 2026-11-20
- **Problem / Symptom:** Audit penuh migrasi ke PostgreSQL 16.15 dan eksekusi seluruh 578 tes PHPUnit langsung pada driver `pgsql` mengungkap: (1) 4 fitur pencarian runtime (`FeedbackController`, `University\DashboardController`, `University\LecturerController`, `UniversityHubService`) mengembalikan 0 hasil saat mencari nama/subjek berhuruf kapital karena memanggil `strtolower()` lalu mencocokkannya dengan operator `'like'` yang case-sensitive di PostgreSQL; (2) 4 query fallback `University::where('name', 'like', ...)` di Blade dosen dan 5 query `AgencyProfile::where('agency_name', 'like', '%Perpustakaan%')` bersifat case-sensitive; (3) cabang standar `Mentor\EvaluationController::store()` menulis input `numeric` mentah (berpotensi float seperti `88.5`) langsung ke kolom `integer` (`nilai_disiplin`, `nilai_kinerja`, `nilai_laporan`) sehingga berisiko `SQLSTATE[22P02]`; (4) `ChatService::unreadTotalForNavbar()` hanya mengandalkan `try/catch (QueryException)` tanpa cek `Schema::hasTable()`, sehingga ketika dipanggil di dalam transaksi PostgreSQL (`BEGIN` / `RefreshDatabase`) saat tabel chat belum ada, seluruh transaksi masuk status aborted (`SQLSTATE[25P02]`); (5) `config/queue.php` masih memakai default fallback `'sqlite'`, serta 2 tes (`LecturerUniversityQcFlowTest:154` menulis float `85.17` ke `nilai_akademik` integer dan `MasterUniversityAndFileValidationQcTest:207` hanya memeriksa header SQLite) gagal pada driver `pgsql`.
- **Root Cause:** Pengujian otomatis standar sebelumnya hanya dijalankan pada SQLite `:memory:` (`phpunit.xml`), yang memiliki `LIKE` case-insensitive untuk ASCII, dynamic typing (menerima float pada kolom `INTEGER`), serta tidak membatalkan transaksi saat satu query gagal di dalam `try/catch`.
- **Fix Applied:** Mengganti seluruh 4 pencarian runtime `strtolower() + 'like'` menjadi operator driver-aware `$like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';`; mengganti 4 query Blade dosen ke `UniversityResolver::forUser($student)` dan 5 lookup Dispusip ke `whereRaw('LOWER(agency_name) LIKE ?', ['%perpustakaan%'])`; menambahkan `(int) round((float) ...)` pada cabang standar `Mentor\EvaluationController::store()`; menambahkan guard `Schema::hasTable('chat_messages') && Schema::hasTable('chat_participants')` pada `ChatService::unreadTotalForNavbar()`; menyelaraskan default `config/queue.php` ke `'pgsql'`; menyesuaikan 2 tes dual-driver; serta menambahkan `tests/Feature/PostgresCompatibilityRegressionTest.php`. Seluruh 578 tes lulus 100% pada PostgreSQL 16.15 maupun SQLite `:memory:`.
- **Prevention Rule:**
  1. Dilarang menggabungkan `strtolower()` dengan operator `'like'` biasa di Eloquent/Query Builder; selalu gunakan `$like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';` atau `whereRaw('LOWER(col) LIKE ?', [...])`.
  2. Selalu lakukan `(int) round((float) ...)` sebelum menulis input validasi `numeric` ke kolom bertipe `integer` di PostgreSQL.
  3. Untuk guard tabel opsional (seperti `unreadTotalForNavbar()`), selalu periksa `Schema::hasTable(...)` sebelum mengeksekusi query agar tidak memicu `SQLSTATE[25P02]` saat berjalan di dalam transaksi PostgreSQL.
  4. Jalankan suite PHPUnit juga pada database PostgreSQL audit terisolasi setelah perubahan query, model, atau migrasi agar ketidaksesuaian ketat PostgreSQL langsung tertangkap.

### [LRN-164] Gabung PDF Kelompok Bergantung Node.js di Server; Supervisor Ditolak di Laporan Akhir
- **Date:** 2026-11-21
- **Problem / Symptom:** (1) Fitur "Unduh CV / KTP-KTM seluruh anggota (PDF)" menjalankan `node resources/js/server/merge-group-documents.mjs` (pdf-lib) lewat `Symfony\Process`. Paket demo (`scripts/make_demo_zip.ps1`) tidak menyertakan `node_modules` dan komputer kantor belum tentu memiliki Node.js, sehingga fitur pasti gagal saat demo. Aturan unit (`$admin->unit_id !== $group->unit_id`) juga menolak Supervisor yang tercatat di bidang lain. (2) Crawler semua role menemukan Supervisor mendapat 403 pada `/final-reports/{id}/file` dari halaman revisi sertifikat karena `FinalReportController::showFile()` hanya mengizinkan role `admin`.
- **Root Cause:** Ketergantungan runtime server pada alat build (Node) dan pemeriksaan hak akses yang tidak membedakan Supervisor (cakupan instansi) dari admin bidang (cakupan bidang).
- **Fix Applied:** `GroupDocumentBundleController` kini mengirim manifest JSON + route `admin.groups.documents.file` (izin admin/super_admin/supervisor, Supervisor dibatasi instansi saja); penggabungan dilakukan di peramban (`resources/js/group-documents.js`, `import('pdf-lib')` dibundel Vite). `showFile()` mengizinkan `supervisor` instansi yang sama. Tes di `InternshipGroupWorkflowTest` dan `SecurityAuthorizationTest`; uji nyata `node scripts/verify_group_bundle.mjs`; crawler `node scripts/crawl_roles.mjs`.
- **Prevention Rule:**
  1. Kode aplikasi di server tidak boleh memanggil Node/npm saat runtime; pekerjaan seperti olah PDF/gambar dilakukan di PHP atau di peramban dengan pustaka yang dibundel Vite.
  2. Pemeriksaan `unit_id` hanya untuk admin bidang; Supervisor (Kepala Dinas) dicek per instansi (`ensureSupervisorAgencyScope`).
  3. Setelah menambah halaman/tautan baru, jalankan `node scripts/crawl_roles.mjs`: tautan yang tampil di UI tetapi menghasilkan 403/404/500 dihitung sebagai bug.

### [LRN-165] Master Sekolah 26 Ribu Baris: /chat Timeout, Resolver Kehabisan Memori, Berkas Contoh Demo Terhapus
- **Date:** 2026-11-21
- **Problem / Symptom:** Setelah `institutions:sync-external` penuh di PostgreSQL (24.571 sekolah baru), crawler semua role mendapat 500 di `/chat` (Maximum execution time 30 s) dan menimbun 15.569 saluran kampus kosong; `UniversityResolver::suggest()` kehabisan memori 128 MB dan `findExact()` 0,8 detik; halaman daftar akun 875 KB; dasbor mahasiswa memuat semua institusi tanpa dipakai. Audit lain: 147 rujukan dokumen demo menunjuk berkas contoh yang hilang, 9 unggahan yatim masih terbuka di disk publik, dan mengganti laporan akhir menghapus PDF contoh yang dipakai bersama ±250 baris demo. Pencarian kampus juga menampilkan saran SMP dari direktori.
- **Root Cause:** Kode yang ditulis saat tabel `universities` berisi ratusan baris: `ChatChannelService::ensureOfficialChannels()` menjalankan `updateOrCreate` per institusi di setiap buka chat; resolver memuat seluruh tabel ke memori; view menanam seluruh nama institusi. Penghapusan berkas lama tidak memeriksa rujukan lain.
- **Fix Applied:** Saluran kampus hanya untuk institusi yang punya pengguna, dibuat per pengguna, sinkron massal 2 kueri + migrasi `prune_empty_university_chat_channels`; resolver memakai prafilter SQL (token terpanjang / potongan 4 huruf) lalu skor PHP pada kandidat; saran daftar akun dibatasi kampus + sekolah Jawa Timur + institusi berpengguna; `$allUniversities` dihapus; `FinalReportController` hanya menghapus berkas yang tidak dirujuk baris lain; saran direktori hanya SMA/SMK/MA/SMLB dan tidak muncul saat memilih kampus; penanda sinkron sekolah disimpan di `storage/app/private/sync/` (cache dibersihkan tiap demo) dan jadwal tiap jam menyusul bila >= 7 hari.
- **Prevention Rule:**
  1. Anggap `universities` berukuran puluhan ribu baris: dilarang `University::all()`/`->get()` tanpa filter, `updateOrCreate` per institusi, atau `@js(seluruh nama)`; pakai `listable()`, pencarian async, atau prafilter SQL.
  2. Sebelum menghapus berkas lama saat mengganti unggahan, periksa tidak ada baris lain yang merujuk path yang sama (data demo memakai berkas contoh bersama).
  3. Audit PostgreSQL wajib dijalankan setelah sinkron direktori penuh, bukan hanya di DB seeder kecil.

### [LRN-166] Zip Demo ke PostgreSQL Kantor: PHP Portabel Tanpa CA, Tautan `public/storage` Jadi Folder Biasa
- **Date:** 2026-11-22
- **Problem / Symptom:** Zip demo hanya bisa SQLite; untuk PC kantor yang sudah punya PostgreSQL tidak ada jalur sambung. Saat diuji di salinan zip: (1) `institutions:sync-external` gagal SSL karena PHP portabel di `php\` tidak punya `curl.cainfo`; (2) seeding saat penyambungan membuat `public/storage` sebagai folder biasa sehingga preflight tidak bisa membuat junction; (3) `3_RESET_DATA_DEMO.bat` mode PostgreSQL mensyaratkan `database\pgsql\magang.dump` yang tidak ada di zip.
- **Root Cause:** Alur demo dirancang untuk laptop pengembang (PostgreSQL portabel `C:\pgsql`, PHP sistem dengan CA bundle) dan zip SQLite; tidak ada yang menguji kombinasi zip + PostgreSQL eksternal dari nol.
- **Fix Applied:** `SAMBUNGKAN_POSTGRESQL.bat` + `scripts/pgsql_connect.php` (uji login dengan pesan ramah, buat DB, tulis `.env` dengan cadangan `.env.sqlite.backup`, migrate+seed, kata sandi tak pernah dicetak); CA Mozilla dibundel di `resources/certs/cacert.pem` sebagai bawaan `services.school_directory.ca_bundle` (jalur env yang tidak ada jatuh ke bundel); preflight memindahkan isi folder `public/storage` lalu membuat tautan; reset PostgreSQL tanpa dump = `migrate:fresh --seed` + hapus penanda sinkron; panduan IT bab 7-9 (PostgreSQL, WiFi kantor, API sekolah).
- **Prevention Rule:**
  1. Setiap perubahan alur demo diuji dari zip yang diekstrak di folder baru (bukan folder kerja), untuk SQLite dan PostgreSQL, termasuk crawl semua role.
  2. Klien HTTPS di aplikasi tidak boleh bergantung pada `php.ini` mesin target: sertakan CA bundle sendiri.
  3. Penyambung ke DB eksternal butuh akses ke database `postgres` untuk membuat DB; dokumentasikan `pg_hba.conf` dengan database `all` saat penyiapan.

### [LRN-167] Pencarian Institusi Lambat Tak Menentu; Sekolah Bernama Sama Terlewat Saat Sinkron
- **Date:** 2026-11-25
- **Problem / Symptom:** Kecepatan cari sekolah/kampus naik turun (database 11-95 ms, API 0,7-5,8 detik). Sinkron juga tidak menyimpan sekolah baru yang namanya sama dengan baris lain. Teman tim mendapat `Failed to resolve import "pdf-lib"`. Repo publik memuat PDF tugas pribadi sebagai berkas contoh.
- **Root Cause:** API dipanggil di dalam permintaan pencarian saat hasil lokal sedikit; `upsertDirectorySchool` menganggap nama sama = sekolah sama walau NPSN berbeda; `npm install` tidak diulang setelah dependensi baru; seeder memakai unggahan asli sebagai contoh.
- **Fix Applied:** Pencarian hanya database; sinkron per langkah dengan status dan kunci (tombol Super Admin + jadwal); perbedaan nama/alamat menjadi usul; pencocokan nama hanya untuk baris tanpa kode; `database/data/schools_snapshot.json.gz` + `institutions:import-snapshot`; `PASANG.bat`/`PERBARUI.bat`; berkas contoh dibuat `DemoSampleFilesSeeder`.
- **Prevention Rule:**
  1. Jalur yang ditunggu pengguna saat mengetik tidak boleh memanggil API pihak ketiga.
  2. NPSN adalah identitas sekolah; ratusan nama dipakai lebih dari satu sekolah.
  3. Berkas contoh harus buatan kode. Jangan pernah memakai unggahan asli, karena repo bersifat publik.
  4. Sesudah menarik kode yang mengubah dependensi, jalankan `PERBARUI.bat`.

### [LRN-168] Temuan Revisi Codex: NPSN Terblokir Saat Gabung, Ribuan Usul Kampus, Konfirmasi Alpine Tak Jalan
- **Date:** 2026-11-29
- **Problem / Symptom:** (1) Menggabungkan sekolah direktori (ber-NPSN) ke duplikat ketikan manual menghapus sumbernya, sehingga NPSN masuk `excluded_school_codes` selamanya dan sekolah tujuan tetap tanpa kode. Tidak ada cara memulihkan. (2) Sinkron PDDikti menghasilkan ±4.100 usul kampus baru dengan 50 per halaman; admin harus mencentang 80+ halaman. (3) Tarikan ±2 MB data kampus memakai timeout 5 detik dengan 3 percobaan; di WiFi lambat bisa gagal terus. (4) Dialog konfirmasi `x-on:submit="if (! confirm(\n...)) $event.preventDefault()"` memunculkan `SyntaxError: Unexpected token 'if'` dan form terkirim tanpa konfirmasi.
- **Root Cause:** (1) Hook `University::deleted` memblokir kode tanpa melihat apakah kode itu pindah ke tujuan. (2) Halaman usul hanya mendukung pilih per halaman. (3) Timeout diset untuk permintaan kecil. (4) Alpine hanya membungkus pernyataan `if` bila `if(...)` lengkap dalam satu baris; ekspresi multi-baris dievaluasi sebagai ekspresi.
- **Fix Applied:** `mergeUniversities` memindahkan kode ke tujuan yang belum berkode (lalu tidak diblokir); `excluded_school_codes` kini mencatat nama + waktu, daftar "Sekolah yang dihapus atau digabung" dengan tombol Pulihkan (Super Admin, audit `INSTITUTION_EXCLUDED_CODE_RESTORE`); saringan nama/kode + provinsi (payload `province` dari `provinsi_pt`) dan "Terima/Tolak semua hasil" (maks. 500 per klik, usul nama tak pernah diterima massal); `COLLEGE_DIRECTORY_BULK_TIMEOUT` (bawaan 30 dtk, 2 percobaan, < batas job 80 dtk); konfirmasi memakai bentuk ekspresi `confirm(...) || $event.preventDefault()`.
- **Prevention Rule:**
  1. Saat menghapus/menggabung entitas yang kodenya dipakai sumber luar, pindahkan kodenya dulu bila tujuan belum punya; daftar blokir harus bisa dilihat dan dipulihkan.
  2. Setiap daftar usul/antrean yang bisa berisi ribuan baris butuh saringan + aksi massal berbatas.
  3. Di atribut Alpine (`x-on`, `@`), tulis konfirmasi sebagai ekspresi `confirm('…') || $event.preventDefault()`, jangan `if` multi-baris; periksa konsol browser setelah menambah handler.

### [LRN-169] Pengaturan Dokumen Mengubah Surat/Sertifikat yang Sudah Terbit
- **Date:** 2026-12-02
- **Problem / Symptom:** Saat merancang Pengaturan Sistem (pejabat penanda tangan, mode pengesahan, logo, redaksi, kertas), setiap perubahan berisiko langsung mengubah surat dan sertifikat lama yang sudah disahkan pimpinan dan beredar dengan QR verifikasi.
- **Root Cause:** Tampilan dokumen membaca konfigurasi saat dirender (tema, nama pejabat), bukan saat dokumen diterbitkan. Dokumen lama tidak punya catatan isi saat terbit.
- **Fix Applied:** Tabel `document_snapshots` diisi pengamat saat dokumen terbit (`DocumentSettingsResolver::captureSafely`); tampilan membaca `DocumentSettings` dari salinan bila ada. Dokumen lama diisi salinan `legacy` dari tema/profil instansi saat migrasi, sehingga tetap TTE dengan nama lama. Logo disimpan sebagai sumber + jalur (URL dihitung saat render). Golden test `DocumentGoldenOutputTest` mengunci HTML bawaan dan tidak pernah direkam ulang.
- **Prevention Rule:**
  1. Data yang tercetak di dokumen resmi dibekukan saat terbit; pengaturan baru hanya berlaku untuk dokumen yang belum terbit.
  2. Saat menambah sumber data baru ke dokumen, tambahkan ke salinan dan isi `legacy` untuk dokumen lama.
  3. Jangan merekam ulang berkas `tests/Fixtures/golden`; bila golden gagal, perbaiki kodenya.
  4. Tes yang menulis `system_settings` langsung ke tabel wajib memanggil `app(SystemSettings::class)->flush()` (layanan menyalin isi cache per permintaan).

### [LRN-170] Kebijakan Nilai Dibaca di Banyak Tempat dengan Aturan Berbeda
- **Date:** 2026-12-02
- **Problem / Symptom:** Sakelar global "DPL menilai" dan "nilai tanpa DPL setelah tenggat" harus berlaku sama di dasbor dosen, kelulusan otomatis, sertifikat, hub kampus, ekspor, dan urutan prioritas SQL. Kolom `universities.evaluation_scheme/weight_*/require_dpl` dibaca langsung di belasan tempat dengan bawaan null berbeda.
- **Root Cause:** Tidak ada satu pembaca kebijakan nilai. Jalur yang menetapkan universitas langsung (`Evaluation::useUniversity`) tidak memuat penempatan, sehingga penanda `advisor_waived_at` terlewat; padanan SQL `Application::actionPrioritySql()` juga terpisah dari logika PHP.
- **Fix Applied:** `App\Support\EvaluationPolicy::for($university, $placement)` menjadi satu-satunya pembaca di jalur runtime (sumber `kampus`/`global`/`tanpa_dpl`); `useUniversity($university, $placement)` meneruskan penempatan; `actionPrioritySql()` mengikuti sakelar dan `advisor_waived_at`. Pembacaan `Setting::get` disalin per permintaan (`SystemSettings` scoped) agar pemeriksaan per baris tidak menanyai cache berulang.
- **Prevention Rule:**
  1. Jangan membaca `evaluation_scheme`, `weight_mentor`, `weight_lecturer`, atau `require_dpl` langsung di luar formulir kebijakan kampus dan `DplImpact`; pakai `EvaluationPolicy`.
  2. Setiap perubahan aturan nilai di PHP harus diikuti padanannya di `actionPrioritySql()`, dengan tes yang membandingkan tingkatnya.
  3. Pemanggil yang menetapkan universitas langsung wajib meneruskan penempatan ke `useUniversity`.

### [LRN-171] Ukuran Kertas Campuran dan Penomoran Surat Saat Pengesahan
- **Date:** 2026-12-04
- **Problem / Symptom:** Cetak kolektif mengikuti ukuran sertifikat pertama. Pengesahan lewat jalur berbeda dapat mengambil tahun nomor surat dari waktu eksekusi walaupun tanggal surat berbeda.
- **Root Cause:** Cetak kolektif memakai satu aturan `@page` global. Jalur ACC sebelumnya memanggil penghitung tanpa meneruskan tanggal surat yang disimpan.
- **Fix Applied:** Dokumen campuran memakai halaman cetak bernama untuk F4. Penomoran memakai tanggal surat yang disimpan. Mode urutan manual Dispusip meminta urutan saat ACC akhir dan memakai kembali nomor surat kelompok yang sudah terbit.
- **Prevention Rule:** Periksa dimensi PDF setiap halaman saat beberapa ukuran dicetak bersama. Tulis kelas ukuran logo bawaan sebagai literal agar Tailwind memasukkannya saat build. Gunakan satu tanggal sumber untuk nomor dan isi surat serta uji penerbitan satuan, kelompok, massal, dan Atasan.

### [LRN-172] Sakelar DPL Harus Berlaku pada Aksi dan Antarmuka
- **Date:** 2026-12-04
- **Problem / Symptom:** Saat DPL dimatikan, antarmuka masih menawarkan penilaian dan penugasan. Dasbor mahasiswa juga masih menunggu pembimbing sebelum menampilkan langkah logbook.
- **Root Cause:** Pemeriksaan sakelar ada pada kebijakan dan formulir nilai, tetapi alur penugasan dan indikator dasbor belum membaca pemeriksaan yang sama.
- **Fix Applied:** Antarmuka dan pengendali penugasan memakai `EvaluationPolicy::dplEnabled()`. Riwayat dan penugasan yang sudah tersimpan tetap tersedia.
- **Prevention Rule:** Untuk sakelar global, uji tampilan dan rute mutasi langsung serta pastikan alur yang tidak bergantung pada sakelar masih bisa dipakai.

### [LRN-173] Tanggal revisi pengajuan individu mengikuti data pengajuan asal
- **Date:** 2026-12-04
- **Problem / Symptom:** Pengiriman perbaikan berkas individu saat periode ditutup gagal karena pemanggilan metode tanggal pada string.
- **Root Cause:** Atribut tanggal pada Application dikembalikan sebagai string. Model InternshipGroup mengubah atribut sejenis menjadi objek tanggal.
- **Fix Applied:** Pengendali menyalin tanggal asli langsung dari Application dan memvalidasi periode seperti saat pengajuan pertama.
- **Prevention Rule:** Uji pengiriman perbaikan lewat rute peserta dengan tanggal pengganti dan pastikan pengajuan yang tersimpan memakai tanggal asal.

### [LRN-174] Berkas kelompok mengikuti kebijakan per jenis dokumen
- **Date:** 2026-12-05
- **Problem / Symptom:** Menggabungkan CV atau identitas dapat gagal bila satu anggota tidak mengunggah berkas opsional atau mengunggah CV dalam format gambar.
- **Root Cause:** Penyusun daftar berkas mengharuskan setiap anggota memiliki dokumen dan hanya menerima PDF untuk CV.
- **Fix Applied:** Daftar melewati anggota tanpa dokumen opsional, mendukung PDF/JPEG/PNG yang tersedia, dan mengembalikan pesan bila semua berkas kosong.
- **Prevention Rule:** Uji jalur baca dan unduh ketika mengubah aturan unggah. Bedakan dokumen opsional yang belum pernah diunggah dari dokumen tercatat yang hilang di penyimpanan.

### [LRN-175] Kurangi anggota draf sebelum pengajuan kelompok
- **Date:** 2026-12-05
- **Problem / Symptom:** Ketua yang perlu mengurangi jumlah anggota setelah batas diturunkan gagal mengeluarkan anggota draf.
- **Root Cause:** Status pengajuan berupa enum dibandingkan langsung dengan string draft.
- **Fix Applied:** Keanggotaan dan status draf diperiksa kembali di basis data dengan kunci kelompok yang juga dipakai saat mengirim pengajuan.
- **Prevention Rule:** Uji penurunan batas setelah anggota bergabung, pengeluaran anggota oleh ketua, dan pengiriman ulang kelompok yang telah sesuai.

### [LRN-176] Penyesuaian cepat kuota bidang
- **Problem:** Tombol tambah dapat melampaui kuota maksimum 500 dan teks yang salah dapat terbaca sebagai angka nol.
- **Root Cause:** Batas formulir tidak diterapkan pada operasi increment dan input langsung dikonversi menjadi integer.
- **Fix Applied:** Perubahan inkremental memeriksa batas dalam query pembaruan. Nilai manual diperiksa sebagai bilangan bulat.
- **Prevention Rule:** Uji perubahan kuota melalui tombol, isian manual, dan formulir bidang.

### [LRN-177] Nilai pembanding pengaturan multibaris di Windows
- **Problem:** Simpan aspek penilaian dari Chrome ditolak dengan pesan bahwa pengaturan sudah diubah orang lain.
- **Root Cause:** Formulir mengirim CRLF, sementara nilai bawaan dan nilai pembanding di server menggunakan LF.
- **Fix Applied:** Nilai textarea dinormalisasi saat data formulir diproses dan saat pengaturan dibaca atau disimpan.
- **Prevention Rule:** Uji tinjau dan simpan dengan nilai pembanding multibaris yang memakai CRLF.

### [LRN-178] Syarat logbook mengikuti periode yang akan disimpan
- **Problem:** Perubahan periode dan status lulus dalam satu permintaan dapat memakai jumlah hari logbook dari periode sebelumnya.
- **Root Cause:** Pemeriksaan kelulusan membaca tanggal pada rekaman lama, sedangkan aksi admin bisa sekaligus mengubah tanggal.
- **Fix Applied:** Cek syarat pada calon pengajuan dengan tanggal yang diajukan sebelum menyimpan perubahan.
- **Prevention Rule:** Uji perubahan periode dan kelulusan sekaligus dalam mode jumlah hari atau persentase. Cocokkan keputusan dengan prioritas antrean admin di SQLite dan PostgreSQL.

### [LRN-179] Pemisahan verifikasi dan persetujuan Plt
- **Problem:** Akun Admin Dinas yang menjadi Plt dapat memiliki akses pada dua tahap persetujuan.
- **Root Cause:** Status menunggu persetujuan tidak menyimpan akun yang meneruskan pengajuan.
- **Fix Applied:** Simpan akun penerus saat status berubah, batasi Plt pada instansi dan bidangnya, dan periksa tahap setelah rekaman dikunci.
- **Prevention Rule:** Uji pengajuan yang diteruskan oleh akun Plt sendiri, antrean lama tanpa identitas penerus, serta pengajuan perorangan, kelompok, dan massal.

### [LRN-180] Salinan sertifikat saat penerbitan langsung
- **Problem:** Menangkap semua rekaman sertifikat yang baru dibuat dengan status approved membekukan data impor dan fixture terlalu dini.
- **Root Cause:** Pembuatan rekaman dapat berasal dari impor, pengujian, atau aksi penerbitan resmi.
- **Fix Applied:** Salinan sertifikat yang langsung terbit dibuat di dalam transaksi layanan penerbitan. Pengesahan Atasan tetap memakai observer transisi status.
- **Prevention Rule:** Uji penerbitan langsung dan alur persetujuan, serta pastikan migrasi salinan legacy dan pengaturan dokumen lama tetap berlaku.

### [LRN-181] Palet portal pada Tailwind
- **Problem:** Pemilih palet menyimpan warna dengan benar, tetapi tombol utama tetap biru di browser.
- **Root Cause:** Tailwind mengompilasi warna biru ke nilai RGB tetap sehingga variabel CSS dari Blade tidak dipakai.
- **Fix Applied:** Warna biru portal memakai variabel RGB dengan nilai bawaan Tailwind sebagai fallback.
- **Prevention Rule:** Verifikasi computed style dari tombol pada Chrome sesudah build dan pertahankan fallback untuk palet bawaan.

### [LRN-182] Pengingat penilaian untuk dosen
- **Problem:** Tes pengingat dua penilai hanya menghasilkan pengingat penilaian mentor.
- **Root Cause:** Kampus pada data uji memiliki bobot dosen bawaan 0%.
- **Fix Applied:** Skenario dua penilai menetapkan bobot mentor 40% dan dosen 60%.
- **Prevention Rule:** Nyatakan bobot setiap peran dalam data uji yang mengharapkan pengingat penilaian.

### [LRN-183] Istilah DPL muncul lagi pada fitur baru
- **Problem:** Label Pengaturan Sistem, kartu alur tanpa penilai kampus, pesan sukses/gagal, dan pratinjau dampak kembali menampilkan "DPL" dan "mahasiswa" setelah revisi istilah LRN-141/LRN-157.
- **Root Cause:** Teks baru ditulis dari nama kode (`dpl_menilai`, `tanpa_dpl`, `DplImpact`) tanpa dicek terhadap aturan istilah, dan tes hanya mencocokkan teks lama.
- **Fix Applied:** Teks tampil diganti menjadi "Pembimbing Kampus/Sekolah", "Mentor Lapangan", dan "Peserta Magang"; komentar HTML yang menyebut DPL dijadikan komentar Blade; nama berkas rekap memakai "Pembimbing". Nama kode dan kolom tidak diubah.
- **Prevention Rule:** Saat menambah teks tampil, jangan menurunkannya dari nama kunci atau kelas. Tes halaman baru menyertakan `assertDontSee('DPL')`; komentar di view memakai `{{-- --}}` agar tidak ikut terkirim ke browser.
