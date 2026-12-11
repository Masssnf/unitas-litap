@extends('layouts.admin')

@section('page-title', 'Edit Periode-Skema')

@section('content')
    <div class="space-y-6">

        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-800">Edit Periode-Skema</h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui hubungan periode, tahun anggaran, dan skema.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">

            <form action="{{ route('admin.periode-skema.update', ['periodeSkema' => $periodeSkema->id]) }}" method="POST">
                @include('admin.periode-skema._form')
            </form>

        </div>

    </div>
@endsection
