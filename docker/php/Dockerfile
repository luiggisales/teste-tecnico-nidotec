FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    libzip-dev \
    unzip \
    git \
    default-mysql-client \
 && docker-php-ext-install pdo pdo_mysql mysqli zip \
 && a2enmod rewrite

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html

CMD chmod -R 777 /var/www/html/protected/runtime \
 && chmod -R 777 /var/www/html/assets \
 && apache2-foreground
