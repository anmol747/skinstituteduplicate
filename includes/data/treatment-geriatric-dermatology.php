<?php
/**
 * Geriatric Dermatology page content, taken from the live page theskinstitute.in/our-services/dermatologist-bhubaneswar/geriatic-dermatology/
 * Text is the live wording. The live page has no intro, so the intro is the live Dermatology page's card text for it.
 * The live "Explore Other Treatments" link list is replaced by the related services below. The live page has no FAQ, so
 * the FAQs below are written only from this page's own text. Inline links go only to live pages from the migration sheet.
 */
return [
    'slug' => 'geriatric-dermatology', 'name' => 'Geriatric Dermatology', 'cat' => 'dermatology',
    'image' => 'about-skin.webp',
    'image_alt' => 'Skin care for older adults at The Skinstitute, Bhubaneswar',
    'h1' => 'Geriatric Dermatology',
    'seo_title' => 'Geriatric Dermatology: Skin Care for Older Adults',
    'seo_desc' => 'Explore the unique skin care needs in geriatric dermatology. Learn about common skin conditions in older adults and effective treatment options.',
    'short' => 'The diagnosis, treatment, and management of skin diseases affecting older adults.',
    'lead' => 'The diagnosis, treatment, and management of skin diseases affecting older adults.',
    'facts' => ['For' => 'Older adults', 'Covers' => 'Dryness, itching, growths', 'Approach' => 'Prevention and treatment'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Dry, Itchy Skin', 'Sun Damage and Skin Growths', 'Pressure Ulcers'],
    'not_for' => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'Common problems',
            'h2' => 'Common Skin Problems in the Geriatric Age Group:',
            'items' => [
                ['Skin Dryness', 'Due to alterations in the skin\'s structure and decreased oil production, aging skin typically becomes drier and less elastic. Itching, scaling, and pain may result from this.'],
                ['Wrinkles and Sagging', 'Loss of collagen and elastin fibers in the skin causes it to become thinner, resulting in the formation of wrinkles, fine lines, and sagging skin.'],
                ['Skin Cancer', 'Because of their lifelong cumulative sun exposure, older persons are more susceptible to <a href="/early-skin-cancer-detection">skin cancer</a>, including melanoma, squamous cell carcinoma, and basal cell carcinoma.'],
                ['Actinic Keratosis', 'These are rough, scaly patches on the skin caused by sun damage and are precursors to skin cancer. They are more common in older adults with a history of sun exposure.'],
                ['Seborrheic Keratosis', 'These benign growths manifest on the skin as waxy, wart-like blemishes. They are generally benign but can cause cosmetic bothersomeness, and they become more common as people age.'],
                ['Pruritus (Itching)', 'Itchy skin is a common complaint among older adults and can be caused by various factors, including dry skin, medication side effects, and underlying medical conditions.'],
                ['Pressure Ulcers', 'Pressure ulcers, also referred to as bedsores, are caused by sustained pressure on the skin and typically occur in people who are bedridden or have restricted mobility. They frequently develop over bony prominences, and in order to avoid complications, wound care must be taken carefully.'],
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
            'type' => 'panel',
            'eyebrow' => 'Care',
            'h2' => 'How to Handle Geriatric Skin Problems:',
            'items' => [
                ['Regular Skin Examination', 'Older adults should undergo regular skin examinations by a <a href="/our-services/dermatologist-bhubaneswar/dermoscopy">dermatologist</a> to monitor for any signs of skin cancer or other skin conditions.'],
                ['Sun Protection', 'Encourage the use of sunscreen with a high SPF, protective clothing, and hats to minimize sun damage and reduce the risk of skin cancer.'],
                ['Hydration and Moisturization', 'Maintain skin hydration by using gentle cleansers and moisturizers to alleviate dryness and prevent skin barrier dysfunction.'],
                ['Treatment of Skin Conditions', 'Treatment options for geriatric skin problems may include topical medications, <a href="/our-services/dermatologist-bhubaneswar/phototherapy">phototherapy</a>, <a href="/our-services/dermatosurgery">surgical procedures</a>, or systemic therapies, depending on the specific condition and individual patient needs.'],
                ['Wound Care', 'Proper wound care is essential for managing pressure ulcers and preventing infection. This may involve regular repositioning, cushioning pressure points, and keeping the skin clean and moisturized.'],
                ['Nutrition and Hydration', 'A balanced diet rich in nutrients and adequate hydration are crucial for maintaining skin health and supporting wound healing in older adults.'],
            ],
            'after' => 'Overall, a comprehensive approach that addresses both preventive measures and targeted treatments is essential for managing skin problems in the geriatric population and promoting skin health and quality of life in older adults.',
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Geriatric Dermatology Consultation Today',
            'paras' => [
                '<a href="/contact-us">Contact us</a> to book your appointment and start your transformation today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is geriatric dermatology?', 'It is the diagnosis, treatment and management of skin diseases that affect older adults, such as dryness, itching, wrinkles, sun damage and skin growths.'],
        ['Why does skin get drier with age?', 'Changes in the skin\'s structure and lower oil production make aging skin drier and less elastic, which can lead to itching, scaling and pain.'],
        ['Are older adults at higher risk of skin cancer?', 'Yes. Lifelong sun exposure raises the risk of melanoma, squamous cell carcinoma and basal cell carcinoma, so regular skin checks by a dermatologist are advised.'],
        ['What are actinic keratosis and seborrheic keratosis?', 'Actinic keratoses are rough, scaly patches caused by sun damage that can lead to skin cancer. Seborrheic keratoses are benign, waxy, wart-like growths that become more common with age.'],
        ['What causes itchy skin in older adults?', 'Common causes include dry skin, side effects of medicines and underlying medical conditions.'],
        ['How are pressure ulcers managed?', 'With careful wound care, regular repositioning, cushioning of pressure points and keeping the skin clean and moisturized to prevent infection.'],
    ],
    // Other treatments: live pages from the migration sheet only.
    'related_links' => [
        ['Dermoscopy', 'our-services/dermatologist-bhubaneswar/dermoscopy', 'derm-dermoscopy.webp'],
        ['Psoriasis', 'our-services/dermatologist-bhubaneswar/psoriasis', 'treat-neck.webp'],
        ['Fungal Infection', 'our-services/dermatologist-bhubaneswar/fungal-infection', 'derm-nails.webp'],
    ],
];
