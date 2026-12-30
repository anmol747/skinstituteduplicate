<?php
/**
 * Local preview only. Run from this folder:
 *   php -S localhost:8000 router.php
 * Then open http://localhost:8000
 * (Apache / Hostinger use .htaccess instead and ignore this file.)
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

if (str_starts_with($path, '/includes/')) { http_response_code(403); exit('Forbidden'); }
if ($path === '/robots.txt') { require __DIR__ . '/robots.php'; return; }
if ($path !== '/' && is_file($file)) { return false; } // serve assets as they are

$path = rtrim($path, '/');
if ($path === '') { require __DIR__ . '/index.php'; return; }
$moved = ['/about' => '/about-us', '/treatments' => '/our-services', '/contact' => '/contact-us', '/book' => '/book-appointment', '/treatments/hydrafacial' => '/our-services/asthetics/hydrafacial', '/treatments/thread-lift' => '/our-services/asthetics/thread-lift', '/treatments/venereology' => '/our-services/venereology'];
if (isset($moved[$path])) { header('Location: ' . $moved[$path] . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING']), true, 301); return; }
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return; }
if (preg_match('#^/our-services/(asthetics|dermatologist-bhubaneswar|dermatosurgery|lasers|trichology-bhubaneswar|venereology)$#', $path, $m)) { $_GET['cat'] = $m[1]; require __DIR__ . '/service-category.php'; return; }
if (preg_match('#^/our-services/((?:asthetics|dermatologist-bhubaneswar|dermatosurgery|lasers|trichology-bhubaneswar)/[a-z0-9-]+)$#', $path, $m)) { $_GET['live'] = $m[1]; require __DIR__ . '/treatment.php'; return; }
if (preg_match('#^/our-services/([a-z0-9-]+)$#', $path, $m)) { $_GET['live'] = $m[1]; require __DIR__ . '/treatment.php'; return; }
if (preg_match('#^/treatments/([a-z0-9-]+)$#', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/treatment.php'; return; }
if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/article.php'; return; }
if (preg_match('#^/([a-z0-9-]+)$#', $path, $m) && is_file(__DIR__ . '/' . $m[1] . '.php') && !in_array($m[1], ['router', 'treatment', 'article'], true)) {
    require __DIR__ . '/' . $m[1] . '.php';
    return;
}
http_response_code(404);
require __DIR__ . '/404.php';
