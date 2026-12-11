@extends('layouts.admin')

@section('page-title', 'Tambah Tahun Anggaran')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Tambah Tahun Anggaran</h1>
        <p class="mt-1 text-sm text-gray-500">
            Tambahkan tahun anggaran untuk pendanaan program LPPM.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-base font-semibold text-gray-800">Informasi Tahun Anggaran</h2>
            <p class="mt-1 text-xs text-gray-500">Kolom bertanda * wajib diisi.</p>
        </div>

        <form action="{{ route('admin.tahun-anggaran.store') }}" method="POST">
            @include('admin.tahun-anggaran._form')
        </form>
    </div>
@endsection
