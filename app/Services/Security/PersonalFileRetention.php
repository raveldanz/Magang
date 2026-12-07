<?php

namespace App\Services\Security;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\InternshipGroup;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\PrivateDocumentStorage;
use App\Support\Setting;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Masa simpan data pribadi (Keamanan I8): berkas KTP, CV, transkrip, dan surat pengantar peserta
 * yang magangnya sudah selesai lebih dari N tahun. Tidak pernah berjalan otomatis: Super Admin
 * melihat daftarnya dulu lalu mengonfirmasi. Foto, laporan akhir, dan sertifikat tidak disentuh.
 */
class PersonalFileRetention
{
    public const FINISHED = ['completed', 'rejected', 'resigned'];

    public const APPLICATION_FILES = ['proposal_letter_path', 'cv_path', 'transcript_path', 'id_card_path'];

    public const PROFILE_FILES = ['cv_path', 'transcript_path', 'id_card_path'];

    public const FILE_LABELS = [
        'proposal_letter_path' => 'Surat pengantar',
        'cv_path' => 'CV',
        'transcript_path' => 'Transkrip/Rapor',
        'id_card_path' => 'KTP/Kartu pelajar',
    ];

    public function __construct(private readonly PrivateDocumentStorage $storage) {}

    public function enabled(): bool
    {
        return (bool) Setting::get('keamanan.data_pribadi.aktif');
    }

    public function years(): int
    {
        return max(1, (int) Setting::get('keamanan.data_pribadi.tahun'));
    }

    public function cutoff(?CarbonInterface $now = null): Carbon
    {
        return Carbon::instance($now ?? now())->subYears($this->years())->startOfDay();
    }

    /** @return Builder<Application> */
    public function applications(Carbon $cutoff): Builder
    {
        return Application::query()
            ->whereIn('status', self::FINISHED)
            ->where(fn (Builder $q) => $this->whereExpired($q, $cutoff))
            ->where(fn (Builder $q) => $this->whereAnyFile($q, self::APPLICATION_FILES));
    }

    /** @return Builder<StudentProfile> */
    public function profiles(Carbon $cutoff): Builder
    {
        return StudentProfile::query()
            ->where(fn (Builder $q) => $this->whereAnyFile($q, self::PROFILE_FILES))
            ->whereHas('user.applications')
            ->whereDoesntHave('user.applications', fn (Builder $q) => $q->where(fn (Builder $w) => $this->whereStillKept($w, $cutoff)));
    }

    /** @return Builder<InternshipGroup> */
    public function groups(Carbon $cutoff): Builder
    {
        return InternshipGroup::query()
            ->whereNotNull('proposal_letter_path')
            ->whereHas('applications')
            ->whereDoesntHave('applications', fn (Builder $q) => $q->where(fn (Builder $w) => $this->whereStillKept($w, $cutoff)));
    }

    /**
     * @return array{applications: int, profiles: int, groups: int, total: int}
     */
    public function summary(Carbon $cutoff): array
    {
        $counts = [
            'applications' => $this->applications($cutoff)->count(),
            'profiles' => $this->profiles($cutoff)->count(),
            'groups' => $this->groups($cutoff)->count(),
        ];

        return $counts + ['total' => array_sum($counts)];
    }

    /**
     * Contoh pengajuan yang berkasnya akan dihapus, untuk ditinjau sebelum konfirmasi.
     *
     * @return list<array{name: string, institution: string, end_date: ?string, status: string, files: list<string>}>
     */
    public function preview(Carbon $cutoff, int $limit = 20): array
    {
        return $this->applications($cutoff)
            ->with(['user:id,name', 'user.studentProfile:id,user_id,universitas'])
            ->orderBy('end_date')
            ->limit($limit)
            ->get()
            ->map(fn (Application $application): array => [
                'name' => (string) ($application->user?->name ?? '-'),
                'institution' => (string) ($application->user?->studentProfile?->universitas ?? '-'),
                'end_date' => $application->end_date ? Carbon::parse($application->end_date)->translatedFormat('d M Y') : null,
                'status' => $application->status instanceof \BackedEnum ? $application->status->value : (string) $application->status,
                'files' => array_values(array_map(
                    fn (string $column): string => self::FILE_LABELS[$column],
                    array_filter(self::APPLICATION_FILES, fn (string $column): bool => filled($application->getAttribute($column))),
                )),
            ])
            ->all();
    }

    /**
     * Hapus berkas lalu kosongkan kolomnya. Dicatat di log audit.
     *
     * @return array{applications: int, profiles: int, groups: int, files: int}
     */
    public function purge(User $by, ?CarbonInterface $now = null): array
    {
        $cutoff = $this->cutoff($now);
        $result = ['applications' => 0, 'profiles' => 0, 'groups' => 0, 'files' => 0];
        $paths = [];

        DB::transaction(function () use ($cutoff, &$result, &$paths): void {
            $this->applications($cutoff)->lockForUpdate()->eachById(function (Application $application) use (&$result, &$paths): void {
                $paths = array_merge($paths, $this->clear($application, self::APPLICATION_FILES));
                $result['applications']++;
            });
            $this->profiles($cutoff)->lockForUpdate()->eachById(function (StudentProfile $profile) use (&$result, &$paths): void {
                $paths = array_merge($paths, $this->clear($profile, self::PROFILE_FILES));
                $result['profiles']++;
            });
            $this->groups($cutoff)->lockForUpdate()->eachById(function (InternshipGroup $group) use (&$result, &$paths): void {
                $paths = array_merge($paths, $this->clear($group, ['proposal_letter_path']));
                $result['groups']++;
            });

            // Satu berkas bisa dipakai bersama (mis. CV profil disalin ke pengajuan lama dan
            // pengajuan baru). Berkas yang masih dirujuk baris lain tidak boleh ikut terhapus.
            $paths = array_values(array_diff(array_unique($paths), $this->stillReferenced(array_unique($paths))));
        });

        // Berkas dihapus setelah transaksi berhasil, agar kegagalan basis data tidak menyisakan
        // kolom yang menunjuk ke berkas yang sudah hilang.
        foreach ($paths as $path) {
            $this->storage->delete($path);
        }
        $result['files'] = count($paths);

        AuditLog::record('PERSONAL_FILES_PURGE', 'Keamanan', null, $result + [
            'tahun' => $this->years(),
            'batas_tanggal' => $cutoff->toDateString(),
            'oleh' => $by->id,
        ]);

        return $result;
    }

    /**
     * Jalur berkas yang masih dirujuk pengajuan, profil, atau kelompok setelah kolomnya dikosongkan.
     *
     * @param  list<string>  $paths
     * @return list<string>
     */
    private function stillReferenced(array $paths): array
    {
        if ($paths === []) {
            return [];
        }

        $sources = [
            [Application::query(), self::APPLICATION_FILES],
            [StudentProfile::query(), self::PROFILE_FILES],
            [InternshipGroup::query(), ['proposal_letter_path']],
        ];

        $referenced = [];
        foreach (array_chunk($paths, 500) as $chunk) {
            foreach ($sources as [$query, $columns]) {
                foreach ($columns as $column) {
                    $referenced = array_merge($referenced, (clone $query)->whereIn($column, $chunk)->pluck($column)->all());
                }
            }
        }

        return array_values(array_unique(array_map('strval', $referenced)));
    }

    /**
     * @param  list<string>  $columns
     * @return list<string>
     */
    private function clear(Application|StudentProfile|InternshipGroup $model, array $columns): array
    {
        $paths = [];
        foreach ($columns as $column) {
            if (filled($model->getAttribute($column))) {
                $paths[] = (string) $model->getAttribute($column);
                $model->setAttribute($column, null);
            }
        }
        $model->saveQuietly();

        return $paths;
    }

    private function whereExpired(Builder $query, Carbon $cutoff): void
    {
        $query->where(fn (Builder $q) => $q->whereNotNull('end_date')->whereDate('end_date', '<', $cutoff))
            ->orWhere(fn (Builder $q) => $q->whereNull('end_date')->where('created_at', '<', $cutoff));
    }

    /** Pengajuan yang membuat berkas profil atau kelompok masih harus disimpan. */
    private function whereStillKept(Builder $query, Carbon $cutoff): void
    {
        $query->whereNotIn('status', self::FINISHED)
            ->orWhere(fn (Builder $q) => $q->whereNotNull('end_date')->whereDate('end_date', '>=', $cutoff))
            ->orWhere(fn (Builder $q) => $q->whereNull('end_date')->where('created_at', '>=', $cutoff));
    }

    /** @param list<string> $columns */
    private function whereAnyFile(Builder $query, array $columns): void
    {
        foreach ($columns as $column) {
            $query->orWhere(fn (Builder $q) => $q->whereNotNull($column)->where($column, '!=', ''));
        }
    }
}
