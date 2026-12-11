@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="space-y-6">

        <div>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-[#244536]">
                ← Kembali ke Manajemen Pengguna
            </a>

            <h1 class="mt-3 text-2xl font-semibold text-gray-800">
                Edit Pengguna
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi dan hak akses pengguna.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.users._form')

                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#193629]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
