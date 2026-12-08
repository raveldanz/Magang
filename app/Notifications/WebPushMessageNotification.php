<?php

namespace App\Notifications;

use App\Support\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class WebPushMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $title;

    public $body;

    public $url;

    public function __construct($title, $body, $url = '/')
    {
        $this->title = $title;
        $this->body = $body;
        $this->url = $url;
    }

    public function via($notifiable)
    {
        return Setting::get('komunikasi.push.aktif') ? [WebPushChannel::class] : [];
    }

    public function shouldSend($notifiable, string $channel): bool
    {
        return (bool) Setting::get('komunikasi.push.aktif');
    }

    public function toWebPush($notifiable, $notification)
    {
        return (new WebPushMessage)
            ->title($this->title)
            ->icon('/favicon.ico')
            ->body($this->body)
            ->action('Buka', $this->url)
            ->data(['url' => $this->url]);
    }
}
