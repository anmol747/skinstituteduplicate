<?php
/**
 * Service category pages at the live site's URLs (/our-services/<slug>).
 * Text is taken from the matching page on theskinstitute.in. Card lines come from
 * the live category page, completed from each treatment's own live page where the
 * live card was cut short or held placeholder text.
 */
$service_categories = [
    'asthetics' => [
        'path'        => 'our-services/asthetics/',
        'seo_title'   => 'Aesthetic Treatments for Youthful Skin | The Skinstitute',
        'seo_desc'    => 'Revitalize your beauty with aesthetic treatments at The Skinstitute. From Botox to fillers, get youthful, radiant results safely.',
        'crumb'       => 'Aesthetic Treatments',
        'eyebrow'     => 'Aesthetics',
        'title'       => 'Aesthetic treatments',
        'title_em'    => 'in Bhubaneswar.',
        'pill'        => 'aes-hydrafacial.jpg',
        'lead'        => 'Rediscover confidence with advanced aesthetic treatments in Bhubaneswar at Skinstitute. Our goal is to help you look naturally radiant through safe, dermatologist-led cosmetic procedures that enhance your features, improve skin texture, and restore youthful glow, all while maintaining authenticity and balance.',
        'list_title'  => 'Aesthetic',
        'list_em'     => 'treatments we offer.',
        'items' => [
            ['Botulinum Toxin', 'our-services/asthetics/botulinum-toxin', 'Botulinum Toxin isn’t just about looking younger; it’s about reclaiming confidence and feeling your best.', 'services/asthetics/botulinum-toxin.webp'],
            ['Microbotox', 'our-services/asthetics/microbotox', 'Microbotox, also known as intradermal botulinum toxin or mesobotox, is a specialized technique in cosmetic dermatology that involves injecting small doses of botulinum toxin into the superficial layers of the skin.', 'services/asthetics/microbotox.webp'],
            ['Hydrafacial', 'our-services/asthetics/hydrafacial', 'A popular non-invasive skincare procedure called a HydraFacial includes cleansing, extraction, exfoliation, hydration, and antioxidant protection.', 'services/asthetics/hydrafacial.webp'],
            ['Dark Circle Treatment', 'our-services/asthetics/dark-circle-treatment', 'Dark circles under the eyes are a common cosmetic concern that can be caused by various factors.', 'services/asthetics/dark-circle-treatment.webp'],
            ['Glutathione', 'our-services/asthetics/glutathione-treatment', 'Known as the “master antioxidant,” glutathione has become well-known due to reports of its ability to lighten skin.', 'services/asthetics/glutathione-treatment.webp'],
            ['Thread Lift', 'our-services/asthetics/thread-lift', 'A minimally invasive cosmetic technique called thread lift, sometimes referred to as a “lunchtime lift” or “non-surgical facelift,” uses specialized threads to lift and tighten sagging facial tissues.', 'services/asthetics/thread-lift.webp'],
            ['Vampire Lift', 'our-services/asthetics/vampire-lift', 'The Vampire Lift, also known as Platelet-Rich Plasma (PRP) therapy with microneedling, is a cosmetic procedure that harnesses the healing properties of the patient’s own blood to rejuvenate the skin.', 'services/asthetics/vampire-lift.webp'],
            ['Platelet Rich Plasma in Face', 'our-services/asthetics/platelet-rich-plasma-in-face', 'In the realm of dermatology, platelet rich plasma (PRP) therapy has shown promise, especially for facial rejuvenation.', 'home/offer-prp-hair.webp'],
            ['Exosome Mesotherapy', 'our-services/lasers/exosome-mesotherapy', 'If you’re dealing with hair thinning, scalp inflammation, or poor hair regrowth, even after trying conventional treatments, Exosome Mesotherapy may be the solution to all your concerns.', 'services/asthetics/exosome-mesotherapy.webp'],
            ['Chemical Peeling', 'our-services/asthetics/chemical-peeling', 'If your skin has been negatively impacted by pigmentation, acne scars, dullness, or uneven skin tone, it’s time to think about The Skinstitute’s Chemical Peeling Treatment.', 'services/asthetics/chemical-peeling.webp'],
            ['Micro Needling', 'our-services/asthetics/micro-needling', 'Collagen induction therapy, another name for microneedling, involves making tiny punctures in the skin with a specialized tool that contains incredibly fine needles.', 'services/asthetics/micro-needling.webp'],
            ['Double Chin Reduction', 'our-services/asthetics/double-chin-reduction', 'Submental fullness, also referred to medically as a double chin, is a prevalent worry among those looking to improve their appearance.', 'services/asthetics/double-chin-reduction.webp'],
            ['Dermal Fillers', 'our-services/asthetics/dermal-fillers', 'Since dermal fillers provide flexible treatments for a variety of issues and rejuvenate the appearance of the skin, they have emerged as a key component of aesthetic dermatology.', 'services/asthetics/dermal-fillers.webp'],
            ['Exosomes', 'our-services/trichology-bhubaneswar/exosomes', 'Tiny extracellular vesicles called exosomes, which are produced from stem cells, have become a potentially effective treatment for hair loss.', 'services/asthetics/exosomes.webp'],
            ['Skin Booster', 'our-services/asthetics/skin-booster', 'Skin boosters provide a flexible and efficient way to get bright, youthful-looking skin, revolutionizing the area of cosmetic dermatology.', 'services/asthetics/skin-booster.webp'],
            ['Low Level Laser Therapy With Face Mask', 'our-services/asthetics/low-level-laser-therapy-with-face-mask', 'Low-Level Laser Therapy (LLLT), sometimes referred to as photobiomodulation or cold laser therapy, is a non-invasive medical procedure that stimulates cellular activity and encourages tissue regeneration.', 'step-treat.webp'],
        ],
        'time' => '30 min',
        'why' => [
            'label' => 'Why Skinstitute',
            'title' => 'Why choose Skinstitute for aesthetic care?',
            'text'  => 'At Skinstitute, artistry meets science. Every treatment is planned and performed by board-certified dermatologists using US-FDA-approved products and devices. Whether it’s restoring volume, reducing wrinkles, or refining skin tone, our experts tailor each session to your skin’s unique needs.',
            'points_title' => 'What makes our approach unique',
            'points' => [
                'Personalized skin assessment and digital imaging',
                'Medical-grade hygiene and transparent consultation',
                'Combination treatments for holistic results',
                'Focus on long-term skin health, not just quick fixes',
            ],
            'note' => 'Each service is performed under expert guidance in our Bhubaneswar clinic, ensuring safety, comfort, and precision every step of the way.',
        ],
        'book' => [
            'title' => 'Book your consultation today',
            'text'  => 'Your skin deserves the best care. Trust Skinstitute, the leading clinic for aesthetic treatments in Bhubaneswar, for customized solutions that deliver visible and lasting beauty.',
            'text2' => 'Contact us to book your appointment and start your transformation today. Explore expert skincare advice on our <a href="{blog}">skincare blog</a>.',
        ],
        'faqs' => [
            ['Are aesthetic treatments safe for all skin types?', 'Yes. Our procedures are dermatologist-supervised and safe for Indian skin tones, using globally tested equipment and products.'],
            ['How long do aesthetic results last?', 'Depending on the treatment, from peels to PRP, results may last anywhere between 3 months to 1 year with proper care.'],
            ['Can I combine laser and aesthetic treatments?', 'Absolutely. We often combine <a href="{lasers}">laser skin treatments</a> with facials or PRP for enhanced, longer-lasting outcomes.'],
            ['What’s the recovery time after aesthetic procedures?', 'Most are non-surgical and involve little to no downtime. Mild redness may occur but fades within hours.'],
            ['How much do aesthetic treatments cost in Bhubaneswar?', 'Costs vary by procedure and number of sessions. Visit our clinic or contact us for personalized pricing.'],
        ],
    ],
];
