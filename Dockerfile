FROM php:8.5-apache

RUN apt-get update && apt-get install -y libzip-dev libonig-dev unzip git \
    && docker-php-ext-install pdo_mysql zip mbstring

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN echo 'date.timezone=UTC' > /usr/local/etc/php/conf.d/timezone.ini
EXPOSE 8000
