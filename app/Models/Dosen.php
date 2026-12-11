<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Reviewer;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'nidn',
        'nama_dosen',
        'jenis_kelamin',
        'email',
        'telepon_dosen',
        'alamat_dosen',
        'status_dosen',
        'fakultas_id',
        'prodi_id',
    ];

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function reviewer(): HasMany
    {
        return $this->hasMany(Reviewer::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'dosen_id');
    }

    public function proposalSebagaiKetua(): HasMany
    {
        return $this->hasMany(Proposal::class, 'ketua_dosen_id');
    }
}
