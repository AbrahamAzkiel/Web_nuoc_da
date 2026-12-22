# CongTy168 Backend

Laravel 13 application for the company profile and ice-product storefront. It
includes Blade pages, catalog/prices, cookie-backed cart and favorites, guest or
account checkout, private order history, account flows, API routes, and a Filament
admin panel.

## Requirements

- PHP 8.3 or later with `ext-intl`
- Composer
- MySQL
- Node.js and npm for Vite assets

## Setup

1. Create a MySQL database and copy `.env.example` to `.env`.
2. Set the local database values and generate the application key:

   ```sh
   php artisan key:generate
   ```

3. Install PHP dependencies:

   ```sh
   composer install
   ```

4. Review [BACKEND_TEST_REPORT.md](BACKEND_TEST_REPORT.md), back up any existing
   database, and get approval before applying pending migrations:

   ```sh
   php artisan migrate
   ```

   Never use `migrate:fresh` or `db:wipe` on a database containing data.

## Database and seeders

On a new, empty local database, run migrations first and then seed the sample
company profile and 11 products:

```sh
php artisan migrate
php artisan db:seed
```

Do not run the seeders on a populated database without reviewing their effects.
`CompanyProfileSeeder` updates the profile with ID 1, and `ProductSeeder`
updates seed-managed product fields by slug. They do not populate the commerce
price, SKU, stock, category, or brand data for existing products.

Use [product_commercial_data_template.csv](database/templates/product_commercial_data_template.csv)
to prepare official product data. Blank fields are intentionally not imported;
review and approve completed values before any database update.

The current database and pending migration state are recorded in
[BACKEND_TEST_REPORT.md](BACKEND_TEST_REPORT.md).

## Run the application

```sh
php artisan serve
```

The web routes serve Blade pages. API endpoints use the `/api` prefix.
Authentication and account routes are listed in `routes/auth.php`.

## Build assets

From the project directory, install JavaScript dependencies and build Vite
assets:

```sh
npm ci
npm run build
```

Node.js LTS compatible with Vite 8 is required. `package-lock.json` is included
for reproducible installs. A successful build creates
`public/build/manifest.json`.

## Deploy to a PHP host

GitHub stores the source code but does not run Laravel; GitHub Pages cannot host
the PHP application. Deploy this repository to a PHP 8.3+ host with MySQL and
configure the web server document root to the project's `public/` directory.

For each release:

1. Configure production environment variables in the host's secret/config
   settings. Do not upload `.env`; set `APP_ENV=production`, `APP_DEBUG=false`,
   `APP_URL`, database credentials, and a persistent `APP_KEY`.
2. Install production PHP dependencies and build frontend assets:

   ```sh
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

3. Back up the production database, review pending migrations, then run
   `php artisan migrate --force` during the approved deployment window. Never
   use `migrate:fresh` or `db:wipe` on production data.
4. Ensure `storage/` and `bootstrap/cache/` are writable by the PHP process.

Keep `.env`, `vendor/`, `node_modules/`, logs, and host credentials out of Git.
The committed Composer/npm lockfiles let the host recreate dependencies.

## Tests

```sh
php artisan test
```

Tests use an isolated SQLite database. The active PHP CLI must have `ext-intl`
enabled for Filament.

## Admin access

Register or create the user first, then grant or revoke panel access:

```sh
php artisan admin:grant user@example.com
php artisan admin:revoke user@example.com
```

Authorization is checked by the `is_admin` attribute on the server. Do not
grant access to untrusted accounts.

## Email

Order email notifications are optional. If `ICE_ORDER_EMAIL` is configured, the
application attempts to notify the shop after saving the order; notification
transport failures do not roll back an order. The example configuration uses
the log mailer and does not send email to an external recipient.

## Project documentation

- [Backend handoff and route overview](BACKEND_NOTE.md)
- [Frontend/backend audit](FRONTEND_BACKEND_AUDIT.md)
- [Integration plan](INTEGRATION_PLAN.md)
- [Current test and environment status](BACKEND_TEST_REPORT.md)
- [Prompt 12 acceptance report](PROMPT_12_ACCEPTANCE_REPORT.md)
