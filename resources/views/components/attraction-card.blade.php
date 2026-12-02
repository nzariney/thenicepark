@props([
    'image' => 'images/playground.jpg',
    'category' => 'Attraction',
    'title' => '',
    'description' => '',
    'link' => '#tickets',
])

<article class="group bg-white rounded-2xl shadow-md hover:shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:-translate-y-1.5 flex flex-col">
    <div class="relative overflow-hidden h-56">
        <img src="{{ asset($image) }}"
             alt="{{ $title }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-primary-green text-xs font-bold shadow-sm">
            {{ $category }}
        </span>
    </div>
    <div class="p-6 flex-1 flex flex-col justify-between">
        <div>
            <h3 class="text-xl font-bold text-primary-green group-hover:text-accent-turquoise transition-colors">{{ $title }}</h3>
            <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ $description }}</p>
        </div>
        <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="{{ $link }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary-green hover:text-accent-turquoise transition">
                <span>Explore Activity</span>
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</article>
