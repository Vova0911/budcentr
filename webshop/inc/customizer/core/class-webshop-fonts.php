<?php
/**
 * Helper class for font settings for this theme.
 *
 * Class WebShop_Fonts
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 3.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper class for font settings for this theme.
 *
 * Class WebShop_Fonts
 */
class WebShop_Fonts {

	/**
	 * System Fonts
	 *
	 * @var array
	 */
	public static $system_fonts = array();

	/**
	 * Google Fonts
	 *
	 * @var array
	 */
	public static $google_fonts = array();

	/**
	 * Custom Fonts
	 *
	 * @var array
	 */
	public static $custom_fonts = array();

	/**
	 * Font variants
	 *
	 * @var array
	 */
	public static $font_variants = array();

	/**
	 * Google font subsets
	 *
	 * @var array
	 */
	public static $google_font_subsets = array();

	/**
	 * Get system fonts.
	 *
	 * @return mixed|void
	 */
	public static function get_system_fonts() {

		if ( empty( self::$system_fonts ) ) :

			self::$system_fonts = array(

				'default'                               => array(
					'family' => 'default',
					'label'  => 'Default',
				),
				'Georgia,Times,"Times New Roman",serif' => array(
					'family' => 'Georgia,Times,"Times New Roman",serif',
					'label'  => 'serif',
				),
				'-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", Helvetica, Arial, sans-serif' => array(
					'family' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", Helvetica, Arial, sans-serif',
					'label'  => 'sans-serif',
				),
				'Monaco,"Lucida Sans Typewriter","Lucida Typewriter","Courier New",Courier,monospace' => array(
					'family' => 'Monaco,"Lucida Sans Typewriter","Lucida Typewriter","Courier New",Courier,monospace',
					'label'  => 'monospace',
				),

			);

		endif;

		/**
		 * Filter for system fonts.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_system_fonts', self::$system_fonts );

	}

	/**
	 * Get Google fonts.
	 * It's array is generated from the google-fonts.json file.
	 *
	 * @return mixed|void
	 */
	public static function get_google_fonts() {

		if ( empty( self::$google_fonts ) ) :

			global $wp_filesystem;

			/**
			 * Filter for google fonts json file.
			 *
			 * @since 1.0.0
			 */
			$google_fonts_file = apply_filters( 'webshop_google_fonts_json_file', dirname( __FILE__ ) . '/custom-controls/typography/google-fonts.json' );

			if ( ! file_exists( dirname( __FILE__ ) . '/custom-controls/typography/google-fonts.json' ) ) {
				return array();
			}

			// Require `file.php` file of WordPress to include filesystem check for getting the file contents.
			if ( ! $wp_filesystem ) {
				require_once ABSPATH . '/wp-admin/includes/file.php';
			}

			// Proceed only if the file is readable.
			if ( is_readable( $google_fonts_file ) ) {
				WP_Filesystem();

				$file_contents     = $wp_filesystem->get_contents( $google_fonts_file );
				$google_fonts_json = json_decode( $file_contents, 1 );

				foreach ( $google_fonts_json['items'] as $key => $font ) {

					$google_fonts[ $font['family'] ] = array(
						'family'   => $font['family'],
						'label'    => $font['family'],
						'variants' => $font['variants'],
						'subsets'  => $font['subsets'],
					);

					self::$google_fonts = $google_fonts;

				}
			}

		endif;

		/**
		 * Filter for system fonts.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_system_fonts', self::$google_fonts );

	}

	/**
	 * Get custom fonts.
	 *
	 * @return mixed|void
	 */
	public static function get_custom_fonts() {

		/**
		 * Filter for custom fonts.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_custom_fonts', self::$custom_fonts );

	}

	/**
	 * Get font variants.
	 *
	 * @return mixed|void
	 */
	public static function get_font_variants() {

		if ( empty( self::$font_variants ) ) :

			self::$font_variants = array(
				'100'       => esc_html__( 'Thin 100', 'webshop' ),
				'100italic' => esc_html__( 'Thin 100 Italic', 'webshop' ),
				'200'       => esc_html__( 'Extra-Light 200', 'webshop' ),
				'200italic' => esc_html__( 'Extra-Light 200 Italic', 'webshop' ),
				'300'       => esc_html__( 'Light 300', 'webshop' ),
				'300italic' => esc_html__( 'Light 300 Italic', 'webshop' ),
				'regular'   => esc_html__( 'Regular 400', 'webshop' ),
				'italic'    => esc_html__( 'Regular 400 Italic', 'webshop' ),
				'500'       => esc_html__( 'Medium 500', 'webshop' ),
				'500italic' => esc_html__( 'Medium 500 Italic', 'webshop' ),
				'600'       => esc_html__( 'Semi-Bold 600', 'webshop' ),
				'600italic' => esc_html__( 'Semi-Bold 600 Italic', 'webshop' ),
				'700'       => esc_html__( 'Bold 700', 'webshop' ),
				'700italic' => esc_html__( 'Bold 700 Italic', 'webshop' ),
				'800'       => esc_html__( 'Extra-Bold 800', 'webshop' ),
				'800italic' => esc_html__( 'Extra-Bold 800 Italic', 'webshop' ),
				'900'       => esc_html__( 'Black 900', 'webshop' ),
				'900italic' => esc_html__( 'Black 900 Italic', 'webshop' ),
			);

		endif;

		/**
		 * Filter for font variants.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_font_variants', self::$font_variants );

	}

	/**
	 * Get Google font subsets.
	 *
	 * @return mixed|void
	 */
	public static function get_google_font_subsets() {

		if ( empty( self::$google_font_subsets ) ) :

			self::$google_font_subsets = array(
				'arabic'              => esc_html__( 'Arabic', 'webshop' ),
				'bengali'             => esc_html__( 'Bengali', 'webshop' ),
				'chinese-hongkong'    => esc_html__( 'Chinese (Hong Kong)', 'webshop' ),
				'chinese-simplified'  => esc_html__( 'Chinese (Simplified)', 'webshop' ),
				'chinese-traditional' => esc_html__( 'Chinese (Traditional)', 'webshop' ),
				'cyrillic'            => esc_html__( 'Cyrillic', 'webshop' ),
				'cyrillic-ext'        => esc_html__( 'Cyrillic Extended', 'webshop' ),
				'devanagari'          => esc_html__( 'Devanagari', 'webshop' ),
				'greek'               => esc_html__( 'Greek', 'webshop' ),
				'greek-ext'           => esc_html__( 'Greek Extended', 'webshop' ),
				'gujarati'            => esc_html__( 'Gujarati', 'webshop' ),
				'gurmukhi'            => esc_html__( 'Gurmukhi', 'webshop' ),
				'hebrew'              => esc_html__( 'Hebrew', 'webshop' ),
				'japanese'            => esc_html__( 'Japanese', 'webshop' ),
				'kannada'             => esc_html__( 'Kannada', 'webshop' ),
				'khmer'               => esc_html__( 'Khmer', 'webshop' ),
				'korean'              => esc_html__( 'Korean', 'webshop' ),
				'latin'               => esc_html__( 'Latin', 'webshop' ),
				'latin-ext'           => esc_html__( 'Latin Extended', 'webshop' ),
				'malayalam'           => esc_html__( 'Malayalam', 'webshop' ),
				'myanmar'             => esc_html__( 'Myanmar', 'webshop' ),
				'oriya'               => esc_html__( 'Oriya', 'webshop' ),
				'sinhala'             => esc_html__( 'Sinhala', 'webshop' ),
				'tamil'               => esc_html__( 'Tamil', 'webshop' ),
				'telugu'              => esc_html__( 'Telugu', 'webshop' ),
				'thai'                => esc_html__( 'Thai', 'webshop' ),
				'tibetan'             => esc_html__( 'Tibetan', 'webshop' ),
				'vietnamese'          => esc_html__( 'Vietnamese', 'webshop' ),
			);

		endif;

		/**
		 * Filter for font variants.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_font_variants', self::$google_font_subsets );

	}

}
