<?php
/**
 * WebShop dynamic CSS generation file for theme options.
 *
 * Class WebShop_Dynamic_CSS
 *
 * @package    ThemeGrill
 * @subpackage WebShop
 * @since      WebShop 1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * WebShop dynamic CSS generation file for theme options.
 *
 * Class WebShop_Dynamic_CSS
 */
class WebShop_Dynamic_CSS {

	/**
	 * Return dynamic CSS output.
	 *
	 * @param string $dynamic_css          Dynamic CSS.
	 * @param string $dynamic_css_filtered Dynamic CSS Filters.
	 *
	 * @return string Generated CSS.webshop_primary_menu_text_color
	 */
	public static function get_css( $dynamic_css = '', $dynamic_css_filtered = '' ) {

		/**
		 * Filter for color darken factor.
		 *
		 * @since 1.0.0
		 */
		$steps = apply_filters( 'webshop_color_darken_factor', - 25 );

		/**
		 * Defaults.
		 */
		// Typography.
		$base_typography_default = array(
			'font-family'    => 'default',
			'font-weight'    => 'regular',
			'subsets'        => array( 'latin' ),
			'font-size'      => array(
				'desktop' => '15',
				'tablet'  => '',
				'mobile'  => '',
			),
			'line-height'    => array(
				'desktop' => '1.6',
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
		);

		$headings_typography_default = array(
			'font-family'    => 'default',
			'font-weight'    => 'regular',
			'subsets'        => array( 'latin' ),
			'line-height'    => array(
				'desktop' => '1.2',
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
		);

		$heading_h1_typography_default = array(
			'font-family'    => 'default',
			'font-weight'    => 'regular',
			'subsets'        => array( 'latin' ),
			'font-size'      => array(
				'desktop' => '36',
				'tablet'  => '',
				'mobile'  => '',
			),
			'line-height'    => array(
				'desktop' => '1.2',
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
		);

		$heading_h2_typography_default = array(
			'font-family'    => 'default',
			'font-weight'    => 'regular',
			'subsets'        => array( 'latin' ),
			'font-size'      => array(
				'desktop' => '32',
				'tablet'  => '',
				'mobile'  => '',
			),
			'line-height'    => array(
				'desktop' => '1.2',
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
		);

		$heading_h3_typography_default = array(
			'font-family'    => 'default',
			'font-weight'    => 'regular',
			'subsets'        => array( 'latin' ),
			'font-size'      => array(
				'desktop' => '28',
				'tablet'  => '',
				'mobile'  => '',
			),
			'line-height'    => array(
				'desktop' => '1.2',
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
		);

		$heading_h4_typography_default = array(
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
		);

		$heading_h5_typography_default = array(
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
		);

		$heading_h6_typography_default = array(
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
		);

		/**
		 * Variable declarations.
		 */
		// Global.
		$primary_color         = get_theme_mod( 'webshop_primary_color', '#C7AB62' );
		$base_color            = get_theme_mod( 'webshop_base_color', '#181818' );
		$headings_color        = get_theme_mod( 'webshop_headings_color', '#181818' );
		$container_width       = get_theme_mod( 'webshop_container_width', 1170 );
		$sidebar_width         = get_theme_mod( 'webshop_sidebar_width', 25 );
		$base_typography       = get_theme_mod( 'webshop_base_typography', $base_typography_default );
		$headings_typography   = get_theme_mod( 'webshop_headings_typography', $headings_typography_default );
		$heading_h1_typography = get_theme_mod( 'webshop_h1_typography', $heading_h1_typography_default );
		$heading_h2_typography = get_theme_mod( 'webshop_h2_typography', $heading_h2_typography_default );
		$heading_h3_typography = get_theme_mod( 'webshop_h3_typography', $heading_h3_typography_default );
		$heading_h4_typography = get_theme_mod( 'webshop_h4_typography', $heading_h4_typography_default );
		$heading_h5_typography = get_theme_mod( 'webshop_h5_typography', $heading_h5_typography_default );
		$heading_h6_typography = get_theme_mod( 'webshop_h6_typography', $heading_h6_typography_default );

		// Header.
		$logo_height               = get_theme_mod( 'webshop_site_logo_height', '' );
		$site_title_color          = get_theme_mod( 'webshop_site_title_color', '#181818' );
		$site_title_hover_color    = get_theme_mod( 'webshop_site_title_hover_color', '#C7AB62' );
		$sec_menu_text_hover_color = get_theme_mod( 'webshop_toggle_button_text_hover_color', '' );

		// Primary menu.
		$primary_menu_text_color        = get_theme_mod( 'webshop_primary_menu_text_color', '#181818' );
		$primary_menu_text_hover_color  = get_theme_mod( 'webshop_primary_menu_text_hover_color', '#C7AB62' );
		$primary_menu_text_active_color = get_theme_mod( 'webshop_primary_menu_text_active_color', '#C7AB62' );
		$hamburger_icon_color           = get_theme_mod( 'webshop_hamburger_icon_color', '' );
		$hamburger_icon_hover_color     = get_theme_mod( 'webshop_hamburger_icon_hover_color', '' );

		// General.
		$general_background_color = get_theme_mod( 'webshop_secondary_header_bg_color', '' );

		// Sub menu.
		$sub_menu_text_color        = get_theme_mod( 'webshop_sub_menu_text_color', '' );
		$sub_menu_text_hover_color  = get_theme_mod( 'webshop_sub_menu_text_hover_color', '' );
		$sub_menu_text_active_color = get_theme_mod( 'webshop_sub_menu_text_active_color', '' );
		$sub_menu_background_color  = get_theme_mod( 'webshop_sub_menu_bg_color', '' );

		// Secondary menu.
		$secondary_menu_bg_color            = get_theme_mod( 'webshop_secondary_menu_bg_color', '' );
		$secondary_menu_text_color          = get_theme_mod( 'webshop_secondary_menu_text_color', '' );
		$secondary_menu_text_hover_color    = get_theme_mod( 'webshop_secondary_menu_text_hover_color', '' );
		$secondary_menu_text_active_color   = get_theme_mod( 'webshop_secondary_menu_text_active_color', '' );
		$secondary_menu_item_hover_bg_color = get_theme_mod( 'webshop_secondary_menu_item_hover_background_color', '' );
		$primary_header_bg_color            = get_theme_mod( 'webshop_primary_header_bg_color', '#f8f8f8' );
		$sec_menu_bg_color                  = get_theme_mod( 'webshop_toggle_button_bg_color', '#EBEBEC' );
		$sec_menu_text_color                = get_theme_mod( 'webshop_toggle_button_text_color', '' );

		// Header button.
		$header_button_text_color             = get_theme_mod( 'webshop_header_button_text_color', '' );
		$header_button_text_hover_color       = get_theme_mod( 'webshop_header_button_text_hover_color', '' );
		$header_button_background_color       = get_theme_mod( 'webshop_header_button_bg_color', '' );
		$header_button_background_hover_color = get_theme_mod( 'webshop_header_button_bg_hover_color', '' );

		// Footer column.
		$footer_col_heading_color         = get_theme_mod( 'webshop_footer_column_heading_color', '' );
		$footer_col_bg_color              = get_theme_mod( 'webshop_footer_column_bg_color', '' );
		$footer_col_text_color            = get_theme_mod( 'webshop_footer_column_text_color', '' );
		$footer_col_link_color            = get_theme_mod( 'webshop_footer_column_link_color', '' );
		$footer_col_list_link_color       = get_theme_mod( 'webshop_footer_column_list_link_color', '' );
		$footer_col_list_separator_enable = get_theme_mod( 'webshop_footer_column_list_sep', true );
		$footer_col_list_separator_color  = get_theme_mod( 'webshop_footer_column_list_sep_color', '' );

		// Footer bar.
		$footer_bar_bg_color   = get_theme_mod( 'webshop_footer_bar_background_color', '' );
		$footer_bar_text_color = get_theme_mod( 'webshop_footer_bar_text_color', '' );
		$footer_bar_link_color = get_theme_mod( 'webshop_footer_bar_link_color', '' );

		// Scroll to top.
		$footer_scroll_to_top_width                  = get_theme_mod( 'webshop_scroll_to_top_width', 54 );
		$footer_scroll_to_top_height                 = get_theme_mod( 'webshop_scroll_to_top_height', 54 );
		$footer_scroll_to_top_roundness              = get_theme_mod( 'webshop_scroll_to_top_roundness', 2 );
		$footer_scroll_to_top_icon_size              = get_theme_mod( 'webshop_scroll_to_top_icon_size', 24 );
		$footer_scroll_to_top_background_color       = get_theme_mod( 'webshop_scroll_to_top_bg_color', '' );
		$footer_scroll_to_top_icon_color             = get_theme_mod( 'webshop_scroll_to_top_icon_color', '' );
		$footer_scroll_to_top_background_hover_color = get_theme_mod( 'webshop_scroll_to_top_bg_hover_color', '' );
		$footer_scroll_to_top_icon_hover_color       = get_theme_mod( 'webshop_scroll_to_top_icon_hover_color', '' );

		// Blog.
		$blog_column_gap = get_theme_mod( 'webshop_blog_column_gap', 2 );
		$blog_row_gap    = get_theme_mod( 'webshop_blog_row_gap', 2.5 );

		/**
		 * Generate dynamic CSS.
		 */
		$parse_css = '';

		// Primary Color.
		$primary_color_css = array(
			'a,
			.site-header a:hover,
			.main-navigation li:hover > a,
			.main-navigation li:focus > a,
			.main-navigation li.focus > a,
			.ws-toggle-navigation li:hover > a,
			.ws-toggle-navigation li:focus > a,
			.ws-toggle-navigation li.focus > a,
			.ws-secondary-menu li:hover > a,
			.ws-secondary-menu li:focus > a,
			.ws-secondary-menu li.focus > a,
			.ws-tertiary-navigation li a:hover,
			.ws-tertiary-navigation li a:focus,
			.main-navigation .current_page_item > a,
			.main-navigation .current-menu-item > a,
			.main-navigation .current_page_ancestor > a,
			.main-navigation .current-menu-ancestor > a,
			.ws-toggle-navigation .current_page_item > a,
			.ws-toggle-navigation .current-menu-item > a,
			.ws-toggle-navigation .current_page_ancestor > a,
			.ws-toggle-navigation .current-menu-ancestor > a,
			.ws-secondary-menu .current_page_item > a,
			.ws-secondary-menu .current-menu-item > a,
			.ws-secondary-menu .current_page_ancestor > a,
			.ws-secondary-menu .current-menu-ancestor > a,
			.ws-tertiary-navigation .current_page_item > a,
			.ws-tertiary-navigation .current-menu-item > a,
			.secondary-menu-toggle:hover,
			.secondary-menu-toggle:focus,
			.entry-header a:hover,
			.entry-meta a:hover,
			.tertiary-menu-toggle:hover,
			.tertiary-menu-toggle:focus,
			.ws-page-header .trail-items a:hover,
			.ws-page-header .trail-items a:focus,
			.site-sidebar a:hover,
			.site-sidebar a:focus,
			.site-sidebar .ws-no-widget a,
			.no-results .page-content a,
			.site-footer li a:hover,
			.site-footer li a:focus,
			.post-navigation .nav-next a:hover,
			.post-navigation .nav-next a:focus,
			.post-navigation .nav-previous a:hover,
			.post-navigation .nav-previous a:focus,
			.ws-filter-sidebar-toggle:hover,
			.ws-filter-sidebar-toggle:focus,
			.ws-entry-cta .read-more-text'
			=> array(
				'color' => esc_html( $primary_color ),
			),

			'button, button:hover, button:active, button:focus,
			input[type="button"]:hover,
			input[type="button"]:active,
			input[type="button"]:focus,
			input[type="reset"]:hover,
			input[type="reset"]:active,
			input[type="reset"]:focus,
			input[type="submit"]:hover,
			input[type="submit"]:active,
			input[type="submit"]:focus,
			.wp-block-button__link:hover,
			.wp-block-button__link:active,
			.wp-block-button__link:focus,
			.button:hover,
			.button:active,
			.button:focus,
			.added_to_cart:hover,
			.added_to_cart:active,
			.added_to_cart:focus,
			.ws-filter-sidebar-toggle:hover,
			.ws-filter-sidebar-toggle:focus,
			.ws-scroll-to-top:hover,
			.entry-footer .ws-entry-cta:hover,
			.entry-footer .ws-entry-cta:active,
			.entry-footer .ws-entry-cta:focus'
			=> array(
				'border-color'     => WS_Utils::adjust_color_brightness( $primary_color, $steps ),
				'background-color' => WS_Utils::adjust_color_brightness( $primary_color, $steps ),
			),

			'button,
			input[type="button"],
			input[type="reset"],
			input[type="submit"],
			.wp-block-button__link,
			.button,
			.added_to_cart,
			button:hover, button:active, button:focus,
			input[type="button"]:hover,
			input[type="button"]:active,
			input[type="button"]:focus,
			input[type="reset"]:hover,
			input[type="reset"]:active,
			input[type="reset"]:focus,
			input[type="submit"]:hover,
			input[type="submit"]:active,
			input[type="submit"]:focus,
			.wp-block-button__link:hover,
			.wp-block-button__link:active,
			.wp-block-button__link:focus,
			.button:hover,
			.button:active,
			.button:focus,
			.added_to_cart:hover,
			.added_to_cart:active,
			.added_to_cart:focus,
			.error-404 .ws-btn,
			.error-404 .ws-btn:hover,
			.error-404 .ws-btn:active,
			.error-404 .ws-btn:focus,
			.page-numbers li:hover > a,
			.page-numbers .current'
			=> array(
				'color' => '#FFF',
			),

			'button,
			input[type="button"],
			input[type="reset"],
			input[type="submit"],
			.wp-block-button__link,
			.button,
			.added_to_cart,
			.ws-header-search:hover button,
			.ws-header-search:focus button,
			.tertiary-menu-toggle:hover .toggle-icon span,
			.tertiary-menu-toggle:focus .toggle-icon span,
			.page-numbers li:hover > a,
			.page-numbers .current,
			.widget-title::before,
			.ws-scroll-to-top,
			.site-sidebar .widget-title::before,
			.entry-footer .ws-entry-cta'
			=> array(
				'background-color' => esc_html( $primary_color ),
			),

			'input[type="text"],
			input[type="email"],
			input[type="url"],
			input[type="password"],
			input[type="search"],
			input[type="number"],
			input[type="tel"],
			input[type="range"],
			input[type="date"],
			input[type="month"],
			input[type="week"],
			input[type="time"],
			input[type="datetime"],
			input[type="datetime-local"],
			input[type="color"],
			textarea,
			.button,
			.select2-container.select2-container--default .selection .select2-selection--single,
			.select2-container.select2-container--default .select2-search.select2-search--dropdown .select2-search__field,
			.select2-container.select2-container--default.select2-container--open .select2-dropdown,
			.entry-footer .ws-entry-cta'
			=> array(
				'border-color' => esc_html( $primary_color ),
			),

			'.ws-entry-cta .ws-icon,
			.entry-meta .ws-icon,
			.ws-header-search .ws-icon--search,
			.main-navigation li:hover > .ws-submenu-toggle .ws-icon,
			.main-navigation li:focus > .ws-submenu-toggle .ws-icon,
			.main-navigation li.focus > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation li:hover > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation li:focus > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation li.focus > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu li:hover > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu li:focus > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu li.focus > .ws-submenu-toggle .ws-icon,
			.main-navigation .current_page_item > .ws-submenu-toggle .ws-icon,
			.main-navigation .current-menu-item > .ws-submenu-toggle .ws-icon,
			.main-navigation .current_page_ancestor > .ws-submenu-toggle .ws-icon,
			.main-navigation .current-menu-ancestor > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current_page_item > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current-menu-item > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current_page_ancestor > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current-menu-ancestor > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu .current_page_item > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu .current-menu-item > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu .current_page_ancestor > .ws-submenu-toggle .ws-icon,
			.ws-secondary-menu .current-menu-ancestor > .ws-submenu-toggle .ws-icon,
			.secondary-menu-toggle:hover .toggle-icon .ws-icon,
			.secondary-menu-toggle:focus .toggle-icon .ws-icon'
			=> array(
				'fill' => esc_html( $primary_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#C7AB62', $primary_color, $primary_color_css );

		// Base Color.
		$base_color_css = array(
			'body,
			button,
			input,
			select,
			optgroup,
			a:hover,
			a:focus,
			a:active,
			input[type="text"],
			input[type="email"],
			input[type="url"],
			input[type="password"],
			input[type="search"],
			input[type="number"],
			input[type="tel"],
			input[type="range"],
			input[type="date"],
			input[type="month"],
			input[type="week"],
			input[type="time"],
			input[type="datetime"],
			input[type="datetime-local"],
			input[type="color"],
			textarea,
			input[type="text"]:focus,
			input[type="email"]:focus,
			input[type="url"]:focus,
			input[type="password"]:focus,
			input[type="search"]:focus,
			input[type="number"]:focus,
			input[type="tel"]:focus,
			input[type="range"]:focus,
			input[type="date"]:focus,
			input[type="month"]:focus,
			input[type="week"]:focus,
			input[type="time"]:focus,
			input[type="datetime"]:focus,
			input[type="datetime-local"]:focus,
			input[type="color"]:focus,
			textarea:focus,
			.site-footer li a,
			.no-results .page-content a:hover,
			.main-navigation a,
			.ws-toggle-navigation a,
			.ws-secondary-navigation a,
			.ws-tertiary-navigation li a,
			.secondary-menu-toggle,
			.tertiary-menu-toggle,
			.post-navigation a:hover,
			.page-numbers li > a,
			.page-numbers li > span,
			.entry-header a,
			.ws-entry-cta .read-more-text:hover,
			.product .wc-block-grid__product-title,
			.site-sidebar .ws-no-widget a:hover,
			.site-sidebar .ws-no-widget a:focus'
			=> array(
				'color' => esc_html( $base_color ),
			),

			'blockquote,
			.menu-toggle span,
			.secondary-menu-toggle .toggle-icon span'
			=> array(
				'border-color' => esc_html( $base_color ),
			),

			'.tertiary-menu-toggle .toggle-icon span'
			=> array(
				'background-color' => esc_html( $base_color ),
			),

			'.main-navigation .ws-icon,
			.ws-toggle-navigation .ws-icon,
			.ws-secondary-menu .ws-icon,
			.secondary-menu-toggle .toggle-icon .ws-icon,
			.close-secondary-menu .ws-icon'
			=> array(
				'fill' => esc_html( $base_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#181818', $base_color, $base_color_css );

		// Headings Color.
		$headings_color_css = array(
			'h1,
			h2,
			h3,
			h4,
			h5,
			h6'
			=> array(
				'color' => esc_html( $headings_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#181818', $headings_color, $headings_color_css );

		// Container width.
		$container_width_css = array(
			'.ws-container'
			=> array(
				'max-width' => esc_html( $container_width ) . 'px',
			),
		);

		$parse_css .= self::webshop_parse_css( 1170, $container_width, $container_width_css );

		// Sidebar width.
		$sidebar_width_css = array(
			'.ws-sidebar-layout--right .site-sidebar'
			=> array(
				'width' => esc_html( $sidebar_width ) . '%',
			),
			'.ws-sidebar-layout--right .site-main'
			=> array(
				'width' => esc_html( 100 - (int) $sidebar_width ) . '%',
			),
		);

		$parse_css .= self::webshop_parse_css( 25, $sidebar_width, $sidebar_width_css, '48em' );

		// Base typography.
		$parse_css .= self::parse_typography_css(
			$base_typography_default,
			$base_typography,
			'body, button, input, select, optgroup, textarea',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);


		// Headings typography.
		$parse_css .= self::parse_typography_css(
			$headings_typography_default,
			$headings_typography,
			'h1 ,h2, h3, h4, h5, h6',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		// Heading H1 typography.
		$parse_css .= self::parse_typography_css(
			$heading_h1_typography_default,
			$heading_h1_typography,
			'h1',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		// Heading H2 typography.
		$parse_css .= self::parse_typography_css(
			$heading_h2_typography_default,
			$heading_h2_typography,
			'h2',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		// Heading H3 typography.
		$parse_css .= self::parse_typography_css(
			$heading_h3_typography_default,
			$heading_h3_typography,
			'h3',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		// Heading H4 typography.
		$parse_css .= self::parse_typography_css(
			$heading_h4_typography_default,
			$heading_h4_typography,
			'h4',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		// Heading H5 typography.
		$parse_css .= self::parse_typography_css(
			$heading_h5_typography_default,
			$heading_h5_typography,
			'h5',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		// Heading H6 typography.
		$parse_css .= self::parse_typography_css(
			$heading_h6_typography_default,
			$heading_h6_typography,
			'h6',
			array(
				'tablet' => 768,
				'mobile' => 600,
			)
		);

		$site_title_color_css = array(
			'.site-title a'
			=> array(
				'color' => esc_html( $site_title_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#181818', $site_title_color, $site_title_color_css );

		$site_title_hover_color_css = array(
			'.site-title a:hover,
			.site-title a:focus'
			=> array(
				'color' => esc_html( $site_title_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#C7AB62', $site_title_hover_color, $site_title_hover_color_css );

		// Site logo height.
		$logo_height_css = array(
			'.custom-logo'
			=> array(
				'max-height' => esc_html( (int) $logo_height ) . 'px',
			),
		);

		$parse_css .= self::webshop_parse_css( '', $logo_height, $logo_height_css );

		// General.
		$general_background_color_css = array(
			'.ws-masthead-lvl2 .ws-container'
			=> array(
				'background-color' => esc_html( $general_background_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $general_background_color, $general_background_color_css );

		// Primary menu.
		$primary_menu_text_color_css = array(
			'.main-navigation a,
			.ws-toggle-navigation a'
			=> array(
				'color' => esc_html( $primary_menu_text_color ),
			),

			'.main-navigation .ws-icon,
			.ws-toggle-navigation .ws-icon'
			=> array(
				'fill' => esc_html( $primary_menu_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#181818', $primary_menu_text_color, $primary_menu_text_color_css );

		$primary_menu_text_hover_color_css = array(
			'.main-navigation li:hover > a,
			.main-navigation li:focus > a,
			.main-navigation li.focus > a,
			.ws-toggle-navigation li:hover > a,
			.ws-toggle-navigation li:focus > a,
			.ws-toggle-navigation li.focus > a'
			=> array(
				'color' => esc_html( $primary_menu_text_hover_color ),
			),

			'.main-navigation li:hover > .ws-submenu-toggle .ws-icon,
			.main-navigation li:focus > .ws-submenu-toggle .ws-icon,
			.main-navigation li.focus > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation li:hover > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation li:focus > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation li.focus > .ws-submenu-toggle .ws-icon'
			=> array(
				'fill' => esc_html( $primary_menu_text_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#C7AB62', $primary_menu_text_hover_color, $primary_menu_text_hover_color_css );

		$primary_menu_text_active_color_css = array(
			'.main-navigation .current_page_item > a,
			.main-navigation .current-menu-item > a,
			.main-navigation .current_page_ancestor > a,
			.main-navigation .current-menu-ancestor > a,
			.ws-toggle-navigation .current_page_item > a,
			.ws-toggle-navigation .current-menu-item > a,
			.ws-toggle-navigation .current_page_ancestor > a,
			.ws-toggle-navigation .current-menu-ancestor > a'
			=> array(
				'color' => esc_html( $primary_menu_text_active_color ),
			),

			'.main-navigation .current_page_item > .ws-submenu-toggle .ws-icon,
			.main-navigation .current-menu-item > .ws-submenu-toggle .ws-icon,
			.main-navigation .current_page_ancestor > .ws-submenu-toggle .ws-icon,
			.main-navigation .current-menu-ancestor > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current_page_item > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current-menu-item > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current_page_ancestor > .ws-submenu-toggle .ws-icon,
			.ws-toggle-navigation .current-menu-ancestor > .ws-submenu-toggle .ws-icon'
			=> array(
				'fill' => esc_html( $primary_menu_text_active_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#C7AB62', $primary_menu_text_active_color, $primary_menu_text_active_color_css );

		$hamburger_icon_color_css = array(
			'.menu-toggle span'
			=> array(
				'border-color' => esc_html( $hamburger_icon_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $hamburger_icon_color, $hamburger_icon_color_css );

		$hamburger_icon_hover_color_css = array(
			'.menu-toggle:hover span'
			=> array(
				'border-color' => esc_html( $hamburger_icon_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $hamburger_icon_hover_color, $hamburger_icon_hover_color_css );

		// Sub menu.
		$sub_menu_text_color_css = array(
			'.main-navigation ul ul a'
			=> array(
				'color' => esc_html( $sub_menu_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $sub_menu_text_color, $sub_menu_text_color_css );

		$sub_menu_text_hover_color_css = array(
			'.main-navigation ul ul li:hover > a,
			.main-navigation ul ul li.current-menu-item:hover > a,
			.main-navigation ul ul li.current_page_item:hover > a'
			=> array(
				'color' => esc_html( $sub_menu_text_hover_color ),
			),

			'.main-navigation ul ul li.current-menu-item:hover > .ws-submenu-toggle .ws-icon,
			main-navigation ul ul li.current_page_item:hover > .ws-submenu-toggle .ws-icon'
			=> array(
				'fill' => esc_html( $sub_menu_text_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $sub_menu_text_hover_color, $sub_menu_text_hover_color_css );

		$sub_menu_text_active_color_css = array(
			'.main-navigation ul ul li.current-menu-item > a,
			.main-navigation ul ul li.current_page_item > a'
			=> array(
				'color' => esc_html( $sub_menu_text_active_color ),
			),

			'.main-navigation ul ul li.current-menu-item > .ws-submenu-toggle .ws-icon,
			main-navigation ul ul li.current_page_item > .ws-submenu-toggle .ws-icon'
			=> array(
				'fill' => esc_html( $sub_menu_text_active_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $sub_menu_text_active_color, $sub_menu_text_active_color_css );

		$sub_menu_background_color_css = array(
			'.main-navigation ul ul'
			=> array(
				'background-color' => esc_html( $sub_menu_background_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $sub_menu_background_color, $sub_menu_background_color_css );

		// Primary header.
		$primary_header_bg_color_css = array(
			'.ws-masthead-lvl1'
			=> array(
				'background-color' => esc_html( $primary_header_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#f8f8f8', $primary_header_bg_color, $primary_header_bg_color_css );

		// Secondary menu.
		$sec_menu_bg_color_css = array(
			'.secondary-menu-toggle'
			=> array(
				'background-color' => esc_html( $sec_menu_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#EBEBEC', $sec_menu_bg_color, $sec_menu_bg_color_css );

		$sec_menu_text_color_css = array(
			'.secondary-menu-toggle'
			=> array(
				'color' => esc_html( $sec_menu_text_color ),
			),
			'.secondary-menu-toggle .toggle-icon span'
			=> array(
				'border-color' => esc_html( $sec_menu_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $sec_menu_bg_color, $sec_menu_text_color_css );

		$sec_menu_text_hover_color_css = array(
			'.site-header a:hover'
			=> array(
				'color' => esc_html( $sec_menu_text_hover_color ),
			),
			'.secondary-menu-toggle:hover .toggle-icon span'
			=> array(
				'border-color' => esc_html( $sec_menu_text_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $sec_menu_text_hover_color, $sec_menu_text_hover_color_css );

		$secondary_menu_bg_color_css = array(
			'.ws-secondary-navigation'
			=> array(
				'background-color' => esc_html( $secondary_menu_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $secondary_menu_bg_color, $secondary_menu_bg_color_css );

		$secondary_menu_text_color_css = array(
			'.ws-secondary-navigation a'
			=> array(
				'color' => esc_html( $secondary_menu_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $secondary_menu_text_color, $secondary_menu_text_color_css );

		$secondary_menu_text_hover_color_css = array(
			'.ws-secondary-navigation a:hover'
			=> array(
				'color' => esc_html( $secondary_menu_text_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $secondary_menu_text_hover_color, $secondary_menu_text_hover_color_css );

		$secondary_menu_text_active_color_css = array(
			'.ws-secondary-navigation a:active'
			=> array(
				'color' => esc_html( $secondary_menu_text_active_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $secondary_menu_text_active_color, $secondary_menu_text_active_color_css );

		$secondary_menu_item_hover_bg_color_css = array(
			'.ws-secondary-navigation a:hover'
			=> array(
				'background-color' => esc_html( $secondary_menu_item_hover_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $secondary_menu_item_hover_bg_color, $secondary_menu_item_hover_bg_color_css );

		// Header button.
		$header_button_text_color_css = array(
			'.ws-header-button'
			=> array(
				'color' => esc_html( $header_button_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $header_button_text_color, $header_button_text_color_css );

		$header_button_text_hover_color_css = array(
			'.ws-masthead-lvl2 .ws-header-button:hover, .ws-masthead-lvl2 .ws-header-button:focus'
			=> array(
				'color' => esc_html( $header_button_text_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $header_button_text_hover_color, $header_button_text_hover_color_css );

		$header_button_background_color_css = array(
			'.ws-header-button'
			=> array(
				'background-color' => esc_html( $header_button_background_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $header_button_background_color, $header_button_background_color_css );

		$header_button_background_hover_color_css = array(
			'.ws-header-button:hover'
			=> array(
				'background-color' => esc_html( $header_button_background_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $header_button_background_hover_color, $header_button_background_hover_color_css );

		// Blog.
		$blog_column_gap_css = array(
			'.ws-posts'
			=> array(
				'column-gap' => esc_html( $blog_column_gap ) . 'em',
			),
		);

		$parse_css .= self::webshop_parse_css( '', $blog_column_gap, $blog_column_gap_css );

		$blog_row_gap_css = array(
			'.ws-posts'
			=> array(
				'row-gap' => esc_html( $blog_row_gap ) . 'em',
			),
		);

		$parse_css .= self::webshop_parse_css( '', $blog_row_gap, $blog_row_gap_css );

		// Footer column.
		$footer_col_heading_color_css = array(
			'.ws-footer-cols .widget-title'
			=> array(
				'color' => esc_html( $footer_col_heading_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_col_heading_color, $footer_col_heading_color_css );

		$footer_col_bg_color_css = array(
			'.ws-footer-cols'
			=> array(
				'background-color' => esc_html( $footer_col_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_col_bg_color, $footer_col_bg_color_css );

		$footer_col_text_color_css = array(
			'.ws-footer-cols'
			=> array(
				'color' => esc_html( $footer_col_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_col_text_color, $footer_col_text_color_css );

		$footer_col_link_color_css = array(
			'.ws-footer-cols a'
			=> array(
				'color' => esc_html( $footer_col_link_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_col_link_color, $footer_col_link_color_css );

		$footer_col_list_link_color_css = array(
			'.ws-footer-cols li a'
			=> array(
				'color' => esc_html( $footer_col_list_link_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_col_list_link_color, $footer_col_list_link_color_css );

		if ( ! $footer_col_list_separator_enable ) {
			$parse_css .= '.ws-footer-cols li { border-width: 0px }';
		}

		$footer_col_list_separator_color_css = array(
			'.ws-footer-cols li'
			=> array(
				'border-color' => esc_html( $footer_col_list_separator_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_col_list_separator_color, $footer_col_list_separator_color_css );

		// Footer bar.
		$footer_bar_bg_color_css = array(
			'.ws-footer-bar'
			=> array(
				'background-color' => esc_html( $footer_bar_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_bar_bg_color, $footer_bar_bg_color_css );

		$footer_bar_text_color_css = array(
			'.ws-footer-bar'
			=> array(
				'color' => esc_html( $footer_bar_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_bar_text_color, $footer_bar_text_color_css );

		$footer_bar_link_color_css = array(
			'.ws-footer-bar a'
			=> array(
				'color' => esc_html( $footer_bar_link_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_bar_link_color, $footer_bar_link_color_css );

		// Scroll to top.
		$footer_scroll_to_top_width_css = array(
			'.ws-scroll-to-top'
			=> array(
				'width' => esc_html( $footer_scroll_to_top_width ) . 'px',
			),
		);

		$parse_css .= self::webshop_parse_css( 54, $footer_scroll_to_top_width, $footer_scroll_to_top_width_css );

		$footer_scroll_to_top_height_css = array(
			'.ws-scroll-to-top'
			=> array(
				'height' => esc_html( $footer_scroll_to_top_height ) . 'px',
			),
		);

		$parse_css .= self::webshop_parse_css( 54, $footer_scroll_to_top_height, $footer_scroll_to_top_height_css );

		$footer_scroll_to_top_roundness_css = array(
			'.ws-scroll-to-top'
			=> array(
				'border-radius' => esc_html( $footer_scroll_to_top_roundness ) . 'px',
			),
		);

		$parse_css .= self::webshop_parse_css( 2, $footer_scroll_to_top_roundness, $footer_scroll_to_top_roundness_css );

		$footer_scroll_to_top_icon_size_css = array(
			'.ws-scroll-to-top .ws-icon'
			=> array(
				'height' => esc_html( $footer_scroll_to_top_icon_size ) . 'px',
				'width'  => esc_html( $footer_scroll_to_top_icon_size ) . 'px',
			),
		);

		$parse_css .= self::webshop_parse_css( 24, $footer_scroll_to_top_icon_size, $footer_scroll_to_top_icon_size_css );

		$footer_scroll_to_top_background_color_css = array(
			'.ws-scroll-to-top'
			=> array(
				'background-color' => esc_html( $footer_scroll_to_top_background_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_scroll_to_top_background_color, $footer_scroll_to_top_background_color_css );

		$footer_scroll_to_top_icon_color_css = array(
			'.ws-scroll-to-top .ws-icon'
			=> array(
				'fill' => esc_html( $footer_scroll_to_top_icon_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_scroll_to_top_icon_color, $footer_scroll_to_top_icon_color_css );

		$footer_scroll_to_top_background_hover_color_css = array(
			'.ws-scroll-to-top:hover'
			=> array(
				'background-color' => esc_html( $footer_scroll_to_top_background_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_scroll_to_top_background_hover_color, $footer_scroll_to_top_background_hover_color_css );

		$footer_scroll_to_top_icon_hover_color_css = array(
			'.ws-scroll-to-top .ws-icon:hover'
			=> array(
				'fill' => esc_html( $footer_scroll_to_top_icon_hover_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $footer_scroll_to_top_icon_hover_color, $footer_scroll_to_top_icon_hover_color_css );

		return $parse_css;
	}

	/**
	 * Parses CSS for woocommerce calling webshop_parse_css() method.
	 *
	 * @return string Generated CSS.
	 */
	public static function get_woocommerce_css() {

		/**
		 * Filter for color darken factor.
		 *
		 * @since 1.0.0
		 */
		$steps = apply_filters( 'webshop_color_darken_factor', - 25 );

		/**
		 * Variable declarations.
		 */
		// Primary color.
		$primary_color = get_theme_mod( 'webshop_primary_color', '#C7AB62' );
		$base_color    = get_theme_mod( 'webshop_base_color', '#181818' );

		// Shop.
		$shop_product_title_color           = get_theme_mod( 'webshop_shop_title_color', '' );
		$shop_product_price_color           = get_theme_mod( 'webshop_shop_price_color', '' );
		$shop_product_sale_badge_text_color = get_theme_mod( 'webshop_shop_sale_badge_text_color', '' );
		$shop_product_sale_badge_bg_color   = get_theme_mod( 'webshop_shop_sale_badge_bg_color', '' );
		$shop_product_column_gap            = get_theme_mod( 'webshop_shop_column_gap', 2 );
		$shop_product_row_gap               = get_theme_mod( 'webshop_shop_row_gap', 2 );

		// Single product.
		$single_product_image_area_width = get_theme_mod( 'webshop_single_product_image_area_width', 50 );

		// Store notice.
		$store_notice_text_color = get_theme_mod( 'webshop_store_notice_text_color', '' );
		$store_notice_link_color = get_theme_mod( 'webshop_store_notice_link_color', '' );
		$store_notice_bg_color   = get_theme_mod( 'webshop_store_notice_bg_color', '' );

		$cart_amount       = get_theme_mod( 'webshop_header_cart_amount', true );
		$cart_items_number = get_theme_mod( 'webshop_header_cart_items_count', true );

		/**
		 * Generate dynamic CSS.
		 */
		$parse_css = '';

		$primary_color_css = array(
			'.wc-block-grid__product-rating .star-rating span:before,
			.wc-block-grid__product-rating .wc-block-grid__product-rating__stars span:before,
			.price ins .amount,
			.price > .amount,
			.single-product .product .entry-summary .woocommerce-review-link:hover,
			.stock.in-stock,
			.woocommerce-cart .product-subtotal,
			.site-header-cart .amount,
			.ws-filter-sidebar-toggle:hover,
			.ws-filter-sidebar-toggle:focus,
			.ws-filter-sidebar .ws-no-widget a,
			.product_list_widget .mini_cart_item a:hover,
			.product_list_widget .mini_cart_item a:focus,
			.product_list_widget .mini_cart_item .quantity,
			.star-rating span::before,
			p.stars:hover a::before,
			p.stars.selected a.active::before,
			p.stars.selected a:not(.active)::before,
			.woocommerce-tabs ul.tabs li.active a,
			.woocommerce-password-strength.strong,
			.woocommerce-MyAccount-navigation ul li a:hover,
			.woocommerce-MyAccount-navigation ul li a:focus,
			.woocommerce-MyAccount-content a:visited
			.woocommerce-message a,
			.woocommerce-info a,
			.woocommerce-error a,
			.woocommerce-noreviews a,
			.ws-filter-sidebar a:hover,
			.ws-filter-sidebar a:focus,
			.woocommerce .woocommerce-widget-layered-nav-list__item--chosen a:before,
			.woocommerce .widget_layered_nav_filters ul li a:before,
			.no-comments a'
			=> array(
				'color' => esc_html( $primary_color ),
			),

			'.ws-filter-sidebar-toggle:hover .ws-icon--filter,
			.ws-filter-sidebar-toggle:focus .ws-icon--filter,
			.product_list_widget .mini_cart_item .ws-icon--close-circle:hover,
			.product_list_widget .mini_cart_item .ws-icon--close-circle:focus,
			.woocommerce-cart .product-remove a:hover,
			.woocommerce-cart .product-remove a:focus'
			=> array(
				'fill' => esc_html( $primary_color ),
			),

			'.cart-collaterals a:hover'
			=> array(
				'border-color'     => WS_Utils::adjust_color_brightness( $primary_color, $steps ),
				'background-color' => WS_Utils::adjust_color_brightness( $primary_color, $steps ),
			),

			'.site-header-cart .button.checkout:hover,
			.site-header-cart .button.checkout:focus,
			.woocommerce-MyAccount-navigation ul .is-active a:hover,
			.woocommerce-MyAccount-navigation ul .is-active a:focus'
			=> array(
				'background-color' => WS_Utils::adjust_color_brightness( $primary_color, $steps ),
			),

			'.onsale,
			.wc-block-grid__product-onsale,
			.cart-collaterals a,
			.site-header-cart .cart-contents .count,
			.site-header-cart .button.checkout,
			.woocommerce-error,
			.woocommerce-noreviews,
			p.no-comments,
			.widget_price_filter .ui-slider .ui-slider-handle,
			.widget_price_filter .ui-slider .ui-slider-range,
			.woocommerce-MyAccount-navigation ul .is-active a,
			.woocommerce-notices-wrapper .woocommerce-message,
			.select2-container.select2-container--default .select2-selection--single .select2-selection__clear,
			.demo_store'
			=> array(
				'background-color' => esc_html( $primary_color ),
			),

			'.single-product .product .woocommerce-product-gallery ol.flex-control-thumbs li img.flex-active,
			.product_list_widget .mini_cart_item .remove_from_cart_button:hover,
			.product_list_widget .mini_cart_item .remove_from_cart_button:focus,
			.woocommerce-tabs ul.tabs li.active a::after'
			=> array(
				'border-color' => esc_html( $primary_color ),
			),

			'li.product .button,
			li.product .add_to_cart_button,
			li.product .added_to_cart,
			.onsale,
			.wc-block-grid__product-onsale,
			.woocommerce-notices-wrapper,
			.woocommerce-notices-wrapper .restore-item,
			.cart-collaterals a,
			.site-header-cart .cart-contents .count,
			.site-header-cart .button.checkout,
			.woocommerce-error,
			.woocommerce-account .woocommerce-Button,
			.woocommerce-MyAccount-navigation ul .is-active a,
			.woocommerce-account .woocommerce-MyAccount-navigation ul .is-active a:hover,
			.woocommerce-MyAccount-navigation ul .is-active a:focus,
			.woocommerce-MyAccount-content table .button:visited,
			.woocommerce-message .button,
			.woocommerce-info .button,
			.woocommerce-error .button,
			.woocommerce-noreviews .button,
			.no-comments .button,
			.cart-empty,
			.return-to-shop .button'
			=> array(
				'color' => '#FFF',
			),

			'.form-row.woocommerce-validated input.input-text'
			=> array(
				'box-shadow' => 'inset 2px 0 0 ' . esc_html( $primary_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#C7AB62', $primary_color, $primary_color_css );

		// Base Color.
		$base_color_css = array(
			'.price del,
			.woocommerce-cart thead .product-subtotal,
			.woocommerce-cart td,
			.woocommerce-cart td:before,
			.woocommerce-cart .product-remove a,
			.woocommerce-cart .actions > .button,
			.product_list_widget .mini_cart_item a,
			.product_list_widget .mini_cart_item .remove_from_cart_button,
			p.stars a::before,
			p.stars a:hover ~ a::before,
			.woocommerce-tabs ul.tabs li a,
			.widget_shopping_cart .button,
			.woocommerce-MyAccount-navigation ul li a,
			.ws-filter-sidebar .ws-no-widget a:hover,
			.ws-filter-sidebar .ws-no-widget a:focus'
			=> array(
				'color' => esc_html( $base_color ),
			),

			'.woocommerce-cart .product-remove a,
			product_list_widget .mini_cart_item .remove_from_cart_button'
			=> array(
				'border-color' => esc_html( $base_color ),
			),

			'.ws-filter-sidebar-toggle .ws-icon--filter,
			.ws-close-filter-sidebar .ws-icon'
			=> array(
				'fill' => esc_html( $base_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '#181818', $base_color, $base_color_css );

		$shop_product_title_color_css = array(
			'li.product .woocommerce-loop-category__title,
			li.product .woocommerce-loop-product__title,
			li.product .wc-block-grid__product-title'
			=> array(
				'color' => esc_html( $shop_product_title_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $shop_product_title_color, $shop_product_title_color_css );

		$shop_product_price_color_css = array(
			'.price ins .amount,
			.price > .amount'
			=> array(
				'color' => esc_html( $shop_product_price_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $shop_product_price_color, $shop_product_price_color_css );

		$shop_product_sale_badge_text_color_css = array(
			'.archive .onsale,
			.wc-block-grid__product-onsale '
			=> array(
				'color' => esc_html( $shop_product_sale_badge_text_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $shop_product_sale_badge_text_color, $shop_product_sale_badge_text_color_css );

		$shop_product_sale_badge_bg_color_css = array(
			'.archive .onsale,
			.wc-block-grid__product-onsale '
			=> array(
				'background-color' => esc_html( $shop_product_sale_badge_bg_color ),
			),
		);

		$parse_css .= self::webshop_parse_css( '', $shop_product_sale_badge_bg_color, $shop_product_sale_badge_bg_color_css );

		$shop_product_column_gap_css = array(
			'.products'
			=> array(
				'column-gap' => esc_html( $shop_product_column_gap ) . 'em',
			),
		);

		$parse_css .= self::webshop_parse_css( 2, $shop_product_column_gap, $shop_product_column_gap_css, '37.5em' );

		$shop_product_column_row_css = array(
			'.products'
			=> array(
				'row-gap' => esc_html( $shop_product_row_gap ) . 'em',
			),
		);

		$parse_css .= self::webshop_parse_css( 2, $shop_product_row_gap, $shop_product_column_row_css, '37.5em' );

		$single_product_image_area_width_css = array(
			'.single-product .product .woocommerce-product-gallery'
			=> array(
				'--product-gallery-width' => esc_html( $single_product_image_area_width ) . '%',
			),
		);

		$singe_product_entry_summary_width_css = array(
			'.single-product .product .entry-summary'
			=> array(
				'--entry-summary-width' => esc_html( 100 - (int) $single_product_image_area_width ) . '%',
			),
		);

		$parse_css .= self::webshop_parse_css( 50, $single_product_image_area_width, $single_product_image_area_width_css, '48em' );
		$parse_css .= self::webshop_parse_css( 50, $single_product_image_area_width, $singe_product_entry_summary_width_css );

		if ( function_exists( 'is_store_notice_showing' ) && is_store_notice_showing() ) {

			$store_notice_text_color_css = array(
				'.demo_store'
				=> array(
					'color' => esc_html( $store_notice_text_color ),
				),
			);

			$parse_css .= self::webshop_parse_css( '', $store_notice_text_color, $store_notice_text_color_css );

			$store_notice_link_color_css = array(
				'.demo_store a'
				=> array(
					'color' => esc_html( $store_notice_link_color ),
				),
			);

			$parse_css .= self::webshop_parse_css( '', $store_notice_link_color, $store_notice_link_color_css );

			$store_notice_bg_color_css = array(
				'.demo_store'
				=> array(
					'background-color' => esc_html( $store_notice_bg_color ),
				),
			);

			$parse_css .= self::webshop_parse_css( '', $store_notice_bg_color, $store_notice_bg_color_css );
		}

		if ( ! $cart_amount ) {
			$parse_css .= '@media screen and (min-width: 37.5em){.site-header-cart .cart-contents .amount{display: none;}}';
		}

		if ( ! $cart_items_number ) {
			$parse_css .= '.site-header-cart .cart-contents .count{display:none;}';
		}

		return $parse_css;
	}

	/**
	 * Parses CSS.
	 *
	 * @param string|array $default_value Default value.
	 * @param string|array $output_value  Updated value.
	 * @param array        $css_output    Array of CSS.
	 * @param string       $min_media     Min Media breakpoint.
	 * @param string       $max_media     Max Media breakpoint.
	 *
	 * @return string Generated CSS.
	 */
	public static function webshop_parse_css( $default_value, $output_value, $css_output = array(), $min_media = '', $max_media = '' ) {

		// Return if default value matches.
		if ( $default_value == $output_value ) {
			return;
		}

		$parse_css = '';

		if ( is_array( $css_output ) && count( $css_output ) > 0 ) {

			foreach ( $css_output as $selector => $properties ) {

				if ( null === $properties ) {
					break;
				}

				if ( ! count( $properties ) ) {
					continue;
				}

				$temp_parse_css   = $selector . '{';
				$properties_added = 0;

				foreach ( $properties as $property => $value ) {

					if ( '' === $value ) {
						continue;
					}

					$properties_added ++;
					$temp_parse_css .= $property . ':' . $value . ';';
				}

				$temp_parse_css .= '}';

				if ( $properties_added > 0 ) {
					$parse_css .= $temp_parse_css;
				}
			}

			if ( '' !== $parse_css && ( '' !== $min_media || '' !== $max_media ) ) {

				$media_css       = '@media ';
				$min_media_css   = '';
				$max_media_css   = '';
				$media_separator = '';

				if ( '' !== $min_media ) {
					$min_media_css = '(min-width:' . $min_media . ')';
				}

				if ( '' !== $max_media ) {
					$max_media_css = '(max-width:' . $max_media . ')';
				}

				if ( '' !== $min_media && '' !== $max_media ) {
					$media_separator = ' and ';
				}

				$media_css .= $min_media_css . $media_separator . $max_media_css . '{' . $parse_css . '}';

				return $media_css;

			}
		}

		return $parse_css;
	}

	/**
	 * Parses CSS.
	 *
	 * @param string|array $default_value Default value.
	 * @param string|array $output_value  Updated value.
	 * @param array        $css_output    Array of CSS.
	 * @param string       $min_media     Min Media breakpoint.
	 * @param string       $max_media     Max Media breakpoint.
	 *
	 * @return string Generated CSS.
	 */
	public static function parse_typography_css( $default_value, $output_value, $selector, $devices = array() ) {

		if ( $default_value == $output_value ) {
			return;
		}

		$parse_css = '';
		$parse_css .= $selector . '{';

		// For font family.
		if ( isset( $output_value['font-family'] ) && ( $output_value['font-family'] != $default_value['font-family'] ) ) {
			$parse_css .= 'font-family:' . $output_value['font-family'] . ';';
		}

		// For font style.
		if ( isset( $output_value['font-style'] ) && ( $output_value['font-style'] != $default_value['font-style'] ) ) {
			$parse_css .= 'font-style:' . $output_value['font-style'] . ';';
		}

		// For text transform.
		if ( isset( $output_value['text-transform'] ) && ( $output_value['text-transform'] != $default_value['text-transform'] ) ) {
			$parse_css .= 'text-transform:' . $output_value['text-transform'] . ';';
		}

		// For text decoration.
		if ( isset( $output_value['text-decoration'] ) && ( $output_value['text-decoration'] != $default_value['text-decoration'] ) ) {
			$parse_css .= 'text-decoration:' . $output_value['text-decoration'] . ';';
		}

		// For font weight.
		if ( isset( $output_value['font-weight'] ) && ( $output_value['font-weight'] != $default_value['font-weight'] ) ) {
			$font_weight_value = $output_value['font-weight'];

			if ( 'italic' === $font_weight_value || 'regular' === $font_weight_value ) {
				$parse_css .= 'font-weight:' . 400 . ';';
			} else {
				$parse_css .= 'font-weight:' . str_replace( 'italic', '', $font_weight_value ) . ';';
			}
		}

		// For font size on desktop.
		if ( isset( $output_value['font-size']['desktop'] ) && ( $output_value['font-size']['desktop'] != $default_value['font-size']['desktop'] ) ) {
			$parse_css .= 'font-size:' . $output_value['font-size']['desktop'] . 'rem;';
		}

		// For line height on desktop.
		if ( isset( $output_value['line-height']['desktop'] ) && ( $output_value['line-height']['desktop'] != $default_value['line-height']['desktop'] ) ) {
			$parse_css .= 'line-height:' . $output_value['line-height']['desktop'] . ';';
		}

		// For letter spacing on desktop.
		if ( isset( $output_value['letter-spacing']['desktop'] ) && ( $output_value['letter-spacing']['desktop'] != $default_value['letter-spacing']['desktop'] ) ) {
			$parse_css .= 'letter-spacing:' . $output_value['letter-spacing']['desktop'] . 'px;';
		}

		$parse_css .= '}';

		// For responsive devices.
		if ( is_array( $devices ) ) {

			foreach ( $devices as $device => $size ) {

				// For tablet devices.
				if ( 'tablet' === $device && $size ) {
					if ( ( isset( $output_value['font-size']['tablet'] ) && $output_value['font-size']['tablet'] ) || ( isset( $output_value['line-height']['tablet'] ) && $output_value['line-height']['tablet'] ) || ( isset( $output_value['letter-spacing']['tablet'] ) && $output_value['letter-spacing']['tablet'] ) ) {
						$parse_css .= '@media(max-width:' . $size . 'px){';
						$parse_css .= $selector . '{';

						// For font size on tablet.
						if ( isset( $output_value['font-size']['tablet'] ) && ( $output_value['font-size']['tablet'] != $default_value['font-size']['tablet'] ) ) {
							$parse_css .= 'font-size:' . $output_value['font-size']['tablet'] . 'rem;';
						}

						// For line height on tablet.
						if ( isset( $output_value['line-height']['tablet'] ) && ( $output_value['line-height']['tablet'] != $default_value['line-height']['tablet'] ) ) {
							$parse_css .= 'line-height:' . $output_value['line-height']['tablet'] . ';';
						}

						// For letter spacing on tablet.
						if ( isset( $output_value['letter-spacing']['tablet'] ) && ( $output_value['letter-spacing']['tablet'] != $default_value['letter-spacing']['tablet'] ) ) {
							$parse_css .= 'letter-spacing:' . $output_value['letter-spacing']['tablet'] . 'px;';
						}

						$parse_css .= '}';
						$parse_css .= '}';
					}
				}

				// For mobile devices.
				if ( 'mobile' === $device && $size ) {
					if ( ( isset( $output_value['font-size']['mobile'] ) && $output_value['font-size']['mobile'] ) || ( isset( $output_value['line-height']['mobile'] ) && $output_value['line-height']['mobile'] ) || ( isset( $output_value['letter-spacing']['mobile'] ) && $output_value['letter-spacing']['mobile'] ) ) {
						$parse_css .= '@media(max-width:' . $size . 'px){';
						$parse_css .= $selector . '{';

						// For font size on mobile.
						if ( isset( $output_value['font-size']['mobile'] ) && ( $output_value['font-size']['mobile'] != $default_value['font-size']['mobile'] ) ) {
							$parse_css .= 'font-size:' . $output_value['font-size']['mobile'] . 'rem;';
						}

						// For line height on mobile.
						if ( isset( $output_value['line-height']['mobile'] ) && ( $output_value['line-height']['mobile'] != $default_value['line-height']['mobile'] ) ) {
							$parse_css .= 'line-height:' . $output_value['line-height']['mobile'] . ';';
						}

						// For letter spacing on mobile.
						if ( isset( $output_value['letter-spacing']['mobile'] ) && ( $output_value['letter-spacing']['mobile'] != $default_value['letter-spacing']['mobile'] ) ) {
							$parse_css .= 'letter-spacing:' . $output_value['letter-spacing']['mobile'] . 'px;';
						}

						$parse_css .= '}';
						$parse_css .= '}';
					}
				}
			}
		}

		return $parse_css;

	}
}
