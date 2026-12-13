# Week 3 Workshop — StudyNest Database Design & SQL

Database design, normalization (1NF–3NF), table creation, sample data, and SQL queries for the **StudyNest** Student Learning Resource Platform (5CS045).

> **Note:** Per Week 3 instructions, PHP is not connected to MySQL yet in this workshop.

## Files

- [schema.sql](schema.sql) — `CREATE TABLE` statements and sample `INSERT` data (`levels`, `courses`, `resources`)
- [queries.sql](queries.sql) — Saved `SELECT`, `INNER JOIN`, `LEFT JOIN`, `CREATE VIEW`, `GROUP BY`, and CTE (`WITH`) queries

## 1. Entities, Keys & Relationships

| Table | Primary Key | Foreign Key(s) | Purpose |
| --- | --- | --- | --- |
| `levels` | `level_id` | — | Stores course difficulty levels (`Beginner`, `Intermediate`, `Advanced`) |
| `courses` | `course_id` | `level_id` → `levels(level_id)` | Stores the 4 StudyNest courses from Week 2 |
| `resources` | `resource_id` | `course_id` → `courses(course_id)` | Stores study materials and media linked to each course |

- **Relationships:**
  - One `level` has many `courses` (`1:N`).
  - One `course` has many `resources` (`1:N`).

## 2. Normalization Summary

- **1NF (Atomic Values):** Every column stores a single value (`duration_weeks` is an integer `INT` rather than `"6 weeks"` text, and each resource is its own row rather than `resource1`, `resource2`, `resource3` columns).
- **2NF (Whole-Key Dependency):** All three tables use single-column primary keys (`level_id`, `course_id`, `resource_id`), so every non-key attribute depends on the full primary key with no partial dependencies.
- **3NF (No Transitive Dependency):** `level_name` and `level_description` depend on `level_id` rather than `course_id`, so they are stored in `levels` instead of being repeated in `courses`. Similarly, course attributes remain in `courses` rather than being duplicated in `resources`.

## 3. Running in phpMyAdmin

1. Log in to **phpMyAdmin** on the BIC student server and open your named project database.
2. Open the **SQL** tab (or **Import**) and run `schema.sql` to create the tables and insert sample records (`Networking` intentionally has 0 resources so `INNER JOIN` vs `LEFT JOIN` differences are visible).
3. Run the queries in `queries.sql` in the **SQL** tab to test:
   - `INNER JOIN` vs `LEFT JOIN` (`Networking` shows `NULL` in `LEFT JOIN`)
   - `course_resources_view` (`CREATE OR REPLACE VIEW` + `SELECT * FROM course_resources_view`)
   - `GROUP BY` aggregations (`COUNT`, `SUM`, `AVG`)
   - Common Table Expressions (`WITH ResourceCounts AS (...)`)

## 4. Ready for Week 4

- Completed normalized database (`levels`, `courses`, `resources`)
- Working tables and relationships (1:N, 1:N via foreign keys)
- Sample data, including an unmatched case (`Networking`) for JOIN comparison
- Tested SQL queries (SELECT, JOIN, VIEW, GROUP BY, CTE)
- Saved SQL/schema files in this folder, ready to connect to PHP in Week 4
