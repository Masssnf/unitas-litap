```blade
@extends('layouts.admin')

@section('page-title', 'Detail Program Studi')

@section('content')

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Detail Program Studi
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap program studi dan fakultas yang menaunginya.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.prodi.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.prodi.edit', ['prodi' => $prodi->id]) }}"
                    class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Edit Program Studi
                </a>
            </div>
        </div>

        {{-- Informasi Utama Program Studi --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 px-6 py-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Nama Program Studi
                        </p>

                        <h2 class="mt-1 text-xl font-semibold text-gray-800">
                            {{ $prodi->nama_prodi }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Kode: {{ $prodi->kode_prodi }}
                        </p>
                    </div>

                    @if ($prodi->status_prodi)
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
                    Informasi Program Studi
                </h3>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Kode Prodi --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Kode Program Studi
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $prodi->kode_prodi ?: '-' }}
                        </p>
                    </div>

                    {{-- Nama Prodi --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Nama Program Studi
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $prodi->nama_prodi ?: '-' }}
                        </p>
                    </div>

                    {{-- Jenjang --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Jenjang Pendidikan
                        </p>
                        <p class="mt-1 text-sm text-gray-800">
                            {{ $prodi->jenjang_prodi ?: '-' }}
                        </p>
                    </div>

                    {{-- Fakultas --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Fakultas
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            {{ $prodi->fakultas->nama_fakultas ?? '-' }}
                        </p>
                    </div>

                    {{-- Ketua Prodi --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Ketua Program Studi
                        </p>
                        <p class="mt-1 text-sm text-gray-800">
                            {{ $prodi->nama_kaprodi ?: '-' }}
                        </p>
                    </div>

                    {{-- Email Kaprodi --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Email Ketua Program Studi
                        </p>
                        <p class="mt-1 break-all text-sm text-gray-800">
                            {{ $prodi->email_kaprodi ?: '-' }}
                        </p>
                    </div>

                    {{-- Telepon Kaprodi --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Telepon Ketua Program Studi
                        </p>
                        <p class="mt-1 text-sm text-gray-800">
                            {{ $prodi->telepon_kaprodi ?: '-' }}
                        </p>
                    </div>

                    {{-- Jumlah Dosen --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Jumlah Dosen
                        </p>
                        <p class="mt-1 text-sm font-semibold text-green-900">
                            {{ $jumlahDosen }} Dosen
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- Daftar Dosen --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div
                class="flex flex-col gap-2 border-b border-gray-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Dosen
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar dosen yang terdaftar pada program studi ini.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-green-50 px-3 py-1 text-sm font-medium text-green-800">
                    {{ $jumlahDosen }} Dosen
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
                                NIDN
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Nama Dosen
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Email
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Telepon
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse ($prodi->dosen as $index => $dosen)
                            <tr class="hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $index + 1 }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $dosen->nidn }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $dosen->nama_dosen }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $dosen->email ?: '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $dosen->telepon_dosen ?: '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    @if ($dosen->status_dosen)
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
                                            Belum ada Dosen
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">
                                            Dosen untuk program studi ini belum tersedia.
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
```
