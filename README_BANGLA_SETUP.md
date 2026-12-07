# SELECT MY MAJOR — Group 05

Laravel 13 / PHP 8.3 / MySQL project. This package combines the proposal's 15 feature areas and uses the supplied SelectMyMajor visual direction (compact navigation, indigo accent, dark/light theme, responsive cards and search-first hero).

## Before starting

1. Install XAMPP with PHP 8.3+, MySQL and Apache.
2. Install Composer and Node.js (npm).
3. Start MySQL in XAMPP.
4. Open `http://localhost/phpmyadmin` and create an empty database named `select_my_major`.

## Setup on Windows / XAMPP

1. Make a backup copy of your current `C:\xampp\htdocs\select-my-major` folder first.
2. Extract the ZIP somewhere temporary (for example Downloads). Open the inner `SELECT_MY_MAJOR_GROUP5_COMPLETE` folder, press `Ctrl+A`, then `Ctrl+C`.
3. Open your existing `C:\xampp\htdocs\select-my-major` folder and press `Ctrl+V`. Choose **Replace the files in the destination** when Windows asks. The ZIP does not contain `.env`, so your existing `.env` and APP_KEY are preserved.
4. Open that existing folder in VS Code.
5. Check `.env`. Keep your existing `APP_KEY` if you already have one. Set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=select_my_major
DB_USERNAME=root
DB_PASSWORD=
```

6. Run `RUN_LOCAL_XAMPP.bat`, or run these commands from the project root:

```powershell
composer install
copy .env.example .env   # only if .env does not already exist
php artisan key:generate # only for a newly created .env
php artisan optimize:clear
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

7. Open `http://127.0.0.1:8000`.

**Important:** Do not run `php artisan migrate:fresh` on a database that contains data. It drops existing tables. The migration files added for the integrated features check for existing tables/columns where applicable, so the normal `migrate` command is the safe update path.

## Demo accounts

- Student: `student@example.com` / `Student@123`
- Admin: `admin@example.com` / `Admin@12345`

The student registration form always creates a `student` role. Admin access is separate at `/admin/login`. Change demo passwords before any public deployment.

## Feature map — proposal's 15 functional requirements

| # | Feature | Main route |
|---|---|---|
| 1 | Major Overview & Selection | `/majors` |
| 2 | Subfields & Details | `/subfields` |
| 3 | Skills & Learning Roadmap | `/roadmaps` |
| 4 | Certifications & Learning Resources | `/certifications` |
| 5 | Career Opportunities & Career Path | `/careers` |
| 6 | Job Market & Salary Information | `/job-market` |
| 7 | Career Stories | `/career-stories` |
| 8 | Senior Students' Experiences | `/senior-experiences` |
| 9 | Questions & Feedback | `/community` |
| 10 | Major Recommendation Quiz | `/major-quiz` (student login required) |
| 11 | Recommendation System | `/my/recommendations` |
| 12 | Major Comparison | `/compare` |
| 13 | Guest & Student Access | Public browsing + `/sign-in` + `/create-account` |
| 14 | Student Profile & Dashboard | `/dashboard` and `/profile` |
| 15 | Admin Management | `/admin/login` |

Guests can browse public information. Student-only actions (quiz submission/results, saving, helpful votes, submitting questions/feedback and dashboard/profile) require a student account. Admin routes require the `admin` role.

## Admin content management

After admin login, the dashboard links to management for majors, subfields, careers, certifications, career stories, senior experiences, project ideas, roadmaps, job-market entries, questions/feedback and users. JSON fields in the content editor must be entered as valid JSON arrays/objects, for example `["Python", "SQL"]`.

## Data quality notes

- Senior experience entries bundled for demonstration are sample stories, not verified interviews. Replace them with consented, real student submissions before public use.
- Job-market content deliberately avoids made-up salary figures. Admins should enter salary ranges only with a date, geography, experience level and source URL.
- Career story profiles link to public sources; verify every profile and source before external publication.

## Validation status for this package

- PHP syntax lint was run across the PHP files; a missing closing brace in `StudentController.php` was repaired.
- The student result-claim POST route was added to match the existing `AccountController::claim()` method.
- Laravel route registration, automated tests, Blade compilation, and database migration/seed execution still need to be run in the local XAMPP environment. They could not be executed in the repair environment because Composer dependencies (`vendor/`) and PDO MySQL/SQLite drivers were unavailable.

After extracting the project, run `composer install`, then `php artisan optimize:clear`, `php artisan route:list`, and `php artisan migrate --seed`. If any command reports an error, send its complete output before making further changes. Do not run `migrate:fresh` on a database containing data.
