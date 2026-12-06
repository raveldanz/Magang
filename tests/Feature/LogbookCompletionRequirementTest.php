<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Certificate;
use App\Models\Evaluation;
use App\Models\FinalReport;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\FinalReportPolicy;
use App\Support\LogbookCompletionPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LogbookCompletionRequirementTest extends TestCase
{
    use RefreshDatabase;

    private University $university;

    private AgencyProfile $agency;

    private Unit $unit;

    private User $superAdmin;

    private User $mentor;

    private User $dosen;

    private User $student;

    private Application $application;

    private Placement $placement;

    protected function setUp(): void
    {
        parent::setUp();

        $this->university = University::create([
            'name' => 'Universitas Airlangga',
            'code' => 'UNAIR',
            'evaluation_scheme' => 'dual_evaluation',
            'require_dpl' => true,
        ]);

        $this->agency = AgencyProfile::create([
            'agency_name' => 'Dinas Komunikasi dan Informatika Surabaya',
            'quota' => 10,
        ]);

        $this->unit = Unit::create([
            'agency_profile_id' => $this->agency->id,
            'name' => 'Divisi Aplikasi Informatika',
            'quota' => 5,
        ]);

        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'superadmin.logbook@test.local',
        ]);

        $this->mentor = User::factory()->create([
            'role' => 'mentor',
            'agency_profile_id' => $this->agency->id,
        ]);

        $this->dosen = User::factory()->create([
            'role' => 'dosen',
            'university_id' => $this->university->id,
        ]);

        $this->student = User::factory()->create([
            'role' => 'mahasiswa',
            'university_id' => $this->university->id,
            'email' => 'mhs.logbook@test.local',
        ]);

        $this->student->studentProfile()->create([
            'nim' => '123456789',
            'universitas' => $this->university->name,
            'jurusan' => 'Sistem Informasi',
            'phone' => '081234567890',
        ]);

        $this->application = Application::create([
            'user_id' => $this->student->id,
            'unit_id' => $this->unit->id,
            'status' => ApplicationStatus::ACTIVE,
            'start_date' => Carbon::now()->subMonths(2)->toDateString(),
            'end_date' => Carbon::now()->subDays(1)->toDateString(),
        ]);

        $this->placement = Placement::create([
            'application_id' => $this->application->id,
            'mentor_id' => $this->mentor->id,
            'academic_advisor_id' => $this->dosen->id,
        ]);

        FinalReport::create([
            'placement_id' => $this->placement->id,
            'title' => 'Laporan Akhir Magang Kominfo',
            'file_path' => 'documents/final_reports/test_report.pdf',
            'status' => 'approved',
        ]);

        Evaluation::create([
            'placement_id' => $this->placement->id,
            'nilai_pembimbing' => 92,
            'nilai_disiplin' => 90,
            'nilai_kinerja' => 95,
            'nilai_laporan' => 91,
            'nilai_dosen' => 90,
            'nilai_akademik' => 90,
            'nilai_akhir' => 91,
            'grade' => 'A',
            'feedback' => 'Sangat berdedikasi',
        ]);
    }

    /**
     * 1. Mahasiswa yang belum mengisi logbook: can_complete bernilai FALSE
     */
    public function test_workday_percentage_excludes_holidays_and_counts_unique_dates_in_the_internship(): void
    {
        $this->application->update(['start_date' => '2026-11-16', 'end_date' => '2026-11-22']);
        app(SystemSettings::class)->save([
            LogbookCompletionPolicy::MODE => 'percent',
            LogbookCompletionPolicy::PERCENT => 60,
            LogbookCompletionPolicy::SATURDAY => true,
            LogbookCompletionPolicy::HOLIDAYS => '2026-11-18 | Libur uji',
        ], $this->superAdmin);

        foreach (['2026-11-13', '2026-11-16', '2026-11-16', '2026-11-18', '2026-11-22'] as $date) {
            $this->placement->logbooks()->create(['date' => $date, 'activity' => 'Kegiatan uji']);
        }

        $app = $this->application->fresh();
        $this->assertSame('Logbook baru terisi 1 dari minimal 3 hari kerja (60%).', $app->completionLogbookBlocker());
        $this->assertFalse($app->canBeCompleted());
        $this->assertSame(4, $this->sqlPriority($app));
        $this->assertFalse($this->placement->fresh()->syncCompletionStatus());

        foreach (['2026-11-17', '2026-11-21'] as $date) {
            $this->placement->logbooks()->create(['date' => $date, 'activity' => 'Kegiatan memenuhi target']);
        }

        $app = $this->application->fresh();
        $this->assertTrue($app->canBeCompleted());
        $this->assertSame(2, $this->sqlPriority($app));
        $this->assertTrue($this->placement->fresh()->syncCompletionStatus());
        $this->assertSame(ApplicationStatus::COMPLETED, $app->fresh()->status);

        app(SystemSettings::class)->save([
            LogbookCompletionPolicy::MODE => 'days',
            LogbookCompletionPolicy::DAYS => 300,
        ], $this->superAdmin);
        $this->assertSame([], $app->fresh()->certificateBlockers());
    }

    public function test_school_report_waiver_is_preserved_after_graduation(): void
    {
        $this->student->studentProfile()->update(['education_level' => University::TYPE_SCHOOL]);
        $this->placement->finalreport()->delete();
        $this->placement->logbooks()->create(['date' => $this->application->end_date, 'activity' => 'Kegiatan uji']);
        $settings = app(SystemSettings::class);
        $settings->save([
            FinalReportPolicy::REQUIRED_SCHOOL_KEY => false,
            LogbookCompletionPolicy::MODE => 'days',
            LogbookCompletionPolicy::DAYS => 2,
        ], $this->superAdmin);

        $this->assertSame(4, $this->sqlPriority($this->application->fresh()));
        $this->assertFalse($this->application->fresh()->canBeCompleted());
        $settings->save([LogbookCompletionPolicy::DAYS => 1], $this->superAdmin);
        $this->assertSame(2, $this->sqlPriority($this->application->fresh()));
        $this->assertTrue($this->placement->fresh()->syncCompletionStatus());
        $this->assertTrue($this->application->fresh()->completion_report_waived);

        $settings->save([FinalReportPolicy::REQUIRED_SCHOOL_KEY => true], $this->superAdmin);
        $finished = $this->application->fresh();
        $this->assertSame([], $finished->certificateBlockers());
        $this->actingAs($this->superAdmin)->get(route('admin.certificates.index'))
            ->assertOk()->assertSeeText($this->student->name);
    }

    public function test_changing_the_period_and_graduating_uses_the_new_dates(): void
    {
        $this->application->update(['start_date' => '2026-11-16', 'end_date' => '2026-11-22']);
        app(SystemSettings::class)->save([
            LogbookCompletionPolicy::MODE => 'days',
            LogbookCompletionPolicy::DAYS => 2,
        ], $this->superAdmin);
        foreach (['2026-11-16', '2026-11-17'] as $date) {
            $this->placement->logbooks()->create(['date' => $date, 'activity' => 'Kegiatan uji']);
        }
        $this->assertTrue($this->application->fresh()->can_complete);

        $this->actingAs($this->superAdmin)
            ->put(route('admin.applications.updateStatus', $this->application->id), [
                'status' => 'completed',
                'start_date' => '2026-11-17',
            ])
            ->assertSessionHas('error', fn (string $message) => str_contains($message, '1 dari minimal 2 hari'));
        $this->assertSame(ApplicationStatus::ACTIVE, $this->application->fresh()->status);
    }

    public function test_calendar_rejects_invalid_and_duplicate_dates_and_can_be_cleared(): void
    {
        $payload = [
            'kategori' => 'laporan', 'bagian' => 'kalender', 'berlaku' => 'sekarang',
        ];
        $this->actingAs($this->superAdmin);

        foreach (['2026-02-30 | Tidak valid', "2026-12-25 | Hari Natal\n2026-12-25 | Duplikat"] as $invalid) {
            $this->post(route('admin.system_settings.store'), $payload + [
                'settings' => [LogbookCompletionPolicy::HOLIDAYS => $invalid],
            ])->assertSessionHasErrors('settings.'.LogbookCompletionPolicy::HOLIDAYS);
        }

        foreach (['2026-12-25 | Hari Natal', ''] as $calendar) {
            $this->post(route('admin.system_settings.store'), $payload + [
                'settings' => [LogbookCompletionPolicy::HOLIDAYS => $calendar],
            ])->assertSessionHasNoErrors()->assertSessionHas('success');
            $this->assertSame($calendar, app(SystemSettings::class)->get(LogbookCompletionPolicy::HOLIDAYS));
        }
    }

    private function sqlPriority(Application $application): int
    {
        $bindings = [];
        $sql = Application::actionPrioritySql($bindings);

        return (int) Application::query()->whereKey($application->id)->selectRaw($sql.' AS tier', $bindings)->firstOrFail()->tier;
    }

    public function test_csv_export_respects_the_student_scope_and_admin_filters(): void
    {
        $this->placement->logbooks()->create([
            'date' => today(), 'activity' => '=uji ekspor, harian', 'status' => 'approved',
        ]);

        $studentCsv = $this->actingAs($this->student)
            ->get(route('student.logbook.index', ['export' => 'csv']))
            ->assertOk()->streamedContent();
        $this->assertStringContainsString("'=uji ekspor, harian", $studentCsv);

        $adminCsv = $this->actingAs($this->superAdmin)
            ->get(route('admin.logbooks.index', ['export' => 'csv', 'unit_id' => $this->unit->id]))
            ->assertOk()->streamedContent();
        $this->assertStringContainsString("'=uji ekspor, harian", $adminCsv);

        $otherAgency = AgencyProfile::create(['agency_name' => 'Instansi lain', 'quota' => 1]);
        $otherAdmin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $otherAgency->id]);
        $otherCsv = $this->actingAs($otherAdmin)
            ->get(route('admin.logbooks.index', ['export' => 'csv', 'placement_id' => $this->placement->id]))
            ->assertOk()->streamedContent();
        $this->assertStringNotContainsString('uji ekspor', $otherCsv);
    }

    public function test_student_without_logbook_cannot_complete_internship(): void
    {
        $app = $this->application->fresh();

        $this->assertTrue($app->has_approved_report);
        $this->assertTrue($app->has_complete_evaluation);
        $this->assertFalse($app->has_filled_logbook);
        $this->assertFalse($app->can_complete);
    }

    /**
     * 2. syncCompletionStatus menolak menyelesaikan magang jika logbook kosong
     */
    public function test_sync_completion_status_fails_if_logbook_empty(): void
    {
        $this->assertFalse($this->placement->syncCompletionStatus());

        $this->application->refresh();
        $this->assertEquals(ApplicationStatus::ACTIVE, $this->application->status);
    }

    /**
     * 3. Admin diblokir jika mencoba meluluskan mahasiswa yang belum mengisi logbook
     */
    public function test_admin_cannot_mark_application_completed_if_logbook_empty(): void
    {
        $response = $this->actingAs($this->superAdmin)->put(
            route('admin.applications.updateStatus', $this->application->id),
            [
                'status' => 'completed',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Logbook aktivitas magang belum pernah diisi', session('error'));

        $this->application->refresh();
        $this->assertNotEquals(ApplicationStatus::COMPLETED, $this->application->status);
    }

    /**
     * 4. Mahasiswa tanpa logbook diblokir dari akses E-Sertifikat
     */
    public function test_student_without_logbook_cannot_access_certificate(): void
    {
        $response = $this->actingAs($this->student)->get(
            route('student.certificate.show', $this->placement->id)
        );

        // Status masih ACTIVE (karena belum lulus), menghasilkan 403
        $response->assertStatus(403);
    }

    /**
     * 5. Setelah mahasiswa mengisi logbook, kelulusan berhasil diproses
     */
    public function test_student_can_graduate_after_filling_logbook(): void
    {
        // Mahasiswa mengisi logbook kegiatan harian
        $logbook = Logbook::create([
            'placement_id' => $this->placement->id,
            'date' => Carbon::now()->subDays(5)->toDateString(),
            'activity' => 'Melakukan perancangan modul database dan backend Laravel',
            'status' => 'approved',
        ]);

        $app = $this->application->fresh();
        $this->assertTrue($app->has_filled_logbook);
        $this->assertTrue($app->can_complete);

        // syncCompletionStatus sekarang berhasil
        $this->assertTrue($this->placement->syncCompletionStatus());

        $app->refresh();
        $this->assertEquals(ApplicationStatus::COMPLETED, $app->status);

        // Lulus saja belum cukup: sertifikat baru terbuka setelah diterbitkan Admin dan disahkan Atasan
        $url = route('student.certificate.show', $this->placement->id);
        $this->actingAs($this->student)->get($url)
            ->assertForbidden()
            ->assertSee('belum diterbitkan oleh Admin Dinas');

        $certificate = Certificate::create([
            'placement_id' => $this->placement->id,
            'certificate_number' => 'SERT/0001/UJI/2026',
            'file_path' => 'certificates/uji.pdf',
            'approval_status' => 'waiting_approval',
            'issued_at' => now()->toDateString(),
        ]);
        $this->actingAs($this->student)->get($url)->assertForbidden()->assertSee('proses pengesahan');

        $certificate->update(['approval_status' => 'approved']);
        $this->actingAs($this->student)->get($url)->assertOk();
    }

    /**
     * 6. Admin dapat meluluskan mahasiswa secara manual setelah logbook terisi
     */
    public function test_admin_can_mark_completed_after_logbook_filled(): void
    {
        Logbook::create([
            'placement_id' => $this->placement->id,
            'date' => Carbon::now()->subDays(2)->toDateString(),
            'activity' => 'Implementasi fitur verifikasi dan testing aplikasi',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->superAdmin)->put(
            route('admin.applications.updateStatus', $this->application->id),
            [
                'status' => 'completed',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->application->refresh();
        $this->assertEquals(ApplicationStatus::COMPLETED, $this->application->status);
    }

    /**
     * 7. Flaw A: syncCompletionStatus menolak menyelesaikan magang sebelum masa magang berakhir (end_date in future)
     */
    public function test_student_cannot_graduate_prematurely_while_internship_is_still_ongoing(): void
    {
        // Set end_date 2 minggu ke depan
        $this->application->update([
            'end_date' => Carbon::now()->addWeeks(2)->toDateString(),
            'status' => ApplicationStatus::ACTIVE,
        ]);

        // Mahasiswa mengisi logbook
        Logbook::create([
            'placement_id' => $this->placement->id,
            'date' => Carbon::now()->toDateString(),
            'activity' => 'Mengerjakan tugas harian magang',
            'status' => 'approved',
        ]);

        // syncCompletionStatus otomatis harus menolak kelulusan dini (return false)
        $this->assertFalse($this->placement->syncCompletionStatus());
        $this->assertEquals(ApplicationStatus::ACTIVE, $this->application->fresh()->status);

        // Jika secara eksplisit diizinkan kelulusan dini ($allowEarlyCompletion = true)
        $this->assertTrue($this->placement->syncCompletionStatus(allowEarlyCompletion: true));
        $this->assertEquals(ApplicationStatus::COMPLETED, $this->application->fresh()->status);
    }
}
