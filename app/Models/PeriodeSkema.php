<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodeSkema extends Model
{
    protected $table = 'periode_skema';

    protected $fillable = [
        'periode_id',
        'tahun_anggaran_id',
        'skema_id',
        'status_periode_skema',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'status_periode_skema' => 'boolean',
        ];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function tahunAnggaran(): BelongsTo
    {
        return $this->belongsTo(TahunAnggaran::class, 'tahun_anggaran_id');
    }

    public function skema(): BelongsTo
    {
        return $this->belongsTo(Skema::class, 'skema_id');
    }

    public function proposal(): HasMany
    {
        return $this->hasMany(Proposal::class, 'periode_skema_id');
    }
}
