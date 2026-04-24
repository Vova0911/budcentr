<?php
/**
 * Hooks for Footer HTML markups.
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webshop_secondary_navigation_markup' ) ) {

	/**
	 * Adds secondary navigation markup.
	 *
	 * @return void
	 */
	function webshop_secondary_navigation_markup() {
		?>

		<nav id="secondary-navigation" class="ws-secondary-navigation">
			<!-- Close button for secondary menu. -->
			<a href="#" class="close-secondary-menu" aria-controls="secondary-menu" aria-expanded="false">
				<?php webshop_get_icon( 'close' ); ?>
			</a>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'ws-menu-secondary',
					'menu_class'     => 'ws-secondary-menu',
					'menu_id'        => 'ws-secondary-menu',
					'container'      => '',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav><!-- #secondary-navigation -->
		<?php
	}
	add_action( 'webshop_footer_bottom', 'webshop_secondary_navigation_markup' );
}

if ( ! function_exists( 'webshop_scroll_to_top' ) ) {

	/**
	 * Adds scrol to top markup.
	 *
	 * @return void
	 */
	function webshop_scroll_to_top() {

		if ( get_theme_mod( 'webshop_scroll_to_top', true ) ) {
			?>
				<a href="#" id="ws-scroll-to-top" class="ws-scroll-to-top">
					<?php webshop_get_icon( 'arrow-up' ); ?>
				</a>
			<?php
		}
	}
	add_action( 'webshop_footer_bottom', 'webshop_scroll_to_top' );
}

if ( ! function_exists( 'webshop_footer_columns_markup' ) ) {

	/**
	 * Adds WebShop footer columns markup.
	 *
	 * @return void
	 */
	function webshop_footer_columns_markup() {

		$has_active_sidebar = false;

		// Change the value of $has_active_sidebar to true if any of footer sidebar is active.
		for ( $col = 1; $col <= 4; $col++ ) {
			if ( is_active_sidebar( 'ws-footer-' . $col ) ) {
				$has_active_sidebar = true;

				break;
			}
		}

		// Return, if none of the footer sidebar is active.
		if ( ! $has_active_sidebar ) {
			return;
		}

		$footer_layout_style = preg_replace('/[^0-9]/', '', get_theme_mod( 'webshop_footer_column_layout', 'footer-col--4' ) );
		?>
		<div class="ws-footer-cols">
			<div class="ws-container ws-footer-cols--<?php echo esc_attr( $footer_layout_style ); ?>">
				<?php
				for ( $col = 1; $col <= intval( $footer_layout_style ); $col++ ) :

					$sidebar_id = 'ws-footer-' . $col;

					if ( is_active_sidebar( $sidebar_id ) ) :
						?>
						<div class="ws-footer-col ws-footer-col--<?php echo esc_attr( $col ); ?>">
							<?php dynamic_sidebar( $sidebar_id ); ?>
						</div>
						<?php
					endif;
				endfor;
				?>
			</div>
		</div><!-- .ws-footer-cols -->
		<?php
	}
	add_action( 'webshop_footer_columns', 'webshop_footer_columns_markup' );
}

if ( ! function_exists( 'webshop_footer_bar_markup' ) ) {

	/**
	 * Adds WebShop bar markup.
	 *
	 * @return void
	 */
	function webshop_footer_bar_markup() {
		?>
		<div class="ws-footer-bar">
			<div class="ws-container">
				<?php webshop_footer_bar_1(); ?>
				<?php webshop_footer_bar_2(); ?>
			</div>
		</div><!-- .ws-footer-bar -->
		<?php
	}
	add_action( 'webshop_footer_bar', 'webshop_footer_bar_markup' );
}

if ( ! function_exists( 'webshop_footer_bar_1_markup' ) ) {
	/**
	 * Markup for footer copyright.
	 *
	 * @return void
	 * @since  1.0.0
	 */
	function webshop_footer_bar_1_markup() {

		$default = sprintf(
			/* translators: 1: Copyright, 2: Site title, 3: Current year, 4: Theme credit */
			esc_html__( '%1$s %2$s %3$s | %4$s', 'webshop' ),
			'{copyright}',
			'{site-title}',
			'{year}',
			'{theme-credit}'
		);
		$content      = get_theme_mod( 'webshop_footer_copyright', $default );
		$theme_credit = '<a href="https://themegrill.com/" target="_blank"
							title="' . esc_attr__( 'WebShop -  Complete Package for Your eCommerce Site.', 'webshop' ) . '"
							rel="noreferrer">' . esc_html__( 'Built with WebShop by ThemeGrill', 'webshop' ) . '</a>';

		if ( $content || is_customize_preview() ) {
			$content = str_replace( '{copyright}', '&copy;', $content );
			$content = str_replace( '{site-title}', get_bloginfo( 'name' ), $content );
			$content = str_replace( '{year}', date_i18n( 'Y' ), $content );
			$content = str_replace( '{theme-credit}', $theme_credit, $content );
		}
		?>
		<div class="ws-footer-bar-section-1">
			<?php echo do_shortcode( wp_kses_post( $content ) ); ?>
		</div><!-- .ws-footer-bar-section-1 -->
		<?php
	}
	add_action( 'webshop_footer_bar_1', 'webshop_footer_bar_1_markup' );
}

if ( ! function_exists( 'webshop_footer_bar_2_markup' ) ) {
	/**
	 * Markup for footer copyright.
	 *
	 * @return void
	 * @since  1.0.0
	 */
	function webshop_footer_bar_2_markup() {

		$image_label = get_theme_mod( 'webshop_footer_bar_logos_label', '' );
		$image_url   = get_theme_mod( 'webshop_footer_bar_logos', '' );
		?>
		<div class="ws-footer-bar-section-2">
			<span><?php echo esc_html( $image_label ); ?></span>
			<img src="<?php echo esc_url( $image_url ); ?>">
		</div><!-- .ws-footer-bar-section-2 -->
		<?php
	}
	add_action( 'webshop_footer_bar_2', 'webshop_footer_bar_2_markup' );
}
