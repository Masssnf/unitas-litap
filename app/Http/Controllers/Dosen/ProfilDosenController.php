<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfilDosenController extends Controller
{
    /**
     * Menampilkan profil Dosen.
     */
    public function show(Request $request)
    {
        $dosen = $request->user()
            ->dosen()
            ->with(['fakultas', 'prodi'])
            ->first();

        return view('dosen.profil.show', compact('dosen'));
    }

    /**
     * Menampilkan formulir edit profil.
     */
    public function edit(Request $request)
    {
        $dosen = $request->user()->dosen;

        if (!$dosen) {
            return redirect()
                ->route('dosen.profil.show')
                ->with('error', 'Data Dosen belum terhubung dengan akun Anda. Hubungi Admin LPPM.');
        }

        return view('dosen.profil.edit', compact('dosen'));
    }

    /**
     * Memperbarui data pribadi Dosen.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $dosen = $user->dosen;

        if (!$dosen) {
            return redirect()
                ->route('dosen.profil.show')
                ->with('error', 'Data Dosen belum terhubung dengan akun Anda. Hubungi Admin LPPM.');
        }

        $validated = $request->validate([
            'nama_dosen' => [
                'required',
                'string',
                'max:255',
            ],

            'jenis_kelamin' => [
                'required',
                'string',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('dosen', 'email')->ignore($dosen->id),
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'telepon_dosen' => [
                'required',
                'string',
                'max:20',
            ],

            'alamat_dosen' => [
                'required',
                'string',
            ],
        ], [
            'nama_dosen.required' => 'Nama dosen wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
            'telepon_dosen.required' => 'Nomor telepon wajib diisi.',
            'alamat_dosen.required' => 'Alamat wajib diisi.',
        ]);

        DB::transaction(function () use ($dosen, $user, $validated) {

            // Update data pribadi pada Master Data Dosen.
            $dosen->nama_dosen = $validated['nama_dosen'];
            $dosen->jenis_kelamin = $validated['jenis_kelamin'];
            $dosen->email = $validated['email'];
            $dosen->telepon_dosen = $validated['telepon_dosen'];
            $dosen->alamat_dosen = $validated['alamat_dosen'];

            $dosen->save();

            // Sinkronisasi email akun login.
            $user->email = $validated['email'];
            $user->save();
        });

        return redirect()
            ->route('dosen.profil.show')
            ->with('success', 'Profil Dosen berhasil diperbarui.');
    }
}
