<?php
/* lecturer/profile.php — lecturer page using the shared dashboard layout. Logic: assets/js/lecturer.js (page: lec-profile). */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['lecturer']);
$page = 'profile'; $pageTitle = 'My Profile'; $pageScripts = ['lecturer.js'];
$dashBrand = 'Lecturer'; $dashNav = [['title' => '', 'items' => [
  ['dashboard', 'Dashboard', 'fa-gauge', BASE_URL . '/lecturer/dashboard.php'],
  ['materials', 'My Materials', 'fa-folder-open', BASE_URL . '/lecturer/materials.php'],
  ['upload', 'Upload Material', 'fa-cloud-arrow-up', BASE_URL . '/lecturer/upload-material.php'],
  ['profile', 'My Profile', 'fa-user', BASE_URL . '/lecturer/profile.php'],
  ['settings', 'Account Settings', 'fa-gear', BASE_URL . '/lecturer/settings.php'],
  ['logout', 'Logout', 'fa-right-from-bracket', BASE_URL . '/auth/logout.php']]]];
include __DIR__ . '/../includes/dash-header.php';
?>
<div id="pageKey" data-key="lec-profile" hidden></div>
<div class="us-card" style="max-width:640px">
  <form id="profileForm" novalidate>
    <div class="d-flex align-items-center gap-3 mb-4"><div class="us-avatar-lg" id="avatarBox">?</div>
      <label class="btn btn-outline-secondary btn-sm mb-0"><i class="fa-solid fa-camera me-1"></i>Change photo<input id="avatarFile" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" hidden></label></div>
    <div class="mb-3"><label class="form-label small fw-semibold">Full name</label><input name="full_name" class="us-input" maxlength="120" required><div class="invalid-feedback"></div></div>
    <div class="mb-3"><label class="form-label small fw-semibold">Email address</label><input name="email" type="email" class="us-input" required><div class="invalid-feedback"></div>
      <div class="form-text">If you change your email, we send a confirmation link to the new address first.</div></div>
    <div class="mb-4"><label class="form-label small fw-semibold">Phone number</label><input name="phone" type="tel" class="us-input"><div class="invalid-feedback"></div></div>
    <button class="btn us-btn-primary" type="submit">Save Profile</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/dash-footer.php'; ?>
