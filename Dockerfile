FROM php:8.2-cli

WORKDIR /var/www

# Installer extensions PHP
RUN apt-get update && apt-get install -y \
    libxml2-dev \
    default-mysql-client \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_mysql dom

# Installer composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Copier le projet
COPY . /var/www

# Installer les dépendances composer
RUN composer install

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
