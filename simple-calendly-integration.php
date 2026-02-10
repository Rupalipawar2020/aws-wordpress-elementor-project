<?php
/**
 * Plugin Name: Simple Calendly Integration
 * Description: Add Calendly booking using shortcode [simple_calendly url="https://calendly.com/YOUR_LINK"]
 * Version: 1.0
 * Author: Custom Dev
 */

if (!defined('ABSPATH')) {
    exit;
}

// Enqueue Calendly Script
function sci_enqueue_calendly_script() {
    wp_enqueue_script(
        'calendly-widget',
        'https://assets.calendly.com/assets/external/widget.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'sci_enqueue_calendly_script');

// Shortcode Function
function sci_calendly_shortcode($atts) {

    $atts = shortcode_atts(
        array(
            'url' => 'https://calendly.com/YOUR_LINK'
        ),
        $atts
    );

    ob_start(); ?>

    <div class="sci-calendly-wrapper">
        <div class="calendly-inline-widget"
             data-url="<?php echo esc_url($atts['url']); ?>"
             style="min-width:320px;height:700px;">
        </div>
    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('simple_calendly', 'sci_calendly_shortcode');
