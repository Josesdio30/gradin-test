# Courier Master Data API

Simple Laravel REST API for managing `couriers` master data (levels 1–5).

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

Optional dummy data:

```bash
php artisan db:seed --class=CourierSeeder
```

## Endpoints

Base path: `/api/couriers`

- `GET /api/couriers` — Paginated list (default sorted by `name` asc)
  - `per_page` (default `15`, max `100`)
  - `sort_by` / `sort` (`name`, `registered_at`, `created_at`, `level`) + `sort_dir` (`asc` / `desc`)
  - `search` — multi-word search on name (e.g. `?search=budi+agung` matches `Budiono Hadi Agung`)
  - `level` — comma-separated filter (e.g. `?level=2,3`)
- `GET /api/couriers/{id}` — Show all fields of a courier
- `POST /api/couriers` — Create courier (with input validation)
- `PUT/PATCH /api/couriers/{id}` — Update courier (with input validation)
- `DELETE /api/couriers/{id}` — Delete courier

## Tests

```bash
php artisan test
```
