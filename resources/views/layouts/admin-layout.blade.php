<!-- resources/views/components/admin-layout.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }} Admin</title>

    @if ($site_setting?->favicon_path)
        <link rel="icon" type="image/png" href="{{ Storage::url($site_setting->favicon_path) }}">
        <link rel="apple-touch-icon" href="{{ Storage::url($site_setting->favicon_path) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

@php
    $sidebarSections = require resource_path('views/items/sidebar-items.php');
@endphp

<body class="flex h-screen font-montserrat">
    <x-side-bar :sections="$sidebarSections" />
    <div class="flex-1 flex flex-col gap-1.5 mx-2.5 overflow-hidden">
        <header class="bg-body border-b p-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold">Admin Panel</h1>
            <div class="flex items-center space-x-4">
            </div>
        </header>

        <main class="flex-1 pb-1.5 overflow-y-auto">
            {{ $slot }}
            <livewire:alert />
        </main>
        @livewireScripts
        @stack('scripts')
    </div>
</body>

</html>
