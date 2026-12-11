@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Draft Proposal</h1>
            <p class="mt-1 text-sm text-gray-500">
                Perubahan hanya dapat dilakukan selama proposal masih berstatus Draft.
            </p>
        </div>

        {{-- Notifikasi validasi --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="font-medium text-red-700">Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi skema --}}
        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
            <p class="text-xs text-gray-500">Skema Penelitian</p>
            <p class="mt-1 font-semibold text-gray-800">
                {{ $proposal->periodeSkema->skema->nama_skema ?? '-' }}
            </p>
            <p class="mt-1 text-sm text-gray-500">
                Kode Proposal: {{ $proposal->kode_proposal }}
            </p>
            <p class="mt-1 text-sm text-gray-500">
                Status: {{ $proposal->status }}
            </p>
        </div>

        {{-- Form edit --}}
        <form action="{{ route('dosen.proposal.update', $proposal->id) }}" method="POST"
            class="space-y-6 rounded-xl border border-gray-200 bg-white p-6">

            @csrf
            @method('PUT')

            <div>
                <label for="judul" class="mb-2 block text-sm font-medium text-gray-700">
                    Judul Proposal <span class="text-red-500">*</span>
                </label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $proposal->judul) }}" required
                    maxlength="255"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">
            </div>

            <div>
                <label for="ringkasan" class="mb-2 block text-sm font-medium text-gray-700">
                    Ringkasan Proposal <span class="text-red-500">*</span>
                </label>
                <textarea name="ringkasan" id="ringkasan" rows="6" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">{{ old('ringkasan', $proposal->ringkasan) }}</textarea>
            </div>

            <div>
                <label for="bidang_penelitian" class="mb-2 block text-sm font-medium text-gray-700">
                    Bidang Penelitian
                </label>
                <input type="text" name="bidang_penelitian" id="bidang_penelitian"
                    value="{{ old('bidang_penelitian', $proposal->bidang_penelitian) }}" maxlength="255"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">
            </div>

            <div>
                <label for="kata_kunci" class="mb-2 block text-sm font-medium text-gray-700">
                    Kata Kunci
                </label>
                <input type="text" name="kata_kunci" id="kata_kunci"
                    value="{{ old('kata_kunci', $proposal->kata_kunci) }}" maxlength="255"
                    placeholder="Contoh: pendidikan Islam, teknologi, masyarakat"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">
            </div>

            <div>
                <label for="dana_diusulkan" class="mb-2 block text-sm font-medium text-gray-700">
                    Dana yang Diusulkan (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="dana_diusulkan" id="dana_diusulkan"
                    value="{{ old('dana_diusulkan', $proposal->dana_diusulkan) }}" min="0" step="0.01" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#244536] focus:outline-none focus:ring-1 focus:ring-[#244536]">
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                <a href="{{ route('dosen.proposal.show', $proposal->id) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
@endsection
