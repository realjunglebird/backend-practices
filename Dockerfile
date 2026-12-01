FROM php:8.4-apache
RUN docker-php-ext-install mysqli

# Создаем папку для загрузок и даем права веб-серверу
RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads

COPY index.php /var/www/html/index.php
COPY style.css /var/www/html/style.css
COPY db.php /var/www/html/db.php
COPY upload.php /var/www/html/upload.php
COPY files.php /var/www/html/files.php
COPY download.php /var/www/html/download.php
COPY includes/ /var/www/html/includes/
