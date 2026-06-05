<?php
/**
 * Showcase shortcode.
 *
 * @package mojarad-screenshot-mockup-carousel
 */

if (!defined('ABSPATH')) {
    exit;
}

class MOJASMC_Shortcode
{
    private static $instance_count = 0;

    public function __construct()
    {
        add_shortcode('mojasmc_showcase', [$this, 'render']);
    }

    public function render($atts)
    {
        $atts = shortcode_atts(
            [
                'id' => 0,
                'limit' => 0,
            ],
            $atts,
            'mojasmc_showcase'
        );

        $public_id = absint($atts['id']);

        if (!$public_id) {
            return '';
        }

        $post_id = $this->resolve_post_id($public_id);

        if (!$post_id) {
            return '';
        }

        $slides = get_post_meta($post_id, '_mojasmc_slides', true);

        if (!is_array($slides) || empty($slides)) {
            return '';
        }

        $limit = absint($atts['limit']);

        if ($limit > 0) {
            $slides = array_slice($slides, 0, $limit);
        }

        if (empty($slides)) {
            return '';
        }

        wp_enqueue_style('mojasmc-frontend');
        wp_enqueue_script('mojasmc-frontend');

        $settings = MOJASMC_Settings::get();

        self::$instance_count++;

        $uid = 'mojasmc-' . absint($public_id) . '-' . self::$instance_count;

        $style = sprintf(
            '--mojasmc-arrow-color:%1$s;--mojasmc-arrow-bg:%2$s;--mojasmc-arrow-bg-hover:%3$s;--mojasmc-dot-color:%4$s;--mojasmc-active-dot-color:%5$s;--mojasmc-max-width:%6$dpx;--mojasmc-controls-bottom:%7$s%%;',
            esc_attr($settings['arrow_color']),
            esc_attr($settings['arrow_background']),
            esc_attr($settings['arrow_background_hover']),
            esc_attr($settings['dot_color']),
            esc_attr($settings['active_dot_color']),
            absint($settings['max_width']),
            esc_attr($settings['controls_bottom'])
        );

        ob_start();
        ?>
        <section
            id="<?php echo esc_attr($uid); ?>"
            class="mojasmc-showcase mojasmc-is-idle <?php echo $settings['shadow'] === 'yes' ? 'mojasmc-has-shadow' : 'mojasmc-no-shadow'; ?>"
            style="<?php echo esc_attr($style); ?>"
            data-scroll-duration="<?php echo esc_attr(absint($settings['scroll_duration'])); ?>"
            data-start-hold="<?php echo esc_attr(absint($settings['start_hold'])); ?>"
            data-end-hold="<?php echo esc_attr(absint($settings['end_hold'])); ?>"
            data-autoplay="<?php echo esc_attr($settings['autoplay'] === 'yes' ? 'true' : 'false'); ?>"
            data-pause-hover="<?php echo esc_attr($settings['pause_hover'] === 'yes' ? 'true' : 'false'); ?>"
        >
            <div class="mojasmc-inner">
                <div class="mojasmc-stage">
                    <div class="mojasmc-device-combo">
                        <?php foreach ($slides as $index => $slide): ?>
                            <?php
                            $desktop = $this->get_image_data($slide, 'desktop');
                            $mobile = $this->get_image_data($slide, 'mobile');
                            ?>
                            <div class="mojasmc-slide <?php echo $index === 0 ? 'is-active' : ''; ?>" data-slide="<?php echo esc_attr($index); ?>">
                                <div class="mojasmc-screen mojasmc-laptop-screen">
                                    <img
                                        class="mojasmc-scroll-img"
                                        src="<?php echo esc_url($this->transparent_placeholder()); ?>"
                                        data-src="<?php echo esc_url($desktop['url']); ?>"
                                        width="<?php echo esc_attr($desktop['width']); ?>"
                                        height="<?php echo esc_attr($desktop['height']); ?>"
                                        alt=""
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>

                                <div class="mojasmc-screen mojasmc-mobile-screen">
                                    <img
                                        class="mojasmc-scroll-img"
                                        src="<?php echo esc_url($this->transparent_placeholder()); ?>"
                                        data-src="<?php echo esc_url($mobile['url']); ?>"
                                        width="<?php echo esc_attr($mobile['width']); ?>"
                                        height="<?php echo esc_attr($mobile['height']); ?>"
                                        alt=""
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <img class="mojasmc-mockup-overlay" src="<?php echo esc_url(MOJASMC_URL . 'assets/images/mockup-combo.png'); ?>" alt="" loading="eager" decoding="async">
                    </div>

                    <?php if (count($slides) > 1): ?>
                        <div class="mojasmc-controls" aria-label="<?php echo esc_attr__('Showcase controls', 'mojarad-screenshot-mockup-carousel'); ?>">
                            <button type="button" class="mojasmc-btn mojasmc-prev" aria-label="<?php echo esc_attr__('Previous slide', 'mojarad-screenshot-mockup-carousel'); ?>">‹</button>

                            <div class="mojasmc-dots">
                                <?php foreach ($slides as $index => $slide): ?>
                                    <button
                                        type="button"
                                        class="mojasmc-dot <?php echo $index === 0 ? 'is-active' : ''; ?>"
                                        data-index="<?php echo esc_attr($index); ?>"
                                        aria-label="<?php echo esc_attr(sprintf(__('Go to slide %d', 'mojarad-screenshot-mockup-carousel'), $index + 1)); ?>"
                                    ></button>
                                <?php endforeach; ?>
                            </div>

                            <button type="button" class="mojasmc-btn mojasmc-next" aria-label="<?php echo esc_attr__('Next slide', 'mojarad-screenshot-mockup-carousel'); ?>">›</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php

        return ob_get_clean();
    }

    private function get_image_data($slide, $type)
    {
        $id_key = $type . '_id';

        $fallbacks = [
            'desktop' => [
                'url' => MOJASMC_URL . 'assets/images/default-desktop.png',
                'width' => 1440,
                'height' => 2600,
            ],
            'mobile' => [
                'url' => MOJASMC_URL . 'assets/images/default-mobile.png',
                'width' => 430,
                'height' => 2200,
            ],
        ];

        $fallback = $fallbacks[$type];

        if (isset($slide[$id_key]) && absint($slide[$id_key]) > 0) {
            $image = wp_get_attachment_image_src(absint($slide[$id_key]), 'full');

            if (is_array($image) && !empty($image[0])) {
                return [
                    'url' => $image[0],
                    'width' => isset($image[1]) ? absint($image[1]) : $fallback['width'],
                    'height' => isset($image[2]) ? absint($image[2]) : $fallback['height'],
                ];
            }
        }

        if (isset($slide[$type]) && $slide[$type]) {
            return [
                'url' => esc_url_raw($slide[$type]),
                'width' => $fallback['width'],
                'height' => $fallback['height'],
            ];
        }

        return $fallback;
    }

    private function transparent_placeholder()
    {
        return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';
    }

    private function resolve_post_id($public_id)
    {
        $query = new WP_Query(
            [
                'post_type' => 'mojasmc_showcase',
                'post_status' => ['publish', 'draft', 'private'],
                'posts_per_page' => 1,
                'fields' => 'ids',
                'meta_query' => [
                    [
                        'key' => '_mojasmc_public_id',
                        'value' => $public_id,
                        'compare' => '=',
                    ],
                ],
                'no_found_rows' => true,
            ]
        );

        if (!empty($query->posts)) {
            return absint($query->posts[0]);
        }

        if (get_post_type($public_id) === 'mojasmc_showcase') {
            return $public_id;
        }

        return 0;
    }
}