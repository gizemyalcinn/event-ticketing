---
name: koçan
description: Event ticketing where every account screen is a ticket, a navy stub you keep and a paper body you fill in.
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
---

# Design System: koçan

## Overview

**Creative North Star: "The Ticket Stub and Perforated Edge"**

The product is a box office, so its screens are tickets. A deep harbour-navy shell carries the header and the page ground; on it sits a ticket with a navy stub you keep and a cream paper body you fill in, joined by a line of punched holes and bitten at the two ends of the tear line. Paper exists only inside the ticket. Everything a ticket prints for you (form number, date, later seat and row) is set as a serial: condensed, tabular, vermilion.

The system is built on Bootstrap 5.3, customised through Sass variables before import, so stock components carry the palette and the work of the world goes into a few signature parts rather than a parallel component library. One family, Archivo variable, does all the talking: narrow widths (72 to 80%) for headings, wordmark and serials, normal width for body and inputs, 90% for small caps field labels. Density is calm and operational: one task per ticket, generous padding, a single full-width action.

The world was chosen as the refusal of the category default, the centred white card with a logo and a blue button.

**Key Characteristics:**
- Two-material world: navy shell and stub, cream paper only inside the ticket.
- Perforation and notched corners at the tear line; stacked vertically on phones with the tear line running across.
- Serial numbers in condensed tabular vermilion on the stub.
- Uppercase letter-spaced field labels, like the printed fields of a ticket.
- One family (Archivo), varied by width, not by a second face.

## Colors

A cold night-navy ground with warm paper and one hot vermilion, the colours of a printed ticket under house lights.

### Primary
- **Box-Office Vermilion** (vermilion): the brand red. Focus outlines, text selection, input caret, perforation accents. Not used for text on paper or button fills (contrast).
- **Vermilion Ink** (vermilion-ink): the primary action fill with white text, and links on paper. Darkens to **Vermilion Ink Deep** (vermilion-ink-deep) on hover.
- **Vermilion Lift** (vermilion-lift): vermilion on navy. Serial numbers, the wordmark dot, the filled check stamp on a selected choice tile.

### Secondary
- **Harbour Navy** (harbour): the shell. Header, ticket stub, selected choice tiles, checked checkboxes, input focus border.

### Neutral
- **Harbour Deep** (harbour-deep): page ground, one step deeper than the stub so the stub separates from it; also the colour of the punched holes and the browser theme colour.
- **Ticket Paper** (paper): ticket body only; also primary text on navy.
- **Paper Light** (paper-light): input wells and unselected choice tiles on the paper body.
- **Ink** (ink): text on paper.
- **Ink Soft** (ink-soft): secondary text and help text on paper.
- **Rule** (rule): borders on paper; held at 3:1 or better against both paper tones.
- **Stub Muted** (stub-muted): secondary text and field labels on navy.
- **Danger** (danger) and **Success** (success): Bootstrap validation states.

### Named Rules
**The Paper Is the Ticket Rule.** Paper (#f4f1ea) appears only inside a ticket body. The page ground, header and stub are navy. A paper page background dissolves the ticket.

**The Three Vermilions Rule.** Pick vermilion by surface: vermilion-ink for fills and links on paper, vermilion-lift for anything printed on navy, plain vermilion only for outlines, selection and caret. Each exists for contrast; don't swap them.

## Typography

**Display Font:** Archivo Variable (with system-ui, -apple-system, Segoe UI, sans-serif)
**Body Font:** Archivo Variable, same stack
**Label/Mono Font:** none distinct; labels and serials are Archivo at narrower widths

**Character:** A single grotesque stretched and squeezed like ticket print: compressed and heavy where a ticket shouts (title, serial), plain and wide where you read and type.

### Hierarchy
- **Display** (800, clamp(2.25rem, 5vw, 3.25rem), 0.95, width 72%, uppercase, balanced wrap): the stub title, one per ticket.
- **Wordmark** (800, 1.75rem, 1, width 75%): the header name, followed by a vermilion-lift full stop.
- **Serial** (700, 1.5rem, 1.1, width 80%, tabular figures): form number and date on the stub; 1.125rem on phones.
- **Body** (400, 1rem, 1.5): everything read or typed. Stub lead capped at 28ch.
- **Label** (700, 0.75rem, 0.1em, width 90%, uppercase): form field labels on the paper body.
- **Label Small** (700, 0.6875rem, 0.12em, width 90%, uppercase): field names on the stub (FORM NO., DATE) and control-group names (demo accounts).

### Named Rules
**The Width Not Family Rule.** Hierarchy comes from Archivo's width axis and weight. Don't add a second typeface.

**The Field Label Rule.** Uppercase spaced labels name a value or a control directly beneath them, as on a printed ticket. They never sit above a heading as a decorative tag.

## Layout

Bootstrap container and grid. The page is a full-height column: header, then main with the content vertically centred on md and up (py 1.5rem phone, 3rem desktop). The ticket is capped at 58rem and centred.

The ticket is a two-column grid, stub 36% and body the rest. Below the md breakpoint (768px) it stacks: stub on top, body below, the tear line running horizontally; stub padding drops to 1.75rem 1.5rem 1.5rem and body to 1.75rem 1.5rem, the stub lead is hidden to keep the form near the top, and demo buttons become a three-across row. Below sm (576px) the choice tiles stack to one column.

Spacing rhythm on the ticket: 2.5rem outer padding, 1.5rem between stub blocks, 0.75rem between tiles and demo buttons, 0.375rem from label to field.

## Elevation & Depth

Flat surfaces with one lifted object. The page, header and controls carry no shadow; the ticket alone floats above the navy ground on a two-layer drop shadow applied to a wrapper (so the ticket's notch mask doesn't clip its own shadow). Depth between stub and ground comes from tone (harbour on harbour-deep), not shadow.

### Shadow Vocabulary
- **Ticket lift** (`filter: drop-shadow(0 18px 32px rgba(0,0,0,.35)) drop-shadow(0 2px 4px rgba(0,0,0,.25))`): the ticket only.
- **Input focus** (`box-shadow: 0 0 0 .2rem rgba(22,50,79,.25)`): a soft harbour halo with the border turning harbour.

### Named Rules
**The One Ticket Floats Rule.** Only the ticket casts a shadow. Everything inside it and around it is flat.

## Shapes

Softly rounded rectangles at three sizes: 0.375rem for buttons and inputs, 0.5rem for choice tiles, 1rem for the ticket's outer corners. Pills (999px) only for the language switch. The ticket's silhouette is the signature: a 14px half-circle bite cut from top and bottom where the tear line meets the edge (quarter-circle bites at the four inner corners when stacked), and a perforation of 6px punched holes every 14px in the ground colour along the tear line. A dashed hairline (rgba paper .3) separates the stub's serial strip from the content above it. The check stamp on a choice tile is a 1.25rem ring.

## Components

### Buttons
- **Shape:** gently rounded (0.375rem), weight 600.
- **Primary:** vermilion-ink fill, white text, 0.75rem vertical padding, 1.0625rem, full width on the ticket body. One per ticket.
- **Hover / Focus:** Bootstrap's shade on hover (vermilion-ink-deep); focus is a 2px vermilion outline at 2px offset, no box-shadow ring.
- **Demo (on the stub):** transparent with a paper border at 40% opacity, paper text, label left and a smaller 80% opacity action right; fills paper with harbour text on hover. Shown only in demo mode. On phones: centred label only, three across.

### Choice tiles
- **Style:** two account-type choices styled like ticket classes: paper-light well, rule border, 0.5rem corners, bold title over a soft hint, a ring stamp top right.
- **State:** hover turns the border harbour; selected fills harbour with paper text, stub-muted hint and a vermilion-lift filled stamp with a check; focus shows the vermilion outline; invalid turns the border danger. Colour transitions 0.15s ease-out, off under reduced motion.

### Inputs / Fields
- **Style:** paper-light well, rule border, 0.375rem corners, 0.625rem 0.75rem padding, ink text, vermilion caret; uppercase field label above.
- **Focus:** border turns harbour with a soft harbour halo.
- **Error:** Bootstrap invalid state in danger, with the message linked by aria-describedby.

### Navigation
- **Header:** harbour bar, 1rem block padding, hairline paper border at 12% below. Wordmark left; signed-in name (stub-muted, hidden on xs) and sign-out, then the language switch, right.
- **Language switch:** a pill outline of paper at 35% holding TR and EN; the active one is a paper pill with harbour text (aria-pressed), the other stub-muted, paper on hover.

### Ticket (signature)
The container for every account-like task. A navy stub holds the display title, optional lead and links, any stub controls, and a serial strip at the bottom (form number and today's date in Istanbul time, each under a small field label). A perforation separates it from the paper body, which holds the form. Each screen has its own form number.

## Do's and Don'ts

### Do:
- **Do** put every account-like or transactional task on a ticket: navy stub for identity and context, paper body for the work.
- **Do** set printed values (form numbers, dates, seats, prices on stubs) as serials: condensed, tabular figures, vermilion-lift on navy.
- **Do** choose the vermilion by surface: vermilion-ink on paper, vermilion-lift on navy.
- **Do** vary type by Archivo's width axis: narrow for titles and serials, normal for reading and typing.
- **Do** keep one full-width vermilion-ink primary action per ticket.

### Don't:
- **Don't** use paper as a page background or a generic card colour; it belongs inside the ticket.
- **Don't** fall back to the centred white card with a logo and a blue button.
- **Don't** shadow anything except the ticket.
- **Don't** put an uppercase label above a heading as a tag; labels name the field or control beneath them.
- **Don't** introduce a second typeface.
