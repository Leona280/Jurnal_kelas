<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Jurnal Kelas') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen antialiased">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        <!-- Header Halaman -->
        @isset($header)
            <header class="bg-white/70 backdrop-blur-md border-b border-blue-100 shadow-sm">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Konten Utama -->
        <main class="flex-grow py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white/60 border-t border-blue-100 py-4 text-center text-sm text-gray-500">
            <p>📚 Aplikasi Jurnal Kelas — Dibuat dengan Laravel</p>
        </footer>
    </div>
</body>
</html>