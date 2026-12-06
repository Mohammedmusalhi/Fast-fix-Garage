FROM php:8.3-apache

# Install the PHP database extensions required by the app.
RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod rewrite

WORKDIR /var/www/html
COPY . /var/www/html/

# Railway assigns the listening port at runtime.
CMD ["bash", "-lc", "PORT=${PORT:-8080}; sed -i 's/^Listen 80$/Listen '"$PORT"'/' /etc/apache2/ports.conf; sed -i 's/<VirtualHost \\*:80>/<VirtualHost *:'"$PORT"'>/' /etc/apache2/sites-available/000-default.conf; apache2-foreground"]
