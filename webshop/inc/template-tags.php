<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wp_body_open' ) ) :

	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {

		/**
		 * Triggered after the opening body tag.
		 *
		 * @since   1.0.0
		 */
		do_action( 'wp_body_open' );
	}
endif;

if ( ! function_exists( 'webshop_page_title' ) ) :

	/**
	 * Get the title.
	 *
	 * Returns the title of a blog page, archive page etc.
	 */
	function webshop_page_title() {

		// Blog page.
		if ( is_singular() ) {
			the_title();
		} elseif ( is_search() ) { // Search page.

			/**
			 * Filter for search page title text.
			 *
			 * @since   1.0.0
			 *
			 * * translators: %s: search query.
			 */
			esc_html( printf( esc_html( apply_filters( 'webshop_search_page_title_text', esc_html__( 'Search Results for', 'webshop' ) ) . ': %s' ), '<span>' . get_search_query() . '</span>' ) );
		} elseif ( WS_Utils::is_wc_active() && is_woocommerce() ) {
			woocommerce_page_title();
		} elseif ( is_home() ) {
			echo wp_kses_post( get_the_title( get_option( 'page_for_posts', true ) ) );
		} elseif ( is_author() ) {
			the_author();
		} elseif ( is_category() || is_tag() || is_tax() ) {
			single_term_title( '' );
		} elseif ( is_archive() ) {
			the_archive_title();
		}
	}
endif;

if ( ! function_exists( 'webshop_archive_description' ) ) :

	/**
	 * Output the archive description.
	 *
	 * @since 1.0.0
	 */
	function webshop_archive_description() {

		if ( WS_Utils::is_wc_active() && WebShop_WooCommerce::is_product_archive() ) {
			return;
		} else {
			the_archive_description( '<div class="ws-page-header-description">', '</div>' );
		}
	}
endif;

if ( ! function_exists( 'webshop_entry_meta_date' ) ) :

	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function webshop_entry_meta_date() {

		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$allowed_time_html = array(
			'time' => array(
				'datetime' => true,
				'class'    => true,
			),
		);

		echo '<span class="post-date">' . wp_kses( webshop_get_icon( 'calender', false ), WebShop_SVG_Icons::$allowed_html ) . '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . wp_kses( $time_string, $allowed_time_html ) . '</a></span>';
	}
endif;

if ( ! function_exists( 'webshop_entry_meta_author' ) ) :

	/**
	 * Prints HTML with meta information for the current author.
	 */
	function webshop_entry_meta_author() {
		echo '<span class="post-author"><span class="screen-reader-text">' . esc_html__( 'Posted by', 'webshop' ) . '</span>' . wp_kses( webshop_get_icon( 'user', false ), WebShop_SVG_Icons::$allowed_html ) . '<span><span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span></span></span>';
	}
endif;

if ( ! function_exists( 'webshop_entry_category' ) ) :

	/**
	 * Prints HTML with meta information for the categories assigned.
	 */
	function webshop_entry_category() {

		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( ' ' );

			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf(
					'<span class="post-categories">' . wp_kses(
						$categories_list,
						array(
							'a' => array(
								'href' => true,
								'rel'  => true,
							),
						)
					) . '</span>'
				);
			}
		}
	}
endif;

if ( ! function_exists( 'webshop_entry_tag' ) ) :

	/**
	 * Prints HTML with meta information for the tag assigned.
	 */
	function webshop_entry_tag() {

		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() && get_the_tag_list() ) {
			echo '<span class="post-tags">' . wp_kses( webshop_get_icon( 'tag', false ), WebShop_SVG_Icons::$allowed_html ) . wp_kses(
				get_the_tag_list( '', ', ' ),
				array(
					'a' => array(
						'href' => true,
						'rel'  => true,
					),
				)
			) . '</span>';
		}
	}
endif;

if ( ! function_exists( 'webshop_entry_comments' ) ) :

	/**
	 * Prints HTML with meta information for the comments.
	 */
	function webshop_entry_comments() {

		if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';

			webshop_get_icon( 'comment' );

			/**
			 * Filter for leave comment title.
			 *
			 * @since   1.0.0
			 */
			$comment_title = apply_filters( 'webshop_leave_comment_title', esc_html__( 'Leave a Comment', 'webshop' ) ) . '<span class="screen-reader-text">' . __( 'on ', 'webshop' ) . '%s</span>';

			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						$comment_title,
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}
	}
endif;

if ( ! function_exists( 'webshop_entry_thumbnail' ) ) :

	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function webshop_entry_thumbnail() {

		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		global $post;

		$thumbnail_size = get_theme_mod( 'webshop_blog_post_featured_image_size', 'full' );
		?>
		<div class="entry-thumbnail">
			<?php
			if ( is_singular() ) :
				the_post_thumbnail();
			else :
				?>
				<a class="entry-thumbnail__link" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
					<?php
					the_post_thumbnail(
						$thumbnail_size,
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
					?>
				</a>
			<?php endif; // End is_singular(). ?>
		</div><!-- .entry-thumbnail -->
		<?php
	}
endif;

if ( ! function_exists( 'webshop_comments' ) ) :

	/**
	 * Prints comment form and comments in single post and page.
	 */
	function webshop_comments() {

		// If comments are open or we have at least one comment, load up the comment template.
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
	}
endif;

if ( ! function_exists( 'webshop_pagination' ) ) :

	/**
	 * Adds pagination links for posts.
	 *
	 * @return void
	 */
	function webshop_pagination() {

		$left_icon  = webshop_get_icon( 'chevron-left', false );
		$right_icon = webshop_get_icon( 'chevron-right', false );
		?>

		<div class="ws-pagination">
			<?php
			$args = array(
				'type'      => 'list',
				'prev_text' => ( is_rtl() ? $right_icon : $left_icon ) . '<span class="screen-reader-text">' . __( 'Previous page', 'webshop' ) . '</span>',
				'next_text' => '<span class="screen-reader-text">' . __( 'Next page', 'webshop' ) . '</span>' . ( is_rtl() ? $left_icon : $right_icon ),
			);

			the_posts_pagination( $args );
			?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'webshop_infinite_scroll_pagination' ) ) :

	/**
	 * Infinite load pagination
	 */
	function webshop_infinite_load_pagination() {

		global $wp_query;
		$event = get_theme_mod( 'webshop_blog_infinite_load_event', 'button' );

		if ( $wp_query->max_num_pages > 1 ) :
			?>
			<nav class="ws-infinite-pagination ws-infinite-pagination--<?php echo esc_attr( $event ); ?>">
				<div class="ws-load-more">

					<?php if ( 'button' === $event ) : ?>
						<a href="#" class="ws-load-more-btn">
					<?php endif; ?>

						<div class="ws-load-more-icon">
							<div class="spinner"></div>
						</div>

					<?php if ( 'button' === $event ) : ?>
							<span class="ws-load-more-text"><?php esc_html_e( 'Load More', 'webshop' ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</nav> <!-- /.ws-infinite-pagination -->
			<?php
		endif;
		?>
		<?php
	}
endif;

if ( ! function_exists( 'webshop_post_navigation' ) ) :

	/**
	 * Template part post-navigation.
	 *
	 * @return void
	 */
	function webshop_post_navigation() {
		get_template_part( 'template-parts/entry/entry', 'post-navigation' );
	}
endif;

if ( ! function_exists( 'webshop_breadcrumb' ) ) :

	/**
	 * Get breadcrumb markup.
	 *
	 * @param array $args Array for breadcrumb before and after container.
	 */
	function webshop_breadcrumb( $args = array() ) {

		$args = wp_parse_args(
			$args,
			array(
				'container_before' => '',
				'container_after'  => '',
			)
		);

		echo wp_kses_post( $args['container_before'] );

		webshop_breadcrumb_trail(
			array(
				'show_browse' => false,
			)
		);

		echo wp_kses_post( $args['container_after'] );
	}
endif;
