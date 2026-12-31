FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite headers

WORKDIR /var/www/html
COPY . /var/www/html/

# Initialize local fallback SQLite demo DB (used automatically if external MySQL env vars are not set)
RUN php database/init_sqlite_demo.php \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/database

# Support Render dynamic $PORT (defaults to 80)
CMD ["sh", "-c", "PORT_VAL=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT_VAL}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT_VAL}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
