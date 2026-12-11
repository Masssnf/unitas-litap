@php
    $selectedRole = old('role', isset($user) ? $user->getRoleNames()->first() : '');

    $selectedDosen = old('dosen_id', $user->dosen_id ?? '');
@endphp

<div class="space-y-5">

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Nama Pengguna <span class="text-red-500">*</span>
        </label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
            placeholder="Masukkan nama pengguna"
            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Email <span class="text-red-500">*</span>
        </label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
            placeholder="nama@email.com"
            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Role Pengguna <span class="text-red-500">*</span>
        </label>
        <select name="role" id="role" required
            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
            <option value="">Pilih Role</option>
            @foreach ($roles as $role)
                <option value="{{ $role->name }}" @selected($selectedRole === $role->name)>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
        @error('role')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div id="dosen-wrapper" class="hidden">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Hubungkan Data Dosen
            <span id="dosen-required" class="text-red-500">*</span>
        </label>

        <select name="dosen_id" id="dosen_id"
            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
            <option value="">Pilih Dosen</option>
            @foreach ($dosens as $dosen)
                <option value="{{ $dosen->id }}" data-fakultas="{{ $dosen->fakultas->nama_fakultas ?? '-' }}"
                    data-prodi="{{ $dosen->prodi->nama_prodi ?? '-' }}" @selected((string) $selectedDosen === (string) $dosen->id)>
                    {{ $dosen->nama_dosen }} - {{ $dosen->nidn }}
                </option>
            @endforeach
        </select>

        @error('dosen_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        <div id="dosen-info" class="mt-3 hidden rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm">
            <p class="text-gray-500">Fakultas</p>
            <p id="info-fakultas" class="font-medium text-gray-700">-</p>

            <p class="mt-2 text-gray-500">Program Studi</p>
            <p id="info-prodi" class="font-medium text-gray-700">-</p>
        </div>

        <p class="mt-2 text-xs text-gray-500">
            Untuk Reviewer internal, pemilihan Dosen bersifat opsional.
        </p>
    </div>

    @if (!isset($user))
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Password <span class="text-red-500">*</span>
            </label>
            <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"
                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Konfirmasi Password <span class="text-red-500">*</span>
            </label>
            <input type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Ulangi password"
                class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
        </div>
    @else
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-700">Ubah Password</p>
            <p class="mt-1 text-xs text-gray-500">
                Kosongkan jika tidak ingin mengubah password.
            </p>

            <input type="password" name="password" autocomplete="new-password"
                placeholder="Password baru (minimal 8 karakter)"
                class="mt-3 w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">

            <input type="password" name="password_confirmation" autocomplete="new-password"
                placeholder="Konfirmasi password baru"
                class="mt-3 w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">

            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Status Pengguna <span class="text-red-500">*</span>
        </label>

        <select name="status_pengguna" required
            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
            <option value="1" @selected((string) old('status_pengguna', $user->status_pengguna ?? 1) === '1')>
                Aktif
            </option>
            <option value="0" @selected((string) old('status_pengguna', $user->status_pengguna ?? 1) === '0')>
                Nonaktif
            </option>
        </select>
        @error('status_pengguna')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const role = document.getElementById('role');
        const wrapper = document.getElementById('dosen-wrapper');
        const dosen = document.getElementById('dosen_id');
        const requiredLabel = document.getElementById('dosen-required');
        const info = document.getElementById('dosen-info');

        function updateDosenField() {
            const value = role.value;
            const show = value === 'Dosen' || value === 'Reviewer';

            wrapper.classList.toggle('hidden', !show);
            dosen.disabled = !show;
            dosen.required = value === 'Dosen';
            requiredLabel.classList.toggle('hidden', value !== 'Dosen');

            if (!show) {
                dosen.value = '';
            }

            updateDosenInfo();
        }

        function updateDosenInfo() {
            const option = dosen.options[dosen.selectedIndex];

            if (option && option.value) {
                info.classList.remove('hidden');
                document.getElementById('info-fakultas').textContent =
                    option.dataset.fakultas || '-';
                document.getElementById('info-prodi').textContent =
                    option.dataset.prodi || '-';
            } else {
                info.classList.add('hidden');
            }
        }

        role.addEventListener('change', updateDosenField);
        dosen.addEventListener('change', updateDosenInfo);

        updateDosenField();
    });
</script>
