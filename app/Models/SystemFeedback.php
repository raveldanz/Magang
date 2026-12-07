<?php

namespace App\Models;

use App\Support\Setting;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemFeedback extends Model
{
    use HasFactory;

    protected $table = 'system_feedbacks';

    protected $fillable = [
        'user_id',
        'sender_name',
        'sender_email',
        'sender_role',
        'target_role',
        'target_agency_id',
        'target_university_id',
        'category',
        'subject',
        'message',
        'attachment',
        'priority',
        'status',
        'admin_response',
        'responded_by',
        'responded_at',
        // Tiket kategori 'laporan_chat': pesan chat yang dilaporkan pengguna
        'chat_message_id',
    ];

    public const DEFAULT_CATEGORIES = [
        'error_bug' => 'Kendala / Error / Bug Sistem',
        'saran_fitur' => 'Usulan / Saran Perbaikan Fitur',
        'pertanyaan' => 'Pertanyaan Seputar Alur Magang',
        'koordinasi' => 'Koordinasi Kampus / Instansi',
        'lainnya' => 'Lain-lain',
    ];

    public static function categories(): array
    {
        $categories = [];
        foreach (explode("\n", (string) Setting::get('komunikasi.tiket.kategori')) as $line) {
            [$key, $label] = array_pad(explode('|', $line, 2), 2, '');
            $categories[trim($key)] = trim($label);
        }

        return $categories;
    }

    public const CATEGORY_CHAT_REPORT = 'laporan_chat';

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    /**
     * Nama peran pengirim yang dibaca manusia (kolom sender_role menyimpan kode peran mentah).
     * Sama dengan User::roleLabel() tanpa perlu memuat relasi pengguna.
     */
    public function senderRoleLabel(): string
    {
        return match ((string) $this->sender_role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin Dinas',
            'supervisor' => 'Supervisor',
            'mentor', 'pembimbing' => 'Mentor Lapangan',
            'dosen', 'academic_advisor', 'lecturer' => 'Pembimbing',
            'universitas', 'university' => 'Admin Kampus/Sekolah',
            'mahasiswa', 'student' => 'Peserta Magang',
            '' => '-',
            default => ucwords(str_replace('_', ' ', (string) $this->sender_role)),
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function targetAgency()
    {
        return $this->belongsTo(AgencyProfile::class, 'target_agency_id');
    }

    public function targetUniversity()
    {
        return $this->belongsTo(University::class, 'target_university_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForSuperAdmin($query)
    {
        return $query->where(function ($q) {
            $q->where('target_role', 'super_admin')
                ->orWhereNull('target_role');
        });
    }

    public function scopeForAgency($query, $agencyId)
    {
        return $query->where(function ($q) use ($agencyId) {
            $q->where('target_role', 'admin_dinas')
                ->where('target_agency_id', $agencyId);
        });
    }

    public function scopeForUniversity($query, $universityId)
    {
        return $query->where(function ($q) use ($universityId) {
            $q->where('target_role', 'universitas')
                ->where('target_university_id', $universityId);
        });
    }
}
