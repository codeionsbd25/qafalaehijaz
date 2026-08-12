<?php
/**
 * Front page.
 *
 * @package QafalaPixel
 */

get_header();

$qafala_archive_url = get_post_type_archive_link('qafala_package');

if (!$qafala_archive_url) {
    $qafala_archive_url = home_url('/packages/');
}

$qafala_packages = new WP_Query(
    array(
        'post_type' => 'qafala_package',
        'posts_per_page' => 6,
        'post_status' => 'publish',
        'orderby' => 'menu_order date',
        'order' => 'ASC',
        'tax_query' => array(
            array(
                'taxonomy' => 'qafala_package_type',
                'field' => 'slug',
                'terms' => array('hajj', 'umrah'),
            ),
        ),
    )
);

/*
 * Find the package marked as Featured Package.
 */
$qafala_featured_query = new WP_Query(
    array(
        'post_type' => 'qafala_package',
        'posts_per_page' => 1,
        'post_status' => 'publish',

        'meta_query' => array(
            array(
                'key' => '_qf_featured',
                'value' => '1',
                'compare' => '=',
            ),
        ),

        'tax_query' => array(
            array(
                'taxonomy' => 'qafala_package_type',
                'field' => 'slug',
                'terms' => array('hajj', 'umrah'),
            ),
        ),

        'orderby' => array(
            'menu_order' => 'ASC',
            'date' => 'DESC',
        ),
    )
);

if (!empty($qafala_featured_query->posts)) {
    $qafala_featured_post = $qafala_featured_query->posts[0];
} else {
    $qafala_featured_post = !empty($qafala_packages->posts)
        ? $qafala_packages->posts[0]
        : null;
}

$qafala_featured_id = $qafala_featured_post
    ? $qafala_featured_post->ID
    : 0;

$qafala_phone = qafala_pixel_get_option('phone', '');
?>
<main class="qf-main">
    <section class="qf-hero" aria-labelledby="qf-hero-title">
        <div class="qf-hero-pattern" aria-hidden="true">
            <svg viewBox="0 0 400 400" fill="none">
                <path d="M200 40 360 200 200 360 40 200Z" />
                <path d="M200 80 320 200 200 320 80 200Z" />
                <path d="M200 120 280 200 200 280 120 200Z" />
            </svg>
        </div>
        <div class="qf-container qf-container-wide qf-hero-grid">
            <div class="qf-hero-copy">
                <p class="qf-eyebrow">
                    <?php echo esc_html(qafala_pixel_get_option('hero_eyebrow', "Pakistan's trusted Hajj and Umrah specialists · Since 2006")); ?>
                </p>
                <!-- <h1 id="qf-hero-title"><?php // echo esc_html( qafala_pixel_get_option( 'hero_title', 'Plan your sacred journey with clarity, care and confidence.' ) ); ?></h1> -->
                <h1 id="qf-hero-title">Plan your <span style="color: #c9a227;">sacred journey with clarity</span>, care
                    and confidence.</h1>
                <p class="qf-hero-text">
                    <?php echo esc_html(qafala_pixel_get_option('hero_text', 'Hajj and Umrah packages with clear pricing, guided support and thoughtful care for pilgrims from Pakistan.')); ?>
                </p>
                <div class="qf-hero-actions">
                    <a class="qf-btn qf-btn-green"
                        href="<?php echo esc_url( home_url( '/packages/' . $qafala_archive_url ) ); ?>"><?php esc_html_e('Explore Packages', 'qafala-pixel'); ?></a>
                    <a class="qf-btn qf-btn-ghost"
                        href="#lead"><?php esc_html_e('Get a Free Consultation', 'qafala-pixel'); ?></a>
                </div>
                <a class="qf-hero-planner-link" href="#journey-planner">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m12 2 3 7h7l-5.5 4 2 7L12 16l-6.5 4 2-7L2 9h7Z" />
                    </svg>
                    <?php esc_html_e('Use the Journey Planner', 'qafala-pixel'); ?>
                </a>
            </div>

            <aside class="qf-hero-featured" aria-label="<?php esc_attr_e('Featured package', 'qafala-pixel'); ?>">
                <div class="qf-hero-featured-media">
                    <?php if ( $qafala_featured_id ) : ?>
                        <?php
                        echo qafala_pixel_package_image_markup(
                            $qafala_featured_id,
                            'qafala-package-card',
                            'qf-hero-featured-image',
                            array(
                                'loading'       => 'eager',
                                'fetchpriority' => 'high',
                                'alt'           => sprintf(
                                    /* translators: %s: featured package title. */
                                    __( 'Featured package: %s', 'qafala-pixel' ),
                                    get_the_title( $qafala_featured_id )
                                ),
                            )
                        );
                        ?>
                    <?php else : ?>
                        <?php echo qafala_pixel_theme_image_markup( 'package-umrah-essential', 'qf-hero-featured-image', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
                    <?php endif; ?>
                </div>
                <div class="qf-hero-featured-body">
                    <p class="qf-hero-featured-label"><?php esc_html_e('Featured · Hajj & Umrah', 'qafala-pixel'); ?>
                    </p>
                    <?php if ($qafala_featured_id): ?>
                        <h2><a
                                href="<?php echo esc_url(get_permalink($qafala_featured_id)); ?>"><?php echo esc_html(get_the_title($qafala_featured_id)); ?></a>
                        </h2>
                        <p class="qf-hero-featured-price">
                            <?php echo qafala_pixel_currency_price_markup(qafala_pixel_package_primary_currency_row($qafala_featured_id), array('empty_label' => __('Ask for quote', 'qafala-pixel'))); ?>
                        </p>
                        <div class="qf-hero-featured-chips">
                            <?php if (qafala_pixel_meta($qafala_featured_id, 'nights', '')): ?><span
                                    class="qf-chip qf-chip-gold"><?php echo esc_html(qafala_pixel_meta($qafala_featured_id, 'nights', '')); ?></span><?php endif; ?>
                            <?php if (qafala_pixel_meta($qafala_featured_id, 'hotel', '')): ?><span
                                    class="qf-chip"><?php echo esc_html(qafala_pixel_meta($qafala_featured_id, 'hotel', '')); ?></span><?php endif; ?>
                            <?php if (qafala_pixel_meta($qafala_featured_id, 'departure_city', '')): ?><span
                                    class="qf-chip qf-chip-primary"><?php echo esc_html(qafala_pixel_meta($qafala_featured_id, 'departure_city', '')); ?></span><?php endif; ?>
                        </div>
                        <a class="qf-btn qf-btn-green qf-btn-full qf-btn-sm"
                            href="<?php echo esc_url(get_permalink($qafala_featured_id)); ?>"><?php esc_html_e('View Package', 'qafala-pixel'); ?></a>
                    <?php else: ?>
                        <h2><?php esc_html_e('Hajj and Umrah journeys from Pakistan', 'qafala-pixel'); ?></h2>
                        <p class="qf-hero-featured-copy">
                            <?php esc_html_e('Please speak with our team for current Hajj and Umrah options.', 'qafala-pixel'); ?>
                        </p>
                        <a class="qf-btn qf-btn-green qf-btn-full qf-btn-sm"
                            href="<?php echo esc_url($qafala_archive_url); ?>"><?php esc_html_e('Browse Packages', 'qafala-pixel'); ?></a>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </section>

    <section class="qf-package-finder" aria-labelledby="qf-finder-title">
        <div class="qf-container">
            <div class="qf-package-finder-card">
                <h2 id="qf-finder-title"><?php esc_html_e('Find your ideal package', 'qafala-pixel'); ?></h2>
                <form class="qf-finder" action="<?php echo esc_url($qafala_archive_url); ?>" method="get"
                    data-qf-filter-form>
                    <label><span><?php esc_html_e('Journey Type', 'qafala-pixel'); ?></span><select name="package_type">
                            <option value=""><?php esc_html_e('Hajj or Umrah', 'qafala-pixel'); ?></option>
                            <option value="hajj"><?php esc_html_e('Hajj', 'qafala-pixel'); ?></option>
                            <option value="umrah"><?php esc_html_e('Umrah', 'qafala-pixel'); ?></option>
                        </select></label>
                    <label><span><?php esc_html_e('Departure City', 'qafala-pixel'); ?></span><select name="city">
                            <option value=""><?php esc_html_e('Any city', 'qafala-pixel'); ?></option>
                            <option value="islamabad">Islamabad</option>
                            <option value="lahore">Lahore</option>
                            <option value="karachi">Karachi</option>
                            <option value="rawalpindi">Rawalpindi</option>
                        </select></label>
                    <label><span><?php esc_html_e('Duration', 'qafala-pixel'); ?></span><select name="duration">
                            <option value=""><?php esc_html_e('Any duration', 'qafala-pixel'); ?></option>
                            <option value="14">14–16 <?php esc_html_e('days', 'qafala-pixel'); ?></option>
                            <option value="21">18–22 <?php esc_html_e('days', 'qafala-pixel'); ?></option>
                            <option value="30">28–32 <?php esc_html_e('days', 'qafala-pixel'); ?></option>
                        </select></label>
                    <label><span><?php esc_html_e('Budget range', 'qafala-pixel'); ?></span><select name="budget">
                            <option value=""><?php esc_html_e('Any budget', 'qafala-pixel'); ?></option>
                            <option value="economy"><?php esc_html_e('Economy', 'qafala-pixel'); ?></option>
                            <option value="standard"><?php esc_html_e('Standard', 'qafala-pixel'); ?></option>
                            <option value="premium"><?php esc_html_e('Premium', 'qafala-pixel'); ?></option>
                        </select></label>
                    <label><span><?php esc_html_e('Season', 'qafala-pixel'); ?></span><select name="season">
                            <option value=""><?php esc_html_e('Any season', 'qafala-pixel'); ?></option>
                            <option value="hajj"><?php esc_html_e('Hajj season', 'qafala-pixel'); ?></option>
                            <option value="ramadan"><?php esc_html_e('Ramadan Umrah', 'qafala-pixel'); ?></option>
                            <option value="year-round"><?php esc_html_e('Year-round Umrah', 'qafala-pixel'); ?>
                            </option>
                        </select></label>
                    <button class="qf-btn qf-btn-green"
                        type="submit"><?php esc_html_e('Search Packages', 'qafala-pixel'); ?></button>
                </form>
                <p class="qf-package-finder-helper"><?php esc_html_e('Not sure where to start?', 'qafala-pixel'); ?>
                    <a href="#journey-planner"><?php esc_html_e('Use our journey planner', 'qafala-pixel'); ?> <span
                            aria-hidden="true">→</span></a>
                </p>
            </div>
        </div>
    </section>

    <section class="qf-trust-strip"
        aria-label="<?php esc_attr_e('Why pilgrims trust Qafala-e-Hijaz', 'qafala-pixel'); ?>">
        <div class="qf-container qf-trust-strip-grid">
            <div class="qf-trust-strip-item"><span class="qf-trust-strip-icon"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                    </svg></span><span><strong><?php esc_html_e('Since 2006', 'qafala-pixel'); ?></strong><small><?php esc_html_e('Trusted guidance', 'qafala-pixel'); ?></small></span>
            </div>
            <div class="qf-trust-strip-item"><span class="qf-trust-strip-icon"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg></span><span><strong><?php esc_html_e('Families & Groups', 'qafala-pixel'); ?></strong><small><?php esc_html_e('Thoughtful coordination', 'qafala-pixel'); ?></small></span>
            </div>
            <div class="qf-trust-strip-item"><span class="qf-trust-strip-icon"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m22 4-10 10.01-3-3" />
                    </svg></span><span><strong><?php esc_html_e('Clear Details', 'qafala-pixel'); ?></strong><small><?php esc_html_e('No hidden surprises', 'qafala-pixel'); ?></small></span>
            </div>
            <div class="qf-trust-strip-item"><span class="qf-trust-strip-icon"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4Z" />
                    </svg></span><span><strong><?php esc_html_e('Responsive Support', 'qafala-pixel'); ?></strong><small><?php esc_html_e('Before and during travel', 'qafala-pixel'); ?></small></span>
            </div>
        </div>
    </section>

    <section class="qf-section qf-section-cream" aria-labelledby="qf-packages-title">
        <div class="qf-container">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('Featured Packages', 'qafala-pixel'); ?></span>
                <h2 id="qf-packages-title">
                    <?php // esc_html_e('Handpicked journeys for every pilgrim', 'qafala-pixel'); ?>
                    <?php esc_html_e('Handpicked journeys for every pilgrim', 'qafala-pixel'); ?>
                </h2>
                <p><?php esc_html_e('Clear pricing, hotel details, stay plans and inclusions so your family can compare with confidence.', 'qafala-pixel'); ?>
                </p>
            </div>

            <?php if ($qafala_packages->have_posts()): ?>
                <div class="qf-package-scroll qf-packages-grid">
                    <?php while ($qafala_packages->have_posts()):
                        $qafala_packages->the_post(); ?>
                        <?php get_template_part('template-parts/package-card'); ?>
                    <?php endwhile; ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else: ?>
                <div class="qf-empty-state">
                    <h3><?php esc_html_e('Packages are being prepared.', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Please speak with our team for current Hajj and Umrah options.', 'qafala-pixel'); ?>
                    </p>
                </div>
            <?php endif; ?>

            <p class="qf-center qf-section-action"><a class="qf-btn qf-btn-outline"
                    href="<?php echo esc_url($qafala_archive_url); ?>"><?php esc_html_e('View All Packages', 'qafala-pixel'); ?></a>
            </p>
        </div>
    </section>

    <section class="qf-section qf-section-white qf-pattern-section" aria-labelledby="qf-why-title">
        <div class="qf-container qf-why-grid">
            <div class="qf-why-stat">
                <strong>2006</strong>
                <h2><?php esc_html_e('Serving pilgrims with care', 'qafala-pixel'); ?></h2>
                <p><?php esc_html_e('Helping families from across Pakistan prepare for Hajj and Umrah with trusted guidance.', 'qafala-pixel'); ?>
                </p>
            </div>
            <div>
                <div class="qf-section-heading qf-section-heading-left">
                    <span class="qf-section-label"><?php esc_html_e('Why Qafala-e-Hijaz', 'qafala-pixel'); ?></span>
                    <h2 id="qf-why-title"><?php esc_html_e('Trusted guidance for your pilgrimage', 'qafala-pixel'); ?>
                    </h2>
                </div>
                <div class="qf-trust-grid">
                    <article class="qf-trust-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                        </svg>
                        <h3><?php esc_html_e('Guided support', 'qafala-pixel'); ?></h3>
                        <p><?php esc_html_e('Practical and religious guidance from inquiry through preparation and travel.', 'qafala-pixel'); ?>
                        </p>
                    </article>
                    <article class="qf-trust-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                            <path d="M14 2v6h6M16 13H8M16 17H8" />
                        </svg>
                        <h3><?php esc_html_e('Clear package information', 'qafala-pixel'); ?></h3>
                        <p><?php esc_html_e('Pricing, hotel, duration, inclusions and air-ticket status shown upfront.', 'qafala-pixel'); ?>
                        </p>
                    </article>
                    <article class="qf-trust-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        </svg>
                        <h3><?php esc_html_e('Family and group care', 'qafala-pixel'); ?></h3>
                        <p><?php esc_html_e('Rooming coordination and assistance for families, groups and elderly pilgrims.', 'qafala-pixel'); ?>
                        </p>
                    </article>
                    <article class="qf-trust-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <rect x="1" y="3" width="15" height="13" />
                            <path d="M16 8h4l3 3v5h-7Z" />
                            <circle cx="5.5" cy="18.5" r="2.5" />
                            <circle cx="18.5" cy="18.5" r="2.5" />
                        </svg>
                        <h3><?php esc_html_e('End-to-end coordination', 'qafala-pixel'); ?></h3>
                        <p><?php esc_html_e('Visa, hotels, flights, transport and preparation handled by one team.', 'qafala-pixel'); ?>
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="qf-section qf-section-cream qf-arch-section" aria-labelledby="qf-destinations-title">
        <div class="qf-container">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('Sacred Destinations', 'qafala-pixel'); ?></span>
                <h2 id="qf-destinations-title">
                    <?php esc_html_e('Your journey to Makkah and Madinah', 'qafala-pixel'); ?>
                </h2>
                <p><?php esc_html_e('Plan Hajj and Umrah stays with clear hotel, distance, room and transport information.', 'qafala-pixel'); ?>
                </p>
            </div>
            <div class="qf-destination-grid">
                <a class="qf-destination-card qf-destination-card--makkah" href="<?php echo esc_url(home_url('/hajj-packages/')); ?>"><span
                        class="qf-destination-pattern" aria-hidden="true"></span><span
                        class="qf-destination-content"><strong><?php esc_html_e('Makkah', 'qafala-pixel'); ?></strong><small><?php esc_html_e('Masjid al-Haram · Hajj & Umrah stays', 'qafala-pixel'); ?></small></span></a>
                <a class="qf-destination-card qf-destination-card--madinah" href="<?php echo esc_url(home_url('/umrah-packages/')); ?>"><span
                        class="qf-destination-pattern" aria-hidden="true"></span><span
                        class="qf-destination-content"><strong><?php esc_html_e('Madinah', 'qafala-pixel'); ?></strong><small><?php esc_html_e('Al-Masjid an-Nabawi · Guided stays', 'qafala-pixel'); ?></small></span></a>
            </div>
        </div>
    </section>

    <section class="qf-section qf-section-white" aria-labelledby="qf-services-title">
        <div class="qf-container">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('Our Services', 'qafala-pixel'); ?></span>
                <h2 id="qf-services-title">
                    <?php esc_html_e('Everything handled so you can focus on worship', 'qafala-pixel'); ?>
                </h2>
            </div>
            <div class="qf-service-grid">
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/hajj-packages/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="m12 2-10 5 10 5 10-5-10-5ZM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg></span>
                    <h3><?php esc_html_e('Hajj Packages', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Clear stay plans, Maktab details, inclusions and support.', 'qafala-pixel'); ?>
                    </p><span class="qf-card-link"><?php esc_html_e('Explore Hajj', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/umrah-packages/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg></span>
                    <h3><?php esc_html_e('Umrah Packages', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Economy to premium options for families and groups.', 'qafala-pixel'); ?></p>
                    <span class="qf-card-link"><?php esc_html_e('Explore Umrah', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/services/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="M2 10h20" />
                        </svg></span>
                    <h3><?php esc_html_e('Visa Processing', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Document guidance and process support for pilgrims.', 'qafala-pixel'); ?></p>
                    <span class="qf-card-link"><?php esc_html_e('Learn more', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/services/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z" />
                        </svg></span>
                    <h3><?php esc_html_e('Air Tickets', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Flight assistance with options matched to your dates.', 'qafala-pixel'); ?>
                    </p><span class="qf-card-link"><?php esc_html_e('Learn more', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/services/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" />
                        </svg></span>
                    <h3><?php esc_html_e('Hotels', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Accommodation options based on distance and budget.', 'qafala-pixel'); ?></p>
                    <span class="qf-card-link"><?php esc_html_e('Learn more', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/services/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <rect x="1" y="3" width="15" height="13" />
                            <path d="M16 8h4l3 3v5h-7Z" />
                        </svg></span>
                    <h3><?php esc_html_e('Transport', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Airport, intercity and local transfer coordination.', 'qafala-pixel'); ?></p>
                    <span class="qf-card-link"><?php esc_html_e('Learn more', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/guides/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z" />
                            <path d="M4 5.5v14" />
                        </svg></span>
                    <h3><?php esc_html_e('Pilgrim Guidance', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Preparation, documents and ritual guidance in clear steps.', 'qafala-pixel'); ?>
                    </p><span class="qf-card-link"><?php esc_html_e('Read guides', 'qafala-pixel'); ?> →</span>
                </a>
                <a class="qf-service-card" href="<?php echo esc_url(home_url('/contact/')); ?>"><span
                        class="qf-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4M12 8h.01" />
                        </svg></span>
                    <h3><?php esc_html_e('Special Assistance', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Planning support for elderly pilgrims and families.', 'qafala-pixel'); ?></p>
                    <span class="qf-card-link"><?php esc_html_e('Speak with us', 'qafala-pixel'); ?> →</span>
                </a>
            </div>
        </div>
    </section>

    <section class="qf-section qf-section-cream" aria-labelledby="qf-process-title">
        <div class="qf-container">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('How It Works', 'qafala-pixel'); ?></span>
                <h2 id="qf-process-title"><?php esc_html_e('Your journey in five clear steps', 'qafala-pixel'); ?>
                </h2>
            </div>
            <ol class="qf-process">
                <li><span>1</span>
                    <h3><?php esc_html_e('Select Journey', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Browse Hajj or Umrah packages or use our planner.', 'qafala-pixel'); ?></p>
                </li>
                <li><span>2</span>
                    <h3><?php esc_html_e('Share Details', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Tell us your city, dates, group size and needs.', 'qafala-pixel'); ?></p>
                </li>
                <li><span>3</span>
                    <h3><?php esc_html_e('Compare Options', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Review pricing, hotels, duration and inclusions.', 'qafala-pixel'); ?></p>
                </li>
                <li><span>4</span>
                    <h3><?php esc_html_e('Confirm Booking', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Complete documents and payment with clarity.', 'qafala-pixel'); ?></p>
                </li>
                <li><span>5</span>
                    <h3><?php esc_html_e('Travel Support', 'qafala-pixel'); ?></h3>
                    <p><?php esc_html_e('Receive preparation and journey assistance.', 'qafala-pixel'); ?></p>
                </li>
            </ol>
        </div>
    </section>

    <section class="qf-section qf-section-white" id="journey-planner" aria-labelledby="qf-planner-title">
        <div class="qf-container">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('Journey Planner', 'qafala-pixel'); ?></span>
                <h2 id="qf-planner-title">
                    <?php esc_html_e('Find the right package in under two minutes', 'qafala-pixel'); ?>
                </h2>
                <p><?php esc_html_e('Answer a few questions to narrow Hajj and Umrah packages to your needs.', 'qafala-pixel'); ?>
                </p>
            </div>
            <form class="qf-planner" action="<?php echo esc_url($qafala_archive_url); ?>" method="get" data-qf-planner>
                <div class="qf-planner-sidebar">
                    <h3><?php esc_html_e('Package Planner', 'qafala-pixel'); ?></h3>
                    <ol>
                        <li class="is-active" data-qf-planner-step="1">
                            <span>1</span><?php esc_html_e('Journey type', 'qafala-pixel'); ?>
                        </li>
                        <li data-qf-planner-step="2">
                            <span>2</span><?php esc_html_e('When and where', 'qafala-pixel'); ?>
                        </li>
                        <li data-qf-planner-step="3"><span>3</span><?php esc_html_e('Preferences', 'qafala-pixel'); ?>
                        </li>
                    </ol>
                </div>
                <div class="qf-planner-main">
                    <fieldset class="qf-planner-panel is-active" data-qf-planner-panel="1">
                        <legend><?php esc_html_e('Which sacred journey are you planning?', 'qafala-pixel'); ?>
                        </legend>
                        <div class="qf-planner-options">
                            <label class="qf-planner-option"><input type="radio" name="package_type" value="hajj"
                                    required><span><?php esc_html_e('Hajj', 'qafala-pixel'); ?></span></label>
                            <label class="qf-planner-option"><input type="radio" name="package_type" value="umrah"
                                    required><span><?php esc_html_e('Umrah', 'qafala-pixel'); ?></span></label>
                        </div>
                        <div class="qf-planner-actions"><button class="qf-btn qf-btn-green" type="button"
                                data-qf-planner-next><?php esc_html_e('Continue', 'qafala-pixel'); ?></button></div>
                    </fieldset>
                    <fieldset class="qf-planner-panel" data-qf-planner-panel="2">
                        <legend><?php esc_html_e('When and where would you like to travel?', 'qafala-pixel'); ?>
                        </legend>
                        <div class="qf-form-row qf-form-row-two">
                            <label><span><?php esc_html_e('Departure city', 'qafala-pixel'); ?></span><select
                                    name="city">
                                    <option value=""><?php esc_html_e('Any city', 'qafala-pixel'); ?></option>
                                    <option value="islamabad">Islamabad</option>
                                    <option value="lahore">Lahore</option>
                                    <option value="karachi">Karachi</option>
                                    <option value="rawalpindi">Rawalpindi</option>
                                </select></label>
                            <label><span><?php esc_html_e('Preferred duration', 'qafala-pixel'); ?></span><select
                                    name="duration">
                                    <option value=""><?php esc_html_e('Flexible', 'qafala-pixel'); ?></option>
                                    <option value="14">14–16 <?php esc_html_e('days', 'qafala-pixel'); ?></option>
                                    <option value="21">18–22 <?php esc_html_e('days', 'qafala-pixel'); ?></option>
                                    <option value="30">28–32 <?php esc_html_e('days', 'qafala-pixel'); ?></option>
                                </select></label>
                        </div>
                        <div class="qf-planner-actions"><button class="qf-btn qf-btn-outline" type="button"
                                data-qf-planner-back><?php esc_html_e('Back', 'qafala-pixel'); ?></button><button
                                class="qf-btn qf-btn-green" type="button"
                                data-qf-planner-next><?php esc_html_e('Continue', 'qafala-pixel'); ?></button></div>
                    </fieldset>
                    <fieldset class="qf-planner-panel" data-qf-planner-panel="3">
                        <legend><?php esc_html_e('What matters most for your package?', 'qafala-pixel'); ?></legend>
                        <div class="qf-form-row qf-form-row-two">
                            <label><span><?php esc_html_e('Budget', 'qafala-pixel'); ?></span><select name="budget">
                                    <option value=""><?php esc_html_e('Any budget', 'qafala-pixel'); ?></option>
                                    <option value="economy"><?php esc_html_e('Economy', 'qafala-pixel'); ?></option>
                                    <option value="standard"><?php esc_html_e('Standard', 'qafala-pixel'); ?></option>
                                    <option value="premium"><?php esc_html_e('Premium', 'qafala-pixel'); ?></option>
                                </select></label>
                            <label>
                                <span><?php esc_html_e('Hotel preference', 'qafala-pixel'); ?></span>
                                <select
                                    name="hotel"
                                    id="qf-planner-hotel"
                                    data-qf-planner-hotel
                                    disabled
                                >
                                    <option value="">
                                        <?php esc_html_e('Select Hajj or Umrah first', 'qafala-pixel'); ?>
                                    </option>
                                </select>
                            </label>
                        </div>
                        <div class="qf-planner-actions"><button class="qf-btn qf-btn-outline" type="button"
                                data-qf-planner-back><?php esc_html_e('Back', 'qafala-pixel'); ?></button>
                                <button
                                class="qf-btn qf-btn-green"
                                type="submit"><?php esc_html_e('See Matching Packages', 'qafala-pixel'); ?></button>
                        </div>
                    </fieldset>
                    <p class="qf-planner-error" role="alert" data-qf-planner-error hidden>
                        <?php esc_html_e('Please choose Hajj or Umrah to continue.', 'qafala-pixel'); ?>
                    </p>
                </div>
            </form>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const planner = document.querySelector('[data-qf-planner]');

                if (!planner) {
                    return;
                }

                const journeyInputs = planner.querySelectorAll(
                    'input[name="package_type"]'
                );

                const hotelSelect = planner.querySelector(
                    '[data-qf-planner-hotel]'
                );

                if (!journeyInputs.length || !hotelSelect) {
                    return;
                }

                const hotelOptions = {
                    umrah: [
                        {
                            value: '',
                            label: <?php echo wp_json_encode(__('Any category', 'qafala-pixel')); ?>
                        },
                        { value: '1-star', label: '1-Star' },
                        { value: '2-star', label: '2-Star' },
                        { value: '3-star', label: '3-Star' },
                        { value: '4-star', label: '4-Star' },
                        { value: '5-star', label: '5-Star' }
                    ],
                    hajj: [
                        {
                            value: '',
                            label: <?php echo wp_json_encode(__('Any Hajj category', 'qafala-pixel')); ?>
                        },
                        {
                            value: 'cat-a-fix-makkah',
                            label: 'Cat-A (Fix Makkah)'
                        },
                        {
                            value: 'cat-a-with-azizia',
                            label: 'Cat-A (with Azizia)'
                        },
                        {
                            value: 'cat-a-only-azizia',
                            label: 'Cat-A (Only Azizia)'
                        },
                        {
                            value: 'cat-b-fix-makkah',
                            label: 'Cat-B (Fix Makkah)'
                        },
                        {
                            value: 'cat-b-with-azizia',
                            label: 'Cat-B (with Azizia)'
                        },
                        {
                            value: 'cat-b-only-azizia',
                            label: 'Cat-B (Only Azizia)'
                        },
                        {
                            value: 'cat-c-fix-makkah',
                            label: 'Cat-C (Fix Makkah)'
                        },
                        {
                            value: 'cat-c-with-azizia',
                            label: 'Cat-C (with Azizia)'
                        },
                        {
                            value: 'cat-c-only-azizia',
                            label: 'Cat-C (Only Azizia)'
                        }
                    ]
                };

                function updateHotelOptions(journeyType) {
                    hotelSelect.innerHTML = '';

                    if (!hotelOptions[journeyType]) {
                        const defaultOption = document.createElement('option');

                        defaultOption.value = '';
                        defaultOption.textContent =
                            <?php echo wp_json_encode(__('Select Hajj or Umrah first', 'qafala-pixel')); ?>;

                        hotelSelect.appendChild(defaultOption);
                        hotelSelect.disabled = true;
                        return;
                    }

                    hotelOptions[journeyType].forEach(function (item) {
                        const option = document.createElement('option');

                        option.value = item.value;
                        option.textContent = item.label;
                        hotelSelect.appendChild(option);
                    });

                    hotelSelect.disabled = false;
                    hotelSelect.value = '';
                }

                journeyInputs.forEach(function (input) {
                    input.addEventListener('change', function () {
                        if (this.checked) {
                            updateHotelOptions(this.value);
                        }
                    });
                });

                const selectedJourney = planner.querySelector(
                    'input[name="package_type"]:checked'
                );

                if (selectedJourney) {
                    updateHotelOptions(selectedJourney.value);
                }
            });
        </script>
    </section>

    <section class="qf-section qf-section-cream" aria-labelledby="qf-testimonials-title">
        <div class="qf-container">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('Pilgrim Stories', 'qafala-pixel'); ?></span>
                <h2 id="qf-testimonials-title"><?php esc_html_e('What our pilgrims say', 'qafala-pixel'); ?></h2>
            </div>
            <div class="qf-testimonial-grid">
                <blockquote class="qf-testimonial">
                    <p><?php esc_html_e('The entire Umrah journey felt well organised and guided. The Qafala-e-Hijaz team treated our family with genuine care.', 'qafala-pixel'); ?>
                    </p>
                    <footer>
                        <span>N</span><cite><?php esc_html_e('Sister Noreen', 'qafala-pixel'); ?><small><?php esc_html_e('Lahore · Umrah', 'qafala-pixel'); ?></small></cite>
                    </footer>
                </blockquote>
                <blockquote class="qf-testimonial">
                    <p><?php esc_html_e('My elderly parents received thoughtful support throughout the Hajj planning process. Every important detail was explained clearly.', 'qafala-pixel'); ?>
                    </p>
                    <footer>
                        <span>M</span><cite><?php esc_html_e('Muhammad Shahid', 'qafala-pixel'); ?><small><?php esc_html_e('Rawalpindi · Hajj', 'qafala-pixel'); ?></small></cite>
                    </footer>
                </blockquote>
                <blockquote class="qf-testimonial">
                    <p><?php esc_html_e('Alhamdulillah, our Umrah experience was smooth and spiritually uplifting. Help was available whenever our group needed it.', 'qafala-pixel'); ?>
                    </p>
                    <footer>
                        <span>A</span><cite><?php esc_html_e('Ayesha Khan', 'qafala-pixel'); ?><small><?php esc_html_e('Islamabad · Umrah', 'qafala-pixel'); ?></small></cite>
                    </footer>
                </blockquote>
            </div>
        </div>
    </section>

    <section class="qf-section qf-section-white" aria-labelledby="qf-faq-title">
        <div class="qf-container qf-narrow">
            <div class="qf-section-heading">
                <span class="qf-section-label"><?php esc_html_e('Frequently Asked Questions', 'qafala-pixel'); ?></span>
                <h2 id="qf-faq-title"><?php esc_html_e('Common questions from pilgrims', 'qafala-pixel'); ?></h2>
            </div>
            <ul class="qf-faq-list" data-qf-faq-list>
                <li class="qf-faq-item is-open"><button type="button" aria-expanded="true"
                        aria-controls="qf-faq-answer-1" id="qf-faq-question-1"
                        data-qf-faq-button><span><?php esc_html_e('What should a Hajj package clearly include?', 'qafala-pixel'); ?></span><span
                            class="qf-faq-icon" aria-hidden="true">+</span></button>
                    <div id="qf-faq-answer-1" role="region" aria-labelledby="qf-faq-question-1" data-qf-faq-answer>
                        <p><?php esc_html_e('A clear Hajj package should explain accommodation, duration, Maktab or category, meals, Qurbani, ground support, transport and whether air tickets are included.', 'qafala-pixel'); ?>
                        </p>
                    </div>
                </li>
                <li class="qf-faq-item"><button type="button" aria-expanded="false" aria-controls="qf-faq-answer-2"
                        id="qf-faq-question-2"
                        data-qf-faq-button><span><?php esc_html_e('Can an Umrah package be customised?', 'qafala-pixel'); ?></span><span
                            class="qf-faq-icon" aria-hidden="true">+</span></button>
                    <div id="qf-faq-answer-2" role="region" aria-labelledby="qf-faq-question-2" data-qf-faq-answer
                        hidden>
                        <p><?php esc_html_e('Yes. Umrah options can be tailored around dates, departure city, group size, hotel category, room sharing, trip duration and budget.', 'qafala-pixel'); ?>
                        </p>
                    </div>
                </li>
                <li class="qf-faq-item"><button type="button" aria-expanded="false" aria-controls="qf-faq-answer-3"
                        id="qf-faq-question-3"
                        data-qf-faq-button><span><?php esc_html_e('Can you support elderly pilgrims and families?', 'qafala-pixel'); ?></span><span
                            class="qf-faq-icon" aria-hidden="true">+</span></button>
                    <div id="qf-faq-answer-3" role="region" aria-labelledby="qf-faq-question-3" data-qf-faq-answer
                        hidden>
                        <p><?php esc_html_e('Please share mobility, rooming or assistance needs when requesting a quote so the team can plan suitable Hajj or Umrah support.', 'qafala-pixel'); ?>
                        </p>
                    </div>
                </li>
                <li class="qf-faq-item"><button type="button" aria-expanded="false" aria-controls="qf-faq-answer-4"
                        id="qf-faq-question-4"
                        data-qf-faq-button><span><?php esc_html_e('Which Pakistani cities can I depart from?', 'qafala-pixel'); ?></span><span
                            class="qf-faq-icon" aria-hidden="true">+</span></button>
                    <div id="qf-faq-answer-4" role="region" aria-labelledby="qf-faq-question-4" data-qf-faq-answer
                        hidden>
                        <p><?php esc_html_e('Common departures include Islamabad, Lahore, Karachi and Rawalpindi. Ask the team about current options from your city.', 'qafala-pixel'); ?>
                        </p>
                    </div>
                </li>
                <li class="qf-faq-item"><button type="button" aria-expanded="false" aria-controls="qf-faq-answer-5"
                        id="qf-faq-question-5"
                        data-qf-faq-button><span><?php esc_html_e('Are air tickets included in package prices?', 'qafala-pixel'); ?></span><span
                            class="qf-faq-icon" aria-hidden="true">+</span></button>
                    <div id="qf-faq-answer-5" role="region" aria-labelledby="qf-faq-question-5" data-qf-faq-answer
                        hidden>
                        <p><?php esc_html_e('Only when the package says so. If flights are separate, the package page displays a clear notice and the team can provide a flight quote.', 'qafala-pixel'); ?>
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <section class="qf-section qf-section-lead">
        <div class="qf-container">
            <?php echo qafala_pixel_render_lead_form(); ?>
            <?php if ($qafala_phone || qafala_pixel_get_option('whatsapp', '')): ?>
                <p class="qf-direct-contact">
                    <?php esc_html_e('Prefer to speak now?', 'qafala-pixel'); ?>
                    <?php if ($qafala_phone): ?><a
                            href="<?php echo esc_url(qafala_pixel_phone_href()); ?>"><?php echo esc_html($qafala_phone); ?></a><?php endif; ?>
                    <?php if ($qafala_phone && qafala_pixel_get_option('whatsapp', '')): ?><span
                            aria-hidden="true">·</span><?php endif; ?>
                    <?php if (qafala_pixel_get_option('whatsapp', '')): ?><a
                            href="<?php echo esc_url(qafala_pixel_whatsapp_link('Assalam o Alaikum, I want help choosing a Hajj or Umrah package.')); ?>"><?php esc_html_e('WhatsApp us', 'qafala-pixel'); ?></a><?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>