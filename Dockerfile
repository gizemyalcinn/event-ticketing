FROM php:8.2-cli

RUN apt-get update && apt-get install -y git unzip libpq-dev libicu-dev

RUN docker-php-ext-install pdo pdo_pgsql intl

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-local.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
