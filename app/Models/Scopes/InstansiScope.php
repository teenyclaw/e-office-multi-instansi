<?php

namespace App\Models\Scopes;

use App\Support\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class InstansiScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $tenant = app(Tenant::class);

        if ($tenant->bypassed()) {
            return;
        }

        if ($tenant->check()) {
            $builder->where($model->getTable().'.instansi_id', $tenant->id());
        }
    }
}
