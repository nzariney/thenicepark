@props([
    'badge' => 'Park Moments',
    'title' => 'Photo Gallery',
    'subtitle' => 'Glimpses of joyful family adventures, playful zones, and friendly wildlife across The Nice Park.',
    'photos' => null,
])

@php
    $galleryItems = $photos ?? [
        [
            'src' => asset('images/hero.jpg'),
            'title' => 'Sunny Sanctuary Panorama',
            'category' => 'Nature',
            'caption' => 'Open green lawns, giraffe enclosure, and playground area under clear skies.',
        ],
        [
            'src' => asset('images/playground.jpg'),
            'title' => 'Colorful Adventure Slides',
            'category' => 'Playground',
            'caption' => 'Soft turf outdoor playground built for safe climbing, swinging, and sliding.',
        ],
        [
            'src' => asset('images/mini-zoo.jpg'),
            'title' => 'Mini Zoo & Petting Area',
            'category' => 'Mini Zoo',
            'caption' => 'Gentle spotted deer and white rabbits welcoming young animal lovers.',
        ],
        [
            'src' => asset('images/nature-trail.jpg'),
            'title' => 'Family Picnic Gazebos',
            'category' => 'Nature',
            'caption' => 'Shaded wooden gazebos surrounded by blooming gardens and scenic hills.',
        ],
    ];
    $categories = ['All', 'Playground', 'Mini Zoo', 'Nature'];
@endphp

<section id="gallery"
         x-data="{
            activeCategory: 'All',
            lightboxOpen: false,
            currentIndex: 0,
            items: @js($galleryItems),
            get filteredItems() {
                if (this.activeCategory === 'All') {
                    return this.items;
                }
                return this.items.filter(item => item.category === this.activeCategory);
            },
            openLightbox(index) {
                this.currentIndex = index;
                this.lightboxOpen = true;
            },
            nextPhoto() {
                this.currentIndex = (this.currentIndex + 1) % this.filteredItems.length;
            },
            prevPhoto() {
                this.currentIndex = (this.currentIndex - 1 + this.filteredItems.length) % this.filteredItems.length;
            }
         }"
         @keydown.escape.window="lightboxOpen = false"
         class="scroll-mt-24 py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header & Filter Tabs --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div class="max-w-2xl">
                <span class="inline-block px-4 py-1.5 rounded-full bg-accent-turquoise/15 text-primary-green font-bold text-xs uppercase tracking-wider mb-3">
                    {{ $badge }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">
                    {{ $title }}
                </h2>
                <p class="mt-3 text-gray-600 text-base sm:text-lg">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $category)
                    <button type="button"
                            @click="activeCategory = '{{ $category }}'; currentIndex = 0"
                            :class="activeCategory === '{{ $category }}'
                                ? 'bg-primary-green text-white shadow-md'
                                : 'bg-cream-bg text-primary-green hover:bg-secondary-yellow/40'"
                            class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Responsive Gallery Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <template x-for="(item, index) in filteredItems" :key="item.title">
                <button type="button"
                        @click="openLightbox(index)"
                        class="group relative rounded-2xl overflow-hidden shadow-md hover:shadow-xl bg-cream-bg text-left focus:outline-none focus:ring-2 focus:ring-accent-turquoise transition-all duration-300 hover:-translate-y-1">
                    <div class="aspect-[4/3] w-full overflow-hidden">
                        <img :src="item.src"
                             :alt="item.title"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent opacity-80 group-hover:opacity-95 transition-opacity"></div>
                    <div class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 text-primary-green flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                        </svg>
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-secondary-yellow text-primary-green text-[11px] font-bold mb-1.5"
                              x-text="item.category"></span>
                        <h3 class="font-bold text-base leading-snug" x-text="item.title"></h3>
                    </div>
                </button>
            </template>
        </div>
    </div>

    {{-- Lightbox Modal --}}
    <div x-show="lightboxOpen"
         x-transition.opacity
         x-cloak
         class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
         @click.self="lightboxOpen = false">
        <div class="relative max-w-4xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl" x-show="filteredItems.length > 0">
            <button type="button"
                    @click="lightboxOpen = false"
                    aria-label="Close gallery preview"
                    class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-secondary-yellow text-primary-green flex items-center justify-center shadow-md transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="relative bg-black">
                <img :src="filteredItems[currentIndex]?.src"
                     :alt="filteredItems[currentIndex]?.title"
                     class="w-full max-h-[70vh] object-contain mx-auto" />

                <button type="button"
                        x-show="filteredItems.length > 1"
                        @click="prevPhoto()"
                        aria-label="Previous photo"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-secondary-yellow text-primary-green flex items-center justify-center shadow-md transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button type="button"
                        x-show="filteredItems.length > 1"
                        @click="nextPhoto()"
                        aria-label="Next photo"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-secondary-yellow text-primary-green flex items-center justify-center shadow-md transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                <div>
                    <span class="inline-block px-3 py-0.5 rounded-full bg-cream-bg text-primary-green text-xs font-bold mb-1"
                          x-text="filteredItems[currentIndex]?.category"></span>
                    <h3 class="text-lg font-bold text-primary-green" x-text="filteredItems[currentIndex]?.title"></h3>
                    <p class="text-sm text-gray-600" x-text="filteredItems[currentIndex]?.caption"></p>
                </div>
                <div class="text-xs font-semibold text-gray-400 shrink-0">
                    <span x-text="currentIndex + 1"></span> / <span x-text="filteredItems.length"></span>
                </div>
            </div>
        </div>
    </div>
</section>
