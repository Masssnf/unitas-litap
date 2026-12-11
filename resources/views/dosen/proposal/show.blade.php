@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Proposal</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap proposal penelitian Anda.
                </p>
            </div>

            <a href="{{ route('dosen.proposal.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Informasi status --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Kode Proposal
                    </p>
                    <h2 class="mt-1 text-lg font-bold text-gray-800">
                        {{ $proposal->kode_proposal }}
                    </h2>
                </div>

                @php
                    $statusClass = match ($proposal->status) {
                        'Draft' => 'bg-gray-100 text-gray-700',
                        'Diajukan' => 'bg-blue-100 text-blue-700',
                        'Diverifikasi' => 'bg-indigo-100 text-indigo-700',
                        'Direview' => 'bg-purple-100 text-purple-700',
                        'Revisi' => 'bg-yellow-100 text-yellow-700',
                        'Lolos' => 'bg-green-100 text-green-700',
                        'Ditolak' => 'bg-red-100 text-red-700',
                        default => 'bg-gray-100 text-gray-700',
                    };
                @endphp

                <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">
                    {{ $proposal->status }}
                </span>
            </div>
        </div>

        {{-- Penguncian --}}
        @if ($proposal->status === 'Draft')
            <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                <p class="text-sm leading-6 text-yellow-800">
                    Proposal masih berstatus Draft. Anda masih dapat mengubah
                    informasi proposal sebelum mengajukannya.
                </p>
            </div>
        @else
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                <p class="text-sm leading-6 text-blue-800">
                    Proposal sudah diajukan atau sedang diproses. Informasi proposal
                    dikunci dan tidak dapat diubah melalui akun Dosen.
                </p>
            </div>
        @endif

        {{-- Data proposal --}}
        <div class="rounded-xl border border-gray-200 bg-white">
            <div class="border-b border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800">Informasi Proposal</h2>
            </div>

            <div class="space-y-5 p-5">
                <div>
                    <p class="text-xs text-gray-500">Judul Proposal</p>
                    <p class="mt-1 font-semibold text-gray-800">
                        {{ $proposal->judul }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Ringkasan</p>
                    <p class="mt-1 whitespace-pre-line text-sm leading-7 text-gray-700">
                        {{ $proposal->ringkasan }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-gray-500">Bidang Penelitian</p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $proposal->bidang_penelitian ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Kata Kunci</p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $proposal->kata_kunci ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Dana Diusulkan</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800">
                            Rp {{ number_format((float) $proposal->dana_diusulkan, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Tanggal Pengajuan</p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $proposal->tanggal_pengajuan
                                ? \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->format('d/m/Y H:i')
                                : '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data skema --}}
        <div class="rounded-xl border border-gray-200 bg-white">
            <div class="border-b border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800">Informasi Skema</h2>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-gray-500">Nama Skema</p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $proposal->periodeSkema->skema->nama_skema ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Kode Skema</p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $proposal->periodeSkema->skema->kode_skema ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Periode</p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $proposal->periodeSkema->periode->nama_periode ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Tahun Anggaran</p>
                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $proposal->periodeSkema->tahunAnggaran->tahun ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Tombol aksi --}}
        @if (in_array($proposal->status, ['Draft', 'Dikembalikan', 'Revisi']))
            <div class="flex flex-col justify-end gap-3 sm:flex-row">
                <a href="{{ route('dosen.proposal.edit', $proposal->id) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                    Edit Draft
                </a>
            </div>
        @endif

    </div>
@endsection
