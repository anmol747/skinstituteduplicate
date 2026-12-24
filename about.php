<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'About The Skinstitute | Dr Kumar Abhishek, Dermatologist in Bhubaneswar';
$page['description'] = 'Meet Dr Kumar Abhishek and the clinic. Dermatology, aesthetics, lasers, hair care and dermatosurgery in Nayapalli, Bhubaneswar.';
$page['header'] = 'dark';
$page['path'] = 'about';
$page['image'] = 'clinic-room.jpg';
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'Physician',
    'name' => $site['doctor'],
    'description' => $site['doctor_bio'],
    'medicalSpecialty' => 'Dermatology',
    'url' => absolute_url('about#doctor'),
    'worksFor' => ['@id' => absolute_url('#clinic')],
];

$hero = [
    'eyebrow' => 'The clinic',
    'title' => 'A calmer clinic',
    'title_em' => 'for your skin.',
    'pill' => 'pill-step-consult.jpg',
    'lead' => $site['name'] . ' brings clinical dermatology, aesthetics, lasers, hair care and minor skin surgery under one roof in Nayapalli, Bhubaneswar.',
    'crumbs' => [['Clinic', 'about']],
    'actions' => button('Book a visit', url('book'), 'dark'),
];

$gallery = [
    ['reception.jpg', 'Reception and waiting area'],
    ['clinic-room.jpg', 'Treatment room'],
    ['clinic-device.jpg', 'Laser and aesthetic devices'],
    ['step-treat.jpg', 'A treatment in progress'],
    ['step-consult.jpg', 'Consultation room'],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<figure class="c-wide" data-reveal>
  <img src="<?= e(img('clinic-room.jpg')) ?>" alt="Treatment room at The Skinstitute, Nayapalli" width="2000" height="1333" data-parallax="0.06">
  <figcaption class="td-spec">
    <small><span class="dot"></span>Taking appointments</small>
    <strong><?= e($site['address_line']) ?>, <?= e($site['city']) ?></strong>
    <ul>
      <li><?= icon('phone') ?><?= e($site['phone']) ?></li>
      <li><?= icon('check') ?>Consultation <?= e($site['consult_fee']) ?></li>
    </ul>
  </figcaption>
</figure>

<section class="n-section">
  <div class="container td-steps">
    <div class="td-steps__left">
      <?= eyebrow('Our story') ?>
      <h2 data-split>Built on a simple idea.</h2>
      <p>Every patient deserves a proper diagnosis before any treatment. That idea shapes how the clinic works, from the first consultation to the last follow-up visit.</p>
      <?= button('See all treatments', url('treatments'), 'dark') ?>
    </div>
    <ol class="td-steps__list" data-reveal-group>
      <?php foreach ([
          ['You are heard', 'Whether you come in for acne, hair fall, pigmentation or a minor procedure, the visit starts with listening.'],
          ['You are examined', 'A qualified dermatologist examines your skin and, when needed, uses dermoscopy or tests to confirm the cause.'],
          ['You get a clear plan', 'Treatment is planned around your skin, with sessions, aftercare and cost explained first.'],
          ['You are followed up', 'Review visits check progress and adjust the plan as your skin changes.'],
      ] as $n => [$t, $d]): ?>
        <li class="td-step" data-reveal-item><b><?= sprintf('%02d', $n + 1) ?></b><h3><?= e($t) ?></h3><p><?= e($d) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
  <p class="container muted" style="margin-top:20px;font-size:14px">Add the clinic's history here: when it opened, milestones and what makes it different.</p>
</section>

<section class="i-method" aria-labelledby="values-title" data-reveal>
  <?= eyebrow('How we work') ?>
  <h2 id="values-title">Four things we always do.</h2>
  <div class="i-method__grid">
    <?php foreach ([
        ['Diagnosis first', 'Every treatment starts with an examination, not a menu of packages.'],
        ['Doctor-led care', 'Plans are made and reviewed by a qualified dermatologist.'],
        ['Honest advice', 'If a treatment will not help you, we will tell you, even if it costs us a booking.'],
        ['Gentle by design', 'Settings, products and pace are matched to your skin and comfort.'],
    ] as $n => [$t, $d]): ?>
      <div class="i-method__card"><b><?= sprintf('%02d', $n + 1) ?></b><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="n-section">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Inside the clinic') ?>
        <h2 class="display" data-split><span class="n-line">A quiet space</span><span class="n-line">for <em>your skin.</em></span></h2>
      </div>
      <p class="n-intro">Tap a photo to see it larger. Replace these with real photos of the clinic when ready.</p>
    </div>
    <div class="c-gallery" data-reveal>
      <button type="button" data-lightbox-src="<?= e(img('reception.jpg')) ?>" data-caption="Reception and waiting area" aria-label="View photo: Reception and waiting area"><img src="<?= e(img('reception.jpg')) ?>" alt="Reception and waiting area" loading="lazy"></button>
      <div class="c-gallery__col">
        <button type="button" data-lightbox-src="<?= e(img('clinic-device.jpg')) ?>" data-caption="Laser and aesthetic devices" aria-label="View photo: Laser and aesthetic devices"><img src="<?= e(img('clinic-device.jpg')) ?>" alt="Laser and aesthetic devices" loading="lazy"></button>
        <button type="button" data-lightbox-src="<?= e(img('step-consult.jpg')) ?>" data-caption="Consultation room" aria-label="View photo: Consultation room"><img src="<?= e(img('step-consult.jpg')) ?>" alt="Consultation room" loading="lazy"></button>
      </div>
    </div>
  </div>
</section>

<section class="td-plate" aria-labelledby="care-title" data-reveal>
  <div class="td-plate__head">
    <div>
      <?= eyebrow('Under one roof', 'eyebrow--glass') ?>
      <h2 id="care-title">Five areas of care, one clinic.</h2>
    </div>
    <?= button('All treatments', url('treatments'), 'light') ?>
  </div>
  <div class="c-tech__grid">
    <?php foreach ($categories as $slug => $cat): ?>
      <a class="c-tech" href="<?= e(url('treatments?cat=' . $slug)) ?>" style="text-decoration:none">
        <span class="c-tech__icon"><?= icon($cat['icon']) ?></span>
        <h3><?= e($cat['short']) ?></h3>
        <small><?= count(treatments_in($slug)) ?> treatments</small>
        <p><?= e($cat['intro']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="n-section" id="doctor">
  <div class="container c-doc">
    <div class="c-doc__photo" data-reveal>
      <div class="ph ph--portrait"><?= icon('user') ?><span>Add Dr Kumar Abhishek's photo</span></div>
    </div>
    <div data-reveal>
      <?= eyebrow('Meet the doctor') ?>
      <h2 class="display" data-split><?= e($site['doctor']) ?></h2>
      <p class="doc-profile__role" style="margin-top:14px"><?= e($site['doctor_role']) ?></p>
      <p><?= e($site['doctor_bio']) ?> He leads every consultation and treatment plan at the clinic.</p>
      <dl class="blank-list">
        <div><dt>Qualifications</dt><dd>Add degrees, for example MBBS, MD (Dermatology)</dd></div>
        <div><dt>Registration</dt><dd>Add medical council registration number</dd></div>
        <div><dt>Experience</dt><dd>Add years in practice</dd></div>
        <div><dt>Special interests</dt><dd>Add areas such as acne, vitiligo, lasers or hair loss</dd></div>
      </dl>
      <div class="sg-row">
        <?= button('Book with the doctor', url('book'), 'dark') ?>
        <?php if (!empty($site['social']['YouTube'])): ?><?= button('Watch on YouTube', $site['social']['YouTube'], 'light', ' target="_blank" rel="noopener"') ?><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lightbox__close" type="button" aria-label="Close"><?= icon('close') ?></button>
  <img src="" alt="">
  <p class="lightbox__caption"></p>
</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
