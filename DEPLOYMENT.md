# Shared-Hosting Deployment Guide — ReCircle Waitlist (Laravel)

This guide explains how to deploy the ReCircle landing page + waitlist to any shared hosting (cPanel, Hostinger, Namecheap, Bluehost, A2 Hosting, GoDaddy cPanel, etc.).

- **PHP required:** 8.1, 8.2, or 8.3
- **Database:** MySQL (recommended) OR SQLite (included)
- **No command line required** — you can do everything from cPanel File Manager + phpMyAdmin.
- Tailwind is loaded via CDN, so **no Node.js / npm build step** is needed.

---

## 🚀 Option A — Subdomain deployment (easiest, recommended)

Use this if you want `recircle.yourdomain.com`.

### Step 1 — Create a subdomain
1. In cPanel → **Subdomains** → create `recircle.yourdomain.com`.
2. When creating it, cPanel will ask for a **Document Root**. Set it to:
   `public_html/recircle/public`

### Step 2 — Upload the files
1. Unzip `recircle-shared-hosting.zip` on your computer. You'll get a folder named `recircle/`.
2. In cPanel → **File Manager** → go to `public_html/`.
3. Upload the entire `recircle/` folder into `public_html/` (so you end up with `public_html/recircle/`, and inside it: `app/`, `public/`, `vendor/`, `.env.example`, etc.).
   - Easiest: upload `recircle-shared-hosting.zip` to `public_html/`, then right-click → **Extract**.

### Step 3 — Create the database
1. In cPanel → **MySQL Databases**:
   - Create database: e.g. `yourcpanel_recircle`
   - Create user: e.g. `yourcpanel_recircle`
   - **Add user to database** with ALL PRIVILEGES
2. Go to **phpMyAdmin** → select the new database → **Import** → upload `public_html/recircle/database/mysql-schema.sql` → Go.

### Step 4 — Configure `.env`
1. In File Manager, go to `public_html/recircle/`.
2. Copy `.env.example` → rename copy to `.env`.
3. Right-click `.env` → **Edit** → fill in:
   ```
   APP_URL=https://recircle.yourdomain.com
   APP_DEBUG=false
   RECIRCLE_ADMIN_KEY=pick-a-long-random-string-here
   DB_DATABASE=yourcpanel_recircle
   DB_USERNAME=yourcpanel_recircle
   DB_PASSWORD=the-password-you-set
   ```
4. Save.

### Step 5 — Generate the app key
Easiest: visit `https://laravel-encryption-key-generator.vercel.app/` (or any base64 32-byte generator), copy the generated `base64:...` string, paste it as `APP_KEY=base64:xxx` in `.env`.

**Or** if you have SSH/Terminal access in cPanel:
```bash
cd ~/public_html/recircle
php artisan key:generate
```

### Step 6 — Set folder permissions
In File Manager, right-click each of these folders → **Change Permissions** → set to `775` (or `755`):
- `storage/`
- `storage/framework/`
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `storage/logs/`
- `bootstrap/cache/`

### Step 7 — Test
1. Open `https://recircle.yourdomain.com` — you should see the landing page.
2. Submit the form with your email → should show success banner.
3. Visit `https://recircle.yourdomain.com/admin/waitlist?key=your-admin-key` → should see your signup.
4. Click **Download CSV** → downloads the list.

✅ Done.

---

## 🌐 Option B — Root domain deployment (`yourdomain.com`)

Use this if you want the site to serve at the bare domain (no subdomain).

Shared hosting serves `public_html/` as the web root, but Laravel's web root is `public/`. So we split the app:

### Step 1 — Upload
1. In File Manager, in your home folder (one level above `public_html/`), create a folder `recircle-app/`.
2. Upload everything from the unzipped `recircle/` folder **except** the `public/` folder into `~/recircle-app/`.
   - So `~/recircle-app/` contains `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`, `vendor/`, `artisan`, `composer.json`, `.env.example`, etc.
3. Upload the contents of `public/` (not the folder itself — its contents) into `public_html/`.
   - So `public_html/` now contains `index.php`, `.htaccess`, `favicon.ico`, `robots.txt`.

### Step 2 — Patch `public_html/index.php`
Open `public_html/index.php` and change the two `require` lines so they point up to `~/recircle-app/`:

```php
// OLD
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// NEW
require __DIR__.'/../recircle-app/vendor/autoload.php';
$app = require_once __DIR__.'/../recircle-app/bootstrap/app.php';
```

### Step 3
Same as Option A, Steps 3–6, but `.env` lives in `~/recircle-app/.env` and `APP_URL=https://yourdomain.com`.

### Step 4 — Test
Open `https://yourdomain.com`.

---

## 💾 Using SQLite instead of MySQL (optional, easiest)

If your shared host is cheap and you don't want to set up MySQL:
1. In `.env`, set:
   ```
   DB_CONNECTION=sqlite
   ```
   and **comment out / delete** the `DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD` lines.
2. The zip already includes an empty `database/database.sqlite` with the schema applied.
3. Make sure `database/database.sqlite` has write permissions (644 or 664).

You're good. Landing page works without MySQL.

---

## 🔒 Post-launch checklist

- [ ] Change `RECIRCLE_ADMIN_KEY` to something long and random (e.g. 40+ chars).
- [ ] Set `APP_DEBUG=false` in `.env` (hides errors from visitors).
- [ ] Add your Google Analytics / Plausible / Meta Pixel script inside `resources/views/landing.blade.php` before `</head>`.
- [ ] Point a fresh domain (e.g. recircle.store, recircletheme.com) at the hosting via A/CNAME records.
- [ ] Run through the form on mobile to verify.
- [ ] Set up a weekly email to yourself with the CSV export.
- [ ] Announce in 3 refurbished-Shopify communities (see GTM plan in spec doc).

---

## 📧 Where to view signups

- **Admin panel:** `https://yourdomain.com/admin/waitlist?key=YOUR-ADMIN-KEY`
- **CSV export:** `https://yourdomain.com/admin/waitlist.csv?key=YOUR-ADMIN-KEY`
- **Direct DB:** cPanel → phpMyAdmin → `waitlist_entries` table

---

## 🛟 Troubleshooting

| Problem | Fix |
|---|---|
| 500 error | Check `storage/logs/laravel.log` (via File Manager). 99% of the time it's `.env` missing or `storage/` not writable. |
| "No application encryption key" | You forgot Step 5. Set `APP_KEY=base64:...` in `.env`. |
| "SQLSTATE connection refused" | Double-check `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`. On most shared hosts `DB_HOST=localhost`. |
| Landing page loads but CSS is broken | You're using Tailwind via CDN — make sure your host allows outbound HTTPS from the browser to `cdn.tailwindcss.com`. It always does. Hard-refresh (Ctrl+Shift+R). |
| Admin page shows "Invalid admin key" | The `?key=` in your URL doesn't match `RECIRCLE_ADMIN_KEY` in `.env`. Make sure `.env` is saved and there's no trailing whitespace. |
| "Page Not Found" on `/admin/waitlist` | Your host is not following `.htaccess`. Make sure `AllowOverride All` is enabled (cPanel hosts always do), and that `public_html/.htaccess` (or `public/.htaccess` for Option A) exists and wasn't stripped by the upload. |

---

## 🧪 Local development (optional)

If you want to change the design locally before uploading:
```bash
cd recircle
composer install
php artisan key:generate
php artisan migrate
php artisan serve
# Open http://localhost:8000
```
Requires PHP 8.1+ and Composer.

---

Made with care for mrshahbaz46. Ship it. 🌱
