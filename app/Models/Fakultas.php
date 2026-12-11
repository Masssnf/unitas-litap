<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fakultas extends Model
{
    protected $table = 'fakultas';

    protected $fillable = [
        'kode_fakultas',
        'nama_fakultas',
        'nama_dekan',
        'email_dekan',
        'telepon_dekan',
        'status_fakultas',
    ];

    public function prodi(): HasMany
    {
        return $this->hasMany(Prodi::class);
    }

    public function dosen(): HasMany
    {
        return $this->hasMany(Dosen::class);
    }
}
