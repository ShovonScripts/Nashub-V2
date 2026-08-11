@extends('layouts.frontend')

@section('title', 'Privacy Policy - ' . config('app.name'))
@section('meta_description', 'Read NasHub\'s Privacy Policy. Learn how we collect, use, and protect your personal data.')

@section('content')
<section class="pt-12 pb-32 relative overflow-hidden" x-data="{
    sections: ['information','use','sharing','cookies','security','rights','updates','contact'],
    active: 'information',
    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) this.active = e.target.id; });
        }, { rootMargin: '-80px 0px -60% 0px' });
        this.sections.forEach(id => { const el = document.getElementById(id); if (el) observer.observe(el); });
    },
    scrollTo(id) { document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
}">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 right-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 left-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
        <div class="absolute bottom-1/3 right-1/3 w-[400px] h-[400px] bg-orange-400/3 rounded-full blur-[100px] animate-morph-slow"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16 animate-slide-up">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-orange-500/10 border border-orange-500/15 text-sm text-orange-400 rounded-full mb-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Privacy
            </div>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6 tracking-tight">Privacy <span class="text-gradient">Policy</span></h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">We take your privacy seriously. This policy explains how we handle your data.</p>
            <p class="text-sm text-gray-400 dark:text-white/25 mt-4">Last updated: January 2026</p>
        </div>

        <div class="flex gap-10 lg:gap-16">
            {{-- Sticky ToC --}}
            <nav class="hidden lg:block w-56 flex-shrink-0">
                <div class="sticky top-28 space-y-1">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30 mb-3">On this page</p>
                    <template x-for="section in sections" :key="section">
                        <button @click="scrollTo(section)" class="block w-full text-left px-3 py-1.5 text-xs rounded-lg transition-all duration-200" :class="active === section ? 'bg-orange-500/10 text-orange-400 font-medium' : 'text-gray-400 dark:text-white/40 hover:text-gray-600 dark:hover:text-white/70'">
                            <span class="capitalize" x-text="section.replace(/-/g, ' ')"></span>
                        </button>
                    </template>
                </div>
            </nav>

            <div class="flex-1 min-w-0">
                <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 mb-10 animate-slide-up stagger-1" style="opacity: 0;">
                    <p class="text-gray-500 dark:text-white/40 leading-relaxed">At NasHub, we are committed to protecting your privacy. This Privacy Policy outlines how we collect, use, disclose, and safeguard your information when you use our platform and services.</p>
                </div>

                <div class="space-y-6">
                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-2" style="opacity: 0;" id="information">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Information We Collect</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">What data we gather when you use our platform</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We collect information you provide directly to us, including:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Account information:</strong> Your name, email address, and password when you register</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Profile content:</strong> Information you add to your portfolio, such as your bio, work experience, education, skills, projects, and images</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Payment data:</strong> Billing information is processed securely by Stripe. We do not store full credit card details</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Communications:</strong> Information you provide when contacting our support team</span></li>
                            </ul>
                            <p>We also automatically collect certain technical data when you visit our platform, including your IP address, browser type, device information, and usage patterns through cookies and similar technologies.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-3" style="opacity: 0;" id="use">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">How We Use Your Information</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">Why we collect and process your data</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We use the information we collect for the following purposes:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>To create, maintain, and deliver your portfolio website</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>To process payments and manage your subscription</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>To communicate with you about your account, updates, and support requests</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>To improve our platform, troubleshoot issues, and analyse usage trends</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>To comply with legal obligations and enforce our terms</span></li>
                            </ul>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-4" style="opacity: 0;" id="sharing">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Data Sharing & Disclosure</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">When and with whom we share your data</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We do not sell your personal information. We may share your data only in the following circumstances:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Service providers:</strong> With trusted third parties who help us operate our platform (payment processing, hosting, analytics). These providers are contractually bound to protect your data.</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Legal requirements:</strong> If required by law, regulation, or legal process (such as a court order or subpoena)</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">With your consent:</strong> We may share your information when you have given us explicit permission</span></li>
                            </ul>
                            <p>Your portfolio content is displayed publicly by default as part of our showcase. You may request to keep your portfolio private.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-5" style="opacity: 0;" id="cookies">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Cookies & Tracking</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">How we use cookies and similar technologies</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We use cookies and similar tracking technologies to enhance your browsing experience. These include:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Essential cookies:</strong> Required for platform functionality, such as authentication and session management</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Preference cookies:</strong> To remember your settings, including theme preferences (dark/light mode)</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Analytics cookies:</strong> To understand how visitors use our platform and improve our service</span></li>
                            </ul>
                            <p>You can control cookie preferences through your browser settings. Disabling certain cookies may affect platform functionality.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-6" style="opacity: 0;" id="security">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Data Security</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">How we protect your information</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We implement appropriate technical and organisational measures to protect your personal data, including:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Encryption of data in transit (TLS/SSL) and at rest</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Secure payment processing through Stripe (PCI-DSS compliant)</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Regular security audits and monitoring</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Strict access controls and employee training on data protection</span></li>
                            </ul>
                            <div class="p-5 glass rounded-2xl mt-6">
                                <h3 class="font-semibold text-sm uppercase tracking-wider mb-3 text-black dark:text-white/80">Data Retention</h3>
                                <p>We retain your personal data for as long as your account is active or as needed to provide you with services. After account termination, we retain your data for 30 days before permanent deletion, unless required by law to retain it longer.</p>
                            </div>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-1" style="opacity: 0;" id="rights">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Your Rights</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">Control over your personal data</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>Depending on your location, you may have the following rights regarding your personal data:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Right to access:</strong> Request a copy of the personal data we hold about you</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Right to rectification:</strong> Request correction of inaccurate or incomplete data</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Right to deletion:</strong> Request deletion of your personal data (subject to legal obligations)</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span><strong class="text-black dark:text-white/80">Right to data portability:</strong> Request transfer of your data to another service provider</span></li>
                            </ul>
                            <p>To exercise any of these rights, please contact us using the details below. We will respond to your request within 30 days.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-2" style="opacity: 0;" id="updates">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Changes to This Policy</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">How we notify you of updates</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We may update this Privacy Policy from time to time. When we make material changes, we will notify you by email or through a prominent notice on our platform. We encourage you to review this policy periodically.</p>
                            <p>Your continued use of NasHub after changes take effect constitutes your acceptance of the updated policy. The date of the latest revision is displayed at the top of this page.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-3" style="opacity: 0;" id="contact">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Contact Us</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">Questions about your privacy</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>If you have any questions or concerns about this Privacy Policy or our data practices, please contact us:</p>
                            <ul class="space-y-3">
                                <li class="flex items-center gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg><a href="mailto:{{ $siteSettings['email'] }}" class="text-orange-400 hover:text-orange-300">{{ $siteSettings['email'] }}</a></li>
                                @if(!empty($siteSettings['support_telegram']))
                                <li class="flex items-center gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg><a href="https://t.me/{{ ltrim($siteSettings['support_telegram'], '+') }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:text-orange-300">Telegram</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="text-center mt-20 animate-slide-up">
                    <div class="glass-strong rounded-3xl p-8 sm:p-12 max-w-2xl mx-auto border border-white/5">
                        <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready to get started?</h2>
                        <p class="text-lg text-gray-500 dark:text-white/40 mb-8">Your privacy matters to us. Start building your portfolio with confidence.</p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                            <a href="{{ route('register') }}" class="btn-primary px-8 py-3">Create Your Portfolio</a>
                            <a href="{{ route('contact') }}" class="btn-secondary px-8 py-3">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection