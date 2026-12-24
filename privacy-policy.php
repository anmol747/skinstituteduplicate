<?php
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'Privacy Policy | The Skinstitute';
$page['description'] = 'How The Skinstitute collects, uses and protects your personal information.';
$page['path'] = 'privacy-policy';
$page['header'] = 'dark';

$hero = ['eyebrow' => 'Legal', 'title' => 'Privacy', 'title_em' => 'policy.', 'lead' => 'How we collect, use and protect your information.', 'crumbs' => [['Privacy policy', 'privacy-policy']]];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>
<section class="section">
  <div class="container legal prose">
    <p class="note-box">Template text. Please have this reviewed by a legal adviser, including for India's Digital Personal Data Protection Act, 2023, before the site goes live.</p>
    <h2>Who we are</h2>
    <p><?= e($site['name']) ?> is a dermatology clinic at <?= e($site['address_line'] . ', ' . $site['city'] . ', ' . $site['region'] . ' ' . $site['postcode']) ?>. You can contact us at <?= e($site['email']) ?> or <?= e($site['phone']) ?>.</p>
    <h2>What we collect</h2>
    <ul>
      <li>Details you give us in forms, such as your name, phone number, email and the reason for your visit.</li>
      <li>Messages you send by email, phone or WhatsApp.</li>
      <li>Basic website usage information, such as pages visited, collected through cookies or analytics tools if they are used.</li>
    </ul>
    <h2>How we use it</h2>
    <ul>
      <li>To reply to your messages and confirm appointments.</li>
      <li>To send clinic updates or skin care tips if you have subscribed. You can unsubscribe at any time.</li>
      <li>To improve this website.</li>
    </ul>
    <h2>Medical information</h2>
    <p>Information about your health is collected and kept in the clinic's patient records, not through this website. Please do not send medical details through website forms.</p>
    <h2>Sharing</h2>
    <p>We do not sell your information. We share it only with service providers who help us run the clinic and this website, or when the law requires it.</p>
    <h2>Your choices</h2>
    <p>You can ask to see, correct or delete the personal information we hold about you by contacting us using the details above.</p>
    <h2>Changes</h2>
    <p>We may update this policy. The latest version will always be on this page.</p>
    <p class="muted">Last updated: add date.</p>
  </div>
</section>
<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
