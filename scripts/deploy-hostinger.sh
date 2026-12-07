#!/usr/bin/env bash
#
# Build + paket deploy untuk Hostinger (shared / cloud hosting, hPanel).
#
# Jalankan di komputer lokal. Hasilnya:
#   dist/deploy-YYYYmmdd-HHMM.tar.gz
#   dist/deploy-latest.tar.gz
#
# Struktur domain Hostinger:
#   ~/domains/<domain>/public_html/   <- document root (tidak bisa diubah)
#
# Isi arsip (ekstrak di ~/domains/<domain>/):
#   laravel/        -> kode aplikasi (di luar document root)
#   public_html/    -> hanya isi public/ (index.php, assets, .htaccess)
#
# public/index.php diarahkan ke ../laravel/bootstrap/app.php sehingga kode
# (termasuk .env) tidak pernah berada di dalam document root.
#
# Pemakaian:
#   bash scripts/deploy-hostinger.sh
#
# Prasyarat: php >= 8.3, composer, node >= 20, npm, tar, rsync.

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

STAMP="$(date +%Y%m%d-%H%M)"
STAGE_DIR="$ROOT_DIR/build/deploy-$STAMP"
APP_DIR="$STAGE_DIR/laravel"
WEB_DIR="$STAGE_DIR/public_html"
DIST_DIR="$ROOT_DIR/dist"

echo "==> Membersihkan stage sebelumnya"
rm -rf "$ROOT_DIR/build/deploy-"* "$STAGE_DIR"
mkdir -p "$APP_DIR" "$WEB_DIR" "$DIST_DIR"

echo "==> Install dependency produksi (tanpa dev, tanpa script)"
composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

echo "==> Build asset frontend"
npm ci --no-audit --no-fund
npm run build

echo "==> Menyalin aplikasi ke laravel/"
rsync -a \
    --exclude '.git' \
    --exclude '.env' \
    --exclude '.env.*' \
    --exclude '.DS_Store' \
    --exclude 'node_modules' \
    --exclude 'frontend' \
    --exclude 'Pertemuan*' \
    --exclude '/build' \
    --exclude '/dist' \
    --exclude 'scripts' \
    --exclude 'public/index.php' \
    --exclude 'storage/app/public/*' \
    --exclude 'storage/framework/cache/data/*' \
    --exclude 'storage/framework/sessions/*' \
    --exclude 'storage/framework/views/*' \
    --exclude 'storage/logs/*' \
    --exclude 'tests' \
    --exclude 'phpunit.xml' \
    --exclude '.phpunit.result.cache' \
    --exclude '.editorconfig' \
    --exclude '.dockerignore' \
    --exclude 'Dockerfile.vercel' \
    --exclude 'vercel.json' \
    "$ROOT_DIR/" "$APP_DIR/"

echo "==> Menyiapkan folder runtime"
mkdir -p \
    "$APP_DIR/storage/app/private" \
    "$APP_DIR/storage/app/public" \
    "$APP_DIR/storage/framework/cache/data" \
    "$APP_DIR/storage/framework/sessions" \
    "$APP_DIR/storage/framework/views" \
    "$APP_DIR/storage/logs" \
    "$APP_DIR/bootstrap/cache"
for dir in storage/app/private storage/app/public storage/framework/cache/data \
           storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; do
    mkdir -p "$APP_DIR/$dir"
    touch "$APP_DIR/$dir/.gitkeep"
done
touch "$APP_DIR/storage/logs/laravel.log"

echo "==> Menyalin document root ke public_html/"
# Salin isi public/ ke root paket (A, bukan public/)
rsync -a "$APP_DIR/public/" "$WEB_DIR/"
# public/ tidak perlu ikut ter-upload
rm -rf "$APP_DIR/public"
# index.php versi Hostinger menunjuk ke ../laravel
cp "$ROOT_DIR/scripts/hostinger/public-index.php" "$WEB_DIR/index.php"

echo "==> Menambahkan panduan di paket"
cp "$ROOT_DIR/DEPLOY_HOSTINGER.md" "$STAGE_DIR/DEPLOY_HOSTINGER.md"
cp "$ROOT_DIR/.env.production.example" "$STAGE_DIR/.env.production.example"

# .env produksi siap pakai (tidak di-commit, hanya masuk arsip deploy)
if [ -f "$ROOT_DIR/.env.hostinger" ]; then
    cp "$ROOT_DIR/.env.hostinger" "$STAGE_DIR/env.hostinger"
    echo "    env.hostinger disertakan -> rename menjadi .env di server"
fi

echo "==> Membuat arsip"
ARCHIVE="$DIST_DIR/deploy-$STAMP.tar.gz"
tar -czf "$ARCHIVE" -C "$STAGE_DIR" .
cp "$ARCHIVE" "$DIST_DIR/deploy-latest.tar.gz"

rm -rf "$STAGE_DIR"

echo
echo "Selesai:"
echo "  $ARCHIVE"
echo "  $DIST_DIR/deploy-latest.tar.gz"
echo
echo "Langkah selanjutnya: lihat DEPLOY_HOSTINGER.md"
