<?php
/**
 * Template Name: Contact
 *
 * @package QafalaPixel
 */

get_header();

$qafala_phone           = qafala_pixel_get_option( 'phone', '' );
$qafala_secondary_phone = qafala_pixel_get_option( 'secondary_phone', '' );
$qafala_whatsapp        = qafala_pixel_get_option( 'whatsapp', '' );
$qafala_email           = qafala_pixel_get_option( 'email', '' );
$qafala_address         = qafala_pixel_get_option( 'address', '' );
$qafala_socials         = qafala_pixel_social_links();
?>
<main id="primary" class="qf-main">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>
        <section class="qf-inner-hero qf-contact-hero" aria-labelledby="contact-page-title">
            <div class="qf-container">
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Contact', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h1 id="contact-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
                <p><?php esc_html_e( 'Speak with our team about Hajj packages, Umrah planning, accommodation preferences, flights, transport and document requirements.', 'qafala-pixel' ); ?></p>
                <?php if ( $qafala_phone || $qafala_whatsapp ) : ?>
                    <div class="qf-hero-actions">
                        <?php if ( $qafala_phone ) : ?><a class="qf-btn qf-btn-green qf-btn-lg" href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a><?php endif; ?>
                        <?php if ( $qafala_whatsapp ) : ?><a class="qf-btn qf-btn-white qf-btn-lg" href="<?php echo esc_url( qafala_pixel_whatsapp_link( __( 'Assalam o Alaikum, I would like information about a Hajj or Umrah package.', 'qafala-pixel' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp advisor', 'qafala-pixel' ); ?></a><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php if ( trim( get_the_content() ) ) : ?>
            <section class="qf-section qf-container">
                <article class="qf-content-card">
                    <div class="qf-entry"><?php the_content(); ?></div>
                </article>
            </section>
        <?php endif; ?>

        <section class="qf-section qf-container" aria-labelledby="contact-options-title">
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Talk to Us', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="contact-options-title"><?php esc_html_e( 'Choose the contact option that suits you', 'qafala-pixel' ); ?></h2>
                </div>
                <p><?php esc_html_e( 'Include your departure city, preferred dates and number of travellers so the team can respond more clearly.', 'qafala-pixel' ); ?></p>
            </div>

            <?php if ( $qafala_phone || $qafala_secondary_phone || $qafala_whatsapp || $qafala_email || $qafala_address ) : ?>
                <div class="qf-contact-grid">
                    <?php if ( $qafala_phone || $qafala_secondary_phone ) : ?>
                        <article class="qf-contact-card">
                            <!-- <span aria-hidden="true">01</span> -->
                            <h3><?php esc_html_e( 'Call', 'qafala-pixel' ); ?></h3>
                            <?php if ( $qafala_phone ) : ?><p><a href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a></p><?php endif; ?>
                            <?php if ( $qafala_secondary_phone ) : ?><p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $qafala_secondary_phone ) ); ?>"><?php echo esc_html( $qafala_secondary_phone ); ?></a></p><?php endif; ?>
                        </article>
                    <?php endif; ?>
                    <?php if ( $qafala_whatsapp ) : ?>
                        <article class="qf-contact-card">
                            <!-- <span aria-hidden="true">02</span> -->
                            <h3><?php esc_html_e( 'WhatsApp', 'qafala-pixel' ); ?></h3>
                            <p><a href="<?php echo esc_url( qafala_pixel_whatsapp_link( __( 'Assalam o Alaikum, I would like help planning my pilgrimage.', 'qafala-pixel' ) ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $qafala_whatsapp ); ?></a></p>
                        </article>
                    <?php endif; ?>
                    <?php if ( $qafala_email ) : ?>
                        <article class="qf-contact-card">
                            <!-- <span aria-hidden="true">03</span> -->
                            <h3><?php esc_html_e( 'Email', 'qafala-pixel' ); ?></h3>
                            <p><a href="mailto:<?php echo esc_attr( antispambot( $qafala_email ) ); ?>"><?php echo esc_html( antispambot( $qafala_email ) ); ?></a></p>
                        </article>
                    <?php endif; ?>
                    <?php if ( $qafala_address ) : ?>
                        <article class="qf-contact-card">
                            <!-- <span aria-hidden="true">04</span> -->
                            <h3><?php esc_html_e( 'Office', 'qafala-pixel' ); ?></h3>
                            <p><?php echo nl2br( esc_html( $qafala_address ) ); ?></p>
                        </article>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ( $qafala_socials ) : ?>
                <div class="qf-contact-socials" aria-label="<?php esc_attr_e( 'Qafala social media links', 'qafala-pixel' ); ?>">
                    <strong><?php esc_html_e( 'Follow Qafala-e-Hijaz', 'qafala-pixel' ); ?></strong>
                    <div>
                        <?php foreach ( $qafala_socials as $social ) : ?>
                            <a class="qf-chip qf-chip-primary" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social['label'] ); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <section class="qf-section qf-container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => __( 'Send your Hajj or Umrah enquiry.', 'qafala-pixel' ),
                    'text'  => __( 'Share your travel type, preferred dates, departure city, number of travellers and budget.', 'qafala-pixel' ),
                )
            );
            ?>
        </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
