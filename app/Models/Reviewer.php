<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reviewer extends Model
{
    protected $table = 'reviewer';

    protected $fillable = [
        'nama_reviewer',
        'email',
        'telepon_reviewer',
        'institusi',
        'bidang_keahlian',
        'status_reviewer',
        'jenis_reviewer_id',
        'dosen_id',
    ];

    protected function casts(): array
    {
        return [
            'status_reviewer' => 'boolean',
        ];
    }

    public function jenisReviewer(): BelongsTo
    {
        return $this->belongsTo(JenisReviewer::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }
}
