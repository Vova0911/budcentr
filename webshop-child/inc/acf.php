<?php


if( function_exists('acf_add_options_page') ) {
    acf_add_options_page();
}


add_action('acf/init', 'my_acf_init');
function my_acf_init() {
    //acf_update_setting('google_api_key', 'AIzaSyDXGsjbwB5-HdBNtm447YFl546aXR18g4o');


    if( function_exists('acf_register_block') ) {
        // register blocks
        acf_register_block(array(
            'name'              => 'last-post',
            'title'             => __('last post'),
            'description'       => __('last post'),
            'render_callback'   => 'custom_block_render_callback',
            'category'          => 'section',
            'icon'              => 'editor-contract',
            'keywords'          => array( 'last post' ),
        ));

        acf_register_block(array(
            'name'              => 'gallery',
            'title'             => __('gallery'),
            'description'       => __('gallery'),
            'render_callback'   => 'custom_block_render_callback',
            'category'          => 'section',
            'icon'              => 'editor-contract',
            'keywords'          => array( 'gallery' ),
        ));

        acf_register_block(array(
            'name'              => 'form-send',
            'title'             => __('form send'),
            'description'       => __('form send'),
            'render_callback'   => 'custom_block_render_callback',
            'category'          => 'section',
            'icon'              => 'editor-contract',
            'keywords'          => array( 'form-send' ),
        ));

    }
}

function custom_block_render_callback( $block ) {
    $slug = str_replace( 'acf/', '', $block['name'] );

    if( file_exists( STYLESHEETPATH . "/inc/blocks/{$slug}.php" ) ) {
        $GLOBALS["block_number"]++;
        include( STYLESHEETPATH . "/inc/blocks/{$slug}.php" );
    }
}