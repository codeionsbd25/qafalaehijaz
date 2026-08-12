<?php
/**
 * Shared theme helpers and public package-query behavior.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function qafala_pixel_get_option( $key, $default = '' ) {
    $options = get_option( 'qafala_pixel_options', array() );
    if ( is_array( $options ) && array_key_exists( $key, $options ) && '' !== $options[ $key ] ) {
        return $options[ $key ];
    }
    return $default;
}

function qafala_pixel_defaults() {
    return array(
        'notice_enabled'       => '1',
        'notice_text'          => 'Umrah booking is open. Ask our team for current Hajj 2027 availability.',
        'notice_cta'           => 'View Packages',
        'notice_url'           => '/packages/',
        'phone'                => '+92 335 3000037',
        'secondary_phone'      => '+92 321 5566007',
        'whatsapp'             => '+92 335 3000037',
        'email'                => 'info@qafalaehijaz.com',
        'facebook_url'         => '',
        'instagram_url'        => '',
        'youtube_url'          => '',
        'twitter_url'          => '',
        'linkedin_url'         => '',
        'tiktok_url'           => '',
        // Legacy key retained so older saved options are not damaged. It is no longer used as a recipient.
        'notification_email'   => '',
        'address'              => 'Qafala-e-Hijaz Hajj Umrah & Services (Pvt) Ltd., Pakistan',
        'hero_eyebrow'         => "Pakistan's trusted pilgrimage specialists · Since 2006",
        'hero_title'           => 'Plan your sacred journey with clarity, care and confidence.',
        'hero_text'            => 'Explore Hajj and Umrah packages with transparent inclusions, accommodation guidance and dedicated support for pilgrims from Pakistan.',
        'hero_primary_cta'     => 'Explore Packages',
        'hero_secondary_cta'   => 'Get a Free Consultation',
        'callback_cta_label'   => 'Request Callback',
        'find_cta_label'       => 'Find Package',
        'footer_text'          => "Pakistan's trusted Hajj and Umrah specialists, serving pilgrims with transparency, care and religious integrity since 2006.",
        'lead_title'           => 'Start Your Pilgrimage Plan',
        'lead_text'            => 'Share your requirements and a Qafala-e-Hijaz advisor will contact you with current Hajj or Umrah options.',
        'lead_button_text'     => 'Request Callback',
        'lead_success_text'    => 'Thank you. Your inquiry has been received and our team will contact you soon.',
        'lead_privacy_text'    => 'We use your details only to respond to this Hajj or Umrah inquiry.',
        'lead_consent_label'   => 'I agree to be contacted about this inquiry and have read the Privacy Policy.',
        'lead_response_time'   => 'We normally respond during business hours.',
    );
}

function qafala_pixel_asset( $path ) {
    return QAFALA_PIXEL_URI . '/assets/' . ltrim( $path, '/' );
}

function qafala_pixel_logo_url() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    if ( $custom_logo_id ) {
        $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
        if ( ! empty( $logo[0] ) ) {
            return $logo[0];
        }
    }
    return '';
}

function qafala_pixel_meta( $post_id, $key, $default = '' ) {
    $value = get_post_meta( $post_id, '_qf_' . $key, true );
    return '' !== $value ? $value : $default;
}

function qafala_pixel_lines( $text ) {
    $lines = preg_split( '/\r\n|\r|\n/', (string) $text );
    $lines = array_map( 'trim', $lines );
    return array_values( array_filter( $lines, 'strlen' ) );
}

function qafala_pixel_pipe_rows( $text, $columns = 3 ) {
    $rows = array();
    foreach ( qafala_pixel_lines( $text ) as $line ) {
        $parts = array_map( 'trim', explode( '|', $line ) );
        while ( count( $parts ) < $columns ) {
            $parts[] = '';
        }
        $rows[] = array_slice( $parts, 0, $columns );
    }
    return $rows;
}

function qafala_pixel_excerpt( $text, $words = 24 ) {
    return wp_trim_words( wp_strip_all_tags( (string) $text ), absint( $words ), '…' );
}

function qafala_pixel_whatsapp_link( $message = '' ) {
    $number = preg_replace( '/\D+/', '', (string) qafala_pixel_get_option( 'whatsapp', '' ) );
    return $number ? 'https://wa.me/' . $number . '?text=' . rawurlencode( (string) $message ) : '#';
}

function qafala_pixel_phone_href() {
    $phone  = (string) qafala_pixel_get_option( 'phone', '' );
    $number = preg_replace( '/\D+/', '', $phone );
    return $number ? 'tel:' . ( 0 === strpos( trim( $phone ), '+' ) ? '+' : '' ) . $number : '#';
}


/**
 * Return configured public social links. Empty links are intentionally omitted.
 *
 * @return array<string,array<string,string>>
 */
function qafala_pixel_social_links() {
    $networks = array(
        'facebook_url'  => array( 'label' => __( 'Facebook', 'qafala-pixel' ), 'network' => 'facebook' ),
        'instagram_url' => array( 'label' => __( 'Instagram', 'qafala-pixel' ), 'network' => 'instagram' ),
        'youtube_url'   => array( 'label' => __( 'YouTube', 'qafala-pixel' ), 'network' => 'youtube' ),
        'twitter_url'   => array( 'label' => __( 'X / Twitter', 'qafala-pixel' ), 'network' => 'twitter' ),
        'linkedin_url'  => array( 'label' => __( 'LinkedIn', 'qafala-pixel' ), 'network' => 'linkedin' ),
        'tiktok_url'    => array( 'label' => __( 'TikTok', 'qafala-pixel' ), 'network' => 'tiktok' ),
    );

    $links = array();
    foreach ( $networks as $option_key => $data ) {
        $url = trim( (string) qafala_pixel_get_option( $option_key, '' ) );
        if ( '' === $url ) {
            continue;
        }
        $links[ $data['network'] ] = array(
            'label' => $data['label'],
            'url'   => $url,
        );
    }

    return $links;
}

/**
 * Supported public package currencies.
 *
 * @return array<string,string>
 */
function qafala_pixel_supported_currencies() {
    return array(
        'PKR' => __( 'PKR', 'qafala-pixel' ),
        'USD' => __( 'USD', 'qafala-pixel' ),
        'GBP' => __( 'GBP', 'qafala-pixel' ),
    );
}

/**
 * Format one monetary value without converting it.
 *
 * @param mixed  $amount   Numeric amount.
 * @param string $currency Currency code.
 * @return string
 */
function qafala_pixel_format_money( $amount, $currency = 'PKR' ) {
    if ( '' === (string) $amount || null === $amount || ! is_numeric( $amount ) ) {
        return '';
    }

    $currency = strtoupper( (string) $currency );
    if ( ! isset( qafala_pixel_supported_currencies()[ $currency ] ) ) {
        $currency = 'PKR';
    }

    return $currency . ' ' . number_format_i18n( (float) $amount, 0 );
}

/**
 * Resolve the manually-entered PKR, USD and GBP values from a pricing row.
 * The original amount/currency pair remains supported for older packages.
 *
 * @param array  $row          Pricing row.
 * @param string $amount_key   Original/base amount key.
 * @param string $usd_key      USD amount key.
 * @param string $gbp_key      GBP amount key.
 * @param string $currency_key Original currency key.
 * @return array<string,string>
 */
function qafala_pixel_currency_values( $row, $amount_key = 'amount', $usd_key = 'amount_usd', $gbp_key = 'amount_gbp', $currency_key = 'currency' ) {
    $row = is_array( $row ) ? $row : array();
    $values = array( 'PKR' => '', 'USD' => '', 'GBP' => '' );

    $base_amount   = isset( $row[ $amount_key ] ) ? (string) $row[ $amount_key ] : '';
    $base_currency = ! empty( $row[ $currency_key ] ) ? strtoupper( (string) $row[ $currency_key ] ) : 'PKR';
    if ( '' !== $base_amount && is_numeric( $base_amount ) && isset( $values[ $base_currency ] ) ) {
        $values[ $base_currency ] = $base_amount;
    }

    if ( isset( $row[ $usd_key ] ) && '' !== (string) $row[ $usd_key ] && is_numeric( $row[ $usd_key ] ) ) {
        $values['USD'] = (string) $row[ $usd_key ];
    }
    if ( isset( $row[ $gbp_key ] ) && '' !== (string) $row[ $gbp_key ] && is_numeric( $row[ $gbp_key ] ) ) {
        $values['GBP'] = (string) $row[ $gbp_key ];
    }

    return $values;
}

/**
 * Determine whether a pricing row has at least one supported currency value.
 *
 * @param array  $row Pricing row.
 * @param string $amount_key Base amount key.
 * @param string $usd_key USD amount key.
 * @param string $gbp_key GBP amount key.
 * @param string $currency_key Currency key.
 * @return bool
 */
function qafala_pixel_currency_row_has_value( $row, $amount_key = 'amount', $usd_key = 'amount_usd', $gbp_key = 'amount_gbp', $currency_key = 'currency' ) {
    return (bool) array_filter(
        qafala_pixel_currency_values( $row, $amount_key, $usd_key, $gbp_key, $currency_key ),
        static function ( $value ) {
            return '' !== (string) $value;
        }
    );
}

/**
 * Render a price that can be switched instantly between manually entered currencies.
 *
 * @param array $row  Pricing row.
 * @param array $args Rendering arguments.
 * @return string
 */
function qafala_pixel_currency_price_markup( $row, $args = array() ) {
    $args = wp_parse_args(
        $args,
        array(
            'class'        => '',
            'amount_key'   => 'amount',
            'usd_key'      => 'amount_usd',
            'gbp_key'      => 'amount_gbp',
            'currency_key' => 'currency',
            'empty_label'  => __( 'Request quote', 'qafala-pixel' ),
        )
    );

    $values = qafala_pixel_currency_values(
        $row,
        $args['amount_key'],
        $args['usd_key'],
        $args['gbp_key'],
        $args['currency_key']
    );

    $initial = '' !== $values['PKR']
        ? qafala_pixel_format_money( $values['PKR'], 'PKR' )
        : (string) $args['empty_label'];

    $classes = trim( 'qf-currency-price ' . (string) $args['class'] );

    return sprintf(
        '<span class="%1$s" data-qf-currency-price data-price-pkr="%2$s" data-price-usd="%3$s" data-price-gbp="%4$s" data-empty-label="%5$s" aria-live="polite">%6$s</span>',
        esc_attr( $classes ),
        esc_attr( $values['PKR'] ),
        esc_attr( $values['USD'] ),
        esc_attr( $values['GBP'] ),
        esc_attr( $args['empty_label'] ),
        esc_html( $initial )
    );
}

/**
 * Get the primary structured pricing row, with a PKR legacy fallback.
 *
 * @param int $post_id Package ID.
 * @return array
 */
function qafala_pixel_package_primary_currency_row( $post_id ) {
    $prices = function_exists( 'qafala_pixel_get_package_field' )
        ? qafala_pixel_get_package_field( $post_id, 'prices', array() )
        : array();

    if ( function_exists( 'qafala_pixel_package_primary_price' ) ) {
        $primary = qafala_pixel_package_primary_price( $prices );
        if ( $primary ) {
            return $primary;
        }
    }

    $legacy_amount = qafala_pixel_meta( $post_id, 'price_number', '' );
    if ( '' !== (string) $legacy_amount ) {
        return array(
            'amount'      => $legacy_amount,
            'currency'    => 'PKR',
            'amount_usd'  => '',
            'amount_gbp'  => '',
            'is_primary'  => '1',
        );
    }

    return array();
}

/**
 * Global compact currency selector. JavaScript hides it on pages without prices.
 *
 * @return string
 */
function qafala_pixel_currency_switcher() {
    $buttons = '';
    foreach ( qafala_pixel_supported_currencies() as $code => $label ) {
        $buttons .= sprintf(
            '<button type="button" class="qf-currency-switcher__button%1$s" data-qf-currency="%2$s" aria-pressed="%3$s">%4$s</button>',
            'PKR' === $code ? ' is-active' : '',
            esc_attr( $code ),
            'PKR' === $code ? 'true' : 'false',
            esc_html( $label )
        );
    }

    return '<div class="qf-currency-switcher" data-qf-currency-switcher hidden role="group" aria-label="' . esc_attr__( 'Choose package currency', 'qafala-pixel' ) . '"><span class="qf-currency-switcher__label">' . esc_html__( 'Currency', 'qafala-pixel' ) . '</span><div class="qf-currency-switcher__buttons">' . $buttons . '</div></div>';
}

/**
 * Only allow legacy image URLs when they belong to this WordPress install.
 */
function qafala_pixel_is_local_url( $url ) {
    if ( ! $url || ! wp_http_validate_url( $url ) ) {
        return false;
    }
    $url_host  = wp_parse_url( $url, PHP_URL_HOST );
    $home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
    return $url_host && $home_host && strtolower( $url_host ) === strtolower( $home_host );
}

function qafala_pixel_package_image( $post_id ) {
    $image = get_the_post_thumbnail_url( $post_id, 'qafala-package-hero' );
    if ( $image ) {
        return $image;
    }

    $legacy = qafala_pixel_meta( $post_id, 'image_url', '' );
    if ( qafala_pixel_is_local_url( $legacy ) ) {
        return $legacy;
    }

    return function_exists( 'qafala_pixel_package_fallback_image_key' )
        ? qafala_pixel_theme_image_url( qafala_pixel_package_fallback_image_key( $post_id ) )
        : '';
}

/**
 * Render a responsive featured image or a relevant bundled package image.
 * Existing WordPress featured images always take priority.
 *
 * @param int          $post_id Package post ID.
 * @param string|int[] $size WordPress image size.
 * @param string       $class CSS class.
 * @param array        $args Optional loading, fetchpriority and alt attributes.
 * @return string
 */
function qafala_pixel_package_image_markup( $post_id, $size = 'large', $class = '', $args = array() ) {
    $args = wp_parse_args(
        $args,
        array(
            'alt'           => get_the_title( $post_id ),
            'loading'       => 'lazy',
            'fetchpriority' => '',
        )
    );

    $thumbnail_id = get_post_thumbnail_id( $post_id );
    if ( $thumbnail_id ) {
        $alt = get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );
        $attributes = array(
            'class'   => $class,
            'alt'     => $alt ? $alt : $args['alt'],
            'loading' => $args['loading'],
        );
        if ( $args['fetchpriority'] ) {
            $attributes['fetchpriority'] = $args['fetchpriority'];
        }

        return wp_get_attachment_image( $thumbnail_id, $size, false, $attributes );
    }

    $legacy = qafala_pixel_meta( $post_id, 'image_url', '' );
    if ( qafala_pixel_is_local_url( $legacy ) ) {
        return sprintf(
            '<img class="%1$s" src="%2$s" alt="%3$s" loading="%4$s" decoding="async">',
            esc_attr( $class ),
            esc_url( $legacy ),
            esc_attr( $args['alt'] ),
            esc_attr( $args['loading'] )
        );
    }

    if ( function_exists( 'qafala_pixel_package_fallback_image_key' ) ) {
        return qafala_pixel_theme_image_markup(
            qafala_pixel_package_fallback_image_key( $post_id ),
            $class,
            array(
                'alt'           => $args['alt'],
                'loading'       => $args['loading'],
                'fetchpriority' => $args['fetchpriority'],
            )
        );
    }

    return '<span class="qf-package-placeholder ' . esc_attr( $class ) . '" role="img" aria-label="' . esc_attr__( 'Qafala-e-Hijaz pilgrimage package', 'qafala-pixel' ) . '"><svg viewBox="0 0 400 260" aria-hidden="true" focusable="false"><rect width="400" height="260" fill="#0F3D2E"/><path d="M200 35 350 130 200 225 50 130Z" fill="none" stroke="#C9A227" stroke-width="2" opacity=".45"/><path d="M200 75 300 130 200 185 100 130Z" fill="none" stroke="#C9A227" opacity=".3"/></svg></span>';
}

function qafala_pixel_package_placeholder_style() {
    return 'background:linear-gradient(145deg,#0F3D2E,#1a5240);color:#fff;';
}

function qafala_pixel_query_packages( $limit = -1, $type = '' ) {
    $args = array(
        'post_type'      => 'qafala_package',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
    );

    if ( $type ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'qafala_package_type',
                'field'    => 'slug',
                'terms'    => sanitize_title( $type ),
            ),
        );
    }

    return new WP_Query( $args );
}

function qafala_pixel_page_id( $slug ) {
    $stored = get_option( 'qafala_pixel_page_ids', array() );
    if ( is_array( $stored ) && ! empty( $stored[ $slug ] ) && 'publish' === get_post_status( $stored[ $slug ] ) ) {
        return absint( $stored[ $slug ] );
    }
    $page = get_page_by_path( sanitize_title( $slug ), OBJECT, 'page' );
    return $page ? absint( $page->ID ) : 0;
}

function qafala_pixel_page_url( $slug, $fallback = '' ) {
    $page_id = qafala_pixel_page_id( $slug );
    if ( $page_id ) {
        return get_permalink( $page_id );
    }
    return $fallback ? $fallback : home_url( '/' . trim( sanitize_title( $slug ), '/' ) . '/' );
}

function qafala_pixel_packages_url() {
    $url = get_post_type_archive_link( 'qafala_package' );
    return $url ? $url : home_url( '/packages/' );
}

function qafala_pixel_menu_fallback() {
    echo '<ul class="qf-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'qafala-pixel' ) . '</a></li>';
    echo '<li><a href="' . esc_url( qafala_pixel_page_url( 'hajj-packages' ) ) . '">' . esc_html__( 'Hajj Packages', 'qafala-pixel' ) . '</a></li>';
    echo '<li><a href="' . esc_url( qafala_pixel_page_url( 'umrah-packages' ) ) . '">' . esc_html__( 'Umrah Packages', 'qafala-pixel' ) . '</a></li>';
    echo '<li><a href="' . esc_url( qafala_pixel_page_url( 'services' ) ) . '">' . esc_html__( 'Services', 'qafala-pixel' ) . '</a></li>';
    echo '<li><a href="' . esc_url( qafala_pixel_page_url( 'guides' ) ) . '">' . esc_html__( 'Guides', 'qafala-pixel' ) . '</a></li>';
    echo '<li><a href="' . esc_url( qafala_pixel_page_url( 'contact' ) ) . '">' . esc_html__( 'Contact', 'qafala-pixel' ) . '</a></li>';
    echo '</ul>';
}

function qafala_pixel_request_value( $key ) {
    if ( ! isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only public filters.
        return '';
    }
    $value = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( is_array( $value ) ) {
        $value = reset( $value );
    }
    return sanitize_text_field( (string) $value );
}

function qafala_pixel_filter_has_value( $value ) {
    return ! in_array( sanitize_title( $value ), array( '', 'all', 'any', 'all-types', 'all-packages', 'all-cities', 'any-budget', 'any-duration', 'any-hotel', 'any-month' ), true );
}

/**
 * Parse values such as "12-14", "12–14 Days", "up-to-1.5m" or "above-3m".
 */
function qafala_pixel_numeric_range( $value, $money = false ) {
    $value = strtolower( str_replace( array( ',', '–', '—' ), array( '', '-', '-' ), (string) $value ) );
    preg_match_all( '/(\d+(?:\.\d+)?)\s*([mk])?/', $value, $matches, PREG_SET_ORDER );
    $numbers = array();
    foreach ( $matches as $match ) {
        $number = (float) $match[1];
        if ( $money ) {
            if ( ! empty( $match[2] ) && 'm' === $match[2] ) {
                $number *= 1000000;
            } elseif ( ! empty( $match[2] ) && 'k' === $match[2] ) {
                $number *= 1000;
            }
        }
        $numbers[] = $number;
    }
    if ( ! $numbers ) {
        return array();
    }
    if ( count( $numbers ) > 1 ) {
        return array( 'value' => array( min( $numbers ), max( $numbers ) ), 'compare' => 'BETWEEN' );
    }
    if ( preg_match( '/above|over|more|plus|\+/', $value ) ) {
        return array( 'value' => $numbers[0], 'compare' => '>=' );
    }
    if ( preg_match( '/under|below|up-to|upto|less/', $value ) ) {
        return array( 'value' => $numbers[0], 'compare' => '<=' );
    }
    return array( 'value' => $numbers[0], 'compare' => '=' );
}

/**
 * Apply the public archive GET contract without affecting admin or secondary queries.
 */
function qafala_pixel_filter_package_archive( $query ) {
    if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'qafala_package' ) ) {
        return;
    }

    $tax_query  = (array) $query->get( 'tax_query' );
    $meta_query = (array) $query->get( 'meta_query' );
    $type       = qafala_pixel_request_value( 'package_type' );
    $city       = qafala_pixel_request_value( 'city' );
    $duration   = qafala_pixel_request_value( 'duration' );
    $budget     = qafala_pixel_request_value( 'budget' );
    $hotel      = qafala_pixel_request_value( 'hotel' );
    $month      = qafala_pixel_request_value( 'month' );
    if ( ! $month ) {
        $month = qafala_pixel_request_value( 'season' );
    }
    $sort       = sanitize_title( qafala_pixel_request_value( 'sort' ) );

    if ( qafala_pixel_filter_has_value( $type ) ) {
        $tax_query[] = array( 'taxonomy' => 'qafala_package_type', 'field' => 'slug', 'terms' => sanitize_title( $type ) );
    }
    if ( qafala_pixel_filter_has_value( $city ) ) {
        $tax_query[] = array( 'taxonomy' => 'qafala_departure_city', 'field' => 'slug', 'terms' => sanitize_title( $city ) );
    }

    if ( qafala_pixel_filter_has_value( $duration ) ) {
        $range = qafala_pixel_numeric_range( $duration );
        if ( $range ) {
            $duration_slug = sanitize_title( $duration );
            if ( in_array( $duration_slug, array( '14', '21', '30' ), true ) ) {
                $range['compare'] = '<=';
            } elseif ( '40plus' === $duration_slug ) {
                $range['value']   = 30;
                $range['compare'] = '>';
            }
            $meta_query[] = array(
                'key'     => '_qf_duration_days',
                'value'   => $range['value'],
                'compare' => $range['compare'],
                'type'    => 'NUMERIC',
            );
        }
    }

    if ( qafala_pixel_filter_has_value( $budget ) ) {
        $budget_slug = sanitize_title( $budget );
        if ( in_array( $budget_slug, array( 'economy', 'standard', 'premium' ), true ) ) {
            $tax_query[] = array( 'taxonomy' => 'qafala_package_category', 'field' => 'slug', 'terms' => $budget_slug );
        } else {
            $range = qafala_pixel_numeric_range( $budget, true );
            if ( $range ) {
                if ( preg_match( '/^\d+$/', $budget ) ) {
                    $range['compare'] = '<=';
                }
                $meta_query[] = array(
                    'key'     => '_qf_price_number',
                    'value'   => $range['value'],
                    'compare' => $range['compare'],
                    'type'    => 'NUMERIC',
                );
            }
        }
    }

    if ( qafala_pixel_filter_has_value( $hotel ) ) {
        $hotel_term = preg_replace( '/[^0-9a-z ]/i', ' ', $hotel );
        $hotel_term = trim( preg_replace( '/\s+/', ' ', $hotel_term ) );
        if ( preg_match( '/\d+/', $hotel_term, $hotel_number ) ) {
            $hotel_term = $hotel_number[0];
        }
        if ( $hotel_term ) {
            $meta_query[] = array( 'key' => '_qf_hotel', 'value' => $hotel_term, 'compare' => 'LIKE' );
        }
    }

    if ( qafala_pixel_filter_has_value( $month ) ) {
        $meta_query[] = array(
            'key'     => '_qf_month',
            'value'   => sanitize_text_field( $month ),
            'compare' => 'LIKE',
        );
    }

    if ( $tax_query ) {
        if ( count( $tax_query ) > 1 && empty( $tax_query['relation'] ) ) {
            $tax_query['relation'] = 'AND';
        }
        $query->set( 'tax_query', $tax_query );
    }
    if ( $meta_query ) {
        if ( count( $meta_query ) > 1 && empty( $meta_query['relation'] ) ) {
            $meta_query['relation'] = 'AND';
        }
        $query->set( 'meta_query', $meta_query );
    }

    switch ( $sort ) {
        case 'price-low-to-high':
        case 'price-asc':
        case 'price_asc':
            $query->set( 'meta_key', '_qf_price_number' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'ASC' );
            break;
        case 'price-high-to-low':
        case 'price-desc':
        case 'price_desc':
            $query->set( 'meta_key', '_qf_price_number' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'DESC' );
            break;
        case 'duration':
        case 'duration-asc':
            $query->set( 'meta_key', '_qf_duration_days' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'ASC' );
            break;
        case 'most-popular':
        case 'featured':
            $query->set( 'meta_key', '_qf_featured' );
            $query->set( 'orderby', array( 'meta_value_num' => 'DESC', 'menu_order' => 'ASC', 'date' => 'DESC' ) );
            break;
        case 'newest':
            $query->set( 'orderby', 'date' );
            $query->set( 'order', 'DESC' );
            break;
        default:
            $query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
            break;
    }
}
add_action( 'pre_get_posts', 'qafala_pixel_filter_package_archive' );
