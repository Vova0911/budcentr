<?php
/**
 * Class to include site identity customize options.
 *
 * Class WebShop_Customize_Site_Identity_Options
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
 * Class WebShop_Customize_Site_Identity_Options
 */
class WebShop_Customize_Site_Identity_Options extends WebShop_Customize_Base_Option {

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
				'name'        => 'webshop_retina_logo',
				'type'        => 'control',
				'control'     => 'image',
				'label'       => esc_html__( 'Retina Logo', 'webshop' ),
				'description' => esc_html__( 'Upload 2X times the size of your current logo. Eg: If your current logo size is 115*50 then upload 230*100 sized logo.', 'webshop' ),
				'section'     => 'title_tagline',
				'priority'    => 7,
			),

			array(
				'name'        => 'webshop_site_logo_height',
				'default'     => '',
				'suffix'      => 'px',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Logo Height', 'webshop' ),
				'section'     => 'title_tagline',
				'priority'    => 7,
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 1,
				),
			),

			array(
				'name'     => 'webshop_site_identity_colors_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Colors', 'webshop' ),
				'section'  => 'title_tagline',
				'priority' => 15,
			),

			array(
				'name'     => 'webshop_site_title_colors_group',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'label'    => esc_html__( 'Site Title', 'webshop' ),
				'section'  => 'title_tagline',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_site_title_color',
				'default'  => '#181818',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_site_title_colors_group',
				'tab'      => esc_html__( 'Normal', 'webshop' ),
				'section'  => 'title_tagline',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_site_title_hover_color',
				'default'  => '#C7AB62',
				'type'     => 'sub-control',
				'control'  => 'webshop-color',
				'parent'   => 'webshop_site_title_colors_group',
				'tab'      => esc_html__( 'Hover', 'webshop' ),
				'section'  => 'title_tagline',
				'priority' => 20,
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Site_Identity_Options();
