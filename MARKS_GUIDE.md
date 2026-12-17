# How to Score Well on This Project

Working code is the base. Most marks in a BCA final-year project come from **documentation, demo and viva**. Plan your last weeks around these.

## 1. Before you submit (checklist)

- [ ] Project runs from a clean setup using only your README steps (try it once on a second computer or a fresh folder)
- [ ] `php artisan migrate:fresh --seed` works and the sample data looks realistic
- [ ] You can log in, add, edit, delete and search in all three modules without errors
- [ ] Change the footer in `resources/views/partials/footer.blade.php` to include your name, enrollment number, guide's name
- [ ] Change the admin password in `AdminSeeder.php`
- [ ] `php artisan test` passes (shows professionalism: mention "automated tests" in your report)
- [ ] Take screenshots of every page, including validation errors, the delete dialog, the empty state and the mobile view
- [ ] Put the project on GitHub (public or private) and keep a database export (`.sql` from phpMyAdmin) as backup

## 2. Report structure (typical university format)

1. Title page, certificate, declaration, acknowledgement, abstract
2. **Introduction**: problem (blood requests are handled on paper/WhatsApp), objectives, scope, limitations
3. **System study**: existing system, drawbacks, proposed system, feasibility (technical, economic, operational)
4. **Requirements**: hardware, software, functional and non-functional requirements
5. **System design** (these diagrams get marks)
   - Use case diagram (actors: Administrator, Staff, Public visitor)
   - ER diagram (the table sketch in README, drawn properly)
   - DFD level 0 and level 1
   - Flow chart for login and for "record a donation"
   - Table structures (data dictionary): column, type, constraint, description
6. **Implementation**: technology stack, MVC explanation, important code snippets (validation, relationship, middleware)
7. **Testing**: a test-case table (ID, scenario, input, expected result, actual result, pass/fail). Reuse the scenarios in `tests/Feature/BloodDonationPortalTest.php`
8. **Screenshots** with captions
9. **Conclusion and future scope**
10. Bibliography (Laravel docs, Bootstrap docs, MDN)

Tools: draw.io (free) for ERD/DFD/use case.

## 3. Five-minute demo script

1. Login → show wrong password error, then correct login
2. Dashboard cards, the two charts and upcoming camps
3. Add a donor with bad input first (show the validation messages), then correct it
4. Search by name, phone, blood group; filter; pagination
5. Create a camp → record a donation (blood group fills itself) → show the donor's history and last donation date
6. Try to delete a donor who has donations → show the protection message. Delete a donor without records → show the confirmation dialog
7. Open `/become-a-donor` in a private window, register, then approve it on the Donors page. Show Blood Stock, Donor Reminders and export a CSV
8. Shrink the browser window to show it is responsive
9. Show `php artisan route:list` and the ER diagram

## 4. Likely viva questions (know these answers)

1. **What is MVC?** Model = data and rules, View = Blade page, Controller = connects them. Show `DonorController`.
2. **What is a migration? A seeder?** Version-controlled table definition / sample data loader.
3. **Why a FormRequest class?** Keeps validation out of controllers and reusable for store and update.
4. **How is the password stored?** Bcrypt hash through the `hashed` cast; it cannot be reversed.
5. **What is CSRF and where is it in your code?** `@csrf` in every form; Laravel rejects posts without the token (419).
6. **How do you prevent SQL injection?** Eloquent uses prepared statements with bound parameters.
7. **What is mass assignment?** `$fillable` lists the only fields `create()` and `update()` accept. `is_admin` is deliberately excluded.
8. **What does `RESTRICT` on a foreign key do?** Blocks deleting a donor/camp that has donations, so history is never lost.
9. **Why does a donor with a donation not get "eligible" automatically?** Eligibility is a medical decision; the system only stores what the medical officer reported.
10. **What does `Route::resource` create?** Seven RESTful routes (index, create, store, show, edit, update, destroy).
11. **Why `@method('PUT')` and `@method('DELETE')`?** HTML forms only send GET/POST; Laravel reads the hidden `_method` field.
12. **What does `old()` do?** Re-fills the form with the previously typed values after a validation error.
13. **What is a database transaction and where did you use it?** All-or-nothing group of queries; saving a donation plus updating the donor's last donation date.
14. **Difference between `auth` middleware and your `EnsureAdmin`?** `auth` = logged in; `EnsureAdmin` = logged in and `is_admin` is true (authorisation).
15. **Why must public registrations be approved?** A stranger must not be able to add records to the system. `approval_status` is not mass-assignable and pending donors cannot be used in donations.
16. **How is blood stock calculated?** Sum of units from donations whose screening status is *cleared*. Pending and deferred units are not stock. Expiry and issued units are not tracked (future scope).
17. **What is CSV injection?** A cell starting with `=` can run as an Excel formula, so the export prefixes such cells with an apostrophe.
18. **What would you add next?** SMS/email reminders, blood-stock/inventory, donor eligibility reminders, reports (PDF/Excel), role-based staff accounts, a public donor registration page.

### Extra viva questions for the round 3 modules

19. **What is the activity log and why does it matter?** An audit trail: who did what, to which record, when, from which IP, with old and new values. It shows accountability and helps find mistakes or misuse. Lines are only inserted, never edited or deleted, and passwords are masked.
20. **How does the log work without code in every controller?** A trait (`LogsActivity`) hooks the Eloquent `created`, `updated` and `deleted` events of the models. Add one `use` line to a model and it is logged.
21. **Difference between a Role and a Gate?** The role is data (`users.role`). A Gate is the rule that reads it (`Gate::define('delete-records', ...)`). Controllers call `Gate::authorize()`, Blade uses `@can`. Hiding a button is convenience only: the server check is what protects.
22. **Why can staff not make themselves administrators?** `role`, `is_admin` and `is_active` are not in `$fillable`, and the default role is the lower one (least privilege).
23. **Why can the last administrator not be deleted or switched off?** The system would be locked with nobody able to manage accounts.
24. **Does a fulfilled blood request reduce the stock?** No. Stock counts screened donations only, and units issued or expired are future scope. The request page only shows the cleared units as information, and a person confirms the request.
25. **Why use `MAIL_MAILER=log`?** No mail server is needed for a demo. Laravel writes the e-mail text to `storage/logs/laravel.log`. In production only the `.env` mail settings change, not the code.
26. **What if the mail server is down?** `Notifier` catches the error and logs a warning, so the donor registration or camp is still saved.
27. **What does the QR code on the donor card hold, and is it safe?** Only the donor ID and blood group. No phone number or address, and the card states it is not a medical clearance.
28. **How does dark mode work?** Bootstrap 5.3 `data-bs-theme` on the `<html>` tag. A tiny script sets it before the page paints (no white flash) and the choice is kept in the browser's `localStorage`.

Demo flow for these modules: log in as staff, show the missing Delete buttons and the 403 on `/users`; log in as admin, create a staff account; create a camp and show the mail in `storage/logs/laravel.log`; submit `/request-blood` in a private window, then fulfil it; print a donor card; open the Activity Log and filter it; flip the dark mode.

## 5. Things that lose marks

- Copy-pasted code you cannot explain. Read every file once; the README explains how the parts connect.
- No screenshots, no test cases, no diagrams in the report.
- Default Laravel welcome page still reachable, or sample passwords left in screenshots.
- Claiming features that are not built. Keep "future scope" separate from "implemented".
