<?php

namespace App\Support;

final class RoleWorkflow
{
    public const INSTITUTION_ADMIN = 'alur.admin_institusi.aktif';

    public const ADVISOR_APPROVAL = 'alur.akun_pembimbing.perlu_persetujuan';

    public const LOGBOOK_AUTO_APPROVE = 'alur.logbook_otomatis.aktif';

    public const LOGBOOK_REVIEW_DAYS = 'alur.logbook_otomatis.tenggat_hari';

    public const CERTIFICATE_AUTO_ISSUE = 'alur.sertifikat.otomatis';

    public const CERTIFICATE_APPROVAL = 'alur.sertifikat.persetujuan_supervisor';

    public static function institutionAdminEnabled(): bool
    {
        return Setting::get(self::INSTITUTION_ADMIN) !== false;
    }

    public static function advisorApprovalRequired(): bool
    {
        return Setting::get(self::ADVISOR_APPROVAL) !== false;
    }

    public static function certificateApprovalRequired(): bool
    {
        return Setting::get(self::CERTIFICATE_APPROVAL) !== false;
    }
}
