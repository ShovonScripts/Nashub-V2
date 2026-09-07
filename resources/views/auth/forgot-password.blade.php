<x-guest-layout>
    <h2 class="text-2xl font-bold text-[var(--text-primary)] mb-1">Forgot password?</h2>
    <p class="text-[var(--text-secondary)] text-sm mb-8">No problem. Enter your email and we will send you a reset link.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-[var(--text-secondary)] mb-2">Email address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-[var(--text-muted)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full pl-12 pr-4 py-3 glass-input text-[var(--text-primary)] placeholder-[var(--text-muted)]"
                    placeholder="your@email.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full text-center">Send Reset Link</button>
    </form>

    <p class="text-center text-[var(--text-secondary)] text-sm mt-8">
        Remember your password?
        <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 transition font-medium">Sign in</a>
    </p>
</x-guest-layout>
