# Billtap

Billtap remembers a bill, the day it is due, the amount, and whether you already paid.

![List of Bill Reminder records in Billtap](docs/screenshots/list.svg)

![New Bills form in Billtap](docs/screenshots/form.svg)

![Pocket view of Billtap](docs/screenshots/pocket.svg)

Billtap is the Bill Reminder for a person in Taipei. The only working list in the admin is **Bills**. Records live in `bill_dues`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Billtap when they need bill written down before the day moves on. Billtap remembers a bill, the day it is due, the amount, and whether you already paid. The city on the home page is Taipei because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Bills, and add a row. Each row is one bill reminder entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Billtap screens, not a shared mock. The list shows saved rows. The form shows a new bills entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Bill, Due, Amount, Paid.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Bill | `bill` | string | free value |
| Due | `due_on` | date | free value |
| Amount | `amount` | decimal | free value |
| Paid | `paid` | bool | free value |
| Account | `account` | string | free value |

- **Bill** (`bill`) is the string a person fills when they are working in Billtap. On the Bills screen it is not optional decoration. Example: Bill 1.
- **Due** (`due_on`) is the date a person fills when they are working in Billtap. On the Bills screen it is not optional decoration. Example: 2026-12-02.
- **Amount** (`amount`) is the decimal a person fills when they are working in Billtap. On the Bills screen it is not optional decoration. Example: 18.50.
- **Paid** (`paid`) is the bool a person fills when they are working in Billtap. On the Bills screen it is not optional decoration. Example: yes.
- **Account** (`account`) is the string a person fills when they are working in Billtap. On the Bills screen it is not optional decoration. Example: Account 1.

## A worked week

| Bill | Due | Amount | Paid | Account |
| --- | --- | --- | --- | --- |
| Bill 1 | 2026-12-02 | 18.50 | yes | Account 1 |
| Bill 2 | 2026-12-03 | 36.50 | no | Account 2 |
| Bill 3 | 2026-12-04 | 54.50 | yes | Account 3 |

Read the first row as a real entry a person in Taipei would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many bills rows exist.
3. Open **Bills**.
4. Create a row. Start with **Bill**.
5. Fill Due, Amount, Paid, Account.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Billtap does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on bill reminder.

## Road ahead

- Export the `bill_dues` table when a person asks for their own copy.
- Remind Taipei users the day before a dated **Due** falls due.
- Let two people share one Billtap login without overwriting each other's last edit.
- Add a quiet weekly email that lists open bills rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

