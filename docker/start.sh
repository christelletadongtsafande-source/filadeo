#!/usr/bin/env bash

set -e

echo "Démarrage de Filadeo Corporate..."

mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chmod -R 775 storage bootstrap/cache

# Exécuter les migrations
php artisan migrate --force
php artisan db:seed --class=FiladeoDataSeeder --force

# Créer le lien storage
php artisan storage:link || true

# Mettre uniquement la configuration en cache
php artisan config:cache

echo "Application prête sur le port ${PORT:-10000}"

php artisan serve \
    --host=0.0.0.0 \
    --port="${PORT:-10000}"