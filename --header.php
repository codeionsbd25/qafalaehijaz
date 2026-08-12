<?php
/**
 * Site header.
 *
 * @package QafalaPixel
 */

$qafala_archive_url = get_post_type_archive_link( 'qafala_package' );
if ( ! $qafala_archive_url ) {
    $qafala_archive_url = home_url( '/packages/' );
}

$qafala_notice     = qafala_pixel_get_option( 'notice_text', 'Hajj registrations and Umrah bookings are open.' );
$qafala_notice_cta = qafala_pixel_get_option( 'notice_cta', 'View packages' );
$qafala_phone      = qafala_pixel_get_option( 'phone', '' );
$qafala_logo_id    = get_theme_mod( 'custom_logo' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( $qafala_notice ) : ?>
<div class="qf-alert" role="region" aria-label="<?php esc_attr_e( 'Important notice', 'qafala-pixel' ); ?>" data-qf-alert>
    <div class="qf-container qf-alert-inner">
        <span class="qf-alert-dot" aria-hidden="true"></span>
        <p>
            <strong><?php echo esc_html( $qafala_notice ); ?></strong>
            <span class="qf-alert-separator" aria-hidden="true">·</span>
            <a href="<?php echo esc_url( $qafala_archive_url ); ?>"><?php echo esc_html( $qafala_notice_cta ); ?> <span aria-hidden="true">→</span></a>
            <span class="qf-alert-separator" aria-hidden="true">·</span>
            <?php if ( $qafala_phone ) : ?><a href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a><?php endif; ?>
        </p>
        <button class="qf-alert-close" type="button" aria-label="<?php esc_attr_e( 'Dismiss notice', 'qafala-pixel' ); ?>" data-qf-alert-close>
            <span aria-hidden="true">×</span>
        </button>
    </div>
</div>
<?php endif; ?>

<header class="qf-header" data-qf-header>
    <div class="qf-container qf-header-inner">
        <a class="qf-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'Qafala-e-Hijaz home', 'qafala-pixel' ); ?>">
            <span class="qf-logo">
                <?php if ( $qafala_logo_id ) : ?>
                    <?php echo wp_get_attachment_image( $qafala_logo_id, 'full', false, array( 'class' => 'qf-logo-image' ) ); ?>
                <?php else : ?>
                    <span class="qf-logo-fallback" aria-hidden="true"><span></span></span>
                <?php endif; ?>
            </span>
            <span class="qf-brand-text">
                <strong><?php bloginfo( 'name' ); ?></strong>
                <small><?php esc_html_e( 'Hajj · Umrah · Since 2006', 'qafala-pixel' ); ?></small>
            </span>
        </a>

        <nav class="qf-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'qafala-pixel' ); ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => 'qafala_pixel_menu_fallback',
                    'menu_class'     => 'qf-menu',
                    'depth'          => 2,
                )
            );
            ?>
        </nav>

        <div class="qf-head-actions">
            <?php if ( $qafala_phone ) : ?><a class="qf-header-phone" href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a><?php endif; ?>
            <a class="qf-btn qf-btn-outline qf-btn-sm qf-header-callback" href="<?php echo esc_url( home_url( '/contact/#lead' ) ); ?>"><?php esc_html_e( 'Request Callback', 'qafala-pixel' ); ?></a>
            <a class="qf-btn qf-btn-green qf-btn-sm qf-header-find" href="<?php echo esc_url( $qafala_archive_url ); ?>"><?php esc_html_e( 'Find Package', 'qafala-pixel' ); ?></a>
            <button class="qf-menu-toggle" type="button" aria-expanded="false" aria-controls="qf-mobile-menu" data-qf-menu-open>
                <span class="qf-sr-only"><?php esc_html_e( 'Open navigation menu', 'qafala-pixel' ); ?></span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
        </div>
    </div>
</header>

<nav id="qf-mobile-menu" class="qf-mobile-menu" aria-label="<?php esc_attr_e( 'Mobile navigation', 'qafala-pixel' ); ?>" data-qf-mobile-menu hidden>
    <div class="qf-mobile-menu-head">
        <span class="qf-mobile-menu-title"><?php bloginfo( 'name' ); ?></span>
        <button class="qf-mobile-menu-close" type="button" aria-label="<?php esc_attr_e( 'Close navigation menu', 'qafala-pixel' ); ?>" data-qf-menu-close>
            <span aria-hidden="true">×</span>
        </button>
    </div>
    <?php
    wp_nav_menu(
        array(
            'theme_location' => 'primary',
            'container'      => false,
            'fallback_cb'    => 'qafala_pixel_menu_fallback',
            'menu_class'     => 'qf-mobile-list',
            'depth'          => 2,
        )
    );
    ?>
    <div class="qf-mobile-actions">
        <?php if ( $qafala_phone ) : ?><a class="qf-btn qf-btn-outline qf-btn-full" href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a><?php endif; ?>
        <a class="qf-btn qf-btn-green qf-btn-full" href="<?php echo esc_url( $qafala_archive_url ); ?>"><?php esc_html_e( 'Find a Package', 'qafala-pixel' ); ?></a>
        <?php if ( qafala_pixel_get_option( 'whatsapp', '' ) ) : ?><a class="qf-btn qf-btn-whatsapp qf-btn-full" href="<?php echo esc_url( qafala_pixel_whatsapp_link( 'Assalam o Alaikum, I want information about Hajj or Umrah packages.' ) ); ?>"><?php esc_html_e( 'WhatsApp an Advisor', 'qafala-pixel' ); ?></a><?php endif; ?>
    </div>
</nav>
