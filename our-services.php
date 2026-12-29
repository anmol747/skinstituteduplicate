<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Skin, Hair & Laser Treatments in Bhubaneswar | The Skinstitute';
$page['description'] = 'Dermatology, aesthetics, lasers, trichology and dermatosurgery treatments at The Skinstitute, Nayapalli, Bhubaneswar. Every plan starts with a consultation.';
$page['path'] = 'our-services/';
$page['header'] = 'dark';

$hero = [
    'eyebrow' => 'Treatments',
    'title' => 'Care for every',
    'title_em' => 'skin concern.',
    'pill' => 'pill-treat-laser.jpg',
    'lead' => count($treatments) . ' treatments across five areas of care. Not sure where to start? Book a consultation and Dr Kumar Abhishek will guide you.',
    'crumbs' => [['Our Services', 'our-services']],
    'actions' => button('Book a consultation', url('book-appointment'), 'dark'),
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section" aria-label="Treatment list">
  <div class="container">
    <div class="filters" data-filter="t-list" data-filter-param="cat" role="group" aria-label="Filter treatments">
      <button class="filter-btn" type="button" data-filter-value="all" aria-pressed="true">All <small><?= count($treatments) ?></small></button>
      <?php foreach ($categories as $slug => $c): ?>
        <button class="filter-btn" type="button" data-filter-value="<?= e($slug) ?>" aria-pressed="false"><?= e($c['short']) ?> <small><?= count(treatments_in($slug)) ?></small></button>
      <?php endforeach; ?>
    </div>

    <div class="t-grid" id="t-list">
      <?php foreach ($treatments as $t): $c = $categories[$t['cat']]; ?>
        <a class="t-card<?= $t['featured'] ? ' t-card--featured' : '' ?>" href="<?= e(url(treatment_path($t['slug']))) ?>" data-cat="<?= e($t['cat']) ?>">
          <div class="t-card__img"><img src="<?= e(img($t['image'])) ?>" alt="" loading="lazy" width="960" height="1200"></div>
          <?php if ($t['featured']): ?><span class="chip chip--rose">Popular</span><?php endif; ?>
          <div class="t-card__body">
            <h3><?= e($t['name']) ?></h3>
            <p><?= e($t['short']) ?></p>
            <div class="t-card__foot">
              <span class="chip"><?= icon($c['icon']) ?><?= e($c['short']) ?></span>
              <span class="t-card__arrow"><?= icon('arrow-ur') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="empty-note" data-empty hidden>No treatments in this group yet.</p>

    <div class="i-quiz" data-reveal>
      <svg class="i-quiz__deco" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="199" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="140" fill="none" stroke="currentColor"/></svg>
      <div>
        <span class="i-quiz__label">Not sure where to start?</span>
        <h2>One visit tells you which treatment suits your skin.</h2>
        <p>Most concerns can be treated in more than one way. A consultation with <?= e($site['doctor']) ?> shows which option fits your skin, goals and budget.</p>
        <?= button('Book a consultation', url('book-appointment'), 'light') ?>
      </div>
      <div class="i-quiz__steps">
        <div class="i-quiz__step"><b>01</b><span>Tell us what is bothering your skin</span></div>
        <div class="i-quiz__step"><b>02</b><span>Get examined by the dermatologist</span></div>
        <div class="i-quiz__step"><b>03</b><span>Leave with a clear plan and cost</span></div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
