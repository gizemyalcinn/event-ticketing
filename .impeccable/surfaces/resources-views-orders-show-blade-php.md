---
version: 1
slug: "resources-views-orders-show-blade-php"
primary_target: "resources/views/orders/show.blade.php"
related_targets: ["app/Http/Controllers/OrderController.php"]
---

# Order (resources/views/orders/show.blade.php)

Scope: one order at /orders/{order}, its buyer (and admins, read-only). Mode: Operate. TR/EN. Inherits the ticket world in DESIGN.md.
Task: check what was ordered and the total, then pay with the demo payment or cancel; or see that it is paid, cancelled or expired.
Content: order lines (type × quantity, line total from the copied unit price), total, hold deadline (15 minutes after the order, Istanbul time), event name, date, venue.
States: pending (pay + cancel), expired hold, cancelled, paid (link to My tickets), viewed by an admin (no pay/cancel), pay error (already paid / expired).
Constraints: demo payment must say no card is asked and no money moves; one primary action.

## Direction contract

THESIS: The order is a transactional task, so it sits on the account ticket like sign-in: the stub names the event and prints the hold deadline, the paper body is the bill. Refuses a checkout page with a card form and an order summary sidebar.

OWN-WORLD: DESIGN.md unchanged: the account ticket component (bites, the page's one floating ticket, Form no. S-#### and date serials), field labels on the stub, vermilion-lift serial for the hold deadline, dashed rules between bill lines, a solid ink rule above the total, vermilion-ink primary button.

STORY: Buyer arrives from the event page, sees the event and until when the tickets are held, reads the bill, presses the one pay button (or cancels), and lands on My tickets.

FIRST VIEWPORT: Centred account ticket. Stub: heading "Siparişin", EVENT field with the event title and date/venue line, SON ÖDEME SAATİ serial, form no. and date. Body: "Biletler" lines, TOPLAM, demo note, full-width pay button, quiet cancel link-button.

FORM: Shaped directly as an extension of the account ticket (no structural roll: the world's Do already prescribes a ticket for transactional tasks).

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
