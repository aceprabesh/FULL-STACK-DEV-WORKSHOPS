<?php

/**
 * Formats a week count as "1 week" or "<n> weeks".
 */
function formatDuration($weeks) {
  $weeks = (int) $weeks;
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Turns a course's stored image_path into a src attribute.
 * Seed courses store a path like "images/laptop.jpg".
 * Uploaded courses store just a filename, which lives in uploads/.
 */
function courseImageUrl($imagePath) {
  if (empty($imagePath)) {
    return null;
  }
  if (str_contains($imagePath, "/")) {
    return $imagePath;
  }
  return "uploads/" . $imagePath;
}
