#!/bin/bash

# ============================================================
# Vercel Build Script
# ============================================================
# This script runs during Vercel's build phase.
# It installs Composer dependencies, builds frontend assets,
# and prepares the application for serverless deployment.
# ============================================================

echo "==> Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

echo "==> Installing NPM dependencies..."
npm ci

echo "==> Building frontend assets..."
npm run build

echo "==> Creating storage directory structure..."
mkdir -p storage/framework/{cache/data,sessions,views}
mkdir -p storage/logs
mkdir -p bootstrap/cache

echo "==> Caching Laravel config & routes..."
php artisan config:clear 2>/dev/null || true
php artisan route:clear 2>/dev/null || true
php artisan view:clear 2>/dev/null || true

echo "==> Build complete!"
