@extends('layouts.admin')

@section('page-title', 'Dashboard Admin LPPM')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Dashboard Admin LPPM</h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan pengelolaan penelitian dan pengabdian.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card title="Total Proposal" value="0" description="Proposal yang masuk" />
        <x-admin.stat-card title="Menunggu Verifikasi" value="0" description="Perlu diperiksa" />
        <x-admin.stat-card title="Menunggu Reviewer" value="0" description="Belum ditugaskan" />
        <x-admin.stat-card title="Periode Aktif" value="0" description="Periode berjalan" />
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="text-base font-semibold text-gray-900">Pusat Pengelolaan LPPM</h3>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Admin LPPM bertanggung jawab mengelola data akademik,
            periode dan skema, memverifikasi proposal, menetapkan reviewer,
            serta memantau laporan kegiatan.
        </p>

        <div class="mt-5 rounded-lg bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-700">Informasi</p>
            <p class="mt-1 text-sm text-gray-500">
                Data pengajuan dan verifikasi akan ditampilkan setelah modul proposal tersedia.
            </p>
        </div>
    </div>

@endsection
