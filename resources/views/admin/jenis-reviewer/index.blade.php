@extends('layouts.admin')

@section('page-title', 'Jenis Reviewer')

@section('content')

    {{-- Judul halaman --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-xl font-semibold text-gray-800">
                Data Jenis Reviewer
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola jenis reviewer penelitian dan pengabdian Universitas Islam Tasikmalaya.
            </p>
        </div>

        <a href="{{ route('admin.jenis-reviewer.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
            <span class="mr-2 text-lg">+</span>
            Tambah Jenis Reviewer
        </a>

    </div>

    {{-- Tabel data jenis reviewer --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        {{-- Header dan pencarian --}}
        <div class="flex flex-col justify-between gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-semibold text-gray-800">
                    Daftar Jenis Reviewer
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Total {{ $jenisReviewers->total() }} data jenis reviewer.
                </p>
            </div>

            <form action="{{ route('admin.jenis-reviewer.index') }}" method="GET" class="flex flex-wrap gap-2">

                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama jenis reviewer..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:w-64">

                <button type="submit"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Cari
                </button>

                @if ($search)
                    <a href="{{ route('admin.jenis-reviewer.index') }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Jenis Reviewer</th>
                        <th class="px-5 py-4 font-semibold">Keterangan</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Reviewer</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($jenisReviewers as $item)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $jenisReviewers->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $item->nama_jenis_reviewer }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->keterangan ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->reviewer_count }}
                            </td>

                            <td class="px-5 py-4">

                                @if ($item->status)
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

                                    <a href="{{ route('admin.jenis-reviewer.show', ['jenisReviewer' => $item->id]) }}"
                                        class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.jenis-reviewer.edit', ['jenisReviewer' => $item->id]) }}"
                                        class="rounded-md border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.jenis-reviewer.destroy', ['jenisReviewer' => $item->id]) }}"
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
                            <td colspan="6" class="px-5 py-12 text-center">

                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada data jenis reviewer.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Silakan tambahkan jenis reviewer terlebih dahulu.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($jenisReviewers->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $jenisReviewers->links() }}
            </div>
        @endif

    </div>

@endsection
