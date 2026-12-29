<?php
/**
 * Inner page hero, Nacre style: label, big title on two lines (with a small photo
 * pill and an italic ending), and a short intro with buttons on the right.
 *   $hero = ['eyebrow' => '', 'title' => '', 'title_em' => '', 'pill' => 'pill-about-glow.jpg' | false,
 *            'lead' => '', 'actions' => '', 'right' => '', 'crumbs' => [['Label','path']]]
 */
$hero += ['eyebrow' => '', 'title_em' => '', 'title_prefix' => '', 'pill' => 'pill-about-glow.jpg', 'lead' => '', 'actions' => '', 'right' => '', 'crumbs' => [],
           'show_crumbs' => true, 'eyebrow_h1' => false];
$title_tag = $hero['eyebrow_h1'] ? 'p' : 'h1';
$crumb_schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
$crumbs = array_merge([['Home', '']], $hero['crumbs']);
foreach ($crumbs as $i => [$label, $path]) {
    $crumb_schema['itemListElement'][] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => absolute_url($path)];
}
?>
<section class="i-hero">
  <div class="container i-hero__grid">
    <div class="i-hero__title">
      <?php if ($hero['show_crumbs'] && count($crumbs) > 1): ?>
        <nav class="i-hero__crumbs" aria-label="Breadcrumb">
          <?php foreach ($crumbs as $i => [$label, $path]): ?>
            <?php if ($i < count($crumbs) - 1): ?><a href="<?= e(url($path)) ?>"><?= e($label) ?></a><span aria-hidden="true">/</span><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
      <?php if ($hero['eyebrow']): ?><?= $hero['eyebrow_h1'] ? '<h1 class="i-hero__label">' . eyebrow($hero['eyebrow']) . '</h1>' : eyebrow($hero['eyebrow']) ?><?php endif; ?>
      <<?= $title_tag ?> class="i-hero__h1" data-split>
        <span class="n-line"><?= e($hero['title']) ?></span>
        <?php if ($hero['title_em']): ?><span class="n-line"><?= $hero['pill'] ? heading_pill($hero['pill']) . ' ' : '' ?><?= $hero['title_prefix'] ? e($hero['title_prefix']) . ' ' : '' ?><em><?= e($hero['title_em']) ?></em></span><?php endif; ?>
      </<?= $title_tag ?>>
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
