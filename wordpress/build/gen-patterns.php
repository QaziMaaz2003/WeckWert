<?php
/**
 * Writes the theme's block patterns (wordpress/theme/weckwert/patterns/*.php).
 * Patterns appear in the editor under Inserter > Patterns > "Weckwert sections".
 *
 *   WK_ROOT=<project folder> wp eval-file wordpress/build/gen-patterns.php
 */
if (!defined('ABSPATH')) {
    exit;
}
$ROOT = rtrim(getenv('WK_ROOT') ?: getcwd(), '/\\');
require_once __DIR__ . '/seed-lib.php';

$dir = $ROOT . '/wordpress/theme/weckwert/patterns';
$GLOBALS['WK_PATTERN_DIR'] = $dir; // wp eval-file runs this inside a function: share explicitly
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}
foreach (glob($dir . '/*.php') as $old) {
    unlink($old);
}

/** An image block with no picture chosen yet (the editor shows an "Upload / Media Library" prompt). */
function ph_image($class = '') {
    $c = trim('wp-block-image ' . $class);
    return blk('image', $class ? array('className' => $class) : array(), '<figure class="' . esc_attr($c) . '"><img alt=""/></figure>');
}

function write_pattern($file, $title, $slug, $desc, $keywords, $markup) {
    $dir = $GLOBALS['WK_PATTERN_DIR'];
    $markup = str_replace('http://CONTACT/', '<?php echo esc_url( home_url( \'/contact/\' ) ); ?>', $markup);
    $head = "<?php\n/**\n * Title: $title\n * Slug: weckwert/$slug\n * Description: $desc\n * Categories: weckwert\n * Keywords: $keywords\n * Viewport Width: 1280\n */\n?>\n";
    file_put_contents($dir . '/' . $file . '.php', $head . $markup . "\n");
    WP_CLI::log("  pattern: $title");
}

/* 1 — heading with small label and intro */
write_pattern('section-heading', 'Weckwert — section heading', 'section-heading', 'A small label, a large title and a short intro.', 'heading, title, intro',
    b_section('light', 'md', array(b_head('Small label', 'Your section title goes here.', 'One or two sentences introducing this section.'))));

/* 2 — text beside a photo */
write_pattern('text-and-photo', 'Weckwert — text beside a photo', 'text-and-photo', 'A heading and paragraphs on the left, a framed photo on the right.', 'text, photo, image, about, split',
    b_section('light', 'lg', array(b_group(array(
        b_group(array(
            b_p('Small label', 'wk-eyebrow'),
            b_h(2, 'Your heading goes here.', 'wk-h2'),
            b_p('Write your opening paragraph here. This first paragraph is shown slightly larger.', 'wk-lead'),
            b_p('Add more paragraphs as needed.'),
            b_buttons(array(array('label' => 'Contact us', 'url' => 'http://CONTACT/', 'variant' => 'green'))),
        ), 'wk-prose'),
        ph_image('wk-frame'),
    ), 'wk-split wk-split--media'))));

/* 3 — photo gallery */
write_pattern('photo-gallery', 'Weckwert — photo gallery', 'photo-gallery', 'A heading and a grid of photos that open larger when clicked. Click "Upload" or "Media Library" to add photos.', 'photos, gallery, images, grid',
    b_section('sand', 'lg', array(
        b_head('Photo gallery', 'Photos of this project.', 'Select any photo to view it larger.'),
        blk('gallery', array('linkTo' => 'media', 'className' => 'wk-gallery wk-gallery--3'), '<figure class="wp-block-gallery has-nested-images columns-default is-cropped wk-gallery wk-gallery--3"></figure>'),
    )));

/* 4 — three cards with icons */
write_pattern('cards', 'Weckwert — three cards with icons', 'cards', 'Three ruled cards, each with an icon, an automatic number, a title and text. Change an icon by editing the block\'s "Additional CSS class" (for example wk-ic-home, wk-ic-key, wk-ic-hammer).', 'cards, icons, services, features',
    b_section('light', 'lg', array(
        b_head('Small label', 'A heading for these cards.'),
        b_ledger(array(
            array('icon' => 'hard-hat', 'title' => 'First card', 'text' => 'Describe the first point in a sentence or two.'),
            array('icon' => 'home', 'title' => 'Second card', 'text' => 'Describe the second point in a sentence or two.'),
            array('icon' => 'key', 'title' => 'Third card', 'text' => 'Describe the third point in a sentence or two.'),
        ), 3),
    )));

/* 5 — questions and answers */
write_pattern('faq', 'Weckwert — questions and answers', 'faq', 'A heading on the left and click-to-open questions on the right.', 'faq, questions, accordion',
    b_section('sand', 'lg', array(b_group(array(
        b_head('Questions, answered', 'A heading for your questions.', 'A sentence introducing the questions.', 'narrow'),
        b_faq(array(
            array('q' => 'First question?', 'a' => 'Write the answer here.'),
            array('q' => 'Second question?', 'a' => 'Write the answer here.'),
            array('q' => 'Third question?', 'a' => 'Write the answer here.'),
        )),
    ), 'wk-split wk-split--faq'))));

/* 6 — call to action band */
write_pattern('call-to-action', 'Weckwert — green call-to-action band', 'call-to-action', 'A dark green band with a headline and a gold button.', 'cta, call to action, button, banner',
    b_section('green', 'lg', array(
        b_head('Ready to start?', 'A short, confident headline.', 'One sentence about the next step.', 'wide'),
        b_buttons(array(array('label' => 'Start a project', 'url' => 'http://CONTACT/', 'variant' => 'gold'))),
    )));

/* 7 — a complete starter for a NEW PROJECT page */
write_pattern('project-starter', 'Weckwert — new project page starter', 'project-starter', 'The standard layout for a project page: facts strip, overview with highlights, and a photo gallery. Use it when adding a new project (Projects > Add New Project).', 'project, page, starter, facts, overview, gallery',
    join_blocks(array(
        b_group(array(b_group(array(b_group(array(
            b_group(array(b_p('Type', 'wk-facts__label'), b_p('Office building', 'wk-facts__value')), 'wk-facts__item'),
            b_group(array(b_p('Location', 'wk-facts__label'), b_p('Thomasville, GA', 'wk-facts__value')), 'wk-facts__item'),
            b_group(array(b_p('Size', 'wk-facts__label'), b_p('10,000 sq ft', 'wk-facts__value')), 'wk-facts__item'),
            b_group(array(b_p('Built', 'wk-facts__label'), b_p('2025', 'wk-facts__value')), 'wk-facts__item'),
        ), 'wk-facts__grid wk-facts__grid--4')), 'wk-container')), 'wk-facts', array('tag' => 'section')),
        b_section('light', 'lg', array(b_group(array(
            b_group(array(
                b_p('Overview', 'wk-eyebrow'),
                b_h(2, 'About this project.', 'wk-h2'),
                b_p('Write a one-paragraph summary of the project. This first paragraph is shown slightly larger.', 'wk-lead'),
                b_p('Add more detail: what was built, for whom, and anything notable about the site or schedule.'),
            ), 'wk-prose'),
            b_group(array(b_group(array(
                b_p('Highlights', 'wk-aside__label'),
                b_list(array('First highlight', 'Second highlight', 'Third highlight'), 'wk-aside__list'),
                b_buttons(array(array('label' => 'Discuss a similar project', 'url' => 'http://CONTACT/', 'variant' => 'gold', 'block' => true))),
                b_p('[wk_phone]', 'wk-aside__phone'),
            ), 'wk-aside__panel')), 'wk-aside'),
        ), 'wk-overview'))),
        b_section('sand', 'lg', array(
            b_head('Photo gallery', 'The project in pictures.', 'Select any photo to view it larger.'),
            blk('gallery', array('linkTo' => 'media', 'className' => 'wk-gallery wk-gallery--3'), '<figure class="wp-block-gallery has-nested-images columns-default is-cropped wk-gallery wk-gallery--3"></figure>'),
        )),
    )));

WP_CLI::success('Patterns written to ' . $dir);
