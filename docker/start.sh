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

# Exécuter les migrations en premier
php artisan migrate --force

# Créer le lien de stockage
php artisan storage:link || true

# Mettre les caches Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Application prête sur le port ${PORT:-10000}"

php artisan serve \
    --host=0.0.0.0 \
    --port="${PORT:-10000}"