---
version: 1
slug: "resources-views-events-show-blade-php"
primary_target: "resources/views/events/show.blade.php"
related_targets: ["app/Http/Controllers/EventController.php"]
---

# Event detail (resources/views/events/show.blade.php)

Scope: one event's public page at /events/{event}. Mode: Operate. TR/EN. Inherits the ticket world in DESIGN.md.
Audience/job: a visitor who picked a row in the list and decides whether to go; reviewers browsing the demo.
Task: read when and where (date, time span, venue, address, city), what it is (title, categories, description), and which ticket types exist with price and how many are left.
Content: event from the database; times in Europe/Istanbul; money from kuruş; remaining = quantity minus tickets in orders that are not cancelled. Buying is the next stage, so the page says sale opens soon and has no buy control.
States: published (public), draft or cancelled (owner and admin only, with a warning banner; everyone else gets 404), ended event, no ticket types, sold-out type, low remaining, long title, long description, no description.
Constraints: back link to the list keeps nothing else; keyboard and screen reader order follows the ticket (stub facts, then body); phone first.

## Direction contract

THESIS: The page is the admission ticket itself: a navy stub printed with date, time and venue, a perforated paper body with the show and its ticket types. Refuses the category default of a hero photo with a sticky buy box.

OWN-WORLD: DESIGN.md's ticket world unchanged: deep harbour ground, the account ticket's shape reused (bites at the tear line, the page's one floating ticket), field labels naming each stub value, serials (time, event no.) in vermilion-lift on navy, prices on paper in condensed tabular figures, dashed rules between ticket-type rows, category chips as on the list.

STORY: Visitor arrives from the list, reads the stub (when, where) at a glance, reads the title and description, scans ticket types with price and remaining, and learns sales open soon.

FIRST VIEWPORT: Harbour header. Back link "Tüm etkinlikler". One wide ticket: left stub (weekday, huge date numeral, month and year, SAAT serial, MEKAN name with address and city, ETKİNLİK NO. serial); right paper body (category chips, condensed uppercase title, description, "Bilet türleri" with rows: name, remaining, price). Draft or cancelled adds a banner above the ticket. On phone the stub sits on top as on the account ticket.

FORM: Single large admission ticket, structure candidate 4 of 7 on the ordered list, dealt lead and chosen by the user; seed:2010996dd69f1711.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
