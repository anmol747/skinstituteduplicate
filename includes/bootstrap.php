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
require __DIR__ . '/google-reviews.php';

// Live Google rating and review count, when the reviews feed is set up.
$google = google_reviews();
if ($google && !empty($google['count'])) {
    $site['reviews_count'] = number_format($google['count']);
    foreach ($site['stats'] as &$st) {
        if ($st['label'] === 'Patient reviews') {
            $st['value'] = $google['count'];
        }
    }
    unset($st);
}
if ($google && !empty($google['url'])) {
    $site['reviews_url'] = $google['url'];
}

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
