<?php
/* change-password.php — authentication page. Inherits the site theme; has no theme toggle. */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php'; $u = require_page_role(['business', 'lecturer', 'admin']); $pageTitle = 'Change Password';
$hideNav = true; $navClass = 'auth-page'; $pageScripts = ['auth.js'];
include __DIR__ . '/../includes/header.php';
?>
<main class="us-auth"><div class="us-auth-card">
  <h1 class="text-center mb-1">Change Password</h1>
  <p class="text-muted text-center small mb-4"><?= $u['must_change'] ? 'For your security, replace your temporary password before continuing.' : 'Choose a new password for your account.' ?></p>
  <form data-endpoint="auth/change-password.php" novalidate>
<div class="mb-3"><label for="c-cur">Current password</label><div class="us-pw"><input id="c-cur" name="current_password" type="password" class="us-input" autocomplete="current-password"  required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
<div class="mb-3"><label for="c-new">New password</label><div class="us-pw"><input id="c-new" name="new_password" type="password" class="us-input" autocomplete="new-password" data-strong required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
<div class="mb-3"><label for="c-new2">Confirm new password</label><div class="us-pw"><input id="c-new2" name="confirm_password" type="password" class="us-input" autocomplete="new-password" data-match="#c-new" required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
    <p class="small text-muted">Use 8+ characters with a letter and a number.</p>
    <button class="btn us-btn-primary w-100" type="submit">Update Password</button>
  </form>
</div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
