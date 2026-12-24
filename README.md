# S A ORNAMENTS — Digital Jewellery Catalogue Website

A luxury, tablet-first digital jewellery showcase and showroom catalogue built with **Laravel 13, PHP 8.3, MySQL, Bootstrap 5, and Font Awesome**. Designed exclusively for physical showroom presentation — featuring zero e-commerce clutter (no prices, no shopping cart, no checkout, no enquiry forms).

---

## Pre-Packaged for Zero-Error Hostinger Deployment
- **No `proc_open` Errors (`Process.php` line 147 fixed):** `composer.json` uses `App\Support\ComposerScripts::discoverPackages` (in-process discovery) and production `vendor/` is synced directly with `composer.lock` (`require-dev` emptied), so Hostinger's Composer install step completes with zero subprocess calls.
- **No `npm run build` / Vite Errors (Step 6 & 7 fixed):** Bootstrap 5.3.3, Font Awesome 6.5.2, and all custom CSS/JS are prebuilt under `public/assets/`. `package.json` + `package-lock.json` are included as zero-dependency stubs so automated `npm install` / `npm ci` / `npm run build` steps pass instantaneously.
- **Works With or Without SSH / `storage:link`:** Built-in `/media/{path}` route serves both uploaded files from `storage/app/public/` and starter media from `database/seeders/assets/`.
- **Root `.htaccess` Included:** Allows `/.well-known/` for Hostinger Free SSL, protects `.env` and internal folders, and routes traffic to `public/` even if the domain Document Root is `public_html`.

---

## Hostinger Shared Hosting Deployment (GitHub + Hostinger Git)

### 1. Set PHP Version in Hostinger hPanel
In **Hostinger hPanel → Advanced → PHP Configuration**, select **PHP 8.3** (with `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo`, `gd`, `curl`, `tokenizer`, `xml`, `ctype`, `zip`).

### 2. Connect GitHub in Hostinger Git
1. In **hPanel → Advanced → Git**, enter repository URL:
   `https://github.com/mafiurislam/S-A-ORNAMENTS-JEWEARY.git`
   Branch: `main`
2. Click **Deploy** (auto-deployment runs cleanly without Step 6 / Step 7 errors).

### 3. Configure `.env` on Hostinger
In **hPanel → File Manager**, copy `.env.example` to `.env` and set:
```env
APP_NAME="S A ORNAMENTS"
APP_ENV=production
APP_KEY=base64:YOUR_32_BYTE_APP_KEY
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_hostinger_db_name
DB_USERNAME=your_hostinger_db_user
DB_PASSWORD=your_hostinger_db_password

SESSION_DRIVER=file
CACHE_STORE=file
FILESYSTEM_DISK=public
```
*(You can generate an `APP_KEY` locally using `php artisan key:generate --show`.)*

### 4. Initialize Database (Choose SSH OR phpMyAdmin)
- **Without SSH (phpMyAdmin):** Open **hPanel → Databases → phpMyAdmin → Import**, select `database/sa_ornaments_hostinger.sql`, and click **Go**. Your site goes live immediately!
- **With SSH:**
  ```bash
  php artisan key:generate --force
  php artisan migrate --seed --force
  php artisan storage:link
  php artisan config:cache
  php artisan route:cache
  ```

---

## Admin Login Credentials (`/admin/login`)
- **Admin ID:** `admin12345` *(or Email: `Bhaiazim10@gmail.com`)*
- **Password:** `admin123`
*(Update anytime inside Admin Dashboard → Admin Profile.)*
