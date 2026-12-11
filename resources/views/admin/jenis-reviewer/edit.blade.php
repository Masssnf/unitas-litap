@extends('layouts.admin')

@section('page-title', 'Edit Jenis Reviewer')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Edit Jenis Reviewer</h1>
        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi jenis reviewer.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-base font-semibold text-gray-800">Informasi Jenis Reviewer</h2>
            <p class="mt-1 text-xs text-gray-500">Periksa kembali data sebelum menyimpan perubahan.</p>
        </div>

        <form action="{{ route('admin.jenis-reviewer.update', ['jenisReviewer' => $jenisReviewer->id]) }}" method="POST">
            @include('admin.jenis-reviewer._form')
        </form>
    </div>
@endsection
