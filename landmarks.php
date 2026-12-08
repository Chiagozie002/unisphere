<?php
/* landmarks.php — public page; content is rendered by assets/js/public.js (page: landmarks). */
$page = 'landmarks'; $pageTitle = 'Campus Landmarks';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="us-page-top"><div class="container"><h1>Campus Landmarks</h1><p class="text-muted mb-0">Find your way around campus with step-by-step directions.</p></div></section>
  <section class="pb-5"><div class="container">
    <div id="landGrid" class="us-grid"></div>
  </div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
