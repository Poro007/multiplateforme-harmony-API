FROM composer:2.7 AS vendor

WORKDIR /var/www
COPY . /var/www
RUN composer install --no-dev --optimize-autoloader

FROM php:8.2-cli

RUN docker-php-ext-install pcntl

WORKDIR /var/www
COPY --from=vendor /var/www /var/www
CMD ["php", "artisan", "reverb:start"]
