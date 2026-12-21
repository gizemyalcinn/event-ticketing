---
version: 1
slug: "resources-views-events-index-blade-php"
primary_target: "resources/views/events/index.blade.php"
related_targets: ["app/Http/Controllers/EventController.php"]
---

# Event list (resources/views/events/index.blade.php)

Scope: the public event list, served at / and /events. Mode: Operate. TR/EN. Inherits the ticket world in DESIGN.md.
Audience/job: someone looking for something to do this week, on phone or desktop; reviewers browsing the demo.
Task: scan upcoming events by day, narrow them by text, category, city and date preset (all, today, this weekend, this week, this month), and see each event's time, venue, city, categories and lowest ticket price.
Content: published events whose end (or start, when no end) is still ahead, sorted by start; times shown in Europe/Istanbul; money from kuruş as Turkish lira. Demo data is labelled as demo when demo mode is on.
States: filters active, empty result with a way to clear filters, an event with no ticket types (no price), long titles, multi-category events, pagination.
Constraints: standard controls (search input, selects, segmented date presets as links), GET form so filters live in the URL, keyboard operable, phone first. Event detail and buying are the next step: rows carry no buy button yet.

## Direction contract

THESIS: The list is a running programme: days are torn-off ticket stubs, the day's events are perforated rows on paper. Refuses the category default of a grid of photo cards.

OWN-WORLD: DESIGN.md's ticket world unchanged: deep harbour ground, harbour header, harbour day stubs with condensed uppercase weekday and huge date numeral, paper rows only inside each day ticket, vermilion-ink times on paper, field labels (FROM / EN UCUZ) naming the price under them, perforation dots between stub and rows, dashed rules between rows.

STORY: Visitor sees the coming days at a glance, narrows with the filter bar, reads a row (time, title, venue · city, category, lowest price) and knows which event to open next.

FIRST VIEWPORT: Harbour header (wordmark, TR/EN). Filter bar on the deep ground: search input, category select, city select, date presets as a pill segmented control, submit and clear. Page title "Yaklaşan etkinlikler" with the result count. Then day tickets: left stub (weekday, date numeral, month), right paper rows in five columns on desktop (time, title with venue · city, category chips, price field). On phone the stub becomes a band across the top of each day and rows stack.

FORM: Day-by-day programme, structure candidate 7 of 7 on the ordered list, dealt lead and chosen by the user; seed:3a08260451ff7321.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
