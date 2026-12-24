<?php
require __DIR__ . '/includes/bootstrap.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
$t = $slug ? find_treatment($slug) : null;
if (!$t) {
    not_found();
}
$c = $categories[$t['cat']];

$page['title'] = $t['name'] . ' in Bhubaneswar | The Skinstitute';
$page['description'] = $t['short'] . ' At The Skinstitute, Nayapalli, Bhubaneswar, with ' . $site['doctor'] . '.';
$page['path'] = 'treatments/' . $t['slug'];
$page['image'] = $t['image'];
$page['header'] = 'dark';
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'MedicalProcedure',
    'name' => $t['name'],
    'description' => $t['short'],
    'url' => absolute_url($page['path']),
    'procedureType' => $t['cat'] === 'dermatosurgery' ? 'https://schema.org/SurgicalProcedure' : 'https://schema.org/NoninvasiveProcedure',
    'bodyLocation' => 'Skin',
];
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $t['faqs']),
];
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => absolute_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Treatments', 'item' => absolute_url('treatments')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $t['name'], 'item' => absolute_url($page['path'])],
    ],
];

$related = array_values(array_filter(treatments_in($t['cat']), fn ($x) => $x['slug'] !== $t['slug']));
usort($related, fn ($a, $b) => (int) $b['featured'] <=> (int) $a['featured']);
$related = array_slice($related, 0, 3);
$facts = $t['facts'];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
?>

<section class="detail-hero">
  <div class="detail-hero__frame">
    <div class="detail-hero__body">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="<?= e(url()) ?>">Home</a><span aria-hidden="true">/</span>
        <a href="<?= e(url('treatments')) ?>">Treatments</a><span aria-hidden="true">/</span>
        <a href="<?= e(url('treatments?cat=' . $t['cat'])) ?>"><?= e($c['short']) ?></a><span aria-hidden="true">/</span>
        <span aria-current="page"><?= e($t['name']) ?></span>
      </nav>
      <span class="chip"><?= icon($c['icon']) ?><?= e($c['name']) ?></span>
      <h1 class="display" data-hero-title><?= e($t['name']) ?></h1>
      <p class="detail-hero__lead" data-hero-fade><?= e($t['lead']) ?></p>
      <dl class="meta-row" data-hero-fade>
        <?php foreach ($facts as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
      </dl>
      <div class="detail-hero__actions" data-hero-fade>
        <?= button('Book a consultation', url('book?concern=' . urlencode($t['name'])), 'dark') ?>
        <?= button('Ask on WhatsApp', whatsapp_link('Hello, I would like to know more about ' . $t['name'] . '.'), 'outline', ' target="_blank" rel="noopener"') ?>
      </div>
    </div>
    <figure class="detail-hero__media" data-hero-card>
      <img src="<?= e(img($t['image'])) ?>" alt="<?= e($t['name']) ?> at The Skinstitute" width="960" height="1200" data-hero-img>
    </figure>
  </div>
</section>

<section class="section">
  <div class="container detail">
    <div class="prose">
      <h2>About this treatment</h2>
      <?php foreach ($t['overview'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      <p class="disclaimer">Times and session numbers are typical ranges. Your own plan may differ after your consultation.</p>
    </div>
    <aside class="side-card" aria-label="Quick facts">
      <h2>Quick facts</h2>
      <dl class="facts">
        <?php foreach ($facts as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
        <div><dt>Consultation</dt><dd><?= e($site['consult_fee']) ?></dd></div>
      </dl>
      <?= button('Book this treatment', url('book?concern=' . urlencode($t['name'])), 'dark') ?>
      <p class="side-card__note"><?= icon('phone') ?> Or call <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></p>
    </aside>
  </div>
</section>

<section class="section" style="background:var(--cream)">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('How it works') ?>
        <h2 class="display" data-split>From first visit to <em>lasting results.</em></h2>
      </div>
    </div>
    <ol class="timeline" data-reveal-group>
      <?php foreach ($t['steps'] as [$st, $sd]): ?>
        <li data-reveal-item><h3><?= e($st) ?></h3><p><?= e($sd) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<?php if ($t['good_for'] || $t['not_for']): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Is it right for you?') ?>
        <h2 class="display" data-split>Who it <em>suits best.</em></h2>
      </div>
      <p class="section-head__text">An honest guide. Your dermatologist will confirm after examining your skin.</p>
    </div>
    <div class="fit" data-reveal-group>
      <div class="fit__card" data-reveal-item>
        <h3>Often a good fit for</h3>
        <ul class="ticks"><?php foreach ($t['good_for'] as $g): ?><li><?= icon('check') ?><?= e($g) ?></li><?php endforeach; ?></ul>
      </div>
      <div class="fit__card fit__card--no" data-reveal-item>
        <h3>We may advise against it when</h3>
        <ul class="ticks"><?php foreach ($t['not_for'] as $g): ?><li><?= icon('minus') ?><?= e($g) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section faq">
  <div class="container faq__grid">
    <div class="faq__side">
      <?= eyebrow('Questions') ?>
      <h2 class="display" data-split><?= e($t['name']) ?>, <em>answered.</em></h2>
    </div>
    <div class="accordion" data-accordion>
      <?php foreach ($t['faqs'] as $i => [$q, $a]): ?>
        <div class="accordion__item<?= $i === 0 ? ' is-open' : '' ?>">
          <h3><button class="accordion__btn" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="tq-<?= $i ?>" id="tq-b-<?= $i ?>"><?= e($q) ?><span class="accordion__icon"><?= icon('plus') ?></span></button></h3>
          <div class="accordion__panel" id="tq-<?= $i ?>" role="region" aria-labelledby="tq-b-<?= $i ?>"><div><p><?= e($a) ?></p></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <?= eyebrow('Related') ?>
        <h2 class="display" data-split>More in <em><?= e(strtolower($c['short'])) ?>.</em></h2>
      </div>
      <?= button('All ' . strtolower($c['short']) . ' treatments', url('treatments?cat=' . $t['cat']), 'outline') ?>
    </div>
    <div class="t-grid">
      <?php foreach ($related as $r): ?>
        <a class="t-card" href="<?= e(url('treatments/' . $r['slug'])) ?>">
          <div class="t-card__img"><img src="<?= e(img($r['image'])) ?>" alt="" loading="lazy" width="960" height="1200"></div>
          <div class="t-card__body">
            <h3><?= e($r['name']) ?></h3>
            <p><?= e($r['short']) ?></p>
            <div class="t-card__foot"><span class="chip"><?= icon($c['icon']) ?><?= e($c['short']) ?></span><span class="t-card__arrow"><?= icon('arrow-ur') ?></span></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
