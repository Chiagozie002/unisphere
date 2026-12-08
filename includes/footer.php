<?php
/* includes/footer.php — REPEATED COMPONENT: public footer + shared scripts.
   Not included on the business Dashboard / My Reviews pages (per spec). */
?>
<footer class="us-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="us-brand text-white" href="<?= BASE_URL ?>/index.php"><span class="us-logo"><i class="fa-solid fa-globe"></i></span>UniSphere</a>
        <p class="mt-3 mb-0">Academic resources, student businesses, scholarships and campus information in one place.</p>
      </div>
      <div class="col-6 col-lg-2"><h6>Explore</h6>
        <a href="<?= BASE_URL ?>/businesses.php">Businesses</a><a href="<?= BASE_URL ?>/scholarships.php">Scholarships</a>
        <a href="<?= BASE_URL ?>/leadership.php">Leadership</a><a href="<?= BASE_URL ?>/landmarks.php">Landmarks</a></div>
      <div class="col-6 col-lg-2"><h6>Resources</h6>
        <a href="<?= BASE_URL ?>/resources.php?type=past-questions">Past Questions</a>
        <a href="<?= BASE_URL ?>/resources.php?type=course-materials">Course Materials</a>
        <a href="<?= BASE_URL ?>/cgpa-calculator.php">CGPA Calculator</a></div>
      <div class="col-lg-4"><h6>Support</h6>
        <!-- Contact details will come from the settings table in Phase 2 -->
        <span class="d-block">Faculty of Engineering, UNN</span><span class="d-block">Nsukka, Enugu State</span></div>
    </div>
    <hr>
    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 small">
      <span>&copy; <?= date('Y') ?> UniSphere. All rights reserved.</span>
      <span>Created by <a href="#">BrightForge</a></span>
    </div>
  </div>
</footer>
<?php include __DIR__ . '/scripts.php'; ?>
