# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel 12 (PHP 8.2), PostgreSQL 16, Docker Compose. Server-rendered Blade views with Bootstrap 5, as set in CLAUDE.md. The fresh Laravel scaffold still ships Tailwind 4 through Vite; it is to be replaced by Bootstrap 5 when UI work starts. Plain JS/Ajax only where needed; no SPA framework.

## Users

Primary: people looking for something to do, who browse events, pick a ticket type and buy tickets, then show the ticket at the door. They come on phone as often as on desktop.

Secondary: organizers who create and manage their own events, ticket types and check-in; admins who oversee everything and see reports.

Also a real audience: employers and reviewers looking at this as a fullstack portfolio project. They visit the live demo with demo accounts for each role, so every role's screens must hold up, not just the public side.

## Product Purpose

An event ticketing site: discover events, buy tickets safely even when many people buy at once, and get a ticket with a unique code that is checked in at the venue. Success for the attendee: finding an event and holding a valid ticket in a few steps. Success for the project: proving end-to-end fullstack skill (data model, authorization, transactions, tests, API, CI, live demo).

## Positioning

A complete, honest ticketing flow built from scratch: role-based access (admin, organizer, attendee), stock that cannot be oversold (DB transaction with row locking), per-ticket codes with check-in, and an API. Its claim is correctness and completeness of the whole flow, not scale.

## Operating Context

- Attendee flow: browse and filter events by category and city, open an event, choose ticket types (e.g. Normal, VIP, Öğrenci) and quantity, place an order, see orders and tickets.
- Organizer flow: create and edit own events (draft, published, cancelled), define ticket types with price and quantity, check in tickets by code at the door.
- Admin flow: manage everything, see sales reports.
- Events are a general mix: categories Konser, Tiyatro, Festival, Workshop, Spor, Konferans.
- Each event has a venue (name, city, address, optional capacity), start and end time, optional cover image.

## Capabilities and Constraints

- Roles: admin, organizer, attendee (a user can hold several). Authorization via `role` middleware and policies.
- Money is stored in kuruş as integers; currency is Turkish lira.
- Orders have a status (starts as pending); tickets carry a unique code and a check-in timestamp.
- Bilingual interface: Turkish and English, with a language switch (Laravel localization).
- Planned: JSON API with Sanctum, API documentation, feature tests, GitHub Actions CI, live demo, README with ER diagram, screenshots and demo accounts.
- Undecided: product name; whether payment is simulated or integrated with a provider's test mode; how tickets are presented at the door (code only or QR).

## Evidence on Hand

No real customers, sales figures, testimonials or partner venues. Demo data comes from seeders and factories and must be shown as demo data. Do not invent reviews, ticket counts, organizers or press.

## Product Principles

1. Trust first: price, availability and what the buyer gets are always clear before they pay; the system never sells a ticket it does not have.
2. Few steps from "I want to go" to "I have my ticket".
3. Each role sees only what it can act on; forbidden actions are absent, not just disabled.
4. Every screen is demo-ready: a reviewer with any demo account should find a finished, coherent product.

## Accessibility & Inclusion

Usable on phone and desktop, keyboard operable forms and checkout, visible focus, readable contrast, and correct text in both Turkish and English (including Turkish characters and number/date/currency formats).
