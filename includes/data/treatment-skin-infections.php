<?php
/**
 * Skin Infections page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * skin infection treatment, skin infection, skin infection doctor near me, bacterial skin infection treatment.
 * Bacterial and viral infections only. Fungal infection and scabies have their own pages and are linked both ways.
 * The wart photo is the clinic's own result. Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'skin-infections', 'name' => 'Skin Infections', 'cat' => 'dermatology',
    'image' => 'about-consult.webp',
    'image_alt' => 'Dermatologist consultation for a skin infection at The Skinstitute, Bhubaneswar',
    'h1' => 'Skin Infection Treatment in Bhubaneswar',
    'seo_title' => 'Skin Infection Treatment in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Boils, impetigo, folliculitis or a viral skin infection? Get skin infection treatment from a dermatologist in Bhubaneswar. Book your visit today.',
    'short' => 'Treatment for boils, impetigo, folliculitis and viral skin infections.',
    'lead'  => 'Skin infections are common, especially in hot and humid weather. Bacteria can cause painful boils, crusted sores and infected hair follicles, while viruses cause problems such as warts, cold sores and shingles. At Skinstitute, we provide skin infection treatment in Bhubaneswar that identifies the cause and treats it properly, so that the infection clears and does not keep coming back.',
    'lead2' => '<a href="/about-us">Dr. Kumar Abhishek</a> examines the infection, checks for anything that makes you prone to repeated infections and prescribes the right medicine. Fungal infections and scabies have their own pages: see <a href="/our-services/dermatologist-bhubaneswar/fungal-infection">fungal infection</a> and <a href="/our-services/dermatologist-bhubaneswar/scabies">scabies treatment</a>.',
    'facts' => ['Specialist' => 'Dermatologist', 'Types' => 'Bacterial and viral', 'Care' => 'Medicines and minor procedures'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Boils and Folliculitis', 'Impetigo', 'Viral Skin Infections'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Skin infection treatment',
            'h2' => 'What Are Bacterial And Viral Skin Infections?',
            'paras' => [
                'Healthy skin keeps germs out, but small cuts, scratching, sweat and friction can let bacteria or viruses in. Bacterial skin infections are usually caused by staphylococcus or streptococcus bacteria. Viral skin infections are caused by viruses such as the herpes virus or the human papillomavirus.',
                'Some skin infections stay on the surface and clear quickly with treatment. Others spread deeper and need prompt care, so a sore that is getting worse should never be ignored.',
            ],
            'list_title' => 'Common Skin Infections We Treat:',
            'items' => [
                ['Boils And Carbuncles', 'Painful, pus-filled lumps around hair follicles that may need draining.'],
                ['Folliculitis', 'Itchy or tender red bumps and pus spots around the hair roots.'],
                ['Impetigo', 'Honey-coloured crusted sores, common in children, that spread easily.'],
                ['Cellulitis', 'Spreading redness, warmth and swelling of the skin that needs urgent treatment.'],
                ['Viral Infections', 'Warts, molluscum contagiosum, cold sores and shingles.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Skin Infection Treatment In Bhubaneswar?',
            'paras' => [
                'The right medicine for the right infection clears it faster and keeps it from returning.',
            ],
            'items' => [
                ['Accurate Diagnosis', 'Bacterial, viral and fungal infections can look alike, so a dermatologist’s examination makes sure the right medicine is used.'],
                ['Careful Antibiotic Use', 'Antibiotics are prescribed only when needed and for the right length of time, which helps prevent resistance.'],
                ['Minor Procedures', 'Boils that need draining and warts that need removal can be treated at the clinic.'],
                ['Prevention Of Recurrence', 'For repeated boils, we look for causes such as diabetes or carrying the bacteria in the nose.'],
                ['Care For All Ages', 'Children, adults and older patients are treated with medicines suited to their age.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'clinic-consult-room.webp',
            'image_alt' => 'Consultation room for skin infection treatment at Skinstitute, Bhubaneswar',
            'eyebrow' => 'Step by step',
            'h2' => 'Skin Infection Treatment At Skinstitute: Step By Step',
            'paras' => [
                'Treatment depends on the type of infection. This is how your care usually moves:',
            ],
            'items' => [
                ['Examination', 'The doctor looks at the type, size and spread of the infection.'],
                ['Tests If Needed', 'A swab or a blood sugar test may be advised, especially for repeated infections.'],
                ['Medicine', 'Antibiotic creams or tablets for bacterial infections, or antiviral medicines for some viral infections.'],
                ['Procedures If Required', 'Large boils may need draining, and warts may be removed with methods such as radiofrequency or laser.'],
                ['Follow-Up And Prevention', 'A review checks healing, and you get advice on hygiene and preventing repeat infections.'],
            ],
            'after' => 'Most bacterial skin infections improve within days of the right treatment. Finishing the full course of medicine matters, even when the skin already looks better.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'When to visit',
            'h2' => 'When Is A Skin Infection Urgent?',
            'paras' => [
                'See a doctor promptly if you notice any of the following. Spreading redness with fever needs urgent medical care.',
            ],
            'items' => [
                ['Spreading Redness', 'Redness, warmth and swelling that keep spreading may be cellulitis.'],
                ['Fever Or Chills', 'Fever with a skin infection means the infection may be spreading.'],
                ['Large Or Very Painful Boils', 'Boils on the face, and large or very painful ones, should be treated by a doctor.'],
                ['Repeated Boils', 'Boils that keep coming back need investigation.'],
                ['Painful Blisters In A Band', 'A painful rash of blisters on one side of the body may be shingles and should be treated early.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Bacterial Vs. Viral Skin Infections: What’s The Difference?',
            'paras' => [
                'The cause decides the treatment, which is why guessing can delay healing. For warts, see our <a href="/our-services/dermatosurgery/wart-treatment">wart treatment</a> page.',
            ],
            'head' => [
                'Feature',
                'Viral Skin Infection',
                'Bacterial Skin Infection',
            ],
            'rows' => [
                ['Common Examples', 'Warts, cold sores, shingles and molluscum', 'Boils, impetigo, folliculitis and cellulitis'],
                ['Typical Look', 'Small growths, grouped blisters or a painful band of blisters', 'Pus, crusts, painful red lumps or spreading redness'],
                ['Treatment', 'Antivirals for some infections, or removal of growths', 'Antibiotic creams or tablets, and draining when needed'],
                ['Spread', 'Some spread by direct contact', 'Some, like impetigo, spread easily'],
                ['Recurrence', 'Cold sores and warts can return', 'Repeated boils need a search for the cause'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How long',
            'h2' => 'How Long Does Skin Infection Treatment Take?',
            'paras' => [
                'Most skin infections clear with a defined course of treatment:',
            ],
            'items' => [
                ['Mild Infections', 'Usually settle with a short course of creams or tablets.', 'Short course'],
                ['Deeper Infections', 'Need tablets and close follow-up until fully healed.', 'As prescribed'],
                ['Viral Growths', 'Warts and molluscum may need more than one session to clear.', 'A few sessions'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Risk factors',
            'h2' => 'What Makes Skin Infections More Likely?',
            'paras' => [
                'Some people get skin infections more often. These are the most common reasons:',
            ],
            'items' => [
                ['Heat And Humidity:', 'Sweat and friction in Odisha’s climate make the skin more prone to infection. Read about <a href="/skin-specialist-bhubaneswar-local-dermatological-care-odisha-climate">skin care in Odisha’s climate</a>.'],
                ['Diabetes:', 'High blood sugar lowers the skin’s defence against infection.'],
                ['Cuts And Scratching:', 'Breaks in the skin from injuries, insect bites, eczema or scabies let germs in.'],
                ['Shared Items:', 'Sharing towels, razors and clothes can spread some infections.'],
                ['Low Immunity:', 'Illness or certain medicines can make infections more frequent or more severe.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Treatment options',
            'h2' => 'Skin Infection Treatment Options At Skinstitute',
            'paras' => [
                'Your treatment is chosen according to the type and severity of the infection:',
            ],
            'items' => [
                ['Antibiotic Creams:', 'For small, surface bacterial infections such as mild impetigo.'],
                ['Oral Antibiotics:', 'For deeper, widespread or repeated bacterial infections.'],
                ['Antiviral Medicines:', 'For infections such as shingles and severe cold sores.'],
                ['Drainage Of Boils:', 'A minor procedure to release the pus from large boils.'],
                ['Removal Of Viral Growths:', 'Warts and molluscum can be removed with methods such as <a href="/our-services/dermatosurgery/radio-frequency-surgery">radio frequency surgery</a>.'],
            ],
        ],
        [
            'type' => 'media',
            'shape' => 'square',
            'image' => 'services/dermatosurgery/wart-treatment-video.webp',
            'image_alt' => 'Viral wart before and after treatment at The Skinstitute, Bhubaneswar',
            'h4' => 'In Summary',
            'paras' => [
                'Skin infections are usually easy to treat when they are caught early and the cause is clear. The image shows a viral wart treated at our clinic. Whether you have a painful boil, crusted sores or a viral growth, a dermatologist visit gets you the right medicine and helps stop the infection from coming back.',
                'For more on wart removal methods, read <a href="/wart-treatment-bhubaneswar-laser-rf-surgical-removal">our wart treatment guide</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Skin Infection Consultation Today',
            'paras' => [
                'A skin infection that is painful, spreading or keeps returning needs the right treatment early. At Skinstitute, Dr. Kumar Abhishek will examine the infection, find the cause and start treatment that clears it properly.',
                'Book your skin infection consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is the best skin infection treatment?', 'The best treatment depends on the cause. Bacterial infections need antibiotics, some viral infections need antivirals and some growths need to be removed.'],
        ['How is a bacterial skin infection treated?', 'Mild infections are treated with antibiotic creams, while deeper or widespread ones need antibiotic tablets. Boils may need draining.'],
        ['Why do I keep getting boils?', 'Repeated boils can be linked to diabetes, carrying staphylococcus bacteria on the skin or in the nose, friction or heavy sweating. A doctor can check for these.'],
        ['Is impetigo contagious?', 'Yes. Impetigo spreads easily through touch and shared items, so it should be treated promptly.'],
        ['Can I treat a boil at home?', 'Do not squeeze or prick a boil, as this can push the infection deeper. See a doctor if it is large, very painful, on the face or comes with fever.'],
        ['Do you treat fungal infections too?', 'Yes. Fungal infections such as ringworm are treated at Skinstitute and are covered on our separate fungal infection page.'],
        ['When should I see a skin infection doctor near me?', 'See a dermatologist if an infection is spreading, painful, keeps returning or does not improve within a few days.'],
    ],
    'related_links' => [
        ['Fungal Infection', 'our-services/dermatologist-bhubaneswar/fungal-infection', 'derm-nails.webp'],
        ['Scabies', 'our-services/dermatologist-bhubaneswar/scabies', 'step-aftercare.webp'],
        ['Wart Treatment', 'our-services/dermatosurgery/wart-treatment', 'surg-tray.webp', 'dermatosurgery'],
    ],
];
