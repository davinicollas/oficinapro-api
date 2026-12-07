FROM php:8.1-fpm
WORKDIR /var/www
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libjpeg-dev libfreetype6-dev zip unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY . /var/www
RUN composer install \
    && chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www
EXPOSE 9000
CMD ["php-fpm"]