<?php
if (!defined('ABSPATH')) exit;

add_action('wp_body_open', function () {
    if (is_admin() || wp_doing_ajax()) return;

    // Avoid output while editing or previewing our CPTs in Elementor
        if ( is_singular('tahefobu_header') || is_singular('tahefobu_footer') ) return;
        if ( isset( $_GET['elementor-preview'] ) ) {
            $preview_id = absint( wp_unslash( $_GET['elementor-preview'] ) );
            if ( $preview_id ) {
                return;
            }
        }

    require_once plugin_dir_path(__FILE__) . 'turbo-header-template.php';

    if (!function_exists('tahefobu_get_matching_header_template_id')) return;

    $header_template_id = tahefobu_get_matching_header_template_id();

    if (
        $header_template_id &&
        class_exists('\Elementor\Plugin') &&
        get_post_type($header_template_id) === 'tahefobu_header'
    ) {
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($header_template_id);

        if (!empty($content)) {
             $classes = ['turbo-header-template'];

            $is_sticky = get_post_meta($header_template_id, '_tahefobu_is_sticky', true);
            $has_animation = get_post_meta($header_template_id, '_tahefobu_has_animation', true);

            // Debug output
            if (current_user_can('administrator')) {
                echo '<!-- Turbo Header Debug: Template ID: ' . esc_html( $header_template_id ) . ', Sticky: ' . esc_html( $is_sticky ? 'yes' : 'no' ) . ', Animation: ' . esc_html( $has_animation ? 'yes' : 'no' ) . ' -->';
            }

            if (!empty($is_sticky)) {
                $classes[] = 'ta-sticky-header';
            }

            if (!empty($has_animation)) {
                $classes[] = 'ta-header-scroll-animation';
            }

            if ( did_action( 'elementor/loaded' ) ) {
                $frontend = \Elementor\Plugin::instance()->frontend;
                $frontend->enqueue_styles();
                $frontend->enqueue_scripts();
            }

     
            $sticky_attr = ! empty( $is_sticky ) ? '1' : '0';
            $anim_attr   = ! empty( $has_animation ) ? '1' : '0';

            echo '<div id="tahefobu-header" class="' . esc_attr( implode( ' ', $classes ) ) . '" data-sticky="' . esc_attr( $sticky_attr ) . '" data-animation="' . esc_attr( $anim_attr ) . '">';
                echo wp_kses( $content, tahefobu_hf_allowed_html() );
            echo '</div>';

            // Hide Elementor's header ONLY when Turbo header is rendered
            $css = '
            body .elementor-location-header {
                    display: block !important;
                }
                header, .site-header, .main-header, .woocommerce-header, .ast-site-header {
                    display: block !important;
                }
            ';
            wp_enqueue_style( 'tahefobu-header-render-style' ); // make sure the handle is enqueued
            wp_add_inline_style( 'tahefobu-header-render-style', $css );

        }
    }
});
