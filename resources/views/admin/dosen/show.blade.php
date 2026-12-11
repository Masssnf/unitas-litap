@extends('layouts.admin')

@section('page-title', 'Detail Dosen')

@section('content')

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Detail Dosen
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi identitas dan data akademik dosen.
                </p>
            </div>

            <div class="flex gap-2">

                <a href="{{ route('admin.dosen.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.dosen.edit', ['dosen' => $dosen->id]) }}"
                    class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Edit Dosen
                </a>

            </div>

        </div>


        {{-- Identitas Utama Dosen --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-4">

                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-green-50">
                            <span class="text-2xl font-semibold text-green-900">
                                {{ strtoupper(substr($dosen->nama_dosen, 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Lengkap Dosen
                            </p>

                            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                                {{ $dosen->nama_dosen }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                NIDN: {{ $dosen->nidn }}
                            </p>
                        </div>

                    </div>

                    @if ($dosen->status_dosen)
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


            {{-- Identitas Dosen --}}
            <div class="p-6">

                <h3 class="mb-5 text-base font-semibold text-gray-800">
                    Identitas Dosen
                </h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            NIDN
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $dosen->nidn ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nama Lengkap
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $dosen->nama_dosen ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Jenis Kelamin
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            @if ($dosen->jenis_kelamin === 'L')
                                Laki-laki
                            @elseif ($dosen->jenis_kelamin === 'P')
                                Perempuan
                            @else
                                -
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Email
                        </p>

                        <p class="mt-1 break-all text-sm text-gray-800">
                            {{ $dosen->email ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nomor Telepon
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $dosen->telepon_dosen ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Status Dosen
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $dosen->status_dosen ? 'Aktif' : 'Tidak Aktif' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Alamat
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-gray-800">
                            {{ $dosen->alamat_dosen ?: '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>


        {{-- Informasi Akademik --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">

                <h3 class="text-lg font-semibold text-gray-800">
                    Informasi Akademik
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi fakultas dan program studi tempat dosen terdaftar.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                {{-- Fakultas --}}
                <div class="rounded-lg border border-gray-200 p-4">

                    <div class="mb-3 flex items-center gap-2">
                        <span class="text-lg text-green-900">▤</span>

                        <h4 class="text-sm font-semibold text-gray-700">
                            Fakultas
                        </h4>
                    </div>

                    <p class="text-xs text-gray-400">
                        Kode Fakultas
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $dosen->fakultas?->kode_fakultas ?? '-' }}
                    </p>

                    <p class="mt-3 text-xs text-gray-400">
                        Nama Fakultas
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $dosen->fakultas?->nama_fakultas ?? '-' }}
                    </p>

                </div>


                {{-- Program Studi --}}
                <div class="rounded-lg border border-gray-200 p-4">

                    <div class="mb-3 flex items-center gap-2">
                        <span class="text-lg text-green-900">▤</span>

                        <h4 class="text-sm font-semibold text-gray-700">
                            Program Studi
                        </h4>
                    </div>

                    <p class="text-xs text-gray-400">
                        Kode Program Studi
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $dosen->prodi?->kode_prodi ?? '-' }}
                    </p>

                    <p class="mt-3 text-xs text-gray-400">
                        Nama Program Studi
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $dosen->prodi?->nama_prodi ?? '-' }}
                    </p>

                    <p class="mt-3 text-xs text-gray-400">
                        Jenjang Pendidikan
                    </p>

                    <p class="mt-1 text-sm font-medium text-gray-800">
                        {{ $dosen->prodi?->jenjang_prodi ?? '-' }}
                    </p>

                </div>

            </div>

        </div>

    </div>

@endsection
