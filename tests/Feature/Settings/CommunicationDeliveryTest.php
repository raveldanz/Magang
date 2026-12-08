<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use App\Notifications\WebPushMessageNotification;
use App\Services\Settings\SystemSettings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CommunicationDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_categories_and_account_recovery_can_be_controlled_independently(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        $admin = User::factory()->create(['role' => 'super_admin']);
        app(SystemSettings::class)->save(['komunikasi.email.reset_password' => false], $admin);
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHasErrors('email');
        $user->sendPasswordResetNotification('token');
        $user->sendEmailVerificationNotification();
        Notification::assertNotSentTo($user, ResetPassword::class);
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->assertDatabaseCount('password_reset_tokens', 0);
        app(SystemSettings::class)->save(['komunikasi.email.verifikasi' => false], $admin);
        $this->actingAs($user)->post(route('verification.send'))->assertSessionHasErrors('email');
        $this->get(route('verification.notice'))->assertSee('Pengiriman email verifikasi sedang dinonaktifkan')->assertDontSee('Kirim Ulang Email Verifikasi');
    }

    public function test_email_template_changes_preserve_the_account_action(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        app(SystemSettings::class)->save([
            'komunikasi.email.salam' => 'Halo peserta magang',
            'komunikasi.email.penutup' => 'Salam dari Surabaya',
            'komunikasi.email.tanda_tangan' => 'Tim Magang',
        ], $admin);
        $message = (new ResetPassword('token-uji'))->toMail($admin)->render()->toHtml();
        foreach (['Halo peserta magang', 'Salam dari Surabaya', 'Tim Magang', 'token-uji'] as $expected) {
            $this->assertStringContainsString($expected, $message);
        }
    }

    public function test_disabling_push_blocks_new_subscriptions_and_previously_queued_messages(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);
        $message = new WebPushMessageNotification('Pesan', 'Chat baru');
        $this->assertNotEmpty($message->via($user));
        app(SystemSettings::class)->save(['komunikasi.push.aktif' => false], $user);
        $this->assertSame([], $message->via($user));
        $this->assertFalse($message->shouldSend($user, 'webpush'));
        $this->actingAs($user)->postJson(route('push.store'))->assertForbidden();
        $this->assertDatabaseCount('push_subscriptions', 0);
    }
}
