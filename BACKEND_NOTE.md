# Backend handoff

## Runtime and database

- Laravel 13, PHP 8.3 or later.
- Local development uses MySQL from XAMPP and database `congty168`.
- Copy `.env.example` to `.env` and set local credentials; never commit `.env`.
- Run `php artisan migrate --seed` for a new local database. Do not use
  `migrate:fresh` on a database with data.
- The company profile is global. Products intentionally have no foreign key to
  `company_profiles`.

## Routes and Blade data contract

| Route | Controller | View | Data passed to the view |
| --- | --- | --- | --- |
| `GET /` | `HomeController` | `pages.home` | `companyProfile`, `featuredProducts` |
| `GET /gioi-thieu` | `AboutController` | `pages.about` | `companyProfile` |
| `GET /lien-he` | `ContactController` | `pages.contact` | `companyProfile` |
| `GET /san-pham` | `ProductController@index` | `products.index` | `companyProfile`, paginated `products` |
| `GET /san-pham/{slug}` | `ProductController@show` | `products.show` | `companyProfile`, `product` |

Product queries include only records with `is_active = true`. Product detail
routes use the slug and return 404 for missing or inactive products.

## Data models

`CompanyProfile` contains `name`, `tagline`, `introduction`, `about`, `address`,
`phone`, `email`, `website`, and optional `tax_code`. The `about` content also
contains the fictional company's history, vision, mission, and core values.

`Product` contains `name`, `slug`, `summary`, `description`, `image_path`,
`is_featured`, `is_active`, and `sort_order`. Product names, descriptions, slugs,
images, and status are managed by `ProductSeeder`; there is no price or ordering
functionality.

## Sample company contact data

- Phone: `0000000168` (fictional placeholder)
- Email: `lienhe@saigonice.example` (reserved example domain)
- Website: `https://saigonice.example` (reserved example domain)

The Blade view files are frontend work. Controllers currently expect the view
names listed above; the frontend can implement those views using the documented
data contract.
