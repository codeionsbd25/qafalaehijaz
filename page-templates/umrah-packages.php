<?php
/**
 * Template Name: Umrah Packages
 *
 * @package QafalaPixel
 */

get_header();
?>
<main id="primary" class="qf-main">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>
        <section class="qf-inner-hero qf-umrah-hero" aria-labelledby="umrah-page-title">
            <div class="qf-container">
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Umrah', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h1 id="umrah-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
                <p><?php esc_html_e( 'Explore Umrah options shaped by your dates, departure city, hotel preference, duration, room sharing and budget.', 'qafala-pixel' ); ?></p>
                <div class="qf-hero-actions">
                    <a class="qf-btn qf-btn-green qf-btn-lg" href="#packages"><?php esc_html_e( 'View Umrah packages', 'qafala-pixel' ); ?></a>
                    <a class="qf-btn qf-btn-white qf-btn-lg" href="#lead"><?php esc_html_e( 'Request custom quote', 'qafala-pixel' ); ?></a>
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

        <section id="packages" class="qf-section qf-container" aria-labelledby="umrah-packages-title">
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Package Options', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="umrah-packages-title"><?php esc_html_e( 'Find an Umrah starting point', 'qafala-pixel' ); ?></h2>
                </div>
                <p><?php esc_html_e( 'Final prices depend on travel dates, flights, hotel availability, room sharing and the services selected.', 'qafala-pixel' ); ?></p>
            </div>

            <?php $qafala_umrah_packages = qafala_pixel_query_packages( -1, 'umrah' ); ?>
            <?php if ( $qafala_umrah_packages->have_posts() ) : ?>
                <div class="qf-packages-grid">
                    <?php while ( $qafala_umrah_packages->have_posts() ) : ?>
                        <?php $qafala_umrah_packages->the_post(); ?>
                        <?php get_template_part( 'template-parts/package-card' ); ?>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="qf-content-card">
                    <h3><?php esc_html_e( 'Tell us how you would like to travel', 'qafala-pixel' ); ?></h3>
                    <p><?php esc_html_e( 'Send your dates, city, group size and hotel preference for current Umrah options.', 'qafala-pixel' ); ?></p>
                    <a class="qf-btn qf-btn-green" href="#lead"><?php esc_html_e( 'Request a quote', 'qafala-pixel' ); ?></a>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </section>

        <section class="qf-section qf-container" aria-labelledby="umrah-process-title">
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Plan Clearly', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="umrah-process-title"><?php esc_html_e( 'Four steps to a more relevant quotation', 'qafala-pixel' ); ?></h2>
                </div>
            </div>
            <div class="qf-process">
                <div><span aria-hidden="true">01</span><h3><?php esc_html_e( 'Share your dates', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Mention your preferred month, departure city and number of travellers.', 'qafala-pixel' ); ?></p></div>
                <div><span aria-hidden="true">02</span><h3><?php esc_html_e( 'Choose hotel needs', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Explain your hotel category, distance, room-sharing and meal preferences.', 'qafala-pixel' ); ?></p></div>
                <div><span aria-hidden="true">03</span><h3><?php esc_html_e( 'Review the quotation', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Check hotel availability, flights, visa support, transfers, inclusions and exclusions.', 'qafala-pixel' ); ?></p></div>
                <div><span aria-hidden="true">04</span><h3><?php esc_html_e( 'Confirm next steps', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Review documents, final price, payment terms and the confirmed travel plan.', 'qafala-pixel' ); ?></p></div>
            </div>
        </section>

        <section class="qf-section qf-container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => __( 'Request a custom Umrah quotation.', 'qafala-pixel' ),
                    'text'  => __( 'Share your departure city, dates, hotel preference, group size and budget for suitable options.', 'qafala-pixel' ),
                )
            );
            ?>
        </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
