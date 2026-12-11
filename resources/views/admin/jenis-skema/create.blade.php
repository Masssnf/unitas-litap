
@extends('layouts.admin')

@section('page-title', 'Tambah Jenis Skema')

@section('content')
<div class="space-y-6">

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Tambah Jenis Skema</h1>
        <p class="mt-1 text-sm text-gray-500">
            Tambahkan data jenis skema baru ke dalam sistem.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <form action="{{ route('admin.jenis-skema.store') }}" method="POST">
            @include('admin.jenis-skema._form')
        </form>

    </div>

</div>
@endsection
