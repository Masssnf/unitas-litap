@extends('layouts.admin')

@section('page-title', 'Detail Periode-Skema')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Detail Periode-Skema</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi hubungan periode, tahun anggaran, dan skema.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.periode-skema.index') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.periode-skema.edit', ['periodeSkema' => $periodeSkema->id]) }}"
                    class="rounded-lg bg-[#244536] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#193629]">
                    Edit
                </a>
            </div>
        </div>

        {{-- Detail Card --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-gray-800">
                    Informasi Periode-Skema
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-6 p-5 md:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                        Periode
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $periodeSkema->periode?->nama_periode ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $periodeSkema->periode?->kode_periode ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                        Tahun Anggaran
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $periodeSkema->tahunAnggaran?->tahun ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                        Skema
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $periodeSkema->skema?->nama_skema ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $periodeSkema->skema?->kode_skema ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                        Jenis Skema
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $periodeSkema->skema?->jenisSkema?->nama_jenis_skema ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                        Status Periode-Skema
                    </p>
                    <div class="mt-2">
                        @if ($periodeSkema->status_periode_skema)
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                Aktif
                            </span>
                        @else
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-500">
                                Tidak Aktif
                            </span>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                        Keterangan
                    </p>
                    <p class="mt-2 whitespace-pre-line text-sm text-gray-700">
                        {{ $periodeSkema->keterangan ?: '-' }}
                    </p>
                </div>

            </div>
        </div>

    </div>
@endsection
