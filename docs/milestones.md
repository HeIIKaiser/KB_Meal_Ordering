# Milestone demo notes

## M0 — Hosting spike (verified 2026-11-09 on kbsandbox.arpo.cc)

Done in the repository:

- Fresh Laravel 13 + Filament 5 app; staff panel at `/admin` (2FA optional per user since M2 decision; TOTP + recovery codes).
- `tools/hosting-probe.php` — standalone probe to upload before anything else.
- `php artisan app:hosting-check` — post-deploy check incl. cron heartbeat.
- Scheduler heartbeat every minute (proves cron runs `schedule:run`).
- `deploy/htaccess-root-fallback` for hostings where the document root can't point to `public/`.
- `deploy/build-release.sh` — upload-ready ZIP with `vendor/` for hostings without SSH/Composer.
- README: step-by-step checklist + findings table.

Roman verified everything on the test hosting; findings are in the README. Added `deploy/websupport-cron.php` (WebAdmin cron can only run a PHP file). Staff 2FA made optional (Roman's decision).

## M1 — Domain core (done)

What to look at:

- Rules live in `app/Domain/Ordering/` — read `OrderService` top comment first.
- `./vendor/bin/pest` → 54 tests (cutoffs incl. exact second and DST days, day-before cutoff,
  lock/unlock, closed days, horizon, auto price typing, extra confirmation, extra limit,
  cancellation without re-typing, admin corrections with mandatory reason, price versions +
  snapshot, DB guard against double donated, audit log, real parallel-process race test on MariaDB).
- `php artisan db:seed --class=DemoDataSeeder` → 80 employees, menus for last/this/next week,
  ~680 orders, one closed dinner.

Defaults used until confirmed (see `docs/DECISIONS.md`): Obed cutoff 09:00 same day, Večera 14:00
same day, `max_extra_per_slot = 1`, price version chosen by **meal date**.

## M2 — Employee app (done)

Try it: `php artisan db:seed --class=DemoDataSeeder`, open `/`, log in with an osobné číslo and its PIN from the access slips.

- **Login** `/prihlasenie`: osobné číslo + PIN, big inputs with numeric keyboard; stays logged in for 400 days
  (HttpOnly cookie). 5 wrong attempts → 60 s lockout with a Slovak message.
- **Objednávky** `/`: week strip (Po–Ne, today highlighted, dot = something ordered), ‹ › for weeks,
  swipe left/right between days on phones. One card per slot with its status (*otvorené do 09:00*,
  *uzamknuté*, *uzavreté – poznámka*, *menu zatiaľ nie je*). **Tap = order** (Darované 1,50 €);
  tap again → "Zrušiť objednávku?"; tap another option → "Zmeniť objednávku?" with
  *Zmeniť na Menu 2* / *Pridať extra za 6,00 €* / *Späť*. Every action shows a Slovak message.
  Desktop shows the whole week.
- **Môj mesiac** `/moj-mesiac`: orders of the month per day, count, Darované/Extra subtotals and € total;
  previous/next month.
- **Účet** `/ucet`: name and osobné číslo, PIN change, "add to home screen" instructions, logout.
- **PWA**: manifest, icons incl. apple-touch-icon, standalone display, minimal service worker with an
  offline page (no offline ordering).
- Checked in Chromium at 360 px and 1400 px; 85 tests green (SQLite + MariaDB).

Please try on a few real phones (old Android, iPhone): install to home screen, order, cancel, switch, extra.

## M3 — Admin (done)

Try it with demo data: `/admin` with an admin account from `php artisan app:staff-user` (create kitchen/payroll accounts to see the role limits).
The Slovak manual for staff is in `docs/navod.md`.

- **Zamestnanci:** list with search/filters, create/edit (deactivate instead of delete), **Reset PIN** and
  bulk **Nové PINy + prístupové lístky** → printable A4 page, 8 slips per page with name, osobné číslo, PIN,
  QR code and "add to home screen" steps. PINs are shown only once.
- **Import zamestnancov** (XLSX/CSV, template download): preview of new/changed/unchanged rows with the exact
  changes, per-row errors, optional deactivation of people missing in the file.
- **Ceny:** current prices on top, new version with *Platí od*; versions in effect are read-only.
- **Jedlá a uzávierky** (cutoff per slot), **Objednávanie** settings (horizon, max extra), **Uzavreté dni**.
- **Jedálny lístok:** weekly grid (days × Obed/Večera × options, allergens), copy from the previous week,
  warning with the list of affected employees when an ordered dish is renamed/removed.
- **Import lístka** (template `datum, jedlo, cislo_menu, nazov, alergeny`), preview + per-row errors.
- **Objednávky:** filterable list for all staff; admin: *Objednať za zamestnanca* (price shown before saving),
  *Opraviť → Zmeniť jedlo / Zmeniť typ ceny / Zrušiť*, reason mandatory after cutoff.
- **Správcovia:** roles, password, switch off a lost 2FA. **História zmien:** audit log with reasons.
- 142 tests green (SQLite + MariaDB). Checked in Chromium: menu grid, import preview, orders, print-to-PDF of slips.

**Still needed from Roman:** a sample of the kitchen's real weekly menu file (for its own import adapter).

## M4 — Kitchen (done)

Try it: log in with a kitchen account → **Nástenka** shows today's and tomorrow's counts →
click one, or **Objednávky → Denný prehľad (kuchyňa)**.

- Day/slot picker, status (open until / after cutoff / locked by whom and when / closed), big totals per
  menu option incl. extras, alphabetical list (name, osobné číslo, stredisko, Menu n: dish, Extra mark, note),
  instant name filter without diacritics, auto-refresh every minute.
- **Tlačiť:** print page opens the print dialog — A4, two columns, checkbox per plate, header with date, slot and
  print time, totals at the bottom; 52 demo orders fit on one page (checked in Chromium print and dompdf).
- **PDF** (dompdf) and **Excel** (`kuchyna_2026-11-10_obed.xlsx`, with osobné číslo) with the same content.
- **Uzamknúť / Odomknúť** right on the page (kitchen, admin), audited.
- 158 tests green (SQLite + MariaDB), incl. a constant-query check for the list.

Kitchen section added to `docs/navod.md`. Please try printing on the kitchen's printer.

## M5 — Exports (done)

Try it: log in with a payroll account → **Objednávky → Exporty**.

- **Mesačný prehľad** → `stravovanie_2026-11_mesacny.xlsx`
  - sheet *Mesiac*: per employee a block with day-of-week row, Darované / Extra counts per day (or split
    obed / večera), Spolu and Suma €; weekends shaded; frozen name/header; prints on A4 landscape;
  - sheet *Súhrn*: one row per employee (osobné číslo, priezvisko, meno, stredisko, ks and € per type, suma) + totals —
    the sheet for the payroll import.
- **Zoznam objednávok** for any period, XLSX or CSV → `stravovanie_2026-11_zoznam.csv` (one row per order incl.
  cancelled, all columns from the brief).
- Every export is logged in *História zmien*.
- 168 tests green (SQLite + MariaDB): day counts (lunch + dinner = 2), extra, cancelled excluded, month
  boundaries, snapshot prices after repricing, split rows, summary totals, CSV/XLSX content, permissions.
  Checked the XLSX rendered in LibreOffice and downloads in Chromium.

**Needs Roman:** if payroll must import into the existing attendance/meal workbook, send a sample of its input sheet —
the layout lives in one class (`MonthlyMatrixXlsx`) and can be matched exactly.

### Follow-up after M5 (Roman's answers, 2026-11-09)

- Extra meals are unlimited by default (6 € each); a cap can still be set in *Nastavenia → Objednávanie* (empty = unlimited).
- Cutoff defaults kept (09:00 / 14:00), adjustable in the admin.
- Disclaimer „Cena stravy je odhadom a po porovnaní s dochádzkou sa môže zmeniť.“ on the employee's *Môj mesiac*,
  in the monthly export (both sheets) and on the export page.
- Concurrency test now covers both unlimited extras and a cap. 170 tests green (SQLite + MariaDB).

### Follow-up: soup of the day and the kitchen's weekly Excel (2026-11-09)

- Lunch = soup (shown to everyone, not ordered) + Menu 1 + Menu 2; dinner = 1 dish. Soup is on the employee card,
  kitchen screen/print/PDF/Excel and in the weekly grid (row **P**); slots get a *Má polievku dňa* switch.
- Menu import accepts the kitchen's **one-row-per-day** Excel `datum | polievka | obed_1 | obed_2 | vecera`
  with allergens in brackets after the dish; the downloadable template uses this format (round-trip tested).
- Demo data follows the real shape. 185 tests green (SQLite + MariaDB).
- Deploy: `git pull` → `php artisan migrate --force` (new columns) → `php artisan optimize`.

## M6 — Hardening & handover (done)

- **Security review** → `docs/security.md`. Changes made:
  - security headers + CSP;
  - HSTS in production;
  - per-osobné-číslo brute-force lockout;
  - `staff:` route middleware plus a test that every route requires login;
  - private-storage route disabled;
  - local avatars instead of ui-avatars.com (it leaked staff names);
  - Slovak error pages;
  - encrypted-session check in `app:hosting-check`;
  - optional `TRUSTED_PROXIES`.

  `composer audit` / `npm audit` are clean. Checked in Chromium: no CSP violations on any main screen.
- **Backups:**
  - `php artisan app:backup`, nightly at 02:30 with 30-day rotation, also run by `deploy/update.sh`;
  - *Nastavenia → Zálohy* to list, download and create backups now (admin, audited);
  - `php artisan app:backup-restore` (makes a safety backup first);
  - restore also works with the plain `mysql` client (tested on the full demo DB: identical row counts);
  - `app:hosting-check` warns when the newest backup is older than 26 h.
- **Handover:**
  - README rewritten (overview, code map, deployment, updating with `deploy/update.sh`, cron, backups incl. offsite pull and restore, operations, troubleshooting);
  - `docs/pilot.md` go-live checklist;
  - Slovak manual extended with backups and a guide for employees.
- 211 tests green (SQLite + MariaDB).

**Remaining from the brief:** OPEN §13.7 (go-live date) — drives the pilot plan in `docs/pilot.md`.

### Follow-up: employee logins (2026-11-10)

- New employees (form, import, CLI) get a PIN automatically. Access slips show the **current** PIN and can be
  reprinted any time:
  - **Lístok** per employee;
  - **Tlačiť prístupové lístky** for a selection;
  - **Nevytlačené lístky (N)** for everyone not printed yet, e.g. after an import (the import notification also offers it).
- App-generated PINs are stored encrypted besides the hash. A PIN the employee chose stays unreadable, and their
  slip shows a note. PIN status column + "lístok ešte nevytlačený" filter. Printing is audited.
- Deploy: `bash deploy/update.sh` (new columns). Existing employees from before this change show PIN status
  *neznámy*: use *Nové PINy + prístupové lístky* once for them.

### Follow-up: prints, wording and desktop layout (2026-11-10)

- **Weekly menu print**: *Jedálny lístok → Tlačiť týždeň / PDF* — A4 landscape, Monday–Sunday, soup, options, dinner,
  allergens + legend, closed days; one page (tested).
- **Access sheets**: one A4 per employee with large credentials, QR code and full instructions (live cutoffs and prices).
  The 8-per-page cards are still available as *Malé lístky*.
- **Kitchen daily print**: one row per employee with the full dish name and osobné číslo, zebra rows, header repeated
  on every page (~33 people/page).
- **Wording**: *Zamestnanecká strava* (1,50 €) and *Dokupovaná strava* (6,00 €) everywhere (migration renames existing data).
- **Desktop week view**: rows aligned across all days (CSS subgrid).
- Deploy: `bash deploy/update.sh` (one migration).

### Follow-up: web address on the access sheet (2026-11-10)

- Every A4 access sheet now shows the full `https://…` address (from `APP_URL`) in a large green box for PC users,
  next to the QR code for phones; step 1 explains both ways. Still one page per person (checked in Chromium print).

### Follow-up: one more of the same meal (2026-11-10)

- Tapping an already ordered meal now offers **Dokúpiť ďalšie rovnaké jedlo za 6,00 €** next to *Zrušiť objednávku*
  (phone and PC). With two or more of the same meal, cancelling removes the Dokupovaná one first. When an admin cap on
  Dokupovaná strava is reached, only cancelling is offered.

### Follow-up: reusable branding (2026-11-10)

- Organisation name moved from the code to *Nastavenia → Objednávanie → Názov firmy* (fallback `APP_COMPANY`).
  Shown on access sheets, the login page, the installed app's name and in the 2FA app. Existing installations keep
  "KB SPA" automatically (migration), new ones start neutral. README: *Using it for your organisation*.
- Deploy: `bash deploy/update.sh` (one migration). On a brand-new installation, set the name once in the admin or `.env`.

### Follow-up: public repository (2026-11-10)

- MIT licence (`LICENSE`, `composer.json`).
- No well-known logins any more: the demo seeder creates no staff accounts, gives employees random PINs and refuses
  to run in production. A migration disables the old demo logins on installations that ran it (demo staff
  accounts deactivated with a random password, demo PIN 1234 replaced by a new printable PIN).
- Deploy: `bash deploy/update.sh` (one migration).

### Follow-up: cancelling makes the remaining meal cheaper (2026-11-10)

- Alpha-tester note: with Menu 1 (1,50 €) + Menu 2 (6,00 €), cancelling Menu 1 left Menu 2 at 6,00 €. Now the remaining
  Dokupovaná order becomes Zamestnanecká strava at 1,50 € (oldest first), the employee sees it in the message, and it is
  in *História zmien*. Applies to admin cancellations too. Existing orders are not changed retroactively.

### Ticket mode / lístky (2026-11-12)

Roman's spec: an alternative pricing rule per **employee group**. Daily mode is unchanged and stays the default.

- **Admin**
  - *Ľudia → Skupiny stravníkov*: groups with a dated mode switch and a preview of the repriced orders.
  - *Objednávky → Lístky na mesiac*: count per group and individual overrides, with a confirmation when prices change;
    close/reopen the month.
  - *Objednávky → Konečné lístky (import)*: month-end file `osobne_cislo;listky` → preview → save → close the month.
  - The employee form, list (column + filter) and import (`skupina`) know the group.
- **Employees**
  - Chip „Zostáva 7 z 20 lístkov – november“.
  - Several meals a day on tickets, then 6 € with confirmation.
  - Messages when another meal's price changes.
  - *Môj mesiac*: pridelené / použité / zostáva.
- **Exports**: group, mode (`denny` / `listky` / `zmiesany`) and ticket columns; „Mesiac uzavretý – konečné ceny.“ for
  closed months.
- **Rules**: `app/Domain/Tickets/*`. Repricing runs inside the existing transaction and employee lock; every change is
  audited (`repriced` with the cause).
- **Tests**: 47 new Pest tests, including a MariaDB multi-process test proving that parallel ticket orders never exceed
  the allocation. All 293 tests are green on SQLite and MariaDB.
- **Samples**: `docs/samples/zamestnanci_skupiny.csv`, `docs/samples/konecne_listky_2026-11.xlsx/.csv`.
- **Deploy**: `bash deploy/update.sh` (one migration, safe on existing data).

### Follow-up: neutral app name and icon (2026-11-13)

- The home-screen name, header and login-sheet instructions use *Nastavenia → Objednávanie → Názov aplikácie* (existing
  installations: „KBZ“, preset by a migration; otherwise `APP_NAME`). The icon is a neutral people pictogram
  (`tools/make-icons.php`). Deploy: `bash deploy/update.sh` (one migration).

### Attendance from WebVisitor, mandatory meals, Vema export (2026-11-16)

Spec `docs/ATTENDANCE.md` (v2). Monthly routine: nothing during the month → after the 10th: Synchronizovať → Finalizovať →
Uzavrieť → Vema export.

- **Bridge (`bridge/`)**
  - PHP CLI in Docker on DOCKER01 that reads WebVisitor (read-only) and pushes it out to the app, every night and on
    request.
  - Schema check before each sync, no names sent.
  - Image built and run end-to-end here against a local WebVisitor-shaped fixture.
- **App**
  - Sync API with a hashed token, rate limit, gzip and HTTPS.
  - Per-day meal rule; live estimate and final values.
  - Ticket allocation chain with the attendance sources.
  - Mandatory mode (povinná strava) with automatic per-day charges.
  - Closed months: changes after closing are only reported.
- **Admin**
  - *Dochádzka* (status), *Finalizovať mesiac* (preview → save → close), *Dochádzka – synchronizácia* (token,
    allowlist, thresholds).
  - Dashboard widget for the last sync.
  - Groups in mandatory mode; Vema number and max meals per day on employees (form, list, filter, import,
    *Doplniť Vema čísla*).
- **Exports**
  - Payroll export interface with **Formát Vema – predbežný**.
  - Mandatory meals in the matrix, Súhrn (plus ticket source and Vema number) and the flat list.
- **Tests**: 349 green on MariaDB (347 on SQLite, where the 2 MySQL-only tests are skipped), including the bridge
  fixture tests on both databases.
- **Deploy**:
  1. `bash deploy/update.sh` (one migration).
  2. Generate the token in *Nastavenia → Dochádzka – synchronizácia*.
  3. Install the bridge on DOCKER01 (`bridge/README.md`).
- **Still open**: the real Vema sample, to replace the provisional columns. Check `vis_monthatt.PERIOD` and the shift
  name column on the real data (the bridge logs both).

### Temps and self-employed (2026-11-17)

Spec `docs/CATEGORIES.md`.

- **Brigádnici**: group setting *Odhad podľa objednávok*. Every order is 1,50 € during the month; attendance decides at
  finalisation, and the preview flags meals moving to 6 €.
- **SZČO**:
  - pricing mode *Pevná cena* with *Nastavenia → Pevné ceny* (group or person, one meal or all, versioned by date),
    snapshotted on the order, optional cap;
  - group setting *Vysporiadanie: faktúra*: these people are not in the Vema export;
  - new export *Fakturácia – predbežný formát* (Súhrn with billing details + Detail);
  - billing details on the employee and in the import.
- **Osobné číslo**: change it in the admin; the import warns about a new number with an existing name.
- **Fixes**: „Platí od“ dates showed one day early on *Ceny*; headings in sentence case.
- **Tests**: 375 green on MariaDB (2 MySQL-only skipped on SQLite).
- **Deploy**: `bash deploy/update.sh` (one migration).
- Follow-up: SZČO can also be in mandatory mode (*Povinná strava* + *faktúra*), charged at their fixed price when one is
  set; new employee field *Číslo v dochádzke* for people whose WebVisitor number differs from osobné číslo.

### daisyUI on the employee side (2026-11-17)

- daisyUI 5 with one light theme `kbz` (colours in one place in `resources/css/app.css`, WCAG AA measured) for login,
  ordering, *Môj mesiac*, account and the offline page.
- Same texts, wire/Alpine behaviour and confirmations; tap targets ≥ 48 px; desktop week rows still aligned.
- Native `<dialog>` for confirmations (no daisyUI JS).
- `app.css` 6.4 → 11.2 KB gzip; admin theme unchanged.
- Before/after screenshots at 360 / 1280 px are attached to the PR conversation.
- Deploy: `bash deploy/update.sh` (assets only; no migration).

### Master-sheet employee import (2026-11-24)

- The employee import reads Roman's master sheet as-is (Vema, Name, Workplace no., Workplace, Dochádzka, Name in
  attendance, Forma stravy). Vema = osobné číslo = login; re-import updates the same people, never duplicates (also
  „0181“-style numbers, matched by Vema number).
- Name split with academic titles removed; `181-1` attendance numbers; cross-check against *Name in attendance*;
  warning for tickets/mandatory people without an attendance number.
- New employee field *Číslo strediska* (form, list, filter, all monthly exports, Vema and Fakturácia).
- Groups get *Názvy v importe*; empty *Forma stravy* is listed as *Nenastavená forma stravy*; first group from today,
  change from next month, one override date in the preview.
- Employee list: filter *Bez skupiny*, bulk action *Priradiť skupinu*; dashboard widget for people without a meal form.
- Template + `docs/samples/zamestnanci_hlavny_zoznam.xlsx`; `docs/navod.md` *Import zamestnancov* rewritten with the
  recommended group setup.
- Tests: `tests/Feature/Admin/MasterSheetImportTest.php` (33 tests).
- Deploy: `bash deploy/update.sh` (one migration).

### Natural number sorting; update script picks the right PHP (2026-11-24)

- Numbers stored as text (osobné číslo, Vema číslo, číslo v dochádzke, číslo strediska) sort numerically: 1, 2, 10,
  11, 20, 100. One implementation, `App\Support\NaturalSort`: query macro `orderByNatural($column, $direction)`
  (digits-only first by length without leading zeros, then value; other values like „S001“ after them
  alphabetically; empty last; no CAST, so no overflow; MariaDB `REGEXP`, SQLite `GLOB`) and the collection macro
  `sortByNatural()` with the same rule in PHP.
- Used for the employee table columns (Os. číslo, Vema č., Č. strediska) and the cost-centre filter, the
  name-then-number tie-break `Employee::alphabetical()` (access slips, monthly tickets, attendance roster, employee
  selects, monthly matrix/Súhrn, final-tickets preview), the kitchen daily overview, the order list export, the Vema
  export, the „Nepárované z dochádzky“ list and the Vema-number fill helper. Import previews keep file order (line
  numbers).
- `deploy/update.sh`: chooses PHP (env `PHP` → `/usr/bin/$PREFERRED_PHP` → `php`, printed), runs Composer with it,
  checks `composer.lock` with `check-platform-reqs` **before** backup/maintenance/pull (stops and changes nothing) and
  again after the pull; on failure brings the site up and names the failed step and the app's state. New `--check`.
  README → Updating documents it and the manual fallback.
- Tests: `tests/Feature/Admin/NaturalSortTest.php`, `tests/Feature/Deploy/UpdateScriptTest.php` (fake git/composer/
  artisan; nothing real changes).

### Access-slip print options (2026-11-25)

- Modal before printing slips: sort (name, natural osobné číslo, stredisko, group), grouping (none, stredisko, group,
  meal form; „Bez strediska“ / „Bez skupiny“ last), new page per section, format (A4 / small). Last choice remembered
  per staff user (`users.preferences`); also adjustable on the print page.
- Grouped output with section headings („Stredisko 14 – Stravovanie (56)“); small slips break pages per section when
  chosen; A4 gets a cover page per section.
- Validated query parameters with defaults; selections over 200 people use a short-lived, user-bound token so 1000
  people print with a short URL.
- Stredisko filter shows „14 – Stravovanie“; select-all across pages works with the bulk print.
- Tests: `tests/Feature/Admin/SlipPrintingTest.php` (20 tests).
- Deploy: `bash deploy/update.sh` (one migration).

### Kitchen orders on behalf of employees (2026-11-26)

- Kitchen may place and cancel orders for employees with the admin rules (OrderService: automatic price type, reason
  after the cutoff / when locked, closed months blocked, audited with staff user and reason). Switching the item and
  changing the price type stay admin-only; payroll read-only.
- *Denný prehľad*: *Pridať objednávku* (prefilled date and meal) and *Zrušiť* per row; *Všetky objednávky*: kitchen
  sees *Objednať za zamestnanca* and *Zrušiť*.
- Setting *Kuchyňa: najviac dní dozadu* (default 0 = no limit).
- Tests: `tests/Feature/Kitchen/KitchenOrdersTest.php` (11 tests); two older tests updated to the new rule.
- Deploy: `bash deploy/update.sh` (no migration).

### Weekend cutoff on Friday; safe import headers (2026-12-01)

- `AvailabilityService::cutoffAt()`: meals on Saturday/Sunday and extra non-working dates close on the last working
  day before them at the slot's time (setting on by default; dates/ranges in *Nastavenia → Objednávanie*).
- Employee screen: „objednávky do piatku 4. 12. 7:30“, „do Pi“ in the week strip, note above the day.
- Kitchen: *Tlačiť piatok až nedeľa* — all meals of Fri–Sun, each list on its own page.
- Import: header/data cells converted safely (dates, numbers); a dates-in-header layout gets the normal
  „Nerozpoznané stĺpce“ message. OPEN: kitchen's own weekly file sample.
- Tests: `tests/Feature/Domain/WeekendCutoffTest.php` (12), `tests/Feature/Admin/ImportHeaderCellsTest.php` (6);
  DST tests run with the weekend rule off, the exports helper orders before the real cutoff.
- Deploy: `bash deploy/update.sh` (no migration).

### Dark mode on the employee side (2026-12-02)

- daisyUI theme `kbz-dark` (WCAG AA measured), dark header, dark tints; follows the device until the sun/moon
  button in the header is used (login included), remembered per device; applied in `<head>` without a flash.
- Offline page follows the choice; service-worker cache `jedalen-v4`.
- Tests: `tests/Feature/Employee/DarkModeTest.php` (7). Checked in Chromium at 360 / 1280 px (toggle, persistence
  after login, device setting, offline page).
- Deploy: `bash deploy/update.sh` (assets only; no migration).

