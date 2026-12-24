<?php
/**
 * Inner page hero, Nacre style: label, big title on two lines (with a small photo
 * pill and an italic ending), and a short intro with buttons on the right.
 *   $hero = ['eyebrow' => '', 'title' => '', 'title_em' => '', 'pill' => 'pill-about-glow.jpg' | false,
 *            'lead' => '', 'actions' => '', 'right' => '', 'crumbs' => [['Label','path']]]
 */
$hero += ['eyebrow' => '', 'title_em' => '', 'pill' => 'pill-about-glow.jpg', 'lead' => '', 'actions' => '', 'right' => '', 'crumbs' => []];
$crumb_schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
$crumbs = array_merge([['Home', '']], $hero['crumbs']);
foreach ($crumbs as $i => [$label, $path]) {
    $crumb_schema['itemListElement'][] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => absolute_url($path)];
}
?>
<section class="i-hero">
  <div class="container i-hero__grid">
    <div class="i-hero__title">
      <?php if ($hero['eyebrow']): ?><?= eyebrow($hero['eyebrow']) ?><?php endif; ?>
      <h1 class="i-hero__h1" data-split>
        <span class="n-line"><?= e($hero['title']) ?></span>
        <?php if ($hero['title_em']): ?><span class="n-line"><?= $hero['pill'] ? heading_pill($hero['pill']) . ' ' : '' ?><em><?= e($hero['title_em']) ?></em></span><?php endif; ?>
      </h1>
    </div>
    <?php if ($hero['lead'] || $hero['actions'] || $hero['right']): ?>
      <div class="i-hero__right" data-reveal>
        <?php if ($hero['lead']): ?><p><?= e($hero['lead']) ?></p><?php endif; ?>
        <?php if ($hero['actions']): ?><div class="i-hero__actions"><?= $hero['actions'] ?></div><?php endif; ?>
        <?= $hero['right'] ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= schema($crumb_schema) ?>
