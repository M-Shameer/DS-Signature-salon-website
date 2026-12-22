# Partner requests (customer side → admin side)

Things the customer side needs from the shared files (models, migrations, settings, services, middleware).
The customer side never changes these files itself. Status: **Pending** → **Agreed** → **Done** (with commit/PR).

Needed for **Phase C3** (replacing dummy data with real data) unless noted otherwise.

## 1. Models and columns

| # | Request | Why the customer side needs it | Used in | Status |
|---|---|---|---|---|
| 1 | `Service` accessor `formatted_duration` (e.g. `45 min`, `1 hr 30 min`) | Views must not calculate; minutes → text is logic | `<x-site.service-card>`, services pages, booking | Done |
| 2 | `Service` has `slug`, `price` (decimal, NZD GST incl.), `duration_minutes`, `is_featured`, `category_id` | Cards, `/services/{slug}`, `/book?service=slug` | Home, services pages | Done |
| 2a | `Service` column `summary` (short text, max ~120 characters) | Cards show a one-line summary; cutting the long `description` in the view would be logic | `<x-site.service-card>` | Done |
| 3 | `Category` column `icon` (Bootstrap Icons name, e.g. `scissors`) | Home "services strip" shows one icon per category | Home | Done |
| 4 | `Staff` has `slug`, `role` (e.g. "Senior Stylist"), `bio`, `specialties` (plain text, e.g. "Precision cuts, balayage"), `photo` | Staff card and `/book?staff=slug` | `<x-site.staff-card>`, team page | Done |
| 4a | `Staff` accessor `photo_url` (full URL of the photo, or `null` if no photo) | The view must not build storage paths; `null` shows the placeholder | `<x-site.staff-card>` | Done |
| 5 | `Offer` has `title`, `description`, `promo_code` (nullable), `valid_until`, and an accessor `discount_label` (e.g. `20% OFF`, `$10 OFF`) | Offer card shows the label; building it from type + value is logic | `<x-site.offer-card>`, offers page | Done |
| 5a | `Offer` casts `valid_until` as `date` | The card calls `$offer->valid_until->format('d/m/Y')`, which needs a Carbon date | `<x-site.offer-card>` | Done |
| 6 | `Testimonial` has `customer_name`, `text`, `rating` (integer 1–5) | Stars on testimonial cards | Home, about page | Done |
| 6a | `Category` has `slug`, a `services` relation and an order column | Category filter, `/services#slug` | Services page | Done |
| 6b | `Service` has a longer `description`, and a `staff` relation (`service_staff`) limited to active staff | "Stylists who do this" on the detail page; inactive service must give 404 | Service detail | Done |
| 6c | `Package` has `slug`, `description`, `services` relation, and accessors `original_price`, `savings` | "You save $X" must not be calculated in views | `<x-site.package-card>` | Done |
| 6d | `GalleryImage` has `title`, image URL accessor, `category_id` (or category slug), active flag and order | Gallery grid, filter, lightbox, pagination | Gallery | Done |
| 6e | `Faq` has `question`, `answer`, order, `active()` scope | FAQ accordion | FAQ | Done |
| 6f | `BusinessHour` with a ready display format per day (e.g. `9:00 am – 5:30 pm` / `Closed`) | Contact page and footer | Contact, footer | Done |
| 6g | `Booking` reference format: the customer side now makes `DS-` + 6 characters from `ABCDEFGHJKMNPQRSTUVWXYZ23456789` (e.g. `DS-7K4Q2M`); please use the same format and a unique index on `reference` | Confirmation URL rule and lookup form | C4, C5 | Done (`DS-` + 12 characters, unique index; lookup form matches) |
| 6h | `SlotService`: which dates are bookable (closed days, closed dates, max days ahead) as a method or setting, e.g. `booking_days_ahead` | Date step disables closed days | Booking (C4) | Done |
| 6k | Please confirm the exact signatures the customer side already calls (demo copies in `app/Support/Site/`): `SlotService::getAvailableSlots(Carbon $date, ?int $serviceId, ?int $packageId, ?int $staffId): array` (list of `"H:i"` strings), `SlotService::isSlotAvailable(Carbon $date, string $startTime, ?int $serviceId, ?int $packageId, ?int $staffId): bool` (the master prompt does not list its parameters), `PricingService::calculate(?int $serviceId, ?int $packageId, ?string $offerCode): array` with keys `original`, `discount`, `final`, `offer_id` (`offer_id` null when the code is unknown/expired/not for this item) | `BookingController` | Booking (C4) | Done |
| 6l | Settings `booking_days_ahead` (21), `slot_minutes` (30), `cancel_notice_hours` (24), `auto_confirm_bookings` (false); `Service.duration_minutes` and a total duration for packages (accessor `duration_minutes`); `Offer` `type` (percent/fixed), `value`, `valid_from`, `valid_until`, `promo_code` stored in CAPITALS | Slot length, end time, price; currently in `config/salon.php` and `DummyData` | Booking (C4/C5) | Done |
| 6m | `customers.phone` stored in one normal form (e.g. `0211234567`: no spaces, `+64` → `0`), so "find or create by phone" and booking lookup match. The customer side has `AppSupportSiteNzPhone::normalize()` for this | Same person typing `+64 21…` or `021…` | Booking, manage booking | Done (stored as `+64…` by `BookingService::normalizePhone()`) |
| 6n | Online cancel by the customer: which columns to set besides `status = cancelled` (e.g. `cancelled_at`, `cancellation_reason = "Cancelled online by customer"`), and should `ActivityLogger` record it? | `BookingController@cancel` | Manage booking (C5) | Done (`BookingService::cancelByCustomer()`: reason + `ActivityLogger`) |
| 6j | `ContactMessage` model (`contact_messages` table) with fillable `name`, `email`, `phone` (nullable), `subject`, `message`, and a read/unread flag for the admin | `ContactController::saveMessage()` will call `ContactMessage::create($data)` | Contact form (C3) | Done |
| 6i | `SlotService`/`PricingService` method signatures for service OR package, any stylist, promo code | `/book/slots`, `/book/price`, `store` | C4 | Done |

## 2. Settings keys (`setting('key')`)

Please confirm these exact key names (or tell us yours) so both sides use the same ones.
Done with the names in `SettingService::DEFAULTS` (e.g. `salon_phone`, `salon_email`, `salon_address`, `cancellation_notice_hours`, `auto_confirm`); the customer side uses those.

| # | Key | Example / note | Status |
|---|---|---|---|
| 7 | `salon_name`, `tagline` | "DS Signature Hair & Beauty Salon", "Look Good, Feel Beautiful" | Done |
| 8 | `logo` | Path of the **full official logo** uploaded in the admin panel (replaces the fixed `logo-official.webp`; footer and About page). The upload must accept **transparent PNG and WebP** (e.g. `mimes:png,webp`), keep the transparency and never convert to JPG | Done |
| 8a | `logo_badge` | A **separate** setting for the small round badge (replaces the fixed `logo-badge.png`; navbar and error pages). `logo` and `logo_badge` must be two different settings, because the shapes and sizes differ. Same upload rules (transparent PNG/WebP) | Done |
| 9 | `hero_image` | Optional home hero image; empty = CSS gradient placeholder | Done |
| 9a | `about_image` | Optional image for the home "About" preview and the about page; empty = gradient placeholder | Done |
| 10 | `phone`, `email`, `address`, `map_url` | Footer and contact page | Done |
| 11 | `facebook_url`, `instagram_url` | Footer social links | Done |
| 12 | `hero_title`, `hero_text`, `about_text` | Home and about page text | Done |
| 13 | `booking_policy`, `cancel_notice_hours`, `auto_confirm_bookings` | Booking review step and manage-booking (C4/C5) | Done |
| 13b | Settings keys for `address`, `phone`, `phone_link` (or a rule to make the `tel:` link) and `instagram_url`; opening hours from `business_hours` (day name, open time, close time) | `config/salon.php` holds these as sample values until C3 | Footer, contact, SEO data, booking dates | Done |
| 13c | **Everything must be customisable from the admin panel:** salon name, tagline, logo, phone, WhatsApp, email, address, map URL, opening hours, and a **list of social links** (admin can add / edit / delete / reorder; each row has `name`, `icon` (Bootstrap Icons name, e.g. `tiktok`), `url`, `active`). Every value in `config/salon.php` must exist as an admin setting; in C3 the customer side will use `setting()` instead of `config()`. Please validate social URLs as `https://` and the WhatsApp link as `https://wa.me/…` when saving | `config/salon.php` now holds the real phone, WhatsApp, Instagram and TikTok links (Facebook empty) and `social_links` as a list; replaces #11 | Footer, contact page, SEO data (`sameAs`) | Partly done (four fixed social URL settings, not an editable list) |
| 13d | Address as separate settings: `street_address`, `suburb`, `city`, `postcode`, `country` (plus the one-line `address`), `latitude`, `longitude`, `map_url` (Google Maps embed link), and a new `directions_url` (short Google Maps link for "Get directions"). Please validate `map_url` as `https://www.google.com/maps/…` or `https://www.google.com/maps?…`, and `directions_url` as `https://maps.app.goo.gl/…` or `https://www.google.com/maps…` when saving | Contact page map + directions button, footer link, JSON-LD `PostalAddress` + `geo`. Real values are in `config/salon.php` until C3 | Done |
| 19 | Admin uploads for photos: `hero_image` and `about_image` settings, a `photo` on each staff member, and gallery images (`gallery_images`) | Demo photos (Pexels) sit in `public/images/site/photos/` as WebP until C3; in C3 the pages read the uploaded files instead (see `docs/photo-credits.md`) | Done |
| 13a | Salon owner confirms the wording of booking, cancellation and privacy policies and FAQ answers | Current text is a draft written by the developer | Policies, FAQ | Pending |
| 20 | Settings for a TikTok display name and a mobile number (WhatsApp is only a link today) | Real salon content | Footer, contact page | Pending |
| 21 | One buffer per **booking**, not per service: package duration should be the sum of base service minutes + 15, rounded to 15 (a duration column or setting used by `Package` and `SlotService`) | `Package` and `SlotService` add up the service durations, so each included service carries its own buffer | Booking slots for packages | Partly done: nullable `packages.duration_minutes` added (fix/booking-staff-preselect-and-package-time); `Package` and `SlotService` use it when > 0, else the sum. Admin package form field still needed |

## 3. Security / config

| # | Request | Why | Status |
|---|---|---|---|
| 14 | Confirm the Content-Security-Policy allows: `script-src 'self'`, `style-src 'self'`, `font-src 'self'`, `img-src 'self' data:` | Bootstrap and fonts are local. Bootstrap's CSS uses small `data:` SVG images (navbar toggler, select arrow, checkbox), so `img-src` needs `data:` | Done |
| 15 | Team decision: remove Tailwind/Vite from `package.json` | The AI assistant guide does not allow Tailwind; the site does not use `@vite` | Pending |
| 18 | CSP note: the layout has one `<script type="application/ld+json">` data block (never executed). `script-src 'self'` is enough; do not add `'unsafe-inline'`. Admin side must not rewrite `public/robots.txt` without telling us (maybe add `/admin` there) | SEO data and robots rules | Done |
| 17 | For information: `resources/views/errors/**` (customer side) is used by the **whole** app, including admin URLs. Live server must have `APP_DEBUG=false` | Avoid two sets of error pages and leaked error details | Done (noted; `APP_DEBUG=false` on the live server) |
| 16 | CSP must allow the Google Map iframe (`frame-src https://www.google.com`) | Contact page map | Done |
