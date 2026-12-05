<?php

namespace Tests\Feature\Settings;

use App\Models\Unit;
use App\Models\User;
use App\Support\ApplicationAdmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationAdmissionSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_change_tracks_independently_and_set_the_group_size(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        $this->get('/admin/pengaturan-sistem/pendaftaran/jalur-kelompok')->assertOk()
            ->assertSee('Terima pengajuan mahasiswa')->assertSee('Terima pengajuan siswa sekolah')
            ->assertSee('Jumlah maksimum anggota kelompok');
        $this->assertTrue(ApplicationAdmission::allowsTrack(true));
        $this->assertTrue(ApplicationAdmission::allowsTrack(false));
        $this->assertSame(Unit::MAX_GROUP_MEMBERS, ApplicationAdmission::maxGroupMembers());

        $save = fn (array $settings) => $this->post(route('admin.system_settings.store'), ['settings' => $settings, 'berlaku' => 'sekarang']);
        $save(['pendaftaran.kelompok.maks_anggota' => 1])->assertSessionHasErrors('settings.pendaftaran.kelompok.maks_anggota');
        $save(['pendaftaran.jalur.siswa' => false, 'pendaftaran.kelompok.maks_anggota' => 4])->assertSessionHasNoErrors();
        $this->assertFalse(ApplicationAdmission::allowsTrack(true));
        $this->assertTrue(ApplicationAdmission::allowsTrack(false));
        $this->assertSame(4, ApplicationAdmission::maxGroupMembers());
    }
}
