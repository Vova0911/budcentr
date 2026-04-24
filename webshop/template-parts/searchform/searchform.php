<?php
/**
 * The template for search form.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Filter for header search text.
 *
 * @since   1.0.0
 */
$search_text = apply_filters( 'webshop_search_placeholder', get_theme_mod( 'webshop_header_search_text', __( 'Search &hellip;', 'webshop' ) ) );

/**
 * Filter for search label.
 *
 * @since   1.0.0
 */
$search_label = apply_filters( 'webshop_search_label', _x( 'Search for:', 'label', 'webshop' ) );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text"><?php echo esc_html( $search_label ); ?></span>
		<input type="search" class="search-field" placeholder="<?php echo esc_attr( $search_text ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" title="<?php echo esc_attr( $search_label ); ?>">
	</label>
	<button type="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'webshop' ); ?>">
		<?php webshop_get_icon( 'search' ); ?>
	</button>
</form>
