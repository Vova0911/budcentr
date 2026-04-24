<?php
/**
 * Class to include Colors customize options.
 *
 * Class WebShop_Customize_Colors_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include Colors customize options.
 *
 * Class WebShop_Customize_Colors_Options
 */
class WebShop_Customize_Colors_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_primary_color_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Primary Colors', 'webshop' ),
				'section'  => 'webshop_global_colors_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_primary_color',
				'default'  => '#C7AB62',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Primary Color', 'webshop' ),
				'section'  => 'webshop_global_colors_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_base_color',
				'default'  => '#181818',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Base Color', 'webshop' ),
				'section'  => 'webshop_global_colors_section',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_headings_color_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Headings', 'webshop' ),
				'section'  => 'webshop_global_colors_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_headings_color',
				'default'  => '#181818',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Headings', 'webshop' ),
				'section'  => 'webshop_global_colors_section',
				'priority' => 50,
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Colors_Options();
