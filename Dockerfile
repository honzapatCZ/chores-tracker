FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Enable Apache mod_rewrite
RUN a2enmod rewrite headers

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application files
COPY ./public /var/www/html
COPY ./config /var/www/config
COPY ./app /var/www/app
COPY ./vendor /var/www/vendor


# Install dependencies
COPY composer.json composer.lock ./

# Install dependencies based on build argument
ARG APP_ENV=production

RUN if [ "$APP_ENV" = "production" ]; then \
    composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader; \
    else \
    composer install \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader; \
    fi

# Set permissions
RUN chown -R www-data:www-data /var/www
RUN chmod -R 755 /var/www/html/uploads

# Copy custom Apache configuration
COPY ./docker/apache-config.conf /etc/apache2/sites-available/000-default.conf

RUN echo "ServerName localhost:80" >> /etc/apache2/apache2.conf

EXPOSE 80