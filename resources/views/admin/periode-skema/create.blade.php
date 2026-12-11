
@extends('layouts.admin')

@section('page-title', 'Tambah Periode-Skema')

@section('content')
<div class="space-y-6">

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Tambah Periode-Skema</h1>
        <p class="mt-1 text-sm text-gray-500">
            Hubungkan periode, tahun anggaran, dan skema.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">

        @if ($periodes->isEmpty() || $tahunAnggarans->isEmpty() || $skemas->isEmpty())
            <div class="mb-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                Data Periode, Tahun Anggaran, dan Skema harus tersedia terlebih dahulu sebelum membuat Periode-Skema.
            </div>
        @endif

        <form action="{{ route('admin.periode-skema.store') }}" method="POST">
            @include('admin.periode-skema._form')
        </form>

    </div>

</div>
@endsection
