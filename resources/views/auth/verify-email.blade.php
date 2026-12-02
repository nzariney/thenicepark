<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-2xl font-extrabold text-primary-green">Verify Your Email</h1>
        <p class="mt-2 text-sm text-gray-600">
            {{ __('Thanks for signing up! Please click the verification link we just emailed to you before getting started.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-2xl bg-cream-bg border border-primary-green/20 px-4 py-3 font-medium text-sm text-primary-green">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <x-primary-button class="w-full">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-semibold text-gray-600 hover:text-primary-green underline transition">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
