# CLAUDE.md – Salon Website (Customer Side)

This file tells Claude Code how to work in this project. Follow it in every session.

## 1. Who I am and what I'm building

- I am Shameer, a BSCS student. This is our **Web Technologies semester project**, built by a team of 2.
- **I build the CUSTOMER (public) side.** My partner builds the **ADMIN panel**.
- The site is for a real **hair & beauty salon in New Zealand**. After the semester it will be handed over to the client.
- I must **understand every line** because I will give a viva. Keep code simple and clean. No clever tricks, no unnecessary abstraction.

## 2. How to work with me

- Work on **one feature at a time**. For anything bigger than a small fix, **show a short plan first** and wait for my "go ahead".
- After finishing a feature, give **"Viva notes"**: what was built, the request flow (Route → Controller → Service/Model → View), and 3–5 likely viva questions with short answers, in simple English.
- Add a **one-line comment above every controller method** saying what it does.
- If I ask for something insecure or bad practice, **tell me and suggest the right way**.
- Before a big change, remind me to **commit to Git** first.
- Never put secrets in code. Never print or ask for the contents of `.env`.
- **Every code change is simple, easy to understand and secure first.** If something feels complicated, **ask me before building it**.
- **At the end of every phase, update `docs/customer-side-guide.md`**: folder structure, request flow, phase summary, security table, design system and viva questions.

## 3. Technology rules

- Allowed: **HTML, CSS, JavaScript (vanilla), Bootstrap 5, PHP 8.5, Laravel 13 (Blade), MySQL (XAMPP), Apache**.
- **Do NOT use:** React, Vue, jQuery, Livewire, Inertia, Tailwind, Breeze/Jetstream, or any new Composer/NPM package without asking me first.
- Bootstrap 5 and Bootstrap Icons are stored **locally** in `public/vendor/` (no CDN).

### Frontend approach: mostly HTML/CSS/Bootstrap/JS, PHP only where needed
- Views are Blade files but must read like **plain HTML + Bootstrap**. Inside views use only simple Blade: `{{ }}`, `@foreach`, `@for` (only for simple counted loops, e.g. rating stars), `@if`, `@csrf`, `@error`, `@extends`/`@section`/`@yield`, `@include`, components. **No queries, no calculations, no PHP logic in views.** Controllers prepare all data.
- **All CSS** in `public/css/style.css` (one extra file per page only if really needed). No inline `style=""`.
- **All JS** in `public/js/app.js` and `public/js/booking.js` (plus the tiny `public/js/theme.js` in `<head>` for light/dark mode). No inline `<script>` and no `onclick=""`; use `addEventListener`. (A Content-Security-Policy blocks inline scripts.)
- JS is used for: mobile menu, smooth UI interactions, gallery filter + lightbox, service category filter, the multi-step booking form, loading time slots with `fetch()`, live price summary, client-side form checks (server validation always runs too).
- Design: modern, elegant, mobile-first salon look. Animations with CSS only, and respect `prefers-reduced-motion`.

## 4. Folder ownership (to avoid Git conflicts)

**My files (customer side) – I may create and edit these:**
- `routes/web.php`
- `app/Http/Controllers/` (top level only, e.g. `HomeController`, `ServiceController`, `BookingController`, `ContactController`, `PageController`, `SitemapController`)
- `app/Http/Requests/` for public forms (e.g. `StoreBookingRequest`, `StoreContactRequest`)
- `resources/views/layouts/app.blade.php`
- `resources/views/pages/**`, `resources/views/booking/**`, `resources/views/components/site/**`, `resources/views/errors/**`
- `public/css/style.css`, `public/js/app.js`, `public/js/booking.js`, `public/js/theme.js`, `public/images/site/**`, `public/fonts/**`
- `tests/Feature/Site/**`
- `app/View/Components/Site/**` (classes for site components), `public/robots.txt`
- `app/Support/Site/**` (small helper classes: `SalonLinks`, `NzPhone`, and the demo `DemoSlotService`, `DemoPricingService`, `DemoBookingStore` until C3)
- `app/Console/Commands/OptimizePhotos.php` (`php artisan site:optimize-photos`, photo WebP copies)
- `config/salon.php` (salon name, contact details and opening hours until C3)

The admin panel now lives **in this same repo** (merged from the admin package in `feature/admin-integration`). One Laravel app, one `.env`, one MySQL database (`salon_db`).

**My partner's files (admin side) – NEVER edit these:**
- `routes/admin.php`, `app/Http/Controllers/Admin/**`, `resources/views/admin/**`, `resources/views/layouts/admin.blade.php`, `public/css/admin.css`, `public/js/admin*.js`, `tests/Feature/Admin/**`

**Shared files (owned by my partner, used by both sides) – read and USE them, but do NOT change them without agreeing first:**
- `database/migrations/**`, `database/seeders/**`, `database/factories/**`
- `app/Models/**`, `app/Enums/**`, `app/Services/**` (`BookingService`, `SlotService`, `PricingService`, `SettingService`, `SiteConfigService`, `ActivityLogger`), `app/Http/Middleware/**`, `app/helpers.php`, `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`

If the customer side needs a new column, setting, scope or service method: **stop and tell me** what to ask my partner for. Do not add it yourself. Also add it to **`docs/partner-requests.md`** (one row per request, status "Pending").

## 5. Shared database (built by my partner)

Main tables I read: `settings`, `business_hours`, `closed_dates`, `categories`, `services`, `packages` (+ `package_service`), `offers` (+ `offer_service`, `offer_package`), `staff` (+ `service_staff`, `staff_schedules`, `staff_leaves`), `gallery_images`, `testimonials`, `faqs`.

Tables I write to: `customers`, `bookings`, `contact_messages`.

Useful model scopes: `Service::active()`, `Service::featured()`, `Package::active()`, `Offer::currentlyValid()`, `Staff::active()`, `Testimonial::approved()`, `Faq::active()`.

Settings: use the `setting('key', 'default')` helper (salon name, logo, phone, email, address, map URL, social links, hero text, about text, booking policy, etc.).

Booking table key fields: `reference`, `customer_id`, `service_id` OR `package_id` (exactly one), `staff_id` (nullable = any stylist), `offer_id`, `booking_date`, `start_time`, `end_time`, `original_price`, `discount_amount`, `final_price`, `status` (pending/confirmed/completed/cancelled/no_show), `source` (online), `customer_notes`.

## 6. Customer side pages and features

| Page | URL | What it does |
|---|---|---|
| Home | `/` | Hero (text/image from settings), "Book Now", featured services, current offers, featured packages, team preview, testimonials, call-to-action |
| Services | `/services` | All active services grouped by category, price in NZD (GST incl.), duration, "Book this" button; JS category filter |
| Service detail | `/services/{slug}` | Description, price, duration, stylists who do it, "Book this" |
| Packages | `/packages` | Active packages, included services, package price, **"You save $X"** |
| Offers | `/offers` | Currently valid offers, promo code (copy button), valid-until date |
| Our Team | `/team` | Active stylists, photo, bio, specialties, "Book with {name}" |
| Gallery | `/gallery` | Active images, JS category filter, lightbox |
| About | `/about` | About text/image from settings, testimonials |
| FAQ | `/faq` | Active FAQs as a Bootstrap accordion |
| Contact | `/contact` | Address, phone (click-to-call), email, opening hours from `business_hours`, Google Map iframe (URL from settings), contact form |
| Book Appointment | `/book` | Multi-step booking form (see below) |
| Booking confirmed | `/book/confirmed/{reference}` | Shows booking summary + reference (only right after booking, via session) |
| Manage booking | `/my-booking` | Customer enters **reference + phone** to view or cancel their booking |
| Policies | `/policies` | Booking/cancellation policy + privacy policy (NZ Privacy Act 2020) |

Every page: shared layout with navbar (logo, links, "Book Now" button), footer (contact, hours, social links, policies), page `<title>` and meta description, correct active nav link, responsive.

### Booking flow (`/book`)
Can be opened with `?service=slug`, `?package=slug` or `?staff=slug` to preselect.
1. **Choose** a service or a package.
2. **Choose a stylist** (only staff who can do it) or **"Any stylist"**.
3. **Choose a date** (only within allowed days; closed days disabled).
4. **Choose a time**: slots load with `fetch()` from `GET /book/slots?date=&service_id=&package_id=&staff_id=` which returns `{"slots": ["09:00", ...]}` using `SlotService::getAvailableSlots()`.
5. **Your details**: name, phone (NZ format), email, notes, optional promo code. Price summary updates with `fetch()` from `GET /book/price?service_id=&package_id=&code=` using `PricingService::calculate()`.
6. **Review & confirm** (shows booking policy, checkbox "I agree").

On submit (`POST /book`, `BookingController@store`):
- Validate with `StoreBookingRequest` (exactly one of service/package, `exists:` rules, date not in the past, valid time format, phone/email format, max lengths).
- Hidden **honeypot** field must be empty (spam bots).
- Inside a **DB transaction**: re-check `SlotService::isSlotAvailable()` (with `lockForUpdate()`), calculate price with `PricingService` (**never trust any price sent from the browser**), find or create the customer by phone, refuse if `is_blocked`, create the booking with a unique reference, status `pending` (or `confirmed` if the auto-confirm setting is on), increment the offer's `used_count`.
- Redirect to the confirmation page with a success message.

### Manage booking (`/my-booking`)
- Form: reference + phone. Show the booking only if **both match**. Same generic error for wrong reference or wrong phone ("We couldn't find a booking with those details").
- Customer can **cancel** if status is pending/confirmed and the appointment is more than `setting('cancel_notice_hours', 24)` hours away (Pacific/Auckland time).
- Rate-limit this lookup (e.g. 5 tries per minute per IP).

### Contact form
Name, email, phone (optional), subject, message. Validated, honeypot, rate-limited (e.g. 3 per minute per IP), saved to `contact_messages`, success message.

## 7. New Zealand settings

Currency **NZD** shown like `$65.00` with "GST incl."; timezone **Pacific/Auckland**; dates `DD/MM/YYYY` (e.g. 05/12/2026), times `9:30 am`; NZ English spelling (colour, centre); phone numbers accepted in NZ format (e.g. `021 123 4567`, `+64 21 123 4567`).

## 8. Security rules (follow every time)

1. **CSRF:** `@csrf` in every form. JS `fetch()` POST requests send the token from `<meta name="csrf-token">` in the `X-CSRF-TOKEN` header. GET requests never change data.
2. **Validation:** every form uses a Form Request with strict rules. Use `$request->validated()`, never `$request->all()`.
3. **XSS:** always `{{ }}`. Never `{!! !!}` for any data from the database or users. Map iframe: only the validated URL from settings.
4. **SQL injection:** Eloquent / Query Builder only. No raw SQL with user input.
5. **Price integrity:** prices, discounts and totals come only from `PricingService` on the server.
6. **Booking integrity:** slot re-checked on the server at save time inside a transaction; no double bookings.
7. **Rate limiting** on booking submit, slot/price JSON routes, booking lookup and contact form (Laravel `RateLimiter` / `throttle` middleware).
8. **Spam:** honeypot field on booking and contact forms.
9. **Privacy:** never show another customer's data; booking lookup requires reference + phone; don't put emails or phone numbers in URLs; error messages don't reveal whether a reference exists.
10. **JSON routes** validate inputs and return only what the page needs (no full models).
11. No inline JS/CSS (Content-Security-Policy). External links use `rel="noopener noreferrer"`.
12. Custom 404/419/429/500 pages in the site's style, showing nothing technical.

## 9. Software engineering practices

- **MVC:** thin controllers (validate → call service/model → return view). Business logic lives in `app/Services` (owned by my partner).
- Named routes (`home`, `services.index`, `services.show`, `booking.create`, `booking.store`, `booking.slots`, `booking.price`, `contact.store`, …); use `route()` in views, never hard-coded URLs.
- **Reusable Blade components:** `<x-site.service-card>`, `<x-site.package-card>`, `<x-site.offer-card>`, `<x-site.staff-card>`, `<x-site.section-title>`, `<x-site.alert>`.
- **Eager loading** (`with()`) to avoid N+1 queries; pagination where lists can grow (gallery).
- Images: `loading="lazy"`, `alt` text on every image, sizes set to avoid layout shift.
- **Accessibility:** semantic HTML (`header`, `nav`, `main`, `footer`), labels on every input, visible focus, good colour contrast, keyboard-usable booking form.
- **SEO:** unique `<title>` and meta description per page, Open Graph tags, `sitemap.xml` route, `robots.txt`, `HairSalon` schema.org JSON-LD in the layout.
- **Git:** work on `feature/customer-<name>` branches from `develop`; small commits like `feat(site): add services page`; merge to `develop` via pull request.
  - **No `Co-Authored-By` line and no mention of Claude in any commit message or PR description.** This is also set in `.claude/settings.json` (`attribution` = empty). Older commits that still have the line will be cleaned up at the end of the project.
- **Code style:** PSR-12; run `./vendor/bin/pint` before committing.
- **Tests (PHPUnit feature tests with `RefreshDatabase`)** in `tests/Feature/Site/`: all pages return 200; inactive services/staff are hidden; booking validation errors; double booking is refused; a tampered price from the browser is ignored; blocked customer can't book; booking lookup needs both reference and phone; rate limits work.

## 10. Build order (one phase at a time)

**Can start now (before my partner's database is ready):**
- **C1 – Layout:** `layouts/app.blade.php` (navbar, footer, local Bootstrap, `style.css`, `app.js`), named routes, simple `PageController`.
- **C2 – Static page designs:** build all pages from Section 6 with **dummy data passed from controllers** (arrays), so the design is done early.

**After my partner's Phase 2 (database + services) is merged into `develop`:**
- **C3 – Real data:** replace dummy arrays with models, scopes and `setting()`.
- **C4 – Booking flow:** multi-step form, slots + price JSON routes, `BookingController@store`, confirmation page.
- **C5 – Manage booking:** lookup + cancel.
- **C6 – Contact form + FAQ + policies.**
- **C7 – SEO, accessibility, performance, error pages.**
- **C8 – Tests + security checklist** (table: item, how handled, file, status).
- **C9 – UI polish:** animations, final design, mobile testing.

## 11. Design system

- **Salon name (dummy data):** "DS Signature Hair & Beauty Salon", tagline **"Look Good, Feel Beautiful"**.
- **Colours** are CSS variables in `public/css/style.css` (`:root`):
  ```css
  --primary: #111013;
  --background: #F8F4EF;
  --rose-gold: #C99A72;
  --signature-pink: #D93678;
  --signature-pink-dark: #C02A66;
  --soft-blush: #EADBD5;
  --text-primary: #111013;
  --text-secondary: #51433F;
  --white: #FFFFFF;
  ```
- **Contrast rules:**
  - Buttons, links and small pink text use `--signature-pink-dark`.
  - `--signature-pink` only for accents, icons and large headings.
  - `--rose-gold` only for lines, icons, borders, and small headings on a dark background. Never for text on a light background.
  - Body text is always `--text-primary` or `--text-secondary`.
- **Fonts:** "Playfair Display" for headings, "Montserrat" for body text and buttons. Stored locally in `public/fonts/` (woff2 + `@font-face`), no CDN. Fallbacks: `Georgia, serif` and `system-ui, sans-serif`.
- **Look:** elegant, clean, luxury salon. Light background (`--background`), white cards with soft blush borders, rounded pill-shaped buttons, generous spacing. Dark (`--primary`) only for the footer and one or two highlight sections.
- **Semester version stays simple:** Bootstrap 5 components + CSS variables, no heavy animation. The client-version polish (hero image, subtle animations, dark sections) happens in Phase C9, through CSS changes only.
- **Override Bootstrap's colours** with our variables (buttons, links, focus ring, form focus) so the whole site looks consistent.
- **Logo files** (in `public/images/site/`):
  - `logo-badge.png` (256×256 round badge): navbar, shown at 56px next to a two-line text logo in Playfair Display ("DS Signature" on top, small "Hair & Beauty Salon" below). Component: `<x-site.logo>`.
  - `logo-official.webp` (800×545, client's official neon logo, transparent background): footer (about 220px wide) and the About page "Our salon sign" band. Only on dark backgrounds. Always with `width`/`height` attributes and `loading="lazy"`.
  - `og-image.jpg` (1200×630): `og:image`, `twitter:image` and the JSON-LD `image`.
  - The client's original logo file is `docs/brand/logo-original.jpg` (not in `public/`).
  - `public/favicon.ico` and `public/apple-touch-icon.png` are linked in the layout `<head>`.
  - **Since C3:** the full logo comes from `setting('logo')` and the badge from `setting('logo_badge')` via `SitePhotos::logoUrl()` / `badgeUrl()`; the files above are the fallback. Error pages always use the badge file (no database needed).
- Design reference images live in `docs/`, never in `public/` (anything in `public/` is downloadable by everyone).
- **Navbar:** `navbar-expand-xl` (hamburger below 1200px) because of the long salon name. Links: Home, About, Services, Packages, Offers, Team, Gallery, Contact, plus a small outline "My Booking" pill and a pink "Book Appointment" button (below 1200px "My Booking" is a normal menu link). The text logo comes from `config('salon.name')` (first two words big, the rest small).
