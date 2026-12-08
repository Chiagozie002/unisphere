<?php
/* ==========================================================================
   includes/auth-check.php — guard for protected PAGES (endpoints use require_role()).
   Usage at the top of a dashboard page:  require_page_role(['business']);
   ========================================================================== */
function require_page_role(array $roles): array
{
    // Design-preview only (DEMO_PREVIEW=true AND database down): pretend to be a logged-in user so pages can be viewed.
    if (DEMO_PREVIEW && db() === null && !current_user()) $_SESSION['user'] = ['id' => 0, 'role' => $roles[0], 'full_name' => 'Demo User', 'email' => 'demo@example.com', 'must_change' => 0];
    $u = current_user();
    if (!$u || !in_array($u['role'], $roles, true)) {
        $login = ['business' => 'business-login', 'lecturer' => 'lecturer-login', 'admin' => 'admin-login'][$roles[0]] ?? 'business-login';
        header('Location: ' . BASE_URL . '/auth/' . $login . '.php'); exit;
    }
    // Lecturers created by the admin must replace their temporary password first.
    if ($u['role'] === 'lecturer' && $u['must_change'] && basename($_SERVER['SCRIPT_NAME']) !== 'change-password.php') {
        header('Location: ' . BASE_URL . '/auth/change-password.php'); exit;
    }
    return $u;
}
