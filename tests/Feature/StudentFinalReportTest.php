<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\FinalReport;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\FinalReportPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentFinalReportTest extends TestCase
{
    use RefreshDatabase;

    private function createStudentWithPlacement(): array
    {
        $univ = University::create([
            'name' => 'Universitas Dr. Soetomo',
            'code' => 'UNITOMO',
            'address' => 'Surabaya',
        ]);

        $student = User::factory()->create([
            'role' => 'mahasiswa',
            'name' => 'Bagas Saputra',
            'email' => 'bagas.saputra@mhs.unitomo.ac.id',
        ]);

        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => '2201001',
            'universitas' => 'Universitas Dr. Soetomo',
            'jurusan' => 'Teknik Informatika',
            'phone' => '081234567890',
        ]);

        $dpl = User::factory()->create([
            'role' => 'lecturer',
            'name' => 'Dr. Bambang',
            'email' => 'bambang@unitomo.ac.id',
            'university_id' => $univ->id,
        ]);

        $agency = AgencyProfile::create([
            'name' => 'Dinas Komunikasi dan Informatika Surabaya',
            'address' => 'Jl. Jimerto',
        ]);

        $unit = Unit::create([
            'agency_profile_id' => $agency->id,
            'name' => 'Bidang Aplikasi dan Tata Kelola Informatika',
        ]);

        $application = Application::create([
            'user_id' => $student->id,
            'agency_profile_id' => $agency->id,
            'unit_id' => $unit->id,
            'status' => ApplicationStatus::ACCEPTED,
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(2),
        ]);

        $placement = Placement::create([
            'application_id' => $application->id,
            'agency_profile_id' => $agency->id,
            'academic_advisor_id' => $dpl->id,
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(2),
        ]);

        return [$student, $application, $placement];
    }

    public function test_accepted_student_with_dpl_can_access_final_report_form()
    {
        [$student] = $this->createStudentWithPlacement();

        $response = $this->actingAs($student)->get(route('student.final_report.index'));

        $response->assertStatus(200);
        $response->assertSee('Formulir Pengunggahan Laporan Akhir');
        $response->assertSee('file_laporan');
        $response->assertSee('reportFileBox');
    }

    public function test_accepted_student_can_upload_final_report()
    {
        // Controller menyimpan ke disk privat 'local'; tanpa fake ini tiap run meninggalkan berkas kosong di storage asli.
        Storage::fake('local');
        Storage::fake('public');

        [$student] = $this->createStudentWithPlacement();

        $file = UploadedFile::fake()->create('Laporan_Akhir_Bagas.pdf', 500, 'application/pdf');

        $response = $this->actingAs($student)->post(route('student.final_report.store'), [
            'title' => 'Laporan Akhir Bagas Saputra - PKL Kominfo',
            'file_laporan' => $file,
            'repository_url' => 'https://github.com/bagas/magang-kominfo',
        ]);

        $response->assertRedirect(route('student.final_report.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('final_reports', [
            'title' => 'Laporan Akhir Bagas Saputra - PKL Kominfo',
            'repository_url' => 'https://github.com/bagas/magang-kominfo',
        ]);
    }

    public function test_configured_docx_format_and_size_apply_to_upload_and_revision(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        [$student, , $placement] = $this->createStudentWithPlacement();
        $admin = User::factory()->create(['role' => 'super_admin']);
        app(SystemSettings::class)->save([
            FinalReportPolicy::FORMAT_KEY => 'docx',
            FinalReportPolicy::MAX_MB_KEY => 1,
        ], $admin);

        $this->actingAs($student)->get(route('student.final_report.index'))
            ->assertOk()->assertSee('accept=".docx"', false)->assertSeeText('Maksimal 1 MB');

        $route = route('student.final_report.store');
        $mime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        $this->post($route, ['file_laporan' => UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors('file_laporan');
        $this->post($route, ['file_laporan' => UploadedFile::fake()->create('laporan.docx', 1025, $mime)])
            ->assertSessionHasErrors('file_laporan');
        $this->post($route, ['file_laporan' => UploadedFile::fake()->createWithContent('laporan.docx', 'Naskah DOCX')])
            ->assertSessionHasNoErrors();

        $report = FinalReport::where('placement_id', $placement->id)->firstOrFail();
        $original = $report->file_path;
        $this->assertStringEndsWith('.docx', $original);
        Storage::disk('local')->assertExists($original);
        $this->get(route('final_reports.show', $report->id))->assertOk()
            ->assertHeader('Content-Type', $mime)
            ->assertHeader('Content-Disposition', 'attachment; filename="Laporan_Akhir_2201001_bagas_saputra.docx"');

        app(SystemSettings::class)->save([FinalReportPolicy::FORMAT_KEY => 'pdf'], $admin);
        $report->update(['status' => 'revision']);
        $this->post($route, ['file_laporan' => UploadedFile::fake()->create('pengganti.docx', 100, $mime)])
            ->assertSessionHasErrors('file_laporan');
        Storage::disk('local')->assertExists($original);

        $this->post($route, ['file_laporan' => UploadedFile::fake()->create('pengganti.pdf', 100, 'application/pdf')])
            ->assertSessionHasNoErrors();
        $report->refresh();
        $this->assertStringEndsWith('.pdf', $report->file_path);
        $this->assertSame('pending', $report->status);
        Storage::disk('local')->assertMissing($original);
    }

    public function test_school_report_can_be_optional_without_changing_the_college_requirement(): void
    {
        [$student, , $placement] = $this->createStudentWithPlacement();
        $student->studentProfile()->update(['education_level' => University::TYPE_SCHOOL]);

        $admin = User::factory()->create(['role' => 'super_admin']);
        app(SystemSettings::class)->save([FinalReportPolicy::REQUIRED_SCHOOL_KEY => false], $admin);

        $this->actingAs($student)->get(route('student.final_report.index'))->assertOk()
            ->assertSeeText('Laporan akhir bersifat opsional untuk kelulusan magang Anda.')
            ->assertSeeText('Formulir Pengunggahan Laporan Akhir')
            ->assertDontSeeText('Laporan Akhir Anda Telah Disetujui');
        $this->assertFalse($placement->application->completionReportRequired());

        $student->studentProfile()->update(['education_level' => University::TYPE_COLLEGE]);
        $this->assertTrue($placement->application->fresh()->completionReportRequired());
    }
}
