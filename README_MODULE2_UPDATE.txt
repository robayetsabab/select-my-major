SELECT MY MAJOR — MODULE 2 UPDATE PATCH

This patch updates the existing merged Module 1 + Module 2 Laravel project. It is NOT a full Laravel project.

WHAT CHANGED
Feature 7 — Career Stories:
- Major, country and keyword search filters.
- Professional profile with education, first job (only where source states it), current/latest position, career timeline, skills, achievements and student takeaways.
- Source URL and source note on each profile.
- Seed data includes public professional biographies with original source links. Unknown details are explicitly left unspecified. Earlier illustrative demo records are unpublished by the updated seeder.

Feature 10 — Major Quiz:
- Quick Quiz: 4 questions.
- Deep Career Assessment: 10 questions.
- One question at a time, progress bar, Previous/Next, required-answer validation.
- Final answer summary only. Feature 10 does not calculate or display a recommended major.
- Structured handoff payload is stored for Jubayer's Feature 11 integration.

INSTALL
1. Back up the Laravel project folder and database.
2. Extract this ZIP.
3. Copy the contents of `module2_update` into the ROOT of the SAME existing Laravel project (the folder containing artisan). Merge folders; overwrite only the included Module 2 files. Do not replace .env, vendor, bootstrap, or Module 1 controllers/views.
4. From the project root run:
   php artisan optimize:clear
   php artisan migrate
   php artisan db:seed --class=Module2Seeder
   php artisan route:list
   php artisan serve
5. Open:
   http://127.0.0.1:8000/career-stories
   http://127.0.0.1:8000/major-quiz

IMPORTANT
- New migrations add story-source/profile fields and quiz_mode without dropping existing tables.
- Earlier illustrative story records are unpublished; verified public-profile records are seeded.
- Public profile summaries link to the original biography. Any field not supported by the source is explicitly shown as not stated.
- Feature 11 scoring remains Jubayer's responsibility. The handoff contract is version 1.0 and includes quiz mode, answers and submitted_at.
- Test on a database backup first. PHP syntax validation is not a substitute for running the app against your local DB.
