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
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text">
		<?php

			/**
			 * Filter for search label.
			 *
			 * @since   1.0.0
			 */
			echo esc_html( apply_filters( 'webshop_search_label', _x( 'Search for:', 'label', 'webshop' ) ) );
		?>
		</span>

		<input type="search" class="search-field" placeholder="
		<?php

		/**
		 * Filter for search placeholder.
		 *
		 * @since   1.0.0
		 */
		echo esc_attr( apply_filters( 'webshop_search_placeholder', _x( 'Search &hellip;', 'placeholder', 'webshop' ) ) );
		?>
		" value="
		<?php echo esc_attr( get_search_query() ); ?>" name="s" title="
			<?php

			/**
			 * Filter for search label.
			 *
			 * @since   1.0.0
			 */
			echo esc_attr( apply_filters( 'webshop_search_label', _x( 'Search for:', 'label', 'webshop' ) ) );
			?>
		">
	</label>
	<button type="submit" value="
	<?php
		/**
		 * Filter for search button text.
		 *
		 * @since 1.0.0
		 */
		esc_attr( apply_filters( 'webshop_search_button_text', _x( 'Search', 'submit button', 'webshop' ) ) );
	?>
		">
		<?php webshop_get_icon( 'search' ); ?>
	</button>
</form>
