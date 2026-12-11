@extends('layouts.admin')

@section('page-title', 'Detail Reviewer')

@section('content')

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Detail Reviewer
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi identitas dan data reviewer.
                </p>
            </div>

            <div class="flex gap-2">

                <a href="{{ route('admin.reviewer.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.reviewer.edit', ['reviewer' => $reviewer->id]) }}"
                    class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Edit Reviewer
                </a>

            </div>

        </div>

        {{-- Identitas Utama Reviewer --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-4">

                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-green-50">
                            <span class="text-2xl font-semibold text-green-900">
                                {{ strtoupper(substr($reviewer->nama_reviewer, 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Lengkap Reviewer
                            </p>

                            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                                {{ $reviewer->nama_reviewer }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $reviewer->jenisReviewer?->nama_jenis_reviewer ?? 'Jenis reviewer belum ditentukan' }}
                            </p>
                        </div>

                    </div>

                    @if ($reviewer->status_reviewer)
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

            {{-- Identitas Reviewer --}}
            <div class="p-6">

                <h3 class="mb-5 text-base font-semibold text-gray-800">
                    Identitas Reviewer
                </h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nama Lengkap
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $reviewer->nama_reviewer ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Jenis Reviewer
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $reviewer->jenisReviewer?->nama_jenis_reviewer ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Email
                        </p>

                        <p class="mt-1 break-all text-sm text-gray-800">
                            {{ $reviewer->email ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nomor Telepon
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $reviewer->telepon ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Institusi
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $reviewer->institusi ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Status Reviewer
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $reviewer->status_reviewer ? 'Aktif' : 'Tidak Aktif' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Bidang Keahlian
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-gray-800">
                            {{ $reviewer->bidang_keahlian ?: '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- Informasi Dosen Internal --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">

                <h3 class="text-lg font-semibold text-gray-800">
                    Informasi Dosen Internal
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi dosen kampus apabila reviewer merupakan Reviewer Internal.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        NIDN
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $reviewer->dosen?->nidn ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Nama Dosen
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $reviewer->dosen?->nama_dosen ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Fakultas
                    </p>

                    <p class="mt-1 text-sm text-gray-800">
                        {{ $reviewer->dosen?->fakultas?->nama_fakultas ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Program Studi
                    </p>

                    <p class="mt-1 text-sm text-gray-800">
                        {{ $reviewer->dosen?->prodi?->nama_prodi ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

@endsection
