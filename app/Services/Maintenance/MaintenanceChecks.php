<?php

namespace App\Services\Maintenance;

use App\Models\CertificateTheme;
use App\Models\Placement;
use App\Models\Signatory;
use App\Models\User;
use App\Services\Security\DatabaseBackups;
use App\Support\LogbookCompletionPolicy;
use App\Support\Setting;
use Illuminate\Support\Carbon;

/**
 * Daftar perawatan untuk Super Admin: hal yang lambat laun membuat sistem macet bila dibiarkan
 * (pejabat penandatangan habis masa berlaku, cadangan mati, Super Admin tunggal, disk penuh, dsb.).
 * Ditampilkan di dasbor Super Admin di semua lingkungan, termasuk paket demo (APP_ENV=local).
 */
final class MaintenanceChecks
{
    /** Pemberitahuan pejabat penandatangan dimulai sejak sekian hari sebelum masa berlakunya habis. */
    public const SIGNER_NOTICE_DAYS = 60;

    /** Cadangan terjadwal dianggap terlambat bila yang terbaru lebih tua dari jarak cadangan + toleransi ini (hari). */
    public const BACKUP_GRACE_DAYS = 2;

    public const LOW_DISK_BYTES = 2 * 1024 * 1024 * 1024;

    public const LARGE_LOG_BYTES = 200 * 1024 * 1024;

    public function __construct(private readonly DatabaseBackups $backups) {}

    /**
     * @return list<array{level: 'bahaya'|'perhatian'|'info', title: string, detail: string, url: ?string, action: ?string}>
     */
    public function items(): array
    {
        $items = [];

        foreach ([$this->signerItems(), $this->orphanSupervisionItem(), $this->holidayItem(), $this->superAdminItem(), $this->backupItem(), $this->diskItem(), $this->logItem(), $this->mailItem(), $this->defaultPasswordItem(), $this->themeItem()] as $result) {
            // Pemeriksaan bisa mengembalikan satu butir, daftar butir, atau null.
            $list = is_array($result) && array_key_exists('level', $result) ? [$result] : (array) $result;
            foreach ($list as $item) {
                if ($item !== null) {
                    $items[] = $item;
                }
            }
        }

        $order = ['bahaya' => 0, 'perhatian' => 1, 'info' => 2];
        usort($items, fn (array $a, array $b): int => $order[$a['level']] <=> $order[$b['level']]);

        return $items;
    }

    private function item(string $level, string $title, string $detail, ?string $url = null, ?string $action = null): array
    {
        return compact('level', 'title', 'detail', 'url', 'action');
    }

    /**
     * @return list<?array>
     */
    private function signerItems(): array
    {
        // Satu query untuk semua pejabat; pemilihan mengikuti Signatory::activeFor().
        try {
            $signatories = Signatory::query()->orderByDesc('is_acting')->orderByDesc('starts_on')->get();
        } catch (\Throwable) {
            return [];
        }
        $activeOn = fn (string $document, Carbon $date): ?Signatory => $signatories->first(
            fn (Signatory $s): bool => Carbon::parse($s->starts_on)->startOfDay()->lte($date)
                && ($s->ends_on === null || Carbon::parse($s->ends_on)->startOfDay()->gte($date))
                && in_array($document, $s->documents ?? [], true)
        );

        $url = route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'pejabat']);
        $today = now()->startOfDay();
        $labels = ['sertifikat' => 'sertifikat', 'surat' => 'surat balasan'];
        $missing = [];
        $expiring = [];

        foreach ($labels as $document => $label) {
            $active = $activeOn($document, $today);
            if (! $active) {
                $missing[] = $label;

                continue;
            }
            if ($active->ends_on === null) {
                continue;
            }

            $ends = Carbon::parse($active->ends_on)->startOfDay();
            if ($ends->gt($today->copy()->addDays(self::SIGNER_NOTICE_DAYS))) {
                continue;
            }
            // Sudah ada pejabat pengganti yang mulai menjabat setelah masa berlaku ini habis.
            if ($activeOn($document, $ends->copy()->addDay())) {
                continue;
            }
            $expiring[$label] = $ends;
        }

        $items = [];
        if ($missing !== []) {
            $items[] = $this->item(
                'bahaya',
                'Belum ada pejabat penandatangan yang berlaku untuk '.implode(' dan ', $missing),
                'Dokumen baru memakai penandatangan cadangan dari tema sertifikat. Tambahkan pejabat atau perpanjang masa berlakunya.',
                $url,
                'Atur pejabat',
            );
        }
        foreach ($expiring as $label => $ends) {
            $items[] = $this->item(
                'perhatian',
                "Masa berlaku pejabat penandatangan {$label} berakhir {$ends->translatedFormat('d F Y')}",
                'Setelah tanggal itu dokumen baru kehilangan nama dan tanda tangan pejabat. Perpanjang masa berlaku atau tambahkan pejabat pengganti.',
                $url,
                'Atur pejabat',
            );
        }

        return $items;
    }

    /** @var array{super_admins: int, default_password_staff: int}|null */
    private ?array $accountCounts = null;

    /**
     * Hitungan akun dalam satu query (jumlah query dasbor dijaga oleh Phase4OperationalTest).
     *
     * @return array{super_admins: int, default_password_staff: int}
     */
    private function accountCounts(): array
    {
        if ($this->accountCounts !== null) {
            return $this->accountCounts;
        }

        $row = User::query()
            ->where('status', 'active')
            ->selectRaw(
                "SUM(CASE WHEN role = 'super_admin' OR (role = 'admin' AND agency_profile_id IS NULL) THEN 1 ELSE 0 END) AS super_admins, "
                ."SUM(CASE WHEN role IN ('super_admin', 'admin', 'supervisor', 'mentor', 'pembimbing') AND must_change_password = ? THEN 1 ELSE 0 END) AS default_password_staff",
                [true]
            )
            ->first();

        return $this->accountCounts = [
            'super_admins' => (int) ($row->super_admins ?? 0),
            'default_password_staff' => (int) ($row->default_password_staff ?? 0),
        ];
    }

    /**
     * Peserta yang masih berjalan tetapi mentor atau pembimbing kampusnya sudah nonaktif:
     * logbook dan penilaian mereka tidak bisa diproses sampai pembimbingnya dipindahkan.
     */
    private function orphanSupervisionItem(): ?array
    {
        $inactive = fn ($q) => $q->where('status', 'inactive');
        $count = Placement::query()
            ->whereHas('application', fn ($q) => $q->whereIn('status', ['waiting_approval', 'accepted', 'active']))
            ->where(fn ($q) => $q->whereHas('mentor', $inactive)
                ->orWhereHas('pembimbing', $inactive)
                ->orWhereHas('academicAdvisor', $inactive))
            ->count();

        if ($count === 0) {
            return null;
        }

        return $this->item(
            'bahaya',
            "{$count} peserta berjalan dibimbing akun yang sudah nonaktif",
            'Logbook dan penilaian peserta ini macet. Buka halaman ubah mentor lalu pakai Pindahkan peserta, atau ganti pembimbing kampus/sekolah di halaman pengajuan peserta.',
            route('admin.mentors.index'),
            'Buka Mentor',
        );
    }

    /**
     * Kalender libur dipakai menghitung hari wajib logbook bila syarat kelulusan memakai jumlah hari.
     */
    private function holidayItem(): ?array
    {
        if (Setting::get(LogbookCompletionPolicy::MODE) === 'entry') {
            return null;
        }

        $holidays = array_keys(LogbookCompletionPolicy::parseHolidays((string) Setting::get(LogbookCompletionPolicy::HOLIDAYS)) ?? []);
        $year = (int) now()->year;
        $hasYear = fn (int $y): bool => collect($holidays)->contains(fn (string $date): bool => str_starts_with($date, $y.'-'));
        $url = route('admin.system_settings.show', ['category' => 'laporan', 'section' => 'kalender']);

        if (! $hasYear($year)) {
            return $this->item('perhatian', "Kalender libur tahun {$year} belum diisi", 'Hari libur dihitung sebagai hari wajib logbook. Isi daftar libur nasional dan cuti bersama tahun ini.', $url, 'Isi kalender libur');
        }
        if (now()->month >= 11 && ! $hasYear($year + 1)) {
            return $this->item('info', 'Kalender libur tahun '.($year + 1).' belum diisi', 'Isi sebelum tahun berganti supaya hitungan hari wajib logbook tetap tepat.', $url, 'Isi kalender libur');
        }

        return null;
    }

    private function superAdminItem(): ?array
    {
        if ($this->accountCounts()['super_admins'] >= 2) {
            return null;
        }

        return $this->item(
            'perhatian',
            'Hanya ada satu Super Admin aktif',
            'Bila pemegang akun ini lupa password atau pindah tugas, tidak ada yang bisa mengelola sistem dari menu. Buat satu Super Admin cadangan.',
            route('admin.users.create', ['role' => 'super_admin']),
            'Buat Super Admin',
        );
    }

    private function backupItem(): ?array
    {
        $url = route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'cadangan']);

        if (! $this->backups->enabled()) {
            return $this->item(
                'perhatian',
                'Cadangan database otomatis belum aktif',
                'Tanpa cadangan, data yang terhapus atau rusak tidak bisa dipulihkan. Aktifkan cadangan terjadwal.',
                $url,
                'Atur cadangan',
            );
        }

        $latest = collect($this->backups->all())->firstWhere('automatic', true);
        $interval = max(1, (int) Setting::get('keamanan.cadangan.jarak_hari'));
        if ($latest && $latest['created_at']->gte(now()->subDays($interval + self::BACKUP_GRACE_DAYS))) {
            return null;
        }

        return $this->item(
            'perhatian',
            $latest ? 'Cadangan otomatis terakhir dibuat '.$latest['created_at']->diffForHumans() : 'Cadangan otomatis aktif tetapi belum pernah dibuat',
            'Pastikan penjadwal (schedule:run atau start_demo.bat) berjalan. Untuk sementara buat cadangan manual dari halaman cadangan.',
            $url,
            'Buka cadangan',
        );
    }

    private function diskItem(): ?array
    {
        $free = @disk_free_space(storage_path());
        if ($free === false || $free >= self::LOW_DISK_BYTES) {
            return null;
        }

        return $this->item(
            'bahaya',
            'Ruang penyimpanan server tinggal '.number_format($free / 1024 / 1024 / 1024, 1, ',', '.').' GB',
            'Unggahan, cadangan, dan log butuh ruang. Hapus cadangan lama, bersihkan berkas pribadi yang sudah lewat masa simpan, atau tambah kapasitas disk.',
            route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'cadangan']),
            'Buka cadangan',
        );
    }

    private function logItem(): ?array
    {
        $path = storage_path('logs/laravel.log');
        if (! is_file($path) || filesize($path) < self::LARGE_LOG_BYTES) {
            return null;
        }

        return $this->item(
            'perhatian',
            'Berkas log server sudah '.number_format(filesize($path) / 1024 / 1024, 0, ',', '.').' MB',
            'Berkas storage/logs/laravel.log terus membesar. Minta tim IT memakai LOG_STACK=daily di .env (log harian, otomatis dibuang setelah 14 hari) lalu menghapus berkas lama.',
        );
    }

    private function mailItem(): ?array
    {
        if (config('mail.default') !== 'log') {
            return null;
        }

        return $this->item(
            'info',
            'Pengiriman email belum diaktifkan',
            'Fitur Lupa Password lewat email tidak berjalan. Pengguna yang lupa password diatur ulang lewat tombol Reset di menu Pengguna. Untuk mengaktifkan email, tim IT mengisi pengaturan MAIL_* di .env.',
        );
    }

    private function defaultPasswordItem(): ?array
    {
        $count = $this->accountCounts()['default_password_staff'];
        if ($count === 0) {
            return null;
        }

        return $this->item(
            'info',
            "{$count} akun dinas masih memakai password bawaan",
            'Password bawaan diketahui banyak orang. Minta pemilik akun mengganti password, atau hapus akun yang tidak dipakai.',
            route('admin.users.index'),
            'Buka Pengguna',
        );
    }

    private function themeItem(): ?array
    {
        $year = (int) now()->year;
        try {
            if (CertificateTheme::where('year', $year)->exists()) {
                return null;
            }
        } catch (\Throwable) {
            return null;
        }

        return $this->item(
            'info',
            "Tema sertifikat tahun {$year} belum dibuat",
            'Sertifikat tetap terbit memakai tema aktif terakhir. Buat tema tahun ini bila desainnya perlu diganti.',
            route('admin.certificates.index'),
            'Buka Sertifikat',
        );
    }
}
