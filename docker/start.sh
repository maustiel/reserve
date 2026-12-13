#!/bin/sh
set -e

# Le disque d'un service gratuit est vide à chaque démarrage : la base et les fichiers vivent ailleurs.
if php artisan migrate:status > /dev/null 2>&1; then
    # La base existe déjà : on applique seulement les nouvelles migrations.
    php artisan migrate --force
else
    # Première mise en ligne : la base est vide, on crée les tables et le seeder les remplit.
    php artisan migrate --force --seed
fi

php artisan config:cache

exec frankenphp php-server --root public --listen ":${PORT:-10000}"
