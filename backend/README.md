# Supra website (Laravel)

The Supra site with a database, a working quote form and an admin panel at `/admin`. Laravel 13, PHP 8.3+.

- **Deploying:** from GitHub with the cPanel Terminal, see [DEPLOY-GITHUB.md](DEPLOY-GITHUB.md); by zip upload, see [DEPLOY-CPANEL.md](DEPLOY-CPANEL.md)
- **Public pages:** `resources/views/pages`, shared header and footer in `resources/views/layouts/site.blade.php`
- **Admin:** `app/Http/Controllers/Admin`, `resources/views/admin`
- **Industry kits and the selection table:** the `kits` list in `config/supra.php`

## Running locally

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan supra:admin you@example.com
php artisan serve
```

Locally the site uses SQLite, and emails are written to `storage/logs` instead of being sent.

## Tests

```sh
php artisan test
```
