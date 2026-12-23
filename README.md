<img alt="img" src="./public/img/readme/logo.svg" style="display: block; margin: 0 auto; padding-top: 20px"/>
<img width="200" alt="img" src="./public/img/readme/girl-training.svg" style="display: block; right: 0; top: 0; position: absolute";/>

<h1 align="center" style="color: dodgerblue">Cửa hàng nước đá - Laravel</h1>

## 🔵 About project

Vietnamese ice shop with Laravel Blade and a Filament admin panel. The sample catalog includes ice cubes, ball ice, and ice blocks; update its product records and prices for your business before launch.

Will use some features, such as:

- Authentication with Laravel Breeze for site
- Separate admin panel auth /admin/login using Laravel Filament.
- Spatie permissions. Only user with role Admin has access to admin panel. See UserSeeder generate a few test users with role Admin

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
php artisan app:elastic-add-index-product
php artisan serve
php artisan horizon
```
The sample catalog is seeded in Vietnamese on a fresh database. Configure `ICE_ORDER_EMAIL` and Laravel's mail settings in `.env` to receive quick-order requests. The Elasticsearch indexing command requires Elasticsearch to be configured and running.

The storefront uses Blade templates and a static stylesheet in `public/css`; Node/Vite is not required to serve its pages. Existing Vue source files are retained for rollback in `backup/vue-to-blade-20261221-2045`.
Set `ICE_SHOP_PHONE`, `ICE_SHOP_ZALO_URL`, `ICE_SHOP_ADDRESS`, and `ICE_SHOP_SERVICE_AREA` in `.env` to show the shop's real contact and delivery details; empty values keep those details hidden rather than displaying placeholders.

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
