<?php
/* auth/logout.php — destroys the session completely and returns to the homepage. */
require_once __DIR__ . '/../config/app.php';
$_SESSION = [];
if (ini_get('session.use_cookies')) { $p = session_get_cookie_params(); setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']); }
session_destroy();
header('Location: ' . BASE_URL . '/index.php?logged_out=1'); exit;
