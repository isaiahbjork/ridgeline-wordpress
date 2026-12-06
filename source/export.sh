#!/usr/bin/env bash
# Build the static copy in ./static from the running local WordPress.
set -euo pipefail
cd "$(dirname "$0")"
DEST="${1:-https://isaiahbjork.github.io/ridgeline-wordpress}"
[ -d static/.git ] && mv static/.git /tmp/rl-static-git
python3 tools/export_static.py static "$DEST"
[ -d /tmp/rl-static-git ] && mv /tmp/rl-static-git static/.git
# Elementor loads small JS chunks on demand; ship the minified ones.
mkdir -p static/wp-content/plugins/elementor/assets/js/chunks
docker exec rl-wp sh -c 'cd /var/www/html/wp-content/plugins/elementor/assets/js/chunks && tar cf - *.min.js' | tar xf - -C static/wp-content/plugins/elementor/assets/js/chunks
# Read-only API responses the front end fetches (captured from the real install).
CF7=$(./wp-cli.sh post list --post_type=wpcf7_contact_form --title="Book a visit" --field=ID 2>/dev/null | tail -1)
mkdir -p "static/wp-json/contact-form-7/v1/contact-forms/$CF7/feedback" static/wp-json/wc/store/v1
curl -s "http://localhost:8088/wp-json/contact-form-7/v1/contact-forms/$CF7/feedback/schema" > "static/wp-json/contact-form-7/v1/contact-forms/$CF7/feedback/schema"
curl -s "http://localhost:8088/wp-json/wc/store/v1/cart" > static/wp-json/wc/store/v1/cart
du -sh static
