<?php
/**
 * The template for displaying all single posts.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WebShop
 * @since   1.0.0
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php webshop_content_single(); ?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
