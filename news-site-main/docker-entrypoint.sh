#!/usr/bin/env bash

# Единая точка входа для контейнера на Render.
# Render задаёт порт через переменную окружения PORT.
set -euo pipefail

PORT="${PORT:-8080}"

# Render генерирует APP_KEY как base64-строку из 32 байт без префикса,
# а Laravel ждёт формат "base64:...". Приводим ключ к нужному виду.
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(head -c 32 /dev/urandom | base64 | tr -d '\n')"
elif [ "${APP_KEY#base64:}" = "${APP_KEY}" ] && [ "${#APP_KEY}" -eq 44 ]; then
    export APP_KEY="base64:${APP_KEY}"
fi

# Apache по умолчанию слушает 80, а Render ждёт приложение на $PORT.
cat > /etc/apache2/ports.conf <<EOF
Listen ${PORT}
EOF

cat > /etc/apache2/sites-available/000-default.conf <<EOF
<VirtualHost *:${PORT}>
    ServerName localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog /proc/self/fd/2
    CustomLog /proc/self/fd/1 combined
</VirtualHost>
EOF

# SQLite-база создаётся автоматически при первом запуске.
mkdir -p database
[ -f database/database.sqlite ] || touch database/database.sqlite

# Миграции и демо-данные. Сидеры идемпотентны, поэтому запускать их можно повторно.
php artisan migrate --force
php artisan db:seed --force

# Кэширование конфигурации, маршрутов и Blade-шаблонов для production.
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Файлы, созданные командами выше (они выполнялись от root), должны быть
# доступны пользователю www-data, под которым работает Apache.
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
