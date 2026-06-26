<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstansi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Disposisi extends Model
{
    use BelongsToInstansi, HasFactory, LogsActivity;

    protected $table = 'disposisis';

    protected $fillable = [
        'instansi_id',
        'surat_masuk_id',
        'parent_id',
        'from_user_id',
        'to_user_id',
        'catatan',
        'prioritas',
        'deadline',
        'status_tindak_lanjut',
        'ditindaklanjuti_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'ditindaklanjuti_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty()->dontLogEmptyChanges();
    }

    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class);
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Disposisi::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'parent_id');
    }
}
