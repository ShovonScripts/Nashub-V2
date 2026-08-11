@extends('layouts.frontend')

@section('title', 'Terms of Service - ' . config('app.name'))
@section('meta_description', 'Read the Terms of Service for NasHub. Understand the terms and conditions that govern your use of our portfolio platform.')

@section('content')
<section class="pt-12 pb-32 relative overflow-hidden" x-data="{
    sections: ['services','account','pricing','content','limitations','termination','changes','contact'],
    active: 'services',
    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) this.active = e.target.id; });
        }, { rootMargin: '-80px 0px -60% 0px' });
        this.sections.forEach(id => { const el = document.getElementById(id); if (el) observer.observe(el); });
    },
    scrollTo(id) { document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
}">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
        <div class="absolute top-1/3 right-1/3 w-[400px] h-[400px] bg-orange-400/3 rounded-full blur-[100px] animate-morph-slow"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16 animate-slide-up">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-orange-500/10 border border-orange-500/15 text-sm text-orange-400 rounded-full mb-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Legal
            </div>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6 tracking-tight">Terms of <span class="text-gradient">Service</span></h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">These terms govern your use of NasHub and your portfolio website. Please read them carefully.</p>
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
                    <p class="text-gray-500 dark:text-white/40 leading-relaxed">Welcome to NasHub. By using our platform and services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
                </div>

                <div class="space-y-6">
                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-2" style="opacity: 0;" id="services">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Services We Provide</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">What we offer and how it works</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>NasHub provides professional portfolio website creation and hosting services. Our services include:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Design and development of personal portfolio websites</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Domain setup and management (subdomain and custom domain options)</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Website hosting, security, and ongoing maintenance</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Content updates and modifications as per your chosen plan</span></li>
                            </ul>
                            <p>We reserve the right to modify, suspend, or discontinue any aspect of our services at any time with reasonable notice to you.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-3" style="opacity: 0;" id="account">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Account Responsibilities</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">Your obligations when using our platform</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>When you create an account with NasHub, you agree to:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Provide accurate, current, and complete information during registration</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Maintain the security of your account credentials</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Promptly notify us of any unauthorized use of your account</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Be responsible for all activities under your account</span></li>
                            </ul>
                            <p>You must be at least 16 years of age to use our services. By creating an account, you represent that you meet this requirement.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-4" style="opacity: 0;" id="pricing">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Pricing & Payments</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">Fees, billing, and refund policy</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>Our pricing structure is transparent and clearly displayed on our <a href="{{ route('pricing') }}" class="text-orange-400 hover:text-orange-300 underline">Pricing page</a>. Key terms include:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>All setup fees are one-time payments due at the time of ordering</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Hosting/maintenance fees are billed annually or monthly depending on your plan</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Your first 3 months of maintenance are included free with your setup fee</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Payments are processed securely through Stripe</span></li>
                            </ul>
                            <div class="p-5 glass rounded-2xl mt-6">
                                <h3 class="font-semibold text-sm uppercase tracking-wider mb-3 text-black dark:text-white/80">Refund Policy</h3>
                                <p>We offer a <strong>14-day money-back guarantee</strong> on setup fees if your portfolio has not yet been delivered. Once your portfolio is live and approved, the setup fee is non-refundable. Maintenance/hosting fees are refundable on a pro-rata basis if you cancel within the first 30 days of a billing period.</p>
                            </div>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-5" style="opacity: 0;" id="content">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Content & Usage</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">What you can and cannot post on your portfolio</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>You retain full ownership of all content you provide for your portfolio. However, you agree not to submit content that:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg><span>Violates any applicable laws or regulations</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg><span>Infringes on intellectual property rights of others</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg><span>Contains harmful, abusive, or misleading material</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg><span>Promotes illegal activities or hate speech</span></li>
                            </ul>
                            <p>We reserve the right to remove any content that violates these terms and may suspend or terminate accounts found to be in breach.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-6" style="opacity: 0;" id="limitations">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Limitation of Liability</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">Our liability and your rights</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>NasHub provides its services on an "as is" and "as available" basis. To the fullest extent permitted by law:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-orange-400 flex-shrink-0 mt-2.5"></span><span>We do not guarantee uninterrupted or error-free service</span></li>
                                <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-orange-400 flex-shrink-0 mt-2.5"></span><span>We are not liable for any indirect, incidental, or consequential damages</span></li>
                                <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-orange-400 flex-shrink-0 mt-2.5"></span><span>Our total liability is limited to the amount you have paid us in the 12 months preceding the claim</span></li>
                            </ul>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-1" style="opacity: 0;" id="termination">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Termination</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">How and when accounts may be terminated</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>Either party may terminate this agreement under the following conditions:</p>
                            <ul class="space-y-3 pl-2">
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>You may cancel your account at any time from your dashboard</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>We may terminate or suspend your account for breach of these terms</span></li>
                                <li class="flex items-start gap-3"><svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Upon termination, your portfolio will be taken offline and you will have 30 days to request a data export</span></li>
                            </ul>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-2" style="opacity: 0;" id="changes">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Changes to Terms</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">How we update these terms</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>We may update these Terms of Service from time to time. We will notify you of material changes via email or through a notice on our platform. Your continued use of our services after changes take effect constitutes your acceptance of the updated terms.</p>
                            <p>It is your responsibility to review these terms periodically. The date of the latest revision is displayed at the top of this page.</p>
                        </div>
                    </div>

                    <div class="glass-strong rounded-3xl p-8 md:p-10 border border-white/5 animate-slide-up stagger-3" style="opacity: 0;" id="contact">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">Contact Us</h2>
                                <p class="text-sm text-gray-500 dark:text-white/40">How to reach us with questions</p>
                            </div>
                        </div>
                        <div class="space-y-4 text-gray-500 dark:text-white/40 leading-relaxed">
                            <p>If you have any questions about these Terms of Service, please contact us:</p>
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
                        <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Have questions?</h2>
                        <p class="text-lg text-gray-500 dark:text-white/40 mb-8">We're here to help. Reach out to us anytime.</p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                            <a href="{{ route('contact') }}" class="btn-primary px-8 py-3">Contact Us</a>
                            <a href="{{ route('pricing') }}" class="btn-secondary px-8 py-3">View Pricing</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection