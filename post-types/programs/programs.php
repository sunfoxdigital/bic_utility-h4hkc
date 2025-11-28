<?php
add_action( 'init', 'programs_post_type', 0 );
// add_action( 'wp_enqueue_scripts', 'programs_scripts' );

function programs_post_type() {
    global $theme;

    $labels = array(
        'name'                => _x( 'Programs', 'Post Type General Name', $theme ),
        'singular_name'       => __( 'Program', 'Post Type Singular Name', $theme ),
        'menu_name'           => __( 'Programs', $theme ),
        'all_items'           => __( 'All Programs', $theme ),
        'view_item'           => __( 'View Program', $theme ),
        'add_new_item'        => __( 'Add New Program', $theme ),
        'add_new'             => __( 'Add New', $theme ),
        'edit_item'           => __( 'Edit Program', $theme ),
        'update_item'         => __( 'Update Program', $theme ),
        'search_items'        => __( 'Search Programs', $theme ),
        'not_found'           => __( 'Not Found', $theme ),
        'not_found_in_trash'  => __( 'Not found in Trash', $theme ),
    );

    $args = array(
        'label'               => __( 'programs', $theme ),
        'description'         => __( 'programs Recommendations', $theme ),
        'labels'              => $labels,
        'supports'            => array( 'title', 'custom-fields', 'editor', 'thumbnail',),
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => true,
        'show_in_admin_bar'   => true,
        'menu_position'       => 4,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => array( 'slug' => 'programs' ),
        'taxonomies'          => array('source'),
    );

    register_post_type( 'programs', $args );
}

// function programs_scripts() {
//     if ( is_front_page() || is_page(296) ) {
//         wp_enqueue_style( 'programs-styles', plugin_dir_url( __FILE__ ) . 'assets/css/component-programs.css' );
//     }
    
//     if ( is_singular( 'programs' ) && locate_template( 'single-programs.php' ) === '' ) {
//         wp_enqueue_style( 'single-programs-styles', plugin_dir_url( __FILE__ ) . 'assets/css/single-programs.css' );
//     }
// }