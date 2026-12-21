---
name: koçan
description: Event ticketing where every account screen and every day of the programme is a ticket, a navy stub you keep and a paper body you fill in or read.
colors:
  harbour: "#16324f"
  harbour-deep: "#0e2236"
  paper: "#f4f1ea"
  paper-light: "#fbfaf6"
  ink: "#1e1e1e"
  ink-soft: "#5c5b57"
  rule: "#858279"
  stub-muted: "#b9c7d6"
  vermilion: "#d94f30"
  vermilion-ink: "#c4421f"
  vermilion-ink-deep: "#a7381a"
  vermilion-lift: "#f0775a"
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
    backgroundColor: "{colors.vermilion-ink}"
    textColor: "#ffffff"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "0.75rem 0.75rem"
  button-primary-hover:
    backgroundColor: "{colors.vermilion-ink-deep}"
  button-demo:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.sm}"
    padding: "0.375rem 0.75rem"
  button-demo-hover:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.harbour}"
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
    backgroundColor: "{colors.harbour}"
    textColor: "{colors.paper}"
  lang-switch-active:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.harbour}"
    rounded: "{rounded.pill}"
    padding: "0.25rem 0.625rem"
  ticket-stub:
    backgroundColor: "{colors.harbour}"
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
    textColor: "{colors.harbour}"
    rounded: "{rounded.pill}"
  day-stub:
    backgroundColor: "{colors.harbour}"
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
    textColor: "{colors.vermilion-ink}"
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
    backgroundColor: "{colors.harbour}"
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
    textColor: "{colors.vermilion-ink}"
  hold-until:
    textColor: "{colors.vermilion-lift}"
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
---

# Design System: koçan

## Overview

**Creative North Star: "The Ticket Stub and Perforated Edge"**

The product is a box office, so its screens are tickets. A deep harbour-navy shell carries the header and the page ground; on it sits a ticket with a navy stub you keep and a cream paper body you fill in, joined by a line of punched holes and bitten at the two ends of the tear line. Paper exists only inside the ticket. Everything a ticket prints for you (form number, date, later seat and row) is set as a serial: condensed, tabular, vermilion.

Lists follow the same material logic at a smaller scale. The public programme is a stack of day tickets on the navy ground: a narrow navy stub carries the date, a perforation tears it from a paper body that lists that day's events as rows separated by dashed rules. Controls that work on the list (search, selects, date presets) sit directly on the ground above it.

An event's own page is a single admission ticket: the stub prints when and where (a huge date, the time and the event number as serials, the venue, the categories), the paper body carries the title, the description and the ticket types with their prices. It is the page's one lifted object, like the account ticket on the sign-in screens.

Buying stays inside the same tickets. The ticket types on the event ticket take a quantity column and close on one action; the order that follows is an account ticket whose stub prints the event and the payment deadline and whose paper body is the bill. Bought tickets come back as passes on My tickets: one flat day ticket per event, the stub printing the date and door time, the body holding one QR and code per seat.

The system is built on Bootstrap 5.3, customised through Sass variables before import, so stock components carry the palette and the work of the world goes into a few signature parts rather than a parallel component library. One family, Archivo variable, does all the talking: narrow widths (72 to 80%) for headings, wordmark and serials, normal width for body and inputs, 90% for small caps field labels. Density is calm and operational: one task per ticket, generous padding, a single full-width action; lists are denser but keep one row per event and one day per ticket.

The world was chosen as the refusal of the category default, the centred white card with a logo and a blue button.

**Key Characteristics:**
- Two-material world: navy shell and stub, cream paper only inside the ticket.
- Perforation and notched corners at the tear line; stacked vertically on phones with the tear line running across.
- Lists as a running programme: one day ticket per date, a huge condensed date numeral on the stub, event rows on paper.
- One event, one admission ticket: everything printed (date, time, venue, categories, event number) on the stub, title and ticket types on paper.
- Buying as tickets: an order is an account ticket with the bill on paper; a bought ticket is a pass with a QR on a flat day ticket.
- Serial numbers in condensed tabular vermilion on the stub.
- Uppercase letter-spaced field labels, like the printed fields of a ticket.
- One family (Archivo), varied by width, not by a second face.

## Colors

A cold night-navy ground with warm paper and one hot vermilion, the colours of a printed ticket under house lights.

### Primary
- **Box-Office Vermilion** (vermilion): the brand red. Focus outlines, text selection, input caret, perforation accents. Not used for text on paper or button fills (contrast).
- **Vermilion Ink** (vermilion-ink): the primary action fill with white text, links on paper, the start time printed on an event row, and stock warnings on a ticket-type row ("Last N tickets", "Sold out"); also the hover colour of the quiet cancel link-button on an order. Darkens to **Vermilion Ink Deep** (vermilion-ink-deep) on hover.
- **Vermilion Lift** (vermilion-lift): vermilion on navy. Serial numbers (including the time and event number on an event stub, the payment deadline on an order stub and the door time on a pass stub), the wordmark dot, the filled check stamp on a selected choice tile, and the border and label of the status banner.

### Secondary
- **Harbour Navy** (harbour): the shell. Header, ticket stub, day-ticket stub, selected choice tiles, checked checkboxes, input focus border, text on an active pill.

### Neutral
- **Harbour Deep** (harbour-deep): page ground, one step deeper than the stub so the stub separates from it; also the colour of the punched holes and the browser theme colour.
- **Ticket Paper** (paper): ticket and day-ticket bodies; also primary text on navy (header links, the flash line, past-event links), the fill of an active pill (language switch, date preset), and at 35% the flash border (at 25% the dashed rules of the past-events list).
- **Paper Light** (paper-light): input wells, on the paper body and in the filter bar on the ground; unselected choice tiles; the hover state of an event row inside a day ticket.
- **Ink** (ink): text on paper.
- **Ink Soft** (ink-soft): secondary text on paper: help text, venue and city, price field label, "not on sale yet", tickets remaining, the ticket-type note, and a sold-out price (struck through); on an order the quantity, the demo payment note, the status line and the cancel link-button; on a pass the ticket-type label.
- **Ink** also draws the QR modules, and a 1px solid ink rule sits above an order's total.
- **Scanner white** (#ffffff, not a palette token): the QR well on a pass only, because scanners read best on white. Nowhere else.
- **Rule** (rule): borders on paper (inputs, category chips, the QR well), the dashed divider between event rows, bill lines and pass heads, and the solid rule above the order actions; held at 3:1 or better against both paper tones.
- **Stub Muted** (stub-muted): secondary text and field labels on navy: weekday and month on a day stub, inactive pills, the result count, the venue address on an event stub, the date and venue line on an order stub, the date and count in the past-events list, the demo note.
- **Danger** (danger) and **Success** (success): Bootstrap validation states.

### Named Rules
**The Paper Is the Ticket Rule.** Paper (#f4f1ea) as a surface appears only inside a ticket body (account ticket, event ticket or day ticket). The page ground, header and stubs are navy. A paper page background or a paper card dissolves the ticket. Small paper-toned controls on navy (input wells, the active pill) are controls, not surfaces, and are allowed.

**The Three Vermilions Rule.** Pick vermilion by surface: vermilion-ink for fills, links and printed times on paper, vermilion-lift for anything printed on navy, plain vermilion only for outlines, selection and caret. Each exists for contrast; don't swap them.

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
- **Wordmark** (800, 1.75rem, 1, width 75%): the header name, followed by a vermilion-lift full stop.
- **Serial** (700, 1.5rem, 1.1, width 80%, tabular figures): form number and date on the stub, the time and event number (E-0006) on an event stub, and a ticket type's price on paper in ink; the payment deadline (SON ÖDEME SAATİ) on an order stub and the door time on a pass stub, both vermilion-lift; 1.125rem on phones for the account ticket.
- **Row Serial** (700, 1.25rem, 1.15, width 80%, tabular figures): printed values on an event row: the start time in vermilion-ink (1.125rem on phones) and the lowest price in ink; on an order each bill line's amount, and the total at 1.75rem.
- **Pass Code** (700, 1.125rem, width 80%, 0.04em tracking, tabular figures, nowrap, ink): a ticket's code under its type label on a pass. Codes use an alphabet without 0/O and 1/I/L so they can be read aloud at a door.
- **Title** (700, 1.125rem, balanced wrap): the event name on a row.
- **Lead** (400, 1.0625rem, 1.6, max 68ch, pretty wrap): an event's description; the organizer's line breaks are kept.
- **Body** (400, 1rem, 1.5): everything read or typed. Stub lead capped at 28ch. Venue and city on a row at 0.9375rem in ink-soft, joined by a middle dot.
- **Label** (700, 0.75rem, 0.1em, width 90%, uppercase): form field labels on the paper body.
- **Label Small** (700, 0.6875rem, 0.12em, width 90%, uppercase): field names on the stub (FORM NO., DATE), control-group names (demo accounts), the FROM / TICKETS label over a row's price, the ticket type over a pass code (ink-soft), the TOPLAM label on a bill (0.75rem, 0.1em), and category chip text (tracked 0.1em). Weekday and month on a day stub use the same treatment at 0.75rem.

### Named Rules
**The Width Not Family Rule.** Hierarchy comes from Archivo's width axis and weight. Don't add a second typeface.

**The Field Label Rule.** Uppercase spaced labels name a value or a control directly beneath them, as on a printed ticket. They never sit above a heading as a decorative tag. On a day stub and an event stub the weekday and month are parts of the date itself, read together with the numeral as one value, not a tag over it. Categories are never a tag above an event title: in a list they are chips in their own column, on an event page a KATEGORİ field on the stub.

## Layout

Bootstrap container and grid. The page is a full-height column: header, then main (py 1.5rem phone, 3rem desktop). Two page modes:

- **Single ticket** (default): the content is vertically centred on md and up; the ticket is capped at 58rem and centred.
- **Wide** (lists and event pages): the full container width, aligned to the top, no vertical centring. List order: filter bar, list head (headline and count), day tickets, pagination, demo note. Event page order: back link, status banner (only for a draft or cancelled event), event ticket, demo note. My tickets order: list head (headline), passes (or the empty state), past events, demo note.

The order page uses the single-ticket mode. A flash line, when the server sends one, sits first inside main, directly under the header and above the page's content.

The demo note (0.875rem, stub-muted, centred, 2rem above) closes every page that shows demo data: the event list, the event page, the order and My tickets.

The ticket is a two-column grid, stub 36% and body the rest. Below the md breakpoint (768px) it stacks: stub on top, body below, the tear line running horizontally; stub padding drops to 1.75rem 1.5rem 1.5rem and body to 1.75rem 1.5rem, the stub lead is hidden to keep the form near the top, and demo buttons become a three-across row. Below sm (576px) the choice tiles stack to one column.

Spacing rhythm on the ticket: 2.5rem outer padding, 1.5rem between stub blocks, 0.75rem between tiles and demo buttons, 0.375rem from label to field.

The day ticket is a two-column grid with a fixed 10rem stub. The body's rows use a four-track grid: time (4.5rem), title and venue, categories (8 to 12rem), price (8rem, right-aligned), 1.25rem column gap. A day with a single event centres the row vertically against the stub; the stub's date stays sticky 1rem from the top while a long day scrolls. Below lg (992px) the filter fields go two across with search and submit spanning the row, and categories drop under the title with the price spanning both lines on the right. Below md the day stub becomes a band across the top (numeral first, then weekday and month on one baseline), rows go to two columns (time, then everything else stacked), and the price sits inline after its label.

The event ticket is the same two-column grid with a fixed 18rem stub. Stub blocks stack with 1.5rem between them; the body's ticket-type rows use three tracks: name, remaining (right-aligned), price (7rem, right-aligned), 1.25rem gap, 1rem block padding, dashed rules between, a 1px solid rule above the "Ticket types" heading. Below md the stub is on top as a two-column grid (the date spanning two rows on the left, time and venue on the right, categories and the serial strip below), the tear line running across, and each ticket-type row puts remaining under the name with the price centred on the right.

When a signed-in visitor can buy, ticket-type rows gain a fourth track for the quantity select (name, remaining, price 7rem, quantity 5.5rem, centred); a per-type error spans all tracks under its row. The actions row below has 1.25rem padding above a 1px solid rule and wraps the button and the hold note with a 0.75rem by 1.25rem gap. Below md the row goes to three tracks (name, price, quantity 5rem), the select spanning both lines on the right, and the button goes full width.

A pass is a day ticket: the 10rem stub stacks the date and the door time with 1rem between (on phones a band with the date and time on one baseline, pushed apart); the body starts at the top, 1.25rem block padding, a head (title, venue) closed by a dashed rule, then a grid of pass items (auto-fill, min 17rem, 1rem by 1.5rem gap), each a QR well beside its label and code with 1rem between. Past events follow as a 1.25rem bold heading 2.5rem below the passes and a list of rows (0.75rem padding) with the title left and date and count right, wrapping on phones.

Spacing rhythm on lists: 2rem below the filter bar, 1.25rem below the list head, 1.125rem between day tickets and as row padding, 0.75rem between filter fields.

## Elevation & Depth

Flat surfaces with one lifted object. The page, header and controls carry no shadow; the page's single ticket (the account ticket or the event ticket) alone floats above the navy ground on a two-layer drop shadow applied to a wrapper (so the ticket's notch mask doesn't clip its own shadow). Depth between stub and ground comes from tone (harbour on harbour-deep), not shadow.

### Shadow Vocabulary
- **Ticket lift** (`filter: drop-shadow(0 18px 32px rgba(0,0,0,.35)) drop-shadow(0 2px 4px rgba(0,0,0,.25))`): the page's single ticket only.
- **Input focus** (`box-shadow: 0 0 0 .2rem rgba(22,50,79,.25)`): a soft harbour halo with the border turning harbour.

### Named Rules
**The One Ticket Floats Rule.** Only a page's single ticket casts a shadow: the account ticket on the sign-in, register and order screens, the event ticket on an event page. Everything inside it and around it is flat, and day tickets in a list (including passes on My tickets) stay flat on the ground: a stack of floating tickets is noise.

## Shapes

Softly rounded rectangles at three sizes: 0.375rem for buttons, inputs, the QR well and a focused event row's outline, 0.5rem for choice tiles, the status banner and the flash line, 1rem for the outer corners of tickets, day tickets and the empty-state outline. Pills (999px) are reserved for small segmented choices and tags: the language switch, the date presets and category chips; never for buttons, inputs or containers. The ticket's silhouette is the signature: a 14px half-circle bite cut from top and bottom where the tear line meets the edge (quarter-circle bites at the four inner corners when stacked), and a perforation of 6px punched holes every 14px in the ground colour along the tear line. A dashed hairline (rgba paper .3) separates the stub's serial strip from the content above it. The check stamp on a choice tile is a 1.25rem ring.

Day tickets carry the perforation (the same 6px holes every 14px, running down the stub's right edge, or along its bottom edge when the stub becomes a top band on phones) but not the half-circle bites; the bites belong to a page's single ticket (account or event). Rows inside a day body are divided by a 1px dashed rule, echoing the stub's dashed serial-strip line. An empty list is a 1px dashed outline of paper at 35% with 1rem corners: the shape of a ticket with nothing printed on it.

## Components

### Buttons
- **Shape:** gently rounded (0.375rem), weight 600.
- **Primary:** vermilion-ink fill, white text, 0.75rem vertical padding, 1.0625rem, full width on the ticket body. One per ticket.
- **Primary in an actions row (adaptation):** on the event ticket the order button sits under the ticket types sized to its label (1.75rem inline padding) beside the hold note on md and up, and goes full width below md. It is still the ticket's one primary.
- **Quiet link-button:** a secondary, reversible-looking action under a primary (cancel an order): Bootstrap link button, full width, ink-soft, vermilion-ink on hover. Never a second filled button.
- **Hover / Focus:** Bootstrap's shade on hover (vermilion-ink-deep); focus is a 2px vermilion outline at 2px offset, no box-shadow ring.
- **Demo (on the stub):** transparent with a paper border at 40% opacity, paper text, label left and a smaller 80% opacity action right; fills paper with harbour text on hover. Shown only in demo mode. On phones: centred label only, three across.
- **Primary in a filter bar:** the same vermilion-ink fill at the field height (2.75rem) with 1.5rem inline padding, sized to its label beside the fields; it spans the row below lg.
- **Outline on the ground:** Bootstrap's light outline (paper border and text, fills on hover) for a secondary action on navy, such as clearing filters in the empty state.

### Chips
- **Category chip:** read-only tag on paper: transparent, 1px rule border, pill, 0.1875rem 0.625rem, Label Small text in ink. Several wrap with a 0.375rem gap. Not interactive.
- **Category chip on a stub:** the same chip printed on navy: paper text, 1px paper border at 50%.
- **Date preset (segmented pill):** the language switch's language at a larger size. A pill outline of paper at 35% (0.1875rem inset) holding links (0.875rem, 600, 0.4375rem 0.875rem): stub-muted, paper on hover, the current one a paper pill with harbour text (aria-current). Each preset is a link that keeps the other filters. On phones the track stays on one line and scrolls horizontally with snap, scrollbar hidden. Colour transitions 0.15s ease-out.

### Choice tiles
- **Style:** two account-type choices styled like ticket classes: paper-light well, rule border, 0.5rem corners, bold title over a soft hint, a ring stamp top right.
- **State:** hover turns the border harbour; selected fills harbour with paper text, stub-muted hint and a vermilion-lift filled stamp with a check; focus shows the vermilion outline; invalid turns the border danger. Colour transitions 0.15s ease-out, off under reduced motion.

### Inputs / Fields
- **Style:** paper-light well, rule border, 0.375rem corners, 0.625rem 0.75rem padding, ink text, vermilion caret; uppercase field label above.
- **Focus:** border turns harbour with a soft harbour halo.
- **Error:** Bootstrap invalid state in danger, with the message linked by aria-describedby.
- **In a filter bar (on the ground):** the same paper-light wells and selects sit directly on navy at a fixed 2.75rem height, labels visually hidden and the placeholder naming the field. Grid on desktop: search (min 16rem, flexible), category (13rem), city (12rem), submit; date presets on the line below.

### Navigation
- **Header:** harbour bar, 1rem block padding, hairline paper border at 12% below. Wordmark left; right, signed in: the My tickets header link, the name (stub-muted, from md) and sign-out; guests: a Sign in header link (left out on the sign-in and register pages); then the language switch.
- **Header link:** paper, weight 600, 0.9375rem, no underline; underlined (0.25em offset) on hover and when it is the current page (aria-current).
- **Flash line:** a one-line server message on the navy ground under the header: 1px paper border at 35%, 0.5rem corners, 0.875rem 1.25rem padding, paper text, 1.5rem below, role="status". No fill, no colour coding; the Status Banner's quieter sibling.
- **Language switch:** a pill outline of paper at 35% holding TR and EN; the active one is a paper pill with harbour text (aria-pressed), the other stub-muted, paper on hover.
- **Back link (on the ground):** paper, weight 600, no underline (underlined on hover), led by an authored 16px SVG chevron (2px round stroke, currentColor) with a 0.375rem gap; 1.5rem above the ticket. Never a glyph arrow.
- **Pagination (on the ground):** Bootstrap pagination recoloured for navy: transparent items, paper text, paper borders at 30%, harbour on hover, the current page a paper fill with harbour text; centred under the list.

### Ticket (signature)
The container for every account-like task. A navy stub holds the display title, optional lead and links, any stub controls, and a serial strip at the bottom (form number and today's date in Istanbul time, each under a small field label). A perforation separates it from the paper body, which holds the form. Each screen has its own form number. The stub's date is today by default; a record that has its own date (an order) prints that instead.

### Event Ticket (signature, event page)
The page's one floating ticket: the account ticket's bites, lift and perforation, with an 18rem stub. Stub fields, top to bottom: the date (weekday as Label Small in stub-muted, the Event Date Numeral in paper, month and year as Label Small); SAAT with the start and end time as a Serial in vermilion-lift; MEKAN with the venue name (1.125rem, 600, paper) over the address and city (0.9375rem, stub-muted, joined by a middle dot); KATEGORİ with category chips printed on navy; and the serial strip under the dashed hairline with ETKİNLİK NO. over the event number (E- plus the id padded to four digits). The body holds the Event Heading, the description as Lead, and a "Ticket types" section (1.25rem bold heading under a 1px solid rule): one row per type with its name (1.125rem, 700), what is left (ink-soft "N left", "Last N tickets" at 20 or fewer, or "Sold out", the warnings in vermilion-ink and bold) and its price as a Serial in ink, struck through in ink-soft when sold out. Remaining counts show only while tickets can still be sold. On phones the stub sits on top as a two-column grid.

The section closes by who is looking and what is on sale:
- **Signed in, on sale:** each row gains a quantity select (0 up to 10 or what is left, whichever is lower); a solid-rule-topped actions row holds the primary "Continue to order" and the ink-soft note that tickets are held for 15 minutes while you pay. A per-type error shows in danger under its row.
- **Guest, on sale:** no selects; the actions row holds a primary "Sign in to buy tickets" and an ink-soft "No account? Create one" line.
- **All sold out:** an ink-soft note instead of the actions row.
- **Not on sale:** an ink-soft note: sales open when the event is published (a draft preview), sales ended, or the event was cancelled.

### Order Ticket
The account ticket for an order, titled "Your order", floating like any single ticket. Stub fields: ETKİNLİK with the event title as a paper link (1.25rem, 700, underlined on hover) over the date and time · venue, city in stub-muted, kept on phones because it says which show the order is for; SON ÖDEME SAATİ with the hold's end time as a vermilion-lift Serial, only while the order can be paid; and the serial strip with FORM NO. S- plus the id padded to four digits and the order's own date. The body is the bill: a "Tickets" heading (1.25rem bold), then one line per type (name, quantity "× N" in ink-soft, the amount as a Row Serial) on dashed rules, and a TOPLAM line under a 1px solid ink rule with the total at 1.75rem. While payable: an ink-soft demo payment note, the full-width primary "Pay ₺N (demo)", and the quiet "Cancel order" link-button under it. Other states replace all three with an ink-soft status line and at most one onward primary: paid ("Show my tickets"), cancelled or expired ("Back to the event"), or an admin viewing someone else's unpaid order (status line only, no action).

### Pass (My tickets)
One flat day ticket per upcoming event. Stub: weekday, Date Numeral, month, then the door time as a vermilion-lift Serial. Body: the event title (Title, a link) over venue · address, city in ink-soft, a dashed rule, then one pass item per ticket: a QR in an 8rem scanner-white well (1px rule border, 0.375rem corners, a 4-module quiet zone inside, ink modules) beside the ticket type as a field label over the Pass Code. The QR encodes only the code. With no upcoming tickets the Empty State shows with a "Browse events" outline button. Past events sit below as a plain list on the navy ground, not tickets: paper title links, stub-muted date and ticket count, dashed paper rules at 25% between rows.

### Status Banner
For a draft or cancelled event, seen only by its owner and admins: a 1px vermilion-lift border with 0.5rem corners on the navy ground, 0.875rem 1.25rem padding, paper text led by the status in vermilion-lift bold, 1.5rem above the ticket, role="status". No fill.

### Day Ticket (signature, lists)
One ticket per date in a programme. A 10rem harbour stub holds the date as a heading: weekday (Label, stub-muted), the Date Numeral in paper, month (Label, stub-muted). Punched holes run down the tear line. The paper body is an ordered list of Event Rows divided by dashed rules; a lone row is centred vertically against the stub. Flat, no shadow, no bites. On phones the stub becomes a top band (numeral then weekday and month on one line) with the holes along its bottom edge, and the body rounds at the bottom only.

### Event Row
One event on a day ticket: start time as a Row Serial in vermilion-ink; title (Title) over venue and city (ink-soft, joined by a middle dot); category chips; and a price block with the FROM label (Label Small, ink-soft) over the lowest price as a Row Serial in ink. An event with no ticket types shows the TICKETS label over "Not on sale yet" in ink-soft body weight instead of a price. The whole row is a link to the event: the title's link stretches over the row; hover fills the row paper-light (0.15s ease-out) and underlines the title, keyboard focus draws a 2px vermilion outline inset on the row with 0.375rem corners.

### Empty State
Shown in place of the day tickets: the dashed paper outline on the ground, a centred 1.5rem bold heading in paper and, when filters are active, a stub-muted line suggesting what to change and an outline "Clear filters" button. Without filters only the heading shows.

## Do's and Don'ts

### Do:
- **Do** put every account-like or transactional task on a ticket: navy stub for identity and context, paper body for the work.
- **Do** set printed values (form numbers, dates, seats, prices on stubs) as serials: condensed, tabular figures, vermilion-lift on navy.
- **Do** choose the vermilion by surface: vermilion-ink on paper, vermilion-lift on navy.
- **Do** vary type by Archivo's width axis: narrow for titles and serials, normal for reading and typing.
- **Do** keep one full-width vermilion-ink primary action per ticket (an actions row under ticket types may size it to its label on desktop; it goes full width on phones).
- **Do** show an order as a bill on an account ticket and a bought ticket as a pass: QR and code on a flat day ticket.
- **Do** present lists of dated things as a programme: one flat day ticket per date, the date on the stub, rows on paper divided by dashed rules.
- **Do** give one event one floating admission ticket: printed facts on the stub, title, description and ticket types on paper.
- **Do** make a list row a single link to its item, with a paper-light hover and a vermilion focus outline on the row.
- **Do** close every page that shows demo data with the demo note.
- **Do** put list controls (search, selects, date presets, pagination) directly on the navy ground above or below the tickets, never inside a paper panel.

### Don't:
- **Don't** use paper as a page background or a generic card colour; it belongs inside the ticket.
- **Don't** fall back to the centred white card with a logo and a blue button.
- **Don't** shadow anything except a page's single ticket (account or event); day tickets stay flat.
- **Don't** use pill corners outside segmented choices and tags (language switch, date presets, category chips).
- **Don't** put an uppercase label or a category above a heading as a tag; labels name the field or control beneath them, categories are chips or a stub field.
- **Don't** use glyph arrows; directional marks are authored SVG chevrons.
- **Don't** introduce a second typeface.
- **Don't** put a second filled button on a ticket; a secondary action is a quiet link-button.
- **Don't** use white outside the QR well.
