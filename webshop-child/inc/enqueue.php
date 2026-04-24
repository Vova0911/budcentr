<?php

function webshop_child_enqueue_styles( ) {

$parent_style = 'webshop_style'; // parent theme style handle 'webshop_style'

    wp_enqueue_script('jquery-main','https://code.jquery.com/jquery-3.7.0.min.js', false, '1.3.2', true);

    wp_deregister_script('jquery-core');
    wp_register_script('jquery-core', ( get_stylesheet_directory_uri() . '/assets/js/jquery.min.js' ), false, '1.3.2', true);
    wp_enqueue_script('jquery-core');

    wp_deregister_script('jquery-migrate');
    wp_register_script('jquery-migrate', ( get_stylesheet_directory_uri() . '/assets/js/jquery-migrate.min.js' ), false, '1.3.2', true);
    wp_enqueue_script('jquery-migrate');

    wp_enqueue_script('fancybox-script', get_stylesheet_directory_uri() . '/assets/js/fancybox.js' );
    
  
    wp_enqueue_script('fancybox-carousel', get_stylesheet_directory_uri() . '/assets/js/carousel.js');
    //wp_enqueue_script('fancybox-carousel', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/carousel/carousel.umd.js');
	wp_enqueue_script('fancybox-thumbs', get_stylesheet_directory_uri() . '/assets/js/carousel.thumbs.umd.js');
	
    wp_enqueue_script('fancybox-carousel-autoplay', get_stylesheet_directory_uri() . '/assets/js/carousel.autoplay.umd.js');
	wp_enqueue_script('fancybox-carousel-autoscroll', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/carousel/carousel.autoscroll.umd.js');
 
    wp_enqueue_script('nav-core', get_stylesheet_directory_uri() . '/assets/js/app.js', false, '1.3.2', true);

//Enqueue parent and chid theme style.css

    wp_enqueue_style('fancybox-style', get_stylesheet_directory_uri() . '/assets/css/fancybox.css');
    wp_enqueue_style( 'fancybox-carousel', get_stylesheet_directory_uri() . '/assets/css/carousel.css' );
	wp_enqueue_style( 'fancybox-autoscroll', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/carousel/carousel.autoscroll.css' );
	
    wp_enqueue_style( 'style2-css', get_stylesheet_directory_uri() . '/style2.css' );


    wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css' );


//    wp_enqueue_style( 'webshop_child_style',
//    get_stylesheet_directory_uri() . '/style.css',
//    array( $parent_style ),
//    wp_get_theme()->get( 'Version' )
//
//    );
}
add_action( 'wp_enqueue_scripts', 'webshop_child_enqueue_styles' );