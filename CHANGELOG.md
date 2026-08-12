# Changelog

## 1.3.0 — 2026-07-17

### Local image system
- Added a locally bundled, optimized WebP image library for Hajj, Umrah, Makkah, Madinah, travel documents, flights and accommodation.
- Added a centralized image manifest and helper functions in `inc/theme-images.php`.
- Package cards, the homepage featured package and single-package pages now preserve an existing WordPress Featured Image and otherwise display a relevant local fallback.
- Added automatic Media Library import and missing-thumbnail assignment without replacing administrator-selected package images.
- Added contextual backgrounds to Hajj, Umrah, package archive, About, Contact, Services and Guides heroes.
- Added local Makkah and Madinah destination imagery and subtle contextual imagery to document, flight and hotel service cards.
- Replaced remote Company Profile photographs with local theme images.
- Added `qafala-package-card` and `qafala-package-hero` responsive WordPress image sizes.
- Added `IMAGE-SOURCES.md` with usage, credit and source records.

## 1.2.3 — 2026-07-15

- Internal lead notifications now go only to the **Public & Lead Email** saved in Qafala Settings (default: `info@qafalaehijaz.com`).
- Removed the separate visible Lead Notification Email field and removed all WordPress admin-email/secondary-recipient fallbacks.
- The customer confirmation email flow is unchanged: it is still sent to the valid email entered by the visitor and uses the Qafala settings email as Reply-To.
- The built-in mail test now targets the same single Qafala Settings email.

## 1.2.2 — 2026-07-15

### Plugin-free WordPress mail delivery
- Standardized all inquiry emails on WordPress `wp_mail()` and the web host’s default mail transport.
- Added a safe same-domain sender strategy and kept visitor addresses only in `Reply-To` to reduce SPF/DMARC problems.
- Added reusable HTML mail headers, sender sanitization and `wp_mail_failed` error capture.
- Refined the internal lead template with complete inquiry details, direct email/WhatsApp actions and a WordPress lead button.
- Refined the customer template with a clear reference, inquiry summary, next steps, payment confirmation guidance and contact actions.
- Added mail acceptance timestamps and separate admin/customer error details to Qafala Leads.
- Added a nonce-protected Qafala Settings action that sends both branded test templates through the default WordPress mailer.
- Removed the SMTP-plugin requirement from the settings guidance and launch checklist.

## 1.2.1 — 2026-07-15

### Branded inquiry emails
- Added a responsive HTML email template for internal lead notifications.
- Added a separate branded thank-you and next-steps email for every visitor who submits an inquiry form.
- Made email required on compact and full inquiry forms so confirmation delivery is possible from every genuine inquiry surface.
- Internal notifications use the Qafala Settings Lead Notification Email, then Public Email, then the WordPress admin email as fallback.
- Added inquiry reference numbers, package and visitor summaries, clickable WordPress/package actions, and Qafala Settings contact details.
- Added separate admin and customer delivery status tracking inside Qafala Leads.
- Search, sorting and package-filter forms remain navigation-only and do not send emails.

## 1.2.0 — 2026-07-15

### Package pricing
- Added dedicated manual USD and GBP amounts alongside PKR for package occupancy prices.
- Added corresponding PKR, USD and GBP amounts for estimated airfare, optional charges and feature extra costs.
- Added a one-click public currency selector that updates compatible prices across the current page and remembers the visitor's choice in local storage.
- Kept the original amount/currency data and legacy `_qf_*` package metadata compatible with existing package records.
- Currency values are not calculated or converted automatically; each amount must be entered and verified in WordPress.

### Centralized contact settings
- Added Facebook, Instagram, YouTube, X/Twitter, LinkedIn and TikTok fields under **Qafala Settings**.
- Updated public phone, WhatsApp, email, address and social references to use Qafala Settings.
- Added empty-value checks so optional links and contact actions are not rendered when unconfigured.
- Added configured social profiles to Organization/TravelAgency structured data.

### Services page
- Rebuilt the Services page with a focused Hajj and Umrah service explorer.
- Added client-side category filtering, practical process steps, pre-payment confirmation guidance and centralized contact actions.
- Kept service wording limited to package guidance, travel/stay coordination, documents/preparation and family/group requirements.
