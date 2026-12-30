<?php
/**
 * Pigmentation Treatment page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * pigmentation treatment, laser treatment for pigmentation, laser pigmentation treatment, hyperpigmentation treatment,
 * dark spots removal, pigmentation treatment near me.
 * Umbrella page for pigmentation and dark spots. Melasma has its own page and stays out of the title and H2s.
 * The before and after photos are the clinic's own results. Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'pigmentation-treatment', 'name' => 'Pigmentation Treatment', 'cat' => 'lasers',
    'image' => 'step-treat.webp',
    'image_alt' => 'Laser treatment for pigmentation at The Skinstitute, Bhubaneswar',
    'h1' => 'Pigmentation Treatment in Bhubaneswar',
    'seo_title' => 'Pigmentation Treatment in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Dark spots, sun spots or marks after acne? Get pigmentation treatment with peels and laser from a dermatologist in Bhubaneswar. Book your visit today.',
    'short' => 'Fade dark spots and uneven skin tone with peels, laser and expert care.',
    'lead'  => 'Pigmentation shows up as dark spots, patches or uneven tone on the face and body. It can come from the sun, from acne and injuries, from ageing or from hormones. At Skinstitute, we offer pigmentation treatment in Bhubaneswar that matches the treatment to the type of pigment, using prescription creams, <a href="/our-services/asthetics/chemical-peeling">chemical peels</a> and laser treatment for pigmentation when it is the right fit.',
    'lead2' => 'Indian skin needs extra care, because aggressive treatment can leave new marks behind. <a href="/about-us">Dr. Kumar Abhishek</a> examines your skin, identifies the type of pigmentation and plans treatment that fades dark spots safely.',
    'facts' => ['Specialist' => 'Dermatologist', 'Treatment' => 'Creams, peels and laser', 'Key to results' => 'Daily sun protection'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Dark Spots and Sun Spots', 'Marks After Acne', 'Uneven Skin Tone'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Pigmentation treatment',
            'h2' => 'What Is Hyperpigmentation?',
            'paras' => [
                'Hyperpigmentation happens when the skin makes extra melanin in some areas, which makes them darker than the skin around them. In most cases it is harmless, but it can affect how you feel about your skin.',
                'There are many types of pigmentation, and each one responds to different treatment. That is why the first step is always to find out which type you have. To learn more, read our guide on <a href="/pigmentation-on-face-causes-types-dermatologist-treatments">pigmentation on the face</a>.',
            ],
            'list_title' => 'Common Types Of Pigmentation:',
            'items' => [
                ['Marks After Acne Or Injury', 'Dark spots left behind after pimples, cuts, burns or rashes heal.'],
                ['Sun Spots', 'Brown spots on the face, hands and arms after years of sun exposure. See <a href="/our-services/lasers/freckles-and-lentigenes-removal">freckles and lentigines removal</a>.'],
                ['Freckles', 'Small, flat brown spots that darken in the sun.'],
                ['Uneven Skin Tone', 'Patchy darkening and dullness across the face.'],
                ['Melasma', 'Brown patches on the cheeks and forehead, often linked to hormones. See <a href="/our-services/dermatologist-bhubaneswar/melasma">melasma treatment</a>.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Pigmentation Treatment In Bhubaneswar?',
            'paras' => [
                'Dark spots fade best with the right treatment for the right type of pigment. Here is how we make sure of that.',
            ],
            'items' => [
                ['Diagnosis By Pigment Type', 'Each type of pigmentation is identified before treatment, often with the help of <a href="/our-services/dermatologist-bhubaneswar/dermoscopy">dermoscopy</a>.'],
                ['Laser Options', 'Laser toning and Q-switched laser treatment are available for suitable types of pigmentation.'],
                ['Chemical Peels', 'Medical-grade peels help fade surface pigment and brighten the skin.'],
                ['Safe For Indian Skin', 'Settings and strengths are chosen to reduce the risk of irritation and new marks.'],
                ['A Complete Plan', 'Creams, procedures and sun care are combined for better and longer-lasting results.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'clinic-device.webp',
            'image_alt' => 'Laser machine used for pigmentation treatment at Skinstitute, Bhubaneswar',
            'eyebrow' => 'Step by step',
            'h2' => 'Pigmentation Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Pigmentation treatment is planned in stages. This is how your care usually moves:',
            ],
            'items' => [
                ['Skin Assessment', 'We look at the type, depth and cause of your pigmentation and at your skin type.'],
                ['Sun Protection And Creams', 'Daily sunscreen and prescription creams start first, to prepare the skin and slow pigment production.'],
                ['In-Clinic Procedures', 'Chemical peels or laser sessions are added, based on the type of pigmentation.'],
                ['Review Between Sessions', 'Your skin is checked before each session and the plan is adjusted as it responds.'],
                ['Maintenance', 'A simple routine helps keep new spots from forming.'],
            ],
            'after' => 'Pigmentation fades gradually. Most people see visible improvement over a course of treatment, and sun protection protects the results.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'Who it suits',
            'h2' => 'Who Can Benefit From Pigmentation Treatment?',
            'paras' => [
                'Pigmentation treatment can help people with many kinds of dark spots and uneven tone:',
            ],
            'items' => [
                ['People With Acne Marks', 'Dark marks that stay long after the pimples have healed.'],
                ['People With Sun Damage', 'Spots and uneven tone from years spent outdoors.'],
                ['People With Dull, Uneven Skin', 'Patchy tone that makeup no longer hides.'],
                ['People With Marks After Rashes', 'Dark marks left after eczema, lichen planus or other skin conditions.'],
                ['Anyone Unsure Of Their Pigment Type', 'A dermatologist’s check helps you avoid treatments that make things worse.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Laser Vs. Chemical Peel For Pigmentation: What’s The Difference?',
            'paras' => [
                'Both are effective, and many plans use them together. Here is how they compare. For more detail, read our <a href="/laser-treatment-bhubaneswar-acne-pigmentation-scars-guide">guide to laser treatment for acne, pigmentation and scars</a>.',
            ],
            'head' => [
                'Feature',
                'Chemical Peel',
                'Laser Treatment',
            ],
            'rows' => [
                ['How It Works', 'Removes pigmented surface skin cells', 'Targets pigment with light energy'],
                ['Best For', 'Surface pigmentation, acne marks and dull skin', 'Sun spots, freckles and selected deeper pigment'],
                ['Sessions', 'A course of sessions spaced weeks apart', 'A course of sessions spaced weeks apart'],
                ['Downtime', 'Mild peeling for a few days', 'Usually little, with mild redness for a short time'],
                ['Combined Use', 'Often combined with creams and laser', 'Often combined with creams and peels'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How often',
            'h2' => 'How Many Sessions Are Needed For Pigmentation?',
            'paras' => [
                'The number of sessions depends on the type and depth of the pigment. These are the usual stages:',
            ],
            'items' => [
                ['Creams And Sun Care', 'Used every day from the first visit.', 'Every day'],
                ['Peel Or Laser Course', 'Sessions spaced a few weeks apart, as your doctor advises.', 'A course of sessions'],
                ['Maintenance', 'Occasional sessions to keep pigmentation from returning.', 'As needed'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Causes',
            'h2' => 'What Causes Pigmentation And Dark Spots?',
            'paras' => [
                'Knowing the cause helps choose the treatment and prevent new spots:',
            ],
            'items' => [
                ['Sun Exposure:', 'UV rays are the most common cause of dark spots and uneven tone.'],
                ['Acne And Skin Injury:', 'Inflammation leaves dark marks, especially on Indian skin.'],
                ['Hormones:', 'Pregnancy and hormonal medicines can trigger patches.'],
                ['Ageing:', 'Sun spots become more common with age.'],
                ['Friction And Health Conditions:', 'Darkening of the neck, underarms or around the eyes can be linked to friction, weight or other health conditions. See <a href="/our-services/asthetics/dark-circle-treatment">dark circle treatment</a>.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Pigmentation Treatment Options At Skinstitute',
            'paras' => [
                'Your plan combines these options, depending on the type of pigmentation:',
            ],
            'items' => [
                ['Sunscreen And Skincare:', 'A daily broad-spectrum sunscreen and a routine suited to your skin.'],
                ['Prescription Creams:', 'Creams that fade dark spots and even out skin tone.'],
                ['Chemical Peels:', 'Peels that remove pigmented cells and brighten the skin.'],
                ['Laser Toning:', 'Gentle laser sessions for uneven tone. See <a href="/our-services/lasers/laser-toning">laser toning</a>.'],
                ['Q-Switched Laser:', 'Targeted laser treatment for spots such as freckles and lentigines.'],
            ],
        ],
        [
            'type' => 'gallery',
            'eyebrow' => 'Results',
            'h2' => 'Before & After Results',
            'items' => [
                ['results/acne-pigmentation-before-after.webp', 'Acne marks and pigmentation before and after treatment at The Skinstitute, Bhubaneswar'],
                ['results/lentigines-q-switched-before-after.webp', 'Lentigines before and after Q-switched laser at The Skinstitute, Bhubaneswar'],
            ],
        ],
        [
            'type' => 'media',
            'image' => 'blog-spf.webp',
            'image_alt' => 'Sunscreen to protect results after pigmentation treatment',
            'h4' => 'In Summary',
            'paras' => [
                'Pigmentation is common, especially in a sunny climate, but it responds well to the right treatment. A dermatologist-led plan that identifies your pigment type and combines creams, peels and laser treatment gives the best and safest results. Results differ for each person, and daily sun protection is what keeps them.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Pigmentation Consultation Today',
            'paras' => [
                'If dark spots or uneven tone have not responded to creams and home remedies, it is time for a dermatologist’s plan. At Skinstitute, Dr. Kumar Abhishek will identify your type of pigmentation and recommend the safest way to fade it.',
                'Book your pigmentation consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is the best pigmentation treatment?', 'It depends on the type of pigmentation. Most plans combine sunscreen, prescription creams and in-clinic treatments such as chemical peels or laser.'],
        ['Is laser treatment for pigmentation safe for Indian skin?', 'Yes, when the right laser and settings are chosen by an experienced dermatologist. Careful planning reduces the risk of irritation and new marks.'],
        ['How many sessions of laser pigmentation treatment are needed?', 'Most people need a course of sessions. The number depends on the type and depth of the pigmentation and on how your skin responds.'],
        ['What is hyperpigmentation treatment?', 'Hyperpigmentation treatment aims to fade dark areas and prevent new ones, using creams, peels, laser and sun protection.'],
        ['Can dark spots be removed permanently?', 'Many dark spots can be cleared, but new ones can form with sun exposure, so ongoing sun protection is important.'],
        ['Does pigmentation come back after treatment?', 'It can return if the skin is exposed to the sun without protection or if the trigger continues. Maintenance helps prevent this.'],
        ['Where can I find pigmentation treatment near me?', 'Skinstitute in Bhubaneswar offers dermatologist-led pigmentation treatment with peels and laser under Dr. Kumar Abhishek.'],
    ],
    'related_links' => [
        ['Melasma', 'our-services/dermatologist-bhubaneswar/melasma', 'treat-calm.webp', 'dermatology'],
        ['Laser Toning', 'our-services/lasers/laser-toning', 'services/lasers/laser-toning.webp'],
        ['Freckles and Lentigenes Removal', 'our-services/lasers/freckles-and-lentigenes-removal', 'treat-complexion.webp'],
    ],
];
