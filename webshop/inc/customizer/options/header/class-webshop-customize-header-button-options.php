<?php
/**
 * Class to include site identity customize options.
 *
 * Class WebShop_Customize_Header_Button_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include site identity customize options.
 *
 * Class WebShop_Customize_Header_Button_Options
 */
class WebShop_Customize_Header_Button_Options extends WebShop_Customize_Base_Option {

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

			// CTA.
			array(
				'name'     => 'webshop_header_button_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Button', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 10,
			),

			array(
				'name'      => 'webshop_header_button_text',
				'default'   => '',
				'type'      => 'control',
				'control'   => 'text',
				'label'     => esc_html__( 'Text', 'webshop' ),
				'section'   => 'webshop_header_button_section',
				'transport' => 'postMessage',
				'partial'   => array(
					'selector'        => '.ws-header-button',
					'render_callback' => 'WebShop_Customizer_Partials::render_customize_partial_header_button_text',
				),
				'priority'  => 15,
			),

			array(
				'name'        => 'webshop_header_button_link',
				'default'     => '',
				'type'        => 'control',
				'control'     => 'text',
				'label'       => esc_html__( 'Link', 'webshop' ),
				'section'     => 'webshop_header_button_section',
				'priority'    => 20,
				'input_attrs' => array(
					'placeholder' => esc_attr__( 'https://example.com', 'webshop' ),
				),
			),

			array(
				'name'     => 'webshop_header_button_target',
				'default'  => 0,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Open Link in a New Tab', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 25,
			),

			array(
				'name'     => 'webshop_header_button_colors_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Colors', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_header_button_text_color_group',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Text', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 35,
			),

			array(
				'name'     => 'webshop_header_button_text_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_header_button_text_color_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_header_button_text_hover_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_header_button_text_color_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 45,
			),

			array(
				'name'     => 'webshop_header_button_bg_group',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Background', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_header_button_bg_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_header_button_bg_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 55,
			),

			array(
				'name'     => 'webshop_header_button_bg_hover_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_header_button_bg_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'webshop_header_button_section',
				'priority' => 60,
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Header_Button_Options();
