<?php

namespace App\Services\Accounts;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\DocumentSnapshot;
use App\Models\InternshipGroup;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\User;
use App\Services\Security\DatabaseBackups;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Pembersihan data contoh (akun peserta, pembimbing kampus/sekolah, dan admin kampus buatan demo).
 *
 * Pengaman:
 * - Hanya peran di ROLES. Akun dinas (Super Admin, Admin Dinas, Atasan, Mentor) tidak pernah ikut.
 * - Akun bertanda Dilindungi dan akun yang sedang memakai halaman ini selalu dikecualikan.
 * - Cadangan database dibuat lebih dulu; bila gagal, tidak ada yang dihapus.
 *
 * Menghapus akun peserta ikut menghapus pengajuan, penempatan, logbook, nilai, laporan, dan
 * sertifikatnya (ON DELETE CASCADE). Menghapus akun pembimbing hanya mengosongkan nama pembimbing
 * pada penempatan peserta lain (ON DELETE SET NULL).
 */
class SampleDataCleaner
{
    public const CONFIRM_PHRASE = 'HAPUS DATA CONTOH';

    /** @var array<string, list<string>> */
    public const ROLE_GROUPS = [
        'mahasiswa' => ['mahasiswa'],
        'dosen' => ['dosen', 'academic_advisor'],
        'universitas' => ['universitas'],
    ];

    public const ROLE_LABELS = [
        'mahasiswa' => 'Peserta magang',
        'dosen' => 'Pembimbing kampus/sekolah',
        'universitas' => 'Admin kampus/sekolah',
    ];

    public function __construct(private readonly DatabaseBackups $backups) {}

    /** @return list<string> */
    public static function roles(): array
    {
        return array_merge(...array_values(self::ROLE_GROUPS));
    }

    /**
     * Akun yang boleh dibersihkan, dengan saringan opsional.
     *
     * @param  array{peran?: ?string, kampus?: mixed, cari?: ?string}  $filters
     */
    public function candidates(User $actor, array $filters = []): Builder
    {
        $roles = self::ROLE_GROUPS[$filters['peran'] ?? ''] ?? self::roles();

        return User::query()
            ->whereIn('role', $roles)
            ->where(fn ($q) => $q->whereNull('is_protected')->orWhere('is_protected', false))
            ->whereKeyNot($actor->id)
            ->when(! empty($filters['kampus']), fn ($q) => $q->where('university_id', (int) $filters['kampus']))
            ->when(filled($filters['cari'] ?? null), function ($q) use ($filters) {
                $term = '%'.mb_strtolower(trim((string) $filters['cari'])).'%';
                $q->where(fn ($sq) => $sq->whereRaw('LOWER(name) LIKE ?', [$term])->orWhereRaw('LOWER(email) LIKE ?', [$term]));
            });
    }

    /**
     * Saring ulang daftar id lewat candidates(), supaya id kiriman formulir tidak bisa
     * menyelipkan akun dinas atau akun Dilindungi.
     *
     * @param  array<int, mixed>  $ids
     * @return Collection<int, User>
     */
    public function eligible(User $actor, array $ids): Collection
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if ($ids === []) {
            return collect();
        }

        return $this->candidates($actor)->whereIn('id', $ids)->orderBy('name')->get();
    }

    /**
     * Ringkasan dampak sebelum menghapus.
     *
     * @param  Collection<int, User>  $users
     * @return array<string, int|array<string, int>>
     */
    public function impact(Collection $users): array
    {
        $ids = $users->pluck('id')->all();
        $applicationIds = Application::whereIn('user_id', $ids)->pluck('id')->all();
        $placementIds = Placement::whereIn('application_id', $applicationIds)->pluck('id')->all();

        $byRole = [];
        foreach (self::ROLE_GROUPS as $group => $roles) {
            $byRole[$group] = $users->whereIn('role', $roles)->count();
        }

        return [
            'accounts' => count($ids),
            'by_role' => $byRole,
            'applications' => count($applicationIds),
            'placements' => count($placementIds),
            'logbooks' => $placementIds === [] ? 0 : Logbook::whereIn('placement_id', $placementIds)->count(),
            'certificates' => $placementIds === [] ? 0 : Certificate::whereIn('placement_id', $placementIds)->count(),
            // Peserta lain (tidak ikut dihapus) yang akan kehilangan nama pembimbing kampusnya.
            'other_placements_losing_advisor' => Placement::whereIn('academic_advisor_id', $ids)
                ->whereNotIn('application_id', $applicationIds ?: [0])
                ->count(),
            // Kelompok yang diketuai akun contoh tetapi beranggotakan peserta lain: kelompoknya hilang,
            // pengajuan anggota lain tetap ada tanpa kelompok.
            'groups_with_other_members' => InternshipGroup::whereIn('leader_user_id', $ids)
                ->whereHas('applications', fn ($q) => $q->whereNotIn('user_id', $ids))
                ->count(),
        ];
    }

    /**
     * Buat cadangan lalu hapus akun beserta data turunannya.
     *
     * @param  Collection<int, User>  $users
     * @return array{deleted: int, backup: string}
     */
    public function purge(Collection $users, User $actor): array
    {
        if ($users->isEmpty()) {
            return ['deleted' => 0, 'backup' => ''];
        }

        // Cadangan dulu. Bila gagal, lempar galat sehingga tidak ada yang terhapus.
        try {
            $backup = $this->backups->create(automatic: false);
        } catch (\Throwable $e) {
            report($e);

            throw new RuntimeException('Cadangan database gagal dibuat, jadi tidak ada data yang dihapus. Periksa log aplikasi, lalu coba lagi.', 0, $e);
        }

        $ids = $users->pluck('id')->all();
        $summary = $this->impact($users);

        DB::transaction(function () use ($ids): void {
            $applicationIds = Application::whereIn('user_id', $ids)->pluck('id')->all();
            $placementIds = Placement::whereIn('application_id', $applicationIds)->pluck('id')->all();

            // Salinan beku surat/sertifikat bersifat polimorfik (tanpa foreign key): hapus manual.
            if ($applicationIds !== []) {
                DocumentSnapshot::where('documentable_type', Application::class)->whereIn('documentable_id', $applicationIds)->delete();
            }
            if ($placementIds !== []) {
                DocumentSnapshot::where('documentable_type', Placement::class)->whereIn('documentable_id', $placementIds)->delete();
            }

            foreach (array_chunk($ids, 200) as $chunk) {
                User::whereIn('id', $chunk)->get()->each(fn (User $user) => $user->delete());
            }
        });

        AuditLog::record('SAMPLE_DATA_PURGE', 'Keamanan', null, [
            'akun' => $summary['accounts'],
            'per_peran' => $summary['by_role'],
            'pengajuan' => $summary['applications'],
            'sertifikat' => $summary['certificates'],
            'cadangan' => $backup,
            'oleh' => $actor->id,
            'contoh_akun' => $users->take(50)->map(fn (User $u) => "{$u->name} ({$u->email})")->values()->all(),
        ]);

        return ['deleted' => count($ids), 'backup' => $backup];
    }
}
