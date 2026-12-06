#!/usr/bin/env bash
# Start a local WordPress (MariaDB + Apache/PHP) with the Ridgeline theme mounted live.
set -euo pipefail
cd "$(dirname "$0")"
THEME="$PWD/theme/ridgeline"
docker network create rl-net >/dev/null 2>&1 || true
docker volume create rl-wp >/dev/null
docker run -d --name rl-db --network rl-net \
  -e MARIADB_DATABASE=wordpress -e MARIADB_USER=wp -e MARIADB_PASSWORD=wp-local-only -e MARIADB_ROOT_PASSWORD=root-local-only \
  mariadb:11 >/dev/null
docker run -d --name rl-wp --network rl-net -p 8088:80 \
  -e WORDPRESS_DB_HOST=rl-db -e WORDPRESS_DB_USER=wp -e WORDPRESS_DB_PASSWORD=wp-local-only -e WORDPRESS_DB_NAME=wordpress \
  -v rl-wp:/var/www/html -v "$THEME":/var/www/html/wp-content/themes/ridgeline \
  wordpress:latest >/dev/null
echo "WordPress starting on http://localhost:8088"
