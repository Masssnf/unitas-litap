@extends('layouts.admin')

@section('page-title', 'Tambah Skema')

@section('content')
    <div class="space-y-6">

        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-800">Tambah Skema</h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan data skema baru ke dalam sistem.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <form action="{{ route('admin.skema.store') }}" method="POST">
                @include('admin.skema._form')
            </form>
        </div>

    </div>
@endsection
