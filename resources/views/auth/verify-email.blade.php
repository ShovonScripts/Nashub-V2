<x-guest-layout>
    <div class="mb-4 text-sm text-[var(--text-secondary)]">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 mb-6">
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300 dark:border-white/10"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="bg-white dark:bg-[#0a0a0a] px-3 text-[var(--text-secondary)]">{{ __('Or verify with OTP') }}</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('verification.otp.verify') }}">
        @csrf

        <div>
            <x-input-label for="otp" :value="__('Enter OTP Code')" />
            <x-text-input id="otp" class="block mt-1 w-full text-center text-2xl tracking-[0.5em]" type="text" name="otp" inputmode="numeric" pattern="[0-9]*" maxlength="6" placeholder="000000" required autocomplete="off" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-primary-button class="w-full justify-center">
                {{ __('Verify Email') }}
            </x-primary-button>
        </div>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300 dark:border-white/10"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="bg-white dark:bg-[#0a0a0a] px-3 text-[var(--text-secondary)]">{{ __('or') }}</span>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
