#!/bin/sh
set -e

# 1. Bind Nginx directly to Render's dynamic PORT (falls back to 8080 locally)
export PORT="${PORT:-8080}"
export NGINX_HTTP_PORT="${NGINX_HTTP_PORT:-$PORT}"

# 2. Clean accidental CR, leading/trailing spaces, or wrapping quotes in Render env values
clean_var() {
    printf '%s' "$1" | tr -d '\r' | sed -e 's/^[[:space:]]*//' -e 's/[[:space:]]*$//' -e 's/^"\(.*\)"$/\1/' -e "s/^'\(.*\)'$/\1/"
}

[ -n "${DB_CONNECTION:-}" ] && export DB_CONNECTION="$(clean_var "$DB_CONNECTION")"
[ -n "${DB_HOST:-}" ]       && export DB_HOST="$(clean_var "$DB_HOST")"
[ -n "${DB_PORT:-}" ]       && export DB_PORT="$(clean_var "$DB_PORT")"
[ -n "${DB_DATABASE:-}" ]   && export DB_DATABASE="$(clean_var "$DB_DATABASE")"
[ -n "${DB_USERNAME:-}" ]   && export DB_USERNAME="$(clean_var "$DB_USERNAME")"
[ -n "${DB_SSLMODE:-}" ]    && export DB_SSLMODE="$(clean_var "$DB_SSLMODE")"
[ -n "${DB_URL:-}" ]        && export DB_URL="$(clean_var "$DB_URL")"
[ -n "${DATABASE_URL:-}" ]  && export DATABASE_URL="$(clean_var "$DATABASE_URL")"
[ -n "${APP_URL:-}" ]       && export APP_URL="$(clean_var "$APP_URL")"
[ -n "${APP_KEY:-}" ]       && export APP_KEY="$(clean_var "$APP_KEY")"

# 3. Auto-normalize DB_CONNECTION typos or infer 'pgsql' from Supabase URL/host
case "${DB_CONNECTION:-}" in
    postgres|postgresql|pgsql|PGSQL|Postgres|PostgreSQL)
        export DB_CONNECTION="pgsql"
        ;;
    "")
        if [ -n "${DB_URL:-}${DATABASE_URL:-}" ]; then
            case "${DB_URL:-${DATABASE_URL:-}}" in
                postgres://*|postgresql://*)
                    export DB_CONNECTION="pgsql"
                    ;;
                mysql://*)
                    export DB_CONNECTION="mysql"
                    ;;
            esac
        elif [ -n "${DB_HOST:-}" ]; then
            case "${DB_HOST}" in
                *supabase.co*|*supabase.com*|*neon.tech*)
                    export DB_CONNECTION="pgsql"
                    ;;
            esac
        fi
        ;;
esac

if [ "${DB_CONNECTION:-}" = "pgsql" ] && [ -z "${DB_SSLMODE:-}" ]; then
    export DB_SSLMODE="require"
fi

# If explicit DB_HOST points to Supabase Pooler, unset conflicting DB_URL / DATABASE_URL
# (which in Laravel's config/database.php would silently override DB_HOST/DB_PORT/DB_USERNAME)
case "${DB_HOST:-}" in
    *pooler.supabase.com*)
        if [ -n "${DB_URL:-}${DATABASE_URL:-}" ]; then
            echo " [INFO] DB_HOST memakai Supabase Pooler (${DB_HOST}); mengabaikan DB_URL/DATABASE_URL agar tidak menimpa DB_HOST."
            unset DB_URL DATABASE_URL
        fi
        ;;
esac

# Limit PostgreSQL TCP connect timeout to 5s so unreachable hosts never stall Render port scan
export PGCONNECT_TIMEOUT="${PGCONNECT_TIMEOUT:-5}"

echo "===================================================================="
echo " [SIPINJAM Render] Booting container | PORT=${PORT} | NGINX_HTTP_PORT=${NGINX_HTTP_PORT}"
echo "===================================================================="

cd /var/www/html

# 4. Prevent fatal MissingAppKeyException if APP_KEY was forgotten in Render dashboard
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo " [WARN] APP_KEY belum diset di Render! Menggunakan APP_KEY sementara agar aplikasi tetap hidup."
fi

# 5. Clear stale cached config & create public/storage symlink
php artisan config:clear >/dev/null 2>&1 || true
php artisan storage:link --force >/dev/null 2>&1 || true

# 6. Fast DB check + migrations (non-blocking on failure so Nginx ALWAYS opens $PORT!)
if php /usr/local/bin/startup-check.php; then
    echo " [SIPINJAM Render] Menjalankan php artisan migrate --force ..."
    if php artisan migrate --force; then
        if [ "${DB_SEED_ON_BOOT:-false}" = "true" ]; then
            echo " [SIPINJAM Render] DB_SEED_ON_BOOT=true -> Menjalankan php artisan db:seed --force ..."
            php artisan db:seed --force || echo " [WARN] db:seed gagal, lanjut menjalankan server."
        fi
        php artisan config:cache || true
        php artisan route:cache || true
        php artisan view:cache || true
        echo " [SIPINJAM Render] Migrasi & optimasi cache selesai!"
    else
        echo " [ERROR] php artisan migrate --force gagal. Lihat detail error di atas."
    fi
else
    echo " [WARN] Database belum tersambung. Mengalihkan SESSION_DRIVER=file & CACHE_STORE=file sementara"
    echo "        agar Nginx langsung menyala di port ${NGINX_HTTP_PORT} (tidak gagal port scan di Render)."
    echo "        Perbaiki variabel DB_* di Render Dashboard sesuai [DIAGNOSA ENV] / [SIPINJAM DB ERROR] di atas."
    export SESSION_DRIVER="file"
    export CACHE_STORE="file"
    php artisan config:clear >/dev/null 2>&1 || true
fi

exec docker-php-serversideup-entrypoint "$@"
