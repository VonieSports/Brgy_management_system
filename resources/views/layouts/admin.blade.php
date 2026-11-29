<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles

        <script>
            (function () {
                const stored = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>
    </head>
    <body class="bg-gray-50 dark:bg-[#0F1117] text-gray-900 dark:text-gray-100 antialiased">
        <div class="flex min-h-screen">
            @include('layouts.admin.navbar')
            <div class="flex-1 flex flex-col min-w-0">
                @include('layouts.admin.header')
                <main class="flex-1 p-4 sm:p-6">
                    {{ $slot }}
                </main>

            </div>
        </div>

        @livewireScripts
        <script src="/vendor/jquery.js"></script>
        @stack('scripts')
    </body>
</html>