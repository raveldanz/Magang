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
        app(SystemSettings::class)->save($values, User::factory()->create(['role' => 'super_admin']));
    }

    private function waitingApplication(?string $letterNumber = null, ?int $groupId = null): Application
    {
        $unit = $this->unit ??= $this->makeAgencyUnit();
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

    public function test_mode_manual_tidak_mengisi_nomor(): void
    {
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

        $leader = $this->waitingApplication();
        $group = InternshipGroup::create([
            'code' => 'GRP-NOMOR', 'name' => 'Kelompok Contoh', 'leader_user_id' => $leader->user_id,
            'unit_id' => $leader->unit_id, 'start_date' => '2027-03-01', 'end_date' => '2027-04-30', 'status' => 'waiting_approval',
        ]);
        $leader->update(['group_id' => $group->id, 'role_in_group' => 'leader']);
        $member = $this->waitingApplication(null, $group->id);

        $this->accept($leader);

        $this->assertSame('500.12.2/001/436.7.14/2026', $leader->fresh()->letter_number);
        $this->assertSame('500.12.2/001/436.7.14/2026', $group->fresh()->letter_number);
        $this->assertSame(1, (int) \DB::table('document_counters')->value('last_number'));

        $this->accept($member);
        $this->assertSame('500.12.2/001/436.7.14/2026', $member->fresh()->letter_number);
        $this->assertSame(1, (int) \DB::table('document_counters')->value('last_number'));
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
