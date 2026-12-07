SELECT MY MAJOR — ROBAYET UI UPDATE
Laravel + XAMPP | UI overlay for the existing project

WHAT THIS UPDATE CHANGES
- A redesigned homepage with a working major-search form.
- A cleaner Major Explorer with desktop filters, responsive layout, live search and comparison.
- Major overview pages with Overview, Why choose it, Is it a fit? and Watch & explore tabs.
- A learning-resource catalogue with search, filters, sorting, saved resources and comparison.
- A consistent Light/Dark theme with improved text, surface, border and form-field contrast.
- Responsive navigation and a fuller footer.
- Modern Inter / Manrope typography, blue accent, subtle transitions and a real collaboration photograph.

SCOPE BOUNDARY
This overlay is for the Robayet-owned UI scope only. It does not add Subfields, Career Opportunities, Career Paths, Job Roles or Roadmaps. It does not include teammate controllers, views, models, migrations or seeders.

SAFE INSTALLATION
1. Close the running Laravel server with Ctrl+C.
2. Make a copy of your current project folder before replacing anything.
3. Extract this ZIP into C:\xampp\htdocs\select-my-major and choose Replace for matching files.
4. Open PowerShell in the project root and run:
   php artisan optimize:clear
   php artisan serve
5. Open http://127.0.0.1:8000

IMPORTANT
- This is a UI overlay, not a complete Laravel project.
- It intentionally does not include migrations or seeders. Do not run migrate:fresh or db:seed because of this UI update.
- The update does not require a database schema change.
- Keep your existing .env, database, storage, vendor and other project files unchanged.
- The home hero photograph loads from Unsplash and therefore requires an internet connection. Unsplash's licence information: https://unsplash.com/license
- The footer's social area is a placeholder because no official project social URLs were supplied. Add verified project links before making those icons/links active.
- Prices shown in the catalogue are informational and should be checked on the official provider site.

FUNCTIONS RETAINED
- GET /majors and GET /majors/{slug}
- GET /certifications
- GET /api/majors, /api/majors/{slug}, /api/majors/compare
- GET /api/certifications and /api/certifications/{id}
- Browser-only saved learning resources
- Major and resource comparison (up to four items)
