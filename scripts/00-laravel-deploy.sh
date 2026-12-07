#!/usr/bin/env bash
echo "Installation des dépendances Composer..."
composer install --no-dev --working-dir=/var/www/html

echo "Comp)ilation des assets Frontend (Vite)..."
npm install --prefix /var/www/html
npm run build --prefix /var/www/html

echo "Mise en cache de la configuration et des routes..."
php artisan config:cache
php artisan route:cache

echo "Exécution des migrations..."
php artisan migrate --force