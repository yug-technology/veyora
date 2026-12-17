<?php
function custom_register_scripts() {
    wp_register_style('splidecss', get_template_directory_uri() .'/assets/css/splide.min.css', array(), 'all');
    wp_register_style( 'maincss', get_template_directory_uri() . '/assets/css/main.css?v='.time(), array(), null, 'all' );
    wp_register_style( 'style', get_stylesheet_uri() );

	wp_register_script( 'splidejs', get_template_directory_uri() . '/assets/js/splide.min.js', array(), null, true );
	wp_register_script( 'mainjs', get_template_directory_uri() . '/assets/js/main.js?v='.time(), array(), null, true );
}
add_action( 'init', 'custom_register_scripts' );