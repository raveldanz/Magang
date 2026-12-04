<?php

namespace Tests\Feature\Settings;

use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Settings\SettingsTransfer;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RegistrationPeriodSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_save_and_transfer_independent_periods(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        $this->get('/admin/pengaturan-sistem/pendaftaran/periode')->assertOk()
            ->assertSee('type="date"', false)->assertSee('Periode pengajuan magang')->assertSee('Periode pendaftaran akun');
        $input = [
            'pendaftaran.pengajuan.mode' => 'terjadwal',
            'pendaftaran.pengajuan.mulai' => '2027-03-01',
            'pendaftaran.pengajuan.selesai' => '2027-03-01',
            'pendaftaran.akun.mode' => 'tutup',
        ];
        $transfer = app(SettingsTransfer::class);
        $payload = $transfer->export();
        $payload['pengaturan'] = $input;
        $file = UploadedFile::fake()->createWithContent('periode.json', json_encode($payload));
        $this->post(route('admin.system_settings.import'), ['berkas' => $file])->assertOk()->assertSee('2027-03-01');
        $this->post(route('admin.system_settings.store'), ['settings' => $input, 'berlaku' => 'sekarang'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertEquals($input, $transfer->export()['pengaturan']);
    }

    public function test_incomplete_or_reversed_period_and_invalid_calendar_date_are_rejected_atomically(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($user);
        $save = fn ($dates) => $this->post(route('admin.system_settings.store'), [
            'settings' => ['pendaftaran.akun.mode' => 'terjadwal'] + $dates,
            'berlaku' => 'sekarang',
        ]);
        $save([])->assertSessionHasErrors(['settings.pendaftaran.akun.mulai', 'settings.pendaftaran.akun.selesai']);
        $save(['pendaftaran.akun.mulai' => '2027-05-02', 'pendaftaran.akun.selesai' => '2027-05-01'])
            ->assertSessionHasErrors('settings.pendaftaran.akun.selesai');
        $save(['pendaftaran.akun.mulai' => '2027-02-29'])->assertSessionHasErrors('settings.pendaftaran.akun.mulai');
        $this->assertSame(0, SystemSettingRevision::count());
    }

    public function test_future_scheduled_mode_cannot_lose_a_required_date_through_cancellation(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);
        $settings = app(SystemSettings::class);
        $day = now()->addDays(2);
        $dates = $settings->save([
            'pendaftaran.akun.mulai' => $day->toDateString(),
            'pendaftaran.akun.selesai' => $day->toDateString(),
        ], $user, $day);
        $settings->save(['pendaftaran.akun.mode' => 'terjadwal'], $user, $day);
        try {
            $settings->cancel($dates->first(), $user);
            $this->fail('Pembatalan tanggal mulai seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('settings.pendaftaran.akun.mulai', $exception->errors());
        }
        $this->assertNull($dates->first()->refresh()->cancelled_at);
    }
}
