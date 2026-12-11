<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSkema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisSkemaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $jenisSkemas = JenisSkema::query()
            ->when($search, function ($query) use ($search) {
                $query->where('kode_jenis_skema', 'like', "%{$search}%")
                    ->orWhere('nama_jenis_skema', 'like', "%{$search}%");
            })
            ->orderBy('nama_jenis_skema')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jenis-skema.index', compact(
            'jenisSkemas',
            'search'
        ));
    }

    public function create()
    {
        $jenisSkema = new JenisSkema();

        return view('admin.jenis-skema.create', compact('jenisSkema'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_jenis_skema' => [
                'required',
                'string',
                'max:20',
                'unique:jenis_skema,kode_jenis_skema',
            ],
            'nama_jenis_skema' => [
                'required',
                'string',
                'max:150',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status_jenis_skema' => [
                'required',
                'boolean',
            ],
        ], [
            'kode_jenis_skema.required' => 'Kode jenis skema wajib diisi.',
            'kode_jenis_skema.unique' => 'Kode jenis skema sudah digunakan.',
            'nama_jenis_skema.required' => 'Nama jenis skema wajib diisi.',
            'status_jenis_skema.required' => 'Status wajib dipilih.',
        ]);

        JenisSkema::create($validated);

        return redirect()
            ->route('admin.jenis-skema.index')
            ->with('success', 'Jenis skema berhasil ditambahkan.');
    }

    public function show(JenisSkema $jenisSkema)
    {
        return view('admin.jenis-skema.show', compact('jenisSkema'));
    }

    public function edit(JenisSkema $jenisSkema)
    {
        return view('admin.jenis-skema.edit', compact('jenisSkema'));
    }

    public function update(Request $request, JenisSkema $jenisSkema)
    {
        $validated = $request->validate([
            'kode_jenis_skema' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jenis_skema', 'kode_jenis_skema')
                    ->ignore($jenisSkema->id),
            ],
            'nama_jenis_skema' => [
                'required',
                'string',
                'max:150',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status_jenis_skema' => [
                'required',
                'boolean',
            ],
        ], [
            'kode_jenis_skema.required' => 'Kode jenis skema wajib diisi.',
            'kode_jenis_skema.unique' => 'Kode jenis skema sudah digunakan.',
            'nama_jenis_skema.required' => 'Nama jenis skema wajib diisi.',
            'status_jenis_skema.required' => 'Status wajib dipilih.',
        ]);

        $jenisSkema->update($validated);

        return redirect()
            ->route('admin.jenis-skema.index')
            ->with('success', 'Jenis skema berhasil diperbarui.');
    }

    public function destroy(JenisSkema $jenisSkema)
    {
        $jenisSkema->delete();

        return redirect()
            ->route('admin.jenis-skema.index')
            ->with('success', 'Jenis skema berhasil dihapus.');
    }
}
