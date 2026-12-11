@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Manajemen Pengguna
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola akun pengguna dan hak akses sistem Litapdimas UNITAS.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                + Tambah Pengguna
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-4">

                <div class="md:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, email, atau NIDN..."
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
                </div>

                <div>
                    <select name="role"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
                        <option value="">Semua Role</option>
                        @foreach (\Spatie\Permission\Models\Role::where('guard_name', 'web')->orderBy('name')->get() as $role)
                            <option value="{{ $role->name }}" @selected(request('role') === $role->name)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-[#244536] focus:ring-[#244536]">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(request('status') === '1')>Aktif</option>
                        <option value="0" @selected(request('status') === '0')>Nonaktif</option>
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-4">
                    <button type="submit"
                        class="rounded-lg bg-[#244536] px-4 py-2 text-sm font-medium text-white hover:bg-[#193629]">
                        Cari
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Pengguna</th>
                            <th class="px-5 py-4">Data Dosen</th>
                            <th class="px-5 py-4">Role</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">
                                        {{ $user->name }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $user->email }}
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    @if ($user->dosen)
                                        <div class="font-medium text-gray-700">
                                            {{ $user->dosen->nama_dosen }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            NIDN: {{ $user->dosen->nidn }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            {{ $user->dosen->fakultas->nama_fakultas ?? '-' }}
                                            /
                                            {{ $user->dosen->prodi->nama_prodi ?? '-' }}
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @forelse($user->getRoleNames() as $role)
                                        <span
                                            class="mb-1 inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                            {{ $role }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400">Belum ada role</span>
                                    @endforelse
                                </td>

                                <td class="px-5 py-4">
                                    @if ($user->status_pengguna)
                                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                            Detail
                                        </a>

                                        @if (auth()->id() !== $user->id && !(auth()->user()->hasRole('Admin LPPM') && $user->hasRole('Super Admin')))
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                class="form-hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-5 py-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.form-hapus').forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        event.preventDefault();

                        if (typeof Swal === 'undefined') {
                            alert('SweetAlert belum dimuat. Silakan periksa konfigurasi SweetAlert.');
                            return;
                        }

                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: 'Data pengguna yang dihapus tidak dapat dikembalikan!',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#244536',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal',
                            reverseButtons: true
                        }).then(function(result) {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                });
            });
        </script>
    @endpush
@endsection
