<?php
/**
 * robots.txt, served from PHP so it follows the 'noindex' switch in includes/config.php.
 * Crawling stays allowed on purpose: search engines must read the pages to see their noindex tag.
 */
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Disallow: /includes/\n";
echo "Allow: /\n";
if (empty($site['noindex'])) {
    echo "\nSitemap: " . absolute_url('sitemap.xml') . "\n";
}
