@extends('layouts.theme')

@section('title', 'The Nice Park – Playground & Mini Zoo')

@section('content')
    {{-- Hero Section --}}
    <x-hero
        eyebrow="Welcome to"
        title="The Nice Park"
        subtitle="Playground & Mini Zoo"
        description="A fun and educational destination for the whole family, where safe outdoor play, refreshing green nature, and friendly wildlife come together."
        image="images/hero.jpg"
        ctaText="Explore More"
        ctaLink="#attractions"
        secondaryText="Buy Tickets"
        secondaryLink="#tickets"
    />

    {{-- Floating Feature Bar (overlaps bottom of hero cleanly) --}}
    <section id="features" class="relative z-20 -mt-12 sm:-mt-16 px-4 sm:px-6 lg:px-8 pb-12">
        <div class="max-w-7xl mx-auto bg-white rounded-3xl shadow-xl border border-primary-green/10 p-3 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
            <x-feature-card
                icon="playground"
                title="Fun Playground"
                description="Safe, colorful outdoor play structures designed for active kids."
            />
            <x-feature-card
                icon="zoo"
                title="Mini Zoo"
                description="Get closer to gentle deer, rabbits, and friendly park animals."
            />
            <x-feature-card
                icon="family"
                title="Family Friendly"
                description="Spacious shaded gazebos and amenities for all generations."
            />
            <x-feature-card
                icon="safety"
                title="Safe & Comfortable"
                description="Trained staff, clean facilities, and monitored park grounds."
            />
        </div>
    </section>

    {{-- About Us Section --}}
    <x-about
        badge="About Us"
        title="More Than Just a Park"
        text="The Nice Park is a family-friendly recreation destination in Rumpin that brings together an exciting outdoor playground, an educational mini zoo, and scenic green nature in one comfortable place."
        primaryImage="images/playground.jpg"
        secondaryImage="images/mini-zoo.jpg"
        ctaText="Explore Attractions"
        ctaLink="#attractions"
    />

    {{-- Attractions & Activities Section --}}
    <section id="attractions" class="scroll-mt-24 py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-accent-turquoise/15 text-primary-green font-bold text-xs uppercase tracking-wider mb-3">
                        Attractions &amp; Activities
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">
                        Discover Every Corner of Fun
                    </h2>
                    <p class="mt-3 text-gray-600 text-base sm:text-lg">
                        Thoughtfully curated outdoor zones where children play freely, learn naturally, and build lasting family memories.
                    </p>
                </div>
                <a href="{{ route('destinations.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-bold text-primary-green hover:text-accent-turquoise transition self-start md:self-auto">
                    <span>View All Destinations</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <x-attraction-card
                    category="Playground"
                    title="Adventure Playground Zone"
                    description="Multi-level slides, rope bridges, swings, and soft-turf play areas built for energetic exploration."
                    image="images/playground.jpg"
                    link="#tickets"
                />
                <x-attraction-card
                    category="Mini Zoo"
                    title="Mini Zoo & Petting Sanctuary"
                    description="Interactive feeding and close-up educational encounters with gentle deer, rabbits, and park animals."
                    image="images/mini-zoo.jpg"
                    link="#tickets"
                />
                <x-attraction-card
                    category="Nature & Relax"
                    title="Nature Trail & Picnic Gazebos"
                    description="Scenic garden walkways and comfortable timber gazebos overlooking lush rolling hills for family picnics."
                    image="images/nature-trail.jpg"
                    link="#tickets"
                />
            </div>
        </div>
    </section>

    {{-- Ticket Prices & Packages Section --}}
    <section id="tickets" class="scroll-mt-24 py-20 bg-cream-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold text-xs uppercase tracking-wider mb-3 shadow-sm">
                    Tickets &amp; Packages
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">
                    Simple, Transparent Park Passes
                </h2>
                <p class="mt-3 text-gray-600 text-base sm:text-lg">
                    Choose the pass that fits your family outing, weekend adventure, or school group trip.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
                <x-ticket-card
                    name="Weekday Pass"
                    subtitle="Peaceful Monday – Friday park entry"
                    price="Rp 30.000"
                    unit="/ visitor"
                    :features="[
                        'Full access to Playground Zone',
                        'Mini Zoo & Petting Sanctuary entry',
                        'Garden walking trails & photo spots',
                        'Free entry for kids under 80 cm',
                    ]"
                    ctaText="Book Weekday Pass"
                    :ctaLink="route('tickets.index')"
                />

                <x-ticket-card
                    name="Weekend & Holiday Pass"
                    subtitle="Complete weekend family experience"
                    price="Rp 40.000"
                    unit="/ visitor"
                    badge="Best Value"
                    :featured="true"
                    :features="[
                        'All-day Playground & Adventure Zone',
                        'Mini Zoo entry + animal feeding session',
                        'Weekend family entertainment & shows',
                        'Priority gazebo area access',
                    ]"
                    ctaText="Book Weekend Pass"
                    :ctaLink="route('tickets.index')"
                />

                <x-ticket-card
                    name="School & Group Package"
                    subtitle="Guided educational visits (min. 20 guests)"
                    price="Rp 55.000"
                    unit="/ student"
                    :features="[
                        'Guided Mini Zoo educational tour',
                        'Dedicated facilitator & activity kit',
                        'Reserved shaded picnic pavilion',
                        'Complimentary teacher & bus parking',
                    ]"
                    ctaText="View School Packages"
                    :ctaLink="route('school-packages.index')"
                />
            </div>
        </div>
    </section>

    {{-- Photo Gallery Component --}}
    <x-gallery />

    {{-- Customer Testimonials Component --}}
    <x-testimonials />

    {{-- Location & Contact Form Component --}}
    <x-contact />
@endsection
