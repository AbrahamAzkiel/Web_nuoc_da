# Backend handoff

## Runtime and current database state

- Laravel 13, PHP 8.3 or later, MySQL, and PHP `ext-intl`.
- Local development uses the MySQL database `congty168`.
- Copy `.env.example` to `.env`, configure local values, and never commit `.env`.
- The last read-only MySQL migration check found 13 migrations applied and two
  pending: checkout metadata and product variants/availability. Neither pending
  migration has been applied; review and approve them before running migrations.
- Node.js v26.15.1/npm 11.21.3 are available; `npm ci` and Vite production build
  succeeded. The generated `public/build` and `node_modules` directories are
  ignored by Git. Restart an existing VS Code process if its terminal does not
  yet see the machine PATH update.
- Do not use `migrate:fresh` or `db:wipe` on a database containing data.

## Web application

The integrated Blade storefront includes:

| Route | Purpose | View |
| --- | --- | --- |
| `GET /` | Company home and featured products | `pages.home` |
| `GET /gioi-thieu` | Company introduction | `pages.about` |
| `GET /lien-he` | Contact information | `pages.contact` |
| `GET /san-pham` | Active product catalog | `products.index` |
| `GET /bang-gia` | Product prices by active specification; unconfigured specifications require contact | `products.prices` |
| `GET /san-pham/{slug}` | Active product detail | `products.show` |
| `GET /catalog/{category:slug}` | Category catalog | `categories.index` |
| `GET /quy-trinh` | Manual order and delivery steps | `pages.process` |
| `GET /khu-vuc-giao-hang` | Delivery coverage notice and business contact | `pages.delivery-areas` |
| `GET /gio-hang` | Cookie-backed cart | `cart.index` |
| `GET /yeu-thich` | Cookie-backed favorites | `favorites.index` |
| `GET /checkout`, `POST /checkout` | Guest or authenticated checkout | `orders.checkout` |
| `GET /dat-hang/thanh-cong` | Session-bound order confirmation | `orders.confirmation` |
| `GET /orders`, `GET /orders/{order}` | Authenticated order history | `orders.index`, `orders.show` |

Account routes are in `routes/auth.php`; JSON endpoints are under `/api`.
Controllers and route names are defined in `routes/web.php` and
`routes/auth.php`. Private order data is scoped to the authenticated user.

## Data and seeders

`CompanyProfile` contains the company name, tagline, introduction, about text,
address, phone, email, website, and optional tax code.

Product identity, category, brand, descriptions, legacy price fields, and
`quantity` remain in place. The existing 11 products retain four fixed
product-level price pairs, four categories, and the Sài Gòn ICE brand. Those
legacy prices are no longer used for storefront pricing or checkout: each
orderable price must belong to an explicitly configured product specification.
No specifications are backfilled or seeded automatically, so products without
an active, priced specification require contact until an Admin configures one.

The pending additive migration creates `product_variants`, adds product-level
`availability_status`, and adds nullable specification references/snapshots
to `order_items`. Availability is independent of the legacy `quantity` column;
quantity values are preserved but never used for stock checks or decremented.
Product availability is shared by all specifications, and each specification
has its own active flag and prices. The migration defaults existing products
to the previously supplied "Sẵn hàng (Sản xuất 24/7)" state. It does not insert
variant rows or alter existing commercial data. The separate checkout metadata
migration for delivery area, notes, and request idempotency is still pending.

The cookie-backed cart stores product and specification IDs plus a price
snapshot used only to detect changes. Current prices are always reloaded from
the database; a changed price is shown to the customer and requires explicit
confirmation at checkout. Old product-only cart cookies are rejected with a
message asking the customer to add the specification again.

The cart API now requires `product_id` and `variant_id` when adding an item;
update/delete operations also identify the variant. Responses include both IDs
(`id` remains an alias for the variant ID) so callers can distinguish multiple
specifications belonging to one product.

The current product inventory, saved commercial values, and intentionally
blank numeric fields are documented in [BACKEND_TEST_REPORT.md](BACKEND_TEST_REPORT.md)
and [product_commercial_data_template.csv](database/templates/product_commercial_data_template.csv).

`DatabaseSeeder` runs `CompanyProfileSeeder` and `ProductSeeder`. They use
`updateOrCreate` and update their managed fields; do not rerun them on a
populated database without reviewing those changes.

## Admin and operations

Filament is available at `/admin`. `users.is_admin` controls server-side panel
access. Grant or revoke access for an existing account with:

```sh
php artisan admin:grant user@example.com
php artisan admin:revoke user@example.com
```

The Product resource manages per-product specifications, prices, active state,
and display order. Deleting a specification referenced by an order is blocked.
Product-level `quantity`, `price`, and `sale_price` remain in the database but
are not edited as inventory/pricing controls in Filament. The Order resource
shows immutable specification/price snapshots and supports valid manual status
transitions. Order email is optional and transport delivery is not verified.
Build frontend assets with Vite before serving the storefront.

The current MySQL database has no user or order records, so authorized Admin
runtime behavior has not been exercised against that database. Filament access
and order management are covered by isolated SQLite feature tests.

See [BACKEND_TEST_REPORT.md](BACKEND_TEST_REPORT.md) for verified environment
status and outstanding prerequisites, and [INTEGRATION_PLAN.md](INTEGRATION_PLAN.md)
for integration scope and decisions.
