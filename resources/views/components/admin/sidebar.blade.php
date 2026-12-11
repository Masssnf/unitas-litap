```blade
@php
    $user = auth()->user();

    if ($user->hasRole('Super Admin')) {
        $dashboardRoute = 'dashboard.super-admin.index';
    } elseif ($user->hasRole('Admin LPPM')) {
        $dashboardRoute = 'dashboard.admin.index';
    } elseif ($user->hasRole('Dosen')) {
        $dashboardRoute = 'dosen.index';
    } elseif ($user->hasRole('Reviewer')) {
        $dashboardRoute = 'dashboard.reviewer.index';
    } elseif ($user->hasRole('Pimpinan')) {
        $dashboardRoute = 'dashboard.pimpinan.index';
    } else {
        $dashboardRoute = 'dashboard';
    }
@endphp

<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-[#172B22] text-gray-300 lg:flex">

    {{-- Logo --}}
    <div class="flex h-20 items-center border-b border-white/10 px-6">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-sm font-semibold text-white">
            LU
        </div>

        <div class="ml-3">
            <h1 class="text-sm font-semibold tracking-wide text-white">
                LITAPDIMAS
            </h1>
            <p class="mt-1 text-xs text-gray-400">
                Universitas Islam Tasikmalaya
            </p>
        </div>
    </div>

    {{-- Profil pengguna --}}
    {{-- <div class="mx-4 mt-6 flex items-center gap-3 border-b border-white/10 px-2 pb-5">
        <div
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-medium text-white">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-white">
                {{ $user->name }}
            </p>
            <p class="mt-1 truncate text-xs text-gray-400">
                {{ $user->getRoleNames()->first() ?? 'Tanpa Role' }}
            </p>
        </div>
    </div> --}}

    {{-- Menu --}}
    <nav class="sidebar-menu mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-5">

        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
            Menu Utama
        </p>

        <a href="{{ route($dashboardRoute) }}"
            class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
            {{ request()->routeIs('dashboard*') ? 'border-l-2 border-green-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span class="text-base">⌂</span>
            Dashboard
        </a>

        @if ($user->hasRole('Dosen'))
        <a href="{{ route('dosen.profil.show') }}"
            class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
            {{ request()->routeIs('dosen.profil.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <span>▤</span>
            Profil Saya
        </a>
        @endif

        @if ($user->hasRole('Super Admin'))
            <a href="{{ route('admin.users.index') }}"
                class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                        {{ request()->routeIs('admin.users.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span>▤</span>
                Manajemen Pengguna
            </a>
        @endif
        @if ($user->hasAnyRole(['Super Admin', 'Admin LPPM']))
            <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                Administrasi
            </p>

            <div class="space-y-1 text-sm text-gray-400">

                <div class="space-y-1">

                    {{-- Menu Fakultas --}}
                    <a href="{{ route('admin.fakultas.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.fakultas.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Fakultas
                    </a>

                    {{-- Menu Program Studi --}}
                    <a href="{{ route('admin.prodi.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.prodi.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Program Studi
                    </a>

                    {{-- Menu Dosen --}}
                    <a href="{{ route('admin.dosen.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.dosen.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Data Dosen
                    </a>



                    <a href="{{ route('admin.jenis-reviewer.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.jenis-reviewer.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Jenis Reviewer
                    </a>

                    <a href="{{ route('admin.reviewer.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.reviewer.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Reviewer
                    </a>

                    <a href="{{ route('admin.periode.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.periode.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Periode
                    </a>

                    <a href="{{ route('admin.tahun-anggaran.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.tahun-anggaran.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Tahun Anggaran
                    </a>

                    <a href="{{ route('admin.jenis-skema.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.jenis-skema.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Jenis Skema
                    </a>

                    <a href="{{ route('admin.skema.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.skema.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Skema
                    </a>

                    <a href="{{ route('admin.periode-skema.index') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition
                    {{ request()->routeIs('admin.periode-skema.*') ? 'border-l-2 border-gray-400 bg-white/10 font-medium text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                        <span>▤</span>
                        Periode Skema
                    </a>

                </div>

            </div>
        @endif

        @if ($user->hasAnyRole(['Dosen', 'Admin LPPM', 'Super Admin']))
            <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                Kegiatan
            </p>

            <div class="space-y-1 text-sm text-gray-400">
                <div class="rounded-md px-3 py-2.5">
                    <span class="mr-3">▤</span>
                    Pengajuan Proposal
                </div>

                <div class="rounded-md px-3 py-2.5">
                    <span class="mr-3">▤</span>
                    Laporan Kegiatan
                </div>
            </div>
        @endif

        @if ($user->hasAnyRole(['Reviewer', 'Admin LPPM', 'Super Admin']))
            <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                Penilaian
            </p>

            <div class="rounded-md px-3 py-2.5 text-sm text-gray-400">
                <span class="mr-3">✓</span>
                Review Proposal
            </div>
        @endif

        @if ($user->hasAnyRole(['Pimpinan', 'Admin LPPM', 'Super Admin']))
            <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                Pelaporan
            </p>

            <div class="rounded-md px-3 py-2.5 text-sm text-gray-400">
                <span class="mr-3">▤</span>
                Rekapitulasi
            </div>
        @endif

    </nav>

    {{-- Footer --}}
    <div class="border-t border-white/10 px-6 py-4">
        <p class="text-xs text-gray-500">
            Litapdimas UNITAS
        </p>
        <p class="mt-1 text-[11px] text-gray-600">
            Sistem Informasi Internal
        </p>
    </div>

</aside>
```
