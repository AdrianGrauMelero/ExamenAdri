FROM php:8.2-apache
# Instalamos la extensión mysqli para conectar con MariaDB
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
WORKDIR /var/www/html/
