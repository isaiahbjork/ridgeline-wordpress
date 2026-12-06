# Ridgeline Plumbing & Drain

A complete small-business WordPress site for a Columbus, Ohio plumber that specialises in older homes. It runs real WordPress in Docker with a custom block theme and the plugin stack most client jobs ask for: Elementor, WooCommerce, Yoast SEO, Contact Form 7 and Advanced Custom Fields.

![The hero, then the cutaway price finder: picking a problem lights up that run of pipe and prints its work-order ticket with the flat price](.github/readme/scroll.gif)

**Case study (72 s)** · click the frame to play

[![Ridgeline Plumbing case study video, 72 seconds](.github/readme/case-study-poster.jpg)](https://isaiahbjork.github.io/ridgeline-wordpress/wp-content/uploads/case-study.mp4)

**Live (static export):** https://isaiahbjork.github.io/ridgeline-wordpress/

GitHub Pages can't run PHP, so the live link is a static export of the real install, and that export is what this branch's root holds. The WordPress source (theme, plugin, seed content and build scripts) is in [`source/`](source/). On the export, the booking form explains that nothing was sent; on the WordPress install it works normally.

## What's inside

- **The house as a price finder.** A drawn cutaway of an old Columbus foursquare (`inc/cutaway.php`) runs from the city main under the street to the upstairs tub. Pick a problem, or one of the numbered pins, and that run of pipe lights up with a flowing line while a perforated work-order ticket shows the likely cause, the flat price, time on site and what the plumber does. A burst pipe turns the ticket into an emergency ticket. On the Home Plan page the same drawing switches to a "check-up" state.
- **Local SEO town pages.** There are ten *Service Area* pages (Dublin, German Village, Bexley and more), each with arrival time, ZIPs, neighbourhoods, the map with that town lit, notes on the local housing stock, common calls and Plumber schema with `areaServed`.
- **Six service pages,** such as drain cleaning. Each is a *Service* post type with ACF fields and a block body the office edits. Price, time and trip charge sit up top, followed by signs it's this, how it's fixed, a drawn "evidence" figure (a sewer-camera frame, a worn anode, a P-trap), FAQ, and Service and FAQPage schema.
- **Ask a plumber.** The site carries the [Ridgeline website chat](https://github.com/isaiahbjork/ridgeline-chatbot), opened from the floating button or the Ask tab on phones.
- **About and booking.** A timeline, a crew wall, the guarantee set as a document, and a Contact Form 7 two-step scheduler with a day strip built in the browser, windows filtered by day, a ZIP check and a live summary.
- **The Home Plan.** An Elementor landing page selling a $179/yr WooCommerce product. The cutaway check-up ticks on in visit order as the page settles.
- **Conversion basics.** A "What's going wrong?" chip grid in the hero answers with the flat price, time and the next open window (computed from office hours in Columbus time). Phones get a fixed Call | Ask | Book bar, and the licence number is on every page.

## Screens

| Desktop | |
|---|---|
| ![Hero](.github/readme/screens/desktop-1.jpg) | ![Cutaway price finder](.github/readme/screens/desktop-2.jpg) |
| ![Drain cleaning page](.github/readme/screens/desktop-3.jpg) | ![Home Plan](.github/readme/screens/desktop-4.jpg) |

| Mobile | | | |
|---|---|---|---|
| ![Hero](.github/readme/screens/mobile-1.jpg) | ![Price finder](.github/readme/screens/mobile-2.jpg) | ![German Village page](.github/readme/screens/mobile-3.jpg) | ![Booking](.github/readme/screens/mobile-4.jpg) |

## Stack

WordPress with a custom block theme (`theme.json`, block templates, patterns and PHP includes), Elementor (free), WooCommerce, Yoast SEO, Contact Form 7 and Advanced Custom Fields, running on MariaDB in Docker. WP-CLI handles setup and seeding, and a Python crawler produces the static export.

## How it's built

- **A block theme, not a page-builder theme.** `source/theme/ridgeline` holds `theme.json` design tokens, block templates and patterns. PHP includes draw the cutaway, the evidence figures and the service-area map as inline SVG. Responsive photos come from `ridgeline_photo()` (AVIF and WebP with a small JPEG fallback).
- **Custom post types with ACF.** Services and Service Areas are post types with ACF fields, and the templates read those fields. The office edits prices, times and copy without touching layout.
- **Reproducible from zero.** `source/setup.sh` brings up WordPress and MariaDB in Docker, installs and activates the plugin stack, activates the theme and the `ridgeline-core` plugin, and seeds every page, post type entry, product, form, menu and the Elementor layout from `source/seed/`.
- **A faithful static export.** `source/tools/export_static.py` crawls every public page from the local install, downloads each asset it references, and rewrites URLs for the GitHub Pages path.
- **Type that doesn't jump.** Big Shoulders Display and IBM Plex are self-hosted and subset, with metric-matched fallbacks.
- **SEO.** Yoast SEO sets a title, description and focus keyphrase on every page and post, with Plumber, Service and FAQ schema.

## Performance

Lighthouse 12.8, mobile, on the live export (measured 2026-12-06, median of three runs):

| Performance | Accessibility | Best practices | SEO | LCP | TBT | CLS |
|---|---|---|---|---|---|---|
| 99 | 100 | 100 | 100 | 1.9 s | 20 ms | 0 |

## Run locally

```bash
cd source
./setup.sh      # WordPress + MariaDB in Docker on http://localhost:8088, plugins, theme, seeded content
./export.sh     # static copy in ./static from the running install
./wp-down.sh    # stop and remove the containers
```

`setup.sh` prints the local admin login. `source/deploy.sh` exports the site and publishes it to this branch, keeping the README and `source/`.

## Credits

The crew and job photos were generated in Google Flow and art-directed for the site; they are not photos of real people. The house, street and pipe photos are from Unsplash (Unsplash License). Big Shoulders Display and IBM Plex are SIL OFL. See [source/CREDITS.md](source/CREDITS.md).

Designed and built by [Isaiah Bjorklund](https://isaiahbjork.com).
