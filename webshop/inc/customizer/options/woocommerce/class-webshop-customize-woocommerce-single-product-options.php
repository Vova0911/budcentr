<?php
/**
 * Class to include WooCommerce single product customize options.
 *
 * Class WebShop_Customize_WooCommerce_Single_Product_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include WooCommerce single product customize options.
 *
 * Class WebShop_Customize_WooCommerce_Single_Product_Options
 */
class WebShop_Customize_WooCommerce_Single_Product_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_single_product_general_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'General', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 10,
			),

			array(
				'name'        => 'webshop_single_product_image_area_width',
				'default'     => 50,
				'suffix'      => '%',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Image Area Width', 'webshop' ),
				'section'     => 'webshop_woocommerce_single_product_section',
				'priority'    => 20,
				'input_attrs' => array(
					'min'  => 40,
					'max'  => 70,
					'step' => 1,
				),
			),

			array(
				'name'     => 'webshop_add_to_cart_panel_on_scroll',
				'default'  => false,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Add to Cart Panel on Scroll', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_single_product_sale_badge_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Sale Badge', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_single_product_sale_badge',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 60,
			),

			array(
				'name'       => 'webshop_single_product_sale_badge_position',
				'default'    => 'over_image',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Position', 'webshop' ),
				'section'    => 'webshop_woocommerce_single_product_section',
				'priority'   => 70,
				'choices'    => array(
					'over_image' => esc_html__( 'Over Image', 'webshop' ),
					'normal'     => esc_html__( 'Normal', 'webshop' ),
				),
				'dependency' => array(
					'webshop_single_product_sale_badge',
					'==',
					true,
				),
			),

			array(
				'name'     => 'webshop_single_product_elements_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Product Structure', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 90,
			),

			array(
				'name'       => 'webshop_single_product_elements',
				'default'    => array(
					'meta',
					'tabs',
				),
				'type'       => 'control',
				'control'    => 'webshop-sortable',
				'section'    => 'webshop_woocommerce_single_product_section',
				'choices'    => array(
					'meta' => esc_html__( 'Product Meta Information', 'webshop' ),
					'tabs' => esc_html__( 'Tabs', 'webshop' ),
				),
				'unsortable' => array(
					'meta',
					'tabs',
				),
				'priority'   => 100,
			),

			array(
				'name'     => 'webshop_related_products_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Related Products', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 110,
			),

			array(
				'name'     => 'webshop_related_products',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 120,
			),

			array(
				'name'        => 'webshop_related_products_count',
				'default'     => 4,
				'suffix'      => '',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Number of Products', 'webshop' ),
				'section'     => 'webshop_woocommerce_single_product_section',
				'priority'    => 130,
				'input_attrs' => array(
					'min'  => 2,
					'max'  => 4,
					'step' => 1,
				),
			),

			array(
				'name'     => 'webshop_related_products_column',
				'default'  => '4',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Column', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 140,
				'choices'  => array(
					'2' => esc_html__( '2', 'webshop' ),
					'3' => esc_html__( '3', 'webshop' ),
					'4' => esc_html__( '4', 'webshop' ),
				),
			),

			array(
				'name'     => 'webshop_upsell_products_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Upsell Products', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 150,
			),

			array(
				'name'     => 'webshop_upsell_products',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 160,
			),

			array(
				'name'        => 'webshop_upsell_products_count',
				'default'     => 4,
				'suffix'      => '',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Number of Products', 'webshop' ),
				'section'     => 'webshop_woocommerce_single_product_section',
				'priority'    => 170,
				'input_attrs' => array(
					'min'  => 2,
					'max'  => 4,
					'step' => 1,
				),
			),

			array(
				'name'     => 'webshop_upsell_products_column',
				'default'  => '4',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Column', 'webshop' ),
				'section'  => 'webshop_woocommerce_single_product_section',
				'priority' => 180,
				'choices'  => array(
					'2' => esc_html__( '2', 'webshop' ),
					'3' => esc_html__( '3', 'webshop' ),
					'4' => esc_html__( '4', 'webshop' ),
				),
			),
		);

		return array_merge( $options, $configs );
	}
}

return new WebShop_Customize_WooCommerce_Single_Product_Options();
