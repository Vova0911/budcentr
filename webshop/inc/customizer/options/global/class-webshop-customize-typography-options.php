<?php
/**
 * Class to include Typography General customize options.
 *
 * Class WebShop_Customize_Typography_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.3
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class to include Typography General customize options.
 *
 * Class WebShop_Customize_Typography_Options
 */
class WebShop_Customize_Typography_Options extends WebShop_Customize_Base_Option {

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

			/**
			 * Base.
			 */
			array(
				'name'     => 'webshop_body_typography_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Body', 'webshop' ),
				'section'  => 'webshop_base_typography_section',
				'priority' => 5,
			),

			array(
				'name'        => 'webshop_base_typography',
				'default'     => array(
					'font-family'    => 'default',
					'font-weight'    => 'regular',
					'subsets'        => array( 'latin' ),
					'font-size'      => array(
						'desktop' => '1.6',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height'    => array(
						'desktop' => '1.5',
						'tablet'  => '',
						'mobile'  => '',
					),
					'letter-spacing' => array(
						'desktop' => '',
						'tablet'  => '',
						'mobile'  => '',
					),
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'      => array(
							'step' => 0.1,
							'min'  => 1,
							'max'  => 3.6,
						),
						'line-height'    => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
						'letter-spacing' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 4,
						),
					),
					'tablet'  => array(
						'font-size'      => array(
							'step' => 0.1,
							'min'  => 1,
							'max'  => 3.6,
						),
						'line-height'    => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
						'letter-spacing' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 4,
						),
					),
					'mobile'  => array(
						'font-size'      => array(
							'step' => 0.1,
							'min'  => 1,
							'max'  => 3.6,
						),
						'line-height'    => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
						'letter-spacing' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 4,
						),
					),
				),
				'type'        => 'control',
				'control'     => 'webshop-typography',
				'section'     => 'webshop_base_typography_section',
				'priority'    => 5,
			),

			/**
			 * Headings.
			 */
			array(
				'name'     => 'webshop_headings_typography_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Headings', 'webshop' ),
				'section'  => 'webshop_headings_typography_section',
				'priority' => 5,
			),

			array(
				'name'        => 'webshop_headings_typography',
				'default'     => array(
					'font-family'    => 'default',
					'font-weight'    => 'regular',
					'subsets'        => array( 'latin' ),
					'line-height'    => array(
						'desktop' => '',
						'tablet'  => '',
						'mobile'  => '',
					),
					'letter-spacing' => array(
						'desktop' => '',
						'tablet'  => '',
						'mobile'  => '',
					),
					'font-style'     => 'normal',
					'text-transform' => 'none',
				),
				'input_attrs' => array(
					'desktop' => array(
						'line-height'    => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
						'letter-spacing' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 4,
						),
					),
					'tablet'  => array(
						'line-height'    => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
						'letter-spacing' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 4,
						),
					),
					'mobile'  => array(
						'line-height'    => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
						'letter-spacing' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 4,
						),
					),
				),
				'type'        => 'control',
				'control'     => 'webshop-typography',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 15,
			),

			// Separator.
			array(
				'name'     => 'webshop_headings_typography_separator',
				'type'     => 'control',
				'control'  => 'webshop-divider',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 20,
			),

			/**
			 * H1.
			 */
			array(
				'name'     => 'webshop_h1_typography_group',
				'label'    => esc_html__( 'H1', 'webshop' ),
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 25,
			),

			array(
				'name'        => 'webshop_h1_typography',
				'default'     => array(
					'font-family'    => 'default',
					'font-weight'    => 'regular',
					'subsets'        => array( 'latin' ),
					'font-size'      => array(
						'desktop' => '',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height'    => array(
						'desktop' => '',
						'tablet'  => '',
						'mobile'  => '',
					),
					'font-style'     => 'normal',
					'text-transform' => 'none',
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'tablet'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'mobile'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
				),
				'type'        => 'sub-control',
				'control'     => 'webshop-typography',
				'parent'      => 'webshop_h1_typography_group',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 25,
			),

			/**
			 * H2.
			 */
			array(
				'name'     => 'webshop_h2_typography_group',
				'label'    => esc_html__( 'H2', 'webshop' ),
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 30,
			),

			array(
				'name'        => 'webshop_h2_typography',
				'default'     => array(
					'font-family'    => 'default',
					'font-weight'    => 'regular',
					'subsets'        => array( 'latin' ),
					'font-size'      => array(
						'desktop' => '2.4',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height'    => array(
						'desktop' => '1.2',
						'tablet'  => '',
						'mobile'  => '',
					),
					'font-style'     => 'normal',
					'text-transform' => 'none',
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'tablet'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'mobile'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
				),
				'type'        => 'sub-control',
				'control'     => 'webshop-typography',
				'parent'      => 'webshop_h2_typography_group',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 30,
			),

			/**
			 * H3.
			 */
			array(
				'name'     => 'webshop_h3_typography_group',
				'label'    => esc_html__( 'H3', 'webshop' ),
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 35,
			),

			array(
				'name'        => 'webshop_h3_typography',
				'default'     => array(
					'font-family'    => 'default',
					'font-weight'    => 'regular',
					'subsets'        => array( 'latin' ),
					'font-size'      => array(
						'desktop' => '2',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height'    => array(
						'desktop' => '1.2',
						'tablet'  => '',
						'mobile'  => '',
					),
					'font-style'     => 'normal',
					'text-transform' => 'none',
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 12,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'tablet'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 12,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'mobile'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 12,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
				),
				'type'        => 'sub-control',
				'control'     => 'webshop-typography',
				'parent'      => 'webshop_h3_typography_group',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 35,
			),

			/**
			 * H4.
			 */
			array(
				'name'     => 'webshop_h4_typography_group',
				'label'    => esc_html__( 'H4', 'webshop' ),
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 40,
			),

			array(
				'name'        => 'webshop_h4_typography',
				'default'     => array(
					'font-size'   => array(
						'desktop' => '24',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height' => array(
						'desktop' => '1.2',
						'tablet'  => '',
						'mobile'  => '',
					),
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 18,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'tablet'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 18,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'mobile'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 18,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
				),
				'type'        => 'sub-control',
				'control'     => 'webshop-typography',
				'parent'      => 'webshop_h4_typography_group',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 40,
			),

			/**
			 * H5.
			 */
			array(
				'name'     => 'webshop_h5_typography_group',
				'label'    => esc_html__( 'H5', 'webshop' ),
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 45,
			),

			array(
				'name'        => 'webshop_h5_typography',
				'default'     => array(
					'font-size'   => array(
						'desktop' => '22',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height' => array(
						'desktop' => '1.2',
						'tablet'  => '',
						'mobile'  => '',
					),
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 14,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'tablet'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 14,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'mobile'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 14,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
				),
				'type'        => 'sub-control',
				'control'     => 'webshop-typography',
				'parent'      => 'webshop_h5_typography_group',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 45,
			),

			/**
			 * H6.
			 */
			array(
				'name'     => 'webshop_h6_typography_group',
				'label'    => esc_html__( 'H6', 'webshop' ),
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-group',
				'section'  => 'webshop_headings_typography_section',
				'priority' => 50,
			),

			array(
				'name'        => 'webshop_h6_typography',
				'default'     => array(
					'font-size'   => array(
						'desktop' => '18',
						'tablet'  => '',
						'mobile'  => '',
					),
					'line-height' => array(
						'desktop' => '1.2',
						'tablet'  => '',
						'mobile'  => '',
					),
				),
				'input_attrs' => array(
					'desktop' => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'tablet'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
					'mobile'  => array(
						'font-size'   => array(
							'step' => 0.1,
							'min'  => 1.2,
							'max'  => 10,
						),
						'line-height' => array(
							'step' => 0.1,
							'min'  => 0,
							'max'  => 5,
						),
					),
				),
				'type'        => 'sub-control',
				'control'     => 'webshop-typography',
				'parent'      => 'webshop_h6_typography_group',
				'section'     => 'webshop_headings_typography_section',
				'priority'    => 50,
			),
		);

		return array_merge( $options, $configs );
	}

}

return new WebShop_Customize_Typography_Options();
