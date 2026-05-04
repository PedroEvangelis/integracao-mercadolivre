FROM php:8.4-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libzip-dev \
    zip \
    unzip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libxml2-dev \
    nodejs \
    npm \
    && pecl install redis \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql zip gd pcntl simplexml \
    && docker-php-ext-enable redis \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www

RUN mkdir -p /var/www/bootstrap/cache /var/www/storage/logs \
    /var/www/storage/framework/cache /var/www/storage/framework/sessions \
    /var/www/storage/framework/views /var/www/storage/app/public && \
    chmod -R 755 /var/www/bootstrap/cache /var/www/storage

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

COPY docker/php-fpm-custom.conf /usr/local/etc/php-fpm.d/custom.conf

EXPOSE 9000

CMD ["entrypoint.sh"]