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
    ['Consult', 'A full skin, hair or nail check with ' . $site['doctor'] . '. We listen first, then examine.', 'step-consult.jpg', 'About 20 min'],
    ['Diagnose', 'Dermoscopy, a patch test or lab tests when needed, so the plan rests on a clear diagnosis.', 'step-patch.jpg', 'When needed'],
    ['Treat', 'Medicines, procedures or lasers, matched to your skin type and done with care.', 'step-treat.jpg', 'Per your plan'],
    ['Follow up', 'Review visits and simple aftercare, so results last and your plan keeps up with your skin.', 'step-aftercare.jpg', 'Ongoing'],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
?>

<?php
$treat_imgs = ['treat-complexion.jpg', 'treat-calm.jpg', 'treat-laser.jpg', 'treat-profile.jpg', 'treat-renewed.jpg'];
$step_imgs  = ['step-consult.jpg', 'step-patch.jpg', 'step-treat.jpg', 'step-aftercare.jpg'];
?>

<!-- ================= HERO ================= -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__frame">
    <img class="hero__img" src="<?= e(img('hero.jpg')) ?>" alt="Woman receiving a gentle laser skin treatment" width="1920" height="1080" fetchpriority="high" data-hero-img>
    <div class="hero__shade" aria-hidden="true"></div>
    <div class="hero__word" aria-hidden="true">Skinstitute</div>

    <div class="hero__content">
      <div class="hero__body">
        <h1 id="hero-title" class="hero__title">
          <span class="line"><span data-intro="title">Skin, treated</span></span>
          <span class="line"><span data-intro="title">with <span class="h-pill h-pill--hero"><img src="<?= e(img('hero-pill.jpg')) ?>" alt="" width="800" height="400"></span> <em>care.</em></span></span>
        </h1>
        <p class="hero__lead" data-intro="details">Dermatology, aesthetics, lasers and hair care in Nayapalli, Bhubaneswar. Every plan is made by <?= e($site['doctor']) ?>, after a proper look at your skin.</p>
        <div class="hero__actions" data-intro="actions">
          <?= button('Book a consultation', url('book'), 'light') ?>
          <a class="btn btn-glass" href="<?= e(url('treatments')) ?>"><span>View treatments</span></a>
        </div>
        <div class="hero__chips" data-intro="chips">
          <span class="hero__chips-label">Under one roof</span>
          <?php foreach ($categories as $c): ?><span class="glass-pill"><?= e($c['short']) ?></span><?php endforeach; ?>
        </div>
      </div>

      <div class="hero__card glass">
        <div class="hero__card-top" data-intro="details">
          <span class="label">First visit</span>
          <span class="status"><i></i>Booking open</span>
        </div>
        <strong class="hero__card-title" data-intro="details">Consultation <?= e($site['consult_fee']) ?></strong>
        <p class="hero__card-meta" data-intro="details"><?= e($site['consult_fee_note']) ?>, with <?= e($site['doctor']) ?></p>
        <div class="hero__bars" data-intro="details"><i class="is-on"></i><i></i><i></i><i></i></div>
        <p class="hero__card-meta" data-intro="details">Step 1 of 4 · Consult</p>
      </div>

      <div class="hero__stat">
        <strong><span data-count="1000">1000</span>+</strong>
        <p data-intro="details">Aesthetic treatments completed at the clinic</p>
        <span class="hero__stat-note" data-intro="details"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><?= e($site['reviews_count']) ?> patient reviews</span>
      </div>
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="n-section n-about" aria-labelledby="about-title">
  <div class="container">
    <div class="n-about__top" data-reveal>
      <?= eyebrow('About the clinic') ?>
      <p class="n-intro"><?= e($site['name']) ?> is a dermatology clinic in Bhubaneswar where every diagnosis and plan comes from a qualified dermatologist.</p>
    </div>
    <h2 id="about-title" class="display n-about__title" data-scrub>
      <span class="n-line">We treat the skin <?= heading_pill('pill-about-glow.jpg') ?></span>
      <span class="n-line">you live in, with care <?= heading_pill('pill-treat-laser.jpg') ?></span>
      <span class="n-line">that is clinical, <em>never rushed.</em></span>
    </h2>

    <div class="n-stats" data-reveal-group>
      <?php foreach ($site['stats'] as $s): ?>
        <div class="n-stat" data-reveal-item>
          <strong><span data-count="<?= (int) $s['value'] ?>"><?= number_format($s['value']) ?></span><?= e($s['suffix']) ?></strong>
          <span><?= e($s['label']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="n-photos">
      <figure class="n-photo" data-reveal><img src="<?= e(img('about-consult.jpg')) ?>" alt="Dermatologist reviewing a treatment plan with a patient" loading="lazy" width="900" height="1200"></figure>
      <figure class="n-photo n-photo--tall" data-reveal><img src="<?= e(img('about-skin.jpg')) ?>" alt="Close up of smooth, even skin on the neck and shoulder" loading="lazy" width="900" height="1200"></figure>
      <figure class="n-photo" data-reveal><img src="<?= e(img('about-glow.jpg')) ?>" alt="Patient with clear, glowing skin after a facial" loading="lazy" width="900" height="1200"></figure>
    </div>
  </div>
</section>

<!-- ================= WHAT WE TREAT ================= -->
<section class="n-plate n-treat" aria-labelledby="treat-title">
  <svg class="n-treat__deco n-treat__deco--a" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="none" stroke="currentColor"/></svg>
  <svg class="n-treat__deco n-treat__deco--b" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="199" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="150" fill="none" stroke="currentColor"/></svg>
  <div class="n-treat__head">
    <div>
      <?= eyebrow('What we treat', 'eyebrow--glass') ?>
      <h2 id="treat-title" class="n-treat__title"><span class="n-line">Five areas of care,</span><span class="n-line">one clinic</span></h2>
    </div>
    <?= button('View all treatments', url('treatments'), 'light') ?>
  </div>

  <div class="n-treat__grid" data-treat>
    <div class="n-treat__list">
      <?php $i = 0; foreach ($categories as $slug => $c): $list = treatments_in($slug); ?>
        <div class="n-treat__item<?= $i === 0 ? ' is-open' : '' ?>" data-treat-item="<?= $i ?>">
          <button class="n-treat__row" type="button" data-treat-head aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
            <span class="n-treat__num"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="n-treat__name"><?= e($c['name']) ?></span>
            <span class="n-treat__arrow"><?= icon('arrow-ur') ?></span>
          </button>
          <div class="n-treat__body"><div>
            <p><?= e($c['intro']) ?></p>
            <div class="n-treat__tags"><span class="glass-pill"><?= count($list) ?> treatments</span><span class="glass-pill">Doctor-led</span></div>
            <a class="n-treat__link" href="<?= e(url('treatments?cat=' . $slug)) ?>">See <?= e(strtolower($c['short'])) ?> treatments <?= icon('arrow') ?></a>
          </div></div>
        </div>
      <?php $i++; endforeach; ?>
    </div>

    <div class="n-treat__media" aria-hidden="true">
      <?php $i = 0; foreach ($categories as $slug => $c): $list = treatments_in($slug); ?>
        <figure class="n-treat__photo<?= $i === 0 ? ' is-active' : '' ?>" data-treat-img="<?= $i ?>">
          <img src="<?= e(img($treat_imgs[$i] ?? $c['image'])) ?>" alt="" loading="lazy" width="1400" height="1400">
          <figcaption class="n-treat__chip">
            <span class="n-treat__chip-icon"><?= icon($c['icon']) ?></span>
            <span><strong><?= e($list[0]['name']) ?>, <?= e($list[1]['name']) ?></strong><small>and <?= count($list) - 2 ?> more</small></span>
          </figcaption>
        </figure>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= HOW IT WORKS ================= -->
<section class="n-section n-process" aria-labelledby="steps-title">
  <div class="container">
    <div class="n-head n-head--center">
      <?= eyebrow('How it works') ?>
      <h2 id="steps-title" class="display" data-split>Four steps to <?= heading_pill('pill-step-consult.jpg') ?> clearer <em>skin.</em></h2>
    </div>
    <div class="n-process__grid" data-reveal-group>
      <?php foreach ($steps as $n => [$title, $text, $image, $time]): ?>
        <article class="n-step<?= $n === 2 ? ' is-dark' : '' ?>" data-reveal-item>
          <div class="n-step__top">
            <span class="n-step__num"><?= sprintf('%02d', $n + 1) ?></span>
            <img class="n-step__avatar" src="<?= e(img($step_imgs[$n])) ?>" alt="" loading="lazy" width="130" height="130">
          </div>
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
          <span class="tag"><?= e($time) ?></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= RESULTS ================= -->
<section class="n-section n-results" aria-labelledby="results-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Real results') ?>
        <h2 id="results-title" class="display" data-split><span class="n-line">Real skin, <?= heading_pill('pill-about-glow.jpg') ?></span><span class="n-line">real <em>results.</em></span></h2>
      </div>
      <p class="n-intro">Each case shows the same area before and after, photographed the same way, with the plan behind it.</p>
    </div>

    <div class="n-case-feature" data-reveal>
      <div class="ba n-ba" data-ba style="--pos:50%">
        <div class="ba__img ba__img--before"><div class="ph"><?= icon('image') ?><span>Add a "before" photo</span></div></div>
        <div class="ba__img ba__img--after"><div class="ph ph--after"><?= icon('image') ?><span>Add an "after" photo</span></div></div>
        <span class="n-ba__chip">Before</span><span class="n-ba__chip n-ba__chip--after">After</span>
        <span class="n-ba__caption">Acne · add sessions · add weeks</span>
        <span class="ba__handle" aria-hidden="true"><?= icon('drag') ?></span>
        <input class="ba__range" type="range" min="0" max="100" value="50" aria-label="Drag to compare before and after">
      </div>
      <div class="n-case-feature__info">
        <div>
          <div class="n-case-feature__top"><span class="glass-pill glass-pill--icon"><?= icon('sparkle') ?>Case 01</span><span class="n-counter">01 / 03</span></div>
          <h3>Acne and acne marks</h3>
          <p>Describe the patient's concern, the plan and how the skin changed. Use only real cases with written consent.</p>
        </div>
        <dl class="n-facts">
          <div><dt>Treatment</dt><dd>Add treatment</dd></div>
          <div><dt>Sessions</dt><dd>Add number</dd></div>
          <div><dt>Downtime</dt><dd>Add details</dd></div>
          <div><dt>Result at</dt><dd>Add weeks</dd></div>
        </dl>
        <div class="n-case-feature__foot">
          <?= button('See this treatment', url('treatments/acne-treatment'), 'light') ?>
          <div class="n-thumbs"><span class="is-active"></span><span></span><span></span><a href="<?= e(url('results')) ?>">Browse all results</a></div>
        </div>
      </div>
    </div>

    <div class="n-cases" data-reveal-group>
      <?php foreach ([['02', 'Pigmentation', ['Add sessions', 'Laser toning']], ['03', 'Hair loss', ['Add sessions', 'PRP']]] as [$no, $name, $tags]): ?>
        <a class="n-case" href="<?= e(url('results')) ?>" data-reveal-item>
          <div class="ba n-ba n-ba--small" style="--pos:50%">
            <div class="ba__img ba__img--before"><div class="ph"><?= icon('image') ?><span>Before photo</span></div></div>
            <div class="ba__img ba__img--after"><div class="ph ph--after"><?= icon('image') ?><span>After photo</span></div></div>
            <span class="n-ba__chip">Before</span><span class="n-ba__chip n-ba__chip--after">After</span>
            <span class="ba__handle" aria-hidden="true"><?= icon('drag') ?></span>
          </div>
          <div class="n-case__foot">
            <div>
              <span class="n-case__label">Case <?= $no ?></span>
              <h3><?= e($name) ?></h3>
              <div class="n-tags"><?php foreach ($tags as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?></div>
            </div>
            <span class="n-round"><?= icon('arrow-ur') ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="note-line"><?= icon('shield') ?>Placeholder photos. Add real patient photos only with written consent.</p>
  </div>
</section>

<!-- ================= DOCTOR ================= -->
<section class="n-plate n-team" aria-labelledby="doctor-title">
  <div class="n-head n-head--stack">
    <?= eyebrow('Meet the doctor') ?>
    <h2 id="doctor-title" class="display" data-split><span class="n-line">Care from a doctor</span><span class="n-line">who <?= heading_pill('pill-step-consult.jpg') ?> <em>takes his time.</em></span></h2>
    <p class="n-intro">Every diagnosis and treatment plan at the clinic is made by <?= e($site['doctor']) ?>, a certified dermatologist.</p>
  </div>

  <div class="n-team__grid">
    <a class="n-team__feature" href="<?= e(url('about#doctor')) ?>" data-reveal>
      <img src="<?= e(img('clinic-room.jpg')) ?>" alt="Treatment room at The Skinstitute, Nayapalli" loading="lazy" width="2000" height="1333">
      <span class="n-team__shade" aria-hidden="true"></span>
      <span class="glass-pill glass-pill--dark n-team__status"><i class="dot"></i>Taking appointments</span>
      <span class="n-team__info">
        <span class="n-team__line">Every plan starts with a proper look at your skin.</span>
        <span class="n-team__name-row">
          <span><strong class="n-team__name"><?= e($site['doctor']) ?></strong><small><?= e($site['doctor_role']) ?></small></span>
          <span class="n-round n-round--light"><?= icon('arrow-ur') ?></span>
        </span>
        <span class="n-tags"><span class="glass-pill">Dermatology</span><span class="glass-pill">Cosmetology</span><span class="glass-pill">Trichology</span></span>
      </span>
    </a>
    <div class="n-team__list" data-reveal-group>
      <?php foreach ([
          ['step-consult.jpg', 'Every visit', 'Diagnosis first', 'You are examined before anything is suggested', ['Dermoscopy', 'Patch test']],
          ['clinic-device.jpg', 'Under one roof', 'Medical and aesthetic', 'Lasers, peels, hair care and minor surgery', ['Lasers', 'Dermatosurgery']],
          ['clinic-lounge.jpg', 'Clear costs', 'Plans explained upfront', 'Sessions, aftercare and cost shared first', ['No pressure', 'Follow-ups']],
      ] as [$im, $lab, $t, $d, $tags]): ?>
        <div class="n-member" data-reveal-item>
          <img class="n-member__img" src="<?= e(img($im)) ?>" alt="" loading="lazy" width="360" height="448">
          <div class="n-member__body">
            <span class="n-member__label"><?= e($lab) ?></span>
            <h3><?= e($t) ?></h3>
            <p><?= e($d) ?></p>
            <div class="n-tags"><?php foreach ($tags as $tg): ?><span class="tag"><?= e($tg) ?></span><?php endforeach; ?></div>
          </div>
          <span class="n-round"><?= icon('arrow-ur') ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="n-team__checks">
    <?php foreach (['Qualified dermatologist', 'Diagnosis before treatment', 'Settings matched to Indian skin', 'Every plan made by the doctor'] as $c): ?>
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
        <small>patient reviews on Google</small>
      </a>
    </div>

    <div class="n-reviews__grid" data-reveal-group>
      <div class="n-reviews__col">
        <figure class="n-review" data-reveal-item>
          <div class="n-review__top"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><span class="tag">Treatment</span></div>
          <blockquote>Paste a real patient review here, in the patient's own words. Keep it to two or three lines.</blockquote>
          <figcaption class="n-review__author"><span class="n-avatar">AB</span><span><strong>Patient name</strong><small>Area, Bhubaneswar</small></span><span class="n-verified"><?= icon('check') ?></span></figcaption>
        </figure>
        <figure class="n-review n-review--rose" data-reveal-item>
          <?= icon('quote', 'n-review__quote') ?>
          <blockquote class="n-review__big">Paste a short, real patient quote here.</blockquote>
          <span class="glass-pill">Treatment</span>
          <figcaption class="n-review__author n-review__author--light"><span class="n-avatar">AB</span><span><strong>Patient name</strong><small>Area, Bhubaneswar</small></span><span class="n-verified"><?= icon('check') ?></span></figcaption>
        </figure>
      </div>
      <div class="n-reviews__col">
        <figure class="n-review-photo" data-reveal-item>
          <img src="<?= e(img('treat-calm.jpg')) ?>" alt="Patient with calm, even skin" loading="lazy" width="1400" height="1400">
          <figcaption class="n-review-photo__glass">
            <span class="stars"><?= str_repeat(icon('star'), 5) ?></span>
            <span>Add a one-line patient review.</span>
            <small><strong>Patient name</strong> · Treatment</small>
          </figcaption>
        </figure>
        <figure class="n-review" data-reveal-item>
          <div class="n-review__top"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><span class="tag">Treatment</span></div>
          <blockquote>Paste a real patient review here, in the patient's own words. Keep it to two or three lines.</blockquote>
          <figcaption class="n-review__author"><span class="n-avatar">AB</span><span><strong>Patient name</strong><small>Area, Bhubaneswar</small></span><span class="n-verified"><?= icon('check') ?></span></figcaption>
        </figure>
      </div>
      <div class="n-reviews__col">
        <div class="n-review-stat" data-reveal-item>
          <strong><span data-count="1000">1000</span>+</strong>
          <p>aesthetic treatments completed at the clinic, with <?= e($site['reviews_count']) ?> patient reviews on Google.</p>
          <span class="n-bar"><i></i></span>
        </div>
        <figure class="n-review" data-reveal-item>
          <div class="n-review__top"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><span class="tag">Treatment</span></div>
          <blockquote>Paste a real patient review here, in the patient's own words. Keep it to two or three lines.</blockquote>
          <figcaption class="n-review__author"><span class="n-avatar">AB</span><span><strong>Patient name</strong><small>Area, Bhubaneswar</small></span><span class="n-verified"><?= icon('check') ?></span></figcaption>
        </figure>
      </div>
    </div>

    <div class="n-platforms">
      <span class="n-platforms__label">Find us on</span>
      <a class="n-platform" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">
        <strong>Google</strong><i aria-hidden="true"></i>
        <span><b><?= e($site['reviews_count']) ?></b><small>patient reviews</small></span>
        <?= icon('arrow-ur', 'n-platform__arrow') ?>
      </a>
      <a class="n-platform" href="<?= e($site['social']['Instagram']) ?>" target="_blank" rel="noopener">
        <strong>Instagram</strong><i aria-hidden="true"></i>
        <span><b>Skin tips</b><small>and clinic updates</small></span>
        <?= icon('arrow-ur', 'n-platform__arrow') ?>
      </a>
      <a class="n-platform" href="<?= e($site['social']['YouTube']) ?>" target="_blank" rel="noopener">
        <strong>YouTube</strong><i aria-hidden="true"></i>
        <span><b>Videos</b><small>treatment explainers</small></span>
        <?= icon('arrow-ur', 'n-platform__arrow') ?>
      </a>
    </div>
    <p class="note-line"><?= icon('shield') ?>Placeholder reviews. Copy real reviews with the patient's permission, or embed your Google reviews.</p>
  </div>
</section>

<!-- ================= PRICING ================= -->
<section class="n-section n-pricing" aria-labelledby="pricing-title">
  <div class="container">
    <div class="tabs" data-tabs>
      <div class="n-head n-head--split">
        <div>
          <?= eyebrow('Upfront pricing') ?>
          <h2 id="pricing-title" class="display" data-split><span class="n-line">Simple, honest</span><span class="n-line"><?= heading_pill('pill-treat-laser.jpg') ?> <em>pricing.</em></span></h2>
        </div>
        <div class="n-tabs" role="tablist" aria-label="Pricing">
          <button class="n-tabs__tab" role="tab" id="tab-consult" aria-controls="panel-consult" aria-selected="true">Consultation</button>
          <?php if ($site['offers']): ?>
            <button class="n-tabs__tab" role="tab" id="tab-offers" aria-controls="panel-offers" aria-selected="false" tabindex="-1">Current offers <span class="n-save">10% off</span></button>
          <?php endif; ?>
        </div>
      </div>

      <div role="tabpanel" id="panel-consult" aria-labelledby="tab-consult">
        <div class="n-prices">
          <article class="n-price">
            <div>
              <span class="n-price__name">Doctor consultation</span>
              <p class="n-price__amount"><strong><?= e($site['consult_fee']) ?></strong><span>per visit</span></p>
              <p class="n-price__desc"><?= e($site['consult_fee_note']) ?>, with <?= e($site['doctor']) ?>.</p>
              <ul class="n-price__list">
                <li><?= icon('check') ?>Examination by the dermatologist</li>
                <li><?= icon('check') ?>Diagnosis and clear advice</li>
                <li><?= icon('check') ?>Prescription when needed</li>
              </ul>
            </div>
            <?= button('Book a consultation', url('book'), 'dark') ?>
          </article>
          <article class="n-price n-price--featured">
            <div>
              <div class="n-price__top"><span class="n-price__name">Treatment plans</span><span class="glass-pill">Most chosen</span></div>
              <p class="n-price__amount"><strong>Plan</strong><span>after your exam</span></p>
              <p class="n-price__desc">Every plan is priced after your skin is examined, so you pay only for what you need.</p>
              <ul class="n-price__list">
                <li><?= icon('check') ?>Full cost shared before you start</li>
                <li><?= icon('check') ?>Number of sessions explained</li>
                <li><?= icon('check') ?>No pressure to book on the day</li>
              </ul>
            </div>
            <?= button('Ask about a treatment', url('contact'), 'light') ?>
          </article>
          <article class="n-price">
            <div>
              <span class="n-price__name">Follow-up visits</span>
              <p class="n-price__amount"><strong>Ask</strong><span>the clinic</span></p>
              <p class="n-price__desc">Review visits to check progress and adjust your plan.</p>
              <ul class="n-price__list">
                <li><?= icon('check') ?>Progress photos compared</li>
                <li><?= icon('check') ?>Plan updated as your skin changes</li>
                <li><?= icon('check') ?>Aftercare questions answered</li>
              </ul>
            </div>
            <?= button('Call the clinic', 'tel:' . $site['phone_raw'], 'dark') ?>
          </article>
        </div>
      </div>

      <?php if ($site['offers']): ?>
        <div role="tabpanel" id="panel-offers" aria-labelledby="tab-offers" hidden>
          <div class="n-prices n-prices--two">
            <?php foreach ($site['offers'] as $k => $o): ?>
              <article class="n-price<?= $k === 0 ? ' n-price--featured' : '' ?>">
                <div>
                  <div class="n-price__top"><span class="n-price__name"><?= e($o['title']) ?></span><span class="<?= $k === 0 ? 'glass-pill' : 'tag' ?>">Offer</span></div>
                  <p class="n-price__amount"><strong><?= e($o['value']) ?></strong></p>
                  <p class="n-price__desc"><?= e($o['note']) ?></p>
                </div>
                <?= button('Claim this offer', whatsapp_link('Hello, I would like to know about the ' . $o['title'] . ' offer.'), $k === 0 ? 'light' : 'dark', ' target="_blank" rel="noopener"') ?>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="n-consult" data-reveal>
      <span class="n-consult__icon"><?= icon('sparkle') ?></span>
      <div><strong>New to the clinic? Start with a consultation.</strong><span>Your skin is examined before anything is recommended.</span></div>
      <?= button('Book now', url('book'), 'dark') ?>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="n-section n-faq" aria-labelledby="faq-title">
  <div class="container n-faq__grid">
    <div class="n-faq__side">
      <?= eyebrow('Good to know') ?>
      <h2 id="faq-title" class="display" data-split><span class="n-line">Questions,</span><span class="n-line"><em>answered.</em></span></h2>
      <div class="n-faq__card" data-reveal>
        <div class="n-faq__faces">
          <?php foreach ($step_imgs as $im): ?><img src="<?= e(img($im)) ?>" alt="" loading="lazy" width="88" height="88"><?php endforeach; ?>
        </div>
        <h3>Still unsure?</h3>
        <p>Send the clinic a message on WhatsApp. Tell us what is bothering your skin and we will help you choose the right visit.</p>
        <?= button('Message on WhatsApp', whatsapp_link('Hello, I have a question about a treatment.'), 'light', ' target="_blank" rel="noopener"') ?>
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
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
