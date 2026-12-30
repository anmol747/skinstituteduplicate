<?php
/**
 * Skin Allergy page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * skin allergy treatment, skin allergy, skin allergy doctor near me, itchy skin treatment, itching treatment, skin allergy specialist.
 * Symptom and doctor page. Hives, eczema and contact dermatitis get short sections that link to their own pages,
 * and eczema and urticaria stay out of the title and H2s.
 * Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'skin-allergy', 'name' => 'Skin Allergy', 'cat' => 'dermatology',
    'image' => 'about-skin.webp',
    'image_alt' => 'Itchy skin and rash care at The Skinstitute, Bhubaneswar',
    'h1' => 'Skin Allergy Treatment in Bhubaneswar',
    'seo_title' => 'Skin Allergy Treatment in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Itchy skin, rashes or redness after a product, food or medicine? See a skin allergy specialist in Bhubaneswar for diagnosis and relief. Book today.',
    'short' => 'Find out what is making your skin itch and get lasting relief.',
    'lead'  => 'Itching and rashes are among the most common skin complaints, and many people assume they are allergic to something. Sometimes that is true. Other times the cause is dry skin, an infection or another skin condition. At Skinstitute, we offer skin allergy treatment in Bhubaneswar that starts with finding out what is really causing your symptoms.',
    'lead2' => '<a href="/about-us">Dr. Kumar Abhishek</a> reviews your history, examines the rash and suggests tests only when they will help. You leave with treatment to calm the itch now and a clear idea of what to avoid in future.',
    'facts' => ['Specialist' => 'Dermatologist', 'Common signs' => 'Itching, rash and redness', 'Care' => 'Trigger control and medicines'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Itchy Skin and Rashes', 'Reactions to Products or Medicines', 'Itching That Keeps Returning'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Skin allergy treatment',
            'h2' => 'What Is A Skin Allergy?',
            'paras' => [
                'A skin allergy happens when the immune system reacts to something that is usually harmless, such as a metal, a fragrance, a medicine or a food. The reaction shows up on the skin as itching, redness, bumps, swelling or blisters.',
                'Not every itch is an allergy. Dry skin, insect bites, infections and long-term skin conditions can all cause similar symptoms, which is why a dermatologist’s examination is so useful.',
            ],
            'list_title' => 'Common Symptoms Of Skin Allergy:',
            'items' => [
                ['Itching', 'Mild to severe itching, sometimes before any rash is visible.'],
                ['Red Rash', 'Redness or a patchy rash where the trigger touched the skin, or across the body.'],
                ['Raised Welts', 'Itchy welts that come and go within hours.'],
                ['Dry, Scaly Patches', 'Rough, itchy patches that can crack or thicken over time.'],
                ['Swelling Or Blisters', 'Puffy skin or small fluid-filled blisters in stronger reactions.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Skin Allergy Treatment In Bhubaneswar?',
            'paras' => [
                'Getting rid of an allergic rash for good depends on finding its cause. Here is how we approach it.',
            ],
            'items' => [
                ['Finding The Real Cause', 'We separate true allergy from other causes of itching so that you get the right treatment.'],
                ['Careful History', 'Products, jewellery, medicines, food and work exposure are all reviewed, since the trigger is often hiding in daily life.'],
                ['Tests When Helpful', 'Patch tests or blood tests may be advised when your history suggests they will answer a clear question.'],
                ['Quick Itch Relief', 'Medicines are prescribed to calm itching and inflammation while the cause is being worked out.'],
                ['Prevention Advice', 'You get a practical list of what to avoid and safe alternatives to use.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'step-consult.webp',
            'image_alt' => 'Skin allergy consultation with a dermatologist at Skinstitute, Bhubaneswar',
            'eyebrow' => 'Step by step',
            'h2' => 'Skin Allergy Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Treating a skin allergy means calming the skin and finding the trigger. This is how your care usually moves:',
            ],
            'items' => [
                ['Detailed History', 'We ask when the itch started, how it behaves and what was new in your routine, diet or medicines.'],
                ['Skin Examination', 'The pattern and location of the rash often point to the type of allergy or condition.'],
                ['Tests If Needed', 'Patch testing for contact allergy or blood tests may be suggested in some cases.'],
                ['Treatment', 'Antihistamines, soothing creams or anti-inflammatory creams are prescribed to settle the skin.'],
                ['Avoidance Plan', 'Once a trigger is found, you get clear advice on avoiding it and on safe products.'],
            ],
            'after' => 'Most allergic rashes settle quickly once the trigger is removed and the skin is treated. Knowing your trigger is what prevents the next episode.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'When to visit',
            'h2' => 'When Should You See A Skin Allergy Doctor?',
            'paras' => [
                'Mild itching after a new product may settle once you stop using it, but see a doctor in the situations below. Seek emergency care at once for any difficulty breathing or swelling of the face, lips or throat.',
            ],
            'items' => [
                ['Itching Lasting More Than A Few Days', 'Persistent itching needs a proper diagnosis.'],
                ['A Rash That Keeps Returning', 'Repeated rashes suggest an ongoing trigger that needs to be found.'],
                ['A Reaction To A Medicine', 'Any rash after starting a new medicine should be reported to a doctor.'],
                ['Blisters Or Oozing Skin', 'Stronger reactions need prescription treatment.'],
                ['Itch Affecting Sleep Or Work', 'When itching disturbs daily life, it is time for expert care.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Allergic Itching Vs. Dry Skin Itching: What’s The Difference?',
            'paras' => [
                'Many people with itchy skin simply have dry skin, which needs a different approach from an allergy. These points help tell them apart.',
            ],
            'head' => [
                'Feature',
                'Dry Skin Itching',
                'Allergic Itching',
            ],
            'rows' => [
                ['Cause', 'Loss of moisture from the skin', 'An immune reaction to a trigger'],
                ['Onset', 'Gradual, often in winter or after hot baths', 'Often after contact with a new product, food or medicine'],
                ['Appearance', 'Rough, flaky skin with little redness', 'Redness, bumps, welts or blisters'],
                ['Pattern', 'Legs, arms and back', 'Where the trigger touched, or all over the body'],
                ['Relief', 'Regular moisturiser', 'Avoiding the trigger and medical treatment'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Types',
            'h2' => 'Common Types Of Skin Allergy',
            'paras' => [
                'Skin allergy can take several forms. Some have their own pages with more detail:',
            ],
            'items' => [
                ['Hives:', 'Raised, itchy welts that appear and fade within hours. Read more about <a href="/our-services/dermatologist-bhubaneswar/urticaria">urticaria treatment</a>.'],
                ['Eczema:', 'Dry, itchy, inflamed skin linked to a weak skin barrier. Read more about <a href="/our-services/dermatologist-bhubaneswar/eczema">eczema treatment</a>.'],
                ['Contact Dermatitis:', 'A rash where the skin touched a metal, cosmetic, plant or chemical. Read more about <a href="/our-services/dermatologist-bhubaneswar/dermatitis">dermatitis treatment</a>.'],
                ['Drug Rash:', 'A rash that appears after starting a new medicine and needs medical review.'],
                ['Insect Bite Reactions:', 'Itchy bumps or swelling after bites, sometimes larger in sensitive people.'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How long',
            'h2' => 'How Long Does Skin Allergy Treatment Take?',
            'paras' => [
                'It depends on the type of reaction and how quickly the trigger is found:',
            ],
            'items' => [
                ['Sudden Reaction', 'Settles with medicine once the trigger is removed.', 'Days to weeks'],
                ['Recurring Allergy', 'Needs a longer plan to find and avoid the trigger.', 'Ongoing'],
                ['Follow-Up', 'Review of test results and adjustment of treatment.', 'As advised'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Itchy Skin Treatment Options At Skinstitute',
            'paras' => [
                'Your itching treatment is built from these options, depending on the cause:',
            ],
            'items' => [
                ['Antihistamines:', 'Tablets that reduce itching and allergic reactions.'],
                ['Anti-Inflammatory Creams:', 'Prescription creams to calm red, inflamed skin.'],
                ['Moisturisers:', 'Repairing the skin barrier reduces itching from dryness and irritation.'],
                ['Trigger Avoidance:', 'The most important step once the cause is known.'],
                ['Treatment Of Linked Conditions:', 'Infections or other skin problems found during the examination are treated too.'],
            ],
        ],
        [
            'type' => 'media',
            'image' => 'derm-dermoscopy.webp',
            'image_alt' => 'Dermatologist checking an itchy rash at Skinstitute, Bhubaneswar',
            'h4' => 'In Summary',
            'paras' => [
                'Itchy skin can have many causes, and the right treatment depends on finding yours. A dermatologist can tell an allergy apart from other skin problems, calm your symptoms and help you avoid future reactions. If your skin keeps itching or breaking out, there is no need to keep guessing.',
                'Night-time itching that also affects others at home can be scabies rather than allergy. Read about <a href="/our-services/dermatologist-bhubaneswar/scabies">scabies treatment</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Skin Allergy Consultation Today',
            'paras' => [
                'If itching or rashes keep returning, get a clear answer about the cause. At Skinstitute, Dr. Kumar Abhishek will examine your skin, look for your triggers and give you a plan to stay comfortable.',
                'Book your skin allergy consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is the best skin allergy treatment?', 'Treatment depends on the type of allergy. Most people need a combination of avoiding the trigger, antihistamines and creams to calm the skin.'],
        ['How do I know what I am allergic to?', 'A careful history and examination often point to the cause. In some cases, patch testing or blood tests may be advised.'],
        ['Why does my skin itch without a rash?', 'Itching without a rash can be caused by dry skin, some internal health conditions or medicines. A doctor’s check helps find the cause.'],
        ['Is a skin allergy contagious?', 'No. Allergic rashes do not spread from person to person.'],
        ['Can stress cause a skin allergy?', 'Stress does not cause an allergy, but it can make itching and some skin conditions worse.'],
        ['When is a skin allergy an emergency?', 'Seek emergency help at once if a rash comes with difficulty breathing, swelling of the lips, tongue or throat, or dizziness.'],
        ['Where can I find a skin allergy doctor near me?', 'A dermatologist is the right specialist for skin allergies. At Skinstitute in Bhubaneswar, Dr. Kumar Abhishek diagnoses and treats skin allergy and itching.'],
    ],
    'related_links' => [
        ['Urticaria (Hives)', 'our-services/dermatologist-bhubaneswar/urticaria', 'about-glow.webp'],
        ['Eczema', 'our-services/dermatologist-bhubaneswar/eczema', 'home/offer-dermatology.webp'],
        ['Dermatitis', 'our-services/dermatologist-bhubaneswar/dermatitis', 'blog-aftercare.webp'],
    ],
];
