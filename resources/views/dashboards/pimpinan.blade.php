@extends('layouts.admin')

@section('page-title', 'Dashboard Pimpinan')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Dashboard Pimpinan</h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan hasil penelitian dan pengabdian UNITAS.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card title="Total Proposal" value="0" description="Proposal yang diajukan" />
        <x-admin.stat-card title="Menunggu Persetujuan" value="0" description="Perlu keputusan" />
        <x-admin.stat-card title="Disetujui" value="0" description="Proposal yang disetujui" />
        <x-admin.stat-card title="Laporan Kegiatan" value="0" description="Laporan yang masuk" />
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="text-base font-semibold text-gray-900">Ringkasan Pimpinan</h3>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Pimpinan dapat memantau rekapitulasi proposal, melihat hasil penilaian
            reviewer, memberikan persetujuan penerima pendanaan, dan memantau
            pelaksanaan kegiatan.
        </p>

        <div class="mt-5 rounded-lg bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-700">Informasi persetujuan</p>
            <p class="mt-1 text-sm text-gray-500">
                Data proposal yang memerlukan persetujuan akan ditampilkan di sini.
            </p>
        </div>
    </div>

@endsection
