<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountProtectionTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private AgencyProfile $agency;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
        $this->agency = AgencyProfile::create(['agency_name' => 'Dinas Uji', 'quota' => 10]);
    }

    private function staff(string $role, array $extra = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
            'agency_profile_id' => $this->agency->id,
            'status' => 'active',
        ], $extra));
    }

    private function updatePayload(User $user, array $changes = []): array
    {
        return array_merge([
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'agency_profile_id' => $user->agency_profile_id,
            'status' => 'active',
        ], $changes);
    }

    public function test_super_admin_bisa_memasang_dan_melepas_tanda_dilindungi(): void
    {
        $mentor = $this->staff('mentor');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.users.toggle_protection', $mentor->id))
            ->assertSessionHas('success');
        $this->assertTrue($mentor->fresh()->is_protected);
        $this->assertTrue(AuditLog::where('action', 'USER_PROTECT')->exists());

        $this->post(route('admin.users.toggle_protection', $mentor->id));
        $this->assertFalse($mentor->fresh()->is_protected);
        $this->assertTrue(AuditLog::where('action', 'USER_UNPROTECT')->exists());
    }

    public function test_admin_dinas_tidak_bisa_mengubah_tanda_dilindungi(): void
    {
        $this->staff('admin');
        $admin = $this->staff('admin');
        $mentor = $this->staff('mentor');

        $this->actingAs($admin)
            ->post(route('admin.users.toggle_protection', $mentor->id))
            ->assertForbidden();
        $this->assertFalse($mentor->fresh()->is_protected);
    }

    public function test_akun_dilindungi_tidak_bisa_dihapus_atau_diubah_perannya(): void
    {
        $mentor = $this->staff('mentor');
        $mentor->forceFill(['is_protected' => true])->save();

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.users.destroy', $mentor->id))
            ->assertSessionHas('error');
        $this->assertNotNull($mentor->fresh());

        $this->put(route('admin.users.update', $mentor->id), $this->updatePayload($mentor, ['role' => 'mahasiswa']))
            ->assertSessionHas('error');
        $this->assertSame('mentor', $mentor->fresh()->role);

        // Nama tetap boleh diubah.
        $this->put(route('admin.users.update', $mentor->id), $this->updatePayload($mentor, ['name' => 'Nama Baru']))
            ->assertSessionHas('success');
        $this->assertSame('Nama Baru', $mentor->fresh()->name);

        // Setelah tanda dilepas, akun bisa dihapus.
        $this->post(route('admin.users.toggle_protection', $mentor->id));
        $this->delete(route('admin.users.destroy', $mentor->id))->assertSessionHas('success');
        $this->assertNull($mentor->fresh());
    }

    public function test_hapus_massal_melewati_akun_dilindungi(): void
    {
        $protected = $this->staff('mentor', ['is_protected' => false]);
        $protected->forceFill(['is_protected' => true])->save();
        $plain = $this->staff('mentor');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.users.bulk_delete'), ['user_ids' => [$protected->id, $plain->id]])
            ->assertSessionHas('warning');

        $this->assertNotNull($protected->fresh());
        $this->assertNull($plain->fresh());
    }

    public function test_atasan_aktif_terakhir_tidak_bisa_dihapus_atau_dinonaktifkan(): void
    {
        $supervisor = $this->staff('supervisor');

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.users.destroy', $supervisor->id))
            ->assertSessionHas('error');
        $this->assertNotNull($supervisor->fresh());

        $this->put(route('admin.users.update', $supervisor->id), $this->updatePayload($supervisor, ['status' => 'inactive']))
            ->assertSessionHas('error');
        $this->assertSame('active', (string) ($supervisor->fresh()->status?->value ?? $supervisor->fresh()->status));

        // Dengan Atasan aktif lain di instansi yang sama, akun ini boleh dihapus.
        $this->staff('supervisor');
        $this->delete(route('admin.users.destroy', $supervisor->id))->assertSessionHas('success');
        $this->assertNull($supervisor->fresh());
    }

    public function test_admin_dinas_terakhir_tidak_bisa_dipindah_peran(): void
    {
        $admin = $this->staff('admin');

        $this->actingAs($this->superAdmin)
            ->put(route('admin.users.update', $admin->id), $this->updatePayload($admin, ['role' => 'mentor']))
            ->assertSessionHas('error');
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_super_admin_tidak_bisa_mengubah_peran_dirinya_sendiri(): void
    {
        $this->actingAs($this->superAdmin)
            ->put(route('admin.users.update', $this->superAdmin->id), $this->updatePayload($this->superAdmin, ['role' => 'mahasiswa', 'agency_profile_id' => null]))
            ->assertSessionHas('error');

        $this->assertSame('super_admin', $this->superAdmin->fresh()->role);
    }

    public function test_super_admin_bisa_membuat_super_admin_cadangan(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Super Admin Cadangan',
                'email' => 'cadangan@surabaya.go.id',
                'role' => 'super_admin',
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(User::where('email', 'cadangan@surabaya.go.id')->first()->isSuperAdmin());
    }

    public function test_atasan_terakhir_tidak_bisa_menghapus_akunnya_sendiri_dari_profil(): void
    {
        $supervisor = $this->staff('supervisor');

        $this->actingAs($supervisor)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertSessionHas('error');

        $this->assertNotNull($supervisor->fresh());
    }

    public function test_instansi_dengan_akun_dilindungi_tidak_bisa_dihapus(): void
    {
        $admin = $this->staff('admin');
        $admin->forceFill(['is_protected' => true])->save();

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.agencies.destroy', $this->agency->id))
            ->assertSessionHas('error');

        $this->assertNotNull($this->agency->fresh());
        $this->assertNotNull($admin->fresh());
    }

    public function test_daftar_pengguna_bisa_disaring_akun_dilindungi(): void
    {
        $protected = $this->staff('mentor', ['name' => 'Mentor Penting']);
        $protected->forceFill(['is_protected' => true])->save();
        $this->staff('mentor', ['name' => 'Mentor Biasa']);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.users.index', ['dilindungi' => 1]))
            ->assertOk()
            ->assertSee('Mentor Penting')
            ->assertDontSee('Mentor Biasa');
    }
}
