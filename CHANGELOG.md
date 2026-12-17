# Changelog

All notable changes to RT Event Manager. Versioning follows semantic
versioning (MAJOR.MINOR.PATCH).

## [2.5.10] — 2026-12-17

### Fixed
- **One slow national board no longer stops the .WORLD delegate scan.** A board
  that does not answer is tried again after the others, up to three times, then
  listed under *Boards that could not be read*, where the unread ones can be
  tried again on their own.
- **The ticket's holographic foil no longer shows a vertical line** where its
  light band repeated. The band also loops without a jump. The visa
  verification page used the same band and is fixed too.

### Added
- An interrupted scan can be continued after reloading the page, and shows what
  it has found so far.
- **Warning when delegates cannot see a delegates-only day tour.** The
  Delegates page and the tour's edit screen say why, for example when the tour
  has no price (enter 0 if it is free).

## [2.5.9] — 2026-12-17

### Fixed
- **The .WORLD delegate scan stopped with "The hosting family was not found on
  .WORLD".** The family is now identified by the family number on its .WORLD
  level instead of only by its path. If it still cannot be found, the message
  lists the families .WORLD returned.

## [2.5.8] — 2026-12-17

### Added
- **Choose the columns of All Tickets and its Excel export.** A *Columns* panel
  shows, hides and orders them; each admin has their own setting and the export
  follows it. New columns: *Order Date* and *Email*.
- **Choose which tickets are counted** in the All Tickets summary boxes, by
  status and product (*Counted tickets*). Day tour and Staff tickets now have
  their own type box.
- **Find delegates on .WORLD.** RT Event → Delegates can read every national
  board of the hosting family, find the National Presidents and National I.R.O.s
  among the valid event tickets, and set the confirmed ones as delegates.

### Changed
- The Excel export uses the same column names and default order as the list.
  *Date of Birth* and *Allergy details* are off until ticked under *Columns*.
- Exported phone numbers keep their leading +, IDs their leading zeros, and
  dates are real Excel dates.

### Fixed
- Names with accented capitals (e.g. "JÖRG") were not recognised as the same
  person when looking for duplicate tickets.

## [2.5.7] — 2026-11-16

### Added
- **Correct an issued coupon invoice.** Group Import → Coupon invoices now has
  **Cancel & refund** per person (Group Import or fully coupon-paid orders; no
  email sent) and **Void and issue a corrected invoice**, which gives the
  current tickets a new invoice number referring to the replaced one. Voided
  invoices stay downloadable with a VOID banner; the coupon stays disabled.

## [2.5.6] — 2026-11-16

### Fixed
- **Some Group Import duplicates were not listed** (e.g. Manuel Bolliger with
  tickets on two orders). The likely-duplicates list only paired same-name
  *accounts* where the imported one had never signed in, so it missed the
  person's own ticket bought on someone else's order, imported accounts that
  have since signed in, and both tickets on one account. *Merge duplicates* now
  starts with **Duplicate tickets**: every live Group Import event ticket whose
  holder name (ignoring case / accents) or .WORLD ID matches another live event
  ticket, with **Refund Group Import ticket** (no emails; the refunded ticket
  is hidden from the account) and, when they are different accounts, **Merge
  account**.
- **.WORLD sign-in created a second account for members imported before
  2.5.2** (e.g. Yannick Schoon: imported as `yannick.schoon` with the .world
  address as email; signing in used that address as username). Sign-in now
  also matches the .world address against account **emails and billing
  emails**, and *Likely duplicates* pairs an imported account with the account
  whose username is its email.

### Changed
- **Delegate requests need an association.** The *Request Delegate status*
  button (profile) and the attendee ticket's *Request delegate status* are
  disabled until an association is filled in, with a hint; the request
  endpoints refuse it too. Pending requests without one show "Missing" in red
  on the Delegates page.

### Added
- **Find a requester's association on .WORLD** (*Delegates → Pending
  requests*): with a .WORLD sign-in from the Group Import page, *Find
  association on .WORLD* searches the member directory by name and lists the
  matches (club, level path, derived association; a tick when the .WORLD ID
  matches the account). *Use this association* saves it to the member and their
  own event ticket.

## [2.5.5] — 2026-11-16

### Fixed
- **Full weekend tickets still shown green (partial admission).** The 2.5.4
  check compared the ticket with the event start / end settings, which can
  include days no ticket covers (e.g. arrival). An admission is now **partial
  only when another dated "Main event admission" product is valid on a day it
  is not** — a Friday-only pass is partial, the widest pass never is. Undated
  admission products and the event settings no longer matter, and a window
  ending before 06:00 does not count the next day.

## [2.5.4] — 2026-11-16

### Added
- **Coupon invoices** (*Group Import → Coupon invoices*): pick a coupon to see
  every active ticket issued under it (holder, club, product, order, amount
  covered) and generate one **PDF invoice** for the coupon — bill-to,
  reference / PO, due date and payment details (remembered), numbered
  `GI-YYYY-NNN`, on the shared receipt letterhead. Generating the invoice
  **disables the coupon** (set to draft, usage capped) so no further tickets
  can be issued with it; the invoice is stored as a snapshot for re-download
  and its number is noted on each order. Refunded / cancelled tickets
  (including merged duplicates) are not invoiced.

### Fixed
- **Full weekend tickets shown in the partial-admission colour (green).** A
  full pass counted as partial whenever any other published "Main event
  admission" product had a wider or undated window. With the event start / end
  set, an admission is now **full when it covers every event day** and partial
  only when it misses one; other admission products no longer matter. Without
  event dates the previous comparison still applies.

## [2.5.3] — 2026-11-16

### Fixed
- **Find Guest showed merged duplicates twice.** Refunded, cancelled and
  invalid tickets (such as a merged duplicate's refunded Group Import ticket)
  no longer appear in name, email or phone searches; they are still found by
  order or ticket number.
- **Merged accounts showed the refunded duplicate ticket.** The Group Import
  ticket refunded by *Merge duplicates* is now hidden from the kept account:
  the guest profile's account tickets, the member's cancelled-tickets view and
  the Refunds tab. Its order is flagged `_rti_merge_refunded`; merges done in
  2.5.2 are flagged once on update.

## [2.5.2] — 2026-11-16

### Fixed
- **Group Import created second accounts for people who already had one.**
  .WORLD sign-in uses the member's **club-level** account ID and their
  **.world address as the username** (e.g. first.last@34-ch.roundtable.world),
  often with a personal email; the board import read the **family-level** ID
  and compared emails only, so it missed existing accounts. Now:
  - The import matches by **email first** — every email .WORLD returns, checked
    against account emails, billing emails **and usernames** — then by a
    spreadsheet .WORLD ID. The family-level API ID is kept separately
    (`world_member_id`) and no longer stored as `world_id`.
  - New accounts get the member's **.world address as username**, like .WORLD
    sign-in, so both land on the same account.
  - .WORLD sign-in now also matches an existing account by **username**.
  - If no email matches but an account with the **same name** exists, the
    preview offers "Use existing account" (ticked by default).
  - One-time clean-up: for imported accounts that never signed in, the wrong
    ID is moved to `world_member_id` and cleared from their tickets.

### Added
- **Merge accounts** (*Group Import → Merge duplicates*): merge any account into
  another (by ID, email or username), plus a list of likely duplicates left by
  earlier imports (same name, never signed in with .WORLD). Orders, tickets,
  parking permits, coin claims, delegate status and the RTI Board club move to
  the kept account; the duplicate is deleted. If the kept account already holds
  a ticket, the duplicate's **Group Import ticket is refunded** (zero refund,
  place restocked, ticket marked refunded). No emails are sent.

## [2.5.1] — 2026-11-16

### Fixed
- **RTI Board delegates no longer take a national association's place.**
  International board members (club "RTI Board" etc., from the Group Import)
  keep their home association, but as delegates they no longer count toward
  that association's limit of two delegates, and the limit does not block
  making them a delegate.

## [2.5.0] — 2026-11-16

### Added
- **Group Import** (*RT Event → Group Import*). Import a group — e.g. an
  international board — and give each person an account and a full event
  ticket paid by a coupon, so a proper order exists for invoicing.
  - **From .WORLD:** an admin signs in to the .WORLD API
    (api.roundtable.world, documented at developer.roundtable.world) with their
    own .WORLD credentials (2FA supported, Production or Demo), picks a family
    and a level — the international board by default, or e.g. a national
    association — and loads its board (optionally with board assistants and,
    for a national level, the **President of each area** below it, who sit on
    their area's board rather than the national board).
    Names come from each member's profile; email and phone only where the
    member shares them. The password is never stored; the API token is kept
    encrypted for 2 hours per admin.
  - **From Excel / CSV:** upload an .xlsx/.xls/.csv (downloadable template) with
    First name, Last name, Email and optional .WORLD ID, Family, Club,
    Association, Function, Phone, Country.
  - **Preview:** every person with a checkbox to pick individuals, editable
    email (fill in any .WORLD didn't share), and the account match — new,
    existing, or already holding a ticket — and the association each person
    will have (needed for delegate status), plus a per-person
    **Delegate** checkbox (off by default). Ticked people are made delegates
    with the usual rules (hosting family, two per association); if a rule
    blocks it they are still imported and the result says why. Unticked never
    removes an existing delegate status. People who already hold a ticket can
    be ticked too (off by default): only their profile gaps and delegate
    status are updated — no second order.
  - **Association for delegates:** .WORLD rows get their association code from
    the board data, the national level being loaded (also for its area
    presidents), or the member search, so imported members can be made
    delegates before they ever sign in.
  - **International boards:** members imported from an international (family)
    level get club **RTI Board** (41I / LCI / ACI / TCI Board for the other
    families) and keep their **home association** (e.g. RT Switzerland),
    derived from their own club. The club is **locked**: .WORLD sign-in,
    checkout and the member's own profile no longer replace it with their home
    club (admins can still edit it in wp-admin); the association keeps syncing
    from their home club. Re-running the import also corrects the club and
    association on their existing ticket. In Excel, a Club ending in "Board"
    (e.g. "RTI Board") is locked the same way.
  - **Import:** for each ticked person an account is found (by .WORLD ID, else
    email) or created, profile gaps are filled (never overwritten), and a
    **Completed** order is created for the chosen event ticket with the chosen
    coupon applied (the coupon must cover the full price), plus the ticket
    row owned by the member. **No emails are sent.** A results table links
    each account and order; orders are tagged with the import batch.
  - A loading indicator (spinner + message) shows while .WORLD is queried,
    the spreadsheet is read or the import runs, and the buttons are disabled
    so nothing is submitted twice.

### Changed
- **.WORLD sign-in matches by .WORLD ID first, then email.** Members created by
  the Group Import — or whose .WORLD email differs from the one on their
  account — now land in their existing account and see their ticket, instead of
  getting a new account.

## [2.4.0] — 2026-11-12

### Added
- **Parking permits.** Sell event parking through WooCommerce: tick **Parking
  permit** (`_rti_is_parking`) on a simple product and use its stock as the
  number of spots. Permits are valid for the whole event (Settings → event
  start/end dates).
  - **One parking spot per account** — enforced on the product page, when adding
    to the cart, in the cart and at checkout. A confirmed, unpaid or revoked
    permit counts; a cancelled or refunded one does not. Retrying payment for
    the same unpaid order is not blocked.
  - **Licence plate** — required when adding to the cart, shown on the order and
    emails, and editable by the member until **30 minutes before the permit
    becomes valid** (00:00 on the event start date, event timezone); the tab
    shows the deadline. Admins can still change it afterwards.
  - **Event ticket holders only** — parking can be bought only by members with
    an event or staff ticket, or together with an event ticket in the same
    order; re-checked in the cart and at checkout.
  - **New *Parking* tab** in the member portal (after Day Tours). Before
    purchase it shows a booking form per parking product with spots left; once
    bought it shows the **permit as a ticket card** (plate, dates, holder,
    permit number, status and QR code) with **Print permit**, inline plate
    editing, and *Pay now* while the order is unpaid. The **Dashboard** also
    shows the permit under *Your tickets*, in the same table style as the
    tours (Parking = plate, Date = validity, Status), with *Print permit*
    and *Manage parking* below. Can be
    hidden under *Settings → Account tabs*. Parking products no longer appear
    in the Shop tab.
  - **Printable windscreen permit (PDF)** — an A5-landscape permit on an A4 sheet
    with a large "P", the event, the licence plate, validity dates, the holder
    as **initials and .WORLD ID** (or the WordPress user ID when the account has
    no .WORLD ID), e.g. "KS - kenneth.staub" — no name, since the permit is
    visible from outside the car — with their family (RT, C41, LC, AC, TC — from
    their event ticket) and country on the line below, e.g. "RT Switzerland",
    permit number and a QR code. The QR is a signed **parking-only token**
    (`RTIPARK|…`), separate from the event-ticket QR, so neither can be used in
    place of the other. Unpaid or cancelled permits print without a QR.
  - **Check-in app: parking verification** — a new **Parking** session; scanning
    a permit (from any session) shows valid/not valid with the reason, the plate
    to compare against the vehicle, holder and dates. Checks are random spot
    checks by staff — nothing is recorded. Manual lookup by licence plate in the
    Parking session, which also accepts a permit number.
  - **Random permit numbers** — each permit gets a random six-digit number
    (e.g. P-482913) instead of a sequential one, so numbers don't reveal how many
    permits were sold and can't be guessed. Searchable on the admin page.
  - **Find Guest shows parking** — a member's profile (in the portal's *Find
    Guest* and the check-in app's profile view) lists their valid parking
    permits with plate, product, permit number and dates.
  - **New staff role "Parking attendant"** with only the new *checkin_parking*
    capability; managers and registration managers also get it.
  - **Admin page *RT Event → Parking Permits*** — opens on all **valid**
    permits, with status links (Valid / Awaiting payment / Revoked / Cancelled &
    refunded / All) and counts. Shows capacity per parking product and a
    searchable permit list (plate, name, order #, permit #) with the holder's
    family and country, plate editing, permit PDF download and **Revoke /
    Reactivate** (a revoked permit stays revoked regardless of later order
    status changes).
  - Permit status follows the order: paid → confirmed, pending/on-hold →
    awaiting payment, cancelled/failed → cancelled, refunded → refunded.
- **Delegate day tours.** Tick **Delegates only** (`_rti_delegates_only`) on a
  day-tour product to reserve it for confirmed delegates.
  - **Booked from the event account only** — eligible members see a prominent
    **"You are eligible for the Delegate's Tour"** card under the *Day Tours*
    title, with the tour, date/time and price and a **Book the Delegate's
    Tour** button that opens a dialog listing only their delegates. Once booked
    (or in the cart) the card says so. The tour is not offered in the generic
    "Add a day tour" dialog. It is hidden
    from the shop, search and the cart's "Add a day tour", and its product page
    shows a notice instead of an add-to-cart button. Product-page, link and
    Store API add-to-cart are refused.
  - **Confirmed delegates** — a ticket qualifies when it is flagged *Delegate*
    on its own, or when it is the account holder's own event ticket and the
    account's status is *Delegate* (approved under *RT Event → Delegates*).
    Future member tickets never qualify.
  - **Delegate badge on the Dashboard** — a gold *Delegate* label on the
    greeting line for approved delegates (or a member whose own ticket is
    flagged delegate). It and the existing *Event Staff* label now sit
    right-aligned on that line.
  - Re-checked when adding, in the cart and at checkout: a delegate tour
    attached to a non-delegate is refused.
  - Booked delegate tours are listed with the member's other day tours, and
    the usual day-tour rules (no overlapping time slots, partial admissions)
    still apply. Delegates whose booked day tours overlap the delegate tour are
    shown but cannot be selected, with the clashing tour named. Like any
    product, the tour needs a price (CHF 0.00 is fine) to be purchasable —
    without one it is not offered.
- New table `rti_parking_permits`, created automatically on load. Permits for
  parking orders placed before the tables existed are recreated automatically
  (per member when they open the Parking tab, and across recent orders the
  first time the admin Parking page opens).

### Fixed
- **Day-tour overlap checks made consistent.** A refunded or dead-order (invalid)
  day tour no longer blocks booking another tour in the same time slot at the
  cart and checkout (the portal already ignored them, so a re-booking it
  allowed could then be refused). The cart re-check now also catches two
  overlapping day tours for the same person **within the cart**, not only
  against tours already booked.

## [2.3.10] — 2026-11-03

### Fixed
- **SBB widget dropdown/overlay styling.** The station autocomplete (and other SBB
  overlays) rendered with no background because the SBB design-system theme class
  was missing, so its colour tokens resolved to invalid values. The widget wrapper
  now carries `sbb-light` and the shortcode adds it to the document element, so the
  autocomplete and datepicker render with their proper white panel and elevation.
- **SBB timetable widget "Search" 404.** The widget builds its search URL from
  `<html lang>` (`sbb.ch/<lang>`), but WordPress emits a full locale like `en-US`,
  so it hit `sbb.ch/en-US` → SBB's "not found" page. The `[rt_sbb_timetable]`
  shortcode now normalises the page language to a supported SBB code (de/fr/it/en)
  when the widget is present, with an optional `lang` attribute override.

- **SBB affiliate tracking now applied to Search.** The widget bundles its Search
  URL with `at_type=affiliate-tracking-type-placeholder`; the shortcode now
  substitutes the real code (from the `affiliate` attribute or the
  `rt_event_manager_sbb_affiliate_code` filter) as the results tab opens, without
  editing the vendored bundle.

### Added
- **`date` attribute for `[rt_sbb_timetable]`** — prefill the travel date in Swiss
  `DD.MM.YYYY` format (e.g. `date="18.02.2027"`; `D.M.YYYY` is accepted and
  padded). Applied to the SBB date field once its components are ready.

## [2.3.9] — 2026-11-03

### Changed
- **Stricter tour rules for partial admissions.** A partial (day-only) admission
  can no longer include **any pretour**. A **day tour** can be added only when its
  whole start–end time (from the day-tour product's Start/End) falls **inside** the
  admission's validity window — not merely on the same day. Enforced everywhere
  tours are added: add-to-cart, the cart re-check, checkout assignment, and the
  member account "add tour" action. Full admissions are unaffected.

## [2.3.8] — 2026-11-03

### Added
- **Admin-configurable ticket colours.** WooCommerce → Settings → RT Event Manager
  → Ticket Appearance now has colour pickers for the full-admission, partial
  (day-only), staff and Future-member ticket cards. Defaults match the built-in
  red / emerald / navy / gold.

### Fixed
- **Full vs partial admission detection.** A full pass is now kept red and only a
  genuinely shorter admission is emerald. "Partial" is determined by comparing
  against the widest admission on offer (a ticket is partial when another
  admission product covers all its days and more), rather than against the
  configured event span — which could include pre-event days and mislabel a full
  pass as partial. Tour and check-in gating now apply to partial admissions only,
  so a full-pass holder can still add pre-event tours.

## [2.3.7] — 2026-11-03

### Added
- **Ticket-type chooser when adding an attendee.** Both the account "Add a
  ticket" modal and the cart "Add another attendee" button now let the buyer pick
  the admission type (e.g. full event vs day-only) when more than one is offered,
  rather than adding a fixed product; partial types show their valid window in the
  label. Falls back to all event tickets when none are flagged as admissions.
- **Partial admissions are shown in emerald green** on the member ticket, with
  the ticket's own valid day(s) as its date (instead of the full event range).

### Fixed
- **Admission exclusivity false positive.** Buying a ticket for a co-traveller
  (e.g. via the shop) was wrongly blocked as "already has a main event ticket".
  Identity is now matched on the data entered for each ticket (name and/or
  .WORLD ID) rather than injecting the buyer's .WORLD ID by slot position.
- **Co-traveller tickets no longer treated as the buyer's own.** A ticket bought
  for another person (holder name ≠ the buyer) is no longer stamped with the
  buyer's .WORLD ID / family / club at checkout, and no longer appears as the
  account owner's "My Ticket". "My Ticket" is resolved by holder name, so a
  co-traveller — even a legacy row carrying the buyer's .WORLD ID — stays under
  "Travelling with me".

## [2.3.6] — 2026-11-03

### Fixed
- **Billing country no longer silently defaults to Switzerland (or other wrong
  countries).** Two causes: (1) the `.WORLD` SSO sync wrote `billing_country`
  from `address.country` on every login without validation, so an empty value
  wiped the saved country and an invalid one was stored as-is; (2) WooCommerce
  then substituted the store base country (`CH`) for the blank at checkout.
  Now the SSO sync only stores a country when `.WORLD` provides a valid ISO-2
  code (uppercased; empty/invalid values are skipped, never wiping a good
  value), and the checkout prefills the member's saved country when valid, else
  leaves it **blank and required** so an explicit choice is made instead of
  defaulting to the store base country. Applies to billing and shipping.

## [2.3.5] — 2026-11-03

### Added
- **Partial main-event admission tickets.** A product can be flagged **Main event
  admission** (`_rti_main_admission`); its **Starts/Ends** range sets which whole
  day(s) it is valid for, so a ticket can cover only part of the event (e.g.
  "Friday only"). Leaving the range on the whole event (or blank) means
  unrestricted, as before.
  - **One admission per person** — enforced across the order and the buyer's
    account (by .WORLD ID, else holder name). A full admission and a partial
    (day-only) admission cannot be held by the same person. Buying admissions for
    other named attendees is still allowed.
  - **Day tours & pretours are gated to the window** — a tour whose day falls
    outside a partial ticket's valid day(s) can't be added, at checkout, in the
    cart re-check, and from the member account "add tour" action.
  - **Check-in is gated to the window** — a partial ticket scanned at the main
    desk on a day it does not cover is refused ("valid only for Fri 13 Feb — not
    today"); the staff lookup shows each ticket's validity window.

## [2.3.4] — 2026-11-01

### Added
- **SBB timetable widget shortcode** `[rt_sbb_timetable]`. Embeds the official
  SBB "SMAPI" timetable/connection search (web components bundled under
  `assets/sbb/`) so members can look up public-transport connections from a
  page. Attributes: `from`/`to` (prefill stations), `time` (default 13:30),
  `title` (optional heading), `banner` (`none`, `swiss-travel-pass`,
  `saver-day-pass` or `railaway`) and `affiliate` (SBB affiliate tracking code,
  also settable via the `rt_event_manager_sbb_affiliate_code` filter). The
  widget's ES module is enqueued with `wp_enqueue_script_module()` (WP 6.5+,
  with a `type="module"` fallback for older WP), and its assets load only on
  pages that use the shortcode — the widget ships a broad CSS reset, so give it
  a dedicated page.

## [2.3.3] — 2026-11-01

### Added
- **YOOtheme Pro dynamic content source for events.** Pretours, day tours and
  the official agenda are now available as a Builder dynamic content source
  ("RT Events", group *RT Event Manager*), so List/Grid elements can loop over
  events and bind fields (title, category, date & time, start/end date/time,
  ISO timestamps, location, URL), with an optional category filter. Registered
  via a YOOtheme module under `yootheme/modules/events/`, loaded only when
  YOOtheme Pro is the active theme. The calendar and this source share one event
  feed (`RT_Event_Manager_Account::get_events_feed()`) so they stay in sync.

## [2.3.2] — 2026-10-11

### Added
- **Public event calendar shortcode** `[rt_event_manager_calendar]`. Reuses the
  member *My Calendar* grid but shows every listed pretour, day tour and
  official agenda item — no login or purchased ticket required, and no attendee
  filter (it is not personalised). Optional `title` attribute (default
  "Event Calendar"; pass `title=""` to omit the heading). Assets load
  automatically on any page containing the shortcode.

## [2.3.1] — 2026-10-04

### Changed
- **Visa module copy moved to Visa Settings.** The member-portal *Travel and
  Visa* information panel (intro / EU-EFTA notice, Swiss customs notice, EES &
  ETIAS notice) and its external links (entry requirements, customs, EES, ETIAS)
  are now admin-editable instead of hard-coded. Each link has an editable label
  and URL; leaving a URL blank hides that button, so a host in another country
  can replace the Switzerland-specific defaults.
- **Letter formatting is configurable.** The PDF contact-row labels (previously
  hard-coded `Telefon` / `E-Mail`) and the letter date format (previously
  `d.m.Y`) are now Visa Settings fields. Switzerland/RTI defaults still ship out
  of the box and apply until the settings are saved once.

## [2.3.0] — 2026-09-05

### Added
- **Helpdesk integration (FreeScout)** — a new **Get help** tab in the member
  portal lets members open support tickets, see their previous requests and their
  status, and continue each ticket in a chat-style view with staff replies.
  - Requests are submitted with a **topic** (General question / Pre- or day tours
    / HYM / Payment & refunds / Travel support) and pushed to FreeScout as a
    conversation; the member's name, function, club, orders and tickets are
    attached, and the ticket is tagged by topic (FreeScout Tags module).
  - The chat view supports **file attachments** (images, PDF, Word, Excel — up to
    5 files, 10 MB each) both ways; attachment downloads are proxied server-side
    and every read/reply is checked to belong to the signed-in member.
  - New admin page **RT Event → Helpdesk**: enable the tab and set the FreeScout
    URL, API key (stored encrypted) and mailbox (picked from a live list).

## [2.2.11] — 2026-09-05

### Added
- **Reactivate cancelled tickets (Admins only)**: administrators can now restore
  a cancelled, refunded or invalid ticket to *valid* directly from two places:
  the **Tickets** metabox on the WooCommerce order-edit screen (a *Reactivate*
  button next to the status badge), and the **Refunds & Cancellations** page
  (previously limited to declined-refund rows). This covers tickets from a
  WooCommerce order as well as orderless tickets from accepted transfers, which
  now appear on the Refunds & Cancellations page labelled *Transfer (no order)*.
  Reactivation also restores any pretours / day tours cancelled alongside the
  ticket. Non-administrators no longer see the reactivate action.

## [2.2.10] — 2026-09-05

### Fixed
- **Staff & transferred tickets cancelling themselves**: orderless tickets (event
  staff assignments and recoded transfer tickets, stored under `order_id = 0`)
  were silently flagged **invalid** by the status recalculation — it tried to load
  a WooCommerce order 0, got nothing, and treated the ticket as belonging to a
  dead order. The account stayed marked as staff but the ticket disappeared, and
  the same fault made accepted transfers land as an invalid ticket for the
  recipient. Both recalc paths now skip `order_id = 0`, and a one-time repair
  restores any order-0 tickets already wrongly invalidated.

## [2.2.9] — 2026-08-28

### Added
- **Reactivate a declined-refund ticket**: the backend *Refunds & Cancellations*
  page now shows a **Reactivate ticket** action on declined refunds, restoring the
  ticket (and any tours cancelled with it) to confirmed and clearing the refund
  record.

### Changed
- **Order Tickets metabox** redesigned as **stacked cards** (label: value per
  field) for readability instead of a 16-column table; new rows added via *Add
  Ticket* use the same layout.

### Fixed
- **Cancelling a ticket with a pending transfer**: the **Cancel** action is now
  hidden (and blocked server-side) while a transfer offer is pending — withdraw
  the transfer first. Prevents a confusing failed transfer.

## [2.2.8] — 2026-08-28

### Fixed
- **Invalid tickets showing in the member portal**: a ticket whose order is dead
  (cancelled / failed / trashed / deleted / unpaid) is now hidden from the
  dashboard and ticket lists, alongside cancelled/refunded. (Still visible via the
  "show cancelled" toggle / refunds view.)

## [2.2.7] — 2026-08-28

### Fixed
- **Orphaned refund request after an order is deleted**: deleting/trashing an
  order now also **clears** the tickets' refund request (not just marks them
  invalid), so it no longer lingers in the customer's Refunds tab while being
  absent from the backend. The front-end Refunds tab also **hides** any refund
  whose order no longer exists (handles already-orphaned records without a data
  migration).

## [2.2.6] — 2026-08-28

### Fixed
- **White-screen when the QR library is missing/outdated**: `generate_qr_code()`
  now checks for the Endroid `Builder` class and catches `\Throwable` (a
  class-not-found is an `Error`, not an `Exception`, so the old catch missed it).
  A stale `vendor/` now just skips the QR image instead of killing the page.

### Changed
- **Staff ticket names**: assignment resolves the full name from WP first+last,
  then billing first+last (for SSO accounts with empty WP name fields), then the
  display name. A one-time migration upgrades existing staff tickets still on the
  auto-generated first name to the full name (custom names are preserved).
- **Critical error on the dashboard for accounts whose email is a billing address
  on many orders**: reverted the 2.2.4/2.2.5 email-based order match — it pulled in
  tickets from orders billed to that address (for other people) and could crash the
  dashboard render. `get_tickets_for_user()` is back to matching by `owner_user_id`
  plus the account's own orders (now bounded to 300 for safety). Early-bird /
  guest-order surfacing will return via a safer mechanism.

## [2.2.5] — 2026-08-28

### Fixed
- **Blank dashboard for accounts whose email is on many orders** (e.g. the
  convenor): the 2.2.4 email order-match used `limit => -1`, pulling thousands of
  order IDs and exhausting memory in `get_tickets_for_user()` before the dashboard
  rendered. The email lookup is now **bounded (limit 100)** and wrapped fail-safe,
  so it can never break the portal while still surfacing early / guest tickets.

## [2.2.4] — 2026-08-28

Post-release fixes (no schema changes).

### Fixed
- **Early-bird / guest-checkout tickets not shown in the account portal**:
  `get_tickets_for_user()` now also matches the account's orders by **email**, so
  tickets from orders whose `customer_id`/`owner_user_id` were never linked still
  appear.
- **Staff ticket showed only the first name**: assignment now defaults the holder
  to the member's **full name** (first + last), falling back to the display name.
  (Existing staff tickets refresh when re-assigned.)
- **"Log in as member" missing on some profiles**: the target now falls back to
  the **order customer** when a ticket has no `owner_user_id` (legacy rows), and
  an admin-only note explains any remaining reason it is unavailable.
- **"Return to your account" always went to wp-admin**: switching back now returns
  to the **page the support session started from** (e.g. Find Guest), falling back
  to the Users list (wp-admins) or the account portal (managers).

## [2.2.0] — 2026-08-28

Event Staff & per-event check-in. Adds a `staff_role` column to the tickets
table and two new tables (`rti_checkin_sessions`, `rti_checkins`); the schema
migrates automatically (DB version 2.4.0 → 2.5.0).

### Added
- **Event Staff module** (*RT Event → Event Staff*): assign a staff ticket to any
  member account (by email / username / user ID) with one of four roles —
  **Manager** (full access), **Registration manager** (main-event check-in +
  attendee profiles), **Event operator** (pre/day-tour check-in, open/close
  events, participant profiles) and **Regular staff** (no access). One staff
  ticket per account; re-assigning updates the role; Revoke removes it. Staff
  tickets appear on the member's dashboard as a `STAFF` ticket with a QR.
- **Per-event check-in** in the staff PWA:
  - A **session selector** — the always-on **main registration desk** plus one
    session per **tour product + date**.
  - **Main desk**: registration managers (and managers) scan attendee tickets and
    check them into the event (existing behaviour, now role-gated).
  - **Tour sessions**: event operators (and managers) **open** a tour, scan
    attendees as they **board**, and **close** it — closing **confirms
    attendance** and records every unscanned holder as **not-attended**.
  - Access to each session, and to open/close, is gated by the staff role.
- **Tour duties for staff**: assign a pre/day tour to a staff ticket as **Guide**
  or **Supervisor** (RT Event → Event Staff). The duty shows on the staff
  member's dashboard tour list; duty rows are excluded from a tour's attendee
  count and are not marked absent when a session closes. A staff member cannot
  be assigned two tours whose times overlap.
- **Staff-styled tickets & wallet passes**: staff tickets are **navy blue** with a
  **dark-blue** holographic foil on the dashboard, and their Apple Wallet and
  Google Wallet passes are generated in navy (role shown in place of the club).
- **Custom role label**: an optional display name overrides the standard role
  name on the staff ticket and wallet pass (the access level still follows the
  chosen role).
- **"Event Staff" badge** (staff navy) next to the dashboard greeting for staff.
- The **My Calendar** menu is shown to staff too (a later release adds their
  work / shift assignments), and the **Pretour / Day Tours** menus appear for a
  staff member assigned that tour as guide / supervisor.
- A **Check-in** tab under an **Event Management** heading in the account
  navigation embeds the scanning app inside the portal (the menu stays visible) —
  shown only to event operators and above (users with a check-in capability),
  never to regular staff or attendees.
- **Find Guest** (Event Management): search attendees by name, email, phone,
  order or ticket number and view a read-only profile — details, dietary,
  emergency contacts, guardian, everyone they are guardian for, and the status of
  every ticket (pending / confirmed / checked-in). The purchasing (main) account
  is shown as a link to its profile. Managers and registration managers see all
  attendees; a **pure event guide only sees guests booked on the tour(s) they are
  assigned to**.
- **Future member (minor) styling**: cream/secondary card with primary-red
  labels, dark-brown values and a dark-gold holographic foil, applied to the
  dashboard ticket and the Apple / Google Wallet passes.
- **Visa-letter verification (QR)**: each generated letter of invitation carries
  a QR code (and printed link + reference) that opens a no-login page confirming
  a letter with that reference **was issued**, showing the applicant name,
  reference, issue date and a **"View the stored letter (PDF)"** button (the
  exact stored copy) to compare with the presented document. Links are
  **HMAC-signed tokens** (`?rtem_visa=<token>`) so references can't be enumerated;
  the page **states it does not certify the physical document is unaltered**.
  Admin *Visa Letters* gains a **Verify link** column. Public endpoints (the
  verify page and the stored-PDF view) are no-login, token-gated and `noindex`.
- **Log in as member (user switching)**: **WordPress administrators and the event
  Manager role** can switch into a member's account to reproduce/verify issues —
  from the front-end **Find Guest** profile (a "Log in as this member" button)
  and from the *Users* list row action — then switch back from a fixed return
  banner (and the admin bar; managers land back on the account portal). Nonce-
  protected; cannot switch into another administrator or manager; the return is
  proven server-side by a random token → the original user id (an impersonated
  member can never escalate). Fires `rt_event_manager_user_switched` /
  `rt_event_manager_user_switch_back` for auditing.

### Changed
- **Transfer accept now "recodes" the ticket**: accepting a transfer issues a
  brand-new ticket (order 0, new number → new check-in QR) for the recipient and
  marks the original as transferred (cancelled). Linked pre/day tours follow to
  the recoded ticket.
- **Transfer and refund/cancel are disabled** for staff tickets and staff tour
  duties (they are organiser-assigned) — hidden in the member portal and
  rejected server-side.
- Check-in page access is now governed by staff roles (shop managers / admins
  keep full access).

### Fixed
- The **Save button now reliably appears** when editing a ticket row (the
  edit/save toggle no longer gets stuck hidden by the `[hidden]` attribute vs.
  the button's CSS display rule).

## [2.1.8] — 2026-08-22

Admin-usability, checkout and dashboard fixes. Backward compatible — no data
migrations. (Patch number reflects the count of individual changes since 2.1.0.)

### Added
- **Own-ticket phone prefill at checkout**: the buyer's own event ticket now
  prefills its phone number from their billing phone.
- **Holographic dashboard ticket**: a diagonally-cascading micro-print of the
  event name ("ROUND TABLE INTERNATIONAL HALF YEAR MEETING 2027 HOSTED BY ROUND
  TABLE SWITZERLAND") and the motto ("ADOPT. ADAPT. IMPROVE.") covers the whole
  ticket as a dark foil; a red highlight band drifts across it on its own and
  follows the mouse, so the foil catches the light as you move over it. The
  ticket also tilts gently inward toward the pointer like a pressed weight. The
  mascot, QR code and Add-to-Wallet buttons stay crisp above the foil, and the
  QR stays scannable.
- **"Disable motion effects" toggle** beneath the ticket (theme checkbox,
  off by default, remembered per browser): turns off the tilt and hides the
  holographic foil for anyone who prefers a static ticket. `prefers-reduced-
  motion` is honoured automatically.

### Changed
- **Admin menu grouped into its own section**: RT Event and .WORLD SSO now sit
  together directly under Dashboard, set apart by a separator (like the gap
  before WooCommerce), with .WORLD SSO immediately beneath RT Event.
- **Invoice / receipt background image setting moved** from *Visa Settings* to
  *RT Event → Settings* (option unchanged: `rt_event_manager_receipt_bg_img`).

### Fixed
- **No more "resubmit this form?" prompt** when refreshing an admin page after a
  save: every self-posting plugin admin page (Settings, Event Agenda, Refunds,
  Transfers, Visa Settings, Apple Wallet, Google Wallet) now follows the
  Post/Redirect/Get pattern.
- **Ticket edit mode now returns to view mode on Save** instead of staying open
  until a manual refresh (the Save/edit buttons were kept visible by a CSS rule
  overriding the `[hidden]` attribute). Removed the green "saved" checkmark /
  text shown on field exit.
- **Clear error when a tour slot is already booked**: adding a pretour / day
  tour for a slot you already hold now shows a specific message instead of the
  generic "Request failed. Please try again." (the modal also surfaces the
  server's message on non-2xx responses).

## [2.1.0] — 2026-08-22

Large customer-portal, privacy and ticketing update. Backward compatible — no
data migrations or breaking changes.

### Added
- **Redesigned logged-out My Account page**: two-column layout — .WORLD SSO
  ("Login or Register with .WORLD") on the left with an auto-provisioning and
  profile-sync note; local login and a separate registration card on the right.
- **Physical-style event ticket on the dashboard**: brand-red ticket with a
  perforated QR stub, mascot, event date range, guardian line (Future members)
  and Add-to-Wallet buttons — mirroring the Apple Wallet pass, and turning into a
  portrait pass on small screens. New settings: short event name, ticket logo
  URL, mascot URL.
- **Navigation notification badges** on My Profile, Emergency Contact and Event
  Tickets when information is missing, using custom Font Awesome kit icons, a
  light-blue attention background and dark-blue label/icon; required-but-empty
  fields are outlined in red.
- **Privacy-policy re-consent flow**: per-member acceptance record, an admin
  "Require re-consent" trigger with a policy version and a "what changed"
  summary, and a blocking re-consent modal. Explicit "I have read the Privacy
  Policy" consent checkbox on registration and checkout (recorded on the order
  and the member profile).
- **Emergency Contact section**: two contacts (the second locked until the
  primary is complete), save-on-exit with inline confirmation, a re-consent-style
  prompt, and email validation.
- **Themed dropdowns** across the portal and modals: native selects (family,
  dietary, guardian, relationship, country, membership) are enhanced into
  on-brand dropdowns; long lists (country) get type-to-search; the allergy and
  function/role fields become themed autocompletes.
- **Travel & Visa**: request and download/view a letter of invitation from a
  modal; letter generation is blocked until the ticket is personalised;
  permanent-residents wording; and buttons linking to Swiss entry requirements,
  Swiss customs, and the EU EES & ETIAS systems.
- **"Purchase my event ticket"** button when the account has no event ticket,
  going straight to checkout.
- **Per-row edit mode** for Event Tickets: a pencil enters edit mode and a save
  icon commits; locked fields stay read-only.
- Optional A4 letterhead background for invoice/receipt PDFs.
- "Powered by RT Event Manager v.x" tag under the account navigation.

### Changed
- Backend top-level admin menu renamed to "RT Event".
- My Profile and Emergency Contact save on field exit with an inline green
  confirmation (no Save button); Country is a WooCommerce country select and
  first/last name + phone now populate the WooCommerce billing address.
- Ticket-save feedback moved from a page-foot status to inline per-field
  confirmation.
- Field text left-aligned throughout the portal.

### Fixed
- Profile data (country ISO code, first/last name, phone) now prefills the
  checkout billing address correctly.
- Non-personalised tickets can no longer generate a visa letter (client and
  server side).

### Notes
- Cookie-consent gating (WooCommerce Order Attribution + Brevo/WonderPush web
  push) is handled by a separate `rtihym-consent-gate.php` must-use plugin, not
  part of this plugin.

## [2.0.1] — 2026

### Added
- Allow editing the phone number on the account owner's own ticket.

### Fixed
- Customer calendar showed a spurious extra week when the last item ended on a
  Sunday.
- Production Apple Wallet passes not registering (malformed pass update URL —
  configuration fix).

## [2.0.0] — 2026

Initial 2.x release.

### Added
- Custom tabbed **My Account** member portal (Dashboard, Profile, Emergency
  Contact, Event Tickets, Pretours, Day Tours, Travel & Visa, Shop, Orders,
  Refunds, Calendar), replacing the default WooCommerce account output.
- **Apple Wallet & Google Wallet** event passes with a live update push service
  (APNs / Google PATCH) triggered on status, tour and holder changes.
- **Visa letter of invitation** generation (encrypted PII, hard-deleted on
  cancel/refund).
- Customer-facing **Refunds** tab and admin refund decisions with notes.
- Order receipt/invoice PDFs.
- Ticket transfers, co-traveller and Future-member (minor) tickets, check-in
  status reconciliation.
