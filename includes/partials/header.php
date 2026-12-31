<?php
/** @var array $page @var array $site @var array $nav */
?>
<header class="site-header" data-header data-tone="<?= e($page['header']) ?>">
  <div class="site-header__bar">
    <a class="logo logo--brand" href="<?= e(url()) ?>" aria-label="<?= e($site['name']) ?> home">
      <img class="logo__mk" src="<?= e(img('logo-mark.png')) ?>" alt="" width="153" height="160">
      <img class="logo__wd logo__wd--light" src="<?= e(img('logo-word-light.png')) ?>" alt="Skinstitute" width="389" height="48">
      <img class="logo__wd logo__wd--dark" src="<?= e(img('logo-word-dark.png')) ?>" alt="" width="389" height="48" aria-hidden="true">
    </a>
    <nav class="site-nav" aria-label="Main">
      <?php foreach ($nav as $i => $item): ?>
        <?php if (!empty($item['children'])):
          $kids = array_map(fn ($c) => $c + ['path' => treatment_path($c['slug'])], $item['children']);
          $here = array_filter($kids, fn ($c) => is_active($c['path'])); ?>
        <div class="site-nav__item" data-drop>
          <button class="site-nav__trigger<?= $here ? ' is-current' : '' ?>" type="button" aria-expanded="false" aria-controls="nav-drop-<?= $i ?>" data-drop-toggle>
            <?= e($item['label']) ?><?= icon('chevron', 'site-nav__chev') ?>
          </button>
          <div class="nav-drop nav-drop--cols-<?= (int) ($item['cols'] ?? 1) ?>" id="nav-drop-<?= $i ?>">
            <ul class="nav-drop__panel nav-drop__panel--cols-<?= (int) ($item['cols'] ?? 1) ?>">
              <?php foreach ($kids as $c): ?>
                <li><a href="<?= e(url($c['path'])) ?>"<?= is_active($c['path']) ? ' aria-current="page"' : '' ?>><?= e($c['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php else: ?>
        <a href="<?= $item['href'] === '#' ? '#' : e(url($item['href'])) ?>"<?= $item['href'] !== '#' && is_active($item['href']) ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <a class="site-header__phone" href="tel:<?= e($site['phone_raw']) ?>" aria-label="Call the clinic on <?= e($site['phone']) ?>">
      <span class="site-header__phone-icon" aria-hidden="true"><?= icon('phone') ?></span>
      <span class="site-header__phone-text"><?= e($site['phone']) ?></span>
    </a>
    <?= button('Book a visit', url('book-appointment'), 'light', ' data-header-cta') ?>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
      <span class="sr-only">Open menu</span>
      <span class="menu-toggle__lines" aria-hidden="true"><span></span><span></span></span>
    </button>
  </div>
</header>

<div class="mobile-menu" id="mobile-menu" data-menu data-lenis-prevent hidden>
  <nav class="mobile-menu__nav" aria-label="Mobile">
    <?php foreach ($nav as $i => $item): ?>
      <?php if (!empty($item['children'])): ?>
      <div class="mm-group" data-mm-group>
        <button class="mm-group__toggle" type="button" aria-expanded="false" aria-controls="mm-list-<?= $i ?>" data-mm-toggle>
          <?= e($item['label']) ?>
          <span class="mm-group__icon" aria-hidden="true"><?= icon('plus', 'mm-group__plus') ?><?= icon('minus', 'mm-group__minus') ?></span>
        </button>
        <ul class="mm-group__list" id="mm-list-<?= $i ?>" data-mm-list hidden>
          <?php foreach ($item['children'] as $c): ?>
            <li><a href="<?= e(url(treatment_path($c['slug']))) ?>"><?= e($c['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php else: ?>
      <a href="<?= $item['href'] === '#' ? '#' : e(url($item['href'])) ?>"><?= e($item['label']) ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
    <a href="<?= e(url('book-appointment')) ?>">Book a visit</a>
  </nav>
  <div class="mobile-menu__foot">
    <a href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone') ?><?= e($site['phone']) ?></a>
    <a href="<?= e(whatsapp_link('Hello, I would like to book a consultation.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp us</a>
    <span><?= icon('pin') ?><?= e($site['address_line'] . ', ' . $site['city'] . ' ' . $site['postcode']) ?></span>
  </div>
</div>
<main id="main">
