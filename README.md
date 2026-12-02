# Gurudwaranear

Gurudwaranear lists a gurdwara, the city, the diwan time, and whether langar is served every day.

![List in Gurudwaranear](docs/screenshots/list.svg)

![Form in Gurudwaranear](docs/screenshots/form.svg)

![Pocket view of Gurudwaranear](docs/screenshots/pocket.svg)

Gurudwaranear is a Sikhism desk for **Gurdwara Finder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Gurdwaras** and **Families**.

## December 2026

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Gurudwaranear, that week is not a banner. You open **Gurdwaras** and write **Gurdwara** while the date is still true. Gurudwaranear lists a gurdwara, the city, the diwan time, and whether langar is served every day.

## How it looks

The three pictures are this product. The list shows saved gurdwaras rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Gurdwara | `gurdwara_name` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Diwan | `diwan_time` | string | written by the steward |
| Langar daily | `langar_daily` | bool | written by the steward |
| Checked | `checked_on` | date | written by the steward |
| Visited | `visited` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Gurdwara.** On the Gurdwaras form this is the string a steward fills for Gurudwaranear. A saved example from the seeder looks like: Gurdwara 1.

**City.** On the Gurdwaras form this is the string a steward fills for Gurudwaranear. A saved example from the seeder looks like: City 1.

**Diwan.** On the Gurdwaras form this is the string a steward fills for Gurudwaranear. A saved example from the seeder looks like: Diwan 1.

**Langar daily.** On the Gurdwaras form this is the bool a steward fills for Gurudwaranear. A saved example from the seeder looks like: yes.

**Checked.** On the Gurdwaras form this is the date a steward fills for Gurudwaranear. A saved example from the seeder looks like: 2026-12-02.

**Visited.** On the Gurdwaras form this is the bool a steward fills for Gurudwaranear. A saved example from the seeder looks like: yes.

**Note.** On the Gurdwaras form this is the text a steward fills for Gurudwaranear. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Gurdwara | City | Diwan | Langar daily | Checked | Visited | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Gurdwara 1 | City 1 | Diwan 1 | yes | 2026-12-02 | yes | Notes for note on record 1. |
| Gurdwara 2 | City 2 | Diwan 2 | no | 2026-12-03 | no | Notes for note on record 2. |
| Gurdwara 3 | City 3 | Diwan 3 | yes | 2026-12-04 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Gurdwaras can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts gurdwaras rows and families.
3. Open **Gurdwaras**. Edit a seeded row or create one.
4. Fill Gurdwara, City, Diwan, Langar daily, Checked, Visited, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Gurudwaranear does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `gurdwara_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **City** falls due.
- Let two people edit the same Gurudwaranear row without overwriting each other’s last note.
- Keep a weekly digest that lists open gurdwaras rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

