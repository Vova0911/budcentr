<?php
/**
 * WebShop functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WebShop
 * @since   1.0.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WEBSHOP_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'WEBSHOP_VERSION', '1.0.8' );
}

if ( ! function_exists( 'webshop_setup' ) ) :

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function webshop_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on WebShop, use a find and replace
		 * to change 'webshop' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'webshop', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// Register menus.
		register_nav_menus(
			array(
				'ws-menu-primary'   => esc_html__( 'Primary', 'webshop' ),
				'ws-menu-secondary' => esc_html__( 'Secondary', 'webshop' ),
				'ws-menu-tertiary'  => esc_html__( 'Tertiary', 'webshop' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'width'       => 115,
				'height'      => 50,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		/**
		 * Gutenberg.
		 */
		// Add support for wide images.
		add_theme_support( 'align-wide' );

		// Editor Styles.
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/editor-style.css', WebShop_Enqueue_Scripts::get_google_fonts() ) );
	}
endif;
add_action( 'after_setup_theme', 'webshop_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function webshop_widgets_init() {

	register_sidebar(
		array(
			'name'          => esc_html__( 'Right Sidebar', 'webshop' ),
			'id'            => 'ws-right-sidebar',
			'description'   => esc_html__( 'Widgets added here will appear on the right sidebar of the page.', 'webshop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $col = 1; $col <= 4; $col++ ) {
		register_sidebar(
			array(
				'name'          => sprintf(
					/* translators: 1: Footer column number. */
					__( 'Footer Column %1$d', 'webshop' ),
					$col
				),
				'id'            => sprintf( 'ws-footer-%d', $col ),
				'description'   => sprintf(
					/* translators: 1: Footer column number. */
					__( 'Widgets added here will appear inside %1$d of footer', 'webshop' ),
					$col
				),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'webshop_widgets_init' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function webshop_content_width() {

	/**
	 * Filter for content width.
	 *
	 * @since 1.0.0
	 */
	$GLOBALS['content_width'] = apply_filters( 'webshop_content_width', 640 );
}
add_action( 'after_setup_theme', 'webshop_content_width', 0 );

/**
 * Utils methods.
 */
require get_template_directory() . '/inc/class-ws-utils.php';

/**
 * Structure.
 */
require get_template_directory() . '/inc/hooks.php';
require get_template_directory() . '/inc/structure/header.php';
require get_template_directory() . '/inc/structure/content.php';
require get_template_directory() . '/inc/structure/footer.php';

/**
 * Breadcrumb trail file.
 */
require get_template_directory() . '/inc/class-webshop-breadcrumb-trail.php';
require get_template_directory() . '/inc/class-webshop-svg-icons.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Functions which display wishlist icon and count.
 */
if ( function_exists( 'YITH_WCWL' ) && class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/wishlist-functions.php';
}

/**
 * Load WooCommerce compatibility file.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce/class-webshop-woocommerce.php';
}

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/class-webshop-enqueue-scripts.php';
require get_template_directory() . '/inc/customizer/class-webshop-customizer.php';
require get_template_directory() . '/inc/class-webshop-dynamic-css.php';

if ( is_admin() ) {
	require get_template_directory() . '/inc/admin/class-webshop-dashboard.php';
}

add_action( 'wp_footer', function() {
    ?>
    <script>
     jQuery(document).ready(function($) {
    function fixFancyboxAndLazyLoad() {
        $('.album-wrap, .f-carousel').each(function(index) {
            var uniqueID = 'gallery-group-' + index;
            
            // Знаходимо всі посилання в цій галереї
            var links = $(this).find('a[data-fancybox="gallery"]');
            
            links.each(function() {
                var $link = $(this);
                var $img = $link.find('img');

                // 1. Розділяємо на групи
                $link.attr('data-fancybox', uniqueID);

                // 2. Лікуємо Lazy Load: якщо src порожній або там заглушка
                if ($img.attr('data-src')) {
                    // Примусово копіюємо шлях до фото в реальний атрибут src
                    $img.attr('src', $img.attr('data-src')).removeClass('lazy-load-img');
                }
            });
        });
    }

    // Запускаємо відразу та після невеликої паузи
    fixFancyboxAndLazyLoad();
    setTimeout(fixFancyboxAndLazyLoad, 1200);

    // Додатковий "милиця" для Fancybox: завантаження при спробі відкрити
    $(document).on('click', 'a[data-fancybox]', function() {
        var $img = $(this).find('img');
        if ($img.attr('data-src')) {
            $img.attr('src', $img.attr('data-src'));
        }
    });
});
    </script>
    <?php
}, 99 );