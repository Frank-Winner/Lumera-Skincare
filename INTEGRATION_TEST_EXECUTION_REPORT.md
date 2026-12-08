# Luméra Integration Test Execution Report

**Date:** 2026-12-08  
**Environment:** Local Windows/XAMPP; Apache 2.4.58; PHP 8.2.12; MySQL active; browser at `http://localhost/lumera-skincare/`.

## Result

Partial browser testing was completed, mostly read-only. No migration or source-code change was made during the test run. The database migration status showed the Phase 1–5 migrations and `20261208_001_admin_notifications_promotions` applied. No project-root database backup was found, and an external backup was not confirmed. The user authorized one test order using the existing cart and confirmed Paystack Test mode.

## Checks exercised

- Guest storefront navigation and homepage, Shop, product detail, About, and Contact pages.
- Public search dialog and live product suggestions, search results, a valid category/price/sort combination, no-match, one-character, and apostrophe/SQL-shaped queries.
- Separate customer session: profile/order history, cart, valid order details, and checkout payment selection. With authorization, one order using the existing cart was submitted and completed through Paystack’s built-in Test Success outcome. The order displayed Paid, the cart emptied, and no real-money payment was initiated.
- Separate admin session: dashboard and representative admin pages, Promotions and Marketing navigation, Notifications, valid order details, invalid admin order redirect, and grouped live search with keyboard selection.
- Representative unauthenticated admin requests were denied. The single authorized customer order was the only business-data mutation.
- After the test payment, admin inventory showed zero reservations and reduced physical stock; the values remained stable after reload. The admin dropdown showed the new-order, payment-received, and low-stock notifications. Read states were not changed.
- Dashboard paid revenue/order count and category unit totals reflected the new paid test order; the pre-existing unpaid order remained unpaid and outside paid revenue. The dashboard also produced a Chart.js canvas-in-use error.
- Admin search by the test payment reference returned the order without echoing the reference; searching by customer phone returned matching customer/order records. Other search groups and sensitive-field exclusions were not fully tested.

## Findings

1. **Customer order details:** A malformed order ID produced a PHP “headers already sent” warning and exposed a local filesystem path rather than redirecting cleanly.
2. **Admin dashboard:** JavaScript reported that the `salesChart` canvas was already in use.
3. **Admin JSON behavior:** Unauthenticated requests to the admin search and notification endpoints returned `302` HTML redirects, not JSON. Access was denied, but the JSON response-format expectation was not met.
4. **Public category filter:** The existing Body Lotion category has an empty slug, making it indistinguishable from the “All Categories” option.
5. **Frontend console:** Repeated resource 404s, a missing Lucide icon, insufficient Swiper slides for looping, and GSAP warnings for absent selectors were observed.
6. **Paystack return UX:** After the built-in Test Success outcome, the site returned to Login. The customer reauthenticated and then saw the order marked Paid.

## Not tested or blocked

No project-root backup was found; an external backup was not confirmed. The user authorized one safe test order using the current cart and confirmed Paystack Test mode. No real-money transaction was initiated. Additional refunds, order/inventory actions, cart/profile/address mutations, coupon/promotion writes, review moderation, notification read actions, and COD were not performed.

Responsive tablet/mobile checks, stale-search-response timing, multi-admin notification isolation, webhook delivery, failure/duplicate payment outcomes, concurrency, migration backfill behavior, and separate empty-database install remain unverified. No staging/production environment was available, so deployment checks are blocked. Customer order detail and checkout were initially viewed read-only; after authorization, one order was created and completed through the provider's built-in Test Success outcome.

The root `INTEGRATION_CHECKLIST.txt` records the tested, partial, failed, and remaining checks. Personal customer details and payment references are omitted from this report. No source code, `.env`, migrations, or uploads were changed; the authorized test order updated local order, payment, inventory, and notification records.

## Second-round read-only audit — 2026-12-08

### Scope and safety

This round rechecked public guest-facing pages, a dedicated customer session,
and administrator pages at desktop, tablet and mobile viewports. It was
read-only. No customer/admin account, order, cart, payment, inventory,
promotion, coupon, upload, notification-read state, or database record was
changed. No migration was run and `.env` was not read or modified. The
previously authorized Paystack Test order was left untouched. No real-money
payment was initiated.

### Results

- **Order details — fail:** A valid customer order page rendered read-only.
  Requests with missing, malformed and nonexistent IDs returned HTTP 200 HTML
  with a headers-already-sent warning and a local filesystem path, rather than
  redirecting before output. The warning was also present in Apache's log.
  Customer/order identifiers and personal or payment details are intentionally
  omitted.
- **Admin endpoints — partial/fail:** Authorized admin search and notification
  requests returned JSON. The notification GET listing was read-only; no
  mark-read action was activated. Unauthenticated requests returned 302 HTML,
  while an authenticated customer received 403 text/plain, so denied requests
  did not preserve the JSON response contract.
- **Dashboard — fail:** The `salesChart` canvas collision reproduced on fresh
  dashboard load and reload. Source review found the inline initialization and
  a second initialization from `admin.js`.
- **Category filter — fail:** Body Lotion has an empty category value, which is
  indistinguishable from “All”; selecting it and using `?category=body-lotion`
  did not filter. The Serums filter returned only the matching product.
- **Promotions — partial/fail:** The Promotions link is present separately
  from Marketing, but it receives `admin-menu-subactive` while the stylesheet
  styles `.admin-menu a.active`, so it appears inactive. Only a Draft
  promotion existed; the homepage correctly showed no promotion section and no
  hardcoded fallback. Source review confirmed application-local schedule
  comparisons and coupon status/date/global-capacity checks that include active
  and consumed reservations. Published-promotion rendering, coupon capacity,
  uploads, image replacement and cleanup could not be exercised without data
  changes.
- **Search — partial/pass:** Public search opened a dialog, displayed live
  product suggestions and submitted to database-backed results. Admin search
  was grouped and fit mobile width; ArrowDown selection and Escape close
  worked. Source review found bounded prepared queries and no password,
  token-hash, credential, payment-secret or webhook-payload output. Not every
  result group or sensitive-field exclusion was tested at runtime. The stale
  response guard is present in source, but delayed/out-of-order responses were
  not exercised.
- **Responsive layouts:** Shop, product, search and contact pages had no
  measured horizontal overflow at 1440x900, 1024x768, 768x1024 and 390x844.
  The homepage initially overflowed at all four sizes while a fragrance
  heading had a 70px GSAP translate: document widths were 1455/1061/805/427px.
  After the entrance animation completed, widths were 1425/1009/753/375px and
  the overflow cleared. The admin dashboard overflowed at 1024px (document
  width 1257px), but not at 1440px, 768px or 390px. The notification popover
  was mostly off-screen at 390px (approximately x=-192px, width 366px).
  Customer profile overflowed at 390px (document width 416px; sidebar/cards
  reached about 398px), but not at 1024px. Customer order history had no
  overflow at 1024px or 390px; the cart was empty and its view fit at both.
- **Customer and admin capability gaps:** Cross-customer order authorization
  remains blocked until a safe second customer/order is available. Non-empty
  cart, checkout and account mutation flows were not attempted. The Contact
  page contains contact details but no message form. No administrator logout
  control is visible in the sidebar/topbar, although the shared logout route is
  POST + CSRF protected. Settings has no role-management UI/action, so
  last-administrator safety could not be tested.
- **Resources:** Six homepage testimonial JPGs returned 404 and the testimonial
  copy is repeated placeholder content. The browser also reported a missing
  Lucide Instagram icon, insufficient Swiper slides for loop mode, and GSAP
  warnings for selectors absent on the current page. The older Apache log
  coupon-create warning was not reproduced; current source processes POST and
  redirect paths before rendering the shared header, and no coupon POST was
  attempted.

### Recommended repair order

1. **Highest priority — order-details output/path disclosure:** Move all
   missing, malformed and nonexistent ID validation/redirects ahead of shared
   page output, then retest those cases and a valid customer-owned order.
2. **High — broken core interactions:** Resolve the duplicate `salesChart`
   initializer, correct the Body Lotion category identifier/filter behavior,
   restore Promotions active styling, and make denied admin API responses
   consistently JSON where the client expects JSON. Retest each affected route.
3. **Medium — responsive defects:** Correct the homepage GSAP overflow, the
   1024px admin dashboard width, the mobile notification popover position and
   the mobile profile width. Recheck all four recorded viewport sizes.
4. **Medium — missing capabilities/policies:** Decide whether Contact needs a
   message form, expose a safe admin logout action, and define role-management
   requirements before testing last-admin protections.
5. **Lower priority — frontend resource cleanup:** Restore the six testimonial
   images or remove broken references, supply the Instagram icon, and address
   Swiper/GSAP warnings where applicable.

Retests that require data changes depend on an explicit test scope and safe
fixtures: cross-customer access needs a second customer/order; notification
isolation needs a second active admin; published promotion/coupon-capacity
coverage needs an eligible promotion/coupon; and checkout/payment paths need
authorization and a non-empty test cart. These remain blocked and were not
performed in this audit.

The checklist records **8 PASS, 14 FAIL, 10 BLOCKED/PARTIALLY VERIFIED and
3 NOT RUN** across 35 second-round checks. All first-round history remains
intact. Customer cross-account access, multi-admin notification isolation,
non-empty cart/checkout, promotion writes, upload lifecycle, account recovery,
payment/webhook/refund/COD paths, and database backup/migration checks remain
blocked or untested as recorded in the checklist. No source files, `.env`,
migrations, uploads, or business data were changed during this second round.
