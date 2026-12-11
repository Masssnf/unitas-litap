@csrf

@if ($prodi->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Fakultas --}}
    <div>
        <label for="fakultas_id" class="mb-2 block text-sm font-medium text-gray-700">
            Fakultas <span class="text-red-500">*</span>
        </label>

        <select id="fakultas_id" name="fakultas_id" required
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <option value="">-- Pilih Fakultas --</option>

            @foreach ($fakultas as $item)
                <option value="{{ $item->id }}" @selected(old('fakultas_id', $prodi->fakultas_id) == $item->id)>
                    {{ $item->nama_fakultas }}
                </option>
            @endforeach

        </select>

        @error('fakultas_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        @if ($fakultas->isEmpty())
            <p class="mt-2 text-xs text-amber-700">
                Belum ada data fakultas. Tambahkan fakultas terlebih dahulu.
            </p>
        @endif
    </div>

    {{-- Kode Prodi --}}
    <div>
        <label for="kode_prodi" class="mb-2 block text-sm font-medium text-gray-700">
            Kode Program Studi <span class="text-red-500">*</span>
        </label>

        <input type="text" id="kode_prodi" name="kode_prodi" value="{{ old('kode_prodi', $prodi->kode_prodi) }}"
            placeholder="Contoh: MI" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('kode_prodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Prodi --}}
    <div>
        <label for="nama_prodi" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Program Studi <span class="text-red-500">*</span>
        </label>

        <input type="text" id="nama_prodi" name="nama_prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}"
            placeholder="Masukkan nama program studi" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_prodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenjang --}}
    <div>
        <label for="jenjang_prodi" class="mb-2 block text-sm font-medium text-gray-700">
            Jenjang Pendidikan <span class="text-red-500">*</span>
        </label>

        <select id="jenjang_prodi" name="jenjang_prodi" required
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <option value="">-- Pilih Jenjang --</option>

            @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $jenjang)
                <option value="{{ $jenjang }}" @selected(old('jenjang_prodi', $prodi->jenjang_prodi) == $jenjang)>
                    {{ $jenjang }}
                </option>
            @endforeach

        </select>

        @error('jenjang_prodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Ketua Program Studi --}}
    <div>
        <label for="nama_kaprodi" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Ketua Program Studi
        </label>

        <input type="text" id="nama_kaprodi" name="nama_kaprodi"
            value="{{ old('nama_kaprodi', $prodi->nama_kaprodi) }}" placeholder="Masukkan nama kaprodi"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_kaprodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email Kaprodi --}}
    <div>
        <label for="email_kaprodi" class="mb-2 block text-sm font-medium text-gray-700">
            Email Ketua Program Studi
        </label>

        <input type="email" id="email_kaprodi" name="email_kaprodi"
            value="{{ old('email_kaprodi', $prodi->email_kaprodi) }}" placeholder="kaprodi@unitas.ac.id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('email_kaprodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Telepon Kaprodi --}}
    <div>
        <label for="telepon_kaprodi" class="mb-2 block text-sm font-medium text-gray-700">
            Nomor Telepon Ketua Program Studi
        </label>

        <input type="text" id="telepon_kaprodi" name="telepon_kaprodi"
            value="{{ old('telepon_kaprodi', $prodi->telepon_kaprodi) }}" placeholder="08xxxxxxxxxx"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('telepon_kaprodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Program Studi
        </label>

        <input type="hidden" name="status_prodi" value="0">

        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
            <input type="checkbox" name="status_prodi" value="1" @checked(old('status_prodi', $prodi->exists ? $prodi->status_prodi : true))
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">

            <span class="text-sm text-gray-700">
                Program studi aktif
            </span>
        </label>

        @error('status_prodi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.prodi.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit" @disabled($fakultas->isEmpty())
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629] disabled:cursor-not-allowed disabled:opacity-50">
        {{ $prodi->exists ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
    </button>

</div>
