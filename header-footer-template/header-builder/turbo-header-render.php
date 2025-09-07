<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_body_open', function () {
    if ( is_admin() || wp_doing_ajax() ) return;

    // Avoid output while editing or previewing our CPTs in Elementor
    if ( is_singular( 'tahefobu_header' ) || is_singular( 'tahefobu_footer' ) ) return;

    // Read-only inspection of Elementor preview param. No state change or DB write.
    $preview_id = filter_input( INPUT_GET, 'elementor-preview', FILTER_SANITIZE_NUMBER_INT );
    if ( $preview_id ) {
        $preview_id = absint( $preview_id );

        // ✅ Require nonce to avoid bypass when the param is omitted or forged
        $nonce = filter_input( INPUT_GET, 'tahefobu_nonce', FILTER_SANITIZE_FULL_SPECIAL_CHARS );

       if ( $preview_id && $nonce && wp_verify_nonce( $nonce, 'tahefobu_preview_' . $preview_id ) ) {
            // ✅ Nonce is valid; still enforce authorization (nonces aren't auth)
            if ( is_user_logged_in() && current_user_can( 'edit_post', $preview_id ) ) {
                // In Elementor preview by someone who can edit the post ⇒ skip rendering our header
                return;
            }
        }
         // If nonce missing/invalid or user lacks caps, do NOT trust GET; continue as normal.
    }

    require_once plugin_dir_path( __FILE__ ) . 'turbo-header-template.php';
    if ( ! function_exists( 'tahefobu_get_matching_header_template_id' ) ) return;

    $header_template_id = tahefobu_get_matching_header_template_id();

    if ( $header_template_id
        && class_exists( '\Elementor\Plugin' )
        && get_post_type( $header_template_id ) === 'tahefobu_header'
    ) {
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $header_template_id );

        if ( ! empty( $content ) ) {
            $classes = [ 'turbo-header-template' ];

            $is_sticky     = get_post_meta( $header_template_id, '_tahefobu_is_sticky', true );
            $has_animation = get_post_meta( $header_template_id, '_tahefobu_has_animation', true );

            if ( current_user_can( 'administrator' ) ) {
                echo '<!-- Turbo Header Debug: Template ID: ' . esc_html( $header_template_id ) . ', Sticky: ' . ( $is_sticky ? 'yes' : 'no' ) . ', Animation: ' . ( $has_animation ? 'yes' : 'no' ) . ' -->';
            }

            if ( ! empty( $is_sticky ) )     $classes[] = 'ta-sticky-header';
            if ( ! empty( $has_animation ) ) $classes[] = 'ta-header-scroll-animation';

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

            // Ensure a handle exists before adding inline style
            if ( ! wp_style_is( 'tahefobu-header-render-style', 'registered' ) ) {
                wp_register_style( 'tahefobu-header-render-style', false, [], TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION );
            }
            wp_enqueue_style( 'tahefobu-header-render-style' );
            wp_add_inline_style(
                'tahefobu-header-render-style',
                'body .elementor-location-header{display:block!important;}
                 header,.site-header,.main-header,.woocommerce-header,.ast-site-header{display:block!important;}'
            );
        }
    }
} );
