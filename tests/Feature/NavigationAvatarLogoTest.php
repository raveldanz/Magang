<?php

namespace Tests\Feature;

use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Logo kecil di samping nama pengguna pada navigasi (layouts/navigation.blade.php). */
class NavigationAvatarLogoTest extends TestCase
{
    use RefreshDatabase;

    private University $university;

    protected function setUp(): void
    {
        parent::setUp();

        $this->university = University::create([
            'name' => 'Universitas Negeri Surabaya',
            'code' => 'UNESA-NAV',
            'logo' => 'images/logos/unesa.png',
        ]);
    }

    private function avatarLogoSrc(string $html): ?string
    {
        // Logo avatar adalah <img alt="Logo"> dengan cadangan onerror; logo merek memakai alt lain.
        preg_match('/<img src="([^"]+)" alt="Logo"/', $html, $match);

        return $match[1] ?? null;
    }

    public function test_super_admin_yang_punya_university_id_tetap_memakai_logo_dispusip(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'agency_profile_id' => null,
            'university_id' => $this->university->id,
        ]);

        $html = $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertOk()->getContent();
        $src = $this->avatarLogoSrc($html);

        $this->assertNotNull($src, 'Logo avatar navigasi tidak ditemukan.');
        $this->assertStringContainsString('images/logos/dispusip.png', $src);
        $this->assertStringNotContainsString('unesa.png', $html);
    }

    public function test_admin_sistem_tanpa_instansi_yang_punya_university_id_juga_memakai_logo_dispusip(): void
    {
        $systemAdmin = User::factory()->create([
            'role' => 'admin',
            'agency_profile_id' => null,
            'university_id' => $this->university->id,
        ]);

        $html = $this->actingAs($systemAdmin)->get(route('admin.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('images/logos/dispusip.png', (string) $this->avatarLogoSrc($html));
        $this->assertStringNotContainsString('unesa.png', $html);
    }

    public function test_admin_kampus_tetap_memakai_logo_kampusnya(): void
    {
        $campusAdmin = User::factory()->create([
            'role' => 'universitas',
            'agency_profile_id' => null,
            'university_id' => $this->university->id,
        ]);

        $html = $this->actingAs($campusAdmin)->get(route('university.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('images/logos/unesa.png', (string) $this->avatarLogoSrc($html));
    }
}
