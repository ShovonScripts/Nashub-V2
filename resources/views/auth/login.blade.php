<x-guest-layout>
    <h2 class="text-2xl font-bold text-[var(--text-primary)] mb-1">Welcome back</h2>
    <p class="text-[var(--text-secondary)] text-sm mb-8">Sign in to your NasHub account</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-[var(--text-secondary)] mb-2">Email address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-[var(--text-muted)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full pl-12 pr-4 py-3 glass-input text-[var(--text-primary)] placeholder-[var(--text-muted)]" placeholder="your@email.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[var(--text-secondary)] mb-2">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-[var(--text-muted)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full pl-12 pr-4 py-3 glass-input text-[var(--text-primary)] placeholder-[var(--text-muted)]" placeholder="Enter your password">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-5 h-5 accent-orange-500 border-[var(--input-border)] bg-[var(--input-bg)] focus:ring-orange-500 focus:ring-offset-0 focus:ring-offset-transparent" name="remember">
                <span class="text-sm text-[var(--text-secondary)]">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-orange-400 hover:text-orange-300 transition" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full text-center">Sign In</button>
    </form>

    <p class="text-center text-[var(--text-secondary)] text-sm mt-8">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-orange-400 hover:text-orange-300 transition font-medium">Create account</a>
    </p>
</x-guest-layout>
