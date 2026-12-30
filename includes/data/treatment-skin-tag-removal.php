<?php
/**
 * Skin Tag Removal page. New page (not on the live site), built on the Hydrafacial template from the keyword plan:
 * skin tag removal, skin tags, skin tag removal near me, skin tag removal cost, laser skin tag removal.
 * The Radio Frequency Surgery page stays about the method. Photos are the clinic's own images from its skin tag article.
 * Please have the doctor review all medical text before launch.
 */
return [
    'slug' => 'skin-tag-removal', 'name' => 'Skin Tag Removal', 'cat' => 'dermatosurgery',
    'image' => 'services/dermatosurgery/skin-tag-removal.webp',
    'image_alt' => 'Dermatologist checking a skin growth before skin tag removal at The Skinstitute, Bhubaneswar',
    'h1' => 'Skin Tag Removal in Bhubaneswar',
    'seo_title' => 'Skin Tag Removal in Bhubaneswar | The Skinstitute',
    'seo_desc' => 'Skin tags on your neck, underarms or eyelids? Get quick, safe skin tag removal with radiofrequency or laser by a dermatologist in Bhubaneswar. Book today.',
    'short' => 'Quick, safe removal of skin tags on the neck, underarms and face.',
    'lead'  => 'Skin tags are small, soft growths that hang from the skin, often on the neck, underarms, eyelids, groin or under the breasts. They are harmless, but they can catch on clothes and jewellery, get irritated and affect how you feel about your appearance. At Skinstitute, we offer skin tag removal in Bhubaneswar as a quick clinic procedure with minimal discomfort.',
    'lead2' => 'Before removal, <a href="/about-us">Dr. Kumar Abhishek</a> checks each growth to confirm that it is a skin tag and not a mole, a wart or another lesion. Removal is done with methods such as <a href="/our-services/dermatosurgery/radio-frequency-surgery">radiofrequency</a> or laser, chosen according to the size and location of the tags.',
    'facts' => ['Method' => 'Radiofrequency or laser', 'Comfort' => 'Numbing as needed', 'Downtime' => 'Minimal'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Skin Tags on the Neck', 'Tags in the Underarms and Groin', 'Tags Near the Eyes'],
    'not_for'  => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'steps',
            'eyebrow' => 'Skin tag removal',
            'h2' => 'What Are Skin Tags And Why Do They Form?',
            'paras' => [
                'Skin tags, also called acrochordons, are small, soft, flesh-coloured or brown growths attached to the skin by a thin stalk. They are made of loose collagen fibres and blood vessels covered by skin. They are not cancer and they are not contagious.',
                'Skin tags become more common with age and in areas where skin rubs against skin or clothing. They also appear more often with weight gain, during pregnancy and in people with diabetes or insulin resistance.',
            ],
            'list_title' => 'Common Places For Skin Tags:',
            'items' => [
                ['Neck', 'The most common site, often with several small tags together.'],
                ['Underarms', 'Friction from movement and clothing makes tags common here.'],
                ['Eyelids', 'Small tags near the eyes need careful, precise removal.'],
                ['Groin And Inner Thighs', 'Tags in skin folds can rub and become irritated.'],
                ['Under The Breasts', 'Common in women, especially with friction and sweating.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Why Skinstitute',
            'h2' => 'Why Choose Skinstitute For Skin Tag Removal In Bhubaneswar?',
            'paras' => [
                'Skin tag removal is simple, but it should still be done by a dermatologist. Here is why patients choose us.',
            ],
            'items' => [
                ['A Dermatologist’s Check First', 'Every growth is examined to make sure it is really a skin tag and safe to remove.'],
                ['Precise Methods', 'Radiofrequency and laser allow controlled removal with minimal bleeding.'],
                ['A Comfortable Procedure', 'Numbing is used as needed so that the procedure is comfortable.'],
                ['Neat Results', 'Tags are removed carefully so that the skin heals with minimal marks.'],
                ['A Sterile Clinical Setting', 'Procedures are done with strict hygiene in a clinical setting.'],
            ],
        ],
        require __DIR__ . '/section-reviews.php',
        [
            'type' => 'timeline',
            'image' => 'services/dermatosurgery/skin-tag-removal-tray.webp',
            'image_alt' => 'Sterile tray prepared for skin tag removal',
            'eyebrow' => 'Step by step',
            'h2' => 'Skin Tag Removal At Skinstitute: Step By Step',
            'paras' => [
                'Skin tag removal is a short clinic procedure. This is how it usually goes:',
            ],
            'items' => [
                ['Examination', 'The doctor checks each growth, often with dermoscopy, to confirm it is a skin tag.'],
                ['Planning', 'The method is chosen based on the number, size and site of the tags.'],
                ['Numbing', 'The area is numbed so that you feel little or no discomfort.'],
                ['Removal', 'Tags are removed with radiofrequency, laser or a fine snip, depending on what suits them best.'],
                ['Aftercare', 'You get simple instructions to keep the area clean while it heals.'],
            ],
            'after' => 'The procedure is quick, and most people return to their routine the same day. A small scab forms and falls off on its own as the skin heals.',
        ],
        [
            'type' => 'cards',
            'style' => 'blush',
            'eyebrow' => 'Who it suits',
            'h2' => 'Who Should Consider Skin Tag Removal?',
            'paras' => [
                'Skin tags do not have to be removed, but many people choose to for comfort or appearance:',
            ],
            'items' => [
                ['Tags That Catch On Clothes', 'Tags that rub on collars, bra straps or jewellery and become sore.'],
                ['Tags That Bleed Or Get Irritated', 'Twisted or irritated tags are best removed.'],
                ['Cosmetic Concern', 'Tags on the neck or face that affect how you feel about your appearance.'],
                ['Many Tags In One Area', 'Several tags can often be removed in the same session.'],
                ['A Growth That Has Changed', 'Any growth that changes in colour, size or shape should be checked by a doctor.'],
            ],
        ],
        [
            'type' => 'compare',
            'eyebrow' => 'Compare',
            'h2' => 'Skin Tag Vs. Mole: What’s The Difference?',
            'paras' => [
                'Skin tags and moles are both common, but they are different growths, and any mole that changes should be checked by a dermatologist. Learn more about <a href="/our-services/dermatosurgery/mole-surgery">mole removal</a> and <a href="/early-skin-cancer-detection">early skin cancer detection</a>.',
            ],
            'head' => [
                'Feature',
                'Mole',
                'Skin Tag',
            ],
            'rows' => [
                ['What It Is', 'A cluster of pigment cells', 'A soft growth of skin, collagen and blood vessels'],
                ['Shape', 'Flat or raised and firmly attached to the skin', 'Hangs from the skin on a thin stalk'],
                ['Colour', 'Brown or black', 'Flesh-coloured or light brown'],
                ['Common Sites', 'Anywhere on the body', 'Neck, underarms, eyelids and skin folds'],
                ['Needs A Check When', 'It changes in size, shape or colour', 'It bleeds, hurts or looks unusual'],
            ],
        ],
        [
            'type' => 'schedule',
            'eyebrow' => 'How long',
            'h2' => 'How Long Does Skin Tag Removal Take?',
            'paras' => [
                'Skin tag removal is one of the quickest procedures we do:',
            ],
            'items' => [
                ['Procedure', 'Most tags are removed in a single short session.', 'One session'],
                ['Healing', 'The treated spot forms a small scab that falls off on its own.', 'Days to a few weeks'],
                ['New Tags', 'New tags can form over time and can be removed when they appear.', 'As needed'],
            ],
        ],
        [
            'type' => 'panel',
            'eyebrow' => 'Aftercare',
            'h2' => 'Aftercare After Skin Tag Removal',
            'paras' => [
                'Skin tag removal needs very little aftercare. These simple steps help the skin heal well:',
            ],
            'items' => [
                ['Keep It Clean And Dry:', 'Gently clean the area and pat it dry.'],
                ['Use The Prescribed Ointment:', 'Apply any cream or ointment the doctor advises.'],
                ['Do Not Pick The Scab:', 'Let it fall off naturally to avoid marks.'],
                ['Avoid Friction:', 'Loose clothing helps treated areas on the neck and underarms heal.'],
                ['Use Sun Protection:', 'Protect treated areas on the face and neck from the sun.'],
            ],
        ],
        [
            'type' => 'cards',
            'style' => 'plum',
            'eyebrow' => 'Methods',
            'h2' => 'Skin Tag Removal Methods At Skinstitute',
            'paras' => [
                'The method is chosen for each tag according to its size and site:',
            ],
            'items' => [
                ['Radiofrequency Removal:', 'A fine radiofrequency tip removes the tag with minimal bleeding. Read about <a href="/rf-vs-laser-vs-electrocautery-which-works-best-for-skin">RF vs laser vs electrocautery</a>.'],
                ['Laser Removal:', 'Laser energy can be used to remove skin tags in suitable cases.'],
                ['Snip Removal:', 'Small tags with a thin stalk can be snipped off after numbing.'],
                ['Removal Of Multiple Tags:', 'Several tags can often be treated in one visit.'],
                ['Checks For Other Growths:', 'Warts, moles and other lesions are identified and treated appropriately. See <a href="/our-services/dermatosurgery/wart-treatment">wart treatment</a>.'],
            ],
        ],
        [
            'type' => 'media',
            'image' => 'services/dermatosurgery/skin-tag-vs-mole.webp',
            'image_alt' => 'Illustration of a skin tag compared with a mole',
            'h4' => 'In Summary',
            'paras' => [
                'Skin tags are harmless, but they can be annoying, and removing them is quick and simple in the right hands. Avoid cutting or tying them at home, as this can cause bleeding, infection and scarring. A dermatologist can confirm the diagnosis and remove them safely.',
                'For more on methods and recovery, read our guide on <a href="/skin-tag-mole-removal-safe-methods-recovery">safe skin tag and mole removal</a>.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Skin Tag Removal Today',
            'paras' => [
                'If skin tags are catching on your clothes or bothering you every time you look in the mirror, removing them is quick and simple. At Skinstitute, Dr. Kumar Abhishek will check each growth and remove your skin tags safely.',
                'Book your skin tag removal consultation in Bhubaneswar today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['Is skin tag removal painful?', 'The area is numbed before removal, so most people feel little or no pain.'],
        ['What is the skin tag removal cost?', 'The cost depends on the number, size and location of the tags and the method used. You get a clear estimate after the examination.'],
        ['Is laser skin tag removal better?', 'Laser and radiofrequency both work well. The best method depends on the size and site of your tags, and your doctor will suggest the right one.'],
        ['Will skin tags come back after removal?', 'A removed tag does not usually come back, but new tags can form over time, especially in areas of friction.'],
        ['Can I remove skin tags at home?', 'It is not advised. Cutting, tying or using unknown products can cause bleeding, infection and scars.'],
        ['Are skin tags dangerous?', 'Skin tags are harmless. Any growth that bleeds, changes or looks unusual should still be checked by a dermatologist.'],
        ['Where can I get skin tag removal near me in Bhubaneswar?', 'Skinstitute in Nayapalli, Bhubaneswar offers skin tag removal by a dermatologist with radiofrequency or laser.'],
    ],
    'related_links' => [
        ['Radio Frequency Surgery', 'our-services/dermatosurgery/radio-frequency-surgery', 'services/dermatosurgery/radio-frequency-surgery.webp'],
        ['Mole Surgery', 'our-services/dermatosurgery/mole-surgery', 'services/dermatosurgery/mole-surgery.webp'],
        ['Wart Treatment', 'our-services/dermatosurgery/wart-treatment', 'services/dermatosurgery/wart-treatment-video.webp'],
    ],
];
