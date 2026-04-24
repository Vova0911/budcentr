<?php
/**
 * Class to include sidebar layout customize options.
 *
 * Class WebShop_Customize_Sidebar_Layout_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include sidebar layout customize options.
 *
 * Class WebShop_Customize_Sidebar_Layout_Options
 */
class WebShop_Customize_Sidebar_Layout_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_sidebar_layout_default',
				'default'  => 'right',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Default', 'webshop' ),
				'section'  => 'webshop_sidebar_layout_section',
				'priority' => 10,
				'choices'  => array(
					'right'      => esc_html__( 'Right Sidebar', 'webshop' ),
					'no-sidebar' => esc_html__( 'No Sidebar', 'webshop' ),
				),
			),

			array(
				'name'     => 'webshop_sidebar_layout_archive',
				'default'  => 'default',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Archive', 'webshop' ),
				'section'  => 'webshop_sidebar_layout_section',
				'priority' => 30,
				'choices'  => $this->layout_choices(),
			),

			array(
				'name'     => 'webshop_sidebar_layout_page',
				'default'  => 'default',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Page', 'webshop' ),
				'section'  => 'webshop_sidebar_layout_section',
				'priority' => 40,
				'choices'  => $this->layout_choices(),
			),

			array(
				'name'     => 'webshop_sidebar_layout_single_post',
				'default'  => 'default',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Single Post', 'webshop' ),
				'section'  => 'webshop_sidebar_layout_section',
				'priority' => 50,
				'choices'  => $this->layout_choices() + array(
					'centered' => esc_html__( 'Centered', 'webshop' ),
				),
			),

		);

		$options = array_merge( $options, $configs );

		if ( WS_Utils::is_wc_active() ) {

			$configs[] = array(
				'name'     => 'webshop_sidebar_layout_wc',
				'default'  => 'default',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'WooCommerce', 'webshop' ),
				'section'  => 'webshop_sidebar_layout_section',
				'priority' => 60,
				'choices'  => $this->layout_choices( true ),
			);

			$configs[] = array(
				'name'     => 'webshop_sidebar_layout_single_product',
				'default'  => 'default',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Single Product', 'webshop' ),
				'section'  => 'webshop_sidebar_layout_section',
				'priority' => 70,
				'choices'  => $this->layout_choices( true ),
			);

			$options = array_merge( $options, $configs );
		}

		return $options;
	}

	/**
	 * Get sidebar layout choices.
	 *
	 * @param false $is_woocommerce Usage on WC options.
	 * @return mixed|void
	 */
	public function layout_choices( $is_woocommerce = false ) {

		$choices = array(
			'default'    => esc_html__( 'Default', 'webshop' ),
			'right'      => $is_woocommerce ? esc_html__( 'WooCommerce Right Sidebar', 'webshop' ) : esc_html__( 'Right Sidebar', 'webshop' ),
			'no-sidebar' => esc_html__( 'No Sidebar', 'webshop' ),
		);

		/**
		 * Filter for layout choices.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_layout_choices', $choices, $is_woocommerce );
	}
}

return new WebShop_Customize_Sidebar_Layout_Options();
