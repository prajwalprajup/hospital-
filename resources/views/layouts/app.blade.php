<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HMS') }} - @yield('title', 'Dashboard')</title>

    <!-- Dark Mode Init (Pre-render check to prevent FOUC) -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Fonts & Icons (single source for the whole app) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-background-light dark:bg-background-dark font-sans text-slate-900 dark:text-slate-100 transition-colors duration-200">
<div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

    <!-- Mobile backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
         aria-hidden="true" @click="sidebarOpen = false" style="display: none;"></div>

    @include('layouts.sidebar')

    <!-- Main column -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        @include('layouts.navigation')

        <main class="flex-1 overflow-y-auto" id="main-content">
            <div class="p-4 md:p-8">
                @if (isset($header))
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">{{ $header }}</h1>
                        @isset($subtitle)
                            <p class="text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
                        @endisset
                    </div>
                @endif

                {{ $slot }}
            </div>

            <footer class="mt-auto py-6 px-8 border-t border-slate-200 text-center">
                <p class="text-xs text-slate-400 font-medium tracking-wide">&copy; {{ date('Y') }} {{ config('app.name', 'HMS') }} Enterprise Systems. All rights reserved.</p>
            </footer>
        </main>
    </div>
</div>
</body>
</html>
