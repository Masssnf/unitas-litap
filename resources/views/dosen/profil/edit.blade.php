@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Edit Profil Dosen
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Perbarui informasi pribadi Anda.
                </p>
            </div>

            <a href="{{ route('dosen.profil.show') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali
            </a>
        </div>

        {{-- Informasi hak akses --}}
        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
            Anda dapat mengubah informasi pribadi. NIDN, Fakultas,
            dan Program Studi hanya dapat diperbarui oleh Admin LPPM.
        </div>

        {{-- Error validasi --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Terdapat kesalahan pada formulir:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-gray-200 bg-white p-6">

            <form action="{{ route('dosen.profil.update') }}" method="POST" class="space-y-6">

                @csrf
                @method('PUT')

                {{-- NIDN --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        NIDN
                    </label>

                    <input type="text" value="{{ $dosen->nidn }}" readonly
                        class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-500">
                    <p class="mt-1 text-xs text-gray-500">
                        NIDN dikelola oleh Admin LPPM.
                    </p>
                </div>

                {{-- Nama Dosen --}}
                <div>
                    <label for="nama_dosen" class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Dosen <span class="text-red-500">*</span>
                    </label>

                    <input type="text" id="nama_dosen" name="nama_dosen"
                        value="{{ old('nama_dosen', $dosen->nama_dosen) }}" required maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">

                    @error('nama_dosen')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jenis_kelamin" class="mb-2 block text-sm font-medium text-gray-700">
                        Jenis Kelamin
                    </label>

                    <select id="jenis_kelamin" name="jenis_kelamin"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

                        <option value="">-- Pilih Jenis Kelamin --</option>

                        <option value="L" @selected(old('jenis_kelamin', $dosen->jenis_kelamin) == 'L')>
                            Laki-laki
                        </option>

                        <option value="P" @selected(old('jenis_kelamin', $dosen->jenis_kelamin) == 'P')>
                            Perempuan
                        </option>

                    </select>

                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis Kelamin --}}
                {{-- <div>
                    <label for="jenis_kelamin" class="mb-2 block text-sm font-medium text-gray-700">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>

                    <input type="text" id="jenis_kelamin" name="jenis_kelamin"
                        value="{{ old('jenis_kelamin', $dosen->jenis_kelamin) }}" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">

                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-500">
                        Isi menggunakan nilai yang berlaku pada data jenis kelamin di sistem.
                    </p>
                </div> --}}

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                        Email <span class="text-red-500">*</span>
                    </label>

                    <input type="email" id="email" name="email" value="{{ old('email', $dosen->email) }}" required
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">

                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-500">
                        Email ini juga digunakan untuk login ke aplikasi.
                    </p>
                </div>

                {{-- Nomor Telepon --}}
                <div>
                    <label for="telepon_dosen" class="mb-2 block text-sm font-medium text-gray-700">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>

                    <input type="text" id="telepon_dosen" name="telepon_dosen"
                        value="{{ old('telepon_dosen', $dosen->telepon_dosen) }}" required maxlength="20"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">

                    @error('telepon_dosen')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="alamat_dosen" class="mb-2 block text-sm font-medium text-gray-700">
                        Alamat <span class="text-red-500">*</span>
                    </label>

                    <textarea id="alamat_dosen" name="alamat_dosen" rows="4" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">{{ old('alamat_dosen', $dosen->alamat_dosen) }}</textarea>

                    @error('alamat_dosen')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fakultas --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Fakultas
                    </label>

                    <input type="text" value="{{ $dosen->fakultas?->nama_fakultas ?? '-' }}" readonly
                        class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-500">
                </div>

                {{-- Program Studi --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Program Studi
                    </label>

                    <input type="text" value="{{ $dosen->prodi?->nama_prodi ?? '-' }}" readonly
                        class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-500">
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('dosen.profil.show') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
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
