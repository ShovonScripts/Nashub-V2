@extends('layouts.user')

@section('page_title', 'Step 1 — Create Your Profile')

@section('content')
<div class="max-w-3xl mx-auto" x-data="{ showGuide: false }">
    <div class="glass-card p-5 sm:p-6 mb-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center flex-shrink-0 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="flex-1">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white">Build Your Professional Resume</h2>
                        <p class="text-gray-500 dark:text-white/50 mt-2 leading-relaxed">
                            Create a complete portfolio profile with your experience, skills, and projects — then <strong class="text-orange-400 font-semibold">download it as a free PDF resume</strong> to share with employers or clients. No design skills needed.
                        </p>
                    </div>
                    <button @click="showGuide = !showGuide" class="btn-secondary text-sm px-4 py-2 whitespace-nowrap flex items-center gap-2 group flex-shrink-0">
                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="showGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Guide
                    </button>
                </div>
                <div class="flex flex-wrap gap-3 mt-4">
                    <span class="inline-flex items-center gap-1.5 text-xs text-gray-400 dark:text-white/40 bg-white/5 dark:bg-white/5 px-3 py-1.5 rounded-full">
                        <svg class="w-3.5 h-3.5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Free PDF download
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs text-gray-400 dark:text-white/40 bg-white/5 dark:bg-white/5 px-3 py-1.5 rounded-full">
                        <svg class="w-3.5 h-3.5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Professional templates
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs text-gray-400 dark:text-white/40 bg-white/5 dark:bg-white/5 px-3 py-1.5 rounded-full">
                        <svg class="w-3.5 h-3.5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Shareable portfolio link
                    </span>
                </div>
            </div>
        </div>

        <div x-show="showGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-5 text-sm leading-relaxed">
                <div class="p-6 rounded-2xl bg-gradient-to-br from-orange-500/5 to-amber-500/5 border border-orange-500/10">
                    <p class="font-semibold text-orange-400 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        The 3-Step Profile Setup
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="text-center p-4 rounded-xl bg-white/60 dark:bg-white/5 border border-orange-500/20">
                            <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center mx-auto mb-2 shadow-lg">
                                <span class="text-white font-bold text-sm">1</span>
                            </div>
                            <p class="font-semibold text-gray-800 dark:text-white text-sm">Create Profile</p>
                            <p class="text-xs text-gray-500 dark:text-white/50 mt-1">Fill in your name, profession, bio, and contact info</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10">
                            <div class="w-10 h-10 rounded-full bg-gray-400/50 flex items-center justify-center mx-auto mb-2">
                                <span class="text-white font-bold text-sm">2</span>
                            </div>
                            <p class="font-semibold text-gray-600 dark:text-white/70 text-sm">Add Sections</p>
                            <p class="text-xs text-gray-400 dark:text-white/40 mt-1">Add experience, skills, education, and projects</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10">
                            <div class="w-10 h-10 rounded-full bg-gray-400/50 flex items-center justify-center mx-auto mb-2">
                                <span class="text-white font-bold text-sm">3</span>
                            </div>
                            <p class="font-semibold text-gray-600 dark:text-white/70 text-sm">Submit Application</p>
                            <p class="text-xs text-gray-400 dark:text-white/40 mt-1">Choose domain, pay, and we build your portfolio</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                    <p class="font-semibold text-gray-400 dark:text-white/70 flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Understanding Each Field
                    </p>
                    <div class="space-y-2">
                        <div class="flex items-start gap-3">
                            <span class="text-xs font-bold bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded flex-shrink-0 mt-0.5">Full Name</span>
                            <p class="text-gray-600 dark:text-white/60"><strong>Required.</strong> Your full name as you want it to appear on your portfolio and PDF resume.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-xs font-bold bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded flex-shrink-0 mt-0.5">Profession</span>
                            <p class="text-gray-600 dark:text-white/60"><strong>Required.</strong> Your job title — appears right below your name so visitors know what you do.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-xs font-bold bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded flex-shrink-0 mt-0.5">Biography</span>
                            <p class="text-gray-600 dark:text-white/60"><strong>Recommended.</strong> A short paragraph about yourself for the "About Me" section.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-xs font-bold bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded flex-shrink-0 mt-0.5">Phone</span>
                            <p class="text-gray-600 dark:text-white/60"><strong>Optional.</strong> Your contact number with country code. Appears in the contact section.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-xs font-bold bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded flex-shrink-0 mt-0.5">Location</span>
                            <p class="text-gray-600 dark:text-white/60"><strong>Optional.</strong> Your city or country. E.g., "London, UK" or "Dhaka, Bangladesh".</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm">
            <span class="px-3 py-1 rounded-full bg-orange-500 text-white font-medium">Step 1</span>
            <span class="text-gray-400">→</span>
            <span class="text-gray-500 dark:text-white/40">Step 2</span>
            <span class="text-gray-400">→</span>
            <span class="text-gray-500 dark:text-white/40">Step 3</span>
        </div>
    </div>

    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <h2 class="text-lg sm:text-2xl font-bold mb-2">Create Your Profile</h2>
        <p class="text-gray-500 dark:text-white/50 text-sm mb-6 sm:mb-8">This is the first step. Tell us about yourself — we will use this information to build your portfolio website.</p>

        <form action="{{ route('user.profile.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Full Name *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="e.g. Mr. Nas">
                <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">How your name will appear on your portfolio.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Profession *</label>
                <input type="text" name="profession" value="{{ old('profession') }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="e.g. Software Developer, Graphic Designer">
                <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">Your job title or what you do professionally.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Biography</label>
                <textarea name="bio" rows="4" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Write a short paragraph about yourself, your background, and what you are passionate about...">{{ old('bio') }}</textarea>
                <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">A brief introduction that will appear in the "About Me" section of your portfolio.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="e.g. +44 7700 900000">
                    <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">Optional. Added to portfolio contact section.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location') }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="e.g. London, UK">
                    <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">Optional. Your city or country.</p>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full">Save Profile & Continue to Step 2</button>
        </form>
    </div>
</div>
@endsection