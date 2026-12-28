<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!headers_sent()) {
    http_response_code(404);
}
$page['title'] = 'Page not found | The Skinstitute';
$page['description'] = 'The page you are looking for could not be found.';
$page['path'] = '';
$page['header'] = 'dark';
$page['schema'] = [];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
?>
<section class="nf">
  <div>
    <strong data-hero-fade>404</strong>
    <h1 class="display" data-hero-title>This page has <em>moved or gone.</em></h1>
    <p data-hero-fade>The link may be old, or the page may have a new address. Try one of these instead.</p>
    <div class="sg-row" data-hero-fade>
      <?= button('Go to home', url(), 'dark') ?>
      <?= button('See treatments', url('our-services'), 'outline') ?>
      <?= button('Contact the clinic', url('contact-us'), 'outline') ?>
    </div>
  </div>
</section>
<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
