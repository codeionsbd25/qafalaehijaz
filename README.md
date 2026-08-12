# Qafala-e-Hijaz WordPress Theme

Qafala-e-Hijaz is a custom, plugin-free WordPress theme for a public website focused on Hajj and Umrah services from Pakistan. Its interface is converted from the supplied `qafala-hijaz-ui` static prototype and its documented design system.

## Source of truth

The supplied archive is a static HTML/CSS/JavaScript prototype, not a React project or a binary `.fig` file. It contains 13 readable files, 149,260 bytes and 3,937 lines:

- Three screens: `index.html`, `packages.html`, `package-detail.html`
- Four stylesheets: `tokens.css`, `base.css`, `components.css`, `pages.css`
- One interaction file: `main.js`
- Three HTML partials: alert bar, header and footer
- `DESIGN-SYSTEM.md` and the prototype `README.md`

The complete file-by-file manifest, line counts, byte counts and SHA-256 hashes are recorded in `source-audit.json`.

The prototype includes broader Ziyarat and destination examples. Per the approved project brief, this WordPress conversion deliberately limits public content and navigation to Hajj and Umrah. It does not promote Iraq, Iran, Dubai, Turkey, Malaysia, Azerbaijan, domestic tourism or general holiday travel.

## Design foundations

- Primary green: `#34AF08`
- Deep green: `#0F3D2E`
- Gold: `#C9A227`
- Cream: `#FAF7EF`
- Ink: `#141414`
- Gray: `#727475`
- Display type: Cormorant Garamond
- Body/UI type: DM Sans
- Content width: 1,200px
- Wide/hero width: 1,400px
- Responsive source breakpoints: 480px, 768px, 1,024px and 1,280px

These editor-facing values are also mapped in `theme.json`.

## Theme features

- Responsive header, footer, mobile navigation and conversion actions
- Home, Hajj Packages, Umrah Packages, Services, Guides, About and Contact templates
- Editable default template for Privacy Policy, Terms of Service and other pages
- Accessible custom 404 page
- Dynamic package archive, package cards and package detail template
- Locally bundled, optimized WebP photography for Hajj, Umrah, Makkah, Madinah, travel documents, flights and accommodation
- Automatic package image fallback: existing WordPress featured image first, then a relevant bundled image matched to the package
- Missing starter/package thumbnails are imported into the Media Library without overwriting images already selected by an administrator
- Manual PKR, USD and GBP package amounts with a visitor-controlled site-wide currency switcher
- Package custom post type, taxonomies and editable package fields
- Lead custom post type, secure enquiry forms, branded admin notifications and separate visitor confirmation emails sent through WordPress `wp_mail()`
- Qafala Settings for centralized phone, WhatsApp, email, address and optional social links, plus alert, hero, lead and footer text
- Interactive Services page with category filters, process guidance and settings-driven contact actions
- Custom-logo, featured-image and WordPress menu support
- Meta-description fallback, structured data, Open Graph basics, sitemap linking and virtual `robots.txt`

## Activation

When the theme is activated, its starter-site routine provisions the required pages, assigns page templates, configures the static homepage, creates and assigns the primary/footer menus, registers package and lead data structures, adds starter package content and flushes rewrite rules.

No page-builder import or manual layout assembly is required. On an existing WordPress installation, take a database backup before activating any theme that provisions starter content.

## Installation

1. Create a ZIP whose top-level folder is `qafala-pixel-perfect-wp-theme` and contains `style.css` directly inside it.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and activate **Qafala-e-Hijaz**.
4. Open **Qafala Settings** and review the phone, WhatsApp number, Public & Lead Email, address, optional social links, alert, hero and footer text. Empty optional links are not displayed.
5. Open **Qafala Packages → Pricing** and enter the PKR, USD and GBP amounts required for each occupancy. These values are entered manually; the theme does not calculate exchange rates.
6. Verify every published date, hotel, distance, Maktab/category, inclusion and exclusion.
7. Review the generated pages and menus before launch.

## Editing content

- Page titles and page-body content are edited in the standard WordPress page editor.
- Global contact details, social links and homepage copy are edited under **Qafala Settings**. The header, footer, contact sections, package CTAs and structured data use these centralized values.
- Package titles, descriptions, images, taxonomies and details are edited under **Qafala Packages**. A manually selected Featured Image always takes priority. When no Featured Image exists, the theme assigns or displays a relevant local Hajj/Umrah fallback. Package pricing supports dedicated `amount`, `amount_usd` and `amount_gbp` values.
- Enquiries are stored under **Qafala Leads**. A branded internal notification is sent through WordPress `wp_mail()` only to the Public & Lead Email saved in Qafala Settings. There is no WordPress admin-email or secondary-recipient fallback. The visitor receives a separate thank-you email containing an inquiry reference, summary, next steps and contact links. Mail acceptance, timestamps and captured `wp_mail_failed` errors are recorded on the lead.
- The site logo is managed under **Appearance → Customize → Site Identity**.

## Default WordPress mail delivery

- The theme uses WordPress `wp_mail()` and the hosting server’s default PHP/Sendmail-compatible transport. No SMTP or mail plugin is required.
- The visitor address is never used as the sender. It is placed only in the internal email’s `Reply-To` header.
- The sender uses the Qafala Public & Lead Email when it belongs to the website domain; otherwise it uses a safe `wordpress@your-domain` address where possible.
- The customer confirmation continues to use the Qafala Public & Lead Email as `Reply-To`.
- **Qafala Settings** includes a protected test action that sends both branded templates to the single Public & Lead Email.
- A successful `wp_mail()` result means WordPress handed the message to the web server mailer. Final inbox delivery still depends on the hosting mail service, DNS reputation and recipient spam filtering.

## Launch checklist

- Add the approved Qafala-e-Hijaz logo. Review the included local pilgrimage imagery and replace any package Featured Image with an approved Qafala-owned photograph whenever available.
- Confirm all package prices, dates, hotels, distances, Maktab/category details and flight status.
- In **Qafala Settings**, use **Send both test email templates** to test the host’s default WordPress mail service without a plugin. Then submit a real enquiry from both a package and the Contact page and confirm that both emails arrive and render correctly.
- Replace starter Privacy Policy and Terms content with business-approved legal text.
- Confirm WordPress **Search Engine Visibility** and test `/robots.txt` and `/wp-sitemap.xml`.
- Check every navigation, CTA, telephone, email and WhatsApp link.
- Test at 360px, 390px, 768px, 1,024px and 1,440px widths, including keyboard navigation and 200% zoom.
- Run PHP lint, WordPress Coding Standards, Theme Check, accessibility checks and structured-data validation in the deployment environment.
- Submit the sitemap in Google Search Console and configure analytics/consent only after business approval.

## Bundled image library

Version 1.3.0 includes a self-hosted WebP image library under `assets/images/qafala/`. Public templates do not hotlink those photographs from third-party servers. The theme uses this priority order for package visuals:

1. The package Featured Image selected in WordPress.
2. An existing local legacy package image.
3. A relevant bundled Hajj or Umrah fallback selected by package slug, title and package type.
4. The existing branded placeholder only if no image is available.

The bundled image helper is in `inc/theme-images.php`. It imports missing package fallbacks into the WordPress Media Library on the first administrator request and when a newly published package has no Featured Image. Existing Featured Images are never overwritten. Image sources, credits and intended uses are documented in `IMAGE-SOURCES.md`.

## External assets

The theme continues to load the documented Google Fonts families. Bundled photographs are stored locally in the theme rather than hotlinked. For the strongest brand authenticity, replace stock fallbacks with Qafala-owned photographs through the normal WordPress Featured Image interface.
