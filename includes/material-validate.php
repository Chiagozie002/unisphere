<?php
/* includes/material-validate.php — shared field validation for upload and edit. Returns clean values or sends a JSON error. */
function validate_material(array $in): array
{
    $m = ['title' => trim($in['title'] ?? ''), 'course_title' => trim($in['course_title'] ?? ''), 'course_code' => strtoupper(trim($in['course_code'] ?? '')),
          'level' => (int) ($in['level'] ?? 0), 'description' => trim($in['description'] ?? '')];
    if (mb_strlen($m['title']) < 3 || mb_strlen($m['title']) > 160)               json_response(false, 'Material title must be 3-160 characters.', [], 422);
    if (mb_strlen($m['course_title']) < 2 || mb_strlen($m['course_title']) > 160) json_response(false, 'Please enter the course title.', [], 422);
    if (!preg_match('/^[A-Z0-9 -]{3,20}$/', $m['course_code']))                    json_response(false, 'Enter a valid course code (e.g. ENG 101).', [], 422);
    if (!in_array($m['level'], [100, 200, 300, 400, 500], true))                  json_response(false, 'Please choose an academic level.', [], 422);
    if (mb_strlen($m['description']) > 500)                                       json_response(false, 'Description must be 500 characters or fewer.', [], 422);
    return $m;
}
