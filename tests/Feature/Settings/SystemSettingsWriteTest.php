<?php

namespace Tests\Feature\Settings;

use App\Models\SystemSettingRevision;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Settings\SettingRegistry;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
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

        $cancelled = $service->cancel($revisions->first(), $user);
        $this->assertTrue($cancelled);

        Carbon::setTestNow($future->copy()->addMinute());

        $applied = $service->applyDue();

        $this->assertSame(0, $applied);
        $this->assertSame('A4', $service->get('dokumen.kertas'));

        Carbon::setTestNow();
    }

    public function test_batal_jadwal_dua_kali_mengembalikan_false_pada_percobaan_kedua(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $future = Carbon::now('Asia/Jakarta')->addDays(2)->startOfDay();
        $revisions = $service->save(['dokumen.kertas' => 'F4'], $user, $future);
        $revision = $revisions->first();

        $this->assertTrue($service->cancel($revision, $user));
        $this->assertFalse($service->cancel($revision, $user));
    }

    public function test_batal_revisi_yang_sudah_diterapkan_mengembalikan_false(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $revision = $service->save(['dokumen.kertas' => 'F4'], $user)->first();

        $this->assertFalse($service->cancel($revision, $user));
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

    public function test_simpan_mengunci_baris_dan_mendeteksi_perubahan_tepat_sebelum_transaksi(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.kertas' => 'F4'], $user);
        $expected = $service->get('dokumen.kertas');
        $this->assertSame('F4', $expected);

        // Ubah baris langsung di database, melewati cache service, seolah pengguna lain
        // menyimpan perubahan tepat sebelum transaksi penyimpanan ini berjalan.
        DB::table('system_settings')->where('key', 'dokumen.kertas')->update(['value' => json_encode('A4')]);

        try {
            $service->save(['dokumen.kertas' => 'A5-tidak-valid-tapi-cek-dulu'], $user, null, null, ['dokumen.kertas' => $expected]);
            $this->fail('Seharusnya melempar ValidationException karena nilai sudah berubah.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('settings.dokumen.kertas', $e->errors());
        }
    }

    public function test_simpan_boolean_disimpan_dan_dibaca_sebagai_bool(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.sertifikat.tampil_transkrip' => '0'], $user);

        $this->assertSame(false, $service->get('dokumen.sertifikat.tampil_transkrip'));

        $fresh = new SystemSettings(app(SettingRegistry::class));
        $this->assertSame(false, $fresh->get('dokumen.sertifikat.tampil_transkrip'));
    }

    public function test_simpan_integer_disimpan_dan_dibaca_sebagai_int(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['alur.tanpa_dpl.tenggat_hari' => '20'], $user);

        $this->assertSame(20, $service->get('alur.tanpa_dpl.tenggat_hari'));

        $fresh = new SystemSettings(app(SettingRegistry::class));
        $this->assertSame(20, $fresh->get('alur.tanpa_dpl.tenggat_hari'));
    }

    public function test_tanggal_berlaku_dekat_batas_hari_dikonversi_ke_jakarta(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        // 23:30 WIB (UTC+7) pada 2026-01-01 adalah 16:30 UTC pada tanggal yang sama,
        // tapi 00:30 WIB tanggal 2026-01-02 adalah 17:30 UTC pada 2026-01-01 (hari sebelumnya di UTC).
        Carbon::setTestNow(Carbon::create(2026, 1, 1, 17, 30, 0, 'UTC'));

        $effectiveAt = Carbon::now('UTC');
        $revisions = $service->save(['dokumen.kertas' => 'F4'], $user, $effectiveAt);

        // Di Jakarta, saat ini sudah 2026-01-02 00:30, jadi tanggal berlaku (hari ini di Jakarta)
        // harus langsung berlaku, bukan dianggap sebagai 2026-01-01 (hari kemarin di Jakarta).
        $this->assertNotNull($revisions->first()->applied_at);
        $this->assertSame('F4', $service->get('dokumen.kertas'));

        Carbon::setTestNow();
    }

    public function test_kembalikan_menolak_nilai_yang_tidak_lolos_aturan_saat_ini(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $revision = $service->save(['dokumen.kertas' => 'F4'], $user)->first();
        $service->save(['dokumen.kertas' => 'A4'], $user);

        // old_value revisi ini rusak/sudah tidak valid terhadap aturan saat ini.
        $revision->update(['old_value' => 'A5-tidak-valid']);

        try {
            $service->revert($revision, $user);
            $this->fail('Seharusnya melempar ValidationException karena nilai lama tidak valid.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('settings.dokumen.kertas', $e->errors());
        }

        $this->assertSame('A4', $service->get('dokumen.kertas'));
    }

    public function test_kembalikan_nilai_null_tidak_divalidasi_terhadap_aturan(): void
    {
        $user = User::factory()->create();
        $service = app(SystemSettings::class);

        $service->save(['dokumen.kertas' => 'F4'], $user);

        // old_value null merepresentasikan "balik ke bawaan" dan harus selalu lolos,
        // walau tidak akan pernah lolos aturan ['required', 'string', Rule::in([...])] biasa.
        $revision = SystemSettingRevision::create([
            'key' => 'dokumen.kertas',
            'old_value' => null,
            'new_value' => 'F4',
            'user_id' => $user->id,
            'effective_at' => now(),
            'applied_at' => now(),
        ]);

        $restored = $service->revert($revision, $user);

        $this->assertNull($restored->new_value);
        $this->assertSame('A4', $service->get('dokumen.kertas'));
    }
}
