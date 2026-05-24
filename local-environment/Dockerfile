FROM php:8.4.3-fpm

ARG user
ARG uid

RUN apt-get update && apt-get install -y  \
    build-essential \
    libssl-dev \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libjpeg-dev \
    libjpeg62-turbo-dev \
    libxpm-dev \
    libfreetype6-dev \
    unzip \
    wget \
    zlib1g-dev \
    fontconfig \
    libxrender1 \
    xfonts-75dpi \
    xfonts-base

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath intl mysqli zip

RUN docker-php-ext-configure gd --with-freetype=/usr/include/ --with-jpeg=/usr/include/ \
    && docker-php-ext-install gd

RUN git config --system --add safe.directory /var/www

RUN yes '' | pecl install xdebug \
    && docker-php-ext-enable xdebug

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
chown -R $user:$user /home/$user

WORKDIR /var/www

USER $user
