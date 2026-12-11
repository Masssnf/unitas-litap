@extends('layouts.admin')

@section('page-title', 'Tambah Dosen')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">
            Tambah Dosen
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Tambahkan data dosen Universitas Islam Tasikmalaya.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-base font-semibold text-gray-800">
                Informasi Dosen
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Kolom bertanda * wajib diisi.
            </p>
        </div>

        @if ($fakultas->isEmpty())
            <div class="mb-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Belum ada data fakultas. Silakan tambahkan fakultas dan program studi terlebih dahulu.
                <a href="{{ route('admin.fakultas.create') }}" class="ml-1 font-semibold underline">
                    Tambah Fakultas
                </a>
            </div>
        @endif

        <form action="{{ route('admin.dosen.store') }}" method="POST">
            @include('admin.dosen._form')
        </form>

    </div>

@endsection
