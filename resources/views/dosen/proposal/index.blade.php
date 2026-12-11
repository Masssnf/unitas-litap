@extends('layouts.admin')

@section('page-title', 'Pengajuan Proposal')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Pendaftaran Proposal
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Pilih skema penelitian yang sedang membuka pendaftaran.
            </p>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Informasi --}}
        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
            <p class="text-sm leading-6 text-green-800">
                Silakan pilih skema sesuai bidang dan ketentuan penelitian
                yang berlaku. Pastikan Anda membaca informasi periode
                pendaftaran sebelum melanjutkan.
            </p>
        </div>

        {{-- Daftar skema --}}
        <div class="rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800">
                    Skema Tersedia
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar skema yang masih menerima pendaftaran proposal.
                </p>
            </div>

            <div class="p-5">

                @forelse ($periodeSkemas as $periodeSkema)
                    <div class="mb-4 rounded-xl border border-gray-200 p-5 last:mb-0">

                        <div class="flex flex-col justify-between gap-3 md:flex-row">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                    {{ $periodeSkema->skema->kode_skema }}
                                </p>

                                <h3 class="mt-1 text-lg font-semibold text-gray-800">
                                    {{ $periodeSkema->skema->nama_skema }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-600">
                                    {{ $periodeSkema->skema->deskripsi ?: 'Tidak ada deskripsi skema.' }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                <span
                                    class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Pendaftaran Dibuka
                                </span>
                            </div>

                        </div>

                        <div
                            class="mt-5 grid grid-cols-1 gap-4 border-t border-gray-100 pt-4 sm:grid-cols-2 lg:grid-cols-3">

                            <div>
                                <p class="text-xs text-gray-500">Periode</p>
                                <p class="mt-1 text-sm font-medium text-gray-800">
                                    {{ $periodeSkema->periode->nama_periode }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Tahun Anggaran</p>
                                <p class="mt-1 text-sm font-medium text-gray-800">
                                    {{ $periodeSkema->tahunAnggaran->tahun }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Tanggal Pendaftaran</p>
                                <p class="mt-1 text-sm font-medium text-gray-800">
                                    {{ $periodeSkema->periode->tanggal_mulai->format('d/m/Y') }}
                                    -
                                    {{ $periodeSkema->periode->tanggal_selesai->format('d/m/Y') }}
                                </p>
                            </div>

                        </div>

                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <p class="text-xs text-gray-500">
                                Keterangan
                            </p>
                            <p class="mt-1 text-sm text-gray-700">
                                {{ $periodeSkema->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                            </p>
                        </div>

                        {{-- Tombol Daftar Proposal --}}
                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <a href="{{ route('dosen.proposal.create', $periodeSkema->id) }}"
                                class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Daftar Proposal
                            </a>
                        </div>

                    </div>

                @empty

                    <div class="py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-semibold text-gray-800">
                            Belum Ada Pendaftaran
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Saat ini belum ada skema yang tersedia untuk pendaftaran proposal.
                            Silakan periksa kembali nanti.
                        </p>
                    </div>
                @endforelse

                {{-- Pagination --}}
                <div class="mt-5">
                    {{ $periodeSkemas->links() }}
                </div>

            </div>
        </div>

        {{-- ======================================= --}}
        {{-- DAFTAR PROPOSAL SAYA --}}
        {{-- ======================================= --}}

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800">
                    Proposal Saya
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar proposal yang pernah Anda simpan atau ajukan.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                No.
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Kode Proposal
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Judul Proposal
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Skema
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Dana Diusulkan
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse ($proposals as $proposal)
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-700">
                                    {{ $proposal->kode_proposal }}
                                </td>

                                <td class="min-w-[220px] px-5 py-4 text-sm text-gray-700">
                                    {{ $proposal->judul }}
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $proposal->periodeSkema->skema->nama_skema ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                    Rp {{ number_format((float) $proposal->dana_diusulkan, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @php
                                        $warnaStatus = match ($proposal->status) {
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

                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $warnaStatus }}">
                                        {{ $proposal->status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('dosen.proposal.show', $proposal->id) }}"
                                            class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                            Detail
                                        </a>

                                        @if ($proposal->status === 'Draft')
                                            <a href="{{ route('dosen.proposal.edit', $proposal->id) }}"
                                                class="rounded-lg bg-[#244536] px-3 py-1.5 text-xs font-medium text-white hover:bg-[#193629]">
                                                Edit
                                            </a>
                                        @else
                                            <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs text-gray-400">
                                                Terkunci
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">

                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 font-semibold text-gray-800">
                                        Belum Ada Proposal
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Anda belum memiliki proposal yang disimpan atau diajukan.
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
