@extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')
    <div class="space-y-6">

        <div>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-[#244536]">
                ← Kembali ke Manajemen Pengguna
            </a>

            <h1 class="mt-3 text-2xl font-semibold text-gray-800">
                Detail Pengguna
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap akun pengguna Litapdimas UNITAS.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">

            <div class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $user->email }}
                    </p>
                </div>

                <div>
                    @if ($user->status_pengguna)
                        <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-medium text-green-700">
                            Aktif
                        </span>
                    @else
                        <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700">
                            Nonaktif
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 pt-5 md:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Nama Pengguna
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $user->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Email
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $user->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Role Pengguna
                    </p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse($user->getRoleNames() as $role)
                            <span class="rounded-md bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                {{ $role }}
                            </span>
                        @empty
                            <span class="text-sm text-gray-400">Belum memiliki role</span>
                        @endforelse
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Status Akun
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-800">
                        {{ $user->status_pengguna ? 'Aktif' : 'Nonaktif' }}
                    </p>
                </div>

            </div>

            <div class="mt-7 border-t border-gray-100 pt-6">
                <h3 class="font-semibold text-gray-800">
                    Informasi Dosen
                </h3>

                @if ($user->dosen)
                    <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <p class="text-xs font-medium uppercase text-gray-400">Nama Dosen</p>
                            <p class="mt-2 text-sm text-gray-800">
                                {{ $user->dosen->nama_dosen }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-gray-400">NIDN</p>
                            <p class="mt-2 text-sm text-gray-800">
                                {{ $user->dosen->nidn }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-gray-400">Fakultas</p>
                            <p class="mt-2 text-sm text-gray-800">
                                {{ $user->dosen->fakultas->nama_fakultas ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase text-gray-400">Program Studi</p>
                            <p class="mt-2 text-sm text-gray-800">
                                {{ $user->dosen->prodi->nama_prodi ?? '-' }}
                            </p>
                        </div>

                    </div>
                @else
                    <p class="mt-3 text-sm text-gray-500">
                        Akun ini tidak terhubung dengan data Dosen.
                    </p>
                @endif
            </div>

            <div class="mt-7 border-t border-gray-100 pt-5">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Tanggal Dibuat</p>
                        <p class="mt-2 text-sm text-gray-700">
                            {{ $user->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Terakhir Diperbarui</p>
                        <p class="mt-2 text-sm text-gray-700">
                            {{ $user->updated_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end border-t border-gray-100 pt-5">
                <a href="{{ route('admin.users.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Kembali
                </a>
            </div>

        </div>
    </div>
@endsection
