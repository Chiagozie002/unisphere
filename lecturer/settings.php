<?php
/* lecturer/settings.php — lecturer page using the shared dashboard layout. Logic: assets/js/lecturer.js (page: lec-settings). */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['lecturer']);
$page = 'settings'; $pageTitle = 'Account Settings'; $pageScripts = ['lecturer.js'];
$dashBrand = 'Lecturer'; $dashNav = [['title' => '', 'items' => [
  ['dashboard', 'Dashboard', 'fa-gauge', BASE_URL . '/lecturer/dashboard.php'],
  ['materials', 'My Materials', 'fa-folder-open', BASE_URL . '/lecturer/materials.php'],
  ['upload', 'Upload Material', 'fa-cloud-arrow-up', BASE_URL . '/lecturer/upload-material.php'],
  ['profile', 'My Profile', 'fa-user', BASE_URL . '/lecturer/profile.php'],
  ['settings', 'Account Settings', 'fa-gear', BASE_URL . '/lecturer/settings.php'],
  ['logout', 'Logout', 'fa-right-from-bracket', BASE_URL . '/auth/logout.php']]]];
include __DIR__ . '/../includes/dash-header.php';
?>
<div id="pageKey" data-key="lec-settings" hidden></div>
<div class="us-card" style="max-width:640px"><h5 class="mb-3">Change Password</h5>
  <form id="pwForm" novalidate>
    <div class="mb-3"><label class="form-label small fw-semibold">Current password</label><input name="current_password" type="password" class="us-input" autocomplete="current-password" required><div class="invalid-feedback"></div></div>
    <div class="mb-3"><label class="form-label small fw-semibold">New password</label><input name="new_password" type="password" class="us-input" autocomplete="new-password" required><div class="invalid-feedback"></div></div>
    <div class="mb-3"><label class="form-label small fw-semibold">Confirm new password</label><input name="confirm_password" type="password" class="us-input" autocomplete="new-password" required><div class="invalid-feedback"></div></div>
    <p class="small text-muted">8+ characters with a letter and a number.</p>
    <button class="btn us-btn-primary" type="submit">Update Password</button>
  </form>
  <hr class="my-4"><a class="btn btn-outline-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
</div>
<?php include __DIR__ . '/../includes/dash-footer.php'; ?>
