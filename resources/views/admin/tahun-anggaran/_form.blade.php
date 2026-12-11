@csrf

@if ($tahunAnggaran->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-1">

    {{-- Tahun Anggaran --}}
    <div>
        <label for="tahun" class="mb-2 block text-sm font-medium text-gray-700">
            Tahun Anggaran <span class="text-red-500">*</span>
        </label>

        <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $tahunAnggaran->tahun) }}"
            placeholder="Contoh: 2027" min="2000" max="9999" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('tahun')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Keterangan --}}
    <div class="md:col-span-2">
        <label for="keterangan" class="mb-2 block text-sm font-medium text-gray-700">
            Keterangan
        </label>

        <textarea id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan tahun anggaran"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('keterangan', $tahunAnggaran->keterangan) }}</textarea>

        @error('keterangan')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Tahun Anggaran
        </label>

        <input type="hidden" name="status_tahun_anggaran" value="0">

        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
            <input type="checkbox" name="status_tahun_anggaran" value="1" @checked(old('status_tahun_anggaran', $tahunAnggaran->exists ? $tahunAnggaran->status_tahun_anggaran : true))
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">

            <span class="text-sm text-gray-700">Tahun anggaran aktif</span>
        </label>

        @error('status_tahun_anggaran')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.tahun-anggaran.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit"
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
        {{ $tahunAnggaran->exists ? 'Simpan Perubahan' : 'Simpan Tahun Anggaran' }}
    </button>

</div>
