<?php
/**
 * Template part for entry footer.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Filter for read more text.
 *
 * @since   1.0.0
 */
$ws_read_more_text = apply_filters( 'webshop_read_more_text', __( 'Read More', 'webshop' ) );
?>

<footer class="entry-footer">
	<a href="<?php the_permalink(); ?>" class="ws-entry-cta">
		<span class="read-more-text"><?php echo esc_html( $ws_read_more_text ); ?></span>
		<?php webshop_get_icon( 'arrow-right' ); ?>
	</a>
</footer><!-- .entry-summary -->
