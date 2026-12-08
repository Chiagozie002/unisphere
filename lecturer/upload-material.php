<?php
/* lecturer/upload-material.php — lecturer page using the shared dashboard layout. Logic: assets/js/lecturer.js (page: lec-upload). */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['lecturer']);
$page = 'upload'; $pageTitle = 'Upload Material'; $pageScripts = ['lecturer.js'];
$dashBrand = 'Lecturer'; $dashNav = [['title' => '', 'items' => [
  ['dashboard', 'Dashboard', 'fa-gauge', BASE_URL . '/lecturer/dashboard.php'],
  ['materials', 'My Materials', 'fa-folder-open', BASE_URL . '/lecturer/materials.php'],
  ['upload', 'Upload Material', 'fa-cloud-arrow-up', BASE_URL . '/lecturer/upload-material.php'],
  ['profile', 'My Profile', 'fa-user', BASE_URL . '/lecturer/profile.php'],
  ['settings', 'Account Settings', 'fa-gear', BASE_URL . '/lecturer/settings.php'],
  ['logout', 'Logout', 'fa-right-from-bracket', BASE_URL . '/auth/logout.php']]]];
include __DIR__ . '/../includes/dash-header.php';
?>
<div id="pageKey" data-key="lec-upload" hidden></div>
<div class="us-card" style="max-width:760px">
  <form id="uploadForm" novalidate>
    <div class="mb-3"><label class="form-label small fw-semibold">Material title</label><input name="title" class="us-input" maxlength="160" required><div class="invalid-feedback"></div></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label small fw-semibold">Course title</label><input name="course_title" class="us-input" maxlength="160" required><div class="invalid-feedback"></div></div>
      <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Course code</label><input name="course_code" class="us-input" maxlength="20" placeholder="ENG 101" required><div class="invalid-feedback"></div></div>
      <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Level</label><select name="level" class="us-input" required><option value="">Select</option><?php foreach ([100,200,300,400,500] as $l): ?><option value="<?= $l ?>"><?= $l ?></option><?php endforeach; ?></select><div class="invalid-feedback"></div></div>
    </div>
    <div class="mb-3"><label class="form-label small fw-semibold">Description</label><textarea name="description" rows="3" maxlength="500" class="us-input"></textarea></div>
    <div class="us-drop mb-3"><i class="fa-solid fa-file-arrow-up fs-2 mb-2" style="color:var(--indigo)"></i>
      <input name="file" type="file" class="us-input" accept=".pdf,.doc,.docx,.ppt,.pptx"><div class="invalid-feedback"></div>
      <div class="small text-muted mt-2">Accepted: PDF, DOC, DOCX, PPT, PPTX. Maximum size: <?= FILE_MAX_MB ?>MB.</div></div>
    <button class="btn us-btn-primary" type="submit"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Material</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/dash-footer.php'; ?>
