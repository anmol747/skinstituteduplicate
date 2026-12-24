<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'About The Skinstitute | Dr Kumar Abhishek, Dermatologist in Bhubaneswar';
$page['description'] = 'Meet Dr Kumar Abhishek and the clinic. Dermatology, aesthetics, lasers, hair care and dermatosurgery in Nayapalli, Bhubaneswar.';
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
    'title' => 'A calmer way to',
    'title_em' => 'care for skin.',
    'lead' => $site['name'] . ' brings clinical dermatology, aesthetics, lasers, hair care and minor skin surgery under one roof in Nayapalli, Bhubaneswar.',
    'image' => 'clinic-room.jpg',
    'crumbs' => [['Clinic', 'about']],
    'actions' => button('Book a consultation', url('book'), 'light') . '<a class="btn btn-glass" href="#doctor"><span>Meet the doctor</span></a>',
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

<section class="section">
  <div class="container story">
    <figure class="story__media" data-parallax="0.08"><img src="<?= e(img('about-consult.jpg')) ?>" alt="Dermatologist explaining a treatment plan" loading="lazy" width="900" height="1200"></figure>
    <div class="story__body">
      <?= eyebrow('Our story') ?>
      <h2 class="display" data-split>Founded on one <em>simple promise.</em></h2>
      <p>Every patient deserves a proper diagnosis before any treatment. That idea shapes how the clinic works, from the first consultation to the last follow-up visit.</p>
      <p>Whether you come in for acne, hair fall, pigmentation or a minor procedure, you see a qualified dermatologist who examines your skin, explains what is happening and plans treatment around you.</p>
      <p class="muted">Add the clinic's history here: when it opened, milestones and what makes it different.</p>
      <div style="margin-top:28px"><?= button('See all treatments', url('treatments'), 'dark') ?></div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('How we work') ?>
        <h2 class="display" data-split>Four rules we <em>never bend.</em></h2>
      </div>
    </div>
    <div class="values" data-reveal-group>
      <?php foreach ([
          ['shield', 'Diagnosis first', 'Every treatment starts with an examination, not a menu of packages.'],
          ['user', 'Doctor-led care', 'Plans are made and reviewed by a qualified dermatologist.'],
          ['check', 'Honest advice', 'If a treatment will not help you, we will tell you, even if it costs us a booking.'],
          ['drop', 'Gentle by design', 'Settings, products and pace are matched to your skin and comfort.'],
      ] as [$ic, $t, $d]): ?>
        <div class="value" data-reveal-item>
          <span class="point__icon"><?= icon($ic) ?></span>
          <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="doctor" style="background:var(--cream)">
  <div class="container doc-profile">
    <div class="doc-profile__photo">
      <div class="ph ph--portrait"><?= icon('user') ?><span>Add Dr Kumar Abhishek's photo</span></div>
    </div>
    <div>
      <?= eyebrow('Meet the doctor') ?>
      <h2 class="display" data-split><?= e($site['doctor']) ?></h2>
      <p class="doc-profile__role"><?= e($site['doctor_role']) ?></p>
      <p><?= e($site['doctor_bio']) ?> He leads every consultation and treatment plan at the clinic.</p>
      <dl class="blank-list">
        <div><dt>Qualifications</dt><dd>Add degrees, for example MBBS, MD (Dermatology)</dd></div>
        <div><dt>Registration</dt><dd>Add medical council registration number</dd></div>
        <div><dt>Experience</dt><dd>Add years in practice</dd></div>
        <div><dt>Special interests</dt><dd>Add areas such as acne, vitiligo, lasers or hair loss</dd></div>
      </dl>
      <div class="sg-row">
        <?= button('Book with the doctor', url('book'), 'dark') ?>
        <?php if (!empty($site['social']['YouTube'])): ?><?= button('Watch on YouTube', $site['social']['YouTube'], 'outline', ' target="_blank" rel="noopener"') ?><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Inside the clinic') ?>
        <h2 class="display" data-split>A quiet space for <em>your skin.</em></h2>
      </div>
      <p class="section-head__text">Tap a photo to see it larger. Replace these with real photos of the clinic.</p>
    </div>
    <div class="gallery" data-reveal>
      <?php foreach ($gallery as [$file, $cap]): ?>
        <button type="button" data-lightbox-src="<?= e(img($file)) ?>" data-caption="<?= e($cap) ?>" aria-label="View photo: <?= e($cap) ?>">
          <img src="<?= e(img($file)) ?>" alt="<?= e($cap) ?>" loading="lazy">
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--blush)">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Under one roof') ?>
        <h2 class="display" data-split>Five areas of <em>expertise.</em></h2>
      </div>
    </div>
    <div class="cats" data-reveal-group>
      <?php foreach ($categories as $slug => $c): ?>
        <a class="cat-tile" href="<?= e(url('treatments?cat=' . $slug)) ?>" data-reveal-item>
          <span class="point__icon"><?= icon($c['icon']) ?></span>
          <h3><?= e($c['name']) ?></h3>
          <p><?= e($c['intro']) ?></p>
          <span class="link-arrow"><?= count(treatments_in($slug)) ?> treatments <?= icon('arrow') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lightbox__close" type="button" aria-label="Close"><?= icon('close') ?></button>
  <img src="" alt="">
  <p class="lightbox__caption"></p>
</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
