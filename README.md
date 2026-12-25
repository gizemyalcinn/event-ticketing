# crowdpleaser: event ticketing

[![CI](https://github.com/gizemyalcinn/event-ticketing/actions/workflows/ci.yml/badge.svg)](https://github.com/gizemyalcinn/event-ticketing/actions/workflows/ci.yml)

A full-stack event ticketing app built with Laravel 12 and PostgreSQL. Organizers publish events with
ticket types, attendees buy tickets and get QR codes, door staff scan them with a phone camera, and
admins manage roles and read a sales report. The same rules are also exposed as a documented JSON API.

**Live demo: [crowdpleaser-eez1.onrender.com](https://crowdpleaser-eez1.onrender.com)** (one-click demo accounts on the sign-in page;
API docs at [/docs/api](https://crowdpleaser-eez1.onrender.com/docs/api)). It runs on a free plan, so the first visit
after a quiet spell can take about 30 seconds to wake up.

![Event list](docs/screenshots/events.png)

## Features

| Who | What they can do |
|---|---|
| Visitor | Browse upcoming events, filter by text, category, city and date (today, this weekend, this week, this month) |
| Attendee | Buy tickets (held for 15 minutes until paid), pay (demo), cancel, see tickets with QR codes |
| Organizer | Create, edit, publish, unpublish, cancel and delete events; manage ticket types; see sales per event |
| Door staff | Check tickets in with the phone camera or by typing the code; each ticket is admitted once |
| Admin | Everything above for every event; grant and remove roles; sales report with a daily chart and CSV export |
| API client | The same flows over a JSON API with Sanctum tokens, documented at `/docs/api` |

The interface is in Turkish and English (`TR / EN` switch).

## Technical highlights

- **No overselling under concurrency.** Placing an order runs in a database transaction that locks the
  ticket type rows (`SELECT ... FOR UPDATE`) before counting what is left, so two buyers cannot take the
  last ticket at the same time. The same pattern guards ticket-type quantity changes, check-in
  (a ticket is admitted once even if it is scanned on two phones at once) and the "keep at least one
  admin" rule.
- **Holds instead of reservations that leak.** An unpaid order holds its tickets for 15 minutes. Stock
  counts only paid orders and live holds, so an abandoned checkout frees its tickets without a job;
  a scheduled command (`orders:expire`) still cancels them so statuses stay honest.
- **Money as integers.** Prices are stored in kuruş (1/100 lira), never as floats.
- **Time zones done properly.** Times are stored in UTC and shown in Turkish time; date filters such as
  "this weekend" are computed on the Turkish calendar.
- **Authorization in one place.** Route middleware for roles (`role:organizer,admin`) and policies for
  ownership (an organizer manages only their own events). Hidden events answer 404, not 403, so their
  existence is not revealed.
- **Thin controllers, shared services.** The website and the API call the same services
  (`OrderService`, `CheckInService`, `EventLifecycle`, `EventCatalog`, `SalesReport`), so both follow the
  same rules.
- **Security in layers.** A strict Content-Security-Policy and other security headers, rate limits per
  account and per address, expiring API tokens, and an append-only audit log of sign-ins, role changes,
  event cancellations and report downloads (`php artisan audit:show`). The public demo admin sees the
  details of people who really signed up only masked.
- **People can leave.** Deleting an account erases the name and email but keeps sales totals intact, and is
  refused while the person still has events on sale.
- **Private and accessible.** Pages load nothing from other sites (font, scripts and the API docs viewer are
  self-hosted), only essential cookies are set, and every page passes an axe scan on desktop and phone.
- **Tested.** 141 tests, run in CI on both SQLite and PostgreSQL 16, plus code style (Pint). A second
  workflow scans dependencies, the git history (Gitleaks) and code patterns (Semgrep) on every push and
  every week.

## Screenshots

| Event page | On a phone |
|---|---|
| ![Event page](docs/screenshots/event.png) | ![Event page on a phone](docs/screenshots/event-phone.png) |

| My tickets | Organizer panel |
|---|---|
| ![My tickets with QR codes](docs/screenshots/tickets.png) | ![Organizer's events with sales](docs/screenshots/organizer.png) |

| Door check-in (phone) | Admin: users and roles |
|---|---|
| ![Check-in at the door](docs/screenshots/check-in-phone.png) | ![Users and roles](docs/screenshots/users.png) |

![Sales report](docs/screenshots/report.png)

## Data model

11 tables. Rows that carry money or history (orders, order items, tickets) are protected with
`restrictOnDelete`; rows that are parts of something (ticket types of an event, pivots) cascade.

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : has
    ROLES ||--o{ ROLE_USER : has
    USERS ||--o{ EVENTS : organizes
    VENUES ||--o{ EVENTS : hosts
    EVENTS ||--o{ CATEGORY_EVENT : tagged
    CATEGORIES ||--o{ CATEGORY_EVENT : tags
    EVENTS ||--o{ TICKET_TYPES : sells
    USERS ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : contains
    TICKET_TYPES ||--o{ ORDER_ITEMS : "ordered as"
    ORDER_ITEMS ||--o{ TICKETS : issues
    USERS |o--o{ AUDIT_LOGS : did

    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
    ROLES {
        bigint id PK
        string name UK "attendee, organizer, admin"
    }
    VENUES {
        bigint id PK
        string name
        string city
        string address
        int capacity
    }
    CATEGORIES {
        bigint id PK
        string name UK
    }
    EVENTS {
        bigint id PK
        bigint user_id FK
        bigint venue_id FK
        string title
        text description
        timestamp starts_at
        timestamp ends_at
        string status "draft, published, cancelled"
    }
    TICKET_TYPES {
        bigint id PK
        bigint event_id FK
        string name
        int price "kurus"
        int quantity
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        string status "pending, paid, cancelled"
        int total_amount "kurus"
        timestamp paid_at
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint ticket_type_id FK
        int quantity
        int unit_price "kurus, price at purchase"
    }
    TICKETS {
        bigint id PK
        bigint order_item_id FK
        string code UK "CRW-XXXX-XXXX"
        timestamp checked_in_at
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK "null: signed out or deleted"
        string action "login.failed, user.roles_changed, ..."
        string subject_type
        bigint subject_id
        json details
        timestamp created_at
    }
```

## API

A JSON API under `/api`, authenticated with Laravel Sanctum Bearer tokens. Interactive documentation,
generated from the code, is served at **`/docs/api`**.

```bash
# 1. Get a token
curl -X POST http://localhost:8000/api/tokens \
  -H "Content-Type: application/json" \
  -d '{"email":"you@example.com","password":"...","device_name":"cli"}'

# 2. Buy two tickets of type 3 for event 6, then pay
curl -X POST http://localhost:8000/api/events/6/orders -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" -d '{"quantities":{"3":2}}'
curl -X POST http://localhost:8000/api/orders/<id>/pay -H "Authorization: Bearer <token>"
```

| Method | Path | |
|---|---|---|
| POST | `/api/tokens` | Issue a token |
| DELETE | `/api/tokens/current` | Revoke the current token |
| GET | `/api/events` | Upcoming events (same filters as the site) |
| GET | `/api/events/{event}` | Event with ticket types and remaining stock |
| POST | `/api/events/{event}/orders` | Place an order (tickets held 15 minutes) |
| GET | `/api/orders`, `/api/orders/{order}` | My orders |
| POST | `/api/orders/{order}/pay`, `/cancel` | Pay (demo) or cancel |
| GET | `/api/tickets` | My tickets with codes |
| POST | `/api/events/{event}/check-in` | Check a ticket in (organizer or admin) |

Money is in kuruş with `"currency": "TRY"`; times are ISO 8601 in Turkish time. Errors are JSON
(401, 403, 404, 422 with field errors, 429).

## Running it locally

Requirements: Docker and Node.js 20+.

```bash
git clone https://github.com/gizemyalcinn/event-ticketing.git
cd event-ticketing
cp .env.example .env          # set DB_PASSWORD, and DEMO_MODE=true for the demo sign-in buttons

docker compose up -d --build
docker compose run --rm --no-deps app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed

npm install
npm run build
```

Open http://localhost:8000. To cancel expired unpaid orders on schedule, also run
`docker compose exec app php artisan schedule:work`.

### Demo accounts

With `DEMO_MODE=true` the sign-in page shows one-click buttons for the three seeded roles:
**Attendee** (has tickets), **Organizer** (has published events with sales) and **Admin**. All events,
venues and people in the seed data are invented.

### Tests

```bash
docker compose exec app php artisan test        # 141 tests, in-memory SQLite
docker compose exec app vendor/bin/pint --test  # code style
```

### Backups

```bash
docker compose run --rm backup                # dump to ./backups, and prove the dump restores
docker compose run --rm backup restore FILE   # replace the local database with a backup
```

The 14 newest backups are kept. They hold personal data, so git and Docker images ignore the folder.

## Deployment

The live demo runs on [Render](https://render.com) from [`render.yaml`](render.yaml): a Docker web
service built with [`Dockerfile.render`](Dockerfile.render) (Vite assets and production Composer
dependencies built in separate stages, OPcache without file checks) and a managed PostgreSQL database.
On start-up, [`docker/render-start.sh`](docker/render-start.sh) caches config, routes and views, runs
migrations and seeds the demo data only when the database is empty.

## Tech stack

PHP 8.2 · Laravel 12 · PostgreSQL 16 · Laravel Sanctum · Scramble (OpenAPI docs) · Blade ·
Bootstrap 5 with Sass · Vite · qr-scanner · Docker Compose · GitHub Actions
