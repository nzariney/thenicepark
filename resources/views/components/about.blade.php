@props([
    'badge' => 'About Us',
    'title' => 'More Than Just a Park',
    'text' => 'The Nice Park is a family-friendly destination combining exciting outdoor playgrounds, an interactive mini zoo, and refreshing green spaces in one harmonious setting.',
    'primaryImage' => 'images/playground.jpg',
    'secondaryImage' => 'images/mini-zoo.jpg',
    'ctaText' => 'Learn More',
    'ctaLink' => '#attractions',
])

<section id="about" class="scroll-mt-24 py-20 bg-cream-bg relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            {{-- Left Overlapping Photo Collage --}}
            <div class="lg:col-span-6 relative pb-10 sm:pb-12">
                <div class="relative max-w-md mx-auto lg:mx-0">
                    <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white -rotate-2 transition-transform duration-300 hover:rotate-0">
                        <img src="{{ asset($primaryImage) }}"
                             alt="Outdoor Playground at The Nice Park"
                             class="w-full h-72 sm:h-80 object-cover" />
                    </div>
                    <div class="w-48 sm:w-56 rounded-2xl overflow-hidden shadow-2xl border-4 border-white absolute -bottom-8 -right-2 sm:-right-10 rotate-3 transition-transform duration-300 hover:rotate-0 bg-white">
                        <img src="{{ asset($secondaryImage) }}"
                             alt="Mini Zoo at The Nice Park"
                             class="w-full h-36 sm:h-40 object-cover" />
                    </div>
                </div>
            </div>

            {{-- Right Copy --}}
            <div class="lg:col-span-6">
                <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold text-xs uppercase tracking-wider mb-4 shadow-sm">
                    {{ $badge }}
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight leading-tight">
                    {{ $title }}
                </h2>

                <p class="mt-4 text-gray-700 text-base sm:text-lg leading-relaxed">
                    {{ $text }}
                </p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 bg-white rounded-xl p-3.5 shadow-sm">
                        <span class="w-8 h-8 rounded-full bg-accent-turquoise/15 text-primary-green flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-sm font-semibold text-dark-text">Eco-Friendly Nature Grounds</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white rounded-xl p-3.5 shadow-sm">
                        <span class="w-8 h-8 rounded-full bg-accent-turquoise/15 text-primary-green flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-sm font-semibold text-dark-text">Certified Child-Safe Equipment</span>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ $ctaLink }}"
                       class="inline-flex items-center gap-2 bg-primary-green hover:bg-accent-turquoise text-white font-semibold px-7 py-3 rounded-full shadow-md transition-all duration-200">
                        <span>{{ $ctaText }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="{{ route('school-packages.index') }}"
                       class="inline-flex items-center gap-2 text-primary-green font-semibold hover:text-accent-turquoise transition text-sm px-2 py-2">
                        <span>School Field Trip Packages</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
