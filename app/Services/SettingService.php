<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function get(string $key, mixed $default = null, ?int $instansiId = null): mixed
    {
        $value = Setting::query()
            ->where('instansi_id', $instansiId)
            ->where('key', $key)
            ->value('value');

        return $value ?? $default;
    }

    public function set(string $key, mixed $value, ?int $instansiId = null): void
    {
        Setting::updateOrCreate(
            ['instansi_id' => $instansiId, 'key' => $key],
            ['value' => $value]
        );

        Cache::forget($this->cacheKey($instansiId));
    }

    /**
     * Return all settings for a scope as a key => value array.
     */
    public function all(?int $instansiId = null): array
    {
        return Cache::rememberForever($this->cacheKey($instansiId), function () use ($instansiId) {
            return Setting::query()
                ->where('instansi_id', $instansiId)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    protected function cacheKey(?int $instansiId): string
    {
        return 'settings.'.($instansiId ?? 'app');
    }
}
