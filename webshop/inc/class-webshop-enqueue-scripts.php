<?php
/**
 * WebShop enqueue CSS and JS files.
 *
 * Class WebShop_Enqueue_Scripts
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.3
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * WebShop enqueuing class.
 *
 * Class WebShop_Enqueue_Scripts
 */
class WebShop_Enqueue_Scripts {

	/**
	 * WebShop_Dashboard constructor.
	 *
	 * @return void
	 * @since  WebShop 1.0.3
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'webshop_get_fonts', array( $this, 'get_fonts' ) );
	}

	/**
	 * Enqueue CSS and JS files.
	 *
	 * @return void
	 * @since  WebShop 1.0.3
	 */
	public function enqueue_scripts() {

		$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		wp_enqueue_style( 'webshop-style', get_stylesheet_uri(), array(), WEBSHOP_VERSION );
		wp_style_add_data( 'webshop-style', 'rtl', 'replace' );

		wp_enqueue_script( 'webshop-navigation', get_template_directory_uri() . "/assets/js/navigation{$suffix}.js", array(), WEBSHOP_VERSION, true );

		wp_enqueue_script( 'webshop-js', get_template_directory_uri() . "/assets/js/webshop{$suffix}.js", array(), WEBSHOP_VERSION, true );

		wp_register_script( 'webshop-infinite-load', get_template_directory_uri() . "/assets/js/infinite-load{$suffix}.js", array( 'jquery' ), WEBSHOP_VERSION, true );
		wp_localize_script(
			'webshop-infinite-load',
			'webshopInfiniteLoadParams',
			/**
			 * Filter for infinite load parameters.
			 *
			 * @since 1.0.0
			 */
			apply_filters( 'webshop_infinite_load_params', array() )
		);

		if (
			! is_singular() &&
			! is_404() &&
			'infinite-load' === get_theme_mod( 'webshop_blog_pagination_style', 'number' ) &&
			get_theme_mod( 'webshop_blog_pagination_enable', true )
		) {
			wp_enqueue_script( 'webshop-infinite-load' );
		}

		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_script( 'webshop-woocommerce-js', get_template_directory_uri() . "/assets/js/woocommerce{$suffix}.js", array(), WEBSHOP_VERSION, true );
		}

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}

		// Google font.
		wp_enqueue_style( 'ws-google-font', self::get_google_fonts(), array(), WEBSHOP_VERSION, 'all' );

		// Enqueue required Google font for the theme.
		WebShop_Generate_Fonts::render_fonts();
	}

	/**
	 * Get Google fonts.
	 *
	 * Generate Google fonts source link.
	 *
	 * @return string
	 */
	public static function get_google_fonts() {

		$fonts = array(
			'Roboto:400,500',
			'Jost:400,500,700',
		);

		$gfonts = add_query_arg(
			array(
				'family'  => rawurlencode( implode( '|', $fonts ) ),
				'subset'  => 'latin',
				'display' => 'swap',
			),
			'https://fonts.googleapis.com/css'
		);

		return $gfonts;
	}

	/**
	 * Hook function to get the required Google fonts as chosen from typography options.
	 *
	 * @return void
	 * @since  WebShop 1.0.3
	 */
	public function get_fonts() {
		/**
		 * Typography fonts defaults.
		 */
		// Global.
		$base_typography_default       = array(
			'font-family' => 'default',
			'font-weight' => 'regular',
		);
		$headings_typography_default   = array(
			'font-family' => 'default',
			'font-weight' => 'regular',
		);
		$heading_h1_typography_default = array(
			'font-family' => 'default',
			'font-weight' => 'regular',
		);
		$heading_h2_typography_default = array(
			'font-family' => 'default',
			'font-weight' => 'regular',
		);
		$heading_h3_typography_default = array(
			'font-family' => 'default',
			'font-weight' => 'regular',
		);

		/**
		 * Get typography values.
		 */
		// Global.
		$base_typography       = get_theme_mod( 'webshop_base_typography', $base_typography_default );
		$headings_typography   = get_theme_mod( 'webshop_headings_typography', $headings_typography_default );
		$heading_h1_typography = get_theme_mod( 'webshop_h1_typography', $heading_h1_typography_default );
		$heading_h2_typography = get_theme_mod( 'webshop_h2_typography', $heading_h2_typography_default );
		$heading_h3_typography = get_theme_mod( 'webshop_h3_typography', $heading_h3_typography_default );

		/**
		 * Enqueue required Google fonts.
		 */
		// Global.
		WebShop_Generate_Fonts::add_font( $base_typography['font-family'], $base_typography['font-weight'] );
		WebShop_Generate_Fonts::add_font( $headings_typography['font-family'], $headings_typography['font-weight'] );
		WebShop_Generate_Fonts::add_font( $heading_h1_typography['font-family'], $heading_h1_typography['font-weight'] );
		WebShop_Generate_Fonts::add_font( $heading_h2_typography['font-family'], $heading_h2_typography['font-weight'] );
		WebShop_Generate_Fonts::add_font( $heading_h3_typography['font-family'], $heading_h3_typography['font-weight'] );
	}
}

return new WebShop_Enqueue_Scripts();
