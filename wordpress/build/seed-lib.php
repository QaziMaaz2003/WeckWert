<?php
/**
 * Helpers for seed.php: build WordPress block markup (valid, editable blocks) and import media.
 * Kept PHP 7.4 compatible.
 */
if (!defined('ABSPATH')) {
    exit;
}

/** Escape text for use inside block HTML (only & < > — quotes stay readable). */
function h($s) {
    return htmlspecialchars((string) $s, ENT_NOQUOTES, 'UTF-8');
}

/** One serialized block. $html is the block's saved HTML (inner blocks already included). */
function blk($name, $attrs, $html) {
    $a = $attrs ? ' ' . serialize_block_attributes($attrs) : '';
    return "<!-- wp:$name$a -->\n$html\n<!-- /wp:$name -->";
}

function join_blocks($blocks) {
    return implode("\n\n", array_filter($blocks, 'strlen'));
}

function cls_attr($class) {
    return $class ? ' class="' . esc_attr($class) . '"' : '';
}

/* ---------- text blocks ---------- */
function b_p($html, $class = '') {
    $attrs = $class ? array('className' => $class) : array();
    return blk('paragraph', $attrs, '<p' . cls_attr($class) . '>' . $html . '</p>');
}

function b_h($level, $html, $class = '') {
    $attrs = array();
    if ($level !== 2) {
        $attrs['level'] = $level;
    }
    if ($class) {
        $attrs['className'] = $class;
    }
    $c = trim('wp-block-heading ' . $class);
    return blk('heading', $attrs, "<h$level class=\"" . esc_attr($c) . "\">$html</h$level>");
}

function b_list($items, $class = '') {
    $attrs = $class ? array('className' => $class) : array();
    $li    = array();
    foreach ($items as $it) {
        $li[] = blk('list-item', array(), '<li>' . $it . '</li>');
    }
    return blk('list', $attrs, '<ul class="' . esc_attr(trim('wp-block-list ' . $class)) . '">' . join_blocks($li) . '</ul>');
}

function b_quote($html, $class = '') {
    $attrs = $class ? array('className' => $class) : array();
    return blk('quote', $attrs, '<blockquote class="' . esc_attr(trim('wp-block-quote ' . $class)) . '">' . b_p($html) . '</blockquote>');
}

function b_short($code) {
    return blk('shortcode', array(), $code);
}

/* ---------- containers ---------- */
function b_group($children, $class = '', $opts = array()) {
    $attrs = array();
    $tag   = 'div';
    if (!empty($opts['tag'])) {
        $attrs['tagName'] = $opts['tag'];
        $tag              = $opts['tag'];
    }
    if (!empty($opts['anchor'])) {
        $attrs['anchor'] = $opts['anchor'];
    }
    if ($class) {
        $attrs['className'] = $class;
    }
    $id = !empty($opts['anchor']) ? ' id="' . esc_attr($opts['anchor']) . '"' : '';
    $c  = trim('wp-block-group ' . $class);
    $inner = is_array($children) ? join_blocks($children) : $children;
    return blk('group', $attrs, "<$tag$id class=\"" . esc_attr($c) . "\">$inner</$tag>");
}

/** A full-width coloured band with a centred container: the basic building block of a page. */
function b_section($tone, $size, $children, $anchor = '') {
    return b_group(array(b_group($children, 'wk-container')), "wk-section wk-section--$tone wk-pad--$size", array('tag' => 'section', 'anchor' => $anchor));
}

/** Small heading block: eyebrow + title (+ intro text). */
function b_head($eyebrow, $title, $text = '', $width = 'wide', $align = '') {
    $kids = array();
    if ($eyebrow !== '') {
        $kids[] = b_p(h($eyebrow), 'wk-eyebrow');
    }
    $kids[] = b_h(2, h($title), 'wk-head__title');
    if ($text !== '') {
        $kids[] = b_p(h($text), 'wk-head__text');
    }
    return b_group($kids, 'wk-head wk-head--' . $width . ($align ? ' wk-head--' . $align : ''));
}

/* ---------- buttons ---------- */
function b_buttons($buttons, $class = 'wk-btns') {
    $out = array();
    foreach ($buttons as $b) {
        $variant = isset($b['variant']) ? $b['variant'] : 'green';
        $c       = 'wk-b wk-b--' . $variant . (!isset($b['arrow']) || $b['arrow'] ? ' wk-b--arrow' : '') . (!empty($b['block']) ? ' wk-b--block' : '');
        $out[]   = blk('button', array('className' => $c), '<div class="wp-block-button ' . esc_attr($c) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url($b['url']) . '">' . h($b['label']) . '</a></div>');
    }
    return blk('buttons', array('className' => $class), '<div class="wp-block-buttons ' . esc_attr($class) . '">' . join_blocks($out) . '</div>');
}

/* ---------- images ---------- */
function b_image($id, $alt, $class = '', $opts = array()) {
    if (!$id) {
        return '';
    }
    $size = isset($opts['size']) ? $opts['size'] : 'large';
    $link = !empty($opts['link']);
    $url  = wp_get_attachment_image_url($id, $size) ?: wp_get_attachment_url($id);
    $full = wp_get_attachment_url($id);
    $attrs = array('id' => $id, 'sizeSlug' => $size, 'linkDestination' => $link ? 'media' : 'none');
    if ($class) {
        $attrs['className'] = $class;
    }
    $img = '<img src="' . esc_url($url) . '" alt="' . esc_attr($alt) . '" class="wp-image-' . (int) $id . '"/>';
    if ($link) {
        $img = '<a href="' . esc_url($full) . '">' . $img . '</a>';
    }
    $cap = '';
    if (!empty($opts['caption'])) {
        $cap = '<figcaption class="wp-element-caption">' . h($opts['caption']) . '</figcaption>';
    }
    $c = trim("wp-block-image size-$size " . $class);
    return blk('image', $attrs, '<figure class="' . esc_attr($c) . '">' . $img . $cap . '</figure>');
}

/** Gallery of images that open in the photo viewer when clicked. $items = [[id, alt, caption?], ...] */
function b_gallery($items, $class) {
    $imgs = array();
    foreach ($items as $it) {
        $imgs[] = b_image($it[0], $it[1], '', array('link' => true, 'caption' => isset($it[2]) ? $it[2] : ''));
    }
    $attrs = array('linkTo' => 'media', 'className' => $class);
    return blk('gallery', $attrs, '<figure class="' . esc_attr('wp-block-gallery has-nested-images columns-default is-cropped ' . $class) . '">' . join_blocks($imgs) . '</figure>');
}

/* ---------- accordion ---------- */
function b_details($q, $a, $open = false) {
    $attrs = $open ? array('showContent' => true) : array();
    return blk('details', $attrs, '<details class="wp-block-details"' . ($open ? ' open' : '') . '><summary>' . h($q) . '</summary>' . b_p(h($a)) . '</details>');
}

function b_faq($faqs) {
    $d = array();
    foreach ($faqs as $i => $f) {
        $d[] = b_details($f['q'], $f['a'], $i === 0);
    }
    return b_group($d, 'wk-accordion');
}

/* ---------- design components ---------- */

/** Cards in a ruled grid. $items = [[icon, title, text], ...] */
function b_ledger($items, $cols = 3, $mods = '') {
    $cells = array();
    foreach ($items as $it) {
        $icon    = !empty($it['icon']) ? ' wk-ic-' . $it['icon'] : '';
        $kids    = array(b_h(3, h($it['title']), 'wk-cell__title'), b_p(h($it['text']), 'wk-cell__text'));
        $cells[] = b_group($kids, 'wk-cell' . $icon);
    }
    return b_group($cells, 'wk-ledger wk-ledger--' . $cols . ($mods ? ' ' . $mods : ''));
}

/** The five-figure strip under the home header. */
function b_stats($stats) {
    $items = array();
    foreach ($stats as $s) {
        $items[] = b_group(array(
            b_p(h($s['value'] . (isset($s['suffix']) ? $s['suffix'] : '')), 'wk-stats__value'),
            b_p(h($s['label']), 'wk-stats__label'),
            b_p(h($s['note']), 'wk-stats__note'),
        ), 'wk-stats__item');
    }
    return b_group(array(b_group(array(b_group($items, 'wk-stats__grid')), 'wk-container')), 'wk-stats', array('tag' => 'section'));
}
