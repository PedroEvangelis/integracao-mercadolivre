#!/bin/sh

echo "Generating API documentation..."
php artisan scribe:generate

echo "Starting PHP-FPM..."
exec php-fpm