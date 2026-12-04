<?php

namespace Tests\Feature\Settings;

use App\Models\SystemSetting;
use App\Services\Settings\SystemSettings;
use App\Settings\SettingRegistry;
use App\Support\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SystemSettingsReadTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanpa_baris_tersimpan_semua_nilai_sama_dengan_bawaan(): void
    {
        $registry = app(SettingRegistry::class);
        $service = app(SystemSettings::class);

        $this->assertSame($registry->defaults(), $service->all());

        foreach ($registry->defaults() as $key => $default) {
            $this->assertSame($default, $service->get($key));
            $this->assertTrue($service->isDefault($key));
        }
    }

    public function test_nilai_tersimpan_dipakai(): void
    {
        SystemSetting::create(['key' => 'dokumen.kertas', 'value' => 'F4']);

        $service = app(SystemSettings::class);

        $this->assertSame('F4', $service->get('dokumen.kertas'));
        $this->assertFalse($service->isDefault('dokumen.kertas'));
        $this->assertSame('F4', $service->stored()['dokumen.kertas']);
    }

    public function test_nilai_tersimpan_rusak_jatuh_ke_bawaan(): void
    {
        SystemSetting::create(['key' => 'dokumen.sertifikat.tampil_transkrip', 'value' => 'xyz']);

        $service = app(SystemSettings::class);

        $this->assertTrue($service->get('dokumen.sertifikat.tampil_transkrip'));
        $this->assertTrue($service->isDefault('dokumen.sertifikat.tampil_transkrip'));
    }

    public function test_tabel_belum_ada_tetap_mengembalikan_bawaan(): void
    {
        Schema::drop('system_settings');

        $this->assertSame('A4', Setting::get('dokumen.kertas'));

        $service = app(SystemSettings::class);
        $this->assertFalse($service->available());
        $this->assertSame('A4', $service->get('dokumen.kertas'));
    }

    public function test_instans_baru_membaca_nilai_terbaru_setelah_flush(): void
    {
        $service = app(SystemSettings::class);
        $this->assertSame('A4', $service->get('dokumen.kertas'));

        SystemSetting::create(['key' => 'dokumen.kertas', 'value' => 'F4']);
        $service->flush();

        $fresh = new SystemSettings(app(SettingRegistry::class));
        $this->assertSame('F4', $fresh->get('dokumen.kertas'));
    }
}
