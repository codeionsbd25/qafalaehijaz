<?php
/**
 * Template Name: Why Choose Us
 *
 * Paste this file into your theme and include it where required with:
 * get_template_part( 'template-parts/why-choose-us' );
 *
 * @package QafalaPixel
 */


$qf_packages_url = get_post_type_archive_link( 'qafala_package' );
if ( ! $qf_packages_url ) {
    $qf_packages_url = home_url( '/packages/' );
}

$qf_contact_url = home_url( '/contact/' );
$qf_phone       = function_exists( 'qafala_pixel_get_option' )
    ? qafala_pixel_get_option( 'phone', '' )
    : '';

$qf_whatsapp = function_exists( 'qafala_pixel_get_option' )
    ? qafala_pixel_get_option( 'whatsapp', '' )
    : '';

$qf_whatsapp_url = '';
if ( $qf_whatsapp && function_exists( 'qafala_pixel_whatsapp_link' ) ) {
    $qf_whatsapp_url = qafala_pixel_whatsapp_link(
        'Assalam o Alaikum, I would like guidance about a Hajj or Umrah package.'
    );
}

$qf_phone_url = '';
if ( $qf_phone ) {
    if ( function_exists( 'qafala_pixel_phone_href' ) ) {
        $qf_phone_url = qafala_pixel_phone_href();
    } else {
        $qf_phone_url = 'tel:' . preg_replace( '/[^0-9+]/', '', $qf_phone );
    }
}
?>

<style>

.qf-why-page-hero {
    --qf-green: #34af08;
    --qf-deep-green: #0f3d2e;
    --qf-gold: #c9a227;
    --qf-cream: #faf7ef;
    --qf-ink: #141414;
    --qf-muted: #6f746f;
    --qf-white: #ffffff;
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 132px 0 96px;
    color: var(--qf-white);
    background:
        linear-gradient(125deg, rgba(15, 61, 46, 0.96), rgba(15, 61, 46, 0.76)),
        radial-gradient(circle at 88% 18%, rgba(201, 162, 39, 0.24), transparent 32%),
        var(--qf-deep-green);
}

.qf-why-page-hero,
.qf-why-page-hero * {
    box-sizing: border-box;
}

.qf-why-page-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -2;
    background:
        linear-gradient(45deg, rgba(255,255,255,0.035) 25%, transparent 25%, transparent 75%, rgba(255,255,255,0.035) 75%),
        linear-gradient(45deg, rgba(255,255,255,0.035) 25%, transparent 25%, transparent 75%, rgba(255,255,255,0.035) 75%);
    background-position: 0 0, 34px 34px;
    background-size: 68px 68px;
    opacity: 0.42;
}

.qf-why-page-hero::after {
    content: "";
    position: absolute;
    right: -170px;
    bottom: -190px;
    z-index: -1;
    width: 470px;
    height: 470px;
    border: 44px solid rgba(201, 162, 39, 0.10);
    border-radius: 999px;
}

.qf-why-page-hero-wrap {
    width: min(1180px, calc(100% - 40px));
    margin: 0 auto;
}

.qf-why-page-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(320px, 0.72fr);
    align-items: center;
    gap: 62px;
}

.qf-why-page-hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    color: var(--qf-gold);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.qf-why-page-hero-kicker::before {
    content: "";
    width: 34px;
    height: 2px;
    background: linear-gradient(90deg, var(--qf-gold), var(--qf-green));
}

.qf-why-page-hero h1 {
    max-width: 820px;
    margin: 0 0 24px;
    color: var(--qf-white);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: clamp(50px, 6.5vw, 88px);
    font-weight: 700;
    line-height: 0.95;
    letter-spacing: -0.035em;
}

.qf-why-page-hero h1 span {
    color: var(--qf-gold);
}

.qf-why-page-hero-text {
    max-width: 690px;
    margin: 0 0 30px;
    color: rgba(255, 255, 255, 0.78);
    font-size: 18px;
    line-height: 1.78;
}

.qf-why-page-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
}

.qf-why-page-hero-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 52px;
    padding: 14px 23px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 800;
    line-height: 1;
    text-decoration: none;
    transition: transform 0.25s ease, background-color 0.25s ease, border-color 0.25s ease;
}

.qf-why-page-hero-btn:hover,
.qf-why-page-hero-btn:focus-visible {
    transform: translateY(-2px);
}

.qf-why-page-hero-btn-primary {
    color: var(--qf-deep-green);
    background: var(--qf-gold);
}

.qf-why-page-hero-btn-primary:hover,
.qf-why-page-hero-btn-primary:focus-visible {
    background: #d8b84d;
}

.qf-why-page-hero-btn-secondary {
    color: var(--qf-white);
    border-color: rgba(255, 255, 255, 0.30);
    background: rgba(255, 255, 255, 0.07);
}

.qf-why-page-hero-btn-secondary:hover,
.qf-why-page-hero-btn-secondary:focus-visible {
    border-color: rgba(255, 255, 255, 0.55);
    background: rgba(255, 255, 255, 0.12);
}

.qf-why-page-hero-panel {
    position: relative;
    overflow: hidden;
    padding: 32px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 30px;
    background: rgba(255, 255, 255, 0.09);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.18);
    backdrop-filter: blur(14px);
}

.qf-why-page-hero-panel::before {
    content: "";
    position: absolute;
    inset: auto -70px -80px auto;
    width: 210px;
    height: 210px;
    border: 26px solid rgba(201, 162, 39, 0.09);
    border-radius: 50%;
}

.qf-why-page-hero-panel h2 {
    position: relative;
    margin: 0 0 22px;
    color: var(--qf-white);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: 36px;
    line-height: 1.08;
}

.qf-why-page-hero-list {
    position: relative;
    display: grid;
    gap: 14px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.qf-why-page-hero-list li {
    display: grid;
    grid-template-columns: 40px minmax(0, 1fr);
    gap: 13px;
    align-items: start;
    padding: 15px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.07);
}

.qf-why-page-hero-list span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 14px;
    color: var(--qf-deep-green);
    background: var(--qf-gold);
    font-weight: 900;
}

.qf-why-page-hero-list strong {
    display: block;
    margin-bottom: 4px;
    color: var(--qf-white);
    font-size: 15px;
}

.qf-why-page-hero-list small {
    display: block;
    color: rgba(255, 255, 255, 0.68);
    font-size: 13px;
    line-height: 1.5;
}

.qf-why-section {
    --qf-green: #34af08;
    --qf-deep-green: #0f3d2e;
    --qf-gold: #c9a227;
    --qf-cream: #faf7ef;
    --qf-ink: #141414;
    --qf-muted: #6f746f;
    --qf-white: #ffffff;
    position: relative;
    overflow: hidden;
    padding: 104px 0;
    background:
        radial-gradient(circle at 96% 5%, rgba(201, 162, 39, 0.18), transparent 27%),
        radial-gradient(circle at 5% 95%, rgba(52, 175, 8, 0.10), transparent 30%),
        var(--qf-cream);
}

.qf-why-section,
.qf-why-section * {
    box-sizing: border-box;
}

.qf-why-section::before,
.qf-why-section::after {
    content: "";
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
}

.qf-why-section::before {
    top: -180px;
    right: -150px;
    width: 430px;
    height: 430px;
    border: 1px solid rgba(15, 61, 46, 0.09);
}

.qf-why-section::after {
    bottom: -210px;
    left: -170px;
    width: 480px;
    height: 480px;
    border: 1px solid rgba(201, 162, 39, 0.14);
}

.qf-why-wrap {
    position: relative;
    z-index: 2;
    width: min(1180px, calc(100% - 40px));
    margin: 0 auto;
}

.qf-why-heading {
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    align-items: end;
    gap: 54px;
    margin-bottom: 48px;
}

.qf-why-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    color: var(--qf-green);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.qf-why-kicker::before {
    content: "";
    width: 34px;
    height: 2px;
    background: linear-gradient(90deg, var(--qf-green), var(--qf-gold));
}

.qf-why-title {
    max-width: 720px;
    margin: 0;
    color: var(--qf-deep-green);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: clamp(42px, 5vw, 66px);
    font-weight: 700;
    line-height: 0.98;
    letter-spacing: -0.025em;
}

.qf-why-intro {
    max-width: 640px;
    margin: 0 0 4px;
    color: var(--qf-muted);
    font-size: 17px;
    line-height: 1.82;
}

.qf-why-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.qf-why-card {
    position: relative;
    isolation: isolate;
    min-height: 302px;
    overflow: hidden;
    padding: 31px 29px 29px;
    border: 1px solid rgba(15, 61, 46, 0.11);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow: 0 18px 55px rgba(15, 61, 46, 0.07);
    opacity: 0;
    transform: translateY(24px);
    transition:
        opacity 0.55s ease,
        transform 0.55s ease,
        border-color 0.3s ease,
        box-shadow 0.3s ease;
}

.qf-why-card.is-visible {
    opacity: 1;
    transform: translateY(0);
}

.qf-why-card::before {
    content: "";
    position: absolute;
    z-index: -1;
    inset: auto -75px -90px auto;
    width: 190px;
    height: 190px;
    border: 28px solid rgba(52, 175, 8, 0.045);
    border-radius: 50%;
    transition: transform 0.35s ease;
}

.qf-why-card::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--qf-green), var(--qf-gold));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.35s ease;
}

.qf-why-card:hover,
.qf-why-card:focus-within {
    transform: translateY(-8px);
    border-color: rgba(52, 175, 8, 0.28);
    box-shadow: 0 28px 70px rgba(15, 61, 46, 0.13);
}

.qf-why-card:hover::before,
.qf-why-card:focus-within::before {
    transform: scale(1.12);
}

.qf-why-card:hover::after,
.qf-why-card:focus-within::after {
    transform: scaleX(1);
}

.qf-why-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.qf-why-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    border-radius: 18px;
    color: var(--qf-deep-green);
    background: linear-gradient(145deg, rgba(52, 175, 8, 0.14), rgba(201, 162, 39, 0.12));
    transition: color 0.3s ease, background 0.3s ease, transform 0.3s ease;
}

.qf-why-card:hover .qf-why-icon,
.qf-why-card:focus-within .qf-why-icon {
    color: var(--qf-white);
    background: var(--qf-deep-green);
    transform: rotate(-4deg) scale(1.04);
}

.qf-why-icon svg {
    width: 27px;
    height: 27px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.qf-why-number {
    color: rgba(15, 61, 46, 0.17);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: 38px;
    font-weight: 700;
    line-height: 1;
}

.qf-why-card h3 {
    margin: 0 0 13px;
    color: var(--qf-deep-green);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: 29px;
    font-weight: 700;
    line-height: 1.12;
}

.qf-why-card p {
    margin: 0;
    color: var(--qf-muted);
    font-size: 15px;
    line-height: 1.75;
}

.qf-why-care-panel {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    gap: 34px;
    margin-top: 28px;
    padding: 34px;
    overflow: hidden;
    border: 1px solid rgba(15, 61, 46, 0.11);
    border-radius: 28px;
    background:
        linear-gradient(135deg, rgba(15, 61, 46, 0.96), rgba(15, 61, 46, 0.88)),
        var(--qf-deep-green);
    color: var(--qf-white);
    box-shadow: 0 24px 70px rgba(15, 61, 46, 0.18);
}

.qf-why-care-panel::before {
    content: "";
    position: absolute;
    inset: -140px -120px auto auto;
    width: 320px;
    height: 320px;
    border: 36px solid rgba(201, 162, 39, 0.10);
    border-radius: 999px;
}

.qf-why-care-copy,
.qf-why-care-list {
    position: relative;
    z-index: 1;
}

.qf-why-care-copy span {
    display: inline-flex;
    margin-bottom: 12px;
    color: var(--qf-gold);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.qf-why-care-copy h3 {
    margin: 0 0 14px;
    color: var(--qf-white);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: clamp(32px, 4vw, 46px);
    line-height: 1.02;
}

.qf-why-care-copy p {
    max-width: 500px;
    margin: 0;
    color: rgba(255, 255, 255, 0.76);
    font-size: 15px;
    line-height: 1.78;
}

.qf-why-care-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.qf-why-care-item {
    padding: 18px 18px 17px;
    border: 1px solid rgba(255, 255, 255, 0.13);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(8px);
}

.qf-why-care-item strong {
    display: block;
    margin-bottom: 7px;
    color: var(--qf-white);
    font-size: 16px;
    line-height: 1.25;
}

.qf-why-care-item small {
    display: block;
    color: rgba(255, 255, 255, 0.70);
    font-size: 13px;
    line-height: 1.55;
}

.qf-why-cta {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 35px;
    margin-top: 26px;
    padding: 30px 32px;
    border-radius: 24px;
    color: var(--qf-white);
    background:
        linear-gradient(120deg, rgba(255, 255, 255, 0.06), transparent 44%),
        var(--qf-deep-green);
    box-shadow: 0 24px 60px rgba(15, 61, 46, 0.18);
}

.qf-why-cta-copy strong {
    display: block;
    margin-bottom: 7px;
    color: var(--qf-white);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: 30px;
    line-height: 1.15;
}

.qf-why-cta-copy span {
    color: rgba(255, 255, 255, 0.72);
    font-size: 15px;
    line-height: 1.6;
}

.qf-why-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 12px;
}

.qf-why-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 12px 20px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 800;
    line-height: 1;
    text-decoration: none;
    transition: transform 0.25s ease, background-color 0.25s ease, border-color 0.25s ease;
}

.qf-why-btn:hover,
.qf-why-btn:focus-visible {
    transform: translateY(-2px);
}

.qf-why-btn-primary {
    color: var(--qf-deep-green);
    background: var(--qf-gold);
}

.qf-why-btn-primary:hover,
.qf-why-btn-primary:focus-visible {
    background: #d8b84d;
}

.qf-why-btn-secondary {
    color: var(--qf-white);
    border-color: rgba(255, 255, 255, 0.32);
    background: rgba(255, 255, 255, 0.07);
}

.qf-why-btn-secondary:hover,
.qf-why-btn-secondary:focus-visible {
    border-color: rgba(255, 255, 255, 0.58);
    background: rgba(255, 255, 255, 0.13);
}


@media (max-width: 980px) {
    .qf-why-page-hero {
        padding: 104px 0 78px;
    }

    .qf-why-page-hero-grid {
        grid-template-columns: 1fr;
        gap: 36px;
    }

    .qf-why-page-hero-panel {
        max-width: 680px;
    }
}

@media (max-width: 640px) {
    .qf-why-page-hero {
        padding: 78px 0 58px;
    }

    .qf-why-page-hero-wrap {
        width: min(100% - 28px, 1180px);
    }

    .qf-why-page-hero h1 {
        font-size: clamp(42px, 13vw, 58px);
    }

    .qf-why-page-hero-text {
        font-size: 16px;
    }

    .qf-why-page-hero-actions {
        display: grid;
        grid-template-columns: 1fr;
    }

    .qf-why-page-hero-btn {
        width: 100%;
    }

    .qf-why-page-hero-panel {
        padding: 24px;
        border-radius: 22px;
    }

    .qf-why-page-hero-panel h2 {
        font-size: 31px;
    }
}

@media (max-width: 980px) {
    .qf-why-section {
        padding: 84px 0;
    }

    .qf-why-heading,
    .qf-why-care-panel {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .qf-why-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .qf-why-cta {
        grid-template-columns: 1fr;
    }

    .qf-why-actions {
        justify-content: flex-start;
    }
}

@media (max-width: 640px) {
    .qf-why-section {
        padding: 66px 0;
    }

    .qf-why-wrap {
        width: min(100% - 28px, 1180px);
    }

    .qf-why-title {
        font-size: clamp(38px, 12vw, 50px);
    }

    .qf-why-intro {
        font-size: 16px;
    }

    .qf-why-grid,
    .qf-why-care-list {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .qf-why-card {
        min-height: auto;
        padding: 27px 24px 25px;
        border-radius: 20px;
    }

    .qf-why-card h3 {
        font-size: 27px;
    }

    .qf-why-care-panel,
    .qf-why-cta {
        padding: 27px 23px;
        border-radius: 20px;
    }

    .qf-why-actions {
        display: grid;
        grid-template-columns: 1fr;
    }

    .qf-why-btn {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .qf-why-card,
    .qf-why-card::before,
    .qf-why-card::after,
    .qf-why-icon,
    .qf-why-btn,
    .qf-why-page-hero-btn {
        transition: none !important;
    }

    .qf-why-card {
        opacity: 1;
        transform: none;
    }

    .qf-why-card:hover,
    .qf-why-card:focus-within,
    .qf-why-btn:hover,
    .qf-why-btn:focus-visible,
    .qf-why-page-hero-btn:hover,
    .qf-why-page-hero-btn:focus-visible {
        transform: none;
    }
}
</style>


<section class="qf-why-page-hero" aria-labelledby="qf-why-page-hero-title">
    <div class="qf-why-page-hero-wrap">
        <div class="qf-why-page-hero-grid">
            <div class="qf-why-page-hero-copy">
                <span class="qf-why-page-hero-kicker">
                    <?php esc_html_e( 'Why Choose Us', 'qafala-pixel' ); ?>
                </span>

                <h1 id="qf-why-page-hero-title">
                    <?php esc_html_e( 'Support that feels personal, clear and available', 'qafala-pixel' ); ?>
                    <span><?php esc_html_e( 'when your journey matters most.', 'qafala-pixel' ); ?></span>
                </h1>

                <p class="qf-why-page-hero-text">
                    <?php esc_html_e(
                        'For Hajj and Umrah, families need more than a package list. They need honest guidance, clear pricing, careful preparation and a team they can reach before departure and during the journey.',
                        'qafala-pixel'
                    ); ?>
                </p>

                <div class="qf-why-page-hero-actions">
                    <a class="qf-why-page-hero-btn qf-why-page-hero-btn-primary" href="<?php echo esc_url( $qf_packages_url ); ?>">
                        <?php esc_html_e( 'Explore Packages', 'qafala-pixel' ); ?>
                    </a>

                    <?php if ( $qf_whatsapp_url ) : ?>
                        <a class="qf-why-page-hero-btn qf-why-page-hero-btn-secondary" href="<?php echo esc_url( $qf_whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">
                            <?php esc_html_e( 'Ask for Guidance', 'qafala-pixel' ); ?>
                        </a>
                    <?php else : ?>
                        <a class="qf-why-page-hero-btn qf-why-page-hero-btn-secondary" href="<?php echo esc_url( $qf_contact_url ); ?>">
                            <?php esc_html_e( 'Ask for Guidance', 'qafala-pixel' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="qf-why-page-hero-panel" aria-label="<?php esc_attr_e( 'Main reasons to choose Qafala-e-Hijaz', 'qafala-pixel' ); ?>">
                <h2><?php esc_html_e( 'What pilgrims usually worry about', 'qafala-pixel' ); ?></h2>

                <ul class="qf-why-page-hero-list">
                    <li>
                        <span>01</span>
                        <div>
                            <strong><?php esc_html_e( 'Will the final cost be clear?', 'qafala-pixel' ); ?></strong>
                            <small><?php esc_html_e( 'We explain package price, airfare status, room sharing, upgrades and extra charges before payment.', 'qafala-pixel' ); ?></small>
                        </div>
                    </li>

                    <li>
                        <span>02</span>
                        <div>
                            <strong><?php esc_html_e( 'Will support be available during Hajj?', 'qafala-pixel' ); ?></strong>
                            <small><?php esc_html_e( 'We keep official communication channels available for practical updates and coordination where possible.', 'qafala-pixel' ); ?></small>
                        </div>
                    </li>

                    <li>
                        <span>03</span>
                        <div>
                            <strong><?php esc_html_e( 'Will my family be guided properly?', 'qafala-pixel' ); ?></strong>
                            <small><?php esc_html_e( 'We help families, groups and elderly pilgrims prepare with clearer information and step-by-step guidance.', 'qafala-pixel' ); ?></small>
                        </div>
                    </li>
                </ul>
            </aside>
        </div>
    </div>
</section>

<section class="qf-why-section" aria-labelledby="qf-why-title">
    <div class="qf-why-wrap">
        <div class="qf-why-heading">
            <div>
                <span class="qf-why-kicker">
                    <?php esc_html_e( 'Why Choose Qafala-e-Hijaz', 'qafala-pixel' ); ?>
                </span>
                <h2 class="qf-why-title" id="qf-why-title">
                    <?php esc_html_e( 'Guidance that stays with you before, during and after your journey', 'qafala-pixel' ); ?>
                </h2>
            </div>

            <p class="qf-why-intro">
                <?php esc_html_e(
                    'Hajj and Umrah are deeply personal journeys. Our role is to reduce confusion, explain the important details clearly, and remain reachable when pilgrims and families need practical support.',
                    'qafala-pixel'
                ); ?>
            </p>
        </div>

        <div class="qf-why-grid">
            <article class="qf-why-card">
                <div class="qf-why-card-top">
                    <span class="qf-why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M5 4h14v16H5z" />
                            <path d="M8 8h8M8 12h8M8 16h5" />
                        </svg>
                    </span>
                    <span class="qf-why-number">01</span>
                </div>
                <h3><?php esc_html_e( 'Clear Package Details', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'We explain accommodation, room sharing, flights, transport, inclusions, exclusions and optional charges in a way families can understand before they decide.', 'qafala-pixel' ); ?></p>
            </article>

            <article class="qf-why-card">
                <div class="qf-why-card-top">
                    <span class="qf-why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 7h16v10H4z" />
                            <path d="M8 11h8M8 14h5" />
                            <path d="M18 4v3M6 4v3" />
                        </svg>
                    </span>
                    <span class="qf-why-number">02</span>
                </div>
                <h3><?php esc_html_e( 'No Hidden Charges', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'We aim to keep package costs transparent. Airfare status, optional upgrades, sharing basis and extra charges are explained before payment confirmation.', 'qafala-pixel' ); ?></p>
            </article>

            <article class="qf-why-card">
                <div class="qf-why-card-top">
                    <span class="qf-why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 5h16v11H8l-4 4z" />
                            <path d="M8 9h8M8 12h5" />
                        </svg>
                    </span>
                    <span class="qf-why-number">03</span>
                </div>
                <h3><?php esc_html_e( 'Availability During Hajj', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'During busy Hajj days, pilgrims and families need reassurance. We keep communication channels available for practical guidance, updates and urgent coordination where possible.', 'qafala-pixel' ); ?></p>
            </article>

            <article class="qf-why-card">
                <div class="qf-why-card-top">
                    <span class="qf-why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="8" r="3" />
                            <circle cx="17" cy="9" r="2" />
                            <path d="M3 20c0-4 2.4-7 6-7s6 3 6 7M15 14c3 0 5 2.4 5 6" />
                        </svg>
                    </span>
                    <span class="qf-why-number">04</span>
                </div>
                <h3><?php esc_html_e( 'Care for Families & Elders', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'We consider elderly pilgrims, family rooming, group size, departure city, mobility needs and comfort preferences when discussing suitable options.', 'qafala-pixel' ); ?></p>
            </article>

            <article class="qf-why-card">
                <div class="qf-why-card-top">
                    <span class="qf-why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3 5 7v5c0 4.8 2.8 7.6 7 9 4.2-1.4 7-4.2 7-9V7z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                    <span class="qf-why-number">05</span>
                </div>
                <h3><?php esc_html_e( 'Confirmation Before Payment', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'We encourage every pilgrim to confirm final dates, availability, hotel details, transport, inclusions and payment instructions before making payment.', 'qafala-pixel' ); ?></p>
            </article>

            <article class="qf-why-card">
                <div class="qf-why-card-top">
                    <span class="qf-why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M6 3h9l3 3v15H6z" />
                            <path d="M15 3v4h4M9 12h6M9 16h5" />
                        </svg>
                    </span>
                    <span class="qf-why-number">06</span>
                </div>
                <h3><?php esc_html_e( 'Prepared Step by Step', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'From documents and luggage to hotel, flight and transport details, we help pilgrims prepare calmly instead of leaving important questions until the last moment.', 'qafala-pixel' ); ?></p>
            </article>
        </div>

        <div class="qf-why-care-panel" aria-labelledby="qf-why-care-title">
            <div class="qf-why-care-copy">
                <span><?php esc_html_e( 'Extra reassurance', 'qafala-pixel' ); ?></span>
                <h3 id="qf-why-care-title">
                    <?php esc_html_e( 'A smoother journey starts with honest guidance', 'qafala-pixel' ); ?>
                </h3>
                <p>
                    <?php esc_html_e(
                        'Many pilgrims feel nervous because they are unsure about hotels, payments, documents or what support will be available during travel. This section is built around those real concerns.',
                        'qafala-pixel'
                    ); ?>
                </p>
            </div>

            <div class="qf-why-care-list">
                <div class="qf-why-care-item">
                    <strong><?php esc_html_e( 'Before booking', 'qafala-pixel' ); ?></strong>
                    <small><?php esc_html_e( 'We help confirm the package category, stay plan, price, airfare status and inclusions before the decision is made.', 'qafala-pixel' ); ?></small>
                </div>

                <div class="qf-why-care-item">
                    <strong><?php esc_html_e( 'Before departure', 'qafala-pixel' ); ?></strong>
                    <small><?php esc_html_e( 'We guide travellers on required documents, flight details, baggage, hotel information and basic preparation points.', 'qafala-pixel' ); ?></small>
                </div>

                <div class="qf-why-care-item">
                    <strong><?php esc_html_e( 'During Hajj days', 'qafala-pixel' ); ?></strong>
                    <small><?php esc_html_e( 'Our team remains reachable for practical support and coordination, subject to network, crowd and local operational conditions.', 'qafala-pixel' ); ?></small>
                </div>

                <div class="qf-why-care-item">
                    <strong><?php esc_html_e( 'For families at home', 'qafala-pixel' ); ?></strong>
                    <small><?php esc_html_e( 'Families can contact us through the official phone, WhatsApp or email channels saved in Qafala Settings.', 'qafala-pixel' ); ?></small>
                </div>
            </div>
        </div>

        <div class="qf-why-cta">
            <div class="qf-why-cta-copy">
                <strong><?php esc_html_e( 'Need help choosing with confidence?', 'qafala-pixel' ); ?></strong>
                <span><?php esc_html_e( 'Share your departure city, group size, preferred dates and hotel expectations. We will guide you toward suitable Hajj or Umrah options.', 'qafala-pixel' ); ?></span>
            </div>

            <div class="qf-why-actions">
                <a class="qf-why-btn qf-why-btn-primary" href="<?php echo esc_url( $qf_packages_url ); ?>">
                    <?php esc_html_e( 'Explore Packages', 'qafala-pixel' ); ?>
                </a>

                <?php if ( $qf_whatsapp_url ) : ?>
                    <a class="qf-why-btn qf-why-btn-secondary" href="<?php echo esc_url( $qf_whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e( 'Talk on WhatsApp', 'qafala-pixel' ); ?>
                    </a>
                <?php elseif ( $qf_phone_url ) : ?>
                    <a class="qf-why-btn qf-why-btn-secondary" href="<?php echo esc_url( $qf_phone_url ); ?>">
                        <?php esc_html_e( 'Call the Team', 'qafala-pixel' ); ?>
                    </a>
                <?php else : ?>
                    <a class="qf-why-btn qf-why-btn-secondary" href="<?php echo esc_url( $qf_contact_url ); ?>">
                        <?php esc_html_e( 'Contact Us', 'qafala-pixel' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    'use strict';

    var cards = document.querySelectorAll('.qf-why-card');

    if (!cards.length) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        cards.forEach(function (card) {
            card.classList.add('is-visible');
        });
        return;
    }

    var observer = new IntersectionObserver(function (entries, currentObserver) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12
    });

    cards.forEach(function (card, index) {
        card.style.transitionDelay = Math.min(index * 70, 350) + 'ms';
        observer.observe(card);
    });
}());
</script>