<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisReviewer extends Model
{
    protected $table = 'jenis_reviewer';

    protected $fillable = [
        'nama_jenis_reviewer',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function reviewer(): HasMany
    {
        return $this->hasMany(Reviewer::class);
    }
}
