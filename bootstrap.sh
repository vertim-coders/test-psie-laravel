#!/usr/bin/env bash
set -euo pipefail

echo "==> Installing Sanctum (compatible with your Laravel)"
composer require laravel/sanctum -W

echo "==> Publishing Sanctum (ok if already published)"
php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider" --force || true

echo "==> Ensuring SQLite quick start (you can switch to MySQL later)"
if [ ! -f .env ]; then cp .env.example .env; fi
if ! grep -q "^DB_CONNECTION=" .env; then echo "DB_CONNECTION=sqlite" >> .env; else sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env; fi
mkdir -p database && touch database/database.sqlite
php artisan key:generate

echo "==> Migrate & seed"
php artisan migrate --seed

echo "==> Storage link"
php artisan storage:link

echo "==> Done. Start server with: php artisan serve"
SH

chmod +x bootstrap.sh
bash bootstrap.sh
