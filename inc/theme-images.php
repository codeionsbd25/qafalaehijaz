<?php
/**
 * Bundled theme image library and package thumbnail fallbacks.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Return bundled image definitions.
 *
 * @return array<string,array<string,mixed>>
 */
function qafala_pixel_theme_images() {
    return array(
        'package-hajj-premium' => array(
            'file'       => 'qafala/package-hajj-premium.webp',
            'alt'        => __( 'The Kaaba at Masjid al-Haram surrounded by pilgrims', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/R_t4oOh-Lvg',
            'credit'     => 'ekrem osmanoglu / Unsplash',
        ),
        'package-hajj-short' => array(
            'file'       => 'qafala/package-hajj-short.webp',
            'alt'        => __( 'The Kaaba and the open courtyard of Masjid al-Haram', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/ceNCWYqL8DY',
            'credit'     => 'Sam Riz / Unsplash',
        ),
        'package-hajj-long' => array(
            'file'       => 'qafala/package-hajj-long.webp',
            'alt'        => __( 'Night view of the Kaaba and pilgrims at Masjid al-Haram', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/JFirQekVo3U',
            'credit'     => 'Izuddin Helmi Adnan / Unsplash',
        ),
        'package-umrah-essential' => array(
            'file'       => 'qafala/package-umrah-essential.webp',
            'alt'        => __( 'Pilgrims in the courtyard around the Kaaba in Makkah', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/ceNCWYqL8DY',
            'credit'     => 'Sam Riz / Unsplash',
        ),
        'package-umrah-comfort' => array(
            'file'       => 'qafala/package-umrah-comfort.webp',
            'alt'        => __( 'Al-Masjid an-Nabawi courtyard and minarets in Madinah', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/RJjHsurofj8',
            'credit'     => 'Juned Khatri / Unsplash',
        ),
        'hero-hajj' => array(
            'file'       => 'qafala/hero-hajj.webp',
            'alt'        => __( 'Masjid al-Haram and the Kaaba at night', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/JFirQekVo3U',
            'credit'     => 'Izuddin Helmi Adnan / Unsplash',
        ),
        'hero-umrah' => array(
            'file'       => 'qafala/hero-umrah.webp',
            'alt'        => __( 'The Kaaba in the courtyard of Masjid al-Haram', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/ceNCWYqL8DY',
            'credit'     => 'Sam Riz / Unsplash',
        ),
        'hero-packages' => array(
            'file'       => 'qafala/hero-packages.webp',
            'alt'        => __( 'The Kaaba at the centre of Masjid al-Haram', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/R_t4oOh-Lvg',
            'credit'     => 'ekrem osmanoglu / Unsplash',
        ),
        'hero-about' => array(
            'file'       => 'qafala/hero-about.webp',
            'alt'        => __( 'Green Dome and minarets of Al-Masjid an-Nabawi', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/aaw6Z9eIWjQ',
            'credit'     => 'Tarik Sami / Unsplash',
        ),
        'hero-company' => array(
            'file'       => 'qafala/hero-company.webp',
            'alt'        => __( 'The Kaaba and pilgrims at Masjid al-Haram', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/R_t4oOh-Lvg',
            'credit'     => 'ekrem osmanoglu / Unsplash',
        ),
        'hero-services' => array(
            'file'       => 'qafala/hero-services.webp',
            'alt'        => __( 'Passenger aircraft departing from an airport runway', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/OD5FxYv-lhI',
            'credit'     => 'John Cameron / Unsplash',
        ),
        'hero-guides' => array(
            'file'       => 'qafala/hero-guides.webp',
            'alt'        => __( 'Passport and boarding pass prepared for travel', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/LVA3S6isNYQ',
            'credit'     => 'CardMapr.nl / Unsplash',
        ),
        'hero-contact' => array(
            'file'       => 'qafala/hero-contact.webp',
            'alt'        => __( 'Al-Masjid an-Nabawi courtyard in Madinah', 'qafala-pixel' ),
            'width'      => 1920,
            'height'     => 1080,
            'source'     => 'https://unsplash.com/photos/RJjHsurofj8',
            'credit'     => 'Juned Khatri / Unsplash',
        ),
        'destination-makkah' => array(
            'file'       => 'qafala/destination-makkah.webp',
            'alt'        => __( 'Masjid al-Haram and the Kaaba in Makkah', 'qafala-pixel' ),
            'width'      => 1400,
            'height'     => 900,
            'source'     => 'https://unsplash.com/photos/ceNCWYqL8DY',
            'credit'     => 'Sam Riz / Unsplash',
        ),
        'destination-madinah' => array(
            'file'       => 'qafala/destination-madinah.webp',
            'alt'        => __( 'Al-Masjid an-Nabawi and its courtyard in Madinah', 'qafala-pixel' ),
            'width'      => 1400,
            'height'     => 900,
            'source'     => 'https://unsplash.com/photos/RJjHsurofj8',
            'credit'     => 'Juned Khatri / Unsplash',
        ),
        'service-documents' => array(
            'file'       => 'qafala/service-documents.webp',
            'alt'        => __( 'Passport and boarding pass ready for an international journey', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/LVA3S6isNYQ',
            'credit'     => 'CardMapr.nl / Unsplash',
        ),
        'service-flights' => array(
            'file'       => 'qafala/service-flights.webp',
            'alt'        => __( 'Commercial aircraft taking off from an airport', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/OD5FxYv-lhI',
            'credit'     => 'John Cameron / Unsplash',
        ),
        'service-hotels' => array(
            'file'       => 'qafala/service-hotels.webp',
            'alt'        => __( 'Comfortable hotel room prepared for travellers', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 800,
            'source'     => 'https://unsplash.com/photos/7FweK4uGEX4',
            'credit'     => 'Andraes Arteaga / Unsplash',
        ),
        'company-story' => array(
            'file'       => 'qafala/company-story.webp',
            'alt'        => __( 'Green Dome and minarets of the Prophet’s Mosque in Madinah', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 900,
            'source'     => 'https://unsplash.com/photos/aaw6Z9eIWjQ',
            'credit'     => 'Tarik Sami / Unsplash',
        ),
        'company-destinations' => array(
            'file'       => 'qafala/company-destinations.webp',
            'alt'        => __( 'The Kaaba and Masjid al-Haram in Makkah', 'qafala-pixel' ),
            'width'      => 1200,
            'height'     => 900,
            'source'     => 'https://unsplash.com/photos/ceNCWYqL8DY',
            'credit'     => 'Sam Riz / Unsplash',
        ),
    );
}

/**
 * Get one bundled image definition.
 *
 * @param string $key Image key.
 * @return array<string,mixed>
 */
function qafala_pixel_theme_image_data( $key ) {
    $images = qafala_pixel_theme_images();
    return isset( $images[ $key ] ) ? $images[ $key ] : array();
}

/**
 * Get a bundled theme image URL.
 *
 * @param string $key Image key.
 * @return string
 */
function qafala_pixel_theme_image_url( $key ) {
    $image = qafala_pixel_theme_image_data( $key );
    return ! empty( $image['file'] ) ? qafala_pixel_asset( 'images/' . $image['file'] ) : '';
}

/**
 * Get a bundled theme image filesystem path.
 *
 * @param string $key Image key.
 * @return string
 */
function qafala_pixel_theme_image_path( $key ) {
    $image = qafala_pixel_theme_image_data( $key );
    return ! empty( $image['file'] ) ? QAFALA_PIXEL_DIR . '/assets/images/' . ltrim( $image['file'], '/' ) : '';
}

/**
 * Render a local theme image with intrinsic dimensions.
 *
 * @param string $key Image key.
 * @param string $class CSS class.
 * @param array  $args Optional attributes.
 * @return string
 */
function qafala_pixel_theme_image_markup( $key, $class = '', $args = array() ) {
    $image = qafala_pixel_theme_image_data( $key );
    $url   = qafala_pixel_theme_image_url( $key );

    if ( ! $image || ! $url ) {
        return '';
    }

    $args = wp_parse_args(
        $args,
        array(
            'alt'           => $image['alt'],
            'loading'       => 'lazy',
            'fetchpriority' => '',
            'decoding'      => 'async',
        )
    );

    $attributes = array(
        'class'    => $class,
        'src'      => $url,
        'alt'      => $args['alt'],
        'width'    => (string) $image['width'],
        'height'   => (string) $image['height'],
        'loading'  => $args['loading'],
        'decoding' => $args['decoding'],
    );

    if ( $args['fetchpriority'] ) {
        $attributes['fetchpriority'] = $args['fetchpriority'];
    }

    $html = '<img';
    foreach ( $attributes as $name => $value ) {
        if ( '' !== (string) $value ) {
            $html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
        }
    }
    $html .= '>';

    return $html;
}

/**
 * Select the most relevant bundled package image.
 *
 * @param int $post_id Package ID.
 * @return string
 */
function qafala_pixel_package_fallback_image_key( $post_id ) {
    $post_id = absint( $post_id );
    $slug    = (string) get_post_field( 'post_name', $post_id );
    $title   = strtolower( (string) get_the_title( $post_id ) );

    $exact = array(
        'shifting-star-hajj-2027-maktab-a' => 'package-hajj-premium',
        'short-hajj-2027-maktab-b'         => 'package-hajj-short',
        'long-hajj-2027-maktab-b-c-d'      => 'package-hajj-long',
        'essential-umrah-package'           => 'package-umrah-essential',
        'comfort-umrah-package'             => 'package-umrah-comfort',
    );

    if ( isset( $exact[ $slug ] ) ) {
        return $exact[ $slug ];
    }

    $terms = get_the_terms( $post_id, 'qafala_package_type' );
    $type  = '';
    if ( $terms && ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            if ( in_array( $term->slug, array( 'hajj', 'umrah' ), true ) ) {
                $type = $term->slug;
                break;
            }
        }
    }

    if ( 'hajj' === $type || false !== strpos( $title, 'hajj' ) ) {
        if ( false !== strpos( $title, 'premium' ) || false !== strpos( $title, 'star' ) || false !== strpos( $title, 'maktab a' ) ) {
            return 'package-hajj-premium';
        }
        if ( false !== strpos( $title, 'short' ) ) {
            return 'package-hajj-short';
        }
        if ( false !== strpos( $title, 'long' ) ) {
            return 'package-hajj-long';
        }

        $pool = array( 'package-hajj-premium', 'package-hajj-short', 'package-hajj-long' );
        return $pool[ $post_id % count( $pool ) ];
    }

    if ( false !== strpos( $title, 'comfort' ) || false !== strpos( $title, 'family' ) || false !== strpos( $title, 'premium' ) ) {
        return 'package-umrah-comfort';
    }
    if ( false !== strpos( $title, 'essential' ) || false !== strpos( $title, 'economy' ) ) {
        return 'package-umrah-essential';
    }

    $pool = array( 'package-umrah-essential', 'package-umrah-comfort' );
    return $pool[ $post_id % count( $pool ) ];
}

/**
 * Find or import one bundled image into the Media Library.
 *
 * @param string $key Image key.
 * @return int|WP_Error Attachment ID or error.
 */
function qafala_pixel_import_theme_image_attachment( $key ) {
    $existing = get_posts(
        array(
            'post_type'      => 'attachment',
            'post_status'    => 'inherit',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_key'       => '_qafala_theme_image_key',
            'meta_value'     => $key,
        )
    );

    if ( $existing ) {
        return absint( $existing[0] );
    }

    $image = qafala_pixel_theme_image_data( $key );
    $path  = qafala_pixel_theme_image_path( $key );

    if ( ! $image || ! is_file( $path ) || ! is_readable( $path ) ) {
        return new WP_Error( 'qafala_image_missing', __( 'Bundled image file is unavailable.', 'qafala-pixel' ) );
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $upload = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) );
    if ( ! empty( $upload['error'] ) ) {
        return new WP_Error( 'qafala_image_upload_failed', $upload['error'] );
    }

    $attachment_id = wp_insert_attachment(
        array(
            'post_mime_type' => 'image/webp',
            'post_title'     => sanitize_text_field( pathinfo( basename( $path ), PATHINFO_FILENAME ) ),
            'post_content'   => sprintf(
                /* translators: 1: image credit, 2: source URL. */
                __( 'Bundled Qafala theme image. Source: %1$s (%2$s).', 'qafala-pixel' ),
                $image['credit'],
                $image['source']
            ),
            'post_status'    => 'inherit',
        ),
        $upload['file']
    );

    if ( is_wp_error( $attachment_id ) ) {
        return $attachment_id;
    }

    $metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
    if ( $metadata ) {
        wp_update_attachment_metadata( $attachment_id, $metadata );
    }

    update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $image['alt'] ) );
    update_post_meta( $attachment_id, '_qafala_theme_image_key', sanitize_key( $key ) );
    update_post_meta( $attachment_id, '_qafala_theme_image_source', esc_url_raw( $image['source'] ) );

    return absint( $attachment_id );
}

/**
 * Assign bundled thumbnails only to packages that do not already have one.
 */
function qafala_pixel_assign_bundled_package_thumbnails() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( 1 <= (int) get_option( 'qafala_pixel_bundled_package_images_version', 0 ) ) {
        return;
    }

    $package_ids = get_posts(
        array(
            'post_type'      => 'qafala_package',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
        )
    );

    $complete = true;

    foreach ( $package_ids as $package_id ) {
        if ( get_post_thumbnail_id( $package_id ) ) {
            continue;
        }

        $key           = qafala_pixel_package_fallback_image_key( $package_id );
        $attachment_id = qafala_pixel_import_theme_image_attachment( $key );

        if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
            $complete = false;
            continue;
        }

        set_post_thumbnail( $package_id, $attachment_id );
    }

    if ( $complete ) {
        update_option( 'qafala_pixel_bundled_package_images_version', 1, false );
    }
}
add_action( 'admin_init', 'qafala_pixel_assign_bundled_package_thumbnails', 20 );

/**
 * Give newly published packages a relevant bundled thumbnail when no image was selected.
 * A manually assigned WordPress featured image is never replaced.
 *
 * @param int $post_id Package post ID.
 */
function qafala_pixel_assign_new_package_thumbnail( $post_id ) {
    $post_id = absint( $post_id );

    if ( ! $post_id || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }

    if ( 'publish' !== get_post_status( $post_id ) || get_post_thumbnail_id( $post_id ) ) {
        return;
    }

    $key           = qafala_pixel_package_fallback_image_key( $post_id );
    $attachment_id = qafala_pixel_import_theme_image_attachment( $key );

    if ( ! is_wp_error( $attachment_id ) && $attachment_id ) {
        set_post_thumbnail( $post_id, $attachment_id );
    }
}
add_action( 'save_post_qafala_package', 'qafala_pixel_assign_new_package_thumbnail', 30 );
