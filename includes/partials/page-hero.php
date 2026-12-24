<?php
/**
 * Inner page hero. Set before including:
 *   $hero = ['eyebrow' => '', 'title' => '', 'title_em' => '', 'lead' => '', 'image' => '', 'crumbs' => [['Label','path']], 'actions' => '']
 */
$hero += ['eyebrow' => '', 'title_em' => '', 'lead' => '', 'image' => '', 'crumbs' => [], 'actions' => ''];
$crumb_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [],
];
$crumbs = array_merge([['Home', '']], $hero['crumbs']);
foreach ($crumbs as $i => [$label, $path]) {
    $crumb_schema['itemListElement'][] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => absolute_url($path)];
}
?>
<section class="page-hero<?= $hero['image'] ? ' page-hero--media' : '' ?>">
  <div class="page-hero__frame">
    <?php if ($hero['image']): ?>
      <img class="page-hero__img" src="<?= e(img($hero['image'])) ?>" alt="" width="1920" height="1080" data-hero-img>
      <div class="page-hero__shade" aria-hidden="true"></div>
    <?php else: ?>
      <svg class="deco deco--rings" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="198" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="140" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="82" fill="none" stroke="currentColor"/></svg>
    <?php endif; ?>
    <div class="page-hero__body">
      <nav class="crumbs" aria-label="Breadcrumb">
        <?php foreach ($crumbs as $i => [$label, $path]): ?>
          <?php if ($i === count($crumbs) - 1): ?>
            <span aria-current="page"><?= e($label) ?></span>
          <?php else: ?>
            <a href="<?= e(url($path)) ?>"><?= e($label) ?></a><span aria-hidden="true">/</span>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
      <?php if ($hero['eyebrow']): ?><?= eyebrow($hero['eyebrow'], $hero['image'] ? 'eyebrow--light' : '') ?><?php endif; ?>
      <h1 class="display" data-hero-title><?= e($hero['title']) ?><?php if ($hero['title_em']): ?> <em><?= e($hero['title_em']) ?></em><?php endif; ?></h1>
      <?php if ($hero['lead']): ?><p class="page-hero__lead" data-hero-fade><?= e($hero['lead']) ?></p><?php endif; ?>
      <?php if ($hero['actions']): ?><div class="page-hero__actions" data-hero-fade><?= $hero['actions'] ?></div><?php endif; ?>
    </div>
  </div>
</section>
<?= schema($crumb_schema) ?>
