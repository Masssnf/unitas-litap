<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeriodeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $periodes = Periode::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_periode', 'like', "%{$search}%")
                        ->orWhere('nama_periode', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.periode.index', compact(
            'periodes',
            'search'
        ));
    }

    public function create()
    {
        $periode = new Periode();

        return view('admin.periode.create', compact('periode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_periode' => [
                'required',
                'string',
                'max:30',
                'unique:periode,kode_periode',
            ],
            'nama_periode' => [
                'required',
                'string',
                'max:100',
            ],
            'tanggal_mulai' => [
                'required',
                'date',
            ],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status_periode' => [
                'required',
                'boolean',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'kode_periode.required' => 'Kode periode wajib diisi.',
            'kode_periode.unique' => 'Kode periode sudah digunakan.',
            'nama_periode.required' => 'Nama periode wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        Periode::create($validated);

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Data periode berhasil ditambahkan.');
    }

    public function show(Periode $periode)
    {
        $periode->load('periodeSkema');

        return view('admin.periode.show', compact('periode'));
    }

    public function edit(Periode $periode)
    {
        return view('admin.periode.edit', compact('periode'));
    }

    public function update(Request $request, Periode $periode)
    {
        $validated = $request->validate([
            'kode_periode' => [
                'required',
                'string',
                'max:30',
                Rule::unique('periode', 'kode_periode')->ignore($periode->id),
            ],
            'nama_periode' => [
                'required',
                'string',
                'max:100',
            ],
            'tanggal_mulai' => [
                'required',
                'date',
            ],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status_periode' => [
                'required',
                'boolean',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'kode_periode.required' => 'Kode periode wajib diisi.',
            'kode_periode.unique' => 'Kode periode sudah digunakan.',
            'nama_periode.required' => 'Nama periode wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $periode->update($validated);

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Data periode berhasil diperbarui.');
    }

    public function destroy(Periode $periode)
    {
        if ($periode->periodeSkema()->exists()) {
            return redirect()
                ->route('admin.periode.index')
                ->with('error', 'Periode tidak dapat dihapus karena sudah digunakan pada Periode-Skema.');
        }

        $periode->delete();

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Data periode berhasil dihapus.');
    }
}
