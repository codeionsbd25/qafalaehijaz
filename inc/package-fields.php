<?php
/**
 * Optimized package fields, repeaters, validation and compatibility sync.
 *
 * Replace the existing package-fields PHP file with this file.
 * It is designed for the qafala_package custom post type.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Package editor tabs.
 *
 * @return array<string,string>
 */
function qafala_pixel_package_sections() {
    return array(
        'overview'     => __( 'Overview', 'qafala-pixel' ),
        'travel'       => __( 'Dates & Flights', 'qafala-pixel' ),
        'itinerary'    => __( 'Stay & Schedule', 'qafala-pixel' ),
        'pricing'      => __( 'Pricing', 'qafala-pixel' ),
        'services'     => __( 'Features & Requirements', 'qafala-pixel' ),
        'media_contact'=> __( 'Media & Contact', 'qafala-pixel' ),
    );
}

/**
 * Central field schema.
 *
 * Supported types:
 * text, textarea, number, date, email, tel, url, select, checkbox,
 * checkbox_group, media and repeater.
 *
 * @return array<string,array<string,mixed>>
 */
function qafala_pixel_package_fields() {
    $blank = array( '' => __( 'Select an option', 'qafala-pixel' ) );

    $currency_options = array(
        ''    => __( 'Select currency', 'qafala-pixel' ),
        'PKR' => 'PKR',
        'SAR' => 'SAR',
        'USD' => 'USD',
        'GBP' => 'GBP',
    );

    $location_options = array(
        ''        => __( 'Select location', 'qafala-pixel' ),
        'makkah'  => __( 'Makkah', 'qafala-pixel' ),
        'madinah' => __( 'Madinah', 'qafala-pixel' ),
        'azizia'  => __( 'Azizia', 'qafala-pixel' ),
        'mashair' => __( 'Mashair', 'qafala-pixel' ),
        'jeddah'  => __( 'Jeddah', 'qafala-pixel' ),
        'mina'    => __( 'Mina', 'qafala-pixel' ),
        'arafat'  => __( 'Arafat', 'qafala-pixel' ),
        'muzdalifah' => __( 'Muzdalifah', 'qafala-pixel' ),
        'other'   => __( 'Other', 'qafala-pixel' ),
    );

    $meal_options = array(
        ''           => __( 'Select meal plan', 'qafala-pixel' ),
        'none'       => __( 'No meals', 'qafala-pixel' ),
        'breakfast'  => __( 'Breakfast', 'qafala-pixel' ),
        'half_board' => __( 'Half board', 'qafala-pixel' ),
        'full_board' => __( 'Full board', 'qafala-pixel' ),
        'custom'     => __( 'Custom', 'qafala-pixel' ),
    );

    $occupancy_options = array(
        ''       => __( 'Select occupancy', 'qafala-pixel' ),
        'quad'   => __( 'Quad sharing', 'qafala-pixel' ),
        'triple' => __( 'Triple sharing', 'qafala-pixel' ),
        'double' => __( 'Double sharing', 'qafala-pixel' ),
        'single' => __( 'Single room', 'qafala-pixel' ),
        'custom' => __( 'Custom', 'qafala-pixel' ),
    );

    return array(
        // Overview.
        'package_code' => array(
            'section'     => 'overview',
            'label'       => __( 'Package Code', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'HP-01',
            'description' => __( 'Unique public code shown on the brochure and package page.', 'qafala-pixel' ),
        ),
        'package_status' => array(
            'section' => 'overview',
            'label'   => __( 'Package Status', 'qafala-pixel' ),
            'type'    => 'select',
            'default' => 'tentative',
            'options' => array(
                'tentative' => __( 'Tentative', 'qafala-pixel' ),
                'confirmed' => __( 'Confirmed', 'qafala-pixel' ),
                'on_request'=> __( 'Available on request', 'qafala-pixel' ),
                'sold_out'  => __( 'Sold out', 'qafala-pixel' ),
                'closed'    => __( 'Closed', 'qafala-pixel' ),
            ),
        ),
        'travel_type' => array(
            'section' => 'overview',
            'label'   => __( 'Travel Type', 'qafala-pixel' ),
            'type'    => 'select',
            'default' => 'Hajj',
            'options' => array(
                ''      => __( 'Select type', 'qafala-pixel' ),
                'Hajj'  => __( 'Hajj', 'qafala-pixel' ),
                'Umrah' => __( 'Umrah', 'qafala-pixel' ),
            ),
        ),
        'package_year' => array(
            'section' => 'overview',
            'label'   => __( 'Package Year', 'qafala-pixel' ),
            'type'    => 'number',
            'min'     => 2020,
            'max'     => 2100,
            'step'    => 1,
            'default' => (string) ( (int) gmdate( 'Y' ) + 1 ),
        ),
        'provider_name' => array(
            'section'     => 'overview',
            'label'       => __( 'Package Provider / Supplier', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Pak Saudia Najm Service & Development (Pvt) Ltd.',
        ),
        'organizer_name' => array(
            'section'     => 'overview',
            'label'       => __( 'Organizer / Munazzam', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Al Kafeel Munazzam',
        ),
        'enrollment_number' => array(
            'section'     => 'overview',
            'label'       => __( 'Enrollment / Licence Number', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'EN # 2138',
        ),
        'category' => array(
            'section'     => 'overview',
            'label'       => __( 'Category', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Category-A',
        ),
        'zone' => array(
            'section'     => 'overview',
            'label'       => __( 'Zone', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Zone-1',
        ),
        'azizia_plan' => array(
            'section' => 'overview',
            'label'   => __( 'Azizia Arrangement', 'qafala-pixel' ),
            'type'    => 'select',
            'options' => array(
                ''             => __( 'Not specified', 'qafala-pixel' ),
                'included'     => __( 'Included', 'qafala-pixel' ),
                'without'      => __( 'Without Azizia', 'qafala-pixel' ),
                'optional'     => __( 'Optional', 'qafala-pixel' ),
                'not_applicable'=> __( 'Not applicable', 'qafala-pixel' ),
            ),
        ),
        'duration_min_days' => array(
            'section'     => 'overview',
            'label'       => __( 'Minimum Duration (Days)', 'qafala-pixel' ),
            'type'        => 'number',
            'min'         => 1,
            'step'        => 1,
            'placeholder' => '12',
        ),
        'duration_max_days' => array(
            'section'     => 'overview',
            'label'       => __( 'Maximum Duration (Days)', 'qafala-pixel' ),
            'type'        => 'number',
            'min'         => 1,
            'step'        => 1,
            'placeholder' => '14',
        ),
        'duration_display' => array(
            'section'     => 'overview',
            'label'       => __( 'Duration Display Text', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => '12 - 14 Days',
            'description' => __( 'Leave blank to generate this automatically from the minimum and maximum duration.', 'qafala-pixel' ),
        ),
        'badge' => array(
            'section'     => 'overview',
            'label'       => __( 'Card Badge', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Tentative Package',
        ),
        'subtitle' => array(
            'section'     => 'overview',
            'label'       => __( 'Short Subtitle', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Hajj 2027 - Category A | Zone 1',
        ),
        'price_note' => array(
            'section'     => 'overview',
            'label'       => __( 'General Price Note', 'qafala-pixel' ),
            'type'        => 'textarea',
            'rows'        => 3,
            'description' => __( 'Example: Prices are per person and exclude airfare.', 'qafala-pixel' ),
        ),
        'featured' => array(
            'section' => 'overview',
            'label'   => __( 'Featured Package', 'qafala-pixel' ),
            'type'    => 'checkbox',
        ),
        'tentative' => array(
            'section'     => 'overview',
            'label'       => __( 'Show Tentative Notice', 'qafala-pixel' ),
            'type'        => 'checkbox',
            'default'     => '1',
            'description' => __( 'Keep enabled while dates, prices, hotels, transport or availability are awaiting final confirmation.', 'qafala-pixel' ),
        ),

        // Travel and airfare.
        'arrival_saudi_date' => array(
            'section' => 'travel',
            'label'   => __( 'Arrival Date in Saudi Arabia', 'qafala-pixel' ),
            'type'    => 'date',
        ),
        'arrival_point' => array(
            'section' => 'travel',
            'label'   => __( 'Arrival Point', 'qafala-pixel' ),
            'type'    => 'select',
            'options' => array(
                ''        => __( 'Select arrival point', 'qafala-pixel' ),
                'jeddah'  => __( 'Jeddah', 'qafala-pixel' ),
                'madinah' => __( 'Madinah', 'qafala-pixel' ),
                'azizia'  => __( 'Azizia', 'qafala-pixel' ),
                'makkah'  => __( 'Makkah', 'qafala-pixel' ),
                'other'   => __( 'Other', 'qafala-pixel' ),
            ),
        ),
        'arrival_point_custom' => array(
            'section'     => 'travel',
            'label'       => __( 'Custom Arrival Point', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => __( 'Use only when “Other” is selected.', 'qafala-pixel' ),
        ),
        'departure_saudi_date' => array(
            'section' => 'travel',
            'label'   => __( 'Departure Date from Saudi Arabia', 'qafala-pixel' ),
            'type'    => 'date',
        ),
        'departure_point' => array(
            'section' => 'travel',
            'label'   => __( 'Departure Point', 'qafala-pixel' ),
            'type'    => 'select',
            'options' => array(
                ''        => __( 'Select departure point', 'qafala-pixel' ),
                'jeddah'  => __( 'Jeddah', 'qafala-pixel' ),
                'madinah' => __( 'Madinah', 'qafala-pixel' ),
                'other'   => __( 'Other', 'qafala-pixel' ),
            ),
        ),
        'departure_point_custom' => array(
            'section'     => 'travel',
            'label'       => __( 'Custom Departure Point', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => __( 'Use only when “Other” is selected.', 'qafala-pixel' ),
        ),
        'departure_cities' => array(
            'section' => 'travel',
            'label'   => __( 'Available Departure Cities', 'qafala-pixel' ),
            'type'    => 'checkbox_group',
            'wide'    => true,
            'options' => array(
                'islamabad' => __( 'Islamabad', 'qafala-pixel' ),
                'lahore'    => __( 'Lahore', 'qafala-pixel' ),
                'karachi'   => __( 'Karachi', 'qafala-pixel' ),
                'multicity' => __( 'Multiple cities / subject to booking', 'qafala-pixel' ),
            ),
        ),
        'departure_city_other' => array(
            'section' => 'travel',
            'label'   => __( 'Other Departure City / Note', 'qafala-pixel' ),
            'type'    => 'text',
        ),
        'airfare_status' => array(
            'section' => 'travel',
            'label'   => __( 'Airfare Status', 'qafala-pixel' ),
            'type'    => 'select',
            'options' => array(
                ''                  => __( 'Not specified', 'qafala-pixel' ),
                'included'          => __( 'Included in package price', 'qafala-pixel' ),
                'excluded_estimate' => __( 'Excluded - estimated amount shown', 'qafala-pixel' ),
                'excluded_actual'   => __( 'Excluded - charged at actual cost', 'qafala-pixel' ),
                'optional'          => __( 'Optional', 'qafala-pixel' ),
            ),
        ),
        'estimated_airfare' => array(
            'section'     => 'travel',
            'label'       => __( 'Estimated Airfare (PKR)', 'qafala-pixel' ),
            'type'        => 'number',
            'min'         => 0,
            'step'        => 1,
            'placeholder' => '350000',
            'description' => __( 'Enter the PKR amount manually. No automatic exchange conversion is applied.', 'qafala-pixel' ),
        ),
        'estimated_airfare_usd' => array(
            'section' => 'travel',
            'label'   => __( 'Estimated Airfare (USD)', 'qafala-pixel' ),
            'type'    => 'number',
            'min'     => 0,
            'step'    => 1,
        ),
        'estimated_airfare_gbp' => array(
            'section' => 'travel',
            'label'   => __( 'Estimated Airfare (GBP)', 'qafala-pixel' ),
            'type'    => 'number',
            'min'     => 0,
            'step'    => 1,
        ),
        'airfare_currency' => array(
            'section' => 'travel',
            'label'   => __( 'Legacy Airfare Currency', 'qafala-pixel' ),
            'type'    => 'hidden',
            'default' => 'PKR',
            'options' => $currency_options,
        ),
        'air_note' => array(
            'section'     => 'travel',
            'label'       => __( 'Air Ticket Notice', 'qafala-pixel' ),
            'type'        => 'textarea',
            'wide'        => true,
            'rows'        => 4,
            'description' => __( 'Store all airfare conditions, route notes and actual-cost disclaimers here.', 'qafala-pixel' ),
        ),
        'last_verified' => array(
            'section'     => 'travel',
            'label'       => __( 'Details Last Verified', 'qafala-pixel' ),
            'type'        => 'date',
            'description' => __( 'Useful for tentative packages and future price reviews.', 'qafala-pixel' ),
        ),

        // Stay summaries and itinerary.
        'stay_summaries' => array(
            'section'     => 'itinerary',
            'label'       => __( 'Stay Summary Blocks', 'qafala-pixel' ),
            'type'        => 'repeater',
            'wide'        => true,
            'add_label'   => __( 'Add stay summary', 'qafala-pixel' ),
            'description' => __( 'Use this for headings such as “Stay in Makkah - 11 Days” and “Stay in Madinah - 3 Days”.', 'qafala-pixel' ),
            'fields'      => array(
                'label' => array(
                    'label'       => __( 'Display Label', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Stay in Makkah',
                ),
                'location' => array(
                    'label'   => __( 'Location', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => $location_options,
                ),
                'total_days' => array(
                    'label' => __( 'Total Days', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'meal_plan' => array(
                    'label'   => __( 'Main Meal Plan', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => $meal_options,
                ),
                'note' => array(
                    'label' => __( 'Summary Note', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 2,
                ),
            ),
        ),
        'schedule_segments' => array(
            'section'     => 'itinerary',
            'label'       => __( 'Detailed Schedule Segments', 'qafala-pixel' ),
            'type'        => 'repeater',
            'wide'        => true,
            'add_label'   => __( 'Add schedule segment', 'qafala-pixel' ),
            'description' => __( 'Create one row for each hotel stay, Azizia period, Mashair period, transfer or other schedule block.', 'qafala-pixel' ),
            'fields'      => array(
                'segment_label' => array(
                    'label'       => __( 'Segment Label', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Stay in Makkah',
                ),
                'location' => array(
                    'label'   => __( 'Location', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => $location_options,
                ),
                'custom_location' => array(
                    'label'       => __( 'Custom Location', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => __( 'Only for “Other”.', 'qafala-pixel' ),
                ),
                'segment_type' => array(
                    'label'   => __( 'Accommodation / Segment Type', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''          => __( 'Select type', 'qafala-pixel' ),
                        'hotel'     => __( 'Hotel', 'qafala-pixel' ),
                        'azizia'    => __( 'Azizia transit accommodation', 'qafala-pixel' ),
                        'mashair'   => __( 'Mashair / tents', 'qafala-pixel' ),
                        'transfer'  => __( 'Transfer / travel day', 'qafala-pixel' ),
                        'ziyarat'   => __( 'Ziyarat / guided visit', 'qafala-pixel' ),
                        'other'     => __( 'Other', 'qafala-pixel' ),
                    ),
                ),
                'start_date' => array(
                    'label' => __( 'Start Date', 'qafala-pixel' ),
                    'type'  => 'date',
                ),
                'end_date' => array(
                    'label' => __( 'End Date', 'qafala-pixel' ),
                    'type'  => 'date',
                ),
                'hijri_start' => array(
                    'label'       => __( 'Hijri Start', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => '04 ZH',
                ),
                'hijri_end' => array(
                    'label'       => __( 'Hijri End', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => '08 ZH',
                ),
                'duration_days' => array(
                    'label' => __( 'Duration (Days)', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'accommodation_name' => array(
                    'label'       => __( 'Hotel / Accommodation Name', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Mövenpick Hotel',
                ),
                'similar_allowed' => array(
                    'label' => __( '“Or Similar” Allowed', 'qafala-pixel' ),
                    'type'  => 'checkbox',
                ),
                'distance_value' => array(
                    'label' => __( 'Distance', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => '0.01',
                ),
                'distance_unit' => array(
                    'label'   => __( 'Distance Unit', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''   => __( 'Select unit', 'qafala-pixel' ),
                        'm'  => __( 'Metres', 'qafala-pixel' ),
                        'km' => __( 'Kilometres', 'qafala-pixel' ),
                    ),
                ),
                'distance_from' => array(
                    'label'       => __( 'Distance From', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Haram / Masjid Nabawi / Mina',
                ),
                'meal_plan' => array(
                    'label'   => __( 'Meal Plan', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => $meal_options,
                ),
                'meal_details' => array(
                    'label'       => __( 'Meal Details', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Breakfast & Dinner',
                ),
                'room_sharing' => array(
                    'label'       => __( 'Room / Sharing Arrangement', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => '4 persons per room, gender based',
                ),
                'notes' => array(
                    'label' => __( 'Segment Notes', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 3,
                ),
            ),
        ),

        // Pricing.
        'prices' => array(
            'section'     => 'pricing',
            'label'       => __( 'Package Prices', 'qafala-pixel' ),
            'type'        => 'repeater',
            'wide'        => true,
            'add_label'   => __( 'Add package price', 'qafala-pixel' ),
            'description' => __( 'Create separate rows for Quad, Triple, Double, Single or any custom occupancy.', 'qafala-pixel' ),
            'fields'      => array(
                'occupancy' => array(
                    'label'   => __( 'Occupancy', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => $occupancy_options,
                ),
                'custom_label' => array(
                    'label'       => __( 'Custom Label', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => __( 'Only for custom occupancy.', 'qafala-pixel' ),
                ),
                'amount' => array(
                    'label'       => __( 'PKR Amount', 'qafala-pixel' ),
                    'type'        => 'number',
                    'min'         => 0,
                    'step'        => 1,
                    'description' => __( 'Main package amount in Pakistani Rupees.', 'qafala-pixel' ),
                ),
                'amount_usd' => array(
                    'label'       => __( 'USD Amount', 'qafala-pixel' ),
                    'type'        => 'number',
                    'min'         => 0,
                    'step'        => 1,
                    'description' => __( 'Enter the US Dollar amount manually.', 'qafala-pixel' ),
                ),
                'amount_gbp' => array(
                    'label'       => __( 'GBP Amount', 'qafala-pixel' ),
                    'type'        => 'number',
                    'min'         => 0,
                    'step'        => 1,
                    'description' => __( 'Enter the British Pound amount manually.', 'qafala-pixel' ),
                ),
                'currency' => array(
                    'label'   => __( 'Legacy Currency', 'qafala-pixel' ),
                    'type'    => 'hidden',
                    'default' => 'PKR',
                    'options' => $currency_options,
                ),
                'scope' => array(
                    'label'   => __( 'Price Scope', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''             => __( 'Select scope', 'qafala-pixel' ),
                        'full_package' => __( 'Full package', 'qafala-pixel' ),
                        'madinah_only' => __( 'Madinah portion only', 'qafala-pixel' ),
                        'makkah_only'  => __( 'Makkah portion only', 'qafala-pixel' ),
                        'azizia_only'  => __( 'Azizia portion only', 'qafala-pixel' ),
                        'other'        => __( 'Other', 'qafala-pixel' ),
                    ),
                ),
                'per_person' => array(
                    'label' => __( 'Per Person', 'qafala-pixel' ),
                    'type'  => 'checkbox',
                ),
                'includes_airfare' => array(
                    'label' => __( 'Includes Airfare', 'qafala-pixel' ),
                    'type'  => 'checkbox',
                ),
                'is_primary' => array(
                    'label'       => __( 'Primary / Starting Price', 'qafala-pixel' ),
                    'type'        => 'checkbox',
                    'description' => __( 'Use this price on archive cards and filters.', 'qafala-pixel' ),
                ),
                'note' => array(
                    'label' => __( 'Price Note', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 2,
                ),
            ),
        ),
        'optional_charges' => array(
            'section'     => 'pricing',
            'label'       => __( 'Optional Charges & Supplements', 'qafala-pixel' ),
            'type'        => 'repeater',
            'wide'        => true,
            'add_label'   => __( 'Add optional charge', 'qafala-pixel' ),
            'description' => __( 'Use for Azizia separate-room charges, Mashair transport, train tickets, estimated airfare or other extras.', 'qafala-pixel' ),
            'fields'      => array(
                'charge_type' => array(
                    'label'   => __( 'Charge Type', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''                  => __( 'Select charge type', 'qafala-pixel' ),
                        'azizia_room'       => __( 'Azizia separate room', 'qafala-pixel' ),
                        'mashair_transport' => __( 'Mashair transport / GMC', 'qafala-pixel' ),
                        'train'             => __( 'Inter-city train', 'qafala-pixel' ),
                        'airfare'           => __( 'Airfare', 'qafala-pixel' ),
                        'room_upgrade'      => __( 'Room upgrade', 'qafala-pixel' ),
                        'other'             => __( 'Other', 'qafala-pixel' ),
                    ),
                ),
                'title' => array(
                    'label'       => __( 'Display Title', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Triple room service in Azizia',
                ),
                'occupancy' => array(
                    'label'   => __( 'Related Occupancy', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => $occupancy_options,
                ),
                'amount' => array(
                    'label' => __( 'PKR Amount', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'amount_usd' => array(
                    'label' => __( 'USD Amount', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'amount_gbp' => array(
                    'label' => __( 'GBP Amount', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'currency' => array(
                    'label'   => __( 'Legacy Currency', 'qafala-pixel' ),
                    'type'    => 'hidden',
                    'default' => 'PKR',
                    'options' => $currency_options,
                ),
                'basis' => array(
                    'label'   => __( 'Charge Basis', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''           => __( 'Select basis', 'qafala-pixel' ),
                        'per_person' => __( 'Per person', 'qafala-pixel' ),
                        'per_room'   => __( 'Per room', 'qafala-pixel' ),
                        'fixed'      => __( 'Fixed amount', 'qafala-pixel' ),
                        'actual'     => __( 'Actual cost', 'qafala-pixel' ),
                    ),
                ),
                'note' => array(
                    'label' => __( 'Charge Note', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 2,
                ),
            ),
        ),

        // Features, inclusions and requirements.
        'feature_blocks' => array(
            'section'     => 'services',
            'label'       => __( 'Detailed Feature Blocks', 'qafala-pixel' ),
            'type'        => 'repeater',
            'wide'        => true,
            'add_label'   => __( 'Add feature block', 'qafala-pixel' ),
            'description' => __( 'Use for Azizia, Mashair, Qurbani, Ziyarat, Transport, Air Ticket and any other detailed brochure section.', 'qafala-pixel' ),
            'fields'      => array(
                'feature_type' => array(
                    'label'   => __( 'Feature Type', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''              => __( 'Select feature type', 'qafala-pixel' ),
                        'azizia'        => __( 'Azizia', 'qafala-pixel' ),
                        'mashair'       => __( 'Mashair', 'qafala-pixel' ),
                        'qurbani'       => __( 'Qurbani', 'qafala-pixel' ),
                        'ziyarat'       => __( 'Ziyarat', 'qafala-pixel' ),
                        'transport'     => __( 'Transport', 'qafala-pixel' ),
                        'air_ticket'    => __( 'Air ticket', 'qafala-pixel' ),
                        'accommodation' => __( 'Accommodation', 'qafala-pixel' ),
                        'meals'         => __( 'Meals', 'qafala-pixel' ),
                        'guide'         => __( 'Experienced guide', 'qafala-pixel' ),
                        'other'         => __( 'Other', 'qafala-pixel' ),
                    ),
                ),
                'title' => array(
                    'label' => __( 'Heading', 'qafala-pixel' ),
                    'type'  => 'text',
                ),
                'included' => array(
                    'label' => __( 'Included', 'qafala-pixel' ),
                    'type'  => 'checkbox',
                ),
                'extra_cost' => array(
                    'label' => __( 'Extra Cost (PKR)', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'extra_cost_usd' => array(
                    'label' => __( 'Extra Cost (USD)', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'extra_cost_gbp' => array(
                    'label' => __( 'Extra Cost (GBP)', 'qafala-pixel' ),
                    'type'  => 'number',
                    'min'   => 0,
                    'step'  => 1,
                ),
                'currency' => array(
                    'label'   => __( 'Legacy Currency', 'qafala-pixel' ),
                    'type'    => 'hidden',
                    'default' => 'PKR',
                    'options' => $currency_options,
                ),
                'cost_basis' => array(
                    'label'   => __( 'Cost Basis', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''           => __( 'Not applicable', 'qafala-pixel' ),
                        'per_person' => __( 'Per person', 'qafala-pixel' ),
                        'per_room'   => __( 'Per room', 'qafala-pixel' ),
                        'actual'     => __( 'Actual cost', 'qafala-pixel' ),
                    ),
                ),
                'content' => array(
                    'label' => __( 'Full Description', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 4,
                ),
            ),
        ),
        'inclusions' => array(
            'section' => 'services',
            'label'   => __( 'Standard Inclusions', 'qafala-pixel' ),
            'type'    => 'checkbox_group',
            'wide'    => true,
            'options' => array(
                'accommodation' => __( 'Accommodation', 'qafala-pixel' ),
                'meals'         => __( 'Meals', 'qafala-pixel' ),
                'transport'     => __( 'Transport', 'qafala-pixel' ),
                'ziyarat'       => __( 'Ziyarat', 'qafala-pixel' ),
                'guide'         => __( 'Experienced guide', 'qafala-pixel' ),
                'qurbani'       => __( 'Qurbani', 'qafala-pixel' ),
                'airfare'       => __( 'Airfare', 'qafala-pixel' ),
                'azizia'        => __( 'Azizia stay', 'qafala-pixel' ),
                'mashair'       => __( 'Mashair services', 'qafala-pixel' ),
            ),
        ),
        'custom_inclusions' => array(
            'section'   => 'services',
            'label'     => __( 'Additional Inclusions', 'qafala-pixel' ),
            'type'      => 'repeater',
            'wide'      => true,
            'add_label' => __( 'Add inclusion', 'qafala-pixel' ),
            'fields'    => array(
                'item' => array(
                    'label' => __( 'Inclusion', 'qafala-pixel' ),
                    'type'  => 'text',
                    'wide'  => true,
                ),
                'note' => array(
                    'label' => __( 'Note', 'qafala-pixel' ),
                    'type'  => 'text',
                    'wide'  => true,
                ),
            ),
        ),
        'package_exclusions' => array(
            'section'   => 'services',
            'label'     => __( 'Exclusions', 'qafala-pixel' ),
            'type'      => 'repeater',
            'wide'      => true,
            'add_label' => __( 'Add exclusion', 'qafala-pixel' ),
            'fields'    => array(
                'item' => array(
                    'label' => __( 'Exclusion', 'qafala-pixel' ),
                    'type'  => 'text',
                    'wide'  => true,
                ),
                'note' => array(
                    'label' => __( 'Note', 'qafala-pixel' ),
                    'type'  => 'text',
                    'wide'  => true,
                ),
            ),
        ),
        'requirements' => array(
            'section'     => 'services',
            'label'       => __( 'Documents & Booking Requirements', 'qafala-pixel' ),
            'type'        => 'repeater',
            'wide'        => true,
            'add_label'   => __( 'Add requirement', 'qafala-pixel' ),
            'description' => __( 'Store passport validity, photographs, CNIC, next-of-kin, blood group, ID card and payment requirements as separate rows.', 'qafala-pixel' ),
            'fields'      => array(
                'requirement_type' => array(
                    'label'   => __( 'Requirement Type', 'qafala-pixel' ),
                    'type'    => 'select',
                    'options' => array(
                        ''            => __( 'Select type', 'qafala-pixel' ),
                        'passport'    => __( 'Passport', 'qafala-pixel' ),
                        'photographs' => __( 'Photographs', 'qafala-pixel' ),
                        'cnic'        => __( 'CNIC', 'qafala-pixel' ),
                        'next_of_kin' => __( 'Next of kin', 'qafala-pixel' ),
                        'blood_group' => __( 'Blood group', 'qafala-pixel' ),
                        'id_card'     => __( 'ID card', 'qafala-pixel' ),
                        'payment'     => __( 'Payment', 'qafala-pixel' ),
                        'other'       => __( 'Other', 'qafala-pixel' ),
                    ),
                ),
                'label' => array(
                    'label' => __( 'Requirement', 'qafala-pixel' ),
                    'type'  => 'text',
                ),
                'mandatory' => array(
                    'label' => __( 'Mandatory', 'qafala-pixel' ),
                    'type'  => 'checkbox',
                ),
                'valid_until' => array(
                    'label'       => __( 'Validity / Deadline', 'qafala-pixel' ),
                    'type'        => 'text',
                    'placeholder' => 'Valid till 16 November 2027',
                ),
                'details' => array(
                    'label' => __( 'Details', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 2,
                ),
            ),
        ),
        'payment_methods' => array(
            'section' => 'services',
            'label'   => __( 'Accepted Payment Methods', 'qafala-pixel' ),
            'type'    => 'checkbox_group',
            'wide'    => true,
            'options' => array(
                'online'        => __( 'Online payment', 'qafala-pixel' ),
                'pay_order'     => __( 'Pay order', 'qafala-pixel' ),
                'bank_draft'    => __( 'Bank draft', 'qafala-pixel' ),
                'cheque'        => __( 'Cheque', 'qafala-pixel' ),
                'bank_transfer' => __( 'Bank transfer', 'qafala-pixel' ),
                'cash'          => __( 'Cash', 'qafala-pixel' ),
                'card'          => __( 'Card', 'qafala-pixel' ),
            ),
        ),
        'package_highlights' => array(
            'section'   => 'services',
            'label'     => __( 'Package Highlights', 'qafala-pixel' ),
            'type'      => 'repeater',
            'wide'      => true,
            'add_label' => __( 'Add highlight', 'qafala-pixel' ),
            'fields'    => array(
                'item' => array(
                    'label' => __( 'Highlight', 'qafala-pixel' ),
                    'type'  => 'text',
                    'wide'  => true,
                ),
            ),
        ),
        'package_faqs' => array(
            'section'   => 'services',
            'label'     => __( 'Package FAQs', 'qafala-pixel' ),
            'type'      => 'repeater',
            'wide'      => true,
            'add_label' => __( 'Add FAQ', 'qafala-pixel' ),
            'fields'    => array(
                'question' => array(
                    'label' => __( 'Question', 'qafala-pixel' ),
                    'type'  => 'text',
                    'wide'  => true,
                ),
                'answer' => array(
                    'label' => __( 'Answer', 'qafala-pixel' ),
                    'type'  => 'textarea',
                    'wide'  => true,
                    'rows'  => 3,
                ),
            ),
        ),

        // Media and package contact.
        'brochure_image_id' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Brochure / Poster Image', 'qafala-pixel' ),
            'type'        => 'media',
            'media_type'  => 'image',
            'description' => __( 'Optional full package poster. Continue using Featured Image for the package card image.', 'qafala-pixel' ),
        ),
        'brochure_pdf_id' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Package Brochure PDF', 'qafala-pixel' ),
            'type'        => 'media',
            'media_type'  => 'document',
            'description' => __( 'Attach the original supplier PDF for internal reference or public download.', 'qafala-pixel' ),
        ),
        'source_page' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Source PDF Page', 'qafala-pixel' ),
            'type'        => 'number',
            'min'         => 1,
            'step'        => 1,
            'description' => __( 'Page number containing this package in a combined brochure.', 'qafala-pixel' ),
        ),
        'contact_phone' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Legacy Package Contact Phone', 'qafala-pixel' ),
            'type'        => 'tel',
            'description' => __( 'The frontend now uses Qafala Settings. This field is retained for existing package data.', 'qafala-pixel' ),
        ),
        'contact_whatsapp' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Legacy Package WhatsApp', 'qafala-pixel' ),
            'type'        => 'tel',
            'description' => __( 'The frontend now uses Qafala Settings. This field is retained for existing package data.', 'qafala-pixel' ),
        ),
        'contact_email' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Legacy Package Contact Email', 'qafala-pixel' ),
            'type'        => 'email',
            'description' => __( 'The frontend now uses Qafala Settings. This field is retained for existing package data.', 'qafala-pixel' ),
        ),
        'office_address' => array(
            'section' => 'media_contact',
            'label'   => __( 'Office Address', 'qafala-pixel' ),
            'type'    => 'textarea',
            'wide'    => true,
            'rows'    => 3,
        ),
        'terms_note' => array(
            'section' => 'media_contact',
            'label'   => __( 'Terms / Important Notes', 'qafala-pixel' ),
            'type'    => 'textarea',
            'wide'    => true,
            'rows'    => 4,
        ),
        'cta_label' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Package CTA Label', 'qafala-pixel' ),
            'type'        => 'text',
            'placeholder' => 'Get More Info',
        ),
        'cta_url' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Custom CTA URL', 'qafala-pixel' ),
            'type'        => 'url',
            'description' => __( 'Leave blank to use the website’s default enquiry flow.', 'qafala-pixel' ),
        ),
        'display_order' => array(
            'section'     => 'media_contact',
            'label'       => __( 'Display Order', 'qafala-pixel' ),
            'type'        => 'number',
            'min'         => 0,
            'step'        => 1,
            'description' => __( 'Lower numbers can be displayed first by your archive query.', 'qafala-pixel' ),
        ),
    );
}

/**
 * Read a package field with a schema-aware default.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key.
 * @param mixed  $default Optional fallback.
 * @return mixed
 */
function qafala_pixel_get_package_field( $post_id, $key, $default = null ) {
    $fields = qafala_pixel_package_fields();

    if ( ! isset( $fields[ $key ] ) ) {
        return $default;
    }

    $field = $fields[ $key ];
    $value = get_post_meta( $post_id, '_qf_' . $key, true );

    if ( in_array( $field['type'], array( 'repeater', 'checkbox_group' ), true ) ) {
        return is_array( $value ) ? $value : array();
    }

    if ( '' === $value && array_key_exists( 'default', $field ) ) {
        return $field['default'];
    }

    return '' === $value && null !== $default ? $default : $value;
}

/**
 * Return all structured package data.
 *
 * @param int $post_id Post ID.
 * @return array<string,mixed>
 */
function qafala_pixel_get_package_data( $post_id ) {
    $data = array();

    foreach ( qafala_pixel_package_fields() as $key => $field ) {
        $data[ $key ] = qafala_pixel_get_package_field( $post_id, $key );
    }

    return $data;
}

/**
 * Register the package metabox.
 */
function qafala_pixel_add_package_metabox() {
    add_meta_box(
        'qafala_pixel_package_details',
        esc_html__( 'Qafala Package Details', 'qafala-pixel' ),
        'qafala_pixel_package_metabox_html',
        'qafala_package',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'qafala_pixel_add_package_metabox' );

/**
 * Load WordPress media and sortable support only on package edit screens.
 *
 * @param string $hook Current admin hook.
 */
function qafala_pixel_package_admin_assets( $hook ) {
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
        return;
    }

    $screen = get_current_screen();

    if ( ! $screen || 'qafala_package' !== $screen->post_type ) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script( 'jquery-ui-sortable' );
}
add_action( 'admin_enqueue_scripts', 'qafala_pixel_package_admin_assets' );

/**
 * Build a safe field ID.
 *
 * @param string $value Source value.
 * @return string
 */
function qafala_pixel_package_field_id( $value ) {
    return preg_replace( '/[^A-Za-z0-9_-]/', '_', (string) $value );
}

/**
 * Render one admin input.
 *
 * @param string $key   Field key.
 * @param array  $field Field schema.
 * @param mixed  $value Current value.
 * @param string $name  Input name.
 * @param string $id    Input ID.
 */
function qafala_pixel_render_package_input( $key, $field, $value, $name, $id ) {
    $type        = isset( $field['type'] ) ? $field['type'] : 'text';
    $placeholder = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
    $description = isset( $field['description'] ) ? $field['description'] : '';

    switch ( $type ) {
        case 'hidden':
            echo '<input id="' . esc_attr( $id ) . '" type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '">';
            break;

        case 'textarea':
            $rows = isset( $field['rows'] ) ? max( 2, absint( $field['rows'] ) ) : 4;
            echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . esc_attr( $rows ) . '" placeholder="' . esc_attr( $placeholder ) . '">' . esc_textarea( (string) $value ) . '</textarea>';
            break;

        case 'select':
            echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
            foreach ( isset( $field['options'] ) ? $field['options'] : array() as $option_value => $option_label ) {
                echo '<option value="' . esc_attr( $option_value ) . '" ' . selected( (string) $value, (string) $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
            }
            echo '</select>';
            break;

        case 'checkbox':
            echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0">';
            echo '<label class="qf-checkbox-label" for="' . esc_attr( $id ) . '">';
            echo '<input id="' . esc_attr( $id ) . '" type="checkbox" name="' . esc_attr( $name ) . '" value="1" ' . checked( '1', (string) $value, false ) . '> ';
            echo '<span>' . esc_html__( 'Yes', 'qafala-pixel' ) . '</span></label>';
            break;

        case 'checkbox_group':
            $selected_values = is_array( $value ) ? array_map( 'strval', $value ) : array();
            echo '<div class="qf-checkbox-group">';
            foreach ( isset( $field['options'] ) ? $field['options'] : array() as $option_value => $option_label ) {
                $option_id = $id . '_' . qafala_pixel_package_field_id( $option_value );
                echo '<label for="' . esc_attr( $option_id ) . '">';
                echo '<input id="' . esc_attr( $option_id ) . '" type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $option_value ) . '" ' . checked( in_array( (string) $option_value, $selected_values, true ), true, false ) . '> ';
                echo esc_html( $option_label ) . '</label>';
            }
            echo '</div>';
            break;

        case 'number':
            $min  = isset( $field['min'] ) ? $field['min'] : 0;
            $max  = isset( $field['max'] ) ? $field['max'] : '';
            $step = isset( $field['step'] ) ? $field['step'] : 1;
            echo '<input id="' . esc_attr( $id ) . '" type="number" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" min="' . esc_attr( $min ) . '" step="' . esc_attr( $step ) . '" placeholder="' . esc_attr( $placeholder ) . '"';
            if ( '' !== $max ) {
                echo ' max="' . esc_attr( $max ) . '"';
            }
            echo '>';
            break;

        case 'date':
            echo '<input id="' . esc_attr( $id ) . '" type="date" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '">';
            break;

        case 'email':
        case 'tel':
        case 'url':
        case 'text':
            echo '<input id="' . esc_attr( $id ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" placeholder="' . esc_attr( $placeholder ) . '">';
            break;

        case 'media':
            $attachment_id = absint( $value );
            $media_type    = isset( $field['media_type'] ) ? $field['media_type'] : 'image';
            $preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
            $file_url      = $attachment_id ? wp_get_attachment_url( $attachment_id ) : '';
            $file_name     = $attachment_id ? basename( (string) get_attached_file( $attachment_id ) ) : '';

            echo '<div class="qf-media-field" data-qf-media data-media-type="' . esc_attr( $media_type ) . '">';
            echo '<input class="qf-media-id" id="' . esc_attr( $id ) . '" type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $attachment_id ) . '">';
            echo '<div class="qf-media-preview">';
            if ( $preview_url ) {
                echo '<img src="' . esc_url( $preview_url ) . '" alt="">';
            } elseif ( $file_url ) {
                echo '<a href="' . esc_url( $file_url ) . '" target="_blank" rel="noopener">' . esc_html( $file_name ? $file_name : __( 'Selected file', 'qafala-pixel' ) ) . '</a>';
            } else {
                echo '<span>' . esc_html__( 'No file selected', 'qafala-pixel' ) . '</span>';
            }
            echo '</div>';
            echo '<div class="qf-media-actions">';
            echo '<button type="button" class="button qf-media-select">' . esc_html__( 'Choose file', 'qafala-pixel' ) . '</button> ';
            echo '<button type="button" class="button-link-delete qf-media-remove"' . ( $attachment_id ? '' : ' hidden' ) . '>' . esc_html__( 'Remove', 'qafala-pixel' ) . '</button>';
            echo '</div></div>';
            break;
    }

    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
}

/**
 * Render a single repeater row.
 *
 * @param string $key      Parent field key.
 * @param array  $field    Parent field schema.
 * @param array  $row      Row values.
 * @param string $index    Row index or template placeholder.
 * @param bool   $template Whether this is a hidden JS template.
 */
function qafala_pixel_render_package_repeater_row( $key, $field, $row, $index, $template = false ) {
    $row = is_array( $row ) ? $row : array();

    echo '<div class="qf-repeater-row' . ( $template ? ' qf-repeater-row--template' : '' ) . '">';
    echo '<div class="qf-repeater-row-head">';
    echo '<button type="button" class="qf-drag-handle" aria-label="' . esc_attr__( 'Drag to reorder', 'qafala-pixel' ) . '"><span class="dashicons dashicons-move"></span></button>';
    echo '<strong class="qf-repeater-row-title">' . esc_html__( 'Item', 'qafala-pixel' ) . '</strong>';
    echo '<button type="button" class="button-link-delete qf-remove-row">' . esc_html__( 'Remove', 'qafala-pixel' ) . '</button>';
    echo '</div>';
    echo '<div class="qf-repeater-row-fields">';

    foreach ( $field['fields'] as $sub_key => $sub_field ) {
        $sub_value = isset( $row[ $sub_key ] ) ? $row[ $sub_key ] : ( isset( $sub_field['default'] ) ? $sub_field['default'] : '' );
        $sub_name  = 'qf_package[' . $key . '][' . $index . '][' . $sub_key . ']';
        $sub_id    = qafala_pixel_package_field_id( 'qf_' . $key . '_' . $index . '_' . $sub_key );
        $wide      = ! empty( $sub_field['wide'] ) || 'textarea' === $sub_field['type'];

        if ( 'hidden' === $sub_field['type'] ) {
            qafala_pixel_render_package_input( $sub_key, $sub_field, $sub_value, $sub_name, $sub_id );
            continue;
        }

        echo '<div class="qf-admin-field' . ( $wide ? ' qf-admin-field--wide' : '' ) . '">';
        echo '<label for="' . esc_attr( $sub_id ) . '">' . esc_html( $sub_field['label'] ) . '</label>';
        qafala_pixel_render_package_input( $sub_key, $sub_field, $sub_value, $sub_name, $sub_id );
        echo '</div>';
    }

    echo '</div></div>';
}

/**
 * Render one top-level package field.
 *
 * @param string $key     Field key.
 * @param array  $field   Field schema.
 * @param mixed  $value   Current value.
 */
function qafala_pixel_render_package_field( $key, $field, $value ) {
    $wide = ! empty( $field['wide'] ) || in_array( $field['type'], array( 'textarea', 'repeater', 'checkbox_group' ), true );
    $id   = qafala_pixel_package_field_id( 'qf_' . $key );
    $name = 'qf_package[' . $key . ']';

    if ( 'hidden' === $field['type'] ) {
        qafala_pixel_render_package_input( $key, $field, $value, $name, $id );
        return;
    }

    echo '<div class="qf-admin-field' . ( $wide ? ' qf-admin-field--wide' : '' ) . '">';
    echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';

    if ( 'repeater' === $field['type'] ) {
        if ( ! empty( $field['description'] ) ) {
            echo '<p class="description qf-repeater-description">' . esc_html( $field['description'] ) . '</p>';
        }

        echo '<div class="qf-repeater" data-repeater-key="' . esc_attr( $key ) . '">';
        echo '<div class="qf-repeater-list">';

        $rows = is_array( $value ) ? $value : array();
        foreach ( array_values( $rows ) as $index => $row ) {
            qafala_pixel_render_package_repeater_row( $key, $field, $row, (string) $index );
        }

        echo '</div>';
        echo '<button type="button" class="button button-secondary qf-add-row">' . esc_html( isset( $field['add_label'] ) ? $field['add_label'] : __( 'Add item', 'qafala-pixel' ) ) . '</button>';
        echo '</div>';

        ob_start();
        qafala_pixel_render_package_repeater_row( $key, $field, array(), '__INDEX__', true );
        $template = ob_get_clean();
        echo '<script type="text/html" id="tmpl-qf-repeater-' . esc_attr( $key ) . '">' . $template . '</script>';
    } else {
        qafala_pixel_render_package_input( $key, $field, $value, $name, $id );
    }

    echo '</div>';
}

/**
 * Render the complete package editor.
 *
 * @param WP_Post $post Current post.
 */
function qafala_pixel_package_metabox_html( $post ) {
    wp_nonce_field( 'qafala_pixel_save_package', 'qafala_pixel_package_nonce' );

    $fields   = qafala_pixel_package_fields();
    $sections = qafala_pixel_package_sections();

    echo '<style>
        .qf-package-editor{margin-top:12px}
        .qf-package-intro{margin:0 0 14px;padding:12px 14px;border-left:4px solid #29a80a;background:#f6fbf4}
        .qf-package-tabs{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 16px;border-bottom:1px solid #dcdcde;padding-bottom:8px}
        .qf-package-tab{border:1px solid #c3c4c7;background:#fff;color:#1d2327;padding:8px 12px;border-radius:4px;cursor:pointer;font-weight:600}
        .qf-package-tab.is-active{border-color:#29a80a;background:#29a80a;color:#fff}
        .qf-package-panel{display:none}
        .qf-package-panel.is-active{display:block}
        .qf-admin-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .qf-admin-field{min-width:0;margin:0}
        .qf-admin-field--wide{grid-column:1/-1}
        .qf-admin-field>label{font-weight:600;display:block;margin-bottom:6px}
        .qf-admin-field input[type=text],
        .qf-admin-field input[type=email],
        .qf-admin-field input[type=tel],
        .qf-admin-field input[type=url],
        .qf-admin-field input[type=number],
        .qf-admin-field input[type=date],
        .qf-admin-field select,
        .qf-admin-field textarea{width:100%;max-width:none}
        .qf-admin-field textarea{resize:vertical}
        .qf-admin-field .description{margin:5px 0 0}
        .qf-checkbox-label{display:inline-flex!important;align-items:center;gap:6px;font-weight:400!important;margin:4px 0 0!important}
        .qf-checkbox-group{display:flex;flex-wrap:wrap;gap:8px 16px;padding:10px 12px;border:1px solid #dcdcde;background:#fff;border-radius:4px}
        .qf-checkbox-group label{display:inline-flex;align-items:center;gap:5px}
        .qf-repeater-description{margin:0 0 10px!important}
        .qf-repeater-list{display:grid;gap:12px;margin-bottom:10px}
        .qf-repeater-row{border:1px solid #c3c4c7;background:#fff;border-radius:5px;overflow:hidden}
        .qf-repeater-row-head{display:flex;align-items:center;gap:8px;padding:8px 10px;background:#f0f0f1;border-bottom:1px solid #dcdcde}
        .qf-repeater-row-title{flex:1}
        .qf-drag-handle{border:0;background:transparent;padding:0;cursor:move;color:#50575e}
        .qf-drag-handle .dashicons{vertical-align:middle}
        .qf-repeater-row-fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;padding:12px}
        .qf-repeater-placeholder{height:80px;border:2px dashed #29a80a;background:#f6fbf4;border-radius:5px}
        .qf-media-field{padding:10px;border:1px solid #dcdcde;background:#fff;border-radius:4px}
        .qf-media-preview{display:flex;align-items:center;justify-content:center;min-height:90px;margin-bottom:10px;background:#f6f7f7;border:1px dashed #c3c4c7;padding:8px;text-align:center}
        .qf-media-preview img{display:block;max-width:180px;max-height:120px;width:auto;height:auto}
        .qf-media-actions{display:flex;align-items:center;gap:10px}
        @media(max-width:1100px){.qf-repeater-row-fields{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:782px){.qf-admin-fields,.qf-repeater-row-fields{grid-template-columns:1fr}.qf-package-tab{flex:1 1 auto}.qf-admin-field--wide{grid-column:auto}}
    </style>';

    echo '<div class="qf-package-editor" data-qf-package-editor>';
    echo '<div class="qf-package-intro"><strong>' . esc_html__( 'Structured package data:', 'qafala-pixel' ) . '</strong> ' . esc_html__( 'Use repeaters for stays, schedule segments, occupancy prices, optional charges, feature sections and requirements. Enter PKR, USD and GBP amounts manually; the public currency selector does not calculate exchange rates. Reorder repeater rows by dragging the handle.', 'qafala-pixel' ) . '</div>';

    echo '<div class="qf-package-tabs" role="tablist">';
    $first = true;
    foreach ( $sections as $section_key => $section_label ) {
        echo '<button type="button" class="qf-package-tab' . ( $first ? ' is-active' : '' ) . '" data-qf-tab="' . esc_attr( $section_key ) . '" role="tab" aria-selected="' . ( $first ? 'true' : 'false' ) . '">' . esc_html( $section_label ) . '</button>';
        $first = false;
    }
    echo '</div>';

    $first = true;
    foreach ( $sections as $section_key => $section_label ) {
        echo '<section class="qf-package-panel' . ( $first ? ' is-active' : '' ) . '" data-qf-panel="' . esc_attr( $section_key ) . '" role="tabpanel">';
        echo '<div class="qf-admin-fields">';

        foreach ( $fields as $key => $field ) {
            if ( $section_key !== $field['section'] ) {
                continue;
            }

            $value = qafala_pixel_get_package_field( $post->ID, $key );
            qafala_pixel_render_package_field( $key, $field, $value );
        }

        echo '</div></section>';
        $first = false;
    }

    echo '</div>';

    echo '<script>
    jQuery(function($){
        var $editor = $("[data-qf-package-editor]");
        if (!$editor.length) { return; }

        $editor.on("click", ".qf-package-tab", function(){
            var tab = $(this).data("qf-tab");
            $editor.find(".qf-package-tab").removeClass("is-active").attr("aria-selected", "false");
            $(this).addClass("is-active").attr("aria-selected", "true");
            $editor.find(".qf-package-panel").removeClass("is-active");
            $editor.find("[data-qf-panel=\"" + tab + "\"]").addClass("is-active");
        });

        function initialiseSortables(){
            $editor.find(".qf-repeater-list").sortable({
                handle: ".qf-drag-handle",
                placeholder: "qf-repeater-placeholder",
                forcePlaceholderSize: true
            });
        }
        initialiseSortables();

        var rowCounter = Date.now();
        $editor.on("click", ".qf-add-row", function(){
            var $repeater = $(this).closest(".qf-repeater");
            var key = $repeater.data("repeater-key");
            var template = $("#tmpl-qf-repeater-" + key).html() || "";
            rowCounter += 1;
            template = template.replace(/__INDEX__/g, rowCounter);
            $repeater.find(".qf-repeater-list").append(template);
        });

        $editor.on("click", ".qf-remove-row", function(){
            if (window.confirm("' . esc_js( __( 'Remove this item?', 'qafala-pixel' ) ) . '")) {
                $(this).closest(".qf-repeater-row").remove();
            }
        });

        $editor.on("click", ".qf-media-select", function(event){
            event.preventDefault();
            var $field = $(this).closest("[data-qf-media]");
            var mediaType = $field.data("media-type");
            var library = {};
            if (mediaType === "image") {
                library.type = "image";
            }

            var frame = wp.media({
                title: "' . esc_js( __( 'Choose package media', 'qafala-pixel' ) ) . '",
                button: { text: "' . esc_js( __( 'Use this file', 'qafala-pixel' ) ) . '" },
                library: library,
                multiple: false
            });

            frame.on("select", function(){
                var attachment = frame.state().get("selection").first().toJSON();
                var preview = "";
                if (attachment.type === "image") {
                    var source = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
                    preview = "<img src=\"" + source + "\" alt=\"\">";
                } else {
                    preview = "<a href=\"" + attachment.url + "\" target=\"_blank\" rel=\"noopener\">" + (attachment.filename || attachment.title) + "</a>";
                }
                $field.find(".qf-media-id").val(attachment.id);
                $field.find(".qf-media-preview").html(preview);
                $field.find(".qf-media-remove").prop("hidden", false);
            });

            frame.open();
        });

        $editor.on("click", ".qf-media-remove", function(event){
            event.preventDefault();
            var $field = $(this).closest("[data-qf-media]");
            $field.find(".qf-media-id").val("");
            $field.find(".qf-media-preview").html("<span>' . esc_js( __( 'No file selected', 'qafala-pixel' ) ) . '</span>");
            $(this).prop("hidden", true);
        });
    });
    </script>';
}

/**
 * Validate an ISO date.
 *
 * @param mixed $value Date input.
 * @return string
 */
function qafala_pixel_valid_date( $value ) {
    $value = (string) $value;

    if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts ) ) {
        return '';
    }

    return checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] ) ? $value : '';
}

/**
 * Normalize a positive number while retaining decimals when allowed.
 *
 * @param mixed $value Raw number.
 * @param array $field Field schema.
 * @return string
 */
function qafala_pixel_sanitize_package_number( $value, $field ) {
    $value = str_replace( array( ',', ' ' ), '', (string) $value );

    if ( '' === $value || ! is_numeric( $value ) ) {
        return '';
    }

    $number = (float) $value;
    $min    = isset( $field['min'] ) ? (float) $field['min'] : 0;
    $max    = isset( $field['max'] ) && '' !== $field['max'] ? (float) $field['max'] : null;
    $step   = isset( $field['step'] ) ? (string) $field['step'] : '1';

    if ( $number < $min ) {
        $number = $min;
    }

    if ( null !== $max && $number > $max ) {
        $number = $max;
    }

    if ( '1' === $step || 1 === $field['step'] ) {
        return (string) absint( round( $number ) );
    }

    return rtrim( rtrim( number_format( $number, 2, '.', '' ), '0' ), '.' );
}

/**
 * Check whether a sanitized repeater value contains meaningful content.
 *
 * @param mixed $value Sanitized value.
 * @param array $field Field schema.
 * @return bool
 */
function qafala_pixel_package_value_is_meaningful( $value, $field ) {
    if ( 'hidden' === $field['type'] ) {
        return false;
    }

    if ( 'checkbox' === $field['type'] ) {
        return '1' === (string) $value;
    }

    if ( is_array( $value ) ) {
        return ! empty( $value );
    }

    return '' !== trim( (string) $value );
}

/**
 * Sanitize one field according to the schema.
 *
 * @param string $key   Field key.
 * @param mixed  $value Raw value.
 * @param array  $field Field schema.
 * @return mixed
 */
function qafala_pixel_sanitize_package_field( $key, $value, $field ) {
    $type = isset( $field['type'] ) ? $field['type'] : 'text';

    if ( 'repeater' === $type ) {
        $clean_rows = array();

        if ( ! is_array( $value ) ) {
            return $clean_rows;
        }

        foreach ( $value as $row ) {
            if ( ! is_array( $row ) ) {
                continue;
            }

            $clean_row = array();
            $has_data  = false;

            foreach ( $field['fields'] as $sub_key => $sub_field ) {
                $raw_sub = isset( $row[ $sub_key ] ) && ! is_array( $row[ $sub_key ] ) ? $row[ $sub_key ] : '';
                $clean   = qafala_pixel_sanitize_package_field( $sub_key, $raw_sub, $sub_field );
                $clean_row[ $sub_key ] = $clean;

                if ( qafala_pixel_package_value_is_meaningful( $clean, $sub_field ) ) {
                    $has_data = true;
                }
            }

            if ( $has_data ) {
                $clean_rows[] = $clean_row;
            }
        }

        return $clean_rows;
    }

    if ( 'checkbox_group' === $type ) {
        $allowed = array_keys( isset( $field['options'] ) ? $field['options'] : array() );
        $values  = is_array( $value ) ? $value : array();
        $clean   = array();

        foreach ( $values as $item ) {
            $item = sanitize_key( $item );
            if ( in_array( $item, $allowed, true ) ) {
                $clean[] = $item;
            }
        }

        return array_values( array_unique( $clean ) );
    }

    if ( is_array( $value ) ) {
        $value = '';
    }

    switch ( $type ) {
        case 'textarea':
            return sanitize_textarea_field( $value );

        case 'checkbox':
            return empty( $value ) || '0' === (string) $value ? '0' : '1';

        case 'number':
            return qafala_pixel_sanitize_package_number( $value, $field );

        case 'date':
            return qafala_pixel_valid_date( sanitize_text_field( $value ) );

        case 'select':
        case 'hidden':
            $value = sanitize_text_field( $value );
            if ( ! empty( $field['options'] ) ) {
                return isset( $field['options'][ $value ] ) ? $value : ( isset( $field['default'] ) ? (string) $field['default'] : '' );
            }
            return $value;

        case 'email':
            return sanitize_email( $value );

        case 'url':
            return esc_url_raw( $value );

        case 'media':
            return (string) absint( $value );

        case 'tel':
        case 'text':
        default:
            return sanitize_text_field( $value );
    }
}

/**
 * Build an automatically formatted duration label.
 *
 * @param array $data Package data.
 * @return string
 */
function qafala_pixel_package_duration_display( $data ) {
    if ( ! empty( $data['duration_display'] ) ) {
        return (string) $data['duration_display'];
    }

    $min = isset( $data['duration_min_days'] ) ? absint( $data['duration_min_days'] ) : 0;
    $max = isset( $data['duration_max_days'] ) ? absint( $data['duration_max_days'] ) : 0;

    if ( $min && $max && $min !== $max ) {
        return sprintf( '%d - %d Days', $min, $max );
    }

    if ( $max || $min ) {
        return sprintf( '%d Days', $max ? $max : $min );
    }

    return '';
}

/**
 * Find the preferred price row for cards and filters.
 *
 * @param array $prices Price rows.
 * @return array
 */
function qafala_pixel_package_primary_price( $prices ) {
    if ( ! is_array( $prices ) ) {
        return array();
    }

    foreach ( $prices as $price ) {
        if ( ! empty( $price['is_primary'] ) && '1' === (string) $price['is_primary'] && qafala_pixel_currency_row_has_value( $price ) ) {
            return $price;
        }
    }

    foreach ( $prices as $price ) {
        if ( isset( $price['occupancy'] ) && 'quad' === $price['occupancy'] && qafala_pixel_currency_row_has_value( $price ) ) {
            return $price;
        }
    }

    foreach ( $prices as $price ) {
        if ( qafala_pixel_currency_row_has_value( $price ) ) {
            return $price;
        }
    }

    return array();
}

/**
 * Format the canonical package price for legacy metadata and admin lists.
 * PKR is preferred; otherwise the first available manually entered currency is used.
 *
 * @param array $price Price row.
 * @return string
 */
function qafala_pixel_format_package_price( $price ) {
    $values = qafala_pixel_currency_values( $price );
    foreach ( array( 'PKR', 'USD', 'GBP' ) as $currency ) {
        if ( '' !== $values[ $currency ] ) {
            return qafala_pixel_format_money( $values[ $currency ], $currency );
        }
    }

    return '';
}

/**
 * Find the first schedule segment for a location.
 *
 * @param array  $segments Schedule rows.
 * @param string $location Location key.
 * @return array
 */
function qafala_pixel_find_schedule_segment( $segments, $location ) {
    if ( ! is_array( $segments ) ) {
        return array();
    }

    foreach ( $segments as $segment ) {
        if ( isset( $segment['location'] ) && $location === $segment['location'] ) {
            return $segment;
        }
    }

    return array();
}

/**
 * Keep old frontend meta keys populated while templates are upgraded.
 *
 * @param int   $post_id Post ID.
 * @param array $data    Sanitized package data.
 */
function qafala_pixel_sync_legacy_package_meta( $post_id, $data ) {
    $duration = qafala_pixel_package_duration_display( $data );
    $primary  = qafala_pixel_package_primary_price( isset( $data['prices'] ) ? $data['prices'] : array() );
    $segments = isset( $data['schedule_segments'] ) ? $data['schedule_segments'] : array();
    $makkah   = qafala_pixel_find_schedule_segment( $segments, 'makkah' );
    $madinah  = qafala_pixel_find_schedule_segment( $segments, 'madinah' );

    $format_distance = static function ( $segment ) {
        if ( empty( $segment['distance_value'] ) ) {
            return '';
        }

        $distance = $segment['distance_value'];
        if ( ! empty( $segment['distance_unit'] ) ) {
            $distance .= ' ' . $segment['distance_unit'];
        }
        if ( ! empty( $segment['distance_from'] ) ) {
            $distance .= ' from ' . $segment['distance_from'];
        }
        return $distance;
    };

    $primary_values = qafala_pixel_currency_values( $primary );
    update_post_meta( $post_id, '_qf_price_number', $primary_values['PKR'] );
    update_post_meta( $post_id, '_qf_price', qafala_pixel_format_package_price( $primary ) );
    update_post_meta( $post_id, '_qf_nights', $duration );
    update_post_meta( $post_id, '_qf_duration_days', ! empty( $data['duration_max_days'] ) ? (string) $data['duration_max_days'] : (string) ( isset( $data['duration_min_days'] ) ? $data['duration_min_days'] : '' ) );
    update_post_meta( $post_id, '_qf_hotel', trim( ( isset( $data['category'] ) ? $data['category'] : '' ) . ' ' . ( isset( $data['zone'] ) ? $data['zone'] : '' ) ) );
    update_post_meta( $post_id, '_qf_makkah_hotel', isset( $makkah['accommodation_name'] ) ? $makkah['accommodation_name'] : '' );
    update_post_meta( $post_id, '_qf_makkah_dist', $format_distance( $makkah ) );
    update_post_meta( $post_id, '_qf_madinah_hotel', isset( $madinah['accommodation_name'] ) ? $madinah['accommodation_name'] : '' );
    update_post_meta( $post_id, '_qf_madinah_dist', $format_distance( $madinah ) );
    update_post_meta( $post_id, '_qf_maktab', trim( ( isset( $data['category'] ) ? $data['category'] : '' ) . ' | ' . ( isset( $data['zone'] ) ? $data['zone'] : '' ) ) );
    update_post_meta( $post_id, '_qf_departure_date', isset( $data['arrival_saudi_date'] ) ? $data['arrival_saudi_date'] : '' );
    update_post_meta( $post_id, '_qf_return_date', isset( $data['departure_saudi_date'] ) ? $data['departure_saudi_date'] : '' );
    update_post_meta( $post_id, '_qf_departure_city', ! empty( $data['departure_city_other'] ) ? $data['departure_city_other'] : implode( ', ', isset( $data['departure_cities'] ) && is_array( $data['departure_cities'] ) ? $data['departure_cities'] : array() ) );
    update_post_meta( $post_id, '_qf_flight_included', isset( $data['airfare_status'] ) && 'included' === $data['airfare_status'] ? 'yes' : 'no' );
    update_post_meta( $post_id, '_qf_air_note', isset( $data['air_note'] ) ? $data['air_note'] : '' );

    $month = '';
    if ( ! empty( $data['arrival_saudi_date'] ) ) {
        $timestamp = strtotime( $data['arrival_saudi_date'] );
        if ( $timestamp ) {
            $month = wp_date( 'F Y', $timestamp );
        }
    }
    update_post_meta( $post_id, '_qf_month', $month );

    $stay_lines = array();
    foreach ( $segments as $segment ) {
        $parts = array_filter(
            array(
                isset( $segment['segment_label'] ) ? $segment['segment_label'] : '',
                isset( $segment['duration_days'] ) && '' !== $segment['duration_days'] ? $segment['duration_days'] . ' days' : '',
                isset( $segment['accommodation_name'] ) ? $segment['accommodation_name'] : '',
                $format_distance( $segment ),
                isset( $segment['meal_details'] ) ? $segment['meal_details'] : '',
            )
        );
        if ( $parts ) {
            $stay_lines[] = implode( ' | ', $parts );
        }
    }
    update_post_meta( $post_id, '_qf_stay', implode( "\n", $stay_lines ) );

    $highlight_lines = array();
    foreach ( isset( $data['package_highlights'] ) ? $data['package_highlights'] : array() as $row ) {
        if ( ! empty( $row['item'] ) ) {
            $highlight_lines[] = $row['item'];
        }
    }
    update_post_meta( $post_id, '_qf_highlights', implode( "\n", $highlight_lines ) );

    $feature_lines = array();
    foreach ( isset( $data['feature_blocks'] ) ? $data['feature_blocks'] : array() as $row ) {
        $line = trim( ( isset( $row['title'] ) ? $row['title'] : '' ) . ( ! empty( $row['content'] ) ? ' - ' . $row['content'] : '' ) );
        if ( $line ) {
            $feature_lines[] = $line;
        }
    }
    update_post_meta( $post_id, '_qf_facilities', implode( "\n", $feature_lines ) );

    $inclusion_labels = array();
    $inclusion_options = isset( qafala_pixel_package_fields()['inclusions']['options'] ) ? qafala_pixel_package_fields()['inclusions']['options'] : array();
    foreach ( isset( $data['inclusions'] ) && is_array( $data['inclusions'] ) ? $data['inclusions'] : array() as $value ) {
        if ( isset( $inclusion_options[ $value ] ) ) {
            $inclusion_labels[] = $inclusion_options[ $value ];
        }
    }
    foreach ( isset( $data['custom_inclusions'] ) ? $data['custom_inclusions'] : array() as $row ) {
        if ( ! empty( $row['item'] ) ) {
            $inclusion_labels[] = $row['item'] . ( ! empty( $row['note'] ) ? ' - ' . $row['note'] : '' );
        }
    }
    update_post_meta( $post_id, '_qf_included', implode( "\n", $inclusion_labels ) );

    $exclusion_lines = array();
    foreach ( isset( $data['package_exclusions'] ) ? $data['package_exclusions'] : array() as $row ) {
        if ( ! empty( $row['item'] ) ) {
            $exclusion_lines[] = $row['item'] . ( ! empty( $row['note'] ) ? ' - ' . $row['note'] : '' );
        }
    }
    update_post_meta( $post_id, '_qf_excluded', implode( "\n", $exclusion_lines ) );

    $upgrade_lines = array();
    foreach ( isset( $data['optional_charges'] ) ? $data['optional_charges'] : array() as $row ) {
        $parts = array_filter(
            array(
                isset( $row['title'] ) ? $row['title'] : '',
                ! empty( $row['amount'] ) ? ( ! empty( $row['currency'] ) ? $row['currency'] . ' ' : '' ) . number_format_i18n( (float) $row['amount'], 0 ) : '',
                isset( $row['note'] ) ? $row['note'] : '',
            )
        );
        if ( $parts ) {
            $upgrade_lines[] = implode( ' | ', $parts );
        }
    }
    update_post_meta( $post_id, '_qf_upgrades', implode( "\n", $upgrade_lines ) );

    $document_lines = array();
    foreach ( isset( $data['requirements'] ) ? $data['requirements'] : array() as $row ) {
        $parts = array_filter(
            array(
                ! empty( $row['mandatory'] ) && '1' === (string) $row['mandatory'] ? 'Required' : 'Optional',
                isset( $row['label'] ) ? $row['label'] : '',
                isset( $row['valid_until'] ) ? $row['valid_until'] : '',
                isset( $row['details'] ) ? $row['details'] : '',
            )
        );
        if ( $parts ) {
            $document_lines[] = implode( ' | ', $parts );
        }
    }
    update_post_meta( $post_id, '_qf_documents', implode( "\n", $document_lines ) );

    $faq_lines = array();
    foreach ( isset( $data['package_faqs'] ) ? $data['package_faqs'] : array() as $row ) {
        if ( ! empty( $row['question'] ) || ! empty( $row['answer'] ) ) {
            $faq_lines[] = trim( ( isset( $row['question'] ) ? $row['question'] : '' ) . ' | ' . ( isset( $row['answer'] ) ? $row['answer'] : '' ), ' |' );
        }
    }
    update_post_meta( $post_id, '_qf_faqs', implode( "\n", $faq_lines ) );
}

/**
 * Save package fields.
 *
 * @param int $post_id Post ID.
 */
function qafala_pixel_save_package_metabox( $post_id ) {
    if (
        ! isset( $_POST['qafala_pixel_package_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['qafala_pixel_package_nonce'] ) ),
            'qafala_pixel_save_package'
        )
    ) {
        return;
    }

    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $submitted = isset( $_POST['qf_package'] ) && is_array( $_POST['qf_package'] )
        ? wp_unslash( $_POST['qf_package'] )
        : array();

    $fields = qafala_pixel_package_fields();
    $data   = array();

    foreach ( $fields as $key => $field ) {
        $raw = isset( $submitted[ $key ] ) ? $submitted[ $key ] : ( in_array( $field['type'], array( 'repeater', 'checkbox_group' ), true ) ? array() : '' );
        $value = qafala_pixel_sanitize_package_field( $key, $raw, $field );

        if ( 'package_status' === $key && 'tentative' === $value ) {
            $submitted['tentative'] = '1';
        }

        $data[ $key ] = $value;
        update_post_meta( $post_id, '_qf_' . $key, $value );
    }

    if ( isset( $data['package_status'] ) && 'tentative' === $data['package_status'] ) {
        $data['tentative'] = '1';
        update_post_meta( $post_id, '_qf_tentative', '1' );
    }

    if ( empty( $data['duration_display'] ) ) {
        $data['duration_display'] = qafala_pixel_package_duration_display( $data );
        update_post_meta( $post_id, '_qf_duration_display', $data['duration_display'] );
    }

    if ( ! empty( $data['travel_type'] ) && taxonomy_exists( 'qafala_package_type' ) ) {
        wp_set_object_terms( $post_id, $data['travel_type'], 'qafala_package_type', false );
    }

    $departure_city_term = '';
    if ( ! empty( $data['departure_city_other'] ) ) {
        $departure_city_term = $data['departure_city_other'];
    } elseif ( ! empty( $data['departure_cities'] ) && is_array( $data['departure_cities'] ) ) {
        $departure_city_term = reset( $data['departure_cities'] );
    }

    if ( $departure_city_term && taxonomy_exists( 'qafala_departure_city' ) ) {
        wp_set_object_terms( $post_id, $departure_city_term, 'qafala_departure_city', false );
    }

    qafala_pixel_sync_legacy_package_meta( $post_id, $data );
}
add_action( 'save_post_qafala_package', 'qafala_pixel_save_package_metabox' );

/**
 * Create a REST schema for array-based fields.
 *
 * @param array $field Field schema.
 * @return array
 */
function qafala_pixel_package_rest_schema( $field ) {
    if ( 'checkbox_group' === $field['type'] ) {
        return array(
            'type'  => 'array',
            'items' => array( 'type' => 'string' ),
        );
    }

    if ( 'repeater' === $field['type'] ) {
        $properties = array();
        foreach ( $field['fields'] as $sub_key => $sub_field ) {
            $properties[ $sub_key ] = array( 'type' => 'string' );
        }

        return array(
            'type'  => 'array',
            'items' => array(
                'type'                 => 'object',
                'properties'           => $properties,
                'additionalProperties' => false,
            ),
        );
    }

    return array( 'type' => 'string' );
}

/**
 * Register package meta for REST/API access.
 */
function qafala_pixel_register_package_meta() {
    foreach ( qafala_pixel_package_fields() as $key => $field ) {
        $is_array = in_array( $field['type'], array( 'repeater', 'checkbox_group' ), true );

        register_post_meta(
            'qafala_package',
            '_qf_' . $key,
            array(
                'single'            => true,
                'type'              => $is_array ? 'array' : 'string',
                'default'           => $is_array ? array() : ( isset( $field['default'] ) ? (string) $field['default'] : '' ),
                'show_in_rest'      => array(
                    'schema' => qafala_pixel_package_rest_schema( $field ),
                ),
                'sanitize_callback' => static function ( $value ) use ( $key, $field ) {
                    return qafala_pixel_sanitize_package_field( $key, $value, $field );
                },
                'auth_callback'     => static function () {
                    return current_user_can( 'edit_posts' );
                },
            )
        );
    }
}
add_action( 'init', 'qafala_pixel_register_package_meta', 20 );

/**
 * Add useful columns to the package list screen.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function qafala_pixel_package_admin_columns( $columns ) {
    $new_columns = array();

    foreach ( $columns as $key => $label ) {
        $new_columns[ $key ] = $label;

        if ( 'title' === $key ) {
            $new_columns['qf_package_code']   = __( 'Code', 'qafala-pixel' );
            $new_columns['qf_package_status'] = __( 'Status', 'qafala-pixel' );
            $new_columns['qf_duration']       = __( 'Duration', 'qafala-pixel' );
            $new_columns['qf_primary_price']  = __( 'Primary Price', 'qafala-pixel' );
        }
    }

    return $new_columns;
}
add_filter( 'manage_qafala_package_posts_columns', 'qafala_pixel_package_admin_columns' );

/**
 * Render package admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function qafala_pixel_package_admin_column_content( $column, $post_id ) {
    switch ( $column ) {
        case 'qf_package_code':
            echo esc_html( qafala_pixel_get_package_field( $post_id, 'package_code', '—' ) );
            break;

        case 'qf_package_status':
            $status  = qafala_pixel_get_package_field( $post_id, 'package_status', 'tentative' );
            $options = qafala_pixel_package_fields()['package_status']['options'];
            echo esc_html( isset( $options[ $status ] ) ? $options[ $status ] : $status );
            break;

        case 'qf_duration':
            echo esc_html( qafala_pixel_package_duration_display( qafala_pixel_get_package_data( $post_id ) ) );
            break;

        case 'qf_primary_price':
            $price = qafala_pixel_package_primary_price( qafala_pixel_get_package_field( $post_id, 'prices', array() ) );
            echo esc_html( qafala_pixel_format_package_price( $price ) ? qafala_pixel_format_package_price( $price ) : '—' );
            break;
    }
}
add_action( 'manage_qafala_package_posts_custom_column', 'qafala_pixel_package_admin_column_content', 10, 2 );