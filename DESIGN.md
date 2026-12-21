---
name: crowdpleaser
description: Event ticketing where every account screen and every day of the programme is a ticket, a shell stub you keep and a paper body you fill in or read.
colors:
  shell: "#0f3f4e"
  ground: "#092731"
  cerulean: "#218DAE"
  sky: "#2BBBD7"
  yellow: "#FFD758"
  yellow-hover: "#fedd76"
  yellow-press: "#e1c253"
  paper: "#FCE59A"
  paper-light: "#fef3d2"
  ink: "#092731"
  ink-soft: "#5c5b57"
  rule: "#218DAE"
  stub-muted: "#b7c5ca"
  danger: "#b3261e"
  success: "#1f7a4d"
typography:
  display:
    fontFamily: "'Archivo Variable', system-ui, -apple-system, 'Segoe UI', sans-serif"
    fontSize: "clamp(2.25rem, 5vw, 3.25rem)"
    fontWeight: 800
    lineHeight: 0.95
    letterSpacing: "-0.015em"
    fontVariation: "'wdth' 72"
  wordmark:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "1.75rem"
    fontWeight: 800
    lineHeight: 1
    letterSpacing: "-0.01em"
    fontVariation: "'wdth' 75"
  serial:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "0.02em"
    fontFeature: "'tnum' 1"
    fontVariation: "'wdth' 80"
  headline:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "clamp(2rem, 4vw, 2.75rem)"
    fontWeight: 800
    lineHeight: 1
    letterSpacing: "-0.01em"
    fontVariation: "'wdth' 72"
  date-numeral:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "3.75rem"
    fontWeight: 800
    lineHeight: 1
    fontFeature: "'tnum' 1"
    fontVariation: "'wdth' 70"
  row-serial:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.15
    fontFeature: "'tnum' 1"
    fontVariation: "'wdth' 80"
  event-heading:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "clamp(2.25rem, 5vw, 3.5rem)"
    fontWeight: 800
    lineHeight: 0.95
    letterSpacing: "-0.01em"
    fontVariation: "'wdth' 72"
  event-date-numeral:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "6rem"
    fontWeight: 800
    lineHeight: 0.9
    fontFeature: "'tnum' 1"
    fontVariation: "'wdth' 68"
  lead-figure:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "2.75rem"
    fontWeight: 800
    lineHeight: 1
    fontFeature: "'tnum' 1"
    fontVariation: "'wdth' 72"
  verdict:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "1.375rem"
    fontWeight: 800
    lineHeight: 1.2
    fontVariation: "'wdth' 85"
  lead:
    fontFamily: "'Archivo Variable', system-ui, -apple-system, 'Segoe UI', sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.6
  title:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.2
  body:
    fontFamily: "'Archivo Variable', system-ui, -apple-system, 'Segoe UI', sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 700
    letterSpacing: "0.1em"
    fontVariation: "'wdth' 90"
  label-small:
    fontFamily: "'Archivo Variable', system-ui, sans-serif"
    fontSize: "0.6875rem"
    fontWeight: 700
    letterSpacing: "0.12em"
    fontVariation: "'wdth' 90"
rounded:
  sm: "0.375rem"
  lg: "0.5rem"
  ticket: "1rem"
  pill: "999px"
spacing:
  xs: "0.375rem"
  sm: "0.75rem"
  md: "1.5rem"
  lg: "2rem"
  xl: "2.5rem"
components:
  button-primary:
    backgroundColor: "{colors.yellow}"
    textColor: "{colors.ground}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.75rem 0.75rem"
  button-primary-hover:
    backgroundColor: "{colors.yellow-hover}"
  button-demo:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.sm}"
    padding: "0.375rem 0.75rem"
  button-demo-hover:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.shell}"
  input:
    backgroundColor: "{colors.paper-light}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    padding: "0.625rem 0.75rem"
  choice-tile:
    backgroundColor: "{colors.paper-light}"
    textColor: "{colors.ink}"
    rounded: "{rounded.lg}"
    padding: "0.875rem 2.5rem 0.875rem 1rem"
  choice-tile-selected:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
  lang-switch-active:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.shell}"
    rounded: "{rounded.pill}"
    padding: "0.25rem 0.625rem"
  ticket-stub:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
    rounded: "{rounded.ticket}"
    padding: "2.5rem 2rem 2rem"
  ticket-body:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.ticket}"
    padding: "2.5rem 2.5rem 2.25rem"
  filter-input:
    backgroundColor: "{colors.paper-light}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    height: "2.75rem"
  date-preset:
    backgroundColor: "transparent"
    textColor: "{colors.stub-muted}"
    rounded: "{rounded.pill}"
    padding: "0.4375rem 0.875rem"
  date-preset-active:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.shell}"
    rounded: "{rounded.pill}"
  day-stub:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
    typography: "{typography.date-numeral}"
    rounded: "{rounded.ticket}"
    padding: "1.25rem 1.25rem 1.25rem 1.5rem"
    width: "10rem"
  day-rows:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.ticket}"
    padding: "0 1.5rem"
  event-time:
    textColor: "{colors.ink}"
    typography: "{typography.row-serial}"
  event-price:
    textColor: "{colors.ink}"
    typography: "{typography.row-serial}"
  category-chip:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.label-small}"
    rounded: "{rounded.pill}"
    padding: "0.1875rem 0.625rem"
  empty-state:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.ticket}"
    padding: "3rem 1.5rem"
  event-row-hover:
    backgroundColor: "{colors.paper-light}"
  event-stub:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
    typography: "{typography.event-date-numeral}"
    rounded: "{rounded.ticket}"
    padding: "2.25rem 2rem 2rem"
    width: "18rem"
  event-body:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    typography: "{typography.event-heading}"
    rounded: "{rounded.ticket}"
    padding: "2.25rem 2.75rem 2.5rem"
  stub-category-chip:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    typography: "{typography.label-small}"
    rounded: "{rounded.pill}"
    padding: "0.1875rem 0.625rem"
  type-price:
    textColor: "{colors.ink}"
    typography: "{typography.serial}"
  status-banner:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.lg}"
    padding: "0.875rem 1.25rem"
  back-link:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
  header-link:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    typography: "{typography.body}"
  flash:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.lg}"
    padding: "0.875rem 1.25rem"
  button-quiet:
    backgroundColor: "transparent"
    textColor: "{colors.ink-soft}"
  button-quiet-hover:
    textColor: "{colors.ink}"
  hold-until:
    textColor: "{colors.yellow}"
    typography: "{typography.serial}"
  order-total:
    textColor: "{colors.ink}"
    typography: "{typography.row-serial}"
  pass-qr:
    backgroundColor: "#ffffff"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    size: "8rem"
  pass-code:
    textColor: "{colors.ink}"
    typography: "{typography.title}"
  status-tag:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.label-small}"
    rounded: "{rounded.pill}"
    padding: "0.1875rem 0.625rem"
  status-tag-published:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
  status-tag-cancelled:
    backgroundColor: "transparent"
    textColor: "{colors.ink-soft}"
  manage-figure:
    textColor: "{colors.ink}"
    typography: "{typography.row-serial}"
  button-stub:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.sm}"
  button-stub-hover:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.shell}"
  category-pick:
    backgroundColor: "{colors.paper-light}"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    padding: "0.375rem 0.875rem"
  category-pick-selected:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
  door-count:
    textColor: "{colors.yellow}"
    typography: "{typography.lead-figure}"
  door-code-input:
    backgroundColor: "{colors.paper-light}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    typography: "{typography.serial}"
  door-verdict-admitted:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
    typography: "{typography.verdict}"
    rounded: "{rounded.lg}"
    padding: "1.125rem 1.25rem"
  door-verdict-refused:
    backgroundColor: "{colors.danger}"
    textColor: "#ffffff"
    typography: "{typography.verdict}"
    rounded: "{rounded.lg}"
    padding: "1.125rem 1.25rem"
  door-verdict-error:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.verdict}"
    rounded: "{rounded.lg}"
    padding: "1.125rem 1.25rem"
  door-icon-admitted:
    textColor: "{colors.yellow}"
    size: "3rem"
  ledger-stub:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.yellow}"
    typography: "{typography.serial}"
    rounded: "{rounded.ticket}"
    width: "10rem"
  user-figure:
    textColor: "{colors.ink}"
    typography: "{typography.row-serial}"
  flash-error:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.lg}"
    padding: "0.875rem 1.25rem"
  filter-label:
    backgroundColor: "transparent"
    textColor: "{colors.stub-muted}"
    typography: "{typography.label-small}"
  report-stub:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.paper}"
    rounded: "{rounded.ticket}"
    width: "18rem"
  report-lead-figure:
    textColor: "{colors.yellow}"
    typography: "{typography.lead-figure}"
  chart-column:
    backgroundColor: "{colors.shell}"
    rounded: "4px"
    width: "24px"
  chart-column-hover:
    backgroundColor: "{colors.ink}"
  report-table-header:
    textColor: "{colors.ink-soft}"
    typography: "{typography.label-small}"
  report-table-figure:
    textColor: "{colors.ink}"
    typography: "{typography.body}"
---

# Design System: crowdpleaser

## Overview

**Creative North Star: "The Ticket Stub and Perforated Edge"**

The product is a box office, so its screens are tickets. A deep shell-navy shell carries the header and the page ground; on it sits a ticket with a shell stub you keep and a cream paper body you fill in, joined by a line of punched holes and bitten at the two ends of the tear line. Paper exists only inside the ticket. Everything a ticket prints for you (form number, date, later seat and row) is set as a serial: condensed, tabular, yellow.

Lists follow the same material logic at a smaller scale. The public programme is a stack of day tickets on the navy ground: a narrow shell stub carries the date, a perforation tears it from a paper body that lists that day's events as rows separated by dashed rules. Controls that work on the list (search, selects, date presets) sit directly on the ground above it.

An event's own page is a single admission ticket: the stub prints when and where (a huge date, the time and the event number as serials, the venue, the categories), the paper body carries the title, the description and the ticket types with their prices. It is the page's one lifted object, like the account ticket on the sign-in screens.

Buying stays inside the same tickets. The ticket types on the event ticket take a quantity column and close on one action; the order that follows is an account ticket whose stub prints the event and the payment deadline and whose paper body is the bill. Bought tickets come back as passes on My tickets: one flat day ticket per event, the stub printing the date and door time, the body holding one QR and code per seat.

Organizers work in the same material. My events is a stack of flat day tickets, one per event, each printing the date on the stub and the event's status, sales and revenue on paper. Editing an event is a wider account ticket: the stub carries the status and the actions that change it, the paper body holds the event form and the ticket types, each type row a small form of its own. At the door the organizer holds the door ticket: the stub prints the event and how many are inside, the paper body takes a code (typed or scanned) and answers with one verdict panel, navy for let in, red for stop.

Admins keep the books in the same material. The users list is one flat ticket, a ledger whose stub prints which slice of the list the page shows and whose paper rows carry each person, their counts and their roles. The sales report is the page's one floating ticket: the stub prints the summary (revenue as a large serial, three figures, the CSV download, the date range as serials), the paper body carries a daily revenue chart and two ruled tables.

The system is built on Bootstrap 5.3, customised through Sass variables before import, so stock components carry the palette and the work of the world goes into a few signature parts rather than a parallel component library. One family, Archivo variable, does all the talking: narrow widths (72 to 80%) for headings, wordmark and serials, normal width for body and inputs, 90% for small caps field labels. Density is calm and operational: one task per ticket, generous padding, a single full-width action; lists are denser but keep one row per event and one day per ticket.

The world was chosen as the refusal of the category default, the centred white card with a logo and a blue button.

**Key Characteristics:**
- Two-material world: navy shell and stub, cream paper only inside the ticket.
- Perforation and notched corners at the tear line; stacked vertically on phones with the tear line running across.
- Lists as a running programme: one day ticket per date, a huge condensed date numeral on the stub, event rows on paper.
- One event, one admission ticket: everything printed (date, time, venue, categories, event number) on the stub, title and ticket types on paper.
- Buying as tickets: an order is an account ticket with the bill on paper; a bought ticket is a pass with a QR on a flat day ticket.
- Managing as tickets: an organizer's events are flat day tickets with sales figures; editing one is a wide account ticket with status on the stub; checking in is a door ticket with the inside count on the stub and a verdict panel on paper.
- Keeping the books as tickets: the users list is a flat ledger ticket; the sales report is a floating ticket with the summary on the stub and a chart and tables on paper.
- Serial numbers in condensed tabular yellow on the stub.
- Uppercase letter-spaced field labels, like the printed fields of a ticket.
- One family (Archivo), varied by width, not by a second face.

## Colors

Four brand colours, none of them dark: cerulean, sky, pale yellow and yellow. The pale yellow is the ticket paper, the yellow is action and the printed numbers, sky marks what is chosen or let in, cerulean draws the lines. The night ground and the shell are the cerulean taken toward black, so the light colours have something to glow against.

### Primary
- **Yellow** (yellow): the primary action and the printed numbers. The primary button is yellow with ground-coloured text (11:1) and a 1px ground edge, so it keeps its shape on the pale yellow paper, where yellow alone is too close in lightness (1.1:1); hover shifts it toward paper (**yellow-hover**), press deepens it (**yellow-press**). On the shell stub and the ground, yellow prints the serials (the time and event number on an event stub, the payment deadline on an order stub, the door time on a pass stub, the inside count on the door stub, the GÖSTERİLEN range on the users ledger stub, the revenue and date range on the report stub), the page headlines and the focus ring. It is also the warning colour on the ground: the border and label of the status banner, the border of the error flash and a date-range error line; and the text of the urgency tag on paper ("Last N tickets", "Sold out"), a ground-filled tag (11:1). Never text directly on paper.
- **Sky** (sky): what is chosen or let in. With ground text (6.8:1) it fills a selected choice tile, a chosen category pick (and role pick), a published status tag and an admitted verdict at the door (with a ground check icon). On the ground it sets secondary text: the result count, the demo note and the visible date-range labels (6.8:1). Never text on paper (2:1).

### Secondary
- **Cerulean** (cerulean, also the rule token): the lines. On paper it draws borders and rules (inputs, chips, the QR well, the dashed dividers between rows, the solid rules above actions and report sections), held at 3.1:1 on paper and 3.5:1 on paper-light. It is also the wordmark dot, the text selection and a hovered column in the report chart. Never text (3.1:1 on paper, 3:1 on the shell).
- **Ticket Paper** (paper, pale yellow): ticket and day-ticket bodies; also primary text on the shell and the ground (header links, the flash line, past-event links), the fill of an active pill (language switch, date preset), and at 35% the flash border (at 25% the dashed rules of the past-events list).
- **Paper Light** (paper-light, pale yellow mixed 55/45 with white): input wells, on the paper body and in the filter bar on the ground; unselected choice tiles and category picks; the hover state of an event row inside a day ticket.

### Neutral
- **Ground** (ground, cerulean mixed 28/72 with black): page ground; also the punched holes, the browser theme colour, the well behind the door ticket's camera view, the gap ring inside the focus ring, the edge of the primary button, the urgency tag's fill, the stamp on a selected choice tile (with a yellow check), and the QR modules.
- **Shell** (shell, cerulean mixed 45/55 with black): header, ticket stub, day-ticket stub, checked checkboxes, input focus border, text on an active pill; on paper, the report chart's columns. A finished event's stub on My events is shell mixed 60/40 with ground (#0d3542), a step darker than a live one.
- **Ink** (ink, the ground colour): text on paper (12.5:1), including links, which are told apart by their underline, and the start time printed on an event row. At 14% it draws the report chart's hairline grid, and a 1px solid ink rule sits above an order's total.
- **Ink Soft** (ink-soft): secondary text on paper (5.4:1): help text, venue and city, price field label, "not on sale yet", tickets remaining, the ticket-type note, and a sold-out price (struck through); on an order the quantity, the demo payment note, the status line and the cancel link-button; on a pass the ticket-type label; on the organizer screens the SATILAN and GELİR labels, "No ticket types", a cancelled status tag (struck through), the "up to 3" note on the categories legend and the field labels over a ticket-type row; on the report the chart's axis text, the table headers, the "Show as a table" toggle, the sub-line under a table row, a user's email and the "(you)" mark.
- **Stub Muted** (stub-muted, white mixed 70/30 with shell): secondary text and field labels on the shell stub: weekday and month on a day stub, inactive pills, the venue address on an event stub, the date and venue line on an order stub, the date and count in the past-events list, the DURUM label and the state hint on the edit ticket's stub, the field labels and date · venue line on the door stub, and the field labels on the ledger and report stubs.
- **Scanner white** (#ffffff, not a palette token): the QR well on a pass, because scanners read best on white. As a surface, nowhere else.
- **White on danger** (#ffffff text on danger, 6.5:1): the refused verdict at the door, the one other functional use of white. A refusal must read at arm's length in a dark hall; it is text on a fill, never a white surface.
- **Danger** (danger): Bootstrap validation states, and the fill of a refused verdict at the door (white text). **Success** (success): Bootstrap validation states only; an admitted verdict is sky. Danger and success are functional states, kept outside the four brand colours.

### Named Rules
**The Paper Is the Ticket Rule.** Paper (#FCE59A) as a surface appears only inside a ticket body (account ticket, event ticket or day ticket). The page ground, header and stubs are the dark cerulean shades. A paper page background or a paper card dissolves the ticket. Small paper-toned controls on the ground (input wells, the active pill) are controls, not surfaces, and are allowed.

**The Fill on Paper Rule.** None of the brand colours is dark enough to be text on the pale yellow paper; on paper, yellow and sky appear only as fills carrying ground-coloured text (yellow button, sky chosen and admitted), cerulean only as lines and chart marks, and urgency as a ground tag with yellow text. Text on paper is ink, and links are ink with an underline.

## Typography

**Display Font:** Archivo Variable (with system-ui, -apple-system, Segoe UI, sans-serif)
**Body Font:** Archivo Variable, same stack
**Label/Mono Font:** none distinct; labels and serials are Archivo at narrower widths

**Character:** A single grotesque stretched and squeezed like ticket print: compressed and heavy where a ticket shouts (title, serial), plain and wide where you read and type.

### Hierarchy
- **Display** (800, clamp(2.25rem, 5vw, 3.25rem), 0.95, width 72%, uppercase, balanced wrap): the stub title, one per ticket.
- **Event Heading** (800, clamp(2.25rem, 5vw, 3.5rem), 0.95, width 72%, uppercase, balanced wrap, ink on paper): the event title at the top of an event ticket's body, the page's h1.
- **Headline** (800, clamp(2rem, 4vw, 2.75rem), 1, width 72%, uppercase): the page title of a list on the navy ground ("Upcoming events"), one per page; the result count sits on its baseline to the right.
- **Event Date Numeral** (800, 6rem, 0.9, width 68%, tabular figures, paper on navy): the day of the month on an event stub, between the weekday and the month and year set as Label Small in stub-muted; 4rem on phones.
- **Date Numeral** (800, 3.75rem, 1, width 70%, tabular figures, paper on navy): the day of the month on a day stub, between the weekday and month set as Label; 2rem and leading the line on phones.
- **Wordmark** (800, 1.75rem, 1, width 75%): the header name, followed by a yellow full stop.
- **Serial** (700, 1.5rem, 1.1, width 80%, tabular figures): form number and date on the stub, the time and event number (E-0006) on an event stub, and a ticket type's price on paper in ink; the payment deadline (SON ÖDEME SAATİ) on an order stub and the door time on a pass stub, both yellow; 1.125rem on phones for the account ticket.
- **Row Serial** (700, 1.25rem, 1.15, width 80%, tabular figures): printed values on an event row: the start time in ink (1.125rem on phones) and the lowest price in ink; on an order each bill line's amount, and the total at 1.75rem.
- **Pass Code** (700, 1.125rem, width 80%, 0.04em tracking, tabular figures, nowrap, ink): a ticket's code under its type label on a pass. Codes use an alphabet without 0/O and 1/I/L so they can be read aloud at a door.
- **Manage Figure** (Row Serial in ink, nowrap): the sold/capacity count ("12 / 300") and revenue on a My events ticket, each under a Label Small field label in ink-soft. A ticket-type row's SATILAN count on the edit ticket uses the same face at 1.125rem.
- **Stub Value** (700, 1.375rem, width 85%, paper): the event's status under DURUM on the edit ticket's stub; tabular, the TICKETS, ORDERS and AVERAGE ORDER figures on the report stub. The event title under ETKİNLİK on the door stub uses it at 1.25rem, normal width.
- **Lead Figure** (800, 2.75rem, 1, width 72%, tabular figures, yellow on navy): the one number a stub exists to show: the inside count ("12 / 300") on the door stub and GELİR on the report stub. One per stub. 2rem on phones at the door, 2.25rem on the report.
- **Verdict** (800, 1.375rem, 1.2, width 85%, balanced wrap): the answer at the door ("Let in", "Already used"), over a detail line (tabular, 85% opacity, type · holder · code, wrapping anywhere).
- **Code Entry** (700, 1.25rem, width 85%, 0.06em tracking, uppercase, tabular figures): the ticket code typed at the door, so it reads like the Pass Code it matches; the placeholder ink-soft 500 at 70%. 1.0625rem and 0.03em on phones.
- **User Figure** (700, 1.125rem, width 80%, tabular figures, ink): ORDERS and EVENTS counts on a user row, each under a Label Small in ink-soft.
- **Title** (700, 1.125rem, balanced wrap): the event name on a row, and on a My events ticket (as a link to the edit ticket).
- **Lead** (400, 1.0625rem, 1.6, max 68ch, pretty wrap): an event's description; the organizer's line breaks are kept.
- **Body** (400, 1rem, 1.5): everything read or typed. Stub lead capped at 28ch. Venue and city on a row at 0.9375rem in ink-soft, joined by a middle dot.
- **Label** (700, 0.75rem, 0.1em, width 90%, uppercase): form field labels on the paper body.
- **Label Small** (700, 0.6875rem, 0.12em, width 90%, uppercase): field names on the stub (FORM NO., DATE), control-group names (demo accounts), the FROM / TICKETS label over a row's price, the ticket type over a pass code (ink-soft), the TOPLAM label on a bill (0.75rem, 0.1em), and category chip text (tracked 0.1em). Weekday and month on a day stub use the same treatment at 0.75rem. On the ground it is the visible label over a date input (stub-muted), and in a report table the header row (ink-soft, 0.1em).

### Named Rules
**The Width Not Family Rule.** Hierarchy comes from Archivo's width axis and weight. Don't add a second typeface.

**The Field Label Rule.** Uppercase spaced labels name a value or a control directly beneath them, as on a printed ticket. They never sit above a heading as a decorative tag. On a day stub and an event stub the weekday and month are parts of the date itself, read together with the numeral as one value, not a tag over it. Categories are never a tag above an event title: in a list they are chips in their own column, on an event page a KATEGORİ field on the stub. The same holds for a status tag: in its own column on desktop, after the title when the row stacks on phones, never above it.

## Layout

Bootstrap container and grid. The page is a full-height column: header, then main (py 1.5rem phone, 3rem desktop). Two page modes:

- **Single ticket** (default): the content is vertically centred on md and up; the ticket is capped at 58rem and centred.
- **Wide** (lists and event pages): the full container width, aligned to the top, no vertical centring. List order: filter bar, list head (headline and count), day tickets, pagination, demo note. Event page order: back link, status banner (only for a draft or cancelled event), event ticket, demo note. My tickets order: list head (headline), passes (or the empty state), past events, demo note. My events order: list head (headline and the "New event" primary), upcoming event tickets (or the empty state), a "Finished events" heading with the finished event tickets (only when there are any), demo note.

The order page and the edit ticket use the single-ticket mode; the edit ticket is preceded by a back link to My events and is capped at 68rem instead of 58rem. A flash line, when the server sends one, sits first inside main, directly under the header and above the page's content.

The demo note (0.875rem, stub-muted, centred, 2rem above) closes every page that shows demo data: the event list, the event page, the order, My tickets, the users list and the sales report.

The ticket is a two-column grid, stub 36% and body the rest. Below the md breakpoint (768px) it stacks: stub on top, body below, the tear line running horizontally; stub padding drops to 1.75rem 1.5rem 1.5rem and body to 1.75rem 1.5rem, the stub lead is hidden to keep the form near the top, and demo buttons become a three-across row. Below sm (576px) the choice tiles stack to one column.

Spacing rhythm on the ticket: 2.5rem outer padding, 1.5rem between stub blocks, 0.75rem between tiles and demo buttons, 0.375rem from label to field.

The day ticket is a two-column grid with a fixed 10rem stub. The body's rows use a four-track grid: time (4.5rem), title and venue, categories (8 to 12rem), price (8rem, right-aligned), 1.25rem column gap. A day with a single event centres the row vertically against the stub; the stub's date stays sticky 1rem from the top while a long day scrolls. Below lg (992px) the filter fields go two across with search and submit spanning the row, and categories drop under the title with the price spanning both lines on the right. Below md the day stub becomes a band across the top (numeral first, then weekday and month on one baseline), rows go to two columns (time, then everything else stacked), and the price sits inline after its label.

The event ticket is the same two-column grid with a fixed 18rem stub. Stub blocks stack with 1.5rem between them; the body's ticket-type rows use three tracks: name, remaining (right-aligned), price (7rem, right-aligned), 1.25rem gap, 1rem block padding, dashed rules between, a 1px solid rule above the "Ticket types" heading. Below md the stub is on top as a two-column grid (the date spanning two rows on the left, time and venue on the right, categories and the serial strip below), the tear line running across, and each ticket-type row puts remaining under the name with the price centred on the right.

When a signed-in visitor can buy, ticket-type rows gain a fourth track for the quantity select (name, remaining, price 7rem, quantity 5.5rem, centred); a per-type error spans all tracks under its row. The actions row below has 1.25rem padding above a 1px solid rule and wraps the button and the hold note with a 0.75rem by 1.25rem gap. Below md the row goes to three tracks (name, price, quantity 5rem), the select spanning both lines on the right, and the button goes full width.

A pass is a day ticket: the 10rem stub stacks the date and the door time with 1rem between (on phones a band with the date and time on one baseline, pushed apart); the body starts at the top, 1.25rem block padding, a head (title, venue) closed by a dashed rule, then a grid of pass items (auto-fill, min 17rem, 1rem by 1.5rem gap), each a QR well beside its label and code with 1rem between. Past events follow as a 1.25rem bold heading 2.5rem below the passes and a list of rows (0.75rem padding) with the title left and date and count right, wrapping on phones.

On My events the list head carries the primary beside the headline (sized to its label, 1.5rem inline padding). Each event is a day ticket with the 10rem date stub; the body is a four-track grid: title and time · venue (flexible), status tag (auto), SATILAN (7rem) and GELİR (8rem), both right-aligned, with a 0.75rem by 1.5rem gap and 1.125rem block padding. "Finished events" uses the past-events heading (1.25rem bold, 2.5rem above). Below md the body goes to two tracks: the title block spans the row, the status tag spans the next line after it, and the two figures sit side by side, left-aligned.

The edit ticket is the account ticket with a fixed 17rem stub. Stub: DURUM block, then the status actions in a column (0.625rem gap, stretched), then the serial strip. Body: the event form (start and end side by side from sm), the full-width primary, then the "Ticket types" section. Each ticket-type row is a five-track grid: name (min 9rem, flexible), price (7rem), quantity (5.5rem), SATILAN (3.5rem, right-aligned), buttons (auto); 0.5rem by 1rem gap, 1rem block padding, dashed rules between rows. The add row has four tracks (no SATILAN) and sits on a solid rule. Price and quantity inputs are tabular and right-aligned. "Delete draft" closes the body right-aligned, 1.5rem below. Below md a type row goes to three tracks: the name spans the row, price and quantity (6.5rem, 5rem) and SATILAN share the next line, the buttons span the last with "Save" stretching.

The door ticket is the account ticket in the single-ticket mode, preceded by a back link to the edit ticket, in a narrower wide variant: 52rem cap, 17rem stub. The body is one column with 1.25rem between its parts: the camera block (shown only with a camera and JavaScript: a square video, 4:3 on phones, 0.5rem corners, over a full-width toggle, 0.75rem apart), the code form (field label, then the input and its button on one line, 0.5rem apart, the button 1.5rem inline padding and never shrinking; 1rem on phones), then the verdict panel. The verdict is a two-track grid, a 3rem icon and the text, 1rem gap, items centred.

The users page uses the wide mode: list head (headline and count), the filter bar (search, min 16rem, flexible; role select 12rem; submit; capped at 46rem; one column on phones), an error flash when a role change is refused, the ledger, pagination, demo note. The ledger is a day ticket with the 10rem stub; its rows are a three-track grid: person (flexible), figures (11rem), role form (auto), 0.75rem by 1.5rem gap, 1rem block padding, dashed rules between, rows starting at the top. Below md the stub becomes the top band with GÖSTERİLEN and the range on one baseline, and the row stacks to one column (0.5rem gap) with the picks wrapping.

The report page uses the wide mode: list head (headline only), the date-range filter bar (two 11rem date fields and the submit, bottom-aligned, sized to content; on phones the dates two across and the submit spanning the row below), then the report ticket at full container width with an 18rem stub. Stub blocks sit 1.5rem apart: the lead figure, the three figures stacked 1rem apart (three across on phones, when the stub is on top), the CSV stub button, the serial strip with FROM and TO. Body: the "Revenue per day" section, then each table section 2rem below the last on a 1px solid rule with 1.25rem above its 1.25rem bold heading (0.75rem below it). Table cells pad 0.625rem block, 0.5rem trailing; on phones the by-event table drops its organizer column.

Spacing rhythm on lists: 2rem below the filter bar, 1.25rem below the list head, 1.125rem between day tickets and as row padding, 0.75rem between filter fields.

## Elevation & Depth

Flat surfaces with one lifted object. The page, header and controls carry no shadow; the page's single ticket (the account ticket, the event ticket or the report ticket) alone floats above the navy ground on a two-layer drop shadow applied to a wrapper (so the ticket's notch mask doesn't clip its own shadow). Depth between stub and ground comes from tone (shell on navy), not shadow.

### Shadow Vocabulary
- **Ticket lift** (`filter: drop-shadow(0 18px 32px rgba(0,0,0,.35)) drop-shadow(0 2px 4px rgba(0,0,0,.25))`): the page's single ticket only.
- **Input focus** (`box-shadow: 0 0 0 .2rem rgba(22,50,79,.25)`): a soft shell halo with the border turning shell.
- **Open list** (`box-shadow: 0 .75rem 1.75rem rgba(ground,.4)`): the picker's open list only. It exists only while open, so it does not break the one floating ticket.

### Named Rules
**The One Ticket Floats Rule.** Only a page's single ticket casts a shadow: the account ticket on the sign-in, register, order, edit-event and check-in screens, the event ticket on an event page, the report ticket on the sales report. Everything inside it and around it is flat, and day tickets in a list (including passes on My tickets, event tickets on My events and the users ledger) stay flat on the ground: a stack of floating tickets is noise.

## Shapes

Softly rounded rectangles at three sizes: 0.375rem for buttons, inputs, the QR well and a focused event row's outline, 0.5rem for choice tiles, the status banner and the flash line, 1rem for the outer corners of tickets, day tickets and the empty-state outline. Pills (999px) are reserved for small segmented choices and tags: the language switch, the date presets, category chips, status tags and category picks; never for buttons, inputs or containers. A My events ticket shows keyboard focus as a 2px yellow outline at 2px offset around the whole ticket with 1rem corners. The ticket's silhouette is the signature: a 14px half-circle bite cut from top and bottom where the tear line meets the edge (quarter-circle bites at the four inner corners when stacked), and a perforation of 6px punched holes every 14px in the ground colour along the tear line. A dashed hairline (rgba paper .3) separates the stub's serial strip from the content above it. The check stamp on a choice tile is a 1.25rem ring.

Day tickets carry the perforation (the same 6px holes every 14px, running down the stub's right edge, or along its bottom edge when the stub becomes a top band on phones) but not the half-circle bites; the bites belong to a page's single ticket (account or event). Rows inside a day body are divided by a 1px dashed rule, echoing the stub's dashed serial-strip line. An empty list is a 1px dashed outline of paper at 35% with 1rem corners: the shape of a ticket with nothing printed on it.

The door verdict panel and the door camera view take the 0.5rem corners. The report chart's columns are at most 24px wide with at least a 2px gap between slots, their data end rounded at 4px (never more than the column's height or half its width) and square on the baseline. Report tables carry no outer border: a solid rule under the header row, dashed rules between rows, none under the last.

## Components

### Buttons
- **Shape:** gently rounded (0.375rem), weight 600.
- **Primary:** yellow fill, ground text, 1px ground edge, 0.75rem vertical padding, 1.0625rem, full width on the ticket body. One per ticket.
- **Primary in an actions row (adaptation):** on the event ticket the order button sits under the ticket types sized to its label (1.75rem inline padding) beside the hold note on md and up, and goes full width below md. It is still the ticket's one primary.
- **Quiet link-button:** a secondary, reversible-looking action under a primary (cancel an order): Bootstrap link button, full width, ink-soft, ink on hover. Never a second filled button.
- **Hover / Focus:** hover shifts the fill to yellow-hover; focus is a 2px yellow outline at 2px offset with a 2px ground ring filling the gap, so it reads on the ground, the shell stub and paper alike.
- **Demo (on the stub):** transparent with a paper border at 40% opacity, paper text, label left and a smaller 80% opacity action right; fills paper with shell text on hover. Shown only in demo mode. On phones: centred label only, three across.
- **Primary in a filter bar:** the same yellow fill at the field height (2.75rem) with 1.5rem inline padding, sized to its label beside the fields; it spans the row below lg.
- **Outline on the ground:** Bootstrap's light outline (paper border and text, fills on hover) for a secondary action on navy, such as clearing filters in the empty state, "New event" in the My events empty state, and the small sign-out button in the header.
- **Primary in a list head:** "New event" beside the My events headline, yellow, sized to its label with 1.5rem inline padding. The list's one primary.
- **Stub button:** a status action on the edit ticket's stub (Publish, Back to draft): transparent, 1px paper border at 55%, paper text, weight 600, full width of the stub; fills paper with shell text on hover and press. Outline, never filled, so the body's save stays the ticket's one primary.
- **Quiet stub button:** a harder-to-undo stub action (Cancel event): no border, no inline padding, paper text underlined at 0.25em offset, sized to its label and left-aligned like the stub link; the underline drops on hover.
- **Row button:** "Save" or "Add" on a ticket-type row: Bootstrap's small dark outline, one per row form; "Delete" beside it is the quiet link-button and shows only while the type has no orders.
- **Primary beside an input (adaptation):** at the door "Check" sits on the code input's line, sized to its label (1.5rem inline padding, 1rem on phones), like the primary in a filter bar. Still the ticket's one primary.
- **Device toggle:** the door's "Scan with the camera" / "Stop the camera" is Bootstrap's dark outline at full width under the video: it switches an input method, it doesn't submit, so it stays outline beside the primary.
- **Stub button as a download:** "Download CSV" on the report stub is the stub button on a link, full width of the stub.
- **Destructive confirmation:** cancelling an event and deleting a draft ask first in the browser's native confirm dialog, naming what cannot be undone.

### Chips
- **Category chip:** read-only tag on paper: transparent, 1px rule border, pill, 0.1875rem 0.625rem, Label Small text in ink. Several wrap with a 0.375rem gap. Not interactive.
- **Category chip on a stub:** the same chip printed on navy: paper text, 1px paper border at 50%.
- **Status tag:** an event's state printed on paper: pill, 1px rule border, 0.1875rem 0.625rem, 0.6875rem 700 uppercase at width 90% and 0.1em tracking, nowrap. Draft is the outline in ink; Published fills shell with paper text; Cancelled is ink-soft and struck through. Not interactive.
- **Category pick:** the chip made choosable, on the event form: a visually hidden checkbox and a pill label (0.8125rem, 700, width 90%, 0.06em tracking, uppercase, 0.375rem 0.875rem, paper-light well, 1px rule border), wrapping with a 0.5rem gap. Hover turns the border shell, checked fills sky with ground text, keyboard focus draws the 2px yellow outline; colour transitions 0.15s ease-out. Grouped in a fieldset whose legend is a field label with an ink-soft "up to 3" note. On a user row the same picks name the managed roles (Organizer, Admin) inside the row's own small form, closed by a small dark outline "Save".
- **Date preset (segmented pill):** the language switch's language at a larger size. A pill outline of paper at 35% (0.1875rem inset) holding links (0.875rem, 600, 0.4375rem 0.875rem): stub-muted, paper on hover, the current one a paper pill with shell text (aria-current). Each preset is a link that keeps the other filters. On phones the track stays on one line and scrolls horizontally with snap, scrollbar hidden. Colour transitions 0.15s ease-out.

### Choice tiles
- **Style:** two account-type choices styled like ticket classes: paper-light well, rule border, 0.5rem corners, bold title over a soft hint, a ring stamp top right.
- **State:** hover turns the border shell; selected fills shell with paper text, stub-muted hint and a yellow filled stamp with a check; focus shows the yellow outline; invalid turns the border danger. Colour transitions 0.15s ease-out, off under reduced motion.

### Inputs / Fields
- **Style:** paper-light well, rule border, 0.375rem corners, 0.625rem 0.75rem padding, ink text, yellow caret; uppercase field label above.
- **Focus:** border turns shell with a soft shell halo.
- **Error:** Bootstrap invalid state in danger, with the message linked by aria-describedby.
- **In a filter bar (on the ground):** the same paper-light wells and selects sit directly on navy at a fixed 2.75rem height, labels visually hidden and the placeholder naming the field. Grid on desktop: search (min 16rem, flexible), category (13rem), city (12rem), submit; date presets on the line below. A date input has no placeholder, so a date-range bar shows its labels: Label Small in stub-muted, 0.375rem above the well; its error is a yellow 600 line under the fields, role="alert".
- **Picker (selects on a mouse-driven screen):** the native select's list is drawn by the browser and cannot take the page's colours or cursor, so `resources/js/picker.js` draws a select-only combobox (WAI-ARIA pattern) over it. The box keeps the select's look; the open list is a paper-light card with a rule border and the open-list shadow, below the box or above it when there is no room, its height capped to the window. The highlighted row is filled sky with ground text; the chosen row is bold with a shell check; optgroup labels are Label Small in ink-soft. Keyboard: arrows, Home/End, Page Up/Down, typing to jump, Enter or Space to choose, Escape to close, Tab keeps the highlighted row. The native select stays in the form, so the value posts and the page works without JavaScript; touch screens keep the native select, whose phone picker is easier to use.
- **Code entry (door):** the field well set in Code Entry type, autocomplete and spellcheck off, capitals on the keyboard and in display; the error under it in danger, linked by aria-describedby.

### Cursor
A yellow arrow with a ground outline (it reads on the ground and on paper alike), and a sky arrow with a yellow punch dot over anything clickable. Plain CSS cursors (`resources/cursors/*.svg`), so they never lag behind the pointer. Text fields keep the I-beam and disabled controls show not-allowed. Touch screens have no cursor.

### Navigation
- **Header:** shell bar, 1rem block padding, hairline paper border at 12% below. One wrapping flex row (0.75rem by 1.5rem gap): the wordmark, then, signed in, an account nav (aria-label Account; header links 1.25rem apart: "My events" for organizers and admins, current on every organizer page, then "My tickets", then for admins only "Users" and "Report", each current on its own pages) pushed right, then the tools group (1rem gap): the name (stub-muted, from lg) and a small light-outline sign-out. Guests have no nav: the tools group is pushed right and holds a Sign in header link (left out on the sign-in and register pages). The language switch closes the tools.
- **Header on phones (below sm):** the wordmark and tools share the first line; the account nav drops to a full-width second line, 0.625rem below a hairline paper rule at 12%. Below md the nav scrolls sideways (scrollbar hidden) rather than wrap, so an admin's four links stay on one line.
- **Header link:** paper, weight 600, 0.9375rem, no underline; underlined (0.25em offset) on hover and when it is the current page (aria-current).
- **Flash line:** a one-line server message on the navy ground under the header: 1px paper border at 35%, 0.5rem corners, 0.875rem 1.25rem padding, paper text, 1.5rem below, role="status". No fill, no colour coding; the Status Banner's quieter sibling.
- **Error flash:** the flash line for a refused action (a role change the server won't make): the border turns yellow, still no fill, role="alert".
- **Language switch:** a pill outline of paper at 35% holding TR and EN; the active one is a paper pill with shell text (aria-pressed), the other stub-muted, paper on hover.
- **Back link (on the ground):** paper, weight 600, no underline (underlined on hover), led by an authored 16px SVG chevron (2px round stroke, currentColor) with a 0.375rem gap; 1.5rem above the ticket. Never a glyph arrow.
- **Pagination (on the ground):** Bootstrap pagination recoloured for navy: transparent items, paper text, paper borders at 30%, shell on hover, the current page a paper fill with shell text; centred under the list.

### Ticket (signature)
The container for every account-like task. An shell stub holds the display title, optional lead and links, any stub controls, and a serial strip at the bottom (form number and today's date in Istanbul time, each under a small field label). A perforation separates it from the paper body, which holds the form. Each screen has its own form number. The stub's date is today by default; a record that has its own date (an order, an event's record date) prints that instead. The ticket component passes any extra attributes (a modifier class such as `ticket-shadow--manage`) onto its outer wrapper, the element that carries the lift.

### Edit Ticket (organizer)
The account ticket for creating or editing an event, floating, in the wide variant (`ticket-shadow--manage`: 68rem cap, 17rem stub). Titled "New event" or "Edit event". Stub, when editing: DURUM (field label, stub-muted) over the status as a Stub Value and a stub-muted state hint (max 30ch); the status actions as stub buttons (Publish for a draft; Back to draft for a published event with no tickets sold) and the quiet stub button Cancel event; a "View event page" stub link (paper, 600, underlined at 0.25em); and the serial strip with FORM NO. E- plus the id padded to four digits and the event's record date. When creating, the stub holds only a lead saying the event is saved as a draft, and the form number is a dash. A stub-level error shows at the top of the body in danger, role="alert".

The body: the event form (Event name, Description, Venue grouped by city, Starts and Ends as datetime-local in Turkish time with a help line saying so, Categories as category picks), each with a field label above, closed by one full-width primary ("Save draft" or "Save changes"). Then, when editing, "Ticket types" under the 1px solid rule: one row form per type (Name, Price (₺), Quantity with field labels in ink-soft over small inputs, the SATILAN figure, a row button "Save" and, only for a type with no orders, the quiet "Delete"), rows divided by dashed rules; an ink-soft note asks for at least one type before publishing while there is none; the add row ("Add") sits last on a solid rule. Each row shows its own validation errors under its fields. For a draft, a quiet "Delete draft" link-button closes the body at the right.

### My Events (organizer)
One flat day ticket per event, not per date. Stub: the date (weekday, Date Numeral, month and year); a finished event's stub is the darker shell (#132c45). Body: the title as a Title link to the edit ticket over start time · venue, city in ink-soft (admins also see the owner's name), the status tag, SATILAN with sold / capacity (or "No ticket types" in ink-soft at 0.875rem) and GELİR with the revenue, both as Manage Figures under ink-soft field labels. Upcoming events first; finished events follow under a "Finished events" heading. With no upcoming events the Empty State shows a heading, a stub-muted line on the draft, ticket types, publish order, and a light-outline "New event" button.

### Door Ticket (organizer, check-in)
The account ticket for checking tickets in at the door, floating, in the door variant (`ticket-shadow--door`: 52rem cap, 17rem stub), titled "Check-in", built for a phone in a dark hall with one hand busy. Stub: ETKİNLİK (field label, stub-muted) over the event title (1.25rem, 700, paper) and a stub-muted date, time · venue line; İÇERİDE over the inside count ("in / total") as the Lead Figure in yellow, announced politely as it changes; the serial strip with FORM NO. E- plus the event id and the event's date.

Body: the camera block when the device has one (the qr-scanner video in a navy well, then the full-width dark outline toggle); the code form (TICKET CODE field label, the Code Entry input with the CRW-XXXX-XXXX placeholder, the primary "Check"); then the verdict panel, hidden until the first result and replaced in place after each scan (role="status", aria-live assertive). The verdict always says it in a word and an icon, never colour alone:
- **Admitted:** shell fill, paper text, a yellow check icon (authored 24px-grid SVG, 2.5 round stroke, drawn at 3rem).
- **Refused** (already used, wrong event, not paid, unknown code): danger fill, white text, a cross icon in the same stroke.
- **Error** (no connection, camera failed): no fill, a 1px rule outline, ink text, the cross icon.
Under the Verdict word sits the detail line: ticket type · holder · code. A new verdict settles in (scale 0.97 to 1 from 60% opacity, 0.28s, cubic-bezier(.16,1,.3,1)) only under prefers-reduced-motion: no-preference, so a repeat result still reads as new.

### Users Ledger (admin)
One flat day ticket holding the page of users. Stub: GÖSTERİLEN (field label, stub-muted) over the range on this page ("1–14") as a yellow Serial. Body: one row per person, rows from the top on dashed rules: the name (700) with an ink-soft "(you)" for the signed-in admin, over the email (0.9375rem, ink-soft, breaking anywhere); ORDERS and EVENTS as User Figures, 1.25rem apart; the role form (role picks for Organizer and Admin, a small dark outline "Save"), one form per row. Refused changes come back as the error flash above the ledger. No matches shows the Empty State with a stub-muted hint and a light-outline "Show everyone".

### Report Ticket (admin)
The sales report as the page's one floating ticket (`ticket--report`, full container width, 18rem stub). Stub: GELİR over revenue as the Lead Figure; TICKETS, ORDERS, AVERAGE ORDER as tabular Stub Values; the "Download CSV" stub button; the serial strip with FROM and TO dates as Serials. Body:
- **Revenue per day:** a column chart drawn on the server as inline SVG, one column per day. One series, so no legend; the heading names what is plotted. Columns shell, at most 24px, 4px rounded at the data end and square on the baseline. A recessive hairline grid (ink at 14%) at zero, half and a rounded top (1, 2 or 5 times a power of ten), each labelled in 11px ink-soft tabular lira on the left; about six date ticks (dd.mm) along the bottom. Only the peak day is labelled above its column (12px, 700, ink). Each day's whole slot is the hover target: hover washes the slot shell at 6% and turns the column ink (0.15s ease-out); the native title gives the full date and amount. The SVG is role="img", labelled by the heading and a desc that points to the table. On phones the viewBox scales down and the axis and label text are set larger in viewBox units (20px, 22px) to stay readable. With no paid orders an ink-soft note replaces the chart.
- **Show as a table:** a details toggle (ink-soft, 600, ink on hover) opening the day-by-day table.
- **By event** and **By organizer:** report tables: Label Small header row in ink-soft on a solid rule, rows on dashed rules at 0.9375rem, numbers tabular, right-aligned, bold and nowrap; an event's title is an ink 600 link to its edit ticket (ink on hover) over its date in an ink-soft 0.8125rem sub-line.

### Event Ticket (signature, event page)
The page's one floating ticket: the account ticket's bites, lift and perforation, with an 18rem stub. Stub fields, top to bottom: the date (weekday as Label Small in stub-muted, the Event Date Numeral in paper, month and year as Label Small); SAAT with the start and end time as a Serial in yellow; MEKAN with the venue name (1.125rem, 600, paper) over the address and city (0.9375rem, stub-muted, joined by a middle dot); KATEGORİ with category chips printed on navy; and the serial strip under the dashed hairline with ETKİNLİK NO. over the event number (E- plus the id padded to four digits). The body holds the Event Heading, the description as Lead, and a "Ticket types" section (1.25rem bold heading under a 1px solid rule): one row per type with its name (1.125rem, 700), what is left (ink-soft "N left", "Last N tickets" at 20 or fewer, or "Sold out", the warnings in ink and bold) and its price as a Serial in ink, struck through in ink-soft when sold out. Remaining counts show only while tickets can still be sold. On phones the stub sits on top as a two-column grid.

The section closes by who is looking and what is on sale:
- **Signed in, on sale:** each row gains a quantity select (0 up to 10 or what is left, whichever is lower); a solid-rule-topped actions row holds the primary "Continue to order" and the ink-soft note that tickets are held for 15 minutes while you pay. A per-type error shows in danger under its row.
- **Guest, on sale:** no selects; the actions row holds a primary "Sign in to buy tickets" and an ink-soft "No account? Create one" line.
- **All sold out:** an ink-soft note instead of the actions row.
- **Not on sale:** an ink-soft note: sales open when the event is published (a draft preview), sales ended, or the event was cancelled.

### Order Ticket
The account ticket for an order, titled "Your order", floating like any single ticket. Stub fields: ETKİNLİK with the event title as a paper link (1.25rem, 700, underlined on hover) over the date and time · venue, city in stub-muted, kept on phones because it says which show the order is for; SON ÖDEME SAATİ with the hold's end time as a yellow Serial, only while the order can be paid; and the serial strip with FORM NO. S- plus the id padded to four digits and the order's own date. The body is the bill: a "Tickets" heading (1.25rem bold), then one line per type (name, quantity "× N" in ink-soft, the amount as a Row Serial) on dashed rules, and a TOPLAM line under a 1px solid ink rule with the total at 1.75rem. While payable: an ink-soft demo payment note, the full-width primary "Pay ₺N (demo)", and the quiet "Cancel order" link-button under it. Other states replace all three with an ink-soft status line and at most one onward primary: paid ("Show my tickets"), cancelled or expired ("Back to the event"), or an admin viewing someone else's unpaid order (status line only, no action).

### Pass (My tickets)
One flat day ticket per upcoming event. Stub: weekday, Date Numeral, month, then the door time as a yellow Serial. Body: the event title (Title, a link) over venue · address, city in ink-soft, a dashed rule, then one pass item per ticket: a QR in an 8rem scanner-white well (1px rule border, 0.375rem corners, a 4-module quiet zone inside, ink modules) beside the ticket type as a field label over the Pass Code. The QR encodes only the code. With no upcoming tickets the Empty State shows with a "Browse events" outline button. Past events sit below as a plain list on the navy ground, not tickets: paper title links, stub-muted date and ticket count, dashed paper rules at 25% between rows.

### Status Banner
For a draft or cancelled event, seen only by its owner and admins: a 1px yellow border with 0.5rem corners on the navy ground, 0.875rem 1.25rem padding, paper text led by the status in yellow bold, 1.5rem above the ticket, role="status". No fill.

### Day Ticket (signature, lists)
One ticket per date in a programme. A 10rem shell stub holds the date as a heading: weekday (Label, stub-muted), the Date Numeral in paper, month (Label, stub-muted). Punched holes run down the tear line. The paper body is an ordered list of Event Rows divided by dashed rules; a lone row is centred vertically against the stub. Flat, no shadow, no bites. On phones the stub becomes a top band (numeral then weekday and month on one line) with the holes along its bottom edge, and the body rounds at the bottom only.

### Event Row
One event on a day ticket: start time as a Row Serial in ink; title (Title) over venue and city (ink-soft, joined by a middle dot); category chips; and a price block with the FROM label (Label Small, ink-soft) over the lowest price as a Row Serial in ink. An event with no ticket types shows the TICKETS label over "Not on sale yet" in ink-soft body weight instead of a price. The whole row is a link to the event: the title's link stretches over the row; hover fills the row paper-light (0.15s ease-out) and underlines the title, keyboard focus draws a 2px yellow outline inset on the row with 0.375rem corners.

### Error Ticket
Every error page (403, 404, 419, 429, 500, 503) is a voided account ticket: the stub carries the headline ("Page not found") and "This ticket is void.", the status code is the stub's form number and is printed again in Display type on the paper, with one sentence on what happened and the yellow primary "Back to events". Error pages send noindex.

### Legal Ticket
Privacy and Terms are account tickets whose body is reading text: max 62ch, 1.6 line height, uppercase 800 section heads, cookie names in a paper-light code chip. The stub links to the other legal page.

### Site Footer
One quiet line on the ground under every page, above a 12% paper hairline: the site name and "a portfolio project: no real tickets or payments" in stub-muted, then underlined paper links to Privacy, Terms of use and the GitHub repository (the contact point).

### Buy Bar (phones, event page)
A shell bar fixed to the bottom of the screen on an event that is on sale: the cheapest available price in yellow serial type under a FROM label, and a yellow "Get tickets" button that jumps to the ticket types. It slides away while the order button itself is on screen. Never on tablets or desktop, where the order button is in view.

### Busy Button
A submitted form's button shows a small spinning ring before its label and every submit button of that form is disabled until the next page loads, so a slow server never takes a second order. Reduced motion: the ring stands still.

### Empty State
Shown in place of the day tickets: the dashed paper outline on the ground, a centred 1.5rem bold heading in paper and, when filters are active, a stub-muted line suggesting what to change and an outline "Clear filters" button. Without filters only the heading shows.

## Do's and Don'ts

### Do:
- **Do** put every account-like or transactional task on a ticket: shell stub for identity and context, paper body for the work.
- **Do** set printed values (form numbers, dates, seats, prices on stubs) as serials: condensed, tabular figures, yellow on navy.
- **Do** keep brand colours off paper as text: on paper they are fills with ground text or lines; yellow and sky print on the shell stub and the ground.
- **Do** vary type by Archivo's width axis: narrow for titles and serials, normal for reading and typing.
- **Do** keep one full-width yellow primary action per ticket (an actions row under ticket types may size it to its label on desktop; it goes full width on phones).
- **Do** show an order as a bill on an account ticket and a bought ticket as a pass: QR and code on a flat day ticket.
- **Do** present lists of dated things as a programme: one flat day ticket per date, the date on the stub, rows on paper divided by dashed rules.
- **Do** give one event one floating admission ticket: printed facts on the stub, title, description and ticket types on paper.
- **Do** make a list row a single link to its item, with a paper-light hover and an ink focus outline on the row.
- **Do** close every page that shows demo data with the demo note.
- **Do** put an organizer's status and the actions that change it on the edit ticket's stub as outline stub buttons, and confirm destructive changes before they happen.
- **Do** give each ticket-type row its own small form with its own errors, rather than one long form for every type.
- **Do** put list controls (search, selects, date presets, date ranges, pagination) directly on the navy ground above or below the tickets, never inside a paper panel.
- **Do** give a door verdict a word and an icon as well as a fill: shell with a check for let in, danger with a cross for every refusal, an outline for a fault on our side.
- **Do** print the one number a stub exists for (inside count, revenue) as a Lead Figure in yellow, one per stub.
- **Do** draw a chart for one series without a legend, with recessive gridlines, the peak labelled, the hover on the whole slot, and the same numbers available as a table.

### Don't:
- **Don't** use paper as a page background or a generic card colour; it belongs inside the ticket.
- **Don't** fall back to the centred white card with a logo and a blue button.
- **Don't** shadow anything except a page's single ticket (account, event or report); day tickets and the users ledger stay flat.
- **Don't** use pill corners outside segmented choices and tags (language switch, date presets, category chips, status tags, category picks).
- **Don't** put an uppercase label, a category or a status tag above a heading as a tag; labels name the field or control beneath them, categories are chips or a stub field, a status tag follows the title.
- **Don't** use glyph arrows; directional marks are authored SVG chevrons.
- **Don't** introduce a second typeface.
- **Don't** put a second filled button on a ticket; a secondary action is a quiet link-button, or an outline button where it acts on its own small form (a stub button, a ticket-type row's Save).
- **Don't** use white outside the QR well and the refused verdict at the door (white text on danger); white is never a surface elsewhere, and the primary button carries navy text, not white.
- **Don't** signal a door verdict by colour alone, and don't make an admitted verdict a status green; let in is sky, with a word and a check.
