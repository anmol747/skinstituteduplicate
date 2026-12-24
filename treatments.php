<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Skin, Hair & Laser Treatments in Bhubaneswar | The Skinstitute';
$page['description'] = 'Dermatology, aesthetics, lasers, trichology and dermatosurgery treatments at The Skinstitute, Nayapalli, Bhubaneswar. Every plan starts with a consultation.';
$page['path'] = 'treatments';
$page['header'] = 'dark';

$hero = [
    'eyebrow' => 'All treatments',
    'title' => 'Treatments built',
    'title_em' => 'around you.',
    'lead' => count($treatments) . ' treatments across five areas of care. Not sure where to start? Book a consultation and Dr Kumar Abhishek will guide you.',
    'crumbs' => [['Treatments', 'treatments']],
    'actions' => button('Book a consultation', url('book'), 'dark') . button('Ask on WhatsApp', whatsapp_link('Hello, I would like advice on a treatment.'), 'outline', ' target="_blank" rel="noopener"'),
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
        <a class="t-card<?= $t['featured'] ? ' t-card--featured' : '' ?>" href="<?= e(url('treatments/' . $t['slug'])) ?>" data-cat="<?= e($t['cat']) ?>">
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

    <div class="help-band" data-reveal>
      <span class="help-band__icon"><?= icon('sparkle') ?></span>
      <div>
        <h2>Not sure which treatment is right for you?</h2>
        <p>Most concerns can be treated in more than one way. A consultation shows which option suits your skin, goals and budget.</p>
      </div>
      <div class="help-band__actions">
        <?= button('Book a consultation', url('book'), 'dark') ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
