#!/usr/bin/env bash
# Builds a static copy of the PHP site into dist/.
#
# 1. Starts a temporary PHP server.
# 2. Renders every top-level src/*.php page to dist/<page>.html.
# 3. Rewrites links from .php to .html.
# 4. Copies all static assets (CSS, JS, images, fonts, sounds) from src/.
set -euo pipefail

cd "$(dirname "$0")/.."

PORT="${PORT:-8765}"
SRC="src"
OUT="dist"

php -S "localhost:$PORT" -t "$SRC" > /dev/null 2>&1 &
PHP_PID=$!
trap 'kill $PHP_PID 2>/dev/null || true' EXIT

for i in $(seq 1 30); do
    curl -sf "http://localhost:$PORT/" > /dev/null && break
    if [ "$i" -eq 30 ]; then
        echo "PHP server failed to start" >&2
        exit 1
    fi
    sleep 0.5
done

rm -rf "$OUT"
mkdir -p "$OUT"

# Render every page
for page in "$SRC"/*.php; do
    name="$(basename "$page" .php)"
    curl -sf "http://localhost:$PORT/$name.php" -o "$OUT/$name.html"
    echo "Rendered $name.html"
done

# Rewrite internal page links (href="x.php", "x.php#", JS strings) to .html
sed -i -e 's/\.php"/.html"/g' -e 's/\.php#/.html#/g' "$OUT"/*.html

# Copy static assets
rsync -a \
    --exclude='*.php' \
    --exclude='*.psd' \
    --exclude='Includes/' \
    --exclude='Photoshop Files/' \
    "$SRC/" "$OUT/"

# Sanity checks
test -f "$OUT/index.html"
test -f "$OUT/Sketches/WelcomeScreen/BERNHC.TTF"
if grep -l '\.php"' "$OUT"/*.html; then
    echo "Unrewritten .php links found in the files above" >&2
    exit 1
fi

echo "Build complete: $OUT/"
