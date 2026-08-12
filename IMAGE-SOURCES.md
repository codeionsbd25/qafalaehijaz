# Bundled Image Sources

The photographs below are stored locally as optimized WebP files under `assets/images/qafala/`. They are used as page backgrounds and as package fallbacks only when a package does not already have a WordPress Featured Image.

The original photographs were obtained from Unsplash. Review the current Unsplash licence and the organisation's internal content-approval requirements before redistribution outside this theme package. Qafala-owned photographs should replace stock fallbacks whenever suitable originals are available.

Files ending in `-mobile.webp` are smaller square derivatives of the matching hero image and use the same photographer/source record. They are loaded only on smaller screens to reduce transfer size and improve cropping.

| Local file | Theme usage | Photographer / source |
|---|---|---|
| `package-hajj-premium.webp` | Premium/featured Hajj package fallback | ekrem osmanoglu — https://unsplash.com/photos/R_t4oOh-Lvg |
| `package-hajj-short.webp` | Short Hajj package fallback | Sam Riz — https://unsplash.com/photos/ceNCWYqL8DY |
| `package-hajj-long.webp` | Long Hajj package fallback | Izuddin Helmi Adnan — https://unsplash.com/photos/JFirQekVo3U |
| `package-umrah-essential.webp` | Essential/economy Umrah fallback | Sam Riz — https://unsplash.com/photos/ceNCWYqL8DY |
| `package-umrah-comfort.webp` | Comfort/family Umrah fallback | Juned Khatri — https://unsplash.com/photos/RJjHsurofj8 |
| `hero-hajj.webp` | Hajj Packages hero | Izuddin Helmi Adnan — https://unsplash.com/photos/JFirQekVo3U |
| `hero-umrah.webp` | Umrah Packages hero | Sam Riz — https://unsplash.com/photos/ceNCWYqL8DY |
| `hero-packages.webp` | Package archive hero | ekrem osmanoglu — https://unsplash.com/photos/R_t4oOh-Lvg |
| `hero-about.webp` | About hero | Tarik Sami — https://unsplash.com/photos/aaw6Z9eIWjQ |
| `hero-company.webp` | Company Profile hero | ekrem osmanoglu — https://unsplash.com/photos/R_t4oOh-Lvg |
| `hero-services.webp` | Services hero | John Cameron — https://unsplash.com/photos/OD5FxYv-lhI |
| `hero-guides.webp` | Guides hero | CardMapr.nl — https://unsplash.com/photos/LVA3S6isNYQ |
| `hero-contact.webp` | Contact hero | Juned Khatri — https://unsplash.com/photos/RJjHsurofj8 |
| `destination-makkah.webp` | Homepage Makkah destination card | Sam Riz — https://unsplash.com/photos/ceNCWYqL8DY |
| `destination-madinah.webp` | Homepage Madinah destination card | Juned Khatri — https://unsplash.com/photos/RJjHsurofj8 |
| `service-documents.webp` | Document service card | CardMapr.nl — https://unsplash.com/photos/LVA3S6isNYQ |
| `service-flights.webp` | Flight service card | John Cameron — https://unsplash.com/photos/OD5FxYv-lhI |
| `service-hotels.webp` | Hotel service card | Andraes Arteaga — https://unsplash.com/photos/7FweK4uGEX4 |
| `company-story.webp` | Company Profile story section | Tarik Sami — https://unsplash.com/photos/aaw6Z9eIWjQ |
| `company-destinations.webp` | Company Profile destinations section | Sam Riz — https://unsplash.com/photos/ceNCWYqL8DY |

## Display priority

For package imagery, the implementation deliberately follows this order:

1. WordPress Featured Image selected by an administrator.
2. Existing local legacy package image.
3. Relevant bundled fallback.
4. Branded placeholder.

No existing package Featured Image is overwritten.
