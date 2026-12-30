<?php
/**
 * Biologicals page content, taken from the live page theskinstitute.in/our-services/dermatologist-bhubaneswar/biologicals/
 * NOTE: the live page body is the acne text (the live Dermatology page card says the same). It is kept as live.
 * The clinic's own "severe psoriasis treated with biologics" photo is added with the sentence on biologics from the
 * live Psoriasis page. The live page has no FAQ, so the FAQs below are written only from that text.
 * Inline links go only to live pages from the migration sheet.
 */
return [
    'slug' => 'biologicals', 'name' => 'Biologicals', 'cat' => 'dermatology',
    'image' => 'clinic-consult-room.webp',
    'image_alt' => 'Consultation room at The Skinstitute, Bhubaneswar',
    'h1' => 'Biologicals',
    'seo_title' => 'Exploring Biologicals: Types, Uses, and Benefits',
    'seo_desc' => 'Discover the world of biologicals, including their types, applications, and health benefits. Learn how they play a crucial role in modern medicine.',
    'short' => 'Advanced injectable treatment used by the clinic for moderate to severe psoriasis.',
    'lead' => 'Usually affecting the face, neck, chest, shoulders, and back, <a href="/our-services/dermatologist-bhubaneswar/acne">acne</a> is a widespread skin disorder marked by the growth of pimples, blackheads, whiteheads, cysts, or nodules on the skin.',
    'facts' => ['Used for' => 'Moderate to severe psoriasis', 'Given as' => 'Injectable medicine', 'Plan' => 'Dermatologist-led'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Severe Psoriasis', 'Psoriasis Not Helped by Creams', 'Psoriasis Not Helped by Light Therapy'],
    'not_for' => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'media',
            'shape' => 'square',
            'reverse' => true,
            'image' => 'results/psoriasis-biologics-before-after.webp',
            'image_alt' => 'Before and after: severe psoriasis treated with biologics at Skinstitute',
            'h2' => 'Biologics for Psoriasis',
            'paras' => [
                'Oral or injectable drugs such as methotrexate, cyclosporine, retinoids, or biologics may be recommended to suppress the immune system and reduce inflammation in moderate to severe instances of <a href="/our-services/dermatologist-bhubaneswar/psoriasis">psoriasis</a> that do not respond to topical therapies or light therapy.',
            ],
        ],
        [
            'type' => 'text',
            'eyebrow' => 'Causes',
            'h2' => 'Reasons:',
            'paras' => [
                'The main cause of acne is the skin\'s sebaceous glands\' excessive production of sebum, which can clog pores with germs and dead skin cells. Hormonal fluctuations can cause an increase in sebum production, especially during menstruation, puberty, or pregnancy. Genetics, specific drugs, and nutritional considerations are additional factors.',
            ],
        ],
        [
            'type' => 'text',
            'eyebrow' => 'Who it affects',
            'h2' => 'Who can get it:',
            'paras' => [
                'Acne affects people of all ages, but it\'s most common during adolescence and early adulthood due to hormonal fluctuations. However, it can persist into adulthood and occasionally develop in older adults. Factors such as genetics, hormonal fluctuations, and lifestyle habits can influence an individual\'s susceptibility to acne.',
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
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Treatment options',
            'h2' => 'Common treatment options:',
            'items' => [
                ['Topical therapies:', 'By unclogging pores, lowering inflammation, and eliminating bacteria, over-the-counter or prescription topical treatments containing chemicals like salicylic acid, retinoids, benzoyl peroxide, or antibiotics can help decrease acne.'],
                ['Oral drugs:', 'To target acne-causing bacteria, manage hormone levels, or reduce oil production, doctors may give oral medications such as antibiotics, hormonal therapy (such as female birth control pills), or isotretinoin (Accutane) in situations of moderate to severe acne.'],
                ['Procedures:', 'Dermatological procedures such as <a href="/our-services/asthetics/chemical-peeling">chemical peels</a>, microdermabrasion, <a href="/our-services/lasers/laser-acne-reduction">laser therapy</a>, or photodynamic therapy may be recommended'],
                ['Lifestyle changes:', 'Acne can also be controlled by implementing a skincare regimen that includes mild washing and moisturizing, steering clear of harsh products and excessive scrubbing, and upholding a balanced diet and way of life.'],
            ],
        ],
        [
            'type' => 'media',
            'shape' => 'square',
            'image' => 'services/dermatologist/psoriasis-biologics.webp',
            'image_alt' => 'Psoriasis plaques on the arm: consult our dermatologist to know about biologics in psoriasis',
            'paras' => [
                'Treatment effectiveness can vary depending on the type and severity of acne, so it\'s essential to consult a <a href="/our-services/dermatologist-bhubaneswar">dermatologist</a> for personalized advice and treatment recommendations.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Biologicals Consultation Today',
            'paras' => [
                '<a href="/contact-us">Contact us</a> to book your appointment and start your transformation today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['When are biologics used for psoriasis?', 'Biologics may be recommended for moderate to severe psoriasis that does not respond to topical therapies or light therapy, to calm the immune system and reduce inflammation.'],
        ['Are biologics the only systemic option?', 'No. Other oral or injectable medicines such as methotrexate, cyclosporine and retinoids may also be used, depending on your condition.'],
        ['How do I know if biologics are right for me?', 'Consult our dermatologist, who will review your condition and earlier treatments before recommending a plan.'],
        ['What causes acne?', 'The main cause is extra sebum from the skin\'s oil glands, which clogs pores with germs and dead skin cells. Hormonal changes, genetics, some medicines and diet can add to it.'],
        ['Who can get acne?', 'Acne can affect people of all ages. It is most common in the teenage years and early adulthood, but it can continue into adulthood and sometimes appear in older adults.'],
        ['How is acne treated?', 'Treatment can include topical therapies, oral medicines, procedures such as chemical peels or laser therapy, and a gentle skincare routine with a balanced lifestyle.'],
    ],
    // Other treatments: live pages from the migration sheet only.
    'related_links' => [
        ['Psoriasis', 'our-services/dermatologist-bhubaneswar/psoriasis', 'treat-neck.webp'],
        ['Acne Treatment', 'our-services/dermatologist-bhubaneswar/acne', 'services/dermatologist/acne.webp'],
        ['Phototherapy', 'our-services/dermatologist-bhubaneswar/phototherapy', 'derm-phototherapy.webp'],
    ],
];
