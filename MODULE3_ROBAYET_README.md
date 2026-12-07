# Module 3 — Feature 13: Guest & Student Access
**Owner:** Robayet Sabab  
**Project:** SELECT MY MAJOR — Know Before You Choose

## Scope
This folder contains only Feature 13. It does not implement:
- Feature 14: Student Profile & Dashboard (Jubayer Hasan Siam)
- Feature 15: Admin Management (MD. Washim Akram)

## Main files to show the instructor
| Purpose | File |
|---|---|
| Module 3 routes | `routes/module3/web.php` |
| Access controller | `app/Http/Controllers/Module3/AccessController.php` |
| Registration/login/logout | `app/Http/Controllers/Module3/AuthController.php` |
| Guest vs Student page | `resources/views/module3/access/index.blade.php` |
| Protected student access page | `resources/views/module3/access/student-area.blade.php` |
| Protected saved-information route page | `resources/views/module3/access/saved-information.blade.php` |
| Registration form | `resources/views/module3/auth/register.blade.php` |
| Login form | `resources/views/module3/auth/login.blade.php` |
| Feature styling | `public/css/module3-access.css` |

## Access rules
- Guests can visit public major, certification, career-story and quiz-question pages.
- Registration creates a student account; passwords are hashed by Laravel.
- Login uses Laravel session authentication and regenerates the session ID.
- Student-only routes use Laravel's `auth` middleware.
- Public major/certification/story pages remain accessible to guests.
- The current ZIP does not contain a feedback-submission route or form (Feature 9 belongs to another group member). When that feature is integrated, its POST route should also receive the `auth` middleware; this implementation deliberately does not create a duplicate feedback feature.
- Quiz submission and individual quiz-attempt retrieval require a logged-in student.
- A student can only retrieve their own quiz attempt; another student's attempt returns 404.
- Logout invalidates the session and regenerates the CSRF token.

## Run locally
1. Extract the complete project folder.
2. Configure `.env` and database settings.
3. Run `php artisan migrate`.
4. Run `php artisan serve`.
5. Open `/access` to demonstrate the Guest vs Student access page.
6. Register a test account, sign out, and sign in again to demonstrate authentication.

## Important implementation note
The project ZIP includes an existing SQLite database with a `users` table, but the source migrations did not include a users-table migration. This module adds a guarded migration so a fresh database can create the table while an existing database is not asked to create it twice.

The saved-information URL is protected as required by Feature 13. The saved-items interface and full student dashboard remain outside this feature so the implementation does not duplicate Feature 14.
