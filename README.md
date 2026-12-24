# S A ORNAMENTS — Digital Jewellery Catalogue Website

A luxury, tablet-first digital jewellery showcase and showroom catalogue built with **Laravel 13, PHP 8.3, SQLite/MySQL, Bootstrap 5, and Font Awesome**. Designed exclusively for physical showroom presentation — featuring zero e-commerce clutter (no prices, no shopping cart, no checkout, no enquiry forms).

---

## Pre-Packaged for Zero-Error Hostinger Deployment
- **Auto-Bootstraps `.env`, `APP_KEY`, and SQLite Database (`bootstrap/app.php`):** On first boot or first `php artisan` command, if `.env` is missing, it is automatically created from `.env.example` with a secure random `APP_KEY`. If `database/database.sqlite` is missing, it is automatically copied from `database/starter.sqlite` (already migrated and seeded with your logo, banners, categories, showcase blocks, products, and admin account).
- **No `php artisan optimize:clear` or `key:generate` Errors:** `config/cache.php` and `config/session.php` default to `file` and `config/queue.php` defaults to `sync`, eliminating database cache failures before setup.
- **No `proc_open` Errors (`Process.php` line 147 fixed):** `composer.json` uses `App\Support\ComposerScripts::discoverPackages` (in-process discovery) and `vendor/` is synced with `composer.lock`.
- **No `npm run build` / Vite Errors (Step 6 & 7 fixed):** Prebuilt Bootstrap 5.3.3, Font Awesome 6.5.2, and custom CSS/JS live under `public/assets/`.
- **Works With or Without SSH / `storage:link`:** Built-in `/media/{path}` route serves uploaded files and starter assets automatically.

---

## Hostinger Shared Hosting Deployment (GitHub + Hostinger Git)

1. In **Hostinger hPanel → Advanced → PHP Configuration**, select **PHP 8.3**.
2. In **hPanel → Advanced → Git**, connect:
   - **Repository:** `https://github.com/mafiurislam/S-A-ORNAMENTS-JEWEARY.git`
   - **Branch:** `main`
3. Click **Deploy** — the site boots immediately with SQLite!
4. *(Optional via SSH)* If you run commands manually:
   ```bash
   php artisan optimize:clear
   php artisan key:generate --force
   ```
5. *(Optional: Switching to MySQL later)* Update `.env` with `DB_CONNECTION=mysql` and your Hostinger MySQL credentials, then import `database/sa_ornaments_hostinger.sql` in **phpMyAdmin** (or run `php artisan migrate --seed --force`).

---

## Admin Login Credentials (`/admin/login`)
- **Admin ID:** `admin12345` *(or Email: `Bhaiazim10@gmail.com`)*
- **Password:** `admin123`
*(Update anytime inside Admin Dashboard → Admin Profile.)*
