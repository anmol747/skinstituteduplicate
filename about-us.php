<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'About The Skinstitute, Nayapalli, Bhubaneswar';
$page['description'] = 'Meet Dr Kumar Abhishek and the clinic. Dermatology, aesthetics, lasers, hair care and dermatosurgery in Nayapalli, Bhubaneswar.';
$page['header'] = 'dark';
$page['path'] = 'about-us/';
$page['image'] = 'about/hero-entrance.webp';
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'Physician',
    'name' => $site['doctor'],
    'description' => $site['doctor_bio'],
    'medicalSpecialty' => 'Dermatology',
    'url' => absolute_url('about-us/#mtd'),
    'worksFor' => ['@id' => absolute_url('#clinic')],
];

$hero = [
    'eyebrow' => 'About the Clinic',
    'eyebrow_h1' => true,
    'title' => 'A doctor led way to',
    'pill' => 'about/pill-consult.webp',
    'title_prefix' => 'care for',
    'title_em' => 'skin.',
    'lead' => 'SKINSTITUTE is the brain child of Dr. Kumar Abhishek, a board certified dermatologist in Nayapalli, Bhubaneswar.',
    'crumbs' => [['About Us', 'about-us']],
    'show_crumbs' => true,
    'actions' => button('Book appointment', url('book-appointment'), 'dark'),
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<!-- ================= CLINIC ENTRANCE ================= -->
<figure class="c-wide ab-entrance">
  <img src="<?= e(img('about/hero-entrance.webp')) ?>" alt="Entrance of Skinstitute, Dr. Kumar Abhishek's skin clinic in Nayapalli, Bhubaneswar" width="1380" height="680" data-parallax="0.06">
  <figcaption class="td-spec">
    <small><span class="dot"></span>Mon to Sat, 9 am to 12 pm and 4 pm to 8 pm</small>
    <strong>N6-183 Jayadev Vihar, IRC Village</strong>
    <span class="ab-entrance__note">Nayapalli, Bhubaneswar-751015 · Sunday closed</span>
  </figcaption>
</figure>

<!-- ================= STORY + NUMBERS ================= -->
<section class="n-section" id="as">
  <div class="container td-steps">
    <div class="td-steps__left">
      <?= eyebrow('About our clinic') ?>
      <h2 data-split>Know about <em>Skinstitute</em></h2>
      <p>We at SKINSTITUTE aim to provide the best in class skin care solutions with a goal to treat the patient holistically.</p>
      <?= button('Book appointment', url('book-appointment'), 'dark') ?>
    </div>
    <ul class="td-steps__list ab-numbers" data-reveal-group>
      <?php foreach ([
          [1254, '+', 'Surgeries', 'Dermatosurgery at the clinic, from acne scar and vitiligo surgery to mole and cyst removal.'],
          [20000, '+', 'Patients', 'Patients treated for skin, hair and nail concerns at Skinstitute.'],
          [4000, '+', 'laser treatments', 'Laser hair reduction, toning, carbon peel and more, done at the clinic.'],
          [10, ' yrs', 'Of expertise', "Dr. Kumar Abhishek's years of practice in dermatology."],
      ] as [$n, $suf, $t, $d]): ?>
        <li class="td-step" data-reveal-item><b><span data-count="<?= $n ?>"><?= number_format($n) ?></span><?= e($suf) ?></b><h3><?= e($t) ?></h3><p><?= e($d) ?></p></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ================= VALUES + MISSION ================= -->
<section class="i-method ab-values" aria-labelledby="values-title" data-reveal>
  <?= eyebrow('What we stand for') ?>
  <h2 id="values-title">Three values we <em>never bend.</em></h2>
  <div class="i-method__grid">
    <?php foreach ([
        ['Patients First', 'We at SKINSTITUTE aim to provide the best in class skin care solutions with a goal to treat the patient holistically.'],
        ['Professional Culture', 'We at SKINSTITUTE aim to provide the best in class skin care solutions with a goal to treat the patient holistically.'],
        ['Social Activity', 'We aim to contribute to the society through'],
    ] as $n => [$t, $d]): ?>
      <div class="i-method__card"><b><?= sprintf('%02d', $n + 1) ?></b><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
    <?php endforeach; ?>
    <a class="i-method__card ab-values__book" href="<?= e(url('book-appointment')) ?>">
      <b>04</b>
      <h3>Same care, same commitment.</h3>
      <p>Consultation fee: <?= e($site['consult_fee']) ?>, effective 1st January 2027.</p>
      <span class="ab-go"><span class="n-round"><?= icon('arrow-ur') ?></span>Book appointment</span>
    </a>
  </div>
  <div class="ab-mv">
    <div class="ab-mv__card">
      <?= eyebrow('Our Mission') ?>
      <p>Our aim is to promote, provide and popularize clinical dermatology, aesthetic dermatology, paediatric dermatology, dermatosurgery among the masses of Odisha. Alongside promoting these we target to be involved in research and innovations in dermatology.</p>
    </div>
    <div class="ab-mv__card">
      <?= eyebrow('Our Vision') ?>
      <p>SKINSTITUTE will ensure and work towards a vision of providing high quality wholesome skin care in Odisha. We aim to be the leader in excellence, innovations and patient care in this part of the country. We also aim to be the pioneers in the field of research in dermatology in order to benefit the classes of public in the eastern state.</p>
    </div>
  </div>
</section>

<!-- ================= CLINIC PHOTOS ================= -->
<section class="n-section" id="cp">
  <div class="container">
    <div class="c-gallery" data-reveal>
      <button type="button" data-lightbox-src="<?= e(img('about/gal-1.webp')) ?>" data-caption="Laser treatment room at Skinstitute, Bhubaneswar" aria-label="View photo: Laser treatment room"><img src="<?= e(img('about/gal-1.webp')) ?>" alt="Laser treatment room at Skinstitute, Bhubaneswar" loading="lazy" width="1100" height="733"></button>
      <div class="c-gallery__col">
        <button type="button" data-lightbox-src="<?= e(img('about/gal-2.webp')) ?>" data-caption="Reception at Skinstitute" aria-label="View photo: Reception"><img src="<?= e(img('about/gal-2.webp')) ?>" alt="Reception at Skinstitute" loading="lazy" width="720" height="542"></button>
        <button type="button" data-lightbox-src="<?= e(img('about/gal-3.webp')) ?>" data-caption="Skinstitute care team" aria-label="View photo: Care team"><img src="<?= e(img('about/gal-3.webp')) ?>" alt="Skinstitute care team" loading="lazy" width="720" height="479"></button>
      </div>
    </div>
  </div>
</section>

<!-- ================= UNDER ONE ROOF ================= -->
<section class="td-plate" aria-labelledby="care-title" data-reveal>
  <div class="td-plate__head">
    <div>
      <?= eyebrow('Under one roof', 'eyebrow--glass') ?>
      <h2 id="care-title">Five areas of care, one clinic.</h2>
    </div>
    <?= button('All treatments', url('our-services'), 'light') ?>
  </div>
  <div class="c-tech__grid">
    <?php foreach ($categories as $slug => $cat): ?>
      <a class="c-tech" href="<?= e(url('our-services?cat=' . $slug)) ?>" style="text-decoration:none">
        <span class="c-tech__icon"><?= icon($cat['icon']) ?></span>
        <h3><?= e($cat['short']) ?></h3>
        <small><?= count(treatments_in($slug)) ?> treatments</small>
        <p><?= e($cat['intro']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= DOCTOR ================= -->
<section class="n-section" id="mtd">
  <div class="container c-doc">
    <div class="c-doc__photo" data-reveal>
      <img src="<?= e(img('about/doc.webp')) ?>" alt="Dr. Kumar Abhishek, dermatologist in Bhubaneswar, at DERMACON" loading="lazy" width="560" height="856">
      <span class="glass-pill glass-pill--dark c-doc__badge"><i class="dot"></i>Board certified dermatologist</span>
    </div>
    <div data-reveal>
      <?= eyebrow('Dermatologist') ?>
      <h2 class="display" data-split>Dr. Kumar <em>Abhishek</em></h2>
      <p class="ab-bio">SKINSTITUTE is the brain child of Dr. Kumar Abhishek. Dr. Abhishek is a well trained, board certified dermatologist of repute. He is also a good academician and skillful orator. He is an alumnus of prestigious SCB Medical College, Cuttack. He has completed his MD in Dermatology, Venerology &amp; Leprosy from the renowned Bangalore Medical College &amp; Research Institute under RGUHS.</p>
      <ul class="ab-creds">
        <?php foreach (['MD, Dermatology, Venereology & Leprosy', 'Bangalore Medical College & Research Institute (RGUHS)', 'Alumnus, SCB Medical College, Cuttack', '10 years of expertise'] as $c): ?>
          <li><i><?= icon('check') ?></i><?= e($c) ?></li>
        <?php endforeach; ?>
      </ul>
      <?= button('Book appointment', url('book-appointment'), 'dark') ?>
    </div>
  </div>
</section>

<!-- ================= CERTIFICATION ================= -->
<section class="n-section ab-certs" aria-labelledby="cert-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Credentials') ?>
        <h2 id="cert-title" class="display" data-split>Certification</h2>
      </div>
      <p class="n-intro">Registration and degree certificates of Dr. Kumar Abhishek. Open any card to view the full document.</p>
    </div>
    <div class="ab-certs__grid" data-reveal-group>
      <?php foreach ([
          ['about/cert-1.webp', 'Odisha Council of Medical Registration certificate', 'Registration', 'Odisha Council of Medical Registration', 'Renewal of registration under section 22 of the Odisha Medical Registration Act, 1961.', 'wp-content/uploads/2023/05/registration.pdf'],
          ['about/cert-2.webp', 'National Board of Examinations certificate', 'DNB', 'National Board of Examinations, New Delhi', 'Diplomate of National Board, Dermatology, Venereology and Leprosy.', 'wp-content/uploads/2023/05/Scan-Feb-11-2019.pdf'],
          ['about/cert-3.webp', 'Rajiv Gandhi University of Health Sciences MD degree', 'MD', 'Rajiv Gandhi University of Health Sciences', 'Doctor of Medicine, Dermatology, Venereology and Leprosy, April 2015.', 'wp-content/uploads/2023/05/Scan-17-Aug-18-9.pdf'],
      ] as [$im, $alt, $lab, $t, $d, $pdf]): ?>
        <a class="ab-cert" href="<?= e(absolute_url($pdf)) ?>" target="_blank" rel="noopener" data-reveal-item>
          <span class="ab-cert__img"><img src="<?= e(img($im)) ?>" alt="<?= e($alt) ?>" loading="lazy"></span>
          <span class="ab-cert__body">
            <small><?= e($lab) ?></small>
            <strong><?= e($t) ?></strong>
            <span class="ab-cert__text"><?= e($d) ?></span>
            <span class="ab-go"><span class="n-round"><?= icon('arrow-ur') ?></span>View certificate</span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= MOMENTS ================= -->
<section class="n-section ab-moments" id="tp" aria-labelledby="moments-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Moments') ?>
        <h2 id="moments-title" class="display" data-split>Beyond the <em>clinic.</em></h2>
      </div>
      <p class="n-intro">Conferences, workshops and community events with Dr. Kumar Abhishek.</p>
    </div>
    <div class="ab-moments__grid" data-reveal-group>
      <?php foreach ([
          ['about/evt-1.webp', 'Dr. Kumar Abhishek as faculty at DERMACON, Hyderabad', 'DERMACON, Hyderabad', 'Faculty, IADVL national conference'],
          ['about/evt-2.webp', 'Dr. Kumar Abhishek speaking at a laser workshop at KIMS', 'Laser workshop, KIMS', 'Speaker, IADVL Academy'],
          ['about/evt-3.webp', 'Dr. Kumar Abhishek felicitated at the IADVL laser workshop', 'KIMS, Bhubaneswar', 'Felicitated at the laser workshop'],
          ['about/evt-4.webp', 'Dr. Kumar Abhishek at a community event', 'Community event', 'December 2023'],
      ] as [$im, $alt, $t, $d]): ?>
        <figure class="ab-moment" data-reveal-item>
          <img src="<?= e(img($im)) ?>" alt="<?= e($alt) ?>" loading="lazy" width="390" height="500">
          <figcaption><strong><?= e($t) ?></strong><small><?= e($d) ?></small></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lightbox__close" type="button" aria-label="Close"><?= icon('close') ?></button>
  <img src="" alt="">
  <p class="lightbox__caption"></p>
</div>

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
