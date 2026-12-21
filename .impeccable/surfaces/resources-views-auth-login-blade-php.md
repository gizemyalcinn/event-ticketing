---
version: 1
slug: "resources-views-auth-login-blade-php"
primary_target: "resources/views/auth/login.blade.php"
related_targets: ["resources/views/auth/register.blade.php"]
---

# Auth: sign in and register (resources/views/auth/login.blade.php)

Scope: sign-in, registration, sign-out. Mode: Operate. TR/EN.
Audience/job: an attendee or organizer signing in or creating an account; a reviewer trying demo accounts.
Task: sign in with email and password, or register choosing "buy tickets" (attendee) or "organize events" (organizer). Demo one-click sign-in shown only when demo mode is on.
States: validation errors per field, wrong credentials, signed-in redirect, demo mode off (no demo stub), long names and Turkish characters.
Constraints: Bootstrap 5 components, standard inputs and buttons, keyboard and screen-reader friendly, phone first.
Memorable moment: the perforated tear line between stub and form, and the serial number on the stub.

## Direction contract

THESIS: Every account screen is a ticket: a stub you keep and a body you fill in, torn along a perforation. Refuses the category default of a centred white card with a logo and a blue button.

OWN-WORLD: Harbour-navy shell (#16324F) carrying header and the stub; ticket-paper body (#F4F1EA) only inside the ticket; vermilion (#D94F30) for the primary action and serial numbers; ink (#1E1E1E) for text. Perforated tear line (punched circles), notched ticket corners, serial numbers in tabular digits, small caps labels like ticket fields (ROW, SEAT, NO.). One family, Archivo: condensed widths for headings and serials, normal width for body and inputs. Adaptations: page ground one step deeper (#0E2236) so the navy stub separates from it; button vermilion darkened to #C4421F and vermilion on navy lifted to #F0775A, both for contrast.

STORY: Visitor sees a ticket, understands "this is the door to buying tickets", signs in or registers in a few fields, lands back on the site signed in.

FIRST VIEWPORT: Navy page with the wordmark top-left and TR/EN switch top-right. Centre: one horizontal ticket (stacked vertically on phone). Left stub, navy: page title, a serial stamp (the screen's form number and today's date in Istanbul time), link to the other screen, demo sign-in buttons when demo mode is on. Perforation. Right body, paper: form fields and a full-width vermilion submit button.

FORM: Ticket stub and perforated edge, candidate 1 of 7 on the resonance list, chosen as the pick over the assigned roll; seed:df00e2d913e19c8d.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
