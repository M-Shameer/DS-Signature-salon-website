# Security checklist

Covers the whole app: the customer website and the admin panel.

**Status key**

- **Done**: built earlier and covered by a test or a check in the code.
- **Added**: added in the security-hardening release (`feature/security-hardening`).
- **N/A**: not needed for this site; the reason is given.
- **At deployment**: has to be set on the live server (see "Before go-live").
- **Phase 2**: suggested for a later release.

Tests are in `tests/Feature/Site/` (customer), `tests/Feature/Admin/` (admin) and `tests/Feature/SecurityHardeningTest.php` (the hardening release).

## Customer website

| Item | Status | How + file |
|---|---|---|
| CSRF | Done | `@csrf` in every form; `fetch()` sends `X-CSRF-TOKEN` from the `<meta>` tag; GET routes never change data. `resources/views/**`, `public/js/booking.js`, `routes/web.php` |
| Validation | Done | One Form Request per form with strict rules; controllers use only validated data. `app/Http/Requests/StoreBookingRequest.php`, `StoreContactRequest.php`, `LookupBookingRequest.php`, `StoreReviewRequest.php` |
| XSS | Done | Only `{{ }}` in views. The one `{!! !!}` is admin text escaped with `e()` before `nl2br()`. `resources/views/**`, `app/Support/Site/SiteText.php` |
| SQL injection | Done | Eloquent and the Query Builder only; no raw SQL with user input. `app/Http/Controllers/*.php`, `app/Services/**` |
| Price integrity | Done | Price, discount and total are worked out on the server; prices sent by the browser are ignored. `app/Services/PricingService.php`, `BookingService::create()` |
| No double bookings | Done | The slot is checked again inside a DB transaction with `lockForUpdate()`. `app/Services/BookingService.php` |
| Rate limits | Done | Booking 5/min, slots and price 60/min, booking lookup and cancel 5/min, contact 3/min, reviews 3/min. `routes/web.php` |
| Spam honeypot | Done | Hidden `website` field must stay empty and is never saved. `StoreBookingRequest.php`, `StoreContactRequest.php`, `StoreReviewRequest.php` |
| Double submit | Added | The contact and review forms disable their submit button after the first click. `public/js/app.js` (`setupSubmitOnce`), `pages/contact.blade.php`, `reviews/create.blade.php` |
| Booking privacy | Done | Lookup needs the reference **and** the phone; one generic error for any mismatch; the confirmation page opens only in the session that booked. `BookingService::findForCustomer()`, `BookingController.php` |
| No personal data in URLs or logs | Done | Phone and email only in POST bodies; contact messages are saved to the database, not the log. `routes/web.php`, `ContactController.php` |
| Blocked customers | Done | Customers marked `is_blocked` cannot book online. `BookingService::create()` |
| JSON routes | Done | Inputs validated; only the needed fields are returned. `BookingController@slots`, `@price` |
| Odd URLs and parameters | Done | Unknown slugs give 404; array or garbage parameters give 404/422, never 500. `tests/Feature/Site/SecurityTest.php` |
| Customer reviews | Done | Only for a completed booking (reference + phone); one per booking; saved unapproved; only first name + initial shown. `ReviewController.php`, `CustomerReviewTest.php` |
| Security headers | Done | CSP (`script-src 'self'`, only Google Maps framed), `nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`. `app/Http/Middleware/SiteSecurityHeaders.php` |
| HSTS | Added | `Strict-Transport-Security: max-age=31536000`, sent only in production and only over HTTPS. `SiteSecurityHeaders.php` |
| External links | Done | `target="_blank"` links use `rel="noopener noreferrer"`. `layouts/app.blade.php`, `components/site/**` |
| Error pages | Added | 404, 419, 429, 500 and 503 pages already existed; a 403 page was added. All use the site style and never show technical details. `resources/views/errors/**` |
| Customer accounts | N/A | Customers do not log in: bookings are found by reference + phone. |

## Admin panel

| Item | Status | How + file |
|---|---|---|
| Admin only | Done | Every `/admin/*` route is behind `auth` + `admin`; guests go to the login page and staff accounts get the 403 page. `routes/admin.php`, `app/Http/Middleware/EnsureAdmin.php` |
| Login lockout | Added | 5 wrong tries per email + IP in one minute locks that pair for a minute (`RateLimiter`); a 20/min per-IP route limit stays as a backstop. `AdminAuthController.php`, `routes/admin.php` |
| Failed login logging | Added | Failed logins and lockouts go to `activity_logs` with the email tried and the IP. Passwords are never logged. `AdminAuthController.php`, `app/Services/ActivityLogger.php` |
| Sessions | Done | Session regenerated on login; invalidated with a new token on logout; other devices are logged out after a password change. `AdminAuthController.php`, `AccountController.php` |
| Password strength | Added | At least 8 characters with upper and lower case letters, a number and a symbol. The same rule is used on the account page and in the seeder for the first admin. `AccountController.php`, `database/seeders/AdminUserSeeder.php`, `admin/account/edit.blade.php` |
| Password storage | Done | Hashed (`'password' => 'hashed'` cast, `Hash::make`). `app/Models/User.php` |
| Validation | Done | Every create and update action validates its input; settings URLs must be `https://`; booking status must be one of the known values. `app/Http/Controllers/Admin/**` |
| Text length limits | Added | Service, package and offer descriptions and staff bios are limited to 5000 characters. `ServiceController.php`, `PackageController.php`, `OfferController.php`, `StaffController.php` |
| File uploads | Added | Already: `image` + `mimes:jpg,jpeg,png,webp` + max size, random names, saved again as WebP. Now also at most 6000 × 6000 px on all 6 upload rules. `ServiceController.php`, `PackageController.php`, `OfferController.php`, `StaffController.php`, `GalleryImageController.php`, `SettingController.php` |
| Booking rules | Done | Admin bookings use the same `BookingService` (slot check, server price, transaction). `AppointmentController.php` |
| Audit trail | Done | Logins, logouts, account changes, deletes and cancellations are written to `activity_logs`. `app/Services/ActivityLogger.php` |
| Admin headers | Added | Already: strict CSP, `nosniff`, `X-Frame-Options: DENY`, `Cache-Control: no-store`. Now also `X-Robots-Tag: noindex, nofollow`, `Permissions-Policy`, and HSTS in production over HTTPS. `app/Http/Middleware/AdminSecurityHeaders.php` |
| State changes | Done | Mark-as-read, status changes and deletes only by POST/PATCH/DELETE with CSRF, never by opening a page. `ContactMessageController.php`, `AppointmentController.php` |
| Booking emails | Done | Sent after the booking is saved; a mail error is logged (reference only) and never breaks the booking. `app/Services/BookingMailer.php`, `app/Mail/**` |
| Two-factor login | Phase 2 | One admin account for now. Can be added later without changing the database design. |

## Server and configuration

| Item | Status | How + file |
|---|---|---|
| No secrets in Git | Done | Credentials come from `.env` only (not in Git); `.env.example` has empty values. `.env.example`, `.gitignore` |
| Encrypted sessions | Added | `SESSION_ENCRYPT=true` in `.env.example`. |
| Daily logs | Added | `LOG_CHANNEL=daily`, kept for 14 days (`LOG_DAILY_DAYS=14`). `.env.example`, `config/logging.php` |
| HTTPS links | Added | In production every generated URL and redirect uses `https://` (`URL::forceScheme`). `app/Providers/AppServiceProvider.php` |
| Debug off, secure cookies, error-level logs | At deployment | `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `LOG_LEVEL=error` are in `.env.example` as commented production lines. |
| HTTPS certificate | At deployment | Certificate on the host; `APP_URL` starts with `https://`. |
| Database user | At deployment | Own MySQL user with rights on the salon database only, not `root`. |
| Dependencies | Added | `composer update --patch-only` applied 27 patch updates and all tests pass. 8 advisories remain in `laravel/framework`, `guzzlehttp/guzzle` and `league/commonmark`; their fixes need minor-version updates. `composer.lock` |
| Minor-version updates | Phase 2 | Update `laravel/framework` to 13.46+, `guzzlehttp/guzzle` to 8.8.1+, `league/commonmark` to 2.11.1+, then run the full test suite. |

## Before go-live

1. In the live `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, `SESSION_SECURE_COOKIE=true`, `LOG_LEVEL=error`, a new `APP_KEY`.
2. Install the HTTPS certificate and check that `http://` redirects to `https://`.
3. Set a strong `ADMIN_PASSWORD` (8+ characters, upper and lower case, number, symbol), run the admin seeder, then remove the password from `.env`.
4. Create a MySQL user with rights on the salon database only.
5. Check that `storage/logs` and `.env` cannot be opened from the browser.
6. Run `composer audit` and plan the minor-version updates listed above.
