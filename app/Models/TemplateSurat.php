<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstansi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemplateSurat extends Model
{
    use BelongsToInstansi, HasFactory, SoftDeletes;

    protected $table = 'template_surats';

    protected $fillable = [
        'instansi_id',
        'nama',
        'kop',
        'body',
        'penomoran_format',
        'footer',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
