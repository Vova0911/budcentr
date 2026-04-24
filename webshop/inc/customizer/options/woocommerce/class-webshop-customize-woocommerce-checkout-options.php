<?php
/**
 * Class to include WooCommerce checkout customize options.
 *
 * Class WebShop_Customize_WooCommerce_Checkout_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include WooCommerce checkout customize options.
 *
 * Class WebShop_Customize_WooCommerce_Checkout_Options
 */
class WebShop_Customize_WooCommerce_Checkout_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_checkout_distraction_free_view',
				'default'  => false,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Distraction-Free View', 'webshop' ),
				'section'  => 'woocommerce_checkout',
				'priority' => 1,
			),
		);

		return array_merge( $options, $configs );
	}
}

return new WebShop_Customize_WooCommerce_Checkout_Options();
