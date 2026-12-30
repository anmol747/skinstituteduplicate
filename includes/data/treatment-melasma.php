<?php
/**
 * Melasma page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * melasma treatment, melasma, best treatment for melasma, melasma laser treatment, melasma treatment near me, melasma doctor near me.
 * Melasma only. Other pigmentation is on the Pigmentation Treatment page. The before and after photo is the clinic's own result.
 * Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'melasma', 'name' => 'Melasma', 'cat' => 'dermatology',
    'image' => 'treat-calm.webp',
    'image_alt' => 'Close view of facial skin for melasma treatment at The Skinstitute, Bhubaneswar',
    'h1' => 'Melasma Treatment in Bhubaneswar',
    'seo_title' => 'Melasma Treatment in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Brown patches on the cheeks or forehead? Get dermatologist-led melasma treatment with creams, peels and laser in Bhubaneswar. Book your visit today.',
    'short' => 'Fade stubborn brown patches and keep them from coming back.',
    'lead'  => 'Melasma shows up as brown or greyish patches on the cheeks, forehead, nose or upper lip. It is very common in Indian skin and often appears after pregnancy, with hormonal changes or after years of sun exposure. At Skinstitute, we offer melasma treatment in Bhubaneswar that combines medical creams, <a href="/our-services/asthetics/chemical-peeling">chemical peels</a> and laser options with strict sun care.',
    'lead2' => 'Melasma needs patience and the right plan. <a href="/about-us">Dr. Kumar Abhishek</a> examines your skin, often with <a href="/our-services/dermatologist-bhubaneswar/dermoscopy">dermoscopy</a>, to judge how deep the pigment sits before choosing treatment. The aim is visible fading and a routine that keeps the patches from returning.',
    'facts' => ['Specialist' => 'Dermatologist', 'Treatment' => 'Creams, peels and laser', 'Key to results' => 'Daily sun protection'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Brown Patches on the Cheeks', 'Pigmentation After Pregnancy', 'Melasma That Keeps Returning'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Melasma treatment',
            'h2' => 'What Is Melasma And Why Does It Happen?',
            'paras' => [
                'Melasma is a pigment disorder in which the skin makes too much melanin in certain areas. The patches are usually on both sides of the face and have clear edges. It is not harmful and not contagious, but it can affect confidence because it sits right in the middle of the face.',
                'Melasma is more common in women and in people with medium to darker skin tones. It fades slowly with treatment and can return with sun exposure or hormonal changes, which is why maintenance matters.',
            ],
            'list_title' => 'Where Melasma Usually Appears:',
            'items' => [
                ['Cheeks', 'The most common site, often as large patches on both cheeks.'],
                ['Forehead', 'Patches may spread across the forehead and temples.'],
                ['Bridge Of The Nose', 'A band of pigment over the nose is a common pattern.'],
                ['Upper Lip', 'Often mistaken for a shadow or for facial hair.'],
                ['Jawline And Forearms', 'Less common sites, usually in people with heavy sun exposure.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Melasma Treatment In Bhubaneswar?',
            'paras' => [
                'Melasma is easy to make worse with the wrong products or aggressive procedures. Careful dermatology makes the difference.',
            ],
            'items' => [
                ['Dermatologist Diagnosis', 'Dr. Kumar Abhishek confirms that the patches are melasma and not another type of pigmentation, because that changes the treatment.'],
                ['Combination Approach', 'Creams, peels and laser are combined in a planned way rather than tried one after another at random.'],
                ['Safe For Indian Skin', 'Strengths and settings are chosen carefully to avoid irritation, which can darken melasma further.'],
                ['Laser Options', 'Gentle <a href="/our-services/lasers/laser-toning">laser toning</a> may be added for suitable patients as part of the plan.'],
                ['Maintenance Plan', 'You leave with a sun protection and skincare routine that protects your results.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'blog-spf.webp',
            'image_alt' => 'Sunscreen and sun hat for melasma care',
            'eyebrow' => 'Step by step',
            'h2' => 'Melasma Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Melasma treatment works in stages. This is how a typical plan moves forward:',
            ],
            'items' => [
                ['Skin Assessment', 'We look at the pattern and depth of the pigment, your skin type, the products you use and possible hormonal triggers.'],
                ['Sun Protection First', 'A broad-spectrum sunscreen used every day, indoors and outdoors, is the base of every melasma plan.'],
                ['Prescription Creams', 'Depigmenting creams are prescribed to slow pigment production and fade the patches gradually.'],
                ['Peels Or Laser Sessions', 'Once the skin is ready, chemical peels or laser toning may be added to speed up fading.'],
                ['Maintenance', 'A long-term routine and occasional sessions help keep melasma from returning.'],
            ],
            'after' => 'Melasma fades slowly, and improvement usually shows over a few months of regular treatment. Keeping up sun protection is what protects the result.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'Who it suits',
            'h2' => 'Who Needs Melasma Treatment?',
            'paras' => [
                'Melasma can affect anyone, but these situations are especially common:',
            ],
            'items' => [
                ['Women After Pregnancy', 'Melasma that appears during pregnancy does not always fade on its own afterwards.'],
                ['Women On Hormonal Medicines', 'Birth control pills and other hormonal treatments can trigger patches in some women.'],
                ['People With Heavy Sun Exposure', 'Long hours outdoors, travel and driving can deepen pigment on the face.'],
                ['People Who Tried Home Remedies', 'Lemon, bleach and harsh scrubs often irritate the skin and make melasma darker.'],
                ['Anyone With Recurring Patches', 'If melasma keeps coming back after treatment, a proper maintenance plan is needed.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Melasma Vs. Other Pigmentation: What’s The Difference?',
            'paras' => [
                'Not every dark patch is melasma. For freckles, sun spots and marks left after acne, see our page on <a href="/our-services/lasers/pigmentation-treatment">pigmentation treatment</a>.',
            ],
            'head' => [
                'Feature',
                'Other Pigmentation',
                'Melasma',
            ],
            'rows' => [
                ['Appearance', 'Small spots or marks of different sizes', 'Larger patches with clear edges, often on both cheeks'],
                ['Main Triggers', 'Sun, acne, injury or ageing', 'Sun, visible light, heat and hormones'],
                ['Common In', 'All skin types and ages', 'Women and people with medium to darker skin'],
                ['Response To Treatment', 'Often clears well with peels or laser', 'Fades slowly and needs a combined plan'],
                ['Chance Of Return', 'Lower once treated', 'Can return, so maintenance is important'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How often',
            'h2' => 'How Often Are Melasma Sessions Needed?',
            'paras' => [
                'Your plan depends on how deep and how long-standing the melasma is. These are the usual stages:',
            ],
            'items' => [
                ['Creams And Sun Care', 'Daily use from the first visit and through the whole treatment.', 'Every day'],
                ['Peel Or Laser Sessions', 'Added as a course, with gaps between sessions as the doctor advises.', 'As planned'],
                ['Maintenance Visits', 'Check-ups to keep the pigment under control, especially before summer.', 'Every few months'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Causes',
            'h2' => 'What Causes Melasma?',
            'paras' => [
                'Melasma has more than one cause, and most people have a mix of the factors below:',
            ],
            'items' => [
                ['Sun And Visible Light:', 'UV rays and even bright visible light stimulate pigment cells and darken the patches.'],
                ['Hormones:', 'Pregnancy, birth control pills and hormonal treatments are common triggers.'],
                ['Heat:', 'Kitchen heat, hot weather and long hours near heat sources can worsen melasma.'],
                ['Genetics:', 'Melasma often runs in families.'],
                ['Irritating Products:', 'Harsh cosmetics, scrubs and fairness creams used without advice can inflame the skin and deepen the pigment.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Melasma Treatment Options At Skinstitute',
            'paras' => [
                'The right combination depends on your skin, so treatment is always personalised:',
            ],
            'items' => [
                ['Sunscreen And Sun Care:', 'A daily broad-spectrum sunscreen, reapplied through the day, with shade and a hat outdoors.'],
                ['Depigmenting Creams:', 'Prescription creams that reduce pigment production and gently fade the patches.'],
                ['Oral Medicines:', 'In selected patients, oral treatment may be added after the doctor checks that it is safe for you.'],
                ['Chemical Peels:', 'Mild peels that remove pigmented surface cells and help the creams work better.'],
                ['Laser Toning:', 'Low-energy laser sessions that can break down pigment in suitable patients.'],
            ],
        ],
        [
            'type' => 'media',
            'shape' => 'square',
            'image' => 'results/chemical-peel-melasma-before-after.webp',
            'image_alt' => 'Melasma before and after chemical peels at The Skinstitute, Bhubaneswar',
            'h4' => 'In Summary',
            'paras' => [
                'Melasma is stubborn, but it does respond to the right care. The result shown here was achieved at our clinic with chemical peels. A dermatologist-led plan that combines sun protection, creams and in-clinic procedures gives you the best chance of clearer skin, and a good maintenance routine helps you keep it. Results differ from person to person.',
                'To understand the other kinds of dark patches, read our guide on <a href="/pigmentation-on-face-causes-types-dermatologist-treatments">pigmentation on the face</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Melasma Consultation Today',
            'paras' => [
                'If brown patches on your face have not responded to creams and home remedies, it is time for a plan made by a dermatologist. At Skinstitute, Dr. Kumar Abhishek will assess your melasma and build a treatment that fades it safely and helps keep it away.',
                'Book your melasma consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is the best treatment for melasma?', 'The best results usually come from a combination of daily sunscreen, prescription creams and in-clinic treatments such as chemical peels or laser toning, chosen by a dermatologist.'],
        ['Can melasma be removed permanently?', 'Melasma can fade a lot, but it can return with sun exposure or hormonal changes. A maintenance routine keeps it under control.'],
        ['Does melasma laser treatment work?', 'Laser toning can help some patients when it is used carefully along with creams and sun protection. It is not right for everyone, so it is decided after an examination.'],
        ['How long does melasma take to fade?', 'Improvement is gradual. Most people start to see a difference over a few months of regular treatment.'],
        ['Does melasma go away after pregnancy?', 'It sometimes fades on its own after pregnancy, but it often stays and needs treatment.'],
        ['Can I use whitening creams for melasma?', 'Avoid fairness or whitening creams that are not prescribed. Some contain steroids or harsh ingredients that can damage the skin and worsen pigmentation.'],
        ['How do I find a good melasma doctor near me?', 'Look for a qualified dermatologist who examines your skin, explains the type of melasma you have and offers a combined plan with maintenance.'],
    ],
    'related_links' => [
        ['Chemical Peeling', 'our-services/asthetics/chemical-peeling', 'services/asthetics/chemical-peeling.webp', 'aesthetics'],
        ['Laser Toning', 'our-services/lasers/laser-toning', 'services/lasers/laser-toning.webp', 'lasers'],
        ['Pigmentation Treatment', 'our-services/lasers/pigmentation-treatment', 'step-treat.webp', 'lasers'],
    ],
];
