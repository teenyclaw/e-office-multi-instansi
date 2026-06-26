<?php

namespace App\Repositories;

use App\Models\Disposisi;
use Illuminate\Database\Eloquent\Builder;

class DisposisiRepository extends BaseRepository
{
    public function __construct(Disposisi $model)
    {
        parent::__construct($model);
    }

    protected function applyFilters(Builder $query, array $filters): Builder
    {
        $query->with(['suratMasuk', 'pengirim', 'penerima']);

        if (! empty($filters['status'])) {
            $query->where('status_tindak_lanjut', $filters['status']);
        }

        if (! empty($filters['prioritas'])) {
            $query->where('prioritas', $filters['prioritas']);
        }

        if (! empty($filters['to_user_id'])) {
            $query->where('to_user_id', $filters['to_user_id']);
        }

        return $query;
    }
}
