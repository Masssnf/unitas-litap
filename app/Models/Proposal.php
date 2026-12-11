<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proposal extends Model
{
    protected $table = 'proposal';

    protected $fillable = [
        'kode_proposal',
        'judul',
        'ringkasan',
        'bidang_penelitian',
        'kata_kunci',
        'dana_diusulkan',
        'ketua_dosen_id',
        'periode_skema_id',
        'status',
        'tanggal_pengajuan',
    ];

    protected function casts(): array
    {
        return [
            'dana_diusulkan' => 'decimal:2',
            'tanggal_pengajuan' => 'datetime',
        ];
    }

    // Relasi dengan Dosen sebagai ketua proposal
    public function ketuaDosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'ketua_dosen_id');
    }

    // Relasi dengan Periode Skema
    public function periodeSkema(): BelongsTo
    {
        return $this->belongsTo(
            PeriodeSkema::class,
            'periode_skema_id'
        );
    }
}