# Select My Major – Update Notes (2 December 2026)

## Interface and accessibility
- Improved day/night theme contrast for body text, headings, cards, forms, tables, career-story panels and roadmap panels.
- Added active navigation highlighting for the current page.
- Kept the navigation overflow menu click-controlled, added a pointer bridge so it is easier to move into the menu, and added Escape-to-close support.
- Added consistent button hover/press/focus feedback and reduced-motion handling.

## Feature and access changes
- Major quiz page is now reachable by guests, but guests see a Sign in / Create account gate. Quiz submission and result pages remain student-authenticated.
- Questions & feedback remains student-login protected.
- Major overview remains public and includes its related subfields.
- Major comparison now supports live search, selecting up to four majors, and a wider side-by-side comparison of study fit, subfields, career paths, resources and reasons.
- Roadmaps now include stage progress tracking, learning-resource search links, and save controls.
- Job-market cards include live filtering, clear filters, career links and LinkedIn job-search links.
- Career stories and roadmap steps can be saved into the signed-in student's account lists.
- Student saved lists are separated by list (Saved / Loved / Add to plan) and item category (major / subfield / career / experience / story / roadmap).
- Student dashboard includes category shortcuts and counts for the saved library.
- Removed visible feature numbering and the supplied group/course/person identifiers from website templates.
- Facebook profile link remains in the footer with a Facebook icon.

## Validation
- PHP syntax check passed for 111 PHP source files.
- JavaScript syntax check passed for all 7 JavaScript files.
- Full Laravel/browser/database integration testing was not run in this environment because the ZIP does not include the Composer `vendor` directory or a configured database. Run the project locally and test the migration/database-backed flows before evaluation.
