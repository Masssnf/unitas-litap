<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class DosenController extends Controller
{
    /**
     * Menampilkan daftar dosen.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dosen = Dosen::with(['fakultas', 'prodi'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nidn', 'like', "%{$search}%")
                        ->orWhere('nama_dosen', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('fakultas', function ($fakultas) use ($search) {
                            $fakultas->where('nama_fakultas', 'like', "%{$search}%");
                        })
                        ->orWhereHas('prodi', function ($prodi) use ($search) {
                            $prodi->where('nama_prodi', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.dosen.index', compact('dosen', 'search'));
    }

    /**
     * Menampilkan form tambah dosen.
     */
    public function create()
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        return view('admin.dosen.create', [
            'dosen' => new Dosen(),
            'fakultas' => $fakultas,
            'prodi' => collect(),
        ]);
    }

    /**
     * Menyimpan data dosen.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => [
                'required',
                'string',
                'max:30',
                'unique:dosen,nidn',
            ],
            'nama_dosen' => [
                'required',
                'string',
                'max:255',
            ],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['L', 'P']),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:dosen,email',
            ],
            'telepon_dosen' => [
                'nullable',
                'string',
                'max:20',
            ],
            'alamat_dosen' => [
                'nullable',
                'string',
            ],
            'status_dosen' => [
                'required',
                'boolean',
            ],
            'fakultas_id' => [
                'required',
                'exists:fakultas,id',
            ],
            'prodi_id' => [
                'required',
                Rule::exists('prodi', 'id')->where(function ($query) use ($request) {
                    $query->where('fakultas_id', $request->fakultas_id);
                }),
            ],
        ], [
            'prodi_id.exists' => 'Program studi tidak sesuai dengan fakultas yang dipilih.',
        ]);

        Dosen::create($validated);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit dosen.
     */
    public function edit(Dosen $dosen)
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        $prodi = Prodi::where('fakultas_id', $dosen->fakultas_id)
            ->orderBy('nama_prodi')
            ->get();

        return view('admin.dosen.edit', compact(
            'dosen',
            'fakultas',
            'prodi'
        ));
    }

    /**
     * Memperbarui data dosen.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn' => [
                'required',
                'string',
                'max:30',
                Rule::unique('dosen', 'nidn')->ignore($dosen->id),
            ],
            'nama_dosen' => [
                'required',
                'string',
                'max:255',
            ],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['L', 'P']),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('dosen', 'email')->ignore($dosen->id),
            ],
            'telepon_dosen' => [
                'nullable',
                'string',
                'max:20',
            ],
            'alamat_dosen' => [
                'nullable',
                'string',
            ],
            'status_dosen' => [
                'required',
                'boolean',
            ],
            'fakultas_id' => [
                'required',
                'exists:fakultas,id',
            ],
            'prodi_id' => [
                'required',
                Rule::exists('prodi', 'id')->where(function ($query) use ($request) {
                    $query->where('fakultas_id', $request->fakultas_id);
                }),
            ],
        ], [
            'prodi_id.exists' => 'Program studi tidak sesuai dengan fakultas yang dipilih.',
        ]);

        $dosen->update($validated);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function show(Dosen $dosen)
    {
        // Mengambil data Fakultas dan Program Studi
        $dosen->load([
            'fakultas',
            'prodi',
        ]);

        return view('admin.dosen.show', compact('dosen'));
    }

    /**
     * Menghapus data dosen.
     */
    public function destroy(Dosen $dosen)
    {
        try {
            $dosen->delete();

            return redirect()
                ->route('admin.dosen.index')
                ->with('success', 'Data dosen berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.dosen.index')
                ->with('error', 'Data dosen tidak dapat dihapus karena masih digunakan pada data reviewer atau data terkait lainnya.');
        }
    }

    /**
     * Mengambil daftar program studi berdasarkan fakultas.
     */
    public function getProdi(Fakultas $fakultas)
    {
        $prodi = Prodi::where('fakultas_id', $fakultas->id)
            ->where('status_prodi', true)
            ->orderBy('nama_prodi')
            ->get(['id', 'nama_prodi', 'jenjang_prodi']);

        return response()->json($prodi);
    }
}
