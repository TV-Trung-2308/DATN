FROM php:8.3-fpm-alpine


RUN apk update && apk add --no-cache \
    curl \
    zip \
    unzip \
    librdkafka-dev \
    icu-dev \
    libpq \
    oniguruma-dev \
    libxml2-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    autoconf \
    gcc \
    make \
    libc-dev \
    && docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        fileinfo \
        intl \
        gd \
        zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 9000

CMD ["php-fpm"]
