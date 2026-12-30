<?php
require __DIR__ . '/includes/bootstrap.php';

$live = strtolower($_GET['live'] ?? '');
// Pages that moved to a new address: the old address sends visitors there with a 301.
$moved = ['asthetics/platelet-rich-plasma-in-face' => 'platelet-rich-plasma']; // old live path => slug of the page now
if (isset($moved[$live])) {
    header('Location: ' . url(treatment_path($moved[$live])), true, 301);
    exit;
}
if ($live !== '') {
    // Page at its live site address, e.g. our-services/asthetics/vampire-lift
    $t = null;
    if (preg_match('#^[a-z-]+/[a-z0-9-]+$#', $live)) {
        foreach ($treatments as $x) {
            if (treatment_path($x['slug']) === 'our-services/' . $live) { $t = $x; break; }
        }
    } elseif (preg_match('#^[a-z0-9-]+$#', $live)) {
        // Live landing pages right under /our-services/, e.g. our-services/keloid-treatment-bhubaneswar.
        // They are not listed on the Our Services or category pages.
        foreach (require __DIR__ . '/includes/data/landing-pages.php' as $x) {
            if (treatment_path($x['slug']) === 'our-services/' . $live) { $t = $x + ['landing' => true]; break; }
        }
    }
} else {
    $slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
    $t = $slug ? find_treatment($slug) : null;
    // Old /treatments/ address of a page that now lives at its live site address.
    if ($t && !str_starts_with(treatment_path($t['slug']), 'treatments/')) {
        header('Location: ' . url(treatment_path($t['slug'])), true, 301);
        exit;
    }
}
if (!$t) {
    not_found();
}
$c = $categories[$t['cat']];

$page['title'] = $t['seo_title'] ?? ($t['name'] . ' in Bhubaneswar | The Skinstitute');
$page['description'] = $t['seo_desc'] ?? ($t['short'] . ' At The Skinstitute, Nayapalli, Bhubaneswar, with ' . $site['doctor'] . '.');
$tpath = treatment_path($t['slug']);
$cp = category_page($t['cat']);
// Landing pages sit right under Our Services, so their breadcrumb skips the category.
$crumb_cp = !empty($t['landing']) ? null : $cp;
$page['path'] = str_starts_with($tpath, 'treatments/') ? $tpath : $tpath . '/';
$page['image'] = $t['image'];
$page['header'] = 'dark';
// Service pages use the live site's font (Montserrat) and load their extra styles in the head.
$page['body_class'] = trim(($page['body_class'] ?? '') . ' page-treatment');
$page['css'] = [
    'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
    asset('css/treatment-sections.css'),
    asset('css/service-fonts.css'),
];
$page['preload'] = $t['image'];
if (($t['procedure_schema'] ?? true)) $page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'MedicalProcedure',
    'name' => $t['name'],
    'description' => $t['short'],
    'url' => absolute_url($page['path']),
    'procedureType' => $t['cat'] === 'dermatosurgery' ? 'https://schema.org/SurgicalProcedure' : 'https://schema.org/NoninvasiveProcedure',
    'bodyLocation' => 'Skin',
];
if (!empty($t['faqs'])) $page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $t['faqs']),
];
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => absolute_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Services', 'item' => absolute_url('our-services/')],
        ...($crumb_cp ? [['@type' => 'ListItem', 'position' => 3, 'name' => $crumb_cp['name'], 'item' => absolute_url($crumb_cp['path'] . '/')]] : []),
        ['@type' => 'ListItem', 'position' => $crumb_cp ? 4 : 3, 'name' => $t['name'], 'item' => absolute_url($page['path'])],
    ],
];

$related = array_values(array_filter(treatments_in($t['cat']), fn ($x) => $x['slug'] !== $t['slug']));
usort($related, fn ($a, $b) => (int) $b['featured'] <=> (int) $a['featured']);
$related = array_slice($related, 0, 3);
// Live-content pages can name their own related pages (URLs from the page list only).
if (!empty($t['related_links'])) {
    $related = array_map(fn ($r) => ['name' => $r[0], 'path' => $r[1], 'image' => $r[2], 'cat' => $r[3] ?? $t['cat']], $t['related_links']);
}
$facts = $t['facts'];
// Service pages do not mention the consultation fee.
$cta = [
    'note'  => $site['address_line'] . ', ' . $site['city'] . ' · The clinic will call you back',
    'photo' => 'about/team-two.webp',
    'alt'   => 'Skinstitute team welcoming patients at the clinic in Nayapalli, Bhubaneswar',
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
?>

<section class="td-hero">
  <div class="container">
    <div class="td-hero__grid">
      <div class="td-hero__copy">
        <nav class="td-crumbs" aria-label="Breadcrumb">
          <a href="<?= e(url()) ?>">Home</a><span aria-hidden="true">/</span>
          <a href="<?= e(url('our-services')) ?>">Our Services</a><span aria-hidden="true">/</span>
          <?php if (empty($t['landing'])): ?><a href="<?= e(url($cp ? $cp['path'] : 'our-services?cat=' . $t['cat'])) ?>"><?= e($cp ? $cp['name'] : $c['short']) ?></a><span aria-hidden="true">/</span><?php endif; ?>
          <span aria-current="page"><?= e($t['h1'] ?? $t['name']) ?></span>
        </nav>
        <h1 data-split><?= e($t['h1'] ?? $t['name']) ?></h1>
        <p class="td-hero__lead" data-reveal><?= rich($t['lead']) ?></p>
        <?php if (!empty($t['lead2'])): ?><p class="td-hero__lead" data-reveal><?= rich($t['lead2']) ?></p><?php endif; ?>
        <?php if (!empty($t['lead3'])): ?><p class="td-hero__lead" data-reveal><?= rich($t['lead3']) ?></p><?php endif; ?>
        <div class="td-tags" data-reveal><?php foreach ($facts as $v): ?><span class="tag"><?= e($v) ?></span><?php endforeach; ?></div>
        <?= button($t['book_label'] ?? 'Book this treatment', url('book-appointment?concern=' . urlencode($t['name'])), 'dark', ' data-reveal') ?>
      </div>
      <figure class="td-hero__photo" data-reveal>
        <img src="<?= e(img($t['image'])) ?>" alt="<?= e($t['image_alt'] ?? ($t['name'] . ' at The Skinstitute')) ?>" fetchpriority="high" width="1400" height="1400"<?= !empty($t['image_pos']) ? ' style="object-position:' . e($t['image_pos']) . '"' : '' ?>>
        <figcaption class="td-spec">
          <small><?= e($c['short']) ?></small>
          <strong><?= e($t['name']) ?></strong>
          <ul>
            <?php foreach (array_slice($t['good_for'] ?: ['Planned after a consultation', 'Settings matched to your skin', 'Reviewed at follow-up'], 0, 3) as $g): ?><li><?= icon('check') ?><?= e($g) ?></li><?php endforeach; ?>
          </ul>
        </figcaption>
      </figure>
    </div>

  </div>
</section>

<?php if (!empty($t['sections'])): require __DIR__ . '/includes/partials/treatment-sections.php'; else: ?>
<section class="n-section">
  <div class="container td-steps">
    <div class="td-steps__left">
      <?= eyebrow('What to expect') ?>
      <h2 data-split>From first visit to lasting results.</h2>
      <?php foreach ($t['overview'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
    </div>
    <ol class="td-steps__list" data-reveal-group>
      <?php foreach ($t['steps'] as $i => [$st, $sd]): ?>
        <li class="td-step" data-reveal-item><b><?= sprintf('%02d', $i + 1) ?></b><h3><?= e($st) ?></h3><p><?= e($sd) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="td-plate" aria-labelledby="cost-title" data-reveal>
  <div class="td-plate__head">
    <div>
      <?= eyebrow('Costs and visits', 'eyebrow--glass') ?>
      <h2 id="cost-title">Clear costs, explained before you start.</h2>
    </div>
    <span class="td-save">No hidden charges</span>
  </div>
  <div class="td-table">
    <div class="td-row td-row--head"><span>Visit</span><span>What happens</span><span>Cost</span><span></span></div>
    <div class="td-row"><strong><?= e($t['name']) ?></strong><span><?= e(reset($facts)) ?></span><b>After exam</b><span class="n-round"><?= icon('arrow-ur') ?></span></div>
    <div class="td-row"><strong>Course</strong><span><?= e(count($facts) > 1 ? array_values($facts)[1] : 'As advised') ?></span><b>Shared upfront</b><span class="n-round"><?= icon('arrow-ur') ?></span></div>
    <div class="td-row"><strong>Follow-up</strong><span>Progress check and plan review</span><b>Ask the clinic</b><span class="n-round"><?= icon('arrow-ur') ?></span></div>
  </div>
  <p class="disclaimer" style="color:rgba(255, 255, 255, .6);margin-top:20px">Times and session numbers are typical ranges. Your own plan may differ after your consultation.</p>
</section>

<section class="n-section">
  <div class="container td-result">
    <?php
      $alt_photo = $t['image'];
      foreach ($image_pools[$t['cat']] as $cand) { if ($cand !== $t['image']) { $alt_photo = $cand; break; } }
    ?>
    <?php
      $ba_by_slug = ['laser-hair-removal' => 'ba-hair', 'laser-beard-shaping' => 'ba-hair', 'laser-toning' => 'ba-pigment', 'acne-scar-surgery' => 'ba-scars', 'scar-revision' => 'ba-scars', 'acne-treatment' => 'ba-acne', 'laser-acne-reduction' => 'ba-acne'];
      $ba_by_cat  = ['dermatology' => 'ba-acne', 'lasers' => 'ba-pigment', 'trichology' => 'ba-hairloss', 'aesthetics' => 'ba-dull', 'dermatosurgery' => 'ba-scars'];
      $ba = $ba_by_slug[$t['slug']] ?? $ba_by_cat[$t['cat']];
    ?>
    <?= case_media(['photo' => $alt_photo, 'before' => $ba . '-before.jpg', 'after' => $ba . '-after.jpg', 'title' => $t['name'] . ' (sample image)', 'caption' => 'Sample image'], 'ba') ?>
    <div class="td-result__case" data-reveal>
      <?= eyebrow('Real result') ?>
      <blockquote>Add a real patient's words about this treatment here, with their written permission.</blockquote>
      <p><strong>Patient name</strong> <small>· area, sessions, time</small></p>
    </div>
  </div>
</section>

<?php if ($t['good_for'] || $t['not_for']): ?>
<section class="n-section" style="padding-top:0">
  <div class="container td-suits" data-reveal-group>
    <div class="td-suit" data-reveal-item>
      <h3>Often a good fit for</h3>
      <ul><?php foreach ($t['good_for'] as $g): ?><li><?= icon('check') ?><?= e($g) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="td-suit td-suit--no" data-reveal-item>
      <h3>We may advise against it when</h3>
      <ul><?php foreach ($t['not_for'] as $g): ?><li><?= icon('minus') ?><?= e($g) ?></li><?php endforeach; ?></ul>
    </div>
  </div>
</section>
<?php endif; ?>
<?php endif; ?>

<?php if (!empty($t['faqs'])): ?>
<section class="n-section n-faq" style="padding-top:0">
  <div class="container n-faq__grid">
    <div class="n-faq__side">
      <?= eyebrow('Questions') ?>
      <?php if (!empty($t['faq_title'])): ?>
      <h2 class="display" data-split><span class="n-line"><?= e($t['faq_title'][0]) ?></span><span class="n-line"><em><?= e($t['faq_title'][1]) ?></em></span></h2>
      <?php else: ?>
      <h2 class="display" data-split><span class="n-line"><?= e($t['name']) ?>,</span><span class="n-line"><em>answered.</em></span></h2>
      <?php endif; ?>
      <div class="n-faq__card" data-reveal>
        <div class="n-faq__faces">
          <?php foreach (['fav-1', 'fav-2', 'fav-3', 'fav-4'] as $f): ?><img src="<?= e(img('home/' . $f . '.webp')) ?>" alt="" loading="lazy" decoding="async" width="80" height="80"><?php endforeach; ?>
        </div>
        <h3>Still unsure?</h3>
        <p>Talk to our team on <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a>, or send us a message on WhatsApp.</p>
        <?= button('Chat on WhatsApp', whatsapp_link('Hi, I have a question about ' . $t['name']), 'light', ' target="_blank" rel="noopener"') ?>
      </div>
    </div>
    <div class="n-faq__list" data-accordion>
      <?php foreach ($t['faqs'] as $i => [$q, $a]): ?>
        <div class="accordion__item n-faq__item<?= $i === 0 ? ' is-open' : '' ?>">
          <h3><button class="accordion__btn" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="tq-<?= $i ?>" id="tq-b-<?= $i ?>"><?= e($q) ?><span class="accordion__icon"><?= icon('plus') ?></span></button></h3>
          <div class="accordion__panel" id="tq-<?= $i ?>" role="region" aria-labelledby="tq-b-<?= $i ?>"><div><p><?= e($a) ?></p></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section class="n-section" style="padding-top:0">
  <div class="container">
    <div class="n-head n-head--split" style="margin-bottom:40px">
      <h2 class="display" data-split style="font-size:clamp(40px,2vw + 34px,64px)">Other treatments</h2>
      <?= button('All ' . strtolower($c['short']) . ' treatments', url($cp ? $cp['path'] : 'our-services?cat=' . $t['cat']), 'light') ?>
    </div>
    <div class="td-related" data-reveal-group>
      <?php foreach ($related as $r): ?>
        <a class="td-rel" href="<?= e(url($r['path'] ?? treatment_path($r['slug']))) ?>" data-reveal-item>
          <img src="<?= e(img($r['image'])) ?>" alt="" loading="lazy" width="250" height="250">
          <div><strong><?= e($r['name']) ?></strong><span><?= e($categories[$r['cat']]['short']) ?></span></div>
          <span class="n-round"><?= icon('arrow-ur') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
