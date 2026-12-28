<?php
/**
 * Loaded first by every page.
 */
declare(strict_types=1);

if (defined('SKIN_BOOTSTRAPPED')) {
    return;
}
define('SKIN_BOOTSTRAPPED', true);

date_default_timezone_set('Asia/Kolkata');

require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/data/treatments.php';
require __DIR__ . '/data/posts.php';
require __DIR__ . '/data/faqs.php';

// Test site: tell search engines not to index this page or follow its links.
if (!empty($site['noindex']) && !headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow');
}

/** Default page settings; each page overrides what it needs. */
$page = [
    'title'       => $site['name'] . ' | Dermatologist in Bhubaneswar',
    'description' => $site['description'],
    'path'        => '',
    'image'       => 'hero.jpg',
    'header'      => 'light', // 'light' = white header over a photo, 'dark' = dark text on light background
    'body_class'  => '',
    'schema'      => [],
];
