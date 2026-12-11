<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\PeriodeSkema;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index(Request $request)
    {
        $tanggalHariIni = now()->toDateString();

        $periodeSkemas = PeriodeSkema::with([
            'periode',
            'tahunAnggaran',
            'skema.jenisSkema',
        ])
            ->where('status_periode_skema', true)

            // Periode harus aktif.
            ->whereHas('periode', function ($query) use ($tanggalHariIni) {
                $query->where('status_periode', true)
                    ->whereDate('tanggal_mulai', '<=', $tanggalHariIni)
                    ->whereDate('tanggal_selesai', '>=', $tanggalHariIni);
            })

            // Skema harus aktif.
            ->whereHas('skema', function ($query) {
                $query->where('status_skema', true);
            })

            ->latest()
            ->paginate(10);

        return view(
            'dosen.proposal.index',
            compact('periodeSkemas')
        );
    }
}
