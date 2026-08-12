<?php
/**
 * Default page template.
 *
 * Used for editable pages such as Privacy Policy and Terms of Service.
 *
 * @package QafalaPixel
 */

get_header();
?>
<main id="primary" class="qf-main qf-page">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>
        <section class="qf-inner-hero" aria-labelledby="page-title-<?php the_ID(); ?>">
            <div class="qf-container">
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Qafala-e-Hijaz', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h1 id="page-title-<?php the_ID(); ?>"><?php echo esc_html( get_the_title() ); ?></h1>
            </div>
        </section>

        <section class="qf-section qf-container">
            <article <?php post_class( 'qf-content-card' ); ?>>
                <div class="qf-entry">
                    <?php the_content(); ?>
                </div>
                <?php
                wp_link_pages(
                    array(
                        'before' => '<nav class="qf-pagination" aria-label="' . esc_attr__( 'Page sections', 'qafala-pixel' ) . '">',
                        'after'  => '</nav>',
                    )
                );
                ?>
            </article>
        </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
