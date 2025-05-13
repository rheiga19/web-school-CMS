######
# STAGE 1: GET REQUIRED PHP PACKAGES
######

FROM git.winteraccess.id/docker/composer:2.7.2-ubuntu-php8.2 AS php_build
LABEL maintainer="<Muhamad Aditya Prima> aprimediet@gmail.com"

WORKDIR /build

# ADD COMPOSER file
COPY composer.json composer.lock ./

# INSTALL REQUIRED PHP EXT
RUN --mount=type=cache,target=/var/cache/apt/archives \
    apt -y update && apt -y upgrade && apt -y install \
    php${PHP_VERSION}-curl php${PHP_VERSION}-dom php${PHP_VERSION}-xml \
    php${PHP_VERSION}-gd php${PHP_VERSION}-zip php${PHP_VERSION}-mbstring \
    php${PHP_VERSION}-pdo php${PHP_VERSION}-mysql php${PHP_VERSION}-bcmath

# RUN COMPOSER INSTALL
RUN --mount=type=cache,target=${COMPOSER_CACHE_DIR} \
    composer install --no-dev --no-interaction --prefer-dist --no-scripts

###### END OF STAGE 1


######
# STAGE 2: GET REQUIRED NODEJS PACKAGES
######

FROM git.winteraccess.id/docker/nodejs:18-alpine AS static_build
LABEL maintainer="<Muhamad Aditya Prima> aprimediet@gmail.com"

WORKDIR /build

# Salin package.json terlebih dahulu
COPY package.json ./

# Buat file konfigurasi default untuk frontend
RUN echo 'module.exports = {content: ["./resources/**/*.{js,jsx,ts,tsx,vue,blade.php}"],theme: {extend: {}},plugins: []};' > tailwind.config.js && \
    echo 'module.exports = {};' > postcss.config.js && \
    echo 'import { defineConfig } from "vite"; import laravel from "laravel-vite-plugin"; export default defineConfig({plugins: [laravel({input: ["resources/css/app.css", "resources/js/app.js"],refresh: true})]});' > vite.config.js

# Coba salin file konfigurasi asli jika ada (menggunakan shell script)
RUN mkdir -p /tmp/configs
COPY *.js /tmp/configs/ || true
RUN if [ -f /tmp/configs/vite.config.js ]; then cp /tmp/configs/vite.config.js ./; fi && \
    if [ -f /tmp/configs/tailwind.config.js ]; then cp /tmp/configs/tailwind.config.js ./; fi && \
    if [ -f /tmp/configs/postcss.config.js ]; then cp /tmp/configs/postcss.config.js ./; fi

# Salin resources untuk TailwindCSS
COPY resources/ ./resources/

# Install paket Node.js yang diperlukan
RUN npm install

# Pastikan TailwindCSS dan dependensi frontend terinstal
RUN npm install -D tailwindcss postcss autoprefixer

# Build aset frontend untuk Laravel dengan TailwindCSS
RUN npm run build

###### END OF STAGE 2


######
# STAGE 3: GET WKHTMLTOPDF FOR ALPINE
######

FROM ghcr.io/surnet/alpine-wkhtmltopdf:3.19.0-0.12.6-full AS wkhtmltopdf
FROM jrottenberg/ffmpeg:4-alpine AS ffmpeg

###### END OF STAGE 3


######
# STAGE 4: Build Runtime Container
######

FROM git.winteraccess.id/docker/php:8.2-apache-alpine AS runtime
LABEL maintainer="<Muhamad Aditya Prima> aprimediet@gmail.com"

# SET WORKDIR
ENV APP_DIR=/app/htdocs
WORKDIR /app/htdocs

RUN mkdir -p /app/logs /app/htdocs/storage/logs /app/htdocs/storage/framework/cache /app/htdocs/storage/framework/sessions /app/htdocs/storage/framework/views

# INSTALL REQUIRED WKHTMLTOPDF DEPENDENCIES
RUN --mount=type=cache,target=/var/cache/apk \
    apk add libstdc++ libx11 libxrender libxext \
    libssl1.1 ca-certificates fontconfig \
    freetype ttf-droid ttf-freefont ttf-liberation

# INSTALL REQUIRED PHP EXT
RUN --mount=type=cache,target=/var/cache/apk \
    apk add \
    php${PHP_VERSION}-pdo php${PHP_VERSION}-session php${PHP_VERSION}-fileinfo \
    php${PHP_VERSION}-curl php${PHP_VERSION}-tokenizer php${PHP_VERSION}-dom \
    php${PHP_VERSION}-gd php${PHP_VERSION}-xml php${PHP_VERSION}-xmlreader \
    php${PHP_VERSION}-xmlwriter php${PHP_VERSION}-zip php${PHP_VERSION}-simplexml \
    php${PHP_VERSION}-mbstring php${PHP_VERSION}-mysqli php${PHP_VERSION}-pdo_mysql \
    php${PHP_VERSION}-bcmath php${PHP_VERSION}-opcache \
    fcgi libgomp apache2 php${PHP_VERSION}-apache2

# INSTALL PHP OpenSSL, PHAR, JSON, ICONV
RUN --mount=type=cache,target=/var/cache/apk \
    apk add php${PHP_VERSION}-openssl php${PHP_VERSION}-phar php${PHP_VERSION}-json php${PHP_VERSION}-iconv || \
    apk add php${PHP_VERSION}-openssl@testing php${PHP_VERSION}-phar@testing php${PHP_VERSION}-json@testing php${PHP_VERSION}-iconv@testing

# Reconfigure apache mod
RUN sed -i "s|#LoadModule rewrite_module|LoadModule rewrite_module|" /etc/apache2/httpd.conf && \
    sed -i "s|#LoadModule deflate_module|LoadModule deflate_module|" /etc/apache2/httpd.conf && \
    sed -i "s|#LoadModule expires_module|LoadModule expires_module|" /etc/apache2/httpd.conf && \
    sed -i "s|DocumentRoot \"/app/htdocs\"|DocumentRoot \"/app/htdocs/public\"|" /etc/apache2/httpd.conf && \
    sed -i "s|Directory \"/app/htdocs\"|Directory \"/app/htdocs/public\"|" /etc/apache2/httpd.conf && \
    sed -i 's|AllowOverride None|AllowOverride All|g' /etc/apache2/httpd.conf

# Copy initialization scripts
COPY ./deploy/docker/scripts/initialize /scripts/initialize
RUN chmod +x /scripts/*

# Copy application code
COPY --chown=apache:apache . . 
COPY --from=php_build --chown=apache:apache /build/vendor ./vendor
COPY --from=static_build --chown=apache:apache /build/public/build ./public/build
COPY --from=wkhtmltopdf /bin/wkhtmltopdf /bin/libwkhtmltox.so /bin/wkhtmltoimage /bin/
COPY --from=ffmpeg /usr/local /usr/local

# Configure PHP for production
RUN { \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.revalidate_freq=2'; \
    echo 'opcache.fast_shutdown=1'; \
    echo 'opcache.enable_cli=1'; \
    echo 'upload_max_filesize=64M'; \
    echo 'post_max_size=64M'; \
    echo 'max_execution_time=600'; \
    echo 'max_input_vars=3000'; \
} > /etc/php${PHP_VERSION}/conf.d/99-custom.ini

# Set up Laravel environment
RUN cp .env.example .env && \
    php artisan key:generate && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache && \
    chown -R apache:apache /app/htdocs/storage /app/htdocs/bootstrap/cache

# Link logs and Apache modules
RUN ln -s /var/log/apache2 /app/logs && \
    ln -s /usr/lib/apache2 /app/modules && \
    ln -s /run/apache2 /app/run

EXPOSE 80

CMD ["httpd", "-D", "FOREGROUND"]
