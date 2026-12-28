<?php
/**
 * Skinstitute theme — site settings.
 * Change clinic details here once; every page picks them up.
 */

$site = [
    'name'        => 'The Skinstitute',
    'short_name'  => 'Skinstitute',
    'doctor'      => 'Dr Kumar Abhishek',
    'doctor_role' => 'Certified dermatologist, Bhubaneswar',
    'doctor_bio'  => 'Clinically trained physician specialising in dermatology and cosmetology.',
    'tagline'     => 'Same care, same commitment.',
    'description' => 'Dermatology, aesthetics, lasers, hair care and dermatosurgery in Nayapalli, Bhubaneswar, with every plan made by Dr Kumar Abhishek.',

    // Contact
    'phone'         => '+91 72898 28860',
    'phone_raw'     => '+917289828860',
    'whatsapp'      => '917289828860',
    'email'         => 'contactwithskinstitute@gmail.com',
    'address_line'  => 'Nayapalli',
    'city'          => 'Bhubaneswar',
    'region'        => 'Odisha',
    'postcode'      => '751015',
    'country'       => 'IN',
    'map_query'     => 'The Skinstitute Dr Kumar Abhishek Nayapalli Bhubaneswar',
    // TODO: add real clinic timings
    'hours'         => [
        ['Monday to Saturday', 'Add timings'],
        ['Sunday', 'Add timings'],
    ],

    // Fees and offers
    'consult_fee'      => '₹600',
    'consult_fee_note' => 'From 1st January 2027',
    'offers' => [ // set to [] to hide the offers tab
        ['title' => 'Full body laser hair reduction', 'value' => '10% off', 'note' => 'T&C apply. Ask the clinic for offer dates.'],
        ['title' => 'Hydrafacial', 'value' => '10% off', 'note' => 'T&C apply. Ask the clinic for offer dates.'],
    ],

    // Figures published on the current website
    'stats' => [
        ['value' => 15,   'suffix' => '+', 'label' => 'Aesthetic treatments offered'],
        ['value' => 1000, 'suffix' => '+', 'label' => 'Aesthetic treatments completed'],
        ['value' => 500,  'suffix' => '+', 'label' => 'Satisfied patients'],
        ['value' => 1611, 'suffix' => '',  'label' => 'Patient reviews'],
    ],
    'reviews_count' => '1,611',
    'reviews_rating' => '4.8',
    // Google Business Profile: list of all reviews (place_id ChIJaYQ1kYIJGToRufghrujZ8Jc)
    'gmb_reviews_url' => 'https://search.google.com/local/reviews?placeid=ChIJaYQ1kYIJGToRufghrujZ8Jc',
    'reviews_url'   => 'https://www.google.com/search?q=The+Skinstitute+Dr+Kumar+Abhishek+Bhubaneswar+reviews',

    'social' => [
        'Instagram' => 'https://www.instagram.com/dr.abhishek_skinstitute/',
        'Facebook'  => 'https://www.facebook.com/profile.php?id=100063806449667',
        'YouTube'   => 'https://www.youtube.com/@dr.kumarabhishek7594',
        'LinkedIn'  => 'https://in.linkedin.com/company/skinstitute',
    ],

    // TEST SITE: keep every page out of Google (noindex, nofollow).
    // Set to false on launch day, when this site goes live on theskinstitute.in.
    'noindex' => true,

    // Live domain, used for canonical links, sitemap and schema
    'domain' => 'https://theskinstitute.in',
];

// Header menu. Skin, Hair and Laser link to # for now (no page yet).
$nav = [
    ['label' => 'Skin',         'href' => '#'],
    ['label' => 'Hair',         'href' => '#'],
    ['label' => 'Laser',        'href' => '#'],
    ['label' => 'About Us',     'href' => 'about-us'],
    ['label' => 'Results',      'href' => 'results'],
    ['label' => 'Blog',         'href' => 'blog'],
    ['label' => 'Contact',      'href' => 'contact-us'],
];
