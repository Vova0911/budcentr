<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webshop_body_classes' ) ) :

	/**
	 * Adds custom classes to the array of body classes.
	 *
	 * @param array $classes Classes for the body element.
	 * @return array
	 */
	function webshop_body_classes( $classes ) {

		// Adds a class of hfeed to non-singular pages.
		if ( ! is_singular() ) {
			$classes[] = 'hfeed';
		}

		$hide_title = get_post_meta( get_the_ID(), 'webshop_hide_title', true );

		if ( $hide_title ) {
			$classes[] = 'ws-page-header--hidden';
		}

		if ( ! is_page_template( 'page-templates/template-webshop-page-builder.php' ) ) {
			$classes[] = 'ws-sidebar-layout--' . webshop_get_current_layout();
		} else {
			$classes[] = 'ws-sidebar-layout--no-sidebar';
		}

		return $classes;
	}
	add_filter( 'body_class', 'webshop_body_classes' );
endif;

if ( ! function_exists( 'webshop_pingback_header' ) ) :

	/**
	 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
	 */
	function webshop_pingback_header() {

		if ( is_singular() && pings_open() ) {
			printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
		}
	}
	add_action( 'wp_head', 'webshop_pingback_header' );
endif;

if ( ! function_exists( 'webshop_get_current_layout' ) ) :

	/**
	 * Get the current layout of the page
	 *
	 * @return string layout.
	 */
	function webshop_get_current_layout() {

		$default_layout = get_theme_mod( 'webshop_sidebar_layout_default', 'right' );

		switch ( true ) {

			case ( is_singular( 'page' ) || is_404() ):
				$page_layout = get_theme_mod( 'webshop_sidebar_layout_page', 'default' );
				$layout      = 'default' !== $page_layout ? $page_layout : $default_layout;

				break;

			case ( is_singular() ):
				$single_post_layout    = get_theme_mod( 'webshop_sidebar_layout_single_post', 'default' );
				$single_product_layout = get_theme_mod( 'webshop_sidebar_layout_single_product', 'default' );

				if ( WS_Utils::is_wc_active() && is_product() ) { // WC single product.
					$layout = 'default' !== $single_product_layout ? $single_product_layout : $default_layout;
				} else {
					$layout = 'default' !== $single_post_layout ? $single_post_layout : $default_layout;
				}

				break;

			case ( is_archive() || is_home() ):
				$archive_layout = get_theme_mod( 'webshop_sidebar_layout_archive', 'default' );
				$wc_layout      = get_theme_mod( 'webshop_sidebar_layout_wc', 'default' );

				if ( WS_Utils::is_wc_active() && is_woocommerce() ) {
					$layout = 'default' !== $wc_layout ? $wc_layout : $default_layout;
				} else {
					$layout = 'default' !== $archive_layout ? $archive_layout : $default_layout;
				}

				break;

			default:
				$layout = get_theme_mod( 'webshop_sidebar_layout_default', 'right' );
		}

		/**
		 * Filter for current layout.
		 *
		 * @since 1.0.0
		 */
		return apply_filters( 'webshop_current_layout', $layout );
	}
endif;

if ( ! function_exists( 'webshop_posts_classes' ) ) :

	/**
	 * Add classes to the posts wrapper.
	 *
	 * @param array $classes Posts wrapper classnames.
	 * @return array
	 */
	function webshop_posts_classes( $classes ) {

		$blog_style           = get_theme_mod( 'webshop_blog_style', 'grid' );
		$grid_cols            = get_theme_mod( 'webshop_blog_grid_column', '2' );
		$grid_style           = get_theme_mod( 'webshop_blog_grid_style', 'normal' );
		$highlight_first_post = get_theme_mod( 'webshop_blog_highlight_first_post', true );

		if ( 'grid' === $blog_style ) {
			$classes[] = "ws-grid-col--{$grid_cols}";

			if ( '2' === $grid_cols && $highlight_first_post && 'overlay' !== $grid_style ) {
				$classes[] = 'ws-first-post--highlight';
			}

			if ( 'overlay' === $grid_style ) {
				$classes[] = "ws-grid-style--{$grid_style}";
			}
		}

		if ( 'list' === $blog_style ) {
			$classes[] = 'ws-blog-style--list';
		}

		return $classes;
	}
	add_filter( 'webshop_posts_classes', 'webshop_posts_classes' );
endif;

if ( ! function_exists( 'webshop_infinite_load_js_localize' ) ) :

	/**
	 * Add required params for infinite load.
	 *
	 * @param array $arr Localized array.
	 * @return mixed
	 */
	function webshop_infinite_load_js_localize( $arr ) {

		global $wp_query;

		$arr['queryVars']             = wp_json_encode( $wp_query->query_vars );
		$arr['ajaxUrl']               = admin_url( 'admin-ajax.php' );
		$arr['infiniteCount']         = 2;
		$arr['infiniteTotal']         = $wp_query->max_num_pages;
		$arr['pagination']            = get_theme_mod( 'webshop_blog_pagination_style', 'number' );
		$arr['infiniteLoadEvent']     = get_theme_mod( 'webshop_blog_infinite_load_event', 'button' );
		$arr['infiniteNonce']         = wp_create_nonce( 'webshop_infinite_load_nonce' );
		$arr['allPostsLoadedMessage'] = __( 'All posts loaded!', 'webshop' );

		return $arr;
	}
	add_filter( 'webshop_infinite_load_params', 'webshop_infinite_load_js_localize' );
endif;

if ( ! function_exists( 'webshop_post_class' ) ) :

	/**
	 * Adds custom classes to the array of post classes.
	 *
	 * @param array $classes Post classname.
	 * @return mixed
	 */
	function webshop_post_class( $classes ) {

		if ( ! array_key_exists( 'post', $classes ) ) {
			$classes[] = 'post';
		}

		return $classes;
	}
	add_filter( 'post_class', 'webshop_post_class' );
endif;

if ( ! function_exists( 'webshop_add_submenu_icon' ) ) :

	/**
	 * Add submenu icon after the menu title.
	 *
	 * @since 1.0.0
	 *
	 * @param string   $item_output The menu item's starting HTML output.
	 * @param WP_Post  $item        Menu item data object.
	 * @param int      $depth       Depth of menu item. Used for padding.
	 * @param stdClass $args        An object of wp_nav_menu() arguments.
	 * @return array|mixed|string|string[]
	 */
	function webshop_add_submenu_icon( $item_output, $item, $depth, $args ) {

		if (
			'ws-menu-primary' === $args->theme_location ||
			'ws-menu-secondary' === $args->theme_location
		) {

			if (
				in_array( 'menu-item-has-children', $item->classes, true ) ||
				in_array( 'page_item_has_children', $item->classes, true )
			) {
				$item_output = str_replace(
					$args->link_after . '</a>',
					$args->link_after . '</a><span class="ws-submenu-toggle">' . webshop_get_icon( 'arrow-down', false ) . '</span>',
					$item_output
				);
			}
		}

		return $item_output;
	}
	add_filter( 'walker_nav_menu_start_el', 'webshop_add_submenu_icon', 10, 4 );
endif;

if ( ! function_exists( 'webshop_get_icon' ) ) :

	/**
	 * Get SVG icon.
	 *
	 * @param string $icon Default is empty.
	 * @param bool   $echo Default is true.
	 * @param array  $args Default is empty.
	 * @return string|null
	 */
	function webshop_get_icon( $icon = '', $echo = true, $args = array() ) {
		return WebShop_SVG_Icons::get_svg( $icon, $echo, $args );
	}
endif;
