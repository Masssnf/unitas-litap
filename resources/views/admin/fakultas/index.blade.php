@extends('layouts.admin')

@section('page-title', 'Data Fakultas')

@section('content')

    {{-- Judul halaman --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-xl font-semibold text-gray-800">
                Data Fakultas
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola data fakultas Universitas Islam Tasikmalaya.
            </p>
        </div>

        <a href="{{ route('admin.fakultas.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
            <span class="mr-2 text-lg">+</span>
            Tambah Fakultas
        </a>

    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Daftar fakultas --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        {{-- Pencarian --}}
        <div class="flex flex-col justify-between gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-semibold text-gray-800">
                    Daftar Fakultas
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Total {{ $fakultas->total() }} data fakultas.
                </p>
            </div>

            <form action="{{ route('admin.fakultas.index') }}" method="GET" class="flex gap-2">

                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode atau nama..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:w-64">

                <button type="submit"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Cari
                </button>

                @if ($search)
                    <a href="{{ route('admin.fakultas.index') }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Kode</th>
                        <th class="px-5 py-4 font-semibold">Nama Fakultas</th>
                        <th class="px-5 py-4 font-semibold">Dekan</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($fakultas as $item)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $fakultas->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-700">
                                {{ $item->kode_fakultas }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $item->nama_fakultas }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->nama_dekan ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->email_dekan ?: '-' }}
                            </td>

                            <td class="px-5 py-4">

                                @if ($item->status_fakultas)
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-500">
                                        Tidak Aktif
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.fakultas.show', ['fakultas' => $item->id]) }}"
                                        class="inline-flex items-center rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.fakultas.edit', $item) }}"
                                        class="rounded-md border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.fakultas.destroy', $item) }}" method="POST"
                                        class="js-delete-form">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-md border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada data fakultas.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Silakan tambahkan data fakultas terlebih dahulu.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($fakultas->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $fakultas->links() }}
            </div>
        @endif

    </div>

@endsection
