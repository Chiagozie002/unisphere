<?php
/* lecturer-login.php — authentication page. Inherits the site theme; has no theme toggle. */
require_once __DIR__ . '/../config/app.php';
if (current_user()) { header('Location: ' . role_home(current_user()['role'])); exit; } $pageTitle = 'Lecturer Login';
$hideNav = true; $navClass = 'auth-page'; $pageScripts = ['auth.js'];
include __DIR__ . '/../includes/header.php';
?>
<main class="us-auth"><div class="us-auth-card">
  <h1 class="text-center mb-1">Lecturer Login</h1>
  <p class="text-muted text-center small mb-4">Lecturer accounts are created by the administrator. Use the temporary password sent to your email.</p>
  <form data-endpoint="auth/login.php" novalidate>
    <input type="hidden" name="role" value="lecturer">
    <div class="mb-3"><label for="l-email">Email</label><input id="l-email" name="email" type="email" class="us-input" autocomplete="email" required><div class="invalid-feedback"></div></div>
<div class="mb-3"><label for="l-pass">Password</label><div class="us-pw"><input id="l-pass" name="password" type="password" class="us-input" autocomplete="current-password"  required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
    <button class="btn us-btn-primary w-100" type="submit">Login</button>
  </form>
</div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
