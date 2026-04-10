FROM php:8.3-apache

# Copy application files
COPY public/ /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Enable Apache mod_rewrite if needed
RUN a2enmod rewrite

EXPOSE 80
