<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Skin Care Blog | Tips from Dr Kumar Abhishek | The Skinstitute';
$page['description'] = 'Skin, hair and aftercare advice from The Skinstitute in Bhubaneswar: aftercare after lasers, sunscreen, acne, hair fall and more.';
$page['path'] = 'blog';
$page['header'] = 'dark';

$hero = [
    'eyebrow' => 'Blog',
    'title' => 'Skin notes from',
    'title_em' => 'the clinic.',
    'lead' => 'Practical advice on skin, hair and aftercare, written to help you understand your skin between visits.',
    'crumbs' => [['Blog', 'blog']],
];

$featured = $posts[0];
$rest = array_slice($posts, 1);
$cats = array_values(array_unique(array_map(fn ($p) => $p['cat'], $posts)));
$catSlug = fn ($c) => strtolower(preg_replace('/[^a-z0-9]+/i', '-', $c));
$fmtDate = fn ($d) => date('j M Y', strtotime($d));

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <a class="post-feature" href="<?= e(url('blog/' . $featured['slug'])) ?>" data-reveal>
      <div class="post-feature__img"><img src="<?= e(img($featured['image'])) ?>" alt="" width="1200" height="800"></div>
      <div class="post-feature__body">
        <div class="post-meta"><span class="chip chip--rose">Latest</span><span><?= e($featured['cat']) ?></span><span>·</span><span><?= e($fmtDate($featured['date'])) ?></span><span>·</span><span><?= (int) $featured['read'] ?> min read</span></div>
        <h2><?= e($featured['title']) ?></h2>
        <p><?= e($featured['excerpt']) ?></p>
        <span class="link-arrow">Read the article <?= icon('arrow') ?></span>
      </div>
    </a>

    <div class="filters" data-filter="post-list" role="group" aria-label="Filter articles">
      <button class="filter-btn" type="button" data-filter-value="all" aria-pressed="true">All articles</button>
      <?php foreach ($cats as $c): ?>
        <button class="filter-btn" type="button" data-filter-value="<?= e($catSlug($c)) ?>" aria-pressed="false"><?= e($c) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="post-grid" id="post-list">
      <?php foreach ($rest as $p): ?>
        <a class="post-card" href="<?= e(url('blog/' . $p['slug'])) ?>" data-cat="<?= e($catSlug($p['cat'])) ?>">
          <div class="post-card__img"><img src="<?= e(img($p['image'])) ?>" alt="" loading="lazy" width="1200" height="800"></div>
          <div class="post-meta"><span><?= e($p['cat']) ?></span><span>·</span><span><?= (int) $p['read'] ?> min read</span></div>
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['excerpt']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="empty-note" data-empty hidden>More articles in this topic are coming soon.</p>

    <div class="news-band light-form" data-reveal>
      <div>
        <?= eyebrow('Newsletter') ?>
        <h2>Skin tips once a month, nothing more.</h2>
      </div>
      <form class="inline-form" data-demo-form novalidate>
        <label class="sr-only" for="blog-email">Email address</label>
        <input id="blog-email" name="email" type="email" autocomplete="email" placeholder="Your email address" required>
        <button class="btn btn-dark" type="submit"><span>Subscribe</span><span class="btn-dot"><?= icon('arrow-ur') ?></span></button>
        <p class="form-msg" role="status" aria-live="polite"></p>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
