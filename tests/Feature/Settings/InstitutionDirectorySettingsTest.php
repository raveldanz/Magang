<?php

namespace Tests\Feature\Settings;

use App\Console\Commands\SyncExternalInstitutions;
use App\Models\InstitutionSyncRun;
use App\Models\User;
use App\Services\Directory\CollegeDirectoryClient;
use App\Services\Directory\SchoolDirectoryClient;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstitutionDirectorySettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Http::preventStrayRequests();
        config([
            'services.school_directory.base_url' => 'https://school.test',
            'services.school_directory.enabled' => true,
            'services.college_directory.base_url' => 'https://college.test',
            'services.college_directory.enabled' => true,
        ]);
        $this->admin = User::factory()->create(['role' => 'super_admin']);
    }

    public function test_disabled_source_skips_scheduler_command_and_manual_queue(): void
    {
        Queue::fake();
        Http::fake();
        app(SystemSettings::class)->save(['institusi.sekolah.aktif' => false], $this->admin);

        $this->assertFalse(SyncExternalInstitutions::isDue(kind: 'school'));
        $this->assertTrue(SyncExternalInstitutions::isDue(kind: 'college'));
        $this->artisan('institutions:sync-external', ['--kind' => 'school'])->assertSuccessful();
        $this->actingAs($this->admin)->post(route('admin.universities.sync.start'), ['kind' => 'school'])
            ->assertSessionHas('error');

        Http::assertNothingSent();
        Queue::assertNothingPushed();
        $this->assertDatabaseCount('institution_sync_runs', 0);
    }

    public function test_intervals_use_last_full_sync_of_each_source_and_include_due_date(): void
    {
        $this->freezeSecond();
        foreach (['school', 'college'] as $kind) {
            Storage::disk('local')->put(SyncExternalInstitutions::stampFile($kind), now()->toIso8601String());
        }
        app(SystemSettings::class)->save([
            'institusi.sekolah.interval_hari' => 2,
            'institusi.kampus.interval_hari' => 4,
        ], $this->admin);

        $this->travel(2)->days();
        $this->assertTrue(SyncExternalInstitutions::isDue(kind: 'school'));
        $this->assertFalse(SyncExternalInstitutions::isDue(kind: 'college'));
        $this->travel(2)->days();
        $this->assertTrue(SyncExternalInstitutions::isDue(kind: 'college'));
    }

    public function test_configured_timeouts_reach_school_and_bulk_college_http_requests(): void
    {
        app(SystemSettings::class)->save([
            'institusi.sekolah.timeout' => 6,
            'institusi.kampus.timeout_sinkron' => 16,
        ], $this->admin);
        $timeouts = [];
        Http::fake(function (Request $request, array $options) use (&$timeouts) {
            $timeouts[] = $options['timeout'];

            return str_starts_with($request->url(), 'https://school.test')
                ? Http::response(['status' => 'success', 'dataSekolah' => [], 'total_data' => 0])
                : Http::response(['data' => [], 'recordsFiltered' => 0]);
        });

        $this->assertNotNull(app(SchoolDirectoryClient::class)->page('SMA', 1));
        $this->assertSame([], app(CollegeDirectoryClient::class)->all());
        $this->assertEquals([6, 16], $timeouts);
    }

    public function test_connection_probes_check_one_row_without_changing_local_data(): void
    {
        Queue::fake();
        Http::fake([
            'school.test/*' => Http::response(['status' => 'success', 'dataSekolah' => [['npsn' => '90000001', 'sekolah' => 'SMK Uji']], 'total_data' => 20]),
            'college.test/*' => Http::response(['data' => [['npsn' => '123', 'nama_pt' => 'Kampus Uji']], 'recordsFiltered' => 20]),
        ]);
        foreach (['school', 'college'] as $source) {
            $this->actingAs($this->admin)->post(route('admin.system_settings.institutions.probe', ['source' => $source]))
                ->assertRedirect()->assertSessionHas('institution_probe.source', $source)
                ->assertSessionHas('institution_probe.status', 'connected');
            $this->assertNull(SyncExternalInstitutions::lastFullSync($source));
        }
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $r) => str_starts_with($r->url(), 'https://school.test/sekolah/SMA?') && (int) $r['perPage'] === 1);
        Http::assertSent(fn (Request $r) => str_starts_with($r->url(), 'https://college.test/dashboard/kelembagaan?') && (int) $r['length'] === 1);
        $this->assertDatabaseCount('institution_sync_runs', 0);
        $this->assertDatabaseCount('institution_change_proposals', 0);
        $this->assertDatabaseCount('universities', 0);
        Queue::assertNothingPushed();
    }

    public function test_probe_rejects_unauthorized_role_unknown_source_and_disabled_source(): void
    {
        Http::fake();
        $school = route('admin.system_settings.institutions.probe', ['source' => 'school']);
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))->post($school)->assertForbidden();
        $this->actingAs($this->admin)->post(route('admin.system_settings.institutions.probe', ['source' => 'lain']))->assertNotFound();
        app(SystemSettings::class)->save(['institusi.sekolah.aktif' => false], $this->admin);
        $this->actingAs($this->admin)->post($school)->assertSessionHas('institution_probe.status', 'disabled');
        Http::assertNothingSent();
    }

    public function test_malformed_provider_responses_report_failed_connection(): void
    {
        Http::fake(fn () => Http::response(['error' => 'invalid data']));
        foreach (['school', 'college'] as $source) {
            $this->actingAs($this->admin)->post(route('admin.system_settings.institutions.probe', ['source' => $source]))
                ->assertSessionHas('institution_probe.status', 'failed');
        }
        $this->assertDatabaseCount('institution_sync_runs', 0);
    }

    public function test_page_lists_latest_completed_attempt_by_source_without_contacting_directories(): void
    {
        Http::fake();
        foreach ([
            ['school', 'success', '2026-10-01 08:00:00'],
            ['college', 'success', '2026-10-02 08:00:00'],
            ['school', 'failed', '2026-10-03 08:00:00'],
            ['school', 'running', null],
        ] as [$kind, $status, $finished]) {
            InstitutionSyncRun::create([
                'kind' => $kind, 'trigger' => 'manual', 'status' => $status,
                'forms' => [], 'per_page' => 100, 'finished_at' => $finished,
            ]);
        }
        $this->actingAs($this->admin)->get('/admin/pengaturan-sistem/data-institusi')->assertOk()
            ->assertSeeInOrder(['Direktori Sekolah', '03/10/2026', '(gagal)', 'Direktori Kampus', '02/10/2026', '(berhasil)'])
            ->assertDontSee('01/10/2026');
        Http::assertNothingSent();
    }
}
