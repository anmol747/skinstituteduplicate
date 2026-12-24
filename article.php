<?php
require __DIR__ . '/includes/bootstrap.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
$post = $slug ? find_post($slug) : null;
if (!$post) {
    not_found();
}

$page['title'] = $post['title'] . ' | The Skinstitute';
$page['description'] = $post['excerpt'];
$page['path'] = 'blog/' . $post['slug'];
$page['image'] = $post['image'];
$page['header'] = 'dark';
$page['og_type'] = 'article';
$page['body_class'] = 'page-article';
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post['title'],
    'description' => $post['excerpt'],
    'datePublished' => $post['date'],
    'image' => absolute_url('assets/img/' . $post['image']),
    'mainEntityOfPage' => absolute_url($page['path']),
    'author' => ['@type' => 'Person', 'name' => $site['doctor']],
    'publisher' => ['@id' => absolute_url('#clinic')],
];
$page['schema'][] = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => absolute_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => absolute_url('blog')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => absolute_url($page['path'])],
    ],
];

$slugify = fn ($t) => trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $t)), '-');
$toc = [];
foreach ($post['body'] as $block) {
    if ($block[0] === 'h2') {
        $toc[] = [$slugify($block[1]), $block[1]];
    }
}
$more = array_slice(array_values(array_filter($posts, fn ($p) => $p['slug'] !== $post['slug'])), 0, 3);
$share = absolute_url($page['path']);

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
?>
<div class="progress" aria-hidden="true"></div>

<header class="article-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?= e(url()) ?>">Home</a><span aria-hidden="true">/</span>
      <a href="<?= e(url('blog')) ?>">Blog</a><span aria-hidden="true">/</span>
      <span aria-current="page"><?= e($post['cat']) ?></span>
    </nav>
    <div class="post-meta"><span class="chip"><?= e($post['cat']) ?></span><span><?= e(date('j F Y', strtotime($post['date']))) ?></span><span>·</span><span><?= (int) $post['read'] ?> min read</span></div>
    <h1 class="display" data-hero-title><?= e($post['title']) ?></h1>
    <p class="article-hero__lead" data-hero-fade><?= e($post['excerpt']) ?></p>
  </div>
</header>

<figure class="article-cover" data-parallax="0.06"><img src="<?= e(img($post['image'])) ?>" alt="" width="1200" height="800"></figure>

<section class="section">
  <div class="container article">
    <nav class="toc" data-toc aria-label="On this page">
      <strong>On this page</strong>
      <?php foreach ($toc as [$id, $label]): ?><a href="#<?= e($id) ?>"><?= e($label) ?></a><?php endforeach; ?>
    </nav>

    <article class="prose" data-article>
      <?php foreach ($post['body'] as $block):
          switch ($block[0]):
              case 'h2': ?>
                <h2 id="<?= e($slugify($block[1])) ?>"><?= e($block[1]) ?></h2>
              <?php break;
              case 'p': ?>
                <p><?= e($block[1]) ?></p>
              <?php break;
              case 'list': ?>
                <ul><?php foreach ($block[1] as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul>
              <?php break;
              case 'dos': ?>
                <div class="dos">
                  <div><h3>Do</h3><ul class="ticks"><?php foreach ($block[1] as $li): ?><li><?= icon('check') ?><?= e($li) ?></li><?php endforeach; ?></ul></div>
                  <div><h3>Avoid</h3><ul class="ticks"><?php foreach ($block[2] as $li): ?><li><?= icon('minus') ?><?= e($li) ?></li><?php endforeach; ?></ul></div>
                </div>
              <?php break;
              case 'note': ?>
                <div class="callout"><?= icon('sparkle') ?><p><?= e($block[1]) ?></p></div>
              <?php break;
          endswitch;
      endforeach; ?>

      <div class="share">
        <button type="button" data-copy-link><?= icon('copy') ?>Copy link</button>
        <a href="https://wa.me/?text=<?= e(rawurlencode($post['title'] . ' ' . $share)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode($share)) ?>" target="_blank" rel="noopener">Facebook</a>
      </div>

      <div class="author">
        <span class="avatar">KA</span>
        <span><strong>Reviewed by <?= e($site['doctor']) ?></strong><small><?= e($site['doctor_role']) ?></small></span>
      </div>
      <p class="disclaimer">This article is general information and does not replace a consultation with a dermatologist.</p>
    </article>
  </div>
</section>

<section class="section" style="background:var(--cream)">
  <div class="container">
    <div class="section-head">
      <div><?= eyebrow('Keep reading') ?><h2 class="display" data-split>More from <em>the blog.</em></h2></div>
      <?= button('All articles', url('blog'), 'outline') ?>
    </div>
    <div class="post-grid">
      <?php foreach ($more as $p): ?>
        <a class="post-card" href="<?= e(url('blog/' . $p['slug'])) ?>">
          <div class="post-card__img"><img src="<?= e(img($p['image'])) ?>" alt="" loading="lazy" width="1200" height="800"></div>
          <div class="post-meta"><span><?= e($p['cat']) ?></span><span>·</span><span><?= (int) $p['read'] ?> min read</span></div>
          <h3><?= e($p['title']) ?></h3>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
