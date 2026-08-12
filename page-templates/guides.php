<?php
/**
 * Template Name: Guides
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

$guides = array(
    array(
        'number'     => '01',
        'categories' => array( 'hajj', 'booking' ),
        'label'      => __( 'Hajj planning', 'qafala-pixel' ),
        'title'      => __( 'How to compare Hajj packages', 'qafala-pixel' ),
        'summary'    => __( 'Compare the parts of a package that affect your stay, movement, room arrangement and final price.', 'qafala-pixel' ),
        'icon'       => 'compare',
        'review'     => array(
            __( 'Journey duration and confirmed travel dates', 'qafala-pixel' ),
            __( 'Category or Maktab information and package zone', 'qafala-pixel' ),
            __( 'Makkah, Madinah, Mina and Azizia stay details', 'qafala-pixel' ),
            __( 'Room sharing, meals, transport and included services', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Ask for the complete written itinerary, current availability, final occupancy price and any optional charges.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '02',
        'categories' => array( 'hajj' ),
        'label'      => __( 'Hajj details', 'qafala-pixel' ),
        'title'      => __( 'Understanding category, Maktab and zone', 'qafala-pixel' ),
        'summary'    => __( 'These details can affect accommodation and movement arrangements, so they should be checked for the exact package.', 'qafala-pixel' ),
        'icon'       => 'map',
        'review'     => array(
            __( 'The category or Maktab stated for the selected package', 'qafala-pixel' ),
            __( 'The zone and relevant accommodation notes', 'qafala-pixel' ),
            __( 'Whether any detail is tentative or awaiting confirmation', 'qafala-pixel' ),
            __( 'What happens if an equivalent arrangement is required', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Ask the team to explain the current arrangement in simple terms and identify any detail that is not yet final.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '03',
        'categories' => array( 'umrah', 'booking' ),
        'label'      => __( 'Umrah planning', 'qafala-pixel' ),
        'title'      => __( 'Information needed for an Umrah quotation', 'qafala-pixel' ),
        'summary'    => __( 'A clear request helps the team discuss options that match your dates, group and accommodation preference.', 'qafala-pixel' ),
        'icon'       => 'kaaba',
        'review'     => array(
            __( 'Preferred departure and return dates', 'qafala-pixel' ),
            __( 'Departure city and number of travellers', 'qafala-pixel' ),
            __( 'Room type, sharing arrangement and hotel preference', 'qafala-pixel' ),
            __( 'Whether flights, transport and meals are required', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Mention children, older travellers, mobility considerations and any fixed budget before options are prepared.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '04',
        'categories' => array( 'travel', 'booking' ),
        'label'      => __( 'Accommodation', 'qafala-pixel' ),
        'title'      => __( 'How to review hotels and room sharing', 'qafala-pixel' ),
        'summary'    => __( 'Do not compare hotel names alone. Review location, room occupancy, meal plan and the exact dates of each stay.', 'qafala-pixel' ),
        'icon'       => 'hotel',
        'review'     => array(
            __( 'Hotel name or stated equivalent category', 'qafala-pixel' ),
            __( 'Approximate distance and transport arrangement', 'qafala-pixel' ),
            __( 'Double, triple, quad or other room-sharing basis', 'qafala-pixel' ),
            __( 'Meal plan and check-in or check-out dates', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Ask which hotel details are confirmed and which remain subject to availability for your travel dates.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '05',
        'categories' => array( 'travel' ),
        'label'      => __( 'Travel arrangements', 'qafala-pixel' ),
        'title'      => __( 'Flights, baggage and transfers', 'qafala-pixel' ),
        'summary'    => __( 'Check whether airfare is included and understand the airport and intercity transport listed in the package.', 'qafala-pixel' ),
        'icon'       => 'plane',
        'review'     => array(
            __( 'Airfare included, excluded or quoted separately', 'qafala-pixel' ),
            __( 'Departure point, arrival point and route information', 'qafala-pixel' ),
            __( 'Baggage allowance shown on the confirmed ticket', 'qafala-pixel' ),
            __( 'Airport, Makkah and Madinah transfer arrangements', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Request the final flight and transfer details once they are confirmed rather than relying on an early estimate.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '06',
        'categories' => array( 'documents' ),
        'label'      => __( 'Documents', 'qafala-pixel' ),
        'title'      => __( 'Prepare your travel documents', 'qafala-pixel' ),
        'summary'    => __( 'Requirements can vary by journey and traveller profile. Use the current checklist provided for your booking.', 'qafala-pixel' ),
        'icon'       => 'document',
        'review'     => array(
            __( 'Passport validity and clear identity information', 'qafala-pixel' ),
            __( 'Photographs and supporting identity documents', 'qafala-pixel' ),
            __( 'Current health or vaccination requirements', 'qafala-pixel' ),
            __( 'Traveller names matching the passport exactly', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Confirm the latest document list before submission and keep copies of all documents shared with the team.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '07',
        'categories' => array( 'booking' ),
        'label'      => __( 'Before payment', 'qafala-pixel' ),
        'title'      => __( 'What to confirm before paying', 'qafala-pixel' ),
        'summary'    => __( 'The final written package details should match the journey, occupancy and currency you have selected.', 'qafala-pixel' ),
        'icon'       => 'payment',
        'review'     => array(
            __( 'Final price, currency and payment schedule', 'qafala-pixel' ),
            __( 'Included and excluded services', 'qafala-pixel' ),
            __( 'Optional charges and airfare status', 'qafala-pixel' ),
            __( 'Cancellation, amendment and refund terms', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Keep the written quotation, payment receipt and the version of the package details you approved.', 'qafala-pixel' ),
    ),
    array(
        'number'     => '08',
        'categories' => array( 'documents', 'travel' ),
        'label'      => __( 'Before departure', 'qafala-pixel' ),
        'title'      => __( 'Final preparation before you travel', 'qafala-pixel' ),
        'summary'    => __( 'Review the confirmed itinerary and practical arrangements with every traveller in your group.', 'qafala-pixel' ),
        'icon'       => 'checklist',
        'review'     => array(
            __( 'Passport, tickets and required travel documents', 'qafala-pixel' ),
            __( 'Confirmed dates, meeting points and contact details', 'qafala-pixel' ),
            __( 'Accommodation and transport summary', 'qafala-pixel' ),
            __( 'Medicines, luggage and personal preparation', 'qafala-pixel' ),
        ),
        'ask'        => __( 'Keep essential documents and contact information accessible during the journey rather than only in checked luggage.', 'qafala-pixel' ),
    ),
);

$checklist_items = array(
    __( 'I have checked passport validity for every traveller.', 'qafala-pixel' ),
    __( 'Traveller names match the passports exactly.', 'qafala-pixel' ),
    __( 'I have shared preferred dates and departure city.', 'qafala-pixel' ),
    __( 'Room-sharing and family requirements are clear.', 'qafala-pixel' ),
    __( 'I know whether airfare is included or separate.', 'qafala-pixel' ),
    __( 'I have reviewed inclusions, exclusions and optional charges.', 'qafala-pixel' ),
    __( 'The final price and currency are confirmed in writing.', 'qafala-pixel' ),
    __( 'I have saved the quotation, receipts and contact details.', 'qafala-pixel' ),
);

$qf_guide_icon = static function ( $icon ) {
    $icons = array(
        'compare'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h13M8 12h13M8 20h13"/><circle cx="4" cy="4" r="1.5"/><circle cx="4" cy="12" r="1.5"/><circle cx="4" cy="20" r="1.5"/></svg>',
        'map'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg>',
        'kaaba'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5.5 12 3l7 2.5V20H5V5.5Z"/><path d="M5 8h14M9 8v12m6-12v12M8 12h8"/></svg>',
        'hotel'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V4h12v17M16 9h4v12M2 21h20M8 8h4M8 12h4M8 16h4"/></svg>',
        'plane'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 16 20-8-8 14-2-7-10 1Z"/><path d="m12 15 4-4"/></svg>',
        'document'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h8l4 4v16H6V2Z"/><path d="M14 2v5h5M9 12h6M9 16h6"/></svg>',
        'payment'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>',
        'checklist' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h11M9 12h11M9 19h11M3 5l1.5 1.5L7 4M3 12l1.5 1.5L7 11M3 19l1.5 1.5L7 18"/></svg>',
    );

    return isset( $icons[ $icon ] ) ? $icons[ $icon ] : $icons['checklist'];
};
?>



<main id="primary" class="qf-main qf-guides-page">
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <section class="qf-guides-hero" aria-labelledby="guides-page-title">
            <div class="qf-guides-hero__pattern" aria-hidden="true"></div>
            <div class="qf-container qf-guides-hero__grid">
                <div class="qf-guides-hero__copy">
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Pilgrim Guides', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h1 id="guides-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
                    <p><?php esc_html_e( 'Practical guidance to help you compare packages, prepare documents and confirm important details before your Hajj or Umrah journey.', 'qafala-pixel' ); ?></p>
                    <div class="qf-hero-actions">
                        <a class="qf-btn qf-btn-green" href="#guide-library"><?php esc_html_e( 'Explore the Guides', 'qafala-pixel' ); ?></a>
                        <a class="qf-btn qf-btn-ghost" href="#preparation-checklist"><?php esc_html_e( 'Open Checklist', 'qafala-pixel' ); ?></a>
                    </div>
                </div>

                <aside class="qf-guides-hero__panel" aria-label="<?php esc_attr_e( 'Start your planning', 'qafala-pixel' ); ?>">
                    <span class="qf-guides-hero__eyebrow"><?php esc_html_e( 'Start with four answers', 'qafala-pixel' ); ?></span>
                    <ol>
                        <li><span>01</span><div><strong><?php esc_html_e( 'Journey', 'qafala-pixel' ); ?></strong><p><?php esc_html_e( 'Hajj or Umrah', 'qafala-pixel' ); ?></p></div></li>
                        <li><span>02</span><div><strong><?php esc_html_e( 'Travellers', 'qafala-pixel' ); ?></strong><p><?php esc_html_e( 'Adults, children and room needs', 'qafala-pixel' ); ?></p></div></li>
                        <li><span>03</span><div><strong><?php esc_html_e( 'Dates', 'qafala-pixel' ); ?></strong><p><?php esc_html_e( 'Preferred departure and return', 'qafala-pixel' ); ?></p></div></li>
                        <li><span>04</span><div><strong><?php esc_html_e( 'Priorities', 'qafala-pixel' ); ?></strong><p><?php esc_html_e( 'Budget, hotel and flight needs', 'qafala-pixel' ); ?></p></div></li>
                    </ol>
                </aside>
            </div>
        </section>

        <?php if ( trim( get_the_content() ) ) : ?>
            <section class="qf-section qf-container">
                <article class="qf-content-card"><div class="qf-entry"><?php the_content(); ?></div></article>
            </section>
        <?php endif; ?>

        <section id="guide-library" class="qf-section qf-container qf-guides-library" aria-labelledby="guide-library-title" data-qf-guides>
            <div class="qf-section-head">
                <div>
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Guide Library', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2 id="guide-library-title"><?php esc_html_e( 'Find the guidance you need', 'qafala-pixel' ); ?></h2>
                </div>
                <p><?php esc_html_e( 'Use the filters or search to find a topic. Open a guide to see the details you should review and the question you should ask.', 'qafala-pixel' ); ?></p>
            </div>

            <div class="qf-guides-tools">
                <label class="qf-guides-search">
                    <span class="qf-sr-only"><?php esc_html_e( 'Search guides', 'qafala-pixel' ); ?></span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" placeholder="<?php esc_attr_e( 'Search package, hotel, documents…', 'qafala-pixel' ); ?>" data-qf-guide-search>
                </label>
                <div class="qf-guides-filter" role="group" aria-label="<?php esc_attr_e( 'Filter guides', 'qafala-pixel' ); ?>">
                    <button type="button" class="is-active" data-qf-guide-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'qafala-pixel' ); ?></button>
                    <button type="button" data-qf-guide-filter="hajj" aria-pressed="false"><?php esc_html_e( 'Hajj', 'qafala-pixel' ); ?></button>
                    <button type="button" data-qf-guide-filter="umrah" aria-pressed="false"><?php esc_html_e( 'Umrah', 'qafala-pixel' ); ?></button>
                    <button type="button" data-qf-guide-filter="travel" aria-pressed="false"><?php esc_html_e( 'Travel & Stay', 'qafala-pixel' ); ?></button>
                    <button type="button" data-qf-guide-filter="documents" aria-pressed="false"><?php esc_html_e( 'Documents', 'qafala-pixel' ); ?></button>
                    <button type="button" data-qf-guide-filter="booking" aria-pressed="false"><?php esc_html_e( 'Before Booking', 'qafala-pixel' ); ?></button>
                </div>
            </div>

            <p class="qf-guides-results" aria-live="polite" data-qf-guide-results></p>

            <div class="qf-guides-grid">
                <?php foreach ( $guides as $guide ) : ?>
                    <?php $guide_search = implode( ' ', array_merge( array( $guide['label'], $guide['title'], $guide['summary'], $guide['ask'] ), $guide['review'] ) ); ?>
                    <article
                        class="qf-guide-card"
                        data-qf-guide-card
                        data-guide-categories="<?php echo esc_attr( implode( ' ', $guide['categories'] ) ); ?>"
                        data-guide-search="<?php echo esc_attr( strtolower( $guide_search ) ); ?>"
                    >
                        <div class="qf-guide-card__top">
                            <span class="qf-guide-card__icon"><?php echo $qf_guide_icon( $guide['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                            <span class="qf-guide-card__number"><?php echo esc_html( $guide['number'] ); ?></span>
                        </div>
                        <span class="qf-guide-card__label"><?php echo esc_html( $guide['label'] ); ?></span>
                        <h3><?php echo esc_html( $guide['title'] ); ?></h3>
                        <p><?php echo esc_html( $guide['summary'] ); ?></p>

                        <details>
                            <summary>
                                <span><?php esc_html_e( 'Open guide', 'qafala-pixel' ); ?></span>
                                <span class="qf-guide-card__toggle" aria-hidden="true">+</span>
                            </summary>
                            <div class="qf-guide-card__details">
                                <strong><?php esc_html_e( 'Review these details', 'qafala-pixel' ); ?></strong>
                                <ul>
                                    <?php foreach ( $guide['review'] as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
                                </ul>
                                <div class="qf-guide-card__ask"><span><?php esc_html_e( 'Useful question', 'qafala-pixel' ); ?></span><p><?php echo esc_html( $guide['ask'] ); ?></p></div>
                            </div>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="qf-guides-empty" data-qf-guides-empty hidden>
                <strong><?php esc_html_e( 'No guide matches your search.', 'qafala-pixel' ); ?></strong>
                <p><?php esc_html_e( 'Clear the search or choose another category.', 'qafala-pixel' ); ?></p>
            </div>
        </section>

        <section id="preparation-checklist" class="qf-guides-checklist-section">
            <div class="qf-container qf-guides-checklist-grid">
                <div class="qf-guides-checklist-copy">
                    <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Preparation Checklist', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                    <h2><?php esc_html_e( 'Track the details you have already confirmed', 'qafala-pixel' ); ?></h2>
                    <p><?php esc_html_e( 'Tick each item as you review it. Your progress is saved only in this browser and does not submit information to Qafala.', 'qafala-pixel' ); ?></p>

                    <div class="qf-guides-progress" data-qf-guide-progress-wrap>
                        <div class="qf-guides-progress__top">
                            <strong data-qf-guide-progress-text><?php esc_html_e( '0 of 8 completed', 'qafala-pixel' ); ?></strong>
                            <button type="button" data-qf-guide-reset><?php esc_html_e( 'Reset', 'qafala-pixel' ); ?></button>
                        </div>
                        <div class="qf-guides-progress__track" role="progressbar" aria-valuemin="0" aria-valuemax="8" aria-valuenow="0" data-qf-guide-progress>
                            <span></span>
                        </div>
                    </div>

                    <a class="qf-btn qf-btn-green" href="<?php echo esc_url( $qafala_archive_url ); ?>"><?php esc_html_e( 'Compare Packages', 'qafala-pixel' ); ?></a>
                </div>

                <div class="qf-guides-checklist" data-qf-guide-checklist>
                    <?php foreach ( $checklist_items as $index => $item ) : ?>
                        <label>
                            <input type="checkbox" value="<?php echo esc_attr( (string) $index ); ?>">
                            <span class="qf-guides-checklist__box" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></span>
                            <span><?php echo esc_html( $item ); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="qf-section qf-container qf-guides-confirm" aria-labelledby="guide-confirm-title">
            <div class="qf-guides-confirm__card qf-guides-confirm__card--primary">
                <span><?php esc_html_e( 'Before payment', 'qafala-pixel' ); ?></span>
                <h2 id="guide-confirm-title"><?php esc_html_e( 'Ask for the final details in writing', 'qafala-pixel' ); ?></h2>
                <p><?php esc_html_e( 'Package availability and arrangements can change. Confirm the exact option you are purchasing rather than relying on a general package summary.', 'qafala-pixel' ); ?></p>
                <ul>
                    <li><?php esc_html_e( 'Final price and selected currency', 'qafala-pixel' ); ?></li>
                    <li><?php esc_html_e( 'Travel dates and airfare status', 'qafala-pixel' ); ?></li>
                    <li><?php esc_html_e( 'Hotels, room sharing and meal plan', 'qafala-pixel' ); ?></li>
                    <li><?php esc_html_e( 'Inclusions, exclusions and optional charges', 'qafala-pixel' ); ?></li>
                    <li><?php esc_html_e( 'Payment and cancellation terms', 'qafala-pixel' ); ?></li>
                </ul>
            </div>

            <aside class="qf-guides-confirm__card">
                <span><?php esc_html_e( 'Need clarification?', 'qafala-pixel' ); ?></span>
                <h2><?php esc_html_e( 'Share your journey requirements with the team.', 'qafala-pixel' ); ?></h2>
                <p><?php esc_html_e( 'Mention Hajj or Umrah, preferred dates, departure city, number of travellers and room needs.', 'qafala-pixel' ); ?></p>
                <div class="qf-guides-confirm__actions">
                    <?php if ( $qafala_whatsapp ) : ?>
                        <a class="qf-btn qf-btn-green" href="<?php echo esc_url( qafala_pixel_whatsapp_link( __( 'Assalam o Alaikum, I need guidance for a Hajj or Umrah journey.', 'qafala-pixel' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask on WhatsApp', 'qafala-pixel' ); ?></a>
                    <?php endif; ?>
                    <?php if ( $qafala_phone ) : ?>
                        <a class="qf-guides-phone" href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( $qafala_phone ); ?></a>
                    <?php endif; ?>
                </div>
            </aside>
        </section>

        <section class="qf-guides-faq">
            <div class="qf-container">
                <div class="qf-section-head">
                    <div>
                        <div class="qf-section-label"><span aria-hidden="true"></span><?php esc_html_e( 'Frequently Asked', 'qafala-pixel' ); ?><span aria-hidden="true"></span></div>
                        <h2><?php esc_html_e( 'Common planning questions', 'qafala-pixel' ); ?></h2>
                    </div>
                    <p><?php esc_html_e( 'These answers are general guidance. Confirm current package and travel requirements for your specific booking.', 'qafala-pixel' ); ?></p>
                </div>

                <div class="qf-faq-list">
                    <details open><summary><?php esc_html_e( 'When should I request a final quotation?', 'qafala-pixel' ); ?></summary><p><?php esc_html_e( 'Request it when your dates, departure city, traveller count and room requirements are clear. Availability should be reconfirmed before payment.', 'qafala-pixel' ); ?></p></details>
                    <details><summary><?php esc_html_e( 'Are flights included in every package?', 'qafala-pixel' ); ?></summary><p><?php esc_html_e( 'No. The package should state whether airfare is included, excluded or requires a separate quotation.', 'qafala-pixel' ); ?></p></details>
                    <details><summary><?php esc_html_e( 'Can hotel details change?', 'qafala-pixel' ); ?></summary><p><?php esc_html_e( 'Availability can change until confirmed. Review whether the hotel is named, offered as an equivalent category or still tentative.', 'qafala-pixel' ); ?></p></details>
                    <details><summary><?php esc_html_e( 'What should a family share before requesting options?', 'qafala-pixel' ); ?></summary><p><?php esc_html_e( 'Share traveller ages, room allocation, mobility considerations, preferred dates, departure city and whether flights are needed.', 'qafala-pixel' ); ?></p></details>
                    <details><summary><?php esc_html_e( 'Does completing the checklist send my information?', 'qafala-pixel' ); ?></summary><p><?php esc_html_e( 'No. The checklist is stored only in your current browser. Use the inquiry form when you are ready to contact the Qafala team.', 'qafala-pixel' ); ?></p></details>
                </div>
            </div>
        </section>

        <section class="qf-section qf-container">
            <?php
            echo qafala_pixel_render_lead_form(
                array(
                    'title' => __( 'Still have a question before choosing?', 'qafala-pixel' ),
                    'text'  => __( 'Share your journey type, preferred dates, departure city, traveller count and the detail you want clarified.', 'qafala-pixel' ),
                )
            );
            ?>
        </section>
    <?php endwhile; ?>
</main>

<script id="qafala-guides-template-script">

</script>

<?php get_footer(); ?>
