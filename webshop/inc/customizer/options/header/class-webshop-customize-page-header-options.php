<?php
/**
 * Class to include page header customize options.
 *
 * Class WebShop_Customize_Page_Header_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include page header customize options.
 *
 * Class WebShop_Customize_Page_Header_Options
 */
class WebShop_Customize_Page_Header_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_page_header_title_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Title', 'webshop' ),
				'section'  => 'webshop_page_header_section',
				'priority' => 5,
			),

			array(
				'name'     => 'webshop_page_header_title',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_page_header_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_breadcrumbs_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Breadcrumbs', 'webshop' ),
				'section'  => 'webshop_page_header_section',
				'priority' => 15,
			),

			array(
				'name'     => 'webshop_breadcrumbs',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_page_header_section',
				'priority' => 20,
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Page_Header_Options();
