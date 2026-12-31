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

// Header menu. Skin, Hair and Laser open a dropdown of service pages
// (names as in the live site menu; each 'slug' is a page in treatments.php).
// 'cols' is the number of columns in the desktop dropdown.
$nav = [
    ['label' => 'Skin', 'href' => '#', 'cols' => 4, 'children' => [
        ['label' => 'Thread Lift',              'slug' => 'thread-lift'],
        ['label' => 'Vampire Lift',             'slug' => 'vampire-lift'],
        ['label' => 'PRP Face Treatment',       'slug' => 'platelet-rich-plasma'],
        ['label' => 'Glutathione',              'slug' => 'glutathione'],
        ['label' => 'Skin Booster',             'slug' => 'skin-booster'],
        ['label' => 'Microbotox',               'slug' => 'microbotox'],
        ['label' => 'Chemical Peeling',         'slug' => 'chemical-peel'],
        ['label' => 'Botulinum Toxin',          'slug' => 'botulinum-toxin'],
        ['label' => 'Dermal Fillers',           'slug' => 'dermal-fillers'],
        ['label' => 'Hydrafacial',              'slug' => 'hydrafacial'],
        ['label' => 'Double Chin Reduction',    'slug' => 'double-chin-reduction'],
        ['label' => 'LLLT with Face Mask',      'slug' => 'low-level-laser-therapy'],
        ['label' => 'Dark Circle Treatment', 'slug' => 'dark-circle-treatment'],
        ['label' => 'Micro-needling', 'slug' => 'microneedling'],
        ['label' => 'Lip Pigmentation', 'slug' => 'lip-pigmentation-treatment'],
        ['label' => 'Anti-Aging', 'slug' => 'anti-aging-treatment'],
        ['label' => 'Nail Surgery',             'slug' => 'nail-surgery'],
        ['label' => 'Cyst/Lipoma Excision',     'slug' => 'cyst-lipoma-excision'],
        ['label' => 'Wart Treatment',           'slug' => 'wart-removal'],
        ['label' => 'Keloids',                  'slug' => 'keloid-treatment'],
        ['label' => 'Vitiligo Surgery',         'slug' => 'vitiligo-surgery'],
        ['label' => 'Acne Scar Surgery',        'slug' => 'acne-scar-surgery'],
        ['label' => 'Mole Surgery',             'slug' => 'mole-removal'],
        ['label' => 'Earlobe Surgery',          'slug' => 'earlobe-repair'],
        ['label' => 'Radio Frequency Surgery',  'slug' => 'radiofrequency-surgery'],
        ['label' => 'Skin Tag Removal',         'slug' => 'skin-tag-removal'],
        ['label' => 'Scar Revision',            'slug' => 'scar-revision'],
        ['label' => 'Xanthelasma Removal',      'slug' => 'xanthelasma-removal'],
        ['label' => 'Psoriasis',                'slug' => 'psoriasis-treatment'],
        ['label' => 'Biologicals',              'slug' => 'biologicals'],
        ['label' => 'Fungal Infection',         'slug' => 'fungal-infection-treatment'],
        ['label' => 'Geriatric Dermatology',    'slug' => 'geriatric-dermatology'],
        ['label' => 'Acne',                     'slug' => 'acne-treatment'],
        ['label' => 'Keloid Treatment',         'slug' => 'keloid-treatment-bhubaneswar'],
        ['label' => 'Open Pores',               'slug' => 'open-pores-treatment-bhubaneswar'],
        ['label' => 'Eczema',                   'slug' => 'eczema'],
        ['label' => 'Urticaria',                'slug' => 'urticaria'],
        ['label' => 'Melasma',                  'slug' => 'melasma'],
        ['label' => 'Lichen Planus',            'slug' => 'lichen-planus'],
        ['label' => 'Rosacea',                  'slug' => 'rosacea'],
        ['label' => 'Scabies',                  'slug' => 'scabies'],
        ['label' => 'Skin Allergy',             'slug' => 'skin-allergy'],
        ['label' => 'Skin Infections',          'slug' => 'skin-infections'],
        ['label' => 'Dermatitis',               'slug' => 'dermatitis'],
        ['label' => 'Pediatric Dermatology', 'slug' => 'pediatric-dermatology'],
        ['label' => 'Nail Disorders', 'slug' => 'nail-disorders'],
        ['label' => 'Venereology',              'slug' => 'venereology'],
    ]],
    ['label' => 'Hair', 'href' => '#', 'cols' => 1, 'children' => [
        ['label' => 'Exosomes',                  'slug' => 'exosomes'],
        ['label' => 'PRP in Hair',               'slug' => 'prp-hair-treatment'],
        ['label' => 'Androgenetic Alopecia',     'slug' => 'androgenetic-alopecia'],
        ['label' => 'Alopecia Areata', 'slug' => 'alopecia-areata'],
        ['label' => 'Hair Loss Treatment',       'slug' => 'hair-loss-treatment'],
        ['label' => 'Dandruff Treatment',        'slug' => 'dandruff-treatment'],
        ['label' => 'Hair and Scalp Disorders',  'slug' => 'hair-and-scalp-disorders'],
        ['label' => 'Exosome Mesotherapy',       'slug' => 'exosome-mesotherapy'],
    ]],
    ['label' => 'Laser', 'href' => '#', 'cols' => 2, 'children' => [
        ['label' => 'Laser Birthmark Removal',          'slug' => 'laser-birthmark-removal'],
        ['label' => 'Laser Acne Reduction',             'slug' => 'laser-acne-reduction'],
        ['label' => 'Freckles and Lentigines Removal',  'slug' => 'freckles-lentigines-removal'],
        ['label' => 'Laser Toning',                     'slug' => 'laser-toning'],
        ['label' => 'Laser Carbon Peel',                'slug' => 'laser-carbon-peel'],
        ['label' => 'CO2 Laser',                        'slug' => 'co2-laser'],
        ['label' => 'Laser Hair Removal',               'slug' => 'laser-hair-removal'],
        ['label' => 'Laser Beard Shaping', 'slug' => 'laser-beard-shaping'],
        ['label' => 'Pigmentation Treatment',           'slug' => 'pigmentation-treatment'],
        ['label' => 'Laser Tattoo Removal',             'slug' => 'laser-tattoo-removal'],
    ]],
    ['label' => 'About Us',     'href' => 'about-us'],
    ['label' => 'Results',      'href' => 'results'],
    ['label' => 'Blog',         'href' => 'blog'],
    ['label' => 'Contact',      'href' => 'contact-us'],
];
