FROM php:8.2-cli-alpine

# Install Node.js for JavaScript/npm dependencies
RUN apk add --no-cache nodejs npm

# Create non-root user
RUN addgroup -g 1000 appuser && adduser -D -u 1000 -G appuser appuser

# Install PHP dependencies
RUN apk update && apk add --no-cache \
    unzip \
    curl \
    git \
    zip \
    libzip-dev \
    oniguruma-dev \
    && docker-php-ext-install zip mbstring \
    && rm -rf /var/cache/apk/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && chmod +x /usr/local/bin/composer

WORKDIR /var/www/html

# Copy package files for better caching
COPY --chown=appuser:appuser package*.json composer.json composer.lock ./

USER appuser

# Install dependencies
RUN composer install --no-dev --optimize-autoloader --no-scripts
RUN npm ci --only=production

USER root
COPY --chown=appuser:appuser . .

# Build assets
USER appuser
RUN npm run build

EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]