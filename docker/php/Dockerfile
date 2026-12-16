FROM php:8.4-fpm-alpine

RUN apk add --no-cache icu-dev libzip-dev zip oniguruma-dev \
    && docker-php-ext-install pdo_mysql intl mbstring zip opcache bcmath

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY entrypoint.sh /entrypoint.sh
ENTRYPOINT ["sh", "/entrypoint.sh"]
CMD ["php-fpm"]

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html
