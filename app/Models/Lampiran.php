<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Lampiran extends Model
{
    protected $fillable = [
        'lampirable_type',
        'lampirable_id',
        'nama_file',
        'path',
        'mime',
        'size',
    ];

    public function lampirable(): MorphTo
    {
        return $this->morphTo();
    }
}
