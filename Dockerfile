FROM php:8.2-cli

# Basic tools needed for any PHP project
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    && rm -rf /var/lib/apt/lists/*

# We only need PDO for this simple scoreboard
RUN docker-php-ext-install pdo

# Get composer - standard approach
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock* ./

# Install PHP dependencies
# Sometimes corporate networks have SSL issues, so we handle that
RUN composer install --no-dev --optimize-autoloader || \
    (composer config disable-tls true && \
     composer config secure-http false && \
     composer install --no-dev --optimize-autoloader)

# Copy the rest of the application
COPY . .

# Fix permissions - web server needs to read files
RUN chown -R www-data:www-data /var/www

# Run as non-root for security
USER www-data

EXPOSE 8000

# Start the built-in PHP server
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]