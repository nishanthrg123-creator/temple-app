FROM php:8.2-apache

# Install mysqli
RUN docker-php-ext-install mysqli

# Enable rewrite
RUN a2enmod rewrite

# Copy project
COPY app/ /var/www/html/

# Set correct permissions
RUN chown -R www-data:www-data /var/www/html

# IMPORTANT: Let Railway handle port
ENV PORT 80

CMD ["apache2-foreground"]
