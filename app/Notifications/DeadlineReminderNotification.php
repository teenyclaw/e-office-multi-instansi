<?php

namespace App\Notifications;

use App\Models\Disposisi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DeadlineReminderNotification extends Notification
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
            'type' => 'deadline',
            'title' => 'Pengingat Deadline',
            'message' => "Disposisi jatuh tempo pada {$this->disposisi->deadline?->format('d M Y')}",
            'url' => route('disposisi.show', $this->disposisi->id),
            'icon' => 'clock',
        ];
    }
}
