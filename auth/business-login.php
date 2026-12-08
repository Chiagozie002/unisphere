<?php
/* business-login.php — authentication page. Inherits the site theme; has no theme toggle. */
require_once __DIR__ . '/../config/app.php';
if (current_user()) { header('Location: ' . role_home(current_user()['role'])); exit; } $pageTitle = 'Business Account';
$hideNav = true; $navClass = 'auth-page'; $pageScripts = ['auth.js'];
include __DIR__ . '/../includes/header.php';
?>
<main class="us-auth"><div class="us-auth-card wide">
  <h1 class="text-center mb-1">Business Account</h1>
  <p class="text-muted text-center small mb-4">Showcase your student business on UniSphere.</p>

  <!-- JS toggle between the two forms -->
  <div class="us-toggle"><button type="button" class="active" data-tab="login">Login</button><button type="button" data-tab="signup">Sign Up</button></div>

  <!-- LOGIN -->
  <form id="tab-login" data-endpoint="auth/login.php" novalidate>
    <input type="hidden" name="role" value="business">
    <div class="mb-3"><label for="l-email">Email</label><input id="l-email" name="email" type="email" class="us-input" autocomplete="email" required><div class="invalid-feedback"></div></div>
<div class="mb-3"><label for="l-pass">Password</label><div class="us-pw"><input id="l-pass" name="password" type="password" class="us-input" autocomplete="current-password"  required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
    <button class="btn us-btn-primary w-100" type="submit">Login</button>
  </form>

  <!-- SIGN UP (creates a Pending account) -->
  <form id="tab-signup" data-endpoint="auth/register-business.php" data-after="login" novalidate hidden>
    <div class="row g-3">
      <div class="col-md-6"><label for="s-name">Full name</label><input id="s-name" name="full_name" class="us-input" minlength="2" required><div class="invalid-feedback"></div></div>
      <div class="col-md-6"><label for="s-email">Email</label><input id="s-email" name="email" type="email" class="us-input" required><div class="invalid-feedback"></div></div>
      <div class="col-md-6"><label for="s-phone">WhatsApp phone</label><input id="s-phone" name="phone" type="tel" class="us-input" placeholder="0801 234 5678" data-phone required><div class="invalid-feedback"></div></div>
      <div class="col-md-6"><label for="s-bname">Business name</label><input id="s-bname" name="business_name" class="us-input" minlength="2" required><div class="invalid-feedback"></div></div>
      <div class="col-12"><label for="s-cat">Category</label><select id="s-cat" name="category_id" class="us-input" required><option value="">Loading categories...</option></select><div class="invalid-feedback"></div></div>
      <div class="col-12"><label for="s-desc">Business description</label><textarea id="s-desc" name="description" rows="3" class="us-input" minlength="10" maxlength="600" required></textarea><div class="invalid-feedback"></div></div>
      <div class="col-md-6"><label for="s-pass">Password</label><div class="us-pw"><input id="s-pass" name="password" type="password" class="us-input" autocomplete="new-password" data-strong required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
      <div class="col-md-6"><label for="s-pass2">Confirm password</label><div class="us-pw"><input id="s-pass2" name="confirm_password" type="password" class="us-input" autocomplete="new-password" data-match="#s-pass" required><button type="button" class="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button><div class="invalid-feedback"></div></div></div>
    </div>
    <p class="small text-muted mt-3">Use 8+ characters with a letter and a number. New businesses appear publicly after admin approval.</p>
    <button class="btn us-btn-primary w-100" type="submit">Create Account</button>
  </form>
</div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
