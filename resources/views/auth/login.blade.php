<x-guest-layout>
    <div class="mb-6 text-center">
        <span class="inline-block px-3 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-bold uppercase tracking-wider mb-2">
            Welcome Back
        </span>
        <h1 class="text-2xl font-extrabold text-primary-green">Log In to Your Account</h1>
        <p class="mt-1 text-sm text-gray-500">Access your tickets, orders, and park bookings.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <x-input-label for="password" :value="__('Password')" class="!mb-0" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-primary-green hover:text-accent-turquoise transition" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-gray-300 text-primary-green shadow-sm focus:ring-primary-green">
                <span class="text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full py-3.5">
                <span>{{ __('Log In') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-600">
            Don't have an account yet?
            <a href="{{ route('register') }}" class="font-bold text-primary-green hover:text-accent-turquoise transition">
                Create an account
            </a>
        </div>
    @endif
</x-guest-layout>
