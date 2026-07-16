#!/usr/bin/env bash

set -e

echo "Démarrage de Filadeo Corporate..."

# Création des dossiers requis
mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chmod -R 775 storage bootstrap/cache

# Nettoyage des caches
php artisan optimize:clear

# Lien vers les fichiers publics
php artisan storage:link || true

# Exécution des migrations
php artisan migrate --force

# Optimisation en production
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Application prête sur le port ${PORT:-10000}"

# Render fournit automatiquement la variable PORT
php artisan serve \
    --host=0.0.0.0 \
    --port="${PORT:-10000}"