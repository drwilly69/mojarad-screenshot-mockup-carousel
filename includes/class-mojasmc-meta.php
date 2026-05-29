<?php
/**
 * Showcase meta boxes.
 *
 * @package mojarad-screenshot-mockup-carousel
 */

if (!defined('ABSPATH')) {
    exit;
}

class MOJASMC_Meta
{
    public function __construct()
    {
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_mojasmc_showcase', [$this, 'save'], 10, 2);
    }

    public function add_meta_boxes()
    {
        add_meta_box(
            'mojasmc_showcase_slides',
            __('Slides', 'mojarad-screenshot-mockup-carousel'),
            [$this, 'render_slides_box'],
            'mojasmc_showcase',
            'normal',
            'high'
        );

        add_meta_box(
            'mojasmc_showcase_shortcode',
            __('Shortcode', 'mojarad-screenshot-mockup-carousel'),
            [$this, 'render_shortcode_box'],
            'mojasmc_showcase',
            'side',
            'high'
        );
    }

    public function render_shortcode_box($post)
    {
        $public_id = get_post_meta($post->ID, '_mojasmc_public_id', true);

        if ($public_id === '') {
            $public_id = __('Save this showcase to generate an ID.', 'mojarad-screenshot-mockup-carousel');
        } else {
            $public_id = absint($public_id);
        }

        echo '<p><strong>' . esc_html__('Showcase ID:', 'mojarad-screenshot-mockup-carousel') . '</strong></p>';
        echo '<p><code>' . esc_html($public_id) . '</code></p>';

        if (is_numeric($public_id)) {
            echo '<p>' . esc_html__('Use this shortcode:', 'mojarad-screenshot-mockup-carousel') . '</p>';
            echo '<input type="text" readonly value="' . esc_attr('[mojasmc_showcase id="' . absint($public_id) . '"]') . '" style="width:100%;font-family:monospace;" onclick="this.select();">';
        }
    }

    public function render_slides_box($post)
    {
        wp_nonce_field('mojasmc_save_meta', 'mojasmc_nonce');

        $slides = get_post_meta($post->ID, '_mojasmc_slides', true);

        if (!is_array($slides)) {
            $slides = [];
        }
        ?>
        <div class="mojasmc-admin-wrap">
            <div class="mojasmc-admin-intro">
                <p><?php echo esc_html__('Add one desktop screenshot and one mobile screenshot per slide. If one image is missing, the plugin will use the built-in fallback image.', 'mojarad-screenshot-mockup-carousel'); ?></p>
            </div>

            <div class="mojasmc-slides-header">
                <h3><?php echo esc_html__('Slides', 'mojarad-screenshot-mockup-carousel'); ?></h3>
                <button type="button" class="button button-primary" id="mojasmc-add-slide"><?php echo esc_html__('Add Slide', 'mojarad-screenshot-mockup-carousel'); ?></button>
            </div>

            <div id="mojasmc-slides-list">
                <?php foreach ($slides as $index => $slide): ?>
                    <?php $this->render_slide_row($index, $slide); ?>
                <?php endforeach; ?>
            </div>

            <script type="text/template" id="mojasmc-slide-template">
                <?php
                $this->render_slide_row(
                    '__INDEX__',
                    [
                        'desktop' => '',
                        'desktop_id' => '',
                        'mobile' => '',
                        'mobile_id' => '',
                    ]
                );
                ?>
            </script>
        </div>
        <?php
    }

    private function render_slide_row($index, $slide)
    {
        $desktop = isset($slide['desktop']) ? $slide['desktop'] : '';
        $desktop_id = isset($slide['desktop_id']) ? absint($slide['desktop_id']) : 0;
        $mobile = isset($slide['mobile']) ? $slide['mobile'] : '';
        $mobile_id = isset($slide['mobile_id']) ? absint($slide['mobile_id']) : 0;
        ?>
        <div class="mojasmc-slide-row">
            <div class="mojasmc-slide-top">
                <strong class="mojasmc-slide-title"><?php echo esc_html__('Slide', 'mojarad-screenshot-mockup-carousel'); ?></strong>
                <button type="button" class="button-link-delete mojasmc-remove-slide"><?php echo esc_html__('Remove', 'mojarad-screenshot-mockup-carousel'); ?></button>
            </div>

            <div class="mojasmc-slide-grid">
                <div class="mojasmc-upload-box">
                    <label><?php echo esc_html__('Desktop Screenshot', 'mojarad-screenshot-mockup-carousel'); ?></label>
                    <input type="hidden" class="mojasmc-image-id" name="mojasmc_slides[<?php echo esc_attr($index); ?>][desktop_id]" value="<?php echo esc_attr($desktop_id); ?>">
                    <input type="url" class="widefat mojasmc-image-url" name="mojasmc_slides[<?php echo esc_attr($index); ?>][desktop]" value="<?php echo esc_url($desktop); ?>" placeholder="https://example.com/desktop.png">
                    <div class="mojasmc-upload-actions">
                        <button type="button" class="button mojasmc-upload-button"><?php echo esc_html__('Choose Image', 'mojarad-screenshot-mockup-carousel'); ?></button>
                        <button type="button" class="button mojasmc-clear-image"><?php echo esc_html__('Clear', 'mojarad-screenshot-mockup-carousel'); ?></button>
                    </div>
                    <div class="mojasmc-preview">
                        <?php if ($desktop): ?>
                            <img src="<?php echo esc_url($desktop); ?>" alt="">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mojasmc-upload-box">
                    <label><?php echo esc_html__('Mobile Screenshot', 'mojarad-screenshot-mockup-carousel'); ?></label>
                    <input type="hidden" class="mojasmc-image-id" name="mojasmc_slides[<?php echo esc_attr($index); ?>][mobile_id]" value="<?php echo esc_attr($mobile_id); ?>">
                    <input type="url" class="widefat mojasmc-image-url" name="mojasmc_slides[<?php echo esc_attr($index); ?>][mobile]" value="<?php echo esc_url($mobile); ?>" placeholder="https://example.com/mobile.png">
                    <div class="mojasmc-upload-actions">
                        <button type="button" class="button mojasmc-upload-button"><?php echo esc_html__('Choose Image', 'mojarad-screenshot-mockup-carousel'); ?></button>
                        <button type="button" class="button mojasmc-clear-image"><?php echo esc_html__('Clear', 'mojarad-screenshot-mockup-carousel'); ?></button>
                    </div>
                    <div class="mojasmc-preview">
                        <?php if ($mobile): ?>
                            <img src="<?php echo esc_url($mobile); ?>" alt="">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    public function save($post_id, $post)
    {
        if ($post->post_type !== 'mojasmc_showcase') {
            return;
        }

        if (!isset($_POST['mojasmc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mojasmc_nonce'])), 'mojasmc_save_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $slides = [];

        if (isset($_POST['mojasmc_slides']) && is_array($_POST['mojasmc_slides'])) {
            $raw_slides = wp_unslash($_POST['mojasmc_slides']);

            foreach ($raw_slides as $slide) {
                if (!is_array($slide)) {
                    continue;
                }

                $desktop = isset($slide['desktop']) ? esc_url_raw($slide['desktop']) : '';
                $desktop_id = isset($slide['desktop_id']) ? absint($slide['desktop_id']) : 0;
                $mobile = isset($slide['mobile']) ? esc_url_raw($slide['mobile']) : '';
                $mobile_id = isset($slide['mobile_id']) ? absint($slide['mobile_id']) : 0;

                if (!$desktop && !$mobile) {
                    continue;
                }

                $slides[] = [
                    'desktop' => $desktop,
                    'desktop_id' => $desktop_id,
                    'mobile' => $mobile,
                    'mobile_id' => $mobile_id,
                ];
            }
        }

        update_post_meta($post_id, '_mojasmc_slides', $slides);
    }
}