<?php

namespace App\Repositories;

use App\Models\SuratMasuk;
use Illuminate\Database\Eloquent\Builder;

class SuratMasukRepository extends BaseRepository
{
    public function __construct(SuratMasuk $model)
    {
        parent::__construct($model);
    }

    protected function applyFilters(Builder $query, array $filters): Builder
    {
        $query->with(['kategori', 'pembuat']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('nomor_agenda', 'like', "%{$search}%")
                    ->orWhere('asal_surat', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['kategori_id'])) {
            $query->where('kategori_id', $filters['kategori_id']);
        }

        if (! empty($filters['tahun'])) {
            $query->whereYear('tanggal_surat', $filters['tahun']);
        }

        return $query;
    }
}
