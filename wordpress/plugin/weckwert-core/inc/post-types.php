<?php
if (!defined('ABSPATH')) {
    exit;
}

function wk_register_post_types() {
    register_post_type('project', array(
        'labels' => array(
            'name'               => 'Projects',
            'singular_name'      => 'Project',
            'add_new'            => 'Add New Project',
            'add_new_item'       => 'Add New Project',
            'edit_item'          => 'Edit Project',
            'view_item'          => 'View Project',
            'all_items'          => 'All Projects',
            'search_items'       => 'Search Projects',
            'not_found'          => 'No projects found.',
            'menu_name'          => 'Projects',
        ),
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-building',
        'menu_position'=> 21,
        'has_archive'  => false,
        'rewrite'      => array('slug' => 'projects', 'with_front' => false),
        'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions'),
    ));

    register_taxonomy('project_type', 'project', array(
        'labels' => array(
            'name'          => 'Project Types',
            'singular_name' => 'Project Type',
            'menu_name'     => 'Project Types',
            'all_items'     => 'All Project Types',
            'edit_item'     => 'Edit Project Type',
            'add_new_item'  => 'Add New Project Type',
        ),
        'public'            => false,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'hierarchical'      => true,
        'rewrite'           => false,
    ));

    register_post_type('team_member', array(
        'labels' => array(
            'name'          => 'Team',
            'singular_name' => 'Team Member',
            'add_new'       => 'Add Team Member',
            'add_new_item'  => 'Add Team Member',
            'edit_item'     => 'Edit Team Member',
            'all_items'     => 'All Team Members',
            'menu_name'     => 'Team',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'rewrite'             => false,
        'exclude_from_search' => true,
        'menu_icon'           => 'dashicons-groups',
        'menu_position'       => 22,
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'),
    ));

    // Every message sent through the Contact form is saved here as well as emailed.
    register_post_type('wk_submission', array(
        'labels' => array(
            'name'          => 'Contact Messages',
            'singular_name' => 'Contact Message',
            'menu_name'     => 'Contact Messages',
            'all_items'     => 'All Messages',
            'edit_item'     => 'View Message',
            'not_found'     => 'No messages yet.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_rest'        => false,
        'rewrite'             => false,
        'exclude_from_search' => true,
        'menu_icon'           => 'dashicons-email-alt',
        'menu_position'       => 23,
        'capability_type'     => 'post',
        'capabilities'        => array('create_posts' => 'do_not_allow'),
        'map_meta_cap'        => true,
        'supports'            => array('title', 'editor'),
    ));

    // Pages can have a short summary (used as the intro text in the page header).
    add_post_type_support('page', 'excerpt');
}
add_action('init', 'wk_register_post_types');

/** The two project types exist from the start. */
add_action('init', function () {
    if (!get_option('wk_terms_created') && taxonomy_exists('project_type')) {
        foreach (array('commercial' => 'Commercial', 'residential' => 'Residential') as $slug => $name) {
            if (!term_exists($slug, 'project_type')) {
                wp_insert_term($name, 'project_type', array('slug' => $slug));
            }
        }
        update_option('wk_terms_created', 1);
    }
}, 20);

/** Contact Messages: read-only list with useful columns. */
add_filter('manage_wk_submission_posts_columns', function ($cols) {
    return array(
        'cb'        => $cols['cb'],
        'title'     => 'From',
        'wk_email'  => 'Email',
        'wk_phone'  => 'Phone',
        'wk_cat'    => 'Project',
        'wk_mail'   => 'Email sent?',
        'date'      => 'Received',
    );
});
add_action('manage_wk_submission_posts_custom_column', function ($col, $post_id) {
    switch ($col) {
        case 'wk_email':
            $e = get_post_meta($post_id, 'wk_email', true);
            echo $e ? '<a href="mailto:' . esc_attr($e) . '">' . esc_html($e) . '</a>' : '—';
            break;
        case 'wk_phone':
            echo esc_html(get_post_meta($post_id, 'wk_phone', true) ?: '—');
            break;
        case 'wk_cat':
            echo esc_html(get_post_meta($post_id, 'wk_category', true) . ' · ' . get_post_meta($post_id, 'wk_scale', true));
            break;
        case 'wk_mail':
            echo get_post_meta($post_id, 'wk_mail_sent', true) === '1' ? '<span style="color:#1a7f37">Yes</span>' : '<strong style="color:#b32d2e">No — check this message</strong>';
            break;
    }
}, 10, 2);

/** Admin list columns for Projects and Team. */
add_filter('manage_project_posts_columns', function ($cols) {
    $new = array();
    foreach ($cols as $k => $v) {
        $new[$k] = $v;
        if ($k === 'title') {
            $new['wk_status'] = 'Status';
            $new['wk_order']  = 'Order';
        }
    }
    return $new;
});
add_action('manage_project_posts_custom_column', function ($col, $post_id) {
    if ($col === 'wk_status') {
        echo esc_html(get_post_meta($post_id, 'wk_status_label', true) ?: '—');
    }
    if ($col === 'wk_order') {
        echo (int) get_post($post_id)->menu_order;
    }
}, 10, 2);
add_filter('manage_team_member_posts_columns', function ($cols) {
    $new = array();
    foreach ($cols as $k => $v) {
        $new[$k] = $v;
        if ($k === 'title') {
            $new['wk_role'] = 'Role';
        }
    }
    return $new;
});
add_action('manage_team_member_posts_custom_column', function ($col, $post_id) {
    if ($col === 'wk_role') {
        echo esc_html(get_post_meta($post_id, 'wk_role', true));
    }
}, 10, 2);

/** Order projects and team in the admin by their Order field. */
add_action('pre_get_posts', function ($q) {
    if (is_admin() && $q->is_main_query() && in_array($q->get('post_type'), array('project', 'team_member'), true) && !$q->get('orderby')) {
        $q->set('orderby', array('menu_order' => 'ASC', 'title' => 'ASC'));
    }
});
