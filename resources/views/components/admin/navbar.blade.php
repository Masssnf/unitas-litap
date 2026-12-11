<header class="sticky top-0 z-30 border-b border-gray-200 bg-white">
    <div class="flex min-h-20 items-center justify-between px-4 sm:px-6 lg:px-8">

        <div>
            <p class="text-xs text-gray-500">
                Litapdimas UNITAS
            </p>

            <h2 class="mt-1 text-base font-semibold text-green-950">
                @yield('page-title', 'Dashboard')
            </h2>
        </div>

        <div class="flex items-center gap-3">

            <div class="hidden text-right sm:block">
                <p class="text-sm font-medium text-gray-800">
                    {{ auth()->user()->name }}
                </p>

                <p class="mt-0.5 text-xs text-gray-500">
                    {{ auth()->user()->getRoleNames()->first() }}
                </p>
            </div>

            <div
                class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-900">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    Keluar
                </button>
            </form>

        </div>
    </div>
</header>
