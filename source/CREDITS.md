# Credits

## Photos
**Crew and job photos** (anything with a Ridgeline uniform, van or tool in shot) are **AI-generated with Google Flow (Nano Banana)**, art-directed for this site: one style
prompt (calm daylight, whitewashed old Columbus basements and brick streets, cobalt uniforms) reused across the set,
then edited in Flow to add the Ridgeline chest patch and van livery and to correct hardware details. They are not
photos of real people, jobs or vehicles. `tools/photos.py` crops, grades and
encodes them (AVIF + WebP + a small JPG fallback). The WooCommerce product images are square crops of the same set
(`tools/product_images.py`).

| File | Used for |
|---|---|
| hero-water-heater.jpg | Home hero (water heater install), Water Heater Flush product |
| van-german-village.jpg | "Three rules" crew photo (Jess) |
| street-van.jpg | Closing band, Service Areas intro |
| sink-trap.jpg | "What we fix", Drain Cleaning product |
| sewer-camera.jpg | Visit step 2, Services intro, Diagnostic Visit product |
| solder.jpg | Visit step 3, Pricing intro |
| front-door.jpg | Visit step 1 |
| kitchen-portrait.jpg | Visit step 4, About (Marcus), Home Plan product |
| shutoff.jpg | 24/7 emergency band, Emergency plumbing page |

The home hero is `van-german-village-dan.jpg`, a Flow (Nano Banana) edit of the Jess frame with Dan from the sewer-camera
photo in her place (same street, van, bag and light). Jess stays on the crew wall and the "three rules" photo.

The water-heater frame is cropped above the hands so the wrench on the gas control is out of shot. Crew-wall squares are crops of the same frames.

**House, street and pipe photos** (no people, so the uniformed cast stays one cast) are free **Unsplash** photos, graded with
the site's shared grade in `tools/photos.py`:

| File | Unsplash photo | Photographer | Used for |
|---|---|---|---|
| unsplash-copper-chase.jpg | https://unsplash.com/photos/c5aW5Xy-O7c | Kelsey Todd | Leak repair page |
| unsplash-stone-basement.jpg | https://unsplash.com/photos/lQX2GVA2q7I | MountainAsh | Bexley page |
| unsplash-brick-porch.jpg | https://unsplash.com/photos/JXCYPzTLUvQ | Roger Starnes Sr | German Village page |
| unsplash-italianate.jpg | https://unsplash.com/photos/TqBAS_FC-wY | Roger Starnes Sr | Upper Arlington page |
| unsplash-oneway-street.jpg | https://unsplash.com/photos/cVcrIObFnVA | collin williams (Columbus, OH) | Grandview Heights page |
| unsplash-woodruff.jpg | https://unsplash.com/photos/QoEDMhFp_zs | collin williams (Columbus, OH) | Clintonville page |
| unsplash-pipes-brick.jpg | https://unsplash.com/photos/Q4_krt-4Yr4 | Rob LaVeck | Worthington page |

## Original work
Logo mark, line icons, the drawn cutaway of an old Columbus house (`inc/cutaway.php`), the service-page evidence drawings
(`inc/evidence.php`), the service-area map (`inc/map.php`), the price finder and all layouts are original.
Service-page, town-page and review copy was written for this site (`seed/content/*.json`).

## Fonts (SIL Open Font License, self-hosted from the @fontsource packages)
- Big Shoulders Display (Patric King), IBM Plex Sans and IBM Plex Mono (IBM)

## Software (all free, from wordpress.org)
WordPress 7.1, Elementor (free), WooCommerce, Yoast SEO, Contact Form 7, Advanced Custom Fields.
