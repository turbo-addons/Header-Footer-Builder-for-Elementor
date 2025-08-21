<?php
if (!defined('ABSPATH')) exit;

/**
 * 1. Detect matching Turbo Footer early and remove theme footers
 */
add_action('template_redirect', function () {

    if ( is_admin() || wp_doing_ajax() ) return;
    // Avoid output while editing or previewing our CPTs in Elementor
    if ( is_singular('trad_header_template') || is_singular('trad_footer_template') ) return;
    if ( isset($_GET['elementor-preview']) ) return;

    $footers = get_posts([
        'post_type' => 'trad_footer_template',
        'post_status' => 'publish',
        'numberposts' => -1,
    ]);

    if (empty($footers)) return;

    $current_page_id = get_queried_object_id();
    $matched_footer = null;

    foreach ($footers as $footer) {
        $include = get_post_meta($footer->ID, '_trad_include_pages', true) ?: [];
        $exclude = get_post_meta($footer->ID, '_trad_exclude_pages', true) ?: [];
        $targets = get_post_meta($footer->ID, '_trad_display_targets', true) ?: [];

        // Skip if this footer is excluded
        if (in_array($current_page_id, $exclude)) {
            continue;
        }

        // 1. Group matching logic
        if (in_array('all_pages', $targets) && is_page()) {
            $matched_footer = $footer->ID;
            break;
        }

        if (in_array('all_posts', $targets) && is_singular('post')) {
            $matched_footer = $footer->ID;
            break;
        }

        if (in_array('entire_site', $targets)) {
            $matched_footer = $footer->ID;
            break;
        }

        // 2. Specific include pages
        if (!empty($include) && in_array($current_page_id, $include)) {
            $matched_footer = $footer->ID;
            break;
        }
    }

    if ($matched_footer) {
        $GLOBALS['turbo_footer_template_id'] = $matched_footer;
        $GLOBALS['turbo_footer_rendered'] = true;

        // Remove theme footers
        remove_all_actions('astra_footer');
        remove_action('generate_footer', 'generate_construct_footer');
        remove_action('storefront_footer', 'storefront_credit', 20);
        remove_all_actions('ocean_footer');
        remove_all_actions('hello_elementor_footer');
        remove_all_actions('neve_footer');
    }
});


/**
 * 2. Render the Turbo Addons footer
 */
add_action('wp_footer', function () {
    if (!empty($GLOBALS['turbo_footer_template_id'])) {
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($GLOBALS['turbo_footer_template_id']);
        if (!empty($content)) {
            echo '<div class="turbo-footer-template">';
            //ignore sanitization BECAUSE the content come from Elementor and elementor already sanitized / and there is no options to create header using this plugin without elementor
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            echo ( $content );
            echo '</div>';
        }
    }
});

/**
 * 3. CSS Fallback to hide default footer markup if needed
 */
add_action('wp_head', function () {
    if (!empty($GLOBALS['turbo_footer_rendered'])) {
        echo '<style>
            footer, .site-footer, #colophon, .footer, .footer-bottom, .footer-wrap,
            .elementor-location-footer, .ast-footer-copyright,
            .ast-footer-overlay, .generatepress-footer, .storefront-footer,
            .footer-widgets, .main-footer, #footer, .theme-footer {
                display: none !important;
            }
        </style>';
    }
});