@extends('layouts.admin')

@section('page-title', 'Dashboard Dosen')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Dashboard Dosen</h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan pengajuan penelitian dan pengabdian Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card title="Proposal Saya" value="0" description="Seluruh proposal Anda" />
        <x-admin.stat-card title="Draft" value="0" description="Belum diajukan" />
        <x-admin.stat-card title="Dalam Proses" value="0" description="Sedang diperiksa atau dinilai" />
        <x-admin.stat-card title="Diterima" value="0" description="Proposal yang lolos" />
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="text-base font-semibold text-gray-900">Informasi Pengajuan</h3>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Dosen dapat menggunakan sistem ini untuk melihat periode yang tersedia,
            mengajukan proposal, mengunggah dokumen persyaratan, dan memantau
            hasil verifikasi maupun penilaian.
        </p>

        <div class="mt-5 rounded-lg border border-dashed border-gray-300 p-6 text-center">
            <p class="text-sm font-medium text-gray-700">Belum ada proposal</p>
            <p class="mt-1 text-xs text-gray-500">
                Proposal yang Anda buat akan ditampilkan di sini.
            </p>
        </div>
    </div>

@endsection
