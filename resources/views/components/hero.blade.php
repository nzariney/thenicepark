@props([
    'eyebrow' => 'Welcome to',
    'title' => 'The Nice Park',
    'subtitle' => 'Playground & Mini Zoo',
    'description' => 'A fun and educational destination for the whole family, where play, nature, and friendly wildlife come together in one welcoming sanctuary.',
    'image' => 'images/hero.jpg',
    'ctaText' => 'Explore More',
    'ctaLink' => '#attractions',
    'secondaryText' => 'Buy Tickets',
    'secondaryLink' => '#tickets',
])

<section id="top" class="relative overflow-hidden bg-gradient-to-br from-cream-bg via-white to-[#E9F7F7] pt-6 pb-20 md:pt-10 md:pb-28">
    {{-- Subtle organic background shapes --}}
    <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-secondary-yellow/15 blur-3xl"></div>
    <div class="pointer-events-none absolute top-1/3 -right-24 w-96 h-96 rounded-full bg-accent-turquoise/15 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Left Copy --}}
            <div class="lg:col-span-6 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary-green/10 text-primary-green font-semibold text-sm mb-5">
                    <span class="w-2 h-2 rounded-full bg-accent-turquoise"></span>
                    {{ $eyebrow }}
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-primary-green tracking-tight leading-[1.1]">
                    {{ $title }}
                </h1>
                <p class="mt-2 text-xl sm:text-2xl font-bold text-dark-text">
                    {{ $subtitle }}
                </p>

                <p class="mt-5 text-base sm:text-lg text-gray-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    {{ $description }}
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                    <a href="{{ $ctaLink }}"
                       class="inline-flex items-center gap-2.5 bg-primary-green hover:bg-primary-green/90 text-white font-semibold px-7 py-3.5 rounded-full shadow-lg shadow-primary-green/20 transition-all duration-200 hover:-translate-y-0.5">
                        <span>{{ $ctaText }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>

                    <a href="{{ $secondaryLink }}"
                       class="inline-flex items-center gap-2.5 bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold px-7 py-3.5 rounded-full shadow-md transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                        <span>{{ $secondaryText }}</span>
                    </a>
                </div>

                {{-- Quick Trust Metrics --}}
                <div class="mt-10 pt-6 border-t border-primary-green/10 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0">
                    <div>
                        <div class="text-2xl font-extrabold text-primary-green">15+</div>
                        <div class="text-xs font-medium text-gray-500">Park Zones</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-primary-green">30+</div>
                        <div class="text-xs font-medium text-gray-500">Friendly Animals</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-primary-green">4.9/5</div>
                        <div class="text-xs font-medium text-gray-500">Family Rating</div>
                    </div>
                </div>
            </div>

            {{-- Right Park Visual --}}
            <div class="lg:col-span-6 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-white">
                    <img src="{{ asset($image) }}"
                         alt="{{ $title }} - {{ $subtitle }}"
                         class="w-full h-[320px] sm:h-[400px] lg:h-[450px] object-cover" />
                    <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/45 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white">
                        <div class="bg-white/95 backdrop-blur-sm text-dark-text rounded-2xl px-4 py-2.5 shadow-lg flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-accent-turquoise shrink-0"></span>
                            <div class="text-xs sm:text-sm">
                                <span class="font-bold text-primary-green block leading-tight">Open Daily</span>
                                <span class="text-gray-500">08:00 – 17:00 WIB</span>
                            </div>
                        </div>
                        <div class="hidden sm:flex items-center gap-1.5 bg-secondary-yellow text-primary-green font-bold text-xs px-3.5 py-2 rounded-full shadow-md">
                            <span>Rumpin, Bogor</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
