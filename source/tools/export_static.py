"""Export the local WordPress site to static files for GitHub Pages.

Crawls every public page from localhost:8088, downloads each asset it references
(CSS, JS, script modules from the import map, fonts, images, CSS url() refs),
then rewrites localhost URLs to the Pages URL.

    python3 tools/export_static.py OUT_DIR https://user.github.io/repo
"""
import collections, pathlib, re, shutil, sys, urllib.parse, urllib.request

SRC = "http://localhost:8088"
OUT = pathlib.Path(sys.argv[1]).resolve()
DEST = sys.argv[2].rstrip("/")
SEEDS = ["/", "/services/", "/pricing/", "/maintenance-plan/", "/about/", "/service-areas/", "/book/", "/shop/",
         "/product/home-plan/", "/product/water-heater-flush/", "/product/drain-cleaning/", "/product/diagnostic-visit/",
         "/product-category/maintenance-plans/", "/product-category/book-a-service/",
         "/wp-content/plugins/elementor/assets/images/placeholder.png"]
SKIP = re.compile(r"(wp-admin|wp-json|xmlrpc|wp-login|/feed/?$|/comments/|oembed|/cart/|/checkout/|/my-account/|"
                  r"/refund_returns/|/author/|/wp-sitemap|sitemap_index|/\?|/page/\d|/category/|/uncategorized|/rl_|/wp-content/uploads/wc-logs)")
URL_RE = re.compile(r"(?:https?:)?(?:\\?/){2}localhost:8088((?:\\?/[^\"'\s<>)\\,]*)*)")
CSS_URL_RE = re.compile(r"url\(\s*['\"]?([^'\")]+)['\"]?\s*\)")
TEXT = {".html", ".css", ".js", ".json", ".svg", ".xml", ".txt", ".mjs"}

if OUT.exists():
    shutil.rmtree(OUT)
OUT.mkdir(parents=True)
seen, queue, saved = set(), collections.deque(SEEDS), []


def local_path(path):
    path = urllib.parse.unquote(path.split("#")[0].split("?")[0])
    if path.endswith("/") or "." not in path.rsplit("/", 1)[-1]:
        return OUT / path.lstrip("/") / "index.html" if path.strip("/") else OUT / "index.html"
    return OUT / path.lstrip("/")


def enqueue(path):
    path = path.replace("\\/", "/").split("#")[0].split("?")[0]
    if not path or path in seen or SKIP.search(path):
        return
    queue.append(path)


while queue:
    path = queue.popleft()
    if path in seen:
        continue
    seen.add(path)
    try:
        with urllib.request.urlopen(SRC + path, timeout=60) as r:
            body, ctype = r.read(), r.headers.get("Content-Type", "")
    except Exception as e:
        print("skip", path, e)
        continue
    dest = local_path(path)
    dest.parent.mkdir(parents=True, exist_ok=True)
    dest.write_bytes(body)
    saved.append(dest)
    if dest.suffix in TEXT or "text" in ctype or "javascript" in ctype:
        text = body.decode("utf-8", "ignore")
        for m in URL_RE.finditer(text):
            enqueue(m.group(1) or "/")
        if dest.suffix == ".css":
            for ref in CSS_URL_RE.findall(text):
                if ref.startswith("data:") or ref.startswith("#"):
                    continue
                enqueue(urllib.parse.urlparse(urllib.parse.urljoin(SRC + path, ref)).path)
        if dest.suffix in (".js", ".mjs"):  # relative ES module imports
            for ref in re.findall(r"""(?:import|from)\s*\(?\s*["'](\.{1,2}/[^"']+)["']""", text):
                enqueue(urllib.parse.urlparse(urllib.parse.urljoin(SRC + path, ref)).path)

# 404 page
try:
    urllib.request.urlopen(SRC + "/this-page-does-not-exist/")
except urllib.error.HTTPError as e:
    (OUT / "404.html").write_bytes(e.read())
    saved.append(OUT / "404.html")

dest_esc = DEST.replace("/", "\\/")
for f in saved:
    if f.suffix in TEXT and f.exists():
        t = f.read_text("utf-8", "ignore")
        t = t.replace("http:\\/\\/localhost:8088", dest_esc).replace("http://localhost:8088", DEST)
        t = t.replace("//localhost:8088", DEST.split(":", 1)[1]).replace("localhost:8088", DEST.split("//", 1)[1])
        # Elementor can print its post CSS before the doctype (quirks mode): move it into <head>.
        if f.suffix == ".html":
            i = t.find("<!DOCTYPE html>")
            if i > 0 and t[:i].lstrip().startswith("<style") and "</head>" in t:
                pre, t = t[:i], t[i:]
                t = t.replace("</head>", pre.strip() + "\n</head>", 1)
        f.write_text(t, "utf-8")
(OUT / ".nojekyll").write_text("")
print(f"saved {len(saved)} files")
