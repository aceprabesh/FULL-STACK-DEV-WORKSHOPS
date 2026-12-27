-- 5CS045 Week 4 Workshop: schema change needed for PHP CRUD + image upload
-- Run this once in phpMyAdmin, after schema.sql, before using the Week 4 pages.
-- Without it, adding a course with no image fails because image_path/image_alt
-- are NOT NULL in the Week 3 schema.

ALTER TABLE courses
  MODIFY image_path VARCHAR(255) NULL,
  MODIFY image_alt VARCHAR(255) NULL;
