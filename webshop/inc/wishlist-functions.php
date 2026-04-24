<?php
/**
 *
 * Wishlist ajax count added in header action.
 *
 * @package WebShop
 * @since   1.1.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( defined( 'YITH_WCWL' ) && ! function_exists( 'webshop_get_wishlist_items_count' ) ) {
	function webshop_get_wishlist_items_count() {
		ob_start();
		?>
		<a class="gizmo-wishlist-url" href="<?php echo esc_url( YITH_WCWL()->get_wishlist_url() ); ?>">
		<span class="webshop-wishlist-items-count">
		  <i class="webshop-wishlist-icon fa fa-heart-o"> <span> <?php echo esc_html( yith_wcwl_count_all_products() ); ?> </span></i>
		</span>
		</a>
		<?php
		return ob_get_clean();
	}

	add_shortcode( 'webshop_get_wishlist_items_count', 'webshop_get_wishlist_items_count' );
}

if ( defined( 'YITH_WCWL' ) && ! function_exists( 'webshop_ajax_update_count' ) ) {
	function webshop_ajax_update_count() {
		wp_send_json(
			array(
				'count' => yith_wcwl_count_all_products(),
			)
		);
	}

	add_action( 'wp_ajax_webshop_update_wishlist_count', 'webshop_ajax_update_count' );
	add_action( 'wp_ajax_nopriv_webshop_update_wishlist_count', 'webshop_ajax_update_count' );
}

if ( defined( 'YITH_WCWL' ) && ! function_exists( 'webshop_enqueue_custom_script' ) ) {
	function webshop_enqueue_custom_script() {
		wp_add_inline_script(
			'jquery-webshop',
			"
        jQuery( function( $ ) {
          $( document ).on( 'added_to_wishlist removed_from_wishlist', function() {
            $.get( yith_wcwl_l10n.ajax_url, {
              action: 'webshop_update_wishlist_count'
            }, function( data ) {
            console.log(data);
              $('.webshop-wishlist-items-count i').children('span').html( data.count );
            } );
          } );
        } );
      "
		);
	}

	add_action( 'wp_enqueue_scripts', 'webshop_enqueue_custom_script', 20 );
}
