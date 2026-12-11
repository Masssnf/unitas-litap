@extends('layouts.admin')

@section('page-title', 'Dashboard Reviewer')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Dashboard Reviewer</h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan penugasan dan penilaian proposal.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card title="Total Penugasan" value="0" description="Proposal yang ditugaskan" />
        <x-admin.stat-card title="Belum Dinilai" value="0" description="Menunggu penilaian" />
        <x-admin.stat-card title="Dalam Penilaian" value="0" description="Sedang dikerjakan" />
        <x-admin.stat-card title="Selesai" value="0" description="Penilaian telah dikirim" />
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="text-base font-semibold text-gray-900">Penugasan Review</h3>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Reviewer dapat memeriksa proposal yang ditugaskan, membaca dokumen,
            memberikan penilaian sesuai kriteria, dan mengirimkan hasil review
            kepada Admin LPPM.
        </p>

        <div class="mt-5 rounded-lg border border-dashed border-gray-300 p-6 text-center">
            <p class="text-sm font-medium text-gray-700">Belum ada penugasan</p>
            <p class="mt-1 text-xs text-gray-500">
                Proposal yang ditugaskan akan ditampilkan di sini.
            </p>
        </div>
    </div>

@endsection
