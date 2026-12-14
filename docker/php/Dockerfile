FROM php:8.5-fpm-alpine

# 1. Instalar dependencias y utilidades (shadow es para modificar usuarios)
RUN apk add --no-cache \
    postgresql-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    shadow \
    && docker-php-ext-install pdo_pgsql pgsql zip bcmath intl mbstring

# 2. Crear un usuario con el mismo UID que tu host (1000)
ARG UID=1000
ARG GID=1000
RUN groupmod -g ${GID} www-data \
    && usermod -u ${UID} www-data

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --no-autoloader

COPY . .

RUN composer dump-autoload --optimize

# 3. Asegurar permisos
RUN mkdir -p storage/framework/views storage/framework/sessions storage/framework/cache \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data

EXPOSE 9000
CMD ["php-fpm"]
