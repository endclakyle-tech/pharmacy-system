FROM php:8.3-cli

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev \
    libpq-dev zip unzip && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions including sockets (required by php-amqplib)
RUN docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath xml sockets

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

# Install Laravel dependencies
RUN composer install --optimize-autoloader --no-dev --no-interaction

# Permissions
RUN chmod +x start.sh
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8000

CMD ["bash", "start.sh"]
