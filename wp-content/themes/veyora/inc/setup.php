<?php
add_theme_support('post-thumbnails');
add_theme_support('woocommerce');

function custom_theme_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'veyora')
    ));
}
add_action('after_setup_theme', 'custom_theme_setup');

function excerpt($limit) {
    $excerpt = explode(' ', get_the_excerpt(), $limit);
    if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
    } else {
    $excerpt = implode(" ",$excerpt);
    }
    $excerpt = preg_replace('`\[[^\]]*\]`','',$excerpt);
    return $excerpt;
}

add_filter('acf/settings/save_json', function ($path) {
    // Update the path to your desired folder
    $path = get_stylesheet_directory() . '/acf-json';
    return $path;
});
// Load ACF JSON from a custom directory
add_filter('acf/settings/load_json', function ($paths) {
    // Remove the default path
    unset($paths[0]);
    // Update the path to your desired folder
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
});