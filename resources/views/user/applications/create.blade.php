@extends('layouts.user')

@section('page_title', 'Step 3 — Submit Your Application')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Step indicator --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm">
            <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 font-medium">Step 1 ✓</span>
            <span class="text-gray-400">→</span>
            <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 font-medium">Step 2 ✓</span>
            <span class="text-gray-400">→</span>
            <span class="px-3 py-1 rounded-full bg-orange-500 text-white font-medium">Step 3</span>
        </div>
    </div>

    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <h2 class="text-lg sm:text-2xl font-bold mb-2">Submit Your Application</h2>
        <p class="text-gray-500 dark:text-white/50 text-sm mb-6 sm:mb-8">Almost done! Review your profile below and submit your application. Our team will build your portfolio within 2 to 3 working days.</p>

        {{-- What happens next --}}
        <div class="glass bg-orange-500/10 border-orange-500/20 p-4 rounded-2xl mb-6">
            <div class="flex gap-3">
                <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="text-sm text-orange-300/80">
                    <p class="font-medium text-orange-300 mb-2">What happens after you submit?</p>
                    <ol class="space-y-1 list-decimal list-inside">
                        <li>Your application goes to our review team</li>
                        <li>We will build your portfolio website</li>
                        <li>When it is ready, we will publish it and send you the link</li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- Profile Summary --}}
        <div class="glass rounded-2xl p-4 sm:p-6 mb-5 sm:mb-6">
            <h3 class="font-semibold mb-3 sm:mb-4 text-sm sm:text-base">Your Profile Summary</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1"><dt class="text-gray-500 dark:text-white/50">Name:</dt><dd class="text-gray-900 dark:text-white font-medium">{{ $profile->full_name }}</dd></div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1"><dt class="text-gray-500 dark:text-white/50">Profession:</dt><dd class="text-gray-900 dark:text-white">{{ $profile->profession ?? 'Not set' }}</dd></div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1"><dt class="text-gray-500 dark:text-white/50">Location:</dt><dd class="text-gray-900 dark:text-white">{{ $profile->location ?? 'Not set' }}</dd></div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1"><dt class="text-gray-500 dark:text-white/50">Domain:</dt><dd class="text-orange-400">{{ $profile->domain_type === 'subdomain' ? $profile->slug . '.nashub.uk' : ($profile->custom_domain ?? 'Not set') }}</dd></div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1"><dt class="text-gray-500 dark:text-white/50">Profile Sections:</dt><dd class="text-gray-900 dark:text-white">{{ $profile->sections->count() }} added</dd></div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1"><dt class="text-gray-500 dark:text-white/50">Media Files:</dt><dd class="text-gray-900 dark:text-white">{{ $profile->media->count() }} uploaded</dd></div>
            </dl>
        </div>

        {{-- Checklist --}}
        <div class="glass rounded-2xl p-4 sm:p-6 mb-5 sm:mb-6">
            <h3 class="font-semibold mb-3 text-sm sm:text-base">Before You Submit</h3>
            <ul class="space-y-2 text-sm">
                <li class="flex items-center gap-2 {{ $profile->profession ? 'text-green-400' : 'text-yellow-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="{{ $profile->profession ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z' }}" clip-rule="evenodd"/></svg>
                    {{ $profile->profession ? 'Profession is set' : 'Add your profession' }}
                </li>
                <li class="flex items-center gap-2 {{ $profile->sections->count() > 0 ? 'text-green-400' : 'text-yellow-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="{{ $profile->sections->count() > 0 ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z' }}" clip-rule="evenodd"/></svg>
                    {{ $profile->sections->count() > 0 ? $profile->sections->count() . ' section(s) added' : 'Add at least one section (experience, skills, etc.)' }}
                </li>
                <li class="flex items-center gap-2 {{ $profile->media->count() > 0 ? 'text-green-400' : 'text-yellow-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="{{ $profile->media->count() > 0 ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z' }}" clip-rule="evenodd"/></svg>
                    {{ $profile->media->count() > 0 ? $profile->media->count() . ' media file(s) uploaded' : 'Upload at least one photo (recommended)' }}
                </li>
            </ul>
        </div>

        <form action="{{ route('user.applications.store') }}" method="POST" x-data="{ color: '#3b82f6', submitting: false }" @submit="submitting = true">
            @csrf

            {{-- Design Preferences --}}
            <div class="glass rounded-2xl p-4 sm:p-6 mb-5 sm:mb-6">
                <h3 class="font-semibold mb-3 text-sm sm:text-base">Design Preferences</h3>
                <p class="text-xs text-gray-500 dark:text-white/50 mb-4">Tell us how you want your website to look. Our team will use these preferences when building your portfolio.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1.5">Website Type</label>
                        <select name="design_preferences[website_type]" class="w-full rounded-xl border border-gray-500/20 bg-transparent px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/50">
                            <option value="">Select a type</option>
                            <option value="portfolio">Portfolio / Showcase</option>
                            <option value="business">Business / Company</option>
                            <option value="landing_page">Landing Page</option>
                            <option value="personal">Personal / CV</option>
                            <option value="blog">Blog</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1.5">Primary Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="color" class="w-10 h-10 rounded-xl border border-gray-500/20 cursor-pointer bg-transparent p-0.5">
                            <input type="text" name="design_preferences[primary_color]" x-model="color" maxlength="20" class="flex-1 rounded-xl border border-gray-500/20 bg-transparent px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/50 font-mono" placeholder="#3b82f6">
                        </div>
                        <div class="flex gap-1.5 mt-2">
                            @foreach(['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316'] as $preset)
                            <button type="button" @click="color = '{{ $preset }}'" class="w-6 h-6 rounded-lg border border-gray-500/30 cursor-pointer hover:scale-110 transition-transform" style="background: {{ $preset }}"></button>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1.5">Layout Style</label>
                        <select name="design_preferences[layout_style]" class="w-full rounded-xl border border-gray-500/20 bg-transparent px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/50">
                            <option value="">Select a style</option>
                            <option value="modern">Modern</option>
                            <option value="classic">Classic</option>
                            <option value="minimal">Minimal</option>
                            <option value="bold">Bold & Creative</option>
                            <option value="custom">Custom (describe below)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1.5">Font Style</label>
                        <select name="design_preferences[font_style]" class="w-full rounded-xl border border-gray-500/20 bg-transparent px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/50">
                            <option value="">Default</option>
                            <option value="serif">Serif (Classic)</option>
                            <option value="sans-serif">Sans-Serif (Modern)</option>
                            <option value="monospace">Monospace (Tech)</option>
                            <option value="handwriting">Handwriting (Casual)</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1.5">Additional Notes <span class="text-gray-400">(optional)</span></label>
                    <textarea name="design_preferences[notes]" rows="2" maxlength="1000" class="w-full rounded-xl border border-gray-500/20 bg-transparent px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/50 resize-none" placeholder="Any specific ideas, references, or requirements for your website design..."></textarea>
                </div>
            </div>

            {{-- Payment notice --}}
            <div class="glass bg-green-500/10 border-green-500/20 p-4 rounded-2xl mb-6">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <div class="text-sm text-green-300/80">
                        <p class="font-medium text-green-300 mb-1">Setup Fee Already Paid</p>
                    </div>
                </div>
            </div>

            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full">
                <span x-show="!submitting">Submit Application</span>
                <span x-show="submitting" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Processing...
                </span>
            </button>
        </form>
    </div>
</div>
@endsection
