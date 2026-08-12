<?php
/**
 * Template Name: Company Profile
 * Template Post Type: page
 *
 * This file also loads automatically when the page slug is company-profile
 * if it is saved as page-company-profile.php in the active theme root.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

/*
 * --------------------------------------------------------------------------
 * LOCAL IMAGE REFERENCES
 * --------------------------------------------------------------------------
 * These defaults are bundled with the theme. Replace them through this map if needed.
 * Recommended sizes:
 * Hero: 1800 x 1100px
 * Story: 1200 x 900px
 * Destinations: 1200 x 900px
 */
$qf_company_images = array(
    'hero'         => qafala_pixel_theme_image_url( 'hero-company' ),
    'hero_mobile'  => qafala_pixel_asset( 'images/qafala/hero-company-mobile.webp' ),
    'story'        => qafala_pixel_theme_image_url( 'company-story' ),
    'destinations' => qafala_pixel_theme_image_url( 'company-destinations' ),
);

$qf_get_option = static function ( $key, $default = '' ) {
    if ( function_exists( 'qafala_pixel_get_option' ) ) {
        $value = qafala_pixel_get_option( $key, $default );

        return '' !== $value && null !== $value ? $value : $default;
    }

    return $default;
};

$qf_phone    = $qf_get_option( 'phone', '' );
$qf_email    = $qf_get_option( 'email', '' );
$qf_address  = $qf_get_option( 'address', '' );
$qf_whatsapp = $qf_get_option( 'whatsapp', '' );

$qf_packages_url = get_post_type_archive_link( 'qafala_package' );
if ( ! $qf_packages_url ) {
    $qf_packages_url = home_url( '/packages/' );
}

$qf_contact_url = home_url( '/contact/' );

$qf_phone_href = function_exists( 'qafala_pixel_phone_href' ) ? qafala_pixel_phone_href() : '#';

$qf_whatsapp_message = __( 'Assalam o Alaikum, I would like to learn more about Qafala-e-Hijaz and its pilgrimage services.', 'qafala-pixel' );
$qf_whatsapp_url     = function_exists( 'qafala_pixel_whatsapp_link' )
    ? qafala_pixel_whatsapp_link( $qf_whatsapp_message )
    : 'https://wa.me/' . preg_replace( '/\D+/', '', (string) $qf_whatsapp ) . '?text=' . rawurlencode( $qf_whatsapp_message );
?>

<style id="qafala-company-profile-styles">
    .qf-company-page {
        overflow: hidden;
        background: #fff;
    }

    .qf-company-page *,
    .qf-company-page *::before,
    .qf-company-page *::after {
        box-sizing: border-box;
    }

    .qf-company-hero {
        position: relative;
        min-height: 660px;
        display: flex;
        align-items: center;
        overflow: hidden;
        color: #fff;
        background: #0f3d2e;
    }

    .qf-company-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(90deg, rgba(9, 43, 32, .98) 0%, rgba(9, 43, 32, .90) 43%, rgba(9, 43, 32, .28) 77%, rgba(9, 43, 32, .12) 100%),
            url('<?php echo esc_url( $qf_company_images['hero'] ); ?>') center right / cover no-repeat;
    }

    .qf-company-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        opacity: .12;
        pointer-events: none;
        background-image:
            linear-gradient(30deg, transparent 48%, rgba(255,255,255,.5) 49%, transparent 51%),
            linear-gradient(150deg, transparent 48%, rgba(255,255,255,.5) 49%, transparent 51%);
        background-size: 42px 74px;
    }

    .qf-company-hero__inner {
        position: relative;
        z-index: 2;
        width: 100%;
        padding-top: 100px;
        padding-bottom: 100px;
    }

    .qf-company-hero__copy {
        max-width: 760px;
    }

    .qf-company-kicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
        color: #f3d774;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .qf-company-kicker::before {
        content: "";
        width: 44px;
        height: 2px;
        background: #c9a227;
    }

    .qf-company-hero h1 {
        max-width: 720px;
        margin: 0;
        color: #fff;
        font-size: clamp(46px, 6vw, 82px);
        line-height: .98;
        letter-spacing: -.035em;
    }

    .qf-company-hero h1 span {
        color: #e2bd42;
    }

    .qf-company-hero__text {
        max-width: 690px;
        margin: 30px 0 0;
        color: rgba(255,255,255,.88);
        font-size: clamp(17px, 2vw, 21px);
        line-height: 1.75;
    }

    .qf-company-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 36px;
    }

    .qf-company-hero .qf-btn-ghost {
        border-color: rgba(255,255,255,.65);
        color: #fff;
    }

    .qf-company-hero .qf-btn-ghost:hover {
        border-color: #fff;
        background: #fff;
        color: #0f3d2e;
    }

    .qf-company-hero__facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        max-width: 700px;
        margin: 54px 0 0;
        border-top: 1px solid rgba(255,255,255,.25);
        border-bottom: 1px solid rgba(255,255,255,.25);
    }

    .qf-company-hero__fact {
        padding: 22px 18px 22px 0;
    }

    .qf-company-hero__fact + .qf-company-hero__fact {
        padding-left: 24px;
        border-left: 1px solid rgba(255,255,255,.25);
    }

    .qf-company-hero__fact strong {
        display: block;
        color: #e2bd42;
        font-size: 23px;
        line-height: 1.1;
    }

    .qf-company-hero__fact span {
        display: block;
        margin-top: 6px;
        color: rgba(255,255,255,.75);
        font-size: 13px;
        line-height: 1.4;
    }

    .qf-company-section {
        padding-top: clamp(74px, 8vw, 120px);
        padding-bottom: clamp(74px, 8vw, 120px);
    }

    .qf-company-section--cream {
        background: #faf7ef;
    }

    .qf-company-section--green {
        position: relative;
        overflow: hidden;
        color: #fff;
        background: #0f3d2e;
    }

    .qf-company-section--green::after {
        content: "";
        position: absolute;
        width: 520px;
        height: 520px;
        right: -180px;
        top: -180px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow: 0 0 0 55px rgba(255,255,255,.03), 0 0 0 110px rgba(255,255,255,.025);
    }

    .qf-company-heading {
        max-width: 760px;
        margin-bottom: 48px;
    }

    .qf-company-heading--center {
        margin-right: auto;
        margin-left: auto;
        text-align: center;
    }

    .qf-company-heading h2 {
        margin: 12px 0 0;
        color: #0f3d2e;
        font-size: clamp(34px, 4.6vw, 58px);
        line-height: 1.05;
        letter-spacing: -.025em;
    }

    .qf-company-heading p {
        margin: 20px 0 0;
        color: #727475;
        font-size: 17px;
        line-height: 1.8;
    }

    .qf-company-section--green .qf-company-heading h2,
    .qf-company-section--green .qf-company-heading p {
        color: #fff;
    }

    .qf-company-section--green .qf-company-heading p {
        color: rgba(255,255,255,.72);
    }

    .qf-company-story {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
        gap: clamp(42px, 7vw, 92px);
        align-items: center;
    }

    .qf-company-story__media {
        position: relative;
        min-height: 590px;
    }

    .qf-company-story__image {
        position: absolute;
        inset: 0 64px 54px 0;
        width: calc(100% - 64px);
        height: calc(100% - 54px);
        object-fit: cover;
        border-radius: 120px 18px 18px 18px;
        box-shadow: 0 28px 70px rgba(15,61,46,.18);
        background: #e7eee9;
    }

    .qf-company-story__badge {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 210px;
        padding: 28px;
        color: #fff;
        background: #0f3d2e;
        border: 8px solid #fff;
        border-radius: 18px;
        box-shadow: 0 20px 45px rgba(15,61,46,.18);
    }

    .qf-company-story__badge strong {
        display: block;
        color: #e2bd42;
        font-size: 38px;
        line-height: 1;
    }

    .qf-company-story__badge span {
        display: block;
        margin-top: 8px;
        font-size: 14px;
        line-height: 1.5;
    }

    .qf-company-story__content h2 {
        margin: 14px 0 24px;
        color: #0f3d2e;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        letter-spacing: -.025em;
    }

    .qf-company-story__content p {
        margin: 0 0 18px;
        color: #5f6363;
        font-size: 17px;
        line-height: 1.85;
    }

    .qf-company-story__signature {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 14px;
        margin-top: 32px;
    }

    .qf-company-story__signature div {
        padding: 18px;
        border: 1px solid #e3e7e4;
        border-radius: 12px;
        background: #fff;
    }

    .qf-company-story__signature strong {
        display: block;
        color: #0f3d2e;
        font-size: 15px;
    }

    .qf-company-story__signature span {
        display: block;
        margin-top: 5px;
        color: #727475;
        font-size: 13px;
        line-height: 1.45;
    }

    .qf-company-pillars {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 22px;
    }

    .qf-company-pillar {
        position: relative;
        min-height: 310px;
        padding: 34px;
        overflow: hidden;
        border: 1px solid #e6e2d7;
        border-radius: 18px;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .qf-company-pillar:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 60px rgba(15,61,46,.12);
    }

    .qf-company-pillar__number {
        position: absolute;
        right: 20px;
        top: 8px;
        color: rgba(201,162,39,.13);
        font-size: 94px;
        font-weight: 800;
        line-height: 1;
    }

    .qf-company-pillar__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        color: #fff;
        background: #29a80a;
        border-radius: 15px;
    }

    .qf-company-pillar__icon svg {
        width: 27px;
        height: 27px;
    }

    .qf-company-pillar h3 {
        position: relative;
        margin: 26px 0 12px;
        color: #0f3d2e;
        font-size: 24px;
    }

    .qf-company-pillar p {
        position: relative;
        margin: 0;
        color: #727475;
        font-size: 15px;
        line-height: 1.75;
    }

    .qf-company-services {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 16px;
    }

    .qf-company-service {
        padding: 26px 24px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 14px;
        background: rgba(255,255,255,.055);
    }

    .qf-company-service svg {
        width: 30px;
        height: 30px;
        color: #e2bd42;
    }

    .qf-company-service h3 {
        margin: 18px 0 9px;
        color: #fff;
        font-size: 18px;
    }

    .qf-company-service p {
        margin: 0;
        color: rgba(255,255,255,.68);
        font-size: 14px;
        line-height: 1.65;
    }

    .qf-company-destinations {
        display: grid;
        grid-template-columns: minmax(0,.9fr) minmax(0,1.1fr);
        gap: clamp(42px, 7vw, 90px);
        align-items: center;
    }

    .qf-company-destinations__content h2 {
        margin: 14px 0 22px;
        color: #0f3d2e;
        font-size: clamp(34px, 4.5vw, 56px);
        line-height: 1.07;
    }

    .qf-company-destinations__content > p {
        color: #727475;
        font-size: 17px;
        line-height: 1.8;
    }

    .qf-company-route-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 12px;
        margin-top: 30px;
    }

    .qf-company-route {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 16px;
        border: 1px solid #e4e8e5;
        border-radius: 10px;
        background: #fff;
    }

    .qf-company-route span:first-child {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        color: #0f3d2e;
        background: #eef7eb;
        border-radius: 50%;
    }

    .qf-company-route strong {
        display: block;
        color: #0f3d2e;
        font-size: 15px;
    }

    .qf-company-route small {
        display: block;
        margin-top: 2px;
        color: #727475;
    }

    .qf-company-destinations__image-wrap {
        position: relative;
    }

    .qf-company-destinations__image {
        display: block;
        width: 100%;
        min-height: 590px;
        object-fit: cover;
        border-radius: 18px 140px 18px 18px;
        background: #e8eee9;
    }

    .qf-company-destinations__note {
        position: absolute;
        left: -34px;
        bottom: 34px;
        max-width: 290px;
        padding: 22px 24px;
        color: #fff;
        background: #0f3d2e;
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(15,61,46,.25);
    }

    .qf-company-destinations__note strong {
        display: block;
        color: #e2bd42;
        font-size: 16px;
    }

    .qf-company-destinations__note span {
        display: block;
        margin-top: 6px;
        font-size: 13px;
        line-height: 1.55;
    }

    .qf-company-process {
        display: grid;
        grid-template-columns: repeat(5, minmax(0,1fr));
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: company-process;
    }

    .qf-company-process li {
        position: relative;
        padding: 0 22px;
        text-align: center;
        counter-increment: company-process;
    }

    .qf-company-process li:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 28px;
        left: calc(50% + 32px);
        width: calc(100% - 64px);
        border-top: 1px dashed #c9a227;
    }

    .qf-company-process__number {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        color: #fff;
        background: #0f3d2e;
        border: 7px solid #faf7ef;
        border-radius: 50%;
        box-shadow: 0 0 0 1px #c9a227;
        font-weight: 700;
    }

    .qf-company-process h3 {
        margin: 20px 0 8px;
        color: #0f3d2e;
        font-size: 17px;
    }

    .qf-company-process p {
        margin: 0;
        color: #727475;
        font-size: 13px;
        line-height: 1.65;
    }

    .qf-company-values {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 18px;
    }

    .qf-company-value {
        padding: 28px;
        border-top: 3px solid #29a80a;
        border-radius: 0 0 14px 14px;
        background: #fff;
        box-shadow: 0 14px 35px rgba(15,61,46,.08);
    }

    .qf-company-value h3 {
        margin: 0 0 10px;
        color: #0f3d2e;
        font-size: 18px;
    }

    .qf-company-value p {
        margin: 0;
        color: #727475;
        font-size: 14px;
        line-height: 1.7;
    }

    .qf-company-editor-content {
        margin-top: 50px;
        padding: 36px;
        border: 1px solid #e5e9e6;
        border-radius: 16px;
        background: #fff;
    }

    .qf-company-cta {
        position: relative;
        overflow: hidden;
        padding: clamp(50px,7vw,82px);
        color: #fff;
        background: linear-gradient(125deg, #0f3d2e 0%, #1c5d45 72%, #29a80a 150%);
        border-radius: 24px;
    }

    .qf-company-cta::after {
        content: "";
        position: absolute;
        right: -75px;
        top: -105px;
        width: 330px;
        height: 330px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        box-shadow: 0 0 0 45px rgba(255,255,255,.035), 0 0 0 90px rgba(255,255,255,.025);
    }

    .qf-company-cta__grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: minmax(0,1.25fr) minmax(280px,.75fr);
        gap: 42px;
        align-items: center;
    }

    .qf-company-cta h2 {
        margin: 0;
        color: #fff;
        font-size: clamp(34px,4.4vw,56px);
        line-height: 1.07;
    }

    .qf-company-cta p {
        max-width: 720px;
        margin: 18px 0 0;
        color: rgba(255,255,255,.75);
        font-size: 16px;
        line-height: 1.75;
    }

    .qf-company-cta__actions {
        display: grid;
        gap: 12px;
    }

    .qf-company-cta .qf-btn {
        justify-content: center;
        width: 100%;
    }

    .qf-company-contact-mini {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 14px;
        margin-top: 24px;
    }

    .qf-company-contact-mini div {
        padding: 17px;
        color: #0f3d2e;
        background: #fff;
        border: 1px solid #e6e9e7;
        border-radius: 12px;
    }

    .qf-company-contact-mini strong {
        display: block;
        font-size: 13px;
    }

    .qf-company-contact-mini a,
    .qf-company-contact-mini span {
        display: block;
        margin-top: 4px;
        color: #727475;
        font-size: 13px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    @media (max-width: 1100px) {
        .qf-company-services {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .qf-company-process {
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 34px 0;
        }

        .qf-company-process li::after {
            display: none;
        }

        .qf-company-values {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
    }

    @media (max-width: 900px) {
        .qf-company-story,
        .qf-company-destinations,
        .qf-company-cta__grid {
            grid-template-columns: 1fr;
        }

        .qf-company-story__media {
            min-height: 520px;
        }

        .qf-company-destinations__image {
            min-height: 500px;
        }

        .qf-company-destinations__note {
            left: 24px;
        }

        .qf-company-pillars {
            grid-template-columns: 1fr;
        }

        .qf-company-contact-mini {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .qf-company-hero {
            min-height: auto;
        }

        .qf-company-hero::before {
            background:
                linear-gradient(180deg, rgba(9,43,32,.90) 0%, rgba(9,43,32,.96) 65%, rgba(9,43,32,1) 100%),
                url('<?php echo esc_url( $qf_company_images['hero_mobile'] ); ?>') center / cover no-repeat;
        }

        .qf-company-hero__inner {
            padding-top: 82px;
            padding-bottom: 72px;
        }

        .qf-company-hero__facts {
            grid-template-columns: 1fr;
        }

        .qf-company-hero__fact + .qf-company-hero__fact {
            padding-left: 0;
            border-left: 0;
            border-top: 1px solid rgba(255,255,255,.2);
        }

        .qf-company-story__media {
            min-height: 430px;
        }

        .qf-company-story__image {
            inset: 0 25px 45px 0;
            width: calc(100% - 25px);
            height: calc(100% - 45px);
            border-radius: 70px 14px 14px 14px;
        }

        .qf-company-story__badge {
            width: 172px;
            padding: 20px;
        }

        .qf-company-story__signature,
        .qf-company-services,
        .qf-company-route-list,
        .qf-company-values {
            grid-template-columns: 1fr;
        }

        .qf-company-process {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .qf-company-process li {
            display: grid;
            grid-template-columns: 58px 1fr;
            gap: 0 18px;
            padding: 0;
            text-align: left;
        }

        .qf-company-process__number {
            grid-row: 1 / 3;
        }

        .qf-company-process h3 {
            margin: 4px 0 4px;
        }

        .qf-company-destinations__image {
            min-height: 400px;
            border-radius: 14px 70px 14px 14px;
        }

        .qf-company-destinations__note {
            position: relative;
            left: auto;
            bottom: auto;
            max-width: none;
            margin: -45px 18px 0;
        }

        .qf-company-cta {
            padding: 38px 24px;
            border-radius: 16px;
        }
    }
</style>

<main id="primary" class="qf-main qf-company-page">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <section class="qf-company-hero" aria-labelledby="company-profile-title">
            <div class="qf-container qf-company-hero__inner">
                <div class="qf-company-hero__copy">
                    <p class="qf-company-kicker"><?php esc_html_e( 'Company Profile · Serving Pilgrims Since 2006', 'qafala-pixel' ); ?></p>
                    <h1 id="company-profile-title">
                        <?php esc_html_e( 'Care, clarity and support for every', 'qafala-pixel' ); ?>
                        <span><?php esc_html_e( 'sacred journey.', 'qafala-pixel' ); ?></span>
                    </h1>
                    <p class="qf-company-hero__text">
                        <?php esc_html_e( 'Qafala-e-Hijaz Hajj Umrah & Services (Pvt) Ltd helps pilgrims travel with confidence through carefully coordinated Hajj, Umrah and Ziyarat services from Pakistan to the Holy Cities.', 'qafala-pixel' ); ?>
                    </p>
                    <div class="qf-company-hero__actions">
                        <a class="qf-btn qf-btn-green" href="<?php echo esc_url( $qf_packages_url ); ?>"><?php esc_html_e( 'Explore Packages', 'qafala-pixel' ); ?></a>
                        <a class="qf-btn qf-btn-ghost" href="<?php echo esc_url( $qf_contact_url ); ?>"><?php esc_html_e( 'Speak With Our Team', 'qafala-pixel' ); ?></a>
                    </div>
                    <div class="qf-company-hero__facts" aria-label="<?php esc_attr_e( 'Company highlights', 'qafala-pixel' ); ?>">
                        <div class="qf-company-hero__fact"><strong>2006</strong><span><?php esc_html_e( 'Serving pilgrims since', 'qafala-pixel' ); ?></span></div>
                        <div class="qf-company-hero__fact"><strong><?php esc_html_e( 'Pakistan', 'qafala-pixel' ); ?></strong><span><?php esc_html_e( 'Personal assistance from Rawalpindi', 'qafala-pixel' ); ?></span></div>
                        <div class="qf-company-hero__fact"><strong>4</strong><span><?php esc_html_e( 'Key pilgrimage destinations supported', 'qafala-pixel' ); ?></span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="qf-company-section">
            <div class="qf-container qf-company-story">
                <div class="qf-company-story__media">
                    <img class="qf-company-story__image" src="<?php echo esc_url( $qf_company_images['story'] ); ?>" alt="<?php esc_attr_e( 'Pilgrimage journey to the Holy Cities', 'qafala-pixel' ); ?>" loading="lazy">
                    <div class="qf-company-story__badge">
                        <strong><?php esc_html_e( 'Since 2006', 'qafala-pixel' ); ?></strong>
                        <span><?php esc_html_e( 'Dedicated service shaped by experience, responsibility and care.', 'qafala-pixel' ); ?></span>
                    </div>
                </div>

                <div class="qf-company-story__content">
                    <p class="qf-company-kicker"><?php esc_html_e( 'Who We Are', 'qafala-pixel' ); ?></p>
                    <h2><?php esc_html_e( 'A trusted travel partner for journeys that matter deeply.', 'qafala-pixel' ); ?></h2>
                    <p><?php esc_html_e( 'At Qafala-e-Hijaz Hajj Umrah & Services (Pvt) Ltd, we have been honoured to serve pilgrims since 2006. From Rawalpindi to Makkah, Madinah, Najaf and Karbala, our purpose is to make each sacred journey organised, comfortable and spiritually focused.', 'qafala-pixel' ); ?></p>
                    <p><?php esc_html_e( 'Whether someone is travelling for the first time, accompanying elderly family members or returning with a group, our team helps coordinate the practical details with professionalism and sincere attention. We support pilgrims with package selection, documentation, visas, flights, accommodation, transport and guided Ziyarat arrangements.', 'qafala-pixel' ); ?></p>
                    <p><?php esc_html_e( 'We believe good service begins with clear information. That means explaining package duration, room sharing, hotel distance, meal arrangements, transport plans, inclusions and additional costs before a booking is confirmed.', 'qafala-pixel' ); ?></p>

                    <div class="qf-company-story__signature">
                        <div><strong><?php esc_html_e( 'Pilgrim-first planning', 'qafala-pixel' ); ?></strong><span><?php esc_html_e( 'Recommendations based on comfort, budget, group needs and journey type.', 'qafala-pixel' ); ?></span></div>
                        <div><strong><?php esc_html_e( 'Clear communication', 'qafala-pixel' ); ?></strong><span><?php esc_html_e( 'Important details are explained before the next booking step.', 'qafala-pixel' ); ?></span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="qf-company-section qf-company-section--cream" aria-labelledby="company-purpose-title">
            <div class="qf-container">
                <div class="qf-company-heading qf-company-heading--center">
                    <p class="qf-company-kicker"><?php esc_html_e( 'Our Foundation', 'qafala-pixel' ); ?></p>
                    <h2 id="company-purpose-title"><?php esc_html_e( 'Purpose that guides every service decision.', 'qafala-pixel' ); ?></h2>
                    <p><?php esc_html_e( 'Our work is shaped by respect for the sacred nature of pilgrimage and by the practical responsibility of helping travellers prepare well.', 'qafala-pixel' ); ?></p>
                </div>

                <div class="qf-company-pillars">
                    <article class="qf-company-pillar">
                        <span class="qf-company-pillar__number" aria-hidden="true">01</span>
                        <span class="qf-company-pillar__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></span>
                        <h3><?php esc_html_e( 'Our Mission', 'qafala-pixel' ); ?></h3>
                        <p><?php esc_html_e( 'To provide dependable, transparent and considerate pilgrimage services that allow travellers to focus more fully on the spiritual purpose of their journey.', 'qafala-pixel' ); ?></p>
                    </article>

                    <article class="qf-company-pillar">
                        <span class="qf-company-pillar__number" aria-hidden="true">02</span>
                        <span class="qf-company-pillar__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m16 8-3 8-8 3 3-8 8-3Z"/></svg></span>
                        <h3><?php esc_html_e( 'Our Vision', 'qafala-pixel' ); ?></h3>
                        <p><?php esc_html_e( 'To be a dependable pilgrimage partner for families and groups seeking clear guidance, suitable travel options and attentive support from Pakistan.', 'qafala-pixel' ); ?></p>
                    </article>

                    <article class="qf-company-pillar">
                        <span class="qf-company-pillar__number" aria-hidden="true">03</span>
                        <span class="qf-company-pillar__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/></svg></span>
                        <h3><?php esc_html_e( 'Our Approach', 'qafala-pixel' ); ?></h3>
                        <p><?php esc_html_e( 'We listen first, explain available options clearly and then coordinate the journey around the pilgrim’s dates, group size, accommodation needs and budget.', 'qafala-pixel' ); ?></p>
                    </article>
                </div>
            </div>
        </section>

        <section class="qf-company-section qf-company-section--green" aria-labelledby="company-services-title">
            <div class="qf-container">
                <div class="qf-company-heading">
                    <p class="qf-company-kicker"><?php esc_html_e( 'What We Coordinate', 'qafala-pixel' ); ?></p>
                    <h2 id="company-services-title"><?php esc_html_e( 'Complete practical support around the pilgrimage journey.', 'qafala-pixel' ); ?></h2>
                    <p><?php esc_html_e( 'Our role is to bring the important travel elements together so pilgrims have one knowledgeable team to guide the process.', 'qafala-pixel' ); ?></p>
                </div>

                <div class="qf-company-services">
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 2-10 5 10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/></svg><h3><?php esc_html_e( 'Hajj Packages', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Package guidance covering duration, Maktab, Azizia, Mashair, accommodation, meals and transport.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><h3><?php esc_html_e( 'Umrah Planning', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Flexible options based on travel dates, room sharing, hotel category, distance and trip duration.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg><h3><?php esc_html_e( 'Visa & Documentation', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Practical document checklists and assistance with the required travel process.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 2 11 13"/><path d="m22 2-7 20-4-9-9-4 20-7Z"/></svg><h3><?php esc_html_e( 'Flights', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Air-ticket assistance and clear confirmation of whether airfare is included or arranged separately.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 10 9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M9 22v-8h6v8"/></svg><h3><?php esc_html_e( 'Accommodation', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Hotel and building arrangements selected according to package category, location and availability.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="1" y="4" width="15" height="13" rx="2"/><path d="M16 9h4l3 3v5h-7Z"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/></svg><h3><?php esc_html_e( 'Ground Transport', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Airport, intercity and local movement coordinated according to the confirmed package plan.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"/><path d="M4 5.5v14"/></svg><h3><?php esc_html_e( 'Guided Ziyarat', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Guided visits planned according to the destination, schedule and local arrangements.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><h3><?php esc_html_e( 'Pilgrim Assistance', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Preparation and practical guidance for individuals, families, groups and elderly travellers.', 'qafala-pixel' ); ?></p></article>
                </div>
            </div>
        </section>

        <section class="qf-company-section">
            <div class="qf-container qf-company-destinations">
                <div class="qf-company-destinations__content">
                    <p class="qf-company-kicker"><?php esc_html_e( 'Journeys We Support', 'qafala-pixel' ); ?></p>
                    <h2><?php esc_html_e( 'From Rawalpindi to places held close to the heart.', 'qafala-pixel' ); ?></h2>
                    <p><?php esc_html_e( 'Our services are centred on religious travel to Makkah and Madinah, with Ziyarat planning for Najaf and Karbala according to available programmes and travel arrangements.', 'qafala-pixel' ); ?></p>

                    <div class="qf-company-route-list">
                        <div class="qf-company-route"><span aria-hidden="true">01</span><span><strong><?php esc_html_e( 'Makkah', 'qafala-pixel' ); ?></strong><small><?php esc_html_e( 'Hajj and Umrah stays', 'qafala-pixel' ); ?></small></span></div>
                        <div class="qf-company-route"><span aria-hidden="true">02</span><span><strong><?php esc_html_e( 'Madinah', 'qafala-pixel' ); ?></strong><small><?php esc_html_e( 'Accommodation and Ziyarat', 'qafala-pixel' ); ?></small></span></div>
                        <div class="qf-company-route"><span aria-hidden="true">03</span><span><strong><?php esc_html_e( 'Najaf', 'qafala-pixel' ); ?></strong><small><?php esc_html_e( 'Ziyarat programme support', 'qafala-pixel' ); ?></small></span></div>
                        <div class="qf-company-route"><span aria-hidden="true">04</span><span><strong><?php esc_html_e( 'Karbala', 'qafala-pixel' ); ?></strong><small><?php esc_html_e( 'Ziyarat programme support', 'qafala-pixel' ); ?></small></span></div>
                    </div>
                </div>

                <div class="qf-company-destinations__image-wrap">
                    <img class="qf-company-destinations__image" src="<?php echo esc_url( $qf_company_images['destinations'] ); ?>" alt="<?php esc_attr_e( 'Sacred pilgrimage destination', 'qafala-pixel' ); ?>" loading="lazy">
                    <div class="qf-company-destinations__note"><strong><?php esc_html_e( 'One team, coordinated support', 'qafala-pixel' ); ?></strong><span><?php esc_html_e( 'From the first enquiry to preparation and departure, our team keeps the important journey details organised.', 'qafala-pixel' ); ?></span></div>
                </div>
            </div>
        </section>

        <section class="qf-company-section qf-company-section--cream" aria-labelledby="company-process-title">
            <div class="qf-container">
                <div class="qf-company-heading qf-company-heading--center">
                    <p class="qf-company-kicker"><?php esc_html_e( 'How We Work', 'qafala-pixel' ); ?></p>
                    <h2 id="company-process-title"><?php esc_html_e( 'A clear process from enquiry to departure.', 'qafala-pixel' ); ?></h2>
                    <p><?php esc_html_e( 'Each journey is different, but the planning process should remain understandable and organised.', 'qafala-pixel' ); ?></p>
                </div>

                <ol class="qf-company-process">
                    <li><span class="qf-company-process__number">1</span><h3><?php esc_html_e( 'Understand Your Needs', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Journey type, dates, departure city, group size and comfort needs.', 'qafala-pixel' ); ?></p></li>
                    <li><span class="qf-company-process__number">2</span><h3><?php esc_html_e( 'Present Suitable Options', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Packages are explained with pricing, hotels, sharing and inclusions.', 'qafala-pixel' ); ?></p></li>
                    <li><span class="qf-company-process__number">3</span><h3><?php esc_html_e( 'Confirm the Details', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Availability, dates, airfare and important conditions are reviewed.', 'qafala-pixel' ); ?></p></li>
                    <li><span class="qf-company-process__number">4</span><h3><?php esc_html_e( 'Complete Documentation', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'The required documents and payment process are coordinated.', 'qafala-pixel' ); ?></p></li>
                    <li><span class="qf-company-process__number">5</span><h3><?php esc_html_e( 'Prepare for Travel', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Pilgrims receive practical guidance before the journey begins.', 'qafala-pixel' ); ?></p></li>
                </ol>
            </div>
        </section>

        <section class="qf-company-section" aria-labelledby="company-values-title">
            <div class="qf-container">
                <div class="qf-company-heading qf-company-heading--center">
                    <p class="qf-company-kicker"><?php esc_html_e( 'Our Service Values', 'qafala-pixel' ); ?></p>
                    <h2 id="company-values-title"><?php esc_html_e( 'Professional in process, personal in care.', 'qafala-pixel' ); ?></h2>
                </div>

                <div class="qf-company-values">
                    <article class="qf-company-value"><h3><?php esc_html_e( 'Transparency', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'We aim to explain prices, inclusions, exclusions and tentative details clearly.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-value"><h3><?php esc_html_e( 'Responsibility', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Travel arrangements are treated with care because pilgrims rely on accurate coordination.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-value"><h3><?php esc_html_e( 'Respect', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'We recognise the spiritual importance of the journey and communicate with patience and dignity.', 'qafala-pixel' ); ?></p></article>
                    <article class="qf-company-value"><h3><?php esc_html_e( 'Practical Support', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Our advice is focused on the real decisions pilgrims need to make before travelling.', 'qafala-pixel' ); ?></p></article>
                </div>

                <?php if ( trim( (string) get_the_content() ) ) : ?>
                    <div class="qf-company-editor-content qf-entry">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="qf-company-section qf-company-section--cream">
            <div class="qf-container">
                <div class="qf-company-cta">
                    <div class="qf-company-cta__grid">
                        <div>
                            <h2><?php esc_html_e( 'Planning Hajj, Umrah or Ziyarat?', 'qafala-pixel' ); ?></h2>
                            <p><?php esc_html_e( 'Share your preferred journey, travel dates, departure city and group requirements. Our team will help you understand the available options and the next practical steps.', 'qafala-pixel' ); ?></p>
                        </div>
                        <div class="qf-company-cta__actions">
                            <a class="qf-btn qf-btn-green" href="<?php echo esc_url( $qf_contact_url ); ?>"><?php esc_html_e( 'Request a Consultation', 'qafala-pixel' ); ?></a>
                            <?php if ( $qf_whatsapp ) : ?><a class="qf-btn qf-btn-ghost" href="<?php echo esc_url( $qf_whatsapp_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp Our Team', 'qafala-pixel' ); ?></a><?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="qf-company-contact-mini">
                    <?php if ( $qf_phone ) : ?><div><strong><?php esc_html_e( 'Phone', 'qafala-pixel' ); ?></strong><a href="<?php echo esc_url( $qf_phone_href ); ?>"><?php echo esc_html( $qf_phone ); ?></a></div><?php endif; ?>
                    <?php if ( $qf_email ) : ?><div><strong><?php esc_html_e( 'Email', 'qafala-pixel' ); ?></strong><a href="mailto:<?php echo esc_attr( antispambot( $qf_email ) ); ?>"><?php echo esc_html( antispambot( $qf_email ) ); ?></a></div><?php endif; ?>
                    <?php if ( $qf_address ) : ?><div><strong><?php esc_html_e( 'Office', 'qafala-pixel' ); ?></strong><span><?php echo nl2br( esc_html( $qf_address ) ); ?></span></div><?php endif; ?>
                </div>
            </div>
        </section>

    <?php endwhile; ?>
</main>

<?php
get_footer();
