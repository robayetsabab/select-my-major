SELECT MY MAJOR — GROUP 05 — MERGED PROJECT

Member contributions
- Robayet Sabab: Major overview, certifications/resources, career stories, major quiz, Project Explorer.
- Jubayer Hasan Siam: Subfields, career paths, senior experiences, recommendation results, student profile/dashboard.
- MD. Washim Akram: Skills and learning roadmaps, major comparison, student questions/feedback, admin management and job-market data administration.

Setup on Windows + XAMPP
1. Extract this ZIP to C:\xampp\htdocs\select-my-major-group5 (or another folder).
2. Start Apache and MySQL in XAMPP. Create an empty MySQL database named select_my_major in phpMyAdmin.
3. Open the folder containing artisan in VS Code.
4. Run: composer install
5. Run: copy .env.example .env
6. Run: php artisan key:generate
7. Run: php artisan migrate --seed
8. Run: npm install
9. Run: npm run build
10. Run: php artisan serve
11. Visit http://127.0.0.1:8000

Database: MySQL. The example environment uses XAMPP defaults. Edit .env if your credentials differ.
Do not copy a previous database.sqlite file into this project. Use a fresh empty database.
Do not use migrate:fresh on a database with data you need to keep.

Known scope notes
- Robayet's Quiz stores answers and major signals. Jubayer's recommendation pages now read those same saved attempts; this avoids maintaining a second incompatible quiz schema.
- Job-market and salary records are managed through the admin panel. Salary information is not fabricated by the seeders; add verified figures and their location/year before presenting them as factual.
- Demo admin/student credentials are for local testing only. Change or remove them before deployment.
