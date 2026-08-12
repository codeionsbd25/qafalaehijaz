<?php
/**
 * The template for requests that cannot be found.
 *
 * @package QafalaPixel
 */

get_header();
?>
<main id="primary" class="qf-main">
    <section class="qf-inner-hero" aria-labelledby="not-found-title">
        <div class="qf-container">
            <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Error 404', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
            <h1 id="not-found-title"><?php esc_html_e( 'We could not find that page.', 'qafala-pixel' ); ?></h1>
            <p><?php esc_html_e( 'The address may have changed, or the page may no longer be available. Use one of the links below to continue.', 'qafala-pixel' ); ?></p>
            <div class="qf-hero-actions">
                <a class="qf-btn qf-btn-green qf-btn-lg" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'qafala-pixel' ); ?></a>
                <a class="qf-btn qf-btn-white qf-btn-lg" href="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>"><?php esc_html_e( 'Browse packages', 'qafala-pixel' ); ?></a>
            </div>
        </div>
    </section>

    <section class="qf-section qf-container" aria-labelledby="not-found-links-title">
        <div class="qf-section-head">
            <div>
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Continue Your Journey', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h2 id="not-found-links-title"><?php esc_html_e( 'Helpful places to visit', 'qafala-pixel' ); ?></h2>
            </div>
            <p><?php esc_html_e( 'Explore Hajj and Umrah information or contact an advisor for help finding what you need.', 'qafala-pixel' ); ?></p>
        </div>

        <div class="qf-guide-grid">
            <article>
                <span aria-hidden="true">01</span>
                <h3><?php esc_html_e( 'Hajj packages', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'Review available Hajj options and the details to confirm before booking.', 'qafala-pixel' ); ?></p>
                <a class="qf-btn qf-btn-outline" href="<?php echo esc_url( home_url( '/hajj-packages/' ) ); ?>"><?php esc_html_e( 'View Hajj', 'qafala-pixel' ); ?></a>
            </article>
            <article>
                <span aria-hidden="true">02</span>
                <h3><?php esc_html_e( 'Umrah packages', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'Explore Umrah starting points or request an option for your dates and group.', 'qafala-pixel' ); ?></p>
                <a class="qf-btn qf-btn-outline" href="<?php echo esc_url( home_url( '/umrah-packages/' ) ); ?>"><?php esc_html_e( 'View Umrah', 'qafala-pixel' ); ?></a>
            </article>
            <article>
                <span aria-hidden="true">03</span>
                <h3><?php esc_html_e( 'Speak with us', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'Ask an advisor about packages, travel dates, hotels, flights or required documents.', 'qafala-pixel' ); ?></p>
                <a class="qf-btn qf-btn-outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Qafala', 'qafala-pixel' ); ?></a>
            </article>
            <article>
                <span aria-hidden="true">04</span>
                <h3><?php esc_html_e( 'Pilgrim guides', 'qafala-pixel' ); ?></h3>
                <p><?php esc_html_e( 'Read practical checks and frequently asked questions for Hajj and Umrah planning.', 'qafala-pixel' ); ?></p>
                <a class="qf-btn qf-btn-outline" href="<?php echo esc_url( home_url( '/guides/' ) ); ?>"><?php esc_html_e( 'Read guides', 'qafala-pixel' ); ?></a>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();
