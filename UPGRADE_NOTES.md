# Upgrade notes

This update changes the two assigned Module 1 features and the files needed to support them.

| Area | Previous behavior | Updated behavior |
|---|---|---|
| Major search | Browser hid cards already rendered in the page | Search is sent to `GET /api/v1/majors` and Eloquent searches name, tagline, overview, and reasons |
| Major filters | Difficulty chips filtered only the current HTML | Difficulty and sorting are validated and applied by Laravel |
| Certification major filter | Controller compared a major ID while the page supplied a slug | API resolves the major slug through the `major` relationship |
| Certification search | Name-only, server page load | API search across name, provider, description, and level |
| Certification filters | Limited to major, type, and basic free toggle | Major, type, provider, level, cost status, and maximum listed USD price |
| Result list | Entire static list | Paginated JSON results, with loading, empty, and error states |
| Saved resources | Browser local storage | Retained browser-local save behavior and connected it to the API's saved-only filter |
| API testing | No Postman collection or API feature tests | Postman collection plus Laravel feature tests |

The expanded comparison feature is intentionally not included here because the separate Major Comparison requirement belongs to another team member's assigned work.
