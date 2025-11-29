<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>{{ $title }} - {{ config('app.name') }}</title>

    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">

    {{-- Simple Datatables CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css">

    {{-- Laravel Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Extra styles pushed by pages --}}
    @stack('styles')

    {{-- External libraries --}}
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="sb-nav-fixed">

    <x-navbar />

    <div id="layoutSidenav">
        <x-sidenavbar />

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid py-2">

                    {{-- Flash messages --}}
                    @if (session('success'))
                        <x-alert type="success" message="{{ session('success') }}" />
                    @endif

                    @if (session('error'))
                        <x-alert type="error" message="{{ session('error') }}" />
                    @endif

                    {{ $slot }}

                </div>
            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-center small">
                        <div class="text-muted">&copy; Task Management 2025-2026</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    {{-- Page-level scripts --}}
    @stack('scripts')

    {{-- External JS --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
</body>

</html>
