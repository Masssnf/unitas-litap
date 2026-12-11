<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSkema;
use App\Models\Skema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkemaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $skemas = Skema::with('jenisSkema')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_skema', 'like', "%{$search}%")
                        ->orWhere('nama_skema', 'like', "%{$search}%")
                        ->orWhereHas('jenisSkema', function ($jenis) use ($search) {
                            $jenis->where('nama_jenis_skema', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_skema')
            ->paginate(10)
            ->withQueryString();

        return view('admin.skema.index', compact('skemas', 'search'));
    }

    public function create()
    {
        $skema = new Skema();

        $jenisSkemas = JenisSkema::where('status_jenis_skema', true)
            ->orderBy('nama_jenis_skema')
            ->get();

        return view('admin.skema.create', compact('skema', 'jenisSkemas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_skema_id' => [
                'required',
                'exists:jenis_skema,id',
            ],
            'kode_skema' => [
                'required',
                'string',
                'max:30',
                'unique:skema,kode_skema',
            ],
            'nama_skema' => [
                'required',
                'string',
                'max:150',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status_skema' => [
                'required',
                'boolean',
            ],
        ], [
            'jenis_skema_id.required' => 'Jenis skema wajib dipilih.',
            'jenis_skema_id.exists' => 'Jenis skema yang dipilih tidak valid.',
            'kode_skema.required' => 'Kode skema wajib diisi.',
            'kode_skema.unique' => 'Kode skema sudah digunakan.',
            'nama_skema.required' => 'Nama skema wajib diisi.',
            'status_skema.required' => 'Status wajib dipilih.',
        ]);

        Skema::create($validated);

        return redirect()
            ->route('admin.skema.index')
            ->with('success', 'Skema berhasil ditambahkan.');
    }

    public function show(Skema $skema)
    {
        $skema->load('jenisSkema');

        return view('admin.skema.show', compact('skema'));
    }

    public function edit(Skema $skema)
    {
        $jenisSkemas = JenisSkema::orderBy('nama_jenis_skema')->get();

        return view('admin.skema.edit', compact('skema', 'jenisSkemas'));
    }

    public function update(Request $request, Skema $skema)
    {
        $validated = $request->validate([
            'jenis_skema_id' => [
                'required',
                'exists:jenis_skema,id',
            ],
            'kode_skema' => [
                'required',
                'string',
                'max:30',
                Rule::unique('skema', 'kode_skema')->ignore($skema->id),
            ],
            'nama_skema' => [
                'required',
                'string',
                'max:150',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status_skema' => [
                'required',
                'boolean',
            ],
        ], [
            'jenis_skema_id.required' => 'Jenis skema wajib dipilih.',
            'jenis_skema_id.exists' => 'Jenis skema yang dipilih tidak valid.',
            'kode_skema.required' => 'Kode skema wajib diisi.',
            'kode_skema.unique' => 'Kode skema sudah digunakan.',
            'nama_skema.required' => 'Nama skema wajib diisi.',
            'status_skema.required' => 'Status wajib dipilih.',
        ]);

        $skema->update($validated);

        return redirect()
            ->route('admin.skema.index')
            ->with('success', 'Skema berhasil diperbarui.');
    }

    public function destroy(Skema $skema)
    {
        // Relasi ke Periode-Skema akan diperiksa setelah modul tersebut dibuat.
        $skema->delete();

        return redirect()
            ->route('admin.skema.index')
            ->with('success', 'Skema berhasil dihapus.');
    }
}
