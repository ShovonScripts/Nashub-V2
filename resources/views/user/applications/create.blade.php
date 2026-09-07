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
                <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="text-sm text-orange-700 dark:text-orange-300/80">
                    <p class="font-medium text-orange-700 dark:text-orange-300 mb-2">What happens after you submit?</p>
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
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-gray-500 dark:text-white/50">Name:</dt>
                    <dd class="text-gray-900 dark:text-white font-medium">{{ $profile->full_name }}</dd>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-gray-500 dark:text-white/50">Profession:</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $profile->profession ?? 'Not set' }}</dd>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-gray-500 dark:text-white/50">Location:</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $profile->location ?? 'Not set' }}</dd>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-gray-500 dark:text-white/50">Domain:</dt>
                    <dd class="text-orange-400">{{ $profile->domain_type === 'subdomain' ? $profile->slug . '.nashub.uk' : ($profile->custom_domain ?? 'Not set') }}</dd>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-gray-500 dark:text-white/50">Profile Sections:</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $profile->sections->count() }} added</dd>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <dt class="text-gray-500 dark:text-white/50">Media Files:</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $profile->media->count() }} uploaded</dd>
                </div>
            </dl>
        </div>

        {{-- Checklist --}}
        <div class="glass rounded-2xl p-4 sm:p-6 mb-5 sm:mb-6">
            <h3 class="font-semibold mb-3 text-sm sm:text-base">Before You Submit</h3>
            <ul class="space-y-2 text-sm">
                <li class="flex items-center gap-2 {{ $profile->profession ? 'text-green-400' : 'text-yellow-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="{{ $profile->profession ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z' }}" clip-rule="evenodd" />
                    </svg>
                    {{ $profile->profession ? 'Profession is set' : 'Add your profession' }}
                </li>
                <li class="flex items-center gap-2 {{ $profile->sections->count() > 0 ? 'text-green-400' : 'text-yellow-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="{{ $profile->sections->count() > 0 ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z' }}" clip-rule="evenodd" />
                    </svg>
                    {{ $profile->sections->count() > 0 ? $profile->sections->count() . ' section(s) added' : 'Add at least one section (experience, skills, etc.)' }}
                </li>
                <li class="flex items-center gap-2 {{ $profile->media->count() > 0 ? 'text-green-400' : 'text-yellow-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="{{ $profile->media->count() > 0 ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z' }}" clip-rule="evenodd" />
                    </svg>
                    {{ $profile->media->count() > 0 ? $profile->media->count() . ' media file(s) uploaded' : 'Upload at least one photo (recommended)' }}
                </li>
            </ul>
        </div>

        @php $dp = old('design_preferences', []); @endphp

        <form action="{{ route('user.applications.store') }}" method="POST"
            x-data="{
                  color: '{{ old('design_preferences.primary_color', $dp['primary_color'] ?? '#3b82f6') }}',
                  layout: '{{ old('design_preferences.layout_style', $dp['layout_style'] ?? '') }}',
                  font: '{{ old('design_preferences.font_style', $dp['font_style'] ?? '') }}',
                  submitting: false,
                  getFont() {
                      return this.font === 'serif' ? 'Georgia, Times New Roman, serif'
                          : this.font === 'sans-serif' ? '-apple-system, BlinkMacSystemFont, Inter, Segoe UI, Roboto, sans-serif'
                          : this.font === 'monospace' ? 'ui-monospace, SF Mono, Cascadia Code, Courier New, monospace'
                          : this.font === 'handwriting' ? 'Segoe Script, Comic Sans MS, Chalkboard SE, cursive'
                          : 'inherit';
                  }
              }" @submit="submitting = true">
            @php
            // Visual Layout Style picker: each option carries a mini SVG wireframe mockup.
            // `:fill="color"` / `:stroke="color"` attributes are interpreted by Alpine.js so the
            // mockups are tinted live with the user's chosen Primary Color.
            $layoutOptions = [
            'modern' => [
            'label' => 'Modern', 'desc' => 'Sidebar nav, hero & cards',
            'svg' => '<svg viewBox="0 0 120 70" fill="none" class="w-full h-full">
                <rect x="4" y="4" width="112" height="62" rx="6" class="fill-gray-200 dark:fill-white/10" />
                <rect x="8" y="8" width="20" height="54" rx="3" class="fill-gray-300 dark:fill-white/15" />
                <path d="M10 12 h14 v5 h-14 z" :fill="color" />
                <rect x="10" y="21" width="13" height="3" rx="1" class="fill-gray-400/60 dark:fill-white/20" />
                <rect x="10" y="27" width="13" height="3" rx="1" class="fill-gray-400/60 dark:fill-white/20" />
                <rect x="10" y="33" width="13" height="3" rx="1" class="fill-gray-400/60 dark:fill-white/20" />
                <rect x="34" y="10" width="32" height="5" rx="1.5" class="fill-gray-500/70 dark:fill-white/40" />
                <rect x="34" y="19" width="72" height="15" rx="3" :fill="color" />
                <rect x="34" y="39" width="22" height="16" rx="3" class="fill-gray-300 dark:fill-white/15" />
                <rect x="59" y="39" width="22" height="16" rx="3" class="fill-gray-300 dark:fill-white/15" />
                <rect x="84" y="39" width="22" height="16" rx="3" class="fill-gray-300 dark:fill-white/15" />
                <rect x="36" y="60" width="68" height="2" rx="1" class="fill-gray-400/50 dark:fill-white/15" />
            </svg>',
            ],
            'classic' => [
            'label' => 'Classic', 'desc' => 'Centered header & columns',
            'svg' => '<svg viewBox="0 0 120 70" fill="none" class="w-full h-full">
                <rect x="4" y="4" width="112" height="62" rx="6" class="fill-gray-200 dark:fill-white/10" />
                <rect x="46" y="9" width="28" height="5" rx="1.5" class="fill-gray-500/70 dark:fill-white/40" />
                <rect x="32" y="17" width="56" height="3" rx="1.5" :fill="color" />
                <rect x="20" y="24" width="20" height="16" rx="2" class="fill-gray-300 dark:fill-white/15" />
                <path d="M22 28 h15 v3.5 h-15 z" :fill="color" />
                <rect x="22" y="34" width="14" height="2" rx="1" class="fill-gray-400/60 dark:fill-white/20" />
                <rect x="34" y="45" width="16" height="2" rx="1" class="fill-gray-400/50 dark:fill-white/15" />
                <rect x="50" y="24" width="50" height="16" rx="2" class="fill-gray-300 dark:fill-white/15" />
                <rect x="54" y="28" width="30" height="3" rx="1" class="fill-gray-500/70 dark:fill-white/40" />
                <rect x="54" y="34" width="42" height="2" rx="1" class="fill-gray-400/60 dark:fill-white/20" />
                <rect x="50" y="45" width="50" height="2" rx="1" class="fill-gray-400/50 dark:fill-white/15" />
                <rect x="36" y="58" width="48" height="2" rx="1" :fill="color" />
            </svg>',
            ],
            'minimal' => [
            'label' => 'Minimal', 'desc' => 'Clean & whitespace-first',
            'svg' => '<svg viewBox="0 0 120 70" fill="none" class="w-full h-full">
                <rect x="4" y="4" width="112" height="62" rx="6" class="fill-gray-200 dark:fill-white/10" />
                <rect x="42" y="12" width="36" height="4" rx="1.5" :fill="color" />
                <rect x="51" y="19" width="18" height="2" rx="1" class="fill-gray-400/60 dark:fill-white/25" />
                <line x1="32" y1="30" x2="88" y2="30" class="stroke-gray-400/50 dark:stroke-white/20" stroke-width="1.5" />
                <rect x="42" y="38" width="36" height="16" rx="2" class="fill-gray-300 dark:fill-white/15" />
                <rect x="46" y="42" width="26" height="3" rx="1" class="fill-gray-500/70 dark:fill-white/40" />
                <rect x="46" y="48" width="28" height="2" rx="1" class="fill-gray-400/50 dark:fill-white/20" />
                <rect x="51" y="59" width="18" height="2" rx="1" class="fill-gray-400/50 dark:fill-white/15" />
            </svg>',
            ],
            'bold' => [
            'label' => 'Bold & Creative', 'desc' => 'Oversized & high contrast',
            'svg' => '<svg viewBox="0 0 120 70" fill="none" class="w-full h-full">
                <rect x="4" y="4" width="112" height="62" rx="6" class="fill-gray-200 dark:fill-white/10" />
                <path d="M8 8 h40 v30 h-40 z" :fill="color" />
                <path d="M48 12 h28 v26 h-28 z" class="fill-gray-500/80 dark:fill-white/50" />
                <path d="M76 8 h36 v30 h-36 z" class="fill-gray-300 dark:fill-white/15" />
                <circle cx="38" cy="55" r="11" :fill="color" />
                <circle cx="76" cy="51" r="12" class="fill-gray-400 dark:fill-white/30" />
                <rect x="82" y="46" width="28" height="4" rx="1.5" class="fill-gray-500/70 dark:fill-white/40" />
            </svg>',
            ],
            'custom' => [
            'label' => 'Custom', 'desc' => 'Describe your idea below',
            'svg' => '<svg viewBox="0 0 120 70" fill="none" class="w-full h-full">
                <rect x="4" y="4" width="112" height="62" rx="6" class="fill-gray-200 dark:fill-white/10" />
                <rect x="22" y="12" width="76" height="46" rx="5" class="fill-none stroke-gray-400/70 dark:stroke-white/25" stroke-width="1.5" stroke-dasharray="6 4" />
                <path d="M48 24 c1 1 1 1 3 2 11 9 8-6 10-7c10-1 9-2 9-5 3-4-4 2 8 2 14 4 9 6 4 4 0 4 6 3 12 4 7 2z" :fill="color" />
                <rect x="36" y="40" width="48" height="3.5" rx="1.5" :fill="color" />
                <rect x="64" y="47" width="36" height="3" rx="1.5" class="fill-gray-500/70 dark:fill-white/40" />
            </svg>',
            ],
            ];
            @endphp

            @php
            // Visual Font Style picker: sample text rendered in each real font family.
            $fontOptions = [
            'serif' => ['label' => 'Serif', 'desc' => 'Classic & elegant', 'sample' => 'Aa', 'family' => 'Georgia, Times New Roman, serif'],
            'sans-serif' => ['label' => 'Sans-Serif', 'desc' => 'Clean & modern', 'sample' => 'Aa', 'family' => '-apple-system, BlinkMacSystemFont, Inter, Segoe UI, Roboto, sans-serif'],
            'monospace' => ['label' => 'Monospace', 'desc' => 'Techy & bold', 'sample' => 'Aa', 'family' => 'ui-monospace, SF Mono, Cascadia Code, Courier New, monospace'],
            'handwriting' => ['label' => 'Handwriting', 'desc' => 'Friendly & casual', 'sample' => 'Aa', 'family' => 'Segoe Script, Comic Sans MS, Chalkboard SE, cursive'],
            ];
            @endphp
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
                            <option value="portfolio" @selected(old('design_preferences.website_type')==='portfolio' )>Portfolio / Showcase</option>
                            <option value="business" @selected(old('design_preferences.website_type')==='business' )>Business / Company</option>
                            <option value="landing_page" @selected(old('design_preferences.website_type')==='landing_page' )>Landing Page</option>
                            <option value="personal" @selected(old('design_preferences.website_type')==='personal' )>Personal / CV</option>
                            <option value="blog" @selected(old('design_preferences.website_type')==='blog' )>Blog</option>
                            <option value="other" @selected(old('design_preferences.website_type')==='other' )>Other</option>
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
                </div>

                <div class="mt-6">
                    <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-2">Layout Style</label>
                    <input type="hidden" name="design_preferences[layout_style]" :value="layout">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3" role="radiogroup" aria-label="Layout Style">
                        @foreach($layoutOptions as $lKey => $lOpt)
                        <button type="button" @click="layout = '{{ $lKey }}'"
                            :class="layout === '{{ $lKey }}' ? 'border-orange-500 bg-orange-500/10' : 'border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-white/25 hover:bg-gray-50 dark:hover:bg-white/5'"
                            class="relative w-full rounded-xl border-2 p-3 text-left transition-all duration-200 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500/60 focus-visible:ring-offset-2"
                            role="radio" :aria-checked="layout === '{{ $lKey }}'" aria-label="{{ $lOpt['label'] }}">
                            <span class="block w-full h-16 overflow-hidden rounded-lg bg-white dark:bg-white/[0.04] border border-gray-200/60 dark:border-white/10 mb-2.5">{!! $lOpt['svg'] !!}</span>
                            <span class="block text-sm font-semibold" :class="layout === '{{ $lKey }}' ? 'text-orange-600 dark:text-orange-400' : 'text-gray-700 dark:text-white/80'">{{ $lOpt['label'] }}</span>
                            <span class="block text-xs text-gray-500 dark:text-white/40 mt-0.5 leading-snug">{{ $lOpt['desc'] }}</span>
                            <span x-show="layout === '{{ $lKey }}'" x-cloak class="absolute top-2 right-2 w-5 h-5 rounded-full bg-orange-500 text-white flex items-center justify-center shadow-sm">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </button>
                        @endforeach
                    </div>
                </div>
                <div class="mt-6">
                    <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-2">Font Style</label>
                    <input type="hidden" name="design_preferences[font_style]" :value="font">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" role="radiogroup" aria-label="Font Style">
                        @foreach($fontOptions as $fKey => $fOpt)
                        <button type="button" @click="font = '{{ $fKey }}'"
                            :class="font === '{{ $fKey }}' ? 'border-orange-500 bg-orange-500/10' : 'border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-white/25 hover:bg-gray-50 dark:hover:bg-white/5'"
                            class="relative w-full rounded-xl border-2 p-3 text-left transition-all duration-200 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500/60 focus-visible:ring-offset-2"
                            role="radio" :aria-checked="font === '{{ $fKey }}'" aria-label="{{ $fOpt['label'] }}">
                            <span class="block w-full text-xl text-center text-gray-800 dark:text-white/90 rounded-lg bg-white dark:bg-white/[0.04] border border-gray-200/60 dark:border-white/10 py-3 mb-2.5" style="font-family: {{ $fOpt['family'] }};">{{ $fOpt['sample'] }}</span>
                            <span class="block text-sm font-semibold" :class="font === '{{ $fKey }}' ? 'text-orange-600 dark:text-orange-400' : 'text-gray-700 dark:text-white/80'">{{ $fOpt['label'] }}</span>
                            <span class="block text-xs text-gray-500 dark:text-white/40 mt-0.5 leading-snug">{{ $fOpt['desc'] }}</span>
                            <span x-show="font === '{{ $fKey }}'" x-cloak class="absolute top-2 right-2 w-5 h-5 rounded-full bg-orange-500 text-white flex items-center justify-center shadow-sm">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </button>
                        @endforeach
                    </div>
                </div>
                {{-- Live Preview --}}
                <div class="mt-6 bg-gray-50 dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-white/10 p-4">
                    <span class="flex items-center gap-2 text-xs font-semibold text-gray-500 dark:text-white/60">
                        <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6a3 3 0 0 3-3l3-3 3-3a3 3 0 013-3 3-3l3-3z" />
                        </svg>
                        Live Preview
                    </span>
                    <div class="mt-3 rounded-xl overflow-hidden border border-gray-500/20 bg-white dark:bg-white/[0.03]">
                        <div class="flex items-center gap-1.5 px-3 py-2 bg-gray-500/10 dark:bg-white/5 border-b border-gray-500/10">
                            <span class="w-2 h-2 rounded-full bg-red-400/70"></span>
                            <span class="w-2 h-2 rounded-full bg-yellow-400/70"></span>
                            <span class="w-2 h-2 rounded-full bg-green-400/70"></span>
                            <span class="ml-auto flex-1 h-3.5 rounded bg-gray-500/15 dark:bg-white/10"></span>
                        </div>
                        <div class="px-4 py-4">
                            <div class="flex items-center justify-between pb-3" style="border-bottom: 1px solid var(--border-default);">
                                <span class="font-bold text-sm" :style="'fontFamily:' + getFont()">{{ $profile->full_name }}</span>
                                <span class="flex gap-1.5 items-center">
                                    <span class="w-8 h-2 rounded bg-gray-300 dark:bg-white/15"></span>
                                    <span class="w-8 h-2 rounded bg-gray-300 dark:bg-white/15"></span>
                                    <span class="w-8 h-2 rounded" :style="'background:' + color"></span>
                                </span>
                            </div>
                            <div class="pt-5 pb-4">
                                <div class="text-sm font-extrabold" :style="'fontFamily:' + getFont()">Hi, I'm {{ $profile->full_name }}.</div>
                                <div class="text-[11px] text-gray-400 dark:text-white/40 mt-1">{{ $profile->profession ?? 'Your profession' }}</div>
                                <div class="h-12 rounded-lg w-full mt-4" :style="'background:' + color + '; opacity:.18'"></div>
                                <div class="grid grid-cols-3 gap-2.5 mt-3">
                                    <span class="h-8 rounded-lg bg-gray-200 dark:bg-white/10"></span>
                                    <span class="h-8 rounded-lg bg-gray-200 dark:bg-white/10"></span>
                                    <span class="h-8 rounded-lg bg-gray-200 dark:bg-white/10"></span>
                                </div>
                            </div>
                            <div class="flex items-center pt-3" style="border-top: 1px solid var(--border-default);">
                                <span class="text-[10px] uppercase tracking-widest text-gray-400 dark:text-white/35">{{ $profile->domain_type === 'subdomain' ? $profile->slug . '.nashub.uk' : ($profile->custom_domain ?? 'yourdomain.com') }}</span>
                                <span class="w-12 h-1.5 rounded ml-auto" :style="'background:' + color"></span>
                            </div>
                        </div>
                    </div>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-2">A rough visualisation of your choices — our team will craft the final site using these preferences.</p>
                </div>
                <div class="mt-4">
                    <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1.5">Additional Notes <span class="text-gray-400">(optional)</span></label>
                    <textarea name="design_preferences[notes]" rows="2" maxlength="1000" class="w-full rounded-xl border border-gray-500/20 bg-transparent px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/50 resize-none" placeholder="Any specific ideas, references, or requirements for your website design...">{{ old('design_preferences.notes') }}</textarea>
                </div>
            </div>

            {{-- Payment notice --}}
            <div class="glass bg-green-500/10 border-green-500/20 p-4 rounded-2xl mb-6">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <div class="text-sm text-green-700 dark:text-green-300/80">
                        <p class="font-medium text-green-700 dark:text-green-300 mb-1">Setup Fee Already Paid</p>
                    </div>
                </div>
            </div>

            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full">
                <span x-show="!submitting">Submit Application</span>
                <span x-show="submitting" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Processing...
                </span>
            </button>
        </form>
    </div>
</div>
@endsection