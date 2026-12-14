<?php

namespace Tests\Feature;

use App\Models\AgencyProfile;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Database yang dipasang sebelum fitur Dilindungi ada tidak punya akun bertanda.
 * Migrasi sekali jalan menandai akun inti dinas yang aktif, tanpa menyentuh akun lain.
 */
class ProtectCoreAccountsMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function runMigration(): void
    {
        $migration = require database_path('migrations/2026_12_11_010000_protect_existing_core_accounts.php');
        $migration->up();
    }

    private function user(array $attributes): User
    {
        $user = User::factory()->create($attributes + ['status' => 'active']);
        $user->forceFill(['is_protected' => false])->save();

        return $user;
    }

    public function test_akun_inti_dinas_yang_aktif_ditandai_dilindungi(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji', 'quota' => 10]);

        $superAdmin = $this->user(['role' => 'super_admin']);
        $adminDinas = $this->user(['role' => 'admin', 'agency_profile_id' => $agency->id, 'unit_id' => null]);
        $atasan = $this->user(['role' => 'supervisor', 'agency_profile_id' => $agency->id, 'unit_id' => $unit->id]);

        $this->runMigration();

        $this->assertTrue($superAdmin->fresh()->is_protected);
        $this->assertTrue($adminDinas->fresh()->is_protected);
        $this->assertTrue($atasan->fresh()->is_protected);
    }

    public function test_admin_bidang_mentor_peserta_dan_akun_nonaktif_tidak_ditandai(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji', 'quota' => 10]);

        $adminBidang = $this->user(['role' => 'admin', 'agency_profile_id' => $agency->id, 'unit_id' => $unit->id]);
        $mentor = $this->user(['role' => 'mentor', 'agency_profile_id' => $agency->id, 'unit_id' => $unit->id]);
        $peserta = $this->user(['role' => 'mahasiswa']);
        $atasanNonaktif = $this->user(['role' => 'supervisor', 'agency_profile_id' => $agency->id, 'status' => 'inactive']);

        $this->runMigration();

        $this->assertFalse($adminBidang->fresh()->is_protected);
        $this->assertFalse($mentor->fresh()->is_protected);
        $this->assertFalse($peserta->fresh()->is_protected);
        $this->assertFalse($atasanNonaktif->fresh()->is_protected);
    }
}
