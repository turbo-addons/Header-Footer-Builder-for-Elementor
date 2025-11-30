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
        <div class="notice notice-info is-dismissible" 
            style="padding:20px; border-left:4px solid #ff8800;">

            <!-- Heading -->
            <p style="margin:0 0 12px 0;">
                <strong style="color:#ff9a00; font-size:20px; line-height:1.4;">
                    <?php esc_html_e( 'Get Advanced Features for Modern Design — Free!', 'header-footer-builder-for-elementor' ); ?>
                </strong>
            </p>

            <!-- Flex Layout -->
            <div style="
                display:flex;
                align-items:stretch; 
                justify-content:space-between;
                gap:20px;
            ">

                <!-- Left: Text + Button -->
                <div style="width:70%; flex:1; display:flex; flex-direction:column; justify-content:center;">

                    <p style="margin:0 0 15px 0; font-size:14px; line-height:1.6; color:#444;">
                        <?php esc_html_e(
                            'Install Turbo Addons for Elementor to unlock advanced design widgets, stunning templates, and modern UI elements — Turbo Addons Elementor offers 40+ advanced widgets for free.',
                            'header-footer-builder-for-elementor'
                        ); ?>
                    </p>

                    <?php if ( $is_installed ) : ?>
                        <a href="<?php echo esc_url( $activate_url ); ?>" 
                        class="button button-primary"
                        style="width:175px;background:#ff9a00; border-color:#ff9a00; padding:6px 18px; font-size:14px;">
                            <?php esc_html_e( 'Activate Turbo Addons', 'header-footer-builder-for-elementor' ); ?>
                        </a>
                    <?php else : ?>
                        <a href="<?php echo esc_url( $install_url ); ?>" 
                        class="button button-primary"
                        style="background:#ff9a00; border-color:#ff9a00; padding:6px 18px; font-size:14px;">
                            <?php esc_html_e( 'Install Turbo Addons', 'header-footer-builder-for-elementor' ); ?>
                        </a>
                    <?php endif; ?>

                </div>

                <!-- Right: Image -->
                <div style="flex:0 0 auto; display:flex; align-items:center;">
                    <img 
                        src="<?php echo esc_url( plugins_url( 'assets/images/turbo-addons-banner.png', dirname( __FILE__ ) ) ); ?>"
                        alt="<?php esc_attr_e( 'Turbo Addons for Elementor', 'header-footer-builder-for-elementor' ); ?>"
                        style="margin:-20px; height:100%; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.15);" 
                    />
                </div>

            </div>
        </div>

        <?php
    }
}

// Initialize class
new HFB_Recommend_Turbo_Addons();
