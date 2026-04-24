<?php
/**
 * Class to include Blog General customize options.
 *
 * Class WebShop_Customize_Blog_Options
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Class to include Blog General customize options.
 *
 * Class WebShop_Customize_Blog_Options
 */
class WebShop_Customize_Blog_Options extends WebShop_Customize_Base_Option {

	/**
	 * Include customize options.
	 *
	 * @param array                 $options      Customize options provided via the theme.
	 * @param \WP_Customize_Manager $wp_customize Theme Customizer object.
	 *
	 * @return mixed|void Customizer options for registering panels, sections as well as controls.
	 */
	public function register_options( $options, $wp_customize ) {

		$size_choices = WS_Utils::get_image_sizes( array( 'full', 'medium_large', 'large' ) );

		$configs = array(
			// Toggle Button.
			array(
				'name'    => 'webshop_blog_layout_heading',
				'type'    => 'control',
				'control' => 'webshop-title',
				'label'   => esc_html__( 'Layout', 'webshop' ),
				'section' => 'webshop_blog_section',
			),

			array(
				'name'     => 'webshop_blog_style',
				'default'  => 'grid',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Style', 'webshop' ),
				'section'  => 'webshop_blog_section',
				'priority' => 10,
				'choices'  => array(
					'grid' => esc_html__( 'Grid', 'webshop' ),
					'list' => esc_html__( 'List', 'webshop' ),
				),
			),

			array(
				'name'       => 'webshop_blog_grid_style',
				'default'    => 'normal',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Grid Style', 'webshop' ),
				'section'    => 'webshop_blog_section',
				'priority'   => 20,
				'choices'    => array(
					'normal'  => esc_html__( 'Normal', 'webshop' ),
					'overlay' => esc_html__( 'Overlay', 'webshop' ),
				),
				'dependency' => array(
					'webshop_blog_style',
					'==',
					'grid',
				),
			),

			array(
				'name'       => 'webshop_blog_grid_column',
				'default'    => '2',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Column', 'webshop' ),
				'section'    => 'webshop_blog_section',
				'priority'   => 30,
				'choices'    => array(
					'1' => esc_html__( '1', 'webshop' ),
					'2' => esc_html__( '2', 'webshop' ),
				),
				'dependency' => array(
					'webshop_blog_style',
					'==',
					'grid',
				),
			),

			array(
				'name'       => 'webshop_blog_highlight_first_post',
				'default'    => true,
				'type'       => 'control',
				'control'    => 'webshop-toggle',
				'label'      => esc_html__( 'Highlight First Post', 'webshop' ),
				'section'    => 'webshop_blog_section',
				'priority'   => 40,
				'dependency' => array(
					'conditions' => array(
						array(
							'webshop_blog_style',
							'==',
							'grid',
						),
						array(
							'webshop_blog_grid_column',
							'==',
							'2',
						),
						array(
							'webshop_blog_grid_style',
							'==',
							'normal',
						),
					),
					'operator'   => 'AND',
				),
			),

			array(
				'name'        => 'webshop_blog_column_gap',
				'default'     => 2,
				'suffix'      => 'em',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Column Gap', 'webshop' ),
				'section'     => 'webshop_blog_section',
				'priority'    => 50,
				'input_attrs' => array(
					'min'  => 2,
					'max'  => 5,
					'step' => 0.1,
				),
				'dependency'  => array(
					'conditions' => array(
						array(
							'webshop_blog_style',
							'==',
							'grid',
						),
						array(
							'webshop_blog_grid_column',
							'==',
							'2',
						),
					),
				),
			),

			array(
				'name'        => 'webshop_blog_row_gap',
				'default'     => 2.5,
				'suffix'      => 'em',
				'type'        => 'control',
				'control'     => 'webshop-slider',
				'label'       => esc_html__( 'Row Gap', 'webshop' ),
				'section'     => 'webshop_blog_section',
				'priority'    => 60,
				'input_attrs' => array(
					'min'  => 2,
					'max'  => 5,
					'step' => 0.1,
				),
			),

			array(
				'name'     => 'webshop_blog_post_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Post', 'webshop' ),
				'section'  => 'webshop_blog_section',
				'priority' => 70,
			),

			array(
				'name'     => 'webshop_blog_post_featured_image_size',
				'default'  => 'full',
				'type'     => 'control',
				'control'  => 'select',
				'label'    => esc_html__( 'Featured Image Size', 'webshop' ),
				'section'  => 'webshop_blog_section',
				'priority' => 80,
				'choices'  => $size_choices,
			),

			array(
				'name'            => 'webshop_excerpt_length',
				'default'         => 18,
				'type'            => 'control',
				'control'         => 'number',
				'label'           => esc_html__( 'Excerpt Length', 'webshop' ),
				'section'         => 'webshop_blog_section',
				'priority'        => 90,
				'active_callback' => function() {
					if ( 'grid' === get_theme_mod( 'webshop_blog_style', 'grid' ) && 'overlay' !== get_theme_mod( 'webshop_blog_grid_style' ) ) {
						return true;
					}
					if ( 'list' === get_theme_mod( 'webshop_blog_style', 'grid' ) ) {
						return true;
					}
					return false;
				},
			),

			array(
				'name'            => 'webshop_read_more_text',
				'default'         => esc_html__( 'Read More', 'webshop' ),
				'type'            => 'control',
				'control'         => 'text',
				'label'           => esc_html__( 'CTA Text', 'webshop' ),
				'section'         => 'webshop_blog_section',
				'priority'        => 100,
				'active_callback' => function() {
					if ( 'grid' === get_theme_mod( 'webshop_blog_style', 'grid' ) && 'overlay' !== get_theme_mod( 'webshop_blog_grid_style' ) ) {
						return true;
					}
					if ( 'list' === get_theme_mod( 'webshop_blog_style', 'grid' ) ) {
						return true;
					}
					return false;
				},
			),

			array(
				'name'       => 'webshop_blog_post_elements',
				'default'    => array(
					'thumbnail',
					'header',
					'meta',
					'summary',
					'footer',
				),
				'type'       => 'control',
				'control'    => 'webshop-sortable',
				'label'      => esc_html__( 'Post Elements', 'webshop' ),
				'section'    => 'webshop_blog_section',
				'choices'    => array(
					'thumbnail' => esc_html__( 'Featured Image', 'webshop' ),
					'header'    => esc_html__( 'Title', 'webshop' ),
					'meta'      => esc_html__( 'Meta Tags', 'webshop' ),
					'summary'   => esc_html__( 'Content', 'webshop' ),
					'footer'    => esc_html__( 'Read More', 'webshop' ),
				),
				'unsortable' => array(
					'thumbnail',
					'header',
					'meta',
					'summary',
					'footer',
				),
				'priority'   => 110,
			),

			array(
				'name'            => 'webshop_blog_meta',
				'default'         => array(
					'author',
					'date',
					'category',
				),
				'type'            => 'control',
				'control'         => 'webshop-sortable',
				'label'           => esc_html__( 'Meta', 'webshop' ),
				'section'         => 'webshop_blog_section',
				'choices'         => array(
					'author'   => esc_html__( 'Author', 'webshop' ),
					'date'     => esc_html__( 'Date', 'webshop' ),
					'category' => esc_html__( 'Category', 'webshop' ),
					'comment'  => esc_html__( 'Comment', 'webshop' ),
				),
				'unsortable'      => array(
					'author',
					'date',
					'category',
					'comment',
				),
				'priority'        => 120,
				'active_callback' => function() {

					if (
						! in_array(
							'meta',
							get_theme_mod(
								'webshop_blog_post_elements',
								array(
									'thumbnail',
									'header',
									'meta',
									'summary',
									'footer',
								)
							)
						)
					) {
						return false;
					}

					return true;
				},
			),

			array(
				'name'     => 'webshop_blog_pagination_heading',
				'type'     => 'control',
				'control'  => 'webshop-title',
				'label'    => esc_html__( 'Pagination', 'webshop' ),
				'section'  => 'webshop_blog_section',
				'priority' => 130,
			),

			array(
				'name'     => 'webshop_blog_pagination_enable',
				'default'  => true,
				'type'     => 'control',
				'control'  => 'webshop-toggle',
				'label'    => esc_html__( 'Enable', 'webshop' ),
				'section'  => 'webshop_blog_section',
				'priority' => 140,
			),

			array(
				'name'       => 'webshop_blog_pagination_style',
				'default'    => 'number',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Style', 'webshop' ),
				'section'    => 'webshop_blog_section',
				'choices'    => array(
					'number'        => esc_html__( 'Number', 'webshop' ),
					'infinite-load' => esc_html__( 'Infinite Load', 'webshop' ),
				),
				'priority'   => 150,
				'dependency' => array(
					'webshop_blog_pagination_enable',
					'==',
					true,
				),
			),

			array(
				'name'       => 'webshop_blog_infinite_load_event',
				'default'    => 'button',
				'type'       => 'control',
				'control'    => 'select',
				'label'      => esc_html__( 'Event', 'webshop' ),
				'section'    => 'webshop_blog_section',
				'choices'    => array(
					'button' => esc_html__( 'Button', 'webshop' ),
					'scroll' => esc_html__( 'Scroll', 'webshop' ),
				),
				'priority'   => 160,
				'dependency' => array(
					'webshop_blog_pagination_style',
					'===',
					'infinite-load',
				),
			),
		);

		$options = array_merge( $options, $configs );

		return $options;
	}

}

return new WebShop_Customize_Blog_Options();
