# SELECT MY MAJOR — Group 05 Integrated Project

This folder combines the submitted project archives into one Laravel application.

## Included source modules

- **Robayet Sabab**: Major overview, certifications, career stories, quiz, and Project Explorer (the agreed replacement for the proposal's Major Project Idea Explorer feature).
- **Jubayer Hasan Siam**: Subfields, career opportunities, senior experiences, student profile/dashboard, and saved items.
- **Washim Akram**: Major comparison, student questions/feedback, and admin-management pages for skills, roadmaps, courses, job-market data, and content.

## Important integration note

The three submissions were developed as separate Laravel projects and use different database schemas for some shared concepts (especially quiz attempts, majors, certifications, career stories, and admin content). This integration uses Robayet's Laravel project as the application base and adds the non-conflicting routes, controllers, views, models, and migrations from the other archives. Some overlapping features still need a final schema reconciliation before every page can be considered production-ready. In particular, Jubayer's recommendation-history pages are not enabled because the submitted quiz-attempt schemas differ; the existing Robayet quiz remains the quiz entry point. Admin CRUD pages also need a full end-to-end check against the merged database.

## Requirements

- XAMPP with PHP 8.2+ (the source project was built for a recent Laravel release)
- MySQL / phpMyAdmin
- Composer
- Node.js + npm

## Setup on Windows / XAMPP

1. Extract this folder into `C:\xampp\htdocs\SELECT_MY_MAJOR_FULL_PROJECT`.
2. Start **Apache** and **MySQL** from XAMPP.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`.
4. Create a database named `select_my_major`.
5. Open the project folder in VS Code.
6. Copy `.env.example` to `.env` (if `.env` is absent) and set:

   ```env
   APP_NAME="SELECT MY MAJOR"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=select_my_major
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Open Terminal in the project folder and run:

   ```bash
   composer install
   php artisan key:generate
   php artisan optimize:clear
   php artisan migrate
   php artisan db:seed
   npm install
   npm run build
   php artisan serve
   ```

8. Visit `http://127.0.0.1:8000`.

## If `composer install` fails

Check that PHP and Composer are available in the terminal. XAMPP's PHP executable may need to be added to Windows PATH. Use the PHP version required by `composer.json`.

## Important

- Do not import a separate SQL database from the individual module projects. Use the merged migrations and seeders.
- Keep the `.env` file local; do not upload it to GitHub.
- If migration reports that a table already exists, do not randomly delete tables. Share the exact error so the migration order/schema can be corrected safely.
- Before submission, test each feature with a fresh database and verify login roles, admin access, API routes, and all navigation links.
