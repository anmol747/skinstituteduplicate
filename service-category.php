<?php
/**
 * Service category pages at the live site's URLs, e.g. /our-services/asthetics.
 * Content lives in includes/data/service-categories.php, laid out in the order of
 * each live page by includes/partials/sc-blocks.php.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/data/service-categories.php';

$slug = (string) ($_GET['cat'] ?? '');
if (!isset($service_categories[$slug])) {
    require __DIR__ . '/404.php';
    return;
}
$sc = $service_categories[$slug];

$page['title'] = $sc['seo_title'];
$page['description'] = $sc['seo_desc'];
$page['path'] = $sc['path'];
$page['header'] = 'dark';
// Same font as the live site (Montserrat, bold headings), like the service pages.
$page['body_class'] = trim(($page['body_class'] ?? '') . ' page-sc page-treatment');
$page['css'] = [
    'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
    asset('css/service-fonts.css'),
];

if (!empty($sc['faqs'])) {
    $page['schema'][] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['</li>', '</p>'], ['. ', ' '], $f[1]))))],
        ], $sc['faqs']),
    ];
}
$list = [];
foreach ($sc['blocks'] as $b) {
    if ($b['type'] === 'cards') {
        foreach ($b['items'] as $it) {
            if ($it[1]) {
                $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'name' => $it[0], 'url' => absolute_url($it[1] . '/')];
            }
        }
    }
}
if ($list) {
    $page['schema'][] = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => $sc['crumb'], 'itemListElement' => $list];
}

$hero = [
    'eyebrow' => $sc['eyebrow'],
    'title' => $sc['title'],
    'title_em' => $sc['title_em'],
    'pill' => $sc['pill'],
    'lead' => $sc['lead'],
    'crumbs' => [['Our Services', 'our-services'], [$sc['crumb'], rtrim($sc['path'], '/')]],
    'show_crumbs' => true,
    'actions' => button('Book appointment', url('book-appointment'), 'dark'),
];

require __DIR__ . '/includes/partials/head.php';
require __DIR__ . '/includes/partials/header.php';
require __DIR__ . '/includes/partials/page-hero.php';
require __DIR__ . '/includes/partials/sc-blocks.php';
require __DIR__ . '/includes/partials/footer.php';
