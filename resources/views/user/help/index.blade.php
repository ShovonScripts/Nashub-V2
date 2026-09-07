@extends('layouts.user')

@section('page_title', 'Help Center')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="glass-card p-6 sm:p-8 animate-scale-in text-center">
        <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold">Help Center</h1>
        <p class="text-gray-500 dark:text-white/50 mt-2 max-w-xl mx-auto">Everything you need to know about using NasHub. Find guides, tips, and answers to common questions.</p>
    </div>

    {{-- Quick Links --}}
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4">Quick Navigation</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            <a href="#getting-started" class="p-3 rounded-xl bg-orange-500/5 border border-orange-500/10 hover:bg-orange-500/10 transition text-center">
                <p class="font-semibold text-orange-400 text-sm">Getting Started</p>
            </a>
            <a href="#profile" class="p-3 rounded-xl bg-blue-500/5 border border-blue-500/10 hover:bg-blue-500/10 transition text-center">
                <p class="font-semibold text-blue-400 text-sm">Profile</p>
            </a>
            <a href="#media" class="p-3 rounded-xl bg-purple-500/5 border border-purple-500/10 hover:bg-purple-500/10 transition text-center">
                <p class="font-semibold text-purple-400 text-sm">Media</p>
            </a>
            <a href="#packages" class="p-3 rounded-xl bg-green-500/5 border border-green-500/10 hover:bg-green-500/10 transition text-center">
                <p class="font-semibold text-green-400 text-sm">Packages</p>
            </a>
            <a href="#payments" class="p-3 rounded-xl bg-yellow-500/5 border border-yellow-500/10 hover:bg-yellow-500/10 transition text-center">
                <p class="font-semibold text-yellow-400 text-sm">Payments</p>
            </a>
            <a href="#addons" class="p-3 rounded-xl bg-pink-500/5 border border-pink-500/10 hover:bg-pink-500/10 transition text-center">
                <p class="font-semibold text-pink-400 text-sm">Add-ons</p>
            </a>
            <a href="#updates" class="p-3 rounded-xl bg-cyan-500/5 border border-cyan-500/10 hover:bg-cyan-500/10 transition text-center">
                <p class="font-semibold text-cyan-400 text-sm">Updates</p>
            </a>
            <a href="#support" class="p-3 rounded-xl bg-gray-500/5 border border-gray-500/10 hover:bg-gray-500/10 transition text-center">
                <p class="font-semibold text-gray-400 text-sm">Support</p>
            </a>
        </div>
    </div>

    {{-- Getting Started --}}
    <div id="getting-started" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-orange-500 flex items-center justify-center text-white text-sm font-bold">1</span>
            Getting Started
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">What is NasHub?</p>
                    <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">NasHub is a professional portfolio platform. We build and host your personal portfolio website so you can focus on your work while we handle the technical side.</p>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">6-Step Setup Process</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <p><strong>1.</strong> Create your profile (name, bio, profession)</p>
                        <p><strong>2.</strong> Add sections (experience, skills, education, projects)</p>
                        <p><strong>3.</strong> Choose a domain (subdomain or custom)</p>
                        <p><strong>4.</strong> Complete payment (setup fee)</p>
                        <p><strong>5.</strong> Submit design application (colors, layout, type)</p>
                        <p><strong>6.</strong> Go live! (2-3 working days)</p>
                    </div>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-orange-500/5 border border-orange-500/10">
                <p class="font-semibold text-orange-400">Your Dashboard</p>
                <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">The dashboard shows your portfolio status and next steps. Check the progress tracker to see where you are in the setup process. Use the quick action buttons to jump to the next step.</p>
            </div>
        </div>
    </div>

    {{-- Profile --}}
    <div id="profile" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-blue-500 flex items-center justify-center text-white text-sm font-bold">2</span>
            Profile Management
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">Edit Profile</p>
                    <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">Use the step-by-step wizard to build your profile. Fill in each tab: Basic Info, Experience, Education, Skills, Projects, Social Links. You can go back and edit any step anytime.</p>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">Profile Tips</p>
                    <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <li>Use a professional headshot for your avatar</li>
                        <li>Write a compelling 2-3 sentence bio</li>
                        <li>Add at least 3 skills with proficiency levels</li>
                        <li>Include your best projects with live links</li>
                        <li>Add all relevant social media links</li>
                    </ul>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-purple-500/5 border border-purple-500/10">
                <p class="font-semibold text-purple-400">PDF Resume</p>
                <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">Your profile automatically generates a professional PDF resume. Click "Download PDF" in the Edit Profile page to get it. Use the "Preview Resume" button to see how it looks before downloading.</p>
            </div>
        </div>
    </div>

    {{-- Media --}}
    <div id="media" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-purple-500 flex items-center justify-center text-white text-sm font-bold">3</span>
            Media Library
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">File Types & Limits</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <p><strong>Avatar:</strong> Max 2MB — JPG, PNG, WebP</p>
                        <p><strong>CV/Resume:</strong> Max 5MB — PDF, DOC, DOCX</p>
                        <p><strong>Project Image:</strong> Max 3MB — JPG, PNG, WebP, PDF</p>
                        <p><strong>Gallery Image:</strong> Max 3MB — JPG, PNG, WebP, PDF</p>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">How to Use</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <p><strong>1.</strong> Upload files in Media Library</p>
                        <p><strong>2.</strong> Go to My Profile → Edit</p>
                        <p><strong>3.</strong> Attach files to your profile sections</p>
                        <p><strong>4.</strong> Files will appear on your portfolio</p>
                    </div>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                <p class="font-semibold text-gray-400">File Tips</p>
                <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                    <li>Use JPG or PNG for photos (WebP also works)</li>
                    <li>Keep images under 2MB for faster loading</li>
                    <li>CV should be PDF format for best results</li>
                    <li>Name files clearly for easy identification</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Packages --}}
    <div id="packages" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-green-500 flex items-center justify-center text-white text-sm font-bold">4</span>
            Domain & Packages
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">Subdomain vs Custom Domain</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-2">
                        <p><strong>Subdomain (yourname.nashub.uk):</strong></p>
                        <ul class="list-disc pl-4 space-y-1">
                            <li>Free to set up</li>
                            <li>Maintenance after 3 months free hosting</li>
                            <li>Great for getting started quickly</li>
                        </ul>
                        <p class="mt-2"><strong>Custom Domain (yourname.com):</strong></p>
                        <ul class="list-disc pl-4 space-y-1">
                            <li>You own the domain</li>
                            <li>Monthly or yearly maintenance</li>
                            <li>Better for professional branding</li>
                        </ul>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">What's Included</p>
                    <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <li>Professional portfolio setup</li>
                        <li>3 months free hosting</li>
                        <li>1 free update per month</li>
                        <li>SSL certificate (HTTPS)</li>
                        <li>Mobile-responsive design</li>
                        <li>PDF resume generation</li>
                    </ul>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-orange-500/5 border border-orange-500/10">
                <p class="font-semibold text-orange-400">Choosing Tips</p>
                <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                    <li>Subdomain is great for personal portfolios</li>
                    <li>Custom domain is better for professional/business use</li>
                    <li>You can always upgrade from subdomain to custom domain later</li>
                    <li>Domain cost is passed on at the same price we pay — no markup</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Payments --}}
    <div id="payments" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-yellow-500 flex items-center justify-center text-white text-sm font-bold">5</span>
            Payments & Billing
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">Payment Types</p>
                    <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <li><strong>Setup Fee:</strong> One-time payment when you first order</li>
                        <li><strong>Maintenance:</strong> Keeps your portfolio online (first 3 months free)</li>
                        <li><strong>Additional Update:</strong> Extra update beyond your free monthly allowance</li>
                    </ul>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">Important Info</p>
                    <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <li>Keep your invoice number for records</li>
                        <li>Pending payments may take a few minutes</li>
                        <li>Cancel anytime — portfolio stays active until billing ends</li>
                        <li>All payments processed securely through Stripe</li>
                    </ul>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                <p class="font-semibold text-gray-400">Payment Tips</p>
                <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                    <li>Set a reminder for when your 3-month free hosting expires</li>
                    <li>Your portfolio stays live as long as your subscription is active</li>
                    <li>Contact support if you need to change billing details</li>
                    <li>Download invoices from the Payments page for your records</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Add-ons --}}
    <div id="addons" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-pink-500 flex items-center justify-center text-white text-sm font-bold">6</span>
            Add-ons
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">What Are Add-ons?</p>
                    <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">Add-ons are extra features you can add to your portfolio. They are one-time purchases that enhance your site with capabilities like a contact form, extra pages, or domain connection.</p>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">How to Purchase</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <p><strong>1.</strong> Browse available add-ons</p>
                        <p><strong>2.</strong> Check the ones you want</p>
                        <p><strong>3.</strong> Review the total price</p>
                        <p><strong>4.</strong> Click "Purchase Selected Add-ons"</p>
                        <p><strong>5.</strong> Complete payment on Stripe</p>
                    </div>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                <p class="font-semibold text-gray-400">Add-on Tips</p>
                <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                    <li>You need to purchase a package first before add-ons</li>
                    <li>Have a coupon code? Enter it before checkout</li>
                    <li>Add-ons are applied immediately after payment</li>
                    <li>Check the Add-ons page for current pricing</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Updates --}}
    <div id="updates" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-cyan-500 flex items-center justify-center text-white text-sm font-bold">7</span>
            Update Requests
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">What Counts as an Update?</p>
                    <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">Any change to your portfolio content: job title, skills, bio, social links, CV upload, project changes, education updates. Adding new sections is also an update.</p>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">How It Works</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <p><strong>1.</strong> Describe the changes you need</p>
                        <p><strong>2.</strong> Submit your request</p>
                        <p><strong>3.</strong> Our team reviews and makes changes</p>
                        <p><strong>4.</strong> You're notified when changes go live</p>
                        <p class="mt-2 text-xs text-gray-500">Free updates processed within 2-3 working days.</p>
                    </div>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-orange-500/5 border border-orange-500/10">
                <p class="font-semibold text-orange-400">Update Tips</p>
                <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                    <li>Be specific about what needs changing (old → new value)</li>
                    <li>Group related changes in one request to save your free update</li>
                    <li>Check your profile first — some changes you can make yourself</li>
                    <li>One free update per month; additional updates cost extra</li>
                    <li>Keep requests focused for faster processing</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Support --}}
    <div id="support" class="glass-card p-5 sm:p-6 animate-scale-in">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-gray-500 flex items-center justify-center text-white text-sm font-bold">8</span>
            Support Tickets
        </h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400">What Are Support Tickets?</p>
                    <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">Contact our team directly for billing issues, technical problems, account questions, or anything else. Our team responds as soon as possible.</p>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400">How It Works</p>
                    <div class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                        <p><strong>1.</strong> Create a ticket with a clear subject</p>
                        <p><strong>2.</strong> Choose the right category</p>
                        <p><strong>3.</strong> Describe your issue in detail</p>
                        <p><strong>4.</strong> Attach files if needed (max 5MB, 3 files)</p>
                        <p><strong>5.</strong> Our team responds via email</p>
                    </div>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-orange-500/5 border border-orange-500/10">
                <p class="font-semibold text-orange-400">File Attachment Limits</p>
                <p class="text-gray-600 dark:text-white/60 mt-2 text-sm">
                    <strong>Max file size:</strong> 5MB per file<br>
                    <strong>Allowed types:</strong> JPG, PNG, GIF, PDF, DOC, DOCX, TXT<br>
                    <strong>Max files:</strong> 3 attachments per message
                </p>
            </div>
            <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                <p class="font-semibold text-gray-400">Tips for Fast Response</p>
                <ul class="text-gray-600 dark:text-white/60 mt-2 text-sm space-y-1">
                    <li>Choose the correct category so your ticket reaches the right team</li>
                    <li>Provide detailed information about your issue</li>
                    <li>Attach screenshots or files if they help explain the problem</li>
                    <li>Check your email for response notifications</li>
                    <li>You can reply to tickets to add more information</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Need More Help --}}
    <div class="glass-card p-6 sm:p-8 animate-scale-in text-center">
        <h2 class="text-lg font-bold mb-2">Still Need Help?</h2>
        <p class="text-gray-500 dark:text-white/50 text-sm mb-4">Can't find what you're looking for? Create a support ticket and our team will help you.</p>
        <a href="{{ route('user.support-tokens.create') }}" class="btn-primary px-6 py-2.5 inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Create Support Ticket
        </a>
    </div>
</div>
@endsection
