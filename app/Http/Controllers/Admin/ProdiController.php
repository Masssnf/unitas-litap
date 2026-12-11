<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ProdiController extends Controller
{
    /**
     * Menampilkan daftar program studi.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $prodi = Prodi::with('fakultas')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_prodi', 'like', "%{$search}%")
                        ->orWhere('nama_prodi', 'like', "%{$search}%")
                        ->orWhereHas('fakultas', function ($fakultas) use ($search) {
                            $fakultas->where('nama_fakultas', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.prodi.index', compact('prodi', 'search'));
    }

    /**
     * Menampilkan form tambah program studi.
     */
    public function create()
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        return view('admin.prodi.create', [
            'prodi' => new Prodi(),
            'fakultas' => $fakultas,
        ]);
    }

    /**
     * Menyimpan program studi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => [
                'required',
                'string',
                'max:20',
                'unique:prodi,kode_prodi',
            ],
            'nama_prodi' => [
                'required',
                'string',
                'max:255',
            ],
            'jenjang_prodi' => [
                'required',
                'string',
                'max:20',
            ],
            'nama_kaprodi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email_kaprodi' => [
                'nullable',
                'email',
                'max:255',
            ],
            'telepon_kaprodi' => [
                'nullable',
                'string',
                'max:20',
            ],
            'status_prodi' => [
                'required',
                'boolean',
            ],
            'fakultas_id' => [
                'required',
                'exists:fakultas,id',
            ],
        ]);

        Prodi::create($validated);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Data program studi berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit program studi.
     */
    public function edit(Prodi $prodi)
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        return view('admin.prodi.edit', compact('prodi', 'fakultas'));
    }

    /**
     * Memperbarui program studi.
     */
    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => [
                'required',
                'string',
                'max:20',
                Rule::unique('prodi', 'kode_prodi')->ignore($prodi->id),
            ],
            'nama_prodi' => [
                'required',
                'string',
                'max:255',
            ],
            'jenjang_prodi' => [
                'required',
                'string',
                'max:20',
            ],
            'nama_kaprodi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email_kaprodi' => [
                'nullable',
                'email',
                'max:255',
            ],
            'telepon_kaprodi' => [
                'nullable',
                'string',
                'max:20',
            ],
            'status_prodi' => [
                'required',
                'boolean',
            ],
            'fakultas_id' => [
                'required',
                'exists:fakultas,id',
            ],
        ]);

        $prodi->update($validated);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Data program studi berhasil diperbarui.');
    }

    public function show(Prodi $prodi)
    {
        $prodi->load([
            'fakultas',
            'dosen',
        ]);

        $jumlahDosen = $prodi->dosen->count();

        return view('admin.prodi.show', compact(
            'prodi',
            'jumlahDosen'
        ));
    }

    /**
     * Menghapus program studi.
     */
    public function destroy(Prodi $prodi)
    {
        try {
            $prodi->delete();

            return redirect()
                ->route('admin.prodi.index')
                ->with('success', 'Data program studi berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.prodi.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih digunakan oleh data dosen atau data terkait lainnya.');
        }
    }
}
