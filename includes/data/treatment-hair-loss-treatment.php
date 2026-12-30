<?php
/**
 * Hair Loss Treatment page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * hair loss treatment, hair fall treatment, dermatologist for hair loss, hair fall doctor near me, hair loss doctor near me,
 * hair loss treatment in bhubaneswar, hair fall treatment in bhubaneswar.
 * Owns hair loss and hair fall. Pattern baldness stays on the Androgenetic Alopecia page. The before and after photos are the clinic's own results.
 * Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'hair-loss-treatment', 'name' => 'Hair Loss Treatment', 'cat' => 'trichology',
    'image' => 'services/trichology/hair-loss-treatment.webp',
    'image_alt' => 'Dermatologist checking hair loss on the scalp at The Skinstitute, Bhubaneswar',
    'h1' => 'Hair Loss Treatment in Bhubaneswar',
    'seo_title' => 'Hair Loss Treatment in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Losing more hair than usual? Get hair loss and hair fall treatment from dermatologist Dr. Kumar Abhishek in Bhubaneswar. Find the cause. Book today.',
    'short' => 'Find the cause of your hair fall and get a plan that works.',
    'lead'  => 'Hair loss can be upsetting, whether it starts as extra hair on your pillow, a widening parting or thinning at the temples. The good news is that most hair loss has a cause that can be found and treated. At Skinstitute, we offer hair loss treatment in Bhubaneswar that starts with a proper diagnosis and combines medical treatment with in-clinic therapies when needed.',
    'lead2' => 'As a dermatologist for hair loss, <a href="/about-us">Dr. Kumar Abhishek</a> treats men and women with every kind of hair fall, from stress-related shedding to pattern hair loss. Your plan is built around the reason your hair is falling, not a one-size-fits-all package.',
    'facts' => ['Specialist' => 'Dermatologist', 'Diagnosis' => 'Scalp exam, trichoscopy and tests', 'Care' => 'Medicines, PRP and GFC'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Excess Hair Fall', 'Thinning Hair in Men and Women', 'Hair Loss After Illness or Stress'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Hair loss treatment',
            'h2' => 'What Causes Hair Loss And Hair Fall?',
            'paras' => [
                'Everyone sheds some hair every day as part of the normal hair cycle. Hair loss becomes a concern when the shedding increases, the hair grows back thinner or the scalp starts to show. The cause decides the treatment, so the first step is always to find out why it is happening.',
                'Hair fall in men and women often follows different patterns, and more than one cause can be present at the same time.',
            ],
            'list_title' => 'Common Causes Of Hair Loss:',
            'items' => [
                ['Pattern Hair Loss', 'Inherited thinning at the crown, temples or parting. See <a href="/our-services/trichology-bhubaneswar/androgenetic-alopecia">androgenetic alopecia</a>.'],
                ['Shedding After Stress Or Illness', 'Sudden hair fall a few months after a fever, surgery, childbirth, crash dieting or stress.'],
                ['Nutritional Deficiencies', 'Low iron, vitamin D, vitamin B12 or protein can weaken the hair.'],
                ['Hormonal And Thyroid Problems', 'Thyroid disorders and PCOS are common causes of hair fall in women.'],
                ['Patchy Hair Loss And Scalp Conditions', 'Round bald patches, infections and inflammation of the scalp. See <a href="/our-services/dermatologist-bhubaneswar/hair-and-scalp-disorders">hair and scalp disorders</a>.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Hair Loss Treatment In Bhubaneswar?',
            'paras' => [
                'Hair loss treatment works best when the cause is clear and the plan is followed through. Here is what you can expect.',
            ],
            'items' => [
                ['A Dermatologist For Hair Loss', 'Your hair is assessed by a qualified dermatologist, who treats both scalp and hair conditions.'],
                ['Diagnosis Before Treatment', 'A scalp examination, trichoscopy and targeted blood tests help find the real cause.'],
                ['In-Clinic Therapies', '<a href="/our-services/trichology-bhubaneswar/platelet-rich-plasma-in-hair">PRP</a>, <a href="/our-services/gfc-hair-treatment-bhubaneswar">GFC</a> and <a href="/our-services/trichology-bhubaneswar/exosomes">exosome</a> treatments are available when they suit your type of hair loss.'],
                ['Honest Advice', 'You are told what treatment can realistically achieve and how long it takes.'],
                ['Regular Progress Checks', 'Follow-up visits track how your hair is responding and adjust the plan when needed.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'services/trichology/female-hair-loss.webp',
            'image_alt' => 'Woman checking her parting for hair thinning',
            'eyebrow' => 'Step by step',
            'h2' => 'Hair Loss Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Hair fall treatment is planned around your diagnosis. This is how your care usually moves:',
            ],
            'items' => [
                ['Detailed History', 'We ask when the hair fall started and about recent illness, diet, stress, medicines, periods and family history.'],
                ['Scalp And Hair Examination', 'The doctor checks the pattern of loss, the scalp and the hair shafts, often with trichoscopy.'],
                ['Blood Tests If Needed', 'Tests for iron, thyroid, vitamins or hormones may be advised, based on your history.'],
                ['Personalised Treatment', 'Medicines, supplements for proven deficiencies and in-clinic therapies are combined as needed.'],
                ['Review And Maintenance', 'Hair grows slowly, so progress is reviewed over months and the plan is adjusted.'],
            ],
            'after' => 'Hair fall usually slows down first, and new growth takes longer to show. Most treatments need a few months of regular use before the results are clear.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'When to visit',
            'h2' => 'When Should You See A Hair Fall Doctor?',
            'paras' => [
                'Some shedding is normal, but these signs mean it is time to see a dermatologist:',
            ],
            'items' => [
                ['Sudden Heavy Shedding', 'Large amounts of hair coming out while washing or combing.'],
                ['A Widening Parting Or Receding Hairline', 'Visible thinning that keeps getting worse over time.'],
                ['Round Bald Patches', 'Smooth patches of hair loss that appear suddenly.'],
                ['Itching, Pain Or Scaling', 'Scalp symptoms along with hair fall need a dermatologist’s check.'],
                ['Hair Fall With Other Symptoms', 'Tiredness, weight changes or irregular periods along with hair loss.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Normal Hair Shedding Vs. Hair Loss: What’s The Difference?',
            'paras' => [
                'Seeing hair in your comb does not always mean something is wrong. These points help you judge when to get help. For a detailed guide, read <a href="/hair-fall-control-why-hair-falls-out-treatments">why hair falls out and how to control it</a>.',
            ],
            'head' => [
                'Feature',
                'Normal Hair Shedding',
                'Hair Loss That Needs Treatment',
            ],
            'rows' => [
                ['Amount', 'A few hairs while combing or washing', 'Clumps of hair, or clearly more than usual'],
                ['Hair Density', 'Stays the same', 'Thinning, a wider parting or visible scalp'],
                ['Duration', 'Steady over time', 'Continues for weeks or keeps getting worse'],
                ['New Growth', 'Hair grows back as before', 'Hair grows back thinner, or not at all'],
                ['What To Do', 'A healthy diet and gentle hair care', 'See a dermatologist to find the cause'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How long',
            'h2' => 'How Long Does Hair Loss Treatment Take?',
            'paras' => [
                'Hair responds slowly, so treatment is planned in stages:',
            ],
            'items' => [
                ['Medical Treatment', 'Daily or regular use of the prescribed treatment at home.', 'Several months'],
                ['In-Clinic Sessions', 'PRP or GFC sessions planned as a course and spaced as the doctor advises.', 'As planned'],
                ['Maintenance', 'Continued care to protect the regrowth, especially for pattern hair loss.', 'Long term'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Men and women',
            'h2' => 'Hair Loss In Men And Women',
            'paras' => [
                'The pattern and causes of hair loss often differ between men and women, and between age groups:',
            ],
            'items' => [
                ['Men:', 'Most hair loss in men is pattern hair loss that starts at the temples or the crown.'],
                ['Women:', 'Women more often notice overall thinning or a wider parting, and hormones, thyroid and nutrition play a big role.'],
                ['After Pregnancy:', 'Many women notice heavy shedding a few months after delivery, which often improves on its own.'],
                ['Teenagers And Young Adults:', 'Stress, exams, crash diets and poor nutrition are common reasons for hair fall at this age.'],
                ['Older Adults:', 'Hair naturally becomes finer with age, but treatable causes should still be checked.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Hair Loss Treatment Options At Skinstitute',
            'paras' => [
                'Your plan is built from these options, depending on the cause and type of hair loss:',
            ],
            'items' => [
                ['Medical Treatment:', 'Prescription lotions and tablets that slow hair fall and support regrowth.'],
                ['Correcting Deficiencies:', 'Supplements only when tests show a deficiency.'],
                ['PRP Therapy:', 'Platelet-rich plasma from your own blood, injected into the scalp to support hair growth.'],
                ['GFC Treatment:', 'Growth factor concentrate, a refined form of platelet therapy, for suitable patients.'],
                ['Exosome Therapy:', 'An advanced option that may be combined with other treatments in selected cases.'],
            ],
        ],
        [
            'type' => 'gallery',
            'eyebrow' => 'Results',
            'h2' => 'Before & After Results',
            'items' => [
                ['results/prp-hair-3-sessions-before-after.webp', 'Hair regrowth after PRP sessions at The Skinstitute, Bhubaneswar'],
                ['results/gfc-hair-before-after.webp', 'Hair results after GFC sessions at The Skinstitute, Bhubaneswar'],
                ['results/androgenetic-alopecia-before-after.webp', 'Pattern hair loss treatment result at The Skinstitute, Bhubaneswar'],
            ],
        ],
        [
            'type' => 'media',
            'image' => 'services/trichology/hair-thinning.webp',
            'image_alt' => 'Woman looking at hair fall on her hairbrush',
            'h4' => 'In Summary',
            'paras' => [
                'Hair loss is common and very often treatable when the cause is found early. With a clear diagnosis, the right medicines and in-clinic therapies when needed, many people see their hair fall slow down and their hair density improve. Results differ from person to person, and consistency matters.',
                'To compare in-clinic options, read our guide on <a href="/gfc-vs-prp-hair-treatment-difference-results">GFC vs PRP hair treatment</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Hair Loss Consultation Today',
            'paras' => [
                'The earlier hair loss is treated, the more hair you can protect. At Skinstitute, Dr. Kumar Abhishek will examine your scalp, find the cause of your hair fall and build a treatment plan that fits you.',
                'Book your hair loss consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is the best hair loss treatment?', 'The best treatment depends on the cause. Pattern hair loss, shedding after illness and hair fall from deficiencies are all treated differently, which is why diagnosis comes first.'],
        ['Which doctor should I see for hair fall?', 'A dermatologist is the right doctor for hair loss, as hair and scalp conditions are part of dermatology.'],
        ['Does hair fall treatment really work?', 'Yes, when the cause is treated. Most people notice less hair fall first, and regrowth takes a few months to show.'],
        ['Is PRP good for hair loss?', 'PRP can help suitable patients, especially with pattern hair loss, and works best alongside medical treatment.'],
        ['Can stress cause hair loss?', 'Yes. Stress, illness or a major life event can cause heavy shedding a few months later. It usually improves once the trigger has passed.'],
        ['Can women get hair loss treatment?', 'Yes. Hair loss in women is common and is often linked to hormones, thyroid or nutrition. Treatment is planned to suit each woman’s needs.'],
        ['How do I find a hair loss doctor near me in Bhubaneswar?', 'Look for a dermatologist who examines your scalp, orders tests only when needed and explains your options. Skinstitute in Nayapalli, Bhubaneswar offers this care.'],
    ],
    'related_links' => [
        ['Androgenetic Alopecia', 'our-services/trichology-bhubaneswar/androgenetic-alopecia', 'services/trichology/androgenetic-alopecia.webp'],
        ['Platelet-Rich Plasma in Hair', 'our-services/trichology-bhubaneswar/platelet-rich-plasma-in-hair', 'services/trichology/prp-hair.webp'],
        ['Exosomes', 'our-services/trichology-bhubaneswar/exosomes', 'services/trichology/exosomes.webp'],
    ],
];
