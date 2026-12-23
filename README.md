# S A ORNAMENTS — Digital Jewellery Catalogue Website

A luxury, tablet-first digital jewellery showcase and showroom catalogue built with **Laravel, PHP 8.3, MySQL, Bootstrap 5, and Font Awesome**. Designed exclusively for physical showroom presentation — featuring zero e-commerce clutter (no prices, no shopping cart, no checkout, no enquiry forms).

---

## Key Features

### Public Showroom Catalogue
- **Luxury Sticky Header**: Brand logo (or bespoke monogram fallback), company name, and clean navigation (`Home`, `All Collections`, `About Us`, `Contact Information`).
- **Hero Banner Slider**: Supports 5 to 18 banners with desktop/mobile responsive imagery, smooth transitions, manual controls, indicators, and optional CTA buttons.
- **New Arrivals Showcase**: Highlights curated new arrivals with a dedicated badge and a "View All Jewellery" link.
- **All Jewellery Collection**: Responsive tablet-friendly product grid with search by product name/code/collection, category filtering pills, and pagination.
- **Individual Jewellery Presentation Page**: High-resolution studio photography, multi-image gallery thumbnails, hover zoom, full-screen zoomable lightbox, general information, and dynamic jewellery specifications (automatically hiding any empty fields).

### Secure Admin Dashboard (`/admin/login`)
- **Default Credentials**:
  - **Admin ID**: `admin12345` (or Email: `Bhaiazim10@gmail.com`)
  - **Password**: `admin123`
  - *(Change immediately after first login via **Admin Profile**)*
- **Jewel-Toned Overview**: Total Products, Active Products, New Arrivals, Total Categories, and Active Banners.
- **Full Product CRUD**: Basic details, 16+ optional jewellery specifications, main image + multi-image gallery upload or URL input, active & new-arrival toggles.
- **Category Management**: Dynamic categories (14 pre-seeded), image upload/URL, sort order, active toggle.
- **Banner Management**: Up to 18 banners, desktop + mobile image upload or URL input with live preview, display position reordering, active toggle.
- **Company Settings & Branding**: Upload/replace company logo & favicon, edit phone, email, address, about narrative, and footer copyright.

---

## Prebuilt Frontend Assets (Zero Node/npm Required on Production)
Bootstrap 5.3.3, Font Awesome 6.5.2, and all custom luxury CSS/JS files are prebuilt and stored under `public/assets/`. Hostinger shared hosting does **not** require Node.js or `npm install`.

---

## Hostinger Shared Hosting Deployment Guide (GitHub + Hostinger Git)

### 1. Required PHP Version & Extensions
In Hostinger **hPanel → Advanced → PHP Configuration**, select **PHP 8.2 or 8.3** and ensure these extensions are enabled:
- `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo`, `gd`, `curl`, `tokenizer`, `xml`, `ctype`, `bcmath`, `zip`

### 2. Push Code to GitHub
Never commit `.env` or `/vendor` (`.gitignore` already excludes them):
```bash
git init
git add .
git commit -m "Initial S A ORNAMENTS Digital Jewellery Catalogue"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/sa-ornaments.git
git push -u origin main
```

### 3. Deploy via Hostinger Git Integration
1. Create a MySQL database and user in Hostinger **hPanel → Databases → Management**.
2. In **hPanel → Advanced → Git**, connect your GitHub repository (`main` branch).
   - **Recommended Document Root**: Set the domain's document root to `public/` (or deploy to `public_html`, where the included root `.htaccess` protects sensitive directories and routes traffic to `public/`).
3. Copy `.env.example` to `.env` on Hostinger (via File Manager or SSH) and update:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=u123456_saornaments
   DB_USERNAME=u123456_admin
   DB_PASSWORD=your_strong_password

   FILESYSTEM_DISK=public
   ```

### 4. Install Composer Dependencies & Initialize Database
Run via Hostinger SSH (if SSH is available on your plan):
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### If SSH Is Limited on Shared Hosting
- Run `composer install --no-dev --optimize-autoloader` locally, zip/upload `vendor/` via Hostinger File Manager (or deploy with `vendor/` if needed), and generate an `APP_KEY` locally using `php artisan key:generate --show` then paste it into `.env`.
- Ensure `storage/` and `bootstrap/cache/` have `775` (or `755`) write permissions.
- Even if `php artisan storage:link` cannot create a symlink on your shared host, the application includes a built-in `/storage/{path}` fallback route that securely serves uploaded images from `storage/app/public/`.

---

## Local Development Verification
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```
Then visit:
- Public Catalogue: `http://127.0.0.1:8000`
- Admin Dashboard: `http://127.0.0.1:8000/admin/login`
