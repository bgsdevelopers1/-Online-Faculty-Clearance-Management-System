FROM php:8.2-apache

RUN a2enmod rewrite headers \
    && php -r "exit((extension_loaded('curl') && extension_loaded('openssl')) ? 0 : 1);"

RUN printf '<Directory /var/www/html>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/app-override.conf \
    && a2enconf app-override

WORKDIR /var/www/html
COPY . /var/www/html/

RUN mkdir -p /var/www/html/requirements \
    && chown -R www-data:www-data /var/www/html/requirements \
    && chmod -R 775 /var/www/html/requirements

CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
