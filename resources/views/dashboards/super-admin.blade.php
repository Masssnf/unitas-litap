@extends('layouts.admin')

@section('page-title', 'Dashboard Super Admin')

@section('content')

    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Dashboard Super Admin</h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan pengelolaan sistem Litapdimas UNITAS.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card title="Total Pengguna" value="0" description="Seluruh akun terdaftar" />
        <x-admin.stat-card title="Total Dosen" value="0" description="Dosen terdaftar" />
        <x-admin.stat-card title="Total Proposal" value="0" description="Proposal masuk" />
        <x-admin.stat-card title="Periode Aktif" value="0" description="Periode berjalan" />
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="text-base font-semibold text-gray-900">Informasi Sistem</h3>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Litapdimas UNITAS merupakan sistem informasi internal untuk mengelola
            kegiatan penelitian dan pengabdian kepada masyarakat di lingkungan
            Universitas Islam Tasikmalaya.
        </p>

        <div class="mt-5 border-t border-gray-100 pt-4">
            <p class="text-xs text-gray-500">Akun yang sedang digunakan</p>
            <p class="mt-1 text-sm font-medium text-gray-800">
                {{ auth()->user()->name }} · {{ auth()->user()->email }}
            </p>
        </div>
    </div>

@endsection
