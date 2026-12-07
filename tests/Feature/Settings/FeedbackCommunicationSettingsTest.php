<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Services\ContentModeration\ProfanityFilterService;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackCommunicationSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_ticket_categories_and_filter_exceptions_follow_saved_settings(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        app(SystemSettings::class)->save([
            'komunikasi.tiket.kategori' => 'permintaan_data|Permintaan data',
            'komunikasi.saringan.terlarang' => "contohuji\npengecualian",
            'komunikasi.saringan.pengecualian' => 'pengecualian',
        ], $admin);
        $this->assertFalse(ProfanityFilterService::check('contohuji')['is_clean']);
        $this->assertTrue(ProfanityFilterService::check('pengecualian')['is_clean']);
        $this->assertSame('********* pengecualian', ProfanityFilterService::mask('contohuji pengecualian'));
        $payload = ['subject' => 'Permohonan data', 'message' => 'Mohon informasi jadwal magang.'];
        $this->actingAs($admin)->post(route('feedbacks.store'), $payload + ['category' => 'laporan_chat'])->assertSessionHasErrors('category');
        $this->post(route('feedbacks.store'), $payload + ['category' => 'permintaan_data'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('system_feedbacks', ['category' => 'permintaan_data']);
    }
}
