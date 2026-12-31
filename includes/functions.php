<?php
/**
 * Shared helpers. Every page starts with:
 *   require __DIR__ . '/includes/bootstrap.php';
 */

/** Escape text for HTML output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Folder the site lives in ('/' at the domain root, '/clinic/' in a sub-folder). */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $here = realpath(dirname(__DIR__)) ?: '';
    $rel  = ($root && str_starts_with($here, $root)) ? substr($here, strlen($root)) : '';
    $rel  = str_replace('\\', '/', $rel);
    $base = '/' . trim($rel, '/');
    $base = $base === '/' ? '/' : $base . '/';
    return $base;
}

/** Link to a page: url('treatments/acne-treatment'). */
function url(string $path = ''): string
{
    return base_path() . ltrim($path, '/');
}

/** Link to a file in /assets, with a version stamp so browsers pick up changes. */
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : '1';
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

/** Image path in /assets/img. */
function img(string $name): string
{
    // Serve the WebP copy when one sits next to the JPG/PNG (originals are kept as a fallback source).
    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $name);
    if ($webp !== $name && is_file(dirname(__DIR__) . '/assets/img/' . $webp)) {
        return asset('img/' . $webp);
    }
    return asset('img/' . $name);
}

/** Absolute URL on the live domain (canonical, Open Graph, schema). */
function absolute_url(string $path = ''): string
{
    global $site;
    return rtrim($site['domain'], '/') . '/' . ltrim($path, '/');
}

/** Current page path without the base folder, e.g. 'treatments/acne-treatment'. */
function current_path(): string
{
    $uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_path();
    if (str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }
    return trim($uri, '/');
}

/** True when a nav link should show as active. */
function is_active(string $href): bool
{
    $path = current_path();
    return $path === $href || str_starts_with($path, $href . '/');
}

/** Inline SVG icon from the icon set. */
function icon(string $name, string $class = ''): string
{
    $icons = [
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-ur' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'sparkle'  => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6.3 6.3l2.5 2.5M15.2 15.2l2.5 2.5M6.3 17.7l2.5-2.5M15.2 8.8l2.5-2.5"/>',
        'check'    => '<path d="m5 12.5 4.2 4.2L19 7"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'minus'    => '<path d="M5 12h14"/>',
        'chevron'  => '<path d="m6 9 6 6 6-6"/>',
        'menu'     => '<path d="M4 8h16M4 16h16"/>',
        'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'mail'     => '<path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/>',
        'pin'      => '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'whatsapp' => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.8z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1.2-1.4-2-1-1 .8a4 4 0 0 1-2-2l.8-1-1-2z"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
        'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'shield'   => '<path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'drop'     => '<path d="M12 3c-4 5-6 8.2-6 11a6 6 0 0 0 12 0c0-2.8-2-6-6-11z"/>',
        'laser'    => '<path d="M4 20 14 10"/><path d="M14 4v3M20 10h-3M18.2 5.8l-2.1 2.1"/><circle cx="14" cy="10" r="1.5"/>',
        'hair'     => '<path d="M8 21c0-6 1-11 4-17M12 21c0-5 1-9 4-13M16 21c0-4 .5-7 2-9"/>',
        'scalpel'  => '<path d="M4 20 15 9l3 3L7 20z"/><path d="m15 9 4-4"/>',
        'face'     => '<circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01M8.5 15a5 5 0 0 0 7 0"/>',
        'copy'     => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/>',
        'up'       => '<path d="M12 19V5M6 11l6-6 6 6"/>',
        'drag'     => '<path d="m9 7-5 5 5 5M15 7l5 5-5 5"/>',
        'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
        'quote'    => '<path d="M5 18c2-1 3-3 3-6H5V6h6v6c0 4-2 6.5-6 7.5zM13 18c2-1 3-3 3-6h-3V6h6v6c0 4-2 6.5-6 7.5z"/>',
        'image'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="m21 16-5-5-9 8"/>',
    ];
    $path = $icons[$name] ?? '';
    $cls  = trim('icon ' . $class);
    return '<svg class="' . e($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/** Small label with a sparkle, used above section titles. */
function eyebrow(string $text, string $class = ''): string
{
    return '<span class="eyebrow ' . e($class) . '">' . icon('sparkle') . '<span>' . e($text) . '</span></span>';
}

/** Pill button with the round arrow. */
function button(string $label, string $href, string $variant = 'dark', string $extra = ''): string
{
    return '<a class="btn btn-' . e($variant) . '" href="' . e($href) . '"' . $extra . '><span>' . e($label) . '</span><span class="btn-dot">' . icon('arrow-ur') . '</span></a>';
}

/** Find a treatment by slug. */
function find_treatment(string $slug): ?array
{
    global $treatments;
    foreach ($treatments as $t) {
        if ($t['slug'] === $slug) {
            return $t;
        }
    }
    return null;
}

/**
 * Address of a service page. Pages already moved to their live site address
 * are listed here; the rest stay at treatments/<slug> until they are built.
 */
function treatment_path(string $slug): string
{
    static $live = [
        'hydrafacial'             => 'our-services/asthetics/hydrafacial',
        'thread-lift'             => 'our-services/asthetics/thread-lift',
        'glutathione'             => 'our-services/asthetics/glutathione-treatment',
        'skin-booster'            => 'our-services/asthetics/skin-booster',
        'microbotox'              => 'our-services/asthetics/microbotox',
        'chemical-peel'           => 'our-services/asthetics/chemical-peeling',
        'dermal-fillers'          => 'our-services/asthetics/dermal-fillers',
        'botulinum-toxin'         => 'our-services/asthetics/botulinum-toxin',
        'vampire-lift'            => 'our-services/asthetics/vampire-lift',
        'platelet-rich-plasma'    => 'our-services/asthetics/prp-face-treatment',
        'low-level-laser-therapy' => 'our-services/asthetics/low-level-laser-therapy-with-face-mask',
        'double-chin-reduction'   => 'our-services/asthetics/double-chin-reduction',
        'nail-surgery'            => 'our-services/dermatosurgery/nail-surgery',
        'cyst-lipoma-excision'    => 'our-services/dermatosurgery/cyst-lipoma-excision',
        'wart-removal'            => 'our-services/dermatosurgery/wart-treatment',
        'keloid-treatment'        => 'our-services/dermatosurgery/keloids',
        'vitiligo-surgery'        => 'our-services/dermatosurgery/vitiligo-surgery',
        'acne-scar-surgery'       => 'our-services/dermatosurgery/acne-scar-surgery',
        'mole-removal'            => 'our-services/dermatosurgery/mole-surgery',
        'earlobe-repair'          => 'our-services/dermatosurgery/earlobe-surgery',
        'radiofrequency-surgery'  => 'our-services/dermatosurgery/radio-frequency-surgery',
        'scar-revision'           => 'our-services/dermatosurgery/scar-revision',
        'xanthelasma-removal'     => 'our-services/dermatosurgery/xanthelasma-removal',
        'laser-birthmark-removal' => 'our-services/lasers/laser-birthmark-removal',
        'laser-acne-reduction'    => 'our-services/lasers/laser-acne-reduction',
        'freckles-lentigines-removal' => 'our-services/lasers/freckles-and-lentigenes-removal',
        'exosome-mesotherapy'     => 'our-services/lasers/exosome-mesotherapy',
        'laser-toning'            => 'our-services/lasers/laser-toning',
        'laser-hair-removal'      => 'our-services/lasers/hair-removal',
        'co2-laser'               => 'our-services/lasers/co2-laser',
        'laser-tattoo-removal'    => 'our-services/lasers/laser-tattoo-removal',
        'laser-carbon-peel'       => 'our-services/lasers/laser-carbon-peel',
        'acne-treatment'          => 'our-services/dermatologist-bhubaneswar/acne',
        'psoriasis-treatment'     => 'our-services/dermatologist-bhubaneswar/psoriasis',
        'biologicals'             => 'our-services/dermatologist-bhubaneswar/biologicals',
        'fungal-infection-treatment' => 'our-services/dermatologist-bhubaneswar/fungal-infection',
        'geriatric-dermatology'   => 'our-services/dermatologist-bhubaneswar/geriatic-dermatology',
        'prp-hair-treatment'      => 'our-services/trichology-bhubaneswar/platelet-rich-plasma-in-hair',
        'exosomes'                => 'our-services/trichology-bhubaneswar/exosomes',
        'androgenetic-alopecia'   => 'our-services/trichology-bhubaneswar/androgenetic-alopecia',
        'keloid-treatment-bhubaneswar'     => 'our-services/keloid-treatment-bhubaneswar',
        'open-pores-treatment-bhubaneswar' => 'our-services/open-pores-treatment-bhubaneswar',
        'skin-specialist-bhubaneswar'      => 'our-services/skin-specialist-bhubaneswar',
        'venereology'             => 'our-services/venereology',
        'eczema'                  => 'our-services/dermatologist-bhubaneswar/eczema',
        'urticaria'               => 'our-services/dermatologist-bhubaneswar/urticaria',
        'melasma'                 => 'our-services/dermatologist-bhubaneswar/melasma',
        'lichen-planus'           => 'our-services/dermatologist-bhubaneswar/lichen-planus',
        'rosacea'                 => 'our-services/dermatologist-bhubaneswar/rosacea',
        'scabies'                 => 'our-services/dermatologist-bhubaneswar/scabies',
        'hair-and-scalp-disorders' => 'our-services/dermatologist-bhubaneswar/hair-and-scalp-disorders',
        'skin-allergy'            => 'our-services/dermatologist-bhubaneswar/skin-allergy',
        'skin-infections'         => 'our-services/dermatologist-bhubaneswar/skin-infections',
        'dermatitis'              => 'our-services/dermatologist-bhubaneswar/dermatitis',
        'hair-loss-treatment'     => 'our-services/trichology-bhubaneswar/hair-loss-treatment',
        'dandruff-treatment'      => 'our-services/trichology-bhubaneswar/dandruff-treatment',
        'pigmentation-treatment'  => 'our-services/lasers/pigmentation-treatment',
        'skin-tag-removal'        => 'our-services/dermatosurgery/skin-tag-removal',
        'dark-circle-treatment'   => 'our-services/asthetics/dark-circle-treatment',
        'microneedling'           => 'our-services/asthetics/micro-needling',
        'laser-beard-shaping'     => 'our-services/lasers/laser-beard-shaping',
        'alopecia-areata'         => 'our-services/trichology-bhubaneswar/alopecia-areata',
        'lip-pigmentation-treatment' => 'our-services/asthetics/lip-pigmentation-treatment',
        'pediatric-dermatology'   => 'our-services/dermatologist-bhubaneswar/pediatric-dermatology',
        'nail-disorders'          => 'our-services/dermatologist-bhubaneswar/nail-disorders',
        'anti-aging-treatment'    => 'our-services/asthetics/anti-aging-treatment',
    ];
    return $live[$slug] ?? 'treatments/' . $slug;
}

/** Category page at its live site address, or null when it is not built yet. */
function category_page(string $cat): ?array
{
    static $pages = [
        'aesthetics'     => ['path' => 'our-services/asthetics', 'name' => 'Aesthetic Treatments'],
        'dermatology'    => ['path' => 'our-services/dermatologist-bhubaneswar', 'name' => 'Dermatology Treatments'],
        'dermatosurgery' => ['path' => 'our-services/dermatosurgery', 'name' => 'Dermatosurgery Treatments'],
        'lasers'         => ['path' => 'our-services/lasers', 'name' => 'Laser Skin Treatments'],
        'trichology'     => ['path' => 'our-services/trichology-bhubaneswar', 'name' => 'Trichology Treatments'],
    ];
    return $pages[$cat] ?? null;
}

/** Find a blog post by slug. */
function find_post(string $slug): ?array
{
    global $posts;
    foreach ($posts as $p) {
        if ($p['slug'] === $slug) {
            return $p;
        }
    }
    return null;
}

/** Treatments in one category. */
function treatments_in(string $cat): array
{
    global $treatments;
    return array_values(array_filter($treatments, fn ($t) => $t['cat'] === $cat));
}

/** WhatsApp link with an optional message. */
function whatsapp_link(string $text = ''): string
{
    global $site;
    return 'https://wa.me/' . $site['whatsapp'] . ($text ? '?text=' . rawurlencode($text) : '');
}

/** Print JSON-LD schema. */
function schema(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
}

/** Send a 404 and show the not-found page. */
function not_found(): void
{
    global $site, $nav, $page, $categories, $treatments, $posts, $faqs, $default_steps;
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

/** Small rounded photo shown inside a heading, Nacre-style. Decorative, so empty alt. */
function heading_pill(string $file): string
{
    return '<span class="h-pill" aria-hidden="true"><img src="' . e(img($file)) . '" alt="" width="360" height="164" loading="lazy" decoding="async"></span>';
}

/**
 * Picture for a results case. With real 'before' and 'after' photos (files in
 * assets/img) it shows them in the drag slider. Until then the slider shows
 * empty "before" and "after" boxes.
 *
 * $c: ['photo' => file, 'before' => file|null, 'after' => file|null,
 *      'title' => text, 'caption' => text|null]
 */
function case_media(array $c, string $class = 'ba', bool $slider = true): string
{
    $title = $c['title'] ?? 'this case';
    $has = !empty($c['before']) && !empty($c['after'])
        && is_file(__DIR__ . '/../assets/img/' . $c['before'])
        && is_file(__DIR__ . '/../assets/img/' . $c['after']);
    $cap = !empty($c['caption']) ? '<span class="n-ba__caption">' . e($c['caption']) . '</span>' : '';

    if ($has) {
        $h = '<div class="' . e($class) . '"' . ($slider ? ' data-ba' : '') . ' style="--pos:50%">'
            . '<div class="ba__img ba__img--before"><img src="' . e(img($c['before'])) . '" alt="' . e($title) . ', before treatment" loading="lazy"></div>'
            . '<div class="ba__img ba__img--after"><img src="' . e(img($c['after'])) . '" alt="' . e($title) . ', after treatment" loading="lazy"></div>'
            . '<span class="n-ba__chip">Before</span><span class="n-ba__chip n-ba__chip--after">After</span>' . $cap
            . '<span class="ba__handle" aria-hidden="true">' . icon('drag') . '</span>';
        if ($slider) {
            $h .= '<input class="ba__range" type="range" min="0" max="100" value="50" aria-label="Compare before and after for ' . e($title) . '">';
        }
        return $h . '</div>';
    }

    // No real photos yet: the empty before/after slider, as before.
    $big = strpos($class, 'n-ba') !== false && strpos($class, 'n-ba--small') === false;
    $h = '<div class="' . e($class) . '"' . ($slider ? ' data-ba' : '') . ' style="--pos:50%">'
        . '<div class="ba__img ba__img--before"><div class="ph">' . icon('image') . '<span>' . ($big ? 'Add a "before" photo' : 'Before photo') . '</span></div></div>'
        . '<div class="ba__img ba__img--after"><div class="ph ph--after">' . icon('image') . '<span>' . ($big ? 'Add an "after" photo' : 'After photo') . '</span></div></div>'
        . '<span class="n-ba__chip">Before</span><span class="n-ba__chip n-ba__chip--after">After</span>' . $cap
        . '<span class="ba__handle" aria-hidden="true">' . icon('drag') . '</span>';
    if ($slider) {
        $h .= '<input class="ba__range" type="range" min="0" max="100" value="50" aria-label="Drag to compare before and after for ' . e($title) . '">';
    }
    return $h . '</div>';
}

/**
 * Text for live-content pages: plain text is escaped as usual; text that holds
 * our own inline links or bold (written in the data files) is printed as it is.
 */
function rich(string $s): string
{
    return preg_match('#<(a|strong|b|em)\b#i', $s) ? $s : e($s);
}
