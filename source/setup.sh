#!/usr/bin/env bash
# One-shot local build: WordPress + MariaDB in Docker, plugin stack, theme, seeded content.
# Local-only admin login: user "ridgeline", password from WP_ADMIN_PASSWORD (a random one is generated and printed if unset)
set -euo pipefail
cd "$(dirname "$0")"
ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-$(openssl rand -hex 12)}"
./wp-up.sh
until curl -s -o /dev/null http://localhost:8088/wp-admin/install.php; do sleep 3; done; sleep 8
./wp-cli.sh core install --url=http://localhost:8088 --title="Ridgeline Plumbing & Drain" \
  --admin_user=ridgeline --admin_password="$ADMIN_PASSWORD" --admin_email=admin@ridgeline.test --skip-email
./wp-cli.sh rewrite structure '/%postname%/'
./wp-cli.sh theme activate ridgeline
./wp-cli.sh plugin install elementor woocommerce wordpress-seo contact-form-7 advanced-custom-fields
for p in elementor woocommerce wordpress-seo contact-form-7 advanced-custom-fields; do ./wp-cli.sh plugin activate "$p" || true; done
./wp-cli.sh plugin delete akismet hello || true
docker cp plugins/ridgeline-core rl-wp:/var/www/html/wp-content/plugins/
docker exec rl-wp chown -R www-data:www-data /var/www/html/wp-content/plugins/ridgeline-core
./wp-cli.sh plugin activate ridgeline-core
./wp-cli.sh option update woocommerce_hooked_blocks_version no
./wp-cli.sh eval-file /work/seed/seed.php
# Round 3: service and town pages, reviews, page bodies, the two-step booking form, the Elementor Home Plan.
for f in content pages book-page cf7 legal shop-meta og elementor; do ./wp-cli.sh eval-file "/work/seed/r3/$f.php"; done
./wp-cli.sh rewrite flush
./wp-cli.sh post delete "$(./wp-cli.sh post list --post_type=wpcf7_contact_form --title='Contact form 1' --field=ID)" --force || true
echo "Ready: http://localhost:8088  (admin: http://localhost:8088/wp-admin, user ridgeline, password $ADMIN_PASSWORD)"
