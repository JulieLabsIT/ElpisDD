# Image officielle PHP-FPM basée sur Alpine Linux
FROM php:8.4-fpm-alpine

# Métadonnées de l'image
LABEL org.opencontainers.image.title="ElpisDD - PHP-FPM"
LABEL org.opencontainers.image.description="Backend PHP de l'application ElpisDD"

# Installation des dépendances et extensions PHP
RUN apk add --no-cache \
        libpq \
        libzip \
        icu-libs \
        oniguruma \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        postgresql-dev \
        libzip-dev \
        icu-dev \
        oniguruma-dev \
        linux-headers \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        pgsql \
        mbstring \
        intl \
        zip \
        opcache \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apk del .build-deps

# Installation de Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Installation de la configuration PHP
COPY docker/php/php.ini /usr/local/etc/php/php.ini

# Définition du répertoire de travail
WORKDIR /var/www/html

# Port FastCGI
EXPOSE 9000