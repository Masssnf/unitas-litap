@extends('layouts.admin')

@section('page-title', 'Skema')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Skema</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola data skema penelitian dan pengabdian Litapdimas UNITAS.
                </p>
            </div>

            <a href="{{ route('admin.skema.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                + Tambah Skema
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

        {{-- Card Tabel --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Daftar Skema</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Total {{ $skemas->total() }} data skema.
                    </p>
                </div>

                <form action="{{ route('admin.skema.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row">

                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari skema..."
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

                    <button type="submit"
                        class="rounded-lg bg-[#244536] px-4 py-2 text-sm font-medium text-white hover:bg-[#193629]">
                        Cari
                    </button>

                    <a href="{{ route('admin.skema.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </form>
            </div>

            {{-- Pencarian --}}
            {{-- <div class="border-b border-gray-100 p-5">
                <form action="{{ route('admin.skema.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari kode, nama, atau jenis skema..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:max-w-md">

                    <div class="flex gap-2">
                        <button type="submit"
                            class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                            Cari
                        </button>

                        <a href="{{ route('admin.skema.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Reset
                        </a>
                    </div>
                </form>
            </div> --}}

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">Kode Skema</th>
                            <th class="px-5 py-4 font-semibold">Nama Skema</th>
                            <th class="px-5 py-4 font-semibold">Jenis Skema</th>
                            <th class="px-5 py-4 text-center font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($skemas as $index => $skema)
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $skemas->firstItem() + $index }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-800">
                                    {{ $skema->kode_skema }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $skema->nama_skema }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $skema->jenisSkema?->nama_jenis_skema ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    @if ($skema->status_skema)
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-500">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.skema.show', ['skema' => $skema->id]) }}"
                                            class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.skema.edit', ['skema' => $skema->id]) }}"
                                            class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                            Edit
                                        </a>


                                        <form action="{{ route('admin.skema.destroy', ['skema' => $skema->id]) }}" method="POST"
                                            class="form-hapus inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>


                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                    Belum ada data skema.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $skemas->links() }}
            </div>

        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-hapus').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                alert('SweetAlert belum dimuat.');
                return;
            }

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data Skema yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#244536',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function (result) {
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
