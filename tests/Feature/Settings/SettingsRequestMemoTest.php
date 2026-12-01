<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\EvaluationPolicy;
use App\Support\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Pembacaan pengaturan berulang dalam satu permintaan (misalnya kebijakan nilai per baris
 * penempatan) tidak boleh menanyai penyimpanan cache berulang kali. Penyimpanan cache bawaan
 * di server adalah tabel database, jadi setiap tanya ke cache sama dengan satu kueri SQL.
 */
class SettingsRequestMemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.default' => 'database']);
        $this->app->forgetScopedInstances();
    }

    public function test_bacaan_berulang_tidak_menambah_kueri(): void
    {
        Setting::get('alur.dpl_menilai');

        DB::flushQueryLog();
        DB::enableQueryLog();

        for ($i = 0; $i < 50; $i++) {
            EvaluationPolicy::dplEnabled();
            EvaluationPolicy::for(null, null);
        }

        $this->assertCount(0, DB::getQueryLog());
    }

    public function test_simpan_langsung_terbaca_dalam_permintaan_yang_sama(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);
        $service = app(SystemSettings::class);

        $this->assertTrue(EvaluationPolicy::dplEnabled());

        $service->save(['alur.dpl_menilai' => false], $user);

        $this->assertFalse(EvaluationPolicy::dplEnabled());
        $this->assertSame('global', EvaluationPolicy::for(null, null)->source);
    }
}
