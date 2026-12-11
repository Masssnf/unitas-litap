@csrf

@if ($periode->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Kode Periode --}}
    <div>
        <label for="kode_periode" class="mb-2 block text-sm font-medium text-gray-700">
            Kode Periode <span class="text-red-500">*</span>
        </label>

        <input type="text" id="kode_periode" name="kode_periode"
            value="{{ old('kode_periode', $periode->kode_periode) }}" placeholder="Contoh: PRD-001" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('kode_periode')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Periode --}}
    <div>
        <label for="nama_periode" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Periode <span class="text-red-500">*</span>
        </label>

        <input type="text" id="nama_periode" name="nama_periode"
            value="{{ old('nama_periode', $periode->nama_periode) }}" placeholder="Contoh: Periode Ganjil 2027" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_periode')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal Mulai --}}
    <div>
        <label for="tanggal_mulai" class="mb-2 block text-sm font-medium text-gray-700">
            Tanggal Mulai <span class="text-red-500">*</span>
        </label>

        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
            value="{{ old('tanggal_mulai', $periode->tanggal_mulai?->format('Y-m-d')) }}" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('tanggal_mulai')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal Selesai --}}
    <div>
        <label for="tanggal_selesai" class="mb-2 block text-sm font-medium text-gray-700">
            Tanggal Selesai <span class="text-red-500">*</span>
        </label>

        <input type="date" id="tanggal_selesai" name="tanggal_selesai"
            value="{{ old('tanggal_selesai', $periode->tanggal_selesai?->format('Y-m-d')) }}" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('tanggal_selesai')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Keterangan --}}
    <div class="md:col-span-2">
        <label for="keterangan" class="mb-2 block text-sm font-medium text-gray-700">
            Keterangan
        </label>

        <textarea id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan periode"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('keterangan', $periode->keterangan) }}</textarea>

        @error('keterangan')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Periode
        </label>

        <input type="hidden" name="status_periode" value="0">

        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
            <input type="checkbox" name="status_periode" value="1" @checked(old('status_periode', $periode->exists ? $periode->status_periode : true))
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">

            <span class="text-sm text-gray-700">Periode aktif</span>
        </label>

        @error('status_periode')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.periode.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit"
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
        {{ $periode->exists ? 'Simpan Perubahan' : 'Simpan Data Periode' }}
    </button>

</div>
