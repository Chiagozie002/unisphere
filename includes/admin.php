<?php
/* ==========================================================================
   includes/admin.php — helpers for admin endpoints.
   ========================================================================== */
require_once __DIR__ . '/mailer.php';

/** Endpoint guard: administrators only. */
function require_admin(): array { return require_role(['admin']); }

/** Record an admin action for the dashboard's "Recent activity" list. */
function log_activity(PDO $pdo, int $adminId, string $action, string $detail): void
{
    $pdo->prepare('INSERT INTO activity_log (admin_id, action, detail) VALUES (?,?,?)')->execute([$adminId, $action, mb_substr($detail, 0, 255)]);
}

/** Random temporary password: 10 characters, always contains letters and digits, no look-alike characters. */
function generate_temp_password(): string
{
    $letters = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ'; $digits = '23456789'; $all = $letters . $digits;
    $chars = [$letters[random_int(0, strlen($letters) - 1)], $digits[random_int(0, strlen($digits) - 1)]];
    while (count($chars) < 10) $chars[] = $all[random_int(0, strlen($all) - 1)];
    for ($i = count($chars) - 1; $i > 0; $i--) { $j = random_int(0, $i); [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]]; }   // secure shuffle
    return implode('', $chars);
}
