@extends('layouts.admin')

@section('page-title', 'Detail Periode')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Detail Periode</h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap periode pelaksanaan program LPPM.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.periode.index') }}"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali
            </a>

            <a href="{{ route('admin.periode.edit', ['periode' => $periode->id]) }}"
                class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                Edit Periode
            </a>
        </div>
    </div>

    {{-- Informasi Utama --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="border-b border-gray-200 px-6 py-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-500">Nama Periode</p>

                    <h2 class="mt-1 text-xl font-semibold text-gray-800">
                        {{ $periode->nama_periode }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Kode: {{ $periode->kode_periode }}
                    </p>
                </div>

                @if ($periode->status_periode)
                    <span class="inline-flex w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex w-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                        Tidak Aktif
                    </span>
                @endif
            </div>
        </div>

        <div class="p-6">
            <h3 class="mb-4 text-base font-semibold text-gray-800">
                Informasi Periode
            </h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Kode Periode
                    </p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $periode->kode_periode }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Nama Periode
                    </p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $periode->nama_periode }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Tanggal Mulai
                    </p>
                    <p class="mt-1 text-sm text-gray-800">
                        {{ $periode->tanggal_mulai->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Tanggal Selesai
                    </p>
                    <p class="mt-1 text-sm text-gray-800">
                        {{ $periode->tanggal_selesai->format('d-m-Y') }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Keterangan
                    </p>
                    <p class="mt-1 text-sm text-gray-800">
                        {{ $periode->keterangan ?: '-' }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Relasi Periode-Skema --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="border-b border-gray-200 px-6 py-5">
            <h3 class="text-lg font-semibold text-gray-800">
                Periode-Skema
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Daftar skema yang telah dihubungkan dengan periode ini.
            </p>
        </div>

        <div class="p-6">
            @if ($periode->periodeSkema->isEmpty())
                <p class="text-sm text-gray-500">
                    Belum ada skema yang dihubungkan dengan periode ini.
                </p>
            @else
                <p class="text-sm text-gray-600">
                    Terdapat {{ $periode->periodeSkema->count() }} hubungan Periode-Skema.
                </p>
            @endif
        </div>

    </div>

</div>
@endsection