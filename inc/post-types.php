<?php
/**
 * Package and lead post types plus package taxonomies.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function qafala_pixel_register_post_types() {
    register_post_type(
        'qafala_package',
        array(
            'labels' => array(
                'name'               => esc_html__( 'Qafala Packages', 'qafala-pixel' ),
                'singular_name'      => esc_html__( 'Package', 'qafala-pixel' ),
                'add_new_item'       => esc_html__( 'Add New Package', 'qafala-pixel' ),
                'edit_item'          => esc_html__( 'Edit Package', 'qafala-pixel' ),
                'view_item'          => esc_html__( 'View Package', 'qafala-pixel' ),
                'search_items'       => esc_html__( 'Search Packages', 'qafala-pixel' ),
                'not_found'          => esc_html__( 'No packages found.', 'qafala-pixel' ),
                'not_found_in_trash' => esc_html__( 'No packages found in Trash.', 'qafala-pixel' ),
            ),
            'public'             => true,
            'has_archive'        => 'packages',
            'rewrite'            => array( 'slug' => 'packages', 'with_front' => false ),
            'menu_icon'          => 'dashicons-palmtree',
            'menu_position'      => 25,
            'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
            'show_in_rest'       => true,
            'publicly_queryable' => true,
        )
    );

    register_post_type(
        'qafala_lead',
        array(
            'labels' => array(
                'name'               => esc_html__( 'Qafala Leads', 'qafala-pixel' ),
                'singular_name'      => esc_html__( 'Lead', 'qafala-pixel' ),
                'edit_item'          => esc_html__( 'View Lead', 'qafala-pixel' ),
                'view_item'          => esc_html__( 'View Lead', 'qafala-pixel' ),
                'search_items'       => esc_html__( 'Search Leads', 'qafala-pixel' ),
                'not_found'          => esc_html__( 'No leads found.', 'qafala-pixel' ),
                'not_found_in_trash' => esc_html__( 'No leads found in Trash.', 'qafala-pixel' ),
            ),
            'public'              => false,
            'publicly_queryable'  => false,
            'exclude_from_search' => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'menu_icon'           => 'dashicons-email-alt2',
            'menu_position'       => 26,
            'supports'            => array( 'title' ),
            'map_meta_cap'        => true,
            'capability_type'     => array( 'qafala_lead', 'qafala_leads' ),
            'capabilities'        => array(
                'edit_post'              => 'edit_qafala_lead',
                'read_post'              => 'read_qafala_lead',
                'delete_post'            => 'delete_qafala_lead',
                'edit_posts'             => 'edit_qafala_leads',
                'edit_others_posts'      => 'edit_others_qafala_leads',
                'publish_posts'          => 'publish_qafala_leads',
                'read_private_posts'     => 'read_private_qafala_leads',
                'delete_posts'           => 'delete_qafala_leads',
                'delete_private_posts'   => 'delete_private_qafala_leads',
                'delete_published_posts' => 'delete_published_qafala_leads',
                'delete_others_posts'    => 'delete_others_qafala_leads',
                'edit_private_posts'     => 'edit_private_qafala_leads',
                'edit_published_posts'   => 'edit_published_qafala_leads',
                'create_posts'           => 'do_not_allow',
            ),
        )
    );
}
add_action( 'init', 'qafala_pixel_register_post_types' );

function qafala_pixel_register_taxonomies() {
    register_taxonomy(
        'qafala_package_type',
        'qafala_package',
        array(
            'labels'            => array( 'name' => esc_html__( 'Package Types', 'qafala-pixel' ), 'singular_name' => esc_html__( 'Package Type', 'qafala-pixel' ) ),
            'public'            => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'package-type', 'with_front' => false ),
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'meta_box_cb'       => false,
        )
    );

    register_taxonomy(
        'qafala_departure_city',
        'qafala_package',
        array(
            'labels'            => array( 'name' => esc_html__( 'Departure Cities', 'qafala-pixel' ), 'singular_name' => esc_html__( 'Departure City', 'qafala-pixel' ) ),
            'public'            => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'departure-city', 'with_front' => false ),
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'meta_box_cb'       => false,
        )
    );

    register_taxonomy(
        'qafala_package_category',
        'qafala_package',
        array(
            'labels'            => array( 'name' => esc_html__( 'Package Categories', 'qafala-pixel' ), 'singular_name' => esc_html__( 'Package Category', 'qafala-pixel' ) ),
            'public'            => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'package-category', 'with_front' => false ),
            'show_in_rest'      => true,
            'show_admin_column' => true,
        )
    );
}
add_action( 'init', 'qafala_pixel_register_taxonomies' );

/**
 * Starter terms are created during activation/migration, never on every request.
 */
function qafala_pixel_seed_terms() {
    foreach ( array( 'Hajj', 'Umrah' ) as $term ) {
        if ( ! term_exists( $term, 'qafala_package_type' ) ) {
            wp_insert_term( $term, 'qafala_package_type' );
        }
    }

    foreach ( array( 'Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Peshawar', 'Quetta', 'Multan', 'Faisalabad' ) as $city ) {
        if ( ! term_exists( $city, 'qafala_departure_city' ) ) {
            wp_insert_term( $city, 'qafala_departure_city' );
        }
    }

    foreach ( array( 'Economy', 'Standard', 'Premium', 'Short Hajj', 'Tentative Hajj 2027', 'Ramadan Umrah' ) as $category ) {
        if ( ! term_exists( $category, 'qafala_package_category' ) ) {
            wp_insert_term( $category, 'qafala_package_category' );
        }
    }
}

/**
 * Grant sensitive lead access only to administrators.
 */
function qafala_pixel_add_lead_capabilities() {
    $role = get_role( 'administrator' );
    if ( ! $role ) {
        return;
    }

    $caps = array(
        'edit_qafala_lead',
        'read_qafala_lead',
        'delete_qafala_lead',
        'edit_qafala_leads',
        'edit_others_qafala_leads',
        'publish_qafala_leads',
        'read_private_qafala_leads',
        'delete_qafala_leads',
        'delete_private_qafala_leads',
        'delete_published_qafala_leads',
        'delete_others_qafala_leads',
        'edit_private_qafala_leads',
        'edit_published_qafala_leads',
    );
    foreach ( $caps as $cap ) {
        $role->add_cap( $cap );
    }
    update_option( 'qafala_pixel_lead_caps_version', 1, false );
}

function qafala_pixel_maybe_add_lead_capabilities() {
    if ( 1 !== (int) get_option( 'qafala_pixel_lead_caps_version', 0 ) ) {
        qafala_pixel_add_lead_capabilities();
    }
}
add_action( 'admin_init', 'qafala_pixel_maybe_add_lead_capabilities' );
