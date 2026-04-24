<?php
/**
 * The template for displaying site's sidebar.
 *
 * @link    https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( 'no-sidebar' === webshop_get_current_layout() || 'centered' === webshop_get_current_layout() ) {
	return;
}

/**
 * Filter for get sidebar.
 *
 * @since   1.0.0
 */
$sidebar = apply_filters( 'webshop_get_sidebar', 'ws-right-sidebar' );
?>

<aside id="secondary" class="site-sidebar">
	<?php
	if ( is_active_sidebar( $sidebar ) ) {
		dynamic_sidebar( $sidebar );
	} elseif ( current_user_can( 'edit_theme_options' ) ) {
		?>
		<section class="ws-no-widget">
			<h2><?php echo esc_html( WS_Utils::get_sidebar_name_by_id( $sidebar ) ); ?></h2>
			<a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Click here to add widgets for this area', 'webshop' ); ?></a>
		</section>
		<?php
	}
	?>
</aside><!-- #secondary -->
