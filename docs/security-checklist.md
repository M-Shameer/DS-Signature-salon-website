# Security checklist

One table for the whole app: the **customer website** (Shameer) and the **admin panel** (partner).
Status: **Done** = built and covered by a test or a check in the code; **Live** = must be set on the live server.
Tests are in `tests/Feature/Site/` (customer) and `tests/Feature/Admin/` (admin). `SecurityTest.php` covers the cross-cutting checks.

## Customer website

| # | Item | How it is handled | File(s) | Status |
|---|---|---|---|---|
| C1 | CSRF | `@csrf` in every form; `fetch()` sends `X-CSRF-TOKEN` from the `<meta>` tag; GET routes never change data | `resources/views/**`, `public/js/booking.js`, `routes/web.php` | Done |
| C2 | Validation | One Form Request per form with strict rules; controllers use `$request->safe()` / `validated()`, never `all()` | `app/Http/Requests/StoreBookingRequest.php`, `StoreContactRequest.php`, `LookupBookingRequest.php` | Done |
| C3 | XSS | Only `{{ }}` in views (no `{!! !!}` except the escaped `nl2br(e())` text in C19); map iframe uses the validated `map_url` setting only | `resources/views/**` | Done |
| C4 | SQL injection | Eloquent and Query Builder only; no raw SQL with user input | `app/Http/Controllers/*.php`, `app/Services/**` | Done |
| C5 | Price integrity | Price, discount and total come from `PricingService::calculate()` on the server; any price sent by the browser is ignored | `app/Services/PricingService.php`, `BookingService::create()` | Done |
| C6 | No double bookings | Slot re-checked inside a DB transaction with `lockForUpdate()` before the booking is saved | `app/Services/BookingService.php` | Done |
| C7 | Rate limits | `throttle` on booking submit (5/min), slot + price JSON (60/min), booking lookup and cancel (5/min), contact form (3/min) | `routes/web.php` | Done |
| C8 | Spam | Hidden honeypot field `website` must be empty on booking and contact forms; it is never saved | `StoreBookingRequest.php`, `StoreContactRequest.php` | Done |
| C9 | Booking privacy | Lookup needs reference **and** phone; one generic error for any mismatch; confirmation page opens only in the session that booked | `BookingService::findForCustomer()`, `BookingController.php` | Done |
| C10 | No personal data in URLs or logs | Phone/email only in POST bodies; contact messages are saved to the database, not written to the log | `routes/web.php`, `ContactController.php` | Done |
| C11 | Blocked customers | `is_blocked` customers cannot book online | `BookingService::create()` | Done |
| C12 | JSON routes | Inputs validated; only the needed fields returned (`slots`, price numbers), never full models | `BookingController@slots`, `@price` | Done |
| C13 | Odd URLs and parameters | Unknown slugs/references give 404; array or garbage parameters give 404/422, never 500 | `SecurityTest.php` | Done |
| C14 | Content-Security-Policy | `script-src 'self'`, `style-src 'self'`, only Google Maps in `frame-src`; no inline JS/CSS; plus `nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy` | `app/Http/Middleware/SiteSecurityHeaders.php` | Done |
| C15 | External links | `target="_blank"` links use `rel="noopener noreferrer"` | `resources/views/layouts/app.blade.php`, `components/site/**` | Done |
| C16 | Error pages | Custom 404/419/429/500 pages in the site style, nothing technical shown | `resources/views/errors/**` | Done |
| C17 | No secrets in code | Settings and credentials come from `.env` (not in Git); `.env.example` has empty values | `.env.example`, `.gitignore` | Done |
| C18 | Customer reviews | Only for a **completed** booking, proved by reference **and** phone; one review per booking (unique `booking_id`); one generic error for every refusal; honeypot; `throttle:3,1`; saved as not approved until the admin approves it; only first name + initial is published | `ReviewController.php`, `StoreReviewRequest.php`, `routes/web.php`, `CustomerReviewTest.php` | Done |
| C19 | Content settings (hero, about, policy text) | Admin text is escaped with `e()` first, then `nl2br()` adds line breaks: the only `{!! !!}` in the site, and it never prints raw input; empty settings fall back to built-in text | `app/Support/Site/SiteText.php`, `pages/home`, `about`, `policies` views, `ContentSettingsTest.php` | Done (branch `feature/content-settings`, not yet in `develop`) |

## Admin panel

| # | Item | How it is handled | File(s) | Status |
|---|---|---|---|---|
| A1 | Admin only | All `/admin/*` routes behind `auth` + `admin` middleware; guests → `/admin/login`, staff role → 403 | `routes/admin.php`, `app/Http/Middleware/EnsureAdmin.php` | Done |
| A2 | Login | Login throttled (5/min); only `is_active` users; session regenerated on login, invalidated + new token on logout | `app/Http/Controllers/Admin/AdminAuthController.php` | Done |
| A3 | Passwords | Stored hashed (`'password' => 'hashed'` cast, `Hash::make`); first admin comes from `.env` and needs 12+ characters | `app/Models/User.php`, `database/seeders/AdminUserSeeder.php` | Done |
| A4 | Validation | Every create/update action validates its input; settings URLs must be `https://` (map must be a Google Maps link) | `app/Http/Controllers/Admin/**` | Done |
| A5 | File uploads | `image` + `mimes:jpg,jpeg,png,webp` + max size; stored on the `public` disk with random names | `SettingController.php`, `GalleryImageController.php`, `OfferController.php`, `PackageController.php` | Done |
| A6 | Booking rules | Admin bookings use the same `BookingService` (slot check, server price, transaction) | `AppointmentController.php`, `app/Services/BookingService.php` | Done |
| A7 | Audit trail | Important actions (deletes, online cancellations) are written to `activity_logs` | `app/Services/ActivityLogger.php` | Done |
| A8 | Headers | Strict CSP on `/admin`, `nosniff`, `X-Frame-Options: DENY`, `Cache-Control: no-store` | `app/Http/Middleware/AdminSecurityHeaders.php` | Done |
| A9 | Mark-as-read / delete | Only by explicit POST/PATCH/DELETE with CSRF, never by opening a page | `ContactMessageController.php` | Done |
| A10 | Booking emails | Sent only after the booking transaction; a mail error is logged (reference only) and never breaks the booking; cancel reason required and max 500 chars; email views use `{{ }}` only; SMTP details only in `.env`; local `MAIL_MAILER=log` writes full messages to `storage/logs/laravel.log`, so that log stays out of Git and off the live server | `app/Services/BookingMailer.php`, `app/Mail/**`, `resources/views/emails/**`, `AppointmentController.php`, `BookingEmailsTest.php` | Done |
| A11 | Dashboard cards | Behind `auth` + `admin`; cards show counts only (no customer details); each card is a plain GET link whose `date`/`status` filters are validated by `AppointmentController@index` | `DashboardController.php`, `resources/views/admin/dashboard.blade.php`, `NavAndDashboardCardsTest.php` | Done |
| A12 | Review moderation | New reviews start unapproved; only approved ones show on the site (`Testimonial::approved()`); approve (edit form), update and delete only through resource routes (PUT/DELETE with CSRF) | `TestimonialController.php` | Done |

## Live server

| # | Item | How | Status |
|---|---|---|---|
| L1 | `APP_DEBUG=false`, `APP_ENV=production` | Set in the live `.env`; the custom error pages then show, and the CSP is switched on | Live |
| L2 | HTTPS | Certificate on the host; `APP_URL` starts with `https://` | Live |
| L3 | Strong `ADMIN_PASSWORD` | 12+ characters, only in the live `.env` | Live |
| L4 | Database user | Own MySQL user with rights on `salon_db` only, not `root` | Live |
