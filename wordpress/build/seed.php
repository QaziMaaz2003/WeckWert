<?php
/**
 * Creates the whole Weckwert site inside WordPress: pages, projects, team, menu, settings and media.
 *
 *   WK_ROOT=<project folder> wp eval-file wordpress/build/seed.php
 *
 * Safe to run again: pages/projects/team/menu are recreated, media already imported is reused.
 * Needs the "Weckwert" theme and the "Weckwert Site Core" plugin to be active.
 */
if (!defined('ABSPATH')) {
    exit;
}

$ROOT = rtrim(getenv('WK_ROOT') ?: getcwd(), '/\\');
$GLOBALS['WK_ROOT'] = $ROOT; // wp eval-file runs this file inside a function, so share the path explicitly
require_once __DIR__ . '/seed-lib.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$data = json_decode(file_get_contents($ROOT . '/wordpress/build/content.json'), true);
if (!$data) {
    WP_CLI::error('content.json missing — run: node wordpress/build/extract-content.mjs');
}
$S = $data['site'];

/* ---------------------------------------------------------------- media */
function wk_media($rel, $alt = '', $title = '') {
    $ROOT = $GLOBALS['WK_ROOT'];
    static $cache = array();
    if (isset($cache[$rel])) {
        return $cache[$rel];
    }
    $found = get_posts(array('post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_wk_src', 'meta_value' => $rel, 'posts_per_page' => 1, 'fields' => 'ids'));
    if ($found) {
        return $cache[$rel] = (int) $found[0];
    }
    $src = $ROOT . '/public' . $rel;
    if (!file_exists($src)) {
        WP_CLI::warning('missing file: ' . $src);
        return 0;
    }
    $name = preg_replace('#^/(images/projects/|images/|files/|brand/)#', '', $rel);
    $name = str_replace('/', '-', $name);
    $tmp  = wp_tempnam($name);
    copy($src, $tmp);
    $id = media_handle_sideload(array('name' => $name, 'tmp_name' => $tmp), 0, $title ?: preg_replace('/\.[^.]+$/', '', str_replace('-', ' ', $name)));
    if (is_wp_error($id)) {
        @unlink($tmp);
        WP_CLI::warning('could not import ' . $rel . ': ' . $id->get_error_message());
        return 0;
    }
    update_post_meta($id, '_wk_src', $rel);
    if ($alt !== '') {
        update_post_meta($id, '_wp_attachment_image_alt', $alt);
    }
    WP_CLI::log('  media: ' . $rel);
    return $cache[$rel] = $id;
}

/* ---------------------------------------------------------- clean start */
function wk_clear_content() {
    foreach (array('page', 'project', 'team_member', 'post', 'wk_submission') as $type) {
        foreach (get_posts(array('post_type' => $type, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids')) as $id) {
            wp_delete_post($id, true);
        }
    }
    foreach (wp_get_nav_menus() as $m) {
        wp_delete_nav_menu($m->term_id);
    }
}
WP_CLI::log('Clearing old content…');
wk_clear_content();

/* ------------------------------------------------------------- settings */
update_option('blogname', 'Weckwert Commercial');
update_option('blogdescription', 'Turn-key construction for commercial, industrial and residential development in Thomasville, Georgia');
update_option('timezone_string', 'America/New_York');
update_option('date_format', 'F j, Y');
update_option('admin_email', 'info@weckwertcml.com');
update_option('default_comment_status', 'closed');
update_option('default_ping_status', 'closed');
update_option('comments_notify', 0);
update_option('blog_public', 1);
update_option('thumbnail_size_w', 300);
update_option('thumbnail_size_h', 300);
update_option('medium_size_w', 600);
update_option('medium_size_h', 600);
update_option('large_size_w', 1200);
update_option('large_size_h', 1200);
update_option('uploads_use_yearmonth_folders', 1);
delete_option('wk_settings'); // empty = the built-in defaults (visible as placeholders on Settings > Weckwert Site)

/* ------------------------------------------------------ project terms */
foreach (array('commercial' => 'Commercial', 'residential' => 'Residential') as $slug => $name) {
    if (!term_exists($slug, 'project_type')) {
        wp_insert_term($name, 'project_type', array('slug' => $slug));
    }
}

/* =================================================================
 *  PROJECT PAGES
 * ================================================================= */
$legacy_project = array(
    'the-palms' => array(1753), 'heards-pond' => array(1812), 'huntington-pointe' => array(1831, 1844), 'stone-bridge' => array(1937),
    'lake-eagle' => array(1914), 'wood-hollow' => array(1899), 'cnsnext' => array(2027), 'huron-holdings' => array(2047),
    'the-woodlands' => array(2062), 'colonial-square' => array(2098), 'the-phoenix' => array(2089), 'the-brickworks' => array(2083),
    'rsc' => array(2075), 'zaxbys' => array(2309), 'wendys' => array(2314),
);
$home_order = array('the-woodlands', 'huntington-pointe', 'wendys', 'heards-pond', 'zaxbys', 'colonial-square', 'the-palms', 'stone-bridge');

function wk_project_blocks($p) {
    $short = !empty($p['short']) ? $p['short'] : $p['title'];
    $slug  = $p['slug'];
    $blocks = array();

    // 1) facts strip
    $items = array();
    foreach (array_slice($p['facts'], 0, 6) as $f) {
        $items[] = b_group(array(b_p(h($f['label']), 'wk-facts__label'), b_p(h($f['value']), 'wk-facts__value')), 'wk-facts__item');
    }
    $n = min(count($p['facts']), 6);
    $blocks[] = b_group(array(b_group(array(b_group($items, 'wk-facts__grid wk-facts__grid--' . $n)), 'wk-container')), 'wk-facts', array('tag' => 'section'));

    // 2) overview + highlights panel
    $prose = array(b_p(h('Overview'), 'wk-eyebrow'), b_h(2, h('About ' . $short . '.'), 'wk-h2'));
    foreach ($p['body'] as $i => $para) {
        $prose[] = b_p(h($para), $i === 0 ? 'wk-lead' : '');
    }
    $panel = array();
    if (!empty($p['brandLogo'])) {
        $panel[] = b_image(wk_media($p['brandLogo']['src'], $p['brandLogo']['alt']), $p['brandLogo']['alt'], 'wk-aside__logo', array('size' => 'medium'));
    }
    $panel[] = b_p(h('Highlights'), 'wk-aside__label');
    $panel[] = b_list(array_map('h', $p['highlights']), 'wk-aside__list');
    $panel[] = b_buttons(array(array('label' => 'Discuss a similar project', 'url' => home_url('/contact/'), 'variant' => 'gold', 'block' => true, 'arrow' => true)), 'wk-btns');
    $panel[] = b_p('[wk_phone]', 'wk-aside__phone');
    $blocks[] = b_section('light', 'lg', array(b_group(array(b_group($prose, 'wk-prose'), b_group(array(b_group($panel, 'wk-aside__panel')), 'wk-aside')), 'wk-overview')));

    // 3) optional sections, alternating background
    $extra = array();
    if (!empty($p['specs'])) {
        $specs = array();
        foreach ($p['specs'] as $s) {
            $units = array();
            foreach ($s['units'] as $u) {
                $units[] = '<strong>' . h($u['name']) . '</strong> ' . h($u['beds']);
            }
            $sizes = array();
            foreach ($s['sizes'] as $z) {
                $sizes[] = b_group(array(b_p(h($z['label']), 'wk-spec__size-label'), b_p(h($z['value']), 'wk-spec__size-value')));
            }
            $kids = array(
                b_group(array(b_h(3, h($s['title']), 'wk-spec__title'), b_list($units, 'wk-spec__units')), 'wk-spec__head'),
                b_group($sizes, 'wk-spec__sizes'),
                b_p(h('Standard features'), 'wk-spec__label'),
                b_list(array_map('h', $s['features']), 'wk-spec__list'),
            );
            if (!empty($s['options'])) {
                $kids[] = b_p(h('Options'), 'wk-spec__label');
                $kids[] = b_list(array_map('h', $s['options']), 'wk-spec__list wk-spec__list--options');
            }
            $specs[] = b_group($kids, 'wk-spec');
        }
        $title = count($p['specs']) > 1 ? 'Two plans, thoughtfully finished.' : 'What every home included.';
        $extra[] = array(b_head('Features & specifications', $title), b_group($specs, 'wk-specs wk-specs--' . count($p['specs'])));
    }
    if (!empty($p['gallery'])) {
        $g    = $p['gallery'];
        $cols = (count($g) === 2 || count($g) === 4) ? 2 : 3;
        $items = array();
        foreach ($g as $im) {
            $items[] = array(wk_media($im['src'], $im['alt']), $im['alt'], isset($im['caption']) ? $im['caption'] : '');
        }
        $cls = 'wk-gallery wk-gallery--' . $cols . ($cols === 3 && count($g) % 3 === 2 ? ' wk-gallery--last2' : '');
        $extra[] = array(b_head('Photo gallery', $short . ' in pictures.', 'Select any photo to view it larger.'), b_gallery($items, $cls));
    }
    if (!empty($p['sections'])) {
        foreach ($p['sections'] as $sec) {
            $items = array();
            foreach ($sec['images'] as $im) {
                $items[] = array(wk_media($im['src'], $im['alt']), $im['alt'], isset($im['caption']) ? $im['caption'] : '');
            }
            $prose = array(b_p(h('Amenities'), 'wk-eyebrow'), b_h(2, h($sec['title']), 'wk-h2'));
            foreach ($sec['text'] as $t) {
                $prose[] = b_p(h($t));
            }
            $extra[] = array(b_group(array(b_group($prose, 'wk-prose'), b_gallery($items, 'wk-gallery wk-gallery--3')), 'wk-split wk-split--sub'));
        }
    }
    if (!empty($p['plans'])) {
        $cols  = count($p['plans']) >= 4 ? 4 : (count($p['plans']) === 3 ? 3 : 2);
        $plans = array();
        foreach ($p['plans'] as $pl) {
            $aid  = wk_media($pl['image'], $pl['title']);
            $full = $aid ? wp_get_attachment_url($aid) : '#';
            $act  = '<a class="wk-plan__action" href="' . esc_url($full) . '">View larger</a>';
            if (!empty($pl['pdf'])) {
                $pid  = wk_media($pl['pdf'], $pl['title'] . ' (PDF)');
                $act .= ' <a class="wk-plan__action" href="' . esc_url($pid ? wp_get_attachment_url($pid) : '#') . '" target="_blank" rel="noopener">PDF</a>';
            }
            $body = array(b_h(3, h($pl['title']), 'wk-plan__title'));
            if (!empty($pl['caption'])) {
                $body[] = b_p(h($pl['caption']), 'wk-plan__caption');
            }
            $body[] = b_p($act, 'wk-plan__actions');
            $plans[] = b_group(array(b_image($aid, $pl['title'], 'wk-plan__media', array('link' => true)), b_group($body, 'wk-plan__body')), 'wk-plan' . (!empty($pl['wide']) ? ' wk-plan--wide' : ''));
        }
        $extra[] = array(b_head('Plans & documents', 'Floor plans, plats and site plans.', 'Open any drawing for a larger view; printable PDFs are provided where available.'), b_group($plans, 'wk-plans wk-plans--' . $cols));
    }
    if (!empty($p['maps'])) {
        $items = array();
        foreach ($p['maps'] as $m) {
            $items[] = array(wk_media($m['src'], $m['alt']), $m['alt'], isset($m['caption']) ? $m['caption'] : '');
        }
        $extra[] = array(b_head('Location', 'Where it is.'), b_gallery($items, 'wk-gallery wk-gallery--2 wk-gallery--contain'));
    }
    foreach ($extra as $i => $kids) {
        $blocks[] = b_section($i % 2 === 0 ? 'sand' : 'light', 'lg', $kids);
    }
    return join_blocks($blocks);
}

WP_CLI::log('Creating projects…');
foreach ($data['projects'] as $i => $p) {
    $cover = wk_media($p['cover'], $p['coverAlt']);
    $id = wp_insert_post(array(
        'post_type'    => 'project',
        'post_status'  => 'publish',
        'post_title'   => $p['title'],
        'post_name'    => $p['slug'],
        'post_excerpt' => $p['summary'],
        'post_content' => wk_project_blocks($p),
        'menu_order'   => $i + 1,
    ), true);
    if (is_wp_error($id)) {
        WP_CLI::error($id->get_error_message());
    }
    wp_set_object_terms($id, $p['type'], 'project_type');
    if ($cover) {
        set_post_thumbnail($id, $cover);
    }
    $meta = array(
        'wk_short_title'  => isset($p['short']) ? $p['short'] : '',
        'wk_category'     => $p['category'],
        'wk_location'     => isset($p['location']) ? $p['location'] : '',
        'wk_years'        => isset($p['years']) ? $p['years'] : '',
        'wk_status_label' => isset($p['status']['label']) ? $p['status']['label'] : '',
        'wk_status_tone'  => isset($p['status']['tone']) ? $p['status']['tone'] : '',
        'wk_card_stat'    => isset($p['cardStat']) ? $p['cardStat'] : '',
        'wk_plain_hero'   => !empty($p['plainHero']) ? '1' : '',
    );
    $pos = array_search($p['slug'], $home_order, true);
    if ($pos !== false) {
        $meta['wk_home_order'] = (string) ($pos + 1);
    }
    foreach ($meta as $k => $v) {
        if ($v !== '') {
            update_post_meta($id, $k, $v);
        }
    }
    foreach ($legacy_project[$p['slug']] as $old) {
        add_post_meta($id, '_wk_legacy_id', $old);
    }
}

/* =================================================================
 *  TEAM
 * ================================================================= */
WP_CLI::log('Creating team…');
foreach ($data['team'] as $i => $m) {
    $photo = wk_media($m['photo'], 'Portrait of ' . $m['name']);
    $bio   = array();
    foreach ($m['bio'] as $para) {
        $bio[] = b_p(h($para));
    }
    $id = wp_insert_post(array(
        'post_type'    => 'team_member',
        'post_status'  => 'publish',
        'post_title'   => $m['name'],
        'post_name'    => $m['slug'],
        'post_excerpt' => $m['short'],
        'post_content' => join_blocks($bio),
        'menu_order'   => $i + 1,
    ));
    if ($photo) {
        set_post_thumbnail($id, $photo);
    }
    update_post_meta($id, 'wk_role', $m['role']);
    if (!empty($m['known'])) {
        update_post_meta($id, 'wk_known_as', $m['known']);
    }
}

/* =================================================================
 *  PAGES
 * ================================================================= */
function wk_make_page($slug, $title, $content, $excerpt, $thumb, $meta = array(), $legacy = 0, $template = '') {
    $id = wp_insert_post(array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_excerpt' => $excerpt,
        'post_content' => $content,
    ), true);
    if (is_wp_error($id)) {
        WP_CLI::error($id->get_error_message());
    }
    if ($thumb) {
        set_post_thumbnail($id, $thumb);
    }
    foreach ($meta as $k => $v) {
        if ($v !== '' && $v !== null) {
            update_post_meta($id, $k, $v);
        }
    }
    if ($legacy) {
        add_post_meta($id, '_wk_legacy_id', $legacy);
    }
    if ($template) {
        update_post_meta($id, '_wp_page_template', $template);
    }
    return $id;
}

function wk_stats_lines($stats) {
    $out = array();
    foreach ($stats as $s) {
        $out[] = $s['label'] . ' | ' . $s['value'];
    }
    return implode("\n", $out);
}

function wk_faq_section($S, $tone) {
    $f = $S['home']['faq'];
    return b_section($tone, 'lg', array(b_group(array(b_head($f['eyebrow'], $f['title'], $f['text'], 'narrow'), b_faq($S['faqs'])), 'wk-split wk-split--faq')), 'faq');
}

WP_CLI::log('Creating pages…');

/* ----- Home ----- */
$H = $S['home'];
$tabs = array();
foreach ($S['processSteps'] as $st) {
    $tabs[] = b_group(array(b_h(3, h($st['title'])), b_p(h($st['text'])), b_list(array_map('h', $st['points']))), 'wk-phase wk-ic-' . $st['icon']);
}
$regions = array();
foreach ($S['regions'] as $r) {
    $regions[] = b_group(array(
        b_p(h($r['code']), 'wk-region__code'), b_h(3, h($r['state'])), b_p(h($r['note']), 'wk-region__note'),
        b_p(h($r['text']), 'wk-region__text'), b_list(array_map('h', $r['projects'])),
    ), 'wk-region');
}
$home_blocks = array(
    b_stats($S['stats']),
    b_section('light', 'lg', array(b_head($H['capabilities']['eyebrow'], $H['capabilities']['title'], $H['capabilities']['text']), b_ledger($S['capabilities'], 3)), 'capabilities'),
    b_section('forest', 'lg', array(
        b_head($H['work']['eyebrow'], $H['work']['title'], $H['work']['text']),
        b_short('[wk_projects filter="1" limit="8" feature="1" order="home"]'),
        b_group(array(b_buttons(array(
            array('label' => 'All commercial projects', 'url' => home_url('/commercial/'), 'variant' => 'ghost'),
            array('label' => 'All residential projects', 'url' => home_url('/residential/'), 'variant' => 'ghost'),
        ))), 'wk-work__links'),
    ), 'work'),
    b_section('sand', 'lg', array(b_head($H['process']['eyebrow'], $H['process']['title'], $H['process']['text']), b_group($tabs, 'wk-tabs-src')), 'process'),
    b_group(array(b_p(h($H['marquee']['eyebrow']), 'wk-marquee__label'), b_list(array_map('h', $H['marquee']['names']), 'wk-marquee__src')), 'wk-marquee', array('tag' => 'section')),
    b_section('light', 'lg', array(b_short('[wk_contact_form id="brief"]')), 'start'),
    b_section('charcoal', 'lg', array(
        b_group(array(b_head($H['leadership']['eyebrow'], $H['leadership']['title'], $H['leadership']['text'], 'narrow'), b_quote(h($H['leadership']['statement']), 'wk-lead__quote')), 'wk-lead__head'),
        b_short('[wk_team layout="cards"]'),
        b_group(array(b_buttons(array(array('label' => $H['leadership']['cta']['label'], 'url' => home_url('/about/#team'), 'variant' => 'ghost')))), 'wk-center'),
    ), 'leadership'),
    b_section('sand', 'lg', array(b_group(array(
        b_group(array(b_head($H['regions']['eyebrow'], $H['regions']['title'], $H['regions']['text'], 'narrow'), b_group($regions, 'wk-regions-src'))),
    ), 'wk-split wk-split--regions')), 'regions'),
    wk_faq_section($S, 'light'),
);
$home_id = wk_make_page('home', 'Home', join_blocks($home_blocks), $H['hero']['text'], wk_media($H['hero']['image'], 'Commercial shopping center built by Weckwert Commercial'), array(
    'wk_hero_eyebrow'    => $H['hero']['eyebrow'],
    'wk_hero_title'      => $H['hero']['title'],
    'wk_hero_btn1_label' => $H['hero']['primary']['label'],
    'wk_hero_btn1_url'   => '#work',
    'wk_hero_btn2_label' => $H['hero']['secondary']['label'],
    'wk_hero_btn2_url'   => '/contact/',
    'wk_now_label'       => $H['hero']['now']['label'],
    'wk_now_text'        => $H['hero']['now']['text'],
), 1318);

/* ----- Residential ----- */
$R = $S['residentialPage'];
$res_blocks = array(
    b_section('light', 'lg', array(b_group(array(
        b_group(array(b_head($R['intro']['eyebrow'], $R['intro']['title'], $R['intro']['text'], 'narrow'), b_group(array(b_buttons(array(array('label' => 'See the communities', 'url' => '#communities', 'variant' => 'line')))), 'wk-head__actions'))),
        b_ledger($R['types'], 2, 'wk-ledger--nonum wk-ledger--compact'),
    ), 'wk-split wk-split--intro'))),
    b_section('forest', 'lg', array(b_head($R['grid']['eyebrow'], $R['grid']['title'], $R['grid']['text']), b_short('[wk_projects type="residential"]')), 'communities'),
    b_section('sand', 'lg', array(b_head($R['available']['eyebrow'], $R['available']['title']), b_short('[wk_projects layout="spots" slugs="' . implode(',', $R['available']['items']) . '"]'))),
);
$res_id = wk_make_page('residential', 'Residential', join_blocks($res_blocks), $R['hero']['text'], wk_media($R['hero']['image'], 'Homes in a Weckwert residential community'), array(
    'wk_hero_eyebrow' => $R['hero']['eyebrow'],
    'wk_hero_stats'   => wk_stats_lines($R['hero']['stats']),
), 1691);
// the page's display title is the big headline from the design
wp_update_post(array('ID' => $res_id, 'post_title' => 'Residential'));
update_post_meta($res_id, 'wk_hero_title', $R['hero']['title']);

/* ----- Commercial ----- */
$C = $S['commercialPage'];
$wendys  = null;
$colonial = null;
foreach ($data['projects'] as $p) {
    if ($p['slug'] === 'wendys') {
        $wendys = $p;
    }
    if ($p['slug'] === 'colonial-square') {
        $colonial = $p;
    }
}
$mosaic = array();
foreach (array(0, 7, 9) as $gi) {
    $g        = $wendys['gallery'][$gi];
    $mosaic[] = b_image(wk_media($g['src'], $g['alt']), $g['alt'], '', array('size' => 'large'));
}
$facts = array();
foreach (array_slice($colonial['facts'], 0, 3) as $f) {
    $facts[] = b_group(array(b_p(h($f['label']), 'wk-feature__label'), b_p(h($f['value']), 'wk-feature__val')));
}
$plat = $colonial['plans'][0];
$com_blocks = array(
    b_section('light', 'lg', array(b_head($C['intro']['eyebrow'], $C['intro']['title'], $C['intro']['text']), b_ledger($C['capabilities'], 3))),
    b_section('forest', 'lg', array(b_head($C['grid']['eyebrow'], $C['grid']['title'], $C['grid']['text']), b_short('[wk_projects type="commercial"]')), 'projects'),
    b_section('sand', 'lg', array(b_group(array(
        b_group(array(
            b_p(h($C['spotlight']['eyebrow']), 'wk-eyebrow'), b_h(2, h($C['spotlight']['title']), 'wk-h2'), b_p(h($C['spotlight']['text'])),
            b_list(array_map('h', $wendys['highlights']), 'wk-checks'),
            b_buttons(array(array('label' => $C['spotlight']['link']['label'], 'url' => home_url('/projects/wendys/'), 'variant' => 'green'))),
        ), 'wk-prose'),
        b_group($mosaic, 'wk-mosaic'),
    ), 'wk-split wk-split--media'))),
    b_section('light', 'lg', array(b_group(array(
        b_group(array(b_image(wk_media($plat['image'], 'Colonial Square plat showing the remaining lots'), 'Colonial Square plat showing the remaining lots', '', array('link' => true))), 'wk-feature__media'),
        b_group(array(
            b_p(h($C['land']['eyebrow']), 'wk-eyebrow'), b_h(2, h($C['land']['title']), 'wk-feature__title'), b_p(h($C['land']['text'])),
            b_group($facts, 'wk-feature__facts'),
            b_buttons(array(array('label' => $C['land']['link']['label'], 'url' => home_url('/projects/colonial-square/'), 'variant' => 'gold'))),
        ), 'wk-feature__panel'),
    ), 'wk-feature'))),
);
$com_id = wk_make_page('commercial', 'Commercial', join_blocks($com_blocks), $C['hero']['text'], wk_media($C['hero']['image'], 'A Wendy’s restaurant built by Weckwert Commercial'), array(
    'wk_hero_eyebrow' => $C['hero']['eyebrow'],
    'wk_hero_stats'   => wk_stats_lines($C['hero']['stats']),
), 1969);

/* ----- About ----- */
$A = $S['aboutPage'];
$intro = array(b_p(h($A['intro']['eyebrow']), 'wk-eyebrow'), b_h(2, h($A['intro']['title']), 'wk-h2'));
foreach ($A['intro']['paragraphs'] as $i => $para) {
    $intro[] = b_p(h($para), $i === 0 ? 'wk-lead' : '');
}
$focus = array();
foreach ($A['focus'] as $f) {
    $focus[] = b_group(array(
        b_h(2, h($f['title']), 'wk-cell__title wk-cell__title--lg'), b_p(h($f['text']), 'wk-cell__text'),
        b_buttons(array(array('label' => $f['link']['label'], 'url' => home_url($f['link']['to'] . '/'), 'variant' => 'text'))),
    ), 'wk-cell wk-cell--focus wk-ic-' . $f['icon']);
}
$timeline = array();
foreach ($A['timeline']['items'] as $t) {
    $timeline[] = b_group(array(b_p(h($t['year']), 'wk-timeline__year'), b_h(3, h($t['title']), 'wk-timeline__title'), b_p(h($t['text']), 'wk-timeline__text')), 'wk-timeline__item');
}
$about_blocks = array(
    b_section('light', 'lg', array(b_group(array(b_group($intro, 'wk-prose'), b_image(wk_media($A['intro']['image'], $A['intro']['imageAlt']), $A['intro']['imageAlt'], 'wk-frame')), 'wk-split wk-split--media'))),
    b_stats($S['stats']),
    b_section('sand', 'lg', array(b_group($focus, 'wk-ledger wk-ledger--2'))),
    b_section('light', 'lg', array(b_head($A['advantages']['eyebrow'], $A['advantages']['title']), b_ledger($S['advantages'], 3))),
    b_section('forest', 'lg', array(b_head($A['timeline']['eyebrow'], $A['timeline']['title']), b_group($timeline, 'wk-timeline')), 'history'),
    b_section('light', 'lg', array(b_head($A['team']['eyebrow'], $A['team']['title'], $A['team']['text']), b_short('[wk_team layout="bios"]')), 'team'),
    b_section('sand', 'lg', array(b_head($A['community']['eyebrow'], $A['community']['title']), b_ledger($A['community']['items'], 3, 'wk-ledger--nonum'))),
);
$about_id = wk_make_page('about', 'About', join_blocks($about_blocks), $A['hero']['text'], wk_media($A['hero']['image'], 'Atrium at The Woodlands of Thomas County'), array(
    'wk_hero_eyebrow' => $A['hero']['eyebrow'],
), 1319);
update_post_meta($about_id, 'wk_hero_title', $A['hero']['title']);

/* ----- Contact ----- */
$K = $S['contactPage'];
$visit = b_group(array(
    b_group(array(
        b_p(h('Headquarters'), 'wk-eyebrow'), b_h(2, h('Visit us in Thomasville.'), 'wk-h2'),
        b_p('[wk_address]', 'wk-visit__address'),
        b_group(array(
            b_p('[wk_phone]', 'wk-visit__line wk-ic-phone'),
            b_p('[wk_email]', 'wk-visit__line wk-ic-mail'),
            b_p(h('At The Woodlands of Thomas County'), 'wk-visit__line wk-ic-building'),
        ), 'wk-visit__list'),
        b_buttons(array(array('label' => 'Get directions', 'url' => $S['brand']['mapsUrl'], 'variant' => 'green', 'arrow' => false))),
    ), 'wk-visit__info'),
    b_short('[wk_map]'),
), 'wk-visit');
$contact_blocks = array(
    b_section('light', 'lg', array(b_short('[wk_contact_form id="brief"]')), 'brief'),
    b_section('sand', 'lg', array(b_head($K['steps']['eyebrow'], $K['steps']['title']), b_ledger($K['steps']['items'], 3))),
    b_section('light', 'lg', array($visit), 'visit'),
    wk_faq_section($S, 'sand'),
);
$contact_id = wk_make_page('contact', 'Contact', join_blocks($contact_blocks), $K['hero']['text'], wk_media($K['hero']['image'], 'Construction cranes'), array(
    'wk_hero_eyebrow' => $K['hero']['eyebrow'],
    'wk_hide_cta'     => '1',
), 16, 'template-contact.php');
update_post_meta($contact_id, 'wk_hero_title', $K['hero']['title']);

/* ---- hero headlines: pages show the design's headline as their title ---- */
foreach (array($res_id => $R['hero']['title'], $com_id => $C['hero']['title'], $about_id => $A['hero']['title'], $contact_id => $K['hero']['title']) as $pid => $headline) {
    update_post_meta($pid, 'wk_hero_title', $headline);
}

/* ----- front page ----- */
update_option('show_on_front', 'page');
update_option('page_on_front', $home_id);
update_option('page_for_posts', 0);

/* ----- menu ----- */
$menu_id = wp_create_nav_menu('Primary');
$items = array(
    array('Home', home_url('/'), 0, ''),
    array('Commercial', '', $com_id, 'wk-projects-commercial'),
    array('Residential', '', $res_id, 'wk-projects-residential'),
    array('About', '', $about_id, ''),
    array('Contact', '', $contact_id, ''),
);
foreach ($items as $i => $it) {
    $args = array('menu-item-title' => $it[0], 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1, 'menu-item-classes' => $it[3]);
    if ($it[2]) {
        $args['menu-item-type']      = 'post_type';
        $args['menu-item-object']    = 'page';
        $args['menu-item-object-id'] = $it[2];
    } else {
        $args['menu-item-type'] = 'custom';
        $args['menu-item-url']  = $it[1];
    }
    wp_update_nav_menu_item($menu_id, 0, $args);
}
$locations            = get_theme_mod('nav_menu_locations', array());
$locations['primary'] = $menu_id;
set_theme_mod('nav_menu_locations', $locations);

/* ----- site icon ----- */
$icon = wk_media('/brand/icon-512.png', 'Weckwert Commercial logo mark');
if ($icon) {
    update_option('site_icon', $icon);
}

/* ----- permalinks ----- */
global $wp_rewrite;
$wp_rewrite->set_permalink_structure('/%postname%/');
$wp_rewrite->flush_rules(false);
flush_rewrite_rules(false);

WP_CLI::success('Seeded: ' . count($data['projects']) . ' projects, ' . count($data['team']) . ' team members, 5 pages, menu, settings.');
