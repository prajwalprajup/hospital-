<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HMS') }} - @yield('title', 'Welcome')</title>

    <!-- Fonts & Icons (single source for the whole app) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="font-sans min-h-screen flex items-center justify-center p-4"
      style="background: radial-gradient(circle at top right, #004080, #001a33);">

    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white shadow-2xl rounded-xl overflow-hidden border border-slate-200">
            <!-- Brand header -->
            <div class="pt-8 pb-6 flex flex-col items-center">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-primary text-4xl" aria-hidden="true">local_hospital</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-900">HMS Enterprise</h1>
                <p class="text-slate-500 text-sm mt-1">Hospital Management System</p>
            </div>

            {{ $slot }}

            <div class="bg-slate-50 px-8 py-4 border-t border-slate-200 text-center">
                <p class="text-xs text-slate-500">Authorized Personnel Only.<br>&copy; {{ date('Y') }} HMS Enterprise Global Solutions</p>
            </div>
        </div>
    </div>
</body>
</html>
