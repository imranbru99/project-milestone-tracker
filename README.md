# Milepost

Milepost is a project milestone, the date it was promised, and whether it landed.

![List of Project Milestone Tracker records in Milepost](docs/screenshots/list.svg)

![New Milestones form in Milepost](docs/screenshots/form.svg)

![Pocket view of Milepost](docs/screenshots/pocket.svg)

Milepost is the Project Milestone Tracker for a person in Medellin. The only working list in the admin is **Milestones**. Records live in `project_miles`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Milepost when they need project written down before the day moves on. Milepost is a project milestone, the date it was promised, and whether it landed. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Milestones, and add a row. Each row is one project milestone tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Milepost screens, not a shared mock. The list shows saved rows. The form shows a new milestones entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Project, Milestone, Promised, Landed.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Project | `project` | string | free value |
| Milestone | `milestone` | string | free value |
| Promised | `promised` | date | free value |
| Landed | `landed` | bool | free value |

- **Project** (`project`) is the string a person fills when they are working in Milepost. On the Milestones screen it is not optional decoration. Example: Project 1.
- **Milestone** (`milestone`) is the string a person fills when they are working in Milepost. On the Milestones screen it is not optional decoration. Example: Milestone 1.
- **Promised** (`promised`) is the date a person fills when they are working in Milepost. On the Milestones screen it is not optional decoration. Example: 2026-12-02.
- **Landed** (`landed`) is the bool a person fills when they are working in Milepost. On the Milestones screen it is not optional decoration. Example: yes.

## Sample entries

| Project | Milestone | Promised | Landed |
| --- | --- | --- | --- |
| Project 1 | Milestone 1 | 2026-12-02 | yes |
| Project 2 | Milestone 2 | 2026-12-03 | no |
| Project 3 | Milestone 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many milestones rows exist.
3. Open **Milestones**.
4. Create a row. Start with **Project**.
5. Fill Milestone, Promised, Landed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Milepost does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on project milestone tracker.

## Later

- Export the `project_miles` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Milestone** falls due.
- Let two people share one Milepost login without overwriting each other's last edit.
- Add a quiet weekly email that lists open milestones rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

