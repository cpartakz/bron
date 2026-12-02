# Чудо Обувь — учебный интернет-магазин на Laravel

Проект представляет собой каталог обуви с корзиной, оформлением заказа,
регистрацией/авторизацией, бронированием столиков и небольшой админ-панелью.
Сайт подготовлен к деплою на [Render](https://render.com) — конфигурация уже
лежит в корне репозитория (`render.yaml`).

## Демо-доступы

| Роль | Логин | Пароль |
|------|-------|--------|
| Администратор | `admin` | `admin123` |
| Пользователь | `user` | `user123` |

Данные создаются автоматически при первом запуске (сидеры).

## Локальный запуск

Нужны PHP 8.4+ и Composer. База по умолчанию — SQLite, отдельный сервер БД не нужен.

```powershell
cd news-site-main

# 1. Зависимости
composer install

# 2. Файл окружения
Copy-Item .env.example .env
php artisan key:generate

# 3. Файл SQLite (в PowerShell)
New-Item -ItemType File -Path database/database.sqlite -Force

# 4. Таблицы и демо-данные
php artisan migrate --seed

# 5. Запуск
php artisan serve
```

Сайт откроется на `http://127.0.0.1:8000` (главная перенаправляет на `/catalog`).

Если на Windows в PHP не включено расширение `pdo_sqlite`, раскомментируйте
в `php.ini` строки `extension=pdo_sqlite` и `extension=sqlite3`.

## Деплой на Render

### Вариант 1. Через Blueprint (рекомендуется)

1. Загрузите репозиторий на GitHub (репозиторий уже настроен на
   `https://github.com/cpartakz/bron.git`).
2. В Render нажмите **New + → Blueprint**.
3. Подключите GitHub и выберите репозиторий.
4. Render найдёт `render.yaml` в корне репозитория. Нажмите **Apply**.
5. Дождитесь статуса **Live** и откройте выданный `https://...onrender.com` URL.

Render не поддерживает PHP как «нативный» runtime (доступны только Node,
Python, Ruby, Go, Elixir, Rust и Docker), поэтому проект собирается через
**Dockerfile**. `render.yaml` уже содержит:

- `runtime: docker` и бесплатный план;
- `rootDir: news-site-main` и `dockerfilePath: ./Dockerfile`;
- сборку образа: PHP 8.4 + Apache, `composer install --no-dev`;
- запуск через `docker-entrypoint.sh` (миграции + демо-данные + Apache на порту Render);
- переменные окружения, включая `APP_KEY` (Render генерирует его, а entrypoint приводит к формату Laravel);
- SQLite в качестве базы (файл создаётся при старте);
- health-check `/up`.

### Вариант 2. Вручную через Web Service

В Render создайте **New + → Web Service** и укажите:

- **Repository** — ваш репозиторий;
- **Language / Runtime** — `Docker`;
- **Root Directory** — `news-site-main`;
- **Dockerfile Path** — `./Dockerfile`;
- **Plan** — `Free`.

Команды сборки и запуска указывать не нужно: они заданы в `Dockerfile`
и `docker-entrypoint.sh`.

В разделе **Environment** добавьте переменные из `render.yaml`. Обязательно
укажите `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` (сгенерировать) и
`DB_CONNECTION=sqlite`, `SESSION_DRIVER=database`.

### Ограничения бесплатного плана

- Сервис «засыпает» после 15 минут без запросов; первый запрос после сна
  может загружаться до минуты.
- Файловая система временная: SQLite-база пересоздаётся при переразвёртывании
  или перезапуске. Для учебной демонстрации это нормально: миграции и сидеры
  выполняются автоматически.
- Если нужны постоянные данные, подключите Render PostgreSQL или платный
  persistent disk и измените `DB_CONNECTION`/`DB_DATABASE`.

## Что показать преподавателю (скриншоты)

1. **Render Dashboard** — сервис `chudo-obuv` со статусом **Live** и ссылкой
   вида `https://chudo-obuv.onrender.com`.
2. **Главная страница сайта** по публичной ссылке — каталог с товарами,
   ценами, размерами и фотографиями.
3. **Корзина** — добавленный товар и кнопка «Оформить заказ».
4. **Оформление заказа** — заполненное ФИО и сообщение «Заказ успешно оформлен».
5. **Вход** — страница `/login` и вход под `admin / admin123`.
6. **Админ-панель** `/admin` — пользователи, статьи и брони.
7. **Render → Logs** — успешный старт: миграции, сидеры, строка
   `Server running on ...`.
8. **GitHub** — корень репозитория с файлом `render.yaml` и папкой
   `news-site-main`.
9. **Локальный терминал** — вывод `php artisan test` (2 passed) и
   `php artisan migrate --seed`.

## Проверка перед деплоем

```powershell
composer validate --no-check-publish
php artisan test
```

## Структура

- `app/Http/Controllers` — контроллеры каталога, корзины, заказов, авторизации;
- `app/Models` — модели Laravel;
- `database/migrations` — структура БД;
- `database/seeders` — демо-данные;
- `resources/views` — Blade-шаблоны;
- `public/images` — изображения товаров;
- `Dockerfile` — образ PHP 8.4 + Apache для Render;
- `docker-entrypoint.sh` — миграции, демо-данные и запуск Apache;
- `render-start.sh` — запасной вариант запуска через `php artisan serve` на обычном Linux-хостинге;
- `../render.yaml` — Blueprint для Render (в корне git-репозитория).
