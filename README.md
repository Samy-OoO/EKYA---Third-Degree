# Sahayog

AI-assisted relief coordination for disasters in Nepal. EKYA capstone, Team Third Degree.

During floods, landslides and earthquakes, help requests arrive through many channels: websites, SMS, social media posts and phone calls. Sahayog collects them in one place. A machine learning model sorts each message, finds the place, and merges duplicate reports. Coordinators get one prioritised list.

| Part | Folder | Built with |
|---|---|---|
| Website (reporters, volunteers, coordinators, admin) | `web/` | PHP 8 MVC (no framework), MySQL, PDO |
| Admin Desk (desktop app for admins and coordinators) | `desk/` | Java 17, Swing, JDBC, JUnit 5, Maven |
| Message classifier | `ai/` | Python, pandas, scikit-learn |
| Shared database | `database/` | MySQL / MariaDB (XAMPP) |

## Status

Work in progress. Every day each of us adds the next part. The full plan with dates is kept by the team.

## How we work

- Everyone works only in their own folders, so we do not get merge conflicts.
- Before committing, we run our part and make sure it still works.
- Commit messages say what changed, e.g. `web: login and logout`.

## AI assistance

We used an AI assistant (Claude) to help write and explain parts of the code. Each member has studied the code they committed and can explain it.
