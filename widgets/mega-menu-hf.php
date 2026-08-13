<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Standalone Mega Menu widget.
 *
 * Renders a WordPress navigation menu using TAHEFOBU_Mega_Menu_Walker. Items
 * marked as mega menu items (in Appearance → Menus) open a full-width panel
 * built with an Elementor template. Completely separate from the Menu widget.
 */
class TAHEFOBU_Mega_Menu_Widget extends Widget_Base {

	public function get_name() {
		return 'tahefobu-mega-menu';
	}

	public function get_title() {
		return esc_html__( 'Mega Menu', 'header-footer-builder-for-elementor' );
	}

	public function get_icon() {
		return 'eicon-nav-menu tahefobu-icon';
	}

	public function get_categories(): array {
		return [ 'tahefobu-hf-widgets' ];
	}

	public function get_keywords(): array {
		return [ 'mega', 'menu', 'mega-menu', 'navigation', 'nav', 'header' ];
	}

	public function get_style_depends() {
		return [ 'tahefobu-mega-menu-style' ];
	}

	public function get_script_depends() {
		return [ 'tahefobu-mega-menu-script' ];
	}

	private function tahefobu_get_menus() {
		$menus = wp_get_nav_menus();
		$options = [];
		foreach ( $menus as $menu ) {
			$options[ $menu->slug ] = $menu->name;
		}
		return $options;
	}

	protected function register_controls() {

		$this->start_controls_section(
			'tahefobu_mega_menu_content_section',
			[
				'label' => esc_html__( 'Menu', 'header-footer-builder-for-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$menus = $this->tahefobu_get_menus();

		if ( ! empty( $menus ) ) {
			$this->add_control(
				'tahefobu_mega_menu_select',
				[
					'label'   => esc_html__( 'Select Menu', 'header-footer-builder-for-elementor' ),
					'type'    => Controls_Manager::SELECT,
					'options' => $menus,
					'default' => array_keys( $menus )[0],
				]
			);
		} else {
			$this->add_control(
				'tahefobu_mega_menu_empty_notice',
				[
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => sprintf(
						/* translators: %s: admin menu editor URL */
						__( '<strong>No menus found.</strong> <a href="%s" target="_blank">Create a menu first</a>, then enable Mega Menu on individual items in Appearance → Menus.', 'header-footer-builder-for-elementor' ),
						esc_url( admin_url( 'nav-menus.php' ) )
					),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
				]
			);
		}

		$this->add_control(
			'tahefobu_mega_menu_setup_notice',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					/* translators: %s: admin menu editor URL */
					__( '<strong>How it works:</strong> Open <a href="%s" target="_blank">Appearance → Menus</a>, pick this menu, and enable "Turbo Mega Menu" on any top-level item to assign an Elementor template to it.', 'header-footer-builder-for-elementor' ),
					esc_url( admin_url( 'nav-menus.php' ) )
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_trigger',
			[
				'label'   => esc_html__( 'Trigger', 'header-footer-builder-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => [
					'hover' => esc_html__( 'Hover', 'header-footer-builder-for-elementor' ),
					'click' => esc_html__( 'Click', 'header-footer-builder-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_responsive',
			[
				'label'        => esc_html__( 'Responsive / Mobile Menu', 'header-footer-builder-for-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => esc_html__( 'On', 'header-footer-builder-for-elementor' ),
				'label_off'    => esc_html__( 'Off', 'header-footer-builder-for-elementor' ),
				'return_value' => 'yes',
				'description'  => esc_html__( 'Shows a hamburger toggle and a vertical mobile menu on small screens.', 'header-footer-builder-for-elementor' ),
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_mobile_breakpoint',
			[
				'label'       => esc_html__( 'Mobile Menu Breakpoint', 'header-footer-builder-for-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'tablet',
				'options'     => [
					'mobile' => esc_html__( 'Mobile (767px)', 'header-footer-builder-for-elementor' ),
					'tablet' => esc_html__( 'Tablet (1024px)', 'header-footer-builder-for-elementor' ),
					'laptop' => esc_html__( 'Laptop (1366px)', 'header-footer-builder-for-elementor' ),
					'desktop' => esc_html__( 'All Sizes (always)', 'header-footer-builder-for-elementor' ),
				],
				'prefix_class' => 'tahefobu-mega-bp-',
				'description'  => esc_html__( 'Below this width the hamburger + mobile menu are used.', 'header-footer-builder-for-elementor' ),
				'condition'    => [
					'tahefobu_mega_menu_responsive' => 'yes',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_toggle_icon',
			[
				'label'     => esc_html__( 'Toggle Icon', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'v1',
				'options'   => [
					'v1' => esc_html__( 'Icon 1', 'header-footer-builder-for-elementor' ),
					'v2' => esc_html__( 'Icon 2', 'header-footer-builder-for-elementor' ),
					'v3' => esc_html__( 'Icon 3', 'header-footer-builder-for-elementor' ),
					'v4' => esc_html__( 'Icon 4', 'header-footer-builder-for-elementor' ),
					'v5' => esc_html__( 'Icon 5', 'header-footer-builder-for-elementor' ),
				],
				'prefix_class' => 'tahefobu-mega-toggle-',
				'condition'    => [
					'tahefobu_mega_menu_responsive' => 'yes',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_toggle_align',
			[
				'label'     => esc_html__( 'Toggle Alignment', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'default'   => 'left',
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'header-footer-builder-for-elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'header-footer-builder-for-elementor' ),
						'icon'  => 'eicon-h-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'header-footer-builder-for-elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'prefix_class' => 'tahefobu-mega-toggle-align-',
				'condition'    => [
					'tahefobu_mega_menu_responsive' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'tahefobu_mega_menu_align',
			[
				'label'     => esc_html__( 'Align', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'default'   => 'left',
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'header-footer-builder-for-elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'header-footer-builder-for-elementor' ),
						'icon'  => 'eicon-h-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'header-footer-builder-for-elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'prefix_class' => 'tahefobu-mega-menu-align-%s',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'tahefobu_mega_menu_style_section',
			[
				'label' => esc_html__( 'Menu Item', 'header-footer-builder-for-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tahefobu_mega_menu_item_typo',
				'label'    => esc_html__( 'Typography', 'header-footer-builder-for-elementor' ),
				'selector' => '{{WRAPPER}} .tahefobu-mega-nav-menu > li > a',
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_item_color',
			[
				'label'     => esc_html__( 'Color', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tahefobu-mega-nav-menu > li > a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_item_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tahefobu-mega-nav-menu > li:hover > a,
					 {{WRAPPER}} .tahefobu-mega-nav-menu > li > a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'tahefobu_mega_menu_item_padding',
			[
				'label'      => esc_html__( 'Padding', 'header-footer-builder-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'default'    => [
					'top'      => 10,
					'right'    => 16,
					'bottom'   => 10,
					'left'     => 16,
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .tahefobu-mega-nav-menu > li > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'tahefobu_mega_menu_panel_section',
			[
				'label' => esc_html__( 'Panel', 'header-footer-builder-for-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_panel_bg',
			[
				'label'     => esc_html__( 'Background Color', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .tahefobu-megamenu-panel' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'header-footer-builder-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'default'    => [
					'top'      => 20,
					'right'    => 20,
					'bottom'   => 20,
					'left'     => 20,
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .tahefobu-megamenu-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'tahefobu_mega_menu_panel_shadow',
				'selector' => '{{WRAPPER}} .tahefobu-megamenu-panel',
			]
		);

		$this->add_control(
			'tahefobu_mega_menu_panel_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'header-footer-builder-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => 4,
					'right'    => 4,
					'bottom'   => 4,
					'left'     => 4,
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .tahefobu-megamenu-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'tahefobu_mega_menu_mobile_section',
			[
				'label'     => esc_html__( 'Mobile Menu', 'header-footer-builder-for-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'tahefobu_mega_menu_responsive' => 'yes',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_toggle_color',
			[
				'label'     => esc_html__( 'Toggle Color', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#333333',
				'selectors' => [
					'{{WRAPPER}} .tahefobu-mega-toggle-line' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_toggle_size',
			[
				'label'      => esc_html__( 'Toggle Size (px)', 'header-footer-builder-for-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => [
					'size' => 32,
				],
				'range'      => [
					'px' => [
						'min' => 20,
						'max' => 80,
					],
				],
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .tahefobu-mega-toggle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_mobile_bg',
			[
				'label'     => esc_html__( 'Mobile Menu Background', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .tahefobu-mega-mobile-menu' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_mobile_item_color',
			[
				'label'     => esc_html__( 'Menu Item Color', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#333333',
				'selectors' => [
					'{{WRAPPER}} .tahefobu-mega-mobile-menu a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'tahefobu_mega_mobile_item_hover_color',
			[
				'label'     => esc_html__( 'Menu Item Hover Color', 'header-footer-builder-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#7c3aed',
				'selectors' => [
					'{{WRAPPER}} .tahefobu-mega-mobile-menu a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$menus = $this->tahefobu_get_menus();
		if ( empty( $menus ) || ! class_exists( 'TAHEFOBU_Mega_Menu_Walker' ) ) {
			return;
		}

		$settings = $this->get_settings_for_display();

		$menu_slug = isset( $settings['tahefobu_mega_menu_select'] ) ? $settings['tahefobu_mega_menu_select'] : '';
		if ( empty( $menu_slug ) ) {
			return;
		}

		$trigger   = isset( $settings['tahefobu_mega_menu_trigger'] ) ? $settings['tahefobu_mega_menu_trigger'] : 'hover';
		$responsive = isset( $settings['tahefobu_mega_menu_responsive'] ) && 'yes' === $settings['tahefobu_mega_menu_responsive'];

		// Desktop menu (mega panels enabled).
		$desktop_walker = new TAHEFOBU_Mega_Menu_Walker();
		$desktop_walker->is_mobile = false;

		$desktop_args = [
			'echo'         => false,
			'menu'         => $menu_slug,
			'menu_class'   => 'tahefobu-mega-nav-menu',
			'menu_id'      => 'tahefobu-mega-menu-' . $this->get_id(),
			'container'    => '',
			'fallback_cb'  => '__return_empty_string',
			'walker'       => $desktop_walker,
		];

		$menu_html = wp_nav_menu( $desktop_args );

		if ( empty( $menu_html ) ) {
			return;
		}

		echo '<nav class="tahefobu-mega-menu-container tahefobu-mega-trigger-' . esc_attr( $trigger ) . ( $responsive ? ' tahefobu-mega-responsive' : '' ) . '">';

		// Hamburger toggle (shown on mobile via CSS).
		if ( $responsive ) {
			echo '<div class="tahefobu-mega-toggle-wrap">';
			echo '<button type="button" class="tahefobu-mega-toggle" aria-label="' . esc_attr__( 'Toggle menu', 'header-footer-builder-for-elementor' ) . '" aria-expanded="false">';
			echo '<span class="tahefobu-mega-toggle-line"></span>';
			echo '<span class="tahefobu-mega-toggle-line"></span>';
			echo '<span class="tahefobu-mega-toggle-line"></span>';
			echo '</button>';
			echo '</div>';
		}

		// Desktop menu.
		echo '<div class="tahefobu-mega-desktop-menu">';
		echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu output
		echo '</div>';

		// Mobile menu (mega panels disabled — shown when the toggle is active).
		if ( $responsive ) {
			$mobile_walker = new TAHEFOBU_Mega_Menu_Walker();
			$mobile_walker->is_mobile = true;

			$mobile_args = [
				'echo'         => false,
				'menu'         => $menu_slug,
				'menu_class'   => 'tahefobu-mega-mobile-nav',
				'menu_id'      => 'tahefobu-mega-mobile-' . $this->get_id(),
				'container'    => '',
				'fallback_cb'  => '__return_empty_string',
				'walker'       => $mobile_walker,
				'depth'        => 0,
			];

			$mobile_html = wp_nav_menu( $mobile_args );
			echo '<div class="tahefobu-mega-mobile-menu">';
			echo $mobile_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu output
			echo '</div>';
		}

		echo '</nav>';
	}
}
