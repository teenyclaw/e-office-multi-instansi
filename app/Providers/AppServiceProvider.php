<?php

namespace App\Providers;

use App\Listeners\RecordLogout;
use App\Listeners\RecordSuccessfulLogin;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Policies\DisposisiPolicy;
use App\Policies\SuratKeluarPolicy;
use App\Policies\SuratMasukPolicy;
use App\Support\Tenant;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Tenant::class, fn () => new Tenant());
    }

    public function boot(): void
    {
        // Super Admin bypasses every authorization check.
        Gate::before(function ($user, $ability) {
            return $user->isSuperAdmin() ? true : null;
        });

        Relation::morphMap([
            'surat_masuk' => \App\Models\SuratMasuk::class,
            'surat_keluar' => \App\Models\SuratKeluar::class,
            'user' => \App\Models\User::class,
        ]);

        Gate::policy(SuratMasuk::class, SuratMasukPolicy::class);
        Gate::policy(SuratKeluar::class, SuratKeluarPolicy::class);
        Gate::policy(Disposisi::class, DisposisiPolicy::class);

        Event::listen(Login::class, RecordSuccessfulLogin::class);
        Event::listen(Logout::class, RecordLogout::class);
    }
}
