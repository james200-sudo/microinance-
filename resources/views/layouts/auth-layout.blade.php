<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MicroFin') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-600 via-blue-700 to-blue-900 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center mb-4">
                <div class="text-5xl">🏦</div>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2"> Fourmilière</h1>
            <p class="text-blue-100 text-sm">Plateforme de Gestion de Fourmilière</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                <h2 class="text-2xl font-bold text-white text-center">{{ $slot->slot('header') ?? 'Connexion' }}</h2>
                <p class="text-blue-100 text-center text-sm mt-1">{{ $slot->slot('subtitle') ?? 'Accédez à votre compte' }}</p>
            </div>

            <!-- Body -->
            <div class="px-8 py-8">
                {{ $slot }}
            </div>

            <!-- Footer -->
            @isset($footer)
                <div class="bg-gray-50 border-t border-gray-200 px-8 py-6">
                    {{ $footer }}
                </div>
            @endisset
        </div>

        <!-- Additional Info -->
        <div class="text-center mt-8">
            <p class="text-blue-100 text-xs">
                © {{ date('Y') }} Fourmilière. Tous droits réservés.
            </p>
        </div>
    </div>
</body>
</html>
