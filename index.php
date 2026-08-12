<?php
/**
 * Fallback index and pilgrim-resources archive.
 *
 * @package QafalaPixel
 */

get_header();

$qafala_title       = __( 'Pilgrim Resources', 'qafala-pixel' );
$qafala_description = __( 'Practical Hajj and Umrah articles, preparation notes and travel guidance for pilgrims from Pakistan.', 'qafala-pixel' );

if ( is_home() ) {
    $qafala_posts_page = absint( get_option( 'page_for_posts' ) );
    if ( $qafala_posts_page ) {
        $qafala_title = get_the_title( $qafala_posts_page );
    }
} elseif ( is_search() ) {
    $qafala_title = sprintf(
        /* translators: %s: Search query. */
        __( 'Search results for “%s”', 'qafala-pixel' ),
        get_search_query()
    );
    $qafala_description = __( 'Browse matching Hajj and Umrah information from Qafala-e-Hijaz.', 'qafala-pixel' );
} elseif ( is_archive() ) {
    $qafala_title = wp_strip_all_tags( get_the_archive_title() );
    if ( get_the_archive_description() ) {
        $qafala_description = get_the_archive_description();
    }
}
?>
<main id="primary" class="qf-main">
    <section class="qf-inner-hero" aria-labelledby="qafala-index-title">
        <div class="qf-container">
            <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Hajj & Umrah', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
            <h1 id="qafala-index-title"><?php echo esc_html( $qafala_title ); ?></h1>
            <div class="qf-entry"><?php echo wp_kses_post( wpautop( $qafala_description ) ); ?></div>
        </div>
    </section>

    <section class="qf-section qf-container" aria-label="<?php esc_attr_e( 'Published resources', 'qafala-pixel' ); ?>">
        <?php if ( have_posts() ) : ?>
            <div class="qf-guide-grid">
                <?php while ( have_posts() ) : ?>
                    <?php the_post(); ?>
                    <article <?php post_class( 'qf-content-card' ); ?>>
                        <p class="qf-section-label"><?php echo esc_html( get_the_date() ); ?></p>
                        <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
                        <div class="qf-entry"><?php the_excerpt(); ?></div>
                        <a class="qf-btn qf-btn-outline" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Read guide', 'qafala-pixel' ); ?></a>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="qf-pagination">
                <?php
                the_posts_pagination(
                    array(
                        'aria_label' => __( 'Resource pagination', 'qafala-pixel' ),
                    )
                );
                ?>
            </div>
        <?php else : ?>
            <div class="qf-content-card">
                <h2><?php esc_html_e( 'No resources found', 'qafala-pixel' ); ?></h2>
                <p><?php esc_html_e( 'Try another search, browse the package options, or speak with our team for Hajj and Umrah guidance.', 'qafala-pixel' ); ?></p>
                <div class="qf-hero-actions">
                    <a class="qf-btn qf-btn-green" href="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>"><?php esc_html_e( 'Browse packages', 'qafala-pixel' ); ?></a>
                    <a class="qf-btn qf-btn-outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact us', 'qafala-pixel' ); ?></a>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php
get_footer();
