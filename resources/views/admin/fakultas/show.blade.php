@extends('layouts.admin')

@section('page-title', 'Detail Fakultas')

@section('content')

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Detail Fakultas
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap fakultas dan program studi yang dimiliki.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.fakultas.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.fakultas.edit', ['fakultas' => $fakultas->id]) }}"
                    class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Edit Fakultas
                </a>
            </div>
        </div>

        {{-- Informasi Utama Fakultas --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Nama Fakultas
                        </p>

                        <h2 class="mt-1 text-xl font-semibold text-gray-800">
                            {{ $fakultas->nama_fakultas }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Kode: {{ $fakultas->kode_fakultas }}
                        </p>
                    </div>

                    @if ($fakultas->status_fakultas)
                        <span
                            class="inline-flex w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                            Aktif
                        </span>
                    @else
                        <span
                            class="inline-flex w-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            Tidak Aktif
                        </span>
                    @endif

                </div>
            </div>

            <div class="p-6">

                <h3 class="mb-4 text-base font-semibold text-gray-800">
                    Informasi Fakultas
                </h3>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Kode Fakultas
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $fakultas->kode_fakultas ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nama Fakultas
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $fakultas->nama_fakultas ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nama Dekan
                        </p>
                        <p class="mt-1 text-sm text-gray-800">
                            {{ $fakultas->nama_dekan ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Email Dekan
                        </p>
                        <p class="mt-1 break-all text-sm text-gray-800">
                            {{ $fakultas->email_dekan ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Telepon Dekan
                        </p>
                        <p class="mt-1 text-sm text-gray-800">
                            {{ $fakultas->telepon_dekan ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Jumlah Program Studi
                        </p>
                        <p class="mt-1 text-sm font-semibold text-green-900">
                            {{ $jumlahProdi }} Program Studi
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- Daftar Program Studi --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div
                class="flex flex-col gap-2 border-b border-gray-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Program Studi
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar program studi yang terdaftar pada fakultas ini.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-green-50 px-3 py-1 text-sm font-medium text-green-800">
                    {{ $jumlahProdi }} Prodi
                </span>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                No.
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Kode Prodi
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Nama Program Studi
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Jenjang
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Ketua Program Studi
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse ($fakultas->prodi as $index => $prodi)
                            <tr class="hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $index + 1 }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $prodi->kode_prodi }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $prodi->nama_prodi }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $prodi->jenjang_prodi }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $prodi->nama_kaprodi ?: '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    @if ($prodi->status_prodi)
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                            Tidak Aktif
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="mb-2 text-3xl text-gray-300">—</span>
                                        <p class="text-sm font-medium text-gray-600">
                                            Belum ada Program Studi
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Program Studi untuk fakultas ini belum tersedia.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
