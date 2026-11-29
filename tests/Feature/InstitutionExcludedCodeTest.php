<?php

namespace Tests\Feature;

use App\Models\AgencyProfile;
use App\Models\University;
use App\Models\User;
use App\Services\Admin\UniversityManagementService;
use App\Services\MasterUniversityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * NPSN sekolah yang dihapus/digabung dicatat agar sinkron tidak memunculkannya lagi. Catatan itu tidak boleh
 * memblokir NPSN yang justru pindah ke sekolah tujuan, dan Super Admin harus bisa memulihkannya.
 */
class InstitutionExcludedCodeTest extends TestCase
{
    use RefreshDatabase;

    private function school(string $name, ?string $code): University
    {
        return University::create(['name' => $name, 'code' => $code, 'institution_type' => University::TYPE_SCHOOL, 'is_verified' => true, 'status' => 'active']);
    }

    private function superAdmin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null]);
    }

    public function test_gabung_ke_sekolah_tanpa_kode_memindahkan_npsn_dan_tidak_memblokirnya(): void
    {
        $directory = $this->school('SMA NEGERI 5 SURABAYA', '20532200');
        $manual = $this->school('SMAN 5 Surabaya', null);

        app(UniversityManagementService::class)->mergeUniversities($directory, $manual);

        $this->assertSame('20532200', $manual->fresh()->code);
        $this->assertDatabaseMissing('excluded_school_codes', ['code' => '20532200']);
        // Sinkron berikutnya mengenali sekolah tujuan lewat NPSN, tidak membuat entri baru.
        $outcome = app(MasterUniversityService::class)->upsertDirectorySchool(['npsn' => '20532200', 'name' => 'SMA NEGERI 5 SURABAYA']);
        $this->assertSame($manual->id, $outcome['university']->id);
        $this->assertSame(2 - 1, University::count());
    }

    public function test_gabung_dua_sekolah_berkode_memblokir_npsn_sumber_beserta_namanya(): void
    {
        $source = $this->school('SMA DOBEL', '20532201');
        $target = $this->school('SMA ASLI', '20532202');

        app(UniversityManagementService::class)->mergeUniversities($source, $target);

        $this->assertSame('20532202', $target->fresh()->code);
        $this->assertDatabaseHas('excluded_school_codes', ['code' => '20532201', 'name' => 'SMA DOBEL']);
    }

    public function test_super_admin_dapat_memulihkan_npsn_terblokir(): void
    {
        $this->school('SMA TERHAPUS', '20532203')->delete();
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get(route('admin.universities.sync.proposals'))
            ->assertOk()->assertSee('20532203')->assertSee('SMA TERHAPUS');

        $this->actingAs($admin)->delete(route('admin.universities.sync.excluded.restore', '20532203'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('excluded_school_codes', ['code' => '20532203']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'INSTITUTION_EXCLUDED_CODE_RESTORE']);
        $outcome = app(MasterUniversityService::class)->upsertDirectorySchool(['npsn' => '20532203', 'name' => 'SMA TERHAPUS']);
        $this->assertNotNull($outcome['university']);
    }

    public function test_admin_instansi_tidak_dapat_memulihkan(): void
    {
        $this->school('SMA TERHAPUS', '20532204')->delete();
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);

        $this->actingAs(User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id]))
            ->delete(route('admin.universities.sync.excluded.restore', '20532204'))
            ->assertForbidden();

        $this->assertSame(1, DB::table('excluded_school_codes')->where('code', '20532204')->count());
    }
}
