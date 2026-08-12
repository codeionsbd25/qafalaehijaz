<?php
/**
 * Lead form rendering, secure submission handling and private admin display.
 *
 * @package QafalaPixel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function qafala_pixel_lead_cities() {
    $cities = get_terms( array( 'taxonomy' => 'qafala_departure_city', 'hide_empty' => false, 'fields' => 'names' ) );
    if ( is_wp_error( $cities ) || ! $cities ) {
        $cities = array( 'Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Peshawar', 'Quetta', 'Multan', 'Faisalabad' );
    }
    $cities[] = 'Other';
    return array_values( array_unique( array_map( 'sanitize_text_field', $cities ) ) );
}

function qafala_pixel_lead_types() {
    return array( 'Hajj', 'Umrah', 'Package Details' );
}

function qafala_pixel_lead_groups() {
    return array( '1 (Solo)', '2 (Couple)', '3–5 (Family)', '6–10 (Group)', '10+ (Large Group)' );
}

function qafala_pixel_package_lead_type( $package_id ) {
    if ( ! $package_id ) {
        return '';
    }
    $terms = wp_get_post_terms( $package_id, 'qafala_package_type', array( 'fields' => 'names' ) );
    return ! is_wp_error( $terms ) && ! empty( $terms[0] ) ? $terms[0] : 'Package Details';
}

function qafala_pixel_render_lead_form( $args = array() ) {
    static $form_instance = 0;
    ++$form_instance;
    $args = wp_parse_args(
        $args,
        array(
            'title'        => qafala_pixel_get_option( 'lead_title', 'Start Your Pilgrimage Plan' ),
            'text'         => qafala_pixel_get_option( 'lead_text', 'Share your requirements and our team will contact you.' ),
            'package_id'   => 0,
            'button_text'  => qafala_pixel_get_option( 'lead_button_text', 'Request Callback' ),
            'privacy_text' => qafala_pixel_get_option( 'lead_privacy_text', 'We use your details only to respond to this inquiry.' ),
            'compact'      => false,
            'lead_type'    => '',
        )
    );

    $args['package_id'] = absint( $args['package_id'] );
    $compact            = ! empty( $args['compact'] );
    $selected_type      = $args['lead_type'] ? sanitize_text_field( $args['lead_type'] ) : qafala_pixel_package_lead_type( $args['package_id'] );
    $started            = time();
    $started_token      = wp_hash( $started . '|qafala-pixel-lead' );
    $id_prefix          = 'qf-lead-' . $form_instance;

    ob_start();
    ?>
    <section class="qf-inquiry <?php echo $compact ? 'qf-inquiry--compact inquiry-card__form-wrap' : 'inquiry-card'; ?>" id="lead">
        <?php if ( ! $compact ) : ?><div class="qf-section-label section-label"><span></span><?php esc_html_e( 'Get in Touch', 'qafala-pixel' ); ?><span></span></div><?php endif; ?>
        <?php if ( $args['title'] || $args['text'] ) : ?>
            <div class="inquiry-card__header">
                <?php if ( $args['title'] ) : ?><h2 class="inquiry-card__title"><?php echo esc_html( $args['title'] ); ?></h2><?php endif; ?>
                <?php if ( $args['text'] ) : ?><p class="qf-section-intro inquiry-card__meta"><?php echo esc_html( $args['text'] ); ?></p><?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="qf-form inquiry-card__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <?php wp_nonce_field( 'qafala_pixel_submit_lead', 'qafala_pixel_lead_nonce' ); ?>
            <input type="hidden" name="action" value="qafala_pixel_submit_lead">
            <input type="hidden" name="package_id" value="<?php echo esc_attr( $args['package_id'] ); ?>">
            <input type="hidden" name="qf_started" value="<?php echo esc_attr( $started ); ?>">
            <input type="hidden" name="qf_started_token" value="<?php echo esc_attr( $started_token ); ?>">
            <div hidden aria-hidden="true"><label>Website<input name="qf_website" type="text" tabindex="-1" autocomplete="off"></label></div>

            <div class="qf-form-grid form-grid">
                <div class="form-group"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-name' ); ?>"><?php esc_html_e( 'Full Name', 'qafala-pixel' ); ?></label><input class="form-input" id="<?php echo esc_attr( $id_prefix . '-name' ); ?>" name="lead_name" type="text" maxlength="120" autocomplete="name" required></div>
                <div class="form-group"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-phone' ); ?>"><?php esc_html_e( 'Phone / WhatsApp', 'qafala-pixel' ); ?></label><input class="form-input" id="<?php echo esc_attr( $id_prefix . '-phone' ); ?>" name="lead_phone" type="tel" maxlength="30" autocomplete="tel" inputmode="tel" required></div>
                <div class="form-group"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-email' ); ?>"><?php esc_html_e( 'Email Address', 'qafala-pixel' ); ?></label><input class="form-input" id="<?php echo esc_attr( $id_prefix . '-email' ); ?>" name="lead_email" type="email" maxlength="190" autocomplete="email" required aria-required="true"></div>
                <div class="form-group"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-city' ); ?>"><?php esc_html_e( 'Departure City', 'qafala-pixel' ); ?></label><select class="form-select" id="<?php echo esc_attr( $id_prefix . '-city' ); ?>" name="lead_city" required><option value=""><?php esc_html_e( 'Select city', 'qafala-pixel' ); ?></option><?php foreach ( qafala_pixel_lead_cities() as $city ) : ?><option value="<?php echo esc_attr( $city ); ?>"><?php echo esc_html( $city ); ?></option><?php endforeach; ?></select></div>
                <?php if ( $compact ) : ?>
                    <input type="hidden" name="lead_type" value="<?php echo esc_attr( in_array( $selected_type, qafala_pixel_lead_types(), true ) ? $selected_type : 'Package Details' ); ?>">
                    <input type="hidden" name="lead_group" value="Not provided">
                <?php else : ?>
                    <div class="form-group"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-type' ); ?>"><?php esc_html_e( 'Travel Type', 'qafala-pixel' ); ?></label><select class="form-select" id="<?php echo esc_attr( $id_prefix . '-type' ); ?>" name="lead_type" required><option value=""><?php esc_html_e( 'Select travel type', 'qafala-pixel' ); ?></option><?php foreach ( qafala_pixel_lead_types() as $type ) : ?><option value="<?php echo esc_attr( $type ); ?>" <?php selected( $selected_type, $type ); ?>><?php echo esc_html( $type ); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-group' ); ?>"><?php esc_html_e( 'Group Size', 'qafala-pixel' ); ?></label><select class="form-select" id="<?php echo esc_attr( $id_prefix . '-group' ); ?>" name="lead_group" required><option value=""><?php esc_html_e( 'Select group size', 'qafala-pixel' ); ?></option><?php foreach ( qafala_pixel_lead_groups() as $group ) : ?><option value="<?php echo esc_attr( $group ); ?>"><?php echo esc_html( $group ); ?></option><?php endforeach; ?></select></div>
                <?php endif; ?>
            </div>

            <?php if ( ! $compact ) : ?><div class="form-group qf-message"><label class="form-label" for="<?php echo esc_attr( $id_prefix . '-message' ); ?>"><?php esc_html_e( 'Message (Optional)', 'qafala-pixel' ); ?></label><textarea class="form-textarea" id="<?php echo esc_attr( $id_prefix . '-message' ); ?>" name="lead_message" rows="4" maxlength="2000"></textarea></div><?php endif; ?>
            <div class="form-group qf-consent"><label><input name="lead_consent" type="checkbox" value="1" required> <?php echo esc_html( qafala_pixel_get_option( 'lead_consent_label', 'I agree to be contacted about this inquiry.' ) ); ?></label></div>
            <p class="qf-form-privacy"><?php echo esc_html( $args['privacy_text'] ); ?> <a href="<?php echo esc_url( qafala_pixel_page_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'qafala-pixel' ); ?></a></p>
            <button class="qf-btn qf-btn-green qf-btn-full btn btn--primary btn--block" type="submit"><?php echo esc_html( $args['button_text'] ); ?></button>
            <p class="qf-form-note inquiry-card__note">
                <?php echo esc_html( qafala_pixel_get_option( 'lead_response_time', 'We normally respond during business hours.' ) ); ?>
                <?php if ( qafala_pixel_get_option( 'phone', '' ) ) : ?>
                    <a href="<?php echo esc_url( qafala_pixel_phone_href() ); ?>"><?php echo esc_html( qafala_pixel_get_option( 'phone', '' ) ); ?></a>
                <?php endif; ?>
            </p>
        </form>
    </section>
    <?php
    return ob_get_clean();
}

function qafala_pixel_lead_redirect( $status ) {
    $redirect = wp_get_referer();
    $redirect = $redirect ? wp_validate_redirect( $redirect, home_url( '/' ) ) : home_url( '/' );
    $redirect = remove_query_arg( array( 'qafala_lead', 'notification' ), $redirect );
    wp_safe_redirect( add_query_arg( 'qafala_lead', sanitize_key( $status ), $redirect ) );
    exit;
}

function qafala_pixel_lead_rate_key() {
    $address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
    return 'qf_lead_' . substr( hash_hmac( 'sha256', $address, wp_salt( 'nonce' ) ), 0, 32 );
}

function qafala_pixel_lead_is_rate_limited() {
    $key   = qafala_pixel_lead_rate_key();
    $count = (int) get_transient( $key );
    if ( $count >= 5 ) {
        return true;
    }
    set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );
    return false;
}

/**
 * Return the single Qafala Settings address that receives lead notifications.
 *
 * Internal lead notifications must go only to the Public & Lead Email saved
 * in Qafala Settings. There is intentionally no WordPress admin-email fallback
 * and no second notification-address setting.
 *
 * @return string
 */
function qafala_pixel_lead_notification_recipient() {
    $recipient = sanitize_email( qafala_pixel_get_option( 'email', '' ) );

    return $recipient && is_email( $recipient ) ? $recipient : '';
}

/**
 * Return a safe sender name for WordPress mail.
 *
 * @return string
 */
function qafala_pixel_mail_sender_name() {
    $name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
    $name = trim( preg_replace( '/[\r\n]+/', ' ', (string) $name ) );

    return $name ? $name : 'Qafala';
}

/**
 * Return a sender address suited to the web host's default mail transport.
 *
 * A same-domain address is preferred because using a visitor address or an
 * unrelated Gmail/Yahoo address in the From header can fail SPF/DMARC checks.
 * The public Qafala email is used when it belongs to the website domain.
 *
 * @return string
 */
function qafala_pixel_mail_sender_email() {
    $site_host = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
    $site_host = preg_replace( '/^www\./', '', $site_host );
    $public    = sanitize_email( qafala_pixel_get_option( 'email', '' ) );
    $admin     = sanitize_email( get_option( 'admin_email', '' ) );

    if ( $public && is_email( $public ) && $site_host ) {
        $public_domain = strtolower( substr( strrchr( $public, '@' ), 1 ) );
        $public_domain = preg_replace( '/^www\./', '', $public_domain );
        if ( $site_host === $public_domain ) {
            return (string) apply_filters( 'qafala_pixel_mail_sender_email', $public );
        }
    }

    if ( $site_host && false === strpos( $site_host, ':' ) ) {
        $domain_sender = sanitize_email( 'wordpress@' . $site_host );
        if ( $domain_sender && is_email( $domain_sender ) ) {
            return (string) apply_filters( 'qafala_pixel_mail_sender_email', $domain_sender );
        }
    }

    if ( $public && is_email( $public ) ) {
        return (string) apply_filters( 'qafala_pixel_mail_sender_email', $public );
    }

    return $admin && is_email( $admin ) ? (string) apply_filters( 'qafala_pixel_mail_sender_email', $admin ) : '';
}

/**
 * Build safe HTML email headers for wp_mail().
 *
 * @param string $reply_to_email Optional Reply-To address.
 * @param string $reply_to_name  Optional Reply-To name.
 * @return array
 */
function qafala_pixel_mail_headers( $reply_to_email = '', $reply_to_name = '' ) {
    $sender_name  = qafala_pixel_mail_sender_name();
    $sender_email = sanitize_email( qafala_pixel_mail_sender_email() );
    $headers      = array(
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
    );

    if ( $sender_email && is_email( $sender_email ) ) {
        $headers[] = 'From: ' . $sender_name . ' <' . $sender_email . '>';
    }

    $reply_to_email = sanitize_email( $reply_to_email );
    $reply_to_name  = trim( preg_replace( '/[\r\n]+/', ' ', sanitize_text_field( $reply_to_name ) ) );
    if ( $reply_to_email && is_email( $reply_to_email ) ) {
        $headers[] = 'Reply-To: ' . ( $reply_to_name ? $reply_to_name . ' ' : '' ) . '<' . $reply_to_email . '>';
    }

    return $headers;
}

/**
 * Send an email through WordPress's built-in wp_mail() transport and capture
 * the corresponding wp_mail_failed error, when WordPress provides one.
 *
 * @param string       $to      Recipient.
 * @param string       $subject Subject.
 * @param string       $message HTML body.
 * @param array|string $headers Headers.
 * @return array{sent:bool,error:string}
 */
function qafala_pixel_wp_mail_delivery( $to, $subject, $message, $headers = array() ) {
    $to      = sanitize_email( $to );
    $subject = trim( preg_replace( '/[\r\n]+/', ' ', wp_strip_all_tags( (string) $subject ) ) );

    if ( ! $to || ! is_email( $to ) || '' === $subject || '' === trim( (string) $message ) ) {
        return array(
            'sent'  => false,
            'error' => __( 'The recipient, subject or email content was invalid.', 'qafala-pixel' ),
        );
    }

    $mail_error = '';
    $failure_listener = static function ( $error ) use ( &$mail_error ) {
        if ( is_wp_error( $error ) ) {
            $mail_error = $error->get_error_message();
        }
    };

    add_action( 'wp_mail_failed', $failure_listener );
    $sent = wp_mail( $to, $subject, $message, $headers );
    remove_action( 'wp_mail_failed', $failure_listener );

    if ( ! $sent && ! $mail_error ) {
        $mail_error = __( 'WordPress could not hand the message to the server mailer.', 'qafala-pixel' );
    }

    return array(
        'sent'  => (bool) $sent,
        'error' => sanitize_text_field( $mail_error ),
    );
}

/**
 * Build a small brand mark for HTML emails.
 *
 * @return string
 */
function qafala_pixel_email_brand_mark() {
    $site_name = qafala_pixel_mail_sender_name();
    $logo_id   = absint( get_theme_mod( 'custom_logo' ) );
    $logo_url  = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

    if ( $logo_url ) {
        return '<img src="' . esc_url( $logo_url ) . '" width="170" alt="' . esc_attr( $site_name ) . '" style="display:block;max-width:170px;height:auto;border:0;">';
    }

    return '<div style="font-family:Georgia,Times New Roman,serif;font-size:24px;line-height:1.15;font-weight:700;color:#0F3D2E;letter-spacing:.2px;">' . esc_html( $site_name ) . '</div>';
}

/**
 * Render the shared responsive HTML email shell.
 *
 * The layout uses nested tables and inline styles so it remains readable in
 * common webmail, mobile and desktop email clients without a mail plugin.
 *
 * @param array $args Email content arguments.
 * @return string
 */
function qafala_pixel_email_template( $args = array() ) {
    $args = wp_parse_args(
        $args,
        array(
            'preheader'   => '',
            'eyebrow'     => '',
            'title'       => '',
            'intro'       => '',
            'body_html'   => '',
            'cta_label'   => '',
            'cta_url'     => '',
            'footer_note' => '',
        )
    );

    $site_name    = qafala_pixel_mail_sender_name();
    $home_url     = home_url( '/' );
    $public_email = sanitize_email( qafala_pixel_get_option( 'email', '' ) );
    $phone        = sanitize_text_field( qafala_pixel_get_option( 'phone', '' ) );
    $whatsapp     = sanitize_text_field( qafala_pixel_get_option( 'whatsapp', '' ) );
    $whatsapp_url = $whatsapp ? 'https://wa.me/' . preg_replace( '/\D+/', '', $whatsapp ) : '';

    ob_start();
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="x-apple-disable-message-reformatting">
        <title><?php echo esc_html( $args['title'] ); ?></title>
    </head>
    <body style="margin:0;padding:0;background:#F4F1E8;color:#141414;font-family:Arial,Helvetica,sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">
        <div style="display:none;max-height:0;max-width:0;overflow:hidden;opacity:0;color:transparent;mso-hide:all;"><?php echo esc_html( $args['preheader'] ); ?>&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;</div>
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;background:#F4F1E8;border-collapse:collapse;mso-table-lspace:0;mso-table-rspace:0;">
            <tr>
                <td align="center" style="padding:28px 12px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:640px;background:#FFFFFF;border-collapse:separate;border-spacing:0;border-radius:20px;overflow:hidden;mso-table-lspace:0;mso-table-rspace:0;">
                        <tr><td style="height:7px;background:#34AF08;font-size:0;line-height:0;">&nbsp;</td></tr>
                        <tr>
                            <td style="padding:26px 30px 18px;border-bottom:1px solid #EEE9DD;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">
                                    <tr>
                                        <td valign="middle"><?php echo qafala_pixel_email_brand_mark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
                                        <td align="right" valign="middle" style="font-size:12px;line-height:1.4;color:#727475;"><a href="<?php echo esc_url( $home_url ); ?>" style="color:#0F3D2E;text-decoration:none;font-weight:700;">Visit website</a></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:32px 30px 10px;">
                                <?php if ( $args['eyebrow'] ) : ?><div style="margin:0 0 10px;font-size:12px;line-height:1.3;font-weight:800;letter-spacing:1.3px;text-transform:uppercase;color:#34AF08;"><?php echo esc_html( $args['eyebrow'] ); ?></div><?php endif; ?>
                                <h1 style="margin:0;font-family:Georgia,Times New Roman,serif;font-size:32px;line-height:1.18;color:#0F3D2E;font-weight:700;"><?php echo esc_html( $args['title'] ); ?></h1>
                                <?php if ( $args['intro'] ) : ?><p style="margin:14px 0 0;font-size:16px;line-height:1.7;color:#515454;"><?php echo esc_html( $args['intro'] ); ?></p><?php endif; ?>
                            </td>
                        </tr>
                        <tr><td style="padding:18px 30px 12px;font-size:15px;line-height:1.65;color:#2F3232;"><?php echo wp_kses_post( $args['body_html'] ); ?></td></tr>
                        <?php if ( $args['cta_label'] && $args['cta_url'] ) : ?>
                            <tr><td style="padding:18px 30px 30px;"><table role="presentation" cellspacing="0" cellpadding="0" border="0"><tr><td bgcolor="#0F3D2E" style="border-radius:999px;"><a href="<?php echo esc_url( $args['cta_url'] ); ?>" style="display:inline-block;padding:13px 22px;color:#FFFFFF;text-decoration:none;font-size:14px;line-height:1.2;font-weight:800;"><?php echo esc_html( $args['cta_label'] ); ?></a></td></tr></table></td></tr>
                        <?php endif; ?>
                        <tr>
                            <td style="padding:22px 30px;background:#FAF7EF;border-top:1px solid #EEE9DD;font-size:12px;line-height:1.65;color:#727475;">
                                <?php if ( $args['footer_note'] ) : ?><div style="margin-bottom:8px;"><?php echo esc_html( $args['footer_note'] ); ?></div><?php endif; ?>
                                <div>
                                    <?php if ( $phone ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" style="color:#0F3D2E;text-decoration:none;font-weight:700;"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
                                    <?php if ( $phone && ( $public_email || $whatsapp_url ) ) : ?> &nbsp;•&nbsp; <?php endif; ?>
                                    <?php if ( $public_email ) : ?><a href="mailto:<?php echo esc_attr( $public_email ); ?>" style="color:#0F3D2E;text-decoration:none;font-weight:700;"><?php echo esc_html( $public_email ); ?></a><?php endif; ?>
                                    <?php if ( $public_email && $whatsapp_url ) : ?> &nbsp;•&nbsp; <?php endif; ?>
                                    <?php if ( $whatsapp_url ) : ?><a href="<?php echo esc_url( $whatsapp_url ); ?>" style="color:#0F3D2E;text-decoration:none;font-weight:700;">WhatsApp</a><?php endif; ?>
                                </div>
                                <div style="margin-top:8px;">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $site_name ); ?></div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>
    <?php
    return (string) ob_get_clean();
}

/**
 * Return one escaped label/value row for an email details table.
 *
 * @param string $label Label.
 * @param string $value Value.
 * @param bool   $allow_breaks Preserve line breaks.
 * @return string
 */
function qafala_pixel_email_detail_row( $label, $value, $allow_breaks = false ) {
    $display = '' !== trim( (string) $value ) ? (string) $value : '—';
    $display = $allow_breaks ? nl2br( esc_html( $display ) ) : esc_html( $display );

    return '<tr><td valign="top" style="width:34%;padding:10px 12px;border-bottom:1px solid #E9E4D8;color:#727475;font-size:13px;font-weight:700;">' . esc_html( $label ) . '</td><td valign="top" style="padding:10px 12px;border-bottom:1px solid #E9E4D8;color:#141414;font-size:14px;">' . $display . '</td></tr>';
}

/**
 * Return compact contact action buttons for the internal email.
 *
 * @param array $lead_data Lead data.
 * @return string
 */
function qafala_pixel_admin_contact_actions( $lead_data ) {
    $email       = sanitize_email( $lead_data['email'] );
    $phone       = sanitize_text_field( $lead_data['phone'] );
    $phone_digits = preg_replace( '/\D+/', '', $phone );
    $actions     = array();

    if ( $email && is_email( $email ) ) {
        $actions[] = '<a href="mailto:' . esc_attr( $email ) . '" style="display:inline-block;margin:0 8px 8px 0;padding:10px 15px;background:#0F3D2E;color:#FFFFFF;text-decoration:none;border-radius:999px;font-size:13px;font-weight:700;">Email visitor</a>';
    }
    if ( $phone_digits ) {
        $actions[] = '<a href="https://wa.me/' . esc_attr( $phone_digits ) . '" style="display:inline-block;margin:0 8px 8px 0;padding:10px 15px;background:#34AF08;color:#FFFFFF;text-decoration:none;border-radius:999px;font-size:13px;font-weight:700;">Open WhatsApp</a>';
    }

    return $actions ? '<div style="margin:18px 0 0;">' . implode( '', $actions ) . '</div>' : '';
}

/**
 * Send the branded internal lead notification and visitor confirmation.
 *
 * @param int   $lead_id Lead post ID.
 * @param array $lead_data Sanitized lead data.
 * @return array{admin:bool,customer:bool,admin_error:string,customer_error:string}
 */
function qafala_pixel_send_lead_emails( $lead_id, $lead_data ) {
    $recipient    = qafala_pixel_lead_notification_recipient();
    $customer     = sanitize_email( $lead_data['email'] );
    $package_id   = absint( $lead_data['package_id'] );
    $package_name = $package_id ? get_the_title( $package_id ) : __( 'General inquiry', 'qafala-pixel' );
    $package_url  = $package_id ? get_permalink( $package_id ) : home_url( '/' );
    $lead_url     = admin_url( 'post.php?post=' . absint( $lead_id ) . '&action=edit' );
    $site_name    = qafala_pixel_mail_sender_name();
    $reference    = 'QF-' . str_pad( (string) $lead_id, 6, '0', STR_PAD_LEFT );
    $submitted    = wp_date( 'F j, Y \a\t g:i a' );

    $details  = '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;border-collapse:separate;border-spacing:0;background:#FAF7EF;border:1px solid #E9E4D8;border-radius:14px;overflow:hidden;">';
    $details .= qafala_pixel_email_detail_row( __( 'Reference', 'qafala-pixel' ), $reference );
    $details .= qafala_pixel_email_detail_row( __( 'Name', 'qafala-pixel' ), $lead_data['name'] );
    $details .= qafala_pixel_email_detail_row( __( 'Phone / WhatsApp', 'qafala-pixel' ), $lead_data['phone'] );
    $details .= qafala_pixel_email_detail_row( __( 'Email', 'qafala-pixel' ), $customer );
    $details .= qafala_pixel_email_detail_row( __( 'Departure city', 'qafala-pixel' ), $lead_data['city'] );
    $details .= qafala_pixel_email_detail_row( __( 'Travel type', 'qafala-pixel' ), $lead_data['type'] );
    $details .= qafala_pixel_email_detail_row( __( 'Group size', 'qafala-pixel' ), $lead_data['group'] );
    $details .= qafala_pixel_email_detail_row( __( 'Package', 'qafala-pixel' ), $package_name );
    $details .= qafala_pixel_email_detail_row( __( 'Message', 'qafala-pixel' ), $lead_data['message'], true );
    $details .= qafala_pixel_email_detail_row( __( 'Submitted', 'qafala-pixel' ), $submitted );
    $details .= '</table>';

    $admin_body  = '<p style="margin:0 0 18px;">' . esc_html__( 'A new inquiry has been saved in WordPress. You can reply to this email to contact the visitor.', 'qafala-pixel' ) . '</p>';
    $admin_body .= $details;
    $admin_body .= qafala_pixel_admin_contact_actions( $lead_data );

    $admin_html = qafala_pixel_email_template(
        array(
            'preheader'   => sprintf( __( 'New %1$s inquiry from %2$s.', 'qafala-pixel' ), $lead_data['type'], $lead_data['name'] ),
            'eyebrow'     => __( 'New website inquiry', 'qafala-pixel' ),
            'title'       => sprintf( __( '%s needs assistance', 'qafala-pixel' ), $lead_data['name'] ),
            'intro'       => sprintf( __( 'A %1$s request has been received for %2$s.', 'qafala-pixel' ), $lead_data['type'], $package_name ),
            'body_html'   => $admin_body,
            'cta_label'   => __( 'Open inquiry in WordPress', 'qafala-pixel' ),
            'cta_url'     => $lead_url,
            'footer_note' => __( 'This notification was sent by the website through WordPress wp_mail().', 'qafala-pixel' ),
        )
    );

    $admin_subject = sprintf( __( '[%1$s] New %2$s inquiry: %3$s', 'qafala-pixel' ), $reference, $lead_data['type'], $lead_data['name'] );
    $admin_result  = qafala_pixel_wp_mail_delivery(
        $recipient,
        $admin_subject,
        $admin_html,
        qafala_pixel_mail_headers( $customer, $lead_data['name'] )
    );

    $first_name = trim( strtok( $lead_data['name'], ' ' ) );
    if ( ! $first_name ) {
        $first_name = $lead_data['name'];
    }

    $summary  = '<div style="padding:18px 20px;background:#FAF7EF;border:1px solid #E9E4D8;border-radius:14px;">';
    $summary .= '<div style="font-size:12px;line-height:1.3;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#34AF08;">' . esc_html__( 'Your inquiry summary', 'qafala-pixel' ) . '</div>';
    $summary .= '<p style="margin:10px 0 0;"><strong>' . esc_html__( 'Reference:', 'qafala-pixel' ) . '</strong> ' . esc_html( $reference ) . '<br>';
    $summary .= '<strong>' . esc_html__( 'Travel type:', 'qafala-pixel' ) . '</strong> ' . esc_html( $lead_data['type'] ) . '<br>';
    $summary .= '<strong>' . esc_html__( 'Package:', 'qafala-pixel' ) . '</strong> ' . esc_html( $package_name ) . '<br>';
    $summary .= '<strong>' . esc_html__( 'Departure city:', 'qafala-pixel' ) . '</strong> ' . esc_html( $lead_data['city'] ) . '<br>';
    $summary .= '<strong>' . esc_html__( 'Group size:', 'qafala-pixel' ) . '</strong> ' . esc_html( $lead_data['group'] ) . '</p></div>';

    $customer_body  = '<p style="margin:0 0 18px;">' . sprintf( esc_html__( 'Thank you, %s. We have received your inquiry and saved the details.', 'qafala-pixel' ), esc_html( $first_name ) ) . '</p>';
    $customer_body .= $summary;
    $customer_body .= '<div style="margin:20px 0 0;padding:0 2px;">';
    $customer_body .= '<p style="margin:0 0 8px;font-weight:800;color:#0F3D2E;">' . esc_html__( 'What happens next', 'qafala-pixel' ) . '</p>';
    $customer_body .= '<ol style="margin:0;padding-left:20px;color:#515454;">';
    $customer_body .= '<li style="margin:0 0 7px;">' . esc_html__( 'Our team will review your travel type, city, group size and selected package.', 'qafala-pixel' ) . '</li>';
    $customer_body .= '<li style="margin:0 0 7px;">' . esc_html__( 'We may contact you by phone, WhatsApp or email if any detail needs confirmation.', 'qafala-pixel' ) . '</li>';
    $customer_body .= '<li>' . esc_html__( 'Before paying, confirm final availability, dates, inclusions and the exact payable amount with our team.', 'qafala-pixel' ) . '</li>';
    $customer_body .= '</ol></div>';
    $customer_body .= '<p style="margin:18px 0 0;color:#727475;font-size:13px;">' . esc_html__( 'Keep this email and reference number. You do not need to submit the form again.', 'qafala-pixel' ) . '</p>';

    $public_email = sanitize_email( qafala_pixel_get_option( 'email', '' ) );
    $customer_html = qafala_pixel_email_template(
        array(
            'preheader'   => sprintf( __( 'We received your %s inquiry.', 'qafala-pixel' ), $lead_data['type'] ),
            'eyebrow'     => __( 'Inquiry received', 'qafala-pixel' ),
            'title'       => sprintf( __( 'Thank you, %s', 'qafala-pixel' ), $first_name ),
            'intro'       => __( 'Your request is now with our team. Your summary and the next steps are below.', 'qafala-pixel' ),
            'body_html'   => $customer_body,
            'cta_label'   => $package_id ? __( 'Review selected package', 'qafala-pixel' ) : __( 'Visit our website', 'qafala-pixel' ),
            'cta_url'     => $package_url,
            'footer_note' => $public_email ? __( 'This is an automatic confirmation. Reply to this email to add information.', 'qafala-pixel' ) : __( 'This is an automatic confirmation. Use the contact details above if you need to add information.', 'qafala-pixel' ),
        )
    );

    $customer_subject = sprintf( __( '[%1$s] Thank you %2$s, we received your inquiry', 'qafala-pixel' ), $reference, $first_name );
    $customer_result  = qafala_pixel_wp_mail_delivery(
        $customer,
        $customer_subject,
        $customer_html,
        qafala_pixel_mail_headers( $public_email, $site_name )
    );

    return array(
        'admin'          => (bool) $admin_result['sent'],
        'customer'       => (bool) $customer_result['sent'],
        'admin_error'    => (string) $admin_result['error'],
        'customer_error' => (string) $customer_result['error'],
    );
}

/**
 * Send both branded templates to the Public & Lead Email as a delivery test.
 */
function qafala_pixel_send_mail_test() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You are not allowed to run this email test.', 'qafala-pixel' ) );
    }

    check_admin_referer( 'qafala_pixel_send_mail_test' );

    $recipient = qafala_pixel_lead_notification_recipient();
    $site_name = qafala_pixel_mail_sender_name();
    $test_time = wp_date( 'F j, Y \a\t g:i a' );
    $headers   = qafala_pixel_mail_headers( sanitize_email( qafala_pixel_get_option( 'email', '' ) ), $site_name );

    $admin_body  = '<div style="padding:18px 20px;background:#FAF7EF;border:1px solid #E9E4D8;border-radius:14px;">';
    $admin_body .= '<p style="margin:0 0 8px;font-weight:800;color:#0F3D2E;">' . esc_html__( 'Lead notification template test', 'qafala-pixel' ) . '</p>';
    $admin_body .= '<p style="margin:0;color:#515454;">' . esc_html__( 'This confirms that WordPress handed the internal notification to your web server mailer.', 'qafala-pixel' ) . '</p>';
    $admin_body .= '<p style="margin:10px 0 0;color:#727475;font-size:13px;">' . esc_html( $test_time ) . '</p></div>';

    $admin_html = qafala_pixel_email_template(
        array(
            'preheader'   => __( 'Qafala lead email test.', 'qafala-pixel' ),
            'eyebrow'     => __( 'Default mail test', 'qafala-pixel' ),
            'title'       => __( 'Lead email template is ready', 'qafala-pixel' ),
            'intro'       => __( 'This test uses WordPress wp_mail() and your hosting server’s default mail service.', 'qafala-pixel' ),
            'body_html'   => $admin_body,
            'cta_label'   => __( 'Open Qafala Settings', 'qafala-pixel' ),
            'cta_url'     => admin_url( 'admin.php?page=qafala-pixel-settings' ),
            'footer_note' => __( 'No SMTP or mail plugin was used for this test.', 'qafala-pixel' ),
        )
    );

    $customer_body  = '<p style="margin:0 0 18px;">' . esc_html__( 'This is a preview of the confirmation your visitors receive after submitting an inquiry.', 'qafala-pixel' ) . '</p>';
    $customer_body .= '<div style="padding:18px 20px;background:#FAF7EF;border:1px solid #E9E4D8;border-radius:14px;">';
    $customer_body .= '<strong style="color:#0F3D2E;">' . esc_html__( 'Test reference:', 'qafala-pixel' ) . '</strong> QF-TEST<br>';
    $customer_body .= '<strong style="color:#0F3D2E;">' . esc_html__( 'Status:', 'qafala-pixel' ) . '</strong> ' . esc_html__( 'Inquiry received', 'qafala-pixel' );
    $customer_body .= '</div>';

    $customer_html = qafala_pixel_email_template(
        array(
            'preheader'   => __( 'Qafala customer confirmation test.', 'qafala-pixel' ),
            'eyebrow'     => __( 'Customer email preview', 'qafala-pixel' ),
            'title'       => __( 'Thank you, Test Customer', 'qafala-pixel' ),
            'intro'       => __( 'Your request is now with our team. This is how the customer confirmation will appear.', 'qafala-pixel' ),
            'body_html'   => $customer_body,
            'cta_label'   => __( 'Visit website', 'qafala-pixel' ),
            'cta_url'     => home_url( '/' ),
            'footer_note' => __( 'No SMTP or mail plugin was used for this test.', 'qafala-pixel' ),
        )
    );

    $admin_result    = qafala_pixel_wp_mail_delivery( $recipient, '[Qafala Test] Lead notification template', $admin_html, $headers );
    $customer_result = qafala_pixel_wp_mail_delivery( $recipient, '[Qafala Test] Customer confirmation template', $customer_html, $headers );
    $status          = $admin_result['sent'] && $customer_result['sent'] ? 'success' : 'failed';
    $errors          = array_filter( array( $admin_result['error'], $customer_result['error'] ) );

    set_transient(
        'qafala_pixel_mail_test_' . get_current_user_id(),
        array(
            'status'    => $status,
            'recipient' => $recipient,
            'errors'    => implode( ' ', array_unique( $errors ) ),
        ),
        2 * MINUTE_IN_SECONDS
    );

    wp_safe_redirect( admin_url( 'admin.php?page=qafala-pixel-settings&qafala_mail_test=' . $status ) );
    exit;
}
add_action( 'admin_post_qafala_pixel_send_mail_test', 'qafala_pixel_send_mail_test' );

function qafala_pixel_submit_lead() {
    $nonce = isset( $_POST['qafala_pixel_lead_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['qafala_pixel_lead_nonce'] ) ) : '';
    if ( ! $nonce || ! wp_verify_nonce( $nonce, 'qafala_pixel_submit_lead' ) ) {
        qafala_pixel_lead_redirect( 'invalid' );
    }

    $honeypot = isset( $_POST['qf_website'] ) ? sanitize_text_field( wp_unslash( $_POST['qf_website'] ) ) : '';
    $started  = isset( $_POST['qf_started'] ) ? absint( $_POST['qf_started'] ) : 0;
    $token    = isset( $_POST['qf_started_token'] ) ? sanitize_text_field( wp_unslash( $_POST['qf_started_token'] ) ) : '';
    $expected = $started ? wp_hash( $started . '|qafala-pixel-lead' ) : '';
    $minimum  = (int) apply_filters( 'qafala_pixel_lead_minimum_seconds', 2 );
    if ( $honeypot || ! $started || ! $token || ! hash_equals( $expected, $token ) || time() - $started < $minimum || qafala_pixel_lead_is_rate_limited() ) {
        qafala_pixel_lead_redirect( 'spam' );
    }

    $name       = isset( $_POST['lead_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_name'] ) ) : '';
    $phone      = isset( $_POST['lead_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_phone'] ) ) : '';
    $email_raw  = isset( $_POST['lead_email'] ) ? trim( (string) wp_unslash( $_POST['lead_email'] ) ) : '';
    $email      = sanitize_email( $email_raw );
    $city       = isset( $_POST['lead_city'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_city'] ) ) : '';
    $type       = isset( $_POST['lead_type'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_type'] ) ) : '';
    $group      = isset( $_POST['lead_group'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_group'] ) ) : '';
    $message    = isset( $_POST['lead_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['lead_message'] ) ) : '';
    $consent    = isset( $_POST['lead_consent'] ) && '1' === (string) wp_unslash( $_POST['lead_consent'] );
    $package_id = isset( $_POST['package_id'] ) ? absint( $_POST['package_id'] ) : 0;

    $phone_digits = preg_replace( '/\D+/', '', $phone );
    $valid_group  = in_array( $group, qafala_pixel_lead_groups(), true ) || 'Not provided' === $group;
    $valid        = $name && strlen( $name ) <= 120 && strlen( $phone ) <= 30 && strlen( $phone_digits ) >= 7 && preg_match( '/^[0-9+\s().-]+$/', $phone );
    $valid        = $valid && $email && is_email( $email ) && in_array( $city, qafala_pixel_lead_cities(), true );
    $valid        = $valid && in_array( $type, qafala_pixel_lead_types(), true ) && $valid_group && $consent && strlen( $message ) <= 2000;

    if ( $package_id && ( 'qafala_package' !== get_post_type( $package_id ) || 'publish' !== get_post_status( $package_id ) ) ) {
        $valid = false;
    }
    if ( ! $valid ) {
        qafala_pixel_lead_redirect( 'invalid' );
    }

    $lead_id = wp_insert_post(
        array(
            'post_type'   => 'qafala_lead',
            'post_title'  => sprintf( '%s — %s — %s', $name, $type, wp_date( 'Y-m-d H:i' ) ),
            'post_status' => 'private',
        ),
        true
    );

    if ( is_wp_error( $lead_id ) ) {
        qafala_pixel_lead_redirect( 'failed' );
    }

    $lead_data = array(
        'name'              => $name,
        'phone'             => $phone,
        'email'             => $email,
        'city'              => $city,
        'type'              => $type,
        'group'             => $group,
        'message'           => $message,
        'package_id'        => $package_id,
        'privacy_consent'   => 'yes',
        'submitted_at_utc'  => gmdate( 'Y-m-d H:i:s' ),
    );
    foreach ( $lead_data as $key => $value ) {
        update_post_meta( $lead_id, '_qf_' . $key, $value );
    }

    $mail_results = qafala_pixel_send_lead_emails( $lead_id, $lead_data );
    update_post_meta( $lead_id, '_qf_notification_sent', $mail_results['admin'] ? 'yes' : 'no' );
    update_post_meta( $lead_id, '_qf_customer_confirmation_sent', $mail_results['customer'] ? 'yes' : 'no' );
    update_post_meta( $lead_id, '_qf_admin_mail_error', $mail_results['admin_error'] );
    update_post_meta( $lead_id, '_qf_customer_mail_error', $mail_results['customer_error'] );
    update_post_meta( $lead_id, '_qf_admin_mail_sent_at', $mail_results['admin'] ? current_time( 'mysql' ) : '' );
    update_post_meta( $lead_id, '_qf_customer_mail_sent_at', $mail_results['customer'] ? current_time( 'mysql' ) : '' );

    if ( $mail_results['admin'] && $mail_results['customer'] ) {
        qafala_pixel_lead_redirect( 'success' );
    }

    qafala_pixel_lead_redirect( 'saved' );
}
add_action( 'admin_post_qafala_pixel_submit_lead', 'qafala_pixel_submit_lead' );
add_action( 'admin_post_nopriv_qafala_pixel_submit_lead', 'qafala_pixel_submit_lead' );

function qafala_pixel_lead_notice() {
    if ( empty( $_GET['qafala_lead'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Status-only redirect message.
        return;
    }
    $status = sanitize_key( wp_unslash( $_GET['qafala_lead'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $messages = array(
        'success' => array( 'status', qafala_pixel_get_option( 'lead_success_text', 'Thank you. Your inquiry has been received, and a confirmation email has been sent to you.' ) ),
        'saved'   => array( 'status', __( 'Thank you. Your inquiry was saved successfully. Please check your inbox and spam folder; our team will review it shortly.', 'qafala-pixel' ) ),
        'invalid' => array( 'alert', __( 'Please check the required inquiry fields and try again.', 'qafala-pixel' ) ),
        'spam'    => array( 'alert', __( 'We could not accept that submission. Please wait a moment and try again.', 'qafala-pixel' ) ),
        'failed'  => array( 'alert', __( 'Your inquiry could not be saved. Please call or WhatsApp our team.', 'qafala-pixel' ) ),
    );
    if ( empty( $messages[ $status ] ) ) {
        return;
    }
    echo '<div class="qf-success qf-lead-notice qf-lead-notice--' . esc_attr( $status ) . '" role="' . esc_attr( $messages[ $status ][0] ) . '"><div class="qf-container container">' . esc_html( $messages[ $status ][1] ) . '</div></div>';
}
add_action( 'wp_body_open', 'qafala_pixel_lead_notice' );

function qafala_pixel_add_lead_metabox() {
    add_meta_box( 'qafala_pixel_lead_details', esc_html__( 'Inquiry Details', 'qafala-pixel' ), 'qafala_pixel_lead_metabox_html', 'qafala_lead', 'normal', 'high' );
}
add_action( 'add_meta_boxes_qafala_lead', 'qafala_pixel_add_lead_metabox' );

function qafala_pixel_lead_metabox_html( $post ) {
    $fields = array(
        'name' => 'Name', 'phone' => 'Phone / WhatsApp', 'email' => 'Email', 'city' => 'Departure City',
        'type' => 'Travel Type', 'group' => 'Group Size', 'message' => 'Message', 'submitted_at_utc' => 'Submitted (UTC)',
        'privacy_consent' => 'Privacy Consent', 'notification_sent' => 'Admin Notification Accepted by wp_mail',
        'customer_confirmation_sent' => 'Customer Confirmation Accepted by wp_mail',
        'admin_mail_sent_at' => 'Admin Mail Accepted At', 'customer_mail_sent_at' => 'Customer Mail Accepted At',
        'admin_mail_error' => 'Admin Mail Error', 'customer_mail_error' => 'Customer Mail Error',
    );
    echo '<table class="widefat striped"><tbody>';
    foreach ( $fields as $key => $label ) {
        echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( qafala_pixel_meta( $post->ID, $key, '—' ) ) ) . '</td></tr>';
    }
    $package_id = absint( qafala_pixel_meta( $post->ID, 'package_id', 0 ) );
    echo '<tr><th>' . esc_html__( 'Package', 'qafala-pixel' ) . '</th><td>';
    if ( $package_id ) {
        echo '<a href="' . esc_url( get_edit_post_link( $package_id ) ) . '">' . esc_html( get_the_title( $package_id ) ) . '</a>';
    } else {
        echo '—';
    }
    echo '</td></tr></tbody></table>';
}

function qafala_pixel_lead_columns( $columns ) {
    return array(
        'cb' => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox">',
        'title' => esc_html__( 'Lead', 'qafala-pixel' ),
        'qf_phone' => esc_html__( 'Phone', 'qafala-pixel' ),
        'qf_type' => esc_html__( 'Type', 'qafala-pixel' ),
        'qf_city' => esc_html__( 'City', 'qafala-pixel' ),
        'qf_package' => esc_html__( 'Package', 'qafala-pixel' ),
        'qf_notification' => esc_html__( 'wp_mail Status', 'qafala-pixel' ),
        'date' => esc_html__( 'Date', 'qafala-pixel' ),
    );
}
add_filter( 'manage_qafala_lead_posts_columns', 'qafala_pixel_lead_columns' );

function qafala_pixel_lead_column_content( $column, $post_id ) {
    if ( 'qf_phone' === $column ) {
        $phone = qafala_pixel_meta( $post_id, 'phone', '' );
        echo $phone ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>' : '—';
    } elseif ( 'qf_type' === $column ) {
        echo esc_html( qafala_pixel_meta( $post_id, 'type', '—' ) );
    } elseif ( 'qf_city' === $column ) {
        echo esc_html( qafala_pixel_meta( $post_id, 'city', '—' ) );
    } elseif ( 'qf_package' === $column ) {
        $package_id = absint( qafala_pixel_meta( $post_id, 'package_id', 0 ) );
        echo $package_id ? '<a href="' . esc_url( get_edit_post_link( $package_id ) ) . '">' . esc_html( get_the_title( $package_id ) ) . '</a>' : '—';
    } elseif ( 'qf_notification' === $column ) {
        $admin_sent    = 'yes' === qafala_pixel_meta( $post_id, 'notification_sent', 'no' );
        $customer_sent = 'yes' === qafala_pixel_meta( $post_id, 'customer_confirmation_sent', 'no' );
        echo '<span title="' . esc_attr__( 'Admin notification', 'qafala-pixel' ) . '">' . esc_html__( 'Admin:', 'qafala-pixel' ) . ' ' . esc_html( $admin_sent ? __( 'Yes', 'qafala-pixel' ) : __( 'No', 'qafala-pixel' ) ) . '</span><br>';
        echo '<span title="' . esc_attr__( 'Customer confirmation', 'qafala-pixel' ) . '">' . esc_html__( 'Customer:', 'qafala-pixel' ) . ' ' . esc_html( $customer_sent ? __( 'Yes', 'qafala-pixel' ) : __( 'No', 'qafala-pixel' ) ) . '</span>';
    }
}
add_action( 'manage_qafala_lead_posts_custom_column', 'qafala_pixel_lead_column_content', 10, 2 );
