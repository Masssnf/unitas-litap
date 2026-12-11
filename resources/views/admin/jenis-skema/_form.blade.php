@csrf

@if ($jenisSkema->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Kode Jenis Skema --}}
    <div>
        <label for="kode_jenis_skema" class="mb-2 block text-sm font-medium text-gray-700">
            Kode Jenis Skema <span class="text-red-500">*</span>
        </label>

        <input type="text" name="kode_jenis_skema" id="kode_jenis_skema"
            value="{{ old('kode_jenis_skema', $jenisSkema->kode_jenis_skema) }}" placeholder="Contoh: PEN"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>

        @error('kode_jenis_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Jenis Skema --}}
    <div>
        <label for="nama_jenis_skema" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Jenis Skema <span class="text-red-500">*</span>
        </label>

        <input type="text" name="nama_jenis_skema" id="nama_jenis_skema"
            value="{{ old('nama_jenis_skema', $jenisSkema->nama_jenis_skema) }}" placeholder="Masukkan nama jenis skema"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>

        @error('nama_jenis_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="md:col-span-2">
        <label for="deskripsi" class="mb-2 block text-sm font-medium text-gray-700">
            Deskripsi
        </label>

        <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Masukkan deskripsi jenis skema"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('deskripsi', $jenisSkema->deskripsi) }}</textarea>

        @error('deskripsi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Jenis Skema
        </label>

        <input type="hidden" name="status_jenis_skema" value="0">

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="status_jenis_skema" value="1"
                {{ old('status_jenis_skema', $jenisSkema->exists ? (int) $jenisSkema->status_jenis_skema : 1) == 1 ? 'checked' : '' }}
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">
            <span class="text-sm text-gray-700">Aktif</span>
        </label>

        @error('status_jenis_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.jenis-skema.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit"
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
        {{ $jenisSkema->exists ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>

</div>
