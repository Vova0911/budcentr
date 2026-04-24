<?php
/**
 * Class to include WooCommerce shop customize options.
 *
 * Class WebShop_Customize_WooCommerce_Shop_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include WooCommerce shop customize options.
 *
 * Class WebShop_Customize_WooCommerce_Shop_Options
 */
class WebShop_Customize_WooCommerce_Shop_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_shop_general_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'General', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 10,
			),

			array(
				'name'     => 'webshop_checkout_panel_after_add_to_cart',
				'default'  => false,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Checkout Panel After Add to Cart', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 20,
			),

			array(
				'name'     => 'webshop_shop_filter',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Filter', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 30,
			),

			array(
				'name'     => 'webshop_shop_product_result_count',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Product Result Count', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 40,
			),

			array(
				'name'     => 'webshop_product_layout_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Product Box', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 45,
			),

			array(
				'name'     => 'webshop_products_style',
				'default'  => 'style-1',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Style', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 45,
				'choices'  => array(
					'style-1' => esc_html__( 'Style 1', 'webshop' ),
					'style-2' => esc_html__( 'Style 2', 'webshop' ),
				),
			),

			array(
				'name'     => 'webshop_shop_sale_badge_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Sale Badge', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_shop_sale_badge',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 60,
			),

			array(
				'name'       => 'webshop_shop_sale_badge_text',
				'default'    => esc_html__( 'Sale!', 'webshop' ),
				'type'       => 'control',
				'control'    => 'text',
				'label'      => esc_html__( 'Text', 'webshop' ),
				'section'    => 'webshop_woocommerce_shop_section',
				'priority'   => 70,
				'dependency' => array(
					'webshop_shop_sale_badge',
					'==',
					true,
				),
			),

			array(
				'name'       => 'webshop_shop_sale_badge_position',
				'default'    => 'over_image',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Position', 'webshop' ),
				'section'    => 'webshop_woocommerce_shop_section',
				'priority'   => 80,
				'choices'    => array(
					'over_image' => esc_html__( 'Over Image', 'webshop' ),
					'normal'     => esc_html__( 'Normal', 'webshop' ),
				),
				'dependency' => array(
					'webshop_shop_sale_badge',
					'==',
					true,
				),
			),

			array(
				'name'     => 'webshop_shop_product_elements_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Product Elements', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 90,
			),

			array(
				'name'       => 'webshop_shop_product_elements',
				'default'    => array(
					'title',
					'rating',
					'price',
					'add_to_cart',
				),
				'type'       => 'control',
				'control'    => 'webshop-sortable',
				'section'    => 'webshop_woocommerce_shop_section',
				'choices'    => array(
					'title'       => esc_html__( 'Title', 'webshop' ),
					'rating'      => esc_html__( 'Rating', 'webshop' ),
					'price'       => esc_html__( 'Price', 'webshop' ),
					'add_to_cart' => esc_html__( 'Add to Cart', 'webshop' ),
				),
				'unsortable' => array(
					'title',
					'rating',
					'price',
					'add_to_cart',
				),
				'priority'   => 100,
			),

			array(
				'name'     => 'webshop_shop_layout_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Layout', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 110,
			),

			array(
				'name'        => 'webshop_shop_column_gap',
				'default'     => 2,
				'suffix'      => 'em',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Column Gap', 'webshop' ),
				'section'     => 'webshop_woocommerce_shop_section',
				'priority'    => 140,
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 5,
					'step' => 0.1,
				),
			),

			array(
				'name'        => 'webshop_shop_row_gap',
				'default'     => 2,
				'suffix'      => 'em',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Row Gap', 'webshop' ),
				'section'     => 'webshop_woocommerce_shop_section',
				'priority'    => 150,
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 5,
					'step' => 0.1,
				),
			),

			array(
				'name'     => 'webshop_shop_image_alignment',
				'default'  => 'left',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Image Alignment', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'choices'  => array(
					'left'   => esc_html__( 'Left', 'webshop' ),
					'center' => esc_html__( 'Center', 'webshop' ),
					'full'   => esc_html__( 'Full', 'webshop' ),
				),
				'priority' => 160,
			),

			array(
				'name'     => 'webshop_shop_content_alignment',
				'default'  => 'left',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Content Alignment', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'choices'  => array(
					'left'   => esc_html__( 'Left', 'webshop' ),
					'center' => esc_html__( 'Center', 'webshop' ),
				),
				'priority' => 170,
			),

			array(
				'name'     => 'webshop_shop_colors_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Colors', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 180,
			),

			array(
				'name'     => 'webshop_shop_title_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Title', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 190,
			),

			array(
				'name'     => 'webshop_shop_price_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Price', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 200,
			),

			array(
				'name'     => 'webshop_shop_sale_badge_text_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Sale Badge Text', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 210,
			),

			array(
				'name'     => 'webshop_shop_sale_badge_bg_color',
				'default'  => '',
				'type'     => 'control',
				'control'  => 'webshop-color',
				'label'    => esc_html__( 'Sale Badge Background', 'webshop' ),
				'section'  => 'webshop_woocommerce_shop_section',
				'priority' => 220,
			),
		);

		return array_merge( $options, $configs );
	}
}

return new WebShop_Customize_WooCommerce_Shop_Options();
