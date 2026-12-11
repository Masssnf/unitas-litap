@extends('layouts.admin')

@section('page-title', 'Tambah Fakultas')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">
            Tambah Fakultas
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Tambahkan data fakultas Universitas Islam Tasikmalaya.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-base font-semibold text-gray-800">
                Informasi Fakultas
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Kolom bertanda * wajib diisi.
            </p>
        </div>

        <form action="{{ route('admin.fakultas.store') }}" method="POST">
            @include('admin.fakultas._form')
        </form>

    </div>

@endsection
