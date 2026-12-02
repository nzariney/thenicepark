@extends('layouts.theme')

@section('title', $package->name.' – School Package')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[80vh]"
             x-data="{
                participants: {{ (int) old('participants', $package->min_participants) }},
                unitPrice: {{ (int) round((float) $package->price_per_participant) }},
                formatRp(n) {
                    return 'Rp' + new Intl.NumberFormat('id-ID').format(Math.max(0, n));
                }
             }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('school-packages.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary-green hover:text-accent-turquoise mb-6 transition">
                <span>&larr; Back to School Packages</span>
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-6 bg-white rounded-3xl shadow-lg border border-primary-green/10 overflow-hidden">
                    <img src="{{ $package->photo_path ? asset('storage/'.$package->photo_path) : asset('images/mini-zoo.jpg') }}"
                         alt="{{ $package->name }}"
                         class="w-full h-64 object-cover" />
                    <div class="p-7">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-bold uppercase tracking-wider mb-3">
                            School Field Trip
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-green">{{ $package->name }}</h1>
                        <p class="mt-3 text-gray-600 leading-relaxed">{{ $package->description }}</p>

                        <div class="mt-6 flex flex-wrap gap-3 text-xs font-bold text-primary-green">
                            <span class="px-3.5 py-1.5 rounded-full bg-cream-bg">Rp{{ number_format((float) $package->price_per_participant, 0, ',', '.') }} / participant</span>
                            <span class="px-3.5 py-1.5 rounded-full bg-cream-bg">Min. {{ $package->min_participants }} students</span>
                            @if ($package->duration_minutes)
                                <span class="px-3.5 py-1.5 rounded-full bg-cream-bg">{{ intdiv($package->duration_minutes, 60) }} Hours Program</span>
                            @endif
                        </div>

                        @if ($package->facilities && is_array($package->facilities))
                            <h2 class="mt-6 text-base font-extrabold text-primary-green mb-3">Included Facilities</h2>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($package->facilities as $facility)
                                    <li class="flex items-center gap-2 text-sm text-gray-700 bg-cream-bg rounded-xl px-3.5 py-2.5">
                                        <svg class="w-4 h-4 text-primary-green shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>{{ $facility }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-6 bg-white rounded-3xl shadow-xl border border-primary-green/10 p-7 sm:p-9">
                    <h2 class="text-2xl font-extrabold text-primary-green mb-2">Book School Visit</h2>
                    <p class="text-sm text-gray-500 mb-6">Reserve your school trip date and pay securely via Midtrans Snap.</p>

                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @auth
                        <form method="POST" action="{{ route('school-packages.apply', $package) }}" class="space-y-4">
                            @csrf

                            <div>
                                <x-input-label for="name" value="School / Coordinator Name" />
                                <x-text-input id="name" name="name" type="text" :value="old('name', auth()->user()?->name)" required />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="email" value="Email Address" />
                                    <x-text-input id="email" name="email" type="email" :value="old('email', auth()->user()?->email)" required />
                                </div>
                                <div>
                                    <x-input-label for="phone" value="Phone / WhatsApp" />
                                    <x-text-input id="phone" name="phone" type="text" :value="old('phone')" placeholder="081234567890" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="visit_date" value="Visit Date" />
                                    <x-text-input id="visit_date" name="visit_date" type="date" :value="old('visit_date', now()->addDays(3)->toDateString())" min="{{ now()->toDateString() }}" required />
                                </div>
                                <div>
                                    <x-input-label for="participants" value="Participants" />
                                    <input id="participants" name="participants" type="number" min="{{ $package->min_participants }}" x-model.number="participants" required
                                           class="w-full rounded-xl border-gray-200 bg-white text-dark-text shadow-sm focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="voucher_code" value="Voucher Code (Optional)" />
                                <x-text-input id="voucher_code" name="voucher_code" type="text" :value="old('voucher_code')" placeholder="e.g. NICEPARK10" />
                            </div>

                            <div class="rounded-2xl bg-cream-bg p-4 flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-600">Estimated Total</span>
                                <span class="text-xl font-extrabold text-primary-green" x-text="formatRp(participants * unitPrice)"></span>
                            </div>

                            <div class="pt-2">
                                <x-primary-button class="w-full py-3.5">
                                    Proceed to Midtrans Payment
                                </x-primary-button>
                            </div>
                        </form>
                    @else
                        <div class="rounded-2xl bg-cream-bg p-6 text-center">
                            <p class="text-sm text-gray-600 mb-4">Please log in to submit a school package booking and complete payment via Midtrans.</p>
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 rounded-full bg-primary-green text-white font-bold text-sm hover:bg-accent-turquoise transition">
                                Log In to Continue
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
