<?php
/**
 * Single package template.
 *
 * Displays both the new structured package fields and legacy package data.
 *
 * @package QafalaPixel
 */

get_header();

while ( have_posts() ) :
    the_post();

    $post_id = get_the_ID();

    /**
     * Read a structured package field and gracefully fall back to regular meta.
     */
    $qf_get = static function ( $key, $default = '' ) use ( $post_id ) {
        if ( function_exists( 'qafala_pixel_get_package_field' ) ) {
            return qafala_pixel_get_package_field( $post_id, $key, $default );
        }

        return qafala_pixel_meta( $post_id, $key, $default );
    };

    $qf_fields = function_exists( 'qafala_pixel_package_fields' )
        ? qafala_pixel_package_fields()
        : array();

    /**
     * Get the public label for a select or checkbox-group option.
     */
    $qf_option_label = static function ( $field_key, $value, $fallback = '' ) use ( $qf_fields ) {
        $value = (string) $value;

        if ( '' === $value ) {
            return $fallback;
        }

        if (
            isset( $qf_fields[ $field_key ]['options'] ) &&
            is_array( $qf_fields[ $field_key ]['options'] ) &&
            isset( $qf_fields[ $field_key ]['options'][ $value ] )
        ) {
            return wp_strip_all_tags( (string) $qf_fields[ $field_key ]['options'][ $value ] );
        }

        foreach ( $qf_fields as $parent_field ) {
            if (
                isset( $parent_field['fields'][ $field_key ]['options'] ) &&
                is_array( $parent_field['fields'][ $field_key ]['options'] ) &&
                isset( $parent_field['fields'][ $field_key ]['options'][ $value ] )
            ) {
                return wp_strip_all_tags( (string) $parent_field['fields'][ $field_key ]['options'][ $value ] );
            }
        }

        if ( '' !== $fallback ) {
            return $fallback;
        }

        return ucwords( str_replace( array( '_', '-' ), ' ', $value ) );
    };

    $qf_is_true = static function ( $value ) {
        return in_array( strtolower( (string) $value ), array( '1', 'yes', 'true', 'on' ), true );
    };

    $qf_format_date = static function ( $value ) {
        if ( ! $value ) {
            return '';
        }

        $timestamp = strtotime( (string) $value );

        return $timestamp ? wp_date( 'j M Y', $timestamp ) : (string) $value;
    };

    $qf_format_money = static function ( $amount, $currency = 'PKR' ) {
        if ( '' === (string) $amount || null === $amount ) {
            return '';
        }

        $currency = $currency ? strtoupper( (string) $currency ) : 'PKR';

        return $currency . ' ' . number_format_i18n( (float) $amount, 0 );
    };

    $qf_format_distance = static function ( $segment ) {
        if ( ! is_array( $segment ) || '' === (string) ( $segment['distance_value'] ?? '' ) ) {
            return '';
        }

        $distance = (string) $segment['distance_value'];
        $unit     = isset( $segment['distance_unit'] ) ? (string) $segment['distance_unit'] : '';
        $from     = isset( $segment['distance_from'] ) ? trim( (string) $segment['distance_from'] ) : '';

        if ( $unit ) {
            $distance .= ' ' . $unit;
        }

        if ( $from ) {
            $distance .= ' ' . sprintf( esc_html__( 'from %s', 'qafala-pixel' ), $from );
        }

        return $distance;
    };

    $qf_phone_href = static function ( $phone ) {
        $phone  = trim( (string) $phone );
        $number = preg_replace( '/\D+/', '', $phone );

        if ( ! $number ) {
            return '#';
        }

        return 'tel:' . ( 0 === strpos( $phone, '+' ) ? '+' : '' ) . $number;
    };

    $qf_whatsapp_href = static function ( $phone, $message ) {
        $number = preg_replace( '/\D+/', '', (string) $phone );

        if ( ! $number ) {
            return function_exists( 'qafala_pixel_whatsapp_link' )
                ? qafala_pixel_whatsapp_link( $message )
                : '#';
        }

        return 'https://wa.me/' . $number . '?text=' . rawurlencode( (string) $message );
    };

    /* Overview fields. */
    $package_code      = (string) $qf_get( 'package_code', '' );
    $package_status    = (string) $qf_get( 'package_status', '' );
    $travel_type       = (string) $qf_get( 'travel_type', '' );
    $package_year      = (string) $qf_get( 'package_year', '' );
    $provider_name     = (string) $qf_get( 'provider_name', '' );
    $organizer_name    = (string) $qf_get( 'organizer_name', '' );
    $enrollment_number = (string) $qf_get( 'enrollment_number', '' );
    $category          = (string) $qf_get( 'category', '' );
    $zone              = (string) $qf_get( 'zone', '' );
    $azizia_plan       = (string) $qf_get( 'azizia_plan', '' );
    $badge             = (string) $qf_get( 'badge', '' );
    $summary           = (string) $qf_get( 'subtitle', '' );
    $summary           = $summary ? $summary : get_the_excerpt();
    $price_note        = (string) $qf_get( 'price_note', esc_html__( 'Per person; subject to final confirmation.', 'qafala-pixel' ) );
    $tentative         = $qf_is_true( $qf_get( 'tentative', '' ) ) || 'tentative' === $package_status;
    $terms_note        = (string) $qf_get( 'terms_note', '' );
    $last_verified     = (string) $qf_get( 'last_verified', '' );

    $duration = (string) $qf_get( 'duration_display', '' );
    if ( ! $duration && function_exists( 'qafala_pixel_package_duration_display' ) ) {
        $duration = qafala_pixel_package_duration_display(
            array(
                'duration_display'  => '',
                'duration_min_days' => $qf_get( 'duration_min_days', '' ),
                'duration_max_days' => $qf_get( 'duration_max_days', '' ),
            )
        );
    }
    if ( ! $duration ) {
        $duration = (string) qafala_pixel_meta( $post_id, 'nights', '' );
    }

    /* Taxonomy information. */
    $types     = get_the_terms( $post_id, 'qafala_package_type' );
    $type_name = ( $types && ! is_wp_error( $types ) )
        ? $types[0]->name
        : ( $travel_type ? $travel_type : esc_html__( 'Pilgrimage', 'qafala-pixel' ) );
    $type_slug = ( $types && ! is_wp_error( $types ) ) ? $types[0]->slug : sanitize_title( $travel_type );

    /* Travel and airfare. */
    $arrival_date          = (string) $qf_get( 'arrival_saudi_date', qafala_pixel_meta( $post_id, 'departure_date', '' ) );
    $arrival_point         = (string) $qf_get( 'arrival_point', '' );
    $arrival_point_custom  = (string) $qf_get( 'arrival_point_custom', '' );
    $departure_date        = (string) $qf_get( 'departure_saudi_date', qafala_pixel_meta( $post_id, 'return_date', '' ) );
    $departure_point       = (string) $qf_get( 'departure_point', '' );
    $departure_point_custom = (string) $qf_get( 'departure_point_custom', '' );
    $departure_cities      = $qf_get( 'departure_cities', array() );
    $departure_cities      = is_array( $departure_cities ) ? $departure_cities : array();
    $departure_city_other  = (string) $qf_get( 'departure_city_other', qafala_pixel_meta( $post_id, 'departure_city', '' ) );
    $airfare_status        = (string) $qf_get( 'airfare_status', '' );
    $estimated_airfare     = (string) $qf_get( 'estimated_airfare', '' );
    $estimated_airfare_usd = (string) $qf_get( 'estimated_airfare_usd', '' );
    $estimated_airfare_gbp = (string) $qf_get( 'estimated_airfare_gbp', '' );
    $airfare_currency      = (string) $qf_get( 'airfare_currency', 'PKR' );
    $air_note              = (string) $qf_get( 'air_note', qafala_pixel_meta( $post_id, 'air_note', '' ) );

    $arrival_point_label = 'other' === $arrival_point && $arrival_point_custom
        ? $arrival_point_custom
        : $qf_option_label( 'arrival_point', $arrival_point );

    $departure_point_label = 'other' === $departure_point && $departure_point_custom
        ? $departure_point_custom
        : $qf_option_label( 'departure_point', $departure_point );

    $departure_city_labels = array();
    foreach ( $departure_cities as $departure_city ) {
        $departure_city_labels[] = $qf_option_label( 'departure_cities', $departure_city );
    }
    if ( $departure_city_other ) {
        $departure_city_labels[] = $departure_city_other;
    }
    $departure_city_labels = array_values( array_unique( array_filter( $departure_city_labels ) ) );

    /* Structured repeaters. */
    $stay_summaries   = $qf_get( 'stay_summaries', array() );
    $schedule_segments = $qf_get( 'schedule_segments', array() );
    $prices           = $qf_get( 'prices', array() );
    $optional_charges = $qf_get( 'optional_charges', array() );
    $feature_blocks   = $qf_get( 'feature_blocks', array() );
    $inclusion_keys   = $qf_get( 'inclusions', array() );
    $custom_inclusions = $qf_get( 'custom_inclusions', array() );
    $package_exclusions = $qf_get( 'package_exclusions', array() );
    $requirements     = $qf_get( 'requirements', array() );
    $payment_methods  = $qf_get( 'payment_methods', array() );
    $package_highlights = $qf_get( 'package_highlights', array() );
    $package_faqs     = $qf_get( 'package_faqs', array() );

    foreach (
        array(
            'stay_summaries',
            'schedule_segments',
            'prices',
            'optional_charges',
            'feature_blocks',
            'inclusion_keys',
            'custom_inclusions',
            'package_exclusions',
            'requirements',
            'payment_methods',
            'package_highlights',
            'package_faqs',
        ) as $array_variable
    ) {
        if ( ! is_array( ${$array_variable} ) ) {
            ${$array_variable} = array();
        }
    }

    /* Legacy fallback: schedule. */
    if ( ! $schedule_segments ) {
        $legacy_stay_rows = qafala_pixel_pipe_rows( qafala_pixel_meta( $post_id, 'stay', '' ), 7 );

        foreach ( $legacy_stay_rows as $row ) {
            $schedule_segments[] = array(
                'segment_label'      => isset( $row[0] ) ? $row[0] : '',
                'location'           => '',
                'custom_location'    => '',
                'segment_type'       => 'hotel',
                'start_date'         => '',
                'end_date'           => '',
                'hijri_start'        => '',
                'hijri_end'          => '',
                'duration_days'      => isset( $row[1] ) ? preg_replace( '/\D+/', '', $row[1] ) : '',
                'accommodation_name' => isset( $row[2] ) ? $row[2] : '',
                'similar_allowed'    => '0',
                'distance_value'     => '',
                'distance_unit'      => '',
                'distance_from'      => '',
                'meal_plan'          => '',
                'meal_details'       => isset( $row[6] ) ? $row[6] : '',
                'room_sharing'       => isset( $row[5] ) ? $row[5] : '',
                'notes'              => implode( ' · ', array_filter( array_slice( $row, 3, 2 ) ) ),
            );
        }
    }

    /* Legacy fallback: highlights. */
    if ( ! $package_highlights ) {
        foreach ( qafala_pixel_lines( qafala_pixel_meta( $post_id, 'highlights', '' ) ) as $item ) {
            $package_highlights[] = array( 'item' => $item );
        }
    }

    /* Legacy fallback: feature blocks. */
    if ( ! $feature_blocks ) {
        foreach ( qafala_pixel_lines( qafala_pixel_meta( $post_id, 'facilities', '' ) ) as $item ) {
            $parts            = array_map( 'trim', explode( ' - ', $item, 2 ) );
            $feature_blocks[] = array(
                'feature_type' => 'other',
                'title'        => $parts[0],
                'included'     => '1',
                'extra_cost'   => '',
                'currency'     => '',
                'cost_basis'   => '',
                'content'      => isset( $parts[1] ) ? $parts[1] : '',
            );
        }
    }

    /* Legacy fallback: inclusions and exclusions. */
    if ( ! $inclusion_keys && ! $custom_inclusions ) {
        foreach ( qafala_pixel_lines( qafala_pixel_meta( $post_id, 'included', '' ) ) as $item ) {
            $custom_inclusions[] = array( 'item' => $item, 'note' => '' );
        }
    }

    if ( ! $package_exclusions ) {
        foreach ( qafala_pixel_lines( qafala_pixel_meta( $post_id, 'excluded', '' ) ) as $item ) {
            $package_exclusions[] = array( 'item' => $item, 'note' => '' );
        }
    }

    /* Legacy fallback: optional charges. */
    if ( ! $optional_charges ) {
        foreach ( qafala_pixel_pipe_rows( qafala_pixel_meta( $post_id, 'upgrades', '' ), 3 ) as $row ) {
            $optional_charges[] = array(
                'charge_type' => 'room_upgrade',
                'title'       => $row[0],
                'occupancy'   => '',
                'amount'      => '',
                'currency'    => '',
                'basis'       => '',
                'display_amount' => $row[1],
                'note'        => $row[2],
            );
        }
    }

    /* Legacy fallback: documents. */
    if ( ! $requirements ) {
        foreach ( qafala_pixel_pipe_rows( qafala_pixel_meta( $post_id, 'documents', '' ), 3 ) as $row ) {
            $requirements[] = array(
                'requirement_type' => 'other',
                'label'            => $row[1],
                'mandatory'        => 0 === strcasecmp( $row[0], 'Required' ) ? '1' : '0',
                'valid_until'      => '',
                'details'          => $row[2],
            );
        }
    }

    /* Legacy fallback: FAQs. */
    if ( ! $package_faqs ) {
        foreach ( qafala_pixel_pipe_rows( qafala_pixel_meta( $post_id, 'faqs', '' ), 2 ) as $row ) {
            $package_faqs[] = array(
                'question' => $row[0],
                'answer'   => $row[1],
            );
        }
    }

    /* Build the public inclusion list. */
    $inclusion_items = array();
    foreach ( $inclusion_keys as $inclusion_key ) {
        $inclusion_items[] = array(
            'item' => $qf_option_label( 'inclusions', $inclusion_key ),
            'note' => '',
        );
    }
    foreach ( $custom_inclusions as $custom_inclusion ) {
        if ( ! empty( $custom_inclusion['item'] ) ) {
            $inclusion_items[] = array(
                'item' => (string) $custom_inclusion['item'],
                'note' => isset( $custom_inclusion['note'] ) ? (string) $custom_inclusion['note'] : '',
            );
        }
    }

    /* Price calculations. Currency values are entered manually in the package editor. */
    $primary_price = function_exists( 'qafala_pixel_package_primary_price' )
        ? qafala_pixel_package_primary_price( $prices )
        : ( $prices ? reset( $prices ) : array() );

    if ( ! $primary_price ) {
        $primary_price = qafala_pixel_package_primary_currency_row( $post_id );
    }

    $price = qafala_pixel_format_package_price( $primary_price );
    if ( ! $price ) {
        $price = (string) qafala_pixel_meta( $post_id, 'price', esc_html__( 'Request current quote', 'qafala-pixel' ) );
    }
    $price_markup = qafala_pixel_currency_price_markup(
        $primary_price,
        array( 'empty_label' => __( 'Request current quote', 'qafala-pixel' ) )
    );

    $airfare_price_row = array(
        'amount'      => $estimated_airfare,
        'amount_usd'  => $estimated_airfare_usd,
        'amount_gbp'  => $estimated_airfare_gbp,
        'currency'    => $airfare_currency,
    );
    $airfare_is_included = 'included' === $airfare_status;
    $airfare_label       = $qf_option_label( 'airfare_status', $airfare_status );

    /* Media and contact. */
    $brochure_image_id = absint( $qf_get( 'brochure_image_id', 0 ) );
    $brochure_pdf_id   = absint( $qf_get( 'brochure_pdf_id', 0 ) );
    $source_page       = absint( $qf_get( 'source_page', 0 ) );
    $brochure_pdf_url  = $brochure_pdf_id ? wp_get_attachment_url( $brochure_pdf_id ) : '';

    $contact_phone    = (string) qafala_pixel_get_option( 'phone', '' );
    $contact_whatsapp = (string) qafala_pixel_get_option( 'whatsapp', '' );
    $contact_email    = (string) qafala_pixel_get_option( 'email', '' );
    $office_address   = (string) qafala_pixel_get_option( 'address', '' );
    $cta_label        = (string) $qf_get( 'cta_label', esc_html__( 'Request package details', 'qafala-pixel' ) );
    $cta_url          = (string) $qf_get( 'cta_url', '' );

    $whatsapp_message = sprintf(
        /* translators: %s: package title. */
        __( 'Assalam o Alaikum, I would like current details for %s.', 'qafala-pixel' ),
        get_the_title()
    );
    $whatsapp_url = $qf_whatsapp_href( $contact_whatsapp, $whatsapp_message );


    /* Public overview values. */
    $overview_facts = array_filter(
        array(
            esc_html__( 'Package code', 'qafala-pixel' )       => $package_code,
            esc_html__( 'Status', 'qafala-pixel' )             => $qf_option_label( 'package_status', $package_status ),
            esc_html__( 'Travel type', 'qafala-pixel' )        => $travel_type ? $travel_type : $type_name,
            esc_html__( 'Package year', 'qafala-pixel' )       => $package_year,
            esc_html__( 'Provider', 'qafala-pixel' )           => $provider_name,
            esc_html__( 'Organizer', 'qafala-pixel' )          => $organizer_name,
            esc_html__( 'Enrollment number', 'qafala-pixel' )  => $enrollment_number,
            esc_html__( 'Category', 'qafala-pixel' )           => $category,
            esc_html__( 'Zone', 'qafala-pixel' )               => $zone,
            esc_html__( 'Azizia arrangement', 'qafala-pixel' ) => $qf_option_label( 'azizia_plan', $azizia_plan ),
            esc_html__( 'Duration', 'qafala-pixel' )           => $duration,
            esc_html__( 'Arrival in Saudi Arabia', 'qafala-pixel' ) => trim( implode( ' · ', array_filter( array( $qf_format_date( $arrival_date ), $arrival_point_label ) ) ) ),
            esc_html__( 'Departure from Saudi Arabia', 'qafala-pixel' ) => trim( implode( ' · ', array_filter( array( $qf_format_date( $departure_date ), $departure_point_label ) ) ) ),
            esc_html__( 'Departure cities', 'qafala-pixel' )   => implode( ', ', $departure_city_labels ),
            esc_html__( 'Airfare', 'qafala-pixel' )            => $airfare_label,
            esc_html__( 'Last verified', 'qafala-pixel' )      => $qf_format_date( $last_verified ),
        )
    );
    ?>

    <style id="qafala-structured-package-template-styles">
        .package-detail .package-facts-grid dt {
            margin: 0 0 5px;
            color: var(--color-gray);
            font-size: var(--text-xs);
            font-weight: 500;
        }
        .package-detail .package-facts-grid dd {
            margin: 0;
            color: var(--color-primary-deep);
            font-weight: 700;
            overflow-wrap: anywhere;
        }
        .package-summary-grid,
        .package-price-grid,
        .package-feature-grid,
        .package-resource-grid,
        .package-contact-grid {
            display: grid;
            gap: var(--space-4);
        }
        .package-summary-card,
        .package-price-card,
        .package-feature-card,
        .package-resource-card,
        .package-contact-card {
            padding: var(--space-5);
            border: 1px solid var(--color-gray-light);
            border-radius: var(--radius-sm);
            background: var(--color-gray-muted);
        }
        .package-summary-card h3,
        .package-price-card h3,
        .package-feature-card h3,
        .package-resource-card h3,
        .package-contact-card h3 {
            margin: 0 0 var(--space-2);
            color: var(--color-primary-deep);
            font-size: var(--text-base);
        }
        .package-summary-card p,
        .package-price-card p,
        .package-feature-card p,
        .package-resource-card p,
        .package-contact-card p {
            margin: var(--space-2) 0 0;
            color: var(--color-gray);
            font-size: var(--text-sm);
        }
        .package-price-card {
            position: relative;
            background: var(--color-white);
        }
        .package-price-card.is-primary {
            border-color: var(--color-gold);
            box-shadow: 0 8px 24px rgba(15, 61, 46, 0.08);
        }
        .package-price-card__amount {
            display: block;
            margin-top: var(--space-2);
            color: var(--color-primary-deep);
            font-size: var(--text-xl);
            font-weight: 800;
        }
        .package-price-card__meta,
        .package-schedule-meta,
        .package-feature-card__meta {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-2);
            margin-top: var(--space-3);
        }
        .package-schedule-details {
            display: grid;
            gap: 4px;
            margin: 0;
            color: var(--color-gray);
            font-size: var(--text-sm);
        }
        .package-schedule-details strong {
            color: var(--color-ink);
        }
        .package-feature-card {
            background: var(--color-white);
        }
        .package-feature-card__status {
            display: inline-flex;
            margin-bottom: var(--space-2);
        }
        .package-brochure-image {
            display: block;
            width: 100%;
            height: auto;
            border-radius: var(--radius-sm);
        }
        .package-contact-list {
            display: grid;
            gap: var(--space-3);
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .package-contact-list a {
            overflow-wrap: anywhere;
        }
        .package-section-subtitle {
            margin: var(--space-7) 0 var(--space-3);
            color: var(--color-primary-deep);
            font-size: var(--text-lg);
        }
        .package-empty-note {
            color: var(--color-gray);
            font-size: var(--text-sm);
        }
        input[type="checkbox"] {
    height: 17px;
    width: 17px;
}
        @media (min-width: 640px) {
            .package-summary-grid,
            .package-resource-grid,
            .package-contact-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 768px) {
            .package-price-grid,
            .package-feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1200px) {
            .package-price-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
    </style>

    <main id="primary" class="site-main package-detail">
        <header class="detail-hero">
            <div class="container">
                <nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'qafala-pixel' ); ?>">
                    <ol class="breadcrumb">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'qafala-pixel' ); ?></a></li>
                        <li class="breadcrumb__sep" aria-hidden="true">/</li>
                        <li><a href="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>"><?php esc_html_e( 'Packages', 'qafala-pixel' ); ?></a></li>
                        <?php if ( $type_slug ) : ?>
                            <li class="breadcrumb__sep" aria-hidden="true">/</li>
                            <li><a href="<?php echo esc_url( add_query_arg( 'package_type', $type_slug, get_post_type_archive_link( 'qafala_package' ) ) ); ?>"><?php echo esc_html( $type_name ); ?></a></li>
                        <?php endif; ?>
                        <li class="breadcrumb__sep" aria-hidden="true">/</li>
                        <li aria-current="page"><?php the_title(); ?></li>
                    </ol>
                </nav>

                <div class="detail-hero__badges">
                    <?php if ( $badge ) : ?>
                        <span class="chip chip--gold"><?php echo esc_html( $badge ); ?></span>
                    <?php endif; ?>

                    <?php if ( $package_code ) : ?>
                        <span class="chip chip--gold"><?php echo esc_html( $package_code ); ?></span>
                    <?php endif; ?>

                    <?php if ( $tentative && false === stripos( $badge, 'tentative' ) ) : ?>
                        <span class="chip chip--gold"><?php esc_html_e( 'Tentative', 'qafala-pixel' ); ?></span>
                    <?php elseif ( $package_status ) : ?>
                        <span class="chip chip--gold"><?php echo esc_html( $qf_option_label( 'package_status', $package_status ) ); ?></span>
                    <?php endif; ?>

                    <span class="chip detail-hero__category">
                        <?php echo esc_html( implode( ' · ', array_filter( array( $type_name, $category, $zone ) ) ) ); ?>
                    </span>
                </div>

                <h1 class="detail-hero__title"><?php the_title(); ?></h1>

                <?php if ( $summary ) : ?>
                    <p class="detail-hero__summary"><?php echo esc_html( $summary ); ?></p>
                <?php endif; ?>

                <div class="detail-hero__facts" aria-label="<?php esc_attr_e( 'Package key facts', 'qafala-pixel' ); ?>">
                    <?php if ( $duration ) : ?><span class="chip chip--gold"><?php echo esc_html( $duration ); ?></span><?php endif; ?>
                    <?php if ( $price ) : ?><span class="chip chip--gold"><?php echo $price_markup; ?></span><?php endif; ?>
                    <?php if ( $azizia_plan ) : ?><span class="chip chip--gold"><?php echo esc_html( $qf_option_label( 'azizia_plan', $azizia_plan ) ); ?></span><?php endif; ?>
                    <?php if ( $arrival_date ) : ?><span class="chip chip--gold"><?php printf( esc_html__( 'Arrival: %s', 'qafala-pixel' ), esc_html( $qf_format_date( $arrival_date ) ) ); ?></span><?php endif; ?>
                    <?php if ( $departure_date ) : ?><span class="chip chip--gold"><?php printf( esc_html__( 'Departure: %s', 'qafala-pixel' ), esc_html( $qf_format_date( $departure_date ) ) ); ?></span><?php endif; ?>
                    <?php if ( $airfare_status ) : ?>
                        <span class="chip <?php echo $airfare_is_included ? 'chip--primary' : 'chip--warning'; ?>">
                            <?php echo esc_html( $airfare_label ); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <figure class="detail-hero__image">
                    <?php
                    echo qafala_pixel_package_image_markup(
                        $post_id,
                        'qafala-package-hero',
                        'detail-hero__featured-image',
                        array(
                            'loading'       => 'eager',
                            'fetchpriority' => 'high',
                            'alt'           => sprintf(
                                /* translators: %s: package title. */
                                __( '%s package image', 'qafala-pixel' ),
                                get_the_title( $post_id )
                            ),
                        )
                    );
                    ?>
                </figure>
            </div>
        </header>

        <?php if ( $tentative || $terms_note ) : ?>
            <div class="container detail-notice-wrap">
                <div class="notice-banner" role="note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <p>
                        <strong><?php esc_html_e( 'Important:', 'qafala-pixel' ); ?></strong>
                        <?php
                        echo esc_html(
                            $terms_note
                                ? $terms_note
                                : __( 'This package is tentative. Dates, prices, hotels, transport and availability remain subject to final confirmation.', 'qafala-pixel' )
                        );
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ( $air_note ) : ?>
            <div class="container<?php echo ( $tentative || $terms_note ) ? '' : ' detail-notice-wrap'; ?>">
                <div class="notice-banner" role="note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <p>
                        <strong><?php esc_html_e( 'Air-ticket information:', 'qafala-pixel' ); ?></strong>
                        <?php echo esc_html( $air_note ); ?>
                        <a href="#inquiry"><?php esc_html_e( 'Ask for a current quote', 'qafala-pixel' ); ?> →</a>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <div class="container detail-layout">
            <article class="detail-main">
                <nav class="detail-nav" aria-label="<?php esc_attr_e( 'Package sections', 'qafala-pixel' ); ?>">
                    <a href="#overview" class="detail-nav__link is-active"><?php esc_html_e( 'Overview', 'qafala-pixel' ); ?></a>
                    <?php if ( $schedule_segments || $stay_summaries ) : ?><a href="#schedule" class="detail-nav__link"><?php esc_html_e( 'Schedule', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $prices || $optional_charges ) : ?><a href="#pricing" class="detail-nav__link"><?php esc_html_e( 'Pricing', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $feature_blocks ) : ?><a href="#features" class="detail-nav__link"><?php esc_html_e( 'Features', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $inclusion_items || $package_exclusions ) : ?><a href="#inclusions" class="detail-nav__link"><?php esc_html_e( 'Included', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $requirements || $payment_methods ) : ?><a href="#requirements" class="detail-nav__link"><?php esc_html_e( 'Requirements', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $brochure_image_id || $brochure_pdf_url || $contact_phone || $contact_email || $office_address ) : ?><a href="#resources" class="detail-nav__link"><?php esc_html_e( 'Brochure & contact', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $package_faqs ) : ?><a href="#faq" class="detail-nav__link"><?php esc_html_e( 'FAQ', 'qafala-pixel' ); ?></a><?php endif; ?>
                </nav>

                <section id="overview" class="detail-section">
                    <h2 class="detail-section__title"><?php esc_html_e( 'Package overview', 'qafala-pixel' ); ?></h2>

                    <div class="entry-content"><?php the_content(); ?></div>

                    <?php if ( $overview_facts ) : ?>
                        <dl class="key-facts package-facts-grid">
                            <?php foreach ( $overview_facts as $label => $value ) : ?>
                                <?php if ( '' === trim( (string) $value ) ) { continue; } ?>
                                <div>
                                    <dt><?php echo esc_html( $label ); ?></dt>
                                    <dd>
                                        <?php echo esc_html( $value ); ?>
                                        <?php if ( esc_html__( 'Airfare', 'qafala-pixel' ) === $label && qafala_pixel_currency_row_has_value( $airfare_price_row ) ) : ?>
                                            <span aria-hidden="true"> · </span><?php echo qafala_pixel_currency_price_markup( $airfare_price_row, array( 'empty_label' => __( 'Ask for airfare quote', 'qafala-pixel' ) ) ); ?>
                                        <?php endif; ?>
                                    </dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>

                    <?php if ( $package_highlights ) : ?>
                        <h3 class="package-section-subtitle"><?php esc_html_e( 'Highlights', 'qafala-pixel' ); ?></h3>
                        <div class="highlight-chips" aria-label="<?php esc_attr_e( 'Package highlights', 'qafala-pixel' ); ?>">
                            <?php foreach ( $package_highlights as $highlight ) : ?>
                                <?php if ( empty( $highlight['item'] ) ) { continue; } ?>
                                <span class="chip chip--primary"><?php echo esc_html( $highlight['item'] ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <?php if ( $schedule_segments || $stay_summaries ) : ?>
                    <section id="schedule" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'Stay and package schedule', 'qafala-pixel' ); ?></h2>

                        <?php if ( $stay_summaries ) : ?>
                            <div class="package-summary-grid">
                                <?php foreach ( $stay_summaries as $summary_row ) : ?>
                                    <?php
                                    $summary_label = isset( $summary_row['label'] ) ? trim( (string) $summary_row['label'] ) : '';
                                    $summary_location = isset( $summary_row['location'] ) ? (string) $summary_row['location'] : '';
                                    $summary_days = isset( $summary_row['total_days'] ) ? (string) $summary_row['total_days'] : '';
                                    $summary_meal = isset( $summary_row['meal_plan'] ) ? (string) $summary_row['meal_plan'] : '';
                                    $summary_note = isset( $summary_row['note'] ) ? trim( (string) $summary_row['note'] ) : '';

                                    if ( ! $summary_label && ! $summary_location && ! $summary_days && ! $summary_note ) {
                                        continue;
                                    }
                                    ?>
                                    <div class="package-summary-card">
                                        <h3><?php echo esc_html( $summary_label ? $summary_label : $qf_option_label( 'location', $summary_location ) ); ?></h3>
                                        <div class="package-price-card__meta">
                                            <?php if ( $summary_days ) : ?><span class="chip chip--gold"><?php echo esc_html( sprintf( _n( '%s day', '%s days', absint( $summary_days ), 'qafala-pixel' ), $summary_days ) ); ?></span><?php endif; ?>
                                            <?php if ( $summary_meal ) : ?><span class="chip chip--outline"><?php echo esc_html( $qf_option_label( 'meal_plan', $summary_meal ) ); ?></span><?php endif; ?>
                                        </div>
                                        <?php if ( $summary_note ) : ?><p><?php echo esc_html( $summary_note ); ?></p><?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $schedule_segments ) : ?>
                            <?php if ( $stay_summaries ) : ?><h3 class="package-section-subtitle"><?php esc_html_e( 'Detailed itinerary', 'qafala-pixel' ); ?></h3><?php endif; ?>
                            <ol class="stay-timeline">
                                <?php foreach ( $schedule_segments as $segment ) : ?>
                                    <?php
                                    $segment_label = isset( $segment['segment_label'] ) ? trim( (string) $segment['segment_label'] ) : '';
                                    $segment_location = isset( $segment['location'] ) ? (string) $segment['location'] : '';
                                    $segment_custom_location = isset( $segment['custom_location'] ) ? trim( (string) $segment['custom_location'] ) : '';
                                    $segment_location_label = 'other' === $segment_location && $segment_custom_location
                                        ? $segment_custom_location
                                        : $qf_option_label( 'location', $segment_location );
                                    $segment_start = isset( $segment['start_date'] ) ? $qf_format_date( $segment['start_date'] ) : '';
                                    $segment_end = isset( $segment['end_date'] ) ? $qf_format_date( $segment['end_date'] ) : '';
                                    $hijri_start = isset( $segment['hijri_start'] ) ? trim( (string) $segment['hijri_start'] ) : '';
                                    $hijri_end = isset( $segment['hijri_end'] ) ? trim( (string) $segment['hijri_end'] ) : '';
                                    $date_text = implode( ' - ', array_filter( array( $segment_start, $segment_end ) ) );
                                    $hijri_text = implode( ' - ', array_filter( array( $hijri_start, $hijri_end ) ) );
                                    $duration_days = isset( $segment['duration_days'] ) ? (string) $segment['duration_days'] : '';
                                    $accommodation = isset( $segment['accommodation_name'] ) ? trim( (string) $segment['accommodation_name'] ) : '';
                                    $similar_allowed = $qf_is_true( $segment['similar_allowed'] ?? '' );
                                    $distance = $qf_format_distance( $segment );
                                    $meal_plan = isset( $segment['meal_plan'] ) ? (string) $segment['meal_plan'] : '';
                                    $meal_details = isset( $segment['meal_details'] ) ? trim( (string) $segment['meal_details'] ) : '';
                                    $room_sharing = isset( $segment['room_sharing'] ) ? trim( (string) $segment['room_sharing'] ) : '';
                                    $segment_notes = isset( $segment['notes'] ) ? trim( (string) $segment['notes'] ) : '';

                                    if ( ! $segment_label && ! $segment_location_label && ! $accommodation && ! $segment_notes ) {
                                        continue;
                                    }
                                    ?>
                                    <li class="stay-timeline__item">
                                        <span class="stay-timeline__dates">
                                            <?php echo esc_html( $date_text ? $date_text : ( $hijri_text ? $hijri_text : $duration_days . ' days' ) ); ?>
                                        </span>
                                        <span class="stay-timeline__location">
                                            <?php echo esc_html( $segment_label ? $segment_label : $segment_location_label ); ?>
                                        </span>
                                        <div class="package-schedule-details">
                                            <?php if ( $segment_location_label && 0 !== strcasecmp( $segment_location_label, $segment_label ) ) : ?>
                                                <span><strong><?php esc_html_e( 'Location:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( $segment_location_label ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $date_text && $hijri_text ) : ?>
                                                <span><strong><?php esc_html_e( 'Hijri dates:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( $hijri_text ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $duration_days ) : ?>
                                                <span><strong><?php esc_html_e( 'Duration:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( sprintf( _n( '%s day', '%s days', absint( $duration_days ), 'qafala-pixel' ), $duration_days ) ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $accommodation ) : ?>
                                                <span><strong><?php esc_html_e( 'Accommodation:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( $accommodation . ( $similar_allowed ? ' / ' . __( 'or similar', 'qafala-pixel' ) : '' ) ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $distance ) : ?>
                                                <span><strong><?php esc_html_e( 'Distance:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( $distance ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $meal_plan || $meal_details ) : ?>
                                                <span><strong><?php esc_html_e( 'Meals:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( $meal_details ? $meal_details : $qf_option_label( 'meal_plan', $meal_plan ) ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $room_sharing ) : ?>
                                                <span><strong><?php esc_html_e( 'Sharing:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( $room_sharing ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $segment_notes ) : ?>
                                                <span><?php echo esc_html( $segment_notes ); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php if ( $prices || $optional_charges ) : ?>
                    <section id="pricing" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'Package pricing', 'qafala-pixel' ); ?></h2>

                        <?php if ( $prices ) : ?>
                            <div class="package-price-grid">
                                <?php foreach ( $prices as $price_row ) : ?>
                                    <?php
                                    $occupancy = isset( $price_row['occupancy'] ) ? (string) $price_row['occupancy'] : '';
                                    $occupancy_label = 'custom' === $occupancy && ! empty( $price_row['custom_label'] )
                                        ? (string) $price_row['custom_label']
                                        : $qf_option_label( 'occupancy', $occupancy );
                                    $amount = isset( $price_row['amount'] ) ? (string) $price_row['amount'] : '';
                                    $currency = isset( $price_row['currency'] ) ? (string) $price_row['currency'] : 'PKR';
                                    $scope = isset( $price_row['scope'] ) ? (string) $price_row['scope'] : '';
                                    $is_primary = $qf_is_true( $price_row['is_primary'] ?? '' );
                                    $per_person = $qf_is_true( $price_row['per_person'] ?? '' );
                                    $includes_airfare = $qf_is_true( $price_row['includes_airfare'] ?? '' );
                                    $row_note = isset( $price_row['note'] ) ? trim( (string) $price_row['note'] ) : '';

                                    if ( ! $occupancy_label && ! qafala_pixel_currency_row_has_value( $price_row ) ) {
                                        continue;
                                    }
                                    ?>
                                    <div class="package-price-card<?php echo $is_primary ? ' is-primary' : ''; ?>">
                                        <?php if ( $is_primary ) : ?><span class="chip chip--gold"><?php esc_html_e( 'Starting price', 'qafala-pixel' ); ?></span><?php endif; ?>
                                        <h3><?php echo esc_html( $occupancy_label ? $occupancy_label : __( 'Package price', 'qafala-pixel' ) ); ?></h3>
                                        <?php echo qafala_pixel_currency_price_markup( $price_row, array( 'class' => 'package-price-card__amount', 'empty_label' => __( 'Request quote', 'qafala-pixel' ) ) ); ?>
                                        <div class="package-price-card__meta">
                                            <?php if ( $scope ) : ?><span class="chip chip--outline"><?php echo esc_html( $qf_option_label( 'scope', $scope ) ); ?></span><?php endif; ?>
                                            <?php if ( $per_person ) : ?><span class="chip chip--outline"><?php esc_html_e( 'Per person', 'qafala-pixel' ); ?></span><?php endif; ?>
                                            <span class="chip <?php echo $includes_airfare ? 'chip--primary' : 'chip--warning'; ?>"><?php echo $includes_airfare ? esc_html__( 'Airfare included', 'qafala-pixel' ) : esc_html__( 'Airfare excluded', 'qafala-pixel' ); ?></span>
                                        </div>
                                        <?php if ( $row_note ) : ?><p><?php echo esc_html( $row_note ); ?></p><?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $price_note ) : ?><p class="package-empty-note"><?php echo esc_html( $price_note ); ?></p><?php endif; ?>

                        <?php if ( $optional_charges ) : ?>
                            <h3 class="package-section-subtitle"><?php esc_html_e( 'Optional charges and supplements', 'qafala-pixel' ); ?></h3>
                            <div class="upgrade-grid">
                                <?php foreach ( $optional_charges as $charge ) : ?>
                                    <?php
                                    $charge_title = isset( $charge['title'] ) ? trim( (string) $charge['title'] ) : '';
                                    $charge_basis = isset( $charge['basis'] ) ? (string) $charge['basis'] : '';
                                    $charge_note = isset( $charge['note'] ) ? trim( (string) $charge['note'] ) : '';
                                    $display_amount = isset( $charge['display_amount'] ) ? trim( (string) $charge['display_amount'] ) : '';
                                    $charge_has_price = qafala_pixel_currency_row_has_value( $charge );

                                    if ( ! $charge_title && ! $charge_has_price && ! $charge_note ) {
                                        continue;
                                    }

                                    if ( ! $display_amount && ! $charge_has_price ) {
                                        $display_amount = 'actual' === $charge_basis
                                            ? __( 'Actual cost', 'qafala-pixel' )
                                            : __( 'On request', 'qafala-pixel' );
                                    }
                                    ?>
                                    <div class="upgrade-card">
                                        <div>
                                            <strong><?php echo esc_html( $charge_title ); ?></strong>
                                            <?php if ( $charge_basis ) : ?><p><?php echo esc_html( $qf_option_label( 'basis', $charge_basis ) ); ?></p><?php endif; ?>
                                            <?php if ( $charge_note ) : ?><p><?php echo esc_html( $charge_note ); ?></p><?php endif; ?>
                                        </div>
                                        <span>
                                            <?php if ( $charge_has_price ) : ?>
                                                <?php echo qafala_pixel_currency_price_markup( $charge, array( 'empty_label' => __( 'Ask for quote', 'qafala-pixel' ) ) ); ?>
                                            <?php else : ?>
                                                <?php echo esc_html( $display_amount ); ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php if ( $feature_blocks ) : ?>
                    <section id="features" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'Package features and services', 'qafala-pixel' ); ?></h2>
                        <div class="package-feature-grid">
                            <?php foreach ( $feature_blocks as $feature ) : ?>
                                <?php
                                $feature_title = isset( $feature['title'] ) ? trim( (string) $feature['title'] ) : '';
                                $feature_type  = isset( $feature['feature_type'] ) ? (string) $feature['feature_type'] : '';
                                $feature_content = isset( $feature['content'] ) ? trim( (string) $feature['content'] ) : '';
                                $feature_included = $qf_is_true( $feature['included'] ?? '' );
                                $extra_cost = isset( $feature['extra_cost'] ) ? (string) $feature['extra_cost'] : '';
                                $cost_basis = isset( $feature['cost_basis'] ) ? (string) $feature['cost_basis'] : '';
                                $feature_has_cost = qafala_pixel_currency_row_has_value( $feature, 'extra_cost', 'extra_cost_usd', 'extra_cost_gbp' );

                                if ( ! $feature_title && ! $feature_content ) {
                                    continue;
                                }
                                ?>
                                <article class="package-feature-card">
                                    <span class="package-feature-card__status chip <?php echo $feature_included ? 'chip--primary' : 'chip--warning'; ?>">
                                        <?php echo $feature_included ? esc_html__( 'Included', 'qafala-pixel' ) : esc_html__( 'Additional cost', 'qafala-pixel' ); ?>
                                    </span>
                                    <h3><?php echo esc_html( $feature_title ? $feature_title : $qf_option_label( 'feature_type', $feature_type ) ); ?></h3>
                                    <?php if ( $feature_content ) : ?><p><?php echo nl2br( esc_html( $feature_content ) ); ?></p><?php endif; ?>
                                    <?php if ( $feature_has_cost || $cost_basis ) : ?>
                                        <div class="package-feature-card__meta">
                                            <?php if ( $feature_has_cost ) : ?><span class="chip chip--gold"><?php echo qafala_pixel_currency_price_markup( $feature, array( 'amount_key' => 'extra_cost', 'usd_key' => 'extra_cost_usd', 'gbp_key' => 'extra_cost_gbp', 'empty_label' => __( 'Ask for cost', 'qafala-pixel' ) ) ); ?></span><?php endif; ?>
                                            <?php if ( $cost_basis ) : ?><span class="chip chip--outline"><?php echo esc_html( $qf_option_label( 'cost_basis', $cost_basis ) ); ?></span><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if ( $inclusion_items || $package_exclusions ) : ?>
                    <section id="inclusions" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'What is included', 'qafala-pixel' ); ?></h2>
                        <div class="inclusion-grid">
                            <?php if ( $inclusion_items ) : ?>
                                <div>
                                    <h3><?php esc_html_e( 'Included', 'qafala-pixel' ); ?></h3>
                                    <ul class="checklist checklist--included">
                                        <?php foreach ( $inclusion_items as $item ) : ?>
                                            <?php if ( empty( $item['item'] ) ) { continue; } ?>
                                            <li class="checklist__item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                                <span>
                                                    <?php echo esc_html( $item['item'] ); ?>
                                                    <?php if ( ! empty( $item['note'] ) ) : ?><small> — <?php echo esc_html( $item['note'] ); ?></small><?php endif; ?>
                                                </span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <?php if ( $package_exclusions ) : ?>
                                <div id="exclusions">
                                    <h3><?php esc_html_e( 'Not included', 'qafala-pixel' ); ?></h3>
                                    <ul class="checklist checklist--excluded">
                                        <?php foreach ( $package_exclusions as $item ) : ?>
                                            <?php if ( empty( $item['item'] ) ) { continue; } ?>
                                            <li class="checklist__item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                                                <span>
                                                    <?php echo esc_html( $item['item'] ); ?>
                                                    <?php if ( ! empty( $item['note'] ) ) : ?><small> — <?php echo esc_html( $item['note'] ); ?></small><?php endif; ?>
                                                </span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if ( $requirements || $payment_methods ) : ?>
                    <section id="requirements" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'Documents and booking requirements', 'qafala-pixel' ); ?></h2>

                        <?php if ( $requirements ) : ?>
                            <ul class="document-list">
                                <?php foreach ( $requirements as $requirement ) : ?>
                                    <?php
                                    $requirement_label = isset( $requirement['label'] ) ? trim( (string) $requirement['label'] ) : '';
                                    $mandatory = $qf_is_true( $requirement['mandatory'] ?? '' );
                                    $valid_until = isset( $requirement['valid_until'] ) ? trim( (string) $requirement['valid_until'] ) : '';
                                    $requirement_details = isset( $requirement['details'] ) ? trim( (string) $requirement['details'] ) : '';

                                    if ( ! $requirement_label && ! $requirement_details ) {
                                        continue;
                                    }
                                    ?>
                                    <li>
                                        <span class="chip chip--outline"><?php echo $mandatory ? esc_html__( 'Required', 'qafala-pixel' ) : esc_html__( 'Optional', 'qafala-pixel' ); ?></span>
                                        <div>
                                            <strong><?php echo esc_html( $requirement_label ); ?></strong>
                                            <?php if ( $valid_until ) : ?><p><?php echo esc_html( $valid_until ); ?></p><?php endif; ?>
                                            <?php if ( $requirement_details ) : ?><p><?php echo esc_html( $requirement_details ); ?></p><?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <?php if ( $payment_methods ) : ?>
                            <h3 class="package-section-subtitle"><?php esc_html_e( 'Accepted payment methods', 'qafala-pixel' ); ?></h3>
                            <div class="highlight-chips">
                                <?php foreach ( $payment_methods as $payment_method ) : ?>
                                    <span class="chip chip--primary"><?php echo esc_html( $qf_option_label( 'payment_methods', $payment_method ) ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php if ( $brochure_image_id || $brochure_pdf_url || $contact_phone || $contact_email || $office_address ) : ?>
                    <section id="resources" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'Brochure and package contact', 'qafala-pixel' ); ?></h2>

                        <?php if ( $brochure_image_id || $brochure_pdf_url ) : ?>
                            <div class="package-resource-grid">
                                <?php if ( $brochure_image_id && wp_attachment_is_image( $brochure_image_id ) ) : ?>
                                    <div class="package-resource-card">
                                        <h3><?php esc_html_e( 'Package poster', 'qafala-pixel' ); ?></h3>
                                        <?php
                                        echo wp_get_attachment_image(
                                            $brochure_image_id,
                                            'large',
                                            false,
                                            array(
                                                'class'   => 'package-brochure-image',
                                                'loading' => 'lazy',
                                                'alt'     => get_the_title(),
                                            )
                                        );
                                        ?>
                                        <?php if ( $source_page ) : ?><p><?php printf( esc_html__( 'Source brochure page: %d', 'qafala-pixel' ), $source_page ); ?></p><?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ( $brochure_pdf_url ) : ?>
                                    <div class="package-resource-card">
                                        <h3><?php esc_html_e( 'Package brochure', 'qafala-pixel' ); ?></h3>
                                        <p><?php esc_html_e( 'Open the original package brochure for the supplier layout and reference details.', 'qafala-pixel' ); ?></p>
                                        <a class="btn btn--primary" href="<?php echo esc_url( $brochure_pdf_url ); ?>" target="_blank" rel="noopener">
                                            <?php esc_html_e( 'View brochure PDF', 'qafala-pixel' ); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $contact_phone || $contact_whatsapp || $contact_email || $office_address ) : ?>
                            <h3 class="package-section-subtitle"><?php esc_html_e( 'Package contact details', 'qafala-pixel' ); ?></h3>
                            <div class="package-contact-grid">
                                <div class="package-contact-card">
                                    <h3><?php esc_html_e( 'Contact', 'qafala-pixel' ); ?></h3>
                                    <ul class="package-contact-list">
                                        <?php if ( $contact_phone ) : ?><li><strong><?php esc_html_e( 'Phone:', 'qafala-pixel' ); ?></strong> <a href="<?php echo esc_url( $qf_phone_href( $contact_phone ) ); ?>"><?php echo esc_html( $contact_phone ); ?></a></li><?php endif; ?>
                                        <?php if ( $contact_whatsapp ) : ?><li><strong><?php esc_html_e( 'WhatsApp:', 'qafala-pixel' ); ?></strong> <a href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $contact_whatsapp ); ?></a></li><?php endif; ?>
                                        <?php if ( $contact_email ) : ?><li><strong><?php esc_html_e( 'Email:', 'qafala-pixel' ); ?></strong> <a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>"><?php echo esc_html( antispambot( $contact_email ) ); ?></a></li><?php endif; ?>
                                    </ul>
                                </div>

                                <?php if ( $office_address ) : ?>
                                    <div class="package-contact-card">
                                        <h3><?php esc_html_e( 'Office address', 'qafala-pixel' ); ?></h3>
                                        <p><?php echo nl2br( esc_html( $office_address ) ); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php if ( $package_faqs ) : ?>
                    <section id="faq" class="detail-section">
                        <h2 class="detail-section__title"><?php esc_html_e( 'Package FAQ', 'qafala-pixel' ); ?></h2>
                        <ul class="faq-list">
                            <?php $faq_visible_index = 0; ?>
                            <?php foreach ( $package_faqs as $faq_row ) : ?>
                                <?php
                                $question = isset( $faq_row['question'] ) ? trim( (string) $faq_row['question'] ) : '';
                                $answer   = isset( $faq_row['answer'] ) ? trim( (string) $faq_row['answer'] ) : '';
                                if ( ! $question || ! $answer ) {
                                    continue;
                                }
                                $faq_open = 0 === $faq_visible_index;
                                $faq_visible_index++;
                                ?>
                                <li class="faq-item<?php echo $faq_open ? ' is-open' : ''; ?>">
                                    <button class="faq-item__question" type="button" aria-expanded="<?php echo $faq_open ? 'true' : 'false'; ?>">
                                        <?php echo esc_html( $question ); ?>
                                        <span class="faq-item__icon" aria-hidden="true">+</span>
                                    </button>
                                    <div class="faq-item__answer"><p><?php echo nl2br( esc_html( $answer ) ); ?></p></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php
                $related_args = array(
                    'post_type'      => 'qafala_package',
                    'posts_per_page' => 2,
                    'post__not_in'   => array( $post_id ),
                    'post_status'    => 'publish',
                    'orderby'        => 'menu_order date',
                    'order'          => 'ASC',
                );

                if ( $type_slug ) {
                    $related_args['tax_query'] = array(
                        array(
                            'taxonomy' => 'qafala_package_type',
                            'field'    => 'slug',
                            'terms'    => $type_slug,
                        ),
                    );
                }

                $related = new WP_Query( $related_args );
                ?>

                <?php if ( $related->have_posts() ) : ?>
                    <section class="detail-section related-packages" aria-labelledby="related-title">
                        <h2 id="related-title" class="detail-section__title"><?php esc_html_e( 'Related packages', 'qafala-pixel' ); ?></h2>
                        <div class="package-grid">
                            <?php
                            while ( $related->have_posts() ) :
                                $related->the_post();
                                get_template_part( 'template-parts/package-card' );
                            endwhile;
                            ?>
                        </div>
                    </section>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
            </article>

            <aside class="detail-sidebar" id="inquiry">
                <div class="inquiry-card">
                    <div class="inquiry-card__header">
                        <h2 class="inquiry-card__title"><?php echo esc_html( $cta_label ); ?></h2>
                        <div class="inquiry-card__price"><?php echo $price_markup; ?></div>
                        <p class="inquiry-card__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $package_code, $duration, $type_name ) ) ) ); ?></p>
                        <?php if ( $price_note ) : ?><p class="inquiry-card__price-note"><?php echo esc_html( $price_note ); ?></p><?php endif; ?>
                    </div>

                    <?php if ( $cta_url ) : ?>
                        <a class="btn btn--primary btn--block" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
                    <?php endif; ?>

                    <?php
                    echo qafala_pixel_render_lead_form(
                        array(
                            'title'       => '',
                            'text'        => '',
                            'package_id'  => $post_id,
                            'button_text' => $cta_label,
                            'compact'     => true,
                        )
                    );
                    ?>

                    <?php if ( $contact_whatsapp ) : ?>
                        <a class="btn btn--whatsapp btn--block inquiry-whatsapp" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener">
                            <?php esc_html_e( 'Ask on WhatsApp', 'qafala-pixel' ); ?>
                        </a>
                    <?php endif; ?>

                   

                    <?php if ( $brochure_pdf_url ) : ?>
                        <a class="btn btn--outline btn--block inquiry-whatsapp" href="<?php echo esc_url( $brochure_pdf_url ); ?>" target="_blank" rel="noopener">
                            <?php esc_html_e( 'View package brochure', 'qafala-pixel' ); ?>
                        </a>
                    <?php endif; ?>

                    <p class="inquiry-card__note"><?php esc_html_e( 'Package details and availability are confirmed before booking.', 'qafala-pixel' ); ?></p>
                </div>
            </aside>
        </div>
    </main>

    <div class="sticky-cta" role="complementary" aria-label="<?php esc_attr_e( 'Package quick actions', 'qafala-pixel' ); ?>">
        <div class="sticky-cta__info">
            <div class="sticky-cta__price"><?php echo $price_markup; ?></div>
            <div class="sticky-cta__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $package_code, $duration, $type_name ) ) ) ); ?></div>
        </div>
        <div class="sticky-cta__actions">
            <?php if ( $contact_whatsapp ) : ?><a class="btn btn--whatsapp btn--sm" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'qafala-pixel' ); ?></a><?php endif; ?>
            <a class="btn btn--primary btn--sm" href="<?php echo esc_url( $cta_url ? $cta_url : '#inquiry' ); ?>"><?php echo esc_html( $cta_label ? $cta_label : __( 'Enquire', 'qafala-pixel' ) ); ?></a>
        </div>
    </div>

<?php endwhile; ?>

<?php get_footer(); ?>