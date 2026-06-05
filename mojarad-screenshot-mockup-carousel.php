<?php
/**
 * Plugin Name: Mojarad Screenshot Mockup Carousel
 * Description: Display long website screenshots inside responsive desktop and mobile mockups with smooth synchronized scrolling and carousel transitions.
 * Version: 1.1.0
 * Author: Alireza Mojarad
 * Author URI: https://mojarad.ir
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: mojarad-screenshot-mockup-carousel
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MOJASMC_VERSION', '1.1.0');
define('MOJASMC_FILE', __FILE__);
define('MOJASMC_PATH', plugin_dir_path(__FILE__));
define('MOJASMC_URL', plugin_dir_url(__FILE__));
define('MOJASMC_BASENAME', plugin_basename(__FILE__));

require_once MOJASMC_PATH . 'includes/class-mojasmc-cpt.php';
require_once MOJASMC_PATH . 'includes/class-mojasmc-meta.php';
require_once MOJASMC_PATH . 'includes/class-mojasmc-settings.php';
require_once MOJASMC_PATH . 'includes/class-mojasmc-assets.php';
require_once MOJASMC_PATH . 'includes/class-mojasmc-shortcode.php';

final class MOJASMC_Plugin
{
    private static $instance = null;

    public static function instance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        add_action('plugins_loaded', [$this, 'load_textdomain']);

        new MOJASMC_CPT();
        new MOJASMC_Meta();
        new MOJASMC_Settings();
        new MOJASMC_Assets();
        new MOJASMC_Shortcode();

        register_activation_hook(MOJASMC_FILE, [$this, 'activate']);
        register_deactivation_hook(MOJASMC_FILE, [$this, 'deactivate']);
    }

    public function load_textdomain()
    {
        load_plugin_textdomain(
            'mojarad-screenshot-mockup-carousel',
            false,
            dirname(MOJASMC_BASENAME) . '/languages'
        );
    }

    public function activate()
    {
        (new MOJASMC_CPT())->register();

        if (get_option('mojasmc_next_public_id') === false) {
            add_option('mojasmc_next_public_id', 1);
        }

        if (get_option('mojasmc_settings') === false) {
            add_option('mojasmc_settings', MOJASMC_Settings::defaults());
        }

        flush_rewrite_rules();
    }

    public function deactivate()
    {
        flush_rewrite_rules();
    }
}

MOJASMC_Plugin::instance();