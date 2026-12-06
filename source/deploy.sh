#!/usr/bin/env bash
# Export the running local WordPress to ./static and publish it to the main branch of
# isaiahbjork/ridgeline-wordpress (GitHub Pages serves main /) as a normal commit, no force-push.
# The README, source/, .github/ and the README's case-study video (wp-content/uploads/case-study.mp4) on main are kept:
# only the exported site files are replaced.
set -euo pipefail
cd "$(dirname "$0")"
ROOT=$(pwd)
REPO="${REPO:-isaiahbjork/ridgeline-wordpress}"
./export.sh "https://isaiahbjork.github.io/${REPO#*/}"
TMP=$(mktemp -d)
git clone -q --depth 1 "https://github.com/${REPO}.git" "$TMP"
rsync -a --delete --exclude .git --exclude .DS_Store \
  --filter='P README.md' --filter='P source/' --filter='P .github/' --filter='P .gitignore' \
  --filter='P wp-content/uploads/case-study.mp4' \
  "$ROOT/static/" "$TMP/"
touch "$TMP/.nojekyll"
cd "$TMP" && git add -A
if git diff --cached --quiet; then echo "main already up to date"; else git commit -q -m "Publish the static export" && git push -q origin main; fi
cd "$ROOT" && rm -rf "$TMP"
echo "https://isaiahbjork.github.io/${REPO#*/}/"
