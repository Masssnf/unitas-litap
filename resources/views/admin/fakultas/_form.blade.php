@csrf

@if ($fakultas->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Kode Fakultas --}}
    <div>
        <label for="kode_fakultas" class="mb-2 block text-sm font-medium text-gray-700">
            Kode Fakultas <span class="text-red-500">*</span>
        </label>

        <input type="text" id="kode_fakultas" name="kode_fakultas"
            value="{{ old('kode_fakultas', $fakultas->kode_fakultas) }}" placeholder="Contoh: FAI" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('kode_fakultas')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Fakultas --}}
    <div>
        <label for="nama_fakultas" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Fakultas <span class="text-red-500">*</span>
        </label>

        <input type="text" id="nama_fakultas" name="nama_fakultas"
            value="{{ old('nama_fakultas', $fakultas->nama_fakultas) }}" placeholder="Masukkan nama fakultas" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_fakultas')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Dekan --}}
    <div>
        <label for="nama_dekan" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Dekan
        </label>

        <input type="text" id="nama_dekan" name="nama_dekan" value="{{ old('nama_dekan', $fakultas->nama_dekan) }}"
            placeholder="Masukkan nama dekan"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_dekan')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email Dekan --}}
    <div>
        <label for="email_dekan" class="mb-2 block text-sm font-medium text-gray-700">
            Email Dekan
        </label>

        <input type="email" id="email_dekan" name="email_dekan"
            value="{{ old('email_dekan', $fakultas->email_dekan) }}" placeholder="dekan@unitas.ac.id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('email_dekan')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Telepon Dekan --}}
    <div>
        <label for="telepon_dekan" class="mb-2 block text-sm font-medium text-gray-700">
            Nomor Telepon Dekan
        </label>

        <input type="text" id="telepon_dekan" name="telepon_dekan"
            value="{{ old('telepon_dekan', $fakultas->telepon_dekan) }}" placeholder="08xxxxxxxxxx"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('telepon_dekan')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status Fakultas --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Fakultas
        </label>

        <input type="hidden" name="status_fakultas" value="0">

        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
            <input type="checkbox" name="status_fakultas" value="1" @checked(old('status_fakultas', $fakultas->exists ? $fakultas->status_fakultas : true))
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">

            <span class="text-sm text-gray-700">
                Fakultas aktif
            </span>
        </label>

        @error('status_fakultas')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.fakultas.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit"
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
        {{ $fakultas->exists ? 'Simpan Perubahan' : 'Simpan Fakultas' }}
    </button>

</div>
