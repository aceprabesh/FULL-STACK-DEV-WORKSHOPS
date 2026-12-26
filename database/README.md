# Week 4 Workshop — Connect and CRUD

Connects the StudyNest `courses` table (from Week 3) to PHP with PDO, and adds
create, read, update and delete pages, plus secure image upload, search,
filter and pagination.

## Files

- [schema.sql](schema.sql) — the Week 3 schema (`levels`, `courses`, `resources`), unchanged
- [alter_week4.sql](alter_week4.sql) — run this after `schema.sql`; it makes `image_path`/`image_alt`
  nullable so a new course can be added without a photo yet
- [queries.sql](queries.sql) — the saved SELECT/JOIN/VIEW/GROUP BY/CTE queries from Week 3

## Setup order

1. Run `schema.sql` in phpMyAdmin (creates and seeds `levels`, `courses`, `resources`).
2. Run `alter_week4.sql` (relaxes the two `NOT NULL` image columns).
3. Fill in `config.php` (copied from the template, never committed) with your own
   student username and password.

## Field mapping used in the PHP pages

`MainTable` in the workshop instructions is `courses`:

| Workshop placeholder | Real column |
| --- | --- |
| `MainID` | `course_id` |
| `MainTitle` | `title` |
| `MainDescription` | `description` |
| `MainImage` | `image_path` (+ `image_alt`) |
| `RelatedID` / filter column | `level_id` |
| `RelatedName` | `level_name` (joined from `levels`) |

`image_path` stores either a shared seed path like `images/laptop.jpg`, or just a
filename for an uploaded image living in `uploads/` — `functions.php` tells the two
apart by checking for a `/` in the stored value, so deleting/replacing an uploaded
image never touches the shared seed images.
