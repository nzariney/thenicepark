@props([
    'badge' => 'Plan Your Visit',
    'title' => 'Location & Contact Us',
    'subtitle' => 'Have questions about tickets, school field trips, or weekend activities? Send us a message or visit us directly in Rumpin.',
    'address' => 'Jl. Raya Rumpin, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350',
    'hours' => 'Monday – Sunday: 08:00 – 17:00 WIB',
    'phone' => '(021) 8000-4567 / +62 812-3456-7890',
    'email' => 'info@thenicepark.id',
    'action' => null,
])

<section id="contact" class="scroll-mt-24 py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="text-center max-w-2xl mx-auto mb-12">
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- Left Column: Park Info & Map Card --}}
            <div class="lg:col-span-5 bg-cream-bg rounded-3xl p-6 sm:p-8 flex flex-col justify-between gap-6 border border-primary-green/10">
                <div class="space-y-5">
                    <h3 class="text-xl font-bold text-primary-green">Park Information</h3>

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-white text-primary-green flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-primary-green">Address</div>
                            <p class="text-sm text-gray-600 mt-0.5 leading-relaxed">{{ $address }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-white text-primary-green flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-primary-green">Opening Hours</div>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $hours }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-white text-primary-green flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-primary-green">Phone &amp; WhatsApp</div>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $phone }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-white text-primary-green flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-primary-green">Email</div>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $email }}</p>
                        </div>
                    </div>
                </div>

                {{-- Styled Location Preview Card --}}
                <div class="relative rounded-2xl overflow-hidden bg-white shadow-sm border border-primary-green/10 p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-accent-turquoise">Directions</span>
                            <h4 class="font-bold text-primary-green mt-0.5">The Nice Park Rumpin</h4>
                            <p class="text-xs text-gray-500 mt-0.5">45 mins from BSD / Tangerang &bull; Free Bus Parking</p>
                        </div>
                        <a href="https://maps.google.com/?q=The+Nice+Park+Rumpin"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 bg-primary-green hover:bg-accent-turquoise text-white text-xs font-bold px-4 py-2.5 rounded-full shrink-0 transition">
                            <span>Open Map</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Column: Contact Form --}}
            <div class="lg:col-span-7 bg-white rounded-3xl shadow-xl border border-gray-100 p-6 sm:p-8">
                <h3 class="text-xl font-bold text-primary-green mb-1">Send Us a Message</h3>
                <p class="text-sm text-gray-500 mb-6">Our team responds within 1 business day for general inquiries and group bookings.</p>

                @if (session('contact_success'))
                    <div class="mb-6 rounded-2xl bg-cream-bg border border-primary-green/20 p-4 flex items-start gap-3 text-primary-green">
                        <svg class="w-5 h-5 mt-0.5 shrink-0 text-primary-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm font-medium">
                            {{ session('contact_success') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ $action ?? route('contact.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact_name" class="block text-sm font-semibold text-dark-text mb-1.5">Full Name</label>
                            <input id="contact_name"
                                   name="name"
                                   type="text"
                                   required
                                   value="{{ old('name') }}"
                                   placeholder="Your name"
                                   class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3" />
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact_email" class="block text-sm font-semibold text-dark-text mb-1.5">Email Address</label>
                            <input id="contact_email"
                                   name="email"
                                   type="email"
                                   required
                                   value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3" />
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact_phone" class="block text-sm font-semibold text-dark-text mb-1.5">Phone / WhatsApp <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input id="contact_phone"
                                   name="phone"
                                   type="text"
                                   value="{{ old('phone') }}"
                                   placeholder="+62 812..."
                                   class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3" />
                            @error('phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact_topic" class="block text-sm font-semibold text-dark-text mb-1.5">Inquiry Topic</label>
                            <select id="contact_topic"
                                    name="topic"
                                    class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">
                                <option value="General Information" @selected(old('topic') === 'General Information')>General Information</option>
                                <option value="Ticket & Group Booking" @selected(old('topic') === 'Ticket & Group Booking')>Ticket &amp; Group Booking</option>
                                <option value="School Field Trip" @selected(old('topic') === 'School Field Trip')>School Field Trip</option>
                                <option value="Private & Birthday Event" @selected(old('topic') === 'Private & Birthday Event')>Private &amp; Birthday Event</option>
                            </select>
                            @error('topic')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact_message" class="block text-sm font-semibold text-dark-text mb-1.5">Message</label>
                        <textarea id="contact_message"
                                  name="message"
                                  rows="4"
                                  required
                                  placeholder="Tell us about your planned visit date, group size, or question..."
                                  class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm px-8 py-3.5 rounded-full shadow-md transition-all duration-200 hover:-translate-y-0.5">
                            <span>Send Message</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
