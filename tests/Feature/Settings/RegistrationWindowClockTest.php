<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\RegistrationWindow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RegistrationWindowClockTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_day_window_uses_jakarta_midnight_for_both_boundaries(): void
    {
        app(SystemSettings::class)->save([
            'pendaftaran.pengajuan.mode' => 'terjadwal',
            'pendaftaran.pengajuan.mulai' => '2027-01-01',
            'pendaftaran.pengajuan.selesai' => '2027-01-01',
        ], User::factory()->create(['role' => 'super_admin']));

        foreach ([
            '2026-12-31 16:59:59' => false,
            '2026-12-31 17:00:00' => true,
            '2027-01-01 16:59:59' => true,
            '2027-01-01 17:00:00' => false,
        ] as $utc => $open) {
            $this->travelTo(Carbon::parse($utc, 'UTC'));
            $this->assertSame($open, RegistrationWindow::isOpen('pengajuan'), $utc);
            $this->assertTrue(RegistrationWindow::isOpen('akun'));
        }
    }
}
