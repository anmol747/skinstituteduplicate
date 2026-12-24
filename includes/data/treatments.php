<?php
/**
 * Treatment categories and treatments.
 * 'featured' => true treatments have full page content.
 * Others use the category's standard page content.
 * Please have the doctor review all medical text before launch.
 */

$categories = [
    'dermatology' => [
        'name'  => 'Clinical dermatology',
        'short' => 'Dermatology',
        'icon'  => 'face',
        'image' => 'treat-calm.jpg',
        'intro' => 'Diagnosis and medical care for skin, hair and nail conditions, from acne and fungal infections to psoriasis and vitiligo.',
        'body'  => 'Clinical dermatology starts with a careful examination. Dr Kumar Abhishek looks at your skin, asks about your history and, where needed, uses dermoscopy or tests to confirm what is going on before suggesting medicines or procedures.',
    ],
    'aesthetics' => [
        'name'  => 'Aesthetics',
        'short' => 'Aesthetics',
        'icon'  => 'drop',
        'image' => 'treat-complexion.jpg',
        'intro' => 'Facials, peels, injectables and skin boosters that refresh tired, dull or ageing skin while keeping your face looking like you.',
        'body'  => 'Aesthetic treatments are planned after a consultation so that the right option is chosen for your skin type, concern and budget. Results build gradually and are reviewed at follow-up visits.',
    ],
    'lasers' => [
        'name'  => 'Lasers',
        'short' => 'Lasers',
        'icon'  => 'laser',
        'image' => 'treat-laser.jpg',
        'intro' => 'Laser hair reduction, pigment and tattoo removal, toning, carbon peels and CO2 resurfacing, with settings matched to Indian skin.',
        'body'  => 'Laser settings depend on your skin type, the concern being treated and how your skin responds. A test spot may be done first, and most laser treatments are done as a course of sessions spaced a few weeks apart.',
    ],
    'trichology' => [
        'name'  => 'Trichology',
        'short' => 'Hair care',
        'icon'  => 'hair',
        'image' => 'treat-profile.jpg',
        'intro' => 'Care for hair fall, thinning and pattern hair loss, starting with a scalp examination and a plan built around the cause.',
        'body'  => 'Hair loss has many causes, including genetics, stress, nutrition, hormones and scalp conditions. Treatment is chosen after a scalp examination and, when needed, blood tests.',
    ],
    'dermatosurgery' => [
        'name'  => 'Dermatosurgery',
        'short' => 'Dermatosurgery',
        'icon'  => 'scalpel',
        'image' => 'treat-renewed.jpg',
        'intro' => 'Minor skin procedures for scars, moles, warts, cysts, keloids, earlobes and more, done in the clinic under local anaesthesia.',
        'body'  => 'Dermatosurgical procedures are minor operations on the skin. Most take less than an hour under local anaesthesia, and you go home the same day with clear wound-care instructions.',
    ],
];

/** Standard steps used on treatment pages without their own steps. */
$default_steps = [
    ['Consultation', 'Dr Kumar Abhishek examines your skin, asks about your health and confirms what needs treating.'],
    ['Your plan', 'You get a clear plan with the number of sessions, what to expect and the cost before you agree.'],
    ['Treatment', 'The procedure is done at the clinic with your comfort and safety checked at every step.'],
    ['Follow-up', 'Review visits check how your skin is responding and adjust the plan when needed.'],
];

$treatments = [
    // ---------- Clinical dermatology ----------
    [
        'slug' => 'acne-treatment', 'name' => 'Acne treatment', 'cat' => 'dermatology', 'featured' => true,
        'image' => 'treat-calm.jpg',
        'short' => 'Medical treatment to calm active breakouts and prevent new ones, planned for your skin type.',
        'lead'  => 'Acne is a medical skin condition, not a hygiene problem. The right mix of medicines, skin care and in-clinic procedures can bring it under control and lower the risk of marks and scars.',
        'facts' => ['Visit' => 'About 20 minutes', 'Plan' => 'Reviewed every few weeks', 'Downtime' => 'None for most medicines'],
        'overview' => [
            'Acne happens when oil, dead skin and bacteria block the pores, causing inflammation. Hormones, genetics, some medicines, stress and the wrong products can all make it worse.',
            'Your plan may include creams, oral medicines, a simple skin care routine and, when it helps, chemical peels or laser acne reduction. Treating acne early is the best way to prevent scarring.',
        ],
        'steps' => [
            ['Skin check', 'Your type and grade of acne is assessed, along with triggers such as products, diet or hormones.'],
            ['Medical plan', 'Creams and, if needed, oral medicines are prescribed, with clear instructions on how to use them.'],
            ['In-clinic support', 'Peels, extractions or laser sessions may be added to speed up clearing.'],
            ['Review', 'Follow-up visits track progress and slowly shift you to a maintenance routine.'],
        ],
        'good_for' => ['Whiteheads and blackheads', 'Red, painful pimples', 'Acne on the back or chest', 'Adult and hormonal acne'],
        'not_for'  => ['Picking or squeezing at home', 'Starting strong medicines without supervision', 'Treating deep scars before acne is controlled'],
        'faqs' => [
            ['How long before I see results?', 'Most people notice fewer new breakouts within 6 to 8 weeks of following the plan. Acne medicines work slowly, so stopping early is the most common reason they fail.'],
            ['Will my acne come back?', 'Acne can return, especially with hormonal changes. A simple maintenance routine helps keep it under control after it clears.'],
            ['Do I need to change my diet?', 'For some people, high-sugar foods and some dairy products can make acne worse. Your dermatologist will tell you if this applies to you.'],
        ],
    ],
    ['slug' => 'psoriasis-treatment', 'name' => 'Psoriasis', 'cat' => 'dermatology', 'short' => 'Long-term care for scaly, itchy patches, with creams, phototherapy and newer medicines when needed.'],
    ['slug' => 'vitiligo-treatment', 'name' => 'Vitiligo', 'cat' => 'dermatology', 'short' => 'Medical treatment and phototherapy to stop white patches from spreading and help colour return.'],
    ['slug' => 'fungal-infection-treatment', 'name' => 'Fungal infection', 'cat' => 'dermatology', 'short' => 'Correct diagnosis and a full course of treatment for ringworm and other stubborn fungal infections.'],
    ['slug' => 'phototherapy', 'name' => 'Phototherapy', 'cat' => 'dermatology', 'short' => 'Controlled light treatment for conditions such as psoriasis, vitiligo and eczema.'],
    ['slug' => 'dermoscopy', 'name' => 'Dermoscopy', 'cat' => 'dermatology', 'short' => 'A magnified skin examination to study moles, pigment, hair and scalp conditions more closely.'],
    ['slug' => 'geriatric-dermatology', 'name' => 'Geriatric skin care', 'cat' => 'dermatology', 'short' => 'Gentle care for dryness, itching, thinning skin and skin growths that come with age.'],
    ['slug' => 'biologicals', 'name' => 'Biologicals', 'cat' => 'dermatology', 'short' => 'Advanced targeted medicines for severe skin conditions, when standard treatments are not enough.'],
    ['slug' => 'venereology', 'name' => 'Venereology', 'cat' => 'dermatology', 'short' => 'Private, respectful diagnosis and treatment of sexually transmitted infections.'],

    // ---------- Aesthetics ----------
    [
        'slug' => 'hydrafacial', 'name' => 'Hydrafacial', 'cat' => 'aesthetics', 'featured' => true,
        'image' => 'blog-serum.jpg',
        'short' => 'A deep cleanse, gentle exfoliation and hydrating serums in one relaxing session.',
        'lead'  => 'A Hydrafacial cleans, exfoliates and hydrates the skin in one visit. It suits most skin types and is a good way to refresh dull, congested or tired-looking skin.',
        'facts' => ['Session' => '30 to 45 minutes', 'How often' => 'Single visit or monthly', 'Downtime' => 'None'],
        'overview' => [
            'The treatment uses a handpiece that cleans and exfoliates the skin, removes debris from the pores with gentle suction, and then infuses hydrating and antioxidant serums.',
            'Most people leave with brighter, smoother-feeling skin and can return to work the same day. It can be combined with other treatments in your plan.',
        ],
        'steps' => [
            ['Cleanse', 'Makeup and surface oil are removed and the skin is gently exfoliated.'],
            ['Extract', 'Painless suction lifts dirt and oil out of congested pores.'],
            ['Hydrate', 'Serums matched to your skin are infused to hydrate and nourish.'],
            ['Protect', 'A soothing finish and sunscreen, with advice on care for the next few days.'],
        ],
        'good_for' => ['Dull or tired-looking skin', 'Blackheads and congested pores', 'Dry or dehydrated skin', 'A glow before an event'],
        'not_for'  => ['Active, inflamed acne or infection', 'Skin that is sunburnt or irritated', 'Right after a peel or laser session'],
        'faqs' => [
            ['Does a Hydrafacial hurt?', 'No. Most people find it relaxing. The suction feels like a light, cool pull on the skin.'],
            ['How soon will I see a difference?', 'Many people notice brighter, smoother skin straight away. Regular sessions help keep the results.'],
            ['Can I wear makeup afterwards?', 'It is best to keep the skin clean for the rest of the day and restart makeup the next morning.'],
        ],
    ],
    [
        'slug' => 'chemical-peel', 'name' => 'Chemical peeling', 'cat' => 'aesthetics', 'featured' => true,
        'image' => 'treat-complexion.jpg',
        'short' => 'Controlled exfoliation that improves dull skin, uneven tone, acne marks and texture.',
        'lead'  => 'A chemical peel uses a carefully chosen solution to remove the top layers of dead skin. As the skin renews, it looks clearer, brighter and more even.',
        'facts' => ['Session' => '20 to 30 minutes', 'Course' => 'Usually 3 to 6 sessions', 'Downtime' => 'Light flaking for a few days'],
        'overview' => [
            'Different peels work at different depths. The type and strength of peel is chosen for your skin type and concern, whether that is acne, pigmentation, tan or fine lines.',
            'Most peels are done as a series a few weeks apart. Sun protection between sessions is essential to get the best result and avoid darkening.',
        ],
        'steps' => [
            ['Skin prep', 'You may be asked to use a prep cream for a week or two before your first peel.'],
            ['Cleanse and apply', 'The skin is cleaned and the peel is applied for a set time while it is watched closely.'],
            ['Neutralise', 'The peel is removed or neutralised and a calming cream is applied.'],
            ['Aftercare', 'Gentle cleansing, moisturiser and strict sunscreen while the skin renews.'],
        ],
        'good_for' => ['Acne and acne marks', 'Tanning and uneven tone', 'Dull, rough texture', 'Early fine lines'],
        'not_for'  => ['Skin with an active infection or cold sore', 'Recent heavy sun exposure', 'Some medicines that make skin sensitive'],
        'faqs' => [
            ['Will my skin peel a lot?', 'With most light and medium peels, there is mild dryness or flaking for 3 to 7 days. Deeper peels peel more.'],
            ['Are peels safe for Indian skin?', 'Yes, when the right peel and strength are chosen and sun care is followed. This is why a consultation comes first.'],
            ['When can I go back to work?', 'Usually the same day or the next day for light peels.'],
        ],
    ],
    [
        'slug' => 'botulinum-toxin', 'name' => 'Botulinum toxin', 'cat' => 'aesthetics', 'featured' => true,
        'image' => 'treat-neck.jpg',
        'short' => 'Precise injections that soften forehead lines, frown lines and crow\'s feet.',
        'lead'  => 'Botulinum toxin injections relax the small muscles that cause expression lines. Done well, the result is softer lines and a rested look, not a frozen face.',
        'facts' => ['Session' => '15 to 20 minutes', 'Results' => 'Seen in 3 to 7 days', 'Lasts' => 'Usually 3 to 4 months'],
        'overview' => [
            'Small amounts are injected into chosen muscles with a very fine needle. The effect builds over a few days and wears off gradually, so treatment is repeated to keep results.',
            'It can also be used in other ways, such as reducing heavy sweating. Your dermatologist will check whether it is suitable for you and where it should be placed.',
        ],
        'steps' => [
            ['Assessment', 'Your lines, muscle movement and goals are discussed and photographed.'],
            ['Marking', 'Injection points are planned to keep your natural expressions.'],
            ['Injections', 'A few quick, fine-needle injections, usually with little discomfort.'],
            ['Review', 'A check after about two weeks to see the result and fine-tune if needed.'],
        ],
        'good_for' => ['Forehead lines', 'Frown lines between the brows', 'Crow\'s feet', 'Heavy underarm sweating'],
        'not_for'  => ['Pregnancy or breastfeeding', 'Some nerve and muscle conditions', 'Lines that are present even at rest and very deep'],
        'faqs' => [
            ['Will I look frozen?', 'Not when the dose and placement are planned carefully. The aim is softer lines with natural movement.'],
            ['Is there any downtime?', 'Most people go back to normal activities the same day. Avoid rubbing the area and heavy exercise for the rest of the day.'],
            ['How long does it last?', 'Usually about 3 to 4 months, after which the muscles slowly return to normal.'],
        ],
    ],
    ['slug' => 'microbotox', 'name' => 'Microbotox', 'cat' => 'aesthetics', 'short' => 'Tiny, shallow injections that refine pores and oil and give the skin a smoother finish.'],
    ['slug' => 'dark-circle-treatment', 'name' => 'Dark circle treatment', 'cat' => 'aesthetics', 'short' => 'Peels, lasers or fillers chosen after finding the cause of dark circles.'],
    ['slug' => 'glutathione', 'name' => 'Glutathione', 'cat' => 'aesthetics', 'short' => 'Antioxidant treatment offered after a consultation about your goals and health.'],
    ['slug' => 'thread-lift', 'name' => 'Thread lift', 'cat' => 'aesthetics', 'short' => 'Dissolving threads that lift and support mild sagging of the face and jawline.'],
    ['slug' => 'vampire-lift', 'name' => 'Vampire lift', 'cat' => 'aesthetics', 'short' => 'A PRP facial that uses your own platelets to improve texture and glow.'],
    ['slug' => 'platelet-rich-plasma', 'name' => 'Platelet rich plasma', 'cat' => 'aesthetics', 'short' => 'PRP from your own blood, used for skin rejuvenation and acne scars.'],
    ['slug' => 'microneedling', 'name' => 'Microneedling', 'cat' => 'aesthetics', 'short' => 'Fine needles that trigger collagen to improve acne scars, pores and texture.'],
    ['slug' => 'low-level-laser-therapy', 'name' => 'Low level laser therapy with face mask', 'cat' => 'aesthetics', 'short' => 'Gentle LED light therapy to calm skin and support healing after treatments.'],
    ['slug' => 'double-chin-reduction', 'name' => 'Double chin reduction', 'cat' => 'aesthetics', 'short' => 'Non-surgical options to reduce fullness under the chin and define the jawline.'],
    ['slug' => 'dermal-fillers', 'name' => 'Dermal fillers', 'cat' => 'aesthetics', 'short' => 'Hyaluronic acid fillers to restore lost volume and soften deep folds.'],
    ['slug' => 'exosomes-treatment', 'name' => 'Exosomes treatment', 'cat' => 'aesthetics', 'short' => 'An advanced skin renewal treatment, often paired with microneedling.'],
    ['slug' => 'skin-booster', 'name' => 'Skin booster', 'cat' => 'aesthetics', 'short' => 'Micro-injections of hydrating ingredients for plump, dewy, healthier-looking skin.'],

    // ---------- Lasers ----------
    [
        'slug' => 'laser-hair-removal', 'name' => 'Laser hair removal', 'cat' => 'lasers', 'featured' => true,
        'image' => 'treat-laser.jpg',
        'short' => 'Long-term reduction of unwanted hair on the face and body, with settings for Indian skin.',
        'lead'  => 'Laser hair reduction targets the hair root so that fewer, finer hairs grow back. It is one of the most requested treatments at the clinic, for both women and men.',
        'facts' => ['Session' => '15 to 60 minutes', 'Course' => 'Usually 6 to 8 sessions', 'Downtime' => 'None for most people'],
        'overview' => [
            'Laser light is absorbed by the pigment in the hair and heats the follicle, slowing its ability to grow hair. Because hair grows in cycles, several sessions are needed to treat each follicle at the right time.',
            'The settings are chosen for your skin type and hair colour. Most people see a steady drop in hair growth over the course, with occasional maintenance sessions afterwards.',
        ],
        'steps' => [
            ['Consult and test', 'Your skin and hair are checked and a small test area may be treated first.'],
            ['Prepare', 'Shave the area a day before. Avoid waxing, threading and sun tanning between sessions.'],
            ['Treatment', 'The laser is passed over the area with cooling to keep you comfortable.'],
            ['Repeat', 'Sessions are spaced a few weeks apart to follow the natural hair cycle.'],
        ],
        'good_for' => ['Underarms, arms and legs', 'Upper lip, chin and face', 'Beard line shaping', 'Back and chest'],
        'not_for'  => ['Very light, grey or white hair', 'Recently tanned or sunburnt skin', 'Areas with active infection'],
        'faqs' => [
            ['Is laser hair removal permanent?', 'It gives long-term hair reduction. Most people have far less hair after a full course, and a few may need occasional top-up sessions.'],
            ['Does it hurt?', 'Most people feel a quick snap like a rubber band. Cooling makes it comfortable, and sensitive areas can be numbed.'],
            ['Is it safe for darker skin?', 'Yes, when the right laser and settings are used. Your skin type is checked before the first session.'],
        ],
    ],
    [
        'slug' => 'laser-toning', 'name' => 'Laser toning', 'cat' => 'lasers', 'featured' => true,
        'image' => 'about-glow.jpg',
        'short' => 'Gentle laser sessions that even out pigmentation, tan and dull skin tone.',
        'lead'  => 'Laser toning uses low-energy laser pulses to break up excess pigment and brighten the skin. It is gentle, quick and suits busy schedules.',
        'facts' => ['Session' => '20 to 30 minutes', 'Course' => 'Usually 4 to 8 sessions', 'Downtime' => 'Mild redness for a few hours'],
        'overview' => [
            'The laser targets pigment in the skin without harming the surface. Over a series of sessions, tan, dark patches and uneven tone slowly fade.',
            'Melasma and deep pigmentation can be stubborn and may come back with sun exposure, so laser toning is usually combined with creams and strict sun protection.',
        ],
        'steps' => [
            ['Diagnosis', 'The type and depth of pigmentation is checked, sometimes with dermoscopy.'],
            ['Plan', 'Laser sessions are combined with the right creams and sunscreen.'],
            ['Session', 'A quick, comfortable treatment with a warm, prickly feeling.'],
            ['Maintain', 'Sun care and occasional sessions help keep the results.'],
        ],
        'good_for' => ['Tanning and dull skin', 'Freckles and sun spots', 'Melasma as part of a plan', 'Uneven skin tone'],
        'not_for'  => ['Skin that is irritated or sunburnt', 'Skipping sunscreen between sessions', 'Unchecked moles or growths'],
        'faqs' => [
            ['How many sessions will I need?', 'Most people need a series of 4 to 8 sessions. Your dermatologist will advise after seeing your skin.'],
            ['Can pigmentation come back?', 'Yes, especially melasma, which is why daily sunscreen and maintenance care are part of the plan.'],
            ['Can I go to work after a session?', 'Yes. Any mild redness usually settles within a few hours.'],
        ],
    ],
    ['slug' => 'laser-tattoo-removal', 'name' => 'Laser tattoo removal', 'cat' => 'lasers', 'short' => 'Laser sessions that break tattoo ink into tiny particles the body slowly clears.'],
    ['slug' => 'laser-carbon-peel', 'name' => 'Laser carbon peel', 'cat' => 'lasers', 'short' => 'A carbon mask and laser that deep-clean pores and leave the skin brighter.'],
    ['slug' => 'laser-birthmark-removal', 'name' => 'Laser birthmark removal', 'cat' => 'lasers', 'short' => 'Laser treatment to lighten certain pigmented birthmarks after assessment.'],
    ['slug' => 'laser-beard-shaping', 'name' => 'Laser beard shaping', 'cat' => 'lasers', 'short' => 'Clean, defined beard lines on the cheeks and neck with laser hair reduction.'],
    ['slug' => 'laser-acne-reduction', 'name' => 'Laser acne reduction', 'cat' => 'lasers', 'short' => 'Laser sessions that calm active acne and reduce oiliness alongside medical care.'],
    ['slug' => 'freckles-lentigines-removal', 'name' => 'Freckles and lentigines removal', 'cat' => 'lasers', 'short' => 'Targeted laser treatment for freckles, sun spots and age spots.'],
    ['slug' => 'co2-laser', 'name' => 'CO2 laser', 'cat' => 'lasers', 'short' => 'Fractional CO2 resurfacing for acne scars, deep texture and skin growths.'],

    // ---------- Trichology ----------
    [
        'slug' => 'prp-hair-treatment', 'name' => 'PRP for hair', 'cat' => 'trichology', 'featured' => true,
        'image' => 'treat-profile.jpg',
        'short' => 'Platelet rich plasma from your own blood, used to support thinning hair.',
        'lead'  => 'PRP for hair uses a concentrate of platelets from your own blood, injected into the scalp. It is often part of a plan for pattern hair loss and thinning.',
        'facts' => ['Session' => '45 to 60 minutes', 'Course' => 'Usually 3 to 4 monthly sessions', 'Downtime' => 'Mild scalp soreness for a day'],
        'overview' => [
            'A small amount of blood is taken and spun to separate the platelet-rich plasma. This is injected into thinning areas of the scalp to support the hair follicles.',
            'PRP works best as part of a complete plan that may also include medicines and nutrition advice. Results build slowly over several months.',
        ],
        'steps' => [
            ['Scalp check', 'The cause and pattern of hair loss is checked, with blood tests if needed.'],
            ['Prepare PRP', 'A small blood sample is processed to collect the platelet-rich plasma.'],
            ['Scalp injections', 'PRP is injected into the thinning areas, with numbing for comfort.'],
            ['Track progress', 'Photos at each visit show how your hair is responding.'],
        ],
        'good_for' => ['Male and female pattern hair loss', 'Early thinning at the crown or parting', 'Support alongside hair medicines'],
        'not_for'  => ['Complete baldness in an area', 'Some blood disorders', 'Active scalp infection'],
        'faqs' => [
            ['When will I see results?', 'Most people start seeing less hair fall and some improvement after 3 to 4 months.'],
            ['Is PRP painful?', 'The scalp is numbed first, so most people feel only mild discomfort.'],
            ['Do I still need medicines?', 'Often, yes. PRP usually works best together with the medicines your dermatologist prescribes.'],
        ],
    ],
    ['slug' => 'androgenetic-alopecia', 'name' => 'Androgenetic alopecia', 'cat' => 'trichology', 'short' => 'Treatment for male and female pattern hair loss, planned around the cause.'],
    ['slug' => 'exosome-mesotherapy', 'name' => 'Exosome mesotherapy', 'cat' => 'trichology', 'short' => 'Scalp micro-injections of active ingredients to support thinning hair.'],

    // ---------- Dermatosurgery ----------
    [
        'slug' => 'vitiligo-surgery', 'name' => 'Vitiligo surgery', 'cat' => 'dermatosurgery', 'featured' => true,
        'image' => 'step-patch.jpg',
        'short' => 'Grafting procedures that restore colour to stable white patches.',
        'lead'  => 'Vitiligo surgery moves healthy pigment cells from one area of your skin to stable white patches, helping colour return where medicines alone have not worked.',
        'facts' => ['Procedure' => 'About 1 to 2 hours', 'Anaesthesia' => 'Local', 'Recovery' => 'Dressing for about a week'],
        'overview' => [
            'Surgery is considered only when vitiligo has been stable, meaning no new or growing patches, for a period of time. Different grafting methods suit different patch sizes and sites.',
            'Colour returns gradually over weeks to months, often with phototherapy afterwards to help the new pigment spread.',
        ],
        'steps' => [
            ['Stability check', 'Your vitiligo history is reviewed to confirm the patches are stable.'],
            ['Choose method', 'The right grafting technique is selected for the size and site of the patch.'],
            ['Procedure', 'Done in the clinic under local anaesthesia, and you go home the same day.'],
            ['Healing and light', 'Dressings, follow-up visits and often phototherapy to help colour spread.'],
        ],
        'good_for' => ['Stable vitiligo patches', 'Patches that have not responded to medicines', 'Small to medium areas'],
        'not_for'  => ['Vitiligo that is still spreading', 'People prone to keloid scars', 'Active skin infection at the site'],
        'faqs' => [
            ['How do I know if my vitiligo is stable?', 'Usually when no new patches have appeared and existing ones have not grown for a period of time. Your dermatologist will confirm this.'],
            ['Is the procedure painful?', 'It is done under local anaesthesia, so you should feel little during the procedure.'],
            ['How soon does colour return?', 'Colour usually starts to return within a few weeks and keeps improving over several months.'],
        ],
    ],
    ['slug' => 'acne-scar-surgery', 'name' => 'Acne scar surgery', 'cat' => 'dermatosurgery', 'short' => 'Subcision, punch techniques and more to lift and smooth deep acne scars.'],
    ['slug' => 'keloid-treatment', 'name' => 'Keloid treatment', 'cat' => 'dermatosurgery', 'short' => 'Injections, cryotherapy or surgery to flatten raised, thick scars.'],
    ['slug' => 'nail-surgery', 'name' => 'Nail surgery', 'cat' => 'dermatosurgery', 'short' => 'Procedures for ingrown nails, nail growths and painful nail problems.'],
    ['slug' => 'mole-removal', 'name' => 'Mole removal', 'cat' => 'dermatosurgery', 'short' => 'Safe removal of moles after checking them, with a neat cosmetic finish.'],
    ['slug' => 'radiofrequency-surgery', 'name' => 'Radiofrequency surgery', 'cat' => 'dermatosurgery', 'short' => 'Precise removal of skin tags, warts and small growths with minimal marks.'],
    ['slug' => 'cyst-lipoma-excision', 'name' => 'Cyst and lipoma excision', 'cat' => 'dermatosurgery', 'short' => 'Removal of cysts and fatty lumps under local anaesthesia.'],
    ['slug' => 'wart-removal', 'name' => 'Wart treatment', 'cat' => 'dermatosurgery', 'short' => 'Cautery, cryotherapy or other methods to clear common and plantar warts.'],
    ['slug' => 'earlobe-repair', 'name' => 'Earlobe surgery', 'cat' => 'dermatosurgery', 'short' => 'Repair of torn or stretched earlobes, so you can wear earrings again.'],
    ['slug' => 'scar-revision', 'name' => 'Scar revision', 'cat' => 'dermatosurgery', 'short' => 'Procedures that improve the look of wide, raised or uneven scars.'],
    ['slug' => 'xanthelasma-removal', 'name' => 'Xanthelasma removal', 'cat' => 'dermatosurgery', 'short' => 'Removal of yellowish patches around the eyelids, with a check of the cause.'],
];

/** Photo pools so cards in one category do not all share one photo. */
$image_pools = [
    'dermatology'    => ['treat-calm.jpg', 'about-skin.jpg', 'step-consult.jpg', 'treat-neck.jpg', 'clinic-consult-room.jpg'],
    'aesthetics'     => ['treat-complexion.jpg', 'about-glow.jpg', 'treat-renewed.jpg', 'cta-portrait.jpg', 'blog-serum.jpg', 'aes-tray.jpg'],
    'lasers'         => ['treat-laser.jpg', 'clinic-device.jpg', 'step-treat.jpg', 'about-glow.jpg'],
    'trichology'     => ['treat-profile.jpg', 'hair-men.jpg', 'about-consult.jpg'],
    'dermatosurgery' => ['treat-renewed.jpg', 'step-patch.jpg', 'surg-tray.jpg', 'treat-neck.jpg', 'step-aftercare.jpg'],
];

/** Photos picked for a single treatment. These win over the pools above. */
$image_map = [
    'psoriasis-treatment'        => 'treat-neck.jpg',
    'vitiligo-treatment'         => 'step-consult.jpg',
    'phototherapy'               => 'derm-phototherapy.jpg',
    'dermoscopy'                 => 'derm-dermoscopy.jpg',
    'fungal-infection-treatment' => 'derm-nails.jpg',
    'venereology'                => 'clinic-consult-room.jpg',
    'hydrafacial'                => 'aes-hydrafacial.jpg',
    'chemical-peel'              => 'aes-peel.jpg',
    'microneedling'              => 'aes-microneedling.jpg',
    'dermal-fillers'             => 'aes-tray.jpg',
    'platelet-rich-plasma'       => 'hair-prp.jpg',
    'laser-hair-removal'         => 'laser-hair.jpg',
    'laser-tattoo-removal'       => 'laser-tattoo.jpg',
    'laser-carbon-peel'          => 'laser-carbon-peel.jpg',
    'prp-hair-treatment'         => 'hair-scalp-exam.jpg',
    'androgenetic-alopecia'      => 'hair-men.jpg',
    'exosome-mesotherapy'        => 'hair-prp.jpg',
    'nail-surgery'               => 'derm-nails.jpg',
    'mole-removal'               => 'derm-dermoscopy.jpg',
    'cyst-lipoma-excision'       => 'surg-tray.jpg',
    'earlobe-repair'             => 'surg-earlobe.jpg',
];
$pool_i = [];

/** Fill in defaults so every treatment has the fields a page needs. */
foreach ($treatments as &$t) {
    $cat = $categories[$t['cat']];
    $pool = $image_pools[$t['cat']];
    $n = $pool_i[$t['cat']] = ($pool_i[$t['cat']] ?? -1) + 1;
    $t += [
        'featured' => false,
        'image'    => $pool[$n % count($pool)],
        'lead'     => $t['short'] . ' Every plan at the clinic starts with a consultation with ' . $site['doctor'] . '.',
        'facts'    => ['Category' => $cat['name'], 'First step' => 'Consultation', 'Plan' => 'Made for you'],
        'overview' => [$cat['body'], 'Your dermatologist will explain whether this treatment suits you, how many sessions may be needed and what results you can expect before you decide.'],
        'steps'    => $default_steps,
        'good_for' => [],
        'not_for'  => [],
        'faqs'     => [
            ['Do I need a consultation first?', 'Yes. Every treatment starts with a consultation so the doctor can check that it is right for you.'],
            ['How much does it cost?', 'The cost depends on the area and the number of sessions you need. It is explained clearly after your consultation, before you agree to anything.'],
            ['How do I book?', 'Book online, call or send a WhatsApp message, and the clinic will confirm a time with you.'],
        ],
    ];
    if (isset($image_map[$t['slug']])) {
        $t['image'] = $image_map[$t['slug']];
    }
}
unset($t);
