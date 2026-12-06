<?php

namespace App\Models;

use App\Services\UniversityResolver;
use App\Support\RoleWorkflow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'acronym',
        'code',
        'is_verified',
        'status',
        'address',
        'phone',
        'email',
        'pic_name',
        'pic_nip',
        'pic_position',
        'logo',
        'evaluation_scheme',
        'weight_mentor',
        'weight_lecturer',
        'require_dpl',
        'dinas_components',
        'dpl_components',
        'institution_type',
        'directory_synced_at',
    ];

    /** Jenis institusi asal peserta magang (kolom institution_type). */
    public const TYPE_COLLEGE = 'perguruan_tinggi';

    public const TYPE_SCHOOL = 'sekolah';

    protected $attributes = [
        'evaluation_scheme' => 'mentor_only',
        'weight_mentor' => 100,
        'weight_lecturer' => 0,
        'require_dpl' => false,
    ];

    protected $casts = [
        'weight_mentor' => 'integer',
        'weight_lecturer' => 'integer',
        'require_dpl' => 'boolean',
        'directory_synced_at' => 'datetime',
        'is_verified' => 'boolean',
        'dinas_components' => 'array',
        'dpl_components' => 'array',
    ];

    /** Default komponen penilaian dinas (1-3) */
    public const DEFAULT_DINAS_COMPONENTS = [
        1 => 'Disiplin, Kehadiran, & Ketaatan Tata Tertib Kedinasan',
        2 => 'Kinerja Teknis, Kualitas Output Proyek, & Tanggung Jawab Kerja',
        3 => 'Inisiatif, Komunikasi Lapangan, & Penyusunan Laporan Dinas',
    ];

    /** Default komponen penilaian DPL kampus (1-3) */
    public const DEFAULT_DPL_COMPONENTS = [
        1 => 'Penguasaan Materi, Teori Ilmiah, & Solusi Teknis Magang',
        2 => 'Kualitas, Sistematika Penulisan, & Ketajaman Analisis Laporan Akhir',
        3 => 'Sikap, Komunikasi, & Keaktifan Konsultasi Bimbingan',
    ];

    /**
     * Mengambil array komponen penilaian dinas dengan fallback ke default.
     * Mendukung jumlah komponen dinamis (bisa diedit, ditambah, atau dihapus).
     *
     * @return array<int, string>
     */
    public function getDinasComponents(?array $defaults = null): array
    {
        return $this->evaluationComponentNames($this->dinas_components, $defaults ?? self::DEFAULT_DINAS_COMPONENTS);
    }

    /**
     * Mengambil array komponen penilaian DPL dengan fallback ke default.
     * Mendukung jumlah komponen dinamis (bisa diedit, ditambah, atau dihapus).
     *
     * @return array<int, string>
     */
    public function getDplComponents(?array $defaults = null): array
    {
        return $this->evaluationComponentNames($this->dpl_components, $defaults ?? self::DEFAULT_DPL_COMPONENTS);
    }

    /**
     * @param  array<int, string>  $defaults
     * @return array<int, string>
     */
    private function evaluationComponentNames(mixed $saved, array $defaults): array
    {
        if (! is_array($saved) || empty($saved)) {
            return $defaults;
        }

        $clean = [];
        $i = 1;
        foreach ($saved as $v) {
            $name = is_array($v) ? ($v['name'] ?? '') : (string) $v;
            $name = trim($name);
            if ($name !== '') {
                $clean[$i++] = $name;
            }
        }

        return $clean !== [] ? $clean : $defaults;
    }

    /**
     * Label komponen dinas per indeks (1, 2, atau 3).
     */
    public function getDinasComponent(int $index): string
    {
        return $this->getDinasComponents()[$index] ?? (self::DEFAULT_DINAS_COMPONENTS[$index] ?? '');
    }

    /**
     * Label komponen DPL kampus per indeks (1, 2, atau 3).
     */
    public function getDplComponent(int $index): string
    {
        return $this->getDplComponents()[$index] ?? (self::DEFAULT_DPL_COMPONENTS[$index] ?? '');
    }

    /** Label status verifikasi kampus (satu sumber teks untuk badge & pesan). */
    public const LABEL_VERIFIED = 'Terverifikasi';

    public const LABEL_PENDING_VERIFICATION = 'Menunggu Verifikasi';

    public function getVerificationLabelAttribute(): string
    {
        return ($this->is_verified ?? true) ? self::LABEL_VERIFIED : self::LABEL_PENDING_VERIFICATION;
    }

    /**
     * Menentukan apakah perguruan tinggi mewajibkan penetapan Dosen Pembimbing (DPL).
     * Jika skema evaluasi 'mentor_only' atau bobot DPL 0%, DPL tidak diperlukan.
     */
    public function requiresAdvisor(): bool
    {
        if ($this->evaluation_scheme === 'mentor_only' || (int) ($this->weight_lecturer ?? 0) === 0) {
            return false;
        }

        return (bool) ($this->require_dpl ?? false);
    }

    protected static function booted(): void
    {
        static::deleted(function (University $school) {
            if ($school->isSchool() && preg_match('/^\d{8}$/D', (string) $school->code)) {
                DB::table('excluded_school_codes')->insertOrIgnore(['code' => $school->code, 'name' => mb_substr((string) $school->name, 0, 255), 'created_at' => now()]);
            }
        });

        // Slug otomatis dari nama kampus (dibuat ulang bila nama berubah)
        static::saving(function (University $university) {
            if ($university->isDirty('name') || empty($university->slug)) {
                $university->slug = Str::slug((string) $university->name) ?: null;
            }
        });
    }

    /**
     * Normalisasi nama kampus input bebas: rapikan spasi ganda & spasi tepi.
     */
    public static function normalizeName(?string $name): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', (string) $name));
    }

    /**
     * Cari kampus berdasarkan nama (tidak peka huruf besar/kecil) atau buat entri baru
     * berstatus "Menunggu Verifikasi" (is_verified = false) untuk kampus yang belum terdaftar.
     * Dipakai alur onboarding peserta (opsi "Lainnya") dan daftar akun Pembimbing.
     * Jenis institusi entri baru: $type bila diberikan, selain itu ditebak dari nama (SMK/SMA/MA → sekolah).
     */
    public static function findOrCreateUnverified(string $name, ?string $type = null): self
    {
        $name = static::normalizeName($name);

        // Nama / akronim / kode yang sama persis (abaikan huruf besar-kecil & tanda baca) → pakai kampus yang ada
        $existing = app(UniversityResolver::class)->findExact($name)
            ?? static::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->orderBy('id')->first();
        if ($existing) {
            return $existing;
        }

        $type = in_array($type, [self::TYPE_COLLEGE, self::TYPE_SCHOOL], true) ? $type : static::guessInstitutionType($name);

        return static::firstOrCreate(['name' => $name], ['is_verified' => false, 'status' => 'active', 'institution_type' => $type]);
    }

    /** Tebak jenis institusi dari namanya: SMK/SMA/MA/SLB atau "Sekolah Menengah" → sekolah. */
    public static function guessInstitutionType(string $name): string
    {
        return preg_match('/^\s*(SMKN?|SMAN?|SMKS|SMAS|MAN?|MAS|SLB)\b|sekolah menengah/i', $name) === 1
            ? self::TYPE_SCHOOL
            : self::TYPE_COLLEGE;
    }

    public function isSchool(): bool
    {
        return $this->institution_type === self::TYPE_SCHOOL;
    }

    /** Label jenis institusi untuk tampilan. */
    public function institutionTypeLabel(): string
    {
        return $this->isSchool() ? 'Sekolah' : 'Perguruan Tinggi';
    }

    /** Kota dari alamat berformat "jalan, kota, provinsi"; null bila formatnya tidak demikian. */
    public function cityLabel(): ?string
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', (string) $this->address))));

        return count($parts) >= 3 ? $parts[count($parts) - 2] : null;
    }

    /**
     * Kata kunci pencarian (nama, inti nama tanpa kata generik, akronim, kode, slug) dipisah '|'.
     * Dipakai combobox agar "unair", "airlangga", atau salah ketik ringan tetap menemukan kampus.
     */
    public function getSearchKeywordsAttribute(): string
    {
        return implode('|', UniversityResolver::keywordsFor($this));
    }

    /**
     * Daftar untuk filter/statistik: semua perguruan tinggi, serta sekolah yang benar-benar dipakai
     * (punya pengguna). Sekolah hasil sinkron direktori nasional yang belum terpakai tidak ikut,
     * supaya halaman admin tidak memuat puluhan ribu baris. Pilihan di form memakai pencarian async.
     */
    public function scopeListable(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('institution_type', '!=', self::TYPE_SCHOOL)
                ->orWhereNull('institution_type')
                ->orWhereExists(fn ($sub) => $sub->selectRaw('1')->from('users')->whereColumn('users.university_id', 'universities.id'));
        });
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    public function scopePendingVerification(Builder $query): Builder
    {
        return $query->where('is_verified', false);
    }

    /**
     * Kampus/sekolah yang sudah punya peserta magang tetapi belum punya akun Admin Kampus/Sekolah.
     * Master institusi tanpa peserta (mis. 283 sekolah hasil impor) tidak perlu dibuatkan akun.
     */
    public function scopeNeedingAdminAccount(Builder $query): Builder
    {
        if (! RoleWorkflow::institutionAdminEnabled()) {
            return $query->whereKey([]);
        }

        return $query->whereDoesntHave('users', fn ($q) => $q->where('role', 'universitas'))
            ->whereHas('students');
    }

    /**
     * URL logo universitas yang benar-benar ada dengan fallback default resmi.
     */
    public function getLogoUrlAttribute(): string
    {
        $logo = ltrim((string) ($this->attributes['logo'] ?? ''), '/');

        if ($logo !== '') {
            if (is_file(public_path($logo))) {
                return asset($logo);
            }
            if (is_file(public_path('storage/'.$logo)) || is_file(storage_path('app/public/'.$logo))) {
                return asset('storage/'.$logo);
            }
        }

        return asset('images/default-university.svg');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function dosens()
    {
        return $this->hasMany(User::class)->whereIn('role', ['dosen', 'academic_advisor']);
    }

    public function students()
    {
        return $this->hasMany(User::class)->where('role', 'mahasiswa');
    }

    public function universityAdmin()
    {
        return $this->hasOne(User::class)->where('role', 'universitas');
    }
}
