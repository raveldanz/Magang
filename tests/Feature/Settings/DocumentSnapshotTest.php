<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Certificate;
use App\Models\DocumentSnapshot;
use App\Models\Placement;
use App\Models\Signatory;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Documents\DocumentSettings;
use App\Services\Documents\DocumentSettingsResolver;
use App\Settings\ReadinessChecker;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DocumentSnapshotTest extends TestCase
{
    use RefreshDatabase;

    private function unit(): Unit
    {
        $agency = AgencyProfile::create([
            'government_name' => 'Pemerintah Kota Surabaya',
            'agency_name' => 'Dinas Perpustakaan dan Kearsipan',
            'signee_name' => 'Penandatangan Contoh, S.H., M.Si.',
            'signee_nip' => '00000000 000000 0 000',
            'signee_position' => 'Kepala Dinas',
            'city' => 'Surabaya',
        ]);

        return Unit::create([
            'agency_profile_id' => $agency->id,
            'name' => 'Bidang Pengelolaan Arsip',
            'quota' => 10,
        ]);
    }

    private function student(University $univ): User
    {
        return User::factory()->create([
            'role' => 'mahasiswa',
            'university_id' => $univ->id,
        ]);
    }

    private function placementWithCertificate(string $approvalStatus = 'waiting_approval'): Placement
    {
        $unit = $this->unit();
        $univ = University::create(['name' => 'Universitas Contoh', 'evaluation_scheme' => 'mentor_only']);
        $student = $this->student($univ);

        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => 'completed',
            'start_date' => '2026-08-10',
            'end_date' => '2026-10-10',
        ]);

        $placement = Placement::create(['application_id' => $application->id]);

        Certificate::create([
            'placement_id' => $placement->id,
            'certificate_number' => '001/CONTOH/2026',
            'file_path' => 'certificates/contoh.pdf',
            'approval_status' => $approvalStatus,
            'issued_at' => '2026-11-20',
        ]);

        return $placement->fresh();
    }

    public function test_acc_atasan_membuat_salinan_dengan_pengaturan_saat_itu(): void
    {
        $placement = $this->placementWithCertificate();

        $this->assertSame(0, DocumentSnapshot::where('kind', 'sertifikat')->count());

        $certificate = $placement->certificate;
        $certificate->update(['approval_status' => 'approved', 'issued_at' => '2026-11-20']);

        $snapshot = DocumentSnapshot::where('kind', 'sertifikat')
            ->where('documentable_type', Placement::class)
            ->where('documentable_id', $placement->id)
            ->first();

        $this->assertNotNull($snapshot);
        $this->assertFalse($snapshot->data['legacy'] ?? false);
        $this->assertSame('tte_qr', $snapshot->data['mode']);
    }

    public function test_mengubah_pengaturan_setelah_terbit_tidak_mengubah_salinan(): void
    {
        $placement = $this->placementWithCertificate();
        $placement->certificate->update(['approval_status' => 'approved', 'issued_at' => '2026-11-20']);

        $before = DocumentSnapshot::where('kind', 'sertifikat')->where('documentable_id', $placement->id)->first();

        DB::table('system_settings')->insert([
            'key' => 'dokumen.redaksi.sertifikat_judul',
            'value' => json_encode('PIAGAM'),
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $resolver = app(DocumentSettingsResolver::class);
        $settings = $resolver->forCertificate($placement->fresh());

        $after = DocumentSnapshot::where('kind', 'sertifikat')->where('documentable_id', $placement->id)->first();

        $this->assertSame($before->data, $after->data);
        $this->assertSame('SERTIFIKAT', $settings->texts['dokumen.redaksi.sertifikat_judul']);
    }

    public function test_salinan_legacy_mengabaikan_pengaturan_terbaru(): void
    {
        $placement = $this->placementWithCertificate('approved');

        DocumentSnapshot::create([
            'documentable_type' => Placement::class,
            'documentable_id' => $placement->id,
            'kind' => 'sertifikat',
            'data' => ['versi' => 1, 'legacy' => true],
        ]);

        DB::table('system_settings')->insert([
            'key' => 'dokumen.redaksi.sertifikat_judul',
            'value' => json_encode('PIAGAM'),
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $resolver = app(DocumentSettingsResolver::class);
        $settings = $resolver->forCertificate($placement->fresh());

        $this->assertTrue($settings->legacy);
        $this->assertSame('SERTIFIKAT', $settings->texts['dokumen.redaksi.sertifikat_judul']);
    }

    public function test_pengajuan_diterima_membuat_salinan_surat(): void
    {
        $unit = $this->unit();
        $univ = University::create(['name' => 'Universitas Contoh', 'evaluation_scheme' => 'mentor_only']);
        $student = $this->student($univ);

        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => 'pending',
            'start_date' => '2026-12-01',
            'end_date' => '2027-01-31',
        ]);

        $this->assertSame(0, DocumentSnapshot::where('kind', 'surat')->count());

        $application->update(['status' => 'accepted']);

        $snapshot = DocumentSnapshot::where('kind', 'surat')
            ->where('documentable_type', Application::class)
            ->where('documentable_id', $application->id)
            ->first();

        $this->assertNotNull($snapshot);
        $this->assertFalse($snapshot->data['legacy'] ?? false);

        // Transisi berikutnya (accepted -> active) tidak membuat salinan kedua.
        $application->update(['status' => 'active']);
        $this->assertSame(1, DocumentSnapshot::where('kind', 'surat')->where('documentable_id', $application->id)->count());
    }

    public function test_jaring_pengaman_membuat_salinan_saat_render_pertama(): void
    {
        $placement = $this->placementWithCertificate();

        // Memakai query builder langsung melewati observer Eloquent.
        DB::table('certificates')->where('placement_id', $placement->id)->update([
            'approval_status' => 'approved',
            'issued_at' => '2026-11-20',
        ]);

        $this->assertSame(0, DocumentSnapshot::where('kind', 'sertifikat')->where('documentable_id', $placement->id)->count());

        $resolver = app(DocumentSettingsResolver::class);
        $settings = $resolver->forCertificate($placement->fresh());

        $this->assertInstanceOf(DocumentSettings::class, $settings);
        $this->assertSame(1, DocumentSnapshot::where('kind', 'sertifikat')->where('documentable_id', $placement->id)->count());
    }

    public function test_ringkasan_memperingatkan_pejabat_hampir_berakhir(): void
    {
        $today = Carbon::parse('2026-12-01');
        Carbon::setTestNow($today);

        Signatory::create([
            'name' => 'Pejabat Contoh',
            'position' => 'Kepala Dinas',
            'documents' => ['sertifikat', 'surat'],
            'is_acting' => false,
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-12-20',
        ]);

        $warnings = app(ReadinessChecker::class)->warnings();

        $this->assertNotEmpty($warnings);
        $this->assertTrue(collect($warnings)->contains(fn ($w) => str_contains($w['message'], 'berakhir') || str_contains($w['detail'], 'berakhir')));

        Carbon::setTestNow();
    }
}
