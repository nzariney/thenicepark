@props(['year' => null])

<footer class="bg-primary-green text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/15">
            {{-- Brand --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Logo" class="h-14 w-auto object-contain" />
                </a>
                <p class="text-sm text-white/80 leading-relaxed">
                    The Nice Park – Playground &amp; Mini Zoo. A refreshing family recreation destination blending safe outdoor play, educational animal encounters, and lush nature.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-secondary-yellow mb-4">Explore</h4>
                <ul class="space-y-2.5 text-sm text-white/85">
                    <li><a href="{{ route('home') }}#about" class="hover:text-secondary-yellow transition">About Us</a></li>
                    <li><a href="{{ route('home') }}#attractions" class="hover:text-secondary-yellow transition">Attractions &amp; Activities</a></li>
                    <li><a href="{{ route('home') }}#tickets" class="hover:text-secondary-yellow transition">Ticket Packages</a></li>
                    <li><a href="{{ route('home') }}#gallery" class="hover:text-secondary-yellow transition">Photo Gallery</a></li>
                    <li><a href="{{ route('home') }}#testimonials" class="hover:text-secondary-yellow transition">Visitor Reviews</a></li>
                </ul>
            </div>

            {{-- Visitor Info --}}
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-secondary-yellow mb-4">Visit Us</h4>
                <ul class="space-y-2.5 text-sm text-white/85">
                    <li>Jl. Raya Rumpin, Kab. Bogor, Jawa Barat</li>
                    <li>Open Daily: 08:00 – 17:00 WIB</li>
                    <li>Phone: (021) 8000-4567</li>
                    <li>Email: info@thenicepark.id</li>
                </ul>
            </div>

            {{-- Social Links --}}
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-secondary-yellow mb-4">Follow Us</h4>
                <p class="text-sm text-white/80 mb-4">Stay updated with weekend events, animal feeding times, and family promos.</p>
                <div class="flex items-center gap-3">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                       class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondary-yellow hover:text-primary-green flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" stroke-width="1.8" />
                            <path stroke-width="1.8" d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                       class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondary-yellow hover:text-primary-green flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13v-1.5c0-.28.22-.5.5-.5z" />
                        </svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                       class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondary-yellow hover:text-primary-green flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21.58 7.19a2.75 2.75 0 00-1.94-1.95C17.93 4.78 12 4.78 12 4.78s-5.93 0-7.64.46A2.75 2.75 0 002.42 7.2 28.6 28.6 0 002 12a28.6 28.6 0 00.42 4.81 2.75 2.75 0 001.94 1.95c1.71.46 7.64.46 7.64.46s5.93 0 7.64-.46a2.75 2.75 0 001.94-1.95A28.6 28.6 0 0022 12a28.6 28.6 0 00-.42-4.81zM10 15V9l5.2 3L10 15z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/75">
            <p>&copy; {{ $year ?? date('Y') }} The Nice Park – Playground &amp; Mini Zoo. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('about') }}" class="hover:text-secondary-yellow transition">Park Info</a>
                <a href="{{ route('tickets.index') }}" class="hover:text-secondary-yellow transition">Tickets</a>
                <a href="{{ route('home') }}#contact" class="hover:text-secondary-yellow transition">Contact</a>
            </div>
        </div>
    </div>
</footer>
