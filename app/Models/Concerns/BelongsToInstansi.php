<?php

namespace App\Models\Concerns;

use App\Models\Instansi;
use App\Models\Scopes\InstansiScope;
use App\Support\Tenant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToInstansi
{
    public static function bootBelongsToInstansi(): void
    {
        static::addGlobalScope(new InstansiScope);

        static::creating(function ($model) {
            if (empty($model->instansi_id)) {
                $tenant = app(Tenant::class);
                if ($tenant->check()) {
                    $model->instansi_id = $tenant->id();
                }
            }
        });
    }

    public function instansi(): BelongsTo
    {
        return $this->belongsTo(Instansi::class);
    }
}
