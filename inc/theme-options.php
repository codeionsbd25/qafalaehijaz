<?php
/**
 * Theme options.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function qafala_pixel_seed_options() {
    $existing = get_option( 'qafala_pixel_options', array() );
    if ( ! is_array( $existing ) ) {
        add_option( 'qafala_pixel_options', qafala_pixel_defaults(), '', false );
        return;
    }

    $merged = wp_parse_args( $existing, qafala_pixel_defaults() );
    if ( $merged !== $existing ) {
        update_option( 'qafala_pixel_options', $merged, false );
    }
}

function qafala_pixel_options_menu() {
    add_menu_page(
        esc_html__( 'Qafala Settings', 'qafala-pixel' ),
        esc_html__( 'Qafala Settings', 'qafala-pixel' ),
        'manage_options',
        'qafala-pixel-settings',
        'qafala_pixel_options_page',
        'dashicons-admin-site-alt3',
        58
    );
}
add_action( 'admin_menu', 'qafala_pixel_options_menu' );

function qafala_pixel_register_options() {
    register_setting(
        'qafala_pixel_options_group',
        'qafala_pixel_options',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'qafala_pixel_sanitize_options',
            'default'           => qafala_pixel_defaults(),
        )
    );
}
add_action( 'admin_init', 'qafala_pixel_register_options' );

function qafala_pixel_sanitize_option_url( $value ) {
    $value = trim( (string) $value );
    if ( '' === $value ) {
        return '';
    }
    if ( 0 === strpos( $value, '/' ) && 0 !== strpos( $value, '//' ) ) {
        return '/' . ltrim( sanitize_text_field( $value ), '/' );
    }
    return esc_url_raw( $value, array( 'http', 'https' ) );
}

function qafala_pixel_sanitize_options( $input ) {
    $defaults = qafala_pixel_defaults();
    $input    = is_array( $input ) ? $input : array();
    $output   = array();
    $emails   = array( 'email', 'notification_email' );
    $urls     = array( 'notice_url', 'facebook_url', 'instagram_url', 'youtube_url', 'twitter_url', 'linkedin_url', 'tiktok_url' );
    $areas    = array( 'notice_text', 'address', 'hero_title', 'hero_text', 'footer_text', 'lead_text', 'lead_success_text', 'lead_privacy_text', 'lead_consent_label' );

    foreach ( $defaults as $key => $default ) {
        $raw = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
        if ( 'notice_enabled' === $key ) {
            $output[ $key ] = empty( $raw ) ? '0' : '1';
        } elseif ( in_array( $key, $emails, true ) ) {
            $output[ $key ] = sanitize_email( $raw );
        } elseif ( in_array( $key, $urls, true ) ) {
            $output[ $key ] = qafala_pixel_sanitize_option_url( $raw );
        } elseif ( in_array( $key, $areas, true ) ) {
            $output[ $key ] = sanitize_textarea_field( $raw );
        } else {
            $output[ $key ] = sanitize_text_field( $raw );
        }
    }


    return $output;
}

/**
 * Render a settings field. The third parameter remains backward-compatible.
 */
function qafala_pixel_admin_field( $key, $label, $textarea = false, $type = 'text', $description = '' ) {
    $defaults = qafala_pixel_defaults();
    $value    = qafala_pixel_get_option( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
    $field_id = 'qf_' . $key;

    echo '<tr><th scope="row"><label for="' . esc_attr( $field_id ) . '">' . esc_html( $label ) . '</label></th><td>';
    if ( 'checkbox' === $type ) {
        echo '<label><input id="' . esc_attr( $field_id ) . '" type="checkbox" name="qafala_pixel_options[' . esc_attr( $key ) . ']" value="1" ' . checked( '1', (string) $value, false ) . '> ' . esc_html__( 'Enabled', 'qafala-pixel' ) . '</label>';
    } elseif ( $textarea ) {
        echo '<textarea id="' . esc_attr( $field_id ) . '" name="qafala_pixel_options[' . esc_attr( $key ) . ']" rows="4" class="large-text">' . esc_textarea( $value ) . '</textarea>';
    } else {
        echo '<input id="' . esc_attr( $field_id ) . '" type="' . esc_attr( $type ) . '" name="qafala_pixel_options[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }
    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
    echo '</td></tr>';
}

function qafala_pixel_options_page() {
    $mail_test = get_transient( 'qafala_pixel_mail_test_' . get_current_user_id() );
    if ( $mail_test ) {
        delete_transient( 'qafala_pixel_mail_test_' . get_current_user_id() );
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Qafala Settings', 'qafala-pixel' ); ?></h1>
        <?php if ( is_array( $mail_test ) ) : ?>
            <div class="notice <?php echo 'success' === $mail_test['status'] ? 'notice-success' : 'notice-error'; ?> is-dismissible">
                <p>
                    <?php if ( 'success' === $mail_test['status'] ) : ?>
                        <?php echo esc_html( sprintf( __( 'WordPress accepted both test emails for %s. Check the inbox and spam folder.', 'qafala-pixel' ), $mail_test['recipient'] ) ); ?>
                    <?php else : ?>
                        <?php echo esc_html( sprintf( __( 'The default WordPress mail test failed for %1$s. %2$s', 'qafala-pixel' ), $mail_test['recipient'], $mail_test['errors'] ) ); ?>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
        <p><?php esc_html_e( 'Manage public contact details, the single lead-notification email, calls to action and inquiry-form copy.', 'qafala-pixel' ); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields( 'qafala_pixel_options_group' ); ?>
            <h2><?php esc_html_e( 'Top notice', 'qafala-pixel' ); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                qafala_pixel_admin_field( 'notice_enabled', 'Show Top Notice', false, 'checkbox' );
                qafala_pixel_admin_field( 'notice_text', 'Top Notice Text', true );
                qafala_pixel_admin_field( 'notice_cta', 'Top Notice CTA Label' );
                qafala_pixel_admin_field( 'notice_url', 'Top Notice CTA URL', false, 'text', 'Use a full URL or a site-relative path such as /packages/.' );
                ?>
            </table>

            <h2><?php esc_html_e( 'Contact and social links', 'qafala-pixel' ); ?></h2>
            <p><?php esc_html_e( 'These details are the single source used throughout the theme. Leave any optional social link empty to hide it from the website.', 'qafala-pixel' ); ?></p>
            <table class="form-table" role="presentation">
                <?php
                qafala_pixel_admin_field( 'phone', 'Primary Phone', false, 'tel' );
                qafala_pixel_admin_field( 'secondary_phone', 'Secondary Phone', false, 'tel' );
                qafala_pixel_admin_field( 'whatsapp', 'WhatsApp Number', false, 'tel' );
                qafala_pixel_admin_field( 'email', 'Public & Lead Email', false, 'email', 'All internal lead notifications are sent only to this Qafala Settings address. Set it to info@qafalaehijaz.com.' );
                qafala_pixel_admin_field( 'address', 'Office Address / Business Name', true );
                qafala_pixel_admin_field( 'facebook_url', 'Facebook URL', false, 'url', 'Leave empty to hide Facebook links.' );
                qafala_pixel_admin_field( 'instagram_url', 'Instagram URL', false, 'url', 'Leave empty to hide Instagram links.' );
                qafala_pixel_admin_field( 'youtube_url', 'YouTube URL', false, 'url', 'Leave empty to hide YouTube links.' );
                qafala_pixel_admin_field( 'twitter_url', 'X / Twitter URL', false, 'url', 'Leave empty to hide X / Twitter links.' );
                qafala_pixel_admin_field( 'linkedin_url', 'LinkedIn URL', false, 'url', 'Leave empty to hide LinkedIn links.' );
                qafala_pixel_admin_field( 'tiktok_url', 'TikTok URL', false, 'url', 'Leave empty to hide TikTok links.' );
                ?>
            </table>

            <h2><?php esc_html_e( 'Hero and global calls to action', 'qafala-pixel' ); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                qafala_pixel_admin_field( 'hero_eyebrow', 'Hero Eyebrow' );
                qafala_pixel_admin_field( 'hero_title', 'Hero Title', true );
                qafala_pixel_admin_field( 'hero_text', 'Hero Text', true );
                qafala_pixel_admin_field( 'hero_primary_cta', 'Hero Primary CTA Label' );
                qafala_pixel_admin_field( 'hero_secondary_cta', 'Hero Secondary CTA Label' );
                qafala_pixel_admin_field( 'callback_cta_label', 'Callback CTA Label' );
                qafala_pixel_admin_field( 'find_cta_label', 'Find Package CTA Label' );
                qafala_pixel_admin_field( 'footer_text', 'Footer Text', true );
                ?>
            </table>

            <h2><?php esc_html_e( 'Inquiry form', 'qafala-pixel' ); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                qafala_pixel_admin_field( 'lead_title', 'Lead Form Title' );
                qafala_pixel_admin_field( 'lead_text', 'Lead Form Text', true );
                qafala_pixel_admin_field( 'lead_button_text', 'Lead Form Button Label' );
                qafala_pixel_admin_field( 'lead_success_text', 'Lead Success Message', true );
                qafala_pixel_admin_field( 'lead_privacy_text', 'Lead Privacy Note', true );
                qafala_pixel_admin_field( 'lead_consent_label', 'Lead Consent Label', true );
                qafala_pixel_admin_field( 'lead_response_time', 'Response Time Note' );
                ?>
            </table>
            <?php submit_button(); ?>
        </form>

        <hr style="margin:32px 0;">
        <h2><?php esc_html_e( 'Default WordPress mail test', 'qafala-pixel' ); ?></h2>
        <p><?php esc_html_e( 'The theme uses WordPress wp_mail() and your hosting server’s default mail service. No SMTP or mail plugin is required. Use this test after saving the contact email fields.', 'qafala-pixel' ); ?></p>
        <p><strong><?php esc_html_e( 'Test recipient:', 'qafala-pixel' ); ?></strong> <?php echo esc_html( function_exists( 'qafala_pixel_lead_notification_recipient' ) ? qafala_pixel_lead_notification_recipient() : get_option( 'admin_email' ) ); ?></p>
        <p>
            <a class="button button-secondary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=qafala_pixel_send_mail_test' ), 'qafala_pixel_send_mail_test' ) ); ?>"><?php esc_html_e( 'Send both test email templates', 'qafala-pixel' ); ?></a>
        </p>
        <p class="description"><?php esc_html_e( 'A successful result means wp_mail() handed both messages to the server mailer. Final inbox delivery still depends on the hosting mail service and the recipient’s spam filters.', 'qafala-pixel' ); ?></p>
    </div>
    <?php
}
