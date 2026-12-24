<?php
/**
 * Blog posts. Body blocks:
 *   ['h2', 'Heading']   ['p', 'Paragraph']   ['list', ['item', 'item']]
 *   ['dos', ['do', ...], ['avoid', ...]]    ['note', 'Highlighted tip']
 * Dates are YYYY-MM-DD. Please have the doctor review posts before publishing.
 */

$posts = [
    [
        'slug' => 'skin-care-after-laser-48-hours',
        'title' => 'How to care for your skin in the first 48 hours after a laser session',
        'cat' => 'Aftercare', 'date' => '2026-12-18', 'read' => 5, 'image' => 'blog-aftercare.jpg',
        'excerpt' => 'Simple steps that keep your skin calm, protect your results and help it heal well after laser treatment.',
        'body' => [
            ['p', 'Laser treatments work by delivering controlled energy to the skin. For a day or two afterwards, your skin is a little more sensitive than usual. What you do in this window makes a real difference to comfort and results.'],
            ['h2', 'The first few hours'],
            ['p', 'Some redness, warmth or mild swelling is normal and usually settles within a few hours. A cool compress wrapped in a clean cloth can help. Avoid touching or scratching the treated area.'],
            ['h2', 'The rest of the first day'],
            ['p', 'Wash the area gently with lukewarm water and a mild cleanser, then pat it dry. Apply the moisturiser or soothing cream your dermatologist suggested. Skip makeup on the treated area until the next day unless you were told otherwise.'],
            ['h2', 'Sun and sunscreen'],
            ['p', 'Treated skin tans and darkens more easily. Stay out of strong sun, use a broad-spectrum sunscreen every morning and reapply when you are outdoors.'],
            ['dos', ['Use a gentle cleanser and moisturiser', 'Apply sunscreen every day', 'Drink enough water', 'Call the clinic if you have blisters or severe pain'], ['Hot showers, saunas and steam', 'Scrubs, retinol and acids for a few days', 'Waxing, threading or plucking the area', 'Heavy workouts on the first day']],
            ['note', 'Every skin and every laser is different. Always follow the aftercare sheet you were given at the clinic.'],
        ],
    ],
    [
        'slug' => 'sunscreen-after-peels-and-lasers',
        'title' => 'Sunscreen after peels and lasers: what actually matters',
        'cat' => 'Skin care', 'date' => '2026-12-10', 'read' => 4, 'image' => 'blog-spf.jpg',
        'excerpt' => 'Why sun protection decides how well your treatment works, and how to choose and use sunscreen properly.',
        'body' => [
            ['p', 'Peels and lasers remove or disturb the outer layer of skin. New skin is more sensitive to ultraviolet light, which means sun exposure can quickly undo your progress or cause new dark patches.'],
            ['h2', 'Choosing a sunscreen'],
            ['list', ['Broad-spectrum, protecting against UVA and UVB', 'SPF 30 or higher for daily use', 'A texture you like enough to use every day', 'Gel or fluid textures for oily skin, creams for dry skin']],
            ['h2', 'Using it the right way'],
            ['p', 'Most people use far too little. A good guide is two finger-lengths for the face and neck. Apply it as the last step of your morning routine, and reapply every two to three hours when you are outside.'],
            ['h2', 'Beyond sunscreen'],
            ['p', 'Caps, umbrellas and staying in the shade during the strongest sun hours all help. Sunscreen works best as one part of sun care, not the only part.'],
            ['note', 'Skipping sunscreen is the most common reason pigmentation returns after treatment.'],
        ],
    ],
    [
        'slug' => 'prepare-for-first-dermatology-consultation',
        'title' => 'How to prepare for your first dermatology consultation',
        'cat' => 'Clinic guide', 'date' => '2026-11-28', 'read' => 4, 'image' => 'blog-notes.jpg',
        'excerpt' => 'A little preparation helps your dermatologist understand your skin faster and plan the right treatment.',
        'body' => [
            ['p', 'Your first visit is about understanding your skin, hair or nail concern properly. Coming prepared helps you get the most out of the time with your doctor.'],
            ['h2', 'What to bring'],
            ['list', ['A list of medicines and supplements you take', 'The creams and skin care products you use, or photos of them', 'Old prescriptions and test reports', 'Photos of flare-ups if your skin changes from day to day']],
            ['h2', 'What to think about'],
            ['p', 'When did the problem start? What makes it better or worse? Have you tried anything already? Note your answers so you do not forget anything during the visit.'],
            ['h2', 'On the day'],
            ['p', 'Come with clean skin and no makeup on the area to be checked, if you can. Arrive a few minutes early to fill in your details.'],
            ['note', 'Write down your questions before you arrive. There is no such thing as a silly question about your own skin.'],
        ],
    ],
    [
        'slug' => 'hair-fall-when-to-see-a-dermatologist',
        'title' => 'Hair fall or hair loss? When to see a dermatologist',
        'cat' => 'Hair care', 'date' => '2026-11-20', 'read' => 5, 'image' => 'hair-scalp-exam.jpg',
        'excerpt' => 'Losing some hair every day is normal. Here is how to tell when it is time to get your hair and scalp checked.',
        'body' => [
            ['p', 'It is normal to lose some hair every day as part of the natural hair cycle. Hair fall becomes a concern when you notice much more than usual, a wider parting, a receding hairline or thinning at the crown.'],
            ['h2', 'Common causes'],
            ['list', ['Genetics and pattern hair loss', 'Stress, illness or a recent fever', 'Low iron, vitamin D or thyroid problems', 'Hormonal changes, including after pregnancy', 'Scalp conditions such as dandruff or infections']],
            ['h2', 'When to book a visit'],
            ['p', 'See a dermatologist if hair fall lasts more than a couple of months, if you see patches of hair loss, or if your scalp is itchy, scaly or painful. Early treatment usually gives better results.'],
            ['h2', 'What the visit involves'],
            ['p', 'Your scalp and hair are examined, sometimes with a dermoscope, and blood tests may be suggested. The plan may include medicines, nutrition advice and treatments such as PRP.'],
        ],
    ],
    [
        'slug' => 'hydrafacial-step-by-step',
        'title' => 'Inside a Hydrafacial, step by step',
        'cat' => 'Treatments', 'date' => '2026-11-12', 'read' => 3, 'image' => 'aes-hydrafacial.jpg',
        'excerpt' => 'What happens during a Hydrafacial session, how it feels and how to look after your skin afterwards.',
        'body' => [
            ['p', 'A Hydrafacial is one of the gentlest ways to refresh the skin. If you have never had one, here is what to expect.'],
            ['h2', 'Before you start'],
            ['p', 'Your skin is checked and cleansed. Tell the clinic about any recent peels, lasers or new products so the session can be adjusted.'],
            ['h2', 'During the session'],
            ['list', ['Cleansing and gentle exfoliation', 'Painless suction to clear congested pores', 'Hydrating and antioxidant serums', 'A soothing finish and sunscreen']],
            ['h2', 'Afterwards'],
            ['p', 'Your skin may look slightly pink for a short time and then brighter. Keep your routine gentle for a day and wear sunscreen. Monthly sessions can help maintain the glow.'],
        ],
    ],
    [
        'slug' => 'acne-myths',
        'title' => 'Acne myths that keep breakouts coming back',
        'cat' => 'Skin care', 'date' => '2026-11-03', 'read' => 4, 'image' => 'treat-calm.jpg',
        'excerpt' => 'Scrubbing harder, drying out pimples and skipping moisturiser often make acne worse. Here is what helps instead.',
        'body' => [
            ['p', 'Acne advice is everywhere, and much of it does more harm than good. Clearing up a few common myths can save your skin a lot of irritation.'],
            ['h2', 'Myth: acne means your skin is dirty'],
            ['p', 'Acne starts inside the pore. Washing too often or scrubbing hard irritates the skin and can make breakouts worse. Twice a day with a gentle cleanser is enough.'],
            ['h2', 'Myth: oily skin does not need moisturiser'],
            ['p', 'Dry, irritated skin can produce more oil. A light, non-comedogenic moisturiser helps your skin tolerate acne treatments better.'],
            ['h2', 'Myth: popping pimples makes them go faster'],
            ['p', 'Squeezing pushes bacteria deeper and raises the risk of dark marks and scars. Let treatments work, or have stubborn spots handled at the clinic.'],
            ['note', 'If home care has not helped after a couple of months, see a dermatologist. Early treatment is the best way to prevent scars.'],
        ],
    ],
];

/** Newest first. */
usort($posts, fn ($a, $b) => strcmp($b['date'], $a['date']));
