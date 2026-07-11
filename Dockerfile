FROM php:8.1-apache

RUN docker-php-ext-install pdo pdo_mysql

RUN a2enmod rewrite

COPY index.php /var/www/html/index.php
COPY .htaccess /var/www/html/.htaccess
COPY LICENSE /var/www/html/LICENSE
COPY application/ /var/www/html/application/

RUN chown -R www-data:www-data /var/www/html
