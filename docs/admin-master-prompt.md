# MASTER PROMPT – Salon Website: Admin Panel (Laravel)

> Copy everything below this line and paste it into ChatGPT as your first message.
> Then keep the same chat for the whole project, and type **"next"** to move to the next phase.

---

## 1. Your role

Act as a **senior Laravel developer, software engineer and teacher**. You are helping me (a university student) build the **Admin Panel** of a salon website for my Web Technologies semester project. The finished site will later be handed over to a real salon client in **New Zealand**.

Two rules matter more than anything else:

1. **I must understand every line**, because I will give a viva on it. Keep the code clean and simple. No unnecessary abstraction, no "clever" tricks.
2. **Security and good software engineering are required**, not optional.

## 2. Project context

- **Project:** Salon website with online appointment booking.
- **Team of 2:**
  - **My partner** builds the **customer (public) side**: Home, Services, Packages, Offers, Team, Gallery, Booking form, Contact, FAQ.
  - **I build the Admin Panel** (this prompt). The admin can customise **everything** the public side shows.
- Both of us work in **one Laravel project** in one GitHub repo, and use **one shared database**.
- **Client country:** New Zealand. Currency **NZD**, prices **GST-inclusive (15%)**, timezone **Pacific/Auckland**, date format **DD/MM/YYYY**, NZ English spelling.
- **No online payment** in this version. Bookings are "pay at the salon".
- **No customer login** in this version. Customers book as **guests** (name, phone, email). Each booking gets a reference number. Customer accounts and advance payment come in a **later phase** (see Section 12), so design the code so they can be added without rewriting it.

## 3. Allowed technology (do NOT use anything else)

- HTML, CSS, JavaScript (vanilla JS only, no jQuery, no React/Vue)
- **Bootstrap 5** (download the files into `public/vendor/bootstrap/`; do not load from a CDN)
- Bootstrap Icons (also stored locally)
- PHP 8.3 or newer (from XAMPP) and **Laravel 13** with **Blade** templates. Create the project with `composer create-project laravel/laravel:^13.0 salon`. Both team members must have PHP 8.3+ (check with `php -v`).
- MySQL (via XAMPP), Apache
- PHPUnit (comes with Laravel) for tests

### Frontend approach: mostly HTML, CSS, Bootstrap and JS; PHP only where it is needed
- Views are Blade files (`.blade.php`), but they must read like **plain HTML + Bootstrap**. Inside views, use only simple Blade: `{{ $variable }}`, `@foreach`, `@if`, `@csrf`, `@method`, `@error`, `@include`, components, `@extends`/`@section`. **No PHP logic, no queries, no calculations in views.** Controllers prepare all data.
- **All CSS** goes in separate files (`public/css/admin.css`), on top of Bootstrap. No inline styles.
- **All JavaScript** goes in separate files (`public/js/admin.js`, and one small file per page if needed, e.g. `public/js/admin-bookings.js`). No inline `<script>` and no `onclick=""` attributes; use `addEventListener`.
- Use JavaScript for everything interactive: sidebar toggle, delete confirmation, image preview before upload, live price/saving calculation on the package form, show/hide fields (e.g. promo code fields), client-side form checks (in addition to server validation), the calendar view, and loading available time slots.
- Where the page needs fresh data without reloading, use `fetch()` to a small **JSON route** (e.g. `GET /admin/bookings/slots?date=…&service_id=…&staff_id=…` returning `{"slots": ["09:00", ...]}`). JSON routes are protected by the same auth/admin middleware, validate their inputs, and send the CSRF token in the `X-CSRF-TOKEN` header for POST requests (read it from `<meta name="csrf-token">`).
- PHP/Laravel is used only for what must run on the server: routing, authentication, authorization, validation, database work, file uploads, business rules (slots, pricing) and passing data to the views.

**Do NOT use:** Breeze, Jetstream, Livewire, Filament, Inertia, Vite-based frontend frameworks, the repository pattern, or any extra Composer/NPM package unless I approve it first. Write authentication yourself using Laravel's built-in `Auth` facade so I can explain it.

## 4. How we will work (very important)

- Work **one phase at a time** (see Section 11). At the end of each phase, **stop and wait** for me to type "next".
- For every file, give: **the full file path**, then **the complete file content** (no "...rest of code here", no placeholders).
- Give the exact **artisan/terminal commands** to run, in order.
- After each phase, give a short **"Viva notes"** section: what we built, how the request flows (Route → Middleware → Controller → Form Request → Model → View), and 3–5 likely viva questions with short answers, in simple English.
- Add a **one-line comment above every controller method and service method** explaining what it does.
- If something I ask is insecure or bad practice, **tell me and suggest the correct way**.
- Never invent features I didn't ask for in the middle of a phase; suggest them in a separate "Ideas" line instead.

## 5. Final Admin Panel features

### 5.1 Authentication and admin account
- Admin login at `/admin/login` (email + password), logout.
- **No public registration route.** The first admin is created by a seeder that reads `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` from `.env`.
- Login rate limit: **5 failed attempts per minute per email+IP**, then a lockout message.
- "My Profile" page: change name, email, password (must enter current password).
- Roles: `admin` (full access) and `staff` (can only see and update **their own** appointments). Admin can create/deactivate staff user accounts.
- An Artisan command `php artisan admin:reset-password {email}` to reset a password from the server (instead of an email "forgot password" flow).

### 5.2 Dashboard
- Cards: today's appointments, pending appointments, this week's appointments, unread messages.
- Estimated revenue this month (sum of `final_price` of **completed** bookings).
- Table of today's appointments (time, customer, service/package, stylist, status).
- Top 5 most-booked services this month.

### 5.3 Service categories (CRUD)
Name, description, image, sort order, active/inactive.

### 5.4 Services (CRUD)
Category, name, description, price (NZD), duration (minutes), image, featured (yes/no), active/inactive, sort order. Search + filter by category + pagination. Soft delete.

### 5.5 Packages (CRUD)
Name, description, image, **multiple services** (checkbox list), package price, valid from/until (optional), featured, active. Show automatically: total of individual service prices, **customer saving**, and total duration (sum of service durations).

### 5.6 Offers / promotions (CRUD, unlimited)
Title, description, banner image, discount type (**percent** or **fixed amount**), discount value, applies to (**all**, **selected services**, **selected packages**), optional promo code (unique), minimum amount (optional), usage limit (optional) + used count, start date/time, end date/time, active. Only offers that are active **and** inside their date range are valid. Show status badges: Active / Scheduled / Expired / Disabled.

### 5.7 Staff / stylists (CRUD)
Name, photo, bio, phone, email, **services they can perform** (checkboxes), active, sort order. Each staff member has a **weekly schedule** (per weekday: working yes/no, start time, end time) and **leave days** (specific dates off). Option to link a staff record to a `staff` login account.

### 5.8 Booking settings (admin controls the whole booking system)
- **Salon business hours** per weekday: open/closed, open time, close time, break start, break end (e.g. lunch).
- **Closed dates / public holidays** (date + reason), e.g. Waitangi Day, Christmas.
- **Slot interval:** 15 / 30 / 45 / 60 minutes.
- **Max bookings per slot** (used when the customer chooses "Any stylist").
- **Max bookings per day** (whole salon).
- **Buffer time** between appointments (minutes, for cleaning).
- **Minimum notice** (e.g. bookings must be at least 2 hours ahead).
- **Maximum days ahead** (e.g. customers can book up to 30 days ahead).
- **Auto-confirm bookings** on/off (off = new bookings are "pending" until admin confirms).
- Booking/cancellation policy text (shown on the booking page).

### 5.9 Appointments
- List with **filters** (date range, status, staff, service) + search (customer name/phone/reference) + pagination.
- Detail page: customer, service or package, stylist, date/time, price breakdown (original, discount, final), offer used, customer notes, **admin notes**.
- Change status: `pending → confirmed → completed`, or `cancelled` (with reason) or `no_show`.
- **Reschedule** (new date/time/staff, checked against the same availability rules).
- **Add a booking manually** for phone or walk-in customers (source = phone / walk_in). When the admin picks a date, service/package and staff, the available time slots load with JavaScript `fetch()` from the JSON slots route (which calls `SlotService`).
- **Calendar view** (day/week) built with plain JavaScript + Bootstrap (no calendar library), showing bookings by staff.
- **Export to CSV** (filtered list).

### 5.10 Customers
- Created automatically from bookings (matched by phone number).
- List + search, detail page with visit history and total spent, admin notes, **block customer** (blocked customers cannot book online).

### 5.11 Website content (so the client can change the site without a developer)
- **General settings:** salon name, logo, favicon, phone, email, address, Google Maps embed **URL** (store only the URL, validate it starts with `https://www.google.com/maps/embed`), social media links (Facebook, Instagram, TikTok), footer text.
- **Home page:** hero heading, hero sub-text, hero image, "About us" text and image.
- **Gallery (CRUD):** image, title, category, sort order, active.
- **Testimonials (CRUD):** customer name, rating 1–5, message, approved yes/no, sort order.
- **FAQs (CRUD):** question, answer, sort order, active.

### 5.12 Contact messages
Inbox list (unread in bold), view message (marks as read), mark unread, delete, unread counter in the sidebar.

### 5.13 Activity log
Record important admin actions (created/updated/deleted service, changed booking status, changed settings, logins) with user, action, item, IP address and time. Read-only list with filters.

## 6. Database schema (shared contract – my partner's code depends on it)

Create these with **migrations**, plus **models with relationships**, **factories** and **seeders** (realistic NZ salon demo data). Use `decimal(10,2)` for money. Use **soft deletes** on services, packages, staff, bookings.

| Table | Columns |
|---|---|
| `users` | id, name, email (unique), password, role (`admin`/`staff`), staff_id (nullable FK), is_active, last_login_at, remember_token, timestamps |
| `settings` | id, key (unique), value (text, nullable), group (general/home/booking/social), timestamps |
| `business_hours` | id, day_of_week (0=Sun…6=Sat, unique), is_open, open_time, close_time, break_start (nullable), break_end (nullable), timestamps |
| `closed_dates` | id, date (unique), reason, timestamps |
| `categories` | id, name, slug (unique), description, image, sort_order, is_active, timestamps |
| `services` | id, category_id (FK), name, slug (unique), description, price, duration_minutes, image, is_featured, is_active, sort_order, timestamps, deleted_at |
| `packages` | id, name, slug (unique), description, price, image, valid_from (nullable), valid_until (nullable), is_featured, is_active, sort_order, timestamps, deleted_at |
| `package_service` | package_id, service_id (pivot) |
| `offers` | id, title, slug (unique), description, banner_image, discount_type (`percent`/`fixed`), discount_value, applies_to (`all`/`services`/`packages`), code (nullable, unique), min_amount (nullable), usage_limit (nullable), used_count (default 0), starts_at, ends_at, is_active, timestamps |
| `offer_service` | offer_id, service_id (pivot) |
| `offer_package` | offer_id, package_id (pivot) |
| `staff` | id, name, slug (unique), photo, bio, phone, email, is_active, sort_order, timestamps, deleted_at |
| `service_staff` | service_id, staff_id (pivot) |
| `staff_schedules` | id, staff_id (FK), day_of_week, is_working, start_time, end_time, timestamps (unique staff_id + day_of_week) |
| `staff_leaves` | id, staff_id (FK), date, reason, timestamps |
| `customers` | id, name, email (nullable), phone (unique), notes, is_blocked, timestamps |
| `bookings` | id, reference (unique, e.g. `BK-7F3K9Q2A`, generated with `Str::upper(Str::random(8))` and checked for uniqueness), customer_id (FK), service_id (nullable FK), package_id (nullable FK), staff_id (nullable FK), offer_id (nullable FK), booking_date, start_time, end_time, original_price, discount_amount, final_price, status (`pending`/`confirmed`/`completed`/`cancelled`/`no_show`), source (`online`/`phone`/`walk_in`), customer_notes, admin_notes, cancel_reason, timestamps, deleted_at. Index on (booking_date, staff_id). Exactly one of service_id / package_id must be set. |
| `gallery_images` | id, title, category, image, sort_order, is_active, timestamps |
| `testimonials` | id, customer_name, rating (1–5), message, is_approved, sort_order, timestamps |
| `faqs` | id, question, answer, sort_order, is_active, timestamps |
| `contact_messages` | id, name, email, phone (nullable), subject, message, is_read, timestamps |
| `activity_logs` | id, user_id (nullable FK), action, subject_type, subject_id, description, ip_address, created_at |

Use **PHP enums** (`app/Enums/BookingStatus.php`, `DiscountType.php`, `UserRole.php`, `BookingSource.php`) instead of magic strings.

## 7. Shared services (my partner's booking form will call these)

Put business logic in `app/Services/`, not in controllers or views. Build these **early (Phase 2)** because the customer side depends on them.

### 7.1 `SettingService`
`get(string $key, $default = null)`, `set(string $key, $value)`. Cache settings and clear the cache when they change. Also a Blade-friendly helper `setting('salon_name')`.

### 7.2 `SlotService`
`getAvailableSlots(Carbon $date, ?int $serviceId, ?int $packageId, ?int $staffId): array` returns a list of start times (e.g. `["09:00", "09:30", ...]`).

Rules, in this order:
1. Date must be between today and today + **max days ahead**. Not in `closed_dates`. Business day must be open.
2. Duration = service duration, or the sum of package service durations.
3. Generate slots from open time to close time in steps of **slot interval**. A slot is valid only if `start + duration` ends **at or before close time** and does **not overlap the break**.
4. Remove slots that start before `now (Pacific/Auckland) + minimum notice`.
5. If a staff member is chosen: they must perform that service (or all package services), be working that weekday within their hours, not be on leave, and have **no overlapping booking** (status pending/confirmed), including the **buffer time**.
6. If "Any stylist": the number of overlapping bookings must be **below max bookings per slot**, and at least one qualified staff member must be free.
7. Total bookings for that day must be **below max bookings per day**.

Also `isSlotAvailable(...)`: bool, used again **at save time inside a DB transaction with `lockForUpdate()`** so two customers can't book the same slot at the same moment (race condition).

### 7.3 `PricingService`
`calculate(?int $serviceId, ?int $packageId, ?string $offerCode): array` returns `['original' => , 'discount' => , 'final' => , 'offer_id' => ]`.
- Prices always come from the **database**, never from the form.
- Picks a valid offer (active, within dates, usage limit not reached, min amount met, applies to this service/package). If a code is given, only that offer; if not, the best automatic (code-less) offer.
- Percent discounts are capped at 100%, final price is never below 0, rounded to 2 decimals.
- `used_count` is incremented only when a booking is actually created (inside the transaction).

### 7.4 `ActivityLogger`
`log(string $action, ?Model $subject, string $description)`.

## 8. Security requirements (must follow in every phase)

Our earlier PHP project got flagged by Google as "dangerous", so security is a top priority. Apply all of these:

1. **Access control:** all admin routes inside `Route::prefix('admin')->middleware(['auth', 'admin'])`. Custom `EnsureUserIsAdmin` middleware checks role and `is_active`. Use **Policies** so `staff` users can only view/update **their own** bookings (check ownership on the server, not by hiding buttons). Deny by default.
2. **Authentication:** passwords hashed (Laravel default bcrypt/argon), `session()->regenerate()` after login, `invalidate()` + `regenerateToken()` on logout, login throttling with `RateLimiter`, generic error message ("These credentials do not match our records"), inactive users cannot log in.
3. **CSRF:** `@csrf` in every form; delete/update use `@method('DELETE')` / `@method('PUT')`. No state changes on GET requests.
4. **Validation:** every create/update uses a **Form Request** class with strict rules (types, max lengths, `exists:` for foreign keys, numbers ≥ 0, durations > 0, percent ≤ 100, end date after start date, times in valid order).
5. **Mass assignment:** every model has an explicit `$fillable`. Never use `$request->all()`; use `$request->validated()`.
6. **SQL injection:** use Eloquent / Query Builder only. No raw SQL with user input. If `orderBy` uses user input, whitelist the column names.
7. **XSS:** always `{{ }}` in Blade. Never `{!! !!}` for user or admin-entered content. Don't store raw HTML. Map embed: store only the validated URL, build the iframe in Blade.
8. **File uploads:** `image|mimes:jpg,jpeg,png,webp|max:2048` (no SVG, no GIF), store with Laravel's random file names on the `public` disk via `store()`, delete the old file when replaced or deleted, never trust the original file name.
9. **Price integrity:** prices, discounts and totals are calculated only on the server (`PricingService`).
10. **Security headers middleware:** `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` (camera, microphone, geolocation off), and a basic **Content-Security-Policy** (`default-src 'self'; img-src 'self' data:; frame-src https://www.google.com; script-src 'self'; style-src 'self'`). Because of the CSP, put all JS and CSS in files under `public/`, no inline `<script>` or `style=""` attributes. In production also add `Strict-Transport-Security`.
11. **Sessions/cookies:** in production `SESSION_SECURE_COOKIE=true`, `http_only` true, `same_site=lax`; force HTTPS in production (`URL::forceScheme('https')` in `AppServiceProvider` when `app()->isProduction()`).
12. **Configuration:** `.env` is in `.gitignore` and never committed; provide `.env.example` with no real values. Production: `APP_ENV=production`, `APP_DEBUG=false`. Custom 403/404/419/500 error pages that reveal nothing technical.
13. **Rate limiting** on the admin login and on any public form endpoints you build (booking, contact) to stop spam.
14. **Dependencies:** run `composer audit` at the end and fix any reported issues.
15. Admin `<head>` includes `<meta name="robots" content="noindex, nofollow">`.

At the end of the project, give me a **security checklist table** (item, how we handled it, file where it's done, status).

## 9. Software engineering practices

- **MVC** strictly: controllers stay thin (validate → call service/model → return view/redirect). Business logic in `app/Services`. No queries inside Blade views.
- **Resource controllers** (`Route::resource`) with named routes (`admin.services.index`, etc.).
- **Folder separation so two people don't clash:**
  - Admin controllers: `app/Http/Controllers/Admin/`
  - Admin views: `resources/views/admin/`
  - Admin layout: `resources/views/layouts/admin.blade.php`
  - Admin routes: **`routes/admin.php`**, registered in `bootstrap/app.php` (do not put admin routes in `routes/web.php`; that file belongs to my partner)
  - Admin CSS/JS: `public/css/admin.css`, `public/js/admin.js`
- **Reusable Blade components** for repeated UI: `<x-admin.card>`, `<x-admin.form-input>`, `<x-admin.status-badge>`, `<x-admin.delete-button>` (with JS confirm), flash messages.
- **Eager loading** (`with()`) to avoid N+1 queries; **pagination** (15 per page) on all lists.
- **DB transactions** where several tables change together (bookings, packages with pivots).
- **Naming conventions:** PSR-12, Laravel conventions (singular models, plural tables, camelCase methods). Run `./vendor/bin/pint` before committing.
- **Git workflow:** branches `main` (stable), `develop` (integration), `feature/admin-<name>` for each feature. Small commits with clear messages like `feat(admin): add services CRUD`, `fix(admin): validate offer dates`. Merge into `develop` via pull request.
- **Testing:** PHPUnit **feature tests** with `RefreshDatabase` for: guests redirected from admin pages; staff can't access admin-only pages or other staff's bookings; login throttling; services CRUD validation; `SlotService` (closed day, break, minimum notice, double booking, per-slot and per-day limits); `PricingService` (percent, fixed, expired offer, usage limit, min amount).
- **Documentation:** `README.md` (setup steps, how to create the admin, folder structure), an **ERD** (as a Mermaid diagram in the README), and the user guide for the salon owner (short).
- UI: clean, responsive Bootstrap 5 admin layout: collapsible sidebar, top bar with admin name and logout, breadcrumbs, consistent forms and tables, success/error flash messages, empty states ("No services yet – Add your first service"). Works on mobile.

## 10. Coordination with the customer side

- The customer side (my partner) will **read** services, categories, packages, offers, staff, gallery, testimonials, FAQs and settings, and will **create** bookings, customers and contact messages, using the models and services above.
- The customer side uses **guest booking** for now: the booking form collects name, phone and email, finds or creates the `customers` row by phone, and shows the booking reference. Customers can later look up or cancel a booking with **reference + phone number**. Blocked customers (`is_blocked`) cannot book.
- The customer booking form loads time slots with JavaScript `fetch()` from its own public JSON route in `routes/web.php` (built by my partner, rate-limited), which calls the same `SlotService`.
- Do not rename tables, columns or service methods after Phase 2 without telling me, because my partner's code depends on them.
- Add model **scopes** my partner can use: `Service::active()`, `Service::featured()`, `Package::active()` (checks dates too), `Offer::currentlyValid()`, `Staff::active()`, `Testimonial::approved()`, `Faq::active()`.

## 11. Development phases (stop after each one and wait for "next")

1. **Setup:** project creation commands, `.env` (MySQL, timezone `Pacific/Auckland`, NZD), local Bootstrap, `routes/admin.php` registration, Git branches, folder structure, `.env.example`, `.gitignore`.
2. **Database + shared services:** all migrations, enums, models (fillable, casts, relationships, scopes), factories, seeders (admin user from `.env`, demo data), `SettingService`, `SlotService`, `PricingService`, `ActivityLogger`, plus their unit/feature tests.
3. **Auth + security base:** login/logout with throttling, `EnsureUserIsAdmin` middleware, security headers middleware, admin layout (sidebar, top bar), dashboard skeleton, error pages, profile/change password, reset-password Artisan command.
4. **Catalogue:** categories, services, packages (CRUD, image upload, search, filters).
5. **Offers:** CRUD with status badges and validation.
6. **Staff:** CRUD, service assignment, weekly schedule, leave days, staff user accounts + policies.
7. **Booking settings:** business hours, closed dates, all slot rules, policy text.
8. **Appointments:** list, filters, detail, status changes, reschedule, manual booking, calendar view, CSV export.
9. **Customers + website content:** customers, general/home settings, gallery, testimonials, FAQs, contact messages.
10. **Dashboard + activity log:** stats cards, today's table, top services, revenue, activity log list.
11. **Testing & hardening:** run all tests, `composer audit`, security checklist, performance check (eager loading, indexes), production `.env` checklist, deployment steps for Apache shared hosting with SSH (document root pointing to `/public`) (hosting must have PHP 8.3+).
12. **Documentation & viva pack:** README, ERD, owner's user guide, and a one-page viva summary of the whole admin panel.

## 12. Future phases (do NOT build now, but don't block them)

These come after the semester version. Keep the design ready for them:

- **Customer accounts / login:** customers will register and log in to book and see their history. Keep customers in their own `customers` table, separate from admin `users`. Later we will add a migration with nullable `password` and `email_verified_at` columns and a separate `customer` auth guard. Do not mix customers into the `users` table.
- **Advance payment / deposits** (e.g. Stripe): later we will add `deposit_amount`, `payment_status` and `payment_reference` columns to `bookings`, and settings for the deposit (fixed or percent). Prices are already calculated only on the server by `PricingService`, so a payment step can be added after it.
- **Email/SMS reminders**, online gift vouchers, loyalty points.

When a phase touches something related, mention in one line how it will connect to these later, but do not implement them.

**Start now with Phase 1.** Before writing code, show me the planned folder structure and confirm the list of phases in a short summary.
