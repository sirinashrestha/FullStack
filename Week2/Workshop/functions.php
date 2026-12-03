<?php
// Only functions in this file: no HTML, no data, no output.

// number -> text: 6 becomes "6 weeks", 1 becomes "1 week"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// list + level name -> shorter list (array_filter keeps some)
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// list -> list of text lines "Title (6 weeks)" (array_map changes each one)
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
    $courses
  );
}

// list -> one number (array_reduce adds them up)
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}