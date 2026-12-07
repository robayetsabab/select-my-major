SELECT MY MAJOR — MODULE 2 PATCH
================================

This is a merge patch, NOT a complete Laravel project.
It does not contain or replace .env, Module 1, layouts, authentication, or your existing major data.

Included:
- Career Stories: index/search/filter/pagination/profile/autocomplete
- Major Recommendation Quiz: quick/deep questions, one-page form, saves answers, result summary (no scoring)
- Database migrations for missing Career Stories fields and quiz_attempts
- Seeder for quiz configuration is not needed; questions are in config/module2_quiz.php

IMPORTANT ASSUMPTIONS:
- Laravel project already has a `majors` table with `id`, `name`, `slug`.
- Career Stories use `App\Models\Module2\CareerStory`.
- The `career_stories` table is either already present or can be created by the migration.
- `layouts.app` exists and includes Bootstrap 5 CSS.
- Feature 11 scoring/recommendation logic belongs to another group member; this patch stores answers and shows a submission summary only.
- No fabricated professional biographies are seeded. Add only researched, source-backed profiles.

INSTALL:
1. Extract this folder.
2. Copy the contents of app/, config/, database/, resources/, routes/ into your Laravel project, merging folders.
3. Do NOT replace .env or any Module 1 files.
4. Open routes/module2.php and copy its routes into routes/web.php OR add:
      require __DIR__.'/module2.php';
   near the end of routes/web.php.
   If your project already defines the same route names/paths, keep only one copy.
5. Run:
      php artisan optimize:clear
      php artisan migrate
      php artisan route:list
      php artisan serve
6. Open:
      /career-stories
      /major-quiz

If your app uses a different layout, change @extends('layouts.app') in the Blade views.
If your major table uses a different table/model name, adjust the CareerStory major relationship.
The migration adds missing columns conditionally. Back up your database before running migrations.
