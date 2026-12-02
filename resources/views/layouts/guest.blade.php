<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'The Nice Park – Playground & Mini Zoo') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-cream-bg text-dark-text font-sans antialiased min-h-screen flex flex-col selection:bg-secondary-yellow selection:text-primary-green">
    <x-navbar />

    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-secondary-yellow/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-accent-turquoise/20 blur-3xl"></div>

        <div class="w-full max-w-md relative z-10">
            <div class="text-center mb-6">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Logo" class="h-16 w-auto object-contain" />
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-primary-green/10 p-7 sm:p-9">
                {{ $slot }}
            </div>
        </div>
    </main>

    <x-footer />
    <x-sweet-alert />
</body>
</html>
