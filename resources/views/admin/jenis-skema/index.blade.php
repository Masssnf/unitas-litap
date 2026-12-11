@extends('layouts.admin')

@section('page-title', 'Jenis Skema')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Jenis Skema</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola data jenis skema Litapdimas UNITAS.
                </p>
            </div>

            <a href="{{ route('admin.jenis-skema.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                + Tambah Jenis Skema
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Card Tabel --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            {{-- Pencarian --}}
            {{-- <div class="flex flex-col justify-between gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Daftar Jenis Skema
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Total {{ $jenisSkemas->total() }} data jenis skema.
                    </p>
                </div>

                <form action="{{ route('admin.jenis-skema.index') }}" method="GET" class="flex flex-wrap gap-2">

                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama jenis skema..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:w-64">

                    <button type="submit"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                        Cari
                    </button>

                    @if ($search)
                        <a href="{{ route('admin.jenis-skema.index') }}"
                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                            Reset
                        </a>
                    @endif

                </form>

            </div> --}}

            <div class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Daftar Jenis Skema</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Total {{ $jenisSkemas->total() }} data jenis skema.
                    </p>
                </div>

                <form action="{{ route('admin.jenis-skema.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row">

                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari jenis skema..."
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

                    <button type="submit"
                        class="rounded-lg bg-[#244536] px-4 py-2 text-sm font-medium text-white hover:bg-[#193629]">
                        Cari
                    </button>

                    <a href="{{ route('admin.jenis-skema.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </form>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">Kode Jenis Skema</th>
                            <th class="px-5 py-4 font-semibold">Nama Jenis Skema</th>
                            <th class="px-5 py-4 font-semibold">Deskripsi</th>
                            <th class="px-5 py-4 text-center font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($jenisSkemas as $index => $jenisSkema)
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $jenisSkemas->firstItem() + $index }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-800">
                                    {{ $jenisSkema->kode_jenis_skema }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $jenisSkema->nama_jenis_skema }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($jenisSkema->deskripsi, 60) ?: '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    @if ($jenisSkema->status_jenis_skema)
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-500">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.jenis-skema.show', ['jenisSkema' => $jenisSkema->id]) }}"
                                            class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.jenis-skema.edit', ['jenisSkema' => $jenisSkema->id]) }}"
                                            class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.jenis-skema.destroy', ['jenisSkema' => $jenisSkema->id]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis skema ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                    Belum ada data jenis skema.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $jenisSkemas->links() }}
            </div>

        </div>

    </div>
@endsection
