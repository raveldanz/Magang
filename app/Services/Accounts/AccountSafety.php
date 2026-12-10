<?php

namespace App\Services\Accounts;

use App\Enums\AccountStatus;
use App\Models\User;

/**
 * Aturan pengaman akun penting. Satu tempat untuk semua jalur yang menghapus atau mengubah
 * peran/instansi/status akun, supaya sistem tidak pernah kehilangan Super Admin, Admin Dinas,
 * atau Atasan (pengesah Double ACC) karena salah klik.
 *
 * Setiap metode mengembalikan alasan penolakan dalam bahasa pengguna, atau null bila boleh.
 */
final class AccountSafety
{
    /** Peran staf instansi yang wajib selalu tersisa minimal satu akun aktif per instansi. */
    private const AGENCY_KEY_ROLES = [
        'admin' => 'Admin Dinas',
        'supervisor' => 'Atasan',
    ];

    public function deleteBlockReason(User $target, ?User $actor): ?string
    {
        if ($actor && (int) $target->id === (int) $actor->id) {
            return 'Tidak dapat menghapus akun Anda sendiri.';
        }

        if ($target->is_protected) {
            return "Akun '{$target->name}' ditandai Dilindungi. Lepas tanda Dilindungi lebih dulu bila akun ini memang perlu dihapus.";
        }

        if ($target->isSuperAdmin()) {
            return 'Akun Super Admin tidak dapat dihapus.';
        }

        return $this->lastKeyAccountReason($target, 'dihapus');
    }

    /**
     * @param  array{role?: ?string, agency_profile_id?: mixed, status?: ?string}  $changes  nilai baru yang akan disimpan
     */
    public function changeBlockReason(User $target, ?User $actor, array $changes): ?string
    {
        $roleChanges = array_key_exists('role', $changes) && $changes['role'] !== null && $changes['role'] !== $target->role;
        $agencyChanges = array_key_exists('agency_profile_id', $changes)
            && (int) ($changes['agency_profile_id'] ?? 0) !== (int) ($target->agency_profile_id ?? 0);
        $deactivates = array_key_exists('status', $changes)
            && $changes['status'] !== null
            && AccountStatus::resolve($changes['status']) === AccountStatus::INACTIVE
            && $this->isActive($target);

        if (! $roleChanges && ! $agencyChanges && ! $deactivates) {
            return null;
        }

        if ($actor && (int) $target->id === (int) $actor->id) {
            if ($roleChanges || $agencyChanges) {
                return 'Anda tidak dapat mengubah peran atau instansi akun Anda sendiri. Minta Super Admin lain untuk mengubahnya.';
            }
            if ($deactivates) {
                return 'Anda tidak dapat menonaktifkan akun Anda sendiri.';
            }
        }

        if ($target->is_protected) {
            return "Akun '{$target->name}' ditandai Dilindungi, jadi peran, instansi, dan statusnya tidak dapat diubah. Lepas tanda Dilindungi lebih dulu bila memang perlu.";
        }

        if (($roleChanges || $agencyChanges) && $target->isSuperAdmin() && $this->superAdminCount() <= 1) {
            $newRole = $changes['role'] ?? $target->role;
            $newAgency = $changes['agency_profile_id'] ?? $target->agency_profile_id;
            $staysSuperAdmin = in_array($newRole, ['super_admin', 'superadmin'], true)
                || ($newRole === 'admin' && empty($newAgency));

            if (! $staysSuperAdmin) {
                return 'Ini satu-satunya akun Super Admin. Buat atau tetapkan Super Admin lain lebih dulu supaya sistem tidak kehilangan pengelola.';
            }
        }

        return $this->lastKeyAccountReason($target, 'diubah peran, instansi, atau statusnya');
    }

    /**
     * Alasan bila $target adalah Admin Dinas atau Atasan aktif terakhir di instansinya.
     */
    private function lastKeyAccountReason(User $target, string $action): ?string
    {
        $label = self::AGENCY_KEY_ROLES[$target->role] ?? null;

        if ($label === null || $target->agency_profile_id === null || ! $this->isActive($target)) {
            return null;
        }

        // Admin Bidang (punya unit_id) bukan Admin Dinas utama instansi.
        if ($target->role === 'admin' && $target->unit_id) {
            return null;
        }

        $others = User::query()
            ->where('role', $target->role)
            ->where('agency_profile_id', $target->agency_profile_id)
            ->whereKeyNot($target->id)
            ->when($target->role === 'admin', fn ($q) => $q->whereNull('unit_id'))
            ->where(fn ($q) => $q->whereNull('status')->orWhere('status', '!=', AccountStatus::INACTIVE->value))
            ->exists();

        if ($others) {
            return null;
        }

        $agency = $target->agencyProfile?->agency_name ?? 'instansi ini';

        return "Akun '{$target->name}' adalah {$label} aktif terakhir di {$agency}, jadi tidak dapat {$action}. Tambahkan {$label} lain lebih dulu.";
    }

    private function superAdminCount(): int
    {
        return User::query()
            ->where(function ($q) {
                $q->whereIn('role', ['super_admin', 'superadmin'])
                    ->orWhere(fn ($sq) => $sq->where('role', 'admin')->whereNull('agency_profile_id'));
            })
            ->count();
    }

    private function isActive(User $user): bool
    {
        return AccountStatus::resolve($user->status) !== AccountStatus::INACTIVE;
    }
}
