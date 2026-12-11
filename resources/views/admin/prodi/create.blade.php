@extends('layouts.admin')

@section('page-title', 'Tambah Program Studi')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">
            Tambah Program Studi
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Tambahkan program studi dan tentukan fakultas induknya.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-base font-semibold text-gray-800">
                Informasi Program Studi
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Kolom bertanda * wajib diisi.
            </p>
        </div>

        <form action="{{ route('admin.prodi.store') }}" method="POST">
            @include('admin.prodi._form')
        </form>

    </div>

@endsection
