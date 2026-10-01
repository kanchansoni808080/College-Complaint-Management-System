FROM php:8.2-apache
COPY ./var/www/html/
RUN docker-php-ext-install mysqli pdo pdo_mysql
EXPOSE 80
CMD ["apache 2-foreground"]
