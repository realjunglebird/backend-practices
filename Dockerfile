FROM php:8.4-apache

# Устанавливаем системные зависимости и расширения PHP (GD + mysqli)
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    fonts-dejavu-core \
    unzip \
    git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install mysqli gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Устанавливаем Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Создаём папки и даём права веб-серверу
RUN mkdir -p /var/www/html/uploads /var/www/html/charts \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/charts

# Устанавливаем рабочую директорию
WORKDIR /var/www/html

# Копируем composer.json и устанавливаем зависимости ВНУТРЬ образа
COPY composer.json ./
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Копируем исходники проекта
COPY . /var/www/html/

# Включаем mod_rewrite
RUN a2enmod rewrite
