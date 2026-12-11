@csrf

@if ($skema->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Jenis Skema --}}
    <div>
        <label for="jenis_skema_id" class="mb-2 block text-sm font-medium text-gray-700">
            Jenis Skema <span class="text-red-500">*</span>
        </label>

        <select name="jenis_skema_id" id="jenis_skema_id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>
            <option value="">-- Pilih Jenis Skema --</option>

            @foreach ($jenisSkemas as $jenis)
                <option value="{{ $jenis->id }}"
                    {{ old('jenis_skema_id', $skema->jenis_skema_id) == $jenis->id ? 'selected' : '' }}>
                    {{ $jenis->kode_jenis_skema }} - {{ $jenis->nama_jenis_skema }}
                </option>
            @endforeach
        </select>

        @error('jenis_skema_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        @if ($jenisSkemas->isEmpty())
            <p class="mt-1 text-xs text-amber-600">
                Belum ada Jenis Skema aktif. Silakan tambahkan Jenis Skema terlebih dahulu.
            </p>
        @endif
    </div>

    {{-- Kode Skema --}}
    <div>
        <label for="kode_skema" class="mb-2 block text-sm font-medium text-gray-700">
            Kode Skema <span class="text-red-500">*</span>
        </label>

        <input type="text" name="kode_skema" id="kode_skema" value="{{ old('kode_skema', $skema->kode_skema) }}"
            placeholder="Contoh: PEN-01"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>

        @error('kode_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Skema --}}
    <div class="md:col-span-2">
        <label for="nama_skema" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Skema <span class="text-red-500">*</span>
        </label>

        <input type="text" name="nama_skema" id="nama_skema" value="{{ old('nama_skema', $skema->nama_skema) }}"
            placeholder="Masukkan nama skema"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>

        @error('nama_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="md:col-span-2">
        <label for="deskripsi" class="mb-2 block text-sm font-medium text-gray-700">
            Deskripsi
        </label>

        <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Masukkan deskripsi skema"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('deskripsi', $skema->deskripsi) }}</textarea>

        @error('deskripsi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Skema
        </label>

        <input type="hidden" name="status_skema" value="0">

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="status_skema" value="1"
                {{ old('status_skema', $skema->exists ? (int) $skema->status_skema : 1) == 1 ? 'checked' : '' }}
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">
            <span class="text-sm text-gray-700">Aktif</span>
        </label>

        @error('status_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.skema.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit"
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]"
        {{ $jenisSkemas->isEmpty() ? 'disabled' : '' }}>
        {{ $skema->exists ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>

</div>
