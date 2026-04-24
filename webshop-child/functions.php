<?php
/* 
 * Child theme functions file
 * 
 */


//function lang_slug() {
//	$lang_slug = '';
//	if( get_bloginfo('language') === 'ru' ) {
//		$lang_slug = '_ru';
//	}
//	return $lang_slug;
//}
function lang_slug() {
    $lang_slug = '';
    // Використовуємо strpos, щоб знайти "ru" всередині рядка "ru-RU"
    if ( strpos( get_bloginfo('language'), 'ru' ) !== false ) {
        $lang_slug = '_ru';
    }
    return $lang_slug;
}

require_once get_stylesheet_directory() . '/inc/enqueue.php';
require_once get_stylesheet_directory() . '/inc/theme-function.php';
//require_once get_stylesheet_directory() . '/inc/theme-admin.php';

require_once get_stylesheet_directory() . '/inc/action.php';

require_once get_stylesheet_directory() . '/inc/acf.php';
//require_once get_stylesheet_directory() . '/inc/image.php';

//require_once get_stylesheet_directory() . '/inc/woo.php';
require_once get_stylesheet_directory() . '/inc/sidebar.php';


// component
require_once get_stylesheet_directory() . '/inc/component/social-icon.php';
require_once get_stylesheet_directory() . '/inc/component/pop-form.php';

//16.02.2026 Crypt
add_filter('wpseo_sitemap_entry', 'exclude_products_url_from_sitemap', 99999, 3);
function exclude_products_url_from_sitemap($url, $type, $post) {
    $exclude = [
        '/checkout/',
        '/my-account/',
        '/cart/',
        '/catalog/',
        '/old-katalog/',
    ];
    $request = str_replace(get_bloginfo('url'),'',$url['loc']);


    if (in_array($request, $exclude)) {
        return false;
    }


    return $url;
}

add_filter( 'wpseo_robots', 'crypt_meta_robots' );
function crypt_meta_robots( $robots ) {//$robots => 'noindex, follow'
    $search_strings = ['add-to-cart=','s=','checkout','my-account','cart'];
    $request_query_string = $_SERVER['QUERY_STRING'];
    $request = $_SERVER['REQUEST_URI'];
    foreach ($search_strings as $search_string) {
        if(stripos($request_query_string,$search_string) == true || stripos($request,$search_string) == true) {
            $robots = 'noindex, nofollow';
            header('X-Robots-Tag: noindex, nofollow', true);
            break;
        }
    }
    return $robots;
}


remove_action( 'wp_head', 'feed_links_extra', 3 ); // Display the links to the extra feeds such as category feeds
remove_action( 'wp_head', 'feed_links', 2 ); // Display the links to the general feeds: Post and Comment Feed
remove_action( 'wp_head', 'rsd_link' ); // Display the link to the Really Simple Discovery service endpoint, EditURI link
remove_action( 'wp_head', 'wlwmanifest_link' ); // Display the link to the Windows Live Writer manifest file.
remove_action( 'wp_head', 'index_rel_link' ); // index link
remove_action( 'wp_head', 'parent_post_rel_link', 10, 0 ); // prev link
remove_action( 'wp_head', 'start_post_rel_link', 10, 0 ); // start link
remove_action( 'wp_head', 'adjacent_posts_rel_link', 10, 0 ); // Display relational links for the posts adjacent to the current post.
remove_action( 'wp_head', 'wp_generator' ); // Display the XHTML generator that is generated on the wp_head hook, WP version
remove_action( 'wp_head', 'wp_resource_hints', 2);
add_filter('xmlrpc_enabled', '__return_false');
add_filter( 'rest_enabled', '__return_false' );
add_filter( 'rest_json_enabled', '__return_false' );
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
function remove_shortlink() {
    remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
}
add_action('init', 'remove_shortlink');


function crypt_redirect_from_to() {
    $redirect_links = [
        '/old-katalog/dopomizhne-obladnannya-shini/' => 'https://miprom.com.ua/dopomizhne-peryferijne-obladnannya-shini/',
        '/product-category/termoplastavtomaty/' => 'https://miprom.com.ua/old-katalog/termoplastavtomaty/',
        '/product-category/chilery-industrial-frigo/' => 'https://miprom.com.ua/chyllery-industrial-frigo/',
        '/product-category/ekstrudery-ta-granulyatory-blesson/' => 'https://miprom.com.ua/ekstrudery-ta-granulyatory/',
        '/bez-kategoriyi/' => 'https://miprom.com.ua/category/novyny-kompaniyi/',
        '/category/blog/' => 'https://miprom.com.ua/category/novyny-kompaniyi/',
    ];
    $request = $_SERVER['REQUEST_URI'];
    foreach ( $redirect_links as $redirect_from => $redirect_to ) {
        if($redirect_from == $request) {
            wp_redirect($redirect_to, 301);
            exit;
        }
    }
}
add_action( 'template_redirect', 'crypt_redirect_from_to' );


function crypt_404_410()
{
    global $wp_query;
    if (strpos($_SERVER['REQUEST_URI'], '/bez-kategoriyi/') !== false) {
        $wp_query->set_404();
        status_header(410);
        get_template_part(404);
        exit();
    }
}
add_action('template_redirect', 'crypt_404_410');

add_filter('wpseo_next_rel_link', '__return_false');
add_filter('wpseo_prev_rel_link', '__return_false');

add_filter('single_cat_title', function ($title) {

    if (is_category('novyny-kompaniyi')) {

        $title = 'Новини компанії МІ-ПРОМ';

        if (is_paged()) {
            $title .= ': Сторінка  ' . get_query_var('paged');
        }
    }
    if (is_category('blog')) {
        $title = 'Блог про обладнання для лиття та переробки пластмас';
    }

    if (is_category('nashi-proekty')) {
        $title = 'Портфоліо реалізованих проєктів';
    }

    return $title;

});

add_filter('wpseo_title','custom_title');
function custom_title( $title ){

    if (is_category('novyny-kompaniyi') && is_paged()) {
        $title .= ': Сторінка  ' . get_query_var('paged');
    }
    return $title;
}


add_filter('wpseo_metadesc','custom_meta');
function custom_meta( $desc ){

    if (is_category('novyny-kompaniyi') && is_paged()) {
        $desc .= ': Сторінка  ' . get_query_var('paged');
    }

    return $desc;
}

add_filter('dynamic_sidebar_params', function ($params) {

    if (strpos($params[0]['id'], 'footer') !== false) {

        ob_start(function ($html) {
            return str_replace(' nofollow', '', $html);
        });
    }

    return $params;

});

add_action('template_redirect', function () {

    if (is_page('contact')) {
        ob_start(function ($html) {
            return preg_replace(
                '/<h1 class="ws-page-title">\s*.*?\s*<\/h1>/is',
                '<h1 class="ws-page-title">Контакти компанії МІ-ПРОМ</h1>',
                $html,
                1
            );
        });
    }
});

add_action('template_redirect', function () {

    if (is_page('contact')) {
        ob_start(function ($html) {
            return str_replace('noopener nofollow', 'noopener', $html);
        });
    }
});

//16.02.2026 Crypt

//17.02.2026 Crypt
//add_filter( 'webshop_search_label', function( $text ) {
//    return 'Пошук:';
//});
//
//add_filter( 'webshop_search_placeholder', function( $text ) {
//    return 'Пошук...';
//});

function crypt_scripts() {
    $version = '12.4';
    wp_enqueue_style('crypt_css', get_template_directory_uri() . '-child/crypt/crypt.css', array(), $version);
    wp_enqueue_script('crypt_js', get_template_directory_uri() . '-child/crypt/crypt.js', array(), $version, true);
}
add_action('wp_enqueue_scripts', 'crypt_scripts');

add_action('template_redirect', function () {

    if ( is_search() ) {
        ob_start(function ($html) {
            return preg_replace(
                '/<h1 class="ws-page-title">\s*Search Results for:\s*(<span>.*?<\/span>)\s*<\/h1>/is',
                '<h1 class="ws-page-title">Результати пошуку для: $1</h1>',
                $html,
                1
            );
        });
    }

});

function webshop_header_search_markup() {
    ?>
    <?php if ( function_exists( 'wpm_language_switcher' ) ) : ?>
        <div class="pll_the_languages">
            <ul><?php wpm_language_switcher(); ?></ul>
        </div>
    <?php endif; ?>
    <div class="ws-header-search">
        <?php get_template_part( 'template-parts/searchform/searchform' ); ?>

        <div class="ws-header-actions">
        <?php
        if ( WS_Utils::is_wc_active() && method_exists( 'WebShop_WooCommerce', 'header_cart' ) ) :
            WebShop_WooCommerce::header_cart();
        endif;
        ?>
        </div>
    </div> <!-- /.ws-header-search -->


    <?php
}
add_action( 'webshop_header_search', 'webshop_header_search_markup' );


function webshop_entry_thumbnail() {

    global $post;

    $thumbnail_size = get_theme_mod( 'webshop_blog_post_featured_image_size', 'full' );
    ?>
    <div class="entry-thumbnail">
        <?php
        if ( is_singular() ) :
            if ( has_post_thumbnail() ) {
                the_post_thumbnail();
            } else {
                // fallback для сторінки/поста
                echo '<img src="' . get_stylesheet_directory_uri() . '/crypt/no-image.webp" alt="' . esc_attr( get_the_title() ) . '">';
            }
        else :
            ?>
            <a class="entry-thumbnail__link" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail(
                        $thumbnail_size,
                        array(
                            'alt' => the_title_attribute(
                                array(
                                    'echo' => false,
                                )
                            ),
                        )
                    );
                } else {
                    // fallback для записів у списках
                    echo '<img src="' . get_stylesheet_directory_uri() . '/crypt/no-image.webp" alt="' . esc_attr( get_the_title() ) . '">';
                }
                ?>
            </a>
        <?php endif; ?>
    </div><!-- .entry-thumbnail -->
    <?php
}

add_filter('render_block', function($block_content, $block){

    if ($block['blockName'] === 'core/image') {
        $block_content = str_replace('<a ', '<a data-fancybox="gallery" ', $block_content);
    }

    return $block_content;

}, 10, 2);

//17.02.2026 Crypt


//11.03.2026 Crypt
add_filter( 'wpseo_json_ld_output', '__return_false' );
function themes_remove_hentry( $classes ) {
    $classes = array_diff( $classes, array( 'hentry' ) );
    return $classes;
}
add_filter( 'post_class','themes_remove_hentry' );


add_action( 'wp_footer', function() {
    include ('crypt/crypt_scheme.php');
    if(is_front_page()) {
        crypt_scheme_organization();
        crypt_scheme_home_breadcrumb();
    }
    crypt_scheme_page_post_breadcrumb();
    crypt_scheme_video();
    crypt_scheme_image();
    crypt_scheme_article();
} );
//11.03.2026 Crypt
remove_action( 'webshop_header_actions', 'webshop_header_actions_markup' );
// Прибрати admin bar для всіх користувачів
// Показуємо адмін бар тільки адмінам
add_filter('show_admin_bar', function($show) {
    return current_user_can('administrator');
});
