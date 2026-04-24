<?php



remove_action( 'webshop_site_branding', 'webshop_site_branding_markup',1 );




add_action( 'woocommerce_before_shop_loop', function (){
    if ( is_product_category() ) :
        $title = get_field('woo-category-title','option');
    ?>
    <h2 class="widget-title"><?php echo $title; ?></h2>
<?php endif; },50 );




add_filter( 'woocommerce_currencies', 'add_my_currency' );
function add_my_currency( $currencies ) {
    $currencies['UAH'] = __( 'Українська гривня', 'woocommerce' );
    return $currencies;
}
add_filter('woocommerce_currency_symbol', 'add_my_currency_symbol', 10, 2);
function add_my_currency_symbol( $currency_symbol, $currency ) {
    switch( $currency ) {
        case 'UAH': $currency_symbol = 'грн'; break;
    }
    return $currency_symbol;
}


remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );

add_action( 'webshop_header_markup_after', function (){

    if ( is_product() ) :
        ?>
        <div class="ws-page-header">
            <div class="ws-container">
                <div class="ws-page-header-title">
                    <h1 class="ws-page-title"><?php the_title(); ?></h1>
                </div>
            </div>
        </div>
<?php endif;  },1 );


remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );


remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 21 );


add_action( 'woocommerce_single_product_summary', function (){ ?>
    <h3 class="widget-title"">Короткий опис</h3>
<?php }, 5 );

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );


add_action( 'woocommerce_single_product_summary', function () { ?>
    <div class="wrap-price-btn ws-row">
        <?php woocommerce_template_single_price(); ?>
        <?php woocommerce_template_single_add_to_cart(); ?>
    </div>
<?php }, 25 );



