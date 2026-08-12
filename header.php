<?php
/**
 * Site header.
 *
 * Paste this file into your active theme as header.php.
 *
 * @package QafalaPixel
 */

$qf_custom_logo_id = get_theme_mod( 'custom_logo' );

/**
 * Safely read a Qafala theme option when the helper exists.
 */
$qf_header_option = static function ( $key, $default = '' ) {
    if ( function_exists( 'qafala_pixel_get_option' ) ) {
        $value = qafala_pixel_get_option( $key, $default );

        return '' !== $value && null !== $value ? $value : $default;
    }

    return $default;
};

/**
 * Build a site URL from a relative path.
 */
$qf_header_url = static function ( $path = '/' ) {
    return home_url( '/' . ltrim( $path, '/' ) );
};

$qf_home_url            = home_url( '/' );
$qf_packages_url        = $qf_header_url( 'packages/' );
$qf_about_url           = $qf_header_url( 'about/' );
$qf_company_profile_url = $qf_header_url( 'company-profile/' );
$qf_why_choose_url      = $qf_about_url . '#why-choose-us';
$qf_hajj_url            = $qf_header_url( 'hajj-packages/' );
$qf_hajj_guide_url      = $qf_header_url( 'hajj-guide/' );
$qf_umrah_url           = $qf_header_url( 'umrah-packages/' );
$qf_umrah_guide_url     = $qf_header_url( 'umrah-guide/' );
$qf_services_url        = $qf_header_url( 'services/' );
$qf_contact_url         = $qf_header_url( 'contact/' );

$qf_social_links = function_exists( 'qafala_pixel_social_links' ) ? qafala_pixel_social_links() : array();

/**
 * Determine the current request path for active navigation states.
 */
$qf_request_path = '/';

if ( isset( $_SERVER['REQUEST_URI'] ) ) {
    $qf_parsed_path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );

    if ( is_string( $qf_parsed_path ) && '' !== $qf_parsed_path ) {
        $qf_request_path = '/' . ltrim( $qf_parsed_path, '/' );
    }
}

$qf_request_path = '/' === $qf_request_path ? '/' : trailingslashit( $qf_request_path );

$qf_path_is_active = static function ( $paths, $allow_children = false ) use ( $qf_request_path ) {
    foreach ( (array) $paths as $path ) {
        $normalized_path = '/' . trim( (string) $path, '/' );
        $normalized_path = '/' === $normalized_path ? '/' : trailingslashit( $normalized_path );

        if ( $qf_request_path === $normalized_path ) {
            return true;
        }

        if (
            $allow_children &&
            '/' !== $normalized_path &&
            0 === strpos( $qf_request_path, $normalized_path )
        ) {
            return true;
        }
    }

    return false;
};

$qf_home_active     = is_front_page() || '/' === $qf_request_path;
$qf_packages_active = $qf_path_is_active( '/packages/', true ) || is_post_type_archive( 'qafala_package' ) || is_singular( 'qafala_package' );
$qf_about_active    = $qf_path_is_active( array( '/about/', '/company-profile/' ), true );
$qf_company_active  = $qf_path_is_active( '/company-profile/', true );
$qf_hajj_active     = $qf_path_is_active( array( '/hajj/', '/hajj-packages/', '/hajj-guide/' ), true );
$qf_hajj_pack_active = $qf_path_is_active( '/hajj-packages/', true );
$qf_hajj_guide_active = $qf_path_is_active( '/hajj-guide/', true );
$qf_umrah_active      = $qf_path_is_active( array( '/umrah/', '/umrah-packages/', '/umrah-guide/' ), true );
$qf_umrah_pack_active = $qf_path_is_active( '/umrah-packages/', true );
$qf_umrah_guide_active = $qf_path_is_active( '/umrah-guide/', true );
$qf_services_active = $qf_path_is_active( '/services/', true );
$qf_contact_active  = $qf_path_is_active( '/contact/', true );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400&display=swap" rel="stylesheet">

    <style id="qafala-custom-header-styles">
        :root {
            --qe-white: #ffffff;
            --qe-text: #222222;
            --qe-green: #29a80a;
            --qe-toggle-green: #39b309;
            --qe-orange: #fd661e;
            --qe-dropdown-hover: #030100;
            --qe-header-z: 1000;
        }

        .qe-header,
        .qe-header *,
        .qe-header *::before,
        .qe-header *::after {
            box-sizing: border-box;
        }

        .qe-header button,
        .qe-header a {
            -webkit-tap-highlight-color: transparent;
        }

        .qe-header button {
            font: inherit;
        }

        .qe-header {
            position: relative;
            z-index: var(--qe-header-z);
            width: 100%;
            margin: 0;
            padding: 30px;
            overflow: visible;
            background: var(--qe-white);
        }

        @media (min-width: 1025px) {
            .qe-header {
                position: sticky;
                top: 0;
            }

            body.admin-bar .qe-header {
                top: 32px;
            }
        }

        .qe-header__inner {
            position: relative;
            display: grid;
            grid-template-columns: 20% 60% 19.666%;
            align-items: center;
            width: 100%;
            min-height: 20px;
            margin: 0;
            padding: 0;
        }

        .qe-header__logo-column,
        .qe-header__nav-column,
        .qe-header__actions-column {
            min-width: 0;
            margin: 0;
            padding: 0;
        }

        .qe-header__logo-column {
            position: relative;
            align-self: stretch;
        }

        .qe-header__logo {
            position: absolute;
            z-index: 9;
            top: -30px;
            left: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 160px;
            height: 150px;
            overflow: hidden;
            background: var(--qe-white);
            border-radius: 0 0 50px 50px;
            text-decoration: none;
            transform: scale(1);
            transform-origin: center;
            transition: transform 0.3s ease;
        }

        .qe-header__logo:hover,
        .qe-header__logo:focus-visible {
            transform: scale(0.9);
        }

        .qe-header__logo img,
        .qe-header__logo .custom-logo {
            display: block;
            width: 150px;
            max-width: 150px;
            height: 150px;
            object-fit: contain;
        }

        .qe-header__logo-fallback {
            display: none;
            width: 130px;
            color: var(--qe-green);
            text-align: center;
            line-height: 1.15;
        }

        .qe-header__logo-fallback strong,
        .qe-header__logo-fallback small {
            display: block;
        }

        .qe-header__logo-fallback strong {
            font-family: Georgia, serif;
            font-size: 18px;
        }

        .qe-header__logo-fallback small {
            margin-top: 5px;
            color: var(--qe-text);
            font-size: 9px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .qe-header__logo.has-image-error img {
            display: none;
        }

        .qe-header__logo.has-image-error .qe-header__logo-fallback {
            display: block;
        }

        .qe-header__nav-column {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qe-nav {
            width: 100%;
        }

        .qe-nav__list,
        .qe-submenu {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .qe-nav__list {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .qe-nav__item {
            position: relative;
            display: flex;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .qe-nav__item + .qe-nav__item::before {
            content: "";
            position: absolute;
            top: 50%;
            left: -2px;
            width: 4px;
            height: 4px;
            background: var(--qe-toggle-green);
            border-radius: 50%;
            transform: translateY(-50%);
        }

        .qe-nav__link {
            display: block;
            padding: 0 25px;
            color: var(--qe-text);
            font-family: "Montserrat", Arial, Helvetica, sans-serif;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.45;
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .qe-nav__link:hover,
        .qe-nav__link:focus-visible,
        .qe-nav__item.is-active > .qe-nav__link,
        .qe-nav__item.current-menu-ancestor > .qe-nav__link {
            color: var(--qe-green);
        }

        .qe-submenu-toggle {
            display: none;
        }

        .qe-submenu {
            position: absolute;
            z-index: 50;
            top: calc(100% + 30px);
            left: 25px;
            min-width: 220px;
            visibility: hidden;
            opacity: 0;
            background: var(--qe-green);
            transform: translateY(8px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
        }

        .qe-submenu::before {
            content: "";
            position: absolute;
            right: 0;
            bottom: 100%;
            left: 0;
            height: 30px;
        }

        .qe-submenu li {
            margin: 0;
            padding: 0;
        }

        .qe-submenu a {
            display: block;
            padding: 15px 20px;
            color: var(--qe-white);
            font-family: "Montserrat", Arial, Helvetica, sans-serif;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.35;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .qe-submenu a:hover,
        .qe-submenu a:focus-visible {
            color: var(--qe-white);
            background: var(--qe-dropdown-hover);
        }

        .qe-nav__item--has-children:hover > .qe-submenu,
        .qe-nav__item--has-children:focus-within > .qe-submenu {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
        }

        .qe-header__actions-column {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .qe-socials {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 25px;
        }

        .qe-socials a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            color: var(--qe-green);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .qe-socials a:hover,
        .qe-socials a:focus-visible {
            color: var(--qe-orange);
        }

        .qe-socials svg {
            display: block;
            width: 20px;
            height: 20px;
            fill: currentColor;
        }

        .qe-popup-trigger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: auto;
            height: auto;
            margin: 0;
            padding: 5px 0 0 25px;
            color: var(--qe-green);
            background: transparent;
            border: 0;
            cursor: pointer;
        }

        .qe-popup-trigger svg {
            display: block;
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            transform: scale(1);
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .qe-popup-trigger:hover,
        .qe-popup-trigger:focus-visible {
            color: var(--qe-orange);
        }

        .qe-popup-trigger:hover svg,
        .qe-popup-trigger:focus-visible svg {
            transform: scale(1.12);
        }

        .qe-mobile-toggle {
            display: none;
        }

        @media (max-width: 1024px) {
            .qe-header {
                position: relative;
                padding: 20px 30px;
            }

            .qe-header__inner {
                grid-template-columns: 80% 20%;
                min-height: 40px;
            }

            .qe-header__actions-column {
                display: none;
            }

            .qe-header__logo {
                top: -20px;
                width: 160px;
                height: 98px;
            }

            .qe-header__logo img,
            .qe-header__logo .custom-logo {
                width: 150px;
                max-width: 150px;
                height: 98px;
            }

            .qe-header__nav-column {
                justify-content: flex-end;
            }

            .qe-mobile-toggle {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                width: 34px;
                height: 34px;
                margin: 0;
                padding: 7px;
                color: var(--qe-white);
                background: var(--qe-toggle-green);
                border: 0;
                border-radius: 0;
                cursor: pointer;
            }

            .qe-mobile-toggle span {
                display: block;
                width: 20px;
                height: 2px;
                background: currentColor;
                transition: transform 0.22s ease, opacity 0.22s ease;
            }

            .qe-mobile-toggle[aria-expanded="true"] span:nth-child(1) {
                transform: translateY(6px) rotate(45deg);
            }

            .qe-mobile-toggle[aria-expanded="true"] span:nth-child(2) {
                opacity: 0;
            }

            .qe-mobile-toggle[aria-expanded="true"] span:nth-child(3) {
                transform: translateY(-6px) rotate(-45deg);
            }

            .qe-nav {
                position: absolute;
                z-index: 100;
                top: calc(100% + 30px);
                right: -30px;
                display: none;
                width: 100vw;
                max-height: calc(100vh - 100px);
                overflow-y: auto;
                background: var(--qe-green);
            }

            .qe-nav.is-open {
                display: block;
            }

            .qe-nav__list {
                display: block;
                width: 100%;
            }

            .qe-nav__item {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 44px;
                width: 100%;
            }

            .qe-nav__item + .qe-nav__item::before {
                display: none;
            }

            .qe-nav__link {
                grid-column: 1 / -1;
                grid-row: 1;
                width: 100%;
                padding: 11px 14px;
                color: var(--qe-white);
                font-size: 14px;
                line-height: 1.35;
            }

            .qe-nav__item--has-children > .qe-nav__link {
                grid-column: 1;
            }

            .qe-nav__link:hover,
            .qe-nav__link:focus-visible,
            .qe-nav__item.is-active > .qe-nav__link,
            .qe-nav__item.current-menu-ancestor > .qe-nav__link {
                color: var(--qe-white);
                background: var(--qe-dropdown-hover);
            }

            .qe-submenu-toggle {
                grid-column: 2;
                grid-row: 1;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 44px;
                height: 100%;
                margin: 0;
                padding: 0;
                color: var(--qe-white);
                background: transparent;
                border: 0;
                cursor: pointer;
            }

            .qe-submenu-toggle svg {
                width: 18px;
                height: 18px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
                transition: transform 0.2s ease;
            }

            .qe-submenu-toggle[aria-expanded="true"] svg {
                transform: rotate(180deg);
            }

            .qe-submenu {
                position: static;
                grid-column: 1 / -1;
                display: none;
                min-width: 0;
                visibility: visible;
                opacity: 1;
                background: var(--qe-green);
                transform: none;
                transition: none;
            }

            .qe-submenu::before {
                display: none;
            }

            .qe-submenu.is-open {
                display: block;
            }

            .qe-submenu a {
                padding: 11px 14px 11px 28px;
                font-size: 14px;
            }
        }

        @media (max-width: 767px) {
            .qe-header {
                padding: 20px 15px;
            }

            .qe-nav {
                right: -15px;
            }

            .qe-header__logo {
                width: 150px;
            }
        }
    </style>

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="qe-header" id="site-header" data-qafala-custom-header>
    <div class="qe-header__inner">
        <div class="qe-header__logo-column">
            <a
                class="qe-header__logo"
                href="<?php echo esc_url( $qf_home_url ); ?>"
                rel="home"
                aria-label="<?php echo esc_attr( sprintf( __( '%s home', 'qafala-pixel' ), get_bloginfo( 'name' ) ) ); ?>"
            >
                <?php if ( $qf_custom_logo_id ) : ?>
                    <?php
                    echo wp_get_attachment_image(
                        $qf_custom_logo_id,
                        'full',
                        false,
                        array(
                            'class'         => 'custom-logo',
                            'alt'           => get_bloginfo( 'name' ),
                            'loading'       => 'eager',
                            'fetchpriority' => 'high',
                            'decoding'      => 'async',
                        )
                    );
                    ?>
                <?php else : ?>
                    <img
                        src="<?php echo esc_url( 'https://qafalaehijaz.com/wp-content/uploads/2023/04/removedbackground.png' ); ?>"
                        alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
                        width="150"
                        height="150"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                <?php endif; ?>

                <span class="qe-header__logo-fallback" aria-hidden="true">
                    <strong><?php bloginfo( 'name' ); ?></strong>
                    <small><?php esc_html_e( 'Hajj & Umrah Services', 'qafala-pixel' ); ?></small>
                </span>
            </a>
        </div>

        <div class="qe-header__nav-column">
            <button
                class="qe-mobile-toggle"
                type="button"
                aria-controls="primary-navigation"
                aria-expanded="false"
                aria-label="<?php esc_attr_e( 'Open navigation menu', 'qafala-pixel' ); ?>"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="qe-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'qafala-pixel' ); ?>">
                <ul class="qe-nav__list">
                    <li class="qe-nav__item<?php echo $qf_home_active ? ' is-active' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_home_url ); ?>"<?php echo $qf_home_active ? ' aria-current="page"' : ''; ?>>
                            <?php esc_html_e( 'Home', 'qafala-pixel' ); ?>
                        </a>
                    </li>

                    <li class="qe-nav__item<?php echo $qf_packages_active ? ' is-active' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_packages_url ); ?>"<?php echo $qf_packages_active ? ' aria-current="page"' : ''; ?>>
                            <?php esc_html_e( 'Packages', 'qafala-pixel' ); ?>
                        </a>
                    </li>

                    <li class="qe-nav__item qe-nav__item--has-children<?php echo $qf_about_active ? ' is-active current-menu-ancestor' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_about_url ); ?>">
                            <?php esc_html_e( 'About Us', 'qafala-pixel' ); ?>
                        </a>
                        <button
                            class="qe-submenu-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-label="<?php esc_attr_e( 'Open About Us submenu', 'qafala-pixel' ); ?>"
                        >
                            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5.5 7.5 4.5 4.5 4.5-4.5"/></svg>
                        </button>
                        <ul class="qe-submenu">
                            <li class="<?php echo $qf_company_active ? 'is-active' : ''; ?>">
                                <a href="<?php echo esc_url( $qf_company_profile_url ); ?>"<?php echo $qf_company_active ? ' aria-current="page"' : ''; ?>>
                                    <?php esc_html_e( 'Company Profile', 'qafala-pixel' ); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( $qf_why_choose_url ); ?>">
                                    <?php esc_html_e( 'Why Choose Us', 'qafala-pixel' ); ?>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="qe-nav__item qe-nav__item--has-children<?php echo $qf_hajj_active ? ' is-active current-menu-ancestor' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_hajj_url ); ?>">
                            <?php esc_html_e( 'Hajj', 'qafala-pixel' ); ?>
                        </a>
                        <button
                            class="qe-submenu-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-label="<?php esc_attr_e( 'Open Hajj submenu', 'qafala-pixel' ); ?>"
                        >
                            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5.5 7.5 4.5 4.5 4.5-4.5"/></svg>
                        </button>
                        <ul class="qe-submenu">
                            <li class="<?php echo $qf_hajj_pack_active ? 'is-active' : ''; ?>">
                                <a href="<?php echo esc_url( $qf_hajj_url ); ?>"<?php echo $qf_hajj_pack_active ? ' aria-current="page"' : ''; ?>>
                                    <?php esc_html_e( 'Hajj Packages', 'qafala-pixel' ); ?>
                                </a>
                            </li>
                            <!-- <li class="<?php // echo $qf_hajj_guide_active ? 'is-active' : ''; ?>">
                                <a href="<?php // echo esc_url( $qf_hajj_guide_url ); ?>"<?php // echo $qf_hajj_guide_active ? ' aria-current="page"' : ''; ?>>
                                    <?php // esc_html_e( 'Hajj Guide', 'qafala-pixel' ); ?>
                                </a>
                            </li> -->
                        </ul>
                    </li>

                    <li class="qe-nav__item qe-nav__item--has-children<?php echo $qf_umrah_active ? ' is-active current-menu-ancestor' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_umrah_url ); ?>">
                            <?php esc_html_e( 'Umrah', 'qafala-pixel' ); ?>
                        </a>
                        <button
                            class="qe-submenu-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-label="<?php esc_attr_e( 'Open Umrah submenu', 'qafala-pixel' ); ?>"
                        >
                            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5.5 7.5 4.5 4.5 4.5-4.5"/></svg>
                        </button>
                        <ul class="qe-submenu">
                            <li class="<?php echo $qf_umrah_pack_active ? 'is-active' : ''; ?>">
                                <a href="<?php echo esc_url( $qf_umrah_url ); ?>"<?php echo $qf_umrah_pack_active ? ' aria-current="page"' : ''; ?>>
                                    <?php esc_html_e( 'Umrah Packages', 'qafala-pixel' ); ?>
                                </a>
                            </li>
                            <!-- <li class="<?php // echo $qf_umrah_guide_active ? 'is-active' : ''; ?>">
                                <a href="<?php // echo esc_url( $qf_umrah_guide_url ); ?>"<?php //echo $qf_umrah_guide_active ? ' aria-current="page"' : ''; ?>>
                                    <?php // esc_html_e( 'Umrah Guide', 'qafala-pixel' ); ?>
                                </a>
                            </li> -->
                        </ul>
                    </li>

                    <li class="qe-nav__item<?php echo $qf_services_active ? ' is-active' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_services_url ); ?>"<?php echo $qf_services_active ? ' aria-current="page"' : ''; ?>>
                            <?php esc_html_e( 'Services', 'qafala-pixel' ); ?>
                        </a>
                    </li>

                    <li class="qe-nav__item<?php echo $qf_contact_active ? ' is-active' : ''; ?>">
                        <a class="qe-nav__link" href="<?php echo esc_url( $qf_contact_url ); ?>"<?php echo $qf_contact_active ? ' aria-current="page"' : ''; ?>>
                            <?php esc_html_e( 'Contact Us', 'qafala-pixel' ); ?>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="qe-header__actions-column">
            <?php if ( $qf_social_links ) : ?>
                <div class="qe-socials" aria-label="<?php esc_attr_e( 'Social media links', 'qafala-pixel' ); ?>">
                    <?php if ( ! empty( $qf_social_links['facebook'] ) ) : ?>
                        <a href="<?php echo esc_url( $qf_social_links['facebook']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'qafala-pixel' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.8l.42-3.1H13.5V7.92c0-.9.25-1.51 1.57-1.51h1.78V3.64a23.7 23.7 0 0 0-2.58-.14c-2.55 0-4.3 1.56-4.3 4.42V9.9H7.08V13h2.89v8h3.53Z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ( ! empty( $qf_social_links['instagram'] ) ) : ?>
                        <a href="<?php echo esc_url( $qf_social_links['instagram']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'qafala-pixel' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2Zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9Zm9.75 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ( ! empty( $qf_social_links['twitter'] ) ) : ?>
                        <a href="<?php echo esc_url( $qf_social_links['twitter']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'X / Twitter', 'qafala-pixel' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 3H22l-6.77 7.74L23.2 21h-6.24l-4.89-6.39L6.48 21H3.36l7.25-8.29L2.96 3H9.36l4.42 5.84L18.9 3Zm-1.1 16.2h1.73L8.42 4.7H6.57L17.8 19.2Z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ( ! empty( $qf_social_links['youtube'] ) ) : ?>
                        <a href="<?php echo esc_url( $qf_social_links['youtube']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'YouTube', 'qafala-pixel' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.13C19.55 3.57 12 3.57 12 3.57s-7.55 0-9.4.5A3 3 0 0 0 .5 6.2 31.1 31.1 0 0 0 0 12a31.1 31.1 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.13c1.85.5 9.4.5 9.4.5s7.55 0 9.4-.5a3 3 0 0 0 2.1-2.13A31.1 31.1 0 0 0 24 12a31.1 31.1 0 0 0-.5-5.8ZM9.6 15.62V8.38L15.86 12 9.6 15.62Z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ( ! empty( $qf_social_links['linkedin'] ) ) : ?>
                        <a href="<?php echo esc_url( $qf_social_links['linkedin']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'qafala-pixel' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.3 7.8H1.7V22h3.6V7.8ZM3.5 2A2.1 2.1 0 1 0 3.5 6.2 2.1 2.1 0 0 0 3.5 2ZM22 13.8c0-4.3-2.3-6.3-5.4-6.3a4.7 4.7 0 0 0-4.2 2.3h-.1v-2H8.9V22h3.6v-7c0-1.8.4-3.6 2.7-3.6s2.3 2.1 2.3 3.7V22H22v-8.2Z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ( ! empty( $qf_social_links['tiktok'] ) ) : ?>
                        <a href="<?php echo esc_url( $qf_social_links['tiktok']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'TikTok', 'qafala-pixel' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 2h3.2c.3 2 1.5 3.6 3.3 4.5v3.3a9.2 9.2 0 0 1-3.3-1v6.6a6.6 6.6 0 1 1-5.7-6.5v3.4a3.3 3.3 0 1 0 2.5 3.1V2Z"/></svg>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <button
                class="qe-popup-trigger"
                type="button"
                aria-label="<?php esc_attr_e( 'Open additional menu', 'qafala-pixel' ); ?>"
                data-elementor-popup-id="4600"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<?php echo qafala_pixel_currency_switcher(); ?>

<script id="qafala-custom-header-script">
(function () {
    'use strict';

    function initialiseQafalaHeader() {
        var header = document.querySelector('[data-qafala-custom-header]');

        if (!header || header.dataset.qafalaInitialised === 'true') {
            return;
        }

        header.dataset.qafalaInitialised = 'true';

        var logoLink = header.querySelector('.qe-header__logo');
        var logoImage = logoLink ? logoLink.querySelector('img') : null;
        var mobileToggle = header.querySelector('.qe-mobile-toggle');
        var navigation = header.querySelector('.qe-nav');
        var submenuToggles = header.querySelectorAll('.qe-submenu-toggle');
        var popupTrigger = header.querySelector('.qe-popup-trigger');
        var desktopMedia = window.matchMedia('(min-width: 1025px)');

        if (logoImage && logoLink) {
            logoImage.addEventListener('error', function () {
                logoLink.classList.add('has-image-error');
            });
        }

        function closeSubmenus(exceptButton) {
            submenuToggles.forEach(function (button) {
                if (button === exceptButton) {
                    return;
                }

                button.setAttribute('aria-expanded', 'false');

                var menuItem = button.closest('.qe-nav__item');
                var submenu = menuItem ? menuItem.querySelector('.qe-submenu') : null;

                if (submenu) {
                    submenu.classList.remove('is-open');
                }
            });
        }

        function closeMobileMenu() {
            if (mobileToggle) {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileToggle.setAttribute('aria-label', '<?php echo esc_js( __( 'Open navigation menu', 'qafala-pixel' ) ); ?>');
            }

            if (navigation) {
                navigation.classList.remove('is-open');
            }

            closeSubmenus();
        }

        if (mobileToggle && navigation) {
            mobileToggle.addEventListener('click', function () {
                var willOpen = mobileToggle.getAttribute('aria-expanded') !== 'true';

                mobileToggle.setAttribute('aria-expanded', String(willOpen));
                mobileToggle.setAttribute(
                    'aria-label',
                    willOpen
                        ? '<?php echo esc_js( __( 'Close navigation menu', 'qafala-pixel' ) ); ?>'
                        : '<?php echo esc_js( __( 'Open navigation menu', 'qafala-pixel' ) ); ?>'
                );

                navigation.classList.toggle('is-open', willOpen);

                if (!willOpen) {
                    closeSubmenus();
                }
            });
        }

        submenuToggles.forEach(function (button) {
            button.addEventListener('click', function () {
                var menuItem = button.closest('.qe-nav__item');
                var submenu = menuItem ? menuItem.querySelector('.qe-submenu') : null;
                var willOpen = button.getAttribute('aria-expanded') !== 'true';

                closeSubmenus(button);
                button.setAttribute('aria-expanded', String(willOpen));

                if (submenu) {
                    submenu.classList.toggle('is-open', willOpen);
                }
            });
        });

        header.querySelectorAll('.qe-nav a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (!desktopMedia.matches) {
                    closeMobileMenu();
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });

        document.addEventListener('click', function (event) {
            if (desktopMedia.matches || header.contains(event.target)) {
                return;
            }

            closeMobileMenu();
        });

        if (typeof desktopMedia.addEventListener === 'function') {
            desktopMedia.addEventListener('change', function (event) {
                if (event.matches) {
                    closeMobileMenu();
                }
            });
        } else if (typeof desktopMedia.addListener === 'function') {
            desktopMedia.addListener(function (event) {
                if (event.matches) {
                    closeMobileMenu();
                }
            });
        }

        if (popupTrigger) {
            popupTrigger.addEventListener('click', function () {
                var popupId = parseInt(popupTrigger.getAttribute('data-elementor-popup-id') || '4600', 10);
                var popupModule = window.elementorProFrontend &&
                    window.elementorProFrontend.modules &&
                    window.elementorProFrontend.modules.popup;

                if (popupModule && typeof popupModule.showPopup === 'function') {
                    popupModule.showPopup({ id: popupId });
                    return;
                }

                document.dispatchEvent(
                    new CustomEvent('qafala:open-popup', {
                        detail: {
                            popupId: popupId
                        }
                    })
                );
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialiseQafalaHeader);
    } else {
        initialiseQafalaHeader();
    }
}());
</script>