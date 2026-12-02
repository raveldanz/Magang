# CLAUDE.md

## PROJECT AGENT INSTRUCTIONS & AUTO-ACTIVATION RULE

You MUST read and strictly obey `.antigravity/agent_rules.md` and all files inside `.antigravity/rules/` (`architecture.md`, `database.md`, `media.md`, `quality.md`) on every single interaction before taking any action, without requiring any manual trigger phrase:
- **Phase 0 (Routing):** Direct *Coder* standard for simple single-file edits; `.antigravity/agents/` 3-stage pipeline (`planner.md` -> `coder.md` -> `reviewer.md`) for multi-file, feature, bugfix, or database tasks.
- **Phase 1 (Contextual Reconnaissance):** Inspect `.antigravity/rules/*`, `database/migrations/`, `app/Models/`, `app/Enums/`, trace `Route -> Middleware -> FormRequest -> Controller -> Service -> Model/Observer -> PostgreSQL -> Response/View`, and check blast radius across all roles before editing.
- **Phase 2 (Zero-Negligence Execution):** No placeholders (`// TODO`, `// ... existing code ...`), full-stack sync on schema changes, prevent N+1 (`with()`/`loadMissing()`), enforce `DB::transaction()`, `FormRequest` validation, and `CheckRole`/Policies.
- **Phase 3 (Self-Audit Loop & Response Format):** Verify imports/namespaces, strict PHP 8.2+ signatures, observers/routes/tests, and edge cases before replying with **Analysis & Blast Radius**, **Changes Executed**, and **Verification**.

---

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

**SIP-MAGANG** — internship lifecycle management system for Pemerintah Kota Surabaya (agencies ↔ universities ↔ students). UI text, labels, comments and most docs are in Bahasa Indonesia; keep new user-facing strings in Indonesian.

## Tech Stack

- Laravel 13 (`laravel/framework ^13.8`), PHP ^8.3, Breeze auth, Sanctum (API tokens)
- PostgreSQL in dev/prod (`DB_CONNECTION=pgsql`); **tests run on SQLite `:memory:`** (see `phpunit.xml`)
- Blade + Tailwind CSS 3 + Alpine.js, bundled by Vite
- `barryvdh/laravel-dompdf` (letters/certificates), `simplesoftwareio/simple-qrcode` (verification QR codes)
- Tests: PHPUnit 12 (no Pest installed)

## Commands

```bash
composer setup                     # install, .env, key, migrate, npm build
composer dev                       # serve + queue:listen + schedule:work + pail logs + vite (concurrently)
php artisan app:health             # scheduler & queue worker heartbeat check (see docs/DEPLOYMENT.md)
vendor/bin/pint --test             # code style check (repo is fully Pint-formatted)
php artisan migrate:fresh --seed   # DatabaseSeeder → DemoE2ESeeder: full 6-role demo data
php artisan storage:link           # required for logos/uploads (see learnings LRN-001/LRN-013 for Windows junction issues)

php artisan test                                                   # full suite
php artisan test tests/Feature/ApplicationStatusArchitectureTest.php
php artisan test --filter=test_review_status_enum_values           # single test method
php -l path/to/File.php                                            # syntax check
vendor/bin/pint path/to/File.php                                   # formatter (Laravel Pint)
php artisan optimize:clear && php artisan view:clear               # clear caches after view/route/config changes

npm run test:hermes    # Puppeteer multi-role E2E scripts in scripts/hermes_*.mjs (needs running app at 127.0.0.1:8000)
```

Demo accounts in the current `database/database.sqlite` (all password `password`): `admin@surabaya.go.id` (Super Admin), `admin.dispusip@surabaya.go.id` (Admin Dinas), `supervisor@dispusip.surabaya.go.id`, `mentor.dispusip@surabaya.go.id`, `dosen.unesa@unesa.ac.id`, `admin@unesa.ac.id` (universitas), `mahasiswa.aktif@unesa.ac.id` / `mahasiswa.lulus@unesa.ac.id`. Full list in `PANDUAN_DEMO.md`. Note the local `.env` uses SQLite (`database/database.sqlite`), not PostgreSQL.

### LAN demo & distribution zip

```bash
start_demo.bat          # double-click: scripts/demo_preflight.php (env, migrate, storage link, cache purge, port/IP/firewall check) then php -S 0.0.0.0:<port> + schedule:work
izinkan_firewall.bat    # run as administrator once: removes inbound Block rules for php.exe, adds an Allow rule
php scripts/demo_preflight.php --check                               # read-only readiness check
powershell -ExecutionPolicy Bypass -File scripts\make_demo_zip.ps1   # build → test → copy (no .git/node_modules/logs/tokens, APP_DEBUG=false, portable php/) → zip in parent folder
```

- The demo serves with `php -S` (not `artisan serve`) bound to `0.0.0.0`, with `-d upload_max_filesize=64M` etc.; the system php.ini only allows 2 MB uploads.
- For 15-20 concurrent users `scripts/demo_serve.bat` runs N `php -S` app servers (main port+1..N, `DEMO_WORKERS`, default = CPU cores 4-8, OPcache via `-d zend_extension=opcache`) plus `scripts/demo_gateway.php` on the main port, which redirects visitors round-robin; each server gets its own `VIEW_COMPILED_PATH` (Windows `rename` race, LRN-160). Measure with `php scripts/demo_loadtest.php --url=... --users=20`.
- Pages opened via `http://<LAN-IP>` are not a secure context: service worker/web push and chat voice recording are unavailable there; `navigator.clipboard` is polyfilled in `resources/js/app.js`.
- QR verification links must use `App\Support\PublicUrl::route()` (replaces a loopback host with `APP_PUBLIC_URL`, which `start_demo.bat` sets to the LAN address) so phones can open them.
- Never leave `public/hot` behind (Vite dev server is bound to 127.0.0.1, so other devices get unstyled pages); the preflight deletes it. Never load Tailwind/JS from a CDN — the demo may have no internet; external web fonts are loaded non-blocking.

## Architecture

### Roles & authorization
- `users.role` is a plain string. Roles: `super_admin`, `admin` (Admin Dinas), `mentor` / `pembimbing` (field mentor, aliases), `dosen` / `academic_advisor` (university lecturer/DPL, aliases), `universitas` (university admin), `mahasiswa` (student).
- `App\Http\Middleware\CheckRole` (alias `role`, registered in `bootstrap/app.php`) handles aliases and a **Super Admin bypass**: a user with role `super_admin`, *or* `admin` with `agency_profile_id = null`, passes any `role:admin` / `role:super_admin` gate. Agency admins are scoped by `agency_profile_id`; university users by `university_id`.
- Impersonation (Quick Role Switcher, `Admin\ImpersonationController`) stores `impersonator_id` in session; `CheckRole` redirects impersonated users to their own dashboard instead of 403.
- `routes/web.php` groups routes per role with URL/name prefixes: `student.*`, `admin.*`, `mentor.*`, `lecturer.*`, `university.*`. Controllers live in matching namespaces under `app/Http/Controllers/{Student,Admin,Mentor,Lecturer,University}`. The `pembimbing.*` route names are aliases served by the Mentor controllers (the old `Pembimbing/` namespace and views were removed). `routes/api.php` only exposes Sanctum login/me/logout.

### Domain model & lifecycle
- `Application` (student's submission to a `Unit`, which belongs to an `AgencyProfile`) → on acceptance gets one `Placement` linking mentor (`mentor`/`pembimbing` relations) and DPL (`academicAdvisor`/`dosen` relations). `Placement` has `logbooks`, `finalreport`, `evaluation`, and certificate fields (`certificate_hash`).
- `Application.status` is cast to `App\Enums\ApplicationStatus`: `pending → verified → accepted → active → completed`, plus `rejected`, `resigned`. The enum is the single source of truth for labels (`label()`), badge colors (`badgeColor()`, `dotColor()`) and permissions (`canLogbook()` = only `ACTIVE`). Logbook/final-report reviews use `App\Enums\ReviewStatus` (`pending/approved/rejected/revision`).
- Status transitions that are automatic:
  - `accepted → active`: `app:sync-internship-status` command, scheduled daily in `routes/console.php`, when the start date arrives.
  - `active → completed`: `Placement::syncCompletionStatus()` once the final report is approved and evaluations are complete.
- Grading: final score = 40% mentor (field) + 60% DPL (academic), stored on `Evaluation`; university-level evaluation policy lives on `universities`.
- Public, unauthenticated verification routes (defined inline in `routes/web.php`): `/verify-letter/{token}` (by `applications.letter_token`) and `/verify-certificate/{token}` (by `placements.certificate_hash`), both with numeric-ID fallback.
- `App\Services\NotificationService` + `SystemNotification`/`AuditLog` models handle in-app notifications and audit trails.
- Chat (`/chat`, `App\Services\Chat\*`): conversation types `direct`, `group` (staff-created; students cannot create), and `placement` (Grup Bimbingan, auto-synced from `placements` by `PlacementChatObserver`; backfill with `php artisan chat:sync-placement-groups`). Messages support replies, delete-for-everyone (tombstone), reports (→ `system_feedbacks` category `laporan_chat` + Super Admin moderation on the ticket page), and up to 5 attachments each (`chat_attachments`, private `local` disk, served only via `chat.attachment`). Who may start a chat/add a member is defined only in `ChatContactDirectory` (relationship-based, symmetric; Super Admin ↔ everyone). Browser uses adaptive polling (`resources/js/chat/*`), no WebSocket. `ChatNotifier` keeps one bell entry (`system_notifications`, category `chat`) per recipient+conversation; muted conversations are skipped. Write endpoints are blocked during "Login As" (`EnsureNotImpersonating`). Info Kontak shows email/phone/NIM only when `ChatContactDirectory::personalDetailsVisibleTo()` allows (stricter than chat access: a lecturer sees a student's data only as their DPL); staff phone lives in `users.phone` (set via `profile.phone.update`), student phone in `student_profiles.phone`. Use object-form `:style` in Alpine when an element also has `x-show` (LRN-040).

### Pengaturan Sistem (Super Admin, `/admin/pengaturan-sistem`)
- Butir pengaturan didefinisikan di `App\Settings\SettingRegistry` (kunci, label, aturan validasi, bawaan = perilaku lama). Nilai yang diubah disimpan di `system_settings`, riwayat dan jadwal di `system_setting_revisions` (berlaku sekarang atau mulai tanggal tertentu, bisa dibatalkan/dikembalikan). Baca selalu lewat `App\Support\Setting::get()` (aman bila tabel belum ada; layanan `SystemSettings` scoped, isi cache disalin per permintaan). Ekspor/impor JSON lewat `SettingsTransfer` (tanpa jalur gambar).
- Dokumen resmi: pejabat (`signatories`), logo (`document_logos`), mode pengesahan (TTE/basah/gabungan), redaksi, kertas, dan nomor surat otomatis (`document_counters`) dibaca lewat `DocumentSettingsResolver`. Saat surat/sertifikat terbit, isinya dibekukan di `document_snapshots`; dokumen lama memakai salinan `legacy`. Jangan merekam ulang `tests/Fixtures/golden` (LRN-169).
- Kebijakan nilai hanya dibaca lewat `App\Support\EvaluationPolicy::for($university, $placement)`: menggabungkan kebijakan kampus, sakelar global `alur.dpl_menilai`, dan penempatan tanpa DPL (`placements.advisor_waived_at`, lewat `AdvisorWaiver`). `Application::actionPrioritySql()` adalah padanan SQL-nya (LRN-170).

### Gotchas
- Because status may arrive as an enum or a raw string (legacy code, raw queries), compare via `$status instanceof \BackedEnum ? $status->value : $status`. Never call `strtolower()`/string functions directly on an enum in Blade or services (LRN-022).
- Migrations must run on both PostgreSQL and SQLite (tests). Postgres-only DDL (e.g. dropping `applications_status_check`) is wrapped in try/catch or a driver check — follow that pattern.
- Avoid passing full Eloquent models into `@json`/`json_encode` in Blade — caused memory exhaustion (LRN-020); map to arrays first.
- `scripts/*.php` are ad-hoc maintenance/debug scripts, not part of the app.
- Timezone defaults to `Asia/Jakarta` and locale to `id` (`lang/id/*`); set `APP_TIMEZONE`/`APP_LOCALE` in `.env` accordingly.
- Personal files (application documents, logbook attachments, student photos, feedback attachments) live on the private `local` disk and are served only via authorized routes (`documents.application*`, `logbooks.attachment`, `student.photo`, `feedbacks.attachment`). Never link them with `asset('storage/...')`. Legacy public files: `php artisan app:move-private-files`.
- Resolve a user's university with `App\Services\UniversityResolver` (`university_id` → exact name/acronym/code), never `LIKE '%name%'`.
- Production needs a cron for `php artisan schedule:run` (every minute) and a permanent `php artisan queue:work`; heartbeats are shown on the Super Admin dashboard (`App\Services\SystemHealth`). Never use external QR services — QR codes are generated locally (simple-qrcode).
- Large Blade pages are split into `@include` partials (`student/dashboard/*`, `admin/universities/partials/*`); partials share the parent's variables, so a variable defined inside one partial is NOT visible to the next.
- `users.must_change_password` is maintained automatically by `User::booted()` whenever the password changes (true when it equals `User::DEFAULT_PASSWORD`); the layout shows a persistent warning. When `config('auth.force_password_change')` is on (default only in production, env `AUTH_FORCE_PASSWORD_CHANGE`), `EnsurePasswordChanged` redirects flagged users to `profile.edit` and the API login refuses a token.
- Accounts created/reset by staff get a random temporary password via `$this->issueTemporaryPasswordFor($user)` (base `Controller`) — shown once through the `temporary_credentials` flash (`layouts/partials/temporary-credentials`). Never hash the literal `'password'` in app code; student-created DPL accounts are created inactive with an undisclosed password.
- Derive stored upload extensions from content with `App\Support\SafeUpload::extension()`, never `getClientOriginalExtension()` (files under `public/` are served by extension).
- `DatabaseSeeder` only runs in `local`/`testing`/`development`; production bootstraps the first Super Admin with `php artisan app:create-super-admin {email}`. There is no hardcoded login fallback — authentication is `Auth::attempt` only.
- Tenant checks: university membership only via `UniversityResolver::belongsTo()` (never `str_contains`/`LIKE` on names); agency staff actions must compare `application.unit.agency_profile_id` with the user's `agency_profile_id` (supervisors via `ensureSupervisorAgencyScope()`); private projects via `InternshipProject::isModeratableBy()/isViewableBy()/scopeVisibleTo()`. The Double ACC rule (non-supervisor admin → `waiting_approval`) covers both `accepted` and `active` targets. Certificate themes are global: only Super Admin or the Dispusip main admin may change them.
- User-supplied redirects go through `Controller::safeReturnTo()`; user-supplied CSV cells through `App\Support\CsvSafe::row()`. A password change revokes Sanctum tokens, other DB sessions and `remember_token` (`User::booted()`); Sanctum tokens expire after `SANCTUM_EXPIRATION` minutes (default 30 days).

## Project conventions (from AGENTS.md / .antigravity/)

- Multi-agent setup: Antigravity (Gemini) is architect/QA, Claude Code is the multi-file implementer, Aider does small diffs. Antigravity may be editing the same working tree at the same time — check recent mtimes / `git status` before touching files you did not change, and don't overwrite its in-progress work. See `AGENTS.md`, `AGENTS_WORKFLOW.md`, `.antigravity/agent_rules.md`, and modular rules in `.antigravity/rules/{architecture,database,media,quality}.md`.
- **Read `.antigravity/memory/learnings.md` before non-trivial changes** — it records past bugs with root causes and prevention rules. After fixing a notable bug, append an entry using its `[LRN-XXX]` template (Problem, Root Cause, Fix Applied, Prevention Rule).
- Verify real column names against `database/migrations/` before writing queries or model changes; no raw SQL without parameter binding; use `DB::transaction` for multi-table writes.
- Thin controllers: when a method exceeds ~15 lines or a controller ~100 lines, move logic into `app/Services/`.
- **Tanpa atribusi Claude di GitHub.** Jangan menulis `Co-Authored-By: Claude ...` di pesan commit, dan jangan menulis "Generated with Claude Code" (atau teks/ikon Claude lain) di deskripsi PR, komentar PR/issue, maupun commit. Commit dan PR harus tampil murni atas nama pemilik repo, supaya tidak muncul avatar/ikon Claude sebagai kontributor. Aturan ini menggantikan atribusi bawaan alat.
- Pesan commit multi-baris: tulis ke file sementara lalu `git commit -F <file>` (tanda kutip ganda di here-string PowerShell memecah argumen). Untuk PR/komentar gunakan `--body-file`.
- Make surgical, backward-compatible edits (keep accessors/aliases that older views rely on, e.g. `lifecycle_status`, `rejection_reason`/`rejection_note`).
- Done means `php -l` on changed files and `php artisan test` both exit 0; fix failures before reporting completion.
- Logos/media: reference via `asset('storage/logos/...')` with `object-contain` to avoid distortion (see `.antigravity/rules/media.md`).
