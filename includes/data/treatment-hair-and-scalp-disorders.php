<?php
/**
 * Hair and Scalp Disorders page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * scalp treatment, scalp infection treatment, scalp doctor near me, hair and scalp disorders.
 * Scalp conditions only: hair loss and dandruff have their own pages and stay out of the title and H2s.
 * Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'hair-and-scalp-disorders', 'name' => 'Hair and Scalp Disorders', 'cat' => 'dermatology',
    'image' => 'services/trichology/trichoscopy-scalp.webp',
    'image_alt' => 'Scalp examination with trichoscopy at The Skinstitute, Bhubaneswar',
    'h1' => 'Hair and Scalp Disorders Treatment in Bhubaneswar',
    'seo_title' => 'Scalp Treatment in Bhubaneswar | Hair and Scalp Disorders',
    'seo_desc' => 'Itchy, sore or bumpy scalp? Get scalp treatment for scalp infections, folliculitis and scalp psoriasis from a dermatologist in Bhubaneswar. Book today.',
    'short' => 'Expert care for scalp infections, itching, bumps and inflammation.',
    'lead'  => 'Your scalp is skin too, and it can develop infections, rashes and inflammation just like the rest of your body. An itchy, sore or bumpy scalp is uncomfortable and, if left untreated, some conditions can damage the hair roots. At Skinstitute, we offer scalp treatment in Bhubaneswar for a wide range of hair and scalp disorders, from scalp infections and folliculitis to scalp psoriasis and reactions to hair products.',
    'lead2' => 'Every scalp problem starts with a proper look. <a href="/about-us">Dr. Kumar Abhishek</a> examines the scalp closely, often with trichoscopy, to find the cause before suggesting treatment. If your main concern is hair fall or flaking, our <a href="/our-services/trichology-bhubaneswar/hair-loss-treatment">hair loss treatment</a> and <a href="/our-services/trichology-bhubaneswar/dandruff-treatment">dandruff treatment</a> pages cover those in detail.',
    'facts' => ['Specialist' => 'Dermatologist', 'Diagnosis' => 'Scalp exam and trichoscopy', 'Care' => 'Medicated shampoos and medicines'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Itchy or Painful Scalp', 'Scalp Infection', 'Scalp Psoriasis'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Scalp treatment',
            'h2' => 'What Are Hair And Scalp Disorders?',
            'paras' => [
                'Hair and scalp disorders are conditions that affect the skin of the scalp and the hair follicles. Some are caused by infection, some by inflammation and some by a reaction to hair products. Many look alike at first glance, so self-treatment often misses the real cause.',
                'Early treatment relieves symptoms faster and protects the hair roots, especially in conditions that can cause scarring.',
            ],
            'list_title' => 'Common Scalp Conditions We Treat:',
            'items' => [
                ['Scalp Folliculitis', 'Itchy or painful red bumps and pus spots around the hair roots, often caused by bacteria.'],
                ['Scalp Fungal Infection', 'Scaly, itchy patches with broken hairs, more common in children. See <a href="/our-services/dermatologist-bhubaneswar/fungal-infection">fungal infection treatment</a>.'],
                ['Scalp Psoriasis', 'Thick, well-defined patches with silvery scales that may extend beyond the hairline.'],
                ['Reactions To Hair Dye', 'Itching, redness and swelling after hair dye or other hair products.'],
                ['Itchy Scalp Without A Clear Rash', 'Persistent itching that may be linked to dry skin, nerves or another skin condition.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Scalp Treatment In Bhubaneswar?',
            'paras' => [
                'Scalp problems need a skin specialist’s eye. Here is what you can expect at Skinstitute.',
            ],
            'items' => [
                ['Dermatologist Care', 'Your scalp is examined by Dr. Kumar Abhishek, a dermatologist who treats skin, hair and nail conditions.'],
                ['Trichoscopy', 'A magnified scalp examination helps tell apart conditions that look alike to the naked eye.'],
                ['Treatment Of The Cause', 'Whether it is infection, inflammation or allergy, treatment targets the cause and not only the itch.'],
                ['Protection Of Hair Roots', 'Early treatment of scarring conditions helps prevent permanent damage to the hair follicles.'],
                ['Practical Hair Care Advice', 'You get clear guidance on washing, oiling, products and styling that suit your scalp.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'home/offer-trichology.webp',
            'image_alt' => 'Doctor examining the scalp with a trichoscope at Skinstitute, Bhubaneswar',
            'eyebrow' => 'Step by step',
            'h2' => 'Scalp Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Scalp care starts with finding the cause. This is how your treatment usually moves:',
            ],
            'items' => [
                ['Consultation', 'We ask about itching, pain, bumps, recent products, hair dye use and any other skin conditions.'],
                ['Scalp Examination', 'The doctor examines the scalp and hair roots, often using trichoscopy for a closer view.'],
                ['Tests If Needed', 'A swab, a scraping or, rarely, a small biopsy may be advised to confirm infection or inflammation.'],
                ['Targeted Treatment', 'Medicated shampoos, lotions, creams or tablets are prescribed depending on the condition.'],
                ['Review', 'Follow-up visits check your response and set up a scalp care routine to prevent relapse.'],
            ],
            'after' => 'Itching and pain often improve soon after the right treatment starts. Conditions such as scalp psoriasis need ongoing care to stay under control.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'When to visit',
            'h2' => 'When Should You See A Scalp Doctor?',
            'paras' => [
                'See a dermatologist if you notice any of these signs on your scalp:',
            ],
            'items' => [
                ['Painful Bumps Or Pus Spots', 'Tender bumps on the scalp may be an infection that needs medicine.'],
                ['Itching That Does Not Stop', 'An itchy scalp that does not improve with regular washing needs a proper diagnosis.'],
                ['Thick Scaly Patches', 'Patches with heavy scales may be psoriasis or another inflammatory condition.'],
                ['A Reaction After Hair Dye', 'Swelling, redness or oozing after dyeing your hair needs prompt care.'],
                ['Patches With Broken Hair', 'Patchy areas with broken or missing hair should be checked early.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Scalp Psoriasis Vs. Scalp Infection: What’s The Difference?',
            'paras' => [
                'These two common scalp conditions need very different treatment. For psoriasis elsewhere on the body, see our <a href="/our-services/dermatologist-bhubaneswar/psoriasis">psoriasis treatment</a> page.',
            ],
            'head' => [
                'Feature',
                'Scalp Infection',
                'Scalp Psoriasis',
            ],
            'rows' => [
                ['Cause', 'Bacteria or fungus', 'An immune-related inflammatory condition'],
                ['Appearance', 'Red bumps, pus spots or scaly patches with broken hair', 'Thick, well-defined patches with silvery scales'],
                ['Pain Or Tenderness', 'Common with bacterial infection', 'Usually itchy rather than painful'],
                ['Spread To Others', 'Some infections can spread', 'Not contagious'],
                ['Treatment', 'Antibacterial or antifungal medicines', 'Medicated shampoos, lotions and long-term control'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How long',
            'h2' => 'How Long Does Scalp Treatment Take?',
            'paras' => [
                'The length of treatment depends on the condition:',
            ],
            'items' => [
                ['Infections', 'Usually treated with a set course of medicine.', 'Short course'],
                ['Inflammatory Conditions', 'Psoriasis and similar conditions need regular treatment and then maintenance.', 'Ongoing'],
                ['Review Visits', 'To check progress and adjust the medicated shampoos or lotions.', 'As advised'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Causes',
            'h2' => 'What Causes Scalp Problems?',
            'paras' => [
                'Scalp conditions can have several causes. These are the most common:',
            ],
            'items' => [
                ['Bacteria:', 'Bacteria entering hair follicles can cause folliculitis and boils on the scalp.'],
                ['Fungus:', 'Fungal infections of the scalp are common in children and in hot, humid weather.'],
                ['Immune Conditions:', 'Psoriasis and some forms of lichen planus can affect the scalp.'],
                ['Hair Products And Dye:', 'Chemicals in hair dye and styling products can cause allergic or irritant reactions. Read about <a href="/our-services/dermatologist-bhubaneswar/dermatitis">contact dermatitis</a>.'],
                ['Sweat And Tight Headgear:', 'Helmets, caps and sweat can irritate the scalp and block the follicles.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Scalp Treatment Options At Skinstitute',
            'paras' => [
                'Your plan is built from these options according to your diagnosis:',
            ],
            'items' => [
                ['Medicated Shampoos:', 'Shampoos chosen for your condition and used the right way and as often as needed.'],
                ['Scalp Lotions And Solutions:', 'Prescription lotions that reach the scalp through the hair.'],
                ['Oral Medicines:', 'Antibiotics, antifungals or other tablets when the condition needs them.'],
                ['Allergy Management:', 'Finding the product behind a reaction and choosing safe alternatives.'],
                ['Scalp Care Routine:', 'A simple routine for washing, oiling and products to keep the scalp healthy.'],
            ],
        ],
        [
            'type' => 'media',
            'shape' => 'portrait',
            'image' => 'home/t-tricho.webp',
            'image_alt' => 'Scalp check by a dermatologist at Skinstitute, Bhubaneswar',
            'h4' => 'In Summary',
            'paras' => [
                'Scalp problems are common and very treatable once the cause is found. Instead of switching shampoos again and again, a dermatologist visit gives you a clear diagnosis and a plan that brings relief and protects your hair.',
                'To understand who treats scalp conditions, read <a href="/what-is-a-trichologist-role-treatments-vs-dermatologist">what a trichologist does and how it differs from a dermatologist</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Scalp Consultation Today',
            'paras' => [
                'If your scalp itches, hurts or keeps breaking out, do not keep guessing. At Skinstitute, Dr. Kumar Abhishek will examine your scalp, find the cause and give you a treatment plan that works.',
                'Book your scalp consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is scalp treatment?', 'Scalp treatment means diagnosing and treating conditions of the scalp skin and hair roots, such as infections, folliculitis, psoriasis and allergic reactions.'],
        ['How is a scalp infection treated?', 'Bacterial scalp infections are treated with antibiotic lotions or tablets, and fungal infections with antifungal medicines. The right choice depends on the cause.'],
        ['Why is my scalp itchy all the time?', 'A constantly itchy scalp can be caused by infection, psoriasis, product allergy, dry skin and other conditions. A dermatologist can find the cause.'],
        ['Can scalp problems cause hair fall?', 'Some scalp conditions, especially infections and scarring conditions, can damage the hair roots. Treating them early helps protect your hair.'],
        ['Is scalp psoriasis contagious?', 'No. Scalp psoriasis is not contagious.'],
        ['Can hair dye cause scalp problems?', 'Yes. Some people are allergic to ingredients in hair dye and get itching, redness or swelling. A dermatologist can help confirm this.'],
        ['Where can I find a scalp doctor near me?', 'A dermatologist treats scalp conditions. At Skinstitute in Bhubaneswar, Dr. Kumar Abhishek examines and treats hair and scalp disorders.'],
    ],
    'related_links' => [
        ['Dandruff Treatment', 'our-services/trichology-bhubaneswar/dandruff-treatment', 'hair-scalp-exam.webp', 'trichology'],
        ['Hair Loss Treatment', 'our-services/trichology-bhubaneswar/hair-loss-treatment', 'services/trichology/hair-loss-treatment.webp', 'trichology'],
        ['Psoriasis', 'our-services/dermatologist-bhubaneswar/psoriasis', 'treat-neck.webp'],
    ],
];
