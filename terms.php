<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Terms of Use | The Skinstitute';
$page['description'] = 'Terms for using The Skinstitute website and booking appointments.';
$page['path'] = 'terms';
$page['header'] = 'dark';

$hero = ['eyebrow' => 'Legal', 'title' => 'Terms of', 'title_em' => 'use.', 'lead' => 'The terms that apply when you use this website.', 'crumbs' => [['Terms', 'terms']]];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>
<section class="section">
  <div class="container legal prose">
    <p class="note-box">Template text. Please have this reviewed by a legal adviser before the site goes live.</p>
    <h2>General information only</h2>
    <p>Content on this website is for general information. It is not medical advice and does not replace a consultation with a qualified doctor.</p>
    <h2>Appointments</h2>
    <p>Booking requests made through this website are confirmed only when the clinic contacts you. Fees, timings and offers may change; the clinic will confirm current details with you.</p>
    <h2>Results</h2>
    <p>Treatment results vary from person to person. Before and after photos show individual cases and are not a promise of the same result.</p>
    <h2>Offers</h2>
    <p>Offers shown on the website are subject to terms and conditions and availability. Please ask the clinic for details.</p>
    <h2>Website content</h2>
    <p>Text, photos and design on this website belong to <?= e($site['name']) ?> or are used with permission. Please do not copy them without written permission.</p>
    <h2>Contact</h2>
    <p>Questions about these terms can be sent to <?= e($site['email']) ?>.</p>
    <p class="muted">Last updated: add date.</p>
  </div>
</section>
<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
