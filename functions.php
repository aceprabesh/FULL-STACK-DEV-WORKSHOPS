<?php

/**
 * Formats a week count as "1 week" or "<n> weeks".
 */
function formatDuration($weeks) {
  $weeks = (int) $weeks;
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Filters a list of courses to those matching the given difficulty level.
 */
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

/**
 * Maps each course to a "Title (Length)" summary line.
 */
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

/**
 * Sums the duration (in weeks) across all given courses.
 */
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
