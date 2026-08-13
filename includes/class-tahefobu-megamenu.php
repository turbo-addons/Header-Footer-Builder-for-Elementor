<?php
/**
 * Mega Menu — per-menu-item setup in the WordPress menu editor.
 *
 * Mirrors the professional pattern used by ElementsKit's Mega Menu:
 *   - Each top-level menu item gets its own settings in Appearance → Menus
 *     (enable mega menu + assign an Elementor template).
 *   - Settings are stored as post meta on the nav menu item.
 *   - A custom Walker renders the menu; enabled items output a
 *     `.tahefobu-megamenu-panel` containing the assigned Elementor template.
 *   - The Mega Menu widget just selects a menu and renders it via this Walker.
 *
 * @package Header_Footer_Builder_For_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TAHEFOBU_Mega_Menu {

	const META_KEY = '_tahefobu_megamenu_settings';

	/**
	 * Hook everything up.
	 */
	public static function init() {
		// Per-menu-item settings in Appearance → Menus.
		add_action( 'wp_nav_menu_item_custom_fields', [ __CLASS__, 'render_item_fields' ], 10, 5 );
		// Save per-item settings when the menu is saved.
		add_action( 'wp_update_nav_menu_item', [ __CLASS__, 'save_item_fields' ], 10, 3 );

		// Enqueue the admin stylesheet on the menus screen.
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_admin_assets' ] );
	}

	/**
	 * Default per-item settings.
	 *
	 * @return array<string,mixed>
	 */
	public static function defaults() {
		return [
			'enable'   => 0,
			'template' => 0,
			'width'    => 'default_width', // default_width | full_width | custom_width
			'width_value' => '',
		];
	}

	/**
	 * Get a menu item's mega menu settings.
	 *
	 * @param int $item_id Nav menu item ID.
	 * @return array<string,mixed>
	 */
	public static function get_item_settings( $item_id ) {
		$saved = get_post_meta( $item_id, self::META_KEY, true );
		if ( ! is_array( $saved ) ) {
			$saved = [];
		}
		return wp_parse_args( $saved, self::defaults() );
	}

	/**
	 * Enqueue admin styles on the nav-menus screen.
	 */
	public static function enqueue_admin_assets() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'nav-menus' !== $screen->base ) {
			return;
		}

		$ver = defined( 'TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION' )
			? TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION
			: '1.3.0';

		wp_enqueue_style(
			'tahefobu-megamenu-admin',
			TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/megamenu-admin.css',
			[],
			$ver
		);
	}

	/**
	 * Render per-menu-item mega menu fields in Appearance → Menus.
	 *
	 * @param int    $item_id Current menu item ID.
	 * @param object $item    Menu item data object.
	 * @param int    $depth   Menu item depth.
	 * @param array  $args    Menu args.
	 * @param int    $id      Current object ID.
	 */
	public static function render_item_fields( $item_id, $item, $depth, $args, $id ) {
		// Mega menu only applies to top-level items.
		if ( $depth > 0 ) {
			return;
		}

		$settings = self::get_item_settings( $item_id );
		$templates = self::get_template_options();

		?>
		<div class="tahefobu-megamenu-item-fields description-wide">
			<hr>
			<p class="tahefobu-megamenu-title">
				<strong><?php esc_html_e( 'Turbo Mega Menu', 'header-footer-builder-for-elementor' ); ?></strong>
			</p>

			<label class="tahefobu-megamenu-enable">
				<input type="checkbox" class="tahefobu-megamenu-enable-check" name="tahefobu_megamenu_enable[<?php echo esc_attr( $item_id ); ?>]" value="1" <?php checked( $settings['enable'], 1 ); ?>>
				<?php esc_html_e( 'Enable Mega Menu for this item', 'header-footer-builder-for-elementor' ); ?>
			</label>

			<p class="tahefobu-megamenu-template-field" style="margin-top:6px;">
				<label for="tahefobu_megamenu_template_<?php echo esc_attr( $item_id ); ?>">
					<?php esc_html_e( 'Elementor Template:', 'header-footer-builder-for-elementor' ); ?>
				</label>
				<select id="tahefobu_megamenu_template_<?php echo esc_attr( $item_id ); ?>" name="tahefobu_megamenu_template[<?php echo esc_attr( $item_id ); ?>]" style="width:100%;max-width:100%;">
					<option value=""><?php esc_html_e( '— Select Template —', 'header-footer-builder-for-elementor' ); ?></option>
					<?php foreach ( $templates as $template_id => $label ) : ?>
						<option value="<?php echo esc_attr( $template_id ); ?>" <?php selected( $settings['template'], $template_id ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>

			<p class="tahefobu-megamenu-width-field">
				<label for="tahefobu_megamenu_width_<?php echo esc_attr( $item_id ); ?>">
					<?php esc_html_e( 'Panel Width:', 'header-footer-builder-for-elementor' ); ?>
				</label>
				<select id="tahefobu_megamenu_width_<?php echo esc_attr( $item_id ); ?>" name="tahefobu_megamenu_width[<?php echo esc_attr( $item_id ); ?>]" style="width:100%;">
					<option value="default_width" <?php selected( $settings['width'], 'default_width' ); ?>><?php esc_html_e( 'Default Width', 'header-footer-builder-for-elementor' ); ?></option>
					<option value="full_width" <?php selected( $settings['width'], 'full_width' ); ?>><?php esc_html_e( 'Full Width', 'header-footer-builder-for-elementor' ); ?></option>
					<option value="custom_width" <?php selected( $settings['width'], 'custom_width' ); ?>><?php esc_html_e( 'Custom Width', 'header-footer-builder-for-elementor' ); ?></option>
				</select>
			</p>

			<p class="tahefobu-megamenu-width-value-field" style="margin-top:6px;">
				<label for="tahefobu_megamenu_width_value_<?php echo esc_attr( $item_id ); ?>">
					<?php esc_html_e( 'Custom Width (px):', 'header-footer-builder-for-elementor' ); ?>
				</label>
				<input type="text" id="tahefobu_megamenu_width_value_<?php echo esc_attr( $item_id ); ?>" name="tahefobu_megamenu_width_value[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $settings['width_value'] ); ?>" placeholder="750" style="width:100px;">
			</p>

			<?php if ( $settings['template'] ) : ?>
				<p class="tahefobu-megamenu-edit-link">
					<a href="<?php echo esc_url( admin_url( 'post.php?post=' . absint( $settings['template'] ) . '&action=elementor' ) ); ?>" target="_blank">
						<?php esc_html_e( 'Edit Template with Elementor →', 'header-footer-builder-for-elementor' ); ?>
					</a>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Save per-menu-item mega menu settings.
	 *
	 * @param int $menu_id         Menu ID.
	 * @param int $menu_item_db_id Menu item DB ID.
	 * @param array $args          Menu item args.
	 */
	public static function save_item_fields( $menu_id, $menu_item_db_id, $args ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		$settings = self::get_item_settings( $menu_item_db_id );

		// Nonce verification for the menu save (menu editor nonce).
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- handled below via update-nav-menu-nonce
		$has_nonce = isset( $_POST['update-nav-menu-nonce'] )
			&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['update-nav-menu-nonce'] ) ), 'update-nav_menu' );
		if ( ! $has_nonce ) {
			return;
		}

		// Enable flag.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above
		$posted_enable = isset( $_POST['tahefobu_megamenu_enable'] ) && is_array( $_POST['tahefobu_megamenu_enable'] )
			? (array) wp_unslash( $_POST['tahefobu_megamenu_enable'] )
			: [];
		$settings['enable'] = isset( $posted_enable[ $menu_item_db_id ] ) ? 1 : 0;

		// Template.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above
		$posted_template = isset( $_POST['tahefobu_megamenu_template'] ) && is_array( $_POST['tahefobu_megamenu_template'] )
			? (array) wp_unslash( $_POST['tahefobu_megamenu_template'] )
			: [];
		$template_id = isset( $posted_template[ $menu_item_db_id ] ) ? absint( $posted_template[ $menu_item_db_id ] ) : 0;
		$settings['template'] = ( $template_id && 'publish' === get_post_status( $template_id ) ) ? $template_id : 0;

		// Width type.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above
		$posted_width = isset( $_POST['tahefobu_megamenu_width'] ) && is_array( $_POST['tahefobu_megamenu_width'] )
			? (array) wp_unslash( $_POST['tahefobu_megamenu_width'] )
			: [];
		$width = isset( $posted_width[ $menu_item_db_id ] ) ? sanitize_key( $posted_width[ $menu_item_db_id ] ) : 'default_width';
		if ( ! in_array( $width, [ 'default_width', 'full_width', 'custom_width' ], true ) ) {
			$width = 'default_width';
		}
		$settings['width'] = $width;

		// Custom width value.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above
		$posted_width_value = isset( $_POST['tahefobu_megamenu_width_value'] ) && is_array( $_POST['tahefobu_megamenu_width_value'] )
			? (array) wp_unslash( $_POST['tahefobu_megamenu_width_value'] )
			: [];
		$width_value = isset( $posted_width_value[ $menu_item_db_id ] ) ? sanitize_text_field( $posted_width_value[ $menu_item_db_id ] ) : '';
		$settings['width_value'] = preg_replace( '/[^0-9]/', '', $width_value );

		update_post_meta( $menu_item_db_id, self::META_KEY, $settings );
	}

	/**
	 * Published Elementor-eligible templates for the menu-item select.
	 *
	 * @return array<int,string> template_id => label
	 */
	public static function get_template_options() {
		static $options = null;
		if ( null !== $options ) {
			return $options;
		}

		$options = [];

		$post_types = [ 'elementor_library', 'page', 'tahefobu_header', 'tahefobu_footer' ];

		foreach ( $post_types as $pt ) {
			if ( ! post_type_exists( $pt ) ) {
				continue;
			}

			$pt_object = get_post_type_object( $pt );
			$pt_label  = $pt_object ? $pt_object->labels->singular_name : $pt;

			$posts = get_posts( [
				'post_type'      => $pt,
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			] );

			foreach ( $posts as $post ) {
				if ( ! get_post_meta( $post->ID, '_elementor_edit_mode', true ) ) {
					continue;
				}
				$options[ $post->ID ] = $post->post_title . ' (' . $pt_label . ')';
			}
		}

		return $options;
	}

	/**
	 * Render the Elementor template assigned to a mega menu item.
	 *
	 * Guarded against recursion: if the assigned template itself contains a
	 * Mega Menu widget (or the header that contains this menu), rendering it
	 * would call this method again endlessly and exhaust memory. We track the
	 * set of templates currently being rendered and bail if one is re-entered.
	 *
	 * @param int $template_id Elementor template post ID.
	 * @return string
	 */
	public static function render_template( $template_id ) {
		static $rendering = [];

		$template_id = absint( $template_id );
		if ( ! $template_id || 'publish' !== get_post_status( $template_id ) || ! class_exists( '\Elementor\Plugin' ) ) {
			return '';
		}

		// Recursion guard: never render the same template twice in one chain.
		if ( isset( $rendering[ $template_id ] ) ) {
			return '';
		}

		$rendering[ $template_id ] = true;
		$output = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id, true );
		unset( $rendering[ $template_id ] );

		return $output;
	}
}

/**
 * Custom Walker for the Mega Menu widget.
 *
 * Reads per-item mega menu settings and, for enabled top-level items, adds the
 * proper classes + data-width attribute and appends the `.tahefobu-megamenu-panel`
 * containing the assigned Elementor template. Mirrors ElementsKit's walker.
 */
class TAHEFOBU_Mega_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * Whether this walker is rendering the mobile menu. When true, mega
	 * panels are not appended (mobile uses the regular dropdowns).
	 *
	 * @var bool
	 */
	public $is_mobile = false;

	/**
	 * Start a sub-menu level.
	 *
	 * @param string   $output Passed by reference.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul class=\"tahefobu-dropdown tahefobu-submenu-panel\">\n";
	}

	/**
	 * End a sub-menu level.
	 *
	 * @param string   $output Passed by reference.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "$indent</ul>\n";
	}

	/**
	 * Start an element.
	 *
	 * @param string   $output            Passed by reference.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Args.
	 * @param int      $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$menu_item = $data_object;
		$classes   = empty( $menu_item->classes ) ? [] : (array) $menu_item->classes;
		$classes[] = 'menu-item-' . $menu_item->ID;

		$settings       = TAHEFOBU_Mega_Menu::get_item_settings( $menu_item->ID );
		$is_megamenu    = ( ! $this->is_mobile && 0 === $depth && 1 === (int) $settings['enable'] && $settings['template'] );
		$has_children   = in_array( 'menu-item-has-children', $classes, true );

		if ( $is_megamenu || $has_children ) {
			$classes[] = 'tahefobu-dropdown-has';
		}
		if ( $is_megamenu ) {
			$classes[] = 'tahefobu-megamenu-has';
			$classes[] = 'tahefobu-dropdown-menu-' . $settings['width'];
		}

		$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $menu_item, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $menu_item->ID, $menu_item, $args, $depth );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$data_attr = '';
		if ( $is_megamenu ) {
			if ( 'custom_width' === $settings['width'] && $settings['width_value'] ) {
				$data_attr = ' data-vertical-menu="' . esc_attr( $settings['width_value'] ) . 'px"';
			} elseif ( 'full_width' === $settings['width'] ) {
				$data_attr = ' data-vertical-menu=""';
			} else {
				$data_attr = ' data-vertical-menu="750px"';
			}
		}

		$output .= $indent = str_repeat( "\t", $depth );
		$output .= '<li' . $id . $class_names . $data_attr . '>';

		$atts = [];
		$atts['title']  = $menu_item->attr_title;
		$atts['target'] = $menu_item->target;
		$atts['rel']    = $menu_item->xfn;
		$atts['href']   = $menu_item->url;
		$atts['class']  = ( 0 === $depth ) ? 'tahefobu-menu-nav-link' : 'tahefobu-dropdown-item';

		if ( $is_megamenu || $has_children ) {
			$atts['class'] .= ' tahefobu-dropdown-toggle';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $menu_item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$item_output  = isset( $args->before ) ? $args->before : '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . apply_filters( 'the_title', $menu_item->title, $menu_item->ID ) . ( isset( $args->link_after ) ? $args->link_after : '' );
		if ( $is_megamenu || $has_children ) {
			$item_output .= '<i class="tahefobu-submenu-indicator fas fa-angle-down" aria-hidden="true"></i>';
		}
		$item_output .= '</a>';
		$item_output .= isset( $args->after ) ? $args->after : '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
	}

	/**
	 * End an element.
	 *
	 * @param string   $output      Passed by reference.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth.
	 * @param stdClass $args        Args.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( ! $this->is_mobile && 0 === $depth ) {
			$settings = TAHEFOBU_Mega_Menu::get_item_settings( $data_object->ID );
			if ( 1 === (int) $settings['enable'] && $settings['template'] ) {
				$panel = TAHEFOBU_Mega_Menu::render_template( $settings['template'] );
				$output .= '<div class="tahefobu-megamenu-panel">' . $panel . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor-sanitized template output
			}
		}
		$output .= "</li>\n";
	}
}
