<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link    https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( '404', 'webshop' ); ?></h1>
				<p>
					<?php
					/**
					 * Filter for 404 title.
					 *
					 * @since 1.0.0
					 */
					echo esc_html( apply_filters( 'webshop_404_title', __( 'Oops! Page not found', 'webshop' ) ) );
					?>
				</p>
			</header><!-- .page-header -->

			<div class="page-content">
				<p>
				<?php
					/**
					 * Filter for 404 text.
					 *
					 * @since 1.0.0
					 */
					echo esc_html( apply_filters( 'webshop_404_text', __( 'Try searching or go back to Home', 'webshop' ) ) );
				?>
				</p>

				<?php get_search_form(); ?>

				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ws-btn">
					<span>
						<?php
						/**
						 * Filter for 404 button.
						 *
						 * @since 1.0.0
						 */
						echo esc_html( apply_filters( 'webshop_404_button', __( 'Go back to Home', 'webshop' ) ) );
						?>
					</span>
				</a>


			</div><!-- .page-content -->
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
