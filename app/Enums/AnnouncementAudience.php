<?php

namespace App\Enums;

use App\Models\User;

enum AnnouncementAudience: string
{
    case EVERYONE = 'semua';
    case STUDENT = 'mahasiswa';
    case FIELD_MENTOR = 'mentor';
    case ADVISOR = 'dosen';
    case INSTITUTION_ADMIN = 'universitas';
    case AGENCY_ADMIN = 'admin';
    case SUPERVISOR = 'supervisor';
    case SUPER_ADMIN = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::EVERYONE => 'Semua pengunjung dan pengguna',
            self::STUDENT => 'Peserta magang',
            self::FIELD_MENTOR => 'Mentor Lapangan',
            self::ADVISOR => 'Pembimbing Kampus/Sekolah',
            self::INSTITUTION_ADMIN => 'Admin Kampus/Sekolah',
            self::AGENCY_ADMIN => 'Admin Dinas/Bidang',
            self::SUPERVISOR => 'Atasan',
            self::SUPER_ADMIN => 'Super Admin',
        };
    }

    public static function fromViewer(?User $viewer): ?self
    {
        if ($viewer === null) {
            return null;
        }

        if ($viewer->isSuperAdmin()) {
            return self::SUPER_ADMIN;
        }

        return match ($viewer->role) {
            'student', 'mahasiswa' => self::STUDENT,
            'mentor', 'pembimbing' => self::FIELD_MENTOR,
            'lecturer', 'dosen', 'academic_advisor' => self::ADVISOR,
            'university', 'universitas' => self::INSTITUTION_ADMIN,
            'admin' => self::AGENCY_ADMIN,
            'supervisor' => self::SUPERVISOR,
            default => null,
        };
    }
}
