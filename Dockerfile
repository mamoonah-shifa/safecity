FROM php:8.4-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpq-dev \
    libzip-dev \
    zip \
    libpng-dev \ 
    vim \
    mariadb-client

# Install php dependencies
RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install zip
RUN docker-php-ext-install gd

# Enable Apache mod_rewrite
RUN a2enmod rewrite 
RUN a2enmod headers 

# Set a new document root environment variable (optional, for clarity)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Modify the default Apache site configuration
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf

# Set working dir
WORKDIR /var/www/html

# Copy existing app to container
COPY . .

# Install Composer inside container (optional since we also have composer service)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN git config --global --add safe.directory /var/www/html

# Run composer install
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Fix permissions
RUN chown -R www-data:www-data .
RUN chmod -R 755 /var/www/html/storage

EXPOSE 80
EXPOSE 7000-8000

