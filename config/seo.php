<?php

$defaultDescription = 'Lette Little makes soft, breathable essentials for little ones: dresses, rompers, sets, and sleepwear. Made light. Made gentle. Ships across Indonesia.';

return [

    /*
    |--------------------------------------------------------------------------
    | Search Engine Metadata
    |--------------------------------------------------------------------------
    |
    | The single source of the title and description text rendered by the
    | server in app.blade.php and reused by the Vue <Head> tag through the
    | shared `seo` Inertia prop. Page titles that do not already contain the
    | site name get the separator and site name appended.
    |
    */

    'site_name' => env('APP_NAME', 'Lette Little'),

    'title_separator' => ' — ',

    'default_description' => $defaultDescription,

    'default_image' => '/images/lette/stitch-hero.jpg',

    'description_max_length' => 160,

    'organization' => [
        'logo' => '/images/lette/logo-navbar.png',
        'contact_email' => env('STORE_CONTACT_EMAIL', 'hello@lettelittle.com'),
        'same_as' => ['https://instagram.com/lettelittle.id'],
    ],

    'pages' => [
        'home' => [
            'title' => 'Lette Little — Premium Baby Clothes Indonesia',
            'description' => $defaultDescription,
        ],
        'shop' => [
            'title' => 'Shop',
            'description' => 'Browse every Lette Little piece: calm, breathable dresses, rompers, sets, and sleepwear for newborn gifting and daily dressing.',
        ],
        'collection' => [
            'title' => 'Collection',
            'description' => 'Meet the Cloud Beginning collection: dresses, rompers, sets, and sleepwear built around soft, breathable fabric.',
        ],
        'faq' => [
            'title' => 'FAQ',
            'description' => 'Answers to the questions we hear most about Lette Little sizing, fabric, payment, and delivery.',
        ],
        'about' => [
            'title' => 'About',
            'description' => 'Lette Little was born from one idea: clothing that feels as gentle as a mother\'s touch and as light as a cloud.',
        ],
        'journal' => [
            'title' => 'Journal',
            'description' => 'Notes on dressing little ones: fabric care, gifting ideas, and slow family mornings from the Lette Little studio.',
        ],
        'size-guide' => [
            'title' => 'Size Guide',
            'description' => 'Find the right Lette Little size by your baby\'s height and weight, with room to grow.',
        ],
        'care-guide' => [
            'title' => 'Care Guide',
            'description' => 'How to wash, dry, and store Lette Little pieces so they stay soft wash after wash.',
        ],
        'shipping-returns' => [
            'title' => 'Shipping & Returns',
            'description' => 'Courier options, delivery times, and how returns work for Lette Little orders across Indonesia.',
        ],
        'privacy' => [
            'title' => 'Privacy Policy',
            'description' => 'How Lette Little collects, uses, and protects your personal data.',
        ],
        'terms' => [
            'title' => 'Terms & Conditions',
            'description' => 'The terms that apply when you shop with Lette Little.',
        ],
        'cart' => [
            'title' => 'Cart',
            'description' => 'Review the pieces in your Lette Little cart before checkout.',
        ],
        'checkout' => [
            'title' => 'Checkout',
            'description' => 'Confirm your contact, delivery, and payment details to place your Lette Little order.',
        ],
        'orders' => [
            'title' => 'My Orders',
            'description' => 'Track the status of every Lette Little order you have placed.',
        ],
        'order-confirmation' => [
            'description' => 'Your Lette Little order has been received.',
        ],
    ],

];
