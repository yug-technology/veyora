<?php
function register_acf_fields() {
    foreach ( glob( get_template_directory() . '/blocks/*/' ) as $path ) {
        require_once( $path . 'init.php' );
    }
}
add_action( 'init', 'register_acf_fields' );

function custom_block_category( $categories, $post ) {
    return array_merge(
        $categories,
        array(
            array(
                'slug' => 'veyora',
                'title' => 'Veyora Blocks',
            ),
        )
    );
}
add_filter( 'block_categories_all', 'custom_block_category', 10, 2);
