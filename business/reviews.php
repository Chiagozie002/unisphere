<?php
/* business/reviews.php — all reviews about the owner's business, with Report buttons. No sidebar, no footer. */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth-check.php';
$user = require_page_role(['business']);
$page = 'biz-reviews'; $pageTitle = 'My Reviews'; $pageScripts = ['business.js'];
include __DIR__ . '/../includes/header.php';
?>
<script>window.DEMO_PREVIEW = <?= DEMO_PREVIEW ? 'true' : 'false' ?>;</script>
<main class="us-page-top pb-5"><div class="container">
  <h1>My Reviews</h1>
  <p class="text-muted">See what customers say about your business. You can report reviews that break the rules; only an administrator can remove them.</p>
  <nav class="us-subnav"><a href="dashboard.php">Dashboard</a><a class="active" href="reviews.php">My Reviews</a></nav>
  <div class="row g-4">
    <div class="col-md-4"><div class="us-card text-center" id="revSummary"><div class="us-skel" style="height:200px"></div></div></div>
    <div class="col-md-8"><div class="us-card" id="revList"><div class="us-skel" style="height:200px"></div></div></div>
  </div>
</div></main>

<!-- Report modal: shows the review, asks for a reason -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <form id="reportForm" novalidate>
    <div class="modal-header border-0"><h5 class="modal-title">Report Review</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="p-3 rounded-3 mb-3" style="background:var(--bg)" id="reportReview"></div>
      <label class="form-label small fw-semibold">Why are you reporting this review?</label>
      <textarea name="reason" rows="4" maxlength="500" class="us-input" required></textarea><div class="invalid-feedback"></div>
    </div>
    <div class="modal-footer border-0"><button class="btn us-btn-primary" type="submit">Submit Report</button></div>
  </form>
</div></div></div>
<?php include __DIR__ . '/../includes/scripts.php'; ?>
