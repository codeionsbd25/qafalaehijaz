<?php
/**
 * Template Name: Hajj Packages
 *
 * @package QafalaPixel
 */

get_header();
?>
<main id="primary" class="qf-main">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>
        <section class="qf-inner-hero qf-hajj-hero" aria-labelledby="hajj-page-title">
            <div class="qf-container">
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Hajj', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h1 id="hajj-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
                <p><?php esc_html_e( 'Compare Hajj options by duration, accommodation, Maktab or category, stay plan, inclusions and air-ticket status.', 'qafala-pixel' ); ?></p>
                <div class="qf-hero-actions">
                    <a class="qf-btn qf-btn-green qf-btn-lg" href="#packages"><?php esc_html_e( 'View Hajj packages', 'qafala-pixel' ); ?></a>
                    <a class="qf-btn qf-btn-white qf-btn-lg" href="#lead"><?php esc_html_e( 'Request consultation', 'qafala-pixel' ); ?></a>
                </div>
            </div>
        </section>

        <?php if ( trim( get_the_content() ) ) : ?>
            <section class="qf-section qf-container">
                <article class="qf-content-card">
                    <div class="qf-entry"><?php the_content(); ?></div>
                </article>
            </section>
        <?php endif; ?>

        <section id="packages" class="qf-section qf-container" aria-labelledby="hajj-packages-title">
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Available Options', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="hajj-packages-title"><?php esc_html_e( 'Choose an UpComing Hajj package direction', 'qafala-pixel' ); ?></h2>
                </div>
                <p><?php esc_html_e( 'Prices, dates, hotel names and final availability should be reconfirmed with an advisor before booking.', 'qafala-pixel' ); ?></p>
            </div>

            <?php $qafala_hajj_packages = qafala_pixel_query_packages( -1, 'hajj' ); ?>
            <?php if ( $qafala_hajj_packages->have_posts() ) : ?>
                <div class="qf-packages-grid">
                    <?php while ( $qafala_hajj_packages->have_posts() ) : ?>
                        <?php $qafala_hajj_packages->the_post(); ?>
                        <?php get_template_part( 'template-parts/package-card' ); ?>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="qf-content-card">
                    <h3><?php esc_html_e( 'Hajj options are being updated', 'qafala-pixel' ); ?></h3>
                    <p><?php esc_html_e( 'Send an enquiry with your departure city, traveller count and preferred duration for current availability.', 'qafala-pixel' ); ?></p>
                    <a class="qf-btn qf-btn-green" href="#lead"><?php esc_html_e( 'Ask an advisor', 'qafala-pixel' ); ?></a>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </section>

        <section class="qf-section qf-container" aria-labelledby="hajj-checks-title">
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Before You Decide', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="hajj-checks-title"><?php esc_html_e( 'Review the details that shape your Hajj experience', 'qafala-pixel' ); ?></h2>
                </div>
            </div>
            <div class="qf-benefit-grid qf-light-benefits">
                <div><span aria-hidden="true">01</span><h3><?php esc_html_e( 'Maktab and category', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Confirm the stated category and understand that final allocation remains subject to official confirmation.', 'qafala-pixel' ); ?></p></div>
                <div><span aria-hidden="true">02</span><h3><?php esc_html_e( 'Hotels and distances', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Review Makkah and Madinah hotel details, room sharing, board basis and approximate distances.', 'qafala-pixel' ); ?></p></div>
                <div><span aria-hidden="true">03</span><h3><?php esc_html_e( 'Included and excluded', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Check Qurbani, meals, transfers, air tickets and any optional room or transport upgrades.', 'qafala-pixel' ); ?></p></div>
                <div><span aria-hidden="true">04</span><h3><?php esc_html_e( 'Dates and documents', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Confirm the current travel schedule, payment milestones and document requirements before proceeding.', 'qafala-pixel' ); ?></p></div>
            </div>
        </section>

        <section class="qf-section qf-container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => __( 'Request current Hajj availability.', 'qafala-pixel' ),
                    'text'  => __( 'Share your city, number of travellers, preferred duration and budget so an advisor can discuss suitable options.', 'qafala-pixel' ),
                )
            );
            ?>
        </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
