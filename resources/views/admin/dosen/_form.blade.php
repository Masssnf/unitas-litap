@csrf

@if ($dosen->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- NIDN --}}
    <div>
        <label for="nidn" class="mb-2 block text-sm font-medium text-gray-700">
            NIDN <span class="text-red-500">*</span>
        </label>

        <input type="text" id="nidn" name="nidn" value="{{ old('nidn', $dosen->nidn) }}"
            placeholder="Masukkan NIDN" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nidn')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Dosen --}}
    <div>
        <label for="nama_dosen" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Lengkap <span class="text-red-500">*</span>
        </label>

        <input type="text" id="nama_dosen" name="nama_dosen" value="{{ old('nama_dosen', $dosen->nama_dosen) }}"
            placeholder="Masukkan nama lengkap dosen" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_dosen')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenis Kelamin --}}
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

    {{-- Email --}}
    <div>
        <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
            Email <span class="text-red-500">*</span>
        </label>

        <input type="email" id="email" name="email" value="{{ old('email', $dosen->email) }}"
            placeholder="dosen@unitas.ac.id" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
    {{-- Fakultas --}}
    <div>
        <label for="fakultas_id" class="mb-2 block text-sm font-medium text-gray-700">
            Fakultas <span class="text-red-500">*</span>
        </label>

        <select id="fakultas_id" name="fakultas_id" required
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <option value="">-- Pilih Fakultas --</option>

            @foreach ($fakultas as $item)
                <option value="{{ $item->id }}" @selected(old('fakultas_id', $dosen->fakultas_id) == $item->id)>
                    {{ $item->nama_fakultas }}
                </option>
            @endforeach

        </select>

        @error('fakultas_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Program Studi --}}
    <div>
        <label for="prodi_id" class="mb-2 block text-sm font-medium text-gray-700">
            Program Studi <span class="text-red-500">*</span>
        </label>

        <select id="prodi_id" name="prodi_id" required @disabled($fakultas->isEmpty())
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 disabled:bg-gray-100">

            <option value="">-- Pilih Program Studi --</option>

            @foreach ($prodi as $item)
                <option value="{{ $item->id }}" @selected(old('prodi_id', $dosen->prodi_id) == $item->id)>
                    {{ $item->jenjang_prodi }} - {{ $item->nama_prodi }}
                </option>
            @endforeach

        </select>

        @error('prodi_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        <p id="prodi-info" class="mt-1 text-xs text-gray-400">
            Pilih fakultas terlebih dahulu.
        </p>
    </div>

    {{-- Telepon --}}
    <div>
        <label for="telepon_dosen" class="mb-2 block text-sm font-medium text-gray-700">
            Nomor Telepon
        </label>

        <input type="text" id="telepon_dosen" name="telepon_dosen" value="{{ old('telepon_dosen', $dosen->telepon_dosen) }}"
            placeholder="08xxxxxxxxxx"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('telepon_dosen')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Dosen
        </label>

        <input type="hidden" name="status_dosen" value="0">

        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
            <input type="checkbox" name="status_dosen" value="1" @checked(old('status_dosen', $dosen->exists ? $dosen->status_dosen : true))
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">

            <span class="text-sm text-gray-700">
                Dosen aktif
            </span>
        </label>

        @error('status_dosen')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Alamat --}}
    <div class="md:col-span-2">
        <label for="alamat_dosen" class="mb-2 block text-sm font-medium text-gray-700">
            Alamat
        </label>

        <textarea id="alamat_dosen" name="alamat_dosen" rows="3" placeholder="Masukkan alamat dosen"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('alamat_dosen', $dosen->alamat_dosen) }}</textarea>

        @error('alamat_dosen')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Tombol --}}
<div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.dosen.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit" @disabled($fakultas->isEmpty())
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629] disabled:cursor-not-allowed disabled:opacity-50">

        {{ $dosen->exists ? 'Simpan Perubahan' : 'Simpan Data Dosen' }}

    </button>

</div>

{{-- Dropdown Program Studi berdasarkan Fakultas --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const fakultasSelect = document.getElementById('fakultas_id');
        const prodiSelect = document.getElementById('prodi_id');
        const prodiInfo = document.getElementById('prodi-info');

        const initialProdiId = @json(old('prodi_id', $dosen->prodi_id));

        async function loadProdi(fakultasId, selectedProdi = '') {

            prodiSelect.innerHTML = '<option value="">Memuat program studi...</option>';
            prodiSelect.disabled = true;

            if (!fakultasId) {
                prodiSelect.innerHTML = '<option value="">-- Pilih Program Studi --</option>';
                prodiInfo.textContent = 'Pilih fakultas terlebih dahulu.';
                return;
            }

            try {
                const url = @json(route('admin.fakultas.prodi', ['fakultas' => '__ID__']))
                    .replace('__ID__', encodeURIComponent(fakultasId));

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data program studi.');
                }

                const data = await response.json();

                prodiSelect.innerHTML = '<option value="">-- Pilih Program Studi --</option>';

                data.forEach(function(item) {
                    const option = document.createElement('option');

                    option.value = item.id;
                    option.textContent = item.jenjang_prodi + ' - ' + item.nama_prodi;

                    if (String(item.id) === String(selectedProdi)) {
                        option.selected = true;
                    }

                    prodiSelect.appendChild(option);
                });

                prodiSelect.disabled = false;

                if (data.length === 0) {
                    prodiInfo.textContent = 'Belum ada program studi aktif pada fakultas ini.';
                    prodiSelect.disabled = true;
                } else {
                    prodiInfo.textContent = 'Pilih program studi yang sesuai.';
                }

            } catch (error) {
                prodiSelect.innerHTML = '<option value="">Gagal memuat program studi</option>';
                prodiInfo.textContent = 'Terjadi kesalahan saat mengambil data.';
                prodiSelect.disabled = true;
            }
        }

        fakultasSelect.addEventListener('change', function() {
            loadProdi(this.value);
        });

        // Memuat pilihan prodi saat halaman edit atau saat validasi gagal.
        if (fakultasSelect.value) {
            loadProdi(fakultasSelect.value, initialProdiId);
        } else {
            prodiSelect.disabled = true;
        }

    });
</script>
