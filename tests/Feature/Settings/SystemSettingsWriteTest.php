<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Settings\SettingRegistry;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SystemSettingsWriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_simpan_langsung_mengubah_nilai_dan_mencatat_revisi_serta_audit(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $revisions = $service->save(['dokumen.kertas' => 'F4'], $user);

        $this->assertCount(1, $revisions);
        $this->assertSame('F4', $service->get('dokumen.kertas'));

        $revision = $revisions->first();
        $this->assertSame('dokumen.kertas', $revision->key);
        $this->assertSame('A4', $revision->old_value);
        $this->assertSame('F4', $revision->new_value);
        $this->assertNotNull($revision->applied_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'SYSTEM_SETTING_UPDATE',
            'target_type' => 'SystemSetting',
        ]);
    }

    public function test_simpan_nilai_sama_dengan_bawaan_menghapus_baris(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.kertas' => 'F4'], $user);
        $this->assertDatabaseHas('system_settings', ['key' => 'dokumen.kertas']);

        $service->save(['dokumen.kertas' => 'A4'], $user);

        $this->assertSame('A4', $service->get('dokumen.kertas'));
        $this->assertDatabaseMissing('system_settings', ['key' => 'dokumen.kertas']);
    }

    public function test_nilai_tidak_lolos_aturan_ditolak(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        try {
            $service->save(['dokumen.kertas' => 'A5'], $user);
            $this->fail('Seharusnya melempar ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('settings.dokumen.kertas', $e->errors());
        }

        $this->assertSame('A4', $service->get('dokumen.kertas'));
    }

    public function test_simpan_ditolak_bila_sudah_diubah_orang_lain(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.kertas' => 'F4'], $user);

        try {
            $service->save(['dokumen.kertas' => 'A4'], $user, null, null, ['dokumen.kertas' => 'A4']);
            $this->fail('Seharusnya melempar ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('settings.dokumen.kertas', $e->errors());
        }

        $this->assertSame('F4', $service->get('dokumen.kertas'));
    }

    public function test_tanggal_berlaku_masa_lalu_ditolak(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $this->expectException(ValidationException::class);

        $service->save(['dokumen.kertas' => 'F4'], $user, Carbon::yesterday('Asia/Jakarta'));
    }

    public function test_tanggal_berlaku_hari_ini_langsung_berlaku(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $revisions = $service->save(['dokumen.kertas' => 'F4'], $user, Carbon::now('Asia/Jakarta'));

        $this->assertNotNull($revisions->first()->applied_at);
        $this->assertSame('F4', $service->get('dokumen.kertas'));
    }

    public function test_perubahan_terjadwal_belum_berlaku_lalu_berlaku_setelah_waktunya(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $future = Carbon::now('Asia/Jakarta')->addDays(3)->startOfDay();
        $revisions = $service->save(['dokumen.kertas' => 'F4'], $user, $future);

        $this->assertNull($revisions->first()->applied_at);
        $this->assertSame('A4', $service->get('dokumen.kertas'));

        Carbon::setTestNow($future->copy()->addMinute());

        $fresh = new SystemSettings(app(SettingRegistry::class));
        $this->assertSame('F4', $fresh->get('dokumen.kertas'));

        Carbon::setTestNow();
    }

    public function test_perintah_terjadwal_menerapkan_revisi_jatuh_tempo(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $future = Carbon::now('Asia/Jakarta')->addDays(2)->startOfDay();
        $service->save(['dokumen.kertas' => 'F4'], $user, $future);

        Carbon::setTestNow($future->copy()->addMinute());

        Artisan::call('settings:apply-scheduled');

        $this->assertSame('F4', $service->get('dokumen.kertas'));

        Carbon::setTestNow();
    }

    public function test_batal_jadwal_mencegah_penerapan(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $future = Carbon::now('Asia/Jakarta')->addDays(2)->startOfDay();
        $revisions = $service->save(['dokumen.kertas' => 'F4'], $user, $future);

        $service->cancel($revisions->first(), $user);

        Carbon::setTestNow($future->copy()->addMinute());

        $applied = $service->applyDue();

        $this->assertSame(0, $applied);
        $this->assertSame('A4', $service->get('dokumen.kertas'));

        Carbon::setTestNow();
    }

    public function test_kembalikan_membuat_revisi_baru_dengan_nilai_lama(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.kertas' => 'F4'], $user);
        $second = $service->save(['dokumen.kertas' => 'A4'], $user)->first();
        $this->assertSame('A4', $service->get('dokumen.kertas'));

        // Kembalikan = batalkan perubahan itu: nilai sebelum revisi (old_value) dipakai lagi.
        $restored = $service->revert($second, $user);

        $this->assertSame('F4', $restored->new_value);
        $this->assertSame($second->id, $restored->restored_from_id);
        $this->assertSame('F4', $service->get('dokumen.kertas'));

        $second->refresh();
        $this->assertSame('A4', $second->new_value);
    }
}
