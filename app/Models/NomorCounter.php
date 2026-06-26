<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstansi;
use Illuminate\Database\Eloquent\Model;

class NomorCounter extends Model
{
    use BelongsToInstansi;

    protected $table = 'nomor_counters';

    protected $fillable = [
        'instansi_id',
        'kategori_id',
        'tahun',
        'jenis',
        'last_number',
    ];
}
