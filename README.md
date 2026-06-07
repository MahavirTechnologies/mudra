# Mudra

**A high-performance Filament v4 school fees collection package for Laravel.**

Mudra is built for Indian schools that manage large student populations and need fast, reliable fee collection — from daily counter operations to end-of-year reporting. It handles **lakhs of student and payment records** without slowing down, and ships **dot-matrix / thermal printer–ready receipts** plus downloadable PDF vouchers out of the box.

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP Version](https://img.shields.io/badge/php-%5E8.2-8892BF)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/laravel-%5E11.0%7C%5E12.0%7C%5E13.0-red)](https://laravel.com)
[![Filament](https://img.shields.io/badge/filament-%5E4.0%7C%5E5.0-orange)](https://filamentphp.com)

---

## Why Mudra?

| Challenge | How Mudra solves it |
|---|---|
| **Lakhs of records** | Queue-backed CSV import/export, indexed schema, searchable tables, and batch promotion/sync commands keep the admin panel responsive at scale. |
| **Counter-speed receipts** | One-click **80mm thermal / dot printer receipts** — monospace layout, auto-print, no PDF step at the desk. |
| **Formal vouchers** | Downloadable **A4 PDF fee payment vouchers** with full school branding, line items, and payment summary. |
| **Complex fee structures** | Monthly, quarterly, half-yearly, and yearly fees with slabs, types, discounts, and penalties. |
| **Zero custom UI work** | Drop-in Filament plugin — resources, pages, widgets, and navigation groups included. |

---

## Features

### School administration

- **School Settings** — Configure school name, logo, tagline, contact details, principal, school code, footer note, and panel primary colour. Settings are stored in a JSON file and applied to the Filament panel brand instantly.
- **Academic Sessions** — Manage sessions with active/inactive status; the active session is shown in the top bar.
- **Standards & Divisions** — Organise classes and sections.
- **Fee Slabs & Fee Types** — Reusable building blocks for fee structures.

### Fee structure

- **Class Fee Structures** — Define per-standard, per-session fee breakdowns with:
  - Fee slab and fee type per line item
  - Frequency: monthly, quarterly, half-yearly, yearly
  - Auto-calculated total amount
- **Student Fee Assignments** — Track each student's assigned structure, paid months, other fees, discounts, penalties, and status.

### Student management

- **Student CRUD** — Admission number, DOB, standard, division, session, parent details, address, and status (`active`, `inactive`, `alumni`).
- **Bulk CSV Import** — Import thousands of students via Filament's queued importer; upserts by admission number and restores soft-deleted records.
- **Bulk CSV Export** — Export the full student register for reporting or migration.
- **Student Promotion** — Promote selected students to a new standard, division, and academic session in one transaction, with duplicate-assignment safeguards.
- **Soft deletes** — Safe record retention across students, fee structures, and payments.

### Fee collection

- **Fee Payment recording** — Select a student, pick monthly fees and other fee types, apply discounts and penalties, and record payment mode (Cash, Bank Transfer, UPI).
- **Auto-calculated totals** — Amount payable and amount paid update live as fees, discounts, and penalties change.
- **Payment details** — Structured JSON storage for paid months and ad-hoc fees.
- **Transaction reference & remarks** — Full audit trail per payment.
- **Fee payment export** — Export collection data to CSV for accounting.

### Documents & printing

- **Print Receipt** — Opens a **72mm / 80mm thermal receipt** in a new tab with:
  - Monospace (`Courier New`) layout optimised for dot-matrix and thermal printers
  - School name, receipt number, date/time, student details, fee line items, subtotal, discount, penalty, and total paid
  - Auto-print on page load
- **Download Voucher** — Generates a branded **A4 PDF voucher** (via DomPDF) with student details, payment breakdown, fee items, and school footer.

### Dashboard & reporting

- **Today's collection** — Sum of fees collected today.
- **This month's collection** — Running monthly total.
- **Total students** — Live student count.
- **Recent collections** — Last 10 payments with quick link to collect fees.
- **Monthly collection chart** — Line chart for the last 6, 12, or 24 months.

### Developer experience

- **One-command install** — `php artisan mudra:install`
- **Publishable assets** — Config, migrations, seeders, and Blade views.
- **Artisan commands** — Install and sync student fee assignments.
- **Comprehensive test suite** — Feature and unit tests for payments, receipts, vouchers, imports, exports, and promotions.
- **MIT licensed** — Free for commercial and open-source use.

---

## Requirements

- PHP 8.2+
- Laravel 11, 12, or 13
- Filament 4 or 5
- MySQL, PostgreSQL, or SQLite
- [DomPDF](https://github.com/dompdf/dompdf) (included as a dependency)

---

## Installation

### 1. Install via Composer

```bash
composer require mahavirtech/mudra
```

### 2. Run the installer

```bash
php artisan mudra:install
```

Add `--seed` to load sample data:

```bash
php artisan mudra:install --seed
```

This publishes the config, runs migrations, and optionally seeds reference data.

### 3. Register the Filament plugin

In your Filament panel provider (e.g. `app/Providers/Filament/AdminPanelProvider.php`):

```php
use Mahavirtech\Mudra\MudraPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(MudraPlugin::make());
}
```

### 4. Link storage (for school logo uploads)

```bash
php artisan storage:link
```

### 5. Visit the admin panel

Open your Filament panel (e.g. `/admin`). Mudra registers its own navigation groups:

- Settings
- Class
- Fees Structure
- Students
- Fees Collection

---

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=mudra-config
```

`config/mudra.php`:

| Key | Default | Description |
|---|---|---|
| `settings_path` | `app/settings/school-settings.json` | Path (relative to `storage_path()`) for school settings JSON |
| `default_panel_color` | `#2563eb` | Default Filament primary colour before settings are saved |

### Optional publish tags

```bash
php artisan vendor:publish --tag=mudra-migrations
php artisan vendor:publish --tag=mudra-seeders
php artisan vendor:publish --tag=mudra-views
```

---

## Artisan commands

| Command | Description |
|---|---|
| `php artisan mudra:install` | Publish config, run migrations, print next steps |
| `php artisan mudra:install --seed` | Install and seed sample data |
| `php artisan mudra:install --force` | Re-publish config even if it exists |
| `php artisan mudra:sync-student-fee-assignments` | Create fee assignments for students based on their standard and session |

---

## Printing receipts & downloading vouchers

### Thermal / dot printer receipt

1. Go to **Fees Collection → Fee Payments**.
2. Click the **Print Receipt** icon on any payment row.
3. A new tab opens with an 80mm receipt layout and triggers the browser print dialog.
4. Select your dot-matrix or thermal printer and print.

The receipt view is optimised for counter use: compact monospace text, dashed dividers, and minimal margins.

### PDF voucher

1. On the same Fee Payments table, click **Download Voucher**.
2. A PDF is streamed with voucher number `FPV-XXXXXX`, full school header, student and payment details, and a fee breakdown.

To customise layouts, publish views:

```bash
php artisan vendor:publish --tag=mudra-views
```

Then edit:

- `resources/views/vendor/mudra/documents/fee-payment-receipt.blade.php`
- `resources/views/vendor/mudra/documents/fee-payment-voucher.blade.php`

---

## Bulk import & export

### Import students (CSV)

1. Go to **Students**.
2. Click **Import**.
3. Map columns: admission number, name, DOB, standard, division, academic session, parent name, parent contact, address, status.
4. Filament processes the import in a **queued job** — suitable for large files (tens of thousands of rows and beyond).

Existing students are matched by admission number and updated; soft-deleted students are restored.

### Export

- **Students** — Full register export from the Students table header.
- **Fee Payments** — Collection export from the Fee Payments table header.

Both use Filament's queued export engine for large datasets.

---

## Database schema

Mudra ships migrations for:

| Table | Purpose |
|---|---|
| `academic_sessions` | School years / sessions |
| `standards` | Classes (e.g. 1–12) |
| `divisions` | Sections within a standard |
| `fee_slabs` | Fee grouping slabs |
| `fee_types` | Tuition, transport, exam, etc. |
| `class_fee_structures` | Per-class fee breakdown (JSON) |
| `students` | Student master data |
| `student_fee_assignments` | Per-student fee ledger |
| `fee_payments` | Payment transactions |
| `fee_due_reminders` | Due-fee reminder records |

All core tables use soft deletes and foreign-key constraints.

---

## Testing

The package includes feature and unit tests for fee payments, receipt printing, voucher download, student import/export, promotion, and form logic.

In a Laravel application that requires the package:

```bash
php artisan test packages/mahavirtech/mudra/tests
```

Or with PHPUnit directly:

```bash
./vendor/bin/phpunit packages/mahavirtech/mudra/tests
```

---

## Performance tips for large schools

- Run imports and exports via a **queue worker** (`php artisan queue:work`) so lakhs of rows do not block the web request.
- Use `mudra:sync-student-fee-assignments` after bulk student imports or session changes.
- Keep database indexes healthy and use production-appropriate MySQL/PostgreSQL tuning for tables with 1L+ rows.
- Publish and cache config/views in production (`php artisan config:cache`, `php artisan view:cache`).

---

## Roadmap & contributions

Contributions are welcome. Please open an issue before large changes.

1. Fork the repository
2. Create a feature branch
3. Add tests for new behaviour
4. Submit a pull request

---

## License

Mudra is open-source software licensed under the [MIT license](LICENSE).

---

## Credits

Built by [MahavirTech](https://mahavirtech.com) — `hello@mahavirtech.com`
