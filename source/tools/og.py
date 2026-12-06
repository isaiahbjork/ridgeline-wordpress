"""Social preview image (1200x630): the home hero as a card. Brand row, the H1 and the 24/7 line on paper, Dan and
the van on the right. Writes theme/ridgeline/assets/img/og-home.jpg (and og.jpg, the older URL). Needs Pillow and Playwright (Chromium).
Usage: python3 tools/og.py"""
import os, pathlib, shutil, tempfile
from PIL import Image
from playwright.sync_api import sync_playwright

ROOT = pathlib.Path(__file__).resolve().parent.parent
ASSETS = ROOT / "theme/ridgeline/assets"
MASTER = ROOT / "photos-incoming/van-german-village-dan.jpg"   # the home hero master (1856x2304)
OUT = ASSETS / "img/og-home.jpg"

tmp = pathlib.Path(tempfile.mkdtemp())
Image.open(MASTER).convert("RGB").crop((330, 470, 1830, 1985)).resize((1248, 1260), Image.LANCZOS).save(tmp / "photo.jpg", quality=92)
F = ASSETS / "fonts"
html = f"""<!doctype html><html><head><meta charset="utf-8"><style>
@font-face {{ font-family: BS; src: url({(F / 'big-shoulders-800.woff2').as_uri()}); font-weight: 800; }}
@font-face {{ font-family: PlexS; src: url({(F / 'plex-sans-r3.woff2').as_uri()}); }}
@font-face {{ font-family: PlexM; src: url({(F / 'plex-mono.woff2').as_uri()}); }}
* {{ box-sizing: border-box; margin: 0; }}
html, body {{ width: 1200px; height: 630px; overflow: hidden; background: #F7F5F0; color: #121417; }}
.wrap {{ display: grid; grid-template-columns: 576px 624px; height: 630px; }}
.copy {{ padding: 48px 48px 40px 60px; display: flex; flex-direction: column; justify-content: space-between; }}
.brand {{ display: flex; align-items: center; gap: 14px; }}
.brand svg {{ width: 52px; height: auto; color: #1F3FBF; }}
.name {{ font: 800 36px/1 BS; text-transform: uppercase; letter-spacing: .01em; }}
.sub {{ font: 13px/1 PlexM; letter-spacing: .12em; text-transform: uppercase; color: #5A5F66; margin-top: 6px; }}
h1 {{ font: 800 80px/.9 BS; text-transform: uppercase; letter-spacing: -.005em; text-wrap: balance; }}
p {{ font: 20px/1.4 PlexS; color: #2a2e33; max-width: 30ch; margin-top: 22px; }}
.strip {{ display: flex; align-items: center; gap: 12px; font: 15px/1 PlexM; letter-spacing: .06em; text-transform: uppercase; border-top: 1.5px solid #D9D5CC; padding-top: 18px; }}
.dot {{ width: 10px; height: 10px; background: #FFC82E; box-shadow: 0 0 0 3px rgba(255,200,46,.3); }}
.tel {{ color: #1F3FBF; font-weight: 600; }}
.photo {{ background: url(photo.jpg) center / cover no-repeat; }}
</style></head><body><div class="wrap"><div class="copy">
<div class="brand"><svg viewBox="0 0 40 26" aria-hidden="true"><path d="M2 23h7l8-15 6 9 5-7 10 13" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linejoin="miter" stroke-linecap="square"/><g fill="#FFC82E"><rect x="15.2" y="5.6" width="4" height="4"/><rect x="26.2" y="7.8" width="4" height="4"/></g></svg>
<div><div class="name">Ridgeline</div><div class="sub">Plumbing &amp; Drain</div></div></div>
<div><h1>Plumbing for old Columbus houses</h1><p>Clay laterals, cast-iron stacks, the shut&#8209;off nobody can find. A flat price before any work starts.</p></div>
<div class="strip"><span class="dot"></span>A plumber answers 24/7 <span style="color:#5A5F66">/</span> <span class="tel">(614) 555-0142</span></div>
</div><div class="photo"></div></div></body></html>"""
(tmp / "og.html").write_text(html)
with sync_playwright() as p:
    b = p.chromium.launch()
    pg = b.new_page(viewport={"width": 1200, "height": 630}, device_scale_factor=1)
    pg.goto((tmp / "og.html").as_uri()); pg.evaluate("document.fonts.ready"); pg.wait_for_timeout(400)
    pg.screenshot(path=str(tmp / "og.png")); b.close()
Image.open(tmp / "og.png").convert("RGB").save(OUT, quality=88, optimize=True, progressive=True)
shutil.copy(OUT, ASSETS / "img/og.jpg")
shutil.rmtree(tmp)
print(OUT, os.path.getsize(OUT), "bytes")
