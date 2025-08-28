<?php

if (!defined('ABSPATH')) exit;

/**
 * ============================
 * 1. Turbo H&F Builder Admin Menu
 * ============================
 */
add_action('admin_menu', function () {
    add_menu_page(
        __('Turbo H&F Builder', 'header-footer-builder-for-elementor'),
        __('Turbo H&F Builder', 'header-footer-builder-for-elementor'),
        'manage_options',
        'tahefobu_templates',
        function() {
            // Render the templates page content
            echo '<div class="">';
               echo '<h1>' . esc_html__( 'Turbo H&F Builder', 'header-footer-builder-for-elementor' ) . '</h1>';
               echo '<p>' . esc_html__( 'Welcome to Turbo H&F Builder. Here you can manage your header and footer templates.', 'header-footer-builder-for-elementor' ) . '</p>';
            echo '</div>';
        },
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/images/turboFile.svg',
        21
    );
});



/**
 * ==================================
 * 2. Elementor and WC Styling Support
 * ==================================
 */
add_action('elementor/init', function () {
    add_post_type_support('tahefobu_single_template', 'elementor');
});

// Add support for Elementor in WooCommerce product templates
if (class_exists('WooCommerce')) {
add_action('wp_enqueue_scripts', function () {

    if (is_product()) {
        \Elementor\Plugin::instance()->frontend->enqueue_styles();
        if (function_exists('is_woocommerce') && is_woocommerce()) {
            wp_enqueue_style('woocommerce-general');
            wp_enqueue_style('woocommerce-layout');
            wp_enqueue_style('woocommerce-smallscreen');
        }
    }
    
});
}
// Add support for Elementor in WooCommerce product templates
if (class_exists('WooCommerce')) {
add_action('wp_footer', function () {
    if (is_product() && class_exists('\Elementor\Plugin')) {
        \Elementor\Plugin::instance()->frontend->enqueue_scripts();
    }
});
}
// Add support for Elementor in WooCommerce product templates
if (class_exists('WooCommerce')) {
add_action('wp_footer', function () {
    if (is_product() && class_exists('\Elementor\Plugin')) {
        \Elementor\Plugin::instance()->frontend->enqueue_scripts();
    }
});
}
// Add support for Elementor in WooCommerce product templates
if (class_exists('WooCommerce')) {
add_action('wp_footer', function () {
    if (is_product() && class_exists('\Elementor\Plugin')) {
        \Elementor\Plugin::instance()->frontend->enqueue_scripts();
    }
});
}
add_filter('elementor/frontend/print_css', '__return_true');