<?php

return [
    // One-time browser installer (/setup). Leave empty to disable it.
    'setup_token' => env('SETUP_TOKEN', ''),

    // Colours that can be ticked on a product, with the swatch shown on the site.
    'colours' => [
        'Blue' => '#8fcbf2',
        'White' => '#ffffff',
        'Black' => '#1c1c1e',
        'Green' => '#86c9a0',
        'Navy' => '#1f1d5e',
        'Pink' => '#f4b6c9',
        'Yellow' => '#f6d96b',
        'Orange' => '#f28a1c',
        'Red' => '#d6453d',
        'Grey' => '#a9afbb',
    ],

    // Recommended products per sector on the industries page (kits and selection table), by product web name.
    'kits' => [
        'hospitals' => ['label' => 'Hospitals', 'products' => ['face-mask', 'gown', 'hairnet', 'hood-cap', 'shoe-cover']],
        'food' => ['label' => 'Food', 'products' => ['hairnet', 'apron', 'face-mask', 'shoe-cover-anti-slip']],
        'labs' => ['label' => 'Labs', 'products' => ['hood-cap', 'gown', 'face-mask', 'shoe-cover']],
        'care' => ['label' => 'Care', 'products' => ['apron', 'face-mask', 'gown']],
        'manufacturing' => ['label' => 'Industry', 'products' => ['hairnet', 'hood-cap', 'shoe-cover', 'face-mask']],
        'salons' => ['label' => 'Salons', 'products' => ['face-mask', 'apron', 'hairnet']],
        'government' => ['label' => 'Govt.', 'products' => ['face-mask', 'gown', 'hairnet', 'shoe-cover', 'apron']],
    ],

    // Letterhead and defaults for quotations, as on the company's tax invoice.
    'document' => [
        'name' => 'Supreme Med (Pvt) Ltd',
        'tagline' => 'Trusted Disposable Medical Devices',
        'address' => ['38/2 Athurugiriya Road', 'Kottawa 10230', 'Sri Lanka'],
        'phones' => ['0112-899411', '0777-893646'],
        'email' => 'suprememed@ymail.com',
        'tin' => '114472751',
        'registration' => 'PV21053',
        'vat_rate' => 18,
        'payment_terms' => '30 days Credit',
    ],

    // Used until a value is saved under Admin > Settings.
    'defaults' => [
        'phone' => '+94 75 083 2859',
        'whatsapp' => '+94 71 694 3886',
        'email' => 'info@suprememed.net',
        'office_address' => '1134/4, Liyanagoda Road, Pannipitiya, Sri Lanka',
        'factory_address' => '38/2, Athurugiriya Road, Kottawa, Sri Lanka',
        'notify_email' => 'info@suprememed.net',
        'send_acknowledgement' => '1',
        'catalogue_path' => 'assets/docs/Supra-Product-Catalogue.pdf',
    ],
];
