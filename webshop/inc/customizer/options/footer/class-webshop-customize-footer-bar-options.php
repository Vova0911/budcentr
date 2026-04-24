<?php
/**
 * Class to include footer bar customize options.
 *
 * Class WebShop_Customize_Footer_Bar_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include footer bar customize options.
 *
 * Class WebShop_Customize_Footer_Bar_Options
 */
class WebShop_Customize_Footer_Bar_Options extends WebShop_Customize_Base_Option {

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
				'name'        => 'webshop_footer_copyright_heading',
				'type'        => 'control',
				'control'     => 'webshop-title',
				'label'       => esc_html__( 'Copyright', 'webshop' ),
				'description' => esc_html__( 'Available Placeholders: {copyright} {site-title} {year} {theme-credit}', 'webshop' ),
				'section'     => 'webshop_footer_bar_section',
			),

			array(
				'name'      => 'webshop_footer_copyright',
				'default'   => sprintf(
					/* translators: 1: Copyright, 2: Site title, 3: Current year, 4: Theme credit */
					esc_html__( '%1$s %2$s %3$s | %4$s', 'webshop' ),
					'{copyright}',
					'{site-title}',
					'{year}',
					'{theme-credit}'
				),
				'type'      => 'control',
				'control'   => 'webshop-editor',
				'section'   => 'webshop_footer_bar_section',
				'transport' => 'postMessage',
				'partial'   => array(
					'selector'        => '.ws-footer-bar-section-1',
					'render_callback' => 'WebShop_Customizer_Partials::render_customize_partial_footer_bar_section_one_html',
				),
			),

			// Section Two.
			array(
				'name'    => 'webshop_footer_bar_logos_heading',
				'type'    => 'control',
				'control' => 'webshop-title',
				'label'   => esc_html__( 'Logos', 'webshop' ),
				'section' => 'webshop_footer_bar_section',
			),

			array(
				'name'      => 'webshop_footer_bar_logos_label',
				'type'      => 'control',
				'control'   => 'text',
				'label'     => esc_html__( 'Label', 'webshop' ),
				'section'   => 'webshop_footer_bar_section',
				'transport' => 'postMessage',
				'partial'   => array(
					'selector'        => '.ws-footer-bar-section-2 span',
					'render_callback' => 'WebShop_Customizer_Partials::render_customize_partial_footer_bar_logos_label',
				),
			),

			array(
				'name'        => 'webshop_footer_bar_logos',
				'type'        => 'control',
				'control'     => 'image',
				'label'       => esc_html__( 'Logos', 'webshop' ),
				'description' => esc_html__( 'Suitable for image with payment gateways logo collection', 'webshop' ),
				'section'     => 'webshop_footer_bar_section',
			),

			// Colors.
			array(
				'name'    => 'webshop_footer_bar_colors_heading',
				'type'    => 'control',
				'control' => 'webshop-title',
				'label'   => esc_html__( 'Colors', 'webshop' ),
				'section' => 'webshop_footer_bar_section',
			),

			array(
				'name'    => 'webshop_footer_bar_background_color',
				'default' => '',
				'type'    => 'control',
				'control' => 'webshop-color',
				'label'   => esc_html__( 'Background Color', 'webshop' ),
				'section' => 'webshop_footer_bar_section',
			),

			array(
				'name'    => 'webshop_footer_bar_text_color',
				'default' => '',
				'type'    => 'control',
				'control' => 'webshop-color',
				'label'   => esc_html__( 'Text Color', 'webshop' ),
				'section' => 'webshop_footer_bar_section',
			),

			array(
				'name'    => 'webshop_footer_bar_link_color',
				'default' => '',
				'type'    => 'control',
				'control' => 'webshop-color',
				'label'   => esc_html__( 'Link Color', 'webshop' ),
				'section' => 'webshop_footer_bar_section',
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}
}

return new WebShop_Customize_Footer_Bar_Options();
