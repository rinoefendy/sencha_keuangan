<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Aset Vite: `npm run dev` saat dev, atau `npm run build` untuk produksi. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="sencha-body antialiased">
    @include('layouts.topbar')
    <div class="sencha-shell">
        @include('layouts.sidebar')
        <div class="sencha-main">
            @isset($header)
                <header class="sencha-page-header">
                    <div class="sencha-page-heading-slot">
                        {{ $header }}
                    </div>
                </header>
            @endisset
            @include('components.flash')
            <main class="sencha-content">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
