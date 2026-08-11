<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\SeoSetting;

class DefaultSettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::set('site_name', 'NasHub');
        Setting::set('site_title', 'NasHub - Professional Portfolio Websites Made Simple');
        Setting::set('site_tagline', 'Professional Portfolio Websites Made Simple');
        Setting::set('site_description', 'Get a professional portfolio website built for you. No coding, no design skills needed. Just fill in a form and we handle everything.');
        Setting::set('site_email', 'support@nashub.uk');
        Setting::set('admin_email', 'admin@nashub.uk');
        Setting::set('support_email', 'support@nashub.uk');
        Setting::set('support_telegram', '+447449728800');
        Setting::set('support_whatsapp', '');
        Setting::set('support_platform', 'telegram');
        Setting::set('timezone', 'UTC');
        Setting::set('language', 'en');
        Setting::set('company_name', 'NasHub');
        Setting::set('company_legal', 'Registered in England & Wales');
        Setting::set('sitemap_enabled', '1');
        Setting::set('robots_txt', "User-agent: *\nAllow: /\nDisallow: /user/\nDisallow: /admin/\nDisallow: /storage/\n\nSitemap: " . url('/sitemap.xml'));

        SeoSetting::create([
            'page' => 'home',
            'title' => 'NasHub - Professional Portfolio Websites Made Simple',
            'description' => 'Get a professional portfolio website built for you. No coding, no design skills needed. Just fill in a form and we handle everything.',
            'keywords' => 'portfolio, professional portfolio, website builder, personal brand, online presence',
            'og_title' => 'NasHub - Professional Portfolio Websites',
            'og_description' => 'You provide the information. We handle everything else. Get a stunning portfolio delivered in 2-3 working days.',
            'robots' => 'index,follow',
            'schema_markup' => [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'NasHub',
                'url' => 'https://nashub.uk',
                'description' => 'Professional Portfolio Websites Made Simple',
                'sameAs' => [
                    'https://facebook.com/nashub',
                    'https://instagram.com/nashub',
                    'https://linkedin.com/company/nashub',
                ],
            ],
        ]);

        SeoSetting::create([
            'page' => 'pricing',
            'title' => 'Pricing - NasHub | Simple, Transparent Pricing',
            'description' => 'Just £10 setup fee and £5/month hosting. No hidden fees, cancel anytime. Professional portfolio websites made affordable.',
            'keywords' => 'portfolio pricing, affordable portfolio, cheap website, portfolio hosting',
            'og_title' => 'Pricing - NasHub',
            'og_description' => 'Simple, transparent pricing. £10 setup, £5/month. No hidden fees.',
            'robots' => 'index,follow',
            'schema_markup' => [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => 'NasHub Portfolio Website',
                'description' => 'Professional portfolio website with subdomain, hosting, and maintenance.',
                'url' => 'https://nashub.uk/pricing',
                'offers' => [
                    [
                        '@type' => 'Offer',
                        'name' => 'Setup Fee',
                        'price' => '10.00',
                        'priceCurrency' => 'GBP',
                        'description' => 'One-time setup fee',
                    ],
                    [
                        '@type' => 'Offer',
                        'name' => 'Monthly Hosting',
                        'price' => '5.00',
                        'priceCurrency' => 'GBP',
                        'description' => 'Monthly hosting and maintenance',
                    ],
                ],
            ],
        ]);

        SeoSetting::create([
            'page' => 'showcase',
            'title' => 'Portfolio Showcase - NasHub | Real Portfolio Examples',
            'description' => 'See real examples of portfolios created by NasHub. Professional portfolio websites built for real people.',
            'keywords' => 'portfolio examples, portfolio showcase, portfolio samples, portfolio designs',
            'og_title' => 'Portfolio Showcase - NasHub',
            'og_description' => 'Browse real portfolio examples created by our team.',
            'robots' => 'index,follow',
        ]);

        SeoSetting::create([
            'page' => 'contact',
            'title' => 'Contact Us - NasHub | Get In Touch',
            'description' => 'Have questions about NasHub? Get in touch with our team. We respond within 24 hours.',
            'keywords' => 'contact nashub, support, help, get in touch',
            'og_title' => 'Contact Us - NasHub',
            'og_description' => 'Have questions? We would love to hear from you.',
            'robots' => 'index,follow',
        ]);

        SeoSetting::create([
            'page' => 'terms',
            'title' => 'Terms of Service - NasHub',
            'description' => 'Read the Terms of Service for NasHub. Understand the terms and conditions that govern your use of our portfolio platform.',
            'keywords' => 'terms of service, terms, conditions, legal',
            'og_title' => 'Terms of Service - NasHub',
            'og_description' => 'Read the Terms of Service for NasHub.',
            'robots' => 'index,follow',
        ]);

        SeoSetting::create([
            'page' => 'privacy',
            'title' => 'Privacy Policy - NasHub',
            'description' => 'Read NasHub\'s Privacy Policy. Learn how we collect, use, and protect your personal data.',
            'keywords' => 'privacy policy, privacy, data protection, GDPR',
            'og_title' => 'Privacy Policy - NasHub',
            'og_description' => 'Learn how NasHub collects, uses, and protects your personal data.',
            'robots' => 'index,follow',
        ]);

        SeoSetting::create([
            'page' => 'how-it-works',
            'title' => 'How It Works - NasHub | Get Your Portfolio in 3 Simple Steps',
            'description' => 'Fill in a form, we build your portfolio, and you get a stunning website. No coding needed. Get your professional portfolio in 2-3 working days.',
            'keywords' => 'how it works, portfolio builder, professional portfolio, easy portfolio',
            'og_title' => 'How It Works - NasHub',
            'og_description' => 'Fill in a form, we build your portfolio, and you get a stunning website. No coding needed.',
            'robots' => 'index,follow',
        ]);

        SeoSetting::create([
            'page' => 'blog',
            'title' => 'Blog - NasHub | Career Tips, Guides & Portfolio Advice',
            'description' => 'Read the latest articles about portfolio building, career development, personal branding, and professional growth from the NasHub team.',
            'keywords' => 'blog, career tips, portfolio guide, professional development, personal branding',
            'og_title' => 'Blog - NasHub',
            'og_description' => 'Career tips, guides, and portfolio advice from the NasHub team.',
            'robots' => 'index,follow',
        ]);
    }
}
