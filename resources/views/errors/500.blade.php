@extends('layouts.frontend')

@section('title', 'Server Error')

@section('content')
<section class="py-24 relative">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px]"></div>
    </div>
    <div class="relative z-10 max-w-2xl mx-auto px-6 text-center">
        <h1 class="text-7xl font-bold text-gradient mb-6">500</h1>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Something went wrong</h2>
        <p class="text-gray-500 dark:text-white/50 mb-8">Our team has been notified. Please try again in a moment.</p>
        <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2 px-8 py-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Back to Home
        </a>
    </div>
</section>
@endsection
