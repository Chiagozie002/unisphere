<?php
/* ==========================================================================
   config/constants.php — edit these values for your hosting environment.
   ========================================================================== */

// ---- Database credentials (never exposed to the frontend) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'unisphere');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- Application ----
define('APP_NAME', 'UniSphere');
define('BASE_URL', '/unisphere');          // Folder the site lives in, no trailing slash ('' if in web root)
define('APP_DEBUG', false);                // true = log extra detail (never shown to users)

// ---- Ranking (used in Phase 2) ----
// Weighted rating: (v / (v + m)) * R + (m / (v + m)) * C
// v = business review count, R = business average, C = global average,
// m = minimum reviews needed before a business's own average dominates.
define('RANK_MIN_REVIEWS', 5);

// ---- Authentication (Phase 3) ----
define('LOGIN_MAX_FAILS', 5);        // failed logins per email before lockout
define('LOGIN_MAX_FAILS_IP', 20);    // failed logins per IP (higher: campus networks share IPs)
define('LOGIN_WINDOW_MIN', 15);      // lockout window in minutes
define('OTP_TTL_MIN', 10);           // admin OTP lifetime
define('OTP_MAX_ATTEMPTS', 5);       // wrong codes allowed per OTP
define('OTP_MAX_RESENDS', 3);        // resends allowed per login
define('OTP_RESEND_WAIT_SEC', 60);   // minimum seconds between sends
define('MAIL_FROM', 'no-reply@unisphere.local');   // change to your domain's address

// ---- Business dashboard (Phase 4) ----
define('PRODUCT_LIMIT', 6);          // max products per business (also enforced in add-product.php)
define('IMAGE_MAX_MB', 3);           // max image upload size
define('DEMO_PREVIEW', false);       // true = dashboards show demo data when the database is unreachable (design preview only!)

// ---- Lecturer dashboard (Phase 5) ----
define('APP_URL', 'http://localhost' . BASE_URL);   // absolute site URL used in emailed links. SET THIS to your real domain
define('FILE_MAX_MB', 10);                           // max academic file size
define('EMAIL_VERIFY_TTL_HOURS', 24);
