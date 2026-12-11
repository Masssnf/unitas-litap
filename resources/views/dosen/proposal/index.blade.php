@extends('layouts.admin')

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
                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                Pendaftaran Dibuka
                            </span>
                        </div>

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 border-t border-gray-100 pt-4 sm:grid-cols-2 lg:grid-cols-3">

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

                </div>

            @empty

                <div class="py-10 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6 text-gray-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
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

</div>
@endsection
