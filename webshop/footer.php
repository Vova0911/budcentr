<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

			</div> <!-- /.ws-row from header.php -->
		</div> <!-- /.ws-container from header.php -->
	</div> <!-- /#content from header.php -->

	<footer id="colophon" class="site-footer">
		<?php webshop_footer_columns(); ?>
		<?php webshop_footer_bar(); ?>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php webshop_footer_bottom(); ?>

<div id="ws-secondary-nav-overlay" class="ws-secondary-nav-overlay"></div>

<?php wp_footer(); ?>

</body>
</html>
