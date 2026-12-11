@extends('layouts.admin')

@section('page-title', 'Data Program Studi')

@section('content')

    {{-- Judul halaman --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-xl font-semibold text-gray-800">
                Data Program Studi
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola data program studi Universitas Islam Tasikmalaya.
            </p>
        </div>

        <a href="{{ route('admin.prodi.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
            <span class="mr-2 text-lg">+</span>
            Tambah Program Studi
        </a>

    </div>

    {{-- Notifikasi fallback jika layout belum menampilkan alert --}}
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

    {{-- Tabel program studi --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        {{-- Header dan pencarian --}}
        <div class="flex flex-col justify-between gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-semibold text-gray-800">
                    Daftar Program Studi
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Total {{ $prodi->total() }} data program studi.
                </p>
            </div>

            <form action="{{ route('admin.prodi.index') }}" method="GET" class="flex flex-wrap gap-2">

                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, prodi, fakultas..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:w-64">

                <button type="submit"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Cari
                </button>

                @if ($search)
                    <a href="{{ route('admin.prodi.index') }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- Isi tabel --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Kode Prodi</th>
                        <th class="px-5 py-4 font-semibold">Nama Program Studi</th>
                        <th class="px-5 py-4 font-semibold">Jenjang</th>
                        <th class="px-5 py-4 font-semibold">Fakultas</th>
                        <th class="px-5 py-4 font-semibold">Ketua Prodi</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($prodi as $item)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $prodi->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-700">
                                {{ $item->kode_prodi }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $item->nama_prodi }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->jenjang_prodi }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->fakultas?->nama_fakultas ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->nama_kaprodi ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($item->status_prodi)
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

                                    <a href="{{ route('admin.prodi.show', ['prodi' => $item->id]) }}"
                                        class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.prodi.edit', ['prodi' => $item->id]) }}"
                                        class="rounded-md border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.prodi.destroy', ['prodi' => $item->id]) }}"
                                        method="POST" class="js-delete-form">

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
                            <td colspan="8" class="px-5 py-12 text-center">

                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada data program studi.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Silakan tambahkan program studi terlebih dahulu.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($prodi->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $prodi->links() }}
            </div>
        @endif

    </div>

@endsection
