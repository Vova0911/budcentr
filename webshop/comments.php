<?php
/**
 * The template for displaying comments.
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php
	// You can start editing here -- including this comment!
	if ( have_comments() ) :
		?>
		<h2 class="comments-title">
			<?php
			$webshop_comment_count = get_comments_number();

			echo esc_html(
			/**
			 * Filter for comment form title.
			 *
			 * @since 1.0.0
			 */
				apply_filters(
					'webshop_comments_form_title',
					sprintf(
						esc_html(
						/* translators: 1: comment count number, 2: title. */
							_nx(
								'%1$s thought on &ldquo;%2$s&rdquo;',
								'%1$s thoughts on &ldquo;%2$s&rdquo;',
								$webshop_comment_count,
								'comments title',
								'webshop'
							)
						),
						esc_html( number_format_i18n( $webshop_comment_count ) ),
						'<span>' . wp_kses_post( get_the_title() ) . '</span>'
					),
					$webshop_comment_count
				)
			);
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol><!-- .comment-list -->

		<?php
		the_comments_navigation();

		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() ) :
			?>
			<p class="no-comments">
				<?php
				/**
				 * Filter for comments closed text.
				 *
				 * @since 1.0.0
				 */
				echo esc_html( apply_filters( 'webshop_comments_closed_text', __( 'Comments are closed.', 'webshop' ) ) );
				?>
			</p>
			<?php
		endif;

	endif; // Check for have_comments().

	comment_form();
	?>

</div><!-- #comments -->
