@extends('layouts.admin')

@section('page-title', 'Tambah Jenis Reviewer')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Tambah Jenis Reviewer</h1>
        <p class="mt-1 text-sm text-gray-500">
            Tambahkan jenis reviewer untuk kebutuhan pengelolaan reviewer LPPM.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-base font-semibold text-gray-800">Informasi Jenis Reviewer</h2>
            <p class="mt-1 text-xs text-gray-500">Kolom bertanda * wajib diisi.</p>
        </div>

        <form action="{{ route('admin.jenis-reviewer.store') }}" method="POST">
            @include('admin.jenis-reviewer._form')
        </form>
    </div>
@endsection
