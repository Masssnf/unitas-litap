<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\PeriodeSkema;
use App\Models\Skema;
use App\Models\TahunAnggaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeriodeSkemaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $periodeSkemas = PeriodeSkema::with([
            'periode',
            'tahunAnggaran',
            'skema',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('periode', function ($periode) use ($search) {
                        $periode->where('nama_periode', 'like', "%{$search}%")
                            ->orWhere('kode_periode', 'like', "%{$search}%");
                    })
                    ->orWhereHas('tahunAnggaran', function ($tahun) use ($search) {
                        $tahun->where('tahun', 'like', "%{$search}%");
                    })
                    ->orWhereHas('skema', function ($skema) use ($search) {
                        $skema->where('nama_skema', 'like', "%{$search}%")
                            ->orWhere('kode_skema', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.periode-skema.index',
            compact('periodeSkemas', 'search')
        );
    }

    public function create()
    {
        $periodeSkema = new PeriodeSkema();

        $periodes = Periode::orderBy('tanggal_mulai', 'desc')->get();

        $tahunAnggarans = TahunAnggaran::orderByDesc('tahun')->get();

        $skemas = Skema::with('jenisSkema')
            ->orderBy('nama_skema')
            ->get();

        return view('admin.periode-skema.create', compact(
            'periodeSkema',
            'periodes',
            'tahunAnggarans',
            'skemas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode_id' => [
                'required',
                'exists:periode,id',
            ],
            'tahun_anggaran_id' => [
                'required',
                'exists:tahun_anggaran,id',
            ],
            'skema_id' => [
                'required',
                'exists:skema,id',
            ],
            'status_periode_skema' => [
                'required',
                'boolean',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'periode_id.required' => 'Periode wajib dipilih.',
            'periode_id.exists' => 'Periode yang dipilih tidak valid.',
            'tahun_anggaran_id.required' => 'Tahun anggaran wajib dipilih.',
            'tahun_anggaran_id.exists' => 'Tahun anggaran yang dipilih tidak valid.',
            'skema_id.required' => 'Skema wajib dipilih.',
            'skema_id.exists' => 'Skema yang dipilih tidak valid.',
            'status_periode_skema.required' => 'Status wajib dipilih.',
        ]);

        $duplicate = PeriodeSkema::where('periode_id', $validated['periode_id'])
            ->where('tahun_anggaran_id', $validated['tahun_anggaran_id'])
            ->where('skema_id', $validated['skema_id'])
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'skema_id' => 'Kombinasi periode, tahun anggaran, dan skema tersebut sudah terdaftar.',
                ]);
        }

        PeriodeSkema::create($validated);

        return redirect()
            ->route('admin.periode-skema.index')
            ->with('success', 'Periode-Skema berhasil ditambahkan.');
    }

    public function show(PeriodeSkema $periodeSkema)
    {
        $periodeSkema->load([
            'periode',
            'tahunAnggaran',
            'skema.jenisSkema',
        ]);

        return view('admin.periode-skema.show', compact('periodeSkema'));
    }

    public function edit(PeriodeSkema $periodeSkema)
    {
        $periodes = Periode::orderBy('tanggal_mulai', 'desc')->get();

        $tahunAnggarans = TahunAnggaran::orderByDesc('tahun')->get();

        $skemas = Skema::with('jenisSkema')
            ->orderBy('nama_skema')
            ->get();

        return view('admin.periode-skema.edit', compact(
            'periodeSkema',
            'periodes',
            'tahunAnggarans',
            'skemas'
        ));
    }

    public function update(Request $request, PeriodeSkema $periodeSkema)
    {
        $validated = $request->validate([
            'periode_id' => [
                'required',
                'exists:periode,id',
            ],
            'tahun_anggaran_id' => [
                'required',
                'exists:tahun_anggaran,id',
            ],
            'skema_id' => [
                'required',
                'exists:skema,id',
            ],
            'status_periode_skema' => [
                'required',
                'boolean',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'periode_id.required' => 'Periode wajib dipilih.',
            'periode_id.exists' => 'Periode yang dipilih tidak valid.',
            'tahun_anggaran_id.required' => 'Tahun anggaran wajib dipilih.',
            'tahun_anggaran_id.exists' => 'Tahun anggaran yang dipilih tidak valid.',
            'skema_id.required' => 'Skema wajib dipilih.',
            'skema_id.exists' => 'Skema yang dipilih tidak valid.',
            'status_periode_skema.required' => 'Status wajib dipilih.',
        ]);

        $duplicate = PeriodeSkema::where('periode_id', $validated['periode_id'])
            ->where('tahun_anggaran_id', $validated['tahun_anggaran_id'])
            ->where('skema_id', $validated['skema_id'])
            ->where('id', '!=', $periodeSkema->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'skema_id' => 'Kombinasi periode, tahun anggaran, dan skema tersebut sudah terdaftar.',
                ]);
        }

        $periodeSkema->update($validated);

        return redirect()
            ->route('admin.periode-skema.index')
            ->with('success', 'Periode-Skema berhasil diperbarui.');
    }

    public function destroy(PeriodeSkema $periodeSkema)
    {
        $periodeSkema->delete();

        return redirect()
            ->route('admin.periode-skema.index')
            ->with('success', 'Periode-Skema berhasil dihapus.');
    }
}
