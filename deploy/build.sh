#!/bin/bash
# Paket rilis untuk cPanel tanpa Node/SSH: kode dari commit HEAD + aset Vite + vendor produksi.
# Hasil: build/impresia-<commit>.zip
set -euo pipefail
REPO="$(cd "$(dirname "$0")/.." && pwd)"; cd "$REPO"
REV=$(git rev-parse --short HEAD)
OUT="$REPO/build"; STAGE="$OUT/stage"; rm -rf "$STAGE"; mkdir -p "$STAGE"

# Hanya berkas yang ter-commit (git archive), tanpa tes/dokumen/CI.
git archive HEAD | tar -x -C "$STAGE"
rm -rf "$STAGE"/{tests,docs,.github,deploy,phpunit.xml,.editorconfig,.gitattributes,CLAUDE.md,AGENTS.md}

# Aset front-end dibangun di sini karena hosting tidak punya Node.
export PATH="$HOME/.local/bin:$PATH"
(cd "$REPO" && npm ci --no-audit --no-fund --silent && npm run build --silent >/dev/null)
cp -a "$REPO/public/build" "$STAGE/public/build"

# Vendor produksi; skrip composer juga menyalin aset Filament ke public/{css,js,fonts}/filament.
docker run --rm -i -e HOME=/tmp -e COMPOSER_CACHE_DIR=/tmp/cc -v "$STAGE:/app" -w /app --entrypoint "" web-app:latest \
  sh -c 'composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction --no-progress -q && rm -f bootstrap/cache/*.php && chmod -R a+rX /app'
echo "$REV" > "$STAGE/REVISION"
rm -f "$OUT"/impresia-*.zip
(cd "$STAGE" && zip -qr "$OUT/impresia-$REV.zip" . -x '*.DS_Store')
rm -rf "$STAGE"
ls -lh "$OUT/impresia-$REV.zip" | awk '{print $5, $9}'
