<?php

use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\FakultasController;
use App\Http\Controllers\Admin\JenisReviewerController;
use App\Http\Controllers\Admin\JenisSkemaController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\PeriodeSkemaController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\ReviewerController;
use App\Http\Controllers\Admin\SkemaController;
use App\Http\Controllers\Admin\TahunAnggaranController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dosen\ProfilDosenController;
use App\Http\Controllers\Dosen\ProposalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [
    DashboardController::class,
    'index'
])->middleware('auth')->name('dashboard');

Route::middleware([
    'auth',
    'role:Super Admin'
])->prefix('dashboard/super-admin')
    ->name('dashboard.super-admin.')
    ->group(function () {
        Route::view('/', 'dashboards.super-admin')
            ->name('index');

        // Route::resource('users',UserController::class)
        //     ->parameters(['users' => 'user']);
    });

Route::middleware(['auth', 'role:Super Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class);
    });

Route::middleware([
    'auth',
    'role:Admin LPPM'
])->prefix('dashboard/admin')
    ->name('dashboard.admin.')
    ->group(function () {
        Route::view('/', 'dashboards.admin')
            ->name('index');
    });


// Route::middleware(['auth', 'role:Dosen'])
//     ->prefix('dashboard/dosen')
//     ->name('dosen.')
//     ->group(function () {

//         // Dashboard Dosen
//         Route::view('/', 'dashboards.dosen')
//             ->name('index');

//         // Profil Dosen
//         Route::get('/profil', [ProfilDosenController::class, 'show'])
//             ->name('profil.show');

//         Route::get('/profil/edit', [ProfilDosenController::class, 'edit'])
//             ->name('profil.edit');

//         Route::put('/profil', [ProfilDosenController::class, 'update'])
//             ->name('profil.update');
//     });

Route::middleware(['auth', 'role:Dosen'])
    ->prefix('dashboard/dosen')
    ->name('dosen.')
    ->group(function () {

        Route::view('/', 'dashboards.dosen')->name('index');

        // Profil Dosen hanya untuk melihat informasi.
        Route::get('/profil', [
            ProfilDosenController::class,
            'show'
        ])->name('profil.show');

        Route::get('/profil/edit', [
            ProfilDosenController::class,
            'edit'
        ])->name('profil.edit');

        Route::put('/profil', [
            ProfilDosenController::class,
            'update'
        ])->name('profil.update');
    });

Route::middleware([
    'auth',
    'role:Dosen',
    'dosen.profil.lengkap'
])
    ->prefix('dashboard/dosen')
    ->name('dosen.')
    ->group(function () {

        // Daftar skema yang tersedia untuk pendaftaran.
        Route::get('/proposal', [
            ProposalController::class,
            'index'
        ])->name('proposal.index');

        Route::get('/proposal/{periodeSkema}/create', [
            ProposalController::class,
            'create'
        ])->name('proposal.create');

        Route::post('/proposal/{periodeSkema}', [
            ProposalController::class,
            'store'
        ])->name('proposal.store');

        Route::get('/proposal/{proposal}/edit', [
            ProposalController::class,
            'edit'
        ])->name('proposal.edit');

        Route::put('/proposal/{proposal}', [
            ProposalController::class,
            'update'
        ])->name('proposal.update');

        Route::get('/proposal/{proposal}', [
            ProposalController::class,
            'show'
        ])->name('proposal.show');
    });

Route::middleware([
    'auth',
    'role:Reviewer'
])->prefix('dashboard/reviewer')
    ->name('dashboard.reviewer.')
    ->group(function () {
        Route::view('/', 'dashboards.reviewer')
            ->name('index');
    });

Route::middleware([
    'auth',
    'role:Pimpinan'
])->prefix('dashboard/pimpinan')
    ->name('dashboard.pimpinan.')
    ->group(function () {
        Route::view('/', 'dashboards.pimpinan')
            ->name('index');
    });

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Super Admin|Admin LPPM'])
    ->group(function () {
        Route::resource('fakultas', FakultasController::class)
            ->parameters([
                'fakultas' => 'fakultas',
            ]);

        Route::resource('prodi', ProdiController::class)
            ->parameters([
                'prodi' => 'prodi',
            ]);

        Route::resource('dosen', DosenController::class)
            ->parameters([
                'dosen' => 'dosen',
            ]);

        Route::get('/fakultas/{fakultas}/prodi', [
            DosenController::class,
            'getProdi'
        ])->name('fakultas.prodi');

        Route::resource('jenis-reviewer', JenisReviewerController::class)
            ->parameters(['jenis-reviewer' => 'jenisReviewer']);

        Route::resource('reviewer', ReviewerController::class)
            ->parameters(['reviewer' => 'reviewer']);

        Route::resource('periode', PeriodeController::class)
            ->parameters(['periode' => 'periode']);

        Route::resource('tahun-anggaran', TahunAnggaranController::class)
            ->parameters(['tahun-anggaran' => 'tahunAnggaran']);

        Route::resource('jenis-skema', JenisSkemaController::class)
            ->parameters(['jenis-skema' => 'jenisSkema']);

        Route::resource('skema', SkemaController::class)
            ->parameters(['skema' => 'skema']);

        Route::resource('periode-skema', PeriodeSkemaController::class)
            ->parameters(['periode-skema' => 'periodeSkema']);


        // Route::resource('users',UserController::class)
        //     ->parameters(['users' => 'user']);
    });
require __DIR__ . '/auth.php';

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
