# Metricboard

Metricboard names a performance metric, the owner, the number, and the period.

![List of Performance Metrics records in Metricboard](docs/screenshots/list.svg)

![New Metrics form in Metricboard](docs/screenshots/form.svg)

![Pocket view of Metricboard](docs/screenshots/pocket.svg)

Metricboard is the Performance Metrics for a person in Austin. The only working list in the admin is **Metrics**. Records live in `perf_metrics`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Metricboard when they need metric written down before the day moves on. Metricboard names a performance metric, the owner, the number, and the period. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Metrics, and add a row. Each row is one performance metrics entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Metricboard screens, not a shared mock. The list shows saved rows. The form shows a new metrics entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Metric, Owner, Number, Period.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Metric | `metric` | string | free value |
| Owner | `owner` | string | free value |
| Number | `number` | decimal | free value |
| Period | `period` | string | free value |

- **Metric** (`metric`) is the string a person fills when they are working in Metricboard. On the Metrics screen it is not optional decoration. Example: Metric 1.
- **Owner** (`owner`) is the string a person fills when they are working in Metricboard. On the Metrics screen it is not optional decoration. Example: Owner 1.
- **Number** (`number`) is the decimal a person fills when they are working in Metricboard. On the Metrics screen it is not optional decoration. Example: 18.50.
- **Period** (`period`) is the string a person fills when they are working in Metricboard. On the Metrics screen it is not optional decoration. Example: Period 1.

## Three saved records

| Metric | Owner | Number | Period |
| --- | --- | --- | --- |
| Metric 1 | Owner 1 | 18.50 | Period 1 |
| Metric 2 | Owner 2 | 36.50 | Period 2 |
| Metric 3 | Owner 3 | 54.50 | Period 3 |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many metrics rows exist.
3. Open **Metrics**.
4. Create a row. Start with **Metric**.
5. Fill Owner, Number, Period.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Metricboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on performance metrics.

## What ships next

- Export the `perf_metrics` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Owner** falls due.
- Let two people share one Metricboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open metrics rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

