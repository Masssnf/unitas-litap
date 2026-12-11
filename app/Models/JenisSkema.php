<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSkema extends Model
{
    protected $table = 'jenis_skema';

    protected $fillable = [
        'kode_jenis_skema',
        'nama_jenis_skema',
        'deskripsi',
        'status_jenis_skema',
    ];

    protected function casts(): array
    {
        return [
            'status_jenis_skema' => 'boolean',
        ];
    }

    public function skema(): HasMany
    {
        return $this->hasMany(Skema::class, 'jenis_skema_id');
    }
}
