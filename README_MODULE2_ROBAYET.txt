SELECT MY MAJOR — MODULE 2 (RO BAYET FEATURES)

Included features:
7. Career Stories: browse/filter story cards and read a story detail page.
10. Major Recommendation Quiz: eight-question questionnaire, validation, answer storage and API handoff payload.

IMPORTANT OWNERSHIP BOUNDARY
- This package implements Robayet's Feature 7 and Feature 10 only.
- It does NOT implement Feature 11 recommendation scoring/results. That belongs to Jubayer.
- Quiz answers are stored with status pending_recommendation. The submit API returns attempt_id and the answers payload for the Feature 11 integration.
- Career story seed data is explicitly illustrative, not a claim about real named professionals. Replace with verified, consented stories before presenting them as real professionals.

INSTALL INTO THE EXISTING LARAVEL PROJECT
1. Make a backup of your project first.
2. Copy the folders/files from this package into the Laravel project, preserving folder structure.
3. In routes/web.php, after existing Module 1 route loading, add:
   foreach (glob(__DIR__ . '/module2/*.php') as $routeFile) { require $routeFile; }
4. In resources/views/layouts/app.blade.php, inside the main navigation list, add links:
   <li class="nav-item"><a class="nav-link" href="{{ route('module2.stories.index') }}">Career stories</a></li>
   <li class="nav-item"><a class="nav-link" href="{{ route('module2.quiz.show') }}">Major quiz</a></li>
5. In the layout head, after smm.css, add:
   <link href="{{ asset('css/module2.css') }}" rel="stylesheet">
6. Run these commands from the Laravel project root:
   php artisan optimize:clear
   php artisan migrate
   php artisan db:seed --class=Module2Seeder
7. Visit:
   /career-stories
   /major-quiz

DATABASE NOTES
- Reuses the existing majors table and App\Models\Major.
- Does not create duplicate major records.
- Quiz user_id is nullable and deliberately has no foreign key so it works whether or not authentication is configured. Authenticated user ID is recorded automatically.
- Career stories are related to existing majors.

API
POST /api/module2/quiz/submit
Content-Type: multipart/form-data or application/x-www-form-urlencoded
answers[interest], answers[strength], answers[tools], answers[problem], answers[environment], answers[learning], answers[priority], answers[challenge]
Requires Laravel CSRF token for browser submissions.

Response contains attempt_id, status and recommendation_handoff.answers. Feature 11 can consume this payload and later update the attempt status/result using a mutually agreed contract.
