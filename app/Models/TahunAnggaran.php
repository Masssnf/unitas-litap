<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunAnggaran extends Model
{
    protected $table = 'tahun_anggaran';

    protected $fillable = [
        'tahun',
        'keterangan',
        'status_tahun_anggaran',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'status_tahun_anggaran' => 'boolean',
        ];
    }

    public function periodeSkema(): HasMany
    {
        return $this->hasMany(PeriodeSkema::class, 'tahun_anggaran_id');
    }
}
