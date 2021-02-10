# Dev image
FROM php:7.3-fpm-alpine AS dev

## Install system dependencies
RUN apk update && \
    apk add --no-cache --virtual dev-deps git autoconf gcc g++ make npm && \
    apk add --no-cache zlib-dev libzip-dev

## Install php extensions
RUN pecl install xdebug && \
    docker-php-ext-enable xdebug && \
    docker-php-ext-install pdo_mysql zip

## Copy php default configuration
COPY ./docker/php-fpm/default.ini /usr/local/etc/php/conf.d/default.ini

WORKDIR /app
RUN chown www-data:www-data /app

## Install composer
RUN wget https://getcomposer.org/installer && \
    php installer --version=1.10.16 --install-dir=/usr/local/bin/ --filename=composer && \
    rm installer && \
    composer global require hirak/prestissimo

USER www-data

## Copy project files to workdir
COPY --chown=www-data:www-data . .

## Install application dependencies
RUN composer install --no-interaction --optimize-autoloader

# Prod image
FROM dev AS prod

USER root

## Disable xdebug on production
RUN rm /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

## Cleanup
RUN apk del dev-deps && \
    composer global remove hirak/prestissimo && \
    rm /usr/local/bin/composer

#CMD sh docker.sh
