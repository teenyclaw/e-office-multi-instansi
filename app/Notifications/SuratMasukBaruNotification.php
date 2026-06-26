<?php

namespace App\Notifications;

use App\Models\SuratMasuk;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SuratMasukBaruNotification extends Notification
{
    use Queueable;

    public function __construct(public SuratMasuk $surat) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'surat_masuk',
            'title' => 'Surat Masuk Baru',
            'message' => "Surat dari {$this->surat->asal_surat}: {$this->surat->perihal}",
            'url' => route('surat-masuk.show', $this->surat->id),
            'icon' => 'inbox',
        ];
    }
}
