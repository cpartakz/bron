# PHP 8.3 + Apache — рабочий образ для Render (runtime: docker).
# Render не поддерживает PHP как нативный runtime, поэтому деплой идёт через Docker.
FROM php:8.3-apache

# Расширения PHP, которых нет в базовом образе.
# pdo_sqlite, sqlite3, mbstring, dom, curl уже включены в официальный образ.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" bcmath zip \
    && apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false \
    && rm -rf /var/lib/apt/lists/*

# mod_rewrite нужен для public/.htaccess (красивые URL Laravel).
RUN a2enmod rewrite \
    && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# Composer для установки зависимостей на этапе сборки образа.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

# Копируем только приложение (контекст сборки — папка news-site-main).
COPY . /var/www/html

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        database \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Render передаёт реальный порт в переменной PORT (по умолчанию 10000).
EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
