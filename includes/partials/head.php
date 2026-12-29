<?php
/** @var array $page @var array $site */
$canonical = absolute_url($page['path']);
$og_image  = absolute_url('assets/img/' . $page['image']);

$clinic_schema = [
    '@context' => 'https://schema.org',
    '@type' => ['MedicalClinic', 'MedicalBusiness'],
    '@id' => absolute_url('#clinic'),
    'name' => $site['name'],
    'url' => absolute_url(),
    'image' => absolute_url('assets/img/hero.jpg'),
    'telephone' => $site['phone_raw'],
    'email' => $site['email'],
    'medicalSpecialty' => 'Dermatology',
    'priceRange' => '₹₹',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $site['address_line'],
        'addressLocality' => $site['city'],
        'addressRegion' => $site['region'],
        'postalCode' => $site['postcode'],
        'addressCountry' => $site['country'],
    ],
    'sameAs' => array_values($site['social']),
    'employee' => [
        '@type' => 'Physician',
        'name' => $site['doctor'],
        'medicalSpecialty' => 'Dermatology',
        'description' => $site['doctor_bio'],
    ],
];
?><!DOCTYPE html>
<html lang="en-IN" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="<?= !empty($site['noindex']) ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' ?>">
<meta name="theme-color" content="#9a2464">

<meta property="og:type" content="<?= e($page['og_type'] ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($site['name']) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($og_image) ?>">
<meta property="og:locale" content="en_IN">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
<link rel="icon" href="<?= e(url('assets/img/favicon/favicon-32.png')) ?>" sizes="32x32" type="image/png">
<link rel="icon" href="<?= e(url('assets/img/favicon/icon-192.png')) ?>" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="<?= e(url('assets/img/favicon/apple-touch-icon.png')) ?>">
<meta name="msapplication-TileImage" content="<?= e(url('assets/img/favicon/icon-270.png')) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
<?php foreach ($page['css'] ?? [] as $extra_css): ?><link rel="stylesheet" href="<?= e($extra_css) ?>">
<?php endforeach; ?>
<?php if (!empty($page['preload'])): ?>
<link rel="preload" as="image" href="<?= e(img($page['preload'])) ?>">
<?php endif; ?>
<script>(function(h){h.classList.replace('no-js','js');if(!matchMedia('(prefers-reduced-motion: reduce)').matches){h.classList.add('intro');setTimeout(function(){h.classList.remove('intro');},3000);}})(document.documentElement);</script>
<?= schema($clinic_schema) ?>
<?php foreach ($page['schema'] as $s) { echo schema($s), "\n"; } ?>
</head>
<body class="<?= e($page['body_class']) ?>">
<a class="skip" href="#main">Skip to content</a>
