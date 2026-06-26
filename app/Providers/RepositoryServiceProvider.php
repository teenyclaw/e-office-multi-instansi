<?php

namespace App\Providers;

use App\Repositories\DisposisiRepository;
use App\Repositories\SuratKeluarRepository;
use App\Repositories\SuratMasukRepository;
use App\Services\NomorService;
use App\Services\SettingService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repositories
        $this->app->singleton(SuratMasukRepository::class);
        $this->app->singleton(SuratKeluarRepository::class);
        $this->app->singleton(DisposisiRepository::class);

        // Shared services
        $this->app->singleton(NomorService::class);
        $this->app->singleton(SettingService::class);
    }

    public function boot(): void
    {
        //
    }
}
