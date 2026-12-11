<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class FakultasController extends Controller
{
    /**
     * Menampilkan daftar fakultas.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $fakultas = Fakultas::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_fakultas', 'like', "%{$search}%")
                        ->orWhere('nama_fakultas', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.fakultas.index', compact(
            'fakultas',
            'search'
        ));
    }

    /**
     * Menampilkan form tambah fakultas.
     */
    public function create()
    {
        return view('admin.fakultas.create', [
            'fakultas' => new Fakultas(),
        ]);
    }

    /**
     * Menyimpan fakultas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_fakultas' => [
                'required',
                'string',
                'max:20',
                'unique:fakultas,kode_fakultas',
            ],
            'nama_fakultas' => [
                'required',
                'string',
                'max:255',
            ],
            'nama_dekan' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email_dekan' => [
                'nullable',
                'email',
                'max:255',
            ],
            'telepon_dekan' => [
                'nullable',
                'string',
                'max:20',
            ],
            'status_fakultas' => [
                'required',
                'boolean',
            ],
        ]);

        Fakultas::create($validated);

        return redirect()
            ->route('admin.fakultas.index')
            ->with('success', 'Data fakultas berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit fakultas.
     */
    public function edit(Fakultas $fakultas)
    {
        return view('admin.fakultas.edit', compact('fakultas'));
    }

    /**
     * Memperbarui data fakultas.
     */
    public function update(Request $request, Fakultas $fakultas)
    {
        $validated = $request->validate([
            'kode_fakultas' => [
                'required',
                'string',
                'max:20',
                Rule::unique('fakultas', 'kode_fakultas')
                    ->ignore($fakultas->id),
            ],
            'nama_fakultas' => [
                'required',
                'string',
                'max:255',
            ],
            'nama_dekan' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email_dekan' => [
                'nullable',
                'email',
                'max:255',
            ],
            'telepon_dekan' => [
                'nullable',
                'string',
                'max:20',
            ],
            'status_fakultas' => [
                'required',
                'boolean',
            ],
        ]);

        $fakultas->update($validated);

        return redirect()
            ->route('admin.fakultas.index')
            ->with('success', 'Data fakultas berhasil diperbarui.');
    }

    public function show(Fakultas $fakultas)
    {
        $fakultas->load([
            'prodi' => function ($query) {
                $query->orderBy('nama_prodi', 'asc');
            }
        ]);

        $jumlahProdi = $fakultas->prodi->count();

        return view('admin.fakultas.show', compact(
            'fakultas',
            'jumlahProdi'
        ));
    }

    /**
     * Menghapus data fakultas.
     */
    public function destroy(Fakultas $fakultas)
    {
        try {
            $fakultas->delete();

            return redirect()
                ->route('admin.fakultas.index')
                ->with('success', 'Data fakultas berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.fakultas.index')
                ->with('error', 'Fakultas tidak dapat dihapus karena masih memiliki program studi atau data terkait.');
        }
    }
}
