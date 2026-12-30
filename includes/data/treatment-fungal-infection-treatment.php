<?php
/**
 * Fungal Infection page content, taken from the live page theskinstitute.in/our-services/dermatologist-bhubaneswar/fungal-infection/
 * Text is the live wording. The live page has no headings, so simple section headings were added. The live
 * "Explore Other Treatments" link list is replaced by the related services below. The live page has no FAQ, so the
 * FAQs below are written only from this page's own text. Inline links go only to live pages from the migration sheet.
 */
return [
    'slug' => 'fungal-infection-treatment', 'name' => 'Fungal Infection', 'cat' => 'dermatology',
    'image' => 'derm-nails.webp',
    'image_alt' => 'Dermatologist examining fungal infection at The Skinstitute, Bhubaneswar',
    'h1' => 'Fungal Infection',
    'seo_title' => 'Fungal Infection: Symptoms, Causes & Effective Treatments',
    'seo_desc' => 'Discover the symptoms, causes, and treatments for fungal infections. Learn how to prevent these common infections and maintain healthy skin.',
    'short' => 'Fungal infections are caused by fungi, which are organisms found in soil, air, water, plants, and even in the human body.',
    'lead' => 'Fungal infections are caused by fungi, which are organisms found in soil, air, water, plants, and even in the human body. While most fungi are harmless, some can cause infections in humans. These infections can affect various parts of the body, including the skin, nails, hair, mouth, throat, and genitals. Common types of fungal infections include athlete\'s foot, ringworm, candidiasis (yeast infection), and <a href="/our-services/dermatosurgery/nail-surgery">fungal nail infections</a>.',
    'lead2' => 'Fungal infections can occur due to various factors, including weakened immune system, poor hygiene, warm and humid environments, contact with infected individuals or animals, and certain medical conditions such as diabetes or HIV/AIDS.',
    'facts' => ['Affects' => 'Skin, nails, hair and more', 'Diagnosis' => 'Examination and lab tests', 'Treatment' => 'Antifungal medicines'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Ringworm', 'Athlete\'s Foot', 'Fungal Nail Infections'],
    'not_for' => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'text',
            'eyebrow' => 'Symptoms',
            'h2' => 'Symptoms and Diagnosis',
            'paras' => [
                'Symptoms of fungal infections depend on the type and location of the infection but may include itching, redness, swelling, rashes, peeling skin, and discomfort. Diagnosis is usually made based on clinical presentation, <a href="/our-services/dermatologist-bhubaneswar">examination</a>, and sometimes laboratory tests such as fungal cultures or microscopy.',
            ],
        ],
        [
            'type' => 'text',
            'eyebrow' => 'Treatment',
            'h2' => 'Treatment and Prevention',
            'paras' => [
                'Treatment of fungal infections typically involves antifungal medications, which may be topical (applied to the affected area) or systemic (taken orally or intravenously). Good hygiene practices and avoiding contact with contaminated surfaces or individuals can help prevent fungal infections. In some cases, underlying medical conditions contributing to susceptibility to fungal infections may need to be addressed to prevent recurrence.',
            ],
        ],
        [
            'type' => 'reviews',
            'eyebrow' => 'Client reviews',
            'h2' => 'What People Says',
            'widget' => 'https://cdn.trustindex.io/loader.js?39fe88688a196865d726814595d',
            'items' => [],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Fungal Infection Consultation Today',
            'paras' => [
                '<a href="/contact-us">Contact us</a> to book your appointment and start your transformation today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What causes fungal infections?', 'They are caused by fungi found in soil, air, water, plants and even the human body. Most fungi are harmless, but some can cause infections.'],
        ['Which parts of the body can be affected?', 'Fungal infections can affect the skin, nails, hair, mouth, throat and genitals. Common types include athlete\'s foot, ringworm, candidiasis and fungal nail infections.'],
        ['Who is more likely to get a fungal infection?', 'People with a weakened immune system, poor hygiene, exposure to warm and humid conditions, contact with infected people or animals, or conditions such as diabetes or HIV/AIDS.'],
        ['What are the symptoms?', 'Symptoms depend on the type and location, but may include itching, redness, swelling, rashes, peeling skin and discomfort.'],
        ['How are fungal infections diagnosed and treated?', 'Diagnosis is based on examination and sometimes lab tests such as fungal cultures or microscopy. Treatment usually uses antifungal medicines, applied to the skin or taken by mouth.'],
        ['How can I prevent fungal infections from coming back?', 'Good hygiene and avoiding contaminated surfaces or infected people help. In some cases, an underlying medical condition may also need treatment to stop recurrence.'],
    ],
    // Other treatments: live pages from the migration sheet only.
    'related_links' => [
        ['Nail Surgery', 'our-services/dermatosurgery/nail-surgery', 'derm-nails.webp'],
        ['Psoriasis', 'our-services/dermatologist-bhubaneswar/psoriasis', 'treat-neck.webp'],
        ['Dermoscopy', 'our-services/dermatologist-bhubaneswar/dermoscopy', 'derm-dermoscopy.webp'],
    ],
];
