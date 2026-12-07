<?php

namespace Tests\Feature\Settings;

use App\Http\Controllers\Admin\ImpersonationController;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecuritySettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
    }

    private function save(array $changes): void
    {
        app(SystemSettings::class)->save($changes, $this->superAdmin);
    }

    public function test_wajib_ganti_sandi_mengikuti_konfigurasi_sampai_disimpan(): void
    {
        config(['auth.force_password_change' => true]);
        $mentor = User::factory()->create(['role' => 'mentor', 'status' => 'active', 'password' => User::DEFAULT_PASSWORD]);

        $this->actingAs($mentor)->get('/dashboard')->assertRedirect(route('profile.edit'));

        $this->save(['keamanan.akun.wajib_ganti_sandi' => false]);
        $response = $this->actingAs($mentor)->get('/dashboard');
        $this->assertNotSame(route('profile.edit'), $response->headers->get('Location'));

        $this->save(['keamanan.akun.wajib_ganti_sandi' => true]);
        $this->actingAs($mentor)->get('/dashboard')->assertRedirect(route('profile.edit'));
    }

    public function test_wajib_ganti_sandi_juga_berlaku_untuk_login_api(): void
    {
        config(['auth.force_password_change' => false]);
        $mentor = User::factory()->create(['role' => 'mentor', 'status' => 'active', 'password' => User::DEFAULT_PASSWORD]);

        $this->postJson('/api/login', ['email' => $mentor->email, 'password' => User::DEFAULT_PASSWORD])->assertOk();

        $this->save(['keamanan.akun.wajib_ganti_sandi' => true]);
        $this->postJson('/api/login', ['email' => $mentor->email, 'password' => User::DEFAULT_PASSWORD])->assertForbidden();
    }

    public function test_lama_sesi_bawaan_tetap_dari_konfigurasi_dan_bisa_diubah(): void
    {
        config(['session.lifetime' => 120]);
        $this->actingAs($this->superAdmin)->get('/dashboard');
        $this->assertSame(120, config('session.lifetime'));

        $this->save(['keamanan.akun.sesi_menit' => 15]);
        $this->actingAs($this->superAdmin)->get('/dashboard');
        $this->assertSame(15, config('session.lifetime'));
    }

    public function test_masa_berlaku_token_api_bisa_dipersingkat_atau_dihapus(): void
    {
        config(['sanctum.expiration' => 43200]);
        $mentor = User::factory()->create(['role' => 'mentor', 'status' => 'active']);
        $token = $mentor->createToken('api_token');
        $token->accessToken->forceFill(['created_at' => now()->subDays(2)])->save();
        $header = ['Authorization' => 'Bearer '.$token->plainTextToken];

        $this->getJson('/api/me', $header)->assertOk();

        $this->save(['keamanan.akun.token_hari' => 1]);
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/me', $header)->assertUnauthorized();

        $this->save(['keamanan.akun.token_hari' => 0]);
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/me', $header)->assertOk();
    }

    public function test_batas_percobaan_login_bisa_diatur(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor', 'status' => 'active', 'password' => 'Sandi-Benar-123']);
        $this->save(['keamanan.akun.batas_login' => 3]);

        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', ['email' => $mentor->email, 'password' => 'salah-'.$i]);
        }

        $this->post('/login', ['email' => $mentor->email, 'password' => 'Sandi-Benar-123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        RateLimiter::clear(strtolower($mentor->email).'|127.0.0.1');
    }

    public function test_login_as_bisa_dimatikan_tanpa_mengunci_sesi_yang_berjalan(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $mentor = User::factory()->create(['role' => 'mentor', 'status' => 'active']);

        $this->actingAs($this->superAdmin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.impersonate', $student->id), false);

        $this->actingAs($this->superAdmin)->post(route('admin.impersonate', $student->id));
        $this->assertAuthenticatedAs($student);

        $this->save(['keamanan.akun.login_as' => false]);

        $this->post(route('admin.impersonate', $mentor->id))
            ->assertSessionHas('error', ImpersonationController::DISABLED_MESSAGE);
        $this->assertAuthenticatedAs($student);

        $this->post(route('admin.impersonate.leave'));
        $this->assertAuthenticatedAs($this->superAdmin);

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee(route('admin.impersonate', $student->id), false);

        $this->post(route('admin.impersonate', $student->id))
            ->assertSessionHas('error', ImpersonationController::DISABLED_MESSAGE);
        $this->assertAuthenticatedAs($this->superAdmin);
    }

    public function test_mode_pemeliharaan_menutup_aplikasi_kecuali_untuk_super_admin(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);

        $this->assertNotSame(503, $this->actingAs($student)->get('/dashboard')->status());

        $this->save([
            'keamanan.pemeliharaan.aktif' => true,
            'keamanan.pemeliharaan.pesan' => "Pemindahan data server.\nPerkiraan selesai pukul 14.00.",
        ]);

        $this->actingAs($student)->get('/dashboard')
            ->assertStatus(503)
            ->assertSee('Pemindahan data server.')
            ->assertSee('Perkiraan selesai pukul 14.00.')
            ->assertSee('Keluar');

        auth()->logout();
        $this->get('/')->assertStatus(503)->assertSee('Masuk sebagai Super Admin');
        $this->get(route('login'))->assertOk();
        $this->postJson('/api/login', ['email' => $student->email, 'password' => 'password'])
            ->assertStatus(503)
            ->assertJson(['message' => "Pemindahan data server.\nPerkiraan selesai pukul 14.00."]);

        $this->actingAs($this->superAdmin)->get(route('admin.system_settings.show', ['category' => 'keamanan']))
            ->assertOk()
            ->assertSee('Mode pemeliharaan menyala.');

        $this->actingAs($this->superAdmin)->post(route('admin.impersonate', $student->id));
        $this->assertAuthenticatedAs($student);
        $this->assertNotSame(503, $this->get(route('dashboard'))->status());
    }

    public function test_halaman_keamanan_menampilkan_butir_akun(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('admin.system_settings.show', ['category' => 'keamanan']))
            ->assertOk()
            ->assertSee('Wajib ganti kata sandi bawaan')
            ->assertSee('Keluar otomatis setelah tidak aktif (menit)')
            ->assertSee('Masa berlaku token API (hari)')
            ->assertSee('Batas percobaan login salah')
            ->assertSee('Izinkan fitur Login As')
            ->assertSee('Nyalakan mode pemeliharaan')
            ->assertSee('Pesan pemeliharaan');
    }
}
