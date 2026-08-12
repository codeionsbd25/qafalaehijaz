<?php
/**
 * Package archive.
 *
 * @package QafalaPixel
 */

get_header();

$selected = array(
    'package_type' => isset( $_GET['package_type'] ) ? sanitize_title( wp_unslash( $_GET['package_type'] ) ) : '',
    'city'         => isset( $_GET['city'] ) ? sanitize_title( wp_unslash( $_GET['city'] ) ) : '',
    'duration'     => isset( $_GET['duration'] ) ? sanitize_key( wp_unslash( $_GET['duration'] ) ) : '',
    'budget'       => isset( $_GET['budget'] ) ? sanitize_key( wp_unslash( $_GET['budget'] ) ) : '',
    'hotel'        => isset( $_GET['hotel'] ) ? sanitize_text_field( wp_unslash( $_GET['hotel'] ) ) : '',
    'month'        => isset( $_GET['month'] ) ? sanitize_text_field( wp_unslash( $_GET['month'] ) ) : '',
    'sort'         => isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'recommended',
);

$package_types = get_terms(
    array(
        'taxonomy'   => 'qafala_package_type',
        'hide_empty' => false,
        'slug'       => array( 'hajj', 'umrah' ),
    )
);
$cities = get_terms(
    array(
        'taxonomy'   => 'qafala_departure_city',
        'hide_empty' => false,
    )
);

$render_filters = static function ( $prefix ) use ( $selected, $package_types, $cities ) {
    ?>
    <div class="filter-group">
        <label class="filter-group__title" for="<?php echo esc_attr( $prefix ); ?>-type"><?php esc_html_e( 'Journey type', 'qafala-pixel' ); ?></label>
        <select class="form-select" id="<?php echo esc_attr( $prefix ); ?>-type" name="package_type">
            <option value=""><?php esc_html_e( 'Hajj and Umrah', 'qafala-pixel' ); ?></option>
            <?php if ( ! is_wp_error( $package_types ) ) : ?>
                <?php foreach ( $package_types as $term ) : ?>
                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $selected['package_type'], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="filter-group">
        <label class="filter-group__title" for="<?php echo esc_attr( $prefix ); ?>-city"><?php esc_html_e( 'Departure city', 'qafala-pixel' ); ?></label>
        <select class="form-select" id="<?php echo esc_attr( $prefix ); ?>-city" name="city">
            <option value=""><?php esc_html_e( 'Any city', 'qafala-pixel' ); ?></option>
            <?php if ( ! is_wp_error( $cities ) ) : ?>
                <?php foreach ( $cities as $term ) : ?>
                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $selected['city'], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="filter-group">
        <label class="filter-group__title" for="<?php echo esc_attr( $prefix ); ?>-duration"><?php esc_html_e( 'Duration', 'qafala-pixel' ); ?></label>
        <select class="form-select" id="<?php echo esc_attr( $prefix ); ?>-duration" name="duration">
            <option value=""><?php esc_html_e( 'Any duration', 'qafala-pixel' ); ?></option>
            <option value="14" <?php selected( $selected['duration'], '14' ); ?>><?php esc_html_e( 'Up to 14 days', 'qafala-pixel' ); ?></option>
            <option value="21" <?php selected( $selected['duration'], '21' ); ?>><?php esc_html_e( 'Up to 21 days', 'qafala-pixel' ); ?></option>
            <option value="30" <?php selected( $selected['duration'], '30' ); ?>><?php esc_html_e( 'Up to 30 days', 'qafala-pixel' ); ?></option>
            <option value="40plus" <?php selected( $selected['duration'], '40plus' ); ?>><?php esc_html_e( 'More than 30 days', 'qafala-pixel' ); ?></option>
        </select>
    </div>

    <div class="filter-group">
        <label class="filter-group__title" for="<?php echo esc_attr( $prefix ); ?>-budget"><?php esc_html_e( 'Budget (PKR)', 'qafala-pixel' ); ?></label>
        <select class="form-select" id="<?php echo esc_attr( $prefix ); ?>-budget" name="budget">
            <option value=""><?php esc_html_e( 'Any budget', 'qafala-pixel' ); ?></option>
            <option value="500000" <?php selected( $selected['budget'], '500000' ); ?>><?php esc_html_e( 'Up to 500,000', 'qafala-pixel' ); ?></option>
            <option value="1500000" <?php selected( $selected['budget'], '1500000' ); ?>><?php esc_html_e( 'Up to 1,500,000', 'qafala-pixel' ); ?></option>
            <option value="3000000" <?php selected( $selected['budget'], '3000000' ); ?>><?php esc_html_e( 'Up to 3,000,000', 'qafala-pixel' ); ?></option>
            <option value="above3000000" <?php selected( $selected['budget'], 'above3000000' ); ?>><?php esc_html_e( 'Above 3,000,000', 'qafala-pixel' ); ?></option>
        </select>
    </div>

    <div class="filter-group">
        <label class="filter-group__title" for="<?php echo esc_attr( $prefix ); ?>-hotel"><?php esc_html_e( 'Hotel category', 'qafala-pixel' ); ?></label>
        <select class="form-select" id="<?php echo esc_attr( $prefix ); ?>-hotel" name="hotel">
            <option value=""><?php esc_html_e( 'Any category', 'qafala-pixel' ); ?></option>
            <?php foreach ( array( 'Economy', '3-Star', '4-Star', '5-Star' ) as $hotel ) : ?>
                <option value="<?php echo esc_attr( $hotel ); ?>" <?php selected( $selected['hotel'], $hotel ); ?>><?php echo esc_html( $hotel ); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php
};
?>

<main id="primary" class="site-main">
    <header class="archive-hero qf-archive-hero--image">
        <div class="container">
            <nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'qafala-pixel' ); ?>">
                <ol class="breadcrumb">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'qafala-pixel' ); ?></a></li>
                    <li class="breadcrumb__sep" aria-hidden="true">/</li>
                    <li aria-current="page"><?php esc_html_e( 'Packages', 'qafala-pixel' ); ?></li>
                </ol>
            </nav>
            <span class="section-heading__label"><?php esc_html_e( 'Hajj & Umrah', 'qafala-pixel' ); ?></span>
            <h1 class="archive-hero__title"><?php esc_html_e( 'Pilgrimage packages from Pakistan', 'qafala-pixel' ); ?></h1>
            <h1 class="archive-hero__title"><?php // esc_html_e( 'Pilgrimage packages from Pakistan', 'qafala-pixel' ); ?></h1>
            <div class="archive-hero__intro">
                <p><?php esc_html_e( 'Compare Hajj and Umrah options by price, duration, hotel category and departure city. Each package clearly presents its stay plan, inclusions, exclusions and air-ticket status.', 'qafala-pixel' ); ?></p>
            </div>
        </div>
    </header>

    <section class="archive-content section--cream" aria-label="<?php esc_attr_e( 'Package results', 'qafala-pixel' ); ?>">
        <div class="container">
            <div class="filter-layout">
                <aside class="filter-sidebar" aria-label="<?php esc_attr_e( 'Filter packages', 'qafala-pixel' ); ?>">
                    <h2><?php esc_html_e( 'Filter packages', 'qafala-pixel' ); ?></h2>
                    <form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>">
                        <?php $render_filters( 'desktop-filter' ); ?>
                        <input type="hidden" name="sort" value="<?php echo esc_attr( $selected['sort'] ); ?>">
                        <button type="submit" class="btn btn--primary btn--block"><?php esc_html_e( 'Apply filters', 'qafala-pixel' ); ?></button>
                        <a class="btn btn--secondary btn--block filter-clear" href="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>"><?php esc_html_e( 'Clear filters', 'qafala-pixel' ); ?></a>
                    </form>
                </aside>

                <div class="archive-results">
                    <button type="button" class="btn btn--secondary filter-mobile-btn" data-filter-open aria-haspopup="dialog">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                        <?php esc_html_e( 'Filters', 'qafala-pixel' ); ?>
                    </button>

                    <?php
                    $active_labels = array();
                    if ( $selected['package_type'] ) {
                        $active_labels[] = ucfirst( $selected['package_type'] );
                    }
                    if ( $selected['city'] ) {
                        $active_labels[] = ucwords( str_replace( '-', ' ', $selected['city'] ) );
                    }
                    if ( $selected['hotel'] ) {
                        $active_labels[] = $selected['hotel'];
                    }
                    if ( $selected['month'] ) {
                        $active_labels[] = ucwords( str_replace( '-', ' ', $selected['month'] ) );
                    }
                    ?>
                    <?php if ( $active_labels ) : ?>
                        <div class="filter-pills" aria-label="<?php esc_attr_e( 'Active filters', 'qafala-pixel' ); ?>">
                            <?php foreach ( $active_labels as $label ) : ?>
                                <span class="filter-pill"><?php echo esc_html( $label ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="archive-toolbar">
                        <p class="archive-toolbar__count">
                            <?php
                            printf(
                                esc_html( _n( '%s package found', '%s packages found', (int) $GLOBALS['wp_query']->found_posts, 'qafala-pixel' ) ),
                                esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) )
                            );
                            ?>
                        </p>
                        <form class="archive-toolbar__sort" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>">
                            <?php foreach ( $selected as $key => $value ) : ?>
                                <?php if ( 'sort' !== $key && '' !== $value ) : ?>
                                    <input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <label for="package-sort"><?php esc_html_e( 'Sort by:', 'qafala-pixel' ); ?></label>
                            <select id="package-sort" name="sort" data-auto-submit>
                                <option value="recommended" <?php selected( $selected['sort'], 'recommended' ); ?>><?php esc_html_e( 'Recommended', 'qafala-pixel' ); ?></option>
                                <option value="price_asc" <?php selected( $selected['sort'], 'price_asc' ); ?>><?php esc_html_e( 'Price: low to high', 'qafala-pixel' ); ?></option>
                                <option value="price_desc" <?php selected( $selected['sort'], 'price_desc' ); ?>><?php esc_html_e( 'Price: high to low', 'qafala-pixel' ); ?></option>
                                <option value="duration" <?php selected( $selected['sort'], 'duration' ); ?>><?php esc_html_e( 'Shortest duration', 'qafala-pixel' ); ?></option>
                            </select>
                            <noscript><button class="btn btn--primary btn--sm" type="submit"><?php esc_html_e( 'Sort', 'qafala-pixel' ); ?></button></noscript>
                        </form>
                    </div>

                    <?php if ( have_posts() ) : ?>
                        <div class="package-grid package-grid--archive">
                            <?php while ( have_posts() ) : ?>
                                <?php the_post(); ?>
                                <?php get_template_part( 'template-parts/package-card' ); ?>
                            <?php endwhile; ?>
                        </div>

                        <nav class="pagination" aria-label="<?php esc_attr_e( 'Package pages', 'qafala-pixel' ); ?>">
                            <?php
                            the_posts_pagination(
                                array(
                                    'mid_size'  => 1,
                                    'prev_text' => esc_html__( 'Previous', 'qafala-pixel' ),
                                    'next_text' => esc_html__( 'Next', 'qafala-pixel' ),
                                    'add_args'  => array_filter( $selected ),
                                )
                            );
                            ?>
                        </nav>
                    <?php else : ?>
                        <div class="empty-state">
                            <span class="section-heading__label"><?php esc_html_e( 'No matches', 'qafala-pixel' ); ?></span>
                            <h2><?php esc_html_e( 'No packages match those filters yet.', 'qafala-pixel' ); ?></h2>
                            <p><?php esc_html_e( 'Clear the filters or send an inquiry and our team will help you find a suitable Hajj or Umrah option.', 'qafala-pixel' ); ?></p>
                            <div class="btn-group">
                                <a class="btn btn--secondary" href="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>"><?php esc_html_e( 'Clear filters', 'qafala-pixel' ); ?></a>
                                <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/#lead' ) ); ?>"><?php esc_html_e( 'Ask an advisor', 'qafala-pixel' ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => esc_html__( 'Need help choosing a package?', 'qafala-pixel' ),
                    'text'  => esc_html__( 'Tell us your journey, departure city, preferred dates and budget. A Qafala-e-Hijaz advisor will help you compare suitable options.', 'qafala-pixel' ),
                )
            );
            ?>
        </div>
    </section>
</main>

<div class="filter-drawer" role="dialog" aria-modal="true" aria-labelledby="mobile-filter-title">
    <div class="filter-drawer__panel" tabindex="-1">
        <div class="filter-drawer__header">
            <h2 id="mobile-filter-title"><?php esc_html_e( 'Filter packages', 'qafala-pixel' ); ?></h2>
            <button class="drawer-close" type="button" data-filter-close aria-label="<?php esc_attr_e( 'Close filters', 'qafala-pixel' ); ?>">&times;</button>
        </div>
        <form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'qafala_package' ) ); ?>">
            <?php $render_filters( 'mobile-filter' ); ?>
            <input type="hidden" name="sort" value="<?php echo esc_attr( $selected['sort'] ); ?>">
            <div class="filter-drawer__footer">
                <button class="btn btn--primary btn--block" type="submit"><?php esc_html_e( 'Show packages', 'qafala-pixel' ); ?></button>
            </div>
        </form>
    </div>
</div>

<div class="compare-tray" role="status" aria-live="polite">
    <span class="compare-tray__text"><span class="compare-tray__count">0</span> <?php esc_html_e( 'packages selected', 'qafala-pixel' ); ?></span>
    <button class="btn btn--white btn--sm" type="button" data-compare-clear><?php esc_html_e( 'Clear selection', 'qafala-pixel' ); ?></button>
</div>

<?php get_footer(); ?>
