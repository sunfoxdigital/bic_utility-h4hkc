<?php
function events_post_type() {
    global $theme;

    $labels = array(
        'name'                => _x( 'Events', 'Post Type General Name', $theme ),
        'singular_name'       => __( 'Event', 'Post Type Singular Name', $theme ),
        'menu_name'           => __( 'Events', $theme ),
        'all_items'           => __( 'All Events', $theme ),
        'view_item'           => __( 'View Event', $theme ),
        'add_new_item'        => __( 'Add New Event', $theme ),
        'add_new'             => __( 'Add New', $theme ),
        'edit_item'           => __( 'Edit Event', $theme ),
        'update_item'         => __( 'Update Event', $theme ),
        'search_items'        => __( 'Search Event', $theme ),
        'not_found'           => __( 'Not Found', $theme ),
        'not_found_in_trash'  => __( 'Not found in Trash', $theme ),
    );

    $args = array(
        'label'               => __( 'events', $theme ),
        'description'         => __( 'events Recommendations', $theme ),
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
        'has_archive'         => false,
        'exclude_from_search' => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => array( 'slug' => 'events' ),
        'taxonomies'          => array('source'),
    );

    register_post_type( 'events', $args );
}
add_action( 'init', 'events_post_type', 0 );

function events_scripts() {
    if ( is_front_page() || is_page(296) ) {
        wp_enqueue_style( 'events-styles', plugin_dir_url( __FILE__ ) . 'assets/css/component-events.css' );
    }
    
    if ( is_singular( 'events' ) && locate_template( 'single-events.php' ) === '' ) {
        wp_enqueue_style( 'single-events-styles', plugin_dir_url( __FILE__ ) . 'assets/css/single-events.css' );
    }
}
add_action( 'wp_enqueue_scripts', 'events_scripts' );

function display_upcoming_events() {
    $event_posts = 3;
    $paged = isset($_GET['events_up_page']) ? max(1, intval($_GET['events_up_page'])) : 1;

    $args = array(
        'post_type'      => 'events',
        'posts_per_page' => $event_posts,
        'paged'          => $paged,
        'order'          => 'ASC',
        'meta_key'       => 'event_meta_date',
        'orderby'        => 'meta_value',
        'meta_type'      => 'DATE',
        'meta_query'     => array(
            array(
                'key'     => 'event_meta_date',
                'value'   => date('Y-m-d'),
                'compare' => '>=',
                'type'    => 'DATE',
            ),
        ),
    );

    $all_posts = new WP_Query($args);

    ob_start();

    $template_path = plugin_dir_path(__FILE__) . 'events-upcoming.php';
    if (file_exists($template_path)) {
        include $template_path;
    } else {
        echo '<p>Template file not found.</p>';
    }

    return ob_get_clean();
}
add_shortcode('events-upcoming', 'display_upcoming_events');

function display_past_events() {
    $event_posts = 6;
    $paged = isset($_GET['events_past_page']) ? max(1, intval($_GET['events_past_page'])) : 1;

    $args = array(
        'post_type'      => 'events',
        'posts_per_page' => $event_posts,
        'paged'          => $paged,
        'order'          => 'DESC',
        'meta_key'       => 'event_meta_date',
        'orderby'        => 'meta_value',
        'meta_type'      => 'DATE',
        'meta_query'     => array(
            array(
                'key'     => 'event_meta_date',
                'value'   => date('Y-m-d'),
                'compare' => '<=',
                'type'    => 'DATE',
            ),
        ),
    );

    $all_posts = new WP_Query($args);

    ob_start();

    $template_path = plugin_dir_path(__FILE__) . 'events-past.php';
    if (file_exists($template_path)) {
        include $template_path;
    } else {
        echo '<p>Template file not found.</p>';
    }

    return ob_get_clean();
}
add_shortcode('events-past', 'display_past_events');

function custom_events_rewrite_rules() {
    add_rewrite_rule('^events/page/([0-9]+)/?', 'index.php?pagename=events&paged=$matches[1]', 'top');
}
add_action('init', 'custom_events_rewrite_rules');

function add_query_vars_filter($vars) {
    $vars[] = "paged";
    $vars[] = "page";
    return $vars;
}
add_filter("query_vars", "add_query_vars_filter");

function load_custom_single_template( $template ) {
    if ( is_singular( 'events' ) ) {
        $plugin_template = plugin_dir_path( __FILE__ ) . 'single-events.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }
    return $template;
}
add_filter( 'single_template', 'load_custom_single_template' );