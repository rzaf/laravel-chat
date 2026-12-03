FROM php:8.3-fpm AS php

RUN apt-get update && apt-get install -y \
    unzip libzip-dev zip git libmagickwand-dev ffmpeg \
    && docker-php-ext-install pcntl pdo pdo_mysql bcmath zip \
    && pecl install imagick xdebug \
    && docker-php-ext-enable imagick xdebug \
    && rm -rf /var/lib/apt/lists/*

# PHP configuration for uploads and debugging
RUN cat > /usr/local/etc/php/conf.d/uploads.ini <<'EOF'
upload_max_filesize = 100M
post_max_size = 110M
memory_limit = 512M
max_file_uploads = 10
max_input_time = 300
max_execution_time = 300
EOF

# Xdebug configuration
RUN cat > /usr/local/etc/php/conf.d/xdebug.ini <<'EOF'
xdebug.mode = debug
xdebug.start_with_request = yes
xdebug.client_host = host.docker.internal
xdebug.client_port = 9003
EOF

# Composer
COPY --from=composer:2.3.5 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY docker/laravel/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]

CMD ["sh", "-c", "php-fpm -D && php artisan reverb:start"]
