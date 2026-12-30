<?php
/**
 * Wart Treatment page content, taken from the live page theskinstitute.in/our-services/dermatosurgery/wart-treatment/
 * Text is the live wording. Inline links go only to live pages from the migration sheet.
 */
return [
    'slug' => 'wart-removal', 'name' => 'Wart Treatment', 'cat' => 'dermatosurgery',
    'image' => 'services/dermatosurgery/wart-treatment-video.webp',
    'image_alt' => 'Before and after: wart on the finger cleared in 10 days at Skinstitute',
    'h1' => 'Wart Treatment',
    'seo_title' => 'Effective Wart Treatment: Options & Home Remedies',
    'seo_desc' => 'Discover effective wart treatment options, including medical procedures and home remedies. Learn how to remove warts safely and prevent their return.',
    'short' => 'Human papillomavirus (HPV) infections frequently result in warts, which are skin growths that can take on a variety of forms and sizes.',
    'lead' => 'Human papillomavirus (HPV) infections frequently result in warts, which are skin growths that can take on a variety of forms and sizes. Warts are mostly harmless, but they can occasionally be uncomfortable and unattractive. Thankfully, there are a number of treatment alternatives that may be used to get rid of warts and restore healthy, smooth skin. An outline of the various wart treatment modalities is provided below:',
    'facts' => ['Cause' => 'HPV infection', 'Options' => 'Cryo, surgery, laser', 'Sessions' => 'One or several'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Persistent Warts', 'Recurring Warts', 'Numerous Warts'],
    'not_for' => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'faqs' => [
        ['What causes warts?', 'Warts are skin growths caused by human papillomavirus (HPV) infection. They can appear in many shapes and sizes.'],
        ['Are warts harmful?', 'Warts are mostly harmless, but they can be uncomfortable and unattractive, which is why many people choose to have them treated.'],
        ['What treatment options are there for warts?', 'Options include cryotherapy, surgical removal (curettage, excision or electrosurgery), laser therapy and immunotherapy. The choice depends on the wart\'s size and location, your preference and how it responded to earlier treatment.'],
        ['How does cryotherapy work on warts?', 'Liquid nitrogen freezes and destroys the wart tissue, so the wart blisters and falls off. It is usually done in a few sessions spaced a few weeks apart and may cause brief discomfort or blistering.'],
        ['When is surgical removal needed?', 'Surgical removal is used for larger, persistent or recurring warts that do not respond to topical medicines or cryotherapy. It is done in the clinic under local anesthesia.'],
        ['How many laser sessions will I need?', 'Complete removal may need several laser sessions. Some discomfort or temporary skin changes can happen after treatment.'],
        ['What if I have many warts or they keep coming back?', 'Immunotherapy, which boosts the body\'s own immune response against the wart, may be an option for numerous, widespread or treatment-resistant warts.'],
    ],
    'sections' => [
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Treatment options',
            'h2' => 'Procedure:',
            'items' => [
                ['Cryotherapy:', '', [
                    'Warts are frozen using liquid nitrogen or another cryogenic material in a process known as cryotherapy. The wart finally blisters and sloughs off as a result of the freezing action destroying the wart tissue.',
                    'For best effects, cryotherapy is administered in a doctor\'s office at a few weeks\' intervals in numerous treatment sessions.',
                    'Cryotherapy is generally well tolerated, yet it can occasionally result in blistering or transient discomfort at the treatment site.',
                ]],
                ['Surgical Removal:', '', [
                    'Larger, more persistent, or recurring warts that do not respond to topical medications or cryotherapy may need to be <a href="/wart-treatment-bhubaneswar-laser-rf-surgical-removal">surgically removed</a>.',
                    'Curettage (scraping), excision (cutting), and <a href="/our-services/dermatosurgery/radio-frequency-surgery">electrosurgery (burning)</a> are surgical methods for wart eradication.',
                    'Usually carried out in an outpatient or physician\'s office, these treatments include local anesthetic.',
                ]],
                ['Laser Therapy:', '', [
                    'Another alternative for treating severe or resistant warts is <a href="/our-services/lasers">laser therapy</a>, especially for those with sensitive areas or those who would rather not undergo surgery.',
                    'The wart is exposed to laser energy, which breaks down the wart tissue and destroys the blood vessels supplying it.',
                    'Complete wart eradication could necessitate several laser sessions, and following treatment, some discomfort or transient skin changes might happen.',
                ]],
                ['Immunotherapy:', '', [
                    'The goal of immunotherapy is to target and eradicate warts by enhancing the body\'s immunological response.',
                    'Intralesional injections of candida antigen or contact sensitizers such as squaric acid dibutyl ester (SADBE) or diphenylcyclopropenone (DPCP) are common immunotherapy therapies for warts.',
                    'Immunotherapy may be an option for people with numerous or dispersed lesions or for warts that are resistant to treatment.',
                ]],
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
            'type' => 'media',
            'shape' => 'square',
            'video' => 'video/services/wart-treatment.mp4',
            'poster' => 'services/dermatosurgery/wart-treatment-video.webp',
            'h4' => 'Conclusion:',
            'paras' => [
                'The treatment of warts encompasses a variety of approaches, ranging from topical medications and cryotherapy to surgical removal and laser therapy. The choice of treatment depends on factors such as wart size, location, patient preference, and response to previous treatments. By working closely with a <a href="/our-services/dermatologist-bhubaneswar">healthcare provider</a>, individuals affected by warts can explore the available treatment options and develop a personalized plan to effectively eliminate warts and restore clear, healthy skin.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Wart Treatment Appointment Today',
            'paras' => [
                '<a href="/contact-us">Contact us</a> to book your appointment and start your transformation today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    // Other treatments: live pages from the migration sheet only.
    'related_links' => [
        ['Nail Surgery', 'our-services/dermatosurgery/nail-surgery', 'derm-nails.webp'],
        ['Radio Frequency Surgery', 'our-services/dermatosurgery/radio-frequency-surgery', 'services/dermatosurgery/radio-frequency-surgery.webp'],
        ['Mole Surgery', 'our-services/dermatosurgery/mole-surgery', 'services/dermatosurgery/mole-surgery.webp'],
    ],
];
