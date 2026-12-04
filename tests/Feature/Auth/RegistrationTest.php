<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('student.profile.edit', absolute: false));
    }

    public function test_closing_student_registration_leaves_login_and_advisor_registration_available(): void
    {
        app(SystemSettings::class)->save(['pendaftaran.akun.mode' => 'tutup'], User::factory()->create(['role' => 'super_admin']));

        $this->get('/register')->assertOk()
            ->assertSee('Pendaftaran akun peserta magang sedang ditutup.')
            ->assertDontSee('Mahasiswa / Siswa PKL');
        $this->get('/login')->assertOk();

        $fields = [
            'name' => 'Pendaftar',
            'email' => 'pendaftar@kampus.ac.id',
            'password' => 'RahasiaPeserta123',
            'password_confirmation' => 'RahasiaPeserta123',
        ];
        foreach ([[], ['register_as' => 'student']] as $role) {
            $this->from('/register')->post('/register', $role + $fields)
                ->assertRedirect('/register')->assertSessionHasErrors('register_as');
            $this->assertGuest();
            $this->assertDatabaseMissing('users', ['email' => $fields['email']]);
        }

        $this->post('/register', ['register_as' => 'advisor', 'university' => 'Kampus Uji'] + $fields)
            ->assertSessionHasNoErrors()->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', ['email' => $fields['email'], 'role' => 'dosen']);
    }
}
