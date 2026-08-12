<?php
/**
 * Honest starter package content for the approved Hajj/Umrah public scope.
 * Hajj source prices are explicitly tentative; dynamic Umrah prices require a quote.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function qafala_pixel_starter_packages() {
    $common_documents = "Required | Valid Pakistani passport | Minimum six months validity at the intended travel date\nRequired | CNIC / identity document | Original and clear copy\nRequired | Recent passport photographs | Follow the latest visa photograph specification\nConditional | Vaccination or health certificates | Confirm current Saudi and airline requirements before travel";
    $hajj_exclusions  = "International air ticket unless confirmed in writing\nPersonal expenses and shopping\nTravel insurance unless confirmed in writing\nPrivate room supplement unless selected\nAny service not listed in the final written quotation";
    $umrah_exclusions = "International air ticket unless confirmed in writing\nTravel insurance\nPersonal expenses and shopping\nMeals not listed in the final quotation\nAny service not listed in the final written quotation";

    return array(
        array(
            'title'   => 'Shifting-Star Hajj 2027 — Maktab A',
            'slug'    => 'shifting-star-hajj-2027-maktab-a',
            'type'    => 'Hajj',
            'city'    => 'Islamabad',
            'cat'     => array( 'Premium', 'Tentative Hajj 2027' ),
            'content' => 'A tentative premium shifting Hajj 2027 package based on the approved Qafala source information. It combines a close-to-Haram Makkah stay, an Azizia phase, guided Hajj-day arrangements and a Madinah stay. Final dates, hotel allocation, Maktab assignment, price and availability must be confirmed in writing before booking.',
            'meta'    => array(
                'badge'           => 'Tentative Hajj 2027',
                'subtitle'        => '12–14 Days · Premium shifting arrangement · Qurbani included',
                'travel_type'     => 'Hajj',
                'price'           => 'PKR 2,950,000',
                'price_number'    => '2950000',
                'price_note'      => 'Tentative source price per person; final quotation and availability required.',
                'nights'          => '12–14 Days',
                'duration_days'   => '14',
                'hotel'           => '5-Star / Star Category A+',
                'makkah_hotel'    => 'Anjum Hotel or approved similar',
                'makkah_dist'     => 'Target within 200m of Masjid al-Haram; confirm final allocation',
                'madinah_hotel'   => 'Economy hotel in the Markazia area; final hotel to be confirmed',
                'madinah_dist'    => 'Markazia area; exact distance to be confirmed',
                'maktab'          => 'Maktab A source category — final allocation requires written confirmation',
                'month'           => 'Hajj 2027',
                'departure_date'  => '',
                'return_date'     => '',
                'departure_city'  => 'Islamabad',
                'flight_included' => 'no',
                'air_note'        => 'International air ticket is separate unless included in the final written quotation.',
                'featured'        => '1',
                'tentative'       => '1',
                'highlights'      => "Premium shifting arrangement\nMakkah, Azizia and Madinah stay phases\nGuidance during Hajj\nQurbani included in the source package\nZiyarat in Makkah and Madinah\nFinal written confirmation required",
                'stay'            => "Makkah | Initial phase | Anjum Hotel or approved similar | 5-Star / Star Cat A+ | Target within 200m; confirm | Sharing 4–5 bed | As confirmed\nAzizia | Shifting phase | Building accommodation | Standard | Final location to be confirmed | Sharing | Meals as confirmed\nMina / Arafat | Hajj days | Assigned Maktab tents | Final allocation required | Holy sites | Shared tent | Muallam meals as confirmed\nMadinah | Final phase | Economy hotel in Markazia | Economy | Exact distance to be confirmed | Sharing 4–5 bed | As confirmed",
                'facilities'      => "Pre-departure training in Pakistan\nGuidance by an experienced Hajj team\nMakkah and Madinah Ziyarat coordination\nZamZam allowance subject to current rules\nHajj gifts subject to current MORA instructions\nOn-ground emergency guidance",
                'included'        => "Accommodation according to the final stay plan\nHajj visa processing assistance\nGround transport in Saudi Arabia as confirmed\nHajj-day meals according to Maktab arrangements\nQurbani according to the approved package\nPre-departure and on-ground guidance",
                'excluded'        => $hajj_exclusions,
                'upgrades'        => "Dual sharing | Request current quote | Subject to hotel and allocation availability\nPrivate room | Request current quote | Subject to hotel and allocation availability",
                'documents'       => $common_documents,
                'faqs'            => "Is this package price final? | No. This is a tentative Hajj 2027 source price and must be reconfirmed before booking.\nAre flights included? | No. International air tickets are separate unless included in the final written quotation.\nAre the hotel and Maktab guaranteed? | No. Final hotel, distance and Maktab allocation must be confirmed in writing.",
                'cta_label'       => 'Request Current Details',
            ),
        ),
        array(
            'title'   => 'Short Hajj 2027 — Maktab B',
            'slug'    => 'short-hajj-2027-maktab-b',
            'type'    => 'Hajj',
            'city'    => 'Lahore',
            'cat'     => array( 'Standard', 'Short Hajj', 'Tentative Hajj 2027' ),
            'content' => 'A tentative short-duration shifting Hajj 2027 package for pilgrims seeking an Azizia phase, Madinah Markazia stay and guided Hajj arrangements. All operational details remain subject to final Saudi allocations and a written Qafala quotation.',
            'meta'    => array(
                'badge'           => 'Tentative Hajj 2027',
                'subtitle'        => '14–16 Days · Shifting package · Maktab B',
                'travel_type'     => 'Hajj',
                'price'           => 'PKR 1,595,000',
                'price_number'    => '1595000',
                'price_note'      => 'Tentative source price per person; final quotation and availability required.',
                'nights'          => '14–16 Days',
                'duration_days'   => '16',
                'hotel'           => 'Shifting / Economy',
                'makkah_hotel'    => 'Final Makkah allocation to be confirmed',
                'makkah_dist'     => 'Final distance to be confirmed',
                'madinah_hotel'   => 'Markazia-area hotel to be confirmed',
                'madinah_dist'    => 'Markazia area; exact distance to be confirmed',
                'maktab'          => 'Maktab B — subject to final allocation',
                'month'           => 'Hajj 2027',
                'departure_date'  => '',
                'return_date'     => '',
                'departure_city'  => 'Lahore',
                'flight_included' => 'no',
                'air_note'        => 'International air ticket is separate unless included in the final written quotation.',
                'featured'        => '1',
                'tentative'       => '1',
                'highlights'      => "Short Hajj duration\nAzizia shifting phase\nMadinah Markazia stay\nMaktab B source category\nQurbani included in the source package\nFinal written confirmation required",
                'stay'            => "Makkah / Azizia | Shifting phases | Hotel and building allocation to be confirmed | Economy / Standard | Final locations to be confirmed | Sharing | Meals as confirmed\nMina / Arafat | Hajj days | Assigned Maktab tents | Maktab B source category | Holy sites | Shared tent | Muallam meals as confirmed\nMadinah | Final phase | Markazia-area hotel to be confirmed | Economy / Standard | Exact distance to be confirmed | Sharing | As confirmed",
                'facilities'      => "Pre-departure Hajj guidance\nHajj ritual guidance\nGround coordination in Saudi Arabia\nMakkah and Madinah Ziyarat coordination\nOn-ground support",
                'included'        => "Accommodation according to the final stay plan\nHajj visa processing assistance\nGround transport as confirmed\nMaktab arrangements as confirmed\nQurbani according to the approved package\nPre-departure and on-ground guidance",
                'excluded'        => $hajj_exclusions,
                'upgrades'        => "Lower occupancy room | Request current quote | Subject to allocation and hotel availability\nPrivate transport | Request current quote | Subject to the final group plan",
                'documents'       => $common_documents,
                'faqs'            => "Is the duration guaranteed? | No. The final travel schedule depends on flight and Saudi allocation confirmation.\nIs Qurbani included? | It is included in the source package but must appear in the final written quotation.\nAre flights included? | No, unless the final quotation explicitly states otherwise.",
                'cta_label'       => 'Check Hajj Availability',
            ),
        ),
        array(
            'title'   => 'Long Hajj 2027 — Maktab B, C or D',
            'slug'    => 'long-hajj-2027-maktab-b-c-d',
            'type'    => 'Hajj',
            'city'    => 'Karachi',
            'cat'     => array( 'Economy', 'Tentative Hajj 2027' ),
            'content' => 'A tentative extended Hajj 2027 arrangement with an economy stay profile, extended Madinah time and Maktab category subject to final allocation. Confirm dates, hotels, price and inclusions before accepting a booking.',
            'meta'    => array(
                'badge'           => 'Tentative Hajj 2027',
                'subtitle'        => '28–32 Days · Economy Category C · Extended Madinah',
                'travel_type'     => 'Hajj',
                'price'           => 'PKR 1,450,000',
                'price_number'    => '1450000',
                'price_note'      => 'Tentative source price per person; final quotation and availability required.',
                'nights'          => '28–32 Days',
                'duration_days'   => '32',
                'hotel'           => 'Economy Category C',
                'makkah_hotel'    => 'Economy hotel to be confirmed',
                'makkah_dist'     => 'Zone 4/5 source category; exact distance to be confirmed',
                'madinah_hotel'   => 'Extended Madinah hotel stay; final hotel to be confirmed',
                'madinah_dist'    => 'Exact location and distance to be confirmed',
                'maktab'          => 'Maktab B, C or D — final allocation required',
                'month'           => 'Hajj 2027',
                'departure_date'  => '',
                'return_date'     => '',
                'departure_city'  => 'Karachi',
                'flight_included' => 'no',
                'air_note'        => 'International air ticket is separate unless included in the final written quotation.',
                'featured'        => '0',
                'tentative'       => '1',
                'highlights'      => "Extended Hajj duration\nEconomy stay profile\nExtended Madinah phase\nMaktab B, C or D subject to allocation\nQurbani included in the source package\nFinal written confirmation required",
                'stay'            => "Makkah / Azizia | Extended phases | Economy hotel and building allocation to be confirmed | Economy Category C | Zone 4/5 source category | Sharing | Meals as confirmed\nMina / Arafat | Hajj days | Assigned Maktab tents | Maktab B, C or D | Holy sites | Shared tent | Muallam meals as confirmed\nMadinah | Extended phase | Hotel to be confirmed | Economy | Exact location to be confirmed | Sharing | As confirmed",
                'facilities'      => "Pre-departure Hajj guidance\nHajj ritual guidance\nGround coordination in Saudi Arabia\nMakkah and Madinah Ziyarat coordination\nOn-ground support",
                'included'        => "Accommodation according to the final stay plan\nHajj visa processing assistance\nGround transport as confirmed\nMaktab arrangements as confirmed\nQurbani according to the approved package\nPre-departure and on-ground guidance",
                'excluded'        => $hajj_exclusions,
                'upgrades'        => "Improved hotel category | Request current quote | Subject to allocation and availability\nLower occupancy room | Request current quote | Subject to hotel availability",
                'documents'       => $common_documents,
                'faqs'            => "Which Maktab is included? | The source category is Maktab B, C or D; final allocation must be confirmed.\nAre flights included? | No, unless explicitly included in the final written quotation.\nCan the stay plan change? | Yes. Hajj allocations, hotels and schedules remain tentative until confirmed.",
                'cta_label'       => 'Request Current Details',
            ),
        ),
        array(
            'title'   => 'Essential Umrah Package',
            'slug'    => 'essential-umrah-package',
            'type'    => 'Umrah',
            'city'    => 'Karachi',
            'cat'     => 'Economy',
            'content' => 'A flexible Umrah planning option for pilgrims who want visa assistance, accommodation coordination and ground support. Umrah prices change with travel dates, flights, hotel inventory and room sharing, so a current written quote is required.',
            'meta'    => array(
                'badge'           => 'Custom Quote',
                'subtitle'        => '14 Days · Economy accommodation · Flexible dates',
                'travel_type'     => 'Umrah',
                'price'           => 'Request current quote',
                'price_number'    => '',
                'price_note'      => 'Price depends on dates, flights, hotel availability and room sharing.',
                'nights'          => '14 Days',
                'duration_days'   => '14',
                'hotel'           => 'Economy / 3-Star preference',
                'makkah_hotel'    => 'Selected with the pilgrim at quotation stage',
                'makkah_dist'     => 'Confirmed in the written quotation',
                'madinah_hotel'   => 'Selected with the pilgrim at quotation stage',
                'madinah_dist'    => 'Confirmed in the written quotation',
                'maktab'          => 'Not applicable to Umrah',
                'month'           => 'Year-round, subject to visa and hotel availability',
                'departure_date'  => '',
                'return_date'     => '',
                'departure_city'  => 'Karachi',
                'flight_included' => 'no',
                'air_note'        => 'Flights are quoted separately unless requested as part of the written package.',
                'featured'        => '1',
                'tentative'       => '0',
                'highlights'      => "Flexible travel dates\nVisa processing assistance\nMakkah and Madinah hotel coordination\nGround transfer options\nZiyarat options\nCurrent written quote before booking",
                'stay'            => "Makkah | As quoted | Hotel selected at quotation stage | Economy / 3-Star preference | Confirmed in writing | Sharing as selected | As quoted\nMadinah | As quoted | Hotel selected at quotation stage | Economy / 3-Star preference | Confirmed in writing | Sharing as selected | As quoted",
                'facilities'      => "Document guidance\nHotel coordination\nTransfer coordination\nZiyarat planning\nPre-travel guidance\nSupport contact during the arranged journey",
                'included'        => "Umrah visa processing assistance\nAccommodation stated in the final quotation\nGround services stated in the final quotation\nPre-travel document guidance",
                'excluded'        => $umrah_exclusions,
                'upgrades'        => "Closer hotel | Request current quote | Subject to dates and hotel availability\nPrivate room | Request current quote | Subject to hotel availability\nPrivate transport | Request current quote | Subject to itinerary",
                'documents'       => $common_documents,
                'faqs'            => "Why is there no fixed price? | Umrah pricing changes with dates, flights, hotel inventory and room sharing, so we provide a current written quote.\nCan the package be customized? | Yes. Duration, hotel category, distance, flights and room sharing can be tailored.\nAre flights included? | Only when the final written quotation explicitly includes them.",
                'cta_label'       => 'Request Umrah Quote',
            ),
        ),
        array(
            'title'   => 'Comfort Umrah Package',
            'slug'    => 'comfort-umrah-package',
            'type'    => 'Umrah',
            'city'    => 'Islamabad',
            'cat'     => 'Premium',
            'content' => 'A customizable Umrah option for families and pilgrims seeking improved hotel comfort or closer locations. Final hotels, travel dates, flights and price are confirmed through a current written quotation.',
            'meta'    => array(
                'badge'           => 'Custom Quote',
                'subtitle'        => '21 Days · 4/5-Star preference · Family friendly',
                'travel_type'     => 'Umrah',
                'price'           => 'Request current quote',
                'price_number'    => '',
                'price_note'      => 'Price depends on travel dates, flights, hotel location and room configuration.',
                'nights'          => '21 Days',
                'duration_days'   => '21',
                'hotel'           => '4-Star / 5-Star preference',
                'makkah_hotel'    => 'Selected with the pilgrim at quotation stage',
                'makkah_dist'     => 'Closer options quoted subject to availability',
                'madinah_hotel'   => 'Selected with the pilgrim at quotation stage',
                'madinah_dist'    => 'Closer options quoted subject to availability',
                'maktab'          => 'Not applicable to Umrah',
                'month'           => 'Year-round, including Ramadan requests subject to availability',
                'departure_date'  => '',
                'return_date'     => '',
                'departure_city'  => 'Islamabad',
                'flight_included' => 'no',
                'air_note'        => 'Flights are quoted separately unless requested as part of the written package.',
                'featured'        => '1',
                'tentative'       => '0',
                'highlights'      => "Improved hotel preference\nFlexible Makkah and Madinah stay plan\nFamily room options\nPrivate transfer options\nVisa assistance\nCurrent written quote before booking",
                'stay'            => "Makkah | As quoted | 4/5-Star option selected at quotation stage | Premium preference | Confirmed in writing | Room type selected | As quoted\nMadinah | As quoted | 4/5-Star option selected at quotation stage | Premium preference | Confirmed in writing | Room type selected | As quoted",
                'facilities'      => "Document and visa guidance\nPremium hotel coordination\nPrivate or shared transfer options\nZiyarat planning\nFamily and elderly-traveler requirements review\nSupport contact during the arranged journey",
                'included'        => "Umrah visa processing assistance\nAccommodation stated in the final quotation\nGround services stated in the final quotation\nPre-travel document guidance",
                'excluded'        => $umrah_exclusions,
                'upgrades'        => "Haram-view or closer room | Request current quote | Subject to hotel availability\nSuite or family room | Request current quote | Subject to hotel availability\nPrivate transport | Request current quote | Subject to itinerary",
                'documents'       => $common_documents,
                'faqs'            => "Can I request hotels close to the Haramain? | Yes. We quote available options with the hotel name and distance stated in writing.\nCan family rooms be arranged? | Family and lower-occupancy rooms can be requested subject to hotel availability.\nIs Ramadan pricing fixed? | No. Ramadan inventory is highly date-sensitive and requires a current quote.",
                'cta_label'       => 'Build My Umrah Plan',
            ),
        ),
    );
}

function qafala_pixel_seed_packages() {
    if ( 2 === (int) get_option( 'qafala_pixel_seeded_packages_version', 0 ) ) {
        return;
    }

    qafala_pixel_seed_terms();
    $complete = true;

    foreach ( qafala_pixel_starter_packages() as $index => $package ) {
        $existing = get_page_by_path( $package['slug'], OBJECT, 'qafala_package' );
        if ( $existing ) {
            continue;
        }

        $post_id = wp_insert_post(
            array(
                'post_type'    => 'qafala_package',
                'post_title'   => $package['title'],
                'post_name'    => $package['slug'],
                'post_content' => $package['content'],
                'post_excerpt' => qafala_pixel_excerpt( $package['content'], 28 ),
                'post_status'  => 'publish',
                'menu_order'   => $index + 1,
            ),
            true
        );

        if ( is_wp_error( $post_id ) ) {
            $complete = false;
            continue;
        }

        wp_set_object_terms( $post_id, $package['type'], 'qafala_package_type', false );
        wp_set_object_terms( $post_id, $package['city'], 'qafala_departure_city', false );
        wp_set_object_terms( $post_id, $package['cat'], 'qafala_package_category', false );
        foreach ( $package['meta'] as $key => $value ) {
            update_post_meta( $post_id, '_qf_' . $key, $value );
        }
        update_post_meta( $post_id, '_qf_starter_package_version', '2' );
    }

    if ( $complete ) {
        update_option( 'qafala_pixel_seeded_packages_version', 2, false );
    }
}
