<?php
/**
 * Long-form treatment page sections (used when a treatment has 'sections').
 * Types: steps, cards (style: white | blush | plum), timeline, schedule, panel,
 * compare, media, gallery, cta, reviews, text.
 * An item title may be '' when the live page lists sentences without titles.
 */
foreach ($t['sections'] as $si => $s):
    $type = $s['type'];
?>
<?php if ($type === 'steps'): ?>
<section class="n-section td-sec">
  <div class="container td-steps">
    <div class="td-steps__left">
      <?= eyebrow($s['eyebrow']) ?>
      <h2 data-split><?= e($s['h2']) ?></h2>
      <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
    </div>
    <div>
      <?php if (!empty($s['list_title'])): ?><p class="td-list-title"><?= e($s['list_title']) ?></p><?php endif; ?>
      <ol class="td-steps__list" data-reveal-group>
        <?php foreach ($s['items'] as $i => [$st, $sd]): ?>
          <li class="td-step<?= $st === '' ? ' td-step--plain' : '' ?>" data-reveal-item><b><?= sprintf('%02d', $i + 1) ?></b><?php if ($st !== ''): ?><h3><?= e($st) ?></h3><?php endif; ?><p><?= rich($sd) ?></p></li>
        <?php endforeach; ?>
      </ol>
      <?php if (!empty($s['after'])): ?><p class="td-after" data-reveal><?= rich($s['after']) ?></p><?php endif; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'cards'): $n = count($s['items']); ?>
<section class="n-section td-sec">
  <div class="container">
    <div class="td-sec__head" data-reveal>
      <?= eyebrow($s['eyebrow']) ?>
      <?php if (!empty($s['h2'])): ?><h2 class="td-sec__title" data-split><?= e($s['h2']) ?></h2><?php endif; ?>
      <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
    </div>
    <div class="td-cards td-cards--<?= e($s['style'] ?? 'white') ?><?= $n === 5 ? ' td-cards--32' : ($n === 4 ? ' td-cards--4' : ($n === 7 ? ' td-cards--43' : ($n === 2 ? ' td-cards--2' : ''))) ?>" data-reveal-group>
      <?php foreach ($s['items'] as $i => $it): [$st, $sd] = $it; ?>
        <div class="td-card" data-reveal-item>
          <?php if (($s['style'] ?? 'white') === 'plum'): ?><span class="td-card__num"><?= sprintf('%02d', $i + 1) ?></span><?php else: ?><span class="td-card__icon"><?= icon('check') ?></span><?php endif; ?>
          <?php if ($st !== ''): ?><h3><?= e($st) ?></h3><?php endif; ?><?php if ($sd !== ''): ?><p><?= rich($sd) ?></p><?php endif; ?>
          <?php if (!empty($it[2])): ?><?php if (!empty($it[3])): ?><p class="td-bul-label"><?= e($it[3]) ?></p><?php endif; ?><ul class="td-bul"><?php foreach ($it[2] as $b): ?><li><?= rich($b) ?></li><?php endforeach; ?></ul><?php endif; ?>
          <?php if (!empty($it[4])): ?><a class="td-card__more" href="<?= e(url($it[4])) ?>">Know More</a><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php foreach ((array) ($s['after'] ?? []) as $p): ?><p class="td-cards__after" data-reveal><?= rich($p) ?></p><?php endforeach; ?>
  </div>
</section>

<?php elseif ($type === 'timeline'): ?>
<section class="n-section td-sec">
  <div class="container td-tl">
    <div class="td-tl__media" data-reveal>
      <img src="<?= e(img($s['image'])) ?>" alt="<?= e($s['image_alt'] ?? '') ?>" loading="lazy" decoding="async" width="800" height="1000">
    </div>
    <div class="td-tl__body">
      <div class="td-sec__head" data-reveal>
        <?= eyebrow($s['eyebrow']) ?>
        <h2 class="td-sec__title" data-split><?= e($s['h2']) ?></h2>
        <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
      </div>
      <ol class="td-tl__list" data-reveal-group>
        <?php foreach ($s['items'] as $i => [$st, $sd]): ?>
          <li class="td-tl__item" data-reveal-item><span class="td-tl__dot"><?= $i + 1 ?></span><div><h3><?= e($st) ?></h3><p><?= rich($sd) ?></p></div></li>
        <?php endforeach; ?>
      </ol>
      <?php if (!empty($s['after'])): ?><p class="td-after" data-reveal><?= rich($s['after']) ?></p><?php endif; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'schedule'): ?>
<section class="n-section td-sec">
  <div class="container">
    <div class="td-sec__head" data-reveal>
      <?= eyebrow($s['eyebrow']) ?>
      <h2 class="td-sec__title" data-split><?= e($s['h2']) ?></h2>
      <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
    </div>
    <div class="td-sched" data-reveal-group>
      <?php foreach ($s['items'] as [$st, $sd, $badge]): ?>
        <div class="td-sched__item" data-reveal-item>
          <span class="td-sched__badge"><?= icon('calendar') ?><?= e($badge) ?></span>
          <?php if ($st !== ''): ?><h3><?= e($st) ?></h3><?php endif; ?><p><?= rich($sd) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'panel'): ?>
<section class="n-section td-sec">
  <div class="container">
    <div class="td-panel" data-reveal>
      <div class="td-panel__head">
        <?= eyebrow($s['eyebrow']) ?>
        <?php if (!empty($s['h2'])): ?><h2 class="td-sec__title"><?= e($s['h2']) ?></h2><?php endif; ?>
        <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
      </div>
      <ul class="td-panel__list">
        <?php foreach ($s['items'] as $it): [$st, $sd] = $it; ?>
          <li<?= $st === '' ? ' class="td-panel__plain"' : '' ?>><span class="td-card__icon"><?= icon('check') ?></span><div><?php if ($st !== ''): ?><h3><?= e($st) ?></h3><?php endif; ?><?php if ($sd !== ''): ?><p><?= rich($sd) ?></p><?php endif; ?><?php if (!empty($it[2])): ?><?php if (!empty($it[3])): ?><p class="td-bul-label"><?= e($it[3]) ?></p><?php endif; ?><ul class="td-bul"><?php foreach ($it[2] as $b): ?><li><?= rich($b) ?></li><?php endforeach; ?></ul><?php endif; ?></div></li>
        <?php endforeach; ?>
      </ul>
      <?php if (!empty($s['after'])): ?><p class="td-after td-panel__after"><?= rich($s['after']) ?></p><?php endif; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'compare'): ?>
<section class="td-plate td-sec-plate" data-reveal>
  <div class="td-plate__head"><div><?= eyebrow($s['eyebrow'], 'eyebrow--glass') ?><h2><?= e($s['h2']) ?></h2></div></div>
  <?php foreach ($s['paras'] ?? [] as $p): ?><p class="td-plate__lead"><?= rich($p) ?></p><?php endforeach; ?>
  <div class="td-table">
    <div class="td-row td-row--3 td-row--head"><?php foreach ($s['head'] as $h): ?><span><?= e($h) ?></span><?php endforeach; ?></div>
    <?php foreach ($s['rows'] as [$ra, $rb, $rc]): ?>
      <div class="td-row td-row--3"><strong><?= e($ra) ?></strong><span><small><?= e($s['head'][1]) ?></small><?= e($rb) ?></span><span><small><?= e($s['head'][2]) ?></small><?= e($rc) ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<?php elseif ($type === 'media'): ?>
<section class="n-section td-sec">
  <div class="container td-result<?= !empty($s['shape']) ? ' td-result--' . e($s['shape']) : '' ?><?= !empty($s['reverse']) ? ' td-result--reverse' : '' ?>">
    <figure class="td-video<?= empty($s['video']) ? ' td-video--photo' : '' ?>" data-reveal>
      <?php if (!empty($s['video'])): ?>
      <video src="<?= e(asset($s['video'])) ?>" controls muted playsinline loop preload="none" poster="<?= e(img($s['poster'] ?? $t['image'])) ?>" width="1280" height="720"></video>
      <?php else: ?>
      <img src="<?= e(img($s['image'])) ?>" alt="<?= e($s['image_alt'] ?? '') ?>" loading="lazy" decoding="async" width="1024" height="768">
      <?php endif; ?>
    </figure>
    <div class="td-result__case" data-reveal>
      <?php if (!empty($s['h2'])): ?><h2 class="td-h4"><?= e($s['h2']) ?></h2><?php endif; ?>
      <?php if (!empty($s['h4'])): ?><h4 class="td-h4"><?= e($s['h4']) ?></h4><?php endif; ?>
      <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'gallery'): ?>
<section class="n-section td-sec">
  <div class="container">
    <div class="td-sec__head" data-reveal>
      <?= eyebrow($s['eyebrow']) ?>
      <h2 class="td-sec__title" data-split><?= e($s['h2']) ?></h2>
      <?php foreach ($s['paras'] ?? [] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
    </div>
    <div class="td-gal<?= count($s['items']) < 3 ? ' td-gal--' . count($s['items']) : '' ?>" data-reveal-group>
      <?php foreach ($s['items'] as [$gi, $ga]): ?>
        <figure class="td-gal__item" data-reveal-item><img src="<?= e(img($gi)) ?>" alt="<?= e($ga) ?>" loading="lazy" decoding="async" width="800" height="800"></figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'text'): ?>
<section class="n-section td-sec">
  <div class="container td-steps td-text">
    <div class="td-steps__left">
      <?= eyebrow($s['eyebrow']) ?>
      <h2 data-split><?= e($s['h2']) ?></h2>
    </div>
    <div class="td-text__body" data-reveal>
      <?php foreach ($s['paras'] as $p): ?><p><?= rich($p) ?></p><?php endforeach; ?>
    </div>
  </div>
</section>

<?php elseif ($type === 'cta'): ?>
<section class="td-plate td-cta td-cta--doc" data-reveal>
  <div class="td-cta__copy">
    <?= eyebrow($s['eyebrow'], 'eyebrow--glass') ?>
    <h2><?= e($s['h2']) ?></h2>
    <?php foreach ($s['paras'] ?? [] as $p): ?><p class="td-plate__lead"><?= rich($p) ?></p><?php endforeach; ?>
    <?= button($s['button'], url('book-appointment?concern=' . urlencode($t['name'])), 'light') ?>
  </div>
  <figure class="td-cta__doc">
    <img src="<?= e(img('about/doc.webp')) ?>" alt="Dr. Kumar Abhishek, dermatologist in Bhubaneswar" loading="lazy" decoding="async" width="560" height="856">
    <figcaption class="td-cta__glass">
      <small>Your dermatologist</small>
      <strong>Dr. Kumar Abhishek</strong>
      <span>MD, Dermatology, Venereology &amp; Leprosy · 10 years of expertise</span>
      <a class="td-cta__rating" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><span><b>Excellent</b> · <?= e($site['reviews_count']) ?> Google reviews</span></a>
    </figcaption>
  </figure>
</section>

<?php elseif ($type === 'reviews'): ?>
<section class="n-section td-sec td-sec--reviews">
  <div class="container">
    <div class="td-sec__head td-sec__head--split" data-reveal>
      <div><?= eyebrow($s['eyebrow']) ?><h2 class="td-sec__title" data-split><?= e($s['h2']) ?></h2></div>
      <a class="td-rating" href="<?= e($site['reviews_url']) ?>" target="_blank" rel="noopener">
        <strong>EXCELLENT</strong>
        <span class="stars"><?= str_repeat(icon('star'), 5) ?></span>
        <small>Based on <?= e($site['reviews_count']) ?> reviews · Verified by Trustindex</small>
      </a>
    </div>
    <?php if (!empty($s['widget'])): ?>
    <div class="td-reviews-widget"><script defer async src="<?= e($s['widget']) ?>"></script></div>
    <?php else: ?>
    <div class="td-reviews" data-reveal-group>
      <?php foreach ($s['items'] as [$rn, $rq]): ?>
        <figure class="td-review" data-reveal-item>
          <span class="stars"><?= str_repeat(icon('star'), 5) ?></span>
          <blockquote><?= e($rq) ?></blockquote>
          <figcaption><strong><?= e($rn) ?></strong><small>Google review</small></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php endforeach; ?>
