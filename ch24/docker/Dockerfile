FROM composer:2 AS packages
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

FROM php:8.5-apache
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -i 's#/var/www/html#/var/www/campus/public#g' \
        /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/campus/public>\nAllowOverride All\n</Directory>\n' \
        > /etc/apache2/conf-enabled/campus.conf
WORKDIR /var/www/campus
COPY --from=packages --chown=www-data:www-data /app .
EXPOSE 80
