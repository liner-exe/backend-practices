FROM php:8.4-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends libfreetype6-dev libpng-dev unzip fonts-dejavu-core \
    && docker-php-ext-configure gd --with-freetype \
    && docker-php-ext-install -j2 gd pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www
COPY composer.json composer.lock ./
COPY app ./app
RUN composer install --no-dev --no-interaction --optimize-autoloader
COPY bootstrap.php ./
COPY data ./data
COPY bin ./bin
COPY src ./html
RUN mkdir -p /var/www/var/uploads && chown -R www-data:www-data /var/www/var
