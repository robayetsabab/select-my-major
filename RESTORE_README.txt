SELECT MY MAJOR — ROBAYET UI UPDATE

This ZIP updates the UI layer for the existing Laravel project. It includes the homepage, layout, Major Explorer, major overview pages, learning-resource catalogue, CSS, JavaScript, and supplied major illustrations.

No database migrations, seeders, teammate controllers, teammate views, or teammate feature modules are included. The UI does not add Subfields, Career Opportunities, Career Paths, Job Roles, or Roadmaps.

Back up the existing project before copying these files into C:\xampp\htdocs\select-my-major. Replace matching files, then run php artisan optimize:clear and php artisan serve from the project root.

Do not run migrate:fresh or db:seed for this UI-only update. Keep the existing .env and database untouched.
