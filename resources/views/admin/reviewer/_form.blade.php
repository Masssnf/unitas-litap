@csrf

@if ($reviewer->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    {{-- Nama Reviewer --}}
    <div>
        <label for="nama_reviewer" class="mb-2 block text-sm font-medium text-gray-700">
            Nama Lengkap Reviewer <span class="text-red-500">*</span>
        </label>

        <input type="text" id="nama_reviewer" name="nama_reviewer"
            value="{{ old('nama_reviewer', $reviewer->nama_reviewer) }}" placeholder="Masukkan nama lengkap reviewer"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('nama_reviewer')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
            Email <span class="text-red-500">*</span>
        </label>

        <input type="email" id="email" name="email" value="{{ old('email', $reviewer->email) }}"
            placeholder="reviewer@email.com" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nomor Telepon --}}
    <div>
        <label for="telepon" class="mb-2 block text-sm font-medium text-gray-700">
            Nomor Telepon
        </label>

        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $reviewer->telepon) }}"
            placeholder="08xxxxxxxxxx"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('telepon')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Institusi --}}
    <div>
        <label for="institusi" class="mb-2 block text-sm font-medium text-gray-700">
            Institusi
        </label>

        <input type="text" id="institusi" name="institusi" value="{{ old('institusi', $reviewer->institusi) }}"
            placeholder="Masukkan nama institusi"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

        @error('institusi')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenis Reviewer --}}
    <div>
        <label for="jenis_reviewer_id" class="mb-2 block text-sm font-medium text-gray-700">
            Jenis Reviewer <span class="text-red-500">*</span>
        </label>

        <select id="jenis_reviewer_id" name="jenis_reviewer_id" required
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <option value="">-- Pilih Jenis Reviewer --</option>

            @foreach ($jenisReviewers as $item)
                <option value="{{ $item->id }}"
                    data-internal="{{ str_contains(strtolower($item->nama_jenis_reviewer), 'internal') ? '1' : '0' }}"
                    @selected(old('jenis_reviewer_id', $reviewer->jenis_reviewer_id) == $item->id)>
                    {{ $item->nama_jenis_reviewer }}
                </option>
            @endforeach

        </select>

        @error('jenis_reviewer_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Dosen Kampus --}}
    <div id="dosen-wrapper" class="hidden">
        <label for="dosen_id" class="mb-2 block text-sm font-medium text-gray-700">
            Dosen Kampus <span class="text-red-500">*</span>
        </label>

        <select id="dosen_id" name="dosen_id"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <option value="">-- Pilih Dosen --</option>

            @foreach ($dosens as $item)
                <option value="{{ $item->id }}" @selected(old('dosen_id', $reviewer->dosen_id) == $item->id)>
                    {{ $item->nidn }} - {{ $item->nama_dosen }}
                </option>
            @endforeach

        </select>

        @error('dosen_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-1 text-xs text-gray-400">
            Pilih dosen kampus yang terdaftar sebagai reviewer internal.
        </p>
    </div>

    {{-- Bidang Keahlian --}}
    <div class="md:col-span-2">
        <label for="bidang_keahlian" class="mb-2 block text-sm font-medium text-gray-700">
            Bidang Keahlian
        </label>

        <textarea id="bidang_keahlian" name="bidang_keahlian" rows="3" placeholder="Masukkan bidang keahlian reviewer"
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('bidang_keahlian', $reviewer->bidang_keahlian) }}</textarea>

        @error('bidang_keahlian')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status Reviewer --}}
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Reviewer
        </label>

        <input type="hidden" name="status_reviewer" value="0">

        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
            <input type="checkbox" name="status_reviewer" value="1" @checked(old('status_reviewer', $reviewer->exists ? $reviewer->status_reviewer : true))
                class="rounded border-gray-300 text-green-800 focus:ring-green-800">

            <span class="text-sm text-gray-700">
                Reviewer aktif
            </span>
        </label>

        @error('status_reviewer')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Tombol --}}
<div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

    <a href="{{ route('admin.reviewer.index') }}"
        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
        Batal
    </a>

    <button type="submit" @disabled($jenisReviewers->isEmpty())
        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629] disabled:cursor-not-allowed disabled:opacity-50">

        {{ $reviewer->exists ? 'Simpan Perubahan' : 'Simpan Data Reviewer' }}

    </button>

</div>

{{-- Menampilkan pilihan dosen jika jenis reviewer internal --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const jenisReviewerSelect = document.getElementById('jenis_reviewer_id');
        const dosenWrapper = document.getElementById('dosen-wrapper');
        const dosenSelect = document.getElementById('dosen_id');

        function toggleDosen() {
            const selectedOption = jenisReviewerSelect.options[jenisReviewerSelect.selectedIndex];

            const isInternal = selectedOption &&
                selectedOption.dataset.internal === '1';

            if (isInternal) {
                dosenWrapper.classList.remove('hidden');
                dosenSelect.required = true;
                dosenSelect.disabled = false;
            } else {
                dosenWrapper.classList.add('hidden');
                dosenSelect.required = false;
                dosenSelect.value = '';
                dosenSelect.disabled = true;
            }
        }

        jenisReviewerSelect.addEventListener('change', toggleDosen);

        toggleDosen();

    });
</script>
