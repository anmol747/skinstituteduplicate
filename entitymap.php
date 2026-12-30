<?php
/**
 * EntityMap page, same content and layout as theskinstitute.in/entitymap/
 * The body is the live page's own HTML (includes/data/entitymap-body.html) with its live styles
 * (assets/css/ai-pages.css). Links to the live site's pages point to the same pages here.
 * Simple page, not the service template.
 */
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'The Skinstitute Entity Index | EntityMap v1.0';
$page['description'] = 'Machine-readable and human-readable entity index for The Skinstitute, Bhubaneswar. Declares core entities, their relationships, and supporting evidence for AI agents and retrieval pipelines.';
$page['path'] = 'entitymap/';
$page['header'] = 'dark';
$page['body_class'] = trim(($page['body_class'] ?? '') . ' page-ai-doc');
$page['css'] = [
    'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
    asset('css/ai-pages.css'),
];

// Title bar like the live page: page name and breadcrumb. The page's own heading stays the only h1.
$hero = ['title' => 'Entitymap', 'pill' => false, 'eyebrow_h1' => true, 'crumbs' => [['Entitymap', 'entitymap/']]];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>
<section class="ai-doc-sec">
  <div class="container">
    <div class="ai-doc ai-doc--em">
<?php readfile(__DIR__ . '/includes/data/entitymap-body.html'); ?>
    </div>
  </div>
</section>
<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
