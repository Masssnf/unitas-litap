@extends('layouts.admin')

@section('page-title', 'Data Reviewer')

@section('content')

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-xl font-semibold text-gray-800">
                Data Reviewer
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola data reviewer LPPM Universitas Islam Tasikmalaya.
            </p>
        </div>

        <a href="{{ route('admin.reviewer.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
            <span class="mr-2 text-lg">+</span>
            Tambah Reviewer
        </a>

    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="flex flex-col justify-between gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-semibold text-gray-800">
                    Daftar Reviewer
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Total {{ $reviewers->total() }} data reviewer.
                </p>
            </div>

            <form action="{{ route('admin.reviewer.index') }}" method="GET" class="flex flex-wrap gap-2">

                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama, email, institusi..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:w-64">

                <select name="jenis_reviewer_id"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

                    <option value="">Semua Jenis</option>

                    @foreach ($jenisReviewers as $jenis)
                        <option value="{{ $jenis->id }}"
                            {{ request('jenis_reviewer_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis_reviewer }}
                        </option>
                    @endforeach

                </select>

                <button type="submit"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Cari
                </button>

                @if ($search || request('jenis_reviewer_id'))
                    <a href="{{ route('admin.reviewer.index') }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1200px] text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Reviewer</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Telepon</th>
                        <th class="px-5 py-4 font-semibold">Institusi</th>
                        <th class="px-5 py-4 font-semibold">Jenis Reviewer</th>
                        <th class="px-5 py-4 font-semibold">Bidang Keahlian</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($reviewers as $item)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $reviewers->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $item->nama_reviewer }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->email ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->telepon ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->institusi ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->jenisReviewer?->nama_jenis_reviewer ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->bidang_keahlian ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($item->status_reviewer)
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

                                    <a href="{{ route('admin.reviewer.show', ['reviewer' => $item->id]) }}"
                                        class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.reviewer.edit', ['reviewer' => $item->id]) }}"
                                        class="rounded-md border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.reviewer.destroy', ['reviewer' => $item->id]) }}"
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
                            <td colspan="9" class="px-5 py-12 text-center">
                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada data reviewer.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Silakan tambahkan data reviewer terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($reviewers->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $reviewers->links() }}
            </div>
        @endif

    </div>

@endsection
