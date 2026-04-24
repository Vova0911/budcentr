<?php
/**
 * Class to include secondary header customize options.
 *
 * Class WebShop_Customize_Secondary_Header_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include secondary header customize options.
 *
 * Class WebShop_Customize_Secondary_Header_Options
 */
class WebShop_Customize_Secondary_Header_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_toggle_button_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Toggle Button', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_toggle_button_bg_color',
				'default'  => '#EBEBEC',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Background Color', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_toggle_button_text_color_group',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 60,
			),

			array(
				'name'     => 'webshop_toggle_button_text_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_toggle_button_text_color_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 60,
			),

			array(
				'name'     => 'webshop_toggle_button_text_hover_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_toggle_button_text_color_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 60,
			),

			array(
				'name'     => 'webshop_secondary_menu_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Secondary Menu', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 70,
			),

			array(
				'name'     => 'webshop_secondary_menu_bg_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Background Color', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 70,
			),

			array(
				'name'     => 'webshop_secondary_menu_text_color_group',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 80,
			),

			array(
				'name'     => 'webshop_secondary_menu_text_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_secondary_menu_text_color_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 80,
			),

			array(
				'name'     => 'webshop_secondary_menu_text_hover_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_secondary_menu_text_color_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 80,
			),

			array(
				'name'     => 'webshop_secondary_menu_text_active_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_secondary_menu_text_color_group',
				'tab'      => esc_html__( 'Active', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 80,
			),

			array(
				'name'     => 'webshop_secondary_menu_item_hover_background_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Item Hover Background', 'webshop' ),
				'section'  => 'webshop_secondary_menu_section',
				'priority' => 90,
			),

			array(
				'name'     => 'webshop_secondary_header_colors_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_secondary_header_general_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_secondary_header_bg_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Background', 'webshop' ),
				'section'  => 'webshop_secondary_header_general_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_primary_menu_color_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Menu', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_primary_menu_text_color_group',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_primary_menu_text_color',
				'default'  => '#181818',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_primary_menu_text_color_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_primary_menu_text_hover_color',
				'default'  => '#C7AB62',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_primary_menu_text_color_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_primary_menu_text_active_color',
				'default'  => '#C7AB62',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_primary_menu_text_color_group',
				'tab'      => esc_html__( 'Active', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_sub_menu_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Sub Menu', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_sub_menu_text_color_group',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_sub_menu_text_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_sub_menu_text_color_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_sub_menu_text_hover_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_sub_menu_text_color_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_sub_menu_text_active_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_sub_menu_text_color_group',
				'tab'      => esc_html__( 'Active', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_sub_menu_bg_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Background Color', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_hamburger_icon_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Hamburger Icon', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 60,
			),

			array(
				'name'     => 'webshop_hamburger_icon_color_group',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Color', 'webshop' ),
				'section'  => 'webshop_primary_menu_section',
				'priority' => 60,
			),

			array(
				'name'     => 'webshop_hamburger_icon_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'parent'   => 'webshop_hamburger_icon_color_group',
				'section'  => 'webshop_primary_menu_section',
				'priority' => 70,
			),

			array(
				'name'     => 'webshop_hamburger_icon_hover_color',
				'default'  => '',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'parent'   => 'webshop_hamburger_icon_color_group',
				'section'  => 'webshop_primary_menu_section',
				'priority' => 80,
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Secondary_Header_Options();
