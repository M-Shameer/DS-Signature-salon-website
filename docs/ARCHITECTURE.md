# Architecture and diagrams

How the DS Signature Hair & Beauty Salon website is put together. All diagrams are written in
Mermaid, so GitHub draws them and they stay editable as plain text.

## 1. System architecture

```mermaid
flowchart TB
    subgraph Client["Browser"]
        C[Customer pages<br/>Blade + Bootstrap + JS]
        A[Admin panel<br/>/admin]
    end

    subgraph Routes["Laravel routing"]
        W["routes/web.php<br/>public pages, booking, reviews"]
        AD["routes/admin.php<br/>auth + admin middleware"]
        T["Rate limits<br/>throttle on booking, lookup,<br/>contact, review, login"]
    end

    subgraph Controllers["Controllers"]
        PC["Public: Home, Service, Package,<br/>Offer, Page, Booking, Contact,<br/>Review, Sitemap"]
        AC["Admin: Dashboard, Appointment,<br/>Service, Package, Offer, Staff,<br/>Schedules, Leaves, Hours, Closed dates,<br/>Gallery, FAQ, Testimonials, Settings"]
    end

    subgraph Services["Service layer (app/Services)"]
        BS[BookingService]
        SS[SlotService]
        PS[PricingService]
        BM[BookingMailer]
        AL[ActivityLogger]
        OT["Category, Service, Package,<br/>Offer, Staff, Setting services"]
    end

    DB[("MySQL<br/>Eloquent models")]
    MAIL[["Email<br/>booking received / new booking /<br/>cancelled"]]

    C --> W --> T --> PC
    A --> AD --> AC
    PC --> BS & SS & PS & OT
    AC --> BS & SS & OT & AL
    BS --> SS
    BS --> PS
    PC & AC --> BM --> MAIL
    BS & SS & PS & OT & AL --> DB
```

Controllers stay thin: rules for slots, prices and bookings live in `app/Services`, so the
public site and the admin panel use the same logic.

## 2. Database (ER diagram)

```mermaid
erDiagram
    CATEGORIES ||--o{ SERVICES : groups
    SERVICES }o--o{ PACKAGES : "package_service"
    SERVICES }o--o{ OFFERS : "offer_service"
    PACKAGES }o--o{ OFFERS : "offer_package"
    SERVICES }o--o{ STAFF : "service_staff"
    STAFF ||--o{ STAFF_SCHEDULES : works
    STAFF ||--o{ STAFF_LEAVES : takes
    CUSTOMERS ||--o{ BOOKINGS : makes
    SERVICES ||--o{ BOOKINGS : "booked as"
    PACKAGES ||--o{ BOOKINGS : "booked as"
    STAFF ||--o{ BOOKINGS : serves
    OFFERS ||--o{ BOOKINGS : discounts
    BOOKINGS ||--o| TESTIMONIALS : "reviewed in"
    STAFF |o--o| USERS : "linked login"

    BOOKINGS {
        string reference
        date booking_date
        time start_time
        time end_time
        decimal original_price
        decimal discount_amount
        decimal final_price
        string status
        string source
    }
    CUSTOMERS {
        string name
        string email
        string phone
        boolean is_blocked
    }
    SERVICES {
        string name
        string slug
        decimal price
        int duration_minutes
        boolean is_active
    }
    STAFF {
        string name
        string slug
        boolean is_active
    }
```

Standalone tables: `business_hours`, `closed_dates`, `settings`, `gallery_images`, `faqs`,
`contact_messages` and `activity_logs`.

## 3. Booking workflow (sequence)

```mermaid
sequenceDiagram
    actor Cu as Customer
    participant BC as BookingController
    participant SS as SlotService
    participant PS as PricingService
    participant BS as BookingService
    participant DB as MySQL
    participant BM as BookingMailer

    Cu->>BC: GET /book
    Cu->>BC: GET /book/slots (date, service or package, stylist)
    BC->>SS: free slots
    SS->>DB: business hours, closed dates,<br/>staff schedules, leaves, bookings
    SS-->>BC: available times
    Cu->>BC: GET /book/price
    BC->>PS: calculate (offers applied)
    PS-->>BC: original, discount, final price
    Cu->>BC: POST /book (rate limited)
    BC->>BS: create(data)
    BS->>DB: transaction + row locks,<br/>re-check the slot
    BS->>DB: save customer + booking,<br/>reference DS-XXXXXXXXXXXX
    BS-->>BC: booking
    BC->>BM: new booking (salon) + booking received (customer)
    BC-->>Cu: redirect /book/confirmed/{reference}
```

The slot is checked again inside a database transaction with row locks, so two customers
cannot take the same time.

## 4. Manage My Booking

```mermaid
flowchart LR
    A[Customer opens /my-booking] --> B[Enters booking reference<br/>+ phone number]
    B --> C{Both match?<br/>rate limited}
    C -- no --> D[Same not-found message<br/>for any mismatch]
    C -- yes --> E[Booking details]
    E --> F{Can it still be<br/>cancelled online?}
    F -- yes --> G[Customer cancels:<br/>status cancelled, time freed]
    F -- "no: too close or<br/>already closed" --> H[Message: please phone the salon]
```

## 5. Admin workflow

```mermaid
flowchart TB
    L[Admin login<br/>rate limited] --> D[Dashboard]
    D --> S[Services, categories,<br/>packages, offers]
    D --> T[Staff, schedules,<br/>leaves]
    D --> H[Business hours,<br/>closed dates]
    D --> AP[Appointments:<br/>view, add, reschedule, cancel]
    D --> CNT[Gallery, FAQ,<br/>testimonials, messages]
    D --> ST[Settings + account]
    S & T & H --> SL([These feed the<br/>public booking slots and prices])
    AP --> LOG[(Activity log)]
```

## 6. Git workflow

```mermaid
gitGraph
    commit id: "main"
    branch develop
    checkout develop
    commit id: "develop"
    branch feature/xyz
    checkout feature/xyz
    commit id: "work"
    commit id: "tests pass"
    checkout develop
    merge feature/xyz id: "PR review + merge"
    checkout main
    merge develop id: "release"
```

Every change goes through a `feature/*` or `fix/*` branch and a pull request into `develop`;
`develop` is merged into `main` for a release.
