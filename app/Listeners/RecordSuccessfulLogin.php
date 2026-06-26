<?php

namespace App\Listeners;

use App\Models\LoginHistory;
use Illuminate\Auth\Events\Login;

class RecordSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $request = request();

        LoginHistory::create([
            'user_id' => $event->user->getAuthIdentifier(),
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'login_at' => now(),
        ]);

        session(['login_history_id' => LoginHistory::where('user_id', $event->user->getAuthIdentifier())->latest('id')->value('id')]);
    }
}
