<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDosenProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Pastikan akun Dosen sudah terhubung dengan Master Data Dosen.
        $dosen = $user?->dosen;

        if (!$dosen) {
            return redirect()
                ->route('dosen.profil.show')
                ->with(
                    'warning',
                    'Data dosen belum terhubung dengan akun Anda. Silakan hubungi Admin LPPM.'
                );
        }

        // Periksa kelengkapan data Master Dosen.
        $kolomWajib = [
            'nidn',
            'nama_dosen',
            'jenis_kelamin',
            'email',
            'telepon_dosen',
            'alamat_dosen',
            'fakultas_id',
            'prodi_id',
        ];

        foreach ($kolomWajib as $kolom) {
            if (blank($dosen->{$kolom})) {
                return redirect()
                    ->route('dosen.profil.show')
                    ->with(
                        'warning',
                        'Data profil dosen Anda belum lengkap. Silakan hubungi Admin LPPM untuk melakukan pemeriksaan dan pembaruan data.'
                    );
            }
        }

        return $next($request);
    }
}
