@extends('layouts.frontend')

@section('title', 'How It Works - ' . config('app.name'))
@section('meta_description', 'Learn how NasHub builds your professional portfolio in 3 simple steps. Fast, affordable, and done-for-you.')

@section('content')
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

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center animate-slide-up">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">How It Works</p>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-4 tracking-tight">@if($hero?->title){{ $hero->title }}@else Your Portfolio in <span class="text-gradient">3 Steps</span>@endif</h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">{{ $hero?->subtitle ?? 'No coding. No design skills. Just fill in a form and we handle everything else.' }}</p>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 lg:px-8 pt-16">
    <div class="grid md:grid-cols-3 gap-8 mb-32">
            <div class="glass-card p-8 relative" data-reveal="pan-up">
                <div class="absolute -top-4 -left-4 w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-orange-500/20">1</div>
                <div class="icon-box icon-box-orange mb-6 mt-4">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
                <h3 class="text-xl font-semibold mb-3">Submit Your Details</h3>
                <p class="text-gray-500 dark:text-white/40 leading-relaxed">Complete our simple form with your personal info, experience, education, skills, and any photos you want to showcase. Takes about 15 minutes.</p>
                <ul class="mt-6 space-y-2 text-sm text-gray-500 dark:text-white/40">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Personal information</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Work experience & education</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Skills & projects</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Photos & social links</li>
                </ul>
            </div>

            <div class="glass-card p-8 relative border-orange-500/20 bg-orange-500/5" data-reveal="pan-up" data-reveal-delay="150">
                <div class="absolute -top-4 -left-4 w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-orange-500/20">2</div>
                <div class="icon-box icon-box-orange mb-6 mt-4">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                </div>
                <h3 class="text-xl font-semibold mb-3">We Design & Build</h3>
                <p class="text-gray-500 dark:text-white/40 leading-relaxed">Our team hand-crafts your portfolio with a professional, modern design optimized for all devices. Every detail is carefully considered.</p>
                <ul class="mt-6 space-y-2 text-sm text-gray-500 dark:text-white/40">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Custom responsive design</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> SEO optimization</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Performance tuned</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Quality reviewed</li>
                </ul>
            </div>

            <div class="glass-card p-8 relative" data-reveal="pan-up" data-reveal-delay="300">
                <div class="absolute -top-4 -left-4 w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-orange-500/20">3</div>
                <div class="icon-box icon-box-orange mb-6 mt-4">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </div>
                <h3 class="text-xl font-semibold mb-3">Go Live</h3>
                <p class="text-gray-500 dark:text-white/40 leading-relaxed">Receive your unique portfolio link within 2-3 working days. Share it with employers, clients, or anyone who needs to see your work.</p>
                <ul class="mt-6 space-y-2 text-sm text-gray-500 dark:text-white/40">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Instant shareable link</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Secure hosting included</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Easy update requests</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Cancel anytime</li>
                </ul>
            </div>
        </div>

        {{-- Why Portfolio Matters in 2026 --}}
        <div class="mb-32">
            <div class="text-center mb-16 animate-slide-up">
                <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Why It Matters</p>
                <h2 class="text-4xl md:text-5xl font-bold tracking-tight">Why a Portfolio is <span class="text-gradient">Essential in 2026</span></h2>
                <p class="text-xl text-gray-500 dark:text-white/40 mt-4 max-w-2xl mx-auto">The job market has changed. Here's why you can't afford to skip your online presence.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">
                <div class="glass-card p-8" data-reveal="fade">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-2">87% of Recruiters Check Online Presence</h3>
                            <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">In 2026, nearly 9 out of 10 hiring managers search for candidates online before making decisions. Without a portfolio, you're invisible to them.</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-8" data-reveal="fade" data-reveal-delay="100">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-2">3x More Interview Invitations</h3>
                            <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">Candidates with a professional portfolio receive three times more interview callbacks than those with just a resume. Show, don't just tell.</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-8" data-reveal="fade" data-reveal-delay="200">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Global Reach, Local Impact</h3>
                            <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">Remote work is the norm. Your portfolio works 24/7, reaching clients and employers worldwide while you sleep. It's your always-on ambassador.</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-8" data-reveal="fade" data-reveal-delay="300">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Stand Out in AI-Generated Noise</h3>
                            <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">With AI flooding the market with generic resumes, a curated, personal portfolio proves you're real, skilled, and serious about your craft.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- What You Get --}}
        <div class="mb-32">
            <div class="text-center mb-16 animate-slide-up">
                <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Your Portfolio</p>
                <h2 class="text-4xl md:text-5xl font-bold tracking-tight">What Your Portfolio <span class="text-gradient">Includes</span></h2>
                <p class="text-xl text-gray-500 dark:text-white/40 mt-4 max-w-2xl mx-auto">Every portfolio is professionally designed with all the sections you need to impress.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                @foreach([
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>', 'title' => 'Hero Section', 'desc' => 'Your name, profession, and a strong first impression with your photo.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>', 'title' => 'About Me', 'desc' => 'Tell your story. A personal bio that connects with visitors.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>', 'title' => 'Experience', 'desc' => 'A clean timeline of your work history and career progression.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>', 'title' => 'Education', 'desc' => 'Your academic background, degrees, and certifications.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>', 'title' => 'Skills', 'desc' => 'A visual showcase of your technical and soft skills.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>', 'title' => 'Projects', 'desc' => 'Highlight your best work with descriptions and images.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>', 'title' => 'Social Links', 'desc' => 'Connect your LinkedIn, GitHub, Twitter, and more.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>', 'title' => 'Contact Section', 'desc' => 'Make it easy for employers and clients to reach you.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>', 'title' => 'Mobile Optimized', 'desc' => 'Looks perfect on phones, tablets, and desktops.'],
                ] as $section)
                <div class="glass-strong rounded-3xl p-6 border border-white/5 hover:border-orange-500/20 transition-all duration-300" data-reveal="fade" data-reveal-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="flex items-start gap-4">
                        <div class="icon-box icon-box-orange flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $section['icon'] !!}</svg>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-1">{{ $section['title'] }}</h3>
                            <p class="text-sm text-gray-500 dark:text-white/40 leading-relaxed">{{ $section['desc'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- FAQ Section --}}
        <div class="mb-32" x-data="{ activeTab: 'getting-started' }">
            <div class="text-center mb-12 animate-slide-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 glass border-orange-500/20 text-sm text-orange-400 mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Got Questions?
                </div>
                <h2 class="text-4xl md:text-5xl font-bold tracking-tight">Frequently asked <span class="text-orange-400">questions</span></h2>
                <p class="text-lg text-gray-500 dark:text-white/40 mt-4 max-w-2xl mx-auto">Everything you need to know before getting started. Can't find an answer? <a href="{{ route('contact') }}" class="text-orange-400 hover:underline">Email us</a>.</p>
            </div>

            {{-- Tab Navigation --}}
            <div class="flex flex-wrap justify-center gap-3 mb-10" data-reveal="fade">
                <button @click="activeTab = 'getting-started'" :class="activeTab === 'getting-started' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25 border-transparent' : 'glass border-white/10 text-gray-400 dark:text-white/50 hover:text-white hover:border-orange-500/30'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-300 border">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Getting Started
                </button>
                <button @click="activeTab = 'about-portfolio'" :class="activeTab === 'about-portfolio' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25 border-transparent' : 'glass border-white/10 text-gray-400 dark:text-white/50 hover:text-white hover:border-orange-500/30'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-300 border">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    About Your Portfolio
                </button>
                <button @click="activeTab = 'pricing'" :class="activeTab === 'pricing' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25 border-transparent' : 'glass border-white/10 text-gray-400 dark:text-white/50 hover:text-white hover:border-orange-500/30'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-300 border">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pricing & Payment
                </button>
                <button @click="activeTab = 'managing'" :class="activeTab === 'managing' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25 border-transparent' : 'glass border-white/10 text-gray-400 dark:text-white/50 hover:text-white hover:border-orange-500/30'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-300 border">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Managing Your Portfolio
                </button>
                <button @click="activeTab = 'trust'" :class="activeTab === 'trust' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25 border-transparent' : 'glass border-white/10 text-gray-400 dark:text-white/50 hover:text-white hover:border-orange-500/30'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-300 border">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Trust & Credibility
                </button>
            </div>

            {{-- FAQ Content --}}
            <div class="max-w-3xl mx-auto">
                {{-- Getting Started --}}
                <div x-show="activeTab === 'getting-started'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-3">
                    @foreach([
                        ['q' => 'What do I get for the setup fee?', 'a' => 'The setup fee (£10 for subdomain, £12 for custom domain) covers the complete design, development, and launch of your professional portfolio website. It also includes your first 3 months of hosting free of charge.'],
                        ['q' => 'Do I need any technical skills?', 'a' => 'Absolutely not. NasHub is a done-for-you service. You just provide your information and photos — we handle all the design, development, and hosting.'],
                        ['q' => 'How long does it take to get my portfolio?', 'a' => 'Your portfolio will be delivered within 2-3 working days after payment. You will receive your unique portfolio link via email.'],
                        ['q' => 'What information do I need to provide?', 'a' => 'You will need your personal details (name, profession, bio), work experience, education, skills, project details, photos, and any social media links you want to include.'],
                    ] as $faq)
                    <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                            <span class="font-medium text-gray-700 dark:text-white/90 pr-4">{{ $faq['q'] }}</span>
                            <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </button>
                        <div x-show="open" x-collapse>
                            <div class="px-5 pb-5">
                                <div class="h-px bg-white/5 mb-4"></div>
                                <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- About Your Portfolio --}}
                <div x-show="activeTab === 'about-portfolio'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-3">
                    @foreach([
                        ['q' => 'What will my portfolio include?', 'a' => 'Your portfolio will include a hero section with your name and profession, about me section, experience timeline, education, skills showcase, projects gallery, and contact section with your social links.'],
                        ['q' => 'Can I choose the design style?', 'a' => 'Our team designs each portfolio with a clean, modern, professional aesthetic. While we do not offer custom design themes, every portfolio is personalized with your content, photos, and colour accents.'],
                        ['q' => 'Will my portfolio work on mobile?', 'a' => 'Yes. Every portfolio is fully responsive and optimized for phones, tablets, and desktops. It will look great on any device.'],
                        ['q' => 'Is my portfolio SEO-friendly?', 'a' => 'Absolutely. Every portfolio is built with proper meta tags, semantic HTML, fast loading times, and mobile optimization — all factors that help with search engine visibility.'],
                    ] as $faq)
                    <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                            <span class="font-medium text-gray-700 dark:text-white/90 pr-4">{{ $faq['q'] }}</span>
                            <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </button>
                        <div x-show="open" x-collapse>
                            <div class="px-5 pb-5">
                                <div class="h-px bg-white/5 mb-4"></div>
                                <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pricing & Payment --}}
                <div x-show="activeTab === 'pricing'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-3">
                    @foreach([
                        ['q' => 'What are the pricing options?', 'a' => 'Option 1 (NasHub Subdomain): £10 setup fee + £12/year maintenance (just £1/month). Your portfolio lives at yourname.nashub.uk. Option 2 (Custom Domain): £12 setup fee + £5/month or £50/year maintenance (normally £60, save £10). Use your own domain. Both plans include 3 months of free hosting after setup.'],
                        ['q' => 'What does the setup fee cover?', 'a' => 'The setup fee covers the complete design, development, and launch of your professional portfolio website. This includes personalised design, SEO optimization, and publishing your portfolio live.'],
                        ['q' => 'What does maintenance include?', 'a' => 'Maintenance covers hosting, security, backups, domain management (for custom domains), and 1 free update every month. Additional updates cost £5 each. Your first 3 months of hosting are completely free after your setup fee payment.'],
                        ['q' => 'What payment methods do you accept?', 'a' => 'We accept all major credit and debit cards through Stripe, as well as PayPal for your convenience and security.'],
                        ['q' => 'Can I cancel anytime?', 'a' => 'Yes. There are no long-term contracts or hidden fees. You can cancel your maintenance plan at any time from your dashboard.'],
                        ['q' => 'Are there any hidden fees?', 'a' => 'No. The only costs are the setup fee (£10 or £12) and ongoing maintenance (£12/year or £5/month). Additional updates beyond your 1 free monthly update cost £5 each. Your first 3 months of hosting are free.'],
                    ] as $faq)
                    <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                            <span class="font-medium text-gray-700 dark:text-white/90 pr-4">{{ $faq['q'] }}</span>
                            <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </button>
                        <div x-show="open" x-collapse>
                            <div class="px-5 pb-5">
                                <div class="h-px bg-white/5 mb-4"></div>
                                <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Managing Your Portfolio --}}
                <div x-show="activeTab === 'managing'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-3">
                    @foreach([
                        ['q' => 'How do I request changes to my portfolio?', 'a' => 'Log into your dashboard and submit an update request. Describe what you want changed and our team will handle it. Each plan includes 1 free update per month.'],
                        ['q' => 'What counts as an update?', 'a' => 'Updates include text changes, adding a new experience entry, updating skills, changing contact info, uploading new photos, or updating social links. Additional updates beyond your 1 free monthly update cost £5 each.'],
                        ['q' => 'How long do updates take?', 'a' => 'Updates are typically completed within 1-2 working days. More complex changes may take 3-5 working days depending on complexity.'],
                        ['q' => 'Can I upload new photos to my portfolio?', 'a' => 'Yes. You can upload new photos through your dashboard and our team will add them to your portfolio.'],
                    ] as $faq)
                    <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                            <span class="font-medium text-gray-700 dark:text-white/90 pr-4">{{ $faq['q'] }}</span>
                            <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </button>
                        <div x-show="open" x-collapse>
                            <div class="px-5 pb-5">
                                <div class="h-px bg-white/5 mb-4"></div>
                                <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Trust & Credibility --}}
                <div x-show="activeTab === 'trust'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-3">
                    @foreach([
                        ['q' => 'Is my personal data safe with NasHub?', 'a' => 'Yes. We take data privacy seriously. Your personal information is stored securely and never shared with third parties. We comply with UK data protection regulations.'],
                        ['q' => 'Who owns my portfolio?', 'a' => 'You own the content on your portfolio. While the website design and hosting are managed by NasHub, all your personal information, photos, and text remain your property.'],
                        ['q' => 'What happens if I cancel my maintenance plan?', 'a' => 'If you cancel, your portfolio will be taken offline. You can request a backup of your content before cancellation. If you reactivate later, we can restore your portfolio.'],
                        ['q' => 'How can I contact support?', 'a' => 'You can reach us through the contact form on our website, via email, or through our Telegram and WhatsApp support channels. We typically respond within 24 hours.'],
                    ] as $faq)
                    <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                            <span class="font-medium text-gray-700 dark:text-white/90 pr-4">{{ $faq['q'] }}</span>
                            <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </button>
                        <div x-show="open" x-collapse>
                            <div class="px-5 pb-5">
                                <div class="h-px bg-white/5 mb-4"></div>
                                <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="text-center animate-slide-up">
            <div class="glass-strong rounded-3xl p-8 sm:p-12 max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready to Get Started?</h2>
                <p class="text-lg text-gray-500 dark:text-white/40 mb-8">Your professional portfolio is just a few clicks away.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-3">Create Your Portfolio</a>
                    <a href="{{ route('contact') }}" class="btn-secondary px-8 py-3">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
