<h1 align="center">Cửa hàng nước đá - Laravel</h1>

## 🔵 About project

Vietnamese ice shop with Laravel Blade and a Filament admin panel. The sample catalog includes ice cubes, ball ice, and ice blocks; update its product records and prices for your business before launch.

Will use some features, such as:

- Catalog pages for categories and products, favorites, cart checkout, and quick orders.
- Orders and customer details are stored in the database; admins can update order status.
- Filament admin at `/admin` for products, stock, categories, orders, customers, and homepage/contact content.
- Site authentication with Laravel Breeze and admin access controlled by Spatie permissions.

## 🔵 Installation
- Install Redis for horizon
- Install DB (mysql/postgres)
- Copy from .env.example and create a new .env file. In it we register a connection to the database
- Run the commands:
### Backend
```
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan db:seed
php artisan serve
```
The sample ice catalog and default homepage settings are seeded on a fresh database. Set `ICE_ORDER_EMAIL` and configure Laravel mail in `.env` to receive order notifications. Homepage copy and contact details can be edited in the admin panel.
On a local development database, the seeder creates `admin@ice-shop.test`; set `ICE_SHOP_ADMIN_PASSWORD` before seeding. An unset password is reported as an error instead of creating an account with a default credential.

The storefront uses Blade templates in `resources/views/TrangChu` and admin-only templates in `resources/views/admin`; authentication, account, checkout, and error pages remain grouped under the storefront because active routes use them. A static stylesheet in `public/css` serves the pages; Node/Vite is not required.
Set `ICE_SHOP_NAME` to change the storefront name. Legacy `ICE_SHOP_PHONE`, `ICE_SHOP_ZALO_URL`, `ICE_SHOP_ADDRESS`, and `ICE_SHOP_SERVICE_AREA` values remain as fallbacks until homepage settings are filled in.

The active catalog uses categories and products; orders, customers, and homepage settings use their own tables. Retired catalog tables are removed by a cleanup migration.

## 🔵 Dev tips

### Permissions
Without going into bash, just in the project folder for the first time give the perms
```
sudo chmod -R 777  ./
```

### Docker
```
docker-compose build --no-cache
docker-compose up --build --force-recreate --no-deps
docker-compose down
docker-compose up -d
docker exec -it project_name_app bash
systemctl restart docker
```

### Aliases Mac OS
For those new to creating bash aliases, the process is pretty simple.
First, open up the ~/.zshrc file in a text editor that is found in your home directory.
Uncomment or add the following lines:
```
cd ~ 
open .zshrc
```
Paste text alias `.zshrc` and save file:
```
alias a="php artisan"
```
Reopen terminal
