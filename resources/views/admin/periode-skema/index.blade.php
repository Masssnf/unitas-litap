@extends('layouts.admin')

@section('page-title', 'Periode Skema')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Periode Skema</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola hubungan periode, tahun anggaran, dan skema.
                </p>
            </div>

            <a href="{{ route('admin.periode-skema.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-[#244536] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]">
                + Tambah Periode Skema
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Card Tabel --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

            <div class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Daftar Periode Skema</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Total {{ $periodeSkemas->total() }} data periode skema.
                    </p>
                </div>

                <form action="{{ route('admin.periode-skema.index') }}" method="GET"
                    class="flex flex-col gap-2 sm:flex-row">

                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari periode skema..."
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

                    <button type="submit"
                        class="rounded-lg bg-[#244536] px-4 py-2 text-sm font-medium text-white hover:bg-[#193629]">
                        Cari
                    </button>

                    <a href="{{ route('admin.periode-skema.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </form>
            </div>

            {{-- Pencarian --}}
            {{-- <div class="border-b border-gray-100 p-5">
            <form
                action="{{ route('admin.periode-skema.index') }}"
                method="GET"
                class="flex flex-col gap-3 sm:flex-row"
            >
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari periode, tahun anggaran, atau skema..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800 sm:max-w-md"
                >

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-[#244536] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#193629]"
                    >
                        Cari
                    </button>

                    <a
                        href="{{ route('admin.periode-skema.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Reset
                    </a>
                </div>
            </form>
        </div> --}}

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1200px] text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No</th>
                            <th class="px-5 py-4 font-semibold">Periode</th>
                            <th class="px-5 py-4 font-semibold">Tahun Anggaran</th>
                            <th class="px-5 py-4 font-semibold">Skema</th>
                            <th class="px-5 py-4 text-center font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($periodeSkemas as $index => $periodeSkema)
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $periodeSkemas->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800">
                                        {{ $periodeSkema->periode?->nama_periode ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $periodeSkema->periode?->kode_periode ?? '-' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                                    {{ $periodeSkema->tahunAnggaran?->tahun ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800">
                                        {{ $periodeSkema->skema?->nama_skema ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $periodeSkema->skema?->kode_skema ?? '-' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    @if ($periodeSkema->status_periode_skema)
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
                                        <a href="{{ route('admin.periode-skema.show', ['periodeSkema' => $periodeSkema->id]) }}"
                                            class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.periode-skema.edit', ['periodeSkema' => $periodeSkema->id]) }}"
                                            class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.periode-skema.destroy', $periodeSkema->id) }}" method="POST"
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
                                    Belum ada data Periode Skema.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $periodeSkemas->links() }}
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
                            alert('SweetAlert belum dimuat.');
                            return;
                        }

                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: 'Data Periode Skema yang dihapus tidak dapat dikembalikan!',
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
