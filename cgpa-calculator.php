<?php
/* cgpa-calculator.php — public page; content is rendered by assets/js/public.js (page: cgpa). */
$page = 'cgpa'; $pageTitle = 'CGPA Calculator';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top"><div class="container"><h1>CGPA Calculator</h1><p class="text-muted mb-0">Add your courses, credit units and grades. No account needed.</p></div></section>
  <section class="pb-5"><div class="container">
    <div class="row g-4"><div class="col-lg-8"><div class="us-card">
      <div id="cgpaRows"></div><button id="addCourse" class="btn btn-outline-secondary mt-2" type="button"><i class="fa-solid fa-plus me-1"></i>Add course</button>
      <hr><h6>Previous record (optional)</h6>
      <div class="row g-2"><div class="col-6"><input id="prevUnits" class="us-input" type="number" min="0" placeholder="Total units so far"></div>
      <div class="col-6"><input id="prevCgpa" class="us-input" type="number" min="0" step="0.01" placeholder="Previous CGPA"></div></div>
    </div></div>
    <div class="col-lg-4"><div class="us-card text-center"><div class="text-muted small">Semester GPA</div><div class="display-5 fw-bold" id="gpaOut">0.00</div>
      <div class="text-muted small mt-3">Cumulative CGPA</div><div class="display-5 fw-bold" style="color:var(--indigo)" id="cgpaOut">0.00</div>
      <div class="text-muted small mt-3">Units this semester: <span id="unitsOut">0</span></div>
      <p class="small text-muted mt-3 mb-0">Grading scale is configurable and pending confirmation of the official UNN scale.</p></div></div></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
