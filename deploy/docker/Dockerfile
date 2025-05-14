# STAGE 1: PHP Dependencies
FROM composer:2.7 AS php_build
LABEL maintainer="Muhamad Aditya Prima <aprimediet@gmail.com>"

WORKDIR /build

COPY composer.json composer.lock ./

RUN composer update -n --prefer-dist --no-install --no-autoloader --no-scripts || true
RUN composer install -n --prefer-dist --no-autoloader --no-scripts

# STAGE 2: Node Dependencies & Build
FROM node:18-alpine AS static_build
LABEL maintainer="Muhamad Aditya Prima <aprimediet@gmail.com>"

WORKDIR /build

COPY package.json ./
COPY resources/ ./resources/
COPY public/ ./public/
COPY tailwind.config.js postcss.config.js vite.config.js ./

RUN if [ -f ../yarn.lock ]; then cp ../yarn.lock ./; fi

RUN yarn install --non-interactive || npm ci
RUN yarn build || npm run build

# STAGE 3: Tools
FROM ghcr.io/surnet/alpine-wkhtmltopdf:3.19.0-0.12.6-full AS wkhtmltopdf
FROM jrottenberg/ffmpeg:4-alpine AS ffmpeg

# STAGE 4: Runtime
FROM php:8.2-apache AS runtime
LABEL maintainer="Muhamad Aditya Prima <aprimediet@gmail.com>"

WORKDIR /var/www/html

# Install PHP extensions and Apache modules
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_mysql \
    gd \
    zip \
    bcmath \
    xml \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

# Enable Apache modules and configure vhost
RUN a2enmod rewrite && \
    a2enmod expires && \
    a2enmod deflate && \
    sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|g' /etc/apache2/sites-available/000-default.conf && \
    echo "ServerName localhost" >> /etc/apache2/apache2.conf && \
    echo '<Directory "/var/www/html/public">\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' >> /etc/apache2/apache2.conf

# Create dirs
RUN mkdir -p /app/logs /app/htdocs /scripts

# Copy Laravel source code
COPY . .

# Copy optional deployment scripts if exist
RUN if [ -d ./deploy/docker/scripts ]; then \
        cp -R ./deploy/docker/scripts/* /scripts/ 2>/dev/null || true; \
        if [ -f /scripts/initialize ]; then chmod +x /scripts/*; fi; \
    fi

# Copy build artifacts
COPY --from=php_build /build/vendor ./vendor
COPY --from=php_build /build/composer.lock ./composer.lock
COPY --from=static_build /build/public/build ./public/build
COPY --from=wkhtmltopdf /bin/wkhtmltopdf /bin/libwkhtmltox.so /bin/wkhtmltoimage /usr/local/bin/
COPY --from=ffmpeg /usr/local /usr/local

# Laravel setup
RUN touch .env && \
    echo "APP_KEY=" > .env && \
    rm -rf ./bootstrap/cache/* || true && \
    if [ -d ./deploy ]; then rm -rf ./deploy; fi

# Copy composer binary
COPY --from=composer:2.7 /usr/bin/composer /usr/local/bin/composer

# Log symlinks
RUN ln -sf /dev/stdout /var/log/apache2/access.log && \
    ln -sf /dev/stderr /var/log/apache2/error.log

# Laravel optimizations
RUN composer dump-autoload && \
    php artisan key:generate && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

# Permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache && \
    find /var/www/html/storage -type f -exec chmod 664 {} \; && \
    find /var/www/html/storage -type d -exec chmod 775 {} \; && \
    find /var/www/html/bootstrap/cache -type f -exec chmod 664 {} \; && \
    find /var/www/html/bootstrap/cache -type d -exec chmod 775 {} \;

# Ensure Apache runs as www-data
RUN echo "User www-data" >> /etc/apache2/apache2.conf && \
    echo "Group www-data" >> /etc/apache2/apache2.conf

EXPOSE 80

CMD ["apache2-foreground"]
