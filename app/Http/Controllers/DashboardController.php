<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('Super Admin')) {
            return redirect()->route(
                'dashboard.super-admin.index'
            );
        }

        if ($user->hasRole('Admin LPPM')) {
            return redirect()->route(
                'dashboard.admin.index'
            );
        }

        if ($user->hasRole('Dosen')) {
            return redirect()->route(
                'dosen.index'
            );
        }

        if ($user->hasRole('Reviewer')) {
            return redirect()->route(
                'dashboard.reviewer.index'
            );
        }

        if ($user->hasRole('Pimpinan')) {
            return redirect()->route(
                'dashboard.pimpinan.index'
            );
        }

        abort(403, 'Akun Anda tidak memiliki akses ke halaman ini.');
    }
}
