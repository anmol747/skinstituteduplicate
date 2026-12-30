<?php
/**
 * Dermatitis page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * contact dermatitis treatment, contact dermatitis, dermatitis treatment, dermatitis.
 * Contact dermatitis is the main term. Atopic dermatitis is on the Eczema page and seborrheic dermatitis on the Dandruff page,
 * and this page links to both. Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'dermatitis', 'name' => 'Dermatitis', 'cat' => 'dermatology',
    'image' => 'blog-aftercare.webp',
    'image_alt' => 'Gentle skincare for contact dermatitis at The Skinstitute, Bhubaneswar',
    'h1' => 'Dermatitis Treatment in Bhubaneswar',
    'seo_title' => 'Contact Dermatitis Treatment in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Rash from jewellery, hair dye, cosmetics or chemicals? Get contact dermatitis treatment from a dermatologist in Bhubaneswar. Book your visit today.',
    'short' => 'Find the trigger behind your rash and heal irritated skin.',
    'lead'  => 'Dermatitis means inflammation of the skin. One of its most common forms is contact dermatitis, a red, itchy rash that appears where the skin has touched something that irritates it or causes an allergy. Jewellery, hair dye, cosmetics, detergents, rubber gloves, cement and plants are frequent culprits. At Skinstitute, we offer contact dermatitis treatment in Bhubaneswar that heals the rash and finds the trigger behind it.',
    'lead2' => 'Treating the rash is only half the job. <a href="/about-us">Dr. Kumar Abhishek</a> looks at the pattern of the rash and your daily exposures, and may suggest patch testing, so that you know exactly what to avoid.',
    'facts' => ['Specialist' => 'Dermatologist', 'Main type' => 'Contact dermatitis', 'Care' => 'Trigger avoidance and creams'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Rash From Jewellery or Cosmetics', 'Hand Dermatitis', 'Reactions to Hair Dye'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Dermatitis treatment',
            'h2' => 'What Is Contact Dermatitis?',
            'paras' => [
                'Contact dermatitis is a skin reaction caused by direct contact with a substance. There are two main types. Irritant contact dermatitis happens when a harsh substance damages the skin, as with repeated washing or detergents. Allergic contact dermatitis happens when the immune system becomes sensitive to a substance, such as nickel or hair dye, and reacts every time the skin meets it.',
                'Contact dermatitis is not contagious. Once the trigger is avoided and the skin is treated, it usually settles well.',
            ],
            'list_title' => 'Common Signs Of Contact Dermatitis:',
            'items' => [
                ['Red, Itchy Rash', 'Often with a clear shape that matches where the trigger touched the skin.'],
                ['Burning Or Stinging', 'Common in irritant reactions.'],
                ['Blisters And Oozing', 'Seen in stronger allergic reactions.'],
                ['Dry, Cracked Skin', 'Especially on the hands after repeated exposure.'],
                ['Swelling', 'Around the eyes or face after cosmetics or hair dye.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Dermatitis Treatment In Bhubaneswar?',
            'paras' => [
                'Contact dermatitis keeps coming back until its cause is found. That is where we focus.',
            ],
            'items' => [
                ['Finding The Trigger', 'We review your jewellery, cosmetics, hair products, work and hobbies to find the likely cause.'],
                ['Patch Testing When Needed', 'Patch testing may be advised to confirm an allergy to specific substances.'],
                ['Healing Damaged Skin', 'Prescription creams and barrier repair help the skin recover quickly.'],
                ['Work-Related Advice', 'Practical protection for people whose jobs involve water, chemicals or cement.'],
                ['Safe Product Guidance', 'You get advice on alternatives that do not contain your trigger.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'blog-notes.webp',
            'image_alt' => 'Notes on products used, to find the trigger of contact dermatitis',
            'eyebrow' => 'Step by step',
            'h2' => 'Dermatitis Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Treating contact dermatitis means calming the skin and finding what set it off. This is how your care usually moves:',
            ],
            'items' => [
                ['Exposure History', 'We ask about your work, hobbies, jewellery, cosmetics, hair dye, detergents and anything new you have started using.'],
                ['Rash Examination', 'The location and shape of the rash often reveal the trigger, such as an earlobe rash from earrings or a waistline rash from a belt buckle.'],
                ['Patch Testing If Needed', 'Patch testing, in which small amounts of common allergens are placed on the back, may be advised to confirm an allergy.'],
                ['Calming The Skin', 'Anti-inflammatory creams, moisturisers and, for severe rashes, short courses of tablets are used.'],
                ['Avoidance And Protection', 'You get a plan to avoid the trigger, protect your hands and choose safer products.'],
            ],
            'after' => 'Once the trigger is avoided, most rashes settle well. Meeting the trigger again can bring the rash back, so the avoidance plan is the key to lasting results.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'Who gets it',
            'h2' => 'Who Commonly Gets Contact Dermatitis?',
            'paras' => [
                'Anyone can get contact dermatitis, but it is especially common in these groups:',
            ],
            'items' => [
                ['Homemakers', 'Frequent contact with water, detergents and cleaning products often affects the hands.'],
                ['Construction Workers', 'Cement contains chromate, a common cause of allergic hand dermatitis.'],
                ['Healthcare And Beauty Workers', 'Gloves, disinfectants, hair dyes and cosmetics are frequent triggers.'],
                ['People Who Dye Their Hair', 'Hair dye allergy can cause swelling of the scalp, face and eyelids.'],
                ['Farmers And Gardeners', 'Plants such as parthenium weed can cause dermatitis on exposed skin.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Irritant Vs. Allergic Contact Dermatitis: What’s The Difference?',
            'paras' => [
                'The word dermatitis is also used for other conditions. Atopic dermatitis is covered on our <a href="/our-services/dermatologist-bhubaneswar/eczema">eczema treatment</a> page and seborrheic dermatitis on our <a href="/our-services/trichology-bhubaneswar/dandruff-treatment">dandruff treatment</a> page. Here is how the two types of contact dermatitis compare:',
            ],
            'head' => [
                'Feature',
                'Irritant Contact Dermatitis',
                'Allergic Contact Dermatitis',
            ],
            'rows' => [
                ['Cause', 'Direct damage from a harsh substance', 'An immune reaction to a specific substance'],
                ['Who Gets It', 'Anyone with enough exposure', 'Only people who have become sensitive'],
                ['Onset', 'Soon after exposure', 'Often a day or two after contact'],
                ['Common Triggers', 'Water, soaps, detergents and solvents', 'Nickel, hair dye, fragrances, rubber and cement'],
                ['Testing', 'Diagnosed from the history', 'Patch testing can confirm the allergen'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How long',
            'h2' => 'How Long Does Dermatitis Treatment Take?',
            'paras' => [
                'Healing depends on how quickly the trigger is found and avoided. These are the usual stages:',
            ],
            'items' => [
                ['Rash Control', 'Creams and medicines to settle the active rash.', 'First few weeks'],
                ['Skin Repair', 'Moisturisers and protection while the skin barrier recovers.', 'Several weeks'],
                ['Avoidance', 'Long-term avoidance of the confirmed trigger.', 'Ongoing'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Triggers',
            'h2' => 'Common Causes Of Contact Dermatitis',
            'paras' => [
                'These are the triggers we see most often in daily life and at work:',
            ],
            'items' => [
                ['Nickel:', 'Found in imitation jewellery, watch backs, belt buckles and jeans buttons.'],
                ['Hair Dye:', 'Ingredients in dark hair dyes are a common cause of severe reactions.'],
                ['Fragrances And Cosmetics:', 'Perfumes, creams, kumkum and bindi adhesives can trigger an allergy.'],
                ['Detergents And Soaps:', 'Frequent washing strips the skin and causes irritant dermatitis.'],
                ['Rubber And Chemicals:', 'Rubber gloves, cement and industrial chemicals are common at work.'],
                ['Plants:', 'Some plants, especially parthenium weed, cause dermatitis on exposed skin.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Dermatitis Treatment Options At Skinstitute',
            'paras' => [
                'Your plan combines these options according to the severity of the rash:',
            ],
            'items' => [
                ['Trigger Identification:', 'History, examination and, where needed, patch testing.'],
                ['Anti-Inflammatory Creams:', 'Prescription creams to settle the rash quickly.'],
                ['Barrier Repair:', 'Moisturisers and barrier creams that help the skin recover.'],
                ['Oral Medicines:', 'Short courses for severe or widespread reactions, and antihistamines for the itch.'],
                ['Protection Plan:', 'Gloves, safer products and changes at work to prevent the next flare.'],
            ],
        ],
        [
            'type' => 'media',
            'image' => 'treat-neck.webp',
            'image_alt' => 'Contact dermatitis care at Skinstitute, Bhubaneswar',
            'h4' => 'In Summary',
            'paras' => [
                'Contact dermatitis can be stubborn when its cause stays hidden in your daily routine. Finding and avoiding the trigger is the most effective treatment. A dermatologist can calm your skin quickly and help you identify what to stay away from, so that the rash does not keep coming back.',
                'If your rash comes with widespread itching or welts, also read about <a href="/our-services/dermatologist-bhubaneswar/skin-allergy">skin allergy treatment</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Dermatitis Consultation Today',
            'paras' => [
                'If a rash keeps returning on your hands, face or wherever products touch your skin, it is time to find the cause. At Skinstitute, Dr. Kumar Abhishek will examine the rash, look for the trigger and help your skin heal.',
                'Book your dermatitis consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is contact dermatitis?', 'It is an itchy rash caused by something that touches the skin, either because it irritates the skin or because you are allergic to it.'],
        ['What is the best contact dermatitis treatment?', 'Avoiding the trigger is the most important step. Prescription creams, moisturisers and sometimes tablets help the skin heal.'],
        ['How long does contact dermatitis last?', 'With treatment and avoidance of the trigger, most rashes settle within a few weeks.'],
        ['Is dermatitis the same as eczema?', 'The words are often used together. Atopic dermatitis is a type of eczema, while contact dermatitis is caused by something touching the skin.'],
        ['Can hair dye cause dermatitis?', 'Yes. Hair dye is a common cause of allergic contact dermatitis and can cause severe swelling of the scalp and face.'],
        ['What is a patch test?', 'A patch test checks for allergy to common substances. Small amounts are placed on the back under patches, and the skin is checked over the next few days.'],
        ['Is contact dermatitis contagious?', 'No. It cannot spread from one person to another.'],
    ],
    'related_links' => [
        ['Eczema', 'our-services/dermatologist-bhubaneswar/eczema', 'home/offer-dermatology.webp'],
        ['Skin Allergy', 'our-services/dermatologist-bhubaneswar/skin-allergy', 'about-skin.webp'],
        ['Dandruff Treatment', 'our-services/trichology-bhubaneswar/dandruff-treatment', 'hair-scalp-exam.webp', 'trichology'],
    ],
];
