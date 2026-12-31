<?php
/**
 * Pediatric Dermatology page at /our-services/dermatologist-bhubaneswar/pediatric-dermatology. New page (not on the live site),
 * built on the Hydrafacial template from the keyword plan: pediatric dermatologist in Bhubaneswar (primary),
 * child skin specialist Bhubaneswar, baby skin doctor, children skin problems treatment, kids eczema specialist,
 * newborn skin care doctor, child skin allergy doctor, pediatric skin clinic.
 * Child, kids, baby and newborn wording only. The general dermatologist / skin specialist terms are left to the
 * Skin Specialist page and the dermatology section page. Links to Eczema and Skin Allergy as the sheet asks.
 * Images are illustrations, not patients. Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'pediatric-dermatology', 'name' => 'Pediatric Dermatology', 'cat' => 'dermatology',
    'image' => 'services/dermatologist/pediatric-dermatology.webp',
    'image_alt' => 'Mother holding her toddler during a child skin check at a skin clinic',
    'h1' => 'Pediatric Dermatologist in Bhubaneswar',
    'seo_title' => 'Pediatric Dermatologist in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Gentle care for baby and child skin in Bhubaneswar: eczema, rashes, allergies, warts and birthmarks. Book a child skin check at The Skinstitute today.',
    'short' => 'Gentle, child-friendly care for skin, hair and nail problems in babies, kids and teenagers.',
    'lead'  => 'Children’s skin is thinner and more sensitive than adult skin, and it reacts differently to rashes, infections and medicines. When your child has a rash that will not settle, itchy patches or a mark that worries you, you need a doctor who understands young skin. At Skinstitute, we offer pediatric dermatology care in Bhubaneswar for babies, children and teenagers.',
    'lead2' => 'Visits are calm and unhurried. <a href="/about-us">Dr. Kumar Abhishek</a> examines your child gently, explains what is going on in simple words and chooses treatments and doses that are safe for their age.',
    'facts' => ['Ages' => 'Newborns to teenagers', 'Approach' => 'Gentle, child-safe care', 'Parents' => 'Always involved'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Baby Rashes And Eczema', 'Skin Allergies In Kids', 'Warts And Birthmarks'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Pediatric dermatology',
            'h2' => 'What Does A Pediatric Dermatologist Treat?',
            'paras' => [
                'Pediatric dermatology is the care of skin, hair and nail problems in children, from the newborn weeks to the teenage years. Many childhood rashes are harmless and settle on their own, but some need treatment, and a few need to be checked quickly.',
                'A child skin specialist knows which is which, and how to treat young skin without using more medicine than needed.',
            ],
            'list_title' => 'Children Skin Problems We Often See:',
            'items' => [
                ['Eczema', 'Dry, itchy, red patches on the cheeks, elbows and knees. See our page on <a href="/our-services/dermatologist-bhubaneswar/eczema">eczema treatment</a>.'],
                ['Skin Allergies And Hives', 'Rashes and itchy welts after foods, medicines, insect bites or products. Read more about <a href="/our-services/dermatologist-bhubaneswar/skin-allergy">skin allergy</a>.'],
                ['Infections', 'Fungal patches, impetigo, warts, molluscum and <a href="/our-services/dermatologist-bhubaneswar/scabies">scabies</a>, which spread easily at school.'],
                ['Newborn Skin Changes', 'Baby acne, cradle cap, milia and nappy rash.'],
                ['Birthmarks And Moles', 'Marks present at birth or that appear later, checked and monitored.'],
                ['Teen Acne', 'Pimples and marks that start with puberty.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute As Your Child Skin Specialist In Bhubaneswar?',
            'paras' => [
                'Parents want two things: the right answer, and a child who is not scared. We plan every visit with both in mind.',
            ],
            'items' => [
                ['Dermatologist Care', 'Your child is examined and treated by Dr. Kumar Abhishek, not passed between staff.'],
                ['Child-Safe Treatments', 'Medicines, strengths and doses are chosen for your child’s age and weight.'],
                ['Gentle Examinations', 'We take time, explain each step and keep procedures to a minimum.'],
                ['Clear Advice For Parents', 'You go home knowing what to apply, what to avoid and when to come back.'],
                ['Calm Clinic', 'A clean, comfortable pediatric skin clinic setting in Nayapalli, Bhubaneswar.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'clinic-lounge.webp',
            'image_alt' => 'Calm waiting area at The Skinstitute clinic',
            'eyebrow' => 'Step by step',
            'h2' => 'Your Child’s Visit At Skinstitute: Step By Step',
            'paras' => [
                'Knowing what to expect helps children and parents feel relaxed. A typical visit looks like this:',
            ],
            'items' => [
                ['Talking With You', 'We ask when the problem started, what makes it better or worse, and what has been tried so far.'],
                ['Gentle Examination', 'The skin, hair and nails are checked with your child sitting with you.'],
                ['Simple Tests When Needed', 'A painless skin scraping or a magnified skin check may be done to confirm the diagnosis.'],
                ['Treatment Plan', 'Creams, gentle medicines and skincare steps are explained clearly, with a written routine.'],
                ['Follow-Up', 'A review visit checks progress and adjusts the plan as your child grows.'],
            ],
            'after' => 'Bring any creams or medicines your child has used and photos of the rash if it comes and goes. They help us make the right diagnosis faster.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'When to visit',
            'h2' => 'When Should Your Child See A Baby Skin Doctor?',
            'paras' => [
                'Book a visit with a child skin specialist if you notice any of these:',
            ],
            'items' => [
                ['A Rash That Will Not Settle', 'A rash that lasts more than a week or keeps coming back.'],
                ['Itching That Disturbs Sleep', 'Scratching at night, broken skin or crying from itch.'],
                ['Spreading Patches', 'Patches or spots that are spreading to new areas or to other family members.'],
                ['A Changing Mark', 'A birthmark or mole that grows, changes colour or bleeds.'],
                ['Hair Loss Or Nail Changes', 'Bald patches, thinning hair or nails that look unusual.'],
            ],
            'after' => [
                'If a rash comes with high fever, swelling of the face or lips, or trouble breathing, go to the nearest emergency department straight away.',
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Child Skin Vs. Adult Skin: Why Kids Need Different Care',
            'paras' => [
                'Children are not small adults. Their skin needs a different approach, which is why we plan treatment for their age.',
            ],
            'head' => [
                'Feature',
                'Adult Skin',
                'Child Skin',
            ],
            'rows' => [
                ['Skin Barrier', 'Fully developed', 'Thinner and still maturing, so it dries and irritates easily'],
                ['Absorption', 'Absorbs creams more slowly', 'Absorbs more of what is applied, so strengths must be lower'],
                ['Common Problems', 'Acne, pigmentation, ageing', 'Eczema, rashes, infections, birthmarks'],
                ['Medicines', 'Wider choice of treatments', 'Age-safe medicines and carefully chosen doses'],
                ['Care Style', 'Treatment focused', 'Gentle, step by step, with parents guided at home'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How often',
            'h2' => 'How Often Will Your Child Need Visits?',
            'paras' => [
                'Most skin problems in children improve with a short plan and a review. These are the usual timelines:',
            ],
            'items' => [
                ['First Visit', 'Diagnosis, treatment plan and a clear routine to follow at home.', 'Day one'],
                ['Review Visit', 'We check how the skin has responded and adjust the plan.', 'After 2 to 4 weeks'],
                ['Ongoing Conditions', 'Eczema and some allergies are checked from time to time as your child grows.', 'Every few months'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Skin care at home',
            'h2' => 'Newborn And Child Skin Care Tips For Parents',
            'paras' => [
                'Good everyday care prevents many skin problems in babies and kids:',
            ],
            'items' => [
                ['Bathe Gently:', 'Use lukewarm water and a mild, fragrance-free cleanser, and keep baths short.'],
                ['Moisturise Daily:', 'Apply a plain, fragrance-free moisturiser right after the bath, especially for dry or eczema-prone skin.'],
                ['Choose Soft Clothes:', 'Cotton clothes are kinder to sensitive skin than wool or rough fabrics.'],
                ['Protect From The Sun:', 'Shade and light clothing for babies, and a gentle sunscreen for older children as advised.'],
                ['Avoid Home Experiments:', 'Do not apply adult creams, steroid creams or home remedies to a child’s skin without a doctor’s advice.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Children Skin Problems Treatment At Skinstitute',
            'paras' => [
                'Treatment is always the gentlest option that works for your child:',
            ],
            'items' => [
                ['Moisturisers And Barrier Care:', 'The base of treatment for dry skin and eczema in babies and kids.'],
                ['Age-Safe Creams:', 'Mild medicated creams, used for short periods with clear instructions.'],
                ['Medicines By Mouth:', 'Antihistamines or other medicines when needed, at doses suited to your child.'],
                ['Treatment For Infections:', 'Antifungal or antibacterial treatment, with advice to stop spread at home and school.'],
                ['Minor Procedures:', 'Gentle treatment of warts and molluscum when they do not clear on their own.'],
                ['Birthmark Care:', 'Monitoring, and options such as <a href="/our-services/lasers/laser-birthmark-removal">laser birthmark removal</a> when suitable.'],
            ],
        ],
        [
            'type' => 'media',
            'shape' => 'square',
            'image' => 'services/dermatologist/pediatric-skin-care.webp',
            'image_alt' => 'Parent applying moisturiser to a toddler’s dry patch of skin',
            'h4' => 'In Summary',
            'paras' => [
                'Most skin problems in children can be treated simply when they are diagnosed correctly. A gentle plan, the right moisturiser and clear advice for parents go a long way. If you are looking for a pediatric dermatologist in Bhubaneswar, a kids eczema specialist or a child skin allergy doctor, a visit to Skinstitute is the right first step.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Child’s Skin Check Today',
            'paras' => [
                'If your child has a rash, itchy skin or a mark that worries you, do not keep guessing. At Skinstitute, Dr. Kumar Abhishek will examine your child gently and give you a clear plan to follow at home.',
                'Book your child’s skin consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['At what age can a child see a dermatologist?', 'Children of any age can see a dermatologist, including newborns. Many baby rashes are harmless, but a newborn skin care doctor visit gives you an early answer when you are unsure.'],
        ['Is my baby’s rash serious?', 'Most baby rashes, such as baby acne or nappy rash, are mild and settle with simple care. A rash with fever, blisters, swelling or a sick, drowsy baby needs urgent medical attention.'],
        ['Can eczema in children be cured?', 'Childhood eczema cannot always be cured, but it can be controlled well, and many children grow out of it. Daily moisturising and the right treatment during flares make a big difference.'],
        ['Are steroid creams safe for kids?', 'Mild steroid creams are safe for children when a doctor prescribes the right strength and duration. They should not be used for long periods without advice.'],
        ['How do I know if my child has a skin allergy?', 'Itchy rashes or welts that appear after a food, medicine, plant or new product may be an allergy. A child skin allergy doctor can help find the trigger.'],
        ['Do warts in children need treatment?', 'Many warts in children go away on their own, but they can spread or become painful. Gentle treatment is offered when they bother your child or keep spreading.'],
        ['What should I bring to my child’s appointment?', 'Bring any creams or medicines used so far, photos of the rash if it comes and goes, and any test reports.'],
        ['Do you treat teenage acne?', 'Yes. Teenage acne is common and treatable, and early treatment helps prevent marks and scars.'],
    ],
    'related_links' => [
        ['Eczema', 'our-services/dermatologist-bhubaneswar/eczema', 'home/offer-dermatology.webp', 'dermatology'],
        ['Skin Allergy', 'our-services/dermatologist-bhubaneswar/skin-allergy', 'about-skin.webp', 'dermatology'],
        ['Skin Infections', 'our-services/dermatologist-bhubaneswar/skin-infections', 'about-consult.webp', 'dermatology'],
    ],
];
