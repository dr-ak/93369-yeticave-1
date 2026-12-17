FROM php:8.4-fpm-alpine

RUN docker-php-ext-install pdo pdo_mysql mysqli && docker-php-ext-enable mysqli

RUN apk add --no-cache $PHPIZE_DEPS \
    && pecl install ds \
    && docker-php-ext-enable ds

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
