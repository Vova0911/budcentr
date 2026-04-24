<?php
/**
 * Class to include Single Post General customize options.
 *
 * Class WebShop_Customize_Single_Post_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include Single Post General customize options.
 *
 * Class WebShop_Customize_Single_Post_Options
 */
class WebShop_Customize_Single_Post_Options extends WebShop_Customize_Base_Option {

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
				'name'     => 'webshop_single_post_elements_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Post Elements', 'webshop' ),
				'section'  => 'webshop_single_post_section',
				'priority' => 10,
			),

			array(
				'name'       => 'webshop_single_post_elements',
				'default'    => array(
					'thumbnail',
					'header',
					'meta',
					'content',
					'author-bio',
				),
				'type'       => 'control',
				'control'    => 'webshop-sortable',
				'section'    => 'webshop_single_post_section',
				'choices'    => array(
					'thumbnail'  => esc_html__( 'Featured Image', 'webshop' ),
					'header'     => esc_html__( 'Title', 'webshop' ),
					'meta'       => esc_html__( 'Meta', 'webshop' ),
					'content'    => esc_html__( 'Content', 'webshop' ),
					'author-bio' => esc_html__( 'Author Bio', 'webshop' ),
				),
				'unsortable' => array(
					'thumbnail',
					'header',
					'meta',
					'content',
					'author-bio',
				),
				'priority'   => 20,
			),

			array(
				'name'     => 'webshop_single_post_meta_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Meta', 'webshop' ),
				'section'  => 'webshop_single_post_section',
				'priority' => 30,
			),

			array(
				'name'       => 'webshop_single_post_meta',
				'default'    => array(
					'author',
					'date',
					'category',
					'comment',
				),
				'type'       => 'control',
				'control'    => 'webshop-sortable',
				'section'    => 'webshop_single_post_section',
				'choices'    => array(
					'author'   => esc_attr__( 'Author', 'webshop' ),
					'date'     => esc_attr__( 'Date', 'webshop' ),
					'category' => esc_attr__( 'Category', 'webshop' ),
					'comment'  => esc_attr__( 'Comment', 'webshop' ),
					'tags'     => esc_attr__( 'Tags', 'webshop' ),
				),
				'unsortable' => array(
					'author',
					'date',
					'category',
					'comment',
					'tags',
				),
				'priority'   => 40,
			),

			array(
				'name'     => 'webshop_related_post_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Related Posts', 'webshop' ),
				'section'  => 'webshop_single_post_section',
				'priority' => 50,
			),

			array(
				'name'     => 'webshop_related_posts',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_single_post_section',
				'priority' => 60,
			),

			array(
				'name'       => 'webshop_related_posts_column',
				'default'    => '2',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Columns', 'webshop' ),
				'section'    => 'webshop_single_post_section',
				'choices'    => array(
					'1' => esc_html__( '1', 'webshop' ),
					'2' => esc_html__( '2', 'webshop' ),
				),
				'priority'   => 70,
				'dependency' => array(
					'webshop_related_posts',
					'==',
					true,
				),
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}

}

return new WebShop_Customize_Single_Post_Options();
