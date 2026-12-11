<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prodi extends Model
{
    protected $table = 'prodi';

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'jenjang_prodi',
        'nama_kaprodi',
        'email_kaprodi',
        'telepon_kaprodi',
        'status_prodi',
        'fakultas_id',
    ];

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function dosen(): HasMany
    {
        return $this->hasMany(Dosen::class);
    }
}
