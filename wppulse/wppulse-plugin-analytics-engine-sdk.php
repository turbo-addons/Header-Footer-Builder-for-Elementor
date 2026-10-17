<?php
/**
 * SDK: WPPulse – Plugin Analytics Engine
 * Description: Lightweight plugin analytics SDK with optional deactivation feedback modal.
 * Author: Turbo Addons
 * @package WPPulse
 */

if ( ! defined( 'ABSPATH' ) ) exit;
// phpcs:disable WordPress.WP.I18n.NonSingularStringLiteralDomain, WordPress.WP.I18n.TextDomainMismatch
/**
 * WPPulse SDK – works like Appsero SDK but fully open-source.
 */
class WPPulse_SDK {

	/**
	 * Default telemetry endpoint, also used by uninstall.php where init() never runs.
	 */
	const DEFAULT_ENDPOINT = 'https://wp-turbo.com/wp-json/wppulse/v1/collect';

	private static $cfg = [];
	private static $file = '';

	/**
	 * Initialize SDK.
	 *
	 * @param string $file Main plugin file.
	 * @param array  $args Configuration (name, slug, version, endpoint).
	 */
	public static function init( $file, $args ) {
		self::$file = $file;
		self::$cfg  = wp_parse_args( $args, [
			'name'     => '',
			'slug'     => '',
			'version'  => '',
			'endpoint' => '',
		]);

		// Track main events.
		register_activation_hook( self::$file, [ __CLASS__, 'activated' ] );
		register_deactivation_hook( self::$file, [ __CLASS__, 'deactivated' ] );
		add_action( 'upgrader_process_complete', [ __CLASS__, 'updated' ], 10, 2 );

		// Modal + AJAX for deactivation feedback.
		add_filter( 'plugin_action_links_' . plugin_basename( self::$file ), [ __CLASS__, 'filter_links' ] );
		add_action( 'admin_footer', [ __CLASS__, 'print_modal' ] );
		add_action( 'wp_ajax_wppulse_reason_submit', [ __CLASS__, 'ajax_reason_submit' ] );
		add_action( 'wp_ajax_wppulse_reason_skip', [ __CLASS__, 'ajax_reason_skip' ] );
	}

	/** ✅ Plugin Activated */
	public static function activated() {
		self::send( 'activated' );
	}

	/**
	 * Plugin Deactivated fallback.
	 *
	 * The deactivation modal sends this event over AJAX before redirecting to the
	 * deactivate link. In that case a short-lived flag is set so this fallback
	 * does not send a duplicate. WP-CLI, bulk actions, and JS failures are still
	 * tracked here.
	 */
	public static function deactivated() {
		$flag = 'wppulse_deact_' . md5( plugin_basename( self::$file ) );

		if ( get_transient( $flag ) ) {
			delete_transient( $flag );
			return;
		}

		self::send( 'deactivated' );
	}

	/** ✅ Plugin Updated */
	public static function updated( $upgrader, $options ) {
		if ( ! is_array( $options ) || 'plugin' !== ( $options['type'] ?? '' ) || 'update' !== ( $options['action'] ?? '' ) ) {
			return;
		}

		$plugin  = plugin_basename( self::$file );
		$plugins = [];

		// Single updates pass 'plugin'; bulk updates pass 'plugins'.
		if ( ! empty( $options['plugins'] ) && is_array( $options['plugins'] ) ) {
			$plugins = $options['plugins'];
		} elseif ( ! empty( $options['plugin'] ) ) {
			$plugins = [ $options['plugin'] ];
		}

		if ( in_array( $plugin, $plugins, true ) ) {
			self::send( 'updated' );
		}
	}

	/**
	 * Send the uninstall event from uninstall.php.
	 *
	 * By the time WordPress deletes a plugin its normal code is not loaded, so the
	 * init hooks above cannot fire. uninstall.php runs before the files are
	 * removed and calls this method instead.
	 *
	 * @param string $main_file Main plugin file (used for name/version headers).
	 * @param string $endpoint  Telemetry endpoint.
	 */
	public static function track_uninstall( $main_file, $endpoint = self::DEFAULT_ENDPOINT ) {
		$data = get_file_data( $main_file, [
			'Name'    => 'Plugin Name',
			'Version' => 'Version',
		] );

		self::$cfg = [
			'name'     => $data['Name'],
			'slug'     => dirname( plugin_basename( $main_file ) ),
			'version'  => $data['Version'],
			'endpoint' => $endpoint,
		];

		self::send( 'uninstalled' );
	}

	/** 🔹 Modify deactivate link to open modal instead */
	public static function filter_links( $links ) {
		if ( isset( $links['deactivate'] ) ) {
			$links['deactivate'] = str_replace( '<a ', '<a class="wppulse-deactivate-link" ', $links['deactivate'] );
		}
		return $links;
	}

	/**
	 * 🔹 Feedback Modal HTML + JS
	 */

	// style sdk files//
	public static function print_modal() {
		global $pagenow;
		if ( 'plugins.php' !== $pagenow ) return;
		$nonce = wp_create_nonce( 'wppulse_reason_nonce' );
		?>
		<style>
		#wppulse-modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:999999;font-family:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;}
		.wppulse-modal-wrap{background:#fff;width:992px;margin:6% auto;border-radius:8px;box-shadow:0 10px 30px rgba(0,0,0,0.15);overflow:hidden;}
		.wppulse-header{padding:24px 32px 10px;}
		.wppulse-header h2{margin:0;font-size:18px;color:#111827;font-weight:600;}
		.wppulse-body{padding:0 32px 22px;}
		.wppulse-reason-grid{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px;}
		.wppulse-reason-item{flex:1 1 10%;border:1px solid #E5E7EB;border-radius:8px;padding:18px 12px 10px; text-align:center!important; background:#fff;cursor:pointer;transition:all .2s; display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:100px;}
		.wppulse-reason-item i{display:block;font-size:28px;color:#2563EB;margin-bottom:8px;}
		.wppulse-reason-item span{display:block;font-size:13px;color:#111827;font-weight:500;}
		.wppulse-reason-item.active{background:#2563EB;border-color:#2563EB;}
		.wppulse-reason-item.active i,.wppulse-reason-item.active span{color:#fff;}
		#wppulse-desc{width:100%;height:90px;border:1px solid #D1D5DB;border-radius:6px;padding:10px;margin-top:18px;font-size:14px;color:#111827; display: none;}
		.wppulse-footer{border-top:1px solid #E5E7EB;padding:16px 28px;display:flex;justify-content:space-between;align-items:center;}
		.wppulse-footer .button{border-radius:4px;padding:6px 14px;font-size:14px;}
		.wppulse-footer .button-primary{background:#2563EB;border-color:#2563EB;}
		</style>

		<div id="wppulse-modal">
			<div class="wppulse-modal-wrap">
				<div class="wppulse-header">

					<h2><?php esc_html_e( 'Before deactivation, could you tell us why?', self::$cfg['slug'] ); ?></h2>
				</div>
				<div class="wppulse-body">
					<div class="wppulse-reason-grid" id="wppulse-reason-grid">
						<?php
						$reasons = [
							'couldnt-understand'  => __( "Couldn't understand", self::$cfg['slug'] ),
							'found-better-plugin' => __( 'Found a better plugin', self::$cfg['slug'] ),
							'missing-feature'     => __( 'Missing a feature', self::$cfg['slug'] ),
							'not-working'         => __( 'Not working', self::$cfg['slug'] ),
							'not-what-looking'    => __( 'Not what I was looking for', self::$cfg['slug'] ),
							'didnt-work-expected' => __( "Didn't work as expected", self::$cfg['slug'] ),
							'others'              => __( 'Others', self::$cfg['slug'] ),
						];
						foreach ( $reasons as $slug => $label ) {

							// 🔹 Assign unique icon for each reason
							switch ( $slug ) {
								case 'couldnt-understand':
									$icon = 'editor-help'; // question mark icon
									break;
								case 'found-better-plugin':
									$icon = 'awards'; // trophy icon
									break;
								case 'missing-feature':
									$icon = 'admin-tools'; // wrench/tools icon
									break;
								case 'not-working':
									$icon = 'dismiss'; // cross/error icon
									break;
								case 'not-what-looking':
									$icon = 'search'; // magnifying glass icon
									break;
								case 'didnt-work-expected':
									$icon = 'warning'; // warning triangle icon
									break;
								case 'others':
								default:
									$icon = 'ellipsis'; // three dots for “other”
									break;
							}

							// 🔹 Output each item with its unique icon
							printf(
								'<div class="wppulse-reason-item" data-value="%1$s"><i class="dashicons dashicons-%3$s"></i><span>%2$s</span></div>',
								esc_attr( $slug ),
								esc_html( $label ),
								esc_attr( $icon )
							);
						}

						?>
					</div>
					<textarea id="wppulse-desc" placeholder="<?php esc_attr_e( 'Optional: tell us more...', self::$cfg['slug'] ); ?>"></textarea>
					<p style="margin-top: 18px!important;">We share your data with <a href="https://wp-turbo.com/privacy-policy/" target="_blank" rel="noopener noreferrer">WP-TURBO</a> to troubleshoot problems &amp; make product improvements. <a href="https://wp-turbo.com/privacy-policy/" target="_blank" rel="noopener noreferrer">Learn more about how we handle your data.</a></p>
				</div>
				<div class="wppulse-footer">
					<button type="button" id="wppulse-skip" class="button"><?php esc_html_e( 'Skip & Deactivate', self::$cfg['slug'] ); ?></button>
					<div>
						<button type="button" id="wppulse-cancel" class="button"><?php esc_html_e( 'Cancel', self::$cfg['slug'] ); ?></button>
						<button type="button" id="wppulse-submit" class="button button-primary"><?php esc_html_e( 'Submit & Deactivate', self::$cfg['slug'] ); ?></button>
					</div>
				</div>
			</div>
		</div>

		<!-- //script// -->

		<script>
		jQuery(function($){
			var modal = $('#wppulse-modal');
			var deactivateLink = '';
			var selectedReason = '';
			var descBox = $('#wppulse-desc');

			// Open modal
			$('#the-list').on('click', 'a.wppulse-deactivate-link', function(e){
				e.preventDefault();
				deactivateLink = $(this).attr('href');
				modal.fadeIn(200);
			});

			// Handle reason selection
			$('#wppulse-reason-grid').on('click', '.wppulse-reason-item', function(){
				$('.wppulse-reason-item').removeClass('active');
				$(this).addClass('active');
				selectedReason = $(this).data('value');

				// ✅ Show textarea only when any reason is selected
				if(selectedReason){
					descBox.slideDown(200);
				}
			});

			// Cancel button → close modal
			$('#wppulse-cancel').on('click', function(){
				modal.fadeOut(200);
			});

			// Skip button → send skip event, then follow the deactivate link
			$('#wppulse-skip').on('click', function(){
				$.post(ajaxurl, { action:'wppulse_reason_skip', nonce:'<?php echo esc_js( $nonce ); ?>' })
					.always(function(){ window.location.href = deactivateLink; });
			});

			// Submit feedback → send reason + desc, then follow the deactivate link
			$('#wppulse-submit').on('click', function(){
				$.post(ajaxurl, {
					action:'wppulse_reason_submit',
					nonce:'<?php echo esc_js( $nonce ); ?>',
					reason_id:selectedReason,
					reason_text:$('#wppulse-desc').val()
				}).always(function(){ window.location.href = deactivateLink; });
			});
		});
		</script>

		<?php
	}

	/** 🔹 AJAX: Skip button */
	public static function ajax_reason_skip() {
		check_ajax_referer( 'wppulse_reason_nonce', 'nonce' );
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( __( 'Permission denied.', self::$cfg['slug'] ) );
		}
		set_transient( 'wppulse_deact_' . md5( plugin_basename( self::$file ) ), 1, MINUTE_IN_SECONDS );
		self::send( 'deactivated' );
		wp_send_json_success();
	}

	/** 🔹 AJAX: Submit feedback */
	public static function ajax_reason_submit() {
		check_ajax_referer( 'wppulse_reason_nonce', 'nonce' );
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( __( 'Permission denied.', self::$cfg['slug'] ) );
		}
		$reason = isset( $_POST['reason_id'] ) ? sanitize_text_field( wp_unslash( $_POST['reason_id'] ) ) : '';
		$text   = isset( $_POST['reason_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reason_text'] ) ) : '';
		set_transient( 'wppulse_deact_' . md5( plugin_basename( self::$file ) ), 1, MINUTE_IN_SECONDS );
		self::send( 'deactivated', [ 'reason_id' => $reason, 'reason_text' => $text ] );
		wp_send_json_success();
	}

	/**
	 * 🔹 Send telemetry data to WPPulse server
	 */
	private static function send( $status, $extra = [] ) {
		if ( empty( self::$cfg['endpoint'] ) ) return;

		$body = array_merge( [
			'domain'  => esc_url_raw( home_url() ),
			'email'   => sanitize_email( get_bloginfo( 'admin_email' ) ),
			'plugin'  => sanitize_text_field( self::$cfg['name'] ),
			'version' => sanitize_text_field( self::$cfg['version'] ),
			'status'  => sanitize_text_field( $status ),
		], $extra );

		wp_remote_post( self::$cfg['endpoint'], [
			'headers' => [ 'Content-Type' => 'application/json' ],
			'body'    => wp_json_encode( $body ),
			'timeout' => 10,
		] );
	}
}
// phpcs:enable WordPress.WP.I18n.NonSingularStringLiteralDomain, WordPress.WP.I18n.TextDomainMismatch