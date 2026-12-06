<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\User;
use App\Services\PrivateDocumentStorage;
use App\Services\Settings\SystemSettings;
use App\Support\LogbookSubmissionPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LogbookSubmissionSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private User $admin;

    private Placement $placement;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(today()->addHours(10));
        Storage::fake('local');
        Storage::fake('public');

        $this->admin = User::factory()->create(['role' => 'super_admin']);
        $this->student = User::factory()->create(['role' => 'mahasiswa']);
        $agency = AgencyProfile::create(['agency_name' => 'Instansi Uji Logbook']);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Uji Logbook', 'quota' => 5]);
        $application = Application::create([
            'user_id' => $this->student->id,
            'unit_id' => $unit->id,
            'status' => 'active',
            'start_date' => today()->subDays(10)->toDateString(),
            'end_date' => today()->addDays(10)->toDateString(),
        ]);
        $this->placement = Placement::create(['application_id' => $application->id]);
    }

    public function test_default_allows_an_older_entry_without_an_attachment(): void
    {
        $date = today()->subDays(8)->toDateString();
        $this->actingAs($this->student)->post(route('student.logbook.store'), $this->entry($date))
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertDatabaseHas('logbooks', ['placement_id' => $this->placement->id, 'date' => $date, 'attachment' => null]);
    }

    public function test_admin_settings_limit_new_dates_and_require_attachments(): void
    {
        $this->actingAs($this->admin)->post(route('admin.system_settings.store'), [
            'kategori' => 'laporan',
            'bagian' => 'logbook',
            'berlaku' => 'sekarang',
            'settings' => [LogbookSubmissionPolicy::BACKDATE_KEY => 2, LogbookSubmissionPolicy::ATTACHMENT_KEY => true],
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $cutoff = today()->subDays(2)->toDateString();
        $this->actingAs($this->student)->get(route('student.logbook.create'))->assertOk()
            ->assertSee('Lampiran (Wajib)')->assertSee('min="'.$cutoff.'"', false);

        $this->post(route('student.logbook.store'), $this->entry(today()->subDays(3)->toDateString()))
            ->assertSessionHasErrors(['date', 'attachment']);
        $this->assertDatabaseCount('logbooks', 0);

        $this->post(route('student.logbook.store'), $this->entry($cutoff) + [
            'attachment' => UploadedFile::fake()->create('bukti.pdf', 10, 'application/pdf'),
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        $logbook = $this->placement->logbooks()->sole();
        $this->assertSame($cutoff, $logbook->date);
        $this->assertStringStartsWith(PrivateDocumentStorage::LOGBOOK_DIR.'/', $logbook->attachment);
        Storage::disk('local')->assertExists($logbook->attachment);
    }

    public function test_revision_can_keep_an_old_date_and_existing_legacy_attachment(): void
    {
        $savedDate = today()->subDays(7)->toDateString();
        $attachment = 'logbooks/bukti-lama.pdf';
        Storage::disk('public')->put($attachment, 'Bukti kegiatan lama');
        $logbook = $this->rejectedEntry($savedDate, $attachment);
        app(SystemSettings::class)->save(
            [LogbookSubmissionPolicy::BACKDATE_KEY => 0, LogbookSubmissionPolicy::ATTACHMENT_KEY => true],
            $this->admin,
        );

        $route = route('student.logbook.update', $logbook);
        $this->actingAs($this->student)->get(route('student.logbook.edit', $logbook))->assertOk()
            ->assertSeeText('Anda dapat mempertahankan tanggal ini')
            ->assertSee('aria-required="false"', false);
        $this->put($route, $this->entry(today()->subDays(1)->toDateString()))->assertSessionHasErrors('date');
        $this->put($route, $this->entry($savedDate))->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertDatabaseHas('logbooks', ['id' => $logbook->id, 'date' => $savedDate, 'attachment' => $attachment, 'status' => 'pending']);
        Storage::disk('public')->assertExists($attachment);
    }

    public function test_revision_requires_a_replacement_when_a_recorded_attachment_is_missing(): void
    {
        $savedDate = today()->subDays(3)->toDateString();
        $logbook = $this->rejectedEntry($savedDate, 'logbooks/berkas-hilang.pdf');
        app(SystemSettings::class)->save([LogbookSubmissionPolicy::ATTACHMENT_KEY => true], $this->admin);

        $route = route('student.logbook.update', $logbook);
        $this->actingAs($this->student)->put($route, $this->entry($savedDate))->assertSessionHasErrors('attachment');
        $this->assertSame('rejected', $logbook->fresh()->status);

        $this->put($route, $this->entry($savedDate) + [
            'attachment' => UploadedFile::fake()->create('bukti-revisi.pdf', 10, 'application/pdf'),
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        Storage::disk('local')->assertExists($logbook->fresh()->attachment);
        $this->assertSame('pending', $logbook->fresh()->status);
    }

    private function rejectedEntry(string $date, string $attachment): Logbook
    {
        return $this->placement->logbooks()->create($this->entry($date) + ['attachment' => $attachment, 'status' => 'rejected']);
    }

    /** @return array{date: string, activity: string} */
    private function entry(string $date): array
    {
        return ['date' => $date, 'activity' => 'Mengerjakan tugas logbook harian.'];
    }
}
