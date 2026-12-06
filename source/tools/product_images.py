"""WooCommerce product images: square crops of the site's own photos (photos-incoming/).

    python3 tools/product_images.py   -> seed/products/<slug>.jpg (1000x1000)
"""
import pathlib
from PIL import Image, ImageEnhance

ROOT = pathlib.Path(__file__).resolve().parent.parent
SRC, OUT = ROOT / "photos-incoming", ROOT / "seed/products"
OUT.mkdir(parents=True, exist_ok=True)
ITEMS = {  # slug: (source, focal x, focal y)
    "home-plan": ("kitchen-portrait.jpg", .5, .35),
    "water-heater-flush": ("hero-water-heater.jpg", .76, .5),
    "drain-cleaning": ("sink-trap.jpg", .5, .45),
    "diagnostic-visit": ("sewer-camera.jpg", .5, .5),
}
for slug, (src, fx, fy) in ITEMS.items():
    im = Image.open(SRC / src).convert("RGB")
    w, h = im.size
    s = min(w, h)
    x = int(min(max(fx * w - s / 2, 0), w - s)); y = int(min(max(fy * h - s / 2, 0), h - s))
    im = ImageEnhance.Color(im.crop((x, y, x + s, y + s))).enhance(.9).resize((1000, 1000), Image.LANCZOS)
    im.save(OUT / f"{slug}.jpg", quality=80, optimize=True, progressive=True)
    print(slug)
