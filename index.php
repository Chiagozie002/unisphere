<?php
/* index.php — homepage. Section order: Hero, Quick Access, About, Featured Businesses,
   Scholarships, Leadership, Landmarks, Resources, Footer. Dynamic grids are filled by public.js. */
$page = 'home'; $pageTitle = 'Home'; $navClass = 'nav-transparent';
include __DIR__ . '/includes/header.php';
$U = BASE_URL;
?>
<main>
  <!-- A. HERO -->
  <section class="us-hero"><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-7">
      <h1>Everything a student needs, in <span>one sphere.</span></h1>
      <p class="lead text-muted mt-3">UniSphere connects Engineering students at UNN to academic resources, student businesses, scholarships and useful campus information.</p>
      <div class="d-flex flex-wrap gap-2 mt-4"><a class="btn us-btn-primary btn-lg" href="<?= $U ?>/resources.php">Browse Resources</a><a class="btn btn-outline-secondary btn-lg" href="<?= $U ?>/businesses.php">Student Businesses</a></div>
    </div>
    <div class="col-lg-5 d-none d-md-block"><div class="us-hero-art"><i class="fa-solid fa-globe"></i></div></div> <!-- replace with a student photo -->
  </div></div></section>

  <!-- B. QUICK ACCESS (2 columns on mobile) -->
  <section class="us-section pt-0"><div class="container"><div class="row g-3">
    <?php foreach ([['Academic Resources','fa-book-open','/resources.php'],['Student Businesses','fa-store','/businesses.php'],['Scholarships','fa-graduation-cap','/scholarships.php'],['Campus Landmarks','fa-location-dot','/landmarks.php']] as [$t,$i,$h]): ?>
      <div class="col-6 col-lg-3"><a class="us-card us-quick" href="<?= $U . $h ?>"><i class="fa-solid <?= $i ?>"></i><strong><?= $t ?></strong></a></div>
    <?php endforeach; ?>
  </div></div></section>

  <!-- C. ABOUT -->
  <section id="about" class="us-section alt"><div class="container"><div class="row align-items-center g-4">
    <div class="col-lg-6"><h2 class="fw-bold">About UniSphere</h2>
      <p class="text-muted">UniSphere brings the things students look for into one trusted place: past questions and course materials, student-run businesses, scholarship opportunities, faculty leadership and campus directions.</p>
      <p class="text-muted mb-0">It saves time, helps student entrepreneurs get discovered, and makes campus life easier to navigate.</p></div>
    <div class="col-lg-6"><div class="row g-3 text-center">
      <?php foreach ([['fa-file-lines','Resources'],['fa-store','Businesses'],['fa-graduation-cap','Scholarships'],['fa-map-location-dot','Navigation']] as [$i,$t]): ?>
        <div class="col-6"><div class="us-card"><i class="fa-solid <?= $i ?> fs-3" style="color:var(--indigo)"></i><div class="fw-semibold mt-2"><?= $t ?></div></div></div>
      <?php endforeach; ?></div></div>
  </div></div></section>

  <!-- D. FEATURED BUSINESSES (best per category; horizontal scroll on mobile) -->
  <section class="us-section"><div class="container">
    <div class="us-head"><h2>Featured Student Businesses</h2><a class="us-link" href="<?= $U ?>/businesses.php">View All</a></div>
    <div id="featBiz" class="us-hs-m"></div>
  </div></section>

  <!-- E. SCHOLARSHIPS (2 columns on mobile) -->
  <section class="us-section alt"><div class="container">
    <div class="us-head"><h2>Scholarships &amp; Opportunities</h2><a class="us-link" href="<?= $U ?>/scholarships.php">View More</a></div>
    <div id="homeSch" class="us-grid us-2m"></div>
  </div></section>

  <!-- F. LEADERSHIP (major leaders only; horizontal scroll on mobile) -->
  <section class="us-section"><div class="container">
    <div class="us-head"><h2>Faculty Leadership Board</h2><a class="us-link" href="<?= $U ?>/leadership.php">View All</a></div>
    <div id="homeLeaders" class="us-hs-m"></div>
  </div></section>

  <!-- G. LANDMARKS (latest four; one column on mobile) -->
  <section class="us-section alt"><div class="container">
    <div class="us-head"><h2>Campus Landmarks</h2><a class="us-link" href="<?= $U ?>/landmarks.php">View All</a></div>
    <div id="homeLand" class="us-grid"></div>
  </div></section>

  <!-- H. ACADEMIC RESOURCES (latest four; 2 columns on mobile) -->
  <section class="us-section"><div class="container">
    <div class="us-head"><h2>Academic Resources</h2><a class="us-link" href="<?= $U ?>/resources.php">View All</a></div>
    <div id="homeRes" class="us-grid us-2m"></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
