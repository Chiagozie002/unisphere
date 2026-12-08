<?php
/* lecturer/materials.php — lecturer page using the shared dashboard layout. Logic: assets/js/lecturer.js (page: lec-materials). */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['lecturer']);
$page = 'materials'; $pageTitle = 'My Materials'; $pageScripts = ['lecturer.js'];
$dashBrand = 'Lecturer'; $dashNav = [['title' => '', 'items' => [
  ['dashboard', 'Dashboard', 'fa-gauge', BASE_URL . '/lecturer/dashboard.php'],
  ['materials', 'My Materials', 'fa-folder-open', BASE_URL . '/lecturer/materials.php'],
  ['upload', 'Upload Material', 'fa-cloud-arrow-up', BASE_URL . '/lecturer/upload-material.php'],
  ['profile', 'My Profile', 'fa-user', BASE_URL . '/lecturer/profile.php'],
  ['settings', 'Account Settings', 'fa-gear', BASE_URL . '/lecturer/settings.php'],
  ['logout', 'Logout', 'fa-right-from-bracket', BASE_URL . '/auth/logout.php']]]];
include __DIR__ . '/../includes/dash-header.php';
?>
<div id="pageKey" data-key="lec-materials" hidden></div>
<div class="us-card">
  <div class="row g-2 mb-3">
    <div class="col-md-5"><input id="mSearch" class="us-input" type="search" placeholder="Search title or course code..."></div>
    <div class="col-6 col-md-3"><select id="mLevel" class="us-input"><option value="">All levels</option><?php foreach ([100,200,300,400,500] as $l): ?><option value="<?= $l ?>"><?= $l ?> Level</option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-4"><select id="mCourse" class="us-input"><option value="">All courses</option></select></div>
  </div>
  <div class="table-responsive"><table class="us-table"><thead><tr><th>Material</th><th>Course</th><th>Level</th><th>Uploaded</th><th>Actions</th></tr></thead><tbody id="matBody"></tbody></table></div>
  <div id="matPager" class="us-pager"></div>
</div>

<!-- Edit modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <form id="editForm" novalidate>
    <div class="modal-header border-0"><h5 class="modal-title">Edit Material</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="id">
      <div class="mb-3"><label class="form-label small fw-semibold">Material title</label><input name="title" class="us-input" maxlength="160" required><div class="invalid-feedback"></div></div>
      <div class="row g-3 mb-3"><div class="col-7"><label class="form-label small fw-semibold">Course title</label><input name="course_title" class="us-input" maxlength="160" required><div class="invalid-feedback"></div></div>
        <div class="col-5"><label class="form-label small fw-semibold">Course code</label><input name="course_code" class="us-input" maxlength="20" required><div class="invalid-feedback"></div></div></div>
      <div class="mb-3"><label class="form-label small fw-semibold">Level</label><select name="level" class="us-input"><?php foreach ([100,200,300,400,500] as $l): ?><option value="<?= $l ?>"><?= $l ?> Level</option><?php endforeach; ?></select></div>
      <div><label class="form-label small fw-semibold">Description</label><textarea name="description" rows="3" maxlength="500" class="us-input"></textarea></div>
    </div>
    <div class="modal-footer border-0"><button class="btn us-btn-primary" type="submit">Save Changes</button></div>
  </form>
</div></div></div>
<!-- Delete modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body text-center p-4">
  <i class="fa-solid fa-triangle-exclamation fs-1 text-danger mb-2"></i><h5>Delete this material?</h5>
  <p class="text-muted mb-4"><strong id="delName"></strong> and its file will be permanently deleted. This cannot be undone.</p>
  <button class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" id="confirmDelete">Delete</button></div></div></div></div>
<?php include __DIR__ . '/../includes/dash-footer.php'; ?>
