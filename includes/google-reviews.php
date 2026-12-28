<?php
/**
 * Google reviews for the clinic, read from its Google Business Profile
 * through Google's Places API (New).
 *
 * The API key is kept out of Git, in includes/secrets.php:
 *     <?php define('GOOGLE_PLACES_KEY', 'your key here');
 *
 * Google is asked at most once a day. The answer is kept in
 * includes/cache/google-reviews.json and reused until then. If Google can't
 * be reached, the last good copy is used, and after a failure the site waits
 * an hour before asking again, so pages never slow down.
 * Google returns at most 5 reviews and chooses which ones.
 */

const GOOGLE_PLACE_ID = 'ChIJaYQ1kYIJGToRufghrujZ8Jc'; // SKINSTITUTE, Dr Kumar Abhishek, Nayapalli
const GOOGLE_REVIEWS_TTL = 86400;   // 24 hours
const GOOGLE_REVIEWS_RETRY = 3600;  // wait an hour after a failed try

function google_reviews(): ?array
{
    static $memo = false;
    if ($memo !== false) {
        return $memo;
    }

    $dir = __DIR__ . '/cache';
    $file = $dir . '/google-reviews.json';
    $tried = $dir . '/google-reviews.tried';

    $cached = null;
    if (is_file($file)) {
        $cached = json_decode((string) file_get_contents($file), true);
        if (!is_array($cached) || empty($cached['reviews'])) {
            $cached = null;
        }
    }
    if ($cached && time() - (int) ($cached['fetched'] ?? 0) < GOOGLE_REVIEWS_TTL) {
        return $memo = $cached;
    }
    if (is_file($tried) && time() - (int) filemtime($tried) < GOOGLE_REVIEWS_RETRY) {
        return $memo = $cached;
    }

    $secrets = __DIR__ . '/secrets.php';
    if (is_file($secrets)) {
        require_once $secrets;
    }
    $key = defined('GOOGLE_PLACES_KEY') ? trim((string) GOOGLE_PLACES_KEY) : '';
    if ($key === '' || stripos($key, 'paste') === 0) {
        return $memo = $cached;
    }

    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    @touch($tried);

    $fresh = google_reviews_fetch($key);
    if (!$fresh) {
        return $memo = $cached;
    }
    $tmp = $file . '.' . getmypid();
    if (@file_put_contents($tmp, json_encode($fresh, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !== false) {
        @rename($tmp, $file);
    }
    @unlink($tried);
    return $memo = $fresh;
}

/** Ask Google for the rating, review count and latest reviews. */
function google_reviews_fetch(string $key): ?array
{
    $url = 'https://places.googleapis.com/v1/places/' . GOOGLE_PLACE_ID . '?languageCode=en';
    $headers = [
        'X-Goog-Api-Key: ' . $key,
        'X-Goog-FieldMask: rating,userRatingCount,googleMapsUri,reviews',
    ];

    $raw = null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => 5,
        ]);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($status !== 200) {
            $raw = null;
        }
    } else {
        $ctx = stream_context_create(['http' => [
            'method' => 'GET', 'timeout' => 5, 'header' => implode("\r\n", $headers) . "\r\n",
        ]]);
        $raw = @file_get_contents($url, false, $ctx) ?: null;
    }
    if (!$raw) {
        return null;
    }

    $data = json_decode($raw, true);
    if (!is_array($data) || empty($data['reviews'])) {
        return null;
    }

    $reviews = [];
    foreach ($data['reviews'] as $r) {
        $text = trim((string) ($r['text']['text'] ?? $r['originalText']['text'] ?? ''));
        if ($text === '') {
            continue;
        }
        $reviews[] = [
            'name'   => (string) ($r['authorAttribution']['displayName'] ?? 'Google user'),
            'author' => (string) ($r['authorAttribution']['uri'] ?? ''),
            'photo'  => (string) ($r['authorAttribution']['photoUri'] ?? ''),
            'rating' => max(1, min(5, (int) ($r['rating'] ?? 5))),
            'text'   => $text,
            'when'   => (string) ($r['relativePublishTimeDescription'] ?? ''),
            'link'   => (string) ($r['googleMapsUri'] ?? ''),
        ];
    }
    if (!$reviews) {
        return null;
    }

    return [
        'fetched' => time(),
        'rating'  => isset($data['rating']) ? round((float) $data['rating'], 1) : null,
        'count'   => isset($data['userRatingCount']) ? (int) $data['userRatingCount'] : null,
        'url'     => (string) ($data['googleMapsUri'] ?? ''),
        'reviews' => $reviews,
    ];
}

/** Initials for a reviewer with no photo. */
function review_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        $out .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $out !== '' ? $out : 'G';
}
