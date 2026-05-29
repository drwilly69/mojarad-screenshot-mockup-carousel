<?php
/**
 * Asset loading.
 *
 * @package mojarad-screenshot-mockup-carousel
 */

if (!defined('ABSPATH')) {
    exit;
}

class MOJASMC_Assets
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'frontend']);
        add_action('admin_enqueue_scripts', [$this, 'admin']);
    }

    public function frontend()
    {
        wp_register_style(
            'mojasmc-frontend',
            MOJASMC_URL . 'assets/css/frontend.css',
            [],
            MOJASMC_VERSION
        );

        wp_register_script(
            'mojasmc-frontend',
            MOJASMC_URL . 'assets/js/frontend.js',
            [],
            MOJASMC_VERSION,
            true
        );
    }

    public function admin($hook)
    {
        $screen = get_current_screen();

        $is_showcase_screen = $screen && isset($screen->post_type) && $screen->post_type === 'mojasmc_showcase';
        $is_settings_page = $screen && $screen->id === 'mojasmc_showcase_page_mojasmc-settings';

        if (!$is_showcase_screen && !$is_settings_page) {
            return;
        }

        wp_enqueue_style(
            'mojasmc-admin',
            MOJASMC_URL . 'assets/css/admin.css',
            [],
            MOJASMC_VERSION
        );

        if ($is_settings_page) {
            wp_enqueue_style('wp-color-picker');
        }

        wp_enqueue_media();

        wp_enqueue_script(
            'mojasmc-admin',
            MOJASMC_URL . 'assets/js/admin.js',
            ['jquery', 'jquery-ui-sortable', 'wp-color-picker'],
            MOJASMC_VERSION,
            true
        );

        wp_localize_script(
            'mojasmc-admin',
            'mojasmcAdmin',
            [
                'chooseImage' => __('Choose Image', 'mojarad-screenshot-mockup-carousel'),
                'useImage' => __('Use this image', 'mojarad-screenshot-mockup-carousel'),
                'removeSlide' => __('Remove this slide?', 'mojarad-screenshot-mockup-carousel'),
            ]
        );
    }
}