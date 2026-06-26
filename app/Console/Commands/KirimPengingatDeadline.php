<?php

namespace App\Console\Commands;

use App\Models\Disposisi;
use App\Models\User;
use App\Notifications\DeadlineReminderNotification;
use App\Support\Tenant;
use Illuminate\Console\Command;

class KirimPengingatDeadline extends Command
{
    protected $signature = 'eoffice:pengingat-deadline {--days=1 : Jumlah hari sebelum deadline}';

    protected $description = 'Mengirim notifikasi pengingat untuk disposisi yang mendekati deadline';

    public function handle(Tenant $tenant): int
    {
        $days = (int) $this->option('days');
        $target = now()->addDays($days)->toDateString();

        // Lewati global scope agar mencakup semua instansi.
        $disposisi = $tenant->ignoreScope(fn () => Disposisi::with('penerima')
            ->whereDate('deadline', '<=', $target)
            ->where('status_tindak_lanjut', '!=', 'selesai')
            ->get());

        $count = 0;
        foreach ($disposisi as $disp) {
            if ($disp->penerima instanceof User) {
                $disp->penerima->notify(new DeadlineReminderNotification($disp));
                $count++;
            }
        }

        $this->info("Pengingat deadline terkirim: {$count} notifikasi.");

        return self::SUCCESS;
    }
}
