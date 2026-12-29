<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');

$urls = [['', '1.0'], ['our-services/', '0.9'], ['our-services/asthetics/', '0.8'], ['our-services/dermatologist-bhubaneswar/', '0.8'], ['our-services/dermatosurgery/', '0.8'], ['our-services/lasers/', '0.8'], ['our-services/trichology-bhubaneswar/', '0.8'], ['book-appointment', '0.9'], ['about-us/', '0.8'], ['results', '0.7'], ['blog', '0.7'], ['contact-us/', '0.8'], ['privacy-policy', '0.2'], ['terms', '0.2']];
foreach ($treatments as $t) { $p = treatment_path($t['slug']); $urls[] = [str_starts_with($p, 'treatments/') ? $p : $p . '/', $t['featured'] ? '0.8' : '0.6']; }
foreach ($posts as $p) { $urls[] = ['blog/' . $p['slug'], '0.6', $p['date']]; }

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as $u) {
    echo '  <url><loc>', e(absolute_url($u[0])), '</loc>';
    if (!empty($u[2])) { echo '<lastmod>', e($u[2]), '</lastmod>'; }
    echo '<priority>', $u[1], '</priority></url>', "\n";
}
echo '</urlset>';
