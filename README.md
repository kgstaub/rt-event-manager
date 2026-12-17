# RT Event Manager

[![Version](https://img.shields.io/badge/version-2.5.10-blue?style=flat-square)](CHANGELOG.md)
[![Tests · WordPress 7.x](https://img.shields.io/badge/WordPress%207.x-Tests%20Passing-brightgreen?style=flat-square&logo=wordpress&logoColor=white&labelColor=21759B)](#requirements)
[![Tests · WooCommerce 11.x](https://img.shields.io/badge/WooCommerce%2011.x-Tests%20Passing-brightgreen?style=flat-square&logo=woocommerce&logoColor=white&labelColor=7F54B3)](#requirements)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue?style=flat-square)](https://www.gnu.org/licenses/gpl-2.0.html)

Round Table International event management for **WordPress + WooCommerce**.

RT Event Manager turns a WooCommerce store into a complete event platform: it sells
attendee tickets, gives every member a purpose-built account portal (dashboard,
profile, tours, event calendar, order history, visa letters and a merch shop),
handles pretours & day tours, ticket transfers and refund requests, issues
**Apple Wallet** and **Google Wallet** passes with live push updates, prints
attendee badges, generates PDF receipts/invoices and letters of invitation, and
ships a **staff QR check-in web app** with event-staff management. Members can
open support requests through a **FreeScout helpdesk** tab, and numbered
**challenge coins** can be sold one number at a time. Event **parking** is sold
with a printable windscreen permit that staff verify in the check-in app. It also bundles a *Sign in with .WORLD*
SSO module for Round Table's identity providers.

- **Version:** 2.5.10
- **Requires:** WordPress 5.0+, PHP 7.4+, WooCommerce 5.0+
- **Tested up to:** WordPress 7.x, WooCommerce 11.x
- **License:** GPL-2.0-or-later
- **Author:** Kenneth Staub, RT Switzerland

> Built for the RTI Half-Year Meeting (RTI HYM 2027) but written generically for
> any Round Table event.

---

## Table of contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Quick start](#quick-start)
- [Ticket products](#ticket-products)
- [The member account portal](#the-member-account-portal)
- [Tours: pretours & day tours](#tours-pretours--day-tours)
- [Transfers & refunds](#transfers--refunds)
- [Wallet passes (Apple & Google)](#wallet-passes-apple--google)
- [Staff check-in](#staff-check-in)
- [Parking permits](#parking-permits)
- [Group Import](#group-import)
- [Helpdesk](#helpdesk)
- [Visa letters of invitation](#visa-letters-of-invitation)
- [Badges](#badges)
- [Receipts & invoices](#receipts--invoices)
- [Sign in with .WORLD (SSO)](#sign-in-with-world-sso)
- [Admin pages](#admin-pages)
- [Shortcodes](#shortcodes)
- [Database tables](#database-tables)
- [REST API](#rest-api)
- [Privacy & security](#privacy--security)
- [Versioning](#versioning)
- [Development](#development)
- [Changelog](#changelog)

---

## Features

- **Attendee ticketing** on top of WooCommerce products — event tickets, Future
  member (minor) tickets, pretours and day tours, each with per-holder details
  (name, phone, dietary needs, family/club, `.WORLD` ID, date of birth for minors).
- **Member account portal** — a shortcode-driven replacement for the WooCommerce
  *My Account* page: dashboard, profile, event tickets, tours, event calendar,
  order history with PDF receipts, travel & visa, a merch shop and a helpdesk.
- **Holographic dashboard ticket** — a physical-style ticket with a perforated
  QR stub, mascot and Add-to-Wallet buttons, finished with a subtle red foil
  hologram (micro-printed event name + motto) that catches the light on hover
  and scroll. A "Disable motion effects" toggle and `prefers-reduced-motion`
  are both honoured.
- **Pretours & day tours** — add-on tickets linked to a main attendee; one
  pretour per person, day tours may stack unless their time slots overlap.
- **Ticket transfers** — offer a ticket to someone else by email; they accept
  or decline, organisers can withdraw a pending offer.
- **Refunds & cancellations** — customer-initiated cancellation with an admin
  confirm/decline workflow (the actual payment refund is processed in the order).
- **Apple Wallet & Google Wallet passes** — add-to-wallet links, with a server
  push/PATCH pipeline so a pass updates on the device when a ticket's status or
  tours change.
- **Staff QR check-in web app** — a mobile-friendly shortcode page that scans a
  ticket's QR (a signed check-in token) and marks attendance.
- **Visa letters of invitation** — generate a German letter of invitation PDF
  per applicant from a configurable template and host details.
- **Attendee badges** — configurable badge template + generator (name, club,
  QR), suitable for on-site printing.
- **PDF receipts / invoices** — per-order and combined PDFs with a configurable
  full-page letterhead background.
- **Event Staff** — assign a staff ticket with a custom role label to any member;
  staff get navy tickets and wallet passes, per-event staff check-in and tour
  duties (Guide). Admins can *log in as a member* from the check-in app's
  *Find Guest* search and switch back safely.
- **Associations & delegates** — a member's association is derived from their
  `.WORLD` club subdomain (overridable when not SSO-derived). Members can request
  delegate status, which is approved in *RT Event → Delegates* (hosting-family
  eligibility, at most two delegates per association). Members can request
  delegate status only once their association is filled in; admins signed in to
  .WORLD (Group Import) can look up a requester's association from the pending
  list (*Find association on .WORLD* → *Use this association*).
- **Find delegates on .WORLD** (*RT Event → Delegates*) — with the Group
  Import's .WORLD sign-in, reads the national board of every association in the
  hosting family and looks for its National President and National I.R.O. among
  all valid (and checked-in) event tickets. People are matched by .WORLD member
  ID, shared email, or name; name-only matches are left unticked. Nothing
  changes until an admin confirms the ticked people, and the usual delegate
  rules apply. Board titles it did not recognise are listed, and can be mapped
  with the `rt_event_manager_delegate_scan_role` filter.
- **Helpdesk (FreeScout)** — a *Get help* portal tab where members open
  topic-tagged support tickets and continue them in a chat-style view, with file
  attachments both ways and an unread-reply badge.
- **Numbered challenge coins** — a product flagged as a coin sells each number
  once; the buyer picks a free number, it is reserved in the cart for 60 minutes,
  claimed on order and released if the order is cancelled, failed or refunded.
  The number is printed on the receipt.
- **Parking permits** — sell parking spots (stock = capacity) to event ticket
  holders, one spot per account with a licence plate. Members see their permit
  as a ticket in a *Parking* tab and print a windscreen permit with its own
  parking-only QR code; staff spot-check permits by scanning them in the
  check-in app.
- **Delegate day tours** — flag a day tour *Delegates only* to reserve it for
  confirmed delegates; it can be booked only from the *Day Tours* tab of the
  event account.
- **Group Import** — import a board from .WORLD (admin signs in to the .WORLD
  API) or a group from Excel/CSV, pick individuals, and give each an account
  and a coupon-paid event ticket on a Completed order. They sign in with
  .WORLD and find their ticket.
- **Hide from main shop** — a product flag that keeps an item out of the main
  WooCommerce shop and search; it stays in the member-portal Shop and via its
  direct link.
- **Privacy-policy consent** — explicit consent on registration and checkout,
  recorded per member and per order, with an admin "require re-consent" trigger.
- **Sign in with .WORLD** — bundled OAuth SSO for Round Table's world identity
  providers (TABLER, 41ER, CIRCLER, AGORACLUB, TANGENTCLUB).
- **Partial (day-only) admissions** — mark a ticket product as a *main event
  admission* and give it a date window (Start/End) to sell day-only passes (e.g.
  "Friday only") alongside the full pass. Each person may hold only one admission
  (full **or** partial — enforced across the order and the account), partial
  tickets restrict their day tours (and forbid pretours) to the valid window, and
  check-in is blocked outside it. Partial tickets show in emerald green with their
  own date; all four card colours (full / partial / staff / Future member) are
  configurable in admin.
- **Ticket-type chooser** — when more than one admission type is on offer, the
  cart "Add another attendee" button and the account "Add a ticket" modal let the
  buyer pick full vs day-only instead of adding a fixed product.
- **Public event calendar** — the `[rt_event_manager_calendar]` shortcode shows
  every listed pretour, day tour and agenda item on any page, no login required.
- **YOOtheme Pro dynamic content** — events are exposed as a Builder source
  ("RT Events") so List/Grid elements can bind to them.
- **SBB timetable widget** — the `[rt_sbb_timetable]` shortcode embeds the
  official SBB connection search (with affiliate tracking) on a page.

---

## Requirements

| Component     | Minimum   | Tested up to |
|---------------|-----------|--------------|
| WordPress     | 5.0+      | 7.x          |
| PHP           | 7.4+      | 8.3          |
| WooCommerce   | 5.0+      | 11.x         |
| PHP extensions| `gd`/`imagick`, `openssl`, `zip` | — |

Composer dependencies (already vendored in `vendor/`):

- [`endroid/qr-code`](https://github.com/endroid/qr-code) — QR codes for tickets and badges
- [`dompdf/dompdf`](https://github.com/dompdf/dompdf) — PDF generation (receipts, visa letters, badges)
- [`phpoffice/phpspreadsheet`](https://github.com/PHPOffice/PhpSpreadsheet) — spreadsheet exports

---

## Installation

1. Ensure **WooCommerce** is installed and active.
2. Copy the plugin folder to `wp-content/plugins/rt-event-manager/`.
3. If the `vendor/` directory is not present, install dependencies:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. Activate **RT Event Manager** in *Plugins*. On activation it creates its
   custom database tables and default options.

---

## Quick start

1. **Create the account page.** Add a page containing the shortcode
   `[rt_event_manager_account]` and set it as *WooCommerce → Settings →
   Advanced → My account page*. Logged-out visitors get login/registration
   (including *Sign in with .WORLD*); logged-in members get the portal.
2. **Mark your ticket products.** Edit a WooCommerce product and flag it as a
   ticket (see [Ticket products](#ticket-products)); set its kind (event,
   Future member, pretour, day tour).
3. **Configure the event.** Under *RT Event → Settings* set the event dates,
   the ticket edit cutoff, the short event name, logos, the merch category, the
   privacy-policy URL and the invoice/receipt background.
4. **(Optional) Wallets & check-in.** Configure *Apple Wallet* / *Google Wallet*
   with your certificates, and publish a page with `[rt_event_manager_checkin]`
   for door staff.

---

## Ticket products

Tickets are ordinary WooCommerce products flagged with the ticket meta
(`_rti_is_ticket = yes`) and a **kind**:

| Kind      | Meaning                                                        |
|-----------|---------------------------------------------------------------|
| `event`   | A full event ticket for an adult attendee.                    |
| `minor`   | A Future Tabler / Circler ticket (child; requires a guardian and date of birth). |
| `pretour` | A pretour add-on, linked to a main attendee (one per person). |
| `daytour` | A day-tour add-on; may stack unless time slots overlap.       |

When a ticket product is purchased, the buyer enters holder details at checkout
(the buyer's own ticket prefills name and billing phone). Each purchased ticket
becomes a row in the tickets table and appears in the holder's account portal.
Editing holder details is allowed until a configurable **cutoff**.

### Main event admissions (full & partial)

An `event` product can be flagged **Main event admission** (`_rti_main_admission`)
and given a **Start/End** window. This makes it a mutually-exclusive admission:

- **One per person** — a person may hold only one admission (full **or** partial),
  enforced across the order and the buyer's account (matched by `.WORLD` ID or
  holder name). Buying admissions for other named attendees is still allowed.
- **Full vs partial** — an admission is "partial" when another dated, published
  admission product is valid on a day it is not (e.g. a Friday-only pass next to
  the full weekend); the widest pass is always "full". Undated admission
  products are ignored, and a window ending before 06:00 does not count the next
  day. A partial admission is shown in emerald green with its own date.
- **Partial restrictions** — a partial admission cannot include a **pretour**, and
  a **day tour** can be added only when its whole Start–End falls inside the
  admission's window. Main-desk check-in is refused outside the valid day(s).

A ticket bought for another person (holder name ≠ the buyer) is treated as a
co-traveller: it keeps its own details and does not inherit the buyer's `.WORLD`
ID, and it appears under *Travelling with me* rather than *My Ticket*.

---

## The member account portal

Rendered by `[rt_event_manager_account]`, the portal replaces the default
*My Account* screen while transparently passing through WooCommerce endpoints
(order-pay, lost-password, view-order, etc.). Tabs:

- **Dashboard** — a physical-style ticket (QR stub, mascot, wallet buttons,
  holographic foil) plus at-a-glance status and quick links.
- **My Profile** — read-only `.WORLD` identity/club fields plus editable local
  fields (emergency contacts, function/role) with save-on-exit.
- **Event Tickets** — the member's own ticket and companions ("travelling with
  me"), inline-editable within the cutoff, plus "add more tickets".
- **Tours** — pretours and day tours, with add flows and per-slot conflict checks.
- **Event Calendar** — the official agenda plus the member's own tours.
- **Order History** — orders with downloadable per-order and combined PDF receipts.
- **Travel & Visa** — request a letter of invitation.
- **Parking** — (the permit also appears on the *Dashboard*) before purchase,
  booking forms for the parking products on sale;
  afterwards the member's permit as a ticket card (QR, plate editable until
  30 minutes before validity, *Print permit*). Shown to event ticket holders when parking is on sale.
- **Shop** — merch/regalia (non-ticket products) in the configured category,
  including products hidden from the main shop.
- **Get help** — FreeScout support tickets with chat view and attachments
  (shown when the helpdesk is enabled under *RT Event → Helpdesk*).

Incomplete profile/ticket/emergency information surfaces as notification badges
on the navigation.

---

## Tours: pretours & day tours

- A **pretour** is one-per-person and attaches to an event or Future-member ticket.
- **Day tours** may stack, but the plugin blocks adding one whose time slot
  overlaps a day tour the attendee already holds (booked or in the cart), with a
  clear "already booked for this time slot" message. This is enforced on every
  route — the portal, product page, cart re-check (including two overlapping
  tours in the cart) and checkout. Cancelled, refunded and dead-order tours do
  not hold a slot. Overlap needs the tour product's Start/End times; tours
  without them can't be checked for overlap.
- Companions/minors may only join the same tour as their guardian.
- **Delegate day tours** — tick **Delegates only** on a day-tour product to
  reserve it for confirmed delegates (a ticket flagged *Delegate*, or the
  account holder's own ticket when the account is a *Delegate*). Eligible
  members see a **"You are eligible for the Delegate's Tour"** card under the
  *Day Tours* title with a **Book** button listing only their delegates. It is
  hidden from the shop, search and the generic "Add a day tour" dialog, its
  product page has no add-to-cart button, and the cart and checkout refuse it
  for non-delegates. The product needs a price (0.00 is fine) to be offered.

---

## Transfers & refunds

- **Transfers** — a holder can offer a confirmed, unlocked ticket to another
  person by email. The invitee accepts (needs a valid account/ticket) or
  declines; organisers can withdraw a pending offer from *RT Event → Transfers*.
- **Refunds** — customers can request cancellation of a confirmed ticket; the
  request appears under *RT Event → Refunds & Cancellations* for an admin to
  confirm or decline (with a note). The actual payment refund is processed in
  the WooCommerce order.

---

## Wallet passes (Apple & Google)

- **Apple Wallet** — configure the Pass Type ID certificate (stored encrypted),
  team ID, branding and venue under *RT Event → Apple Wallet*. Passes are signed
  server-side; a PassKit web service handles device registration and pushes an
  update when a ticket changes.
- **Google Wallet** — configure the Issuer ID and a service-account JSON key
  (stored encrypted) under *RT Event → Google Wallet*. Save links are generated
  and objects are PATCHed server-side to reflect changes.

Branding (organisation, event name, venue, colours, dates) is shared between the
two wallet pages.

---

## Staff check-in

Publish a page with `[rt_event_manager_checkin]` and give the URL to door staff.
The page scans a ticket's QR code — a signed check-in token — verifies it and
marks the ticket checked in. Check-in tokens are valid credentials; do not share
real attendees' QR codes.

---

## Parking permits

1. Create a **simple** product, tick **Parking permit** in its General tab, and
   set its stock to the number of spots (or leave stock off for unlimited).
2. Members with an event (or staff) ticket book parking from the *Parking* tab or
   the product page, entering the vehicle's **licence plate**. **One parking
   spot per account**: a member who already holds a permit (confirmed, unpaid or
   revoked) or has one in the cart cannot add another. Without an event ticket
   on the account or in the cart, checkout is refused.
3. Once bought, the *Parking* tab shows the permit as a ticket card with its QR
   code. When the order is paid it is *Confirmed* and **Print permit** produces
   a PDF: an A5-landscape windscreen permit (cut from an A4 sheet) with
   the plate, validity dates, holder as initials and .WORLD ID (WordPress user
   ID if none, e.g. "KS - kenneth.staub") with family and country below it (e.g. "RT Switzerland"),
   permit number and a QR code.
4. Members can change the plate until **30 minutes before the permit becomes
   valid** (00:00 on the event start date, in the event timezone); the order
   line is updated too, and the member should reprint the permit. Admins can
   change plates at any time on the Parking Permits page.

Permits are valid for the **whole event** (*Settings → Event start/end date*).
The QR encodes a signed, **parking-only** token (`RTIPARK|…`) that is separate
from the event-ticket QR, so neither works in place of the other.

**Checking permits.** In the check-in app, choose the **Parking** session (or
scan a permit from any session). The result shows *valid* / *not valid* with the
reason, and the plate to compare against the vehicle, with holder and dates.
Checks are random spot checks — nothing is recorded. Manual entry looks up a
licence plate or a permit number. Permit numbers are random six-digit numbers
(e.g. P-482913), not sequential. The **Parking attendant** staff
role can do this and nothing else; managers and registration managers can too.
A member's **Find Guest** profile also lists their valid parking permits.

**Admin.** *RT Event → Parking Permits* opens on all **valid** permits (status
links switch to awaiting payment, revoked, cancelled/refunded or all) and shows
capacity per product. Permits are searchable by plate, name, order # or
permit #, and list the holder's family and country, with plate editing, the
permit PDF and **Revoke / Reactivate**. To refund parking, refund the order — the
permit follows the order's status.

---

## Group Import

*RT Event → Group Import* creates accounts and event tickets for a whole group
at once — typically an international board — with a coupon-paid order for each,
so the tickets appear on invoices.

1. **Choose a source.**
   - *From .WORLD:* sign in with your own .WORLD account (family, username,
     password, 2FA code if enabled; Production or Demo). Choose a family, then
     its international board or a child level (e.g. a national association), or
     enter a level ID. Optionally include board assistants and — for a
     national level — the **area presidents** (each area's President, taken
     from that area's board). Your password is
     sent only to .WORLD; the access token is stored encrypted for 2 hours.
   - *From Excel / CSV:* upload a sheet with **First name, Last name, Email**
     and optionally **.WORLD ID, Family, Club, Association, Function, Phone,
     Country** (Association is needed to make someone a delegate). A
     template can be downloaded from the page.
2. **Preview.** Tick the people to import. Fill in any missing emails (.WORLD
   only returns emails members share). Tick **Delegate** for anyone who should
   be a delegate (off by default; the usual delegate rules apply — the preview
   shows each person's association, which delegates need). People who already
   hold an event ticket can be ticked to update only their profile and
   delegate status; they don't get a second order.
3. **Import.** Choose the event ticket product and a coupon that covers the
   full price (e.g. 100% off). Each ticked person gets an account (existing
   ones are reused, matched by .WORLD ID then email), a **Completed** order
   with the coupon applied, and their event ticket. No emails are sent.

Existing accounts are matched by **email** — every email .WORLD returns is
checked against account emails, billing emails and usernames (.WORLD sign-in
uses the member's .world address as the username). New accounts get that
.world address as their username. If only an account with the same name exists,
the preview offers to use it. When an imported member signs in with .WORLD they
are matched to that account (by .WORLD ID, email, then username) and see their
ticket as usual.

**Merge duplicates** (a tab on the same page) merges any account into another
— orders, tickets, parking permits, delegate status and club move over and the
duplicate is deleted — and lists likely duplicates from earlier imports. If the
kept account already has a ticket, the duplicate's Group Import ticket is
refunded.
Its **Duplicate tickets** list catches every Group Import ticket for a person
who already holds another active event ticket (same holder name or .WORLD ID),
on any account or order — e.g. their own ticket bought by a club mate — with
**Refund Group Import ticket** (keeps both accounts) and, where the accounts
differ, **Merge account**.

**Coupon invoices** (another tab) lists every active ticket issued under a
coupon — holder, club, product, order and the amount the coupon covered — and
generates one PDF invoice for it (bill-to, reference, due date, payment
details; numbered GI-YYYY-NNN, on the receipt letterhead). Generating the
invoice disables the coupon (unpublished, usage capped), stores a snapshot for
re-downloading and notes the invoice number on each order.

To correct an issued invoice, **Cancel & refund** a person in the list (Group
Import or fully coupon-paid orders only; paid orders are refunded in the order
itself). The ticket is refunded, its place released and no email is sent; the
list then shows the person struck through and warns that the invoice no longer
matches. **Void and issue a corrected invoice** creates a new number for the
current tickets, prefilled with the old bill-to, reference and notes, and noting
which invoice it replaces. The old PDF stays downloadable, marked VOID.

**International boards** (imported from a family's international level, or from
Excel with a Club ending in "Board") get club **RTI Board** (41I / LCI / ACI /
TCI Board for the other families) and keep their **home association**, e.g.
*RT Switzerland*. The club is locked: .WORLD sign-in, checkout and the member's
profile keep "RTI Board" instead of their home club, while the association
still follows their home club. Admins can still change the club on the user's
wp-admin profile. As delegates, international board members do not count toward
(and are not limited by) their national association's two delegate places.

---

## Helpdesk

Under *RT Event → Helpdesk* enable the *Get help* tab and set the FreeScout URL,
API key (stored encrypted) and mailbox. Members submit requests with a topic
(general, tours, HYM, payment & refunds, travel support); each becomes a
FreeScout conversation with the member's name, function, club, orders and
tickets attached, tagged by topic. Attachments (images, PDF, Word, Excel — up
to 5 files, 10 MB each) are proxied server-side, and every read or reply is
checked to belong to the signed-in member.

---

## Visa letters of invitation

Under *RT Event → Visa Settings* configure the host details, two signatories,
an optional full-page A4 letterhead background and a German letter template with
placeholders (`{applicant_name}`, `{event_start}`, `{arrival}`, …). Letters are
generated per applicant as PDFs and listed under *RT Event → Visa Letters*.
The member-portal *Travel & Visa* information panel, its external links, the PDF
contact-row labels and the letter date format are also editable there, so a host
in another country can replace the Switzerland-specific defaults. Every letter
carries a QR linking to a public verification page.
Applicant PII is stored encrypted, and a ticket's visa letters are permanently
deleted when the ticket is cancelled or refunded.

---

## Badges

*RT Event → Badge Template* configures the on-site badge layout; the badge
generator renders per-attendee badges (name, club, QR) for printing.

---

## Receipts & invoices

Members download PDF receipts from *Order History* (per order or a combined PDF
of all their orders). The full-page A4 background (letterhead) drawn behind the
receipt/invoice PDFs is set under *RT Event → Settings*
(`rt_event_manager_receipt_bg_img`).

---

## Sign in with .WORLD (SSO)

A bundled OAuth client lets members sign in / auto-provision with Round Table's
identity providers (TABLER.WORLD, 41ER.WORLD, CIRCLER.WORLD, AGORACLUB.WORLD,
TANGENTCLUB.WORLD). Configure client IDs/secrets under *.WORLD SSO* and place
the buttons with the SSO shortcodes. Client secrets are entered in wp-admin and
stored encrypted.

---

## Admin pages

The plugin's admin menus are grouped in their own section directly under
**Dashboard**:

| Page                         | Slug                            |
|------------------------------|---------------------------------|
| RT Event → All Tickets       | `rt-event-manager`              |
| Refunds & Cancellations      | `rt-event-manager-refunds`      |
| Transfers                    | `rt-event-manager-transfers`    |
| Delegates                    | `rt-event-manager-delegates`    |
| Event Agenda                 | `rt-event-manager-agenda`       |
| Settings                     | `rt-event-manager-settings`     |
| Badge Template               | `rt-event-badge-template`       |
| Event Staff                  | `rt-event-manager-staff`        |
| Parking Permits              | `rt-event-manager-parking`      |
| Group Import                 | `rt-event-manager-group-import` |
| Helpdesk                     | `rt-event-manager-helpdesk`     |
| Visa Settings                | `rt-event-manager-visa-settings`|
| Visa Letters                 | `rt-event-manager-visa-letters` |
| Apple Wallet                 | `rt-event-manager-apple-wallet` |
| Google Wallet                | `rt-event-manager-google-wallet`|
| .WORLD SSO                   | `world-sso`                     |

**All Tickets** has two per-admin settings above the list:

- **Columns** — tick the columns to show and put them in order. The Excel
  export uses the same columns in the same order. *Date of Birth* and *Allergy
  details* are available but off by default; while *Allergy details* is off,
  the details are added to *Dietary*. *Email* is the account the ticket belongs
  to, else the buyer's billing email.
- **Counted tickets** — the statuses and products the summary boxes count
  (default: Valid and Draft, all products). It does not affect the list.

All self-posting admin pages use Post/Redirect/Get, so refreshing after a save
never re-submits the form.

**Settings → Ticket Appearance** also includes colour pickers for the dashboard
ticket cards — full admission, partial (day-only) admission, staff, and Future
member — each defaulting to the built-in red / emerald / navy / gold.

Billing country is never silently defaulted to the store's base country: it is
taken from the member's `.WORLD` profile when valid, otherwise left blank and
required at checkout.

---

## Shortcodes

| Shortcode                        | Purpose                                            |
|----------------------------------|----------------------------------------------------|
| `[rt_event_manager_account]`     | The member account portal (set as *My account*).   |
| `[rt_event_manager_calendar]`    | Public event calendar (all listed events; no login). Optional `title`. |
| `[rt_event_manager_checkin]`     | Staff QR check-in web app.                          |
| `[rt_sbb_timetable]`             | Embed the SBB timetable/connection search (see below). |
| `[world_sso_login]`              | *Sign in with .WORLD* buttons.                      |
| `[world_sso_register]`           | *.WORLD* registration.                             |
| `[oauth_sso_login]`              | Generic OAuth SSO login buttons.                    |

### `[rt_sbb_timetable]`

Embeds the official SBB (Swiss Federal Railways) connection search. Give it a
**dedicated page** — the SBB bundle ships a broad CSS reset, and assets load only
on pages that contain the shortcode.

| Attribute   | Default   | Notes                                                         |
|-------------|-----------|---------------------------------------------------------------|
| `from`      | *(empty)* | Prefill the From station, e.g. `from="Zürich HB"`.            |
| `to`        | *(empty)* | Prefill the To station.                                       |
| `date`      | *(empty)* | Prefill the date, Swiss format `DD.MM.YYYY` (e.g. `18.02.2027`). |
| `time`      | `13:30`   | Prefill the time, 24-hour `HH:MM`.                            |
| `lang`      | *(auto)*  | SBB language: `de` / `fr` / `it` / `en` (auto-detected from the page otherwise). |
| `title`     | *(empty)* | Optional heading above the widget.                            |
| `banner`    | `none`    | Product teaser: `none`, `swiss-travel-pass`, `saver-day-pass`, `railaway`. |
| `affiliate` | *(empty)* | SBB affiliate tracking code; also settable site-wide via the `rt_event_manager_sbb_affiliate_code` filter. |

Example:

```
[rt_sbb_timetable from="Zürich Flughafen" to="Winterthur" date="18.02.2027" time="16:00" affiliate="RTI2027"]
```

---

## Database tables

Created on activation (prefixed with your WordPress table prefix):

| Table                       | Contents                                         |
|-----------------------------|--------------------------------------------------|
| `rti_tickets`               | One row per purchased ticket (holder, kind, status, links). |
| `rti_visa_letters`          | Generated visa letters (encrypted applicant PII + PDF).      |
| `rti_pass_registrations`    | Apple Wallet device registrations for push updates.         |
| `rti_checkin_sessions`, `rti_checkins` | Staff check-in sessions and per-ticket check-in records. |
| `rti_coin_claims`           | Reserved and claimed challenge-coin numbers.     |
| `rti_parking_permits`       | Parking permits (plate, status, QR key).         |
| `oauth_sso_clients`         | Configured `.WORLD` SSO providers.               |
| `mto_attributes`, `mto_attribute_options`, `mto_combination_items` | Make-to-order / configurable ticket attributes. |

---

## REST API

The Apple Wallet **PassKit web service** exposes the standard endpoints under a
`/v1/...` namespace for device registration, pass fetch and logging:

```
GET/POST/DELETE  /v1/devices/{deviceId}/registrations/{passTypeId}[/{serial}]
GET              /v1/passes/{passTypeId}/{serial}
POST             /v1/log
```

These are consumed by Apple Wallet on the device; you do not call them directly.

---

## Privacy & security

- **PII minimisation** — visa-letter applicant data is encrypted at rest and a
  ticket's letters are hard-deleted on cancellation/refund.
- **Certificates & secrets** — Apple/Google wallet certificates, SSO client
  secrets, the FreeScout API key and the wallet password are stored **encrypted**; upload them in
  wp-admin (never commit them).
- **Consent** — explicit privacy-policy acceptance is recorded on registration
  and checkout; an admin re-consent trigger invalidates stored acceptances.
- **Check-in tokens** — the ticket QR encodes a signed check-in token; treat it
  as a credential and do not publish real attendees' QR codes. Parking permits
  use a separate signed token with a per-permit random key.

---

## Versioning

The plugin follows `MAJOR.MINOR.PATCH`, with one project-specific convention:
the **patch number is the cumulative count of individual changes made since the
last minor bump** (not a sequential counter). For example, six discrete changes
after 2.1.0 ships as 2.1.6. Keep the plugin header `Version:`, the
`RT_EVENT_MANAGER_VERSION` constant and the `CHANGELOG.md` heading in sync.

---

## Development

- **Structure** — bootstrap in `rt-event-manager.php`; feature classes in
  `includes/`; front-end assets in `assets/` (`css/account.css`,
  `js/account.js`).
- **Autoload** — Composer autoloader from `vendor/`; feature classes are
  `require_once`'d from the bootstrap.
- **Linting** — `php -l` each changed PHP file and `node --check` for JS before
  committing.
- **Do not remove** the `.WORLD` SSO module (`class-world-sso.php`,
  `class-admin-settings.php`, `class-oauth-client.php`, `class-user-handler.php`).

---

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for the full history and
[RELEASE_NOTES.md](RELEASE_NOTES.md) for the latest highlights. The current
release is **2.5.10**.

---

## License

GPL-2.0-or-later. See <https://www.gnu.org/licenses/gpl-2.0.html>.
