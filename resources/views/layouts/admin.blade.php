<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('page-title', 'Dashboard') - Litapdimas UNITAS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        .sidebar-menu {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar-menu::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans text-gray-800 antialiased">

    @include('components.admin.sidebar')

    <div class="min-h-screen lg:pl-64">

        @include('components.admin.navbar')

        <main class="min-h-[calc(100vh-130px)] px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-gray-200 bg-white px-6 py-4">
            <div class="mx-auto max-w-7xl text-xs text-gray-500">
                &copy; {{ date('Y') }} Litapdimas UNITAS · Universitas Islam Tasikmalaya
            </div>
        </footer>

    </div>

    {{-- SweetAlert2 Global Notification --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Notifikasi berhasil
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonColor: '#244536',
                    confirmButtonText: 'OK'
                });
            @endif

            // Notifikasi gagal
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#244536',
                    confirmButtonText: 'OK'
                });
            @endif

            // Notifikasi validasi
            @if ($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Periksa Kembali Data',
                    text: @json($errors->first()),
                    confirmButtonColor: '#244536',
                    confirmButtonText: 'Mengerti'
                });
            @endif

        });

        // Konfirmasi hapus data
        document.addEventListener('submit', function(event) {

            const form = event.target;

            if (!form.classList.contains('js-delete-form')) {
                return;
            }

            event.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#244536',
                cancelButtonColor: '#9CA3AF',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
