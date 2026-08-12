<?php
/**
 * Template Name: About
 *
 * @package QafalaPixel
 */

get_header();
?>
<main id="primary" class="qf-main">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>
        <section class="qf-inner-hero qf-about-hero" aria-labelledby="about-page-title">
            <div class="qf-container">
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'About Qafala-e-Hijaz', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h1 id="about-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
                <p><?php esc_html_e( 'Pilgrimage planning centred on clear information, attentive service and practical support for Hajj and Umrah travellers from Pakistan.', 'qafala-pixel' ); ?></p>
            </div>
        </section>

        <?php if ( trim( get_the_content() ) ) : ?>
            <section class="qf-section qf-container" aria-labelledby="about-introduction-title">
                <article class="qf-content-card">
                    <h2 id="about-introduction-title"><?php esc_html_e( 'Our story', 'qafala-pixel' ); ?></h2>
                    <div class="qf-entry"><?php the_content(); ?></div>
                </article>
            </section>
        <?php endif; ?>

        <section class="qf-section qf-container" aria-labelledby="about-approach-title">
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Our Approach', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="about-approach-title"><?php esc_html_e( 'Thoughtful support for a sacred journey', 'qafala-pixel' ); ?></h2>
                </div>
                <p><?php esc_html_e( 'Every enquiry begins with your dates, departure city, group needs and accommodation preferences.', 'qafala-pixel' ); ?></p>
            </div>

            <div class="qf-about-grid">
                <div>
                    <h3><?php esc_html_e( 'Clear package guidance', 'qafala-pixel' ); ?></h3>
                    <p><?php esc_html_e( 'We help pilgrims understand duration, hotel category, distance, room sharing, inclusions, exclusions and flight arrangements before they proceed.', 'qafala-pixel' ); ?></p>
                </div>
                <div>
                    <h3><?php esc_html_e( 'Personal planning support', 'qafala-pixel' ); ?></h3>
                    <p><?php esc_html_e( 'Families, groups and elderly travellers can discuss their practical requirements with an advisor before package availability is confirmed.', 'qafala-pixel' ); ?></p>
                </div>
            </div>
        </section>

        <section class="qf-services-band" aria-labelledby="about-values-title">
            <div class="qf-container">
                <div class="qf-section-label qf-light"><span aria-hidden="true"></span><?php esc_html_e( 'What Matters', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h2 id="about-values-title"><?php esc_html_e( 'Confidence comes from knowing what to expect.', 'qafala-pixel' ); ?></h2>
                <div class="qf-benefit-grid">
                    <div><span aria-hidden="true">01</span><h3><?php esc_html_e( 'Clear information', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Package facts and important exclusions are presented in plain language.', 'qafala-pixel' ); ?></p></div>
                    <div><span aria-hidden="true">02</span><h3><?php esc_html_e( 'Hajj expertise', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Maktab, stay-plan and ritual-day arrangements are discussed before confirmation.', 'qafala-pixel' ); ?></p></div>
                    <div><span aria-hidden="true">03</span><h3><?php esc_html_e( 'Flexible Umrah planning', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Travel dates, hotel level, duration and room sharing can be considered together.', 'qafala-pixel' ); ?></p></div>
                    <div><span aria-hidden="true">04</span><h3><?php esc_html_e( 'Human support', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'An advisor can answer questions about documents, flights and the next booking steps.', 'qafala-pixel' ); ?></p></div>
                </div>
            </div>
        </section>

        <section class="qf-section qf-container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => __( 'Plan your journey with our team.', 'qafala-pixel' ),
                    'text'  => __( 'Tell us whether you are planning Hajj or Umrah and share your preferred dates, city and group size.', 'qafala-pixel' ),
                )
            );
            ?>
        </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
