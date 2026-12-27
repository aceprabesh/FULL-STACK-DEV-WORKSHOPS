-- 5CS045 Week 3 Workshop: Saved SQL Queries
-- Run these in phpMyAdmin after executing schema.sql.

-- =========================================================
-- Basic verification SELECT queries
-- =========================================================
SELECT * FROM levels;
SELECT * FROM courses;
SELECT * FROM resources;

-- =========================================================
-- Task 5: JOIN Queries (INNER JOIN vs LEFT JOIN)
-- =========================================================

-- 5.1 INNER JOIN: returns only courses that have matching resources
-- (Notice Networking does not appear because it has no resources yet.)
SELECT
  r.resource_id,
  r.title AS resource_title,
  r.resource_type,
  c.title AS course_title,
  l.level_name,
  c.duration_weeks
FROM resources r
INNER JOIN courses c ON r.course_id = c.course_id
INNER JOIN levels l ON c.level_id = l.level_id
ORDER BY c.course_id, r.resource_id;

-- 5.2 LEFT JOIN: keeps all courses, even those with no resources
-- (Networking appears with NULL for resource_title and resource_type.)
SELECT
  c.course_id,
  c.title AS course_title,
  r.title AS resource_title,
  r.resource_type
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id
ORDER BY c.course_id, r.resource_id;

-- =========================================================
-- Task 6: Create a View and Query It
-- =========================================================

CREATE OR REPLACE VIEW course_resources_view AS
SELECT
  c.course_id,
  c.title AS course_title,
  l.level_name,
  c.duration_weeks,
  r.resource_id,
  r.title AS resource_title,
  r.resource_type
FROM courses c
INNER JOIN levels l ON c.level_id = l.level_id
INNER JOIN resources r ON c.course_id = r.course_id;

SELECT * FROM course_resources_view;

-- =========================================================
-- Task 7: Aggregation and GROUP BY
-- =========================================================

-- 7.1 Count how many resources each course has (including 0 for Networking)
SELECT
  c.course_id,
  c.title AS course_title,
  COUNT(r.resource_id) AS resource_count
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id
GROUP BY c.course_id, c.title
ORDER BY c.course_id;

-- 7.2 Summarize course count, total weeks, and average length per difficulty level
SELECT
  l.level_name,
  COUNT(c.course_id) AS total_courses,
  SUM(c.duration_weeks) AS total_weeks,
  ROUND(AVG(c.duration_weeks), 1) AS avg_weeks
FROM levels l
INNER JOIN courses c ON l.level_id = c.level_id
GROUP BY l.level_id, l.level_name;

-- =========================================================
-- Task 8: Common Table Expression (CTE)
-- =========================================================

-- 8.1 Use a CTE to count resources per course, then list all courses sorted by coverage
WITH ResourceCounts AS (
  SELECT
    c.course_id,
    c.title AS course_title,
    c.duration_weeks,
    COUNT(r.resource_id) AS resource_count
  FROM courses c
  LEFT JOIN resources r ON c.course_id = r.course_id
  GROUP BY c.course_id, c.title, c.duration_weeks
)
SELECT
  course_id,
  course_title,
  duration_weeks,
  resource_count
FROM ResourceCounts
ORDER BY resource_count DESC, course_id ASC;

-- 8.2 Use a CTE to find courses that currently have no resources attached
WITH ResourceCounts AS (
  SELECT
    c.course_id,
    c.title AS course_title,
    COUNT(r.resource_id) AS resource_count
  FROM courses c
  LEFT JOIN resources r ON c.course_id = r.course_id
  GROUP BY c.course_id, c.title
)
SELECT
  course_id,
  course_title,
  resource_count
FROM ResourceCounts
WHERE resource_count = 0;
