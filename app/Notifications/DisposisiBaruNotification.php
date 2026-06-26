<?php

namespace App\Notifications;

use App\Models\Disposisi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DisposisiBaruNotification extends Notification
{
    use Queueable;

    public function __construct(public Disposisi $disposisi) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'disposisi',
            'title' => 'Disposisi Baru',
            'message' => "Anda menerima disposisi dengan prioritas {$this->disposisi->prioritas}",
            'url' => route('disposisi.show', $this->disposisi->id),
            'icon' => 'share',
        ];
    }
}
