<?php
/**
 * Qafala Pixel Perfect theme bootstrap.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'QAFALA_PIXEL_VERSION', '1.3.0' );
define( 'QAFALA_PIXEL_DIR', get_template_directory() );
define( 'QAFALA_PIXEL_URI', get_template_directory_uri() );

require_once QAFALA_PIXEL_DIR . '/inc/helpers.php';
require_once QAFALA_PIXEL_DIR . '/inc/theme-images.php';
require_once QAFALA_PIXEL_DIR . '/inc/theme-options.php';
require_once QAFALA_PIXEL_DIR . '/inc/post-types.php';
require_once QAFALA_PIXEL_DIR . '/inc/package-fields.php';
require_once QAFALA_PIXEL_DIR . '/inc/lead-handler.php';
require_once QAFALA_PIXEL_DIR . '/inc/seed-content.php';
require_once QAFALA_PIXEL_DIR . '/inc/starter-site.php';
require_once QAFALA_PIXEL_DIR . '/inc/seo.php';

function qafala_pixel_setup() {
    load_theme_textdomain( 'qafala-pixel', QAFALA_PIXEL_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'qafala-package-card', 900, 600, true );
    add_image_size( 'qafala-package-hero', 1400, 900, true );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'custom-logo', array(
        'width'       => 180,
        'height'      => 180,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'qafala-pixel' ),
        'footer'  => esc_html__( 'Footer Menu', 'qafala-pixel' ),
    ) );
}
add_action( 'after_setup_theme', 'qafala_pixel_setup' );

/**
 * Return a cache-safe version for a theme asset.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function qafala_pixel_asset_version( $relative_path ) {
    $file = QAFALA_PIXEL_DIR . '/' . ltrim( $relative_path, '/' );
    return is_file( $file ) ? (string) filemtime( $file ) : QAFALA_PIXEL_VERSION;
}

function qafala_pixel_assets() {
    wp_enqueue_style(
        'qafala-pixel-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'qafala-pixel-main',
        QAFALA_PIXEL_URI . '/assets/css/qafala.css',
        array( 'qafala-pixel-fonts' ),
        qafala_pixel_asset_version( 'assets/css/qafala.css' )
    );

    wp_enqueue_script(
        'qafala-pixel-main',
        QAFALA_PIXEL_URI . '/assets/js/qafala.js',
        array(),
        qafala_pixel_asset_version( 'assets/js/qafala.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'qafala_pixel_assets' );

function qafala_pixel_body_class( $classes ) {
    $classes[] = 'qf-site';
    return $classes;
}
add_filter( 'body_class', 'qafala_pixel_body_class' );

function qafala_pixel_activation() {
    qafala_pixel_register_post_types();
    qafala_pixel_register_taxonomies();
    qafala_pixel_add_lead_capabilities();
    qafala_pixel_seed_options();
    qafala_pixel_seed_terms();
    qafala_pixel_seed_packages();
    if ( function_exists( 'qafala_pixel_assign_bundled_package_thumbnails' ) ) {
        qafala_pixel_assign_bundled_package_thumbnails();
    }
    qafala_pixel_seed_pages_menus();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'qafala_pixel_activation' );
