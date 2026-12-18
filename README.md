# DIS Signature Hair & Beauty Salon – Website

Web Technologies semester project: a booking website for a hair & beauty salon in Auckland, New Zealand.
One Laravel app with two parts:

- **Customer website** – services, packages, offers, team, gallery, FAQ, contact form, online booking, "manage my booking" and customer reviews.
- **Admin panel** (`/admin`) – manage services, staff, opening hours, bookings, customers, messages, reviews, settings and site photos.

Built with HTML, CSS, vanilla JavaScript, Bootstrap 5 (stored locally), PHP 8.3+, Laravel 13 (Blade) and MySQL.
No front-end framework and no build step: CSS and JS are plain files in `public/`.

## Team

| Name | Part |
|---|---|
| Muhammad Shameer | Customer website (public pages, booking flow, contact form, site tests) |
| Team partner | Admin panel, database (migrations, models, seeders) and shared services |

## Setup (Windows + XAMPP)

1. Install **XAMPP** (Apache + MySQL, PHP 8.3 or newer) and **Composer**. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Create an empty database called `salon_db` in phpMyAdmin (collation `utf8mb4_unicode_ci`).
3. Get the code and install the PHP packages:
   ```bash
   git clone https://github.com/M-Shameer/DS-Signature-salon-website.git
   cd DS-Signature-salon-website
   composer install
   ```
4. Make your own `.env` and an app key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
5. Edit `.env` (it is never committed to Git):
   ```dotenv
   APP_URL=http://localhost:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=salon_db
   DB_USERNAME=root
   DB_PASSWORD=
   ADMIN_NAME="Salon Administrator"
   ADMIN_EMAIL=your-admin@example.com
   ADMIN_PASSWORD=choose-12-or-more-characters
   ```
6. Create the tables, the first admin user and the demo content:
   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   php artisan db:seed --class=SiteDemoSeeder
   ```
   `SiteDemoSeeder` fills services, packages, offers, staff, gallery, testimonials, FAQs, settings and opening hours.
   Run it only on a fresh database: rows with the same slug are overwritten.
7. Make uploaded images (logo, staff photos, gallery) visible on the website:
   ```bash
   php artisan storage:link
   ```
8. Start the app and open it:
   ```bash
   php artisan serve
   ```
   - Website: <http://localhost:8000>
   - Admin panel: <http://localhost:8000/admin> (log in with `ADMIN_EMAIL` / `ADMIN_PASSWORD`)

### Tests and code style

```bash
php artisan test          # feature tests (they use their own test database, your data is safe)
./vendor/bin/pint         # PSR-12 code style
```

## Project structure

```
salon/
├── app/
│   ├── Http/
│   │   ├── Controllers/          customer site: Home, Service, Booking, Contact, Page, Sitemap
│   │   ├── Controllers/Admin/    admin panel controllers
│   │   ├── Requests/             form validation (booking, contact, booking lookup)
│   │   └── Middleware/           admin check, security headers, site settings
│   ├── Models/                   Service, Package, Offer, Staff, Booking, Customer, ContactMessage, …
│   ├── Services/                 BookingService, SlotService, PricingService, SettingService, ActivityLogger
│   ├── Support/Site/             small helpers for the website (NZ phone format, salon links, photos)
│   └── View/Components/Site/     Blade component classes (logo, footer, social links, JSON-LD)
├── database/
│   ├── migrations/               table definitions
│   └── seeders/                  AdminUserSeeder, SiteDemoSeeder, …
├── public/
│   ├── css/style.css             all website styles
│   ├── js/app.js, booking.js     website JavaScript (menu, filters, lightbox, booking steps)
│   ├── images/site/, fonts/      logos, demo photos, local fonts
│   └── vendor/                   Bootstrap 5 + Bootstrap Icons (no CDN)
├── resources/views/
│   ├── layouts/                  app (website) and admin layouts
│   ├── pages/, booking/          website pages
│   ├── components/site/          reusable website components
│   ├── admin/                    admin panel pages
│   └── errors/                   404 / 419 / 429 / 500 pages
├── routes/
│   ├── web.php                   website routes
│   └── admin.php                 admin routes (/admin/*)
├── tests/Feature/
│   ├── Site/                     website tests
│   └── Admin/                    admin tests
└── docs/                         guides, security checklist, partner requests
```

Request flow example (booking): `POST /book` → `routes/web.php` → `StoreBookingRequest` (validation)
→ `BookingController@store` → `BookingService::create()` (slot check + server price in a transaction)
→ `Booking` model → redirect to the confirmation page.

## Booking emails (project note)

- A new booking (online, phone or walk-in) emails the salon: `salon_email` from the admin settings, or `ADMIN_EMAIL` from `.env` if that is empty.
- When the admin sets a booking to **cancelled**, a reason is required and the customer gets an email with that reason (only if they gave an email).
- Emails are sent after the booking is saved. If sending fails, the error is written to `storage/logs/laravel.log` and the booking still works.
- **Local development keeps `MAIL_MAILER=log`** in `.env`: no real email is sent, the full message is written to `storage/logs/laravel.log`. Set real SMTP details only on the live server.

## Security

The main protections (full list with files in [docs/security-checklist.md](docs/security-checklist.md)):

- **CSRF** tokens on every form and `fetch()` POST; GET requests never change data.
- **Validation** with Form Requests; only validated fields are saved.
- **XSS**: all output escaped with `{{ }}`; strict **Content-Security-Policy** (no inline scripts or styles).
- **SQL injection**: Eloquent / Query Builder only.
- **Prices** are always calculated on the server; slots are re-checked inside a database transaction (no double bookings).
- **Rate limits** on booking, slot/price lookups, booking lookup, contact form and admin login; **honeypot** fields against spam bots.
- **Privacy**: a booking is shown only for the correct reference **and** phone number; no personal data in URLs.
- **Admin panel** only for active admin users; passwords hashed; uploads limited to images.
- Live server: `APP_DEBUG=false`, HTTPS, strong admin password, secrets only in `.env`.

## More documentation

- [docs/customer-side-guide.md](docs/customer-side-guide.md) – how the customer website works (request flows, design system, viva notes)
- [docs/security-checklist.md](docs/security-checklist.md) – security table for the whole app
- [docs/partner-requests.md](docs/partner-requests.md) – what the customer side asked from the admin side, and status
- [docs/photo-credits.md](docs/photo-credits.md) – credits for the demo photos
