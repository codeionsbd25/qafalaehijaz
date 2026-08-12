<?php
/**
 * Package card.
 *
 * @package QafalaPixel
 */

$post_id       = get_the_ID();
$badge         = qafala_pixel_meta( $post_id, 'badge', '' );
$subtitle      = qafala_pixel_meta( $post_id, 'subtitle', '' );
$price_row     = qafala_pixel_package_primary_currency_row( $post_id );
$duration      = qafala_pixel_meta( $post_id, 'nights', '' );
$hotel         = qafala_pixel_meta( $post_id, 'hotel', '' );
$maktab        = qafala_pixel_meta( $post_id, 'maktab', '' );
$departure     = qafala_pixel_meta( $post_id, 'departure_city', '' );
$air_note      = qafala_pixel_meta( $post_id, 'air_note', '' );
$highlights    = array_slice( qafala_pixel_lines( qafala_pixel_meta( $post_id, 'highlights', '' ) ), 0, 2 );
$package_terms = get_the_terms( $post_id, 'qafala_package_type' );
$package_type  = '';

if ( $package_terms && ! is_wp_error( $package_terms ) ) {
    foreach ( $package_terms as $package_term ) {
        if ( in_array( $package_term->slug, array( 'hajj', 'umrah' ), true ) ) {
            $package_type = $package_term->name;
            break;
        }
    }
}
?>
<article <?php post_class( 'qf-package-card' ); ?>>
    <a class="qf-package-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'qafala-pixel' ), get_the_title() ) ); ?>">
        <?php
        echo qafala_pixel_package_image_markup(
            $post_id,
            'qafala-package-card',
            'qf-package-image',
            array(
                'loading' => 'lazy',
                'alt'     => sprintf(
                    /* translators: %s: package title. */
                    __( '%s pilgrimage package', 'qafala-pixel' ),
                    get_the_title( $post_id )
                ),
            )
        );
        ?>

        <span class="qf-package-badges">
            <?php if ( $package_type ) : ?><span class="qf-chip qf-chip-deep"><?php echo esc_html( $package_type ); ?></span><?php endif; ?>
            <?php if ( $badge ) : ?><span class="qf-chip qf-chip-gold"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
        </span>
    </a>

    <div class="qf-package-content">
        <?php if ( $duration || $maktab || $departure ) : ?>
            <div class="qf-package-meta">
                <?php if ( $duration ) : ?><span class="qf-chip"><?php echo esc_html( $duration ); ?></span><?php endif; ?>
                <?php if ( $maktab ) : ?><span class="qf-chip"><?php echo esc_html( $maktab ); ?></span><?php endif; ?>
                <?php if ( $departure ) : ?><span class="qf-chip"><?php echo esc_html( $departure ); ?></span><?php endif; ?>
            </div>
        <?php endif; ?>

        <h3 class="qf-package-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <?php if ( $subtitle ) : ?><p class="qf-package-subtitle"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>

        <div class="qf-package-price-row">
            <div>
                <span class="qf-package-price-label"><?php esc_html_e( 'From', 'qafala-pixel' ); ?></span>
                <?php echo qafala_pixel_currency_price_markup( $price_row, array( 'class' => 'qf-package-price', 'empty_label' => __( 'Not Avaialable', 'qafala-pixel' ) ) ); ?>
            </div>
        </div>

        <?php if ( $hotel || $highlights || $air_note ) : ?>
            <div class="qf-package-features">
                <?php if ( $hotel ) : ?><span class="qf-chip qf-chip-primary"><?php echo esc_html( $hotel ); ?></span><?php endif; ?>
                <?php foreach ( $highlights as $highlight ) : ?>
                    <span class="qf-chip qf-chip-primary"><?php echo esc_html( $highlight ); ?></span>
                <?php endforeach; ?>
                <?php if ( $air_note ) : ?><span class="qf-chip qf-chip-warning"><?php echo esc_html( $air_note ); ?></span><?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="qf-package-actions">
            <a class="qf-btn qf-btn-green qf-btn-sm" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View Package', 'qafala-pixel' ); ?></a>
            <?php if ( qafala_pixel_get_option( 'whatsapp', '' ) ) : ?><a class="qf-btn qf-btn-outline qf-btn-sm" href="<?php echo esc_url( qafala_pixel_whatsapp_link( 'Assalam o Alaikum, I want details for ' . get_the_title() ) ); ?>"><?php esc_html_e( 'Ask on WhatsApp', 'qafala-pixel' ); ?></a><?php endif; ?>
        </div>
    </div>
</article>
