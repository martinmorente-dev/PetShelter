##### ONLY FOR INSTALLATION 

FROM php:8.5-apache


RUN apt-get update && apt-get install -y zip unzip git \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*


COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer
RUN chmod +x /usr/local/bin/composer

WORKDIR /var/www/html

RUN composer init --no-interaction --name=app/src