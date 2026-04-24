<?php
/**
 * Hooks for Header HTML markups.
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webshop_header_markup' ) ) {

	/**
	 * Adds WebShop header markup.
	 *
	 * @return void
	 */
	function webshop_header_markup() {

		/**
		 * Hook for before header markup.
		 *
		 * @since 1.0.0
		 */
		do_action( 'webshop_header_markup_before' );
		?>

		<header id="masthead" class="site-header">
			<?php
			webshop_masthead_lvl1();
			webshop_masthead_lvl2();
			webshop_page_header();
			?>
		</header><!-- #masthead -->
		<?php

		/**
		 * Hook for after header markup.
		 *
		 * @since 1.0.0
		 */
		do_action( 'webshop_header_markup_after' );
	}

	add_action( 'webshop_header', 'webshop_header_markup' );
}

if ( ! function_exists( 'webshop_masthead_lvl1_markup' ) ) {

	/**
	 * Adds WebShop masthead level 1 markup.
	 *
	 * @return void
	 */
	function webshop_masthead_lvl1_markup() {
		?>

		<div id="masthead-lvl1" class="ws-masthead-lvl1">
			<div class="ws-container">
				<div class="ws-row">
					<?php webshop_site_branding(); ?>

					<?php webshop_header_actions(); ?>

					<?php webshop_mobile_navigation(); ?>

                    <?php webshop_mobile_navigation(); ?>

<!--					--><?php //webshop_header_search(); ?>
				</div> <!-- .ws-row -->
			</div> <!-- .ws-container -->
		</div> <!-- /.ws-masthead-lvl1 -->
		<?php
	}

	add_action( 'webshop_masthead_lvl1', 'webshop_masthead_lvl1_markup' );
}

if ( ! function_exists( 'webshop_masthead_lvl2_markup' ) ) {

	/**
	 * Adds WebShop masthead level 2 markup.
	 *
	 * @return void
	 */
	function webshop_masthead_lvl2_markup() {
		?>

		<div id="masthead-lvl2" class="ws-masthead-lvl2">
			<div class="ws-container">
				<div class="ws-row">
					<?php webshop_navigation_toggle(); ?>

					<?php webshop_main_navigation(); ?>

					<?php webshop_tertiary_navigation(); ?>

				</div> <!-- .ws-row -->
			</div> <!-- .ws-container -->
		</div> <!-- /.ws-masthead-lvl2 -->
		<?php
	}

	add_action( 'webshop_masthead_lvl2', 'webshop_masthead_lvl2_markup' );
}

if ( ! function_exists( 'webshop_site_branding_markup' ) ) {

	/**
	 * Adds WebShop site branding markup.
	 *
	 * @return void
	 */
	function webshop_site_branding_markup() {
		?>
		<div id="site-branding" class="ws-site-branding">
			<!-- Toggle button for mobile menu. -->
			<a href="#" class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<span></span>
				<span></span>
				<span></span>
			</a>

<!--			--><?php //the_custom_logo(); ?>

			<div class="site-info-wrap">
<!--				--><?php //webshop_site_title(); ?>
			</div>
		</div><!-- .ws-site-branding -->

		<?php
	}

	add_action( 'webshop_site_branding', 'webshop_site_branding_markup' );
}

if ( ! function_exists( 'webshop_site_title_markup' ) ) {

	/**
	 * Adds WebShop site title markup.
	 *
	 * @return void
	 */
	function webshop_site_title_markup() {

		$logo = get_theme_mod( 'custom_logo' );

		if ( ! has_custom_logo() && ! $logo ) :
			?>
			<p class="site-title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			</p>
		<?php
		endif;
	}

	add_action( 'webshop_site_title', 'webshop_site_title_markup' );
}

if ( ! function_exists( 'webshop_mobile_navigation_markup' ) ) {

	/**
	 * Adds WebShop mobile navigation markup.
	 *
	 * @return void
	 */
	function webshop_mobile_navigation_markup() {
		?>

		<nav id="toggle-navigation" class="ws-toggle-navigation">
			<?php
			if ( has_nav_menu( 'ws-menu-primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'ws-menu-primary',
						'menu_class'     => 'ws-toggle-menu',
						'menu_id'        => 'toggle-menu',
						'container'      => '',
					)
				);

			} else {
				wp_page_menu(
					array(
						'menu_class' => 'ws-toggle-menu',
						'menu_id'    => 'toggle-menu',
						'container'  => 'ul',
						'before'     => '',
						'after'      => '',
					)
				);
			}
			?>
		</nav> <!-- /.ws-mobile-navigation -->
		<?php
	}

	add_action( 'webshop_mobile_navigation', 'webshop_mobile_navigation_markup' );
}


if ( ! function_exists( 'webshop_header_search_markup' ) ) {

	/**
	 * Adds WebShop header search markup.
	 *
	 * @return void
	 */
	function webshop_header_search_markup() {
		?>

		<div class="ws-header-search">
			<?php
			if ( ! WS_Utils::is_wc_active() ) {
				get_template_part( 'template-parts/searchform/searchform' );
			} else {
				get_template_part( 'template-parts/product-searchform/product-searchform' );
			}
			?>
		</div> <!-- /.ws-header-search -->
		<?php
	}

	add_action( 'webshop_header_search', 'webshop_header_search_markup' );
}

if ( ! function_exists( 'webshop_header_actions_markup' ) ) {

	/**
	 * Adds WebShop header actions markup
	 *
	 * @return void
	 */
	function webshop_header_actions_markup() {

		$account_enable  = get_theme_mod( 'webshop_header_wc_account', true );
		$cart_enable     = get_theme_mod( 'webshop_header_cart', true );
		$wishlist_enable = get_theme_mod( 'webshop_header_wc_wishlist', false );

		if ( ! ( $cart_enable || $account_enable ) ) {
			return;
		}
		?>

        <?php if ( function_exists( 'wpm_language_switcher' ) ) : ?>
            <div class="pll_the_languages">
                <ul><?php wpm_language_switcher(); ?></ul>
            </div>
        <?php endif; ?>

		<div class="ws-header-actions">

			<?php if ( $account_enable && WS_Utils::is_wc_active() ) : ?>
				<div class="ws-header-action wc-account">
					<?php
					if ( is_user_logged_in() ) {
						$account_title = __( 'My Account', 'webshop' );
					} else {
						$account_title = __( 'Login/Register', 'webshop' );
					}
					?>
					<a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>"
					   title="<?php echo esc_attr( $account_title ); ?>" class="ws-account-link">
						<?php webshop_get_icon( 'user' ); ?>
					</a>
				</div> <!-- /.ws-account -->
			<?php endif; ?>

			<?php
			if ( $wishlist_enable && WS_Utils::is_wc_active() && class_exists( 'YITH_WCWL' ) ) {
				echo do_shortcode( '[webshop_get_wishlist_items_count]' );
			}
			?>
		</div> <!-- /.ws-header-actions -->
		<?php
	}

	add_action( 'webshop_header_actions', 'webshop_header_actions_markup' );
}

if ( ! function_exists( 'webshop_navigation_toggle_markup' ) ) {

	/**
	 * Adds WebShop navigation toggle markup.
	 *
	 * @return void
	 */
	function webshop_navigation_toggle_markup() {

		// Get menu name.
		$menu_location  = 'ws-menu-secondary';
		$menu_locations = get_nav_menu_locations();
		$menu_object    = ( isset( $menu_locations[ $menu_location ] ) ? wp_get_nav_menu_object( $menu_locations[ $menu_location ] ) : null );
		$menu_name      = ( isset( $menu_object->name ) ? $menu_object->name : '' );

		if ( has_nav_menu( $menu_location ) ) :
			?>
			<a href="#" class="secondary-menu-toggle">
				<span class="toggle-icon">
					<?php webshop_get_icon( 'grid' ); ?>
				</span>
				<span class="menu-name"><?php echo esc_html( $menu_name ); ?></span>
			</a> <!-- /.secondary-menu-toggle -->
		<?php
		endif;
	}

	add_action( 'webshop_navigation_toggle', 'webshop_navigation_toggle_markup' );
}

if ( ! function_exists( 'webshop_main_navigation_markup' ) ) {

	/**
	 * Adds WebShop main navigation markup.
	 *
	 * @return void
	 */
	function webshop_main_navigation_markup() {
		?>

		<nav id="site-navigation" class="main-navigation">
			<?php
			if ( has_nav_menu( 'ws-menu-primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'ws-menu-primary',
						'menu_id'        => 'ws-primary-menu',
						'container'      => '',
					)
				);
			} else {
				wp_page_menu(
					array(
						'menu_class' => 'ws-primary-menu',
						'container'  => 'ul',
						'before'     => '',
						'after'      => '',
					)
				);
			}
			?>
		</nav><!-- #site-navigation -->
		<?php
	}

	add_action( 'webshop_main_navigation', 'webshop_main_navigation_markup' );
}

if ( ! function_exists( 'webshop_tertiary_navigation_markup' ) ) {

	/**
	 * Adds WebShop tertiary navigation markup.
	 *
	 * @return void
	 */
	function webshop_tertiary_navigation_markup() {

		// Get menu name.
		$menu_location  = 'ws-menu-tertiary';
		$menu_locations = get_nav_menu_locations();
		$menu_object    = ( isset( $menu_locations[ $menu_location ] ) ? wp_get_nav_menu_object( $menu_locations[ $menu_location ] ) : null );
		$menu_name      = ( isset( $menu_object->name ) ? $menu_object->name : '' );

		if ( has_nav_menu( $menu_location ) ) :
			?>
			<div class="ws-tertiary-menu-wrapper">
				<a href="#" class="tertiary-menu-toggle">
					<span class="menu-name"><?php echo esc_html( $menu_name ); ?></span>

					<span class="toggle-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>

				<nav id="tertiary-navigation" class="ws-tertiary-navigation">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'ws-menu-tertiary',
							'menu_id'        => 'ws-tertiary-menu',
							'container'      => '',
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			</div><!-- #ws-tertiary-navigation --><!-- /.tertiary-menu-toggle -->
		<?php
		endif;
	}

	add_action( 'webshop_tertiary_navigation', 'webshop_tertiary_navigation_markup' );
}

if ( ! function_exists( 'webshop_change_logo_attr' ) ) {

	/**
	 * Change the logo image attr while retina logo is set.
	 *
	 * @param array $attr Array of attribute values for the image markup.
	 * @param object $attachment Image attachment post.
	 * @param int $size Requested image size.
	 *
	 * @return mixed
	 */
	function webshop_change_logo_attr( $attr, $attachment, $size ) {

		$custom_logo = get_theme_mod( 'custom_logo' );
		$retina_logo = get_theme_mod( 'webshop_retina_logo' );

		if ( $custom_logo && $retina_logo && isset( $attr[ 'class' ] ) && 'custom-logo' === $attr[ 'class' ] ) {
			$attr[ 'srcset' ] = '';
			$custom_logo_src  = wp_get_attachment_image_src( $custom_logo, 'full' );
			$custom_logo_url  = $custom_logo_src[ 0 ];

			// Set srcset.
			$attr[ 'srcset' ] = $custom_logo_url . ' 1x, ' . $retina_logo . ' 2x';
		}

		return $attr;
	}

	add_filter( 'wp_get_attachment_image_attributes', 'webshop_change_logo_attr', 10, 3 );
}

if ( ! function_exists( 'webshop_page_header_markup' ) ) {

	/**
	 * Create markup for the page header.
	 *
	 * @return void
	 */
	function webshop_page_header_markup() {

		if (
			is_front_page() ||
			is_404() ||
			(
				WS_Utils::page_header_has_title() &&
				WS_Utils::page_header_has_breadcrumbs()
			) ||
			(
				is_single() &&
				WS_Utils::page_header_has_breadcrumbs()
			) ||
			is_page_template( 'page-templates/template-webshop-page-builder.php' )
		) {
			return;
		}

		get_template_part( 'template-parts/page-header/page-header' );
	}

	add_action( 'webshop_page_header', 'webshop_page_header_markup' );
}

if ( ! function_exists( 'webshop_header_button_markup' ) ) {

	/**
	 * Header button markup.
	 */
	function webshop_header_button_markup() {

		$header_button_text        = get_theme_mod( 'webshop_header_button_text', '' );
		$header_button_link        = get_theme_mod( 'webshop_header_button_link', '' );
		$header_button_target      = get_theme_mod( 'webshop_header_button_target', 0 );
		$header_button_target_attr = $header_button_target ? 'target=_blank' : '';

		if ( '' === $header_button_text ) {
			return;
		}
		?>
        <a href="<?php echo esc_url( wpm_translate( $header_button_link ) ); ?>"
           class="button ws-header-button" <?php echo esc_attr( $header_button_target_attr ); ?>>
            <?php echo esc_html( wpm_translate('[:uk]Замовити дзвінок[:ru]Заказать звонок[:]') ); ?>
        </a>
		<?php
	}

	add_action( 'webshop_header_button', 'webshop_header_button_markup' );
}
