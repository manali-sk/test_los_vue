# test_los_vue

Laravel 13 backend + Vue 3 (Vite, Vue Router, Tailwind) frontend + MySQL.

## Requirements

- PHP 8.3+ with `pdo_mysql`, Composer
- Node.js + npm
- MySQL / MariaDB

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create the database and set the `DB_*` values in `.env` (defaults: `test_los_vue`, user `root`, no password):

```sql
CREATE DATABASE test_los_vue CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate
```

## Run

```bash
composer run dev      # starts the Laravel server, queue, logs and Vite together
```

Or separately: `php artisan serve` and `npm run dev`, then open http://localhost:8000.

## Structure

- `routes/api.php` – JSON API (`/api/status` reports app and DB info)
- `routes/web.php` – serves the Vue SPA for all non-API routes
- `resources/views/app.blade.php` – SPA shell
- `resources/js/` – Vue app (`App.vue`, `router.js`, `pages/`)
