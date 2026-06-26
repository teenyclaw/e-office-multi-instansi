<?php

namespace App\Repositories;

use App\Models\SuratKeluar;
use Illuminate\Database\Eloquent\Builder;

class SuratKeluarRepository extends BaseRepository
{
    public function __construct(SuratKeluar $model)
    {
        parent::__construct($model);
    }

    protected function applyFilters(Builder $query, array $filters): Builder
    {
        $query->with(['kategori', 'pembuat', 'penandatangan']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('tujuan', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['kategori_id'])) {
            $query->where('kategori_id', $filters['kategori_id']);
        }

        if (! empty($filters['tahun'])) {
            $query->whereYear('created_at', $filters['tahun']);
        }

        return $query;
    }
}
