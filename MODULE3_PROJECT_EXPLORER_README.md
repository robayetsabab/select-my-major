# Module 3 — Major Project Idea Explorer

**Feature owner:** Robayet Sabab (proposed replacement feature; obtain instructor approval before submitting the changed proposal)

## Feature purpose

Major Project Idea Explorer is an interactive project-discovery area for the four SELECT MY MAJOR fields: Cyber Security, Robotics, Data Science and Software Testing. It is a project catalogue with working search and combined filters, not a news or article feed.

## Revised navigation and display behaviour

- `/project-explorer` is now a dedicated landing page with the feature introduction and four major entry points.
- The **Explore projects** action opens `/project-explorer/explore`, a separate project-library page.
- The library does not display the complete catalogue by default. It displays projects only after a keyword search, a selected filter, a major category selection, or the explicit **View all projects** action (`?all=1`).
- Search and every selected filter are combined on the server. The asynchronous results update uses the same query conditions.
- Light and dark themes use the site's shared theme setting and distinct surface, text, border and form-control colors.
- Page entry, project cards and the landing visual use restrained motion; reduced-motion preferences are respected.

## Included functionality

- 32 seeded project ideas (8 for each major).
- Major, difficulty, project type, technology and budget filters.
- Combined server-side filtering with asynchronous result updates.
- Search by project title, description, major and technology.
- Sort by most viewed, newest, easiest-first and title.
- Individual project detail pages with problem statement, features, technologies, tools, estimated duration, requirements and expected outcome.
- A five-stage suggested development roadmap on each project detail page.
- An interactive preparation checklist with progress saved locally in the visitor browser.
- Side-by-side comparison of two or three selected project ideas across major, difficulty, format, duration, budget and technologies.
- External GitHub repository search, official documentation and video tutorial links. Links open in a new tab; no fabricated live-demo links are displayed.
- Local browser bookmarks (saved projects) and a saved-project filter.
- Recently viewed projects stored in the visitor's Laravel session.
- Trending order based on project view count.
- Helpful / Not helpful feedback, one vote per project per browser session.
- Original project-specific SVG illustrations and major illustrations already included in the source; no emoji-based placeholders.
- Strongly differentiated light and dark palettes for the landing page, project library, filter controls, cards and detail panels.

## Module 3 file map

```text
app/Http/Controllers/Module3/ProjectExplorerController.php
app/Models/Module3/ProjectIdea.php
app/Models/Module3/ProjectIdeaVote.php
database/migrations/2026_11_24_000001_create_project_ideas_table.php
database/seeders/ProjectIdeaSeeder.php
routes/module3/project-explorer.php
resources/views/module3/project-explorer/
public/css/module3-project-explorer.css
public/js/module3/project-explorer.js
public/images/project-explorer/
```

The routes are grouped under `/project-explorer` and named `module3.projects.*`. Existing Module 1 and Module 2 route files and feature controllers remain separate.

## Run on Windows with XAMPP (SQLite option)

Use PHP 8.3 or newer and Composer. Extract the project to `C:\xampp\htdocs\select-my-major`.

Open PowerShell:

```powershell
cd C:\xampp\htdocs\select-my-major
copy .env.example .env
New-Item database\database.sqlite -ItemType File -Force
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

`migrate --seed` is for a **new/empty database**. It seeds the existing Module 1 and Module 2 sample content as well as Module 3.

Open:

```text
http://127.0.0.1:8000/project-explorer
```

If the project already has a working `.env` and database containing Module 1 or Module 2 work, do not overwrite it and do not run the full seeder. Keep the existing database settings, then run only:

```powershell
php artisan migrate
php artisan db:seed --class=ProjectIdeaSeeder
```

The migration adds only the two Project Explorer tables; it does not drop or reset existing tables. Running the full `--seed` command on an existing database will also re-run the existing Module 1 and Module 2 seeders.

## MySQL option

If using XAMPP MySQL instead of SQLite:

1. Start Apache and MySQL from XAMPP.
2. Create a database named `select_my_major` in phpMyAdmin.
3. Set the following values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=select_my_major
DB_USERNAME=root
DB_PASSWORD=
```

4. For a new database, run:

```powershell
php artisan migrate --seed
```

For an existing database with your previous Module 1 and Module 2 content, run only:

```powershell
php artisan migrate
php artisan db:seed --class=ProjectIdeaSeeder
```

Do not run `php artisan migrate:fresh` on a database containing existing Module 1 or Module 2 work.

## Notes

- `composer install` is required because the ZIP contains source code and `composer.lock`, but not the generated `vendor` folder.
- Node packages are not required to run this feature; its CSS, JavaScript and image assets are included under `public/`.
- External resource links are starting points for further research. Check repository quality and license before reusing any code.
- The project list is sample educational content and should be reviewed by the team/instructor before final academic submission.
- The original proposal assigned Feature 13 to Guest & Student Access. This Project Explorer is a proposed replacement and should only be presented as the official assigned feature after the instructor approves the change.
