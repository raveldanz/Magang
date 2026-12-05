<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DurationSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_duration_settings_link_to_unit_management_and_validate_the_effective_range(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->get('/admin/pengaturan-sistem/pendaftaran/bidang-durasi')
            ->assertOk()->assertSee(route('admin.units.index'))->assertSee('Durasi magang minimal');
        $service = app(SystemSettings::class);
        $service->save(['pendaftaran.durasi.maks_bulan' => 3], $admin, now()->addWeek());
        try {
            $service->save(['pendaftaran.durasi.min_bulan' => 4], $admin);
            $this->fail('Rentang pada jadwal mendatang terbalik.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('settings.pendaftaran.durasi.maks_bulan', $exception->errors());
        }
        $this->assertSame(1, $service->get('pendaftaran.durasi.min_bulan'));
        $service->save(['pendaftaran.durasi.min_bulan' => 3, 'pendaftaran.durasi.maks_bulan' => 3], $admin);
        $this->assertSame(3, $service->get('pendaftaran.durasi.maks_bulan'));
    }
}
