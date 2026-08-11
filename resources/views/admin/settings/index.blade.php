@extends('layouts.admin')

@section('page_title', 'Settings')

@section('content')
<div class="max-w-5xl mx-auto" x-data="{ tab: '{{ request('tab', 'general') }}' }">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">General Settings</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-1">Basic app-wide configuration</p>
            </div>
        </div>

        <div class="flex gap-1 mb-8 border-b border-gray-200 dark:border-white/5 pb-1 overflow-x-auto">
            <button @click="tab = 'general'" :class="tab === 'general' ? 'text-orange-400 border-orange-400' : 'text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white border-transparent'" class="px-5 py-3 text-sm font-medium border-b-2 transition-all whitespace-nowrap">General</button>
            <button @click="tab = 'seo'" :class="tab === 'seo' ? 'text-orange-400 border-orange-400' : 'text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white border-transparent'" class="px-5 py-3 text-sm font-medium border-b-2 transition-all whitespace-nowrap">SEO</button>
            <button @click="tab = 'email'" :class="tab === 'email' ? 'text-orange-400 border-orange-400' : 'text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white border-transparent'" class="px-5 py-3 text-sm font-medium border-b-2 transition-all whitespace-nowrap">Email</button>
            <button @click="tab = 'social'" :class="tab === 'social' ? 'text-orange-400 border-orange-400' : 'text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white border-transparent'" class="px-5 py-3 text-sm font-medium border-b-2 transition-all whitespace-nowrap">Social Media</button>
            <button @click="tab = 'payment'" :class="tab === 'payment' ? 'text-orange-400 border-orange-400' : 'text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white border-transparent'" class="px-5 py-3 text-sm font-medium border-b-2 transition-all whitespace-nowrap">Payment</button>
            <button @click="tab = 'cache'" :class="tab === 'cache' ? 'text-orange-400 border-orange-400' : 'text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white border-transparent'" class="px-5 py-3 text-sm font-medium border-b-2 transition-all whitespace-nowrap">Cache</button>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <input type="hidden" name="_tab" x-bind:value="tab">

            {{-- General Tab --}}
            <div x-show="tab === 'general'" x-cloak>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-1">Site Identity</h3>
                        <p class="text-gray-500 dark:text-white/40 text-sm mb-6">Configure your site name, logo, and branding</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Site Name</label>
                            <input type="text" name="site_name" value="{{ $settings['site_name'] ?? config('app.name') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="NasHub">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Site Title</label>
                            <input type="text" name="site_title" value="{{ $settings['site_title'] ?? config('app.name') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="NasHub - Professional Portfolios">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Tagline / Subtitle</label>
                        <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Professional Portfolio Websites Made Simple">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Site Description</label>
                        <textarea name="site_description" rows="2" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Professional Portfolio Websites Made Simple">{{ $settings['site_description'] ?? '' }}</textarea>
                    </div>

                    <div class="divider"></div>

                    <h3 class="text-lg font-semibold">Contact Information</h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">How users can reach you</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Admin Email</label>
                            <input type="email" name="admin_email" value="{{ $settings['admin_email'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="admin@nashub.uk">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Support Email</label>
                            <input type="email" name="support_email" value="{{ $settings['support_email'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="support@nashub.uk">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">General Email</label>
                            <input type="email" name="site_email" value="{{ $settings['site_email'] ?? config('mail.from.address') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="hello@nashub.uk">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ $settings['phone_number'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="+44 1234 567890">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Address</label>
                        <textarea name="address" rows="2" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Company address">{{ $settings['address'] ?? '' }}</textarea>
                    </div>

                    <div class="divider"></div>

                    <h3 class="text-lg font-semibold">Support Contact</h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">Telegram and WhatsApp for user support. Both can be shown on the frontend.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg>
                                    Telegram
                                </span>
                            </label>
                            <input type="text" name="support_telegram" value="{{ $settings['support_telegram'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="+447449728800 or @username">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Phone number with country code or username</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    WhatsApp
                                </span>
                            </label>
                            <input type="text" name="support_whatsapp" value="{{ $settings['support_whatsapp'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="+447449728800">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Phone number with country code (no spaces)</p>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <h3 class="text-lg font-semibold">Company Info</h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">Legal and business details</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Company Name</label>
                            <input type="text" name="company_name" value="{{ $settings['company_name'] ?? config('nashub.company.name') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="NasHub Ltd">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Timezone</label>
                            <input type="text" name="timezone" value="{{ $settings['timezone'] ?? config('app.timezone') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="UTC">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Language</label>
                            <select name="language" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
                                <option value="en" {{ ($settings['language'] ?? 'en') === 'en' ? 'selected' : '' }}>English</option>
                                <option value="es" {{ ($settings['language'] ?? '') === 'es' ? 'selected' : '' }}>Spanish</option>
                                <option value="fr" {{ ($settings['language'] ?? '') === 'fr' ? 'selected' : '' }}>French</option>
                                <option value="de" {{ ($settings['language'] ?? '') === 'de' ? 'selected' : '' }}>German</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">&nbsp;</label>
                            <label class="flex items-center gap-3 cursor-pointer pt-3">
                                <input type="hidden" name="maintenance_mode" value="0">
                                <input type="checkbox" name="maintenance_mode" value="1" {{ ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' }} class="rounded border-gray-200 dark:border-white/20 bg-gray-100 dark:bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0 focus:ring-offset-transparent w-4 h-4">
                                <span class="text-sm text-gray-600 dark:text-white/60">Maintenance Mode</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Company Legal Info</label>
                        <input type="text" name="company_legal" value="{{ $settings['company_legal'] ?? config('nashub.company.legal') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Company registration number, address">
                    </div>

                    <div class="divider"></div>

                    <h3 class="text-lg font-semibold">Logo & Favicon</h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">Recommended logo: 300x80px. Favicon: 32x32px</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-3">Site Logo</label>
                            @if(!empty($settings['site_logo']))
                            <div class="mb-4 p-4 glass">
                                <img src="{{ asset($settings['site_logo']) }}" alt="Current Logo" loading="lazy" class="h-12 object-contain">
                                <p class="text-gray-400 dark:text-white/30 text-xs mt-2">Current logo</p>
                            </div>
                            @endif
                            <input type="file" name="site_logo" accept="image/png,image/jpeg,image/jpg,image/svg+xml,image/webp" class="w-full px-4 py-3 glass-input text-gray-600 dark:text-white/60 file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-orange-500/10 file:text-orange-400 file:font-medium file:cursor-pointer">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-2">PNG, JPG, SVG, WebP. Max 2MB</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-3">Favicon</label>
                            @if(!empty($settings['site_favicon']))
                            <div class="mb-4 p-4 glass flex items-center gap-4">
                                <img src="{{ asset($settings['site_favicon']) }}" alt="Current Favicon" loading="lazy" class="w-8 h-8">
                                <p class="text-gray-400 dark:text-white/30 text-xs">Current favicon</p>
                            </div>
                            @endif
                            <input type="file" name="site_favicon" accept="image/png,image/jpeg,image/jpg,image/x-icon,image/svg+xml" class="w-full px-4 py-3 glass-input text-gray-600 dark:text-white/60 file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-orange-500/10 file:text-orange-400 file:font-medium file:cursor-pointer">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-2">PNG, ICO, SVG. Max 512KB</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEO Tab --}}
            <div x-show="tab === 'seo'" x-cloak>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-1">SEO Settings</h3>
                        <p class="text-gray-500 dark:text-white/40 text-sm mb-6">Very important for landing pages and portfolios</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Meta Title</label>
                            <input type="text" name="meta_title" value="{{ $settings['meta_title'] ?? config('app.name') }}" maxlength="70" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="NasHub - Professional Portfolio Websites">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Google Analytics ID</label>
                            <input type="text" name="ga_id" value="{{ $settings['ga_id'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="G-XXXXXXXXXX">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="2" maxlength="160" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Get a professional portfolio website built for you.">{{ $settings['meta_description'] ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="portfolio, professional website, online presence">
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Comma-separated keywords</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Facebook Pixel ID</label>
                            <input type="text" name="fb_pixel_id" value="{{ $settings['fb_pixel_id'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="1234567890">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-3">OpenGraph Image</label>
                            @if(!empty($settings['og_image']))
                            <div class="mb-3 p-3 glass">
                                <img src="{{ asset($settings['og_image']) }}" alt="OG Image" loading="lazy" class="max-h-20 object-contain">
                                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Current OG image</p>
                            </div>
                            @endif
                            <input type="file" name="og_image" accept="image/png,image/jpeg,image/jpg,image/webp" class="w-full px-4 py-3 glass-input text-gray-600 dark:text-white/60 file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-orange-500/10 file:text-orange-400 file:font-medium file:cursor-pointer">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Recommended: 1200x630px. Max 2MB</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Schema Markup (JSON-LD)</label>
                        <textarea name="schema_markup" rows="5" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30 font-mono text-sm" placeholder='{"@@context": "https://schema.org", "@type": "Organization"}'>{{ $settings['schema_markup'] ?? '' }}</textarea>
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Overrides per-page schema. Leave empty to use per-page defaults.</p>
                    </div>

                    <div class="divider"></div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Robots.txt Editor</label>
                        <textarea name="robots_txt" rows="6" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30 font-mono text-sm" placeholder="User-agent: *&#10;Allow: /">{{ $settings['robots_txt'] ?? "User-agent: *\nAllow: /\n\nSitemap: " . url('/sitemap.xml') }}</textarea>
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Leave empty for default. View at <a href="{{ url('/robots.txt') }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline">{{ url('/robots.txt') }}</a></p>
                    </div>

                    <div class="flex items-center gap-8">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="hidden" name="sitemap_enabled" value="0">
                            <input type="checkbox" name="sitemap_enabled" value="1" {{ ($settings['sitemap_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="rounded border-gray-200 dark:border-white/20 bg-gray-100 dark:bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0 focus:ring-offset-transparent w-4 h-4">
                            <span class="text-sm text-gray-600 dark:text-white/60">Enable Sitemap</span>
                        </label>
                        <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener noreferrer" class="text-sm text-orange-400 hover:underline">View sitemap</a>
                    </div>
                </div>
            </div>

            {{-- Email Tab --}}
            <div x-show="tab === 'email'" x-cloak>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-1">Email Settings</h3>
                        <p class="text-gray-500 dark:text-white/40 text-sm mb-6">So admin can change SMTP without developer help</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Mail Driver</label>
                            <select name="mail_driver" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
                                <option value="smtp" {{ ($settings['mail_driver'] ?? 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="mailgun" {{ ($settings['mail_driver'] ?? '') === 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="ses" {{ ($settings['mail_driver'] ?? '') === 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                <option value="sendmail" {{ ($settings['mail_driver'] ?? '') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="log" {{ ($settings['mail_driver'] ?? '') === 'log' ? 'selected' : '' }}>Log (for testing)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">SMTP Host</label>
                            <input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="mail.nashub.uk">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">SMTP Port</label>
                            <input type="text" name="mail_port" value="{{ $settings['mail_port'] ?? '465' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="465">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Encryption Type</label>
                            <select name="mail_encryption" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
                                <option value="ssl" {{ ($settings['mail_encryption'] ?? 'ssl') === 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="tls" {{ ($settings['mail_encryption'] ?? '') === 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="" {{ ($settings['mail_encryption'] ?? '') === '' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">SMTP Username</label>
                            <input type="text" name="mail_username" value="{{ $settings['mail_username'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="hello@nashub.uk">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">SMTP Password</label>
                            <input type="password" name="mail_password" value="" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="{{ ($settings['mail_password'] ?? null) ? '•••••••• (leave empty to keep current)' : 'Enter SMTP password' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">From Email</label>
                            <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? 'hello@nashub.uk' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="hello@nashub.uk">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">From Name</label>
                            <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? config('app.name') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="NasHub">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Social Media Tab --}}
            <div x-show="tab === 'social'" x-cloak>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-1">Social Media Settings</h3>
                        <p class="text-gray-500 dark:text-white/40 text-sm mb-6">For footer, header, and social sharing</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Facebook URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </div>
                                <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://facebook.com/nashub">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Instagram URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                </div>
                                <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://instagram.com/nashub">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">LinkedIn URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                </div>
                                <input type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://linkedin.com/company/nashub">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">YouTube URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                </div>
                                <input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://youtube.com/@nashub">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">TikTok URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                                </div>
                                <input type="url" name="social_tiktok" value="{{ $settings['social_tiktok'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://tiktok.com/@nashub">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">GitHub URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                                </div>
                                <input type="url" name="social_github" value="{{ $settings['social_github'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://github.com/nashub">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Twitter / X URL</label>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 flex items-center justify-center glass flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                </div>
                                <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://x.com/nashub">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Tab --}}
            <div x-show="tab === 'payment'" x-cloak>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-1">Payment Settings</h3>
                        <p class="text-gray-500 dark:text-white/40 text-sm mb-6">Configure payment gateways and pricing</p>
                    </div>

                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.89 6.113 1.855V3.213C16.637 2.294 14.615 1.5 12.42 1.5 8.193 1.5 5.002 4.169 5.002 7.948c0 3.637 2.42 5.381 5.677 6.48 2.433.827 3.256 1.499 3.256 2.426 0 .862-.677 1.457-2.093 1.457-2.3 0-5.074-1.103-6.976-2.234v5.213c1.853.994 4.283 1.73 6.838 1.73 4.36 0 7.718-2.637 7.718-6.86.001-3.878-2.613-5.672-6.446-7.155z"/></svg>
                        Stripe Keys
                    </h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">Stripe API credentials for payment processing</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Publishable Key</label>
                            <input type="text" name="stripe_key" value="{{ $settings['stripe_key'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="pk_live_xxxxxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Secret Key</label>
                            <input type="password" name="stripe_secret" value="" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="{{ ($settings['stripe_secret'] ?? null) ? '•••••••• (leave empty to keep current)' : 'sk_live_xxxxxxxxxxxxx' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Monthly Price ID</label>
                            <input type="text" name="stripe_price_id_monthly" value="{{ $settings['stripe_price_id_monthly'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="price_xxxxxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Yearly Price ID</label>
                            <input type="text" name="stripe_price_id_yearly" value="{{ $settings['stripe_price_id_yearly'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="price_xxxxxxxxxxxxx">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Used for Subdomain plan (£12/year)</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Webhook Secret</label>
                            <input type="password" name="stripe_webhook_secret" value="" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="{{ ($settings['stripe_webhook_secret'] ?? null) ? '•••••••• (leave empty to keep current)' : 'whsec_xxxxxxxxxxxxx' }}">
                        </div>
                    </div>

                    <div class="divider"></div>

                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M7.076 21.337H2.47a.641.641 0 01-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106zm2.805-14.644l-.887 5.655c-.047.299.18.574.48.574h2.14c2.824 0 4.626-.995 5.445-3.872.776-2.73-.24-4.357-3.04-4.357h-2.65c-.243 0-.478.167-.528.409z"/></svg>
                        PayPal Credentials
                    </h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">PayPal API credentials for payment processing</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Client ID</label>
                            <input type="text" name="paypal_client_id" value="{{ $settings['paypal_client_id'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="xxxxxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Secret</label>
                            <input type="password" name="paypal_secret" value="{{ $settings['paypal_secret'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="xxxxxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Mode</label>
                            <select name="paypal_mode" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
                                <option value="sandbox" {{ ($settings['paypal_mode'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Test)</option>
                                <option value="live" {{ ($settings['paypal_mode'] ?? '') === 'live' ? 'selected' : '' }}>Live (Production)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Currency</label>
                        <select name="currency" class="w-full max-w-xs px-4 py-3 glass-input text-gray-800 dark:text-white">
                            <option value="gbp" {{ ($settings['currency'] ?? 'gbp') === 'gbp' ? 'selected' : '' }}>GBP (£)</option>
                            <option value="usd" {{ ($settings['currency'] ?? '') === 'usd' ? 'selected' : '' }}>USD ($)</option>
                            <option value="eur" {{ ($settings['currency'] ?? '') === 'eur' ? 'selected' : '' }}>EUR (€)</option>
                        </select>
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Used for Stripe price ID lookups</p>
                    </div>

                    <div class="divider"></div>

                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Invoice Settings
                    </h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm -mt-4 mb-6">Configure invoice number format for payment receipts</p>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Invoice Prefix</label>
                        <div class="flex items-center gap-3">
                            <input type="text" name="invoice_prefix" value="{{ $settings['invoice_prefix'] ?? 'INV-' }}" class="w-full max-w-xs px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="INV-">
                            <span class="text-sm text-gray-500 dark:text-white/40">Will generate: <code class="px-2 py-1 bg-gray-100 dark:bg-white/5 rounded text-orange-400">{{ $settings['invoice_prefix'] ?? 'INV-' }}{{ str_pad((($settings['last_invoice_number'] ?? 0) + 1), 4, '0', STR_PAD_LEFT) }}</code></span>
                        </div>
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Used as prefix for auto-generated invoice numbers. Examples: INV-, NAS-, NSH-, PORT-</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Last Invoice Number</label>
                            <input type="number" name="last_invoice_number" value="{{ $settings['last_invoice_number'] ?? 0 }}" min="0" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="0">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Next invoice will use this number + 1</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Invoice Footer Note</label>
                            <input type="text" name="invoice_footer" value="{{ $settings['invoice_footer'] ?? '' }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Thank you for your business!">
                            <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Optional text shown at the bottom of invoices</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="divider"></div>
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-white/40">All changes are saved immediately</p>
                <button type="submit" class="btn-primary px-10">
                    Save Settings
                </button>
            </div>
        </form>

        {{-- Cache Tab --}}
        <div x-show="tab === 'cache'" x-cloak>
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold mb-1">Cache Management</h3>
                    <p class="text-gray-500 dark:text-white/40 text-sm mb-6">Clear cached data when you make changes that are not showing up</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <form action="{{ route('admin.settings.clear-cache', 'view') }}" method="POST" class="glass rounded-2xl p-5" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="w-10 h-10 rounded-xl bg-yellow-500/10 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <h4 class="font-semibold text-sm">View Cache</h4>
                        <p class="text-xs text-gray-500 dark:text-white/40 mt-1 mb-4">Clear compiled Blade templates</p>
                        <button type="submit" class="btn-secondary text-xs px-4 py-2 w-full">
                            Clear View Cache
                        </button>
                    </form>

                    <form action="{{ route('admin.settings.clear-cache', 'config') }}" method="POST" class="glass rounded-2xl p-5" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                            <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <h4 class="font-semibold text-sm">Config Cache</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 mt-1 mb-4">Clear cached configuration files</p>
                            <button type="submit" class="btn-secondary text-xs px-4 py-2 w-full">
                                Clear Config Cache
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.clear-cache', 'route') }}" method="POST" class="glass rounded-2xl p-5" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            </div>
                            <h4 class="font-semibold text-sm">Route Cache</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 mt-1 mb-4">Clear cached route registrations</p>
                            <button type="submit" class="btn-secondary text-xs px-4 py-2 w-full">
                                Clear Route Cache
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.clear-cache', 'cache') }}" method="POST" class="glass rounded-2xl p-5" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h4 class="font-semibold text-sm">Application Cache</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 mt-1 mb-4">Clear cached data, sessions, and more</p>
                            <button type="submit" class="btn-secondary text-xs px-4 py-2 w-full">
                                Clear App Cache
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.clear-cache', 'optimize') }}" method="POST" class="glass rounded-2xl p-5" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <h4 class="font-semibold text-sm">Clear All</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 mt-1 mb-4">Reset view, config, route, and cache</p>
                            <button type="submit" class="btn-secondary text-xs px-4 py-2 w-full border-red-500/30 text-red-400 hover:bg-red-500/10">
                                Clear Everything
                            </button>
                        </form>
                    </div>

                    <div class="glass bg-blue-500/10 border border-blue-500/20 p-4 rounded-2xl">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div class="text-sm text-blue-200/70">
                                <p>Clearing cache only affects temporary files — no data is lost. Use <strong>Clear Everything</strong> after making changes to settings, views, or routes that are not reflecting immediately.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        {{-- Test Email (shown in Email tab only) --}}
        <div x-show="tab === 'email'" x-cloak class="mt-6 pt-6 border-t border-gray-200 dark:border-white/5">
            <h3 class="text-lg font-semibold mb-1">Test Email Configuration</h3>
            <p class="text-gray-500 dark:text-white/40 text-sm mb-4">Send a test email to verify your SMTP settings are working</p>
            <form action="{{ route('admin.settings.test-email') }}" method="POST" class="flex items-end gap-3" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Send test to</label>
                    <input type="email" name="test_email" value="{{ auth()->user()->email }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="your@email.com" required>
                </div>
                <button type="submit" class="btn-secondary px-6 whitespace-nowrap">
                    Send Test
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', () => {
        const tab = new URLSearchParams(window.location.search).get('tab');
        if (tab) {
            document.querySelectorAll('[x-data]').forEach(el => {
                if (el.__x) el.__x.$data.tab = tab;
            });
        }
    });
</script>
@endpush