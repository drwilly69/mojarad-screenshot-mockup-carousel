<?php
/**
 * Showcase custom post type.
 *
 * @package mojarad-screenshot-mockup-carousel
 */

if (!defined('ABSPATH')) {
    exit;
}

class MOJASMC_CPT
{
    public function __construct()
    {
        add_action('init', [$this, 'register']);
        add_action('save_post_mojasmc_showcase', [$this, 'assign_public_id'], 20, 2);
        add_filter('manage_mojasmc_showcase_posts_columns', [$this, 'columns']);
        add_action('manage_mojasmc_showcase_posts_custom_column', [$this, 'column_content'], 10, 2);
        add_filter('post_row_actions', [$this, 'row_actions'], 10, 2);
    }

    public function register()
    {
        $labels = [
            'name' => __('Showcases', 'mojarad-screenshot-mockup-carousel'),
            'singular_name' => __('Showcase', 'mojarad-screenshot-mockup-carousel'),
            'menu_name' => __('Showcase', 'mojarad-screenshot-mockup-carousel'),
            'name_admin_bar' => __('Showcase', 'mojarad-screenshot-mockup-carousel'),
            'add_new' => __('Add New', 'mojarad-screenshot-mockup-carousel'),
            'add_new_item' => __('Add New Showcase', 'mojarad-screenshot-mockup-carousel'),
            'edit_item' => __('Edit Showcase', 'mojarad-screenshot-mockup-carousel'),
            'new_item' => __('New Showcase', 'mojarad-screenshot-mockup-carousel'),
            'view_item' => __('View Showcase', 'mojarad-screenshot-mockup-carousel'),
            'search_items' => __('Search Showcases', 'mojarad-screenshot-mockup-carousel'),
            'not_found' => __('No showcases found', 'mojarad-screenshot-mockup-carousel'),
            'not_found_in_trash' => __('No showcases found in Trash', 'mojarad-screenshot-mockup-carousel'),
            'all_items' => __('All Showcases', 'mojarad-screenshot-mockup-carousel'),
        ];

        register_post_type(
            'mojasmc_showcase',
            [
                'labels' => $labels,
                'public' => false,
                'show_ui' => true,
                'show_in_menu' => true,
                'menu_icon' => 'dashicons-format-gallery',
                'supports' => ['title'],
                'has_archive' => false,
                'rewrite' => false,
                'show_in_rest' => false,
                'capability_type' => 'post',
            ]
        );
    }

    public function assign_public_id($post_id, $post)
    {
        if ($post->post_type !== 'mojasmc_showcase') {
            return;
        }

        if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
            return;
        }

        $existing = get_post_meta($post_id, '_mojasmc_public_id', true);

        if ($existing !== '') {
            return;
        }

        $next_id = absint(get_option('mojasmc_next_public_id', 1));

        if ($next_id < 1) {
            $next_id = 1;
        }

        update_post_meta($post_id, '_mojasmc_public_id', $next_id);
        update_option('mojasmc_next_public_id', $next_id + 1, false);
    }

    public function columns($columns)
    {
        return [
            'cb' => isset($columns['cb']) ? $columns['cb'] : '',
            'title' => __('Title', 'mojarad-screenshot-mockup-carousel'),
            'showcase_id' => __('Showcase ID', 'mojarad-screenshot-mockup-carousel'),
            'shortcode' => __('Shortcode', 'mojarad-screenshot-mockup-carousel'),
            'slides' => __('Slides', 'mojarad-screenshot-mockup-carousel'),
            'date' => isset($columns['date']) ? $columns['date'] : '',
        ];
    }

    public function column_content($column, $post_id)
    {
        if ($column === 'showcase_id') {
            echo esc_html($this->get_public_id($post_id));
        }

        if ($column === 'shortcode') {
            echo '<input type="text" class="mojasmc-shortcode-copy" readonly value="' . esc_attr('[mojasmc_showcase id="' . $this->get_public_id($post_id) . '"]') . '" onclick="this.select();" />';
        }

        if ($column === 'slides') {
            $slides = get_post_meta($post_id, '_mojasmc_slides', true);
            echo is_array($slides) ? esc_html(count($slides)) : '0';
        }
    }

    public function row_actions($actions, $post)
    {
        if ($post->post_type !== 'mojasmc_showcase') {
            return $actions;
        }

        $actions['mojasmc_shortcode'] = '<span class="mojasmc-row-shortcode">' . esc_html('[mojasmc_showcase id="' . $this->get_public_id($post->ID) . '"]') . '</span>';

        return $actions;
    }

    private function get_public_id($post_id)
    {
        $public_id = get_post_meta($post_id, '_mojasmc_public_id', true);

        if ($public_id === '') {
            return $post_id;
        }

        return absint($public_id);
    }
}