<?php
/**
 * Service category page, e.g. /our-services/asthetics (the live site's URL).
 * Content lives in includes/data/service-categories.php.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/data/service-categories.php';

$slug = (string) ($_GET['cat'] ?? '');
if (!isset($service_categories[$slug])) {
    require __DIR__ . '/404.php';
    return;
}
$sc = $service_categories[$slug];
$links = ['{blog}' => e(url('blog')), '{lasers}' => e(url('our-services/lasers'))];

$page['title'] = $sc['seo_title'];
$page['description'] = $sc['seo_desc'];
$page['path'] = $sc['path'];
$page['header'] = 'dark';
// Same font as the live site (Montserrat, bold headings), like the service pages.
$page['body_class'] = trim(($page['body_class'] ?? '') . ' page-sc page-treatment');
$page['css'] = [
    'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
    asset('css/service-fonts.css'),
];

$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])],
    ], $sc['faqs']),
];
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => $sc['crumb'],
    'itemListElement' => array_map(fn ($i, $n) => [
        '@type' => 'ListItem',
        'position' => $n + 1,
        'name' => $i[0],
        'url' => absolute_url($i[1] . '/'),
    ], $sc['items'], array_keys($sc['items'])),
];

$hero = [
    'eyebrow' => $sc['eyebrow'],
    'title' => $sc['title'],
    'title_em' => $sc['title_em'],
    'pill' => $sc['pill'],
    'lead' => $sc['lead'],
    'crumbs' => [['Our Services', 'our-services'], [$sc['crumb'], rtrim($sc['path'], '/')]],
    'show_crumbs' => true,
    'actions' => button('Book appointment', url('book-appointment'), 'dark'),
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section sc-list" aria-labelledby="sc-list-title">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Our services') ?>
        <h2 id="sc-list-title" class="display" data-split><span class="n-line"><?= e($sc['list_title']) ?></span><span class="n-line"><em><?= e($sc['list_em']) ?></em></span></h2>
      </div>
      <p class="n-intro"><?= count($sc['items']) ?> treatments, each planned and performed by our dermatologists.</p>
    </div>

    <div class="t-grid sc-grid" data-reveal-group>
      <?php foreach ($sc['items'] as [$name, $path, $text, $image]): ?>
        <a class="t-card sc-card" href="<?= e(url($path)) ?>" data-reveal-item>
          <div class="t-card__img"><img src="<?= e(img($image)) ?>" alt="<?= e($name) ?> at The Skinstitute, Bhubaneswar" loading="lazy" width="720" height="428"></div>
          <div class="t-card__body">
            <h3><?= e($name) ?></h3>
            <p><?= e($text) ?></p>
            <div class="t-card__foot">
              <span class="chip"><?= icon('clock') ?><?= e($sc['time']) ?></span>
              <span class="t-card__arrow"><?= icon('arrow-ur') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="i-quiz sc-why" data-reveal>
      <svg class="i-quiz__deco" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="199" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="140" fill="none" stroke="currentColor"/></svg>
      <div>
        <span class="i-quiz__label"><?= e($sc['why']['label']) ?></span>
        <h2><?= e($sc['why']['title']) ?></h2>
        <p><?= e($sc['why']['text']) ?></p>
        <p><?= e($sc['book']['text']) ?> <?= strtr($sc['book']['text2'], $links) ?></p>
        <?= button('Book a consultation', url('book-appointment'), 'light') ?>
      </div>
      <div>
        <p class="sc-why__points-title"><?= e($sc['why']['points_title']) ?></p>
        <div class="i-quiz__steps">
          <?php foreach ($sc['why']['points'] as $n => $pt): ?>
            <div class="i-quiz__step"><b><?= sprintf('%02d', $n + 1) ?></b><span><?= e($pt) ?></span></div>
          <?php endforeach; ?>
        </div>
        <p class="sc-why__note"><?= e($sc['why']['note']) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="n-section n-faq sc-faq" aria-labelledby="faq-title">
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
        <?php foreach ($sc['faqs'] as $i => [$q, $a]): ?>
          <div class="accordion__item n-faq__item<?= $i === 0 ? ' is-open' : '' ?>">
            <h3><button class="accordion__btn" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $i ?>" id="faq-q-<?= $i ?>"><?= e($q) ?><span class="accordion__icon"><?= icon('plus') ?></span></button></h3>
            <div class="accordion__panel" id="faq-<?= $i ?>" role="region" aria-labelledby="faq-q-<?= $i ?>"><div><p><?= strtr($a, $links) ?></p></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
