@props([
    'badge' => 'Visitor Stories',
    'title' => 'What Families Say About Us',
    'subtitle' => 'Real stories from parents, teachers, and nature lovers who spent their weekend at The Nice Park.',
    'items' => null,
])

@php
    $testimonials = $items ?? [
        [
            'name' => 'Rina & Aditya Pratama',
            'role' => 'Family Weekend Visit',
            'initials' => 'RA',
            'rating' => 5,
            'quote' => 'Our kids could not stop smiling! The playground turf feels super safe and clean, and feeding the spotted deer at the mini zoo was the highlight of our Sunday.',
        ],
        [
            'name' => 'Siti Nurhaliza, S.Pd.',
            'role' => 'Elementary School Trip Coordinator',
            'initials' => 'SN',
            'rating' => 5,
            'quote' => 'We brought 85 students for an outdoor learning trip. The staff were attentive, the shaded picnic gazebos made lunch effortless, and the kids learned so much about nature.',
        ],
        [
            'name' => 'Budi Santoso',
            'role' => 'Bogor Family Traveler',
            'initials' => 'BS',
            'rating' => 5,
            'quote' => 'Fresh air, wide walking trails, well-maintained facilities, and plenty of spots for parents to relax while keeping an eye on the children. Easily our favorite park in Rumpin.',
        ],
    ];
@endphp

<section id="testimonials" class="py-20 bg-cream-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold text-xs uppercase tracking-wider mb-3 shadow-sm">
                    {{ $badge }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">
                    {{ $title }}
                </h2>
                <p class="mt-3 text-gray-600 text-base sm:text-lg">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="inline-flex items-center gap-3 bg-white rounded-2xl px-5 py-3 shadow-sm border border-primary-green/10 self-start md:self-auto">
                <div class="flex items-center text-secondary-yellow">
                    @for ($i = 0; $i < 5; $i++)
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    @endfor
                </div>
                <div class="text-sm">
                    <span class="font-extrabold text-primary-green">4.9 / 5.0</span>
                    <span class="text-gray-500 ml-1">Verified Visitors</span>
                </div>
            </div>
        </div>

        {{-- Testimonial Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($testimonials as $item)
                <article class="bg-white rounded-3xl p-7 shadow-md hover:shadow-xl border border-gray-100 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-1 text-secondary-yellow">
                                @for ($star = 0; $star < ($item['rating'] ?? 5); $star++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <svg class="w-7 h-7 text-accent-turquoise/30" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z" />
                            </svg>
                        </div>

                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed">
                            "{{ $item['quote'] }}"
                        </p>
                    </div>

                    <div class="mt-6 pt-5 border-t border-gray-100 flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-full bg-primary-green text-white font-bold text-sm flex items-center justify-center shrink-0">
                            {{ $item['initials'] }}
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-primary-green">{{ $item['name'] }}</h3>
                            <p class="text-xs text-gray-500">{{ $item['role'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
