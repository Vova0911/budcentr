<?php
/**
 * Class to include footer column customize options.
 *
 * Class WebShop_Customize_Footer_Column_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include footer column customize options.
 *
 * Class WebShop_Customize_Footer_Column_Options
 */
class WebShop_Customize_Footer_Column_Options extends WebShop_Customize_Base_Option {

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

			// Layouts.
			array(
				'name'       => 'webshop_footer_column_layout',
				'default'    => '4',
				'type'       => 'control',
				'control'    => 'webshop-radio-image',
				'label'      => esc_html__( 'Layout', 'webshop' ),
				'section'    => 'webshop_footer_column_section',
				'image_col'  => 2,
				'choices'    => array(
					'footer-col--1' => array(
						'label' => '',
						'url'   => get_template_directory_uri() . '/assets/img/one-column.png',
					),
					'footer-col--2' => array(
						'label' => '',
						'url'   => get_template_directory_uri() . '/assets/img/two-columns.png',
					),
					'footer-col--3' => array(
						'label' => '',
						'url'   => get_template_directory_uri() . '/assets/img/three-columns.png',
					),
					'footer-col--4' => array(
						'label' => '',
						'url'   => get_template_directory_uri() . '/assets/img/four-columns.png',
					),
				),
				'priority'   => 5,
			),

			array(
				'name'          => 'webshop_footer_widget',
				'type'          => 'control',
				'control'       => 'webshop-navigate',
				'section'       => 'webshop_footer_column_section',
				'navigate_info' => array(
					'target_container' => 'section',
					'target_id'        => 'sidebar-widgets-ws-footer-1',
					'target_label'     => esc_html__( 'Footer Widget', 'webshop' ),
				),
				'priority'      => 6,
			),

			// Colors.
			array(
				'name'     => 'webshop_footer_column_colors_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Colors', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_footer_column_bg_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Background Color', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_footer_column_heading_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Heading Color', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_footer_column_text_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Text Color', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_footer_column_link_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Link Color', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_footer_column_list_link_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'List Link Color', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 60,
			),

			array(
				'name'     => 'webshop_footer_column_list_sep_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'List Separator', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 70,
			),

			array(
				'name'     => 'webshop_footer_column_list_sep',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_footer_column_section',
				'priority' => 80,
			),

			array(
				'name'       => 'webshop_footer_column_list_sep_color',
				'default'    => '',
				'type'       => 'control',
				'control'    => 'webshop-color',
				'label'      => esc_html__( 'Color', 'webshop' ),
				'section'    => 'webshop_footer_column_section',
				'priority'   => 90,
				'dependency' => array(
					'webshop_footer_column_list_sep',
					'==',
					true,
				),
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Footer_Column_Options();
