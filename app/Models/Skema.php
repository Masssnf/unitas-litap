<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Skema extends Model
{
    protected $table = 'skema';

    protected $fillable = [
        'jenis_skema_id',
        'kode_skema',
        'nama_skema',
        'deskripsi',
        'status_skema',
    ];

    #[Override]
    protected function casts()
    {
        return [
            'status_skema' => 'boolean',
        ];
    }

    public function jenisSkema(): BelongsTo
    {
        return $this->belongsTo(JenisSkema::class, 'jenis_skema_id');
    }

    public function periodeSkema(): HasMany
    {
        return $this->hasMany(PeriodeSkema::class, 'skema_id');
    }
}
