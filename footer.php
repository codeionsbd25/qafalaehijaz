<?php
/**
 * Site footer.
 *
 * @package QafalaPixel
 */

$qafala_archive_url = get_post_type_archive_link('qafala_package');
if (!$qafala_archive_url) {
    $qafala_archive_url = home_url('/packages/');
}

$qafala_logo_id = get_theme_mod('custom_logo');
$qafala_phone = qafala_pixel_get_option('phone', '');
$qafala_email = qafala_pixel_get_option('email', '');
$qafala_socials = qafala_pixel_social_links();
?>
<footer class="qf-footer">
    <div class="qf-footer-pattern" aria-hidden="true"></div>
    <div class="qf-container qf-footer-grid">
        <div class="qf-footer-about">
            <a class="qf-brand qf-footer-brand" href="<?php echo esc_url("https://qafalaehijaz.com/wp-content/uploads/2023/04/removedbackground.png"); ?>" rel="home">
                <span class="qf-logo">
                    <?php if ($qafala_logo_id): ?>
                        <?php echo wp_get_attachment_image($qafala_logo_id, 'full', false, array('class' => 'qf-logo-image')); ?>
                    <?php else: ?>
                        <span class="qf-logo-fallback" aria-hidden="true"><span></span></span>
                    <?php endif; ?>
                </span>
                <span class="qf-brand-text">
                    <strong><?php bloginfo('name'); ?></strong>
                    <small><?php esc_html_e('Hajj Umrah & Services (Pvt) Ltd.', 'qafala-pixel'); ?></small>
                </span>
            </a>
            <p class="qf-footer-description">
                <?php echo esc_html(qafala_pixel_get_option('footer_text', 'Serving pilgrims from Pakistan with trusted Hajj and Umrah support since 2006.')); ?>
            </p>
            <?php if ($qafala_phone || $qafala_email): ?>
                <div class="qf-footer-contact">
                    <?php if ($qafala_phone): ?><a
                            href="<?php echo esc_url(qafala_pixel_phone_href()); ?>"><?php echo esc_html($qafala_phone); ?></a><?php endif; ?>
                    <?php if ($qafala_email): ?><a
                            href="mailto:<?php echo esc_attr(antispambot($qafala_email)); ?>"><?php echo esc_html(antispambot($qafala_email)); ?></a><?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($qafala_socials): ?>

                <?php
                $qafala_social_icons = array(

                    'facebook' => '
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.19 8.44 9.94v-7.03H7.9v-2.91h2.54V9.84c0-2.52 1.49-3.91 3.77-3.91 1.09 0 2.23.2 2.23.2v2.47h-1.25c-1.23 0-1.62.77-1.62 1.56v1.9h2.75l-.44 2.91h-2.31V22C18.34 21.25 22 17.08 22 12.06Z"/>
            </svg>',

                    'instagram' => '
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M7.75 2h8.5A5.76 5.76 0 0 1 22 7.75v8.5A5.76 5.76 0 0 1 16.25 22h-8.5A5.76 5.76 0 0 1 2 16.25v-8.5A5.76 5.76 0 0 1 7.75 2Zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5ZM17.5 5.5A1.25 1.25 0 1 1 17.5 8a1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
            </svg>',

                    'youtube' => '
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M21.58 7.19a2.99 2.99 0 0 0-2.1-2.12C17.63 4.56 12 4.56 12 4.56s-5.63 0-7.48.51a2.99 2.99 0 0 0-2.1 2.12C1.92 9.05 1.92 12 1.92 12s0 2.95.5 4.81a2.99 2.99 0 0 0 2.1 2.12c1.85.51 7.48.51 7.48.51s5.63 0 7.48-.51a2.99 2.99 0 0 0 2.1-2.12c.5-1.86.5-4.81.5-4.81s0-2.95-.5-4.81ZM10 15.5v-7l6 3.5-6 3.5Z"/>
            </svg>',

                    'x / twitter' => '
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M18.9 2H22l-6.77 7.74L23.2 22h-6.24l-4.89-6.39L6.48 22H3.37l7.25-8.29L2.97 2h6.4l4.42 5.84L18.9 2Zm-1.09 17.84h1.72L8.43 4.05H6.58l11.23 15.79Z"/>
            </svg>',

                    'linkedin' => '
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M6.94 8.5H3.56V19h3.38V8.5ZM5.25 3A1.96 1.96 0 1 0 5.25 6.92 1.96 1.96 0 0 0 5.25 3ZM20.44 13c0-3.16-1.69-4.63-3.94-4.63a3.41 3.41 0 0 0-3.08 1.69V8.5h-3.38V19h3.38v-5.2c0-1.37.26-2.7 1.96-2.7 1.67 0 1.69 1.57 1.69 2.79V19h3.37v-6Z"/>
            </svg>',

                    'tiktok' => '
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M15.6 3c.3 1.79 1.35 3.2 3.4 3.78v3.06a7.02 7.02 0 0 1-3.36-1.02v6.34A5.84 5.84 0 1 1 10.58 9.4v3.2a2.77 2.77 0 1 0 1.86 2.62V3h3.16Z"/>
            </svg>',
                );
                ?>

                <div class="qf-footer-socials" aria-label="<?php esc_attr_e('Social media', 'qafala-pixel'); ?>">
                    <?php foreach ($qafala_socials as $social): ?>

                        <?php
                        $social_label = isset($social['label'])
                            ? strtolower(trim($social['label']))
                            : '';

                        $social_url = isset($social['url'])
                            ? $social['url']
                            : '';

                        $social_icon = $qafala_social_icons[$social_label] ?? '';
                        ?>

                        <?php if ($social_icon && $social_url): ?>
                            <a href="<?php echo esc_url($social_url); ?>" target="_blank" rel="noopener noreferrer"
                                aria-label="<?php echo esc_attr($social['label']); ?>"
                                title="<?php echo esc_attr($social['label']); ?>">
                                <?php
                                echo $social_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                ?>

                                <span class="screen-reader-text">
                                    <?php echo esc_html($social['label']); ?>
                                </span>
                            </a>
                        <?php endif; ?>

                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        </div>

        <div>
            <h2 class="qf-footer-title"><?php esc_html_e('Packages', 'qafala-pixel'); ?></h2>
            <ul class="qf-footer-links">
                <li><a
                        href="<?php echo esc_url(home_url('/hajj-packages/')); ?>"><?php esc_html_e('Hajj Packages', 'qafala-pixel'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url(home_url('/umrah-packages/')); ?>"><?php esc_html_e('Umrah Packages', 'qafala-pixel'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url($qafala_archive_url); ?>"><?php esc_html_e('Compare All Packages', 'qafala-pixel'); ?></a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="qf-footer-title"><?php esc_html_e('Pilgrim Services', 'qafala-pixel'); ?></h2>
            <ul class="qf-footer-links">
                <li><a
                        href="<?php echo esc_url(home_url('/services/')); ?>"><?php esc_html_e('Services', 'qafala-pixel'); ?></a>
                <li><a
                        href="<?php echo esc_url(home_url('/guides/')); ?>"><?php esc_html_e('Guides', 'qafala-pixel'); ?></a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="qf-footer-title"><?php esc_html_e('Companyee', 'qafala-pixel'); ?></h2>
            <ul class="qf-footer-links">
                <li><a
                        href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('About Us', 'qafala-pixel'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact Us', 'qafala-pixel'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url(home_url('/company-profile/')); ?>"><?php esc_html_e('Company Profile', 'qafala-pixel'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'qafala-pixel'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url(home_url('/terms-of-service/')); ?>"><?php esc_html_e('Terms of Service', 'qafala-pixel'); ?></a>
                </li>
                </li>
            </ul>


        </div>
    </div>

    <div class="qf-footer-bottom">
        <div class="qf-container">
            <span>© <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>.
                <?php esc_html_e('All rights reserved.', 'qafala-pixel'); ?></span>
            <span class="qf-footer-legal">

                <a
                    href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'qafala-pixel'); ?></a>
                <a
                    href="<?php echo esc_url(home_url('/terms-of-service/')); ?>"><?php esc_html_e('Terms of Service', 'qafala-pixel'); ?></a>
                <a
                    href="<?php echo esc_url(home_url('/wp-sitemap.xml')); ?>"><?php esc_html_e('Sitemap', 'qafala-pixel'); ?></a>
            </span>
        </div>
    </div>
</footer>

<div class="qf-mobile-sticky" aria-label="<?php esc_attr_e('Quick contact actions', 'qafala-pixel'); ?>">
    <?php if (qafala_pixel_get_option('whatsapp', '')): ?><a class="qf-btn qf-btn-whatsapp qf-btn-sm"
            href="<?php echo esc_url(qafala_pixel_whatsapp_link('Assalam o Alaikum, I want information about Hajj or Umrah packages.')); ?>"><?php esc_html_e('WhatsApp', 'qafala-pixel'); ?></a><?php endif; ?>
    <a class="qf-btn qf-btn-green qf-btn-sm"
        href="<?php echo esc_url($qafala_archive_url); ?>"><?php esc_html_e('Find Packages', 'qafala-pixel'); ?></a>
        
</div>

<?php wp_footer(); ?>
</body>

</html>