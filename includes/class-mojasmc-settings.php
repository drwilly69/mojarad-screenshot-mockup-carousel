<?php
/**
 * Global plugin settings.
 *
 * @package mojarad-screenshot-mockup-carousel
 */

if (!defined('ABSPATH')) {
    exit;
}

class MOJASMC_Settings
{
    public function __construct()
    {
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    public static function defaults()
    {
        return [
            'arrow_color' => '#ffffff',
            'arrow_background' => 'rgba(15, 23, 42, 0.48)',
            'arrow_background_hover' => 'rgba(15, 23, 42, 0.72)',
            'dot_color' => '#ffffff',
            'active_dot_color' => '#ffffff',
            'scroll_duration' => 16,
            'start_hold' => 4,
            'end_hold' => 6,
            'autoplay' => 'yes',
            'pause_hover' => 'yes',
            'shadow' => 'yes',
            'max_width' => 1280,
            'controls_bottom' => 3.2,
        ];
    }

    public static function get()
    {
        $saved = get_option('mojasmc_settings', []);
        $defaults = self::defaults();

        if (!is_array($saved)) {
            $saved = [];
        }

        return wp_parse_args($saved, $defaults);
    }

    public function add_settings_page()
    {
        add_submenu_page(
            'edit.php?post_type=mojasmc_showcase',
            __('Showcase Settings', 'mojarad-screenshot-mockup-carousel'),
            __('Settings', 'mojarad-screenshot-mockup-carousel'),
            'manage_options',
            'mojasmc-settings',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings()
    {
        register_setting(
            'mojasmc_settings_group',
            'mojasmc_settings',
            [
                'type' => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
                'default' => self::defaults(),
            ]
        );
    }

    public function sanitize($input)
    {
        $defaults = self::defaults();
        $output = [];

        if (!is_array($input)) {
            return $defaults;
        }

        $output['arrow_color'] = $this->sanitize_hex_or_default($input['arrow_color'] ?? '', $defaults['arrow_color']);
        $output['arrow_background'] = $this->sanitize_css_color($input['arrow_background'] ?? '', $defaults['arrow_background']);
        $output['arrow_background_hover'] = $this->sanitize_css_color($input['arrow_background_hover'] ?? '', $defaults['arrow_background_hover']);
        $output['dot_color'] = $this->sanitize_hex_or_default($input['dot_color'] ?? '', $defaults['dot_color']);
        $output['active_dot_color'] = $this->sanitize_hex_or_default($input['active_dot_color'] ?? '', $defaults['active_dot_color']);

        $output['scroll_duration'] = $this->sanitize_number($input['scroll_duration'] ?? '', 3, 90, $defaults['scroll_duration']);
        $output['start_hold'] = $this->sanitize_number($input['start_hold'] ?? '', 0, 40, $defaults['start_hold']);
        $output['end_hold'] = $this->sanitize_number($input['end_hold'] ?? '', 0, 40, $defaults['end_hold']);
        $output['max_width'] = $this->sanitize_number($input['max_width'] ?? '', 320, 2400, $defaults['max_width']);
        $output['controls_bottom'] = $this->sanitize_decimal($input['controls_bottom'] ?? '', 0, 20, $defaults['controls_bottom']);

        $output['autoplay'] = isset($input['autoplay']) && $input['autoplay'] === 'yes' ? 'yes' : 'no';
        $output['pause_hover'] = isset($input['pause_hover']) && $input['pause_hover'] === 'yes' ? 'yes' : 'no';
        $output['shadow'] = isset($input['shadow']) && $input['shadow'] === 'yes' ? 'yes' : 'no';

        return $output;
    }

    private function sanitize_hex_or_default($value, $default)
    {
        $value = sanitize_text_field($value);
        $hex = sanitize_hex_color($value);

        return $hex ? $hex : $default;
    }

    private function sanitize_css_color($value, $default)
    {
        $value = trim(sanitize_text_field($value));

        if (sanitize_hex_color($value)) {
            return sanitize_hex_color($value);
        }

        if (preg_match('/^rgba?\(\s*([0-9]{1,3}\s*,\s*){2}[0-9]{1,3}(\s*,\s*(0|1|0?\.\d+))?\s*\)$/', $value)) {
            return $value;
        }

        return $default;
    }

    private function sanitize_number($value, $min, $max, $default)
    {
        $value = absint($value);

        if ($value < $min || $value > $max) {
            return $default;
        }

        return $value;
    }

    private function sanitize_decimal($value, $min, $max, $default)
    {
        $value = floatval($value);

        if ($value < $min || $value > $max) {
            return $default;
        }

        return $value;
    }

    public function render_settings_page()
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $settings = self::get();
        ?>
        <div class="wrap mojasmc-settings-page">
            <h1><?php echo esc_html__('Showcase Settings', 'mojarad-screenshot-mockup-carousel'); ?></h1>

            <form method="post" action="options.php">
                <?php settings_fields('mojasmc_settings_group'); ?>

                <div class="mojasmc-settings-grid">
                    <div class="mojasmc-settings-card">
                        <h2><?php echo esc_html__('Control Colors', 'mojarad-screenshot-mockup-carousel'); ?></h2>

                        <?php $this->color_field('arrow_color', __('Arrow Color', 'mojarad-screenshot-mockup-carousel'), $settings['arrow_color']); ?>
                        <?php $this->text_field('arrow_background', __('Arrow Background', 'mojarad-screenshot-mockup-carousel'), $settings['arrow_background'], 'Example: #111827 or rgba(15, 23, 42, 0.48)'); ?>
                        <?php $this->text_field('arrow_background_hover', __('Arrow Hover Background', 'mojarad-screenshot-mockup-carousel'), $settings['arrow_background_hover'], 'Example: #000000 or rgba(15, 23, 42, 0.72)'); ?>
                        <?php $this->color_field('dot_color', __('Dot Color', 'mojarad-screenshot-mockup-carousel'), $settings['dot_color']); ?>
                        <?php $this->color_field('active_dot_color', __('Active Dot Color', 'mojarad-screenshot-mockup-carousel'), $settings['active_dot_color']); ?>
                    </div>

                    <div class="mojasmc-settings-card">
                        <h2><?php echo esc_html__('Animation', 'mojarad-screenshot-mockup-carousel'); ?></h2>

                        <?php $this->number_field('scroll_duration', __('Scroll Duration', 'mojarad-screenshot-mockup-carousel'), $settings['scroll_duration'], 3, 90, 'Seconds'); ?>
                        <?php $this->number_field('start_hold', __('Start Hold', 'mojarad-screenshot-mockup-carousel'), $settings['start_hold'], 0, 40, 'Percentage of animation timeline'); ?>
                        <?php $this->number_field('end_hold', __('End Hold', 'mojarad-screenshot-mockup-carousel'), $settings['end_hold'], 0, 40, 'Percentage of animation timeline'); ?>
                        <?php $this->select_field('autoplay', __('Autoplay', 'mojarad-screenshot-mockup-carousel'), $settings['autoplay']); ?>
                        <?php $this->select_field('pause_hover', __('Pause on Hover', 'mojarad-screenshot-mockup-carousel'), $settings['pause_hover']); ?>
                    </div>

                    <div class="mojasmc-settings-card">
                        <h2><?php echo esc_html__('Layout', 'mojarad-screenshot-mockup-carousel'); ?></h2>

                        <?php $this->number_field('max_width', __('Maximum Width', 'mojarad-screenshot-mockup-carousel'), $settings['max_width'], 320, 2400, 'Pixels'); ?>
                        <?php $this->decimal_field('controls_bottom', __('Controls Bottom Position', 'mojarad-screenshot-mockup-carousel'), $settings['controls_bottom'], 0, 20, 'Percent. Higher number moves controls upward.'); ?>
                        <?php $this->select_field('shadow', __('Device Shadow', 'mojarad-screenshot-mockup-carousel'), $settings['shadow']); ?>
                    </div>
                </div>

                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    private function color_field($key, $label, $value)
    {
        ?>
        <div class="mojasmc-setting-field">
            <label for="mojasmc_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <input type="text" id="mojasmc_<?php echo esc_attr($key); ?>" name="mojasmc_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" class="mojasmc-color-field">
        </div>
        <?php
    }

    private function text_field($key, $label, $value, $help = '')
    {
        ?>
        <div class="mojasmc-setting-field">
            <label for="mojasmc_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <input type="text" id="mojasmc_<?php echo esc_attr($key); ?>" name="mojasmc_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" class="regular-text">
            <?php if ($help): ?>
                <p class="description"><?php echo esc_html($help); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    private function number_field($key, $label, $value, $min, $max, $help = '')
    {
        ?>
        <div class="mojasmc-setting-field">
            <label for="mojasmc_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <input type="number" id="mojasmc_<?php echo esc_attr($key); ?>" name="mojasmc_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" min="<?php echo esc_attr($min); ?>" max="<?php echo esc_attr($max); ?>">
            <?php if ($help): ?>
                <p class="description"><?php echo esc_html($help); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    private function decimal_field($key, $label, $value, $min, $max, $help = '')
    {
        ?>
        <div class="mojasmc-setting-field">
            <label for="mojasmc_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <input type="number" step="0.1" id="mojasmc_<?php echo esc_attr($key); ?>" name="mojasmc_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" min="<?php echo esc_attr($min); ?>" max="<?php echo esc_attr($max); ?>">
            <?php if ($help): ?>
                <p class="description"><?php echo esc_html($help); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    private function select_field($key, $label, $value)
    {
        ?>
        <div class="mojasmc-setting-field">
            <label for="mojasmc_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <select id="mojasmc_<?php echo esc_attr($key); ?>" name="mojasmc_settings[<?php echo esc_attr($key); ?>]">
                <option value="yes" <?php selected($value, 'yes'); ?>><?php echo esc_html__('Yes', 'mojarad-screenshot-mockup-carousel'); ?></option>
                <option value="no" <?php selected($value, 'no'); ?>><?php echo esc_html__('No', 'mojarad-screenshot-mockup-carousel'); ?></option>
            </select>
        </div>
        <?php
    }
}