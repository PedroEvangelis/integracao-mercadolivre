#!/bin/sh

if [ ! -f /var/www/public/docs/index.html ]; then
    echo "Generating API documentation..."
    php artisan scribe:generate
fi

echo "Starting PHP-FPM..."
exec php-fpm