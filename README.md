# Studyblock

Studyblock places a subject on a date for a number of minutes, with the chapter.

![List of Study Planner records in Studyblock](docs/screenshots/list.svg)

![New Study form in Studyblock](docs/screenshots/form.svg)

![Pocket view of Studyblock](docs/screenshots/pocket.svg)

Studyblock is the Study Planner for a person in Accra. The only working list in the admin is **Study**. Records live in `study_blocks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Studyblock when they need date written down before the day moves on. Studyblock places a subject on a date for a number of minutes, with the chapter. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Study, and add a row. Each row is one study planner entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Studyblock screens, not a shared mock. The list shows saved rows. The form shows a new study entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Subject, Minutes, Chapter.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Subject | `subject` | string | free value |
| Minutes | `minutes` | int | free value |
| Chapter | `chapter` | string | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Studyblock. On the Study screen it is not optional decoration. Example: 2026-12-02.
- **Subject** (`subject`) is the string a person fills when they are working in Studyblock. On the Study screen it is not optional decoration. Example: Subject 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Studyblock. On the Study screen it is not optional decoration. Example: 3.
- **Chapter** (`chapter`) is the string a person fills when they are working in Studyblock. On the Study screen it is not optional decoration. Example: Chapter 1.

## A worked week

| Date | Subject | Minutes | Chapter |
| --- | --- | --- | --- |
| 2026-12-02 | Subject 1 | 3 | Chapter 1 |
| 2026-12-03 | Subject 2 | 7 | Chapter 2 |
| 2026-12-04 | Subject 3 | 11 | Chapter 3 |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many study rows exist.
3. Open **Study**.
4. Create a row. Start with **Date**.
5. Fill Subject, Minutes, Chapter.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Studyblock does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on study planner.

## Road ahead

- Export the `study_blocks` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Subject** falls due.
- Let two people share one Studyblock login without overwriting each other's last edit.
- Add a quiet weekly email that lists open study rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

