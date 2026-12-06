<?php

namespace App\Support;

use App\Enums\AccountStatus;
use App\Models\Application;
use App\Models\User;

final class ApplicationApprovalPolicy
{
    public const MODE = 'alur.persetujuan_pengajuan.mode';

    public const DELEGATE = 'alur.persetujuan_pengajuan.delegasi_user_id';

    public static function canApprove(User $actor, Application $application): bool
    {
        if ($actor->isSuperAdmin() || $actor->role === 'supervisor') {
            return true;
        }

        if (! self::isEligibleDelegate($actor)) {
            return false;
        }

        $status = $application->statusValue();

        $allowed = match (Setting::get(self::MODE)) {
            'tunggal' => $status === 'pending',
            'delegasi' => $status === 'waiting_approval' && $actor->id === (int) Setting::get(self::DELEGATE)
                && $application->approval_referred_by !== null && (int) $application->approval_referred_by !== $actor->id,
            default => false,
        };

        return $allowed && $actor->agency_profile_id === $application->unit?->agency_profile_id
            && ($actor->unit_id === null || $actor->unit_id === $application->unit_id);
    }

    public static function isEligibleDelegate(User $actor): bool
    {
        return $actor->role === 'admin' && $actor->agency_profile_id !== null
            && ($actor->status === null || AccountStatus::resolve($actor->status) === AccountStatus::ACTIVE);
    }

    public static function delegateFor(Application $application): ?User
    {
        if (Setting::get(self::MODE) !== 'delegasi' || ($delegateId = (int) Setting::get(self::DELEGATE)) <= 0) {
            return null;
        }

        $delegate = User::find($delegateId);
        if (! $delegate || ! self::canApprove($delegate, $application)) {
            return null;
        }

        return $delegate;
    }

    /** @param iterable<Application> $applications */
    public static function canApproveSelection(User $actor, iterable $applications): bool
    {
        foreach ($applications as $application) {
            if (in_array($application->statusValue(), ['pending', 'waiting_approval'], true) && ! self::canApprove($actor, $application)) {
                return false;
            }
        }

        return true;
    }
}
