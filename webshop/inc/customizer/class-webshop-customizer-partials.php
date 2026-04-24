<?php
/**
 * WebShop customizer class for theme customize partials.
 *
 * Class WebShop_Customizer_Partials
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * WebShop customizer class for theme customize partials.
 *
 * Class WebShop_Customizer_Partials
 */
class WebShop_Customizer_Partials {

	/**
	 * Render the site logo for the selective refresh partial.
	 *
	 * @return void
	 */
	public static function render_customize_partial_custom_logo() {

		$logo = get_theme_mod( 'custom_logo' );

		if ( ! has_custom_logo() && ! $logo ) {
			bloginfo( 'name' );
		}

		the_custom_logo();
	}

	/**
	 * Render the site title for the selective refresh partial.
	 *
	 * @return void
	 */
	public static function render_customize_partial_blogname() {
		bloginfo( 'name' );
	}

	/**
	 * Render the site tagline for the selective refresh partial.
	 *
	 * @return void
	 */
	public static function render_customize_partial_blogdescription() {
		bloginfo( 'description' );
	}

	/**
	 * Render the header button text for the selective refresh partial.
	 *
	 * @return string|mixed
	 */
	public static function render_customize_partial_header_button_text() {
		return get_theme_mod( 'webshop_header_button_text', '' );
	}

	/**
	 * Render the footer bar section one html for the selective refresh partial.
	 *
	 * @return void
	 */
	public static function render_customize_partial_footer_bar_section_one_html() {
		webshop_footer_bar_1_markup();
	}

	/**
	 * Render the footer bar section one html for the selective refresh partial.
	 *
	 * @return string|mixed
	 */
	public static function render_customize_partial_footer_bar_logos_label() {
		return get_theme_mod( 'webshop_footer_bar_logos_label', '' );
	}
}
