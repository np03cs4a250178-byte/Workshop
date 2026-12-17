<?php
function formatDuration($weeks) {
     return $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    $result = [];

    foreach ($courses as $course) {
        if ($course["category"]["Level"] == $level) {
            $result[] = $course;
        }
    }

    return $result;
}

function getCourseSummaries($courses) {
    $summaries = [];

    foreach ($courses as $course) {
        $summaries[] = $course["title"] . " (" . $course["category"]["Length"] . " weeks)";
    }

    return $summaries;
}
function getTotalWeeks($courses) {
    $total = 0;

    foreach ($courses as $course) {
        $total += $course["category"]["Length"];
    }

    return $total;
}
?>