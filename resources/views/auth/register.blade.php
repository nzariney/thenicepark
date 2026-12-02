<x-guest-layout>
    <div class="mb-6 text-center">
        <span class="inline-block px-3 py-1 rounded-full bg-accent-turquoise/15 text-primary-green text-xs font-bold uppercase tracking-wider mb-2">
            Join The Nice Park
        </span>
        <h1 class="text-2xl font-extrabold text-primary-green">Create Your Account</h1>
        <p class="mt-1 text-sm text-gray-500">Book family passes, manage visits, and download e-tickets.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Your full name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3.5">
                <span>{{ __('Create Account') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-600">
        Already registered?
        <a href="{{ route('login') }}" class="font-bold text-primary-green hover:text-accent-turquoise transition">
            Log in here
        </a>
    </div>
</x-guest-layout>
