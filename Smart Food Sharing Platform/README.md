# Smart Food Sharing Platform

Smart Food Sharing Platform is a PHP and MySQL community food-sharing application. Donors publish surplus food; receivers request it; donors approve or decline; accepted quantities are reserved transactionally; receivers confirm collection. All impact counts use saved records. No sample listings or invented impact are included.

## Features

- Public landing page with an image and slogan slider, splash screen, food marketplace, search/filtering, and listing details.
- Contact form with an administrator inbox, and an About page listing the student project team.
- Donor and receiver registration, session login, and role-protected dashboards.
- Listing creation with validated image uploads, quantity, expiry, pickup details, map pin selection, and optional current-location detection.
- English/Hindi controls and a persistent light/dark theme.
- Transactional quantity-checked requests, duplicate-active-request prevention, approval/rejection, pickup readiness, and collection confirmation.
- Database notifications, receiver feedback, donor waste records, admin user suspension, audit log, and date-filtered CSV export.
- OpenStreetMap location search, clickable map pin selection, current-location detection, English/Hindi interface controls, persistent light/dark themes, and responsive layouts.
- CSRF checks, prepared SQL, password hashing, output escaping, session regeneration, role checks, safe upload MIME checks, and CSV formula protection.

## Requirements

XAMPP Apache, MySQL/MariaDB, PHP with PDO MySQL. PHP 8.0.30 is available in the supplied environment and this source is compatible with it. The project brief targets PHP 8.2+, recommended for deployment. Bootstrap, Bootstrap Icons, Leaflet, OpenStreetMap tiles, and location search load from external services; main workflows use server-rendered HTML.

## Install with XAMPP

1. Copy this folder to `C:\xampp\htdocs\sfsp`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Import `database/schema.sql` and then `database/seed.sql` using phpMyAdmin. Schema creates/selects the `sfsp` database. For an existing installation, run `database/migration-location.sql` and `database/migration-contact-messages.sql` once.
4. Default settings are host `127.0.0.1`, database `sfsp`, user `root`, empty password. Override with `SFSP_DB_HOST`, `SFSP_DB_NAME`, `SFSP_DB_USER`, `SFSP_DB_PASS`, or create `config/local.php`:

   ```php
   <?php
   return ['db_host'=>'127.0.0.1','db_name'=>'sfsp','db_user'=>'root','db_pass'=>''];
   ```

5. Open `http://localhost/sfsp/`.
6. On the first application request, a default administrator is created if `admin@sfsp.com` is not already registered. Sign in at `?page=admin-login` with email `admin@sfsp.com` and password `admin@1234`, then change the password promptly. Existing accounts with that email are left unchanged.

Back up data before changing the schema. Schema import is intended for initial setup; it is not a migration runner.

## Administrator sign-in

Use the **Administrator sign in** link in the footer. Admin accounts are created by a local administrator from a terminal with `C:\xampp\php\php.exe scripts\setup-admin.php admin@example.org`; there is no public admin registration. This opens the same sign-in form, restricted to administrator accounts.

## Roles and workflow

Public visitors browse; only donor and receiver roles are available through public registration. Admins are created by the CLI setup script. Donors can manage their own listings and requests; receivers can create and manage their own requests. Admins can view/suspend users, see aggregate counts, export completed collections, and inspect audit activity.

Request transitions: `pending → accepted → ready → completed`. A donor can instead reject `pending`; a receiver can cancel only `pending`. Acceptance locks the listing row inside a transaction, checks current available quantity, deducts it once, then marks the request reserved. Rejected/cancelled pending requests restore nothing because no stock was reserved. Accepted requests cannot be cancelled in this implementation. Pickup address/instructions and donor contact are shown only to the authorized receiver after acceptance.

## Database relationships

```mermaid
erDiagram
  USERS ||--o{ FOOD_LISTINGS : publishes
  FOOD_CATEGORIES ||--o{ FOOD_LISTINGS : classifies
  FOOD_LISTINGS ||--o{ FOOD_REQUESTS : receives
  USERS ||--o{ FOOD_REQUESTS : submits
  USERS ||--o{ NOTIFICATIONS : receives
  FOOD_REQUESTS ||--o| FEEDBACK : has
  USERS ||--o{ FOOD_WASTE_RECORDS : records
  USERS ||--o{ ORGANIZATION_VERIFICATIONS : requests
  USERS ||--o{ COMPLAINTS : reports
  USERS ||--o{ ACTIVITY_LOGS : performs
```

See `database/schema.sql` for columns, indexes, and foreign keys.

## Configuration and known limitations

Food images accept JPEG, PNG, or WebP, max 4 MB, MIME-checked, randomized filenames under `uploads/food`. Keep this directory writable by Apache. PHP sessions use `storage/sessions`; keep it writable and private. The project blocks direct SQL/README access via `.htaccess`, and uploads disable script execution.

Email password-reset delivery is not implemented; the page documents this instead of pretending a reset email was sent. SMTP, verification submission/review, complaint UI, category management, listing editing/removal, charts, and broad admin moderation are not implemented. Food location previews use OpenStreetMap and public geocoding; exact pickup details are only shown to the listing donor and approved receivers. Discovery supports city text filtering. Login throttling is per session, not a durable IP lockout. This academic foundation does not certify food safety. Discuss handling and suitability with donors directly.

For production, serve HTTPS, disable displayed errors, configure logs, create a least-privilege DB account, implement durable rate limiting, real password-reset email, admin review flows, and security review before storing real personal data.

## Manual testing checklist

- [ ] Import schema and seed; open home and browse.
- [ ] Register donor and receiver; confirm admin is unavailable in public form.
- [ ] Sign in and confirm role dashboards; check anonymous and wrong-role authorization.
- [ ] Create a listing with and without an image; test invalid image, quantity, and expiry.
- [ ] Search by keyword, city, category, type, and expiry order.
- [ ] Submit valid, duplicate, and over-quantity requests.
- [ ] Accept, mark ready, confirm collection, check statistics, and submit feedback.
- [ ] Reject and cancel separate pending requests.
- [ ] Record waste and verify donor-scoped history.
- [ ] Create admin via CLI; suspend/restore; inspect audit log and filtered CSV.
- [ ] Check dark theme persistence, keyboard focus, and phone/tablet/desktop layouts.
