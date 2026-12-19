# Customer Side Guide – DS Signature Hair & Beauty Salon

This guide explains the **customer (public) side** of the salon website: what every file does, how a request travels, what each phase built, how the site is kept secure, and likely viva questions.

- Written in simple English, with Roman Urdu where it helps.
- **Updated at the end of every phase** (rule in the AI assistant guide, Section 2).
- **Last updated:** forms branch (`feature/customer-forms`): address and map, working contact form, booking flow with demo slots and pricing, booking lookup and cancel.

---

## 1. Folder structure

Only customer-side files are listed. Admin-side files belong to my partner (see the AI assistant guide, Section 4).

### Routes and controllers

| Path | What it does | Why it exists |
|---|---|---|
| `routes/web.php` | Lists every public URL and gives each one a **name** (`home`, `services.index`, …) | Views use `route('name')`, so if a URL changes we edit only this file |
| `app/Http/Controllers/PageController.php` | One method per page; each returns a view | Keeps controllers thin. In later phases some pages move to their own controller (`ServiceController`, …) |
| `app/Http/Controllers/HomeController.php` | `index()` sends the home page its data: hero image, categories, featured services, offers, team, testimonials | The home page needs a lot of data. **Dummy objects until C3**, one private method per section |

| `app/Http/Controllers/SitemapController.php` | Builds `/sitemap.xml` | Tells search engines which pages exist |
| `app/View/Components/Site/SalonSchema.php` + `components/site/salon-schema.blade.php` | schema.org `HairSalon` data in every page | Search engines can show hours and phone |
| `app/Http/Controllers/ContactController.php` | `store()` checks and "saves" a contact message, then redirects back | Thin controller: validation is in the Form Request |
| `app/Http/Requests/StoreContactRequest.php` | Rules for the contact form (incl. honeypot) | Validation in one class, not in the controller |
| `app/Http/Controllers/BookingController.php` | Booking form, `slots()` and `price()` JSON, `store()`, confirmation page, lookup + cancel | Thin: rules in `StoreBookingRequest`, logic in the partner's `SlotService`, `PricingService`, `BookingService` |
| `app/Http/Requests/StoreBookingRequest.php` | Booking rules; maps `item` to `service_id` / `package_id` (`exists` + active) | Exactly one item; no price accepted |
| `app/Http/Requests/LookupBookingRequest.php` | Reference (`DS-` + 12) + phone rules for lookup and cancel | Same rules for both forms |
| `app/Support/Site/NzPhone.php` | NZ phone regex + `normalize()` | Same phone rule in every form |
| `app/Support/Site/SitePhotos.php` | Finds a real photo (WebP first) and its size, or `null` | Views never check files |
| `app/Console/Commands/OptimizePhotos.php` | `php artisan site:optimize-photos`: WebP copies, max 1600/1000 px | Faster pages without a new package |
| `app/Support/Site/SalonLinks.php` | Checks the map, directions and WhatsApp links (must start with a known safe address) | One place for the "safe link" rule; used by the contact page, footer and JSON-LD |
| `app/View/Components/Site/Footer.php` | Gives the footer the checked "Get directions" link | Keeps the check out of the view |
| `app/View/Components/Site/SocialLinks.php` + `components/site/social-links.blade.php` | Social icons from the `social_links` list (footer + contact page); skips empty and non-`https://` links | One list, one loop: the admin can add or remove links later without changing views |
| `app/View/Components/Site/MobileBookBar.php` + `components/site/mobile-book-bar.blade.php` | Sticky "Book Now" / Call / WhatsApp bar on phones | Decides in PHP (not in the view) that the bar is hidden on `/book` |
| `public/robots.txt` | Asks search robots to skip private pages; points to the sitemap | SEO |

### Config

| Path | What it does | Why it exists |
|---|---|---|
| `config/salon.php` | Salon name, tagline, phone, WhatsApp link, email, address (one line + separate parts), latitude/longitude, map link, directions link, `social_links` list (name, icon, url), opening hours. Everything is **real** except the email (sample) | One place to change them. Read with `config('salon.phone')`. In C3 these come from `setting()` |

### Views (Blade)

| Path | What it does | Why it exists |
|---|---|---|
| `resources/views/layouts/app.blade.php` | Master layout: `<head>` (title, meta description, CSRF meta tag, icons, fonts, CSS), skip link, navbar, `<main>`, footer, JS | Every page shares one layout, so the header/footer are written once |
| `resources/views/components/site/navbar.blade.php` | Header: logo (text from `config('salon.name')`), menu links, small "My Booking" pill + pink "Book Appointment" button, mobile hamburger menu ("My Booking" is a normal link there) | Same navbar on every page |
| `resources/views/components/site/nav-link.blade.php` | One menu link; adds `active` class + `aria-current="page"` on the current page | Avoids repeating the same "is this page active?" code 8 times |
| `resources/views/components/site/logo.blade.php` | Round badge image + two-line text logo | Logo in one place; in C3 the image comes from `setting('logo_badge')` |
| `resources/views/components/site/footer.blade.php` | Dark footer: full logo, contact, opening hours, quick links, social links | Same footer on every page. Details come from `config/salon.php`; an empty value hides its line or icon |
| `resources/views/components/site/section-title.blade.php` | Section heading: small "eyebrow" line, `<h2>`, optional intro text; centred or left | Every section heading looks the same |
| `resources/views/components/site/service-card.blade.php` | Service card: name, summary, duration, `$85.00 GST incl.`, "Book this" → `/book?service=slug` | Used on home, services page, later more |
| `resources/views/components/site/offer-card.blade.php` | Offer card: discount badge, title, text, promo code + Copy button, "Valid until DD/MM/YYYY" | Used on home and offers page |
| `resources/views/components/site/staff-card.blade.php` | Stylist card: photo or placeholder, name, role, specialties, "Book with {name}" → `/book?staff=slug` | Used on home and team page |
| `resources/views/pages/home.blade.php` | Home page: hero, category strip, featured services, offers, about preview, team, testimonials, dark call-to-action | **Designed in C2a** |
| `resources/views/pages/*.blade.php` (others) | Placeholder pages: services, packages, offers, team, gallery, about, faq, contact, policies | So every navbar link works from day one; real designs come in C2 |
| `resources/views/booking/create.blade.php`, `confirmed.blade.php`, `manage.blade.php` | Six-step booking form (posts to `booking.store`), confirmation page, manage-my-booking lookup | Booking works with demo data until C3 |

| `resources/views/errors/layout.blade.php` + `404`, `419`, `429`, `500`, `503` | Friendly error pages with Home and Contact links | Laravel picks the file by the error number; nothing technical is shown |

### Public files (served directly to the browser)

| Path | What it does | Why it exists |
|---|---|---|
| `public/css/style.css` | All our CSS: fonts, colour variables, Bootstrap overrides, navbar, footer, page header, reduced motion | One CSS file, no inline styles (CSP rule) |
| `public/js/app.js` | Light/dark toggle button, navbar shadow, Esc closes the mobile menu, promo code Copy button, category filter, gallery lightbox, "are you sure?" before cancelling a booking (`.js-confirm`), scroll fade-in | One JS file, no inline scripts (CSP rule) |
| `public/js/theme.js` | Picks light or dark mode before the page is drawn (loaded in `<head>` without `defer`) | Stops a flash of the wrong colours; external file because of the CSP |
| `public/vendor/bootstrap/` | Bootstrap 5.3.8 CSS + JS bundle (JS includes Popper) | Local copy, **no CDN** |
| `public/vendor/bootstrap-icons/` | Bootstrap Icons 1.13.1 CSS + `fonts/` | Local copy; the CSS finds fonts by relative path, so the folder structure must stay the same |
| `public/fonts/` | Playfair Display + Montserrat (variable `woff2`) and `OFL.txt` | Local fonts, no Google Fonts CDN. `OFL.txt` is the free font licence (it must stay with the fonts) |
| `public/images/site/logo-badge.png` | 256×256 round badge (official neon logo on black), shown at 56px in the navbar and 96px on error pages | Small, sharp logo; the black circle works on light and dark pages |
| `public/images/site/logo-official.webp` | The client's official neon logo, **transparent background**, 800×545. Footer (220px) and About page "Our salon sign" (up to 560px) | The neon colours are made for a dark background, so it is only used on dark areas |
| `public/images/site/og-image.jpg` | 1200×630 share picture for Facebook, WhatsApp, X; also the JSON-LD `image` | 1200×630 is the size those sites use for a big preview card |
| `public/favicon.ico`, `public/apple-touch-icon.png` | Browser tab icon and iPhone home-screen icon (from the official logo) | Linked in the layout `<head>` |

### Docs and editor

`docs/brand/logo-original.jpg` is the client's original logo file (1024×1024). It is kept in `docs/`, not `public/`, because it is a source file, not something the website shows.

| Path | What it does |
|---|---|
| `docs/customer-side-guide.md` | This guide |
| `docs/partner-requests.md` | List of things to ask my partner for (columns, settings, accessors, CSP) |
| `docs/photo-credits.md` | Where the demo photos come from (Pexels) and that they must be replaced before going live |
| `.vscode/settings.json` | Prettier formats CSS/JS on save (4 spaces, single quotes); PHP/Blade are not touched |

---

## 2. Request flow

What happens when someone opens `https://site/about`:

```
 Browser:  GET /about
     │
     ▼
 public/index.php          (Laravel starts; Apache sends every request here)
     │
     ▼
 Middleware                (sessions, CSRF check on POST, CSP headers – partner's files)
     │
     ▼
 routes/web.php            Route::get('/about', [PageController::class, 'about'])->name('about')
     │
     ▼
 PageController@about()    return view('pages.about');
     │                     (later phases: the controller gets data from models/services first)
     ▼
 pages/about.blade.php     @extends('layouts.app')
     │                     @section('title', 'About Us')  @section('content') ... @endsection
     ▼
 layouts/app.blade.php     fills @yield('title') and @yield('content')
     │
     ├── <x-site.navbar />    ──► <x-site.logo />, <x-site.nav-link /> × 8
     └── <x-site.footer />
     │
     ▼
 HTML sent to browser  ──► browser then loads style.css, Bootstrap, fonts, images, app.js
```

**Roman Urdu mein:** Browser URL maangta hai → route batata hai ke kaun sa controller method chalega → controller view return karta hai → view layout ko "extend" karta hai, aur layout mein navbar/footer components lagte hain → poora HTML browser ko jata hai.

---

## 3. Phase summaries

### Phase C1 – Layout (done)

**What was built**
- Local Bootstrap 5.3.8 and Bootstrap Icons 1.13.1 in `public/vendor/`.
- 12 named GET routes and `PageController` with one method per page.
- Master layout with navbar, footer, skip link, CSRF meta tag, title + meta description per page.
- Placeholder views for all pages.
- Design system (the AI assistant guide, Section 11): colours, local fonts, Bootstrap overrides, pill buttons, cards, dark footer.
- Logo: round badge + text in the navbar, full logo in the footer; favicon and Apple touch icon.
- Sticky footer: `<body class="d-flex flex-column min-vh-100">` and `<main class="flex-grow-1">`, so short pages have no empty space under the footer.
- Image sizes: `width`/`height` attributes and CSS `aspect-ratio` on the footer logo.
- Docs: `docs/partner-requests.md`, this guide; editor settings.

**Files created or changed**
`routes/web.php`, `PageController.php`, `layouts/app.blade.php`, `components/site/{navbar,nav-link,logo,footer}.blade.php`, `pages/*.blade.php`, `booking/{create,manage}.blade.php`, `public/css/style.css`, `public/js/app.js`, `public/vendor/**`, `public/fonts/**`, `public/images/site/**`, `public/favicon.ico`, `public/apple-touch-icon.png`, the AI assistant guide, `docs/*`, `.vscode/settings.json`. Deleted: `resources/views/welcome.blade.php`.

**Why these choices**
- **Local files, not CDN:** the CSP allows only our own domain; no third party sees our visitors; the site works without the CDN.
- **Components** (`<x-site.navbar>` etc.): write once, use on every page.
- **Named routes:** URLs can change without breaking views.
- **Text logo next to the badge:** the badge alone is too small to read the salon name.
- **`navbar-expand-xl`:** the long salon name + 8 links + button only fit on one line from 1200px; smaller screens get the hamburger menu.
- **Sample contact/hours in the footer:** the real data comes from the database in C3.

---

### Phase C2a – Home page (done, dummy data)

**What was built**
- `HomeController@index` replaces `PageController@home`; the `home` route now points to it.
- Home page with 8 sections: hero (gradient placeholder with the badge logo, because there is no hero photo yet), category strip (5 cards with icons), 4 featured services, 2 offers, about preview with 3 points, 3 stylists, 3 testimonials with stars, dark call-to-action box.
- 4 reusable components: `section-title`, `service-card`, `offer-card`, `staff-card`.
- Promo code "Copy" button in `app.js`.
- `docs/partner-requests.md`: added `summary`, `photo_url`, `valid_until` date cast, `about_image`.

**Files created or changed**
New: `HomeController.php`, `components/site/{section-title,service-card,offer-card,staff-card}.blade.php`. Changed: `routes/web.php`, `PageController.php` (removed `home()`), `pages/home.blade.php`, `public/css/style.css`, `public/js/app.js`, `docs/partner-requests.md`, the AI assistant guide (`@for` allowed for star loops).

**Why these choices**
- **Dummy data as objects, not arrays:** `(object) ['name' => ...]` lets views write `$service->name`, exactly like an Eloquent model. In C3 only the controller changes; the views and components stay the same.
- **Dummy property names match the planned C3 names** (`formatted_duration`, `discount_label`, `photo_url`, `summary`), for the same reason.
- **`number_format()` in the component:** it is display formatting, not business logic, and it lives in one place (the card).
- **`$heroImage = null` from the controller:** the view only checks `@if ($heroImage)`; no `file_exists()` in the view. In C3 it comes from `setting('hero_image')`.
- **Category strip and testimonials are not components:** they are only used on the home page, so a simple `@foreach` is enough.
- **Stars in `--signature-pink`:** rose-gold is too light on white even for icons (needs 3:1). Screen readers get the hidden text "Rated 5 out of 5".
- **"Book this" has hidden text with the service name:** four identical "Book this" links would be confusing for screen-reader users.
- **Call-to-action is a rounded dark box inside the container**, so the beige gap above the dark footer looks intentional.

---

### Phase C2b – Services, packages, offers (done, dummy data)

**What was built**
- `/services`: all services grouped by category, JS category filter (works as jump links without JavaScript). Home category strip links to `/services#slug`.
- `/services/{slug}`: description, duration, price, stylists who do it, 3 other services in the category. Unknown slug = 404.
- `/packages`: included services, old price crossed out, "You save $X".
- `/offers`: offer cards with Copy button, "How to use a promo code", empty state.

**Files**
New: `DummyData.php` (trait, all sample data in one place, deleted in C3), `ServiceController`, `PackageController`, `OfferController`, `components/site/{page-header,package-card}.blade.php`, `pages/service-show.blade.php`.
Changed: `routes/web.php`, `HomeController`, `PageController`, `pages/{services,packages,offers,home}.blade.php`, `service-card.blade.php`, `style.css`, `app.js`.

**Decisions**
- Filter controls are links with `aria-current` (not `aria-pressed`, which is only valid on buttons).
- Route constraint `[a-z0-9-]+` on the slug.
- Savings are written in the dummy data, never calculated in the view.

---

### Phase C2c – Team, gallery, about, FAQ, contact, policies (done, dummy data)

**What was built**
- `/team` (staff cards with bio), `/gallery` (placeholder tiles, JS filter, Bootstrap modal lightbox, Esc closes), `/about` (story, 3 points, values, testimonials), `/faq` (accordion, 9 questions), `/contact` (details, hours, map placeholder, form design), `/policies` (booking, cancellation, privacy).
- New components: `testimonial-card` (shared by Home and About), `alert`. `staff-card` got a `showBio` prop.

**Files**
Changed: `DummyData.php`, `PageController.php`, the six `pages/*.blade.php`, `home.blade.php`, `style.css`, `app.js`.

**Decisions**
- Contact form is design only: `method="post"` + `@csrf`, and JavaScript stops the submit and says it was not sent. A GET form would put the email and phone in the URL. The route, validation and rate limit come in C6.
- Honeypot field already in the form (hidden by CSS class `.hp-field`).
- Policy and FAQ text is a **draft**; the page says so until the salon confirms it.
- Gallery pagination is left for C3 (needs real data; filtering with pagination must be decided then).

---

### Phase C2d – Booking and manage booking (done, design only)

**What was built**
- `/book`: 6 steps (service/package, stylist, date, time, details, review), Back/Next, progress bar, summary. `?service=`, `?package=`, `?staff=` preselect. Only stylists who can do the choice are shown.
- `/book/confirmed/{reference}`: sample confirmation page (`noindex`).
- `/my-booking`: reference + phone form.
- Nothing is saved or sent.

**Files**
New: `BookingController.php`, `booking/confirmed.blade.php`, `public/js/booking.js`. Changed: `booking/{create,manage}.blade.php`, `routes/web.php`, `PageController.php`, `layouts/app.blade.php` (`@yield('head')`, `@yield('scripts')`), `style.css`.

**Request flow**
`GET /book?service=balayage` → route `booking.create` → `BookingController@create` (keeps only slugs that exist, builds dates in `Pacific/Auckland`) → `booking/create.blade.php` → `booking.js` shows one step at a time.

**Decisions**
- Dates are a list of the next 21 days (not a date picker), so closed days can be disabled. Booking starts from tomorrow. Sunday is closed (sample rule).
- Without JavaScript all steps are visible on one page.
- The confirmation page shows a fixed sample booking and does not print the reference from the URL. **C4 must show it only from the session.**
- Radio names `item` (`service:slug` / `package:slug`) and `staff` are design names; C4 maps them to `service_id` / `package_id` / `staff_id`.

---

### Central salon info (done)

**What was built**
- `config/salon.php` holds all salon details. Footer, contact page, About page, page titles, meta descriptions and the booking closed days read from it.
- An empty value is not shown at all (for example no Facebook or Instagram link at the moment, and no map).
- The sample team now has **one stylist**, Aroha (Senior Stylist), who does every service and package.

**Request flow (contact page)**
`GET /contact` → route `contact` → `PageController@contact` (allows the map link only if it starts with `https://www.google.com/maps/`) → `pages/contact.blade.php` reads `config('salon.…')`.

**Decisions**
- Social links are empty until the salon gives real addresses (a link to facebook.com's home page is worse than no link). Real links were added later, see "Real contact and social links".
- Closed days in the booking date list come from the opening hours, so they are written once.

---

### Custom error pages (done)

**What was built**
- Pages for 404 (not found), 419 (page expired), 429 (too many tries), 500 (server error), 503 (maintenance).

**Request flow**
Something fails (unknown URL, `abort(404)`, bad CSRF token, an exception) → Laravel's exception handler → looks for `resources/views/errors/{code}.blade.php` → that page extends `errors/layout.blade.php`. No route or controller is needed.

**Decisions**
- A **separate small layout**, not `layouts.app`: the error page must work even if the session or database is the thing that broke (the footer will read the database in C3).
- With `APP_DEBUG=true` (our computer) a 500 error still shows Laravel's debug page. **On the live server `APP_DEBUG` must be `false`.**

---

### SEO (done)

**What was built**
- Every public page: canonical link, Open Graph and Twitter card tags (title, description, URL, image). `<html lang="en-NZ">` was already there.
- `HairSalon` JSON-LD in the layout, built from `config/salon.php`.
- `/sitemap.xml` (11 pages + every service page) and `robots.txt`.
- `/book/confirmed/…` and `/my-booking` are `noindex` and get no canonical or share tags.

**Request flow (sitemap)**
`GET /sitemap.xml` → route `sitemap` → `SitemapController@index` (list of `route()` URLs + services) → `pages/sitemap.blade.php` → response with `Content-Type: application/xml`.

**Decisions**
- **CSP:** JSON-LD is a *data block*, not a script that runs, so `script-src 'self'` does not block it (tested in the browser with that header).
- **Canonical** has no query string, so `/book?service=x` counts as `/book`.
- **robots.txt and noindex:** robots.txt asks robots not to visit; noindex keeps a visited page out of results. Neither is security.

**Before going live**
- Put the real domain in the `Sitemap:` line of `public/robots.txt`, and set `APP_URL`.
- ~~Replace the share image with a real 1200×630 picture.~~ Done in Brand 1 (`og-image.jpg`).

---

### Accessibility check (done)

**How it was checked:** every page at 375, 768 and 1024 px in Chrome, with a small script that checks: one `<h1>`, no skipped heading levels, `alt` on every image, a label on every input, no duplicate ids, text contrast (WCAG AA: 4.5:1, large text 3:1). Then the keyboard only (Tab, Enter, Space, Esc) on the navbar, gallery and booking form.

**What was fixed**

| Problem found | Fix | File |
|---|---|---|
| Offers and Team pages jumped from `<h1>` to `<h3>` (card titles) | Added a hidden `<h2>` ("Offers you can use now", "Our stylists") | `pages/offers`, `pages/team` |
| Navbar logo image said "DS Signature logo" and then the text said it again | Image `alt=""` (the text next to it already names the link) | `components/site/logo` |
| Input borders were too light (soft blush, about 1.3:1), so empty fields were hard to see | New `--field-border: #8C7A74` (more than 3:1 on white) | `style.css` |
| Bootstrap removes the outline from the menu button, accordion, close button and form fields | Our 3px pink outline is added to those classes with `:focus-visible` | `style.css` |
| Mobile menu could not be closed with the keyboard | Esc closes it and puts focus back on the menu button | `app.js` |
| `<figcaption>` was inside a `<div>`, not directly in `<figure>` (invalid HTML) | The `<figure>` itself is the card body now | `components/site/testimonial-card` |
| Two "Copy" buttons sounded the same to a screen reader | Hidden text "code WELCOME20" added to each | `components/site/offer-card` |

**Checked and already fine:** one `<h1>` on every page, all images have `alt`, all inputs have labels, skip link works, gallery tiles are buttons (Enter opens the lightbox, focus stays inside, Esc closes it and focus returns to the tile), booking steps move focus to the new step's heading, colour contrast passes everywhere.

---

### Subtle animations and mobile polish (done)

**What was built**
- Sections gently fade in (0.6 s, small move up) the first time they scroll onto the screen: `setupScrollReveal()` in `app.js` with `IntersectionObserver`, classes `.reveal` / `.is-visible` in `style.css`.
- Every page checked at 375, 768 and 1024 px.

**When the fade-in does NOT run (checked in Chrome)**
- `prefers-reduced-motion: reduce`: JS stops at once, and the CSS also forces `.reveal` visible.
- No JavaScript: the `reveal` class is only ever added by JS, so nothing is hidden.
- Sections already on screen when the page opens are left alone (no flash). Printing always shows everything.

**Mobile bug fixed**
| Problem | Cause | Fix |
|---|---|---|
| On phones (375 px) most pages could scroll sideways by 8–24 px | `.section { padding: 4rem 0 }` on `<div class="container section">` removed the container's side padding, so the row's negative margins stuck out | `.section` now sets only top and bottom padding |
| Home, About, Contact, Service detail still stuck out by 12 px | `g-5` gutter (3rem) is wider than the container padding | `g-4 g-lg-5`: smaller gap on phones, same look on desktop |

### Real contact and social links (done)

**What was built**
- `config/salon.php`: the salon's real phone (`+64 210 647 348`, shown in international format; `phone_link` `+64210647348`), WhatsApp (`https://wa.me/64210647348`), Instagram and TikTok links (tracking `?utm…` parts removed). Facebook stays empty; email, address and map are still sample/empty.
- Social links are now one list, `social_links` (`name`, `icon`, `url`). `<x-site.social-links />` shows them with one `@foreach` in the footer and on the contact page; JSON-LD `sameAs` uses the same list.
- Contact page: a "Chat on WhatsApp" button in the site's own pink button style (only when `whatsapp_url` is a `https://wa.me/` link).
- Partner request #13c: everything in `config/salon.php` must become an admin setting (social links as an add/edit/delete/reorder list).

**Request flow (footer icons)**
Any page → `layouts/app.blade.php` → `<x-site.footer />` → `<x-site.social-links />` → `SocialLinks` class reads `config('salon.social_links')`, keeps only `https://` links → `social-links.blade.php` loops over them.

### Address, map and directions (done, branch `feature/customer-forms`)

**What was built**
- `config/salon.php`: real address `19 Station Road, Manurewa, Auckland 2102`, plus separate parts (`street_address`, `suburb`, `city`, `postcode`, `country`), `latitude`/`longitude`, `map_url` (Google Maps embed) and a new `directions_url` (short Google Maps link).
- `app/Support/Site/SalonLinks.php`: one class that checks every outside link before use: map (`https://www.google.com/maps/` or `…/maps?`), directions (`https://maps.app.goo.gl/` or Google Maps), WhatsApp (`https://wa.me/`). A bad link becomes `''` and is hidden.
- Contact page: map iframe + **"Get directions"** button (new tab). Footer: "Get directions" link under the address (`app/View/Components/Site/Footer.php` passes the checked link).
- JSON-LD: `address` is now a `PostalAddress`, plus `geo` (`GeoCoordinates`) and `hasMap`.

**Request flow (footer directions link)**
Any page → `layouts/app.blade.php` → `<x-site.footer />` → `Footer` class → `SalonLinks::directionsUrl()` reads `config('salon.directions_url')` and checks the start → `footer.blade.php` shows the link only if it is not empty.

### Contact form (done)

**What was built**
- `POST /contact` (route name `contact.store`) → `ContactController@store`, limited to **3 messages per minute per IP** (`throttle:3,1,contact`; the 4th gets our 429 page).
- `app/Http/Requests/StoreContactRequest.php`: name (max 100), email (`email:rfc`, max 150), phone (optional, NZ format), subject (max 150), message (10–2000), and the honeypot `website` must be empty (`prohibited`).
- Success: **Post/Redirect/Get** back to `/contact#contact-form` with a green "Thank you" alert; the fields are empty again. Error: Laravel sends the visitor back with the errors under each field (`<x-site.field-error>`) and their typed input (`old()`).
- `app/Support/Site/NzPhone.php`: the NZ phone rule (`REGEX`) and `normalize()`, written once for the contact, booking and manage-booking forms.
- Saving: `ContactController@store` calls `ContactMessage::create($request->safe()->only([...]))`; the message lands in `contact_messages` (`is_read` = false) and shows in the admin list at `/admin/contact-messages`. The honeypot field is never saved.
- The "coming soon" alert and `js-coming-soon` class were removed from the contact form.

**Request flow**
Browser `POST /contact` → middleware (CSRF check, `throttle`) → `routes/web.php` → `StoreContactRequest` validates (fails → redirect back with errors + old input) → `ContactController@store` takes `$request->safe()->only([...])` → `ContactMessage::create()` → redirect to `contact` with `success` → `GET /contact` shows the alert.

### Booking flow with demo slots and pricing (done, C4 with demo data)

**What was built**
- `app/Support/Site/DemoSlotService.php`: `getAvailableSlots(Carbon $date, ?int $serviceId, ?int $packageId, ?int $staffId): array` and `isSlotAvailable(Carbon $date, string $startTime, …): bool`, the **same names and parameters** as my partner's `SlotService`. Rules: date from today up to `booking_days_ahead` (21), salon open that day (`config/salon.php` hours), a start every `slot_minutes` (30), the service/package must **end before closing**, no times that have **already passed today** (Pacific/Auckland), the chosen stylist must do the item, and no overlap with an active booking.
- `app/Support/Site/DemoPricingService.php`: `calculate(?int $serviceId, ?int $packageId, ?string $offerCode): array` → `original`, `discount`, `final`, `offer_id`. Promo codes from the dummy offers: `WELCOME20` (20 %, hair), `GLOW20` ($20 off Signature Facial), `SPRING10` (**expired**, always refused). Percent is capped at 100 %, a fixed discount never goes below $0.
- `app/Support/Site/DemoBookingStore.php`: keeps bookings in the **session** (demo). C3: the `Booking` model replaces it.
- Routes: `GET /book/slots` (`booking.slots`) and `GET /book/price` (`booking.price`), both validated and limited to 60 per minute; `POST /book` (`booking.store`) limited to 5 per minute.
- `app/Http/Requests/StoreBookingRequest.php`: turns the radio `item` ("service:3" / "package:2") into `service_id` **or** `package_id` (exactly one), checks ids, stylist, date (today … +20 days), time `H:i`, name, NZ phone, email, notes, promo code, "I agree" (`accepted`) and the honeypot.
- `BookingController@store`: price **only** from `DemoPricingService`; a bad promo code sends the form back; `saveBooking()` re-checks the slot, then saves with a reference like **`DS-7K4Q2M`** (no 0/O/1/I/L). `saveBooking()` is the one place where C3 puts `DB::transaction()` + `Booking::create()`.
- `/book/confirmed/{reference}`: shows the booking only if it was made **in this session**, otherwise 404. The sample data is gone.
- `booking.js`: choosing an item, stylist or date loads the free times with `fetch()` ("Loading free times…", "No times left on this day", error message); the **Apply** button checks the promo code with `fetch()` and shows price, discount and total; after a server error the form opens the step with the first error and picks the old time again if it is still free; the submit button is disabled after one click.
- Dummy data now has `id`s, `duration_minutes`, `staff_ids` and offer details (`type`, `value`, `valid_from`, `service_ids`, `package_ids`). The offers page and home show only `currentOffers()` (valid today).

**Request flow (free times)**
`booking.js` `fetch('/book/slots?date=…&service_id=…')` → `throttle:60,1,booking-json` → `BookingController@slots` → `$request->validate()` (422 JSON if wrong) → `DemoSlotService::getAvailableSlots()` → `{"slots": ["09:00", …]}` → JS builds one radio per time with `createElement` + `textContent`.

**Request flow (booking)**
`POST /book` → CSRF + `throttle:5,1,booking` → `StoreBookingRequest` (fails → back with errors + old input) → `BookingController@store` → `DemoPricingService::calculate()` → `saveBooking()` → `DemoSlotService::isSlotAvailable()` again → `DemoBookingStore::save()` → redirect to `booking.confirmed` → `confirmed()` finds the reference in the session (else 404) → `booking/confirmed.blade.php`.

### Manage my booking: lookup and cancel (done, C5 with demo data)

**What was built**
- `POST /my-booking` (`booking.lookup`) and `POST /my-booking/cancel` (`booking.cancel`), sharing one counter: **5 tries per minute per IP** (`throttle:5,1,booking-lookup`).
- `app/Http/Requests/LookupBookingRequest.php`: reference (capitals, letters/numbers/hyphen, max 20; `ds-7k4q2m` is turned into `DS-7K4Q2M`) and NZ phone.
- `BookingController::findOwnBooking()` returns the booking only if **both** the reference and the phone match (`NzPhone::normalize()`, so `+64 21 …` = `021 …`). Wrong reference and wrong phone get the **same** message: "We couldn't find a booking with those details."
- Found: the page shows the booking (POST answer, so nothing goes into the URL). The cancel form sends reference + phone again as hidden fields, with `@csrf`; `app.js` asks "Cancel booking …? This cannot be undone." (`.js-confirm`).
- Cancel rules (`canCancel()`): status `pending` or `confirmed`, and the appointment starts **more than `cancel_notice_hours` (24) hours** from now in Pacific/Auckland time. Checked when showing the button **and again** on the server when cancelling. Otherwise the page explains why (`cancelNote()`).
- Cancelling sets the status to `cancelled`, so the time is free again for others.
- The last "coming soon" code (`setupComingSoonForms` in `app.js`) is gone.

**Request flow (cancel)**
`POST /my-booking/cancel` → CSRF + `throttle:5,1,booking-lookup` → `LookupBookingRequest` → `BookingController@cancel` → `findOwnBooking()` (reference + phone) → `canCancel()` → `DemoBookingStore::save()` with status `cancelled` (C3: `$booking->update()`) → redirect to `booking.manage` with a success message.

### Booking fixes after browser testing (done, branch `feature/customer-booking-fixes`)

- **Slots with long services:** checked; `DemoSlotService` gives Bridal Glow (3 hr 30 min) every 30 minutes from 9:00 am to 2:00 pm on a free day. Fewer times only appear when another booking that day overlaps (one stylist). New tests cover both cases.
- **Promo code:** `booking.js` keeps `codeAccepted`. On step 5, **Next** works only when the promo box is empty or "Apply" accepted the code; otherwise the box turns red with a clear message. An accepted code shows a **Discount** line on step 5 and in the review. The server check is unchanged.
- **Error box:** the red "Please check your booking" box is shown only on a step that still has a server error; changing a field removes its error (`clearServerError()`), and the box hides when the step has none left.
- **Focus outline:** step headings (`legend`, focused by JS) have no outline; buttons and inputs keep the pink keyboard outline.

### Polish 1 – Real photo support (done, branch `feature/customer-polish`)

**What was built**
- Folder `public/images/site/photos/` (`photos_folder` in `config/salon.php`): `hero.jpg`, `about.jpg`, one per stylist named after the slug (`aroha.jpg`), `gallery-1.jpg` … `gallery-12.jpg`. JPG, PNG or WebP.
- `app/Support/Site/SitePhotos.php`: `find('hero')` returns `{url, width, height}` when the file exists (WebP first), otherwise `null`. Only controllers / `DummyData` call it, never a view.
- `<x-site.photo :photo="$heroImage" alt="…" />`: shows the `<img>` with its real `width`/`height`, `loading="lazy"` (the hero uses `fetchpriority="high"` instead) and `object-fit: cover`, or the gradient placeholder (`.photo-placeholder`) when there is no file.
- Gallery tiles show the photo with the caption on a light pill; the lightbox shows the large photo (`data-src`, `app.js`). The dummy gallery now has 12 pictures.
- `php artisan site:optimize-photos` (`app/Console/Commands/OptimizePhotos.php`, PHP GD only): makes a WebP copy of every JPG/PNG (hero max 1600 px wide, others 1000 px, quality 80), never makes a photo bigger, keeps the original, skips photos whose WebP is up to date (`--force` redoes all).

**How to add photos:** copy the files into `public/images/site/photos/`, run `php artisan site:optimize-photos`, reload the page.

**Request flow (home hero)**
`GET /` → `HomeController@index` → `SitePhotos::find('hero')` (checks `hero.webp`, `hero.jpg`, …) → `pages/home.blade.php` → `<x-site.photo>` prints `<img>` or the placeholder.

### Polish 2 – Luxury home design (done)

**What was built**
- Hero: soft blush glow background (CSS gradients), **arch-shaped photo** (`border-radius: 50% 50% 1.5rem 1.5rem / 40% 40% …` = half circle on top) with a thin rose-gold copy of the arch behind it, a small rose-gold sparkle, **"Feel Beautiful" in Great Vibes** (script font), a trust line "Loved by our clients" with five pink stars (screen readers hear "rated 5 out of 5"), and two buttons with an arrow that slides 4 px on hover/focus.
- Great Vibes (`public/fonts/great-vibes.woff2`, OFL, copyright added to `OFL.txt`), preloaded only on the home page through the new `@yield('preload')` in the layout head.
- Services strip: icons in white circles with a rose-gold ring; on hover/focus a soft rose-gold + pink glow.
- `<x-site.divider />`: rose-gold line – flower – line, above "Featured Services" and "About us".
- Testimonials became the one **dark luxury section** (`.section-dark`): black with faint pink/rose-gold glows, rose-gold eyebrow, stars and names, white heading, soft-blush text, a pink quote mark on each card. The last call-to-action is now a **light** blush band (`.cta-band-light`), so two dark blocks never sit next to each other.
- Reduced motion: the arrow and the card lift do not move at all (`transform: none`), and every transition is instant.

**Contrast (WCAG AA)**
| Text | Background | Ratio | Rule |
|---|---|---|---|
| Soft blush `#EADBD5` (review text) | `#111013` | ≈ 13 : 1 | body text ≥ 4.5 |
| Rose-gold `#C99A72` (eyebrow, names, stars) | `#111013` | ≈ 7.5 : 1 | small headings on dark allowed |
| Pink `#D93678` ("Feel Beautiful", large script) | white | ≈ 4.4 : 1 | large text ≥ 3 |
| Text secondary `#51433F` | soft blush (CTA band) | ≈ 7 : 1 | body text ≥ 4.5 |

### Polish 3 – Inner pages (done)

**What was built**
- Page headers: two soft blush/rose-gold glows and very faint diagonal rose-gold lines (`repeating-linear-gradient`), all CSS, no image.
- Service cards: more padding, a **"Popular"** badge on featured services (`$service->is_featured`, white on pink-dark 5.6 : 1), duration and a highlighted price in one row above a thin line (`.price-row`).
- Package cards: rose-gold top border, a black **"Save $X"** ribbon, an "Includes" label, a large Playfair price and an arrow button.
- Team cards: the stylist photo (or placeholder) now has the same **arch shape** as the hero.
- Gallery: on hover / keyboard focus a rose-gold ring appears; real photos also zoom 6 % with a dark veil (`:has(.gallery-photo)`), while gradient tiles keep dark text without a veil, so the caption always stays readable. No zoom with reduced motion.

### Polish 4 – Sticky mobile book bar (done)

**What was built**
- On phones only (`d-md-none`, below 768 px) a white bar is fixed to the bottom of the screen: round **Call** and **WhatsApp** icons (48 px, easy to tap) and a pink **"Book Now"** button.
- Phone and WhatsApp come from `config/salon.php`; the WhatsApp link goes through `SalonLinks::whatsappUrl()`, so a link that is not a real `https://wa.me/` link is simply not shown.
- **Not shown on `/book`**: `MobileBookBar::shouldRender()` returns `false` on the `booking.create` route (Laravel then renders nothing). The view has no `@if` for this.
- **Footer stays visible**: a dark spacer with the same height as the bar sits after the footer, so the last footer line can be scrolled above the bar. `env(safe-area-inset-bottom)` adds room for the iPhone home bar.
- Accessibility: the bar is a `<nav aria-label="Quick contact and booking">`; icon links have `aria-label` ("Call us on +64 210 647 348", "Chat with us on WhatsApp (opens in a new tab)"); icons are `aria-hidden`; visible focus ring. Hidden when printing.

**Request flow:** any page → `layouts/app.blade.php` → `<x-site.mobile-book-bar />` → `App\View\Components\Site\MobileBookBar` (reads config, decides `shouldRender()`) → `components/site/mobile-book-bar.blade.php`.

### Polish 5 – Check at 375 / 768 / 1280 px (done, nothing broken)

- **Before:** every page (`/`, services, service detail, packages, offers, team, gallery, about, FAQ, contact, policies, `/book`, `/my-booking`) was opened at 375, 768 and 1280 px in headless Chrome. **After:** no sideways scrolling on any page; the mobile bar does not cover the footer.
- **Contrast (worked out by hand, WCAG formula):** body text `#51433F` on page 8.6 : 1, on white 9.4 : 1; pink-dark on page 5.1 : 1, on white 5.6 : 1; white on pink buttons 5.6 : 1; rose-gold only on dark (7.5 : 1). Pink-dark on soft blush is 4.1 : 1, so it is used there only for icons (3 : 1 needed).
- **Performance:** both main fonts are preloaded, the script font only on the home page; images have `width`/`height` (no layout jump) and `loading="lazy"` below the fold; the hero photo is not lazy. No fix was needed, so this part has no commit.

### Polish 7 – Dark mode with toggle (done)

**What was built**
- Bootstrap 5.3 colour modes: `<html data-bs-theme="light|dark">`. Bootstrap switches its own parts (forms, modal, close button, menu icon); our CSS switches with a few **theme variables**.
- **Brand colours never change** (`--primary`, `--white`, `--signature-pink-dark`, `--rose-gold`, `--soft-blush`). **Theme colours** do: `--background`, `--surface`, `--line`, `--text-primary`, `--text-secondary`, `--accent-text`, `--band-dark`, `--btn-hover-bg`, `--field-border`, `--glow`. Their dark values are in one block: `:root[data-bs-theme="dark"]`.
- Pink text in dark mode is a lighter pink `#F27BAA` (6.6 : 1 on cards). Pink **buttons** keep `#C02A66` with white text (5.6 : 1); on hover they get darker (`#A0215A`, 7.3 : 1).
- **Footer** stays darker than the page (`#0B0A0C` vs `#151317`) with a thin rose-gold line on top, so it is clearly separate.
- Gallery tiles and photo placeholders stay light "pictures" with dark captions in both modes.
- **Before → after fixes found while checking:** Bootstrap's `.text-secondary` is grey `#6c757d` (only 3.6 : 1 on dark cards) → now our own colour in both modes (`--bs-secondary-rgb`); the FAQ arrow was blue in dark → our pink; the navbar button wrapped onto two lines → `white-space: nowrap` + smaller margins (no overflow at 1200 px).
- **Toggle:** a round sun/moon button next to the menu button (`aria-label="Dark mode"`, `aria-pressed` true/false). It has `hidden` until `app.js` wires it, so it never appears without JavaScript.
- **No flash of wrong colours:** `public/js/theme.js` is a tiny external script in `<head>` **without `defer`**. It reads the saved choice (`localStorage`, inside `try/catch`) or else the device setting (`prefers-color-scheme`) and sets `data-bs-theme` before anything is drawn. It is also in the error-page layout.

**Request flow:** page loads → `theme.js` sets the theme → CSS variables give the colours → click on the toggle → `setupThemeToggle()` in `app.js` flips `data-bs-theme`, updates `aria-pressed`, saves the choice.

### Polish 8 – Demo photos (done)

- 15 demo photos from **Pexels** (free licence): `hero`, `about`, `aroha`, `gallery-1` … `gallery-12`. Credits and the "replace before going live" note (especially `aroha`) are in `docs/photo-credits.md`.
- `php artisan site:optimize-photos` turned 29 MB of JPGs into **2.2 MB of WebP** (hero 1600 px wide, others 1000 px).
- **Only the WebP files are in Git.** The original `.jpg/.jpeg/.png` files in `public/images/site/photos/` are in `.gitignore`. A fresh clone still shows every photo, because `SitePhotos::find()` looks for `.webp` first (test `test_webp_alone_is_enough`).
- `docs/partner-requests.md` #19: in C3 the admin uploads the hero/about images, staff photos and gallery images.
- The team-card placeholder test now points to an empty photo folder, so it still tests the placeholder although `aroha.webp` exists.

### Brand 1 – Official salon logo (done, branch `feature/customer-brand`)

**What was built**
- The client's official neon logo replaces the old logo everywhere: navbar badge (`logo-badge.png`), footer (`logo-official.webp`), favicon and Apple touch icon. The old footer logo file (dark background, 640×523) is deleted and no file refers to it.
- Footer `<img>`: `width="220" height="150"` (800×545 scaled down) and CSS `aspect-ratio: 800 / 545`, so no layout shift. Alt text: "DS Signature Hair & Beauty Salon logo".
- Share tags: `og:image` and `twitter:image` → `og-image.jpg` with `og:image:width` 1200, `og:image:height` 630 and `og:image:type`; `twitter:card` is now `summary_large_image` (big picture instead of a small square).
- `HairSalon` JSON-LD: `logo` = `logo-official.webp`, `image` = `og-image.jpg` (`SalonSchema.php`).
- About page: new dark band (`.section-dark`) between "Our story" and "Our values", eyebrow "Our salon sign", logo up to 560px wide (`.brand-sign`). It is dark in **both** themes because `--band-dark` is near-black in light and dark mode, and the neon logo needs a dark background. On phones it is 100% wide.
- Error pages already used `logo-badge.png`; the new badge is still square, so `96×96` stays correct (tested).
- `docs/partner-requests.md` #8 and #8a: the admin upload must accept transparent PNG/WebP, and `logo` (full logo) and `logo_badge` (round badge) are two separate settings.

**Request flow (About page)**
`GET /about` → route `about` → `PageController@about` → `pages/about.blade.php` (extends `layouts.app`) → `<img src="{{ $logoUrl }}">` inside `section.section-dark`. Since C3 `$logoUrl` = `SitePhotos::logoUrl()` (admin upload, otherwise `logo-official.webp`).

**Tests** (`tests/Feature/Site/BrandLogoTest.php`): footer shows `logo-official.webp`; head has `og-image.jpg` with width/height and `summary_large_image`; JSON-LD logo and image; About page shows the dark logo band; error page shows the badge; **no public page** still refers to the old footer logo file.

### Polish 9 – Mobile navbar on one row (done)

- **Problem:** at 375 px the theme button and menu button dropped below the logo.
- **Fix (CSS only):** below 1200 px the logo gets `flex: 1 1 0; min-width: 0`. Flex-basis 0 means the logo only takes the space left after the two buttons, so the row never breaks. Below 576 px the logo is smaller (badge 44 px, name 1.1rem, small line 0.58rem) and the menu button has less padding, so it also fits at **320 px** without overflow.
- **Why not `flex-nowrap` on the whole navbar?** The opened menu must still go to its own line below (Bootstrap gives it `flex-basis: 100%`), and that needs wrapping.
- **Same colour for every menu link:** `:visited` and `:focus` use `--text-primary` too (light and dark, because the variable changes with the theme). The pink hover colour is only for devices with a mouse (`@media (hover: hover)`), because on phones a tapped link kept the pink hover/focus colour and looked "visited". The active page link stays pink.

### Phase C3 part 1 – Catalogue pages from the database (done, branch `feature/customer-real-data`)

**What was built**
- The admin panel now lives in this repo (one app, one MySQL database `salon_db`). Home, services, service detail, packages, offers, team, gallery, about, FAQ and the sitemap read **models** instead of `DummyData`:

| Page | Query (controller) |
|---|---|
| Home | `Category::active()`, `Service::active()->featured()`, `Offer::currentlyValid()`, `Staff::active()`, `Testimonial::approved()` |
| `/services` | `Category::active()->with(['services' => active, sorted])` – 2 queries in total (eager loading) |
| `/services/{slug}` | `Service::active()->with(['category', 'staff' => active])->where('slug', …)->firstOrFail()` – **404** when the service or its category is switched off or deleted |
| `/packages` | `Package::active()->with('services')` – `original_price` / `savings` are model accessors |
| `/offers` | `Offer::currentlyValid()` (active, inside its dates, usage limit not reached) |
| `/team`, `/faq`, `/about` | `Staff::active()`, `Faq::active()`, `Testimonial::approved()` |
| `/gallery` | `GalleryImage::active()->paginate(12)` + page links |
| `/sitemap.xml` | only `Service::active()` slugs |

- Everything is sorted by `sort_order`, so the admin decides the order.
- **Images from the admin panel** (`SitePhotos`): `fromSetting('hero_image', 'hero')` and `fromSetting('about_image', 'about')` use the image uploaded in Admin → Settings, otherwise the website's own WebP file, otherwise the gradient placeholder. `logoUrl()` / `badgeUrl()` do the same for `setting('logo')` / `setting('logo_badge')` (navbar, footer, About sign, home hero placeholder, JSON-LD). `fromStorage()` returns `{url, width, height}` so the `<img>` still has its real size (no layout shift). Error pages keep the fixed badge file on purpose: they must work even when the database is down.
- New class component `App\View\Components\Site\Logo` gives the navbar its badge URL (the view stays plain HTML).
- `package-card` lists `$package->services` (no more `service_names`); the gallery tile uses `$image->category`, the photo from the public disk and a `tone` (gradient colour) set in the controller.
- The booking page moved to the database in C3 part 2 (below); `DummyData` and the `Demo*` classes are deleted.

**Request flow (service detail)**
`GET /services/balayage` → route `services.show` → `ServiceController@show('balayage')` → `Service::active()->with([...])->where('slug', 'balayage')->firstOrFail()` (not found / inactive → 404 page) → `pages/service-show.blade.php` gets `$service`, `$category`, `$stylists`, `$related`.

**Tests**
- New trait `tests/Feature/Site/SeedsSiteData.php`: `RefreshDatabase` + `SiteDemoSeeder` on a fake public disk. It removes the seeded settings and business hours again, so contact details still come from `config/salon.php` and old tests can change them with `config([...])`.
- New `CatalogueFromDatabaseTest`: price changed **through the real admin form** shows on `/services` and the detail page; inactive / deleted service → hidden + 404 + not in sitemap; inactive category hides its services; inactive package, stylist, FAQ, gallery picture hidden; expired offer hidden; package card uses model values; gallery pagination.
- `SitePhotosTest`: admin hero/badge images win over the files; missing setting file falls back to the logo files; staff and gallery photos come from the public disk.
- **Local setup note:** uploaded images use `APP_URL` (`/storage/...`). Set `APP_URL` in `.env` to the address you open (e.g. `http://127.0.0.1:8000`), otherwise the browser asks a different host and the CSP blocks the image.

### Phase C3 part 2 – Real booking (done, branch `feature/customer-real-booking`)

**What was built**
- `BookingController` uses the partner's shared services instead of the demo ones:

| Step | Now |
|---|---|
| Form lists | `Service::active()`, `Package::active()->with('services')`, `Staff::active()->with('services:id')`; `staff_list` = stylists who can do every service of the choice |
| Dates | `SlotService::getBookableDates()` (admin `max_days_ahead`, open days, closed dates); days in between are shown disabled |
| `GET /book/slots` | `SlotService::getAvailableSlots()` → only `substr(start_time, 0, 5)`, e.g. `["09:00"]` (no staff ids) |
| `GET /book/price` | `PricingService::calculate()`; unknown service/package → 422 JSON |
| `POST /book` | `BookingService::create([...], 'online')`: transaction + locks, slot re-check, server price, blocked customer check, promo `used_count`, reference `DS-` + 12 characters |
| Errors | `BookingService` throws `ValidationException` (taken time → `start_time`, blocked → `phone`, bad code → `offer_code`, renamed to our `promo_code`) → back to the form with old input |
| Confirmation | `store()` saves the booking **id** in the session; `confirmed()` only finds `id = session id AND reference = URL` (else 404) |
| Lookup / cancel | `BookingService::findForCustomer()`, `canCustomerCancel()`, `cancelByCustomer()` |

- `StoreBookingRequest`: `Rule::exists(...)->where('is_active', true)->whereNull('deleted_at')` for service, package, stylist. Days too far ahead / closed days are refused by `BookingService` (no free time).
- Route pattern and lookup rule: `DS-[A-Z0-9]{12}`. Throttles, honeypot and Post/Redirect/Get are unchanged.

**Request flow (save a booking)**
`POST /book` → CSRF + `throttle:5,1,booking` → `StoreBookingRequest` (fails → form + errors) → `BookingController@store` → `BookingService::create()` (`DB::transaction` → lock staff/offers → `SlotService` → `PricingService` → `Customer::firstOrCreate` by `+64…` phone → blocked? → `Booking::create` → `increment('used_count')`) → session `booking_id` → redirect `booking.confirmed` → `booking/confirmed.blade.php`.

**Tests** (`BookingFlowTest`, `ManageBookingTest`, now on the database with the opening hours seeded): double booking (same time, chosen stylist, overlap), tampered price/offer/status ignored, blocked customer refused (other phone format too), online booking appears in Admin → Appointments, inactive service not bookable, slots JSON has only times, lookup from another device, admin cancel shows on Manage booking.

### Polish – "DS Signature" name + "My Booking" pill (done, branch `feature/ds-name-nav`)

- Salon name is now **"DS Signature Hair & Beauty Salon"** everywhere (`config/salon.php`, `SettingService::DEFAULTS`, views, tests, docs).
- The navbar text logo is no longer hardcoded: `App\View\Components\Site\Logo` reads `config('salon.name')` and splits it after the first two words ("DS Signature" big, "Hair & Beauty Salon" small). A name changed in Admin → Settings shows in the logo too.
- Navbar: the "Manage My Booking" menu link is gone. From 1200px a small outline pill **"My Booking"** sits next to "Book Appointment" (`white-space: nowrap`); below 1200px the opened menu has a normal "My Booking" link (`d-xl-none`). Between 1200 and 1399px the logo, link padding and button padding are a little smaller, so everything stays on **one line** at 1200px.
- Note: a database that already saved the old name in `settings.salon_name` keeps it until it is changed in Admin → Settings (the seeder never overwrites saved values).

---

## 4. Security

| Rule | Attack it stops | How / where | Status |
|---|---|---|---|
| **CSRF token** | **CSRF**: another website secretly submits a form (e.g. a booking) using the visitor's browser | `<meta name="csrf-token">` in `layouts/app.blade.php`; `@csrf` in every form; `fetch()` POST sends it in the `X-CSRF-TOKEN` header. Laravel rejects POSTs without a valid token (419 error) | Meta tag **done (C1)**; forms in C4–C6 |
| **Escaped output `{{ }}`** | **XSS**: someone saves `<script>` in a name/review and it runs in other visitors' browsers | Every view uses `{{ }}` (turns `<` into `&lt;`). `{!! !!}` is never used for user or database data | **Done (C1)**, checked in every phase |
| **Content-Security-Policy** | **XSS**: even if a script gets into the page, the browser refuses to run it | No inline `<script>`, `onclick=""` or `style=""` anywhere; all JS/CSS in our own files. The CSP header itself is in the partner's middleware (see `partner-requests.md` #14) | Our side **done (C1)**; header: partner |
| **Eloquent / Query Builder only** | **SQL injection**: input like `' OR 1=1 --` changes the SQL query | Eloquent uses prepared statements (bindings), so input is always treated as data, never as SQL. The `{slug}` from the URL only goes into `where('slug', $slug)` | **Done (C3 part 1)** |
| **Hide switched-off data** | **Information leak / URL guessing**: opening `/services/old-service` for a service the admin turned off | Every public query uses the `active()` / `approved()` / `currentlyValid()` scopes; the detail page uses `firstOrFail()` → 404 (tested) | **Done (C3 part 1)** |
| **Form Requests + `validated()`** | Bad or extra data, **mass assignment** (sending fields we did not ask for, like `status=confirmed`) | `StoreBookingRequest`, `StoreContactRequest`; controllers use `$request->validated()` / `$request->safe()`, never `$request->all()` | **Done** |
| **Server-side prices** | **Price tampering**: the user edits the price in DevTools before submitting | Price is calculated only by `PricingService` inside `BookingService::create()`; the form has no price field and any price, offer id or status sent is not in the rules, so it is ignored (tested) | **Done (C3 part 2)** |
| **Slot re-check in a transaction** | **Double booking** / race condition (two people book the same slot at the same moment) | `BookingService::create()` locks the staff rows (`lockForUpdate()`) inside `DB::transaction()` and checks the slot again before `Booking::create()` (tested) | **Done (C3 part 2)** |
| **Blocked customers** | Abuse by a customer the salon has blocked | `BookingService::create()` finds the customer by normalised phone and refuses `is_blocked` (tested) | **Done (C3 part 2)** |
| **Rate limiting** | **Brute force / spam / abuse** (guessing booking references, flooding the contact form) | `throttle:max,minutes,prefix` on booking submit (5/min), slot/price JSON (60/min), booking lookup (5/min), contact form (3/min). The prefix keeps each counter separate | **Done** |
| **Honeypot field** | **Spam bots** filling every field | Hidden field `website` that humans never fill; rule `prohibited` rejects the form if it has a value | **Done** (booking + contact) |
| **Privacy in booking lookup** | **Data leak / enumeration** (finding out which references exist) | Lookup and cancel need reference **and** phone (`BookingService::findForCustomer()`); same error message for both mistakes; POST only, so no phone in URLs; references are `DS-` + 12 random characters; the confirmation page shows only the booking id saved in this session | **Done (C3 part 2)** |
| **External links** | **Tabnabbing** (the opened site controls our tab via `window.opener`) | `rel="noopener noreferrer"` on social links (`social-links.blade.php`) and the WhatsApp button | **Done (C1)** |
| **Safe link addresses** | **XSS through `href`**: a link like `javascript:alert(1)` runs code when clicked (`{{ }}` does not stop this) | `SocialLinks::visibleLinks()` keeps only `https://` links; `SalonLinks` accepts only Google Maps for the map and directions links and `https://wa.me/` for WhatsApp | **Done** |
| **Error pages** | **Information leak** (stack traces, file paths, database names) | Custom 404/419/429/500/503 pages in `resources/views/errors/`; no exception message is printed. Live server needs `APP_DEBUG=false` | **Done** |
| **No secrets in code** | Leaked passwords/keys | Secrets only in `.env` (git-ignored), never in code or docs | Ongoing |

---

## 5. Design system

Full rules: the AI assistant guide, Section 11.

### Colours (`public/css/style.css`, `:root`)

| Variable | Value | Use |
|---|---|---|
| `--primary` | `#111013` | Footer, dark highlight sections, button hover |
| `--background` | `#F8F4EF` | Page background (beige) |
| `--rose-gold` | `#C99A72` | Lines, borders, icons, small headings **on dark** only (2.5:1 on white = too low for text) |
| `--signature-pink` | `#D93678` | Accents, icons, **large** headings only (4.3:1 on white) |
| `--signature-pink-dark` | `#C02A66` | Buttons, links, small pink text (5.6:1 on white, passes WCAG AA) |
| `--soft-blush` | `#EADBD5` | Card borders, header border |
| `--text-primary` | `#111013` | Body text |
| `--text-secondary` | `#51433F` | Secondary text |
| `--white` | `#FFFFFF` | Cards, header |

**Naming note:** our `--primary` is **black**, but Bootstrap's `.btn-primary` is made **pink** (`--signature-pink-dark`). They are different things.

### Fonts
- **Playfair Display**: headings (fallback `Georgia, serif`).
- **Montserrat**: body text and buttons (fallback `system-ui, sans-serif`).
- Local variable `woff2` files in `public/fonts/`, `@font-face` with `font-display: swap`, preloaded in the layout.

### Bootstrap overrides
- `:root` sets Bootstrap's own variables: `--bs-body-font-family`, `--bs-body-color`, `--bs-body-bg`, `--bs-link-color`, `--bs-primary`, `--bs-border-color`, `--bs-focus-ring-color`, …
- `.btn`: pill shape (`--bs-btn-border-radius: 50rem`). `.btn-primary` / `.btn-outline-primary`: pink.
- Form focus (`.form-control:focus`, `.form-select:focus`, `.form-check-input`) is overridden directly, because Bootstrap hard-codes blue there.

### Components (`resources/views/components/site/`)

| Component | Use | Phase |
|---|---|---|
| `<x-site.navbar />` | Site header | C1 |
| `<x-site.nav-link route="…" active="…">` | One navbar link with active state | C1 |
| `<x-site.logo />` | Badge + text logo (class `Site\Logo` picks the uploaded badge or the file) | C1, C3 |
| `<x-site.footer />` | Site footer | C1 |
| `<x-site.section-title eyebrow="…" title="…" text="…" align="left">` | Section heading | C2a |
| `<x-site.service-card :service="$service" />` | Service card with price and "Book this" | C2a |
| `<x-site.offer-card :offer="$offer" />` | Offer card with promo code + Copy button | C2a |
| `<x-site.staff-card :staff="$staff" />` | Stylist card with "Book with {name}" | C2a |
| `<x-site.divider />` | Decorative rose-gold line with a flower (`aria-hidden`) | Home |
| `<x-site.mobile-book-bar />` | Phone-only sticky bar: Call, WhatsApp, "Book Now" (not on `/book`) | Layout |
| `public/js/theme.js` | Sets light/dark before the page is drawn (saved choice or device setting) | Layout + error pages |
| `<x-site.photo :photo="$photo" alt="…" icon="stars" />` | Real photo or gradient placeholder | Home, about |
| `<x-site.field-error name="email" />` | Server error message under a form field (`invalid-feedback`, `id="email-error"`) | Forms |
| `<x-site.social-links class="…" />` | Social icons (Facebook, Instagram, TikTok, WhatsApp, …); hidden when the list is empty | SEO/polish |

### Reusable CSS classes (C2a)
`.section` (section spacing), `.section-white` (white background), `.eyebrow` (small uppercase pink-dark line), `.text-pink` (large headings only), `.card-hover` (gentle lift on hover, off with reduced motion), `.hero-placeholder` / `.about-placeholder` (gradient until real photos), `.cta-band` (dark highlight box).

### Added in the SEO/polish branch
`--field-border` (input border colour, 3:1 contrast), `.map-frame` (Google Map iframe), `.reveal` / `.is-visible` (scroll fade-in), `.error-logo` (error pages).

### Added in the brand branch
`.brand-sign` (big official logo on the About page, max 560px, `aspect-ratio: 800 / 545`), `.section-dark .section-title-text` (intro text in soft blush, because the normal grey-brown is too dark on black).

### Logo rules
- The official logo is **neon on a transparent background**: use it only on dark areas (footer, `.section-dark`). On the light page background the white "DS" letters would disappear.
- On light areas (navbar) use the round badge, which has its own black circle.

---

## 6. Viva questions

### Phase C3 part 2 – Real booking
1. **Why does the controller not save the booking itself?** All booking writers (website and admin) must follow the same rules, so `BookingService::create()` is the only place: transaction, slot re-check, server price, blocked check, promo count.
2. **How are two people stopped from booking the same time?** Inside `DB::transaction()` the staff rows are locked with `lockForUpdate()`, so the second request waits; then it re-checks the slot, finds it taken and gets a `ValidationException` on `start_time`.
3. **How do the service's errors reach the form?** `store()` catches `ValidationException` and redirects to the form with `withErrors()` + `withInput()`; only `offer_code` is renamed to our field `promo_code`.
4. **Why save the booking id in the session for the confirmation page?** The reference is in the URL; anyone could copy it. The page only shows the booking when the id in *this* session matches, otherwise 404.
5. **Why does `/book/slots` return only `"09:00"`?** `SlotService` also returns staff ids and end times; the page does not need them, and JSON routes return only what the page needs.

### Phase C3 part 1 – Catalogue from the database
1. **What is eager loading and where do you use it?** Loading the related rows in one extra query with `with()`, e.g. `Package::active()->with('services')`. Without it every package card would run its own query for its services (the N+1 problem).
2. **What happens when the admin switches a service off?** It has `is_active = false`, so the `active()` scope leaves it out of every list and the sitemap, and `firstOrFail()` on its detail page gives a 404.
3. **Where is the "You save $X" worked out?** In the `Package` model accessor `getSavingsAttribute()` (sum of service prices minus package price, never below 0). The view only prints it.
4. **How does an image uploaded in the admin panel reach the home page?** The admin saves the file on the public disk and its path in `settings.hero_image`. `SitePhotos::fromSetting()` reads `setting('hero_image')`, checks the file exists and returns its URL and size; if it is empty, the website's own photo is used.
5. **Why do the tests remove the seeded settings again?** The site copies saved settings into `config('salon.*')` on every request. Removing them keeps the old contact/SEO tests on `config/salon.php`; a separate test checks that saved settings reach the site.

### Brand 1 – Official logo
1. **Why are `width` and `height` set on the logo `<img>`?** The browser knows the shape before the file loads and reserves the space, so the page does not jump (layout shift).
2. **Why is the share image 1200×630 and not the logo?** Facebook, WhatsApp and X show a wide 1.91 : 1 card. A square logo gets cropped or shown tiny; with `summary_large_image` X shows the big picture.
3. **Why is the About logo section dark in light mode too?** The logo is neon with a transparent background. Its white and pale pink letters only show on a dark background.
4. **Why is `logo-original.jpg` in `docs/` and not `public/`?** Everything in `public/` can be downloaded by anyone. The original is a source file for us, not part of the site.
5. **Why two settings, `logo` and `logo_badge`?** They are different images for different places: the wide full logo (footer, about) and the small round badge (navbar, error pages). One setting cannot serve both shapes.

### Dark mode
1. **Why is `theme.js` in `<head>` without `defer`?** It must set `data-bs-theme` before the page is drawn; with `defer` the page would first show light colours and then flash to dark.
2. **Why not an inline `<script>`?** Our Content-Security-Policy blocks inline scripts, so it is a small external file from our own server.
3. **Why `try/catch` around `localStorage`?** Some browsers block storage (private mode); then the code would crash. With `try/catch` we just fall back to the device setting.
4. **How did you keep contrast in dark mode?** Every text colour was checked with the WCAG formula: light text 14.5 : 1, secondary text 9.5 : 1, light pink 6.6 : 1. Pink buttons keep white text on `#C02A66` (5.6 : 1).
5. **What does `aria-pressed` do?** It tells screen readers the toggle is on or off ("Dark mode, pressed"), so the label itself never has to change.

### Sticky mobile book bar
1. **How is the bar hidden on the booking page without logic in the view?** The component class has `shouldRender()`; it returns `false` when `request()->routeIs('booking.create')`, and Laravel then skips the component.
2. **Why does the footer not get hidden behind a fixed bar?** A spacer with the bar's height is placed after the footer, so the page is a little longer and the footer can scroll fully above the bar.
3. **Why do the icon links have `aria-label`?** They only contain an icon; without a label a screen reader would read nothing useful. The icon itself is `aria-hidden="true"`.
4. **Why `rel="noopener noreferrer"` on WhatsApp?** It opens in a new tab; `noopener` stops that tab from controlling our page, `noreferrer` hides our URL.

### Inner pages polish
1. **How is the page-header pattern made?** CSS only: `radial-gradient` for two soft glows and `repeating-linear-gradient(45deg, …)` for thin diagonal lines. No image to download.
2. **How does the "Popular" badge know when to show?** The data says `is_featured`; the card has one `@if`. No calculation in the view.
3. **Why does the gallery caption never hide on hover?** Touch screens have no hover, and the caption is the button's name for screen readers.
4. **What does `:has(.gallery-photo)` do?** It styles a tile only if it contains a real photo, so gradient tiles do not get a dark veil behind dark text.

### Luxury design
1. **How is the arch made without an image?** `border-radius: 50% 50% 1.5rem 1.5rem / 40% 40% 1.5rem 1.5rem`: the values before `/` are horizontal radii, after `/` vertical. Half the width across and 40 % of a 4:5 height gives a half circle on top.
2. **Why only a few words in the script font?** Script fonts are hard to read in small sizes. It is used only for the large "Feel Beautiful", in pink, which is allowed for large text.
3. **Why preload the script font only on the home page?** Only the home page uses it. Preloading it on every page would waste data.
4. **How is reduced motion respected?** In `@media (prefers-reduced-motion: reduce)` transitions become instant and the hover movements (`transform`) are switched off.
5. **Why is the final call-to-action light now?** The testimonials became the dark section; two dark blocks in a row would feel heavy, and the design rule says dark only for one or two highlights.

### Real photos
1. **Why check the file in PHP and not in the view?** Views only show data. The controller asks `SitePhotos::find()` and passes `null` or the photo; the view just prints it.
2. **Why set `width` and `height` on images?** The browser reserves the space before the picture loads, so the page does not jump (Cumulative Layout Shift).
3. **Why `loading="lazy"` everywhere except the hero?** Pictures further down load only when the visitor scrolls near them. The hero is seen at once, so it loads first (`fetchpriority="high"`).
4. **Why WebP?** The same photo is usually 25–35 % smaller than JPG, so phones on mobile data load the page faster.
5. **Why does the gallery photo have `alt=""`?** The button already has a caption with the picture's title; a second name would be read twice by screen readers.

### Manage my booking
1. **Why reference AND phone?** The reference alone could be guessed or seen on someone's screen. Together they work like a username and password.
2. **Why the same error for a wrong reference and a wrong phone?** Different messages would tell an attacker which references exist (enumeration).
3. **How is guessing stopped?** `throttle:5,1,booking-lookup`: 5 tries per minute per IP for lookup and cancel together, then error 429.
4. **Why is cancel a POST form and not a link?** GET requests must never change data. A link could be opened by a crawler, a preview, or another site; a POST needs the CSRF token.
5. **Why check the 24-hour rule on the server if the button is already hidden?** Anyone can send the POST request without the button (e.g. with DevTools). The server always has the last word.
6. **Why Pacific/Auckland time?** The salon is in New Zealand; the server (and `config/app.php`) may run in UTC, so "24 hours before" must be measured in the salon's time zone.

### Booking flow (demo slots and pricing)
1. **Why does the server work out the price again?** Anything in the browser can be changed in DevTools. The form sends only *what* is booked and the promo code; `DemoPricingService` (C3: `PricingService`) calculates the money.
2. **Why check the time slot again when saving?** Someone else may have booked it after the page loaded. In C3 this check runs inside a DB transaction with `lockForUpdate()`, so two people cannot book the same slot at the same moment.
3. **What does `prepareForValidation()` do?** It runs before the rules. It splits `item=service:3` into `service_id=3` and `package_id=null`, so the rules can check that exactly one is given.
4. **Why `Demo…Service` classes with the same method names?** The controller already calls `getAvailableSlots()`, `isSlotAvailable()` and `calculate()`. When my partner's services are ready, only the class names change.
5. **How do you stop a late `fetch()` answer from showing the wrong times?** Each request gets a number (`slotRequest`); an answer is used only if it belongs to the newest request.
6. **Why is the confirmation page 404 for other references?** It shows only bookings from the visitor's own session, so nobody can see another person's booking by guessing a reference.
7. **Why letters like `DS-7K4Q2M` without 0, O, 1, I, L?** They are easy to read out on the phone and hard to mix up.

### Contact form
1. **What is Post/Redirect/Get?** After a POST we redirect to a GET page. If the visitor presses refresh, the browser reloads the GET page and does not send the form again.
2. **Why `$request->safe()->only([...])` and not `$request->all()`?** Only fields that passed the rules are used, and only the ones we name, so an attacker cannot slip in extra fields.
3. **How does the honeypot work?** A field hidden off screen; people never fill it, bots fill everything. The rule `prohibited` refuses the form if it has a value.
4. **How is the form protected from flooding?** `throttle:3,1,contact`: 3 tries per minute per IP. The 4th gets error 429. The word `contact` keeps this counter separate from the booking counters.
5. **Why not write the message to the log for now?** The log is a plain file; personal details (names, emails, phones) must not end up there (NZ Privacy Act 2020).

### Animations and mobile
1. **What is IntersectionObserver?** A browser API that tells JS when an element enters the screen, without checking on every scroll event.
2. **Why `unobserve` after the fade-in?** Each section animates only once, and the browser does less work.
3. **What if JavaScript is off?** Only JS adds the `reveal` class, so everything is visible as normal (progressive enhancement).
4. **Why respect `prefers-reduced-motion`?** Movement can make some people dizzy or sick; they set this in their operating system.
5. **Why did the page scroll sideways on phones?** A Bootstrap `.row` has negative side margins that need the container's padding; our `.section` class removed that padding.

### Accessibility
1. **Why only one `<h1>`?** It is the page's main title; screen reader users jump between headings to understand the page.
2. **Why not skip from h1 to h3?** Headings are like a table of contents; a gap makes it look like a part is missing.
3. **When is `alt=""` correct?** When the image only decorates, or the same words are already next to it. Then screen readers skip it.
4. **What is `:focus-visible`?** It shows the outline when the keyboard is used, but not after a mouse click.
5. **What contrast is needed?** WCAG AA: 4.5:1 for normal text, 3:1 for large text and for borders of inputs.

### SEO
1. **What is a canonical link?** It tells search engines the main address of a page, so `?query` copies are not counted as different pages.
2. **What are Open Graph tags?** They set the title, text and picture shown when a link is shared.
3. **What is JSON-LD?** Structured data in JSON that describes the business (type, phone, hours) for search engines.
4. **Why `@json` and not `{!! !!}`?** `@json` turns `<` and `>` into safe codes, so a value cannot close the `<script>` tag.
5. **Does robots.txt protect a page?** No. It is only a polite request and anyone can read it. Real protection is on the server.

### Error pages
1. **How does Laravel know which page to show?** By the file name in `resources/views/errors/`: a 404 error uses `404.blade.php`.
2. **What is error 419?** The CSRF token is missing or old, usually because the page was open for too long.
3. **What is error 429?** Too many requests: the rate limit (`throttle`) stopped them.
4. **Why hide the technical message?** File paths, SQL and class names help an attacker.

### Central salon info
1. **Why a config file?** Each detail is written once, so a new phone number is changed in one place.
2. **How do you read it?** `config('salon.phone')`: file name, dot, key.
3. **Where will it come from later?** From the `settings` table through `setting()`, so the salon can edit it in the admin panel.
4. **Why check the map link in the controller?** Only a Google Maps address may be loaded inside our page.
5. **Why are social links a list and not separate keys?** The footer loops over the list, so the admin can add a new network (e.g. YouTube) without anyone changing a view.
6. **Why only `https://` links?** `{{ }}` escapes HTML, but a `javascript:` address inside `href` would still run code when clicked. Checking the start of the link stops that.
7. **Where is the empty-link check done?** In the `SocialLinks` component class, not in the view, so the view stays plain HTML with one `@foreach`.
8. **Why `rel="noopener noreferrer"`?** The new tab cannot control our tab through `window.opener`, and our URL is not sent to the other site.
9. **Why does the address have separate parts?** People read one line, but search engines want a `PostalAddress` (street, suburb, postcode, country) to show the salon on maps.
10. **Why is the directions link checked too?** It goes into an `href`; only `https://maps.app.goo.gl/` or Google Maps may be used, so a bad value can never become a `javascript:` link.

### Phase C1 – Layout

1. **Why did you store Bootstrap locally instead of using a CDN?**
   The Content-Security-Policy allows files only from our own domain. Also, no third party can track our visitors, and the site works even if the CDN is down.

2. **What do `@extends`, `@section` and `@yield` do?**
   `@yield('title')` is an empty slot in the layout. A page uses `@extends('layouts.app')` and fills the slot with `@section('title', '...')`.

3. **What is a Blade component? Give an example.**
   A reusable piece of HTML in `resources/views/components/`. `<x-site.navbar />` loads `components/site/navbar.blade.php`, so the navbar is written once and used on every page.

4. **How does the navbar know which link is active?**
   `request()->routeIs('services.*')` checks the current route name. If it matches, the link gets the `active` class and `aria-current="page"`.

5. **Why use `route('home')` instead of writing `/`?**
   If the URL changes, only `routes/web.php` changes; all views keep working.

6. **What are the skip link and `aria-current` for?**
   Accessibility. A keyboard user can jump straight to the main content; a screen reader announces which page is current.

7. **Why are fonts stored locally? What is a variable font?**
   Same reasons as Bootstrap (CSP, privacy, no CDN). A variable font holds all weights in one file, so we load 2 files instead of 6+.

8. **What does `font-display: swap` do?**
   While the font loads, text is shown in the fallback font, so text is never invisible.

9. **How did you change Bootstrap's colours?**
   Bootstrap 5.3 uses CSS variables (`--bs-link-color`, `--bs-btn-bg`, …). Our `style.css` loads after Bootstrap and changes those variables. Form focus colours are hard-coded in Bootstrap, so we override those selectors directly.

10. **Why `--signature-pink-dark` for links and not `--signature-pink`?**
    Contrast. On white, `--signature-pink` is about 4.3:1, below the WCAG AA minimum of 4.5:1 for small text. `--signature-pink-dark` is about 5.6:1.

11. **Why do images have `width`/`height` attributes?**
    The browser reserves the space before the image loads, so the page does not jump (no layout shift / CLS).

12. **Why is the footer logo `loading="lazy"` but the navbar logo is not?**
    The navbar is visible immediately, so its logo must load at once. The footer is at the bottom, so it loads only when the user scrolls near it.

13. **How does the sticky footer work?**
    `<body>` is a flex column at least as tall as the screen (`d-flex flex-column min-vh-100`); `<main>` gets `flex-grow-1`, so it takes all spare space and pushes the footer to the bottom.

14. **What does the CSRF meta tag do?**
    It puts Laravel's CSRF token in the page so JavaScript `fetch()` POST requests can send it in the `X-CSRF-TOKEN` header. Without a valid token Laravel rejects the request (419).

15. **Why `rel="noopener noreferrer"` on external links?**
    `noopener` stops the new tab from controlling our page through `window.opener` (tabnabbing); `noreferrer` does not send our URL to the other site.

### Phase C2a – Home page

1. **Why is the dummy data made of objects and not arrays?**
   Views write `$service->name`, the same as with an Eloquent model. In C3 we only replace the controller code with models; the views and components do not change.

2. **How does a component get its data?**
   Through props. `<x-site.service-card :service="$service" />` passes the PHP variable (the `:` means "this is PHP, not a plain string"). Inside, `@props(['service'])` declares it.

3. **How does "Book this" preselect the service?**
   `route('booking.create', ['service' => $service->slug])` builds `/book?service=womens-cut-blow-dry`. The booking page (C4) reads that query parameter.

4. **Isn't `number_format()` logic in a view?**
   It is only display formatting (65 → `65.00`), not a business rule. The price itself always comes from the server (later `PricingService`).

5. **How do the stars work, and how does a blind user know the rating?**
   `@for ($i = 1; $i <= 5; $i++)` shows a filled star while `$i <= rating`, otherwise an empty star. The stars are `aria-hidden`, and a visually hidden text says "Rated 4 out of 5".

6. **How does the Copy button work?**
   `app.js` finds every `.js-copy-code` button, and on click calls `navigator.clipboard.writeText(code)`. The label changes to "Copied!" for 2 seconds. The label has `aria-live="polite"`, so screen readers announce it. The Clipboard API only works on https or localhost.

7. **Why are the testimonials in `<figure>` / `<blockquote>` / `<figcaption>`?**
   Semantic HTML: it tells browsers and screen readers that this is a quotation and who said it.

### Phase C2b – Services, packages, offers

1. **How does the category filter work?** `app.js` reads `data-filter` on the clicked control and sets `hidden` on every `[data-category]` section that does not match.
2. **What happens without JavaScript?** The controls are normal `#category` links, so they jump to that section (progressive enhancement).
3. **What happens for `/services/abc`?** The controller finds no service and calls `abort(404)`. The route also only accepts `[a-z0-9-]` in the slug.
4. **What is a trait?** A group of methods shared by several classes with `use DummyData;`, so the sample data is written once.
5. **Why is "You save" not calculated in the view?** Views only display; the number comes from the controller now and from a model accessor later.

### Phase C2c – Content pages

1. **Why is the contact form `method="post"` already?** So that name, email and phone never appear in the URL, browser history or server logs.
2. **What is a honeypot?** A hidden field that people cannot see. Simple spam bots fill every field, so a filled honeypot means spam.
3. **How does the lightbox work?** One Bootstrap modal. On `show.bs.modal`, `event.relatedTarget` is the clicked tile; we copy its title and tone into the modal.
4. **Why `textContent` and not `innerHTML`?** `textContent` never treats text as HTML, so it cannot run a script (XSS).
5. **What does the Privacy Act 2020 require, in short?** Say what you collect and why, keep it safe, and let people see and correct their information.

### Phase C2d – Booking design

1. **How does the multi-step form work?** It is one `<form>` with six `<fieldset>`s. `booking.js` sets `hidden` on all but the current one.
2. **How is each step checked?** `checkValidity()` / `reportValidity()` on the fields of that step (HTML `required`, `type="email"`, `pattern`). The server will check everything again in C4.
3. **Someone types `?service=<script>` in the URL. What happens?** The controller only uses a slug that matches a real service; anything else is ignored and never printed.
4. **Why can't the browser's price be trusted?** Users can change anything in DevTools. In C4 the price comes only from `PricingService` on the server.
5. **Why use Pacific/Auckland for dates?** The salon is in New Zealand; "tomorrow" must be the salon's tomorrow, not the server's.

### Polish 8–9 – Demo photos and mobile navbar

1. **Why commit only WebP and not the JPGs?** The JPGs were 29 MB, the WebP copies 2.2 MB. Git keeps every version forever, so big files make the repo slow. The site uses WebP first, so nothing is lost.
2. **What happens if a photo file is missing?** `SitePhotos::find()` returns `null` and `<x-site.photo>` shows the gradient placeholder instead of a broken image.
3. **Can we put stock photos of people on a real salon site?** Not as the salon's own team or work: that misleads customers. They are demo photos only and are replaced before going live (`docs/photo-credits.md`).
4. **What does `flex: 1 1 0` do on the logo?** It starts the logo at width 0 and lets it grow into the free space, so the buttons always fit on the same row.
5. **Why `@media (hover: hover)` for the hover colour?** Touch screens have no real hover; after a tap the hover/focus style stays on the link. Only mouse devices get the hover colour.
