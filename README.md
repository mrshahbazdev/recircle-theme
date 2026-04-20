# ReCircle — Waitlist & Landing Page

The validation landing page for the ReCircle Shopify theme (for refurbished & circular commerce).

- Laravel 10 · PHP 8.1+
- Tailwind via CDN (no Node/npm build)
- MySQL or SQLite
- Admin panel + CSV export at `/admin/waitlist?key=...`

## Deploy to shared hosting

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for full step-by-step cPanel guide.

## Local dev

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Open http://localhost:8000.

## Where to edit

- Landing page copy: `resources/views/landing.blade.php`
- Admin page: `resources/views/admin.blade.php`
- Form handling: `app/Http/Controllers/WaitlistController.php`
- DB schema: `database/migrations/*_create_waitlist_entries_table.php`
- Routes: `routes/web.php`
