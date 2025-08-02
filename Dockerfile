# Build stage
FROM node:18-alpine AS node-builder

WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# PHP stage
FROM php:8.2-cli-alpine

# Install Node.js for runtime (if needed)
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

# Copy composer files
COPY --chown=appuser:appuser composer.json composer.lock ./

USER appuser

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-scripts

USER root

# Copy application files
COPY --chown=appuser:appuser . .

# Copy built assets from node-builder stage
COPY --from=node-builder --chown=appuser:appuser /app/public/build ./public/build

USER appuser

EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]