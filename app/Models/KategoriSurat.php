<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstansi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriSurat extends Model
{
    use BelongsToInstansi, HasFactory, SoftDeletes;

    protected $table = 'kategori_surats';

    protected $fillable = [
        'instansi_id',
        'nama',
        'kode',
        'tipe',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function suratMasuks(): HasMany
    {
        return $this->hasMany(SuratMasuk::class, 'kategori_id');
    }

    public function suratKeluars(): HasMany
    {
        return $this->hasMany(SuratKeluar::class, 'kategori_id');
    }
}
