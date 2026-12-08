<?php
/* ==========================================================================
   config/database.php — PDO connection.
   db() returns a PDO object, or NULL if MySQL is unreachable. Endpoints and
   pages must handle NULL so the frontend can fall back to its demo data.
   ========================================================================== */

function db(): ?PDO
{
    static $pdo = false;                       // false = not tried yet
    if ($pdo !== false) return $pdo;

    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw on SQL errors
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
            ]
        );
    } catch (PDOException $e) {
        error_log('[UniSphere] DB connection failed: ' . $e->getMessage()); // log only, never show
        $pdo = null;
    }
    return $pdo;
}
