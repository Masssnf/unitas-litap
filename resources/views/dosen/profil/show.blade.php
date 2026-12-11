@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Profil Dosen
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi profil akun Dosen Universitas Islam Tasikmalaya.
                </p>
            </div>

            @if ($dosen)
                <a href="{{ route('dosen.profil.edit') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#193629]">
                    Edit Profil
                </a>
            @endif
        </div>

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

        {{-- Pemberitahuan dari middleware --}}
        @if (session('warning'))
            <div class="rounded-lg border border-yellow-300 bg-yellow-50 p-4 text-sm text-yellow-800">
                {{ session('warning') }}
            </div>
        @endif

        @if (!$dosen)
            <div class="rounded-xl border border-gray-200 bg-white p-6">
                <p class="text-sm text-gray-700">
                    Data dosen belum terhubung dengan akun Anda.
                    Silakan hubungi Admin LPPM untuk pemeriksaan data.
                </p>
            </div>
        @else
            <div class="rounded-xl border border-gray-200 bg-white p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Informasi Identitas
                    </h2>
                    <p class="text-sm text-gray-500">
                        Data ini dikelola oleh Admin LPPM.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <p class="text-sm text-gray-500">NIDN</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->nidn ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Nama Dosen</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->nama_dosen ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Jenis Kelamin</p>
                        <p class="font-medium text-gray-800">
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
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->email ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Nomor Telepon</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->telepon_dosen ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Fakultas</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->fakultas?->nama_fakultas ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Program Studi</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->prodi?->nama_prodi ?? '-' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="font-medium text-gray-800">
                            {{ $dosen->alamat_dosen ?: '-' }}
                        </p>
                    </div>

                </div>
            </div>

            <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
                <h3 class="font-semibold text-blue-800">
                    Informasi Pengelolaan Profil
                </h3>

                <p class="mt-1 text-sm leading-6 text-blue-700">
                    Anda dapat memperbarui nama, jenis kelamin, email,
                    nomor telepon, dan alamat secara mandiri.
                    Untuk perubahan NIDN, Fakultas, atau Program Studi,
                    silakan menghubungi Admin LPPM.
                </p>
            </div>
        @endif

    </div>
@endsection
