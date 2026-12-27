<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Style Guide | The Skinstitute';
$page['description'] = 'Colours, type and components used on The Skinstitute website.';
$page['path'] = 'style-guide';
$page['header'] = 'dark';

$hero = ['eyebrow' => 'For developers', 'title' => 'Style', 'title_em' => 'guide.', 'lead' => 'The colours, type and building blocks this theme uses. Change colours in assets/css/main.css under "Tokens".', 'crumbs' => [['Style guide', 'style-guide']]];

$colors = [
    ['Ivory', '--ivory', '#fff7f1'], ['Cream', '--cream', '#ffffff'], ['Blush', '--blush', '#f5efee'], ['Sand', '--sand', '#f5efee'],
    ['Rose', '--rose', '#cc7d6d'], ['Rose deep', '--rose-deep', '#8a014b'], ['Cocoa', '--cocoa', '#663130'], ['Muted', '--muted', '#707070'],
    ['Ink', '--ink', '#000000'], ['Gold', '--gold', '#fcc802'],
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>
<section class="section">
  <div class="container">
    <div class="sg-block">
      <h2 class="display" style="font-size:2.4rem;margin-bottom:24px">Colours</h2>
      <div class="swatches">
        <?php foreach ($colors as [$n, $v, $hex]): ?>
          <div class="swatch"><i style="background:var(<?= e($v) ?>)"></i><span><strong><?= e($n) ?></strong><br><code><?= e($v) ?></code> <?= e($hex) ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="sg-block">
      <h2 class="display" style="font-size:2.4rem;margin-bottom:24px">Type</h2>
      <p class="hero__title" style="font-size:clamp(3rem,6vw,5.5rem);margin:0">Display, <em style="color:var(--rose-deep)">Fraunces</em></p>
      <p class="display">Section title with <em>italic accent</em></p>
      <h3>Card title, Fraunces 400</h3>
      <p style="max-width:62ch">Body text is Figtree at 16px with a 1.65 line height. It stays easy to read on phones and large screens.</p>
      <?= eyebrow('Eyebrow label') ?>
    </div>
    <div class="sg-block">
      <h2 class="display" style="font-size:2.4rem;margin-bottom:24px">Buttons and chips</h2>
      <div class="sg-row">
        <?= button('Dark button', '#', 'dark') ?>
        <?= button('Outline button', '#', 'outline') ?>
        <span style="background:var(--cocoa);padding:12px;border-radius:999px;display:inline-flex;gap:12px"><?= button('Light button', '#', 'light') ?><a class="btn btn-glass" href="#"><span>Glass button</span></a></span>
        <span class="chip">Chip</span><span class="chip chip--rose">Rose chip</span>
      </div>
    </div>
    <div class="sg-block">
      <h2 class="display" style="font-size:2.4rem;margin-bottom:24px">Form fields</h2>
      <div class="form-grid" style="max-width:720px">
        <div class="field"><label for="sg-a">Text field</label><input id="sg-a" placeholder="Placeholder"></div>
        <div class="field"><label for="sg-b">Select</label><select id="sg-b"><option>Option one</option><option>Option two</option></select></div>
      </div>
    </div>
  </div>
</section>
<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
