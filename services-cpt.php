<?php
/**
 * Plugin Name: Services Custom Post Type
 * Description: Creates Services CPT for dynamic homepage section
 */

function create_services_cpt() {
    register_post_type('services',
        array(
            'labels' => array(
                'name' => __('Services'),
                'singular_name' => __('Service')
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title','editor','thumbnail'),
        )
    );
}
add_action('init', 'create_services_cpt');
