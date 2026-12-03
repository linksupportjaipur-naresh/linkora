#!/usr/bin/env bash
# Builds an upload-ready package for shared hosting (no SSH needed on the server).
#
#   bash deploy/build-package.sh                → cPanel / Hostinger (app outside public_html)
#   bash deploy/build-package.sh infinityfree   → InfinityFree (everything inside htdocs)
#
# Default output (in dist/):
#   linkora-app.zip       → extract into /home/<user>/linkora       (the app, with vendor/ installed)
#   linkora-public.zip    → extract into /home/<user>/public_html   (the website files)
#
# infinityfree output (in dist/infinityfree/):
#   htdocs/               → upload the CONTENTS of this folder into htdocs with FileZilla
#   linkora-htdocs.zip    → the same files zipped (handy as a backup; InfinityFree can't unzip on the server)
#
# Takes the files in this folder that git would track (so .env, vendor, uploads and logs are
# never included) and installs production dependencies.
set -euo pipefail

MODE="${1:-default}"
case "$MODE" in default|infinityfree) ;; *) echo "Unknown mode: $MODE (use: infinityfree)"; exit 1 ;; esac

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/dist"
WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

echo "→ Copying project files (respects .gitignore: no .env, vendor, uploads, logs)…"
mkdir -p "$WORK/app" "$WORK/public_html"
( cd "$ROOT" && git ls-files -co --exclude-standard | while IFS= read -r f; do
    [ -f "$f" ] || continue                       # skip files deleted locally
    mkdir -p "$WORK/app/$(dirname "$f")" && cp -p "$f" "$WORK/app/$f"
  done )
rm -f "$WORK/app/.env"                             # belt and braces: never ship a local .env

echo "→ Installing production dependencies (composer --no-dev)…"
( cd "$WORK/app" && composer install --no-dev --optimize-autoloader --no-interaction --quiet )

rm -rf "$WORK/app/tests" "$WORK/app/dist" "$WORK/app/.phpunit.result.cache"
rm -rf "$WORK/app/public/storage"                  # photos are served by the app's /storage route instead

# empty runtime folders the app expects
for d in storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; do
  mkdir -p "$WORK/app/$d"
done

mkdir -p "$OUT"

if [ "$MODE" = "infinityfree" ]; then
  echo "→ Preparing htdocs layout for InfinityFree…"
  # Root .htaccess sends every request into public/, so nothing else is reachable from a browser
  cp "$ROOT/deploy/infinityfree/.htaccess" "$WORK/app/.htaccess"
  # Never print PHP notices into pages on a shared host (Laravel still logs errors)
  php -r '$f=$argv[1]; $s=file_get_contents($f); if (strpos($s, "display_errors") === false) { $s=preg_replace("/^<\?php\s*/", "<?php\n\n// Shared hosting: keep PHP notices out of pages (Laravel logs errors to storage/logs).\n@ini_set(\x27display_errors\x27, \x270\x27);\n\n", $s, 1); file_put_contents($f, $s); }' "$WORK/app/public/index.php"

  rm -rf "$OUT/infinityfree"
  mkdir -p "$OUT/infinityfree"
  cp -R "$WORK/app" "$OUT/infinityfree/htdocs"
  php "$ROOT/deploy/zip-dir.php" "$OUT/infinityfree/htdocs" "$OUT/infinityfree/linkora-htdocs.zip"

  files=$(find "$OUT/infinityfree/htdocs" | wc -l)
  echo "✓ Done: $OUT/infinityfree/htdocs  ($files files and folders — upload its contents into htdocs)"
  ls -lh "$OUT/infinityfree/linkora-htdocs.zip"
  exit 0
fi

echo "→ Splitting public/ into public_html/…"
cp -R "$WORK/app/public/." "$WORK/public_html/"
cp "$WORK/app/deploy/shared-hosting/index.php" "$WORK/public_html/index.php"

echo "→ Zipping…"
rm -f "$OUT/linkora-app.zip" "$OUT/linkora-public.zip"
# PHP's ZipArchive writes "/" paths on every OS (PowerShell's zip uses "\", which breaks on Linux servers)
php "$ROOT/deploy/zip-dir.php" "$WORK/app" "$OUT/linkora-app.zip"
php "$ROOT/deploy/zip-dir.php" "$WORK/public_html" "$OUT/linkora-public.zip"

echo "✓ Done:"
ls -lh "$OUT"/*.zip
