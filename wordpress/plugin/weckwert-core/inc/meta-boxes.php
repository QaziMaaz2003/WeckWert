<?php
if (!defined('ABSPATH')) {
    exit;
}

/** Simple custom fields (no extra plugin needed). */
function wk_meta_fields($post_type) {
    $fields = array(
        'project' => array(
            'wk_short_title'   => array('Short title (cards & menus)', 'text', 'Optional. Example: “The Palms” instead of “The Palms Townhomes”. Leave empty to use the title.'),
            'wk_category'      => array('Category', 'text', 'Example: 55+ Townhome Community'),
            'wk_location'      => array('Location', 'text', 'Example: Thomasville, Georgia'),
            'wk_years'         => array('Years', 'text', 'Example: 2004 – 2005'),
            'wk_status_label'  => array('Status label', 'text', 'Example: Sold out · Only 1 lot remaining · Current project'),
            'wk_status_tone'   => array('Status colour', 'select', ''),
            'wk_card_stat'     => array('Card highlight', 'text', 'Short line at the bottom of the project card. Example: 82 homes'),
            'wk_home_order'    => array('Home page order', 'number', 'Projects with a number appear first in “Selected work” on the home page (1 = first). Leave empty to show after those.'),
            'wk_plain_hero'    => array('Plain page header', 'checkbox', 'Tick to use a plain green header instead of the featured photo (useful for small or low-quality photos).'),
        ),
        'team_member' => array(
            'wk_role'     => array('Role / job title', 'text', 'Example: President & CEO'),
            'wk_known_as' => array('Goes by (optional)', 'text', 'Example: Karl'),
        ),
        'page' => array(
            'wk_hero_eyebrow'   => array('Small heading above the title', 'text', 'Example: Residential development'),
            'wk_hero_stats'     => array('Header facts strip', 'textarea', 'Up to 3 lines, written as  Label | Value  (example: Communities | 11). Leave empty for none.'),
            'wk_hero_plain'     => array('Plain green header (no photo)', 'checkbox', ''),
            'wk_hide_cta'       => array('Hide the green call-to-action band at the bottom of this page', 'checkbox', ''),
            'wk_hero_title'     => array('Big headline in the page header', 'textarea', 'Optional. The large text in the page header. Leave empty to use the page title.'),
            'wk_hero_btn1_label'=> array('HOME PAGE ONLY — first button text', 'text', ''),
            'wk_hero_btn1_url'  => array('HOME PAGE ONLY — first button link', 'text', 'Example: #work or /contact/'),
            'wk_hero_btn2_label'=> array('HOME PAGE ONLY — second button text', 'text', ''),
            'wk_hero_btn2_url'  => array('HOME PAGE ONLY — second button link', 'text', ''),
            'wk_now_label'      => array('HOME PAGE ONLY — “Now developing” label', 'text', ''),
            'wk_now_text'       => array('HOME PAGE ONLY — “Now developing” text', 'textarea', ''),
        ),
    );
    return isset($fields[$post_type]) ? $fields[$post_type] : array();
}

add_action('add_meta_boxes', function () {
    add_meta_box('wk_project_box', 'Project details', 'wk_render_meta_box', 'project', 'normal', 'high');
    add_meta_box('wk_team_box', 'Team member details', 'wk_render_meta_box', 'team_member', 'normal', 'high');
    add_meta_box('wk_page_box', 'Page header options', 'wk_render_meta_box', 'page', 'normal', 'high');
    add_meta_box('wk_submission_box', 'Message details', 'wk_render_submission_box', 'wk_submission', 'normal', 'high');
});

function wk_render_meta_box($post) {
    wp_nonce_field('wk_save_meta', 'wk_meta_nonce');
    $fields = wk_meta_fields($post->post_type);
    if ($post->post_type === 'page') {
        echo '<p class="description">The page <strong>title</strong> is the big heading, the <strong>Excerpt</strong> box is the intro text under it, and the <strong>Featured image</strong> is the header photo.</p>';
    }
    echo '<table class="form-table" role="presentation">';
    foreach ($fields as $key => $def) {
        $val = get_post_meta($post->ID, $key, true);
        echo '<tr><th scope="row"><label for="' . esc_attr($key) . '">' . esc_html($def[0]) . '</label></th><td>';
        switch ($def[1]) {
            case 'textarea':
                echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="3" class="large-text">' . esc_textarea($val) . '</textarea>';
                break;
            case 'checkbox':
                echo '<label><input type="checkbox" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="1" ' . checked($val, '1', false) . '> Yes</label>';
                break;
            case 'select':
                $opts = array('' => 'Default', 'sold' => 'Sold / completed (dark)', 'available' => 'Available (gold)', 'current' => 'Current project (white)', 'complete' => 'Finished (grey)');
                echo '<select id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">';
                foreach ($opts as $v => $label) {
                    echo '<option value="' . esc_attr($v) . '" ' . selected($val, $v, false) . '>' . esc_html($label) . '</option>';
                }
                echo '</select>';
                break;
            case 'number':
                echo '<input type="number" min="1" step="1" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" style="width:7em">';
                break;
            default:
                echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" class="large-text">';
        }
        if ($def[2]) {
            echo '<p class="description">' . esc_html($def[2]) . '</p>';
        }
        echo '</td></tr>';
    }
    echo '</table>';
    if ($post->post_type === 'project') {
        echo '<p class="description"><strong>Tip:</strong> choose <em>Commercial</em> or <em>Residential</em> in the “Project Types” box, set a <em>Featured image</em> (the card and page header photo) and write a one-sentence summary in the <em>Excerpt</em> box. Use the “Order” number (Page Attributes) to arrange projects on the Commercial / Residential pages.</p>';
    }
}

add_action('save_post', function ($post_id) {
    if (!isset($_POST['wk_meta_nonce']) || !wp_verify_nonce($_POST['wk_meta_nonce'], 'wk_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    $type = get_post_type($post_id);
    foreach (wk_meta_fields($type) as $key => $def) {
        if ($def[1] === 'checkbox') {
            update_post_meta($post_id, $key, isset($_POST[$key]) ? '1' : '');
            continue;
        }
        $raw = isset($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
        $val = $def[1] === 'textarea' ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
        if ($def[1] === 'number') {
            $val = $val === '' ? '' : (string) max(1, (int) $val);
        }
        if ($val === '') {
            delete_post_meta($post_id, $key);
        } else {
            update_post_meta($post_id, $key, $val);
        }
    }
});

function wk_render_submission_box($post) {
    $rows = array(
        'Name'          => get_post_meta($post->ID, 'wk_name', true),
        'Email'         => get_post_meta($post->ID, 'wk_email', true),
        'Phone'         => get_post_meta($post->ID, 'wk_phone', true),
        'Project'       => get_post_meta($post->ID, 'wk_category', true),
        'Scale'         => get_post_meta($post->ID, 'wk_scale', true),
        'Timeline'      => get_post_meta($post->ID, 'wk_timeline', true),
        'Sent from'     => get_post_meta($post->ID, 'wk_page', true),
        'Email sent to' => get_post_meta($post->ID, 'wk_mail_to', true),
        'Email status'  => get_post_meta($post->ID, 'wk_mail_sent', true) === '1' ? 'Sent' : 'NOT sent — please follow up manually',
    );
    echo '<table class="widefat striped"><tbody>';
    foreach ($rows as $k => $v) {
        echo '<tr><th style="width:12em">' . esc_html($k) . '</th><td>' . esc_html($v) . '</td></tr>';
    }
    echo '</tbody></table><p class="description">The message text is in the editor above.</p>';
}

/** Keep the project "short title" handy. */
function wk_short_title($post_id) {
    $s = get_post_meta($post_id, 'wk_short_title', true);
    return $s !== '' ? $s : get_the_title($post_id);
}
