<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Announcement;
use App\Models\User;
use App\Services\Settings\AnnouncementManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_and_hide_an_announcement_without_rendering_markup(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->get(route('admin.system_settings.announcements.index'))
            ->assertOk()->assertSee('Belum ada pengumuman.');
        $this->get(route('admin.system_settings.announcements.create'))->assertOk()->assertSee('Sasaran');

        $fields = [
            'title' => 'Informasi gelombang baru',
            'body' => '<strong>Pendaftaran dibuka</strong>',
            'audience' => 'semua',
            'is_published' => '1',
        ];
        $this->post(route('admin.system_settings.announcements.store'), $fields)
            ->assertRedirect(route('admin.system_settings.announcements.index'));
        $announcement = Announcement::sole();
        $this->get(route('admin.system_settings.announcements.edit', $announcement->id))->assertOk()->assertSee($fields['title']);
        $this->get('/')->assertOk()->assertSee($fields['title'])
            ->assertSee($fields['body'])->assertDontSee($fields['body'], false);

        $this->put(route('admin.system_settings.announcements.update', $announcement->id), array_replace($fields, ['is_published' => '0']))
            ->assertRedirect(route('admin.system_settings.announcements.index'));
        $this->get('/')->assertOk()->assertDontSee($fields['title']);
        $this->assertDatabaseHas('audit_logs', ['user_id' => $admin->id, 'target_id' => $announcement->id, 'action' => 'ANNOUNCEMENT_UPDATED']);
    }

    public function test_role_banners_use_wib_dates_and_are_visible_only_to_the_intended_role(): void
    {
        $this->travelTo(Carbon::parse('2026-12-05 17:12:00', 'UTC'));
        $advisor = User::factory()->create(['role' => 'academic_advisor']);
        $mentor = User::factory()->create(['role' => 'mentor']);

        foreach ([
            ['Mulai hari ini', 'dosen', '2026-12-06', '2026-12-06', true],
            ['Tayang besok', 'dosen', '2026-12-07', null, true],
            ['Sudah kedaluwarsa', 'dosen', null, '2026-12-05', true],
            ['Masih draf', 'dosen', null, null, false],
            ['Hanya untuk mentor', 'mentor', null, null, true],
            ['Untuk semua pengguna', 'semua', null, null, true],
        ] as [$title, $audience, $start, $end, $published]) {
            Announcement::create([
                'title' => $title,
                'body' => 'Isi pengumuman',
                'audience' => $audience,
                'starts_on' => $start,
                'ends_on' => $end,
                'is_published' => $published,
            ]);
        }

        $this->get('/')->assertOk()->assertSee('Untuk semua pengguna')->assertDontSee('Mulai hari ini');
        $this->actingAs($advisor)->get(route('profile.edit'))->assertOk()
            ->assertSee('Mulai hari ini')->assertSee('Untuk semua pengguna')
            ->assertDontSee('Tayang besok')->assertDontSee('Sudah kedaluwarsa')
            ->assertDontSee('Masih draf')->assertDontSee('Hanya untuk mentor');
        $this->actingAs($mentor)->get(route('profile.edit'))->assertOk()
            ->assertSee('Hanya untuk mentor')->assertDontSee('Mulai hari ini');
    }

    public function test_management_rejects_agency_admins_invalid_audiences_and_reversed_dates(): void
    {
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Pengujian']);
        $admin = User::factory()->create(['role' => 'admin', 'agency_profile_id' => $agency->id]);
        $this->actingAs($admin)->get(route('admin.system_settings.announcements.index'))->assertForbidden();
        $this->post(route('admin.system_settings.announcements.store'), [])->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'super_admin']))
            ->post(route('admin.system_settings.announcements.store'), [
                'title' => 'Pengumuman',
                'body' => 'Informasi',
                'audience' => 'unknown',
                'is_published' => '1',
                'starts_on' => '2026-12-07',
                'ends_on' => '2026-12-06',
            ])->assertSessionHasErrors(['audience', 'ends_on']);
        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_announcements_are_empty_before_the_migration_is_applied(): void
    {
        Schema::drop('announcements');

        $this->assertCount(0, app(AnnouncementManager::class)->visibleTo(null));
    }
}
