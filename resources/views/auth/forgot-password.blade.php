<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-2xl font-extrabold text-primary-green">Forgot Password?</h1>
        <p class="mt-2 text-sm text-gray-600">
            {{ __('No problem. Enter your email address and we will send you a password reset link.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-3.5">
            {{ __('Email Password Reset Link') }}
        </x-primary-button>
    </form>

    <div class="mt-5 text-center">
        <a href="{{ route('login') }}" class="text-sm font-semibold text-primary-green hover:text-accent-turquoise transition">
            &larr; Back to Log In
        </a>
    </div>
</x-guest-layout>
