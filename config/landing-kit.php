<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Register Routes
    |--------------------------------------------------------------------------
    | When true, the package registers GET / → home view and the custom error
    | views automatically. Set to false if you want to register them yourself.
    */
    'register_routes' => true,

    /*
    |--------------------------------------------------------------------------
    | App Identity
    |--------------------------------------------------------------------------
    */
    'app_name'    => env('APP_NAME', 'MyApp'),
    'tagline'     => 'Precision Communication Redefined.',
    'description' => 'The most advanced bulk messaging platform. Direct local routes, branded Sender IDs, and enterprise-grade reliability.',
    'year'        => date('Y'),

    /*
    |--------------------------------------------------------------------------
    | Brand Colours  (Tailwind / inline style values)
    |--------------------------------------------------------------------------
    */
    'color_primary' => '#1a56db',   // blue
    'color_accent'  => '#ff6600',   // orange

    /*
    |--------------------------------------------------------------------------
    | Logo  (relative to /public)
    |--------------------------------------------------------------------------
    */
    'logo_path' => '/logo/logo.png',

    /*
    |--------------------------------------------------------------------------
    | Auth URLs  (where the nav Sign In / Get Started buttons point)
    |--------------------------------------------------------------------------
    */
    'login_url'    => '/app/login',
    'register_url' => '/app/register',

    /*
    |--------------------------------------------------------------------------
    | Contact Details
    |--------------------------------------------------------------------------
    */
    'support_email' => 'support@example.com',
    'phone'         => '+254 700 000 000',
    'location'      => 'Nairobi, Kenya',

    /*
    |--------------------------------------------------------------------------
    | Company / Footer
    |--------------------------------------------------------------------------
    */
    'company_name' => 'Alxtexh Enterprise',

    /*
    |--------------------------------------------------------------------------
    | Hero Section
    |--------------------------------------------------------------------------
    */
    'hero' => [
        'badge'       => "Africa's Leading Platform · {{ date('Y') }}",
        'headline'    => 'Precision Messaging',
        'headline_highlight' => 'Redefined.',
        'subheadline' => 'Deliver bulk SMS through direct routes. Your branded Sender ID. Instant delivery. Built for enterprise scale.',
        'cta_primary'  => 'Create Free Account →',
        'cta_secondary' => 'View Pricing',
        'stats' => [
            ['value' => '0.05s', 'suffix' => '', 'label' => 'Avg Delivery'],
            ['value' => '99.9',  'suffix' => '%', 'label' => 'Uptime SLA'],
            ['value' => '1M',    'suffix' => '+', 'label' => 'Daily Volume'],
            ['value' => '3',     'suffix' => '',  'label' => 'Local Networks'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Features Section
    |--------------------------------------------------------------------------
    */
    'features' => [
        'heading'   => 'Engineered for Performance',
        'subheading' => 'We\'ve built a robust infrastructure to ensure your business communication never stops.',
        'items' => [
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>',
                'color' => 'blue',
                'title' => 'Bulk SMS Portal',
                'description' => 'Send thousands of personalized messages instantly with real-time delivery tracking.',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
                'color' => 'orange',
                'title' => 'Developer APIs',
                'description' => 'RESTful APIs with 99.9% uptime, webhooks, and comprehensive documentation.',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
                'color' => 'blue',
                'title' => 'Contact Groups',
                'description' => 'Import thousands of contacts and segment them for targeted campaigns.',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                'color' => 'blue',
                'title' => 'Low Balance Alerts',
                'description' => 'Automatic threshold notifications via Telegram or SMS before you run out.',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                'color' => 'orange',
                'title' => 'Secure & Private',
                'description' => 'Encrypted data, local compliance, and full audit trails for every message.',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                'color' => 'blue',
                'title' => 'Scheduled Timing',
                'description' => 'Prepare now, send later. Schedule messages for peak-impact delivery.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pricing Section
    |--------------------------------------------------------------------------
    | Set `use_model` to a fully-qualified Eloquent model class to pull pricing
    | dynamically, OR set `plans` array to use static config-driven cards.
    */
    'pricing' => [
        'use_model' => null,   // e.g. App\Models\SmsPackage::class
        'heading'   => 'Pricing That Scales With You',
        'plans' => [
            ['name' => 'Starter',     'price' => '500',   'units' => '5,000',  'cost_per_unit' => '0.10', 'popular' => false],
            ['name' => 'Growth',      'price' => '1,000', 'units' => '12,000', 'cost_per_unit' => '0.08', 'popular' => true],
            ['name' => 'Business',    'price' => '2,500', 'units' => '35,000', 'cost_per_unit' => '0.07', 'popular' => false],
            ['name' => 'Professional','price' => '5,000', 'units' => '80,000', 'cost_per_unit' => '0.06', 'popular' => false],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Error Pages
    |--------------------------------------------------------------------------
    */
    'errors' => [
        'support_email' => null,  // falls back to support_email above
    ],

];
