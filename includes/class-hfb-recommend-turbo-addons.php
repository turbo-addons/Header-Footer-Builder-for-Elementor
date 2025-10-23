<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Recommend Turbo Addons plugin if not active.
 */
class HFB_Recommend_Turbo_Addons {

    public function __construct() {
        add_action( 'admin_notices', [ $this, 'show_recommendation_notice' ] );
    }

    /**
     * Show admin notice suggesting Turbo Addons installation.
     */
    public function show_recommendation_notice() {
        include_once ABSPATH . 'wp-admin/includes/plugin.php';

        // If Elementor Pro is active, no need to suggest Turbo Addons.
        if ( is_plugin_active( 'elementor-pro/elementor-pro.php' ) ) {
            return;
        }

        // If Turbo Addons is already active, no need to show notice.
        if ( is_plugin_active( 'turbo-addons-elementor/turbo-addons-elementor.php' ) ) {
            return;
        }

        // Prepare Install or Activate URLs
        $install_url = wp_nonce_url(
            self_admin_url( 'update.php?action=install-plugin&plugin=turbo-addons-elementor' ),
            'install-plugin_turbo-addons-elementor'
        );

        $activate_url = wp_nonce_url(
            self_admin_url( 'plugins.php?action=activate&plugin=turbo-addons-elementor%2Fturbo-addons-elementor.php' ),
            'activate-plugin_turbo-addons-elementor/turbo-addons-elementor.php'
        );

        // Check if Turbo Addons is installed but inactive
        $is_installed = file_exists( WP_PLUGIN_DIR . '/turbo-addons-elementor/turbo-addons-elementor.php' );

        ?>
        <div class="notice notice-info is-dismissible">
            <p>
               <strong style="color:#ff9a00; font-size:18px;">
                    <?php esc_html_e( 'Recommendation for Creating a Navigation Menu!', 'header-footer-builder-for-elementor' ); ?>
                </strong>
            </p>
            <p>
                <?php esc_html_e( 'We recommend installing the Turbo Addons for Elementor plugin to access the WordPress Nav Menu widget, which helps you easily create navigation menus for your headers and footers.', 'header-footer-builder-for-elementor' ); ?>
            </p>
            <p>
                <?php if ( $is_installed ) : ?>
                    <a href="<?php echo esc_url( $activate_url ); ?>" class="button button-primary">
                        <?php esc_html_e( 'Activate Turbo Addons', 'header-footer-builder-for-elementor' ); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url( $install_url ); ?>" class="button button-primary">
                        <?php esc_html_e( 'Install Turbo Addons', 'header-footer-builder-for-elementor' ); ?>
                    </a>
                <?php endif; ?>
            </p>
        </div>
        <?php
    }
}

// Initialize class
new HFB_Recommend_Turbo_Addons();
