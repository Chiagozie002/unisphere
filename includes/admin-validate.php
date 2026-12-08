<?php
/* includes/admin-validate.php — shared validators for admin save endpoints. Each sends a JSON error on bad input. */

/** A newline-separated list (eligibility requirements, directions): trimmed items, max 15, each up to 200 chars. */
function clean_list(string $raw): string
{
    $items = array_values(array_filter(array_map('trim', preg_split('/\R/', $raw)), fn($i) => $i !== ''));
    if (count($items) > 15) json_response(false, 'Please use at most 15 list items.', [], 422);
    foreach ($items as $i) if (mb_strlen($i) > 200) json_response(false, 'Each list item must be 200 characters or fewer.', [], 422);
    return implode("\n", $items);
}

/** http(s) URL only (blocks javascript: and other schemes). */
function clean_url(string $url, string $label): string
{
    $url = trim($url);
    if (mb_strlen($url) > 500 || !filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) json_response(false, "Enter a valid $label (starting with http:// or https://).", [], 422);
    return $url;
}

/** True when the request carries a real uploaded file in $_FILES[$field]. */
function has_upload(string $field): bool { return !empty($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE; }
