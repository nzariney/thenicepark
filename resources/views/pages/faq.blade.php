@extends('layouts.theme')

@section('title', 'FAQ – The Nice Park')

@section('content')
    <section class="py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold text-xs uppercase tracking-wider mb-3">
                    Visitor Guide
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-primary-green">Frequently Asked Questions</h1>
            </div>

            <div class="space-y-4">
                @php
                    $faqs = [
                        ['q' => 'What are the park opening hours?', 'a' => 'The Nice Park is open daily (Monday through Sunday, including public holidays) from 08:00 to 17:00 WIB.'],
                        ['q' => 'How do I pay for online tickets?', 'a' => 'All online ticket and school package bookings use Midtrans Snap, supporting QRIS, GoPay, Virtual Account bank transfers, and credit/debit cards.'],
                        ['q' => 'Do children under a certain height enter free?', 'a' => 'Yes! Children under 80 cm enjoy complimentary park entry when accompanied by a paying adult.'],
                        ['q' => 'Can schools book educational field trips?', 'a' => 'Yes, visit our School Packages page to pick a guided nature & mini zoo program and complete your reservation online.'],
                    ];
                @endphp

                @foreach ($faqs as $faq)
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                        <h2 class="font-bold text-lg text-primary-green">{{ $faq['q'] }}</h2>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
