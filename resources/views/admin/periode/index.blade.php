@extends('layouts.admin')

@section('page-title', 'Data Periode')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-800">Data Periode</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola periode pelaksanaan program penelitian dan pengabdian.
            </p>
        </div>

        <a href="{{ route('admin.periode.create') }}"
            class="rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
            + Tambah Periode
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Daftar Periode</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Total {{ $periodes->total() }} data periode.
                </p>
            </div>

            <form action="{{ route('admin.periode.index') }}" method="GET"
                class="flex flex-col gap-2 sm:flex-row">

                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari kode atau nama periode..."
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

                <button type="submit"
                    class="rounded-lg bg-[#244536] px-4 py-2 text-sm font-medium text-white hover:bg-[#193629]">
                    Cari
                </button>

                <a href="{{ route('admin.periode.index') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">No.</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Kode Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Nama Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Tanggal Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Tanggal Selesai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-gray-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($periodes as $index => $periode)
                        <tr class="hover:bg-gray-50">

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                {{ $periodes->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                {{ $periode->kode_periode }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $periode->nama_periode }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $periode->tanggal_mulai->format('d-m-Y') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $periode->tanggal_selesai->format('d-m-Y') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($periode->status_periode)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.periode.show', ['periode' => $periode->id]) }}"
                                        class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.periode.edit', ['periode' => $periode->id]) }}"
                                        class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.periode.destroy', ['periode' => $periode->id]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus periode ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center">
                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada data periode.
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Silakan tambahkan periode terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($periodes->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $periodes->links() }}
            </div>
        @endif

    </div>
</div>
@endsection