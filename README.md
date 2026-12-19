# Web Nuoc Da - Backend

Laravel backend for the company profile and ice products website.

## Local setup

1. Create a MySQL database named `congty168` in XAMPP/phpMyAdmin.
2. Copy `.env.example` to `.env` if needed and set the local `DB_*` values.
3. From the project directory, run:

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Do not use `migrate:fresh` on a database containing data.

## Frontend handoff

The backend sends data to Blade views. View names, route URLs, and data variables
are documented in [BACKEND_NOTE.md](BACKEND_NOTE.md). Frontend templates and build
assets are maintained separately and are not included in this backend handoff.
