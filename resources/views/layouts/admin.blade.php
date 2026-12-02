<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel – The Nice Park')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('head')
</head>
<body x-data="{ sidebarOpen: false }" class="bg-cream-bg text-dark-text font-sans antialiased min-h-screen flex flex-col lg:flex-row">
    {{-- Mobile Admin Topbar --}}
    <div class="lg:hidden bg-primary-green text-white px-4 py-3 flex items-center justify-between shadow-md sticky top-0 z-40">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Logo" class="h-9 w-auto object-contain" />
            <span class="font-bold text-sm">Admin Panel</span>
        </a>
        <button type="button" @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 transition" aria-label="Toggle admin menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    {{-- Admin Sidebar --}}
    @include('admin.sidebar')

    {{-- Main Admin Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="hidden lg:flex items-center justify-between bg-white/95 backdrop-blur-md border-b border-primary-green/10 px-8 py-4 sticky top-0 z-30">
            <div>
                <h2 class="text-lg font-bold text-primary-green">@yield('page_title', 'The Nice Park Admin')</h2>
                <p class="text-xs text-gray-500">Manage tickets, attractions, finances, and visitor orders</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-cream-bg text-primary-green text-xs font-bold hover:bg-secondary-yellow transition">
                    <span>View Public Site</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full border border-primary-green/20 text-xs font-bold text-primary-green hover:bg-primary-green hover:text-white transition">
                        Log Out
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('sweet_alert'))
                <div class="mb-6 rounded-2xl bg-white border border-primary-green/20 shadow-sm px-5 py-3.5 flex items-center gap-3 text-sm text-primary-green font-semibold">
                    <span class="w-6 h-6 rounded-full bg-cream-bg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <span>{{ session('sweet_alert')['text'] ?? session('sweet_alert')['title'] ?? 'Success' }}</span>
                </div>
            @endif

            @if (session('status'))
                <div class="mb-6 rounded-2xl bg-white border border-primary-green/20 shadow-sm px-5 py-3.5 text-sm text-primary-green font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <x-sweet-alert />
    @stack('scripts')
</body>
</html>
