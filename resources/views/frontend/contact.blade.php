@extends('layouts.frontend')

@section('title', 'Contact Us - ' . config('app.name'))
@section('meta_description', 'Get in touch with NasHub. Have questions? We would love to hear from you.')

@section('content')
@php
    $ct = $siteContent['contact'] ?? [];
@endphp
<section class="pt-20 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        @if($hero?->background_image)
        <img src="{{ asset('storage/' . $hero->background_image) }}" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/60"></div>
        @else
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
        @endif
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center animate-slide-up">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Get In Touch</p>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-4 tracking-tight">@if($hero?->title){{ $hero->title }}@else {!! $ct['title'] ?? "Let's <span class=\"text-gradient\">Talk</span>" !!}@endif</h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">{{ $hero?->subtitle ?? ($ct['subtitle'] ?? 'Have a question or need help? Reach out through any channel below and we will get back to you promptly.') }}</p>
        </div>
    </div>
</section>

<div class="max-w-6xl mx-auto px-6 lg:px-8 pt-16">
    @if(session('success'))
        <div class="max-w-3xl mx-auto mb-10 glass bg-green-500/10 border-green-500/20 text-green-700 dark:text-green-300 px-6 py-4 rounded-2xl animate-slide-down flex items-center">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- Quick Answers --}}
        <div class="max-w-3xl mx-auto mb-16" data-reveal="fade">
            <div class="text-center mb-8">
                <p class="text-orange-400 text-sm font-medium mb-2">Quick Answers</p>
                <p class="text-gray-500 dark:text-white/40">Most questions answered below</p>
            </div>
            <div class="space-y-3" x-data="{ open: null }">
                @foreach([
                    ['q' => 'How much does a portfolio cost?', 'a' => 'Starting from just £10 setup. Choose between a NasHub subdomain (£12/year — just £1/month) or your own custom domain (£5/month or £50/year). Both include 3 months free hosting.'],
                    ['q' => 'How long does it take to build my portfolio?', 'a' => 'Your portfolio will be delivered within 2-3 working days after payment. You will receive your unique portfolio link via email.'],
                    ['q' => 'Do I need technical skills?', 'a' => 'Not at all. NasHub is a done-for-you service. You provide the information, we handle everything else.'],
                ] as $index => $faq)
                <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden">
                    <button @click="open = open === {{ $index }} ? null : {{ $index }}" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                        <span class="font-medium text-gray-700 dark:text-white/90 pr-4 text-sm">{{ $faq['q'] }}</span>
                        <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open === {{ $index }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                    </button>
                    <div x-show="open === {{ $index }}" x-collapse>
                        <div class="px-5 pb-5">
                            <div class="h-px bg-white/5 mb-4"></div>
                            <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <p class="text-center text-sm text-gray-400 dark:text-white/30 mt-4">Still have questions? <a href="#contact-form" class="text-orange-400 hover:underline">Send us a message</a></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8" data-reveal="fade">
            <div class="lg:col-span-3" id="contact-form">
                <div class="glass-strong rounded-3xl p-8 lg:p-10 border border-white/5">
                    <h2 class="text-xl font-semibold mb-6">{{ $ct['form_title'] ?? 'Send us a message' }}</h2>
                    <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Name</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <input type="text" name="name" id="name" required value="{{ old('name') }}" class="w-full pl-11 pr-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Your name">
                                </div>
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <input type="email" name="email" id="email" required value="{{ old('email') }}" class="w-full pl-11 pr-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="your@email.com">
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Subject</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                </div>
                                <input type="text" name="subject" id="subject" required value="{{ old('subject') }}" class="w-full pl-11 pr-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="What is this about?">
                            </div>
                            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Attachment <span class="text-gray-400">(Optional)</span></label>
                            <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                                   class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white hover:file:bg-orange-600 cursor-pointer">
                            <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Message</label>
                            <div class="relative">
                                <div class="absolute top-4 left-4 pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                </div>
                                <textarea name="message" id="message" rows="5" required class="w-full pl-11 pr-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Tell us more...">{{ old('message') }}</textarea>
                            </div>
                            <x-input-error :messages="$errors->get('message')" class="mt-2" />
                        </div>

                        <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full text-lg flex items-center justify-center gap-2">
                            <span x-show="!submitting" class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                Send Message
                            </span>
                            <span x-show="submitting" class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                Sending...
                            </span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <div class="glass-card p-6 group hover:border-orange-500/20 transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Email</h3>
                            <a href="mailto:{{ $siteSettings['email'] }}" class="text-gray-500 dark:text-white/40 hover:text-orange-400 transition-colors text-sm mt-1 block">{{ $siteSettings['email'] ?? 'support@nashub.uk' }}</a>
                        </div>
                    </div>
                </div>

                @if(!empty($siteSettings['support_telegram']))
                <a href="https://t.me/{{ ltrim($siteSettings['support_telegram'], '+') }}" target="_blank" rel="noopener noreferrer" class="glass-card p-6 block group hover:border-orange-500/20 transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Telegram</h3>
                            <p class="text-orange-400 text-sm mt-1">Contact on Telegram</p>
                        </div>
                    </div>
                </a>
                @endif

                @if(!empty($siteSettings['support_whatsapp']))
                <a href="https://wa.me/{{ ltrim($siteSettings['support_whatsapp'], '+') }}" target="_blank" rel="noopener noreferrer" class="glass-card p-6 block group hover:border-orange-500/20 transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">WhatsApp</h3>
                            <p class="text-orange-400 text-sm mt-1">Chat on WhatsApp</p>
                        </div>
                    </div>
                </a>
                @endif

                <div class="glass-card p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">{{ $ct['response_time_title'] ?? 'Response Time' }}</h3>
                            <p class="text-gray-500 dark:text-white/40 text-sm mt-1">{{ $ct['response_time_text'] ?? 'We typically respond within 24 hours' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Trust Signal --}}
                <div class="glass-strong rounded-3xl p-6 border border-orange-500/20 bg-orange-500/5">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm text-gray-800 dark:text-white">No Spam. No Pressure.</h3>
                            <p class="text-gray-500 dark:text-white/40 text-sm mt-1">Just honest answers to your questions. We respect your time and privacy.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
