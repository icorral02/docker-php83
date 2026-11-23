
FROM php:8.3-apache

# Instalar extensiones para trabajar con MariaDB
RUN docker-php-ext-install mysqli pdo_mysql

# Directorio público de Apache
WORKDIR /var/www/html
