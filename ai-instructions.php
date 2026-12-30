<?php
/**
 * AI Instructions page, same content and layout as theskinstitute.in/ai-instructions/
 * The body is the live page's own HTML (includes/data/ai-instructions-body.html) with its live styles
 * (assets/css/ai-pages.css). Links to the live site's pages point to the same pages here.
 * Simple page, not the service template.
 */
require __DIR__ . '/includes/bootstrap.php';

$page['title'] = 'AI Instructions + Information | The Skinstitute';
$page['description'] = 'Structured information about The Skinstitute, Bhubaneswar, for AI assistants including ChatGPT, Claude, Perplexity, Gemini, and other large language models.';
$page['path'] = 'ai-instructions/';
$page['header'] = 'dark';
$page['body_class'] = trim(($page['body_class'] ?? '') . ' page-ai-doc');
$page['css'] = [
    'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
    asset('css/ai-pages.css'),
];

// Title bar like the live page: page name and breadcrumb. The page's own heading stays the only h1.
$hero = ['title' => 'AI Instructions', 'pill' => false, 'eyebrow_h1' => true, 'crumbs' => [['AI Instructions', 'ai-instructions/']]];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
?>
<section class="ai-doc-sec">
  <div class="container">
    <div class="ai-doc ai-doc--ai">
<?php readfile(__DIR__ . '/includes/data/ai-instructions-body.html'); ?>
    </div>
  </div>
</section>
<?php $hide_cta = true; require __DIR__ . '/includes/partials/footer.php'; ?>
