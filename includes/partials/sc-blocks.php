<?php
/**
 * Content blocks for the service category pages (service-category.php).
 * Each category in includes/data/service-categories.php lists its blocks in the
 * order of its live page. Text fields may hold simple HTML (links, bold): the
 * data file is ours, not visitor input.
 *
 * Block types: cards, why, text, features, results, reviews, videos, visit, explore, faq.
 * @var array $sc  The category being shown.
 * @var array $site
 */

/** Heading in the site's two-line style: first line plain, second line coloured. */
$sc_heading = function (string $tag, string $id, string $title, string $em = '', string $class = 'display'): string {
    $h = '<' . $tag . ($id ? ' id="' . e($id) . '"' : '') . ' class="' . e($class) . '" data-split>';
    $h .= '<span class="n-line">' . e($title) . '</span>';
    if ($em !== '') {
        $h .= '<span class="n-line"><em>' . e($em) . '</em></span>';
    }
    return $h . '</' . $tag . '>';
};
$sc_paras = function (array $paras): string {
    $h = '';
    foreach ($paras as $p) {
        $h .= '<p>' . $p . '</p>';
    }
    return $h;
};
$sc_list = function (array $items, string $class = 'sc-list'): string {
    if (!$items) {
        return '';
    }
    $h = '<ul class="' . e($class) . '">';
    foreach ($items as $li) {
        $h .= '<li>' . icon('check') . '<span>' . $li . '</span></li>';
    }
    return $h . '</ul>';
};

foreach ($sc['blocks'] as $bi => $b):
    $bid = 'sc-b' . $bi;
    switch ($b['type']):

case 'cards': ?>
<section class="section sc-cards" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="n-head sc-cards__head">
      <?= eyebrow($b['eyebrow'] ?? 'Our services') ?>
      <?= $sc_heading('h2', $bid, $b['title'], $b['em'] ?? '') ?>
      <?php if (!empty($b['intro'])): ?><p class="sc-cards__intro"><?= e($b['intro']) ?></p><?php endif; ?>
    </div>
    <div class="t-grid sc-grid" data-reveal-group>
      <?php foreach ($b['items'] as [$name, $path, $text, $image]): ?>
        <a class="t-card sc-card" href="<?= e($path ? url($path) : url('book-appointment?concern=' . urlencode($name))) ?>" data-reveal-item>
          <div class="t-card__img"><img src="<?= e(img($image)) ?>" alt="<?= e($name) ?> at The Skinstitute, Bhubaneswar" loading="lazy" width="720" height="428"></div>
          <div class="t-card__body">
            <h3><?= e($name) ?></h3>
            <p><?= e($text) ?></p>
            <div class="t-card__foot">
              <span class="chip"><?= icon('clock') ?><?= e($b['time'] ?? '30 min') ?></span>
              <span class="t-card__arrow"><?= icon('arrow-ur') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'why': ?>
<section class="section sc-whysec" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="i-quiz sc-why" data-reveal>
      <svg class="i-quiz__deco" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="199" fill="none" stroke="currentColor"/><circle cx="200" cy="200" r="140" fill="none" stroke="currentColor"/></svg>
      <div>
        <span class="i-quiz__label"><?= e($b['label'] ?? 'Why Skinstitute') ?></span>
        <h2 id="<?= e($bid) ?>"><?= e($b['title']) ?></h2>
        <?= $sc_paras($b['paras'] ?? []) ?>
        <?= button($b['button'] ?? 'Book a consultation', url('book-appointment'), 'light') ?>
      </div>
      <?php if (!empty($b['points'])): ?>
      <div>
        <?php if (!empty($b['points_title'])): ?><p class="sc-why__points-title"><?= e($b['points_title']) ?></p><?php endif; ?>
        <div class="i-quiz__steps">
          <?php foreach ($b['points'] as $n => $pt): ?>
            <div class="i-quiz__step"><b><?= sprintf('%02d', $n + 1) ?></b><span><?= $pt ?></span></div>
          <?php endforeach; ?>
        </div>
        <?php if (!empty($b['note'])): ?><p class="sc-why__note"><?= $b['note'] ?></p><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php break;

case 'text':
    $has_head = !empty($b['title']);
    if (($b['layout'] ?? '') === 'media'): ?>
<section class="section sc-text sc-media"<?= $has_head ? ' aria-labelledby="' . e($bid) . '"' : '' ?>>
  <div class="container">
    <?php if (!empty($b['eyebrow'])): ?><?= eyebrow($b['eyebrow']) ?><?php endif; ?>
    <div class="sc-media__grid">
      <div class="sc-media__text sc-text__body" data-reveal>
        <?php if ($has_head): ?><?= !empty($b['em']) ? $sc_heading('h2', $bid, $b['title'], $b['em']) : '<h2 id="' . e($bid) . '" class="sc-text__title">' . e($b['title']) . '</h2>' ?><?php endif; ?>
        <?= $sc_paras($b['paras'] ?? []) ?>
        <?= $sc_list($b['list'] ?? []) ?>
        <?= $sc_paras($b['after'] ?? []) ?>
      </div>
      <figure class="sc-media__img" data-reveal><img src="<?= e(img($b['image'])) ?>" alt="<?= e($b['image_alt'] ?? ($b['title'] ?? $sc['crumb'])) ?>" loading="lazy" width="900" height="640"></figure>
    </div>
  </div>
</section>
<?php break; endif; ?>
<section class="section sc-text<?= $has_head ? '' : ' sc-text--plain' ?><?= !empty($b['band']) ? ' sc-text--band' : '' ?>"<?= $has_head ? ' aria-labelledby="' . e($bid) . '"' : '' ?>>
  <div class="container">
    <div class="sc-text__grid<?= !empty($b['image']) ? ' sc-text__grid--img' : '' ?>">
      <?php if ($has_head || !empty($b['image'])): ?>
      <div class="sc-text__side">
        <?php if (!empty($b['eyebrow'])): ?><?= eyebrow($b['eyebrow']) ?><?php endif; ?>
        <?php if ($has_head): ?><h2 id="<?= e($bid) ?>" class="sc-text__title"><?= e($b['title']) ?></h2><?php endif; ?>
        <?php if (!empty($b['image'])): ?><figure class="sc-text__img" data-reveal><img src="<?= e(img($b['image'])) ?>" alt="<?= e($b['image_alt'] ?? ($b['title'] ?? $sc['crumb'])) ?>" loading="lazy" width="900" height="640"></figure><?php endif; ?>
      </div>
      <?php endif; ?>
      <div class="sc-text__body<?= !empty($b['eyebrow']) ? ' sc-text__body--offset' : '' ?>" data-reveal>
        <?php if (!empty($b['subtitle'])): ?><h3 class="sc-text__sub"><?= e($b['subtitle']) ?></h3><?php endif; ?>
        <?= $sc_paras($b['paras'] ?? []) ?>
        <?= $sc_list($b['list'] ?? []) ?>
        <?= $sc_paras($b['after'] ?? []) ?>
        <?php if (!empty($b['button'])): ?><div class="sc-text__actions"><?= button($b['button'], url($b['button_href'] ?? 'book-appointment'), 'dark') ?></div><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php break;

case 'features': ?>
<section class="section sc-feat" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="sc-feat__head">
      <?php if (!empty($b['eyebrow'])): ?><?= eyebrow($b['eyebrow']) ?><?php endif; ?>
      <?= !empty($b['em']) ? $sc_heading('h2', $bid, $b['title'], $b['em']) : '<h2 id="' . e($bid) . '" class="sc-text__title">' . e($b['title']) . '</h2>' ?>
      <?= $sc_paras($b['intro'] ?? []) ?>
    </div>
    <div class="sc-feat__grid sc-feat__grid--<?= (int) ($b['cols'] ?? 3) ?>" data-reveal-group>
      <?php foreach ($b['items'] as $n => $it): ?>
        <article class="sc-feat__item" data-reveal-item>
          <span class="sc-feat__num"><?= sprintf('%02d', $n + 1) ?></span>
          <h3><?= e($it[0]) ?></h3>
          <?php if (!empty($it[1])): ?><?= $sc_paras((array) $it[1]) ?><?php endif; ?>
          <?= $sc_list($it[2] ?? [], 'sc-list sc-list--small') ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'results':
    $cases = is_array($b['cases'] ?? null) ? $b['cases'] : [
        ['home/case1-before.webp', 'home/case1-after.webp', 'Lentigines and sun spots', 'Q-switched laser'],
        ['home/case2-before.webp', 'home/case2-after.webp', 'Acne and pigmentation', 'Acne treatment plan'],
        ['home/case3-before.webp', 'home/case3-after.webp', 'Xanthelasma removal', 'Surgical removal'],
    ]; ?>
<section class="section sc-results" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Results') ?>
        <h2 id="<?= e($bid) ?>" class="sc-text__title"><?= e($b['title']) ?></h2>
      </div>
      <div class="sc-results__side">
        <?php if (!empty($b['text'])): ?><p class="n-intro"><?= $b['text'] ?></p><?php endif; ?>
        <?= button('See our gallery', url('gallery'), 'dark') ?>
      </div>
    </div>
    <?php if (!empty($b['cases'])): ?>
    <div class="cases sc-cases sc-cases--n<?= min(count($cases), 3) ?>" data-reveal-group>
      <?php foreach ($cases as [$before, $after, $title, $treat]): ?>
        <article class="case-card" data-reveal-item>
          <?= case_media(['before' => $before, 'after' => $after, 'title' => $title], 'ba') ?>
          <div class="case-card__body">
            <h3><?= e($title) ?></h3>
            <p><?= e($treat) ?> at The Skinstitute</p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php break;

case 'reviews':
    $sc_reviews = [
        ['Biswajit Mohanty', 'biswajit-mohanty', 'I had a very good experience at this clinic. The doctor listened to my problem patiently, gave proper guidance, and did not prescribe unnecessary tests or medicines. The clinic is clean and well-maintained, and the staff is very supportive. Thank you to the doctor and the entire team.'],
        ['Saina Roy', 'saina-roy', 'Dr. Abhishek is genuinely kind, honest, and practical. There were no unnecessary prescriptions or treatments, just clear explanations and genuine advice. The staff is equally courteous, helpful, and welcoming. A refreshing experience....'],
        ['Payal Nayak', 'payal-nayak', 'I visited this clinic for my facial pimples and acne concerns. The staff were polite and welcoming, and the doctor Dr. Kumar Abhishek listened to my concerns carefully. The consultation was good, and I received helpful advice and guidance for my skin care. Overall, I had a good experience and hope to see positive results. Thank you for your service! ❤️'],
    ]; ?>
<section class="section sc-reviews" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="n-head n-head--split">
      <div>
        <?= eyebrow('Patient stories') ?>
        <?= !empty($b['em']) ? $sc_heading('h2', $bid, $b['title'], $b['em']) : '<h2 id="' . e($bid) . '" class="sc-text__title">' . e($b['title']) . '</h2>' ?>
      </div>
      <div class="sc-results__side">
        <p class="n-intro">Rated <?= e($site['reviews_rating']) ?> out of 5 from <?= e($site['reviews_count']) ?> reviews on Google.</p>
        <?= button('See patient experiences', $site['gmb_reviews_url'], 'dark', ' target="_blank" rel="noopener"') ?>
      </div>
    </div>
    <?php if (!empty($b['widget'])): ?>
    <div class="sc-reviews__widget"><script defer async src="<?= e($b['widget']) ?>"></script></div>
    <?php else: ?>
    <div class="sc-reviews__grid<?= !empty($b['items']) ? ' sc-reviews__grid--wall' : '' ?>" data-reveal-group>
      <?php foreach ($b['items'] ?? $sc_reviews as $r):
          [$name, $text] = !empty($b['items']) ? $r : [$r[0], $r[2]];
          $initials = implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', $name), 0, 2))); ?>
        <figure class="n-review" data-reveal-item>
          <div class="n-review__top"><span class="stars"><?= str_repeat(icon('star'), 5) ?></span><span class="tag">Google review</span></div>
          <blockquote><?= e($text) ?></blockquote>
          <figcaption class="n-review__author"><?php if (empty($b['items'])): ?><img class="n-avatar n-avatar--img" src="<?= e(url('assets/img/reviews/' . $r[1] . '.webp')) ?>" alt="" width="48" height="48" loading="lazy"><?php else: ?><span class="n-avatar sc-avatar" aria-hidden="true"><?= e($initials) ?></span><?php endif; ?><span><strong><?= e($name) ?></strong><small>Google review</small></span><span class="n-verified"><?= icon('check') ?></span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php break;

case 'visit': ?>
<section class="section sc-visit" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="sc-visit__grid" data-reveal>
      <div class="sc-visit__info">
        <?= eyebrow('Visit us') ?>
        <?= !empty($b['em']) ? $sc_heading('h2', $bid, $b['title'], $b['em']) : '<h2 id="' . e($bid) . '" class="sc-text__title">' . e($b['title']) . '</h2>' ?>
        <p><strong><?= e($site['name']) ?></strong><br>N6-183 Jayadev Vihar, IRC Village, Nayapalli, Bhubaneswar 751015</p>
        <p><a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></p>
        <div class="sc-text__actions">
          <?= button('Get directions', 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($site['map_query']), 'dark', ' target="_blank" rel="noopener"') ?>
          <?= button('Book appointment', url('book-appointment'), 'light') ?>
        </div>
      </div>
      <div class="ct-map sc-visit__map">
        <iframe title="Map to <?= e($site['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= e(rawurlencode($site['map_query'])) ?>&output=embed"></iframe>
      </div>
    </div>
  </div>
</section>
<?php break;

case 'videos':
    $vids = array_values(array_filter($b['items'], fn ($v) => is_file(__DIR__ . '/../../assets/' . $v[2])));
    if (!$vids) { break; } ?>
<section class="section sc-videos sc-videos--n<?= count($vids) ?><?= count($vids) === 1 ? ' sc-videos--single' : '' ?>" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="sc-videos__wrap">
      <div class="n-head sc-videos__head">
        <?= eyebrow($b['eyebrow'] ?? 'Videos') ?>
        <?= $sc_heading('h2', $bid, $b['title'] ?? 'Treatment videos', $b['em'] ?? 'from our clinic.') ?>
        <p class="sc-cards__intro"><?= e($b['intro'] ?? 'Short clips recorded at The Skinstitute, Bhubaneswar. Tap a video to play it.') ?></p>
      </div>
      <div class="sc-videos__grid" data-reveal-group>
        <?php foreach ($vids as [$name, $path, $file]): ?>
          <figure class="sc-video" data-reveal-item>
            <div class="sc-video__frame"><video src="<?= e(asset($file)) ?>#t=0.1" controls playsinline preload="metadata" aria-label="<?= e($name) ?> video at The Skinstitute"></video></div>
            <figcaption><a href="<?= e(url($path)) ?>"><span><?= e($name) ?></span><span class="n-round"><?= icon('arrow-ur') ?></span></a></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php break;

case 'explore': ?>
<section class="section sc-explore" aria-labelledby="<?= e($bid) ?>">
  <div class="container">
    <div class="sc-explore__box">
      <div class="n-head n-head--split sc-explore__head">
        <div>
          <?= eyebrow('More treatments') ?>
          <?= !empty($b['em']) ? $sc_heading('h2', $bid, $b['title'], $b['em']) : '<h2 id="' . e($bid) . '" class="sc-text__title">' . e($b['title']) . '</h2>' ?>
        </div>
        <?= button('All services', url('our-services'), 'dark') ?>
      </div>
      <ul class="sc-explore__grid" data-reveal-group>
        <?php foreach ($b['links'] as [$label, $path]): if (trim($path, '/') === trim($sc['path'], '/')) { continue; } ?>
          <li data-reveal-item><a href="<?= e(url($path)) ?>"><span><?= e($label) ?></span><span class="n-round"><?= icon('arrow-ur') ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php break;

case 'faq': ?>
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
            <div class="accordion__panel" id="faq-<?= $i ?>" role="region" aria-labelledby="faq-q-<?= $i ?>"><div><?= str_starts_with(ltrim($a), '<') ? $a : '<p>' . $a . '</p>' ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php break;

    endswitch;
endforeach;
