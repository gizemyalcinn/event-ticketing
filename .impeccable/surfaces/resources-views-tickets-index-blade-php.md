---
version: 1
slug: "resources-views-tickets-index-blade-php"
primary_target: "resources/views/tickets/index.blade.php"
related_targets: ["app/Http/Controllers/TicketController.php"]
---

# My tickets (resources/views/tickets/index.blade.php)

Scope: the signed-in user's paid tickets at /tickets. Mode: Operate. TR/EN. Inherits the ticket world in DESIGN.md.
Task: find the ticket for an upcoming event and show its code or QR at the door; glance at past events.
Content: tickets from paid orders only, grouped by event, upcoming first; per ticket: type, unique code (KCN-XXXX-XXXX), QR holding the code; event title, date, time, venue address.
States: none yet (empty with a way to browse), several events, many tickets for one event, past events only, flash after payment.
Constraints: QR must stay scannable (dark on light with quiet zone, not too small); codes readable aloud (no 0/O 1/I/L).

## Direction contract

THESIS: My tickets reads like the list's running programme: one flat day ticket per event, its stub the date and door time, its paper body the seats with their QR codes. Refuses a grid of wallet cards.

OWN-WORLD: DESIGN.md unchanged: day ticket component from the event list (flat, perforated, harbour stub with condensed numeral), vermilion-lift time serial on the stub, field label naming each ticket type over its code, QR on paper-light with a rule border, past events as a plain list on the ground.

STORY: After paying, the buyer lands here with a confirmation, sees the event's day ticket with every seat's QR, and later opens it at the door.

FIRST VIEWPORT: Flash line, "BİLETLERİM" heading, then day tickets: stub (weekday, date numeral, month, time), body (event title linking to the event, venue and address, then a responsive grid of QR + type + code).

FORM: Shaped directly as an extension of the event list's day ticket (no structural roll).

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
