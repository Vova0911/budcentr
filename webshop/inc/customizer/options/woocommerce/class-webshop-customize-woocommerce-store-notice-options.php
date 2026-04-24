<?php
/**
 * Class to include WooCommerce store notice customize options.
 *
 * Class WebShop_Customize_WooCommerce_Store_Notice_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include WooCommerce store notice customize options.
 *
 * Class WebShop_Customize_WooCommerce_Store_Notice_Options
 */
class WebShop_Customize_WooCommerce_Store_Notice_Options extends WebShop_Customize_Base_Option {

	/**
	 * Include customize options.
	 *
	 * @param array                 $options      Customize options provided via the theme.
	 * @param \WP_Customize_Manager $wp_customize Theme Customizer object.
	 *
	 * @return mixed|void Customizer options for registering panels, sections as well as controls.
	 */
	public function register_options( $options, $wp_customize ) {

		$is_store_notice_showing = function() {

			if ( function_exists( 'is_store_notice_showing' ) && is_store_notice_showing() ) {
				return true;
			}

			return false;
		};

		$configs = array(

			array(
				'name'            => 'webshop_store_notice_layout_heading',
				'type'            => 'control',
				'control'         => 'webshop-title',
				'label'           => esc_html__( 'Layout', 'webshop' ),
				'section'         => 'woocommerce_store_notice',
				'priority'        => 20,
				'active_callback' => $is_store_notice_showing,
			),

			array(
				'name'            => 'webshop_store_notice_alignment',
				'default'         => 'left',
				'type'            => 'control',
				'control'         => 'select',
				'label'           => esc_html__( 'Alignment', 'webshop' ),
				'section'         => 'woocommerce_store_notice',
				'priority'        => 25,
				'choices'         => array(
					'left'  => esc_html__( 'Left', 'webshop' ),
					'right' => esc_html__( 'Right', 'webshop' ),
				),
				'active_callback' => $is_store_notice_showing,
			),

			array(
				'name'            => 'webshop_store_notice_colors_heading',
				'type'            => 'control',
				'control'         => 'webshop-title',
				'label'           => esc_html__( 'Colors', 'webshop' ),
				'section'         => 'woocommerce_store_notice',
				'priority'        => 30,
				'active_callback' => $is_store_notice_showing,
			),

			array(
				'name'            => 'webshop_store_notice_text_color',
				'default'         => '',
				'type'            => 'control',
				'control'         => 'webshop-color',
				'label'           => esc_html__( 'Text', 'webshop' ),
				'section'         => 'woocommerce_store_notice',
				'priority'        => 35,
				'active_callback' => $is_store_notice_showing,
			),

			array(
				'name'            => 'webshop_store_notice_link_color',
				'default'         => '',
				'type'            => 'control',
				'control'         => 'webshop-color',
				'label'           => esc_html__( 'Link', 'webshop' ),
				'section'         => 'woocommerce_store_notice',
				'priority'        => 40,
				'active_callback' => $is_store_notice_showing,
			),

			array(
				'name'            => 'webshop_store_notice_bg_color',
				'default'         => '',
				'type'            => 'control',
				'control'         => 'webshop-color',
				'label'           => esc_html__( 'Background', 'webshop' ),
				'section'         => 'woocommerce_store_notice',
				'priority'        => 45,
				'active_callback' => $is_store_notice_showing,
			),
		);

		return array_merge( $options, $configs );
	}
}

return new WebShop_Customize_WooCommerce_Store_Notice_Options();
