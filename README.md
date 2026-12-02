# Sevagoal

Sevagoal writes one aim for the month in nitnem or seva, the proof you will accept, and the Sunday you review it.

![List in Sevagoal](docs/screenshots/list.svg)

![Form in Sevagoal](docs/screenshots/form.svg)

![Pocket view of Sevagoal](docs/screenshots/pocket.svg)

Sevagoal is a Sikhism desk for **Sikh Goals Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Aims** and **Families**.

## The practice

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Sevagoal, that week is not a banner. You open **Aims** and write **Aim** while the date is still true. Sevagoal writes one aim for the month in nitnem or seva, the proof you will accept, and the Sunday you review it.

## Visuals

The three pictures are this product. The list shows saved aims rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Aim | `aim_name` | string | written by the steward |
| Review Sunday | `review_on` | date | written by the steward |
| Proof | `proof` | string | written by the steward |
| Seen | `seen` | bool | written by the steward |
| Weeks | `weeks` | int | written by the steward |
| Limb | `limb` | select | nitnem, seva, gurbani, family, work |
| Review | `review` | text | written by the steward |

**Aim.** On the Aims form this is the string a steward fills for Sevagoal. A saved example from the seeder looks like: Aim 1.

**Review Sunday.** On the Aims form this is the date a steward fills for Sevagoal. A saved example from the seeder looks like: 2026-12-02.

**Proof.** On the Aims form this is the string a steward fills for Sevagoal. A saved example from the seeder looks like: Proof 1.

**Seen.** On the Aims form this is the bool a steward fills for Sevagoal. A saved example from the seeder looks like: yes.

**Weeks.** On the Aims form this is the int a steward fills for Sevagoal. A saved example from the seeder looks like: 3.

**Limb.** On the Aims form this is the select a steward fills for Sevagoal. A saved example from the seeder looks like: nitnem.

**Review.** On the Aims form this is the text a steward fills for Sevagoal. A saved example from the seeder looks like: Notes for review on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Aim | Review Sunday | Proof | Seen | Weeks | Limb | Review |
| --- | --- | --- | --- | --- | --- | --- |
| Aim 1 | 2026-12-02 | Proof 1 | yes | 3 | nitnem | Notes for review on record 1. |
| Aim 2 | 2026-12-03 | Proof 2 | no | 7 | seva | Notes for review on record 2. |
| Aim 3 | 2026-12-04 | Proof 3 | yes | 11 | gurbani | Notes for review on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Aims can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts aims rows and families.
3. Open **Aims**. Edit a seeded row or create one.
4. Fill Aim, Review Sunday, Proof, Seen, Weeks, Limb, Review.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Sevagoal does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `seva_aims` when a household asks for its own copy.
- Remind stewards the day before a dated **Review Sunday** falls due.
- Let two people edit the same Sevagoal row without overwriting each other’s last note.
- Keep a weekly digest that lists open aims rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

