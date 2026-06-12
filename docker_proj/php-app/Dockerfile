FROM php:8.2-fpm

RUN docker-php-ext-install mysqli pdo pdo_mysql

WORKDIR /var/www/html

COPY index.php /var/www/html/index.php

EXPOSE 9000
