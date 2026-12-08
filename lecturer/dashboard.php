<?php
/* lecturer/dashboard.php — lecturer page using the shared dashboard layout. Logic: assets/js/lecturer.js (page: lec-dashboard). */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['lecturer']);
$page = 'dashboard'; $pageTitle = 'Dashboard'; $pageScripts = ['lecturer.js'];
$dashBrand = 'Lecturer'; $dashNav = [['title' => '', 'items' => [
  ['dashboard', 'Dashboard', 'fa-gauge', BASE_URL . '/lecturer/dashboard.php'],
  ['materials', 'My Materials', 'fa-folder-open', BASE_URL . '/lecturer/materials.php'],
  ['upload', 'Upload Material', 'fa-cloud-arrow-up', BASE_URL . '/lecturer/upload-material.php'],
  ['profile', 'My Profile', 'fa-user', BASE_URL . '/lecturer/profile.php'],
  ['settings', 'Account Settings', 'fa-gear', BASE_URL . '/lecturer/settings.php'],
  ['logout', 'Logout', 'fa-right-from-bracket', BASE_URL . '/auth/logout.php']]]];
include __DIR__ . '/../includes/dash-header.php';
?>
<div id="pageKey" data-key="lec-dashboard" hidden></div>
<div class="us-card mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div><h4 class="mb-1">Welcome, <span id="welcomeName"><?= e($user['full_name']) ?></span></h4><p class="text-muted mb-0">Upload and manage the course materials students see on UniSphere.</p></div>
  <a class="btn us-btn-primary" href="upload-material.php"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Material</a>
</div>
<div class="row g-3 mb-4">
  <div class="col-6"><div class="us-card us-stat"><i class="fa-solid fa-file-lines"></i><div><div class="v" id="stTotal">-</div><div class="l">Total materials uploaded</div></div></div></div>
  <div class="col-6"><div class="us-card us-stat"><i class="fa-solid fa-calendar-check"></i><div><div class="v" id="stMonth">-</div><div class="l">Uploaded this month</div></div></div></div>
</div>
<div class="row g-4">
  <div class="col-lg-8"><div class="us-card"><div class="d-flex justify-content-between mb-2"><h5 class="mb-0">Recently uploaded</h5><a class="us-link small" href="materials.php">View all</a></div>
    <div class="table-responsive"><table class="us-table"><thead><tr><th>Material</th><th>Course</th><th>Level</th><th>Date</th></tr></thead><tbody id="recentBody"></tbody></table></div></div></div>
  <div class="col-lg-4"><div class="us-card"><h6><i class="fa-solid fa-circle-info me-2" style="color:var(--indigo)"></i>How your uploads appear</h6>
    <p class="small text-muted mb-2">Uploads go live straight away; no approval is needed. Students see the title, description, level and your name on the Resources page.</p>
    <p class="small text-muted mb-0">Free or Premium access is set by the administrator, not by lecturers.</p></div></div>
</div>
<?php include __DIR__ . '/../includes/dash-footer.php'; ?>
