<?php

return [
    // Override for the legacy public/uploads directory root (used in tests).
    'uploads_directory' => null,

    'portfolio_base_domain' => env('PORTFOLIO_BASE_DOMAIN', 'nashub.uk'),

    'pricing' => [
        'subdomain' => [
            'setup_fee' => 1000,
            'free_months' => 3,
            'maintenance_fee' => 1200,
            'maintenance_period' => 'year',
            'per_month_equivalent' => 100,
            'label' => 'NasHub Subdomain',
            'url_example' => 'yourname.nashub.uk',
        ],
        'custom_domain' => [
            'setup_fee' => 1200,
            'free_months' => 3,
            'maintenance_fee' => 500,
            'maintenance_period' => 'month',
            'maintenance_fee_yearly' => 5000,
            'maintenance_fee_yearly_normal' => 6000,
            'label' => 'Custom Domain',
            'url_example' => 'yourname.com',
        ],
        'major_update' => 1000,
        'additional_update' => 500,
        'updates' => [
            'free_per_month' => 1,
            'additional_cost' => 500,
        ],
    ],
    'currency' => 'gbp',
    'company' => [
        'name' => 'NasHub',
        'legal' => 'Nas Hub is a service of Nasir Digital Consultancy Limited, a private limited company registered in England and Wales.',
        'email' => 'hello@nashub.uk',
    ],
    'delivery_days' => '2-3 working days',
    'media' => [
        'avatar' => ['max' => 2048, 'types' => ['jpg', 'jpeg', 'png', 'webp']],
        'cv' => ['max' => 5120, 'types' => ['pdf', 'doc', 'docx']],
        'project_image' => ['max' => 3072, 'types' => ['jpg', 'jpeg', 'png', 'webp', 'pdf']],
        'gallery' => ['max' => 3072, 'types' => ['jpg', 'jpeg', 'png', 'webp', 'pdf']],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pricing Strategy Note
    |--------------------------------------------------------------------------
    |
    | Current pricing: £10-12 setup + £12/yr or £5/mo maintenance.
    | Each portfolio is hand-built by the team (2-3 days of work).
    | At £10-12 setup fee, the unit economics are negative on day one.
    |
    | Recommended improvements:
    | 1. Introduce a "Priority Build" upsell (£50-100) for 24h delivery
    | 2. Add a "Premium SEO" add-on (£25-50 one-time)
    | 3. Offer a "Multi-Page" upgrade for additional portfolio pages
    | 4. Charge £30-50 setup instead of £10-12 (still competitive vs DIY tools)
    | 5. Monthly subscription at £5-10/mo for subdomain (not £12/yr)
    |
    | The current model works as a loss-leader to build portfolio/market share,
    | but should be reviewed once critical mass is reached.
    |
    | Suggested upsell pricing:
    */
    'upsells' => [
        'priority_build' => 5000,        // £50 — 24h delivery instead of 2-3 days
        'seo_optimization' => 2500,      // £25 — SEO meta, structured data, speed optimization
        'analytics_setup' => 1500,       // £15 — Google Analytics 4 integration
        'extra_page' => 2000,            // £20 — additional portfolio page beyond standard
        'content_writing' => 3000,       // £30 — professional copywriting for bio and sections
        'social_media_kit' => 3500,      // £35 — social media graphics matching portfolio theme
    ],
];
