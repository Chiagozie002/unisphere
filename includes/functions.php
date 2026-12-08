<?php
/* ==========================================================================
   includes/functions.php — shared helpers.
   ========================================================================== */

/** Escape output to prevent XSS. Use on every dynamic value in HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Send the standard JSON envelope {success, message, data} and stop. */
function json_response(bool $success, string $message, array $data = [], int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => (object) $data]);
    exit;
}

/** Endpoint guard: only accept the given HTTP method. */
function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        json_response(false, 'Method not allowed.', [], 405);
    }
}

/** Read a JSON request body (falls back to $_POST for FormData requests). */
function request_input(): array
{
    $raw = file_get_contents('php://input');
    $json = json_decode($raw ?: '', true);
    return is_array($json) ? $json : $_POST;
}

// ---- CSRF protection ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

/** Endpoint guard: token must arrive in the X-CSRF-Token header. */
function csrf_verify(): void
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$sent || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        json_response(false, 'Your session expired. Please refresh the page.', [], 419);
    }
}

// ---- Auth helpers (roles: business | lecturer | admin) ----
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Endpoint guard: logged in and holding one of the allowed roles. */
function require_role(array $roles): array
{
    $user = current_user();
    if (!$user) json_response(false, 'Please log in to continue.', [], 401);
    if (!in_array($user['role'], $roles, true)) json_response(false, 'You do not have permission to do that.', [], 403);
    return $user;
}

/* ==========================================================================
   AUTH HELPERS (Phase 3)
   ========================================================================== */

/** Password policy (mirrored in auth.js): 8+ chars with at least one letter and one number. */
function valid_password(string $p): bool
{
    return strlen($p) >= 8 && preg_match('/[A-Za-z]/', $p) && preg_match('/\d/', $p);
}

/** Normalise a Nigerian phone number to 234XXXXXXXXXX, or null if invalid (used for WhatsApp links). */
function normalise_phone(string $v): ?string
{
    $d = preg_replace('/\D/', '', $v);
    if (str_starts_with($d, '234')) $d = substr($d, 3); elseif (str_starts_with($d, '0')) $d = substr($d, 1);
    return preg_match('/^[789]\d{9}$/', $d) ? '234' . $d : null;
}

function client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }

/** Where each role lands after login. */
function role_home(string $role): string { return BASE_URL . '/' . $role . '/dashboard.php'; }

/** Start an authenticated session. Regenerates the session ID (prevents session fixation) and the CSRF token. */
function login_user(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $u['id'], 'role' => $u['role'], 'full_name' => $u['full_name'], 'email' => $u['email'],
                         'must_change' => (int) $u['must_change_password']];
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// ---- Login rate limiting ----
function login_throttled(PDO $pdo, string $email): bool
{
    $q = 'SELECT COUNT(*) FROM login_attempts WHERE %s AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)';
    $a = $pdo->prepare(sprintf($q, 'email=?')); $a->execute([$email, LOGIN_WINDOW_MIN]);
    $b = $pdo->prepare(sprintf($q, 'ip=?'));    $b->execute([client_ip(), LOGIN_WINDOW_MIN]);
    return (int) $a->fetchColumn() >= LOGIN_MAX_FAILS || (int) $b->fetchColumn() >= LOGIN_MAX_FAILS_IP;
}
function record_failed_login(PDO $pdo, string $email): void { $pdo->prepare('INSERT INTO login_attempts (email, ip) VALUES (?,?)')->execute([$email, client_ip()]); }
function clear_failed_logins(PDO $pdo, string $email): void { $pdo->prepare('DELETE FROM login_attempts WHERE email=?')->execute([$email]); }

/** Shared credential check for login endpoints. Returns the user row or sends a JSON error. */
function authenticate(PDO $pdo, array $roles, string $email, string $password): array
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') json_response(false, 'Please enter your email and password.', [], 422);
    if (login_throttled($pdo, $email)) json_response(false, 'Too many failed attempts. Please try again in ' . LOGIN_WINDOW_MIN . ' minutes.', [], 429);

    $in = implode(',', array_fill(0, count($roles), '?'));
    $st = $pdo->prepare("SELECT * FROM users WHERE email=? AND role IN ($in) AND deleted_at IS NULL");
    $st->execute(array_merge([$email], $roles));
    $u = $st->fetch();

    // Always run password_verify (even for unknown emails) so response time doesn't reveal which emails exist.
    $hash = $u['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
    if (!password_verify($password, $hash) || !$u) {
        record_failed_login($pdo, $email);
        json_response(false, 'Invalid email or password.', [], 401);      // same message either way
    }
    if (in_array($u['status'], ['inactive', 'rejected'], true)) json_response(false, 'This account is not active. Please contact support.', [], 403);
    clear_failed_logins($pdo, $email);
    return $u;
}

/** The logged-in business owner's business row. The business is ALWAYS derived from the session, never from the request,
    so a user cannot touch another business by changing an ID. */
function my_business(PDO $pdo, int $userId): array
{
    $st = $pdo->prepare('SELECT * FROM businesses WHERE user_id=? AND deleted_at IS NULL');
    $st->execute([$userId]);
    $row = $st->fetch();
    if (!$row) json_response(false, 'Business profile not found.', [], 404);
    return $row;
}

/** Lecturer endpoints: lecturer role AND the temporary password must already be replaced. */
function require_lecturer(): array
{
    $u = require_role(['lecturer']);
    if (!empty($u['must_change'])) json_response(false, 'Please change your temporary password first.', [], 403);
    return $u;
}
