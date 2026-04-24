<?php
/**
 * Theme hooks.
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;


if ( ! function_exists( 'webshop_header' ) ) {

	/**
	 * Header.
	 *
	 * @return void
	 */
	function webshop_header() {

		/**
		 * Hook for header.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_header_markup - 10.
		 */
		do_action( 'webshop_header' );
	}
}

if ( ! function_exists( 'webshop_masthead_lvl1' ) ) {

	/**
	 * First level header.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_masthead_lvl1() {

		/**
		 * Hook for first level header.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_masthead_lvl1_markup - 10.
		 */
		do_action( 'webshop_masthead_lvl1' );
	}
}

if ( ! function_exists( 'webshop_masthead_lvl2' ) ) {

	/**
	 * Second level header.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_masthead_lvl2() {

		/**
		 * Hook for second level header.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_masthead_lvl2_markup - 10.
		 */
		do_action( 'webshop_masthead_lvl2' );
	}
}

if ( ! function_exists( 'webshop_site_branding' ) ) {

	/**
	 * Header site branding.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_site_branding() {

		/**
		 * Hook for header branding.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_site_branding_markup - 10.
		 */
		do_action( 'webshop_site_branding' );
	}
}

if ( ! function_exists( 'webshop_site_title' ) ) :

	/**
	 * Site title.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_site_title() {

		/**
		 * Hook for site title.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_site_title_markup - 10.
		 */
		do_action( 'webshop_site_title' );
	}
endif;

if ( ! function_exists( 'webshop_mobile_navigation' ) ) {

	/**
	 * Mobile navigation.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_mobile_navigation() {

		/**
		 * Hook for mobile navigation.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_mobile_navigation_markup - 10.
		 */
		do_action( 'webshop_mobile_navigation' );
	}
}

if ( ! function_exists( 'webshop_header_search' ) ) {

	/**
	 * Header search.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_header_search() {

		/**
		 * Hook for header search.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_header_search_markup - 10.
		 */
		do_action( 'webshop_header_search' );
	}
}

if ( ! function_exists( 'webshop_header_actions' ) ) {

	/**
	 * Header actions.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_header_actions() {

		/**
		 * Hook for header actions.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_header_actions_markup - 10.
		 */
		do_action( 'webshop_header_actions' );
	}
}

if ( ! function_exists( 'webshop_header_cart' ) ) {

	/**
	 * Header mini cart.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_header_cart() {

		/**
		 * Hook for header cart.
		 *
		 * @since   1.0.0
		 */
		do_action( 'webshop_header_cart' );
	}
}

if ( ! function_exists( 'webshop_secondary_navigation' ) ) {

	/**
	 * Header secondary navigation.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_secondary_navigation() {

		/**
		 * Hook for secondary navigation.
		 *
		 * @since   1.0.0
		 * @hooked webshop_secondary_navigation
		 */
		do_action( 'webshop_secondary_navigation' );
	}
}

if ( ! function_exists( 'webshop_navigation_toggle' ) ) {

	/**
	 * Header toggle for navigation.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_navigation_toggle() {

		/**
		 * Hook for navigation toggle.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_navigation_toggle_markup - 10.
		 */
		do_action( 'webshop_navigation_toggle' );
	}
}

if ( ! function_exists( 'webshop_main_navigation' ) ) {

	/**
	 * Header main navigation.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_main_navigation() {

		/**
		 * Hook for main navigation.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_main_navigation_markup - 10.
		 */
		do_action( 'webshop_main_navigation' );
	}
}


if ( ! function_exists( 'webshop_tertiary_navigation' ) ) {

	/**
	 * Header tertiary navigation.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_tertiary_navigation() {

		/**
		 * Hook for tertiary navigation.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_tertiary_navigation_markup - 10.
		 */
		do_action( 'webshop_tertiary_navigation' );
	}
}

if ( ! function_exists( 'webshop_header_button' ) ) {

	/**
	 * Header Button.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_header_button() {

		/**
		 * Hook for header button.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_header_button_markup - 10.
		 */
		do_action( 'webshop_header_button' );
	}
}
/**
 * Content.
 */

if ( ! function_exists( 'webshop_page_header' ) ) {

	/**
	 * Page header.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_page_header() {

		/**
		 * Hook for page header markup.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_page_header_markup - 10.
		 */
		do_action( 'webshop_page_header' );
	}
}

/**
 * Footer.
 */

if ( ! function_exists( 'webshop_footer_columns' ) ) {

	/**
	 * Footer columns.
	 *
	 * @return void
	 */
	function webshop_footer_columns() {

		/**
		 * Hook for footer column markup.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_footer_columns_markup - 10.
		 */
		do_action( 'webshop_footer_columns' );
	}
}

if ( ! function_exists( 'webshop_footer_bar' ) ) {

	/**
	 * Footer bar.
	 *
	 * @return void
	 */
	function webshop_footer_bar() {

		/**
		 * Hook for webshop footer bar.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_footer_bar_markup - 10
		 */
		do_action( 'webshop_footer_bar' );
	}
}


if ( ! function_exists( 'webshop_footer_bottom' ) ) {

	/**
	 * Before wp_footer().
	 *
	 * @return void
	 */
	function webshop_footer_bottom() {

		/**
		 * Hook for footer bottom part.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_secondary_navigation_markup - 10
		 */
		do_action( 'webshop_footer_bottom' );
	}
}

if ( ! function_exists( 'webshop_content' ) ) {

	/**
	 * WebShop content.
	 *
	 * @return void
	 */
	function webshop_content() {

		/**
		 * Hook for content.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_content_loop - 10
		 */
		do_action( 'webshop_content' );
	}
}

if ( ! function_exists( 'webshop_content_search' ) ) {

	/**
	 * WebShop content search.
	 *
	 * @return void
	 */
	function webshop_content_search() {

		/**
		 * Hook for content search.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_content_loop - 10
		 */
		do_action( 'webshop_content_search' );
	}
}

if ( ! function_exists( 'webshop_content_archive' ) ) {

	/**
	 * WebShop content archive.
	 *
	 * @return void
	 */
	function webshop_content_archive() {

		/**
		 * Hook for content archive.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_content_loop - 10
		 */
		do_action( 'webshop_content_archive' );
	}
}

if ( ! function_exists( 'webshop_content_single' ) ) {

	/**
	 * Content single.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function webshop_content_single() {

		/**
		 * Hook for single content.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_single_content_loop - 10
		 */
		do_action( 'webshop_content_single' );
	}
}

if ( ! function_exists( 'webshop_footer_bar_1' ) ) {

	/**
	 * Footer bar 1.
	 *
	 * @return void
	 */
	function webshop_footer_bar_1() {

		/**
		 * Hook for footer bar 1.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_footer_bar_1_markup - 10
		 */
		do_action( 'webshop_footer_bar_1' );
	}
}

if ( ! function_exists( 'webshop_footer_bar_2' ) ) {

	/**
	 * Footer bar 2.
	 *
	 * @return void
	 */
	function webshop_footer_bar_2() {

		/**
		 * Hook for footer bar 2.
		 *
		 * @since 1.0.0
		 *
		 * @hooked webshop_footer_bar_2_markup - 10
		 */
		do_action( 'webshop_footer_bar_2' );
	}
}
