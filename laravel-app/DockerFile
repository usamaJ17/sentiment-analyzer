FROM php:8.4-fpm

# 1. Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# 2. Install Node.js (Crucial for building assets)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# 3. Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Set working directory
WORKDIR /var/www

# 5. Copy application files
COPY . /var/www

# 6. Install PHP Dependencies
RUN composer install --optimize-autoloader --no-dev

RUN npm install
RUN npm run build

# 7. Fix permissions
RUN chown -R www-data:www-data /var/www

# Expose port
EXPOSE 9000
CMD ["php-fpm"]