<?php
/* ==========================================================================
   tools/create-admin.php — CREATE THE FIRST ADMIN (command line only).
   Run:  php tools/create-admin.php "Full Name" admin@email.com "StrongPass123"
   Delete or protect this folder after use.
   ========================================================================== */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/app.php';
[$_, $name, $email, $pass] = array_pad($argv, 4, '');
if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !valid_password($pass)) { fwrite(STDERR, "Usage: php tools/create-admin.php \"Name\" email \"Password (8+, letter+number)\"\n"); exit(1); }
$pdo = db() ?? exit("Database unavailable.\n");
$pdo->prepare("INSERT INTO users (role, full_name, email, password_hash, status) VALUES ('admin',?,?,?, 'active')")->execute([$name, strtolower($email), password_hash($pass, PASSWORD_DEFAULT)]);
echo "Admin created: $email\n";
