<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\Placement;
use App\Models\Unit;
use App\Models\University;
use App\Models\User;
use App\Services\Documents\TemplateRenderer;
use App\Support\SecurityPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Pengujian keamanan input & pertahanan lapis aplikasi (OWASP Top 10):
 * 1. Pertahanan terhadap SQL Injection pada autentikasi, pencarian, pengurutan, dan verifikasi QR.
 * 2. Pencegahan manipulasi wildcard LIKE (%, _, \).
 * 3. Netralisasi Stored XSS pada perender redaksi dokumen (TemplateRenderer).
 * 4. Pencegahan Mass Assignment & eskalasi hak akses saat pendaftaran mandiri.
 * 5. Pembatasan laju (Rate Limiting) terhadap percobaan brute-force login.
 */
class SqlInjectionAndInputSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rejects_sql_injection_payloads_and_keeps_users_table_intact(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.sqli@surabaya.go.id',
            'password' => 'SandiAman#2026',
            'role' => 'super_admin',
        ]);

        $payloads = [
            "' OR '1'='1",
            "admin.sqli@surabaya.go.id' --",
            "'; DROP TABLE users; --",
            "' UNION SELECT 1,2,3,4 --",
        ];

        foreach ($payloads as $payload) {
            $response = $this->post('/login', [
                'email' => $payload,
                'password' => "' OR '1'='1",
            ]);

            $response->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'email' => 'admin.sqli@surabaya.go.id']);
    }

    public function test_institution_search_neutralizes_sql_injection_and_like_wildcards(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        University::create([
            'name' => 'Universitas Pembangunan Nasional Veteran Jawa Timur',
            'acronym' => 'UPNVJT',
            'code' => '071001',
            'institution_type' => University::TYPE_COLLEGE,
            'status' => 'active',
            'is_verified' => true,
        ]);

        $sqliPayloads = [
            "' OR '1'='1",
            "'; DROP TABLE universities; --",
            "' UNION SELECT id, name, email, password, null, null FROM users --",
            '%',
            '_',
        ];

        foreach ($sqliPayloads as $payload) {
            $response = $this->actingAs($student)->getJson(
                route('institutions.search', ['q' => $payload])
            );

            $response->assertOk()
                ->assertJsonPath('status', 'success')
                ->assertJsonCount(0, 'data');
        }

        $this->assertDatabaseHas('universities', ['acronym' => 'UPNVJT']);
    }

    public function test_admin_unit_search_neutralizes_sql_injection_payloads(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Perpustakaan dan Kearsipan Kota Surabaya']);
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        Unit::create([
            'agency_profile_id' => $agency->id,
            'name' => 'Bidang Layanan Perpustakaan',
            'quota' => 10,
        ]);

        $response = $this->actingAs($superAdmin)->get(
            route('admin.units.index', ['search' => "' OR '1'='1'; DROP TABLE units; --"])
        );

        $response->assertOk();
        $response->assertDontSee('Bidang Layanan Perpustakaan');
        $this->assertDatabaseHas('units', ['name' => 'Bidang Layanan Perpustakaan']);
    }

    public function test_public_project_gallery_neutralizes_sql_injection_on_search_and_sort(): void
    {
        $response = $this->get(route('public.projects.index', [
            'search' => "' OR 1=1; DROP TABLE internship_projects; --",
            'sort' => 'created_at DESC; DROP TABLE users; --',
            'year' => "2026' OR '1'='1",
        ]));

        $response->assertOk();
        $this->assertTrue(Schema::hasTable('internship_projects'));
        $this->assertTrue(Schema::hasTable('users'));
    }

    public function test_public_qr_verification_rejects_sql_injection_tokens(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dispusip']);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Kearsipan', 'quota' => 5]);
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $application = Application::create([
            'user_id' => $student->id,
            'unit_id' => $unit->id,
            'status' => ApplicationStatus::ACCEPTED,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            'letter_token' => Str::random(32),
        ]);

        Placement::create([
            'application_id' => $application->id,
            'certificate_hash' => Str::random(32),
        ]);

        $this->get(route('verify.letter', ['token' => "' OR '1'='1"]))->assertNotFound();
        $this->get(route('verify.certificate', ['token' => "' OR '1'='1"]))->assertNotFound();
        $this->assertDatabaseHas('applications', ['id' => $application->id]);
    }

    public function test_template_renderer_escapes_html_and_script_tags_against_stored_xss(): void
    {
        $rendered = (string) TemplateRenderer::render(
            'Surat untuk **{nama}** dari <script>alert("tpl")</script>',
            ['nama' => '<img src=x onerror=alert("xss")>']
        );

        $this->assertStringNotContainsString('<script>', $rendered);
        $this->assertStringNotContainsString('<img ', $rendered);
        $this->assertStringContainsString('<strong>&lt;img src=x onerror=alert(&quot;xss&quot;)&gt;</strong>', $rendered);
        $this->assertStringContainsString('&lt;script&gt;alert(&quot;tpl&quot;)&lt;/script&gt;', $rendered);
    }

    public function test_user_model_and_registration_block_mass_assignment_privilege_escalation(): void
    {
        $user = new User;
        $user->fill([
            'name' => 'Peserta Uji',
            'email' => 'peserta.uji@example.com',
            'is_protected' => true,
            'must_change_password' => true,
        ]);

        $this->assertNull($user->getAttribute('is_protected'));
        $this->assertNull($user->getAttribute('must_change_password'));

        $response = $this->post('/register', [
            'name' => 'Calon Peserta',
            'email' => 'calon.peserta@example.com',
            'password' => 'SandiKuat#2026',
            'password_confirmation' => 'SandiKuat#2026',
            'role' => 'super_admin',
            'is_protected' => 1,
            'status' => 'active',
        ]);

        $response->assertRedirect();

        $created = User::where('email', 'calon.peserta@example.com')->firstOrFail();
        $this->assertSame('mahasiswa', $created->role);
        $this->assertFalse((bool) $created->is_protected);
    }

    public function test_login_rate_limiter_blocks_brute_force_attempts(): void
    {
        $email = 'bruteforce.target@surabaya.go.id';
        User::factory()->create([
            'email' => $email,
            'password' => 'SandiBenar#2026',
            'role' => 'mahasiswa',
        ]);

        RateLimiter::clear(Str::transliterate(Str::lower($email).'|127.0.0.1'));

        $maxAttempts = SecurityPolicy::loginMaxAttempts();
        for ($i = 0; $i < $maxAttempts; $i++) {
            $this->post('/login', ['email' => $email, 'password' => 'salah-'.$i])
                ->assertSessionHasErrors('email');
        }

        // Percobaan berikutnya wajib ditolak oleh rate limiter (bahkan dengan sandi benar)
        $response = $this->post('/login', ['email' => $email, 'password' => 'SandiBenar#2026']);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
