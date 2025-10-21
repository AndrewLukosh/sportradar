# Football World Cup Score Board
# Docker image for running the scoreboard application without local PHP requirements

FROM php:8.2-cli

LABEL maintainer="SportRadar Team"
LABEL description="Football World Cup Score Board - No local PHP required"
LABEL version="1.0"

# Install system dependencies and certificates
RUN apt-get update && apt-get install -y \
    curl \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/* \
    && update-ca-certificates

# Install required PHP extensions
RUN docker-php-ext-install pdo

# Set working directory
WORKDIR /var/www

# Copy application files
COPY . .

# Create necessary directories and set proper permissions
RUN mkdir -p var/cache var/log && \
    chown -R www-data:www-data /var/www && \
    chmod -R 755 var/

# Switch to non-root user for security
USER www-data

# Expose port 8000 (internal container port)
EXPOSE 8000

# Health check to ensure application is running
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 \
    CMD curl -f http://localhost:8000/scoreboard || exit 1

# Start the application directly with simple scoreboard
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public", "public/simple-scoreboard.php"]