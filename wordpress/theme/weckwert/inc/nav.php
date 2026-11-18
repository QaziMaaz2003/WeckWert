<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Menu items with the CSS class "wk-projects-commercial" or "wk-projects-residential"
 * automatically get every project of that type as a drop-down — add a project and it appears in the menu.
 */
add_filter('wp_nav_menu_objects', function ($items, $args) {
    if (!isset($args->theme_location) || $args->theme_location !== 'primary') {
        return $items;
    }
    $extra = array();
    foreach ($items as $item) {
        foreach (array('commercial', 'residential') as $type) {
            if (in_array('wk-projects-' . $type, (array) $item->classes, true)) {
                $item->classes[] = 'menu-item-has-children';
                $item->wk_type   = $type;
                foreach (wk_get_projects(array('type' => $type)) as $p) {
                    $v                       = new stdClass();
                    $v->ID                   = 900000 + $p->ID;
                    $v->db_id                = $v->ID;
                    $v->menu_item_parent     = $item->ID;
                    $v->object_id            = $p->ID;
                    $v->object               = 'project';
                    $v->type                 = 'post_type';
                    $v->type_label           = 'Project';
                    $v->title                = wk_menu_title($p->ID);
                    $v->url                  = get_permalink($p);
                    $v->target               = '';
                    $v->attr_title           = '';
                    $v->description          = '';
                    $v->xfn                  = '';
                    $v->classes              = array('menu-item', 'wk-menu-project');
                    $v->current              = is_singular('project') && (int) get_queried_object_id() === (int) $p->ID;
                    $v->current_item_ancestor = false;
                    $v->current_item_parent  = false;
                    $extra[]                 = $v;
                    if ($v->current) {
                        $item->current_item_ancestor = true;
                    }
                }
            }
        }
    }
    return array_merge($items, $extra);
}, 20, 2);

/** Menu name for a project: its "navigation title" if set, else its short title. */
function wk_menu_title($post_id) {
    return wk_short_title($post_id);
}

/** Desktop navigation markup (same classes as the design). */
class WK_Walker_Desktop extends Walker_Nav_Menu {
    private $parent_item = null;

    public function start_lvl(&$output, $depth = 0, $args = null) {
        $count = $this->parent_item && isset($this->parent_item->wk_child_total) ? $this->parent_item->wk_child_total : 0;
        $label = $this->parent_item ? (isset($this->parent_item->wk_type) ? 'All ' . $this->parent_item->wk_type . ' projects' : 'All ' . strtolower(wp_strip_all_tags($this->parent_item->title))) : 'View all';
        $url   = $this->parent_item ? $this->parent_item->url : '#';
        $output .= '<div class="wk-dropdown' . ($count > 6 ? ' wk-dropdown--wide' : '') . '"><a class="wk-dropdown__all" href="' . esc_url($url) . '">' . esc_html($label) . ' ' . wk_icon('arrow-right', 15) . '</a><ul>';
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</ul></div>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $has_children = in_array('menu-item-has-children', (array) $item->classes, true);
        $active       = $item->current || $item->current_item_ancestor || $item->current_item_parent;
        if ($depth === 0) {
            if ($has_children) {
                $this->parent_item = $item;
            }
            $output .= '<li class="wk-nav__item' . ($has_children ? ' has-children' : '') . '">';
            $output .= '<a class="wk-nav__link' . ($active ? ' active' : '') . '" href="' . esc_url($item->url) . '"' . ($active ? ' aria-current="page"' : '') . '>' . esc_html($item->title) . ($has_children ? wk_icon('chevron-down', 15, 'wk-nav__caret') : '') . '</a>';
        } else {
            $output .= '<li><a' . ($active ? ' class="active" aria-current="page"' : '') . ' href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

/** Mobile menu markup. */
class WK_Walker_Mobile extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<ul class="wk-mobile__sub" hidden>';
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</ul>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $has_children = in_array('menu-item-has-children', (array) $item->classes, true);
        $active       = $item->current || $item->current_item_ancestor || $item->current_item_parent;
        if ($depth === 0) {
            $output .= '<li class="wk-mobile__item"><div class="wk-mobile__row"><a class="wk-mobile__link' . ($active ? ' active' : '') . '" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
            if ($has_children) {
                $output .= '<button type="button" class="wk-mobile__toggle" aria-expanded="false" aria-label="' . esc_attr('Show ' . $item->title . ' projects') . '">' . wk_icon('chevron-down', 20) . '</button>';
            }
            $output .= '</div>';
        } else {
            $output .= '<li><a' . ($active ? ' class="active"' : '') . ' href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

/** Record how many children each top-level item has (used to widen long drop-downs). */
add_filter('wp_nav_menu_objects', function ($items, $args) {
    if (!isset($args->theme_location) || $args->theme_location !== 'primary') {
        return $items;
    }
    $count = array();
    foreach ($items as $i) {
        $count[$i->menu_item_parent] = isset($count[$i->menu_item_parent]) ? $count[$i->menu_item_parent] + 1 : 1;
    }
    foreach ($items as $i) {
        $i->wk_child_total = isset($count[$i->ID]) ? $count[$i->ID] : 0;
    }
    return $items;
}, 30, 2);

/** Fallback if no menu has been created yet. */
function wk_menu_fallback($mobile = false) {
    $items = array('Home' => home_url('/'));
    foreach (array('commercial' => 'Commercial', 'residential' => 'Residential', 'about' => 'About', 'contact' => 'Contact') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page) {
            $items[$label] = get_permalink($page);
        }
    }
    $out = '<ul class="' . ($mobile ? 'wk-mobile__list' : 'wk-nav__list') . '">';
    foreach ($items as $label => $url) {
        $out .= $mobile
            ? '<li class="wk-mobile__item"><div class="wk-mobile__row"><a class="wk-mobile__link" href="' . esc_url($url) . '">' . esc_html($label) . '</a></div></li>'
            : '<li class="wk-nav__item"><a class="wk-nav__link" href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo $out . '</ul>'; // phpcs:ignore
}
