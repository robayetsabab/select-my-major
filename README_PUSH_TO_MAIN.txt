SELECT MY MAJOR — ROBAYET UI/API UPDATE

This is a Laravel overlay patch for the existing temp-laravel application.
It is NOT a replacement Laravel project.

WHAT THIS PATCH UPDATES
- Homepage, Major Explorer, Major Details and Certifications UI
- Light/dark theme, responsive styles and interactive filtering/comparison
- Robayet's Major and Certification controllers, models and read-only API routes
- One additive migration for the new display fields

WHAT IT DOES NOT TOUCH
- Jubayer_Siam_Module1_Complete/ (teammate package)
- Existing Laravel bootstrap/config/vendor/.env files
- Existing database migrations and existing data
- Teammate Subfields/Career feature implementation

PUSH TO GITHUB MAIN (WINDOWS)
1. Download and extract this ZIP.
2. Clone the repository into a clean folder if you do not already have a clean clone:
   git clone https://github.com/robayetsabab/select-my-major.git select-my-major-github
3. Open PowerShell in the extracted patch folder.
4. Run:
   powershell -ExecutionPolicy Bypass -File .\PUSH_TO_MAIN.ps1 -RepositoryPath "C:\path\to\select-my-major-github"
5. Sign in to GitHub if Git asks. The script commits and pushes only temp-laravel changes to main.

DATABASE
The migration is additive and keeps the old migrations. It is NOT run by the script.
Back up the database first. When ready, from temp-laravel run:
   php artisan migrate
Then clear caches:
   php artisan optimize:clear

The script refuses to continue if the clone has uncommitted local changes.
