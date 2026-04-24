<?php
/**
 * Class to register panels and sections for customize options.
 *
 * Class WebShop_Customizer_Register_Section_Panel
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to register panels and sections for customize options.
 *
 * Class WebShop_Customizer_Register_Section_Panel
 */
class WebShop_Customizer_Register_Section_Panel extends WebShop_Customize_Base_Option {

	/**
	 * Include customize options.
	 *
	 * @param array                 $options      Customize options provided via the theme.
	 * @param \WP_Customize_Manager $wp_customize Theme Customizer object.
	 *
	 * @return mixed|void Customizer options for registering panels, sections as well as controls.
	 */
	public function register_options( $options, $wp_customize ) {

		$configs = array(

			/**
			 * Panels.
			 */
			array(
				'name'     => 'webshop_global_panel',
				'type'     => 'panel',
				'title'    => esc_html__( 'Global', 'webshop' ),
				'priority' => 5,
			),

			array(
				'name'     => 'webshop_header_panel',
				'type'     => 'panel',
				'title'    => esc_html__( 'Header', 'webshop' ),
				'priority' => 5,
			),

			array(
				'name'     => 'webshop_content_panel',
				'type'     => 'panel',
				'title'    => esc_html__( 'Content', 'webshop' ),
				'priority' => 5,
			),

			array(
				'name'     => 'webshop_footer_panel',
				'type'     => 'panel',
				'title'    => esc_html__( 'Footer', 'webshop' ),
				'priority' => 5,
			),

			/**
			 * Global.
			 */
			// Colors.
			array(
				'name'     => 'webshop_global_colors_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Colors', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'priority' => 10,
			),

			// Layout.
			array(
				'name'     => 'webshop_layout_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Layout', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_container_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Container', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'section'  => 'webshop_layout_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_sidebar_layout_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Sidebar Layout', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'section'  => 'webshop_layout_section',
				'priority' => 20,
			),

			// Typography.
			array(
				'name'     => 'webshop_global_typography_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Typography', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_base_typography_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Base', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'section'  => 'webshop_global_typography_section',
			),

			array(
				'name'     => 'webshop_headings_typography_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Headings', 'webshop' ),
				'panel'    => 'webshop_global_panel',
				'section'  => 'webshop_global_typography_section',
			),

			/**
			 * Header.
			 */
			array(
				'name'     => 'title_tagline',
				'type'     => 'section',
				'title'    => esc_html__( 'Site Identity', 'webshop' ),
				'panel'    => 'webshop_header_panel',
				'priority' => 5,
			),

			array(
				'name'     => 'webshop_primary_header_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Primary Header', 'webshop' ),
				'panel'    => 'webshop_header_panel',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_primary_header_general_section',
				'type'     => 'section',
				'title'    => esc_html__( 'General', 'webshop' ),
				'section'  => 'webshop_primary_header_section',
				'panel'    => 'webshop_header_panel',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_header_search_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Search', 'webshop' ),
				'section'  => 'webshop_primary_header_section',
				'panel'    => 'webshop_header_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_header_actions_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Header Actions', 'webshop' ),
				'section'  => 'webshop_primary_header_section',
				'panel'    => 'webshop_header_panel',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_secondary_header_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Secondary Header', 'webshop' ),
				'panel'    => 'webshop_header_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_secondary_header_general_section',
				'type'     => 'section',
				'title'    => esc_html__( 'General', 'webshop' ),
				'section'  => 'webshop_secondary_header_section',
				'panel'    => 'webshop_header_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_primary_menu_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Primary Menu', 'webshop' ),
				'section'  => 'webshop_secondary_header_section',
				'panel'    => 'webshop_header_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_secondary_menu_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Secondary Menu', 'webshop' ),
				'section'  => 'webshop_secondary_header_section',
				'panel'    => 'webshop_header_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_header_button_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Header Button', 'webshop' ),
				'panel'    => 'webshop_header_panel',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_page_header_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Page Header', 'webshop' ),
				'panel'    => 'webshop_header_panel',
				'priority' => 40,
			),

			/**
			 * Content.
			 */
			// Primary Header.
			array(
				'name'     => 'webshop_blog_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Blog', 'webshop' ),
				'panel'    => 'webshop_content_panel',
				'priority' => 10,
			),

			/**
			 * Content.
			 */
			// Single Post.
			array(
				'name'     => 'webshop_single_post_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Single Post', 'webshop' ),
				'panel'    => 'webshop_content_panel',
				'priority' => 10,
			),

			/**
			 * Footer.
			 */
			// Footer Column.
			array(
				'name'     => 'webshop_footer_column_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Footer Column', 'webshop' ),
				'panel'    => 'webshop_footer_panel',
				'priority' => 10,
			),

			// Footer Column.
			array(
				'name'     => 'webshop_footer_column_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Footer Column', 'webshop' ),
				'panel'    => 'webshop_footer_panel',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_footer_bar_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Footer Bar', 'webshop' ),
				'panel'    => 'webshop_footer_panel',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_scroll_to_top',
				'type'     => 'section',
				'title'    => esc_html__( 'Scroll to Top', 'webshop' ),
				'panel'    => 'webshop_footer_panel',
				'priority' => 30,
			),

			array(
				'name'             => 'webshop_panel_separator',
				'type'             => 'section',
				'priority'         => 75,
				'section_callback' => 'WebShop_WP_Customize_Separator',
			),
		);

		$options = array_merge( $options, $configs );

		if ( WS_Utils::is_wc_active() ) {

			$configs[] = array(
				'name'     => 'webshop_woocommerce_shop_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Shop', 'webshop' ),
				'panel'    => 'woocommerce',
				'priority' => 1,
			);

			$configs[] = array(
				'name'     => 'webshop_woocommerce_single_product_section',
				'type'     => 'section',
				'title'    => esc_html__( 'Single Product', 'webshop' ),
				'panel'    => 'woocommerce',
				'priority' => 2,
			);

			$options = array_merge( $options, $configs );
		}

		return $options;
	}
}

return new WebShop_Customizer_Register_Section_Panel();
