<?php
/**
 * Template Name: Services
 *
 * @package QafalaPixel
 */

get_header();

$qafala_archive_url = get_post_type_archive_link( 'qafala_package' );
if ( ! $qafala_archive_url ) {
    $qafala_archive_url = home_url( '/packages/' );
}

$qafala_whatsapp = qafala_pixel_get_option( 'whatsapp', '' );
$qafala_phone    = qafala_pixel_get_option( 'phone', '' );

$services = array(
    array(
        'number'   => '01',
        'category' => 'planning',
        'title'    => __( 'Hajj package guidance', 'qafala-pixel' ),
        'text'     => __( 'Compare package duration, category or Maktab details, accommodation, travel dates, price, inclusions and exclusions.', 'qafala-pixel' ),
        'points'   => array( __( 'Package comparison', 'qafala-pixel' ), __( 'Room-sharing options', 'qafala-pixel' ), __( 'Clear inclusion review', 'qafala-pixel' ) ),
        'icon'     => 'route',
    ),
    array(
        'number'   => '02',
        'category' => 'planning',
        'title'    => __( 'Umrah planning', 'qafala-pixel' ),
        'text'     => __( 'Discuss suitable options based on travel dates, duration, hotel level, room arrangement, flights and family requirements.', 'qafala-pixel' ),
        'points'   => array( __( 'Date and duration planning', 'qafala-pixel' ), __( 'Hotel preference review', 'qafala-pixel' ), __( 'Family requirements', 'qafala-pixel' ) ),
        'icon'     => 'kaaba',
    ),
    array(
        'number'   => '03',
        'category' => 'documents',
        'title'    => __( 'Document guidance', 'qafala-pixel' ),
        'text'     => __( 'Review the documents currently requested for the selected journey and traveller profile before submission.', 'qafala-pixel' ),
        'points'   => array( __( 'Document checklist', 'qafala-pixel' ), __( 'Application guidance', 'qafala-pixel' ), __( 'Missing-detail follow-up', 'qafala-pixel' ) ),
        'icon'     => 'document',
    ),
    array(
        'number'   => '04',
        'category' => 'travel',
        'title'    => __( 'Flight assistance', 'qafala-pixel' ),
        'text'     => __( 'Review available flight options when air tickets are separate from the displayed package or need individual confirmation.', 'qafala-pixel' ),
        'points'   => array( __( 'Departure-city options', 'qafala-pixel' ), __( 'Route discussion', 'qafala-pixel' ), __( 'Airfare inclusion check', 'qafala-pixel' ) ),
        'icon'     => 'plane',
    ),
    array(
        'number'   => '05',
        'category' => 'travel',
        'title'    => __( 'Accommodation coordination', 'qafala-pixel' ),
        'text'     => __( 'Discuss hotel category, location, approximate distance, room sharing, meal plan and availability for the selected dates.', 'qafala-pixel' ),
        'points'   => array( __( 'Makkah and Madinah stays', 'qafala-pixel' ), __( 'Occupancy choices', 'qafala-pixel' ), __( 'Meal-plan details', 'qafala-pixel' ) ),
        'icon'     => 'hotel',
    ),
    array(
        'number'   => '06',
        'category' => 'travel',
        'title'    => __( 'Transport coordination', 'qafala-pixel' ),
        'text'     => __( 'Confirm the airport, intercity and local transfer arrangements listed in the selected package.', 'qafala-pixel' ),
        'points'   => array( __( 'Airport transfers', 'qafala-pixel' ), __( 'Intercity movement', 'qafala-pixel' ), __( 'Package transport review', 'qafala-pixel' ) ),
        'icon'     => 'bus',
    ),
    array(
        'number'   => '07',
        'category' => 'documents',
        'title'    => __( 'Pre-departure preparation', 'qafala-pixel' ),
        'text'     => __( 'Review confirmed travel dates, package notes, required documents and practical information before departure.', 'qafala-pixel' ),
        'points'   => array( __( 'Confirmed itinerary review', 'qafala-pixel' ), __( 'Important package notes', 'qafala-pixel' ), __( 'Preparation checklist', 'qafala-pixel' ) ),
        'icon'     => 'checklist',
    ),
    array(
        'number'   => '08',
        'category' => 'support',
        'title'    => __( 'Family and group requirements', 'qafala-pixel' ),
        'text'     => __( 'Share rooming, mobility and group requirements early so the team can discuss suitable available options.', 'qafala-pixel' ),
        'points'   => array( __( 'Room allocation needs', 'qafala-pixel' ), __( 'Mobility considerations', 'qafala-pixel' ), __( 'Group coordination', 'qafala-pixel' ) ),
        'icon'     => 'people',
    ),
);

$qf_service_icon = static function ( $icon ) {
    $icons = array(
        'route'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="18" r="3"/><circle cx="18" cy="6" r="3"/><path d="M8.5 16.5c3-2 4.5-4.5 3-7S13 4 15.5 5"/></svg>',
        'kaaba'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5.5 12 3l7 2.5V20H5V5.5Z"/><path d="M5 8h14M9 8v12m6-12v12M8 12h8"/></svg>',
        'document'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h8l4 4v16H6V2Z"/><path d="M14 2v5h5M9 12h6M9 16h6"/></svg>',
        'plane'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 16 20-8-8 14-2-7-10 1Z"/><path d="m12 15 4-4"/></svg>',
        'hotel'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V4h12v17M16 9h4v12M2 21h20M8 8h4M8 12h4M8 16h4"/></svg>',
        'bus'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v12H3V5a2 2 0 0 1 2-2Z"/><path d="M3 11h18M7 21v-4m10 4v-4M7 7h3m4 0h3"/><circle cx="7" cy="15" r="1"/><circle cx="17" cy="15" r="1"/></svg>',
        'checklist' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h11M9 12h11M9 19h11M3 5l1.5 1.5L7 4M3 12l1.5 1.5L7 11M3 19l1.5 1.5L7 18"/></svg>',
        'people'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 21v-2a6 6 0 0 1 12 0v2M15 15.5a5 5 0 0 1 6 4.5v1"/></svg>',
    );

    return isset( $icons[ $icon ] ) ? $icons[ $icon ] : $icons['checklist'];
};
?>
<main id="primary" class="qf-main qf-services-page">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <section class="qf-services-hero" aria-labelledby="services-page-title">
            <div class="qf-services-hero__pattern" aria-hidden="true"></div>
            <div class="qf-container qf-services-hero__grid">
                <div class="qf-services-hero__copy">
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Pilgrim Services', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h1 id="services-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
                    <p><?php esc_html_e( 'Practical coordination for Hajj and Umrah—from selecting a suitable package to reviewing documents, accommodation, flights and transport.', 'qafala-pixel' ); ?></p>
                    <div class="qf-hero-actions">
                        <a class="qf-btn qf-btn-green" href="#service-explorer"><?php esc_html_e( 'Explore Services', 'qafala-pixel' ); ?></a>
                        <a class="qf-btn qf-btn-ghost" href="<?php echo esc_url( $qafala_archive_url ); ?>"><?php esc_html_e( 'View Packages', 'qafala-pixel' ); ?></a>
                    </div>
                </div>
                <aside class="qf-services-hero__panel" aria-label="<?php esc_attr_e( 'How Qafala helps', 'qafala-pixel' ); ?>">
                    <span class="qf-services-hero__panel-number">Since 2006</span>
                    <h2><?php esc_html_e( 'Clear information before you confirm', 'qafala-pixel' ); ?></h2>
                    <ul>
                        <li><?php esc_html_e( 'Understand what the selected package includes.', 'qafala-pixel' ); ?></li>
                        <li><?php esc_html_e( 'Review important exclusions and optional costs.', 'qafala-pixel' ); ?></li>
                        <li><?php esc_html_e( 'Confirm dates, accommodation and travel arrangements.', 'qafala-pixel' ); ?></li>
                    </ul>
                </aside>
            </div>
        </section>

        <?php if ( trim( get_the_content() ) ) : ?>
            <section class="qf-section qf-container">
                <article class="qf-content-card"><div class="qf-entry"><?php the_content(); ?></div></article>
            </section>
        <?php endif; ?>

        <section id="service-explorer" class="qf-section qf-container qf-services-explorer" aria-labelledby="services-list-title" data-qf-services>
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'How We Help', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="services-list-title"><?php esc_html_e( 'Support at each stage of your plan', 'qafala-pixel' ); ?></h2>
                </div>
                <p><?php esc_html_e( 'The exact service depends on the selected package, travel dates and current availability. Confirm the final scope with the team before payment.', 'qafala-pixel' ); ?></p>
            </div>

            <div class="qf-services-filter" role="group" aria-label="<?php esc_attr_e( 'Filter services', 'qafala-pixel' ); ?>">
                <button type="button" class="is-active" data-qf-service-filter="all" aria-pressed="true"><?php esc_html_e( 'All Services', 'qafala-pixel' ); ?></button>
                <button type="button" data-qf-service-filter="planning" aria-pressed="false"><?php esc_html_e( 'Package Planning', 'qafala-pixel' ); ?></button>
                <button type="button" data-qf-service-filter="travel" aria-pressed="false"><?php esc_html_e( 'Travel & Stay', 'qafala-pixel' ); ?></button>
                <button type="button" data-qf-service-filter="documents" aria-pressed="false"><?php esc_html_e( 'Documents & Preparation', 'qafala-pixel' ); ?></button>
                <button type="button" data-qf-service-filter="support" aria-pressed="false"><?php esc_html_e( 'Family & Group', 'qafala-pixel' ); ?></button>
            </div>

            <div class="qf-services-grid" aria-live="polite">
                <?php foreach ( $services as $service ) : ?>
                    <article class="qf-service-card qf-service-card--<?php echo esc_attr( $service['icon'] ); ?>" data-qf-service-card="<?php echo esc_attr( $service['category'] ); ?>">
                        <div class="qf-service-card__top">
                            <span class="qf-service-card__icon"><?php echo $qf_service_icon( $service['icon'] ); ?></span>
                            <span class="qf-service-card__number"><?php echo esc_html( $service['number'] ); ?></span>
                        </div>
                        <h3><?php echo esc_html( $service['title'] ); ?></h3>
                        <p><?php echo esc_html( $service['text'] ); ?></p>
                        <ul>
                            <?php foreach ( $service['points'] as $point ) : ?><li><?php echo esc_html( $point ); ?></li><?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="qf-services-process">
            <div class="qf-container">
                <div class="qf-section-head qf-services-process__head">
                    <div>
                        <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Simple Process', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                        <h2><?php esc_html_e( 'From initial requirement to confirmed details', 'qafala-pixel' ); ?></h2>
                    </div>
                    <p><?php esc_html_e( 'A clear sequence helps both the traveller and the team confirm the right information before booking.', 'qafala-pixel' ); ?></p>
                </div>
                <ol class="qf-services-process__steps">
                    <li><span>01</span><div><h3><?php esc_html_e( 'Share your requirements', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Tell us the journey type, dates, departure city, group size and room preference.', 'qafala-pixel' ); ?></p></div></li>
                    <li><span>02</span><div><h3><?php esc_html_e( 'Review available options', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Compare suitable packages and identify the differences that matter to your group.', 'qafala-pixel' ); ?></p></div></li>
                    <li><span>03</span><div><h3><?php esc_html_e( 'Confirm package details', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Check pricing, inclusions, exclusions, accommodation, flights and transport in writing.', 'qafala-pixel' ); ?></p></div></li>
                    <li><span>04</span><div><h3><?php esc_html_e( 'Proceed with the agreed plan', 'qafala-pixel' ); ?></h3><p><?php esc_html_e( 'Complete the required documents and payment steps provided for the selected package.', 'qafala-pixel' ); ?></p></div></li>
                </ol>
            </div>
        </section>

        <section class="qf-section qf-container qf-services-confirm" aria-labelledby="service-confirm-title">
            <div class="qf-services-confirm__copy">
                <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Before Payment', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                <h2 id="service-confirm-title"><?php esc_html_e( 'Details you should confirm', 'qafala-pixel' ); ?></h2>
                <p><?php esc_html_e( 'Package information can vary by date and availability. Ask for the latest written details for the option you select.', 'qafala-pixel' ); ?></p>
                <a class="qf-btn qf-btn-green" href="<?php echo esc_url( $qafala_archive_url ); ?>"><?php esc_html_e( 'Compare Packages', 'qafala-pixel' ); ?></a>
            </div>
            <div class="qf-services-confirm__list">
                <div><span>✓</span><p><strong><?php esc_html_e( 'Final package price', 'qafala-pixel' ); ?></strong><?php esc_html_e( 'Confirm the selected occupancy and currency.', 'qafala-pixel' ); ?></p></div>
                <div><span>✓</span><p><strong><?php esc_html_e( 'Accommodation details', 'qafala-pixel' ); ?></strong><?php esc_html_e( 'Review hotel, location, sharing and meal information.', 'qafala-pixel' ); ?></p></div>
                <div><span>✓</span><p><strong><?php esc_html_e( 'Flights and transport', 'qafala-pixel' ); ?></strong><?php esc_html_e( 'Check what is included and what requires a separate quote.', 'qafala-pixel' ); ?></p></div>
                <div><span>✓</span><p><strong><?php esc_html_e( 'Inclusions and exclusions', 'qafala-pixel' ); ?></strong><?php esc_html_e( 'Read the package notes and optional charges carefully.', 'qafala-pixel' ); ?></p></div>
            </div>
        </section>

        <section class="qf-services-cta">
            <div class="qf-container qf-services-cta__inner">
                <div>
                    <span><?php esc_html_e( 'Need help choosing?', 'qafala-pixel' ); ?></span>
                    <h2><?php esc_html_e( 'Discuss your pilgrimage requirements with the Qafala team.', 'qafala-pixel' ); ?></h2>
                </div>
                <div class="qf-services-cta__actions">
                    <?php if ( $qafala_whatsapp ) : ?><a class="qf-btn qf-btn-white" href="<?php echo esc_url( qafala_pixel_whatsapp_link( __( 'Assalam o Alaikum, I would like help with Hajj or Umrah services.', 'qafala-pixel' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp the Team', 'qafala-pixel' ); ?></a><?php endif; ?>
                    <?php if ( $qafala_phone ) : ?><a class="qf-btn qf-btn-ghost" href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="qf-section qf-container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => __( 'Ask about Hajj or Umrah services.', 'qafala-pixel' ),
                    'text'  => __( 'Tell us what support you need, your preferred dates, departure city and number of travellers.', 'qafala-pixel' ),
                )
            );
            ?>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
