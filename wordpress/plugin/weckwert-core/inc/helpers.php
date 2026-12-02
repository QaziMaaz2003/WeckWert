<?php
if (!defined('ABSPATH')) {
    exit;
}

/** Default values for every field on Settings > Weckwert Site. */
function wk_defaults() {
    return array(
        'brand_name'          => 'Weckwert Commercial',
        'legal_name'          => 'Weckwert Commercial, Inc.',
        'founded'             => '1986',
        'topbar_note'         => 'Developer & general contractor since 1986',
        'phone'               => '229-233-8292',
        'email'               => 'info@weckwertcml.com',
        'form_to'             => 'info@weckwertcml.com',
        'address1'            => '313 Hickory Ridge East',
        'address2'            => 'Thomasville, GA 31792',
        'city'                => 'Thomasville, Georgia',
        'maps_url'            => 'https://www.google.com/maps/search/?api=1&query=313+Hickory+Ridge+East+Thomasville+GA+31792',
        'maps_embed'          => 'https://maps.google.com/maps?q=313%20Hickory%20Ridge%20East%2C%20Thomasville%2C%20GA%2031792&z=14&output=embed',
        'header_cta_label'    => 'Request Proposal',
        'header_cta_url'      => '/contact/',
        'footer_blurb'        => 'Full-service developer and general contractor — turn-key construction for commercial, industrial and residential projects, shaped by four generations of building.',
        'footer_tagline'      => 'Developer & General Contractor · Thomasville, Georgia',
        'cta_eyebrow'         => 'Start with a direct conversation',
        'cta_title'           => 'Bring us the land, the plans — or simply the ambition.',
        'cta_text'            => 'We’ll help define the practical path from an unimproved site to a complete, operating business or community.',
        'cta_button_label'    => 'Start a project',
        'cta_button_url'      => '/contact/',
        'form_eyebrow'        => 'Project brief',
        'form_title'          => 'Shape the first conversation.',
        'form_text'           => 'Share the essentials and our development team will follow up.',
        'form_success'        => 'Thank you — your project brief has been received. We’ll be in touch shortly.',
        'form_categories'     => "Commercial build-to-suit\nIndustrial / institutional\nResidential community\nLand development\nRenovation / redevelopment\nOther",
        'form_scales'         => "Under 5,000 sq ft\n5,000 – 15,000 sq ft\n15,000 – 50,000 sq ft\n50,000+ sq ft\nLand / multiple lots",
        'form_timelines'      => "0–6 months\n6–12 months\n12+ months",
    );
}

/** One setting value (falls back to the default when a field is left empty). */
function wk_get($key) {
    $saved = get_option('wk_settings', array()); // WordPress caches this, so repeated calls are cheap
    $defaults = wk_defaults();
    if (is_array($saved) && isset($saved[$key]) && trim((string) $saved[$key]) !== '') {
        return $saved[$key];
    }
    return isset($defaults[$key]) ? $defaults[$key] : '';
}

/** A multi-line setting as an array of non-empty trimmed lines. */
function wk_lines($key) {
    $lines = preg_split('/\r\n|\r|\n/', (string) wk_get($key));
    return array_values(array_filter(array_map('trim', $lines), 'strlen'));
}

/** tel: link for the phone number. */
function wk_phone_href() {
    $digits = preg_replace('/\D+/', '', (string) wk_get('phone'));
    if (strlen($digits) === 10) {
        $digits = '1' . $digits;
    }
    return 'tel:+' . $digits;
}

/** Turns "/contact/" into a full URL on this site; leaves absolute URLs alone. */
function wk_url($url) {
    $url = trim((string) $url);
    if ($url === '') {
        return home_url('/');
    }
    if ($url[0] === '/' || $url[0] === '#') {
        return $url[0] === '/' ? home_url($url) : $url;
    }
    return $url;
}

/** Inline SVG icon (same icon set as the design). */
function wk_icon($name, $size = 20, $class = '') {
    $paths = wk_icon_paths();
    if (!isset($paths[$name])) {
        return '';
    }
    $svg = '<svg class="' . esc_attr($class) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
    foreach ($paths[$name] as $d) {
        $svg .= '<path d="' . esc_attr($d) . '"/>';
    }
    return $svg . '</svg>';
}

/** "US 19 & US 84, Thomasville, Georgia" -> "Thomasville, GA";  "Georgia, Florida" -> "GA · FL". */
function wk_short_place($location) {
    $location = trim((string) $location);
    if ($location === '') {
        return '';
    }
    $states = array('Georgia' => 'GA', 'Florida' => 'FL', 'Alabama' => 'AL', 'Louisiana' => 'LA');
    $tokens = array_map('trim', preg_split('/\s*,\s*|\s*&\s*/', $location));
    $all    = true;
    foreach ($tokens as $t) {
        if (!isset($states[$t])) {
            $all = false;
            break;
        }
    }
    if ($all) {
        return implode(' · ', array_map(function ($t) use ($states) {
            return $states[$t];
        }, $tokens));
    }
    $parts = array_map('trim', explode(',', $location));
    $tail  = array_slice($parts, -2);
    if (count($tail) === 2) {
        return $tail[0] . ', ' . (isset($states[$tail[1]]) ? $states[$tail[1]] : $tail[1]);
    }
    return $tail[0];
}

/** Meta line shown above a project card title. */
function wk_project_meta_line($post_id) {
    $bits = array_filter(array(
        wk_short_place(get_post_meta($post_id, 'wk_location', true)),
        get_post_meta($post_id, 'wk_category', true),
    ));
    return implode(' · ', $bits);
}

/** Which project type a project belongs to: 'commercial' | 'residential' | ''. */
function wk_project_type($post_id) {
    $terms = get_the_terms($post_id, 'project_type');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->slug;
    }
    return '';
}

/** URL of the Commercial / Residential page for a project type. */
function wk_type_page_url($type) {
    $page = get_page_by_path($type);
    return $page ? get_permalink($page) : home_url('/' . $type . '/');
}

/** All projects, optionally filtered. */
function wk_get_projects($args = array()) {
    $args = wp_parse_args($args, array(
        'type'    => '',
        'status'  => '',
        'slugs'   => array(),
        'limit'   => -1,
        'order'   => 'menu',   // 'menu' (Order field) or 'home' (home-page order first)
        'exclude' => 0,
    ));
    $q = array(
        'post_type'      => 'project',
        'post_status'    => 'publish',
        'posts_per_page' => (int) $args['limit'],
        'no_found_rows'  => true,
    );
    if ($args['type']) {
        $q['tax_query'] = array(array('taxonomy' => 'project_type', 'field' => 'slug', 'terms' => $args['type']));
    }
    if ($args['exclude']) {
        $q['post__not_in'] = array((int) $args['exclude']);
    }
    if (!empty($args['slugs'])) {
        $q['post_name__in'] = (array) $args['slugs'];
        $q['orderby']       = 'post_name__in';
    } elseif ($args['order'] === 'home') {
        $q['meta_query'] = array(
            'relation' => 'OR',
            'home'     => array('key' => 'wk_home_order', 'type' => 'NUMERIC', 'compare' => 'EXISTS'),
            'nohome'   => array('key' => 'wk_home_order', 'compare' => 'NOT EXISTS'),
        );
        $q['orderby'] = array('home' => 'ASC', 'menu_order' => 'ASC', 'title' => 'ASC');
    } else {
        $q['orderby'] = array('menu_order' => 'ASC', 'title' => 'ASC');
    }
    $posts = get_posts($q);
    if ($args['order'] === 'home' && empty($args['slugs'])) {
        // posts with a home order first (by that number), the rest afterwards
        usort($posts, function ($a, $b) {
            $ha = get_post_meta($a->ID, 'wk_home_order', true);
            $hb = get_post_meta($b->ID, 'wk_home_order', true);
            $ha = ($ha === '' ? 9999 : (int) $ha);
            $hb = ($hb === '' ? 9999 : (int) $hb);
            if ($ha !== $hb) {
                return $ha <=> $hb;
            }
            return $a->menu_order <=> $b->menu_order;
        });
    }
    if ($args['status']) {
        $posts = array_values(array_filter($posts, function ($p) use ($args) {
            return get_post_meta($p->ID, 'wk_status_tone', true) === $args['status'];
        }));
    }
    return $posts;
}
