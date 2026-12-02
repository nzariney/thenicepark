@props(['logo' => 'images/logo.png'])

@php
    $isHome = request()->routeIs('home');
    $initialSection = match (true) {
        $isHome => 'top',
        request()->routeIs('about') => 'about',
        request()->routeIs('destinations.*') => 'attractions',
        request()->routeIs('tickets.*', 'checkout.*', 'school-packages.*') => 'tickets',
        request()->routeIs('gallery.*') => 'gallery',
        request()->routeIs('info') => 'contact',
        default => '',
    };
@endphp

<header x-data="{
            open: false,
            isHome: @js($isHome),
            activeNav: @js($initialSection),
            manualLockUntil: 0,
            init() {
                if (!this.isHome) return;
                const hash = window.location.hash.replace('#', '');
                const sections = ['top', 'about', 'attractions', 'tickets', 'gallery', 'contact'];
                if (sections.includes(hash)) {
                    this.activeNav = hash;
                }
                const observer = new IntersectionObserver((entries) => {
                    if (Date.now() < this.manualLockUntil) return;
                    for (const entry of entries) {
                        if (entry.isIntersecting) {
                            this.activeNav = entry.target.id;
                            break;
                        }
                    }
                }, { rootMargin: '-30% 0px -55% 0px', threshold: 0.05 });

                sections.forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) observer.observe(el);
                });
            },
            setSection(section) {
                this.activeNav = section;
                this.manualLockUntil = Date.now() + 900;
            },
            navClass(key) {
                return this.activeNav === key
                    ? 'px-4 py-2 rounded-full bg-primary-green text-white font-semibold text-sm transition-all duration-200 shadow-sm'
                    : 'px-4 py-2 rounded-full text-dark-text hover:text-primary-green hover:bg-cream-bg font-medium text-sm transition-all duration-200';
            },
            mobileNavClass(key) {
                return this.activeNav === key
                    ? 'flex items-center justify-between px-4 py-2.5 rounded-xl font-bold bg-primary-green text-white shadow-sm transition'
                    : 'flex items-center justify-between px-4 py-2.5 rounded-xl font-medium text-dark-text hover:bg-cream-bg hover:text-primary-green transition';
            }
        }"
        class="sticky top-0 z-50 px-4 sm:px-6 lg:px-8 pt-3 pb-2 pointer-events-none">
    <div class="max-w-7xl mx-auto pointer-events-auto">
        <nav class="bg-white/95 backdrop-blur-md border border-primary-green/10 shadow-lg rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-4">
            {{-- Brand Logo (transparent PNG, no white box) --}}
            <a href="{{ route('home') }}#top" @click="setSection('top')" class="flex items-center gap-3 shrink-0 group">
                <img src="{{ asset($logo) }}" alt="The Nice Park Logo" class="h-11 w-auto object-contain transition-transform duration-200 group-hover:scale-105" />
                <div class="hidden sm:block leading-tight">
                    <span class="block text-base font-extrabold text-primary-green tracking-tight">The Nice Park</span>
                    <span class="block text-[11px] font-medium text-gray-500">Playground &amp; Mini Zoo</span>
                </div>
            </a>

            {{-- Desktop Navigation with Live Active Pill --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}#top" @click="setSection('top')" :class="navClass('top')">Home</a>
                <a href="{{ route('home') }}#about" @click="setSection('about')" :class="navClass('about')">About</a>
                <a href="{{ route('home') }}#attractions" @click="setSection('attractions')" :class="navClass('attractions')">Attractions</a>
                <a href="{{ route('tickets.index') }}" :class="navClass('tickets')">Tickets</a>
                <a href="{{ route('home') }}#gallery" @click="setSection('gallery')" :class="navClass('gallery')">Gallery</a>
                <a href="{{ route('home') }}#contact" @click="setSection('contact')" :class="navClass('contact')">Contact</a>
            </div>

            {{-- Right CTA & Auth Actions --}}
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}"
                       class="hidden md:inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold transition {{ request()->routeIs('dashboard', 'orders.*', 'admin.*') ? 'bg-primary-green text-white shadow-sm' : 'text-primary-green bg-cream-bg hover:bg-primary-green/10' }}">
                        {{ auth()->user()->is_admin ? 'Admin' : 'Dashboard' }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:inline-flex">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden md:inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold transition {{ request()->routeIs('login') ? 'bg-primary-green text-white shadow-sm' : 'text-primary-green hover:bg-cream-bg' }}">
                        Log in
                    </a>
                @endauth

                <a href="{{ route('tickets.index') }}"
                   class="inline-flex items-center gap-2 bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold text-sm px-4 sm:px-5 py-2.5 rounded-full shadow-sm transition-all duration-200">
                    <span>Buy Ticket</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>

                {{-- Mobile Hamburger --}}
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        aria-label="Toggle navigation menu"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-full text-primary-green bg-cream-bg hover:bg-secondary-yellow/40 focus:outline-none transition">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Responsive Mobile Drawer --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             @click.away="open = false"
             class="lg:hidden mt-2 bg-white rounded-3xl shadow-xl border border-primary-green/10 p-4 flex flex-col gap-1.5">
            <a href="{{ route('home') }}#top" @click="setSection('top'); open = false" :class="mobileNavClass('top')">
                <span>Home</span>
                <span x-show="activeNav === 'top'" class="w-2 h-2 rounded-full bg-secondary-yellow"></span>
            </a>
            <a href="{{ route('home') }}#about" @click="setSection('about'); open = false" :class="mobileNavClass('about')">
                <span>About</span>
                <span x-show="activeNav === 'about'" class="w-2 h-2 rounded-full bg-secondary-yellow"></span>
            </a>
            <a href="{{ route('home') }}#attractions" @click="setSection('attractions'); open = false" :class="mobileNavClass('attractions')">
                <span>Attractions</span>
                <span x-show="activeNav === 'attractions'" class="w-2 h-2 rounded-full bg-secondary-yellow"></span>
            </a>
            <a href="{{ route('tickets.index') }}" @click="open = false" :class="mobileNavClass('tickets')">
                <span>Tickets</span>
                <span x-show="activeNav === 'tickets'" class="w-2 h-2 rounded-full bg-secondary-yellow"></span>
            </a>
            <a href="{{ route('school-packages.index') }}" @click="open = false"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('school-packages.*') ? 'bg-primary-green text-white font-bold' : 'text-dark-text hover:bg-cream-bg hover:text-primary-green' }}">
                <span>School Packages</span>
            </a>
            <a href="{{ route('home') }}#gallery" @click="setSection('gallery'); open = false" :class="mobileNavClass('gallery')">
                <span>Gallery</span>
                <span x-show="activeNav === 'gallery'" class="w-2 h-2 rounded-full bg-secondary-yellow"></span>
            </a>
            <a href="{{ route('home') }}#contact" @click="setSection('contact'); open = false" :class="mobileNavClass('contact')">
                <span>Contact</span>
                <span x-show="activeNav === 'contact'" class="w-2 h-2 rounded-full bg-secondary-yellow"></span>
            </a>

            <div class="border-t border-gray-100 mt-2 pt-3 flex items-center justify-between px-2">
                @auth
                    <div class="flex items-center gap-2">
                        <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}" class="px-4 py-2 rounded-full text-xs font-bold {{ request()->routeIs('dashboard', 'admin.*') ? 'bg-primary-green text-white' : 'bg-cream-bg text-primary-green' }}">
                            {{ auth()->user()->is_admin ? 'Admin Console' : 'Dashboard' }}
                        </a>
                        <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-full text-xs font-bold {{ request()->routeIs('orders.*') ? 'bg-primary-green text-white' : 'text-primary-green' }}">
                            My Orders
                        </a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-full text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 transition">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-bold {{ request()->routeIs('login') ? 'bg-primary-green text-white' : 'text-primary-green bg-cream-bg' }}">Log in</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full text-sm font-bold {{ request()->routeIs('register') ? 'bg-primary-green text-white' : 'text-accent-turquoise' }}">Register</a>
                @endauth
            </div>
        </div>
    </div>
</header>
