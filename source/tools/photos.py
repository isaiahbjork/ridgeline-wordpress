"""Crop, grade and encode the site photos into the theme.

    python3 tools/photos.py

Reads photos-incoming/*.jpg (Flow and Unsplash sources, see CREDITS.md), writes
theme/ridgeline/assets/img/photos/<slot>-<width>.avif|webp plus one small JPG
fallback per slot, and theme/ridgeline/inc/photos.json (slot -> sizes, ratio)
for ridgeline_photo() in functions.php.
"""
import json, pathlib
from PIL import Image, ImageEnhance

ROOT = pathlib.Path(__file__).resolve().parent.parent
SRC = ROOT / "photos-incoming"
OUT = ROOT / "theme/ridgeline/assets/img/photos"
OUT.mkdir(parents=True, exist_ok=True)

# slot: (source file, aspect w/h, focal x 0-1, focal y 0-1, widths)
SLOTS = {
    # Home hero (round 4): Dan at the open van door on a brick German Village sidewalk (Flow edit of the Jess frame).
    "hero":        ("van-german-village-dan.jpg", 4 / 5, 0.5, 0.5, [640, 960, 1280]),
    "hero-phone":  ("van-german-village-dan.jpg", 4 / 3, 0.5, 0.5, [480, 800, 1170]),
    "van":         ("van-german-village-retouched.jpg", 4 / 5, 0.5, 0.5, [480, 800]),
    # The water-heater frame, cropped above the hands: Luis, the shoulder patch, the tank and the basement window.
    # (The full frame has a pipe wrench on the gas control valve, which no plumber would do; it never ships.)
    "heater":      ("hero-water-heater.jpg", 1, 0.0, 0.0, [480, 800], (1680, 0, 2510, 830)),
    "heater-wide": ("hero-water-heater.jpg", 4 / 3, 0.0, 0.0, [640, 1000], (1500, 30, 2607, 860)),
    "sink":        ("sink-trap.jpg", 4 / 5, 0.5, 0.5, [480, 800]),
    "camera":      ("sewer-camera.jpg", 4 / 5, 0.5, 0.5, [480, 800, 1100]),
    "solder":      ("solder.jpg", 4 / 5, 0.5, 0.5, [480, 800]),
    "shutoff":     ("shutoff.jpg", 4 / 5, 0.5, 0.5, [480, 800, 1100]),
    "kitchen":     ("kitchen-portrait.jpg", 4 / 5, 0.5, 0.4, [480, 800]),
    "door":        ("front-door.jpg", 4 / 5, 0.5, 0.5, [480, 800]),
    "street":      ("street-van.jpg", 3 / 2, 0.5, 0.5, [800, 1400]),
    "street-wide": ("street-van.jpg", 4 / 3, 0.55, 0.5, [640, 1000]),
    # Crew wall crops (one name per face, site-wide).
    "crew-marcus": ("kitchen-portrait.jpg", 1, 0.5, 0.3, [400, 640]),
    "crew-jess":   ("van-german-village-retouched.jpg", 1, 0.52, 0.42, [400, 640]),
    "crew-dan":    ("sewer-camera.jpg", 1, 0.55, 0.36, [400, 640]),
    "crew-luis":   ("hero-water-heater.jpg", 1, 0.0, 0.0, [400, 640], (1800, 80, 2560, 840)),
    # Unsplash: objects and places only, so the uniformed cast stays one cast (see CREDITS.md).
    "copper":      ("unsplash-copper-chase.jpg", 4 / 5, 0.5, 0.5, [480, 800]),
    "basement":    ("unsplash-stone-basement.jpg", 4 / 3, 0.5, 0.5, [640, 1000]),
    "porch":       ("unsplash-brick-porch.jpg", 4 / 3, 0.5, 0.55, [640, 1000]),
    "italianate":  ("unsplash-italianate.jpg", 4 / 3, 0.5, 0.5, [640, 1000]),
    "oneway":      ("unsplash-oneway-street.jpg", 4 / 3, 0.62, 0.5, [640, 1000]),
    "woodruff":    ("unsplash-woodruff.jpg", 4 / 3, 0.45, 0.5, [640, 1000]),
    "pipes":       ("unsplash-pipes-brick.jpg", 4 / 5, 0.5, 0.5, [480, 800]),
    # Fix loop 1: more places and fixtures, so no photo carries more than two pages.
    "bathroom":    ("unsplash-bathroom.jpg", 4 / 5, 0.5, 0.62, [480, 800]),
    "oldheater":   ("unsplash-old-heater.jpg", 4 / 5, 0.5, 0.55, [480, 800]),
    "suburban":    ("unsplash-suburban.jpg", 4 / 3, 0.5, 0.5, [640, 1000]),
    "bungalow":    ("unsplash-bungalow.jpg", 4 / 3, 0.5, 0.55, [640, 1000]),
    "federal":     ("unsplash-federal.jpg", 4 / 3, 0.5, 0.5, [640, 1000]),
    "victorian":   ("unsplash-victorian.jpg", 4 / 3, 0.5, 0.55, [640, 1000]),
    "faucet":      ("unsplash-faucet.jpg", 4 / 3, 0.45, 0.5, [640, 1000]),
}


def grade(im):
    """One shared grade so Flow and Unsplash frames read as one shoot."""
    im = ImageEnhance.Color(im).enhance(0.9)
    im = ImageEnhance.Contrast(im).enhance(0.97)
    r, g, b = im.split()
    r = r.point(lambda v: min(255, int(v * 1.015 + 2)))
    b = b.point(lambda v: int(v * 0.985))
    return Image.merge("RGB", (r, g, b))


def crop(im, ratio, fx, fy):
    w, h = im.size
    if w / h > ratio:
        nw = int(h * ratio)
        x = int(min(max(fx * w - nw / 2, 0), w - nw))
        return im.crop((x, 0, x + nw, h))
    nh = int(w / ratio)
    y = int(min(max(fy * h - nh / 2, 0), h - nh))
    return im.crop((0, y, w, y + nh))


manifest = {}
for slot, (src, ratio, fx, fy, widths, *box) in SLOTS.items():
    p = SRC / src
    if not p.exists():
        print("missing", src)
        continue
    im = Image.open(p).convert("RGB")
    if box:
        im = im.crop(box[0])
    im = grade(crop(im, ratio, fx if not box else 0.5, fy if not box else 0.5))
    made = []
    for w in widths:
        if w > im.width:
            w = im.width
        h = round(w / ratio)
        r = im.resize((w, h), Image.LANCZOS)
        r.save(OUT / f"{slot}-{w}.avif", quality=38 if "street" in slot else 52, speed=4)
        r.save(OUT / f"{slot}-{w}.webp", quality=74, method=6)
        made.append(w)
    small = min(made)
    im.resize((small, round(small / ratio)), Image.LANCZOS).save(OUT / f"{slot}-{small}.jpg", quality=72, optimize=True, progressive=True)
    manifest[slot] = {"w": made, "ratio": round(ratio, 4)}
    print(slot, made, sum((OUT / f"{slot}-{w}.avif").stat().st_size for w in made) // 1024, "KB avif")

(ROOT / "theme/ridgeline/inc/photos.json").write_text(json.dumps(manifest, indent=1))
