<?php
/**
 * Conservative native SEO fallbacks, structured data and virtual robots.txt.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Do not duplicate metadata managed by an established SEO plugin.
 */
function qafala_pixel_seo_plugin_active() {
    $active = defined( 'WPSEO_VERSION' )
        || defined( 'RANK_MATH_VERSION' )
        || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' )
        || defined( 'THE_SEO_FRAMEWORK_VERSION' )
        || function_exists( 'YoastSEO' )
        || function_exists( 'aioseo' )
        || class_exists( 'WPSEO_Options' )
        || class_exists( 'RankMath\\Helper' );

    return (bool) apply_filters( 'qafala_pixel_seo_plugin_active', $active );
}

function qafala_pixel_current_description() {
    $description = '';
    $object_id   = get_queried_object_id();

    if ( is_front_page() ) {
        $description = qafala_pixel_get_option( 'hero_text', '' );
    } elseif ( is_singular( 'qafala_package' ) ) {
        $description = get_the_excerpt( $object_id );
        if ( ! $description ) {
            $description = get_post_field( 'post_content', $object_id );
        }
    } elseif ( is_singular() ) {
        $description = get_post_field( 'post_excerpt', $object_id );
        if ( ! $description ) {
            $description = get_post_field( 'post_content', $object_id );
        }
    } elseif ( is_post_type_archive( 'qafala_package' ) ) {
        $description = 'Compare Qafala-e-Hijaz Hajj and Umrah packages by price, duration, hotel category, departure city and current availability.';
    } elseif ( is_tax() || is_category() || is_tag() ) {
        $description = term_description();
    }

    if ( ! $description ) {
        $description = get_bloginfo( 'description' );
    }
    return qafala_pixel_excerpt( $description, 30 );
}

function qafala_pixel_current_url() {
    if ( is_front_page() ) {
        return home_url( '/' );
    }
    if ( is_singular() ) {
        return get_permalink( get_queried_object_id() );
    }
    if ( is_post_type_archive( 'qafala_package' ) ) {
        return qafala_pixel_packages_url();
    }
    if ( is_search() ) {
        return get_search_link();
    }
    if ( is_tax() || is_category() || is_tag() ) {
        $url = get_term_link( get_queried_object() );
        return is_wp_error( $url ) ? home_url( '/' ) : $url;
    }
    return home_url( '/' );
}

function qafala_pixel_current_image() {
    $object_id = get_queried_object_id();
    if ( $object_id && has_post_thumbnail( $object_id ) ) {
        return get_the_post_thumbnail_url( $object_id, 'full' );
    }
    return '';
}

function qafala_pixel_meta_description() {
    if ( is_admin() || is_feed() || qafala_pixel_seo_plugin_active() ) {
        return;
    }
    $description = qafala_pixel_current_description();
    if ( $description ) {
        echo "\n<meta name=\"description\" content=\"" . esc_attr( $description ) . "\">\n";
    }
}
add_action( 'wp_head', 'qafala_pixel_meta_description', 1 );

function qafala_pixel_open_graph() {
    if ( is_admin() || is_feed() || qafala_pixel_seo_plugin_active() ) {
        return;
    }

    $title       = wp_get_document_title();
    $description = qafala_pixel_current_description();
    $url         = qafala_pixel_current_url();
    $image       = qafala_pixel_current_image();
    $type        = is_singular( 'qafala_package' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );
    $locale      = str_replace( '-', '_', get_locale() );

    echo "\n<meta property=\"og:type\" content=\"" . esc_attr( $type ) . "\">";
    echo "\n<meta property=\"og:title\" content=\"" . esc_attr( $title ) . "\">";
    if ( $description ) {
        echo "\n<meta property=\"og:description\" content=\"" . esc_attr( $description ) . "\">";
    }
    echo "\n<meta property=\"og:url\" content=\"" . esc_url( $url ) . "\">";
    echo "\n<meta property=\"og:site_name\" content=\"" . esc_attr( get_bloginfo( 'name' ) ) . "\">";
    echo "\n<meta property=\"og:locale\" content=\"" . esc_attr( $locale ) . "\">";
    if ( $image ) {
        echo "\n<meta property=\"og:image\" content=\"" . esc_url( $image ) . "\">";
        echo "\n<meta property=\"og:image:alt\" content=\"" . esc_attr( is_singular() ? get_the_title( get_queried_object_id() ) : get_bloginfo( 'name' ) ) . "\">";
    }
    echo "\n<meta name=\"twitter:card\" content=\"" . esc_attr( $image ? 'summary_large_image' : 'summary' ) . "\">";
    echo "\n<meta name=\"twitter:title\" content=\"" . esc_attr( $title ) . "\">";
    if ( $description ) {
        echo "\n<meta name=\"twitter:description\" content=\"" . esc_attr( $description ) . "\">";
    }
    if ( $image ) {
        echo "\n<meta name=\"twitter:image\" content=\"" . esc_url( $image ) . "\">";
    }
    echo "\n";
}
add_action( 'wp_head', 'qafala_pixel_open_graph', 20 );

function qafala_pixel_breadcrumb_schema() {
    if ( is_front_page() ) {
        return array();
    }
    $items = array(
        array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
    );

    if ( is_post_type_archive( 'qafala_package' ) ) {
        $items[] = array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Packages', 'item' => qafala_pixel_packages_url() );
    } elseif ( is_singular( 'qafala_package' ) ) {
        $post_id = get_queried_object_id();
        $items[] = array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Packages', 'item' => qafala_pixel_packages_url() );
        $types   = wp_get_post_terms( $post_id, 'qafala_package_type' );
        if ( ! is_wp_error( $types ) && ! empty( $types[0] ) ) {
            $items[] = array(
                '@type'    => 'ListItem',
                'position' => 3,
                'name'     => $types[0]->name,
                'item'     => add_query_arg( 'package_type', $types[0]->slug, qafala_pixel_packages_url() ),
            );
        }
        $items[] = array( '@type' => 'ListItem', 'position' => count( $items ) + 1, 'name' => get_the_title( $post_id ), 'item' => get_permalink( $post_id ) );
    } elseif ( is_singular() ) {
        $items[] = array( '@type' => 'ListItem', 'position' => 2, 'name' => get_the_title( get_queried_object_id() ), 'item' => get_permalink( get_queried_object_id() ) );
    } else {
        return array();
    }

    return array(
        '@type'           => 'BreadcrumbList',
        '@id'             => qafala_pixel_current_url() . '#breadcrumb',
        'itemListElement' => $items,
    );
}

function qafala_pixel_schema() {
    if ( is_admin() || is_feed() || qafala_pixel_seo_plugin_active() ) {
        return;
    }

    $home       = trailingslashit( home_url( '/' ) );
    $agency_id  = $home . '#travel-agency';
    $website_id = $home . '#website';
    $graph      = array();
    $agency     = array(
        '@type'       => array( 'TravelAgency', 'Organization' ),
        '@id'         => $agency_id,
        'name'        => get_bloginfo( 'name' ),
        'url'         => $home,
        'telephone'   => qafala_pixel_get_option( 'phone', '' ),
        'email'       => qafala_pixel_get_option( 'email', '' ),
        'description' => qafala_pixel_get_option( 'footer_text', '' ),
        'areaServed'  => array( '@type' => 'Country', 'name' => 'Pakistan' ),
        'address'     => array( '@type' => 'PostalAddress', 'streetAddress' => qafala_pixel_get_option( 'address', '' ), 'addressCountry' => 'PK' ),
    );
    $social_links = function_exists( 'qafala_pixel_social_links' ) ? qafala_pixel_social_links() : array();
    if ( $social_links ) {
        $agency['sameAs'] = array_values( wp_list_pluck( $social_links, 'url' ) );
    }

    $logo = qafala_pixel_logo_url();
    if ( $logo ) {
        $agency['logo'] = array( '@type' => 'ImageObject', 'url' => $logo );
        $agency['image'] = $logo;
    }
    $graph[] = $agency;

    if ( is_front_page() ) {
        $graph[] = array(
            '@type'           => 'WebSite',
            '@id'             => $website_id,
            'url'             => $home,
            'name'            => get_bloginfo( 'name' ),
            'description'     => qafala_pixel_current_description(),
            'publisher'       => array( '@id' => $agency_id ),
            'potentialAction' => array(
                '@type'       => 'SearchAction',
                'target'      => array( '@type' => 'EntryPoint', 'urlTemplate' => qafala_pixel_packages_url() . '?s={search_term_string}' ),
                'query-input' => 'required name=search_term_string',
            ),
        );
    }

    if ( is_singular( 'qafala_package' ) ) {
        $post_id = get_queried_object_id();
        $product = array(
            '@type'       => 'Product',
            '@id'         => get_permalink( $post_id ) . '#package',
            'name'        => get_the_title( $post_id ),
            'description' => qafala_pixel_current_description(),
            'url'         => get_permalink( $post_id ),
            'sku'         => 'QF-' . $post_id,
            'brand'       => array( '@id' => $agency_id ),
        );
        $image = qafala_pixel_package_image( $post_id );
        if ( $image ) {
            $product['image'] = array( $image );
        }
        $types = wp_get_post_terms( $post_id, 'qafala_package_type', array( 'fields' => 'names' ) );
        if ( ! is_wp_error( $types ) && $types ) {
            $product['category'] = implode( ', ', $types );
        }
        $price = (float) qafala_pixel_meta( $post_id, 'price_number', 0 );
        if ( $price > 0 ) {
            $offer = array(
                '@type'         => 'Offer',
                'url'           => get_permalink( $post_id ),
                'priceCurrency' => 'PKR',
                'price'         => (string) $price,
                'seller'        => array( '@id' => $agency_id ),
            );
            if ( '1' === (string) qafala_pixel_meta( $post_id, 'tentative', '0' ) ) {
                $offer['availability'] = 'https://schema.org/PreOrder';
            }
            $product['offers'] = $offer;
        }
        $graph[] = $product;

        $faq_rows = qafala_pixel_pipe_rows( qafala_pixel_meta( $post_id, 'faqs', '' ), 2 );
        $questions = array();
        foreach ( $faq_rows as $row ) {
            if ( $row[0] && $row[1] ) {
                $questions[] = array( '@type' => 'Question', 'name' => $row[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $row[1] ) );
            }
        }
        if ( $questions ) {
            $graph[] = array( '@type' => 'FAQPage', '@id' => get_permalink( $post_id ) . '#faq', 'mainEntity' => $questions );
        }
    } elseif ( is_post_type_archive( 'qafala_package' ) ) {
        global $wp_query;
        $items = array();
        if ( ! empty( $wp_query->posts ) ) {
            foreach ( $wp_query->posts as $position => $post ) {
                $items[] = array( '@type' => 'ListItem', 'position' => $position + 1, 'url' => get_permalink( $post ), 'name' => get_the_title( $post ) );
            }
        }
        if ( $items ) {
            $graph[] = array( '@type' => 'ItemList', '@id' => qafala_pixel_packages_url() . '#packages', 'name' => 'Hajj and Umrah Packages', 'itemListElement' => $items );
        }
    } elseif ( is_singular() ) {
        $graph[] = array(
            '@type'       => 'WebPage',
            '@id'         => get_permalink( get_queried_object_id() ) . '#webpage',
            'url'         => get_permalink( get_queried_object_id() ),
            'name'        => get_the_title( get_queried_object_id() ),
            'description' => qafala_pixel_current_description(),
            'isPartOf'    => array( '@id' => $website_id ),
        );
    }

    $breadcrumb = qafala_pixel_breadcrumb_schema();
    if ( $breadcrumb ) {
        $graph[] = $breadcrumb;
    }

    $schema = array( '@context' => 'https://schema.org', '@graph' => $graph );
    echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
}
add_action( 'wp_head', 'qafala_pixel_schema', 30 );

function qafala_pixel_robots( $output, $public ) {
    if ( ! $public || qafala_pixel_seo_plugin_active() ) {
        return $output;
    }

    $output = trim( str_replace( "\r\n", "\n", (string) $output ) );
    if ( false === stripos( $output, 'User-agent:' ) ) {
        $output .= ( $output ? "\n" : '' ) . 'User-agent: *';
    }
    if ( false === stripos( $output, 'Disallow: /wp-admin/' ) ) {
        $output .= "\nDisallow: /wp-admin/";
    }
    if ( false === stripos( $output, 'Allow: /wp-admin/admin-ajax.php' ) ) {
        $output .= "\nAllow: /wp-admin/admin-ajax.php";
    }
    $sitemap = home_url( '/wp-sitemap.xml' );
    if ( false === stripos( $output, 'Sitemap:' ) ) {
        $output .= "\n\nSitemap: " . $sitemap;
    }
    return trim( $output ) . "\n";
}
add_filter( 'robots_txt', 'qafala_pixel_robots', 20, 2 );
