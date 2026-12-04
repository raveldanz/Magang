<?php

namespace Tests\Feature\Settings;

use App\Models\Application;
use App\Models\InternshipGroup;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Documents\LetterNumberAllocator;
use App\Services\Settings\SystemSettings;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

class LetterNumberTest extends TestCase
{
    use DocumentFixtures, RefreshDatabase;

    private ?Unit $unit = null;

    private ?University $univ = null;

    private int $seq = 0;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function setMode(string $mode, ?string $pola = null): void
    {
        $values = ['dokumen.nomor_surat.mode' => $mode];
        if ($pola !== null) {
            $values['dokumen.nomor_surat.pola'] = $pola;
        }
        app(SystemSettings::class)->save($values, $this->superAdmin());
    }

    private function superAdmin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    private function waitingApplication(?string $letterNumber = null, ?int $groupId = null): Application
    {
        $unit = $this->unit ??= $this->makeAgencyUnit();
        config(['app.certificate_issuer_agency_id' => $unit->agency_profile_id]);
        $univ = $this->univ ??= University::create(['name' => 'Universitas Contoh', 'evaluation_scheme' => 'mentor_only']);
        $n = ++$this->seq;
        $student = $this->makeStudent($univ, 'Peserta Contoh '.$n, str_pad((string) $n, 10, '0', STR_PAD_LEFT), "peserta.{$n}@example.test");

        return Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => 'waiting_approval',
            'start_date' => '2027-03-01',
            'end_date' => '2027-04-30',
            'letter_number' => $letterNumber,
            'group_id' => $groupId,
        ]);
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function accept(Application $app, array $extra = []): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->put(route('admin.applications.updateStatus', $app->id), array_merge([
            'status' => 'accepted',
        ], $extra))->assertSessionHas('success');
    }

    private function groupWithMembers(): array
    {
        $leader = $this->waitingApplication();
        $group = InternshipGroup::create([
            'code' => 'GRP-NOMOR', 'name' => 'Kelompok Contoh', 'leader_user_id' => $leader->user_id,
            'unit_id' => $leader->unit_id, 'start_date' => '2027-03-01', 'end_date' => '2027-04-30', 'status' => 'waiting_approval',
        ]);
        $leader->update(['group_id' => $group->id, 'role_in_group' => 'leader']);

        return [$group, $leader, $this->waitingApplication(null, $group->id)];
    }

    private function supervisorFor(Application $application): User
    {
        return User::factory()->create([
            'role' => 'supervisor',
            'agency_profile_id' => $application->unit->agency_profile_id,
        ]);
    }

    public function test_mode_manual_tidak_mengisi_nomor(): void
    {
        $this->setMode('manual');
        $app = $this->waitingApplication();

        $this->accept($app);

        $this->assertStringStartsWith('500.12.1/', $app->fresh()->letter_number);
        $this->assertDatabaseCount('document_counters', 0);
    }

    public function test_mode_otomatis_mengisi_nomor_berurutan_per_tahun(): void
    {
        $this->setMode('otomatis');
        $allocator = app(LetterNumberAllocator::class);

        $this->assertSame('500.12.2/001/436.7.14/2026', $allocator->next(Carbon::parse('2026-12-01')));
        $this->assertSame('500.12.2/002/436.7.14/2026', $allocator->next(Carbon::parse('2026-12-02')));
        $this->assertSame('500.12.2/001/436.7.14/2027', $allocator->next(Carbon::parse('2027-01-02')));

        Carbon::setTestNow(Carbon::parse('2026-12-05 10:00:00'));
        $first = $this->waitingApplication();
        $second = $this->waitingApplication();
        $this->accept($first);
        $this->accept($second);

        $this->assertSame('500.12.2/003/436.7.14/2026', $first->fresh()->letter_number);
        $this->assertSame('500.12.2/004/436.7.14/2026', $second->fresh()->letter_number);
    }

    public function test_surat_kelompok_memakai_satu_nomor_untuk_semua_anggota(): void
    {
        $this->setMode('otomatis');
        Carbon::setTestNow(Carbon::parse('2026-12-05 10:00:00'));

        [$group, $leader, $member] = $this->groupWithMembers();

        $this->accept($leader);

        $this->assertSame('500.12.2/001/436.7.14/2026', $leader->fresh()->letter_number);
        $this->assertSame('500.12.2/001/436.7.14/2026', $group->fresh()->letter_number);
        $this->assertSame(1, (int) \DB::table('document_counters')->value('last_number'));

        $this->accept($member);
        $this->assertSame('500.12.2/001/436.7.14/2026', $member->fresh()->letter_number);
        $this->assertSame(1, (int) \DB::table('document_counters')->value('last_number'));
    }

    public function test_massal_dispusip_otomatis_menggunakan_satu_urutan_per_surat_kelompok(): void
    {
        $this->setMode('otomatis_dispusip');
        $this->travelTo(Carbon::parse('2026-12-04'));
        [$group, $leader, $member] = $this->groupWithMembers();
        $next = $this->waitingApplication();
        $this->actingAs($this->superAdmin())->post(route('admin.applications.bulk_update'), [
            'application_ids' => [$leader->id, $member->id, $next->id],
            'bulk_action' => 'accepted',
        ])->assertSessionHas('success');
        $this->assertSame('400.14.5.4/001/436.7.17/2026', $group->fresh()->letter_number);
        $this->assertSame($group->fresh()->letter_number, $leader->fresh()->letter_number);
        $this->assertSame($group->fresh()->letter_number, $member->fresh()->letter_number);
        $this->assertSame('400.14.5.4/002/436.7.17/2026', $next->fresh()->letter_number);
    }

    public function test_nomor_yang_diketik_admin_tidak_ditimpa(): void
    {
        $this->setMode('otomatis');

        $app = $this->waitingApplication();
        $this->accept($app, ['letter_number' => '123/KHUSUS/2026']);
        $this->assertSame('123/KHUSUS/2026', $app->fresh()->letter_number);

        $dengan = $this->waitingApplication('777/LAMA/2026');
        $this->accept($dengan);
        $this->assertSame('777/LAMA/2026', $dengan->fresh()->letter_number);

        $this->assertDatabaseCount('document_counters', 0);
    }

    public function test_mode_otomatis_di_aksi_massal_memakai_satu_urutan_per_surat(): void
    {
        $this->setMode('otomatis');
        $this->travelTo(Carbon::parse('2026-12-04'));
        [$group, $leader, $member] = $this->groupWithMembers();
        $individual = $this->waitingApplication();
        $this->actingAs($this->superAdmin())->post(route('admin.applications.bulk_update'), [
            'application_ids' => [$leader->id, $member->id, $individual->id],
            'bulk_action' => 'accepted',
        ])->assertSessionHas('success');

        $this->assertSame('500.12.2/001/436.7.14/2026', $group->fresh()->letter_number);
        $this->assertSame($group->fresh()->letter_number, $leader->fresh()->letter_number);
        $this->assertSame($group->fresh()->letter_number, $member->fresh()->letter_number);
        $this->assertSame('500.12.2/002/436.7.14/2026', $individual->fresh()->letter_number);
    }

    public function test_mode_otomatis_di_aksi_kelompok_dan_acc_atasan(): void
    {
        $this->setMode('otomatis');
        $this->travelTo(Carbon::parse('2026-12-04'));
        [$group, $leader, $member] = $this->groupWithMembers();
        $this->actingAs($this->superAdmin())->put(route('admin.groups.update_status', $group->id), [
            'status' => 'waiting_approval',
        ])->assertSessionHas('success');

        $this->assertSame('500.12.2/001/436.7.14/2026', $group->fresh()->letter_number);
        $this->actingAs($this->supervisorFor($leader))->post(route('supervisor.applications.approve', $leader->id))
            ->assertSessionHas('success');
        $this->assertSame($group->fresh()->letter_number, $member->fresh()->letter_number);
        $this->assertSame(1, (int) \DB::table('document_counters')->value('last_number'));

        $individual = $this->waitingApplication();
        $individual->update(['letter_date' => '2027-01-02']);
        $this->post(route('supervisor.applications.approve', $individual->id))->assertSessionHas('success');
        $this->assertSame('500.12.2/001/436.7.14/2027', $individual->fresh()->letter_number);
    }

    public function test_nomor_dispusip_memakai_urutan_manual_dan_tahun_tanggal_terbit(): void
    {
        $this->setMode('manual_dispusip');
        $application = $this->waitingApplication();
        $this->actingAs($this->superAdmin())->get(route('admin.applications.show', $application->id))
            ->assertOk()->assertSee('400.14.5.4/')->assertSee('/436.7.17/');

        $this->accept($application, ['letter_sequence' => '0042', 'letter_date' => '2027-01-03']);
        $this->assertSame('400.14.5.4/0042/436.7.17/2027', $application->fresh()->letter_number);
        $this->assertSame('2027-01-03', $application->fresh()->letter_date);
        $this->get(route('admin.applications.letter', $application->id))
            ->assertOk()->assertSee('400.14.5.4/0042/436.7.17/2027');

        $this->travelTo(Carbon::parse('2026-12-04 10:00:00'));
        $withoutDate = $this->waitingApplication();
        $this->accept($withoutDate, ['letter_sequence' => '0043']);
        $this->assertSame('400.14.5.4/0043/436.7.17/2026', $withoutDate->fresh()->letter_number);
        $this->assertSame('2026-12-04', $withoutDate->fresh()->letter_date);
        $this->assertDatabaseMissing('document_counters', ['key' => LetterNumberAllocator::COUNTER_KEY]);
    }

    public function test_register_melanjutkan_nomor_manual_dan_berulang_per_tahun(): void
    {
        $reserved = $this->waitingApplication();
        $this->assertTrue(app(LetterNumberAllocator::class)->usesDispusipFormat($reserved->unit->agency_profile_id));
        $this->accept($reserved, ['status' => 'waiting_approval', 'letter_sequence' => '0158', 'letter_date' => '2026-12-31']);
        $this->setMode('otomatis_dispusip');
        $next = $this->waitingApplication();
        $this->accept($next, ['letter_date' => '2026-12-31']);
        $this->assertSame('400.14.5.4/0159/436.7.17/2026', $next->fresh()->letter_number);
        $this->setMode('manual_dispusip');
        $manual = $this->waitingApplication();
        $this->actingAs($this->superAdmin())->put(route('admin.applications.updateStatus', $manual->id), [
            'status' => 'accepted', 'letter_sequence' => '159', 'letter_date' => '2026-12-31',
        ])->assertSessionHasErrors('letter_sequence');
        $this->accept($manual, ['letter_sequence' => '0168', 'letter_date' => '2026-12-31']);
        $this->setMode('otomatis_dispusip');
        $last = $this->waitingApplication();
        $this->accept($last, ['letter_date' => '2026-12-31']);
        $this->assertSame('400.14.5.4/0169/436.7.17/2026', $last->fresh()->letter_number);
        $newYear = $this->waitingApplication();
        $this->accept($newYear, ['letter_date' => '2027-01-01']);
        $this->assertSame('400.14.5.4/001/436.7.17/2027', $newYear->fresh()->letter_number);
    }

    public function test_admin_menyiapkan_nomor_pada_acc_pertama_dan_atasan_cukup_mengesahkan(): void
    {
        $this->setMode('manual_dispusip');
        $application = $this->waitingApplication();
        $application->update(['status' => 'pending']);
        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $application->unit->agency_profile_id]);
        $this->actingAs($admin)->put(route('admin.applications.updateStatus', $application->id), [
            'status' => 'accepted', 'letter_sequence' => '0027', 'letter_date' => '2027-01-04',
        ])->assertSessionHas('success');
        $this->assertSame('waiting_approval', $application->fresh()->statusValue());
        $number = '400.14.5.4/0027/436.7.17/2027';
        $this->actingAs($this->supervisorFor($application))->get(route('supervisor.applications.show', $application->id))
            ->assertOk()->assertSee($number)->assertDontSee('name="letter_sequence"', false);
        $this->post(route('supervisor.applications.approve', $application->id))->assertSessionHas('success');
        $this->assertSame($number, $application->fresh()->letter_number);
        $this->assertSame('2027-01-04', $application->fresh()->letter_date);
    }

    public function test_atasan_harus_mengisi_urutan_dispusip_dan_kelompok_berbagi_surat(): void
    {
        $this->setMode('manual_dispusip');
        [$group, $leader, $member] = $this->groupWithMembers();
        $provisional = ['letter_number' => '500.12.1/123/436.7.14/2025', 'letter_date' => '2025-12-10'];
        $group->update($provisional);
        $leader->update($provisional);
        $this->actingAs($this->supervisorFor($leader));
        $route = route('supervisor.applications.approve', $leader->id);
        $this->post($route)->assertSessionHasErrors('letter_sequence');
        $this->post($route, ['letter_sequence' => '12/34'])->assertSessionHasErrors('letter_sequence');
        $this->assertSame('waiting_approval', $leader->fresh()->statusValue());

        $this->post($route, ['letter_sequence' => '007', 'letter_date' => '2026-12-04'])
            ->assertSessionHas('success');
        $this->assertSame('400.14.5.4/007/436.7.17/2026', $group->fresh()->letter_number);
        $this->assertSame($group->fresh()->letter_number, $member->fresh()->letter_number);
        $this->assertSame('2026-12-04', $member->fresh()->letter_date);
        $token = $leader->fresh()->letter_token;

        $this->post($route, ['letter_sequence' => '008', 'letter_date' => '2027-01-01'])
            ->assertSessionHas('success');
        $this->assertSame('400.14.5.4/007/436.7.17/2026', $group->fresh()->letter_number);
        $this->assertSame('2026-12-04', $leader->fresh()->letter_date);
        $this->assertSame($token, $leader->fresh()->letter_token);
    }

    public function test_terbit_massal_dispusip_mengarahkan_ke_detail_untuk_urutan_baru(): void
    {
        $this->setMode('manual_dispusip');
        $application = $this->waitingApplication();
        $this->actingAs($this->superAdmin())->post(route('admin.applications.bulk_update'), [
            'application_ids' => [$application->id],
            'bulk_action' => 'accepted',
        ])->assertSessionHas('error');

        $this->assertSame('waiting_approval', $application->fresh()->statusValue());
        $this->assertNull($application->fresh()->letter_number);
    }

    public function test_pola_tanpa_number_ditolak(): void
    {
        $this->expectException(ValidationException::class);

        $this->setMode('otomatis', '500.12.2/XXX/{YEAR}');
    }

    public function test_pola_rusak_di_basis_data_memakai_pola_bawaan(): void
    {
        \DB::table('system_settings')->insert(['key' => 'dokumen.nomor_surat.pola', 'value' => json_encode('TANPA-NOMOR'), 'created_at' => now(), 'updated_at' => now()]);

        $this->assertStringStartsWith('500.12.2/001/', app(LetterNumberAllocator::class)->next(Carbon::parse('2026-12-01')));
    }
}
