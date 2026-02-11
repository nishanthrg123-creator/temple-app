FROM php:8.2-apache

# Fix Apache MPM issue
RUN a2dismod mpm_event && a2enmod mpm_prefork

# Enable mod_rewrite
RUN a2enmod rewrite

# Install mysqli
RUN docker-php-ext-install mysqli

# Copy app
COPY app/ /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
