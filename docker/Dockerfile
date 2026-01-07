FROM php:8.3-apache

# Aktifkan mod rewrite (CI3 butuh ini)
RUN a2enmod rewrite

# Install extension PHP yang umum dipakai CI3
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Set document root ke /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Copy source code CI3 ke container
COPY . /var/www/html

# Permission (Apache user)
RUN chown -R www-data:www-data /var/www/html

RUN mkdir -p /var/www/html/application/cache/sessions \
    && chown -R www-data:www-data /var/www/html/application/cache \
    && chmod -R 775 /var/www/html/application/cache

EXPOSE 80
