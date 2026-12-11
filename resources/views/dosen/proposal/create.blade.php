@extends('layouts.admin')

@section('page-title', 'Daftar Pengajuan Proposal')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('dosen.proposal.index') }}"
                class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#244536]">
                <span>&larr;</span>
                Kembali ke Daftar Skema
            </a>

            <h1 class="mt-4 text-2xl font-bold text-gray-800">
                Formulir Pendaftaran Proposal
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Lengkapi informasi proposal penelitian atau pengabdian Anda.
            </p>
        </div>

        {{-- Informasi skema --}}
        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <h2 class="font-semibold text-green-900">
                Informasi Skema
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-green-700">Nama Skema</p>
                    <p class="mt-1 font-medium text-green-900">
                        {{ $periodeSkema->skema->nama_skema }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-green-700">Kode Skema</p>
                    <p class="mt-1 font-medium text-green-900">
                        {{ $periodeSkema->skema->kode_skema }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-green-700">Periode</p>
                    <p class="mt-1 font-medium text-green-900">
                        {{ $periodeSkema->periode->nama_periode }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-green-700">Tahun Anggaran</p>
                    <p class="mt-1 font-medium text-green-900">
                        {{ $periodeSkema->tahunAnggaran->tahun }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Pesan validasi --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="font-medium text-red-700">
                    Terdapat kesalahan pada formulir:
                </p>

                <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulir --}}
        <form action="{{ route('dosen.proposal.store', $periodeSkema->id) }}" method="POST" class="space-y-6">

            @csrf

            <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Identitas Proposal
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan informasi utama proposal yang akan didaftarkan.
                    </p>
                </div>

                {{-- Ketua Pengusul --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Ketua Pengusul
                    </label>

                    <input type="text" value="{{ auth()->user()->dosen->nama_dosen }}" readonly
                        class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-3 text-sm text-gray-600">
                </div>

                {{-- Judul --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Judul Proposal <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul proposal"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#244536] focus:ring-[#244536]">

                    @error('judul')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bidang Penelitian --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Bidang Penelitian
                    </label>

                    <input type="text" name="bidang_penelitian" value="{{ old('bidang_penelitian') }}"
                        placeholder="Contoh: Pendidikan, Ekonomi, Teknologi"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#244536] focus:ring-[#244536]">

                    @error('bidang_penelitian')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ringkasan --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Ringkasan Proposal <span class="text-red-500">*</span>
                    </label>

                    <textarea name="ringkasan" rows="6" required
                        placeholder="Tuliskan ringkasan proposal penelitian atau pengabdian..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#244536] focus:ring-[#244536]">{{ old('ringkasan') }}</textarea>

                    @error('ringkasan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kata Kunci --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Kata Kunci
                    </label>

                    <textarea name="kata_kunci" rows="2" placeholder="Contoh: pendidikan Islam, teknologi, pembelajaran"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#244536] focus:ring-[#244536]">{{ old('kata_kunci') }}</textarea>

                    <p class="mt-1 text-xs text-gray-500">
                        Pisahkan setiap kata kunci menggunakan tanda koma.
                    </p>

                    @error('kata_kunci')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Dana --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Dana yang Diusulkan (Rp) <span class="text-red-500">*</span>
                    </label>

                    <input type="number" name="dana_diusulkan" value="{{ old('dana_diusulkan') }}" min="0"
                        step="0.01" placeholder="Contoh: 15000000" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#244536] focus:ring-[#244536]">

                    @error('dana_diusulkan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('dosen.proposal.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit" name="aksi" value="draft"
                    class="inline-flex items-center justify-center rounded-lg border border-[#244536] bg-white px-5 py-3 text-sm font-medium text-[#244536] hover:bg-green-50">
                    Simpan Draft
                </button>

                <button type="submit" name="aksi" value="ajukan"
                    onclick="return confirm('Apakah Anda yakin ingin mengajukan proposal ini?')"
                    class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-5 py-3 text-sm font-medium text-white hover:bg-[#193629]">
                    Ajukan Proposal
                </button>

            </div>

        </form>

    </div>
@endsection
