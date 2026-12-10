<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\SurabayaAgenciesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Kata sandi akun demo admin@gmail.com diambil dari DEMO_ADMIN_PASSWORD (config auth.demo_admin_password).
 */
class DemoAdminPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_demo_admin_password_is_admin123(): void
    {
        $this->assertSame('admin123', config('auth.demo_admin_password'));
    }

    public function test_seeder_uses_configured_demo_admin_password(): void
    {
        config(['auth.demo_admin_password' => 'RahasiaDemo2026']);

        $this->seed(SurabayaAgenciesSeeder::class);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->assertTrue(Hash::check('RahasiaDemo2026', $admin->password));
        $this->assertFalse(Hash::check('admin123', $admin->password));
        $this->assertFalse((bool) $admin->must_change_password);
    }

    public function test_seeder_protects_primary_staff_without_locking_sample_students(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->seed(SurabayaAgenciesSeeder::class);

        $staff = User::whereIn('role', ['super_admin', 'admin', 'supervisor', 'mentor'])->get();
        $this->assertCount(11, $staff);
        $protected = $staff->where('is_protected', true)->pluck('email')->sort()->values()->all();
        $this->assertSame(['admin.dispusip@surabaya.go.id', 'admin@gmail.com', 'supervisor@dispusip.surabaya.go.id'], $protected);
        $this->assertFalse($staff->where('role', 'mentor')->contains('is_protected', true));
        $this->assertFalse($student->fresh()->is_protected);

        $admin = $staff->firstWhere('email', 'admin.dispusip@surabaya.go.id');
        $admin->forceFill(['is_protected' => false])->save();

        $this->seed(SurabayaAgenciesSeeder::class);

        $this->assertFalse($admin->fresh()->is_protected);
    }
}
