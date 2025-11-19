<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - @yield('title')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100">

    <div class="min-h-screen flex flex-col">
        <!-- NAVBAR (Breeze) -->
        @include('layouts.navigation')

        <!-- Page Heading (opsional) -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t mt-8 py-6">
            <div class="max-w-7xl mx-auto text-center text-sm text-gray-500">
                © {{ date('Y') }} Polling App. All rights reserved.
            </div>
        </footer>
    </div>
</body>
</html>