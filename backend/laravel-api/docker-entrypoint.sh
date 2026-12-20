#!/usr/bin/env bash
set -e

cd /var/www/html

# Create .env from .env.example if not present
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Persist platform Google OAuth environment variables into .env so php artisan serve receives them
for VAR in GOOGLE_CLIENT_ID GOOGLE_CLIENT_SECRET GOOGLE_REDIRECT_URI; do
    VAL="${!VAR}"
    if [ -n "$VAL" ]; then
        grep -v "^${VAR}=" .env > .env.tmp && mv .env.tmp .env || true
        echo "${VAR}=${VAL}" >> .env
    fi
done

# Generate APP_KEY if not provided via environment variable
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Ensure SQLite database file exists when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
fi

# Ensure storage directories and default posters exist
mkdir -p storage/app/public/movies storage/app/public/avatars storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
# Copy committed posters into storage/app/public/movies
if [ -d public/seed-posters ]; then
    cp -f public/seed-posters/* storage/app/public/movies/ 2>/dev/null || true
fi

# Link public/storage -> storage/app/public
php artisan storage:link --force || true

# Run migrations
php artisan migrate --force

# Seed initial accounts if users table is empty, and always sync latest seeded movies
USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();")
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
else
    php artisan db:seed --class=MovieSeeder --force
fi

php artisan config:clear || true

# Start Laravel server on platform PORT (default 8000)
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
