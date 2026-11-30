<?php

namespace Tests\Feature;

use App\Models\AgencyProfile;
use App\Models\InstitutionChangeProposal;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Ribuan usul kampus baru dari PDDikti harus bisa disaring per provinsi dan diputuskan sekaligus. */
class InstitutionProposalBulkTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null]);
    }

    private function newCollege(string $name, string $code, string $province): InstitutionChangeProposal
    {
        return InstitutionChangeProposal::create([
            'kind' => InstitutionChangeProposal::KIND_NEW_COLLEGE,
            'proposed_value' => $name,
            'payload' => ['name' => $name, 'acronym' => 'X', 'official_code' => $code, 'province' => $province, 'state_province' => 'Kota Uji'],
            'fingerprint' => sha1($code),
            'status' => 'pending',
        ]);
    }

    private function nameChange(): InstitutionChangeProposal
    {
        $school = University::create(['name' => 'SMK LAMA', 'code' => '90000001', 'institution_type' => University::TYPE_SCHOOL, 'is_verified' => true, 'status' => 'active']);

        return InstitutionChangeProposal::create(['university_id' => $school->id, 'kind' => 'name', 'proposed_value' => 'SMK BARU', 'fingerprint' => sha1('nama'), 'status' => 'pending']);
    }

    public function test_usul_kampus_baru_dapat_disaring_per_provinsi_dan_nama(): void
    {
        $this->newCollege('Universitas Timur Satu', '700001', 'Jawa Timur');
        $this->newCollege('Politeknik Jakarta Dua', '700002', 'D.K.I. Jakarta');

        $this->actingAs($this->superAdmin)
            ->get(route('admin.universities.sync.proposals', ['kind' => 'new_college', 'province' => 'Jawa Timur']))
            ->assertOk()->assertSee('Universitas Timur Satu')->assertDontSee('Politeknik Jakarta Dua')
            ->assertSee('1 usul cocok');

        $this->actingAs($this->superAdmin)
            ->get(route('admin.universities.sync.proposals', ['q' => 'politeknik']))
            ->assertOk()->assertSee('Politeknik Jakarta Dua')->assertDontSee('Universitas Timur Satu');
    }

    public function test_terima_semua_hasil_saringan_tanpa_menyentuh_usul_nama_dan_provinsi_lain(): void
    {
        $this->newCollege('Universitas Timur Satu', '700001', 'Jawa Timur');
        $this->newCollege('Universitas Timur Dua', '700003', 'Jawa Timur');
        $other = $this->newCollege('Politeknik Jakarta Dua', '700002', 'D.K.I. Jakarta');
        $name = $this->nameChange();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.universities.sync.decide_filtered'), ['decision' => 'accept', 'province' => 'Jawa Timur'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('universities', ['code' => '700001', 'name' => 'Universitas Timur Satu']);
        $this->assertDatabaseHas('universities', ['code' => '700003']);
        $this->assertDatabaseMissing('universities', ['code' => '700002']);
        $this->assertSame('pending', $other->fresh()->status);
        $this->assertSame('pending', $name->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'INSTITUTION_PROPOSAL_ACCEPT']);
    }

    public function test_usul_nama_tidak_boleh_diterima_massal(): void
    {
        $name = $this->nameChange();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.universities.sync.decide_filtered'), ['decision' => 'accept', 'kind' => 'name'])
            ->assertSessionHas('error');

        $this->assertSame('pending', $name->fresh()->status);
        $this->assertSame('SMK LAMA', $name->university->fresh()->name);
    }

    public function test_tolak_semua_hasil_saringan_termasuk_usul_nama(): void
    {
        $name = $this->nameChange();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.universities.sync.decide_filtered'), ['decision' => 'reject', 'kind' => 'name'])
            ->assertSessionHas('success');

        $this->assertSame('rejected', $name->fresh()->status);
    }

    public function test_hanya_super_admin(): void
    {
        $proposal = $this->newCollege('Universitas Timur Satu', '700001', 'Jawa Timur');
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Uji']);
        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id]);

        $this->actingAs($admin)
            ->post(route('admin.universities.sync.decide_filtered'), ['decision' => 'accept'])
            ->assertForbidden();

        $this->assertSame('pending', $proposal->fresh()->status);
    }
}
