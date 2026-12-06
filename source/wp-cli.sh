#!/usr/bin/env bash
# Run WP-CLI against the local install:  ./wp-cli.sh plugin list
cd "$(dirname "$0")"
docker run --rm -i --network rl-net --user 33:33 \
  -e WORDPRESS_DB_HOST=rl-db -e WORDPRESS_DB_USER=wp -e WORDPRESS_DB_PASSWORD=wp-local-only -e WORDPRESS_DB_NAME=wordpress \
  -v rl-wp:/var/www/html -v "$PWD/theme/ridgeline":/var/www/html/wp-content/themes/ridgeline \
  -v "$PWD":/work \
  wordpress:cli php -d memory_limit=1024M /usr/local/bin/wp "$@"
