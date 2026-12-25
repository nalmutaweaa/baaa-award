# BAAA Accounting Excellence Award 2027

Website for the **Accounting Excellence Award 2027** (second edition) of the Bahrain Accountants & Auditors Association.
Students submit their research online, judges score the presentations, and the admin manages everything and exports the results.

Built with **Laravel 12** (PHP), Blade templates and plain CSS. No JavaScript build step: there is no `npm` and no Vite.

---

## Main features

### 1. Public pages (students)
- **Home page** (`/`) in **English and Arabic** (`/?lang=ar`, right-to-left). It shows who can take part, the general rules, the documents to submit, a download link for the presentation template, the research topics, key dates and contact details.
- **AI assistant**: a Voiceflow chatbot bubble on the home page. It's loaded from Voiceflow's servers, and the project ID is in `resources/views/welcome.blade.php`.
- **Registration form** (`/register`): representative details, academic information, research details (individual or group), plus two uploads:
  - Full research report, **PDF**, max 10 MB
  - Presentation, **PDF**, max 20 MB. Students fill in the PowerPoint template (`public/images/Submission Template.pptx`), remove any personal information and save it as PDF.
- **Confirmation page** (`/register/thank-you`) showing the student's submission ID.
- When the admin closes submissions, the form shows a "Submissions are closed" page and the home page button turns grey.

### 2. Judges (`/judge`)
- Sign in at `/login` with an email and a 4-digit PIN.
- Each judge belongs to a **panel** and sees **only their panel's submissions**.
- Judges see **only the presentation** (opened in the browser), not the full research or the student's personal details.
- They score each submission out of 20 with an optional comment, or tick **"Report issue"** instead of scoring. They can change their score later.

### 3. Admin (`/admin`)
- **Open / close submissions** with one button on the dashboard.
- **Submissions**: view all submissions, open both PDFs, edit details, delete (soft delete, with a **Trash** page to restore).
- **Judges and panels**: add judges (name, email, PIN, panel number) and delete judges. A deleted judge's scores are kept.
- **Send to judges**: divides unassigned submissions between the panels, always giving the next one to a panel with the fewest. It can be pressed again later. Only new submissions are sent, and earlier ones stay where they are.
- **Results**: filter by one panel or all panels. Shows each judge's score, the average, the rank within the panel and how many judges have scored. Rows are coloured: top 7 of each panel, flagged, not graded.
- **Export to CSV**: tick submissions and download them as a CSV that opens in Excel, with Arabic names supported.

---

## Requirements

| Item | Version / note |
|---|---|
| PHP | **8.2 or newer**, with the extensions Laravel needs: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `bcmath` |
| Composer | 2.x |
| Database | **MySQL 8** (or MariaDB 10.6+). SQLite is only used by the automated tests. |
| Web server | Apache or Nginx, with the document root pointing to the **`public/`** folder |
| HTTPS | Required in production. Students upload personal data. |

**PHP upload limits** must allow both files in one form (about 30 MB in total). In `php.ini`:

```ini
upload_max_filesize = 25M
post_max_size = 35M
```

---

## Installation

```bash
git clone https://github.com/nalmutaweaa/baaa-award.git
cd baaa-award

composer install --no-dev --optimize-autoloader   # leave out --no-dev on a local machine
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```env
APP_NAME="BAAA Award"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=baaa_award
DB_USERNAME=...
DB_PASSWORD=...

LOG_LEVEL=error
```

Create the empty database in MySQL. Then create all the tables:

```bash
php artisan migrate --force
```

There is **no SQL file to import**. The tables are created from the migration files in `database/migrations`.

### Create the admin account

```bash
php artisan make:admin
```

It asks for a name, email and password. Running it again with the same email resets that admin's password.
Judges are **not** created this way. The admin adds them from the **Judges** page.

> ⚠️ **Do not run `php artisan db:seed` on the live server.** The seeder is for local development only. It creates test accounts with known passwords and fake submissions.

### Production optimisations

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Run these again after every update. Also run `php artisan migrate --force` if new migrations were added.

### Folder permissions

The web server must be able to write to:

```
storage/
bootstrap/cache/
```

---

## Where the uploaded files are

Uploads are stored **privately** in `storage/app/private/submissions/` under random file names. They can't be reached by URL. They're only served through the logged-in admin and judge pages.

**Back up this folder together with the database.** It contains every student's files.

---

## Main files

| What | Where |
|---|---|
| URLs | `routes/web.php` |
| Registration, thank-you page, closed check | `app/Http/Controllers/SubmissionController.php` |
| Admin: submissions, panels, results, CSV, open/close | `app/Http/Controllers/AdminController.php` |
| Admin: add / delete judges | `app/Http/Controllers/JudgeController.php` |
| Judge scoring | `app/Http/Controllers/ScoringController.php` |
| Login / logout | `app/Http/Controllers/LoginController.php` |
| Admin / judge access checks | `app/Http/Middleware/IsAdmin.php`, `IsJudge.php` |
| Models | `app/Models/` (`Submissions`, `Score`, `User`, `Setting`) |
| Pages | `resources/views/` (`welcome`, `register`, `thank-you`, `closed`, `login`, `admin/*`, `judge/*`) |
| Styles | `public/css/style.css` |
| Images and presentation template | `public/images/` |
| `make:admin` command | `routes/console.php` |

### Database tables

- `users`: admins and judges (`role` = `admin` or `judge`; judges also have a `panel`)
- `submissions`: student submissions, file paths and the assigned `panel` (soft deletes)
- `scores`: one score per judge per submission (score out of 20, comment, `flagged`)
- `settings`: site settings (currently only `submissions_closed`)
- `judges`: unused. Judges are stored in `users`.

---

## Testing (optional)

Automated tests cover the whole process: submitting, PDF-only uploads, sending to panels, judges seeing only their panel, scoring, results and panel filter, CSV export, login, closing submissions and `make:admin`.
They use a temporary in-memory SQLite database (see `phpunit.xml`), so **they never touch the real database**. They need the PHP `pdo_sqlite` extension and the dev dependencies (`composer install` without `--no-dev`).

```bash
php artisan test
```

Test file: `tests/Feature/AwardFlowTest.php`.

---

## Running locally (development)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed     # local only: creates test admin, judges and submissions
php artisan serve              # http://127.0.0.1:8000
```
