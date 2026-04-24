<?php
/**
 * Hooks for the content area of the site.
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webshop_excerpt_more' ) ) {

	/**
	 * Remove [...] from excerpts.
	 *
	 * @return void
	 */
	function webshop_excerpt_more() {
		return; // phpcs:ignore Squiz.PHP.NonExecutableCode.ReturnNotRequired
	}
	add_filter( 'excerpt_more', 'webshop_excerpt_more' );
}

if ( ! function_exists( 'webshop_excerpt_length' ) ) {

	/**
	 * Filters excerpt length.
	 *
	 * @param int $length Number of words in an excerpt.
	 * @return int Filtered number of words in an excerpt.
	 */
	function webshop_excerpt_length( $length ) {

		$customizer_length = get_theme_mod( 'webshop_excerpt_length', 18 );

		if ( $customizer_length ) {
			$length = $customizer_length;
		}

		return intval( $length );
	}
	add_filter( 'excerpt_length', 'webshop_excerpt_length' );
}

if ( ! function_exists( 'webshop_content_loop' ) ) {

	/**
	 * Main content loop.
	 *
	 * @return void
	 */
	function webshop_content_loop() {

		/**
		 * Filter for post classes.
		 *
		 * @since 1.0.0
		 */
		$classes   = apply_filters(
			'webshop_posts_classes',
			array(
				'ws-posts',
			)
		);
		$grd_style = get_theme_mod( 'webshop_blog_style', 'grid' );
		$orl_style = get_theme_mod( 'webshop_blog_grid_style', 'normal' );

		if ( have_posts() ) :
			?>

			<div class="<?php echo esc_attr( implode( ' ', array_unique( $classes ) ) ); ?>">

				<?php
				while ( have_posts() ) :
					the_post();

					if ( 'list' === $grd_style ) {
						get_template_part( 'template-parts/blog/layout', 'list' );
					} elseif ( 'overlay' === $orl_style ) {
						get_template_part( 'template-parts/blog/layout', 'overlay' );
					} else {
						get_template_part( 'template-parts/content/content', '' );
					}
				endwhile;
				?>
			</div>
			<?php

			if ( get_theme_mod( 'webshop_blog_pagination_enable', true ) ) :

				if ( 'number' === get_theme_mod( 'webshop_blog_pagination_style', 'number' ) ) :
					webshop_pagination();
				elseif (
					'infinite-load' === get_theme_mod( 'webshop_blog_pagination_style', 'number' )
				) :
					webshop_infinite_load_pagination();
				endif;
			endif;
		else :

			get_template_part( 'template-parts/content/content', 'none' );
		endif;
	}
	add_action( 'webshop_content', 'webshop_content_loop' );
	add_action( 'webshop_content_search', 'webshop_content_loop' );
	add_action( 'webshop_content_archive', 'webshop_content_loop' );
}

if ( ! function_exists( 'webshop_single_content_loop' ) ) {

	/**
	 * Single content loop.
	 *
	 * @return void
	 */
	function webshop_single_content_loop() {

		if ( have_posts() ) :
			?>

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content/content', 'single' );

				webshop_post_navigation();

				webshop_related_posts();

				webshop_comments();
			endwhile; // End of the loop.
		else :

			get_template_part( 'template-parts/content/content', 'none' );
		endif;
	}
	add_action( 'webshop_content_single', 'webshop_single_content_loop' );
}


if ( ! function_exists( 'webshop_read_more_text' ) ) {

	/**
	 * Filters read more text.
	 *
	 * @param string $text read more text.
	 * @return string Modified read more text.
	 */
	function webshop_read_more_text( $text ) {

		$customizer_text = get_theme_mod( 'webshop_read_more_text', '' );

		if ( $customizer_text ) {
			$text = $customizer_text;
		}

		return $text;
	}
	add_filter( 'webshop_read_more_text', 'webshop_read_more_text' );
}

if ( ! function_exists( 'webshop_infinite_scroll' ) ) {

	/**
	 * Ajax callback for infinite load.
	 */
	function webshop_infinite_load() {

		check_ajax_referer( 'webshop_infinite_load_nonce', 'nonce' );

		$query_vars                = isset( $_POST['query_vars'] ) ? json_decode( sanitize_text_field( wp_unslash( $_POST['query_vars'] ) ), true ) : array();
		$query_vars['post_type']   = 'post';
		$query_vars['paged']       = ( isset( $_POST['page_no'] ) ) ? absint( $_POST['page_no'] ) : 1;
		$query_vars['post_status'] = 'publish';
		$posts                     = new WP_Query( $query_vars );

		if ( $posts->have_posts() ) {

			while ( $posts->have_posts() ) {
				$posts->the_post();

				if ( 'list' === get_theme_mod( 'webshop_blog_style', 'grid' ) ) {
					get_template_part( 'template-parts/blog/layout', 'list' );
				} elseif ( 'overlay' === get_theme_mod( 'webshop_blog_grid_style', 'normal' ) ) {
					get_template_part( 'template-parts/blog/layout', 'overlay' );
				} else {
					get_template_part( 'template-parts/content/content', '' );
				}
			}
		}

		wp_reset_postdata();

		wp_die();
	}
	add_action( 'wp_ajax_webshop_infinite_load', 'webshop_infinite_load' );
	add_action( 'wp_ajax_nopriv_webshop_infinite_load', 'webshop_infinite_load' );
}

if ( ! function_exists( 'webshop_related_posts' ) ) :

	/**
	 * Display the related posts if it is enabled via Customize Option.
	 */
	function webshop_related_posts() {

		// Bail out if related posts is disabled.
		$is_related_posts_enabled = get_theme_mod( 'webshop_related_posts', true );

		if ( ! $is_related_posts_enabled ) {
			return;
		}

		// Related posts query.
		global $post;

		// Define shared post arguments.
		$args = array(
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'ignore_sticky_posts'    => true,
			'orderby'                => 'rand',
			'post__not_in'           => array( $post->ID ),
			'posts_per_page'         => 2,
			'category__in'           => wp_get_post_categories( $post->ID, array( 'fields' => 'ids' ) ),
		);

		$related_posts_query = new WP_Query( $args );
		$grid_cols           = get_theme_mod( 'webshop_related_posts_column', '2' );

		if ( $related_posts_query->have_posts() ) :
			?>

			<div class="ws-related-posts">

				<h2 class="ws-related-posts-header">
					<?php

					/**
					 * Filter for related posts header.
					 *
					 * @since 1.0.0
					 */
						echo esc_html( apply_filters( 'webshop_related_posts_header', __( 'You May Also Like', 'webshop' ) ) );
					?>
				</h2>

				<div class="ws-posts ws-grid-col--<?php echo esc_attr( $grid_cols ); ?>">
					<?php
					while ( $related_posts_query->have_posts() ) :

						$related_posts_query->the_post();

						get_template_part( 'template-parts/related-post/related-post' );

						wp_reset_postdata();
					endwhile;
					?>
				</div>

			</div>
			<?php
		endif;
	}
endif;
