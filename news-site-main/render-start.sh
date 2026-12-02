#!/usr/bin/env bash

# Стартовый скрипт для Render (и любого Linux-хостинга с PHP 8.3+).
# Render передаёт порт в переменной окружения PORT.
set -euo pipefail

APP_ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$APP_ROOT"

# SQLite-база создаётся автоматически при первом запуске.
mkdir -p database
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

# Миграции и демо-данные. Сидеры идемпотентны, поэтому запускать их можно повторно.
php artisan migrate --force
php artisan db:seed --force

# Кэширование конфигурации, маршрутов и Blade-шаблонов для production.
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
