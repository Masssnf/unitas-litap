@csrf

@if ($periodeSkema->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Periode --}}
    <div>
        <label for="periode_id" class="mb-2 block text-sm font-medium text-gray-700">
            Periode <span class="text-red-500">*</span>
        </label>

        <select name="periode_id" id="periode_id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>
            <option value="">-- Pilih Periode --</option>

            @foreach ($periodes as $periode)
                <option value="{{ $periode->id }}"
                    {{ old('periode_id', $periodeSkema->periode_id) == $periode->id ? 'selected' : '' }}>
                    {{ $periode->kode_periode }} - {{ $periode->nama_periode }}
                </option>
            @endforeach
        </select>

        @error('periode_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tahun Anggaran --}}
    <div>
        <label for="tahun_anggaran_id" class="mb-2 block text-sm font-medium text-gray-700">
            Tahun Anggaran <span class="text-red-500">*</span>
        </label>

        <select name="tahun_anggaran_id" id="tahun_anggaran_id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>
            <option value="">-- Pilih Tahun Anggaran --</option>

            @foreach ($tahunAnggarans as $tahunAnggaran)
                <option value="{{ $tahunAnggaran->id }}"
                    {{ old('tahun_anggaran_id', $periodeSkema->tahun_anggaran_id) == $tahunAnggaran->id ? 'selected' : '' }}>
                    {{ $tahunAnggaran->tahun }}
                </option>
            @endforeach
        </select>

        @error('tahun_anggaran_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Skema --}}
    <div class="md:col-span-2">
        <label for="skema_id" class="mb-2 block text-sm font-medium text-gray-700">
            Skema <span class="text-red-500">*</span>
        </label>

        <select name="skema_id" id="skema_id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"
            required>
            <option value="">-- Pilih Skema --</option>

            @foreach ($skemas as $skema)
                <option value="{{ $skema->id }}"
                    {{ old('skema_id', $periodeSkema->skema_id) == $skema->id ? 'selected' : '' }}>
                    {{ $skema->kode_skema }} - {{ $skema->nama_skema }}
                    ({{ $skema->jenisSkema?->nama_jenis_skema ?? 'Tanpa jenis' }})
                </option>
            @endforeach
        </select>

        @error('skema_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Keterangan --}}
    <div class="md:col-span-2">
        <label for="keterangan" class="mb-2 block text-sm font-medium text-gray-700">
            Keterangan
        </label>

        <textarea name="keterangan" id="keterangan" rows="4" placeholder="Masukkan keterangan tambahan jika diperlukan"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('keterangan', $periodeSkema->keterangan) }}</textarea>

        @error('keterangan')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Periode Skema
        </label>

        <input type="hidden" name="status_periode_skema" value="0">

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="status_periode_skema" value="1"
                {{ old('status_periode_skema', $periodeSkema->exists ? (int) $periodeSkema->status_periode_skema : 1) == 1 ? 'checked' : '' }}
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">
            <span class="text-sm text-gray-700">Aktif</span>
        </label>

        @error('status_periode_skema')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.periode-skema.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit"
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]"
        {{ $periodes->isEmpty() || $tahunAnggarans->isEmpty() || $skemas->isEmpty() ? 'disabled' : '' }}>
        {{ $periodeSkema->exists ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>

</div>
