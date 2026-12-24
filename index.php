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

<!-- ================= HERO ================= -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__frame">
    <img class="hero__img" src="<?= e(img('hero.jpg')) ?>" alt="Woman receiving a gentle laser skin treatment" width="1920" height="1080" fetchpriority="high" data-hero-img>
    <div class="hero__shade" aria-hidden="true"></div>
    <div class="hero__word" aria-hidden="true">Skinstitute</div>

    <div class="hero__body">
      <h1 id="hero-title" class="hero__title">
        <span class="line"><span data-intro="title">Skin care,</span></span>
        <span class="line"><span data-intro="title">led by <span class="hero__pill"><img src="<?= e(img('hero-pill.jpg')) ?>" alt="" width="800" height="400"></span> <em>science.</em></span></span>
      </h1>
      <p class="hero__lead" data-intro="details">Dermatology, aesthetics, lasers and hair care in Nayapalli, Bhubaneswar. Every plan is made by <?= e($site['doctor']) ?>, after a proper look at your skin.</p>
      <div class="hero__actions" data-intro="actions">
        <?= button('Book a consultation', url('book'), 'light') ?>
        <a class="btn btn-glass" href="<?= e(url('treatments')) ?>"><span>View treatments</span></a>
      </div>
      <div class="hero__chips" data-intro="chips">
        <span class="hero__chips-label">Under one roof</span>
        <?php foreach ($categories as $c): ?><span class="chip chip--glass"><?= e($c['short']) ?></span><?php endforeach; ?>
      </div>
    </div>

    <div class="hero__aside">
    <div class="hero__card glass">
      <div class="hero__card-top">
        <span class="label">Consultation</span>
        <span class="status"><i></i>Booking open</span>
      </div>
      <strong class="hero__card-fee"><?= e($site['consult_fee']) ?></strong>
      <p><?= e($site['consult_fee_note']) ?>, with <?= e($site['doctor']) ?></p>
      <a href="<?= e(whatsapp_link('Hello, I would like to book a consultation.')) ?>" target="_blank" rel="noopener" class="hero__card-link"><?= icon('whatsapp') ?>Book on WhatsApp</a>
    </div>

    <div class="hero__stat">
      <strong><span data-count="1000">1000</span>+</strong>
      <p data-intro="details">Aesthetic treatments completed at the clinic</p>
      <span class="hero__stat-note" data-intro="details"><?= icon('star') ?>Based on <?= e($site['reviews_count']) ?> patient reviews</span>
    </div>
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="section about" aria-labelledby="about-title">
  <div class="container">
    <div class="about__intro" data-reveal>
      <?= eyebrow('About the clinic') ?>
      <p><?= e($site['name']) ?> is a dermatology clinic in Bhubaneswar where every diagnosis and plan comes from a qualified dermatologist.</p>
    </div>
    <h2 id="about-title" class="display display--xl about__title" data-scrub>We treat the skin <?= heading_pill('pill-about-glow.jpg') ?> you live in, with care that is <em>clinical, honest</em> and never rushed.</h2>

    <div class="stats" data-reveal-group>
      <?php foreach ($site['stats'] as $s): ?>
        <div class="stat" data-reveal-item>
          <strong><span data-count="<?= (int) $s['value'] ?>"><?= number_format($s['value']) ?></span><?= e($s['suffix']) ?></strong>
          <span><?= e($s['label']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="about__gallery">
      <figure class="about__img about__img--a" data-parallax="-0.06"><img src="<?= e(img('about-consult.jpg')) ?>" alt="Dermatologist reviewing a treatment plan with a patient" loading="lazy" width="900" height="1200"></figure>
      <figure class="about__img about__img--b" data-parallax="0.08"><img src="<?= e(img('about-skin.jpg')) ?>" alt="Close up of smooth, even skin on the neck and shoulder" loading="lazy" width="900" height="1200"></figure>
      <figure class="about__img about__img--c" data-parallax="-0.04"><img src="<?= e(img('about-glow.jpg')) ?>" alt="Patient with clear, glowing skin after a facial" loading="lazy" width="900" height="1200"></figure>
    </div>
  </div>
</section>

<!-- ================= WHAT WE TREAT ================= -->
<section class="section treat" aria-labelledby="treat-title">
  <svg class="deco deco--circle treat__deco-a" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="98" fill="none" stroke="currentColor"/></svg>
  <svg class="deco deco--rings treat__deco-b" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="198" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="140" fill="none" stroke="currentColor"/></svg>
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('What we treat') ?>
        <h2 id="treat-title" class="display" data-split>Five areas of care, <?= heading_pill('pill-treat-laser.jpg') ?> <em>one clinic.</em></h2>
      </div>
      <?= button('View all treatments', url('treatments'), 'outline') ?>
    </div>

    <div class="treat__grid" data-treat>
      <div class="treat__list">
        <?php $i = 0; foreach ($categories as $slug => $c): $count = count(treatments_in($slug)); ?>
          <div class="treat__item<?= $i === 0 ? ' is-open' : '' ?>" data-treat-item="<?= $i ?>">
            <button class="treat__head" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
              <span class="treat__icon"><?= icon($c['icon']) ?></span>
              <span class="treat__name"><?= e($c['name']) ?></span>
              <span class="treat__plus"><?= icon('plus') ?></span>
            </button>
            <div class="treat__body">
              <div class="treat__body-inner">
                <p><?= e($c['intro']) ?></p>
                <div class="treat__meta">
                  <span class="chip"><?= $count ?> treatments</span>
                  <span class="chip">Doctor-led</span>
                </div>
                <a class="link-arrow" href="<?= e(url('treatments?cat=' . $slug)) ?>">See <?= e(strtolower($c['short'])) ?> treatments <?= icon('arrow') ?></a>
              </div>
            </div>
          </div>
        <?php $i++; endforeach; ?>
      </div>

      <div class="treat__media" aria-hidden="true">
        <?php $i = 0; foreach ($categories as $slug => $c): $list = treatments_in($slug); ?>
          <figure class="treat__img<?= $i === 0 ? ' is-active' : '' ?>" data-treat-img="<?= $i ?>">
            <img src="<?= e(img($c['image'])) ?>" alt="" loading="lazy" width="960" height="1200">
            <figcaption class="glass treat__badge">
              <span class="treat__badge-icon"><?= icon($c['icon']) ?></span>
              <span><strong><?= e($list[0]['name']) ?>, <?= e($list[1]['name']) ?></strong><small>and <?= count($list) - 2 ?> more</small></span>
            </figcaption>
          </figure>
        <?php $i++; endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================= MARQUEE ================= -->
<div class="marquee" aria-hidden="true">
  <div class="marquee__track">
    <?php for ($r = 0; $r < 2; $r++): ?>
      <span>Acne</span><i></i><span>Pigmentation</span><i></i><span>Hair loss</span><i></i><span>Laser hair reduction</span><i></i><span>Vitiligo</span><i></i><span>Hydrafacial</span><i></i><span>Acne scars</span><i></i><span>Psoriasis</span><i></i>
    <?php endfor; ?>
  </div>
</div>

<!-- ================= HOW IT WORKS ================= -->
<section class="section steps" aria-labelledby="steps-title">
  <div class="container">
    <div class="section-head section-head--center">
      <?= eyebrow('How it works') ?>
      <h2 id="steps-title" class="display" data-split>Four steps <?= heading_pill('pill-step-consult.jpg') ?> to <em>clearer skin.</em></h2>
    </div>
    <div class="steps__grid" data-reveal-group>
      <?php foreach ($steps as $n => [$title, $text, $image, $time]): ?>
        <article class="step-card" data-reveal-item>
          <figure class="step-card__img">
            <img src="<?= e(img($image)) ?>" alt="" loading="lazy" width="1200" height="900">
            <span class="step-card__num">Step <?= $n + 1 ?></span>
          </figure>
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
          <span class="chip"><?= icon('clock') ?><?= e($time) ?></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= RESULTS ================= -->
<section class="section results" aria-labelledby="results-title">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Real results') ?>
        <h2 id="results-title" class="display" data-split>Real skin, <em>real results.</em></h2>
      </div>
      <p class="section-head__text">Each case shows the same area before and after, photographed the same way, with the plan behind it.</p>
    </div>

    <div class="results__feature" data-reveal>
      <div class="ba" data-ba style="--pos:50%">
        <div class="ba__img ba__img--before"><div class="ph"><?= icon('image') ?><span>Add a "before" photo</span></div></div>
        <div class="ba__img ba__img--after"><div class="ph ph--after"><?= icon('image') ?><span>Add an "after" photo</span></div></div>
        <span class="ba__tag ba__tag--l">Before</span><span class="ba__tag ba__tag--r">After</span>
        <span class="ba__handle" aria-hidden="true"><?= icon('drag') ?></span>
        <input class="ba__range" type="range" min="0" max="100" value="50" aria-label="Drag to compare before and after">
      </div>
      <div class="results__case">
        <div class="results__case-top"><?= eyebrow('Case 1') ?><span class="muted">Sample layout</span></div>
        <h3>Acne and acne marks</h3>
        <p>Describe the patient's concern, the plan and how the skin changed. Use only real cases with written consent.</p>
        <dl class="facts">
          <div><dt>Treatment</dt><dd>Add treatment</dd></div>
          <div><dt>Sessions</dt><dd>Add number</dd></div>
          <div><dt>Downtime</dt><dd>Add details</dd></div>
          <div><dt>Result at</dt><dd>Add weeks</dd></div>
        </dl>
        <?= button('Browse all results', url('results'), 'dark') ?>
      </div>
    </div>
    <p class="note-line"><?= icon('shield') ?>Placeholder photos. Add real patient photos only with written consent.</p>
  </div>
</section>

<!-- ================= DOCTOR ================= -->
<section class="section doctor" aria-labelledby="doctor-title">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Meet the doctor') ?>
        <h2 id="doctor-title" class="display" data-split>Care from a doctor who <em>takes his time.</em></h2>
      </div>
      <p class="section-head__text">Every diagnosis and treatment plan at the clinic is made by <?= e($site['doctor']) ?>.</p>
    </div>

    <div class="doctor__grid">
      <a class="doctor-card" href="<?= e(url('about#doctor')) ?>" data-reveal>
        <div class="doctor-card__photo ph ph--portrait"><?= icon('user') ?><span>Add Dr Kumar Abhishek's photo</span></div>
        <span class="doctor-card__status glass"><i></i>Taking appointments</span>
        <div class="doctor-card__body">
          <h3><?= e($site['doctor']) ?></h3>
          <p><?= e($site['doctor_role']) ?></p>
          <p class="muted"><?= e($site['doctor_bio']) ?></p>
          <div class="doctor-card__tags"><span class="chip">Dermatology</span><span class="chip">Cosmetology</span><span class="chip">Trichology</span><span class="chip">Lasers</span></div>
        </div>
        <span class="doctor-card__arrow"><?= icon('arrow-ur') ?></span>
      </a>
      <div class="doctor__points" data-reveal-group>
        <?php foreach ([
            ['shield', 'Diagnosis before treatment', 'You are examined first. Procedures are suggested only when they will help.'],
            ['user', 'One doctor who knows your history', 'Your visits, photos and progress stay with the same dermatologist.'],
            ['face', 'Medical and aesthetic care together', 'Clinical dermatology, lasers, hair care and minor surgery under one roof.'],
            ['check', 'Clear plans and costs', 'Sessions, aftercare and cost are explained before you agree to anything.'],
        ] as [$ic, $t, $d]): ?>
          <div class="point" data-reveal-item>
            <span class="point__icon"><?= icon($ic) ?></span>
            <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================= REVIEWS ================= -->
<section class="section reviews" aria-labelledby="reviews-title">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Patient stories') ?>
        <h2 id="reviews-title" class="display" data-split>Kind words from <em>our patients.</em></h2>
      </div>
      <a class="reviews__score" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">
        <strong><?= e($site['reviews_count']) ?></strong>
        <span>patient reviews<br>Read them on Google <?= icon('arrow-ur') ?></span>
      </a>
    </div>
    <div class="reviews__grid" data-reveal-group>
      <?php for ($r = 1; $r <= 3; $r++): ?>
        <figure class="review-card<?= $r === 2 ? ' review-card--dark' : '' ?>" data-reveal-item>
          <?= icon('quote', 'review-card__quote') ?>
          <blockquote>Paste a real patient review here, in the patient's own words. Keep it to two or three lines.</blockquote>
          <figcaption>
            <span class="avatar">AB</span>
            <span><strong>Patient name</strong><small>Treatment received</small></span>
          </figcaption>
        </figure>
      <?php endfor; ?>
    </div>
    <p class="note-line"><?= icon('shield') ?>Placeholder cards. Copy real reviews with the patient's permission, or embed your Google reviews.</p>
  </div>
</section>

<!-- ================= PRICING ================= -->
<section class="section pricing" aria-labelledby="pricing-title">
  <div class="container">
    <div class="section-head section-head--center">
      <?= eyebrow('Upfront pricing') ?>
      <h2 id="pricing-title" class="display" data-split>Simple, <em>honest pricing.</em></h2>
    </div>

    <div class="tabs" data-tabs>
      <div class="tabs__list" role="tablist" aria-label="Pricing">
        <button class="tabs__tab" role="tab" id="tab-consult" aria-controls="panel-consult" aria-selected="true">Consultation</button>
        <?php if ($site['offers']): ?>
          <button class="tabs__tab" role="tab" id="tab-offers" aria-controls="panel-offers" aria-selected="false" tabindex="-1">Current offers <span class="chip chip--rose">10% off</span></button>
        <?php endif; ?>
      </div>

      <div class="tabs__panel" role="tabpanel" id="panel-consult" aria-labelledby="tab-consult">
        <div class="price-grid">
          <article class="price-card">
            <h3>Doctor consultation</h3>
            <p class="price"><strong><?= e($site['consult_fee']) ?></strong><span>per visit</span></p>
            <p class="muted"><?= e($site['consult_fee_note']) ?>.</p>
            <ul class="ticks">
              <li><?= icon('check') ?>Examination by <?= e($site['doctor']) ?></li>
              <li><?= icon('check') ?>Diagnosis and clear advice</li>
              <li><?= icon('check') ?>Prescription when needed</li>
            </ul>
            <?= button('Book a consultation', url('book'), 'outline') ?>
          </article>
          <article class="price-card price-card--featured">
            <div class="price-card__top"><h3>Treatment plans</h3><span class="chip chip--light">Most chosen</span></div>
            <p class="price"><strong>After your visit</strong></p>
            <p>Every plan is priced after your skin is examined, so you pay only for what you need.</p>
            <ul class="ticks">
              <li><?= icon('check') ?>Full cost shared before you start</li>
              <li><?= icon('check') ?>Number of sessions explained</li>
              <li><?= icon('check') ?>No pressure to book on the day</li>
            </ul>
            <?= button('Ask about a treatment', url('contact'), 'light') ?>
          </article>
          <article class="price-card">
            <h3>Follow-up visits</h3>
            <p class="price"><strong>Ask the clinic</strong></p>
            <p class="muted">Review visits to check progress and adjust your plan.</p>
            <ul class="ticks">
              <li><?= icon('check') ?>Progress photos compared</li>
              <li><?= icon('check') ?>Plan updated as your skin changes</li>
              <li><?= icon('check') ?>Aftercare questions answered</li>
            </ul>
            <?= button('Call the clinic', 'tel:' . $site['phone_raw'], 'outline') ?>
          </article>
        </div>
      </div>

      <?php if ($site['offers']): ?>
        <div class="tabs__panel" role="tabpanel" id="panel-offers" aria-labelledby="tab-offers" hidden>
          <div class="price-grid price-grid--two">
            <?php foreach ($site['offers'] as $o): ?>
              <article class="price-card">
                <span class="chip chip--rose">Offer</span>
                <h3><?= e($o['title']) ?></h3>
                <p class="price"><strong><?= e($o['value']) ?></strong></p>
                <p class="muted"><?= e($o['note']) ?></p>
                <?= button('Claim this offer', whatsapp_link('Hello, I would like to know about the ' . $o['title'] . ' offer.'), 'outline', ' target="_blank" rel="noopener"') ?>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="banner" data-reveal>
      <span class="banner__icon"><?= icon('sparkle') ?></span>
      <div><strong>New to the clinic? Start with a consultation.</strong><span>Your skin is examined before anything is recommended.</span></div>
      <?= button('Book now', url('book'), 'dark') ?>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="section faq" aria-labelledby="faq-title">
  <div class="container faq__grid">
    <div class="faq__side">
      <?= eyebrow('Good to know') ?>
      <h2 id="faq-title" class="display" data-split>Questions, <?= heading_pill('pill-blog-notes.jpg') ?> <em>answered.</em></h2>
      <div class="faq__help" data-reveal>
        <div class="faq__faces">
          <img src="<?= e(img('step-consult.jpg')) ?>" alt="" loading="lazy"><img src="<?= e(img('step-patch.jpg')) ?>" alt="" loading="lazy"><img src="<?= e(img('step-treat.jpg')) ?>" alt="" loading="lazy"><img src="<?= e(img('step-aftercare.jpg')) ?>" alt="" loading="lazy">
        </div>
        <h3>Still unsure?</h3>
        <p>Send the clinic a message on WhatsApp. Tell us what is bothering your skin and we will help you choose the right visit.</p>
        <?= button('Message on WhatsApp', whatsapp_link('Hello, I have a question about a treatment.'), 'dark', ' target="_blank" rel="noopener"') ?>
      </div>
    </div>
    <div class="accordion" data-accordion>
      <?php foreach ($faqs as $i => [$q, $a]): ?>
        <div class="accordion__item<?= $i === 0 ? ' is-open' : '' ?>">
          <h3><button class="accordion__btn" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $i ?>" id="faq-q-<?= $i ?>"><?= e($q) ?><span class="accordion__icon"><?= icon('plus') ?></span></button></h3>
          <div class="accordion__panel" id="faq-<?= $i ?>" role="region" aria-labelledby="faq-q-<?= $i ?>"><div><p><?= e($a) ?></p></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
