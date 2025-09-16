<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'tahefobu_hf_allowed_html' ) ) {
    /**
     * Allowed HTML for rendering Elementor template output safely (icons need SVG).
     */
    function tahefobu_hf_allowed_html() {
        $allowed = wp_kses_allowed_html( 'post' );

        // Allow Elementor icons (SVG)
        $allowed['svg'] = [
            'class'       => true,
            'xmlns'       => true,
            'viewBox'     => true,
            'width'       => true,
            'height'      => true,
            'fill'        => true,
            'aria-hidden' => true,
            'role'        => true,
            'focusable'   => true,
        ];
        $allowed['path'] = [
            'd'              => true,
            'fill'           => true,
            'fill-rule'      => true,
            'stroke'         => true,
            'stroke-width'   => true,
            'stroke-linecap' => true,
            'stroke-linejoin'=> true,
        ];

        // Font Awesome/Eicons fallback
        $allowed['i'] = [
            'class'       => true,
            'aria-hidden' => true,
        ];

        // Elementor link attributes
        if ( isset( $allowed['a'] ) ) {
            $allowed['a']['data-elementor-open-lightbox']     = true;
            $allowed['a']['data-elementor-lightbox-slideshow']= true;
            $allowed['a']['data-elementor-lightbox-title']    = true;
        }

        // Extended img attributes
        $allowed['img'] = array_merge(
            $allowed['img'] ?? [],
            [
                'src'      => true,
                'alt'      => true,
                'srcset'   => true,
                'sizes'    => true,
                'loading'  => true,
                'decoding' => true,
            ]
        );
    /**
     * Filters the allowed HTML tags/attributes for Header Footer Builder templates.
     *
     * @param array $allowed The list of allowed HTML.
     */
        return apply_filters( 'tahefobu_hf_allowed_html', $allowed );
    }
}
