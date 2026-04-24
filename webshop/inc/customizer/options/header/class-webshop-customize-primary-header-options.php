<?php
/**
 * Class to include primary header customize options.
 *
 * Class WebShop_Customize_Primary_Header_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include primary header customize options.
 *
 * Class WebShop_Customize_Primary_Header_Options
 */
class WebShop_Customize_Primary_Header_Options extends WebShop_Customize_Base_Option {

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

			array(
				'name'     => 'webshop_primary_header_colors_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_primary_header_general_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_primary_header_bg_color',
				'default'  => '#f8f8f8',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Background Color', 'webshop' ),
				'section'  => 'webshop_primary_header_general_section',
				'priority' => 20,
			),

			array(
				'name'      => 'webshop_header_search_text',
				'default'   => WS_Utils::is_wc_active() ? __( 'What are you looking for…', 'webshop' ) : __( 'Search &hellip;', 'webshop' ),
				'type'      => 'control',
				'control'   => 'text',
				'label'     => esc_html__( 'Text', 'webshop' ),
				'section'   => 'webshop_header_search_section',
				'transport' => 'postMessage',
				'priority'  => 10,
			),
		);

		$options = array_merge( $options, $configs );

		if ( WS_Utils::is_wc_active() ) {

			// Account.
			$configs[] = array(
				'name'     => 'webshop_header_wc_account_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Account', 'webshop' ),
				'section'  => 'webshop_header_actions_section',
				'priority' => 10,
			);

			$configs[] = array(
				'name'     => 'webshop_header_wc_account',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_header_actions_section',
				'priority' => 20,
			);

			// Cart.
			$configs[] = array(
				'name'     => 'webshop_header_cart_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Cart', 'webshop' ),
				'section'  => 'webshop_header_actions_section',
				'priority' => 30,
			);

			$configs[] = array(
				'name'     => 'webshop_header_cart',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_header_actions_section',
				'priority' => 40,
			);

			$configs[] = array(
				'name'       => 'webshop_header_mini_cart',
				'default'    => true,
				'type'       => 'control',
				'control'    => 'webshop-toggle',
				'label'      => esc_html__( 'Mini Cart', 'webshop' ),
				'section'    => 'webshop_header_actions_section',
				'priority'   => 50,
				'dependency' => array(
					'webshop_header_cart',
					'==',
					true,
				),
			);

			$configs[] = array(
				'name'       => 'webshop_header_cart_content_top_divider',
				'type'       => 'control',
				'control'    => 'webshop-divider',
				'section'    => 'webshop_header_actions_section',
				'priority'   => 60,
				'dependency' => array(
					'webshop_header_cart',
					'==',
					true,
				),
			);

			$configs[] = array(
				'name'       => 'webshop_header_cart_content_heading',
				'default'    => true,
				'type'       => 'control',
				'control'    => 'webshop-heading',
				'label'      => esc_html__( 'Content', 'webshop' ),
				'section'    => 'webshop_header_actions_section',
				'priority'   => 70,
				'dependency' => array(
					'webshop_header_cart',
					'==',
					true,
				),
			);

			$configs[] = array(
				'name'       => 'webshop_header_cart_amount',
				'default'    => true,
				'type'       => 'control',
				'control'    => 'webshop-toggle',
				'label'      => esc_html__( 'Amount', 'webshop' ),
				'section'    => 'webshop_header_actions_section',
				'priority'   => 80,
				'dependency' => array(
					'webshop_header_cart',
					'==',
					true,
				),
			);

			$configs[] = array(
				'name'       => 'webshop_header_cart_items_count',
				'default'    => true,
				'type'       => 'control',
				'control'    => 'webshop-toggle',
				'label'      => esc_html__( 'Number of Items', 'webshop' ),
				'section'    => 'webshop_header_actions_section',
				'priority'   => 90,
				'dependency' => array(
					'webshop_header_cart',
					'==',
					true,
				),
			);

			// Wishlist.
			$configs[] = array(
				'name'     => 'webshop_header_wishlist_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Wishlist', 'webshop' ),
				'section'  => 'webshop_header_actions_section',
				'priority' => 95,
			);

			$configs[] = array(
				'name'     => 'webshop_header_wc_wishlist',
				'default'  => false,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_header_actions_section',
				'priority' => 100,
			);

			$options = array_merge( $options, $configs );
		}

		return $options;
	}
}

return new WebShop_Customize_Primary_Header_Options();
