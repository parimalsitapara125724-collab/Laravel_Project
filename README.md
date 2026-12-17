# Blood Donation Camp Management System

Laravel 10 + PHP 8.1 + Blade + Bootstrap 5 + MySQL. BCA Semester 6 project.

Built for **PHP 8.1.x** (tested target: 8.1.10) with **Laravel 10**. Newer PHP also works (see Step 2).

This folder holds **only the files you add or replace** in a fresh Laravel project.
You create the Laravel project with Composer, then copy this folder over it.

---

## 1. What you need installed

| Tool | Notes |
|---|---|
| XAMPP or Laragon | PHP **8.1 or newer** (8.1.10 is fine) and MySQL. Start **Apache** and **MySQL**. |
| Composer | https://getcomposer.org |
| VS Code | To open and edit the project |
| Internet | Bootstrap and Bootstrap Icons load from a CDN |

Check PHP: `php -v` (must show 8.1 or higher). If it shows 8.0 or older, update XAMPP or use Laragon.

In XAMPP also enable these in `php.ini` (remove the `;`): `extension=pdo_mysql`, `extension=mbstring`, `extension=openssl`, `extension=fileinfo`, `extension=curl`, `extension=pdo_sqlite`, `extension=sqlite3`. Restart Apache.

## 2. Setup, step by step

**Step 1 - Create the database.** Open http://localhost/phpmyadmin → **New** → name `blood_donation_db`,
collation `utf8mb4_unicode_ci` → **Create**.

**Step 2 - Create a fresh Laravel project** (XAMPP: do this inside `C:\xampp\htdocs`):

```
composer create-project laravel/laravel:^10.0 blood-donation-portal
```

The `:^10.0` matters: Laravel 11 and newer need PHP 8.2, so on PHP 8.1 you must use Laravel 10.
If you later upgrade to PHP 8.2+, this project also runs on Laravel 11/12 (use `laravel/laravel` without a version).

**Step 3 - Copy these files into it.** Merge this folder into `blood-donation-portal` and choose
**Replace** when asked. You can drag and drop, or on Windows:

```
xcopy /E /Y /I "C:\path\to\this\folder\*" "C:\xampp\htdocs\blood-donation-portal\"
```

Files that **replace** Laravel defaults: `app/Models/User.php`, `app/Providers/AppServiceProvider.php`,
`routes/web.php`, `database/seeders/DatabaseSeeder.php`, `phpunit.xml`. Everything else is new.

**Step 4 - Configure `.env`.** Open `blood-donation-portal/.env` and set these lines:

```
APP_NAME="Blood Donation Camp Portal"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blood_donation_db
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
BLOODCAMP_ADMIN_EMAIL=admin@bloodcamp.test
```

`MAIL_MAILER=log` means e-mails need **no mail server**: every message is written to `storage/logs/laravel.log`
(open that file after creating a camp or registering as a donor to show the mail in your demo).

Laravel 10 already has these `DB_` lines: just change `DB_DATABASE` to `blood_donation_db`.
XAMPP's MySQL user is `root` with an empty password.

**Step 5 - Create the tables and sample data:**

```
cd blood-donation-portal
php artisan migrate --seed
```

**Step 6 - Run it:**

```
php artisan serve
```

Open http://127.0.0.1:8000 and log in:

| Email | Password |
|---|---|
| `admin@bloodcamp.test` (Administrator) | `Admin@12345` |
| `staff@bloodcamp.test` (Staff: can add and edit, cannot delete) | `Staff@12345` |

(Change these passwords in `database/seeders/AdminSeeder.php` before showing the project outside your lab.)

**Reset everything:** `php artisan migrate:fresh --seed`
**Run the automated tests:** `php artisan test` (uses in-memory SQLite through the supplied `phpunit.xml`, so it never touches your MySQL data;
the tests refuse to run on any other database. If it complains about SQLite, enable `extension=pdo_sqlite` and `extension=sqlite3` in `php.ini`).

### Troubleshooting

| Problem | Fix |
|---|---|
| `could not find driver` | Enable `extension=pdo_mysql` in `php.ini`, restart Apache |
| `Access denied for user 'root'` | Check `DB_USERNAME` / `DB_PASSWORD` in `.env` |
| `Unknown database` | Create `blood_donation_db` in phpMyAdmin (Step 1) |
| Page has no styling | You are offline; the CSS/JS come from a CDN |
| `Your Composer dependencies require a PHP version >= 8.2` | You installed Laravel 11+. Delete the folder and use `composer create-project laravel/laravel:^10.0 ...` |
| `419 Page Expired` | Reload the form page; the CSRF token had expired |
| Changed `.env` but nothing happens | `php artisan config:clear` |
| `Class "App\Http\Middleware\EnsureAdmin" not found` or a missing page after copying | You did not replace all files. Copy the whole folder over the project again, then `php artisan route:clear` |
| Staff user gets 403 on Delete | Correct: only an Administrator may delete. Log in as `admin@bloodcamp.test` |
| QR code on the donor card is empty | Check that `public/js/qrcode.min.js` was copied (hard refresh with Ctrl+F5) |
| No e-mail seen | Set `MAIL_MAILER=log`, run `php artisan config:clear`, then open `storage/logs/laravel.log` |

---

## 3. Features

| Feature | Where | What it does |
|---|---|---|
| Dashboard charts | `/dashboard` | Line chart of donations per month, doughnut chart of donors by blood group (Chart.js), plus alerts for pending approvals and donor reminders |
| Blood stock | `/stock` | Units per blood group counted **only after medical screening is cleared**, with Available / Low (under 5 units) / Out of stock badges |
| Public donor registration | `/become-a-donor` (no login) | Anyone can register. The record is **pending** until an admin approves it on the Donors page. Consent box, honeypot and rate limit protect the form. Pending donors cannot be used in donation records |
| Donor reminders | `/reminders` | Contact list of donors whose usual gap (3 months men / 4 months women) has ended, with call and email buttons. Guideline only: medical staff decide eligibility |
| Reports and export | `/reports` | Donor and donation reports as **CSV** (Excel), **Print view** ("Save as PDF" from the browser) and **PDF download** |
| Activity log | `/activity-log` (admin only) | Read-only audit trail: who created, edited, deleted, approved, fulfilled, logged in or exported, with the old and new value of every changed field, IP address and time. Passwords are never written to it. Filter by action, record type, user and dates |
| Blood requests | `/blood-requests` (staff) and `/request-blood` (public) | A hospital or patient asks for a blood group. The request stays **Pending** until staff mark it **Fulfilled** or **Cancelled**. The detail page shows the cleared units in stock as information only (stock is not reduced). Critical requests appear on the dashboard |
| E-mail notifications | automatic | Thank-you mail to a public donor plus an alert to the admin, mail to the requester plus an alert for a blood request, and an announcement to approved donors in the camp's city when an upcoming camp is created. A mail error never stops the real action |
| Dark / light mode and donor card | moon / sun button, `/donors/{id}/card` | The theme is remembered in the browser. The printable donor card shows donor ID, blood group and a QR code, but no phone number or address, and says it is not a medical clearance |
| Staff roles | `/users` (admin only) | Two roles: **Administrator** (everything) and **Staff** (add and edit, but no delete, no accounts, no activity log). Enforced with Laravel Gates, so typing a URL does not bypass it. Accounts can be switched off, and the last active administrator cannot be removed |

**Optional PDF download button:** CSV and Print work out of the box. For the PDF button run once inside the project:
`composer require barryvdh/laravel-dompdf`. Without it the PDF button shows a friendly message.

## 4. How the files connect

```
Browser ──► routes/web.php ──► Controller ──► FormRequest (validation)
                                   │                │
                                   ▼                ▼
                                 Model  ◄──────  Database (migrations)
                                   │
                                   ▼
                            Blade view (resources/views) ──► HTML
```

| Layer | Files |
|---|---|
| Routes | `routes/web.php` (public: login. Protected: `auth` + `EnsureAdmin` middleware) |
| Controllers | `Auth/LoginController`, `DashboardController`, `DonorController`, `CampController`, `DonationController` (resource controllers) |
| Validation | `app/Http/Requests/DonorRequest`, `CampRequest`, `DonationRequest` |
| Models | `Donor`, `Camp`, `Donation`, `User` (relationships, search scopes, ID accessors) |
| Database | `database/migrations/*` (4 files), `database/seeders/*` |
| Security | `app/Http/Middleware/EnsureAdmin.php` |
| Layout | `resources/views/layouts/app.blade.php` + `partials/` (sidebar, navbar, alerts, footer, delete modal) |
| Components | `resources/views/components/` (`x-form.input`, `x-form.select`, `x-form.textarea`, `x-page-header`, `x-delete-button`, `x-empty-state`) |
| Pages | `dashboard`, `auth/login`, `donors/*`, `camps/*`, `donations/*` (index, create, edit, show, `_form`) |
| Assets | `public/css/app.css` (theme), `public/js/app.js` (sidebar, delete dialog, dependent blood group field, etc.) |
| New features | `StockController`, `ReminderController`, `ReportController`, `PublicDonorController`, `PublicDonorRequest`, views in `stock/`, `reminders/`, `reports/`, `public/` |
| Round 3 modules | `ActivityLog` model + `LogsActivity` trait, `BloodRequestController`, `PublicBloodRequestController`, `UserController`, `Notifier` service and `app/Mail/*`, Gates in `AppServiceProvider`, `config/bloodcamp.php`, views in `activity/`, `blood-requests/`, `users/`, `emails/`, `donors/card` |
| Tests | `tests/Feature/BloodDonationPortalTest.php`, `NewFeaturesTest.php`, `ModulesTest.php` |

### Routes (from `Route::resource`)

| Method | URL | Name | Purpose |
|---|---|---|---|
| GET | `/login` | login | Login page |
| POST | `/login` | login.submit | Log in (limited to 6 attempts per minute) |
| POST | `/logout` | logout | Log out |
| GET | `/dashboard` | dashboard | Summary cards |
| GET | `/donors` | donors.index | List, search, filter |
| GET | `/donors/create` | donors.create | Registration form |
| POST | `/donors` | donors.store | Save |
| GET | `/donors/{donor}` | donors.show | Details |
| GET | `/donors/{donor}/edit` | donors.edit | Edit form |
| PUT | `/donors/{donor}` | donors.update | Update |
| DELETE | `/donors/{donor}` | donors.destroy | Delete |

`/camps` and `/donations` have the same 7 routes. Extra routes:

| Method | URL | Name | Purpose |
|---|---|---|---|
| GET | `/become-a-donor` | public.donor.register | Public registration form |
| POST | `/become-a-donor` | public.donor.store | Save as pending (6 tries per 10 minutes) |
| PATCH | `/donors/{donor}/approve` | donors.approve | Approve a pending donor |
| PATCH | `/donors/{donor}/reject` | donors.reject | Reject a pending donor |
| GET | `/request-blood` | public.blood.request | Public blood request form |
| POST | `/request-blood` | public.blood.request.store | Save as Pending (5 tries per 10 minutes) |
| GET | `/donors/{donor}/card` | donors.card | Printable donor card |
| resource | `/blood-requests` | blood-requests.* | Requests: list, add, view, edit, delete (admin only) |
| PATCH | `/blood-requests/{id}/fulfil` and `/cancel` | blood-requests.fulfil / cancel | Close a request |
| resource | `/users` | users.* | Staff accounts (admin only) |
| GET | `/activity-log` | activity.index | Audit trail (admin only) |
| GET | `/stock` | stock.index | Blood stock |
| GET | `/reminders` | reminders.index | Donor reminders |
| GET | `/reports` | reports.index | Report builder |
| GET | `/reports/donors/{csv\|pdf\|print}` | reports.donors | Donor report |
| GET | `/reports/donations/{csv\|pdf\|print}` | reports.donations | Donation report |

See them all with `php artisan route:list`.

### Database

```
users            donors                       camps                     donations
-----            ------                       -----                     ---------
id               id                           id                        id
name             full_name                    camp_name                 donor_id  ──► donors.id  (RESTRICT)
email (unique)   email (unique)               location                  camp_id   ──► camps.id   (RESTRICT)
password (hash)  phone (unique)               camp_date                 donation_date
is_admin, role   gender, date_of_birth        start_time, end_time      blood_group
timestamps       blood_group                  organizer_name            units_collected
                 city, address                contact_number            screening_status (pending/cleared/deferred)
                 last_donation_date           description               remarks
                 approval_status (approved/pending/rejected)
                 timestamps                   status                    timestamps
                                              timestamps                UNIQUE(donor_id, donation_date)
```

One donor has many donations. One camp has many donations. Each donation belongs to one donor and one camp.

Two more tables: `activity_logs` (user_id, user_name, action, subject_type, subject_id, subject_label, changes JSON, ip_address, created_at; rows are only ever inserted) and
`blood_requests` (requester, patient or hospital, blood_group, units_needed, urgency, required_by, contact details, status Pending/Fulfilled/Cancelled, source Admin/Public, fulfilled_by, fulfilled_at).
`users` also has `role` (admin or staff) and `is_active`.

## 5. Design decisions (good points to explain in your viva)

- **Medical eligibility is never decided by the system.** `screening_status` is typed in from the medical officer's report. It starts as *Pending*. The donor page shows the usual gap between donations only as a *guideline*.
- **Donation history is protected.** Foreign keys use `RESTRICT`, and the controllers give a friendly message instead of letting a donor or camp with records be deleted.
- **Blood group on a donation must match the donor's registered group** (checked on the server; JavaScript only pre-fills it).
- **Transactions**: saving a donation and updating the donor's last donation date happen together or not at all.
- **Security**: bcrypt password hashing, CSRF tokens, `auth` + admin middleware, login throttling, session regeneration, `$fillable` mass-assignment protection (`is_admin` is not fillable), escaped output with `{{ }}`, Eloquent parameter binding, `LIKE` wildcards escaped in search.
- **Donor age rule**: 18 to 65 years (validated on the server).
- **Public form safety**: `approval_status` is not mass-assignable, so a visitor cannot approve themselves; honeypot field, consent checkbox and throttling stop bots.
- **Export safety**: CSV cells starting with `=`, `+`, `-` or `@` are prefixed so Excel cannot run them as formulas.
- **Least privilege**: a new account is Staff unless an administrator picks Administrator. `role`, `is_admin` and `is_active` are not mass-assignable. Delete, accounts and the audit log are protected by Gates on the server, and buttons are hidden with `@can` only for convenience.
- **Audit trail**: the log trait writes a line on every create, update and delete, records failed logins, and masks passwords. There is no screen or route to edit or delete a log line.
- **Public blood request**: a visitor can only create a Pending request (`status` and `source` are not mass-assignable); consent box, honeypot and throttle protect the form. Staff decide if and how the blood is supplied.
- **Stock honesty**: only screening-cleared units count as stock; expiry and issued units are not tracked (stated on the page).

## 6. Sample data

`php artisan migrate --seed` creates 1 administrator, 1 staff account, 25 donors, 8 camps (completed, upcoming and cancelled) and 18 donation records
with a mix of *cleared*, *pending* and *deferred* screening, 2 pending public registrations (to try the approval flow) a few donors who are due for a reminder, and 6 blood requests (4 pending, 1 fulfilled, 1 cancelled). All names, emails and phone numbers are made up.

---

# 7. Smart Blood Bank features (upgrade)

Six features were added on top of the existing system. Nothing existing was removed; new database columns have defaults, so old records keep working.

## Setup for the upgrade

```bash
composer install            # installs dompdf (PDF) and the other packages
cp .env.example .env        # then set DB_* and MAIL_* values
php artisan key:generate
php artisan migrate         # adds the new tables/columns (safe on existing data)
php artisan db:seed         # OPTIONAL demo data (fresh database only)
php artisan serve
```

Upgrading a database that already has data: run only `php artisan migrate`. Then open **Certificates > Generate missing** and **Donor Rewards > Recalculate** once, so old verified donations get certificates and badges.

Demo logins (after `db:seed`): staff accounts as before. Donors: `aarav.patel@example.com`, `diya.shah@example.com`, `isha.joshi@example.com`, `kavya.rathod@example.com`, password `Donor@12345`. Change these before any public demo.

## Where each feature is

| # | Feature | Staff page | Donor / public page |
|---|---|---|---|
| 1 | Smart Donor Matching | Sidebar > Donor Matching (`/matching`) | - |
| 2 | Emergency Alerts | Sidebar > Emergency Requests | Donor dashboard > Alerts |
| 3 | Nearby Camp Finder | Sidebar > Camp Locations | Public `/find-camps`, donor > Camps |
| 4 | Rewards | Sidebar > Donor Rewards | Donor dashboard > Rewards |
| 5 | Certificates | Sidebar > Certificates | Donor > Certificates, public `/verify-certificate` |
| 6 | Donor Dashboard | Sidebar > Donor Dashboards (create logins) | `/donor` after login |

To give a donor a login: approve the donor, open **Donor Dashboards**, click *Create login*. The temporary password is shown once.

## Rules built in

- Matching and alerts use only **approved** donors whose latest donation was not **deferred**; donors in their rest period (90 days men, 120 days women) are excluded or flagged.
- Donor phone numbers show only if the donor allowed it; contact goes through e-mail without exposing the number.
- One notification per alert and donor (database unique key).
- Certificates are created automatically when a donation is marked **cleared**; one per donation; QR links to a public page that shows only a masked name, camp, month and status.
- Rewards count a donation only if it is at least the safe gap after the previous counted one, so badges never reward unsafe frequency.
- Donors cannot change their blood group, approval status, points or login link.

## Maps

Default is OpenStreetMap (Leaflet): no key. For Google Maps set `BLOODCAMP_MAP_PROVIDER=google` and `GOOGLE_MAPS_API_KEY` in `.env` (browser key, restrict it to your domain). Directions links use Google Maps in both modes. Without coordinates, the city centre from `config/bloodcamp.php` is used (distance is then marked approximate).

## E-mail

Set `MAIL_*` in `.env`. For a quick demo use `MAIL_MAILER=log`; mails then appear in `storage/logs/laravel.log`. Failed mails never crash a page.

## Tests

```bash
php artisan test
```
Tests use in-memory SQLite and never touch your MySQL data (needs the `pdo_sqlite` PHP extension).
