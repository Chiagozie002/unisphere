<?php
/* ==========================================================================
   tools/expire-scholarships.php — SCHEDULED TASK (command line only).
   Marks scholarships whose deadline has passed as 'expired' (kept for admin reference, hidden from the public).
   cPanel cron (daily):  0 1 * * *  /usr/bin/php /home/USER/public_html/unisphere/tools/expire-scholarships.php
   Public queries also check the deadline, so nothing expired is ever shown even before this runs.
   ========================================================================== */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/app.php';
$pdo = db() ?? exit("Database unavailable.\n");
$n = $pdo->exec("UPDATE scholarships SET status='expired' WHERE status='active' AND deadline < CURDATE()");
echo "Expired $n scholarship(s).\n";
