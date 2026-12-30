<?php
/**
 * Psoriasis page content, taken from the live page theskinstitute.in/our-services/dermatologist-bhubaneswar/psoriasis/
 * Text is the live wording (a dash became "to"). The live page has no FAQ, so the FAQs below are written only from
 * this page's own text. Inline links go only to live pages from the migration sheet.
 */
return [
    'slug' => 'psoriasis-treatment', 'name' => 'Psoriasis', 'cat' => 'dermatology',
    'image' => 'treat-neck.webp',
    'image_alt' => 'Dermatology care for psoriasis at The Skinstitute, Bhubaneswar',
    'h1' => 'Psoriasis',
    'seo_title' => 'Understanding Psoriasis: Causes, Symptoms, and Treatments',
    'seo_desc' => 'Explore psoriasis, its causes, symptoms, and effective treatment options. Learn how to manage flare-ups and improve your skin health today.',
    'short' => 'The fast overproduction of skin cells that causes thick, red, scaly patches to grow on the skin’s surface.',
    'lead' => 'The fast overproduction of skin cells that causes thick, red, scaly patches to grow on the skin\'s surface is the hallmark of psoriasis, a persistent autoimmune skin disorder. Although these so-called plaques can appear anywhere on the body, the elbows, knees, scalp, lower back, and nails are the most typical places to find them.',
    'facts' => ['Type' => 'Autoimmune skin disorder', 'Common sites' => 'Elbows, knees, scalp, nails', 'Goal' => 'Fewer flare-ups'],
    'overview' => [],
    'steps' => [],
    'good_for' => ['Red, Scaly Patches', 'Thickened or Pitted Nails', 'Joint Pain and Swelling'],
    'not_for' => [],
    'faq_title' => ['Frequently Asked', 'Questions (FAQ)'],
    'sections' => [
        [
            'type' => 'media',
            'shape' => 'square',
            'reverse' => true,
            'image' => 'results/psoriasis-before-after.webp',
            'image_alt' => 'Before and after: successful treatment of psoriasis on the legs and elbows at Skinstitute',
            'h2' => 'Common Presentation: The typical presentation of psoriasis includes:',
            'paras' => [
                '<strong>Red patches of skin:</strong> These spots can hurt or itch and are frequently covered in silvery scales.',
                '<strong>Thickened or pitted nails:</strong> Psoriasis can cause pitting, which is characterized by tiny dents or holes the size of pinpricks, discolouration, or detachment from the nail bed.',
                '<strong>Joint pain and swelling:</strong> Psoriatic arthritis, a disorder that causes pain, stiffness, and swelling in the joints, can sometimes result from psoriasis that also affects the joints.',
            ],
        ],
        [
            'type' => 'reviews',
            'eyebrow' => 'Client reviews',
            'h2' => 'What People Says',
            'widget' => 'https://cdn.trustindex.io/loader.js?39fe88688a196865d726814595d',
            'items' => [],
        ],
        [
            'type' => 'cards',
            'style' => 'white',
            'eyebrow' => 'Treatment options',
            'h2' => 'Treatment Options:',
            'items' => [
                ['Topical treatments:', 'These are applied directly to the skin and include corticosteroids, retinoids, vitamin D analogs, and calcineurin inhibitors. Their goals are to reduce inflammation, slow down the proliferation of skin cells, and relieve symptoms.'],
                ['Phototherapy:', 'Often known as <a href="/our-services/dermatologist-bhubaneswar/phototherapy">light therapy</a>, is a medically supervised process that exposes the skin to ultraviolet (UV) radiation with the goal of reducing inflammation, slowing down skin cell proliferation, and improving psoriasis symptoms.'],
                ['Systemic drugs:', 'Oral or injectable drugs such as methotrexate, cyclosporine, retinoids, or <a href="/our-services/dermatologist-bhubaneswar/biologicals">biologics</a> may be recommended to suppress the immune system and reduce inflammation in moderate to severe instances of psoriasis that do not respond to topical therapies or light therapy.'],
                ['Lifestyle Modifications:', 'Psoriasis symptoms can be managed and <a href="/psoriasis-flare-ups-winter-symptoms-triggers-treatment">flare-ups</a> lessened by adopting specific lifestyle modifications, such as avoiding triggers (such as stress, certain drugs, infections, or skin injuries), eating a nutritious diet, managing stress, and abstaining from smoking and excessive alcohol use.'],
                ['Moisturizers and Emollients:', 'Frequent hydration of the skin can help relieve psoriasis-related dryness, itching, and irritation while also enhancing the general comfort and health of the skin.'],
            ],
        ],
        [
            'type' => 'media',
            'shape' => 'square',
            'image' => 'results/psoriasis-biologics-before-after.webp',
            'image_alt' => 'Before and after: severe psoriasis treated with biologics at Skinstitute',
            'paras' => [
                'It\'s important for individuals with psoriasis to work closely with a <a href="/our-services/dermatologist-bhubaneswar">dermatologist</a> to develop a personalized treatment plan tailored to their specific needs and symptoms. While there is no cure for psoriasis, various treatment options can help control symptoms, reduce flare-ups, and improve overall quality of life.',
            ],
        ],
        [
            'type' => 'cta',
            'eyebrow' => 'Book now',
            'h2' => 'Book Your Psoriasis Consultation Today',
            'paras' => [
                '<a href="/contact-us">Contact us</a> to book your appointment and start your transformation today.',
            ],
            'button' => 'Book Now',
        ],
    ],
    'faqs' => [
        ['What is psoriasis?', 'Psoriasis is a long-lasting autoimmune skin disorder in which skin cells are made too fast, causing thick, red, scaly patches called plaques.'],
        ['Where does psoriasis usually appear?', 'Plaques can appear anywhere on the body, but the elbows, knees, scalp, lower back and nails are the most common places.'],
        ['Can psoriasis affect the nails and joints?', 'Yes. It can cause pitting, discolouration or lifting of the nails. In some people it also affects the joints as psoriatic arthritis, with pain, stiffness and swelling.'],
        ['How is psoriasis treated?', 'Options include topical treatments, phototherapy, systemic medicines such as methotrexate, cyclosporine, retinoids or biologics for moderate to severe cases, lifestyle changes and regular moisturizing.'],
        ['Can psoriasis be cured?', 'There is no cure for psoriasis, but treatment can control the symptoms, reduce flare-ups and improve quality of life.'],
        ['How can I reduce psoriasis flare-ups?', 'Avoid triggers such as stress, certain medicines, infections and skin injuries, eat a nutritious diet, avoid smoking and excess alcohol, and keep the skin well moisturized.'],
    ],
    // Other treatments: live pages from the migration sheet only.
    'related_links' => [
        ['Biologicals', 'our-services/dermatologist-bhubaneswar/biologicals', 'services/dermatologist/psoriasis-biologics.webp'],
        ['Phototherapy', 'our-services/dermatologist-bhubaneswar/phototherapy', 'derm-phototherapy.webp'],
        ['Geriatric Dermatology', 'our-services/dermatologist-bhubaneswar/geriatic-dermatology', 'about-skin.webp'],
    ],
];
