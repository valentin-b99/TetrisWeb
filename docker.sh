#!/bin/sh

echo "Migrations in progress ..."
php bin/console doctrine:migrations:migrate --no-interaction
docker-php-entrypoint php-fpm
