@extends('layouts.admin')

@section('page-title', 'Detail Jenis Reviewer')

@section('content')

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Detail Jenis Reviewer
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi jenis reviewer dan data reviewer yang terdaftar.
                </p>
            </div>

            <div class="flex gap-2">

                <a href="{{ route('admin.jenis-reviewer.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.jenis-reviewer.edit', ['jenisReviewer' => $jenisReviewer->id]) }}"
                    class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Edit Jenis Reviewer
                </a>

            </div>

        </div>

        {{-- Identitas Utama Jenis Reviewer --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-4">

                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-green-50">
                            <span class="text-2xl font-semibold text-green-900">
                                {{ strtoupper(substr($jenisReviewer->nama_jenis_reviewer, 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Jenis Reviewer
                            </p>

                            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                                {{ $jenisReviewer->nama_jenis_reviewer }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Total Reviewer: {{ $jenisReviewer->reviewer->count() }} orang
                            </p>
                        </div>

                    </div>

                    @if ($jenisReviewer->status)
                        <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                            Aktif
                        </span>
                    @else
                        <span class="w-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            Tidak Aktif
                        </span>
                    @endif

                </div>

            </div>

            {{-- Informasi Jenis Reviewer --}}
            <div class="p-6">

                <h3 class="mb-5 text-base font-semibold text-gray-800">
                    Informasi Jenis Reviewer
                </h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nama Jenis Reviewer
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $jenisReviewer->nama_jenis_reviewer ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Status
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $jenisReviewer->status ? 'Aktif' : 'Tidak Aktif' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Keterangan
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-gray-800">
                            {{ $jenisReviewer->keterangan ?: '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- Daftar Reviewer --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">

                <h3 class="text-lg font-semibold text-gray-800">
                    Daftar Reviewer
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Daftar reviewer yang menggunakan jenis reviewer ini.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No.</th>
                            <th class="px-5 py-4 font-semibold">Nama Reviewer</th>
                            <th class="px-5 py-4 font-semibold">Email</th>
                            <th class="px-5 py-4 font-semibold">Institusi</th>
                            <th class="px-5 py-4 font-semibold">Bidang Keahlian</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($jenisReviewer->reviewer as $item)
                            <tr class="transition hover:bg-gray-50">

                                <td class="px-5 py-4 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $item->nama_reviewer }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $item->email ?: '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $item->institusi ?: '-' }}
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

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">

                                    <p class="text-sm font-medium text-gray-600">
                                        Belum ada reviewer.
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Belum ada reviewer yang terdaftar pada jenis ini.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection
