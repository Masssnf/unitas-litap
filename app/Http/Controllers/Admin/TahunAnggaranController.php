<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAnggaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TahunAnggaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $tahunAnggarans = TahunAnggaran::query()
            ->when($search, function ($query) use ($search) {
                $query->where('tahun', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->orderByDesc('tahun')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tahun-anggaran.index', compact(
            'tahunAnggarans',
            'search'
        ));
    }

    public function create()
    {
        $tahunAnggaran = new TahunAnggaran();

        return view('admin.tahun-anggaran.create', compact('tahunAnggaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => [
                'required',
                'integer',
                'digits:4',
                'unique:tahun_anggaran,tahun',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
            'status_tahun_anggaran' => [
                'required',
                'boolean',
            ],
        ], [
            'tahun.required' => 'Tahun anggaran wajib diisi.',
            'tahun.integer' => 'Tahun anggaran harus berupa angka.',
            'tahun.digits' => 'Tahun anggaran harus terdiri dari 4 digit.',
            'tahun.unique' => 'Tahun anggaran tersebut sudah terdaftar.',
        ]);

        TahunAnggaran::create($validated);

        return redirect()
            ->route('admin.tahun-anggaran.index')
            ->with('success', 'Data tahun anggaran berhasil ditambahkan.');
    }

    public function show(TahunAnggaran $tahunAnggaran)
    {
        $tahunAnggaran->load('periodeSkema');

        return view('admin.tahun-anggaran.show', compact('tahunAnggaran'));
    }

    public function edit(TahunAnggaran $tahunAnggaran)
    {
        return view('admin.tahun-anggaran.edit', compact('tahunAnggaran'));
    }

    public function update(Request $request, TahunAnggaran $tahunAnggaran)
    {
        $validated = $request->validate([
            'tahun' => [
                'required',
                'integer',
                'digits:4',
                Rule::unique('tahun_anggaran', 'tahun')->ignore($tahunAnggaran->id),
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
            'status_tahun_anggaran' => [
                'required',
                'boolean',
            ],
        ], [
            'tahun.required' => 'Tahun anggaran wajib diisi.',
            'tahun.integer' => 'Tahun anggaran harus berupa angka.',
            'tahun.digits' => 'Tahun anggaran harus terdiri dari 4 digit.',
            'tahun.unique' => 'Tahun anggaran tersebut sudah terdaftar.',
        ]);

        $tahunAnggaran->update($validated);

        return redirect()
            ->route('admin.tahun-anggaran.index')
            ->with('success', 'Data tahun anggaran berhasil diperbarui.');
    }

    public function destroy(TahunAnggaran $tahunAnggaran)
    {
        if ($tahunAnggaran->periodeSkema()->exists()) {
            return redirect()
                ->route('admin.tahun-anggaran.index')
                ->with('error', 'Tahun anggaran tidak dapat dihapus karena sudah digunakan pada Periode-Skema.');
        }

        $tahunAnggaran->delete();

        return redirect()
            ->route('admin.tahun-anggaran.index')
            ->with('success', 'Data tahun anggaran berhasil dihapus.');
    }
}
