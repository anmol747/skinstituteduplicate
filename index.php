<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'The Skinstitute | Dermatologist in Bhubaneswar | Dr Kumar Abhishek';
$page['body_class'] = 'page-home';
$page['preload'] = 'hero.jpg';
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
];
$steps = [
    ['Consult', 'A one to one consultation with Dr. Kumar Abhishek to understand your skin, hair or nail concern.', 'home/av-doctor.webp', '₹600 consultation'],
    ['Diagnose', 'A careful examination, with dermoscopy where it helps, and a clear written plan.', 'home/av-diagnose.webp', 'Dermoscopy'],
    ['Treat', 'Clinical, laser, aesthetic or surgical treatment, done in the clinic at Nayapalli.', 'home/av-treat.webp', 'Doctor led'],
    ['Follow up', 'Review visits and a home care routine so your results last.', 'home/av-care.webp', 'Aftercare'],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero hero--home" aria-labelledby="hero-title">
  <div class="hero__frame">
    <img class="hero__img" src="<?= e(img('hero.jpg')) ?>" alt="Woman receiving a gentle laser skin treatment" width="1920" height="1080" fetchpriority="high" data-hero-img>
    <div class="hero__shade" aria-hidden="true"></div>

    <div class="hero__content">
      <div class="hero__body">
        <span data-intro="details"><?= eyebrow('Healthy Skin', 'eyebrow--glass') ?></span>
        <h1 id="hero-title" class="hero__title">
          <span class="line"><span data-intro="title">Find out a new way</span></span>
          <span class="line"><span data-intro="title">to <span class="h-pill h-pill--hero"><img src="<?= e(img('home/pill-hero.webp')) ?>" alt="" width="460" height="200"></span> <em>traditional</em></span></span>
          <span class="line"><span data-intro="title"><em>skin care</em></span></span>
        </h1>
        <p class="hero__lead" data-intro="details">Embrace tradition with our holistic skincare services, blending ancient wisdom and modern techniques for radiant, rejuvenated skin.</p>
        <div class="hero__actions" data-intro="actions">
          <?= button('Book appointment', url('book'), 'light') ?>
          <a class="btn btn-glass" href="<?= e(url('about-us')) ?>"><span>Know More</span></a>
        </div>
      </div>

      <div class="hero__bottom" data-intro="chips">
        <div class="hero__stats">
          <?php foreach ([[1254, 'Surgeries'], [20000, 'Patients'], [4000, 'laser treatments']] as [$n, $l]): ?>
            <div class="hero__stat-item"><strong><span data-count="<?= $n ?>"><?= number_format($n) ?></span>+</strong><span><?= e($l) ?></span></div>
          <?php endforeach; ?>
        </div>
        <a class="hero__rating" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">
          <span class="hero__faces" aria-hidden="true"><?php foreach (['fav-2', 'fav-3', 'fav-4'] as $f): ?><img src="<?= e(img('home/' . $f . '.webp')) ?>" alt="" width="80" height="80"><?php endforeach; ?></span>
          <span class="hero__rating-main"><strong>Excellent</strong><small>Based on <?= e($site['reviews_count']) ?> reviews</small></span>
          <span class="hero__rating-sep" aria-hidden="true"></span>
          <span class="hero__rating-google"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><small>Google reviews</small></span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="n-section n-about" aria-labelledby="about-title">
  <div class="container">
    <div class="n-about__top" data-reveal>
      <?= eyebrow('About Skinstitute') ?>
    </div>
    <h2 id="about-title" class="display n-about__title" data-scrub>
      <span class="n-line">We plan every treatment <?= heading_pill('home/pill-plan.webp') ?></span>
      <span class="n-line">around your skin, <?= heading_pill('home/pill-goals.webp') ?> your</span>
      <span class="n-line">goals and your <em>comfort.</em></span>
    </h2>

    <div class="n-about__row" data-reveal>
      <p>At Skinstitute, we offer personalized skincare solutions using advanced technology and expert care. Our goal is to enhance your skin's health and beauty, ensuring satisfaction and delivering exceptional results.</p>
      <?= button('Book appointment', url('book'), 'dark') ?>
    </div>

    <div class="n-photos">
      <figure class="n-photo" data-reveal><img src="<?= e(img('home/about-plan.webp')) ?>" alt="Dermatologist examining a patient's skin with a dermatoscope" loading="lazy" width="800" height="800"></figure>
      <figure class="n-photo n-photo--tall" data-reveal><img src="<?= e(img('home/about-goals.webp')) ?>" alt="Smiling patient with clear, healthy skin at the clinic" loading="lazy" width="640" height="800"></figure>
      <figure class="n-photo" data-reveal><img src="<?= e(img('home/about-comfort.webp')) ?>" alt="Patient relaxing during a gentle facial treatment" loading="lazy" width="800" height="800"></figure>
    </div>
  </div>
</section>

<!-- ================= WHAT WE OFFER ================= -->
<?php
$offer_tabs = [
    'skin' => [
        'label' => 'Skin',
        'flip'  => false,
        'items' => [
            ['Aesthetics', 'Elevate your beauty with our curated aesthetic treatments designed to enhance your natural features', ['HydraFacial', 'Botulinum toxin'], 'our-services?cat=aesthetics', 'home/offer-aesthetics.webp'],
            ['Clinical Dermatology', 'Explore the science of skin health with our clinical dermatology services for personalized skincare solutions', ['Acne', 'Psoriasis', 'Vitiligo'], 'our-services?cat=dermatology', 'home/offer-dermatology.webp'],
            ['Dermatosurgery', "Unlock the artistry of dermatosurgery for precise, transformative results in enhancing your skin's appearance and health.", ['Scar revision', 'Mole removal'], 'our-services?cat=dermatosurgery', 'home/offer-dermatosurgery.webp'],
            ['Venereology', 'Receive comprehensive care for sexually transmitted infections and related conditions through our venereology expertise.', ['Confidential', 'Doctor led'], 'treatments/venereology', 'home/offer-venereology.webp'],
        ],
    ],
    'hair' => [
        'label' => 'Hair',
        'flip'  => true,
        'items' => [
            ['Trichology', 'Medically approved care for hair fall, thinning, dandruff and scalp problems, starting with finding the root cause.', ['Hair fall', 'Dandruff', 'Scalp care'], 'our-services/trichology-bhubaneswar', 'home/offer-trichology.webp'],
            ['Androgenetic Alopecia', 'Treatment for pattern hair loss in men and women, from medicines to PRP and low level laser therapy.', ['Men and women', 'Pattern hair loss'], 'our-services/trichology-bhubaneswar/androgenetic-alopecia', 'home/offer-alopecia.webp'],
            ['Exosome Mesotherapy', 'Regenerative scalp therapy that calms inflammation and helps thinning hair grow fuller, with minimal downtime.', ['Hair thinning', 'Minimal downtime'], 'our-services/lasers/exosome-mesotherapy', 'home/offer-exosome.webp'],
            ['PRP for Hair', 'A natural, non surgical treatment that strengthens existing hair and improves its thickness and scalp health.', ['Non surgical', 'Thicker hair'], 'our-services/trichology-bhubaneswar/platelet-rich-plasma-in-hair', 'home/offer-prp-hair.webp'],
        ],
    ],
    'laser' => [
        'label' => 'Laser',
        'flip'  => false,
        'items' => [
            ['Laser Hair Removal', 'Laser hair reduction targets the hair root so that fewer, finer hairs grow back, for both women and men.', ['Face and body', 'Women and men'], 'our-services/lasers/hair-removal', 'laser-hair.webp'],
            ['Laser Toning', 'Gentle laser sessions that even out pigmentation, tan and dull skin tone, with little downtime.', ['Pigmentation', 'Tan'], 'our-services/lasers/laser-toning', 'home/offer-lasers.webp'],
            ['Laser Carbon Peel', 'A carbon mask and laser that deep clean pores and leave the skin brighter and smoother.', ['Open pores', 'Oily skin'], 'our-services/lasers/laser-carbon-peel', 'laser-carbon-peel.webp'],
            ['Laser Tattoo Removal', 'Laser sessions that break tattoo ink into tiny particles that the body slowly clears.', ['Course of sessions', 'Ink fading'], 'our-services/lasers/laser-tattoo-removal', 'laser-tattoo.webp'],
        ],
    ],
];
?>
<section class="n-plate n-treat" aria-labelledby="treat-title" data-tabs>
  <svg class="n-treat__deco n-treat__deco--a" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="none" stroke="currentColor"/></svg>
  <svg class="n-treat__deco n-treat__deco--b" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="199" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="150" fill="none" stroke="currentColor"/></svg>
  <div class="n-treat__head">
    <div>
      <?= eyebrow('What We Offer', 'eyebrow--glass') ?>
      <h2 id="treat-title" class="n-treat__title"><span class="n-line">Expert care for</span><span class="n-line"><em>your skin and hair</em></span></h2>
    </div>
    <div class="n-tabs" role="tablist" aria-label="Treatments for">
      <?php $first = true; foreach ($offer_tabs as $key => $tab): ?>
        <button class="n-tabs__tab" type="button" role="tab" id="tab-<?= e($key) ?>" aria-controls="panel-<?= e($key) ?>" aria-selected="<?= $first ? 'true' : 'false' ?>"<?= $first ? '' : ' tabindex="-1"' ?>><?= e($tab['label']) ?></button>
      <?php $first = false; endforeach; ?>
    </div>
  </div>

  <?php $first = true; foreach ($offer_tabs as $key => $tab): ?>
    <div class="n-treat__panel" role="tabpanel" id="panel-<?= e($key) ?>" aria-labelledby="tab-<?= e($key) ?>"<?= $first ? '' : ' hidden' ?>>
      <div class="n-treat__grid<?= $tab['flip'] ? ' n-treat__grid--flip' : '' ?>" data-treat>
        <div class="n-treat__list">
          <?php foreach ($tab['items'] as $i => [$name, $text, $chips, $href, $photo]): ?>
            <div class="n-treat__item<?= $i === 0 ? ' is-open' : '' ?>" data-treat-item="<?= $i ?>">
              <button class="n-treat__row" type="button" data-treat-head aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                <span class="n-treat__num"><?= sprintf('%02d', $i + 1) ?></span>
                <span class="n-treat__name"><?= e($name) ?></span>
                <span class="n-treat__arrow"><?= icon('arrow-ur') ?></span>
              </button>
              <div class="n-treat__body"><div>
                <p><?= e($text) ?></p>
                <div class="n-treat__tags">
                  <?php foreach ($chips as $c): ?><span class="glass-pill"><?= e($c) ?></span><?php endforeach; ?>
                  <a class="n-treat__more" href="<?= e(url($href)) ?>">Know More</a>
                </div>
              </div></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="n-treat__media">
          <?php foreach ($tab['items'] as $i => [$name, , , , $photo]): ?>
            <figure class="n-treat__photo<?= $i === 0 ? ' is-active' : '' ?>" data-treat-img="<?= $i ?>">
              <img src="<?= e(img($photo)) ?>" alt="<?= e($name) ?> at Skinstitute" loading="<?= ($first && $i === 0) ? 'eager' : 'lazy' ?>" width="640" height="800">
            </figure>
          <?php endforeach; ?>
          <div class="n-treat__chip">
            <span class="n-treat__chip-icon"><?= icon('calendar') ?></span>
            <span><strong>Consultation fee <?= e($site['consult_fee']) ?></strong><small>Effective 1st January 2027</small></span>
          </div>
        </div>
      </div>
    </div>
  <?php $first = false; endforeach; ?>

  <div class="n-treat__all"><?= button('View all treatments', url('our-services'), 'light') ?></div>
</section>

<!-- ================= OUR PROCESS ================= -->
<section class="n-section n-process" aria-labelledby="steps-title">
  <div class="container">
    <div class="n-head n-head--center">
      <?= eyebrow('Our process') ?>
      <h2 id="steps-title" class="display" data-split>Four visits to <?= heading_pill('home/pill-steps.webp') ?> clearer <em>skin.</em></h2>
    </div>
    <div class="n-process__grid" data-reveal-group>
      <?php foreach ($steps as $n => [$title, $text, $image, $tag]): ?>
        <article class="n-step<?= $n === 2 ? ' is-dark' : '' ?>" data-reveal-item>
          <div class="n-step__top">
            <span class="n-step__num"><?= sprintf('%02d', $n + 1) ?></span>
            <img class="n-step__avatar" src="<?= e(img($image)) ?>" alt="" loading="lazy" width="120" height="120">
          </div>
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
          <span class="tag"><?= e($tag) ?></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= RESULTS ================= -->
<?php
$doc = 'Dr. Kumar Abhishek';
$cases = [
    ['b' => 'home/case1-before.webp', 'a' => 'home/case1-after.webp', 'cap' => 'Lentigines · Q-switched laser', 't' => 'Lentigines and sun spots', 'p' => 'Dense lentigines across the forehead, eyelids and nose, treated with Q-switched laser at Skinstitute.', 'rows' => [['Concern', 'Lentigines'], ['Treatment', 'Q-switched laser'], ['Treated by', $doc], ['Clinic', 'Skinstitute, Bhubaneswar']], 'h' => url('treatments/freckles-lentigines-removal'), 'thumb' => 'home/thumb1.webp'],
    ['b' => 'home/case2-before.webp', 'a' => 'home/case2-after.webp', 'cap' => 'Acne and pigmentation', 't' => 'Acne and pigmentation', 'p' => 'Active acne and uneven pigmentation on the cheek, cleared with a doctor led acne plan at Skinstitute.', 'rows' => [['Concern', 'Acne, pigmentation'], ['Treatment', 'Acne treatment plan'], ['Treated by', $doc], ['Clinic', 'Skinstitute, Bhubaneswar']], 'h' => url('treatments/acne-treatment'), 'thumb' => 'home/thumb2.webp'],
    ['b' => 'home/case3-before.webp', 'a' => 'home/case3-after.webp', 'cap' => 'Xanthelasma · Surgical removal', 't' => 'Xanthelasma removal', 'p' => 'A yellowish xanthelasma plaque on the upper eyelid, surgically removed at Skinstitute.', 'rows' => [['Concern', 'Xanthelasma'], ['Treatment', 'Surgical removal'], ['Treated by', $doc], ['Clinic', 'Skinstitute, Bhubaneswar']], 'h' => url('our-services?cat=dermatosurgery'), 'thumb' => 'home/thumb3.webp'],
];
$case_js = array_map(fn ($c) => ['b' => img($c['b']), 'a' => img($c['a']), 'cap' => $c['cap'], 't' => $c['t'], 'p' => $c['p'], 'rows' => $c['rows'], 'h' => $c['h']], $cases);
$c0 = $cases[0];
?>
<section class="n-section n-results" aria-labelledby="results-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Real Time Before & After Gallery') ?>
        <h2 id="results-title" class="display" data-split><span class="n-line">Real skin, <?= heading_pill('home/pill-results.webp') ?></span><span class="n-line">real <em>results.</em></span></h2>
      </div>
      <p class="n-intro">Every case is a Skinstitute patient. Drag across each photo to compare before and after.</p>
    </div>

    <div class="n-case-feature" data-reveal data-cases="<?= e(json_encode($case_js, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
      <?= case_media(['before' => $c0['b'], 'after' => $c0['a'], 'title' => $c0['t'], 'caption' => $c0['cap']], 'ba n-ba') ?>
      <div class="n-case-feature__info">
        <div data-case-text>
          <div class="n-case-feature__top"><span class="glass-pill glass-pill--icon"><?= icon('sparkle') ?><span data-case-no>Case 01</span></span><span class="n-counter" data-case-count>01 / 03</span></div>
          <h3 data-case-title><?= e($c0['t']) ?></h3>
          <p data-case-text-p><?= e($c0['p']) ?></p>
        </div>
        <dl class="n-facts" data-case-rows>
          <?php foreach ($c0['rows'] as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
        </dl>
        <div class="n-case-feature__foot">
          <a class="btn btn-light" href="<?= e($c0['h']) ?>" data-case-link><span>See this treatment</span><span class="btn-dot"><?= icon('arrow-ur') ?></span></a>
          <div class="n-thumbs">
            <?php foreach ($cases as $i => $c): ?>
              <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-case-thumb="<?= $i ?>" aria-label="Show case <?= $i + 1 ?>: <?= e($c['t']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><img src="<?= e(img($c['thumb'])) ?>" alt="" width="160" height="94" loading="lazy"></button>
            <?php endforeach; ?>
            <a href="<?= e(url('results')) ?>">Browse all results</a>
          </div>
        </div>
      </div>
    </div>

    <div class="n-cases" data-reveal-group>
      <?php foreach ([
          ['04', 'Hair thinning', ['4 sessions', 'PRP for hair'], 'home/prp', 'PRP hair result', url('treatments/prp-hair-treatment')],
          ['05', 'Hair density', ['3 sessions', 'Growth Factor Concentrate'], 'home/gfc', 'GFC hair result', url('our-services?cat=trichology')],
      ] as [$no, $name, $tags, $ba, $alt, $href]): ?>
        <article class="n-case" data-reveal-item>
          <?= case_media(['before' => $ba . '-before.webp', 'after' => $ba . '-after.webp', 'title' => $alt], 'ba n-ba n-ba--small') ?>
          <div class="n-case__foot">
            <div>
              <span class="n-case__label">Case <?= $no ?></span>
              <h3><a href="<?= e($href) ?>"><?= e($name) ?></a></h3>
              <div class="n-tags"><?php foreach ($tags as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?></div>
            </div>
            <a class="n-round" href="<?= e($href) ?>" aria-label="<?= e($tags[1]) ?>"><?= icon('arrow-ur') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= DOCTOR ================= -->
<section class="n-plate n-team" aria-labelledby="doctor-title">
  <div class="n-head n-head--stack">
    <?= eyebrow('Meet the doctor') ?>
    <h2 id="doctor-title" class="display" data-split><span class="n-line">Care from people</span><span class="n-line">who <?= heading_pill('home/pill-doctor.webp') ?> <em>take their time.</em></span></h2>
    <p class="n-intro">Dr. Kumar Abhishek founded Skinstitute to bring clinical, aesthetic and paediatric dermatology and dermatosurgery together under one roof in Bhubaneswar.</p>
  </div>

  <div class="n-team__grid">
    <a class="n-team__feature n-team__feature--doctor" href="<?= e(url('about-us#mtd')) ?>" data-reveal>
      <img src="<?= e(img('home/team-doctor.webp')) ?>" alt="Dr. Kumar Abhishek at DERMACON, the national conference of the IADVL" loading="lazy" width="600" height="857">
      <span class="n-team__shade" aria-hidden="true"></span>
      <span class="glass-pill glass-pill--dark n-team__status">Founder, Skinstitute</span>
      <span class="n-team__info">
        <q class="n-team__line">Patients first, professional culture and social activity are the values we work by.</q>
        <span class="n-team__name-row">
          <span><strong class="n-team__name">Dr. Kumar Abhishek</strong><small>MD, Dermatology, Venereology &amp; Leprosy · Board certified</small></span>
          <span class="n-round n-round--light"><?= icon('arrow-ur') ?></span>
        </span>
        <span class="n-tags"><span class="glass-pill">Dermatology</span><span class="glass-pill">Lasers</span><span class="glass-pill">10 yrs</span></span>
      </span>
    </a>
    <div class="n-team__list" data-reveal-group>
      <?php foreach ([
          ['home/team-room.webp', 'Dr. Kumar Abhishek in his consultation room', 'Consultation room', 'Diagnosis first', 'Dr. Kumar Abhishek', 'Skin, hair and nail concerns assessed and planned with the doctor.', ['Consultation', 'Dermoscopy'], url('treatments/dermoscopy'), 'Dermoscopy'],
          ['home/team-laser.webp', 'Dr. Kumar Abhishek beside a laser device at Skinstitute', 'Laser suite', 'Advanced lasers', 'Q-switched and CO₂ lasers', 'Hair reduction, toning, carbon peel, tattoo removal and resurfacing.', ['Laser toning', 'CO₂ laser'], url('our-services?cat=lasers'), 'Laser treatments'],
          ['home/team-staff.webp', 'Skinstitute clinic team', 'Care team', 'The Skinstitute team', 'Nayapalli, Bhubaneswar', 'Our team supports you from booking to follow up.', ['Booking', 'Aftercare'], url('contact-us'), 'Contact the clinic'],
      ] as [$im, $alt, $lab, $t, $role, $d, $tags, $href, $aria]): ?>
        <div class="n-member" data-reveal-item>
          <picture class="n-member__pic">
            <source media="(max-width: 767px)" srcset="<?= e(img(str_replace('.webp', '-w.webp', $im))) ?>">
            <img class="n-member__img" src="<?= e(img($im)) ?>" alt="<?= e($alt) ?>" loading="lazy" width="360" height="443">
          </picture>
          <div class="n-member__body">
            <span class="n-member__label"><?= e($lab) ?></span>
            <h3><?= e($t) ?></h3>
            <span class="n-member__role"><?= e($role) ?></span>
            <p><?= e($d) ?></p>
            <div class="n-tags"><?php foreach ($tags as $tg): ?><span class="tag"><?= e($tg) ?></span><?php endforeach; ?></div>
          </div>
          <a class="n-round" href="<?= e($href) ?>" aria-label="<?= e($aria) ?>"><?= icon('arrow-ur') ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="n-team__checks">
    <?php foreach (['Board certified dermatologist', 'MD, Bangalore Medical College (RGUHS)', 'Alumnus, SCB Medical College, Cuttack', '10 years of expertise'] as $c): ?>
      <span><i><?= icon('check') ?></i><?= e($c) ?></span>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= REVIEWS ================= -->
<section class="n-section n-reviews" aria-labelledby="reviews-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Patient stories') ?>
        <h2 id="reviews-title" class="display" data-split><span class="n-line">Kind words from</span><span class="n-line"><?= heading_pill('pill-about-glow.jpg') ?> <em>our patients.</em></span></h2>
      </div>
      <a class="n-score" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">
        <strong><?= e($site['reviews_count']) ?></strong>
        <span class="stars"><?= str_repeat(icon('star'), 5) ?></span>
        <small><?php if (!empty($google['rating'])): ?><b><?= e(number_format($google['rating'], 1)) ?></b> average · <?php endif; ?>patient reviews on Google</small>
      </a>
    </div>

    <?php
    $rv = $google['reviews'] ?? [];
    $more_url = $site['reviews_url'];
    $review_author = function (array $r, bool $light = false): string {
        $avatar = $r['photo'] !== ''
            ? '<img class="n-avatar n-avatar--img" src="' . e($r['photo']) . '" alt="" width="48" height="48" loading="lazy" referrerpolicy="no-referrer">'
            : '<span class="n-avatar">' . e(review_initials($r['name'])) . '</span>';
        $name = $r['author'] !== ''
            ? '<a href="' . e($r['author']) . '" target="_blank" rel="noopener nofollow">' . e($r['name']) . '</a>'
            : e($r['name']);
        return '<figcaption class="n-review__author' . ($light ? ' n-review__author--light' : '') . '">' . $avatar
            . '<span><strong>' . $name . '</strong><small>' . e($r['when'] !== '' ? $r['when'] : 'Google review') . '</small></span>'
            . '<span class="n-verified" title="Google review">' . icon('check') . '</span></figcaption>';
    };
    $review_more = function (array $r) use ($more_url): string {
        $href = $r['link'] !== '' ? $r['link'] : $more_url;
        return mb_strlen($r['text']) > 200 ? '<a class="n-review__more" href="' . e($href) . '" target="_blank" rel="noopener">Read full review on Google</a>' : '';
    };
    $review_card = function (array $r) use ($review_author, $review_more): string {
        return '<figure class="n-review" data-reveal-item><div class="n-review__top"><span class="stars" aria-label="' . $r['rating'] . ' out of 5 stars">' . str_repeat(icon('star'), $r['rating']) . '</span><span class="tag">Google review</span></div>'
            . '<blockquote class="n-review__text">' . e($r['text']) . '</blockquote>' . $review_more($r) . $review_author($r) . '</figure>';
    };
    ?>
    <?php if ($rv): ?>
    <div class="n-reviews__grid" data-reveal-group>
      <div class="n-reviews__col">
        <?= $review_card($rv[0]) ?>
        <?php if (isset($rv[1])): $r = $rv[1]; ?>
          <figure class="n-review n-review--rose" data-reveal-item>
            <?= icon('quote', 'n-review__quote') ?>
            <blockquote class="n-review__big n-review__text n-review__text--big"><?= e($r['text']) ?></blockquote>
            <span class="glass-pill"><?= str_repeat('★', $r['rating']) ?> Google review</span>
            <?= $review_author($r, true) ?>
          </figure>
        <?php endif; ?>
      </div>
      <div class="n-reviews__col">
        <figure class="n-review-photo" data-reveal-item>
          <img src="<?= e(img('treat-calm.jpg')) ?>" alt="Patient with calm, even skin" loading="lazy" width="1400" height="1400">
          <?php if (isset($rv[2])): $r = $rv[2]; ?>
            <figcaption class="n-review-photo__glass">
              <span class="stars" aria-label="<?= $r['rating'] ?> out of 5 stars"><?= str_repeat(icon('star'), $r['rating']) ?></span>
              <span class="n-review__text n-review__text--short"><?= e($r['text']) ?></span>
              <small><strong><?= e($r['name']) ?></strong> · <?= e($r['when'] !== '' ? $r['when'] : 'Google review') ?></small>
            </figcaption>
          <?php endif; ?>
        </figure>
        <?php if (isset($rv[3])) echo $review_card($rv[3]); ?>
      </div>
      <div class="n-reviews__col">
        <div class="n-review-stat" data-reveal-item>
          <strong><span data-count="1000">1000</span>+</strong>
          <p>aesthetic treatments completed at the clinic, with <?= e($site['reviews_count']) ?> patient reviews on Google.</p>
          <span class="n-bar"><i></i></span>
        </div>
        <?php if (isset($rv[4])) echo $review_card($rv[4]); ?>
      </div>
    </div>
    <?php else: ?>
    <div class="n-reviews__grid" data-reveal-group>
      <div class="n-reviews__col">
        <figure class="n-review n-review--rose" data-reveal-item>
          <?= icon('quote', 'n-review__quote') ?>
          <blockquote class="n-review__big">Read what our patients say about their care at Skinstitute.</blockquote>
          <?= button('Read reviews on Google', $site['reviews_url'], 'light', ' target="_blank" rel="noopener"') ?>
        </figure>
      </div>
      <div class="n-reviews__col">
        <figure class="n-review-photo" data-reveal-item>
          <img src="<?= e(img('treat-calm.jpg')) ?>" alt="Patient with calm, even skin" loading="lazy" width="1400" height="1400">
          <figcaption class="n-review-photo__glass">
            <span class="stars"><?= str_repeat(icon('star'), 5) ?></span>
            <span><?= e($site['reviews_count']) ?> patient reviews on Google</span>
          </figcaption>
        </figure>
      </div>
      <div class="n-reviews__col">
        <div class="n-review-stat" data-reveal-item>
          <strong><span data-count="1000">1000</span>+</strong>
          <p>aesthetic treatments completed at the clinic, with <?= e($site['reviews_count']) ?> patient reviews on Google.</p>
          <span class="n-bar"><i></i></span>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="n-platforms n-platforms--hl">
      <span class="n-platforms__label">Find us on</span>
      <a class="n-platform" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">
        <span class="n-platform__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3.6 2.6 5.3 5.8.8-4.2 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.2-4.1 5.8-.8z"/></svg></span><strong>Google</strong><i aria-hidden="true"></i>
        <span><b><?= e($site['reviews_count']) ?></b><small>patient reviews</small></span>
        <?= icon('arrow-ur', 'n-platform__arrow') ?>
      </a>
      <a class="n-platform" href="<?= e($site['social']['Instagram']) ?>" target="_blank" rel="noopener">
        <span class="n-platform__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/></svg></span><strong>Instagram</strong><i aria-hidden="true"></i>
        <span><b>Skin tips</b><small>and clinic updates</small></span>
        <?= icon('arrow-ur', 'n-platform__arrow') ?>
      </a>
      <a class="n-platform" href="<?= e($site['social']['YouTube']) ?>" target="_blank" rel="noopener">
        <span class="n-platform__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10.2 9.2 4.6 2.8-4.6 2.8z" fill="currentColor"/></svg></span><strong>YouTube</strong><i aria-hidden="true"></i>
        <span><b>Videos</b><small>treatment explainers</small></span>
        <?= icon('arrow-ur', 'n-platform__arrow') ?>
      </a>
    </div>
    <?php if (!empty($google['reviews'])): ?><p class="n-reviews__source">Reviews from <span class="n-pasf__google" aria-label="Google"><span class="g-b">G</span><span class="g-r">o</span><span class="g-y">o</span><span class="g-b">g</span><span class="g-g">l</span><span class="g-r">e</span></span></p><?php endif; ?>
  </div>
</section>

<!-- ================= GALLERY ================= -->
<?php
$gallery = [
    ['gallery/consult-room-doctor.webp', 'Consultation desk at Skinstitute, Nayapalli', 1000, 667],
    ['gallery/care-team.webp', 'The Skinstitute care team welcoming patients', 1000, 667],
    ['gallery/laser-machines.webp', 'Laser and skin treatment machines at the clinic', 1000, 667],
    ['about/gal-1.webp', 'Laser treatment room at Skinstitute, Bhubaneswar', 1100, 733],
    ['gallery/reception-desk.webp', 'Reception desk at Skinstitute', 1000, 667],
    ['gallery/procedure-room.webp', 'Procedure room with treatment table and surgical light', 667, 1000],
    ['gallery/consult-room.webp', 'Consultation room at Skinstitute', 1000, 667],
    ['about/gal-2.webp', 'Patients at the clinic reception', 720, 542],
];
?>
<section class="n-section n-exp n-gallery" aria-labelledby="gal-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Our Gallery') ?>
        <h2 id="gal-title" class="display" data-split><span class="n-line">A look inside</span><span class="n-line"><?= heading_pill('home/pill-clinic.webp') ?> <em>our clinic.</em></span></h2>
      </div>
      <?= button('View more', url('gallery'), 'dark') ?>
    </div>
    <p class="n-exp__lead" data-reveal>Step inside Skinstitute at Nayapalli, Bhubaneswar. See our consultation rooms, treatment areas and the team who look after your skin.</p>

    <div class="n-gal" data-gallery aria-roledescription="carousel" aria-label="Clinic photos">
      <div class="n-gal__viewport">
        <ul class="n-gal__track">
          <?php foreach ($gallery as $k => [$src, $cap, $w, $h]): ?>
            <li class="n-gal__item" aria-roledescription="slide" aria-label="<?= $k + 1 ?> of <?= count($gallery) ?>">
              <button type="button" data-lightbox-src="<?= e(img($src)) ?>" data-caption="<?= e($cap) ?>" aria-label="View photo: <?= e($cap) ?>"><img src="<?= e(img($src)) ?>" alt="<?= e($cap) ?>" loading="lazy" width="<?= $w ?>" height="<?= $h ?>"></button>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <button class="n-gal__btn n-gal__btn--prev" type="button" data-gal-prev aria-label="Previous photos"><?= icon('arrow') ?></button>
      <button class="n-gal__btn n-gal__btn--next" type="button" data-gal-next aria-label="Next photos"><?= icon('arrow') ?></button>
    </div>
    <div class="n-gal__more"><?= button('View more', url('gallery'), 'dark') ?></div>

    <div class="n-consult" data-reveal>
      <span class="n-consult__icon"><?= icon('calendar') ?></span>
      <div><strong>Consultation fee: <?= e($site['consult_fee']) ?>, effective 1st January 2027.</strong><span>Same care, same commitment.</span></div>
      <?= button('Book appointment', url('book'), 'dark') ?>
    </div>
  </div>
</section>

<div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lightbox__close" type="button" aria-label="Close"><?= icon('close') ?></button>
  <img src="" alt="">
  <p class="lightbox__caption"></p>
</div>

<!-- ================= WHY CHOOSE ================= -->
<?php
$kw = [
    ['Dermatologist Treatment In Bhubaneswar', 'our-services?cat=dermatology'],
    ['Botulinum Toxin Treatment In Bhubaneswar', 'treatments/botulinum-toxin'],
    ['Laser Hair Removal Treatment In Bhubaneswar', 'treatments/laser-hair-removal'],
    ['Hydrafacial Treatment In Bhubaneswar', 'treatments/hydrafacial'],
    ['Dark Circle Treatment In Bhubaneswar', 'treatments/dark-circle-treatment'],
    ['Acne Treatment In Bhubaneswar', 'treatments/acne-treatment'],
    ['Skin Doctor In Bhubaneswar', 'our-services?cat=dermatology'],
    ['Skin Specialist In Bhubaneswar', 'our-services?cat=dermatology'],
];
?>
<section class="n-section n-why" aria-labelledby="why-title">
  <div class="container">
    <div class="n-faq__grid">
      <div class="n-faq__side">
        <?= eyebrow('Skin doctor in Bhubaneswar') ?>
        <h2 id="why-title" class="display" data-split>Why choose a <em>dermatologist</em> in Bhubaneswar?</h2>
        <div class="n-why__end n-why__end--side" data-reveal>
          <p>Trust your skin to the experts. Book your consultation with Bhubaneswar’s leading dermatologist today.</p>
          <?= button('Book appointment', url('book'), 'dark') ?>
        </div>
      </div>

      <div class="n-why__card" data-reveal>
        <p class="n-why__q">Looking for a Trusted Skin Doctor in Bhubaneswar?</p>
        <p>When it comes to your skin health, consulting a qualified <b>skin specialist</b> makes all the difference. At <b>Skinstitute</b>, Dr Kumar Abhishek, a certified <b>dermatologist</b> in Bhubaneswar, provides expert diagnosis and personalized treatment for a wide range of skin, hair, and nail conditions.</p>
        <p>Whether you’re dealing with acne, pigmentation, hair loss, or a chronic skin condition like psoriasis or vitiligo, our <b>skin doctor</b> combines advanced dermatology with a patient-first approach to deliver results that last.</p>
        <p>From medical <b>dermatology treatments</b> to aesthetic procedures and laser therapies, Skinstitute is your one-stop destination for complete skin care, all under one roof, backed by clinical expertise.</p>
        <div class="n-why__compare">
          <?php foreach ([
              ['Skin Doctor', 'General skin consultation, diagnosis & treatment for everyday concerns'],
              ['Skin Specialist', 'Expert care for complex skin, hair & nail disorders'],
              ['Dermatologist', 'Clinically trained physician specializing in dermatology & cosmetology'],
          ] as [$t, $d]): ?>
            <div class="n-why__col"><strong><?= e($t) ?></strong><p><?= e($d) ?></p></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= BLOG ================= -->
<?php $home_posts = array_slice($posts, 0, 3); ?>
<section class="n-plate n-treat n-blogbox" aria-labelledby="home-blog-title">
  <svg class="n-treat__deco n-treat__deco--a" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="none" stroke="currentColor"/></svg>
  <svg class="n-treat__deco n-treat__deco--b" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="199" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="150" fill="none" stroke="currentColor"/></svg>
  <div class="n-treat__head">
    <div>
      <?= eyebrow('Blog', 'eyebrow--glass') ?>
      <h2 id="home-blog-title" class="n-treat__title n-blogbox__title">Advice for <em>healthier skin.</em></h2>
    </div>
    <?= button('View more', url('blog'), 'light') ?>
  </div>
  <div class="post-grid n-blogbox__grid">
    <?php foreach ($home_posts as $p): ?>
      <a class="post-card" href="<?= e(url('blog/' . $p['slug'])) ?>">
        <div class="post-card__img"><img src="<?= e(img($p['image'])) ?>" alt="" loading="lazy" width="1200" height="800"></div>
        <div class="post-meta"><span><?= e($p['cat']) ?></span><span>·</span><span><?= (int) $p['read'] ?> min read</span></div>
        <h3><?= e($p['title']) ?></h3>
        <div class="n-blogbox__foot"><span><?= e(date('j M Y', strtotime($p['date']))) ?></span><span class="link-arrow">Read more <?= icon('arrow') ?></span></div>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="n-blogbox__more"><?= button('View more', url('blog'), 'light') ?></div>
</section>

<!-- ================= FAQS ================= -->
<section class="n-section n-faq" aria-labelledby="faq-title">
  <div class="container">
    <div class="n-faq__grid">
      <div class="n-faq__side">
        <?= eyebrow('FAQs') ?>
        <h2 id="faq-title" class="display" data-split><span class="n-line">Frequently asked</span><span class="n-line"><em>questions</em></span></h2>
        <div class="n-faq__card" data-reveal>
          <div class="n-faq__faces">
            <?php foreach (['fav-1', 'fav-2', 'fav-3', 'fav-4'] as $f): ?><img src="<?= e(img('home/' . $f . '.webp')) ?>" alt="" loading="lazy" width="80" height="80"><?php endforeach; ?>
          </div>
          <h3>Still unsure?</h3>
          <p>Talk to our team on <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a>, or send us a message on WhatsApp.</p>
          <?= button('Chat on WhatsApp', whatsapp_link('Hi'), 'light', ' target="_blank" rel="noopener"') ?>
        </div>
      </div>
      <div class="n-faq__list" data-accordion>
        <?php foreach ($faqs as $i => [$q, $a]): ?>
          <div class="accordion__item n-faq__item<?= $i === 0 ? ' is-open' : '' ?>">
            <h3><button class="accordion__btn" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $i ?>" id="faq-q-<?= $i ?>"><?= e($q) ?><span class="accordion__icon"><?= icon('plus') ?></span></button></h3>
            <div class="accordion__panel" id="faq-<?= $i ?>" role="region" aria-labelledby="faq-q-<?= $i ?>"><div><p><?= e($a) ?></p></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="n-pasf" data-reveal data-kw>
      <span class="n-pasf__label">People Also Search For</span>
      <a class="n-pasf__bar" href="<?= e(url($kw[0][1])) ?>" data-kw-link>
        <span class="n-pasf__google" aria-hidden="true"><span class="g-b">G</span><span class="g-r">o</span><span class="g-y">o</span><span class="g-b">g</span><span class="g-g">l</span><span class="g-r">e</span></span>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <span data-kw-text><?= e($kw[0][0]) ?></span><span class="n-pasf__cur" aria-hidden="true">|</span>
      </a>
      <div class="n-pasf__chips">
        <?php foreach ($kw as [$t, $h]): ?><a href="<?= e(url($h)) ?>" data-kw-item><?= e($t) ?></a><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php
$cta = [
    'eyebrow' => 'Book your visit',
    'line1'   => 'Ready for clearer,',
    'pill'    => 'home/pill-team.webp',
    'line2'   => 'calmer skin?',
    'button'  => 'Book appointment',
    'note'    => 'Nayapalli, Bhubaneswar-751015 · ' . $site['phone'],
];
require __DIR__ . '/includes/partials/footer.php';
?>
