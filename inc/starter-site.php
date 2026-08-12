<?php
/**
 * Non-destructive starter-site creation.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function qafala_pixel_seed_pages_menus() {
    $first_setup = ! get_option( 'qafala_pixel_starter_site_version' );
    $pages = qafala_pixel_create_pages();
    qafala_pixel_assign_front_page( $pages );
    if ( $first_setup ) {
        qafala_pixel_create_menus( $pages );
    }

    // Only replace WordPress' plain permalink default. Existing custom structures are preserved.
    if ( '' === (string) get_option( 'permalink_structure', '' ) ) {
        update_option( 'permalink_structure', '/%postname%/' );
    }

    update_option( 'qafala_pixel_starter_site_version', 2, false );
    update_option( 'qafala_pixel_starter_notice', 1, false );
}

function qafala_pixel_starter_pages() {
    return array(
        'home' => array(
            'title'    => 'Home',
            'slug'     => 'home',
            'template' => 'default',
            'content'  => '<h2>Hajj and Umrah guidance from Pakistan</h2><p>Explore current pilgrimage options, compare clear inclusions and request personal guidance from the Qafala-e-Hijaz team.</p>',
        ),
        'hajj' => array(
            'title'    => 'Hajj Packages',
            'slug'     => 'hajj-packages',
            'template' => 'page-templates/hajj-packages.php',
            'content'  => '<h2>Plan Hajj with clear information</h2><p>Compare published Hajj options by duration, accommodation, Maktab category, departure city and included services. Tentative prices, dates and allocations require final written confirmation.</p>',
        ),
        'umrah' => array(
            'title'    => 'Umrah Packages',
            'slug'     => 'umrah-packages',
            'template' => 'page-templates/umrah-packages.php',
            'content'  => '<h2>Build an Umrah plan around your needs</h2><p>Request current options based on travel dates, departure city, hotel category, distance, room sharing and whether flights are required.</p>',
        ),
        'services' => array(
            'title'    => 'Services',
            'slug'     => 'services',
            'template' => 'page-templates/services.php',
            'content'  => '<h2>Pilgrimage support from inquiry to departure</h2><p>Our Hajj and Umrah services include package consultation, document and visa guidance, accommodation coordination, air-ticket assistance, ground transport planning and pre-travel guidance.</p>',
        ),
        'guides' => array(
            'title'    => 'Guides & FAQs',
            'slug'     => 'guides',
            'template' => 'page-templates/guides.php',
            'content'  => '<h2>Prepare with confidence</h2><p>Review practical guidance about documents, quotations, hotel information, flights and questions to ask before confirming Hajj or Umrah travel.</p>',
        ),
        'about' => array(
            'title'    => 'About Qafala-e-Hijaz',
            'slug'     => 'about',
            'template' => 'page-templates/about.php',
            'content'  => '<h2>Serving pilgrims with clarity and care</h2><p>Qafala-e-Hijaz helps pilgrims from Pakistan plan Hajj and Umrah with transparent information, practical preparation and direct support.</p>',
        ),
        'contact' => array(
            'title'    => 'Contact',
            'slug'     => 'contact',
            'template' => 'page-templates/contact.php',
            'content'  => '<h2>Speak with a pilgrimage advisor</h2><p>Contact Qafala-e-Hijaz for current Hajj availability, a tailored Umrah quotation, document guidance or package questions.</p>',
        ),
        'privacy' => array(
            'title'    => 'Privacy Policy',
            'slug'     => 'privacy-policy',
            'template' => 'default',
            'content'  => '<h2>Information we collect</h2><p>When you send an inquiry, we may collect your name, phone or WhatsApp number, email address, departure city, travel preference, group size and message.</p><h2>How we use information</h2><p>We use inquiry information to respond to you, prepare relevant Hajj or Umrah options, keep a record of our communication and protect our forms from misuse. We do not sell inquiry information.</p><h2>Sharing and retention</h2><p>Information may be shared with authorized staff and service providers only when needed to respond, operate the website or arrange services you request. We retain records only as long as reasonably required for those purposes, legal obligations and dispute prevention.</p><h2>Your choices</h2><p>You may ask us to correct or delete inquiry information, subject to legal and operational record-keeping duties. You may also ask us to stop marketing contact at any time.</p><h2>Contact</h2><p>For a privacy question, contact Qafala-e-Hijaz using the email or phone details published on this website.</p>',
        ),
        'terms' => array(
            'title'    => 'Terms of Service',
            'slug'     => 'terms-of-service',
            'template' => 'default',
            'content'  => '<h2>Package information</h2><p>Website package information is provided for initial comparison. Prices, dates, flights, hotels, distances, room arrangements, visa eligibility, Maktab allocations and availability may change until confirmed in a written quotation or booking document.</p><h2>Bookings and payment</h2><p>A booking is confirmed only when Qafala-e-Hijaz accepts the required documents and payment under the written terms provided for that package. Payment schedules, cancellation terms and refund conditions are stated in the applicable quotation or agreement.</p><h2>Traveler responsibilities</h2><p>Travelers are responsible for accurate information, valid documents, required health compliance, timely payments and following current government, airline and Saudi requirements.</p><h2>Changes outside our control</h2><p>Schedules and services may be affected by airlines, hotels, visa authorities, government instructions, allocations, weather, health measures or other events outside reasonable control. We will communicate material changes and available options as reasonably possible.</p><h2>Contact</h2><p>Please contact Qafala-e-Hijaz before payment if any package detail or written term is unclear.</p>',
        ),
    );
}

/**
 * Create only missing pages. Existing content, status and templates are never changed.
 */
function qafala_pixel_create_pages() {
    $ids       = array();
    $stored    = get_option( 'qafala_pixel_page_ids', array() );
    $stored    = is_array( $stored ) ? $stored : array();
    $errors    = array();
    $menu_order = 0;

    foreach ( qafala_pixel_starter_pages() as $key => $page ) {
        $existing = get_page_by_path( $page['slug'], OBJECT, 'page' );
        if ( $existing ) {
            $page_id = absint( $existing->ID );
        } else {
            $page_id = wp_insert_post(
                array(
                    'post_type'    => 'page',
                    'post_title'   => $page['title'],
                    'post_name'    => $page['slug'],
                    'post_content' => $page['content'],
                    'post_status'  => 'publish',
                    'menu_order'   => $menu_order,
                ),
                true
            );
            if ( is_wp_error( $page_id ) ) {
                $errors[] = $page['title'] . ': ' . $page_id->get_error_message();
                ++$menu_order;
                continue;
            }
            if ( 'default' !== $page['template'] ) {
                update_post_meta( $page_id, '_wp_page_template', $page['template'] );
            }
        }

        $ids[ $key ]            = absint( $page_id );
        $stored[ $page['slug'] ] = absint( $page_id );
        ++$menu_order;
    }

    update_option( 'qafala_pixel_page_ids', $stored, false );
    if ( ! empty( $ids['privacy'] ) && ! get_option( 'wp_page_for_privacy_policy' ) ) {
        update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
    }
    if ( $errors ) {
        update_option( 'qafala_pixel_setup_errors', $errors, false );
    } else {
        delete_option( 'qafala_pixel_setup_errors' );
    }
    return $ids;
}

function qafala_pixel_assign_front_page( $pages ) {
    if ( get_option( 'qafala_pixel_front_page_assignment_checked' ) ) {
        return;
    }
    if ( ! empty( $pages['home'] ) && ! absint( get_option( 'page_on_front' ) ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', absint( $pages['home'] ) );
    }
    update_option( 'qafala_pixel_front_page_assignment_checked', 1, false );
}

function qafala_pixel_get_or_create_menu( $name ) {
    $menu = wp_get_nav_menu_object( $name );
    if ( $menu ) {
        return absint( $menu->term_id );
    }
    $menu_id = wp_create_nav_menu( $name );
    return is_wp_error( $menu_id ) ? 0 : absint( $menu_id );
}

function qafala_pixel_menu_has_page( $menu_id, $page_id ) {
    $items = wp_get_nav_menu_items( $menu_id );
    if ( ! $items ) {
        return false;
    }
    foreach ( $items as $item ) {
        if ( 'post_type' === $item->type && 'page' === $item->object && absint( $item->object_id ) === absint( $page_id ) ) {
            return true;
        }
    }
    return false;
}

function qafala_pixel_menu_add_page( $menu_id, $pages, $key, $label ) {
    if ( empty( $pages[ $key ] ) || qafala_pixel_menu_has_page( $menu_id, $pages[ $key ] ) ) {
        return;
    }
    wp_update_nav_menu_item(
        $menu_id,
        0,
        array(
            'menu-item-title'     => $label,
            'menu-item-object-id' => absint( $pages[ $key ] ),
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        )
    );
}

function qafala_pixel_create_menus( $pages ) {
    $primary = qafala_pixel_get_or_create_menu( 'Qafala Primary Menu' );
    $footer  = qafala_pixel_get_or_create_menu( 'Qafala Footer Menu' );

    if ( $primary ) {
        foreach ( array( 'home' => 'Home', 'hajj' => 'Hajj Packages', 'umrah' => 'Umrah Packages', 'services' => 'Services', 'guides' => 'Guides & FAQs', 'about' => 'About', 'contact' => 'Contact' ) as $key => $label ) {
            qafala_pixel_menu_add_page( $primary, $pages, $key, $label );
        }
    }
    if ( $footer ) {
        foreach ( array( 'hajj' => 'Hajj Packages', 'umrah' => 'Umrah Packages', 'services' => 'Services', 'guides' => 'Guides & FAQs', 'contact' => 'Contact', 'privacy' => 'Privacy Policy', 'terms' => 'Terms of Service' ) as $key => $label ) {
            qafala_pixel_menu_add_page( $footer, $pages, $key, $label );
        }
    }

    $locations = get_theme_mod( 'nav_menu_locations', array() );
    $locations = is_array( $locations ) ? $locations : array();
    if ( $primary && empty( $locations['primary'] ) ) {
        $locations['primary'] = $primary;
    }
    if ( $footer && empty( $locations['footer'] ) ) {
        $locations['footer'] = $footer;
    }
    set_theme_mod( 'nav_menu_locations', $locations );
}

function qafala_pixel_activation_notice() {
    if ( ! current_user_can( 'manage_options' ) || ! get_option( 'qafala_pixel_starter_notice' ) ) {
        return;
    }
    $errors = get_option( 'qafala_pixel_setup_errors', array() );
    if ( $errors ) {
        echo '<div class="notice notice-warning is-dismissible"><p><strong>' . esc_html__( 'Qafala setup completed with warnings:', 'qafala-pixel' ) . '</strong></p><ul>';
        foreach ( (array) $errors as $error ) {
            echo '<li>' . esc_html( $error ) . '</li>';
        }
        echo '</ul></div>';
    } else {
        echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Qafala-e-Hijaz starter site is ready.', 'qafala-pixel' ) . '</strong> ' . esc_html__( 'Review contact settings and verify every package detail before accepting bookings.', 'qafala-pixel' ) . '</p></div>';
    }
    delete_option( 'qafala_pixel_starter_notice' );
}
add_action( 'admin_notices', 'qafala_pixel_activation_notice' );
