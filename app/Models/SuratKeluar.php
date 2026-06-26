<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstansi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class SuratKeluar extends Model
{
    use BelongsToInstansi, HasFactory, LogsActivity, SoftDeletes;

    protected $table = 'surat_keluars';

    protected $fillable = [
        'instansi_id',
        'kategori_id',
        'template_id',
        'nomor_surat',
        'tujuan',
        'perihal',
        'isi',
        'status',
        'ttd_oleh',
        'ditandatangani_at',
        'tanggal_surat',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'ditandatangani_at' => 'datetime',
            'tanggal_surat' => 'date',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty()->dontLogEmptyChanges();
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(TemplateSurat::class, 'template_id');
    }

    public function penandatangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ttd_oleh');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function revisis(): HasMany
    {
        return $this->hasMany(SuratRevisi::class)->orderByDesc('versi');
    }

    public function lampirans(): MorphMany
    {
        return $this->morphMany(Lampiran::class, 'lampirable');
    }
}
