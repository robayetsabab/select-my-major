# Career Stories update (Module 2, Feature 7)

This update keeps 10 profiles in each of the four existing majors (40 profiles total) and replaces the two Israel-based profiles in the previous data set. It also adds four Bangladesh-based professionals across Cyber Security, Data Science, Robotics and Software Testing.

## Updated functionality

- Country/nationality flag beside each profile.
- Profile photo support. A verified image URL is used when stored; otherwise the page tries the matching Wikipedia page-image API. If a public photo is unavailable, the UI keeps an initials fallback instead of inventing a portrait.
- Wikipedia link or clearly labelled Wikipedia search link.
- Professional profile/website links and social-platform links. Where a direct public profile was not verified, the link is labelled as a platform search rather than pretending it is the person's account.
- Existing name/role/skill autocomplete, major and country filters.
- Compare up to two visible professional profiles.
- Related career stories are ranked by shared skills within the same major.

## Apply the update to an existing local database

Run these commands from the project folder after starting MySQL in XAMPP and confirming the database settings in `.env`:

```bash
php artisan migrate
php artisan db:seed --class=Module2Seeder
php artisan optimize:clear
```

If you are setting up a completely new database, follow your normal project setup and run the full seeder instead:

```bash
php artisan migrate:fresh --seed
```

`migrate:fresh` deletes all existing database tables and data. Do not use it on a database that contains data you need to keep.

## Photo note

The project uses real public profile images where a verifiable image URL is available and otherwise attempts to retrieve a page thumbnail from Wikipedia. Some professionals do not have a reliably discoverable public portrait; those profiles show initials until a verified image URL is added to `database/seeders/data/module2_career_stories.json` under `image_url`.
